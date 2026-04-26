<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="font-headline-lg text-2xl text-on-surface uppercase tracking-wide">{{ __('Welcome Back') }}</h1>
        <p class="mt-2 text-sm text-tertiary">{{ __('Sign in to dominate your potential.') }}</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="font-label-caps text-[12px] text-tertiary uppercase tracking-wider block mb-2">
                {{ __('Email') }}
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="w-full bg-[#0A0A0A] border border-[#333333] focus:border-[#D81B60] focus:ring-1 focus:ring-[#D81B60] text-on-surface px-4 py-3 rounded font-body-md outline-none transition-colors">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="font-label-caps text-[12px] text-tertiary uppercase tracking-wider block mb-2">
                {{ __('Password') }}
            </label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="w-full bg-[#0A0A0A] border border-[#333333] focus:border-[#D81B60] focus:ring-1 focus:ring-[#D81B60] text-on-surface px-4 py-3 rounded font-body-md outline-none transition-colors">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                    class="rounded border-[#333333] bg-[#0A0A0A] text-[#D81B60] focus:ring-[#D81B60] focus:ring-offset-0">
                <span class="ms-2 text-sm text-tertiary">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                    class="text-xs text-[#D81B60] hover:text-[#ff2d75] uppercase tracking-wider font-bold transition-colors">
                    {{ __('Forgot?') }}
                </a>
            @endif
        </div>

        <button type="submit"
            class="w-full bg-[#D81B60] hover:bg-[#ff2d75] text-white font-label-caps text-[13px] uppercase tracking-[0.2em] py-3 rounded transition-all shadow-lg shadow-[#D81B60]/20 hover:shadow-[#D81B60]/40 hover:-translate-y-0.5">
            {{ __('Log In') }}
        </button>

        @if (Route::has('register'))
            <p class="text-center text-xs text-tertiary pt-2">
                {{ __("Don't have an account?") }}
                <a href="{{ route('register') }}" class="text-[#D81B60] hover:text-[#ff2d75] font-bold uppercase tracking-wider ml-1 transition-colors">
                    {{ __('Register') }}
                </a>
            </p>
        @endif
    </form>
</x-guest-layout>
