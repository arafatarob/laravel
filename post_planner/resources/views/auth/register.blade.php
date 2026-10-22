<x-guest-layout>
    <div class="mb-7">
        <p class="eyebrow">Get started</p>
        <h2 class="mt-2 font-[Manrope] text-3xl font-extrabold tracking-tight text-slate-900">Create your workspace</h2>
        <p class="mt-2 text-sm leading-6 text-slate-500">A calmer way to plan what you share.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="mb-1.5 block text-xs font-bold text-slate-700">{{ __('Your name') }}</label>
            <input id="name" class="field-control" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Alex Morgan">
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-xs" />
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-xs font-bold text-slate-700">{{ __('Email address') }}</label>
            <input id="email" class="field-control" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="you@example.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-xs font-bold text-slate-700">{{ __('Password') }}</label>
            <input id="password" class="field-control" type="password" name="password" required autocomplete="new-password" placeholder="Create a secure password">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
        </div>

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-xs font-bold text-slate-700">{{ __('Confirm password') }}</label>
            <input id="password_confirmation" class="field-control" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Enter your password again">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-xs" />
        </div>

        <button type="submit" class="primary-action mt-2 w-full !py-3">{{ __('Create account') }} <span aria-hidden="true">→</span></button>
    </form>

    <p class="mt-7 text-center text-xs text-slate-500">{{ __('Already have an account?') }}
        <a class="font-bold text-violet-600 hover:text-violet-800" href="{{ route('login') }}">{{ __('Sign in') }}</a>
    </p>
</x-guest-layout>
