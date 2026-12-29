<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureBranchManagerHasBranch
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user?->hasRole('Branch Manager') && (! $user->branch || ! $user->branch->is_active)) {
            abort(403, 'An active pharmacy branch must be assigned to your account.');
        }

        return $next($request);
    }
}
