<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class StaffAuthController extends Controller
{
    public function create()
    {
        return view('auth.login', ['panel' => 'Staff POS']);
    }

    public function store(Request $request)
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        if (! Auth::attempt($credentials + ['status' => 'active'], $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => ['The provided credentials are invalid or the account is inactive.']]);
        }

        $request->session()->regenerate();
        if (! $request->user()->hasAnyRole(['Super Admin', 'Branch Manager', 'Pharmacist', 'Cashier'])) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            throw ValidationException::withMessages(['email' => ['This account does not have POS access.']]);
        }

        return redirect()->intended(route('pos.terminal'));
    }
}
