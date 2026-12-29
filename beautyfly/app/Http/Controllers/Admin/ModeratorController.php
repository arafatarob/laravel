<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ModeratorController extends Controller
{
    private const PERMISSIONS = ['bookings', 'clients', 'sessions'];

    public function index(): View
    {
        return view('admin.moderators.index', ['moderators' => User::query()->where('role', 'moderator')->orderBy('name')->paginate(20)]);
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12'],
            'permissions' => ['array'],
            'permissions.*' => ['in:bookings,clients,sessions'],
        ]);
        $moderator = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'moderator',
            'is_active' => true,
            'permissions' => array_values(array_intersect($data['permissions'] ?? [], self::PERMISSIONS)),
        ]);
        $audit->record('moderator_created', $moderator, null, $moderator->only(['name', 'email', 'role', 'permissions', 'is_active']));

        return back()->with('status', 'মডারেটর তৈরি হয়েছে।');
    }

    public function update(Request $request, User $moderator, AuditLogger $audit): RedirectResponse
    {
        abort_unless($moderator->role === 'moderator', 404);
        $data = $request->validate([
            'permissions' => ['array'],
            'permissions.*' => ['in:bookings,clients,sessions'],
            'is_active' => ['required', 'boolean'],
        ]);
        $old = $moderator->only(['permissions', 'is_active']);
        $moderator->update([
            'permissions' => array_values(array_intersect($data['permissions'] ?? [], self::PERMISSIONS)),
            'is_active' => $data['is_active'],
        ]);
        $audit->record('moderator_updated', $moderator, $old, $moderator->only(['permissions', 'is_active']));

        return back()->with('status', 'মডারেটরের অনুমতি আপডেট হয়েছে।');
    }
}
