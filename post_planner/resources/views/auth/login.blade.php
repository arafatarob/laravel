<x-guest-layout>
    <div class="mb-7">
        <p class="eyebrow">Welcome back</p>
        <h2 class="mt-2 font-[Manrope] text-3xl font-extrabold tracking-tight text-slate-900">Sign in to your workspace</h2>
        <p class="mt-2 text-sm leading-6 text-slate-500">Your next post is just around the corner.</p>
    </div>

    <x-auth-session-status class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="mb-1.5 block text-xs font-bold text-slate-700">{{ __('Email address') }}</label>
            <input id="email" class="field-control" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@example.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
        </div>

        <div>
            <div class="mb-1.5 flex items-center justify-between gap-3">
                <label for="password" class="text-xs font-bold text-slate-700">{{ __('Password') }}</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-violet-600 hover:text-violet-800" href="{{ route('password.request') }}">{{ __('Forgot password?') }}</a>
                @endif
            </div>
            <input id="password" class="field-control" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
        </div>

        <label for="remember_me" class="flex cursor-pointer items-center gap-2.5 text-xs text-slate-500">
            <input id="remember_me" type="checkbox" class="size-4 rounded border-slate-300 text-violet-600 focus:ring-violet-500" name="remember">
            <span>{{ __('Keep me signed in') }}</span>
        </label>

        <button type="submit" class="primary-action w-full !py-3">{{ __('Sign in') }} <span aria-hidden="true">→</span></button>
    </form>

    @if (Route::has('register'))
        <p class="mt-7 text-center text-xs text-slate-500">{{ __('New to Post Planner?') }}
            <a class="font-bold text-violet-600 hover:text-violet-800" href="{{ route('register') }}">{{ __('Create an account') }}</a>
        </p>
    @endif
</x-guest-layout>
