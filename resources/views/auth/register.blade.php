<x-guest-layout>
    <x-slot name="title">
        Register
    </x-slot>

    <div class="auth-page">
        <div class="auth-container">
            <div class="auth-image">
                <div class="auth-image-content">
                    <h2>Join Us!</h2>
                    <p>Create an account to track your landscaping projects and get exclusive offers.</p>
                </div>
            </div>

            <div class="auth-form">
                <!-- Back Button: Use route('/') -->
                <a href="{{ route('home') }}" class="back-btn">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>

                <a href="{{ url('home') }}" class="auth-logo">
                    <div class="logo-icon">
                        <x-application-logo />
                    </div>
                    {{ config('app.name', 'GreenScape') }}
                </a>
                
                <h2>Create Account</h2>
                
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Full Name -->
                    <div class="form-group">
                        <label for="name">{{ __('Full Name') }}</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Enter your full name" required autofocus>
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Email Address -->
                    <div class="form-group">
                        <label for="email">{{ __('Email Address') }}</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Phone Number (Optional: See Note Below) -->
                    <div class="form-group">
                        <label for="phone">{{ __('Phone Number') }}</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Enter your phone number">
                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password">{{ __('Password') }}</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required autocomplete="new-password">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Confirm Password (CRITICAL: Name must be password_confirmation) -->
                    <div class="form-group">
                        <label for="password_confirmation">{{ __('Confirm Password') }}</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" required>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        {{ __('Create Account') }}
                    </button>
                </form>

                <div class="auth-footer">
                    <p>Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>