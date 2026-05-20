<x-guest-layout>
    <x-slot name="title">
        {{__('Login')}}
    </x-slot>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="auth-page">
        <div class="auth-container">
        <div class="auth-image">
            <div class="auth-image-content">
            <h2>Welcome Back!</h2>
            <p>Sign in to access your account and manage your landscaping services.</p>
            </div>
        </div>
        <div class="auth-form">
            <!-- Back Button -->
            <a href="{{ route('home') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>

            <a href="{{ url('/') }}" class="auth-logo">
                <div class="logo-icon">
                    <x-application-logo />
                </div>
                {{ config('app.name', 'GreenScape') }}
            </a>
            <h2>Sign In</h2>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf

            <div class="form-group">
                <x-input-label for="email" :value="__('Email Address')" />
                <x-text-input 
                    id="email" 
                    class="your-custom-input-class" 
                    type="email" 
                    name="email" 
                    placeholder="Enter your email"
                    :value="old('email')" 
                    required 
                    autofocus 
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />

                <x-text-input id="password" class="block mt-1 w-full"
                                type="password"
                                name="password"
                                placeholder="Enter your Password"
                                required autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
                </label>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary" style="width: 100%;">{{ __('Log in') }}</button>
            </div>
            
            </form>

            <div class="auth-footer">
            <p>Don't have an account? <a href="{{ route('register') }}">{{ __('Sign Up') }}</a></p>
            </div>
        </div>
        </div>
  </div>
</x-guest-layout>
