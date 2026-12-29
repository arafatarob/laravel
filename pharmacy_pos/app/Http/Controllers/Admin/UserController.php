<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        abort_if(! $request->user()->hasRole('Super Admin') && ! $request->user()->branch_id, 403, 'Assign your account to a branch before managing staff.');
        $query = User::query()->with(['branch', 'roles'])->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")->orderBy('name');
        if (! $request->user()->hasRole('Super Admin')) {
            $query->where('branch_id', $request->user()->branch_id)
                ->whereDoesntHave('roles', fn ($query) => $query->whereIn('name', ['Super Admin', 'Branch Manager']));
        }

        $users = $query->paginate(25);
        $branches = Branch::query()->where('is_active', true)->orderBy('name')->get();
        $roles = Role::query()->whereIn('name', $request->user()->hasRole('Super Admin')
            ? ['Super Admin', 'Branch Manager', 'Pharmacist', 'Cashier']
            : ['Pharmacist', 'Cashier'])->orderBy('name')->get();

        return view('admin.users.index', compact('users', 'branches', 'roles'));
    }

    public function store(Request $request)
    {
        $isSuperAdmin = $request->user()->hasRole('Super Admin');
        abort_if(! $isSuperAdmin && ! $request->user()->branch_id, 403, 'Assign your account to a branch before creating staff.');
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'branch_id' => [$isSuperAdmin ? 'required' : 'nullable', 'integer', Rule::exists('branches', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'role' => ['required', Rule::in($isSuperAdmin
                ? ['Super Admin', 'Branch Manager', 'Pharmacist', 'Cashier']
                : ['Pharmacist', 'Cashier'])],
            'password' => ['required', 'confirmed', Password::min(12)->letters()->mixedCase()->numbers()],
        ]);

        $branchId = $isSuperAdmin ? (int) $data['branch_id'] : $request->user()->branch_id;
        abort_if(! $branchId, 422, 'Assign your account to a branch before creating staff.');

        $newUser = DB::transaction(function () use ($data, $branchId) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'branch_id' => $branchId,
                'role' => $data['role'],
                'status' => 'active',
                'password' => $data['password'],
            ]);
            $user->assignRole($data['role']);

            return $user;
        });

        return back()->with('status', "{$newUser->name} has been registered.");
    }

    public function update(Request $request, User $user)
    {
        $actor = $request->user();
        abort_if(! $actor->hasRole('Super Admin') && ! $actor->branch_id, 403, 'Assign your account to a branch before managing staff.');
        abort_if($user->is($actor), 422, 'You cannot change your own account access here.');
        if (! $actor->hasRole('Super Admin')) {
            abort_unless($user->branch_id === $actor->branch_id, 404);
            abort_if($user->hasRole('Super Admin') || $user->hasRole('Branch Manager'), 403);
        }

        $allowedRoles = $actor->hasRole('Super Admin')
            ? ['Super Admin', 'Branch Manager', 'Pharmacist', 'Cashier']
            : ['Pharmacist', 'Cashier'];
        $data = $request->validate([
            'role' => ['required', Rule::in($allowedRoles)],
            'status' => ['required', Rule::in(['active', 'pending', 'suspended'])],
            'branch_id' => [$actor->hasRole('Super Admin') ? 'required' : 'nullable', 'integer', Rule::exists('branches', 'id')->where('is_active', true)->whereNull('deleted_at')],
        ]);

        DB::transaction(function () use ($actor, $user, $data) {
            $previous = ['role' => $user->getRoleNames()->all(), 'status' => $user->status, 'branch_id' => $user->branch_id];
            $user->update([
                'role' => $data['role'],
                'status' => $data['status'],
                'branch_id' => $actor->hasRole('Super Admin') ? (int) $data['branch_id'] : $actor->branch_id,
            ]);
            $user->syncRoles([$data['role']]);
            AuditLog::create([
                'user_id' => $actor->id,
                'action' => 'user.access_updated',
                'auditable_type' => User::class,
                'auditable_id' => $user->id,
                'metadata' => ['before' => $previous, 'after' => $data],
                'ip_address' => request()->ip(),
            ]);
        });

        return back()->with('status', "{$user->name}'s role and account status were updated.");
    }
}
