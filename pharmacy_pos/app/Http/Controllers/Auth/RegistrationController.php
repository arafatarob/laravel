<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegistrationController extends Controller
{
    public function create()
    {
        return view('auth.register', ['branches' => Branch::query()->where('is_active', true)->orderBy('name')->get()]);
    }

    public function store(RegisterRequest $request)
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data) {
            $branch = Branch::query()->whereKey($data['branch_id'])->where('is_active', true)->first();
            if (! $branch) {
                throw ValidationException::withMessages(['branch_id' => ['Select an active pharmacy branch.']]);
            }

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'branch_id' => $branch->id,
                'password' => $data['password'],
                'role' => 'Cashier',
                'status' => 'pending',
            ]);
            $user->assignRole('Cashier');

            return $user;
        });

        return redirect()->route('pos.login')
            ->with('status', 'Registration submitted. An administrator must activate your account before you can sign in.');
    }
}
