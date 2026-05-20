<x-guest-layout>
    <x-slot name="title">
        Verify Email
    </x-slot>

    <div class="auth-page">
        <div class="auth-container">
            <!-- Reuse the side image for consistency -->
            <div class="auth-image">
                <div class="auth-image-content">
                    <h2>Check Your Inbox</h2>
                    <p>We've sent a verification link to your email to ensure your account is secure.</p>
                </div>
            </div>

            <div class="auth-form">
                <div class="auth-logo">
                    <div class="logo-icon">
                        <x-application-logo />
                    </div>
                    {{ config('app.name', 'GreenScape') }}
                </div>

                <h2>Verify Email</h2>

                <p class="mb-4" style="color: #666; font-size: 0.9rem; line-height: 1.5;">
                    {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
                </p>

                <!-- Success Message if they clicked Resend -->
                @if (session('status') == 'verification-link-sent')
                    <div class="alert alert-success" style="color: #28a745; background: #e8f5e9; padding: 10px; border-radius: 5px; margin-bottom: 20px; font-size: 0.85rem;">
                        {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                    </div>
                @endif

                <div class="auth-actions" style="margin-top: 20px;">
                    <!-- Resend Form -->
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: 10px;">
                            {{ __('Resend Verification Email') }}
                        </button>
                    </form>

                    <!-- Logout Form (In case they want to sign up with a different email) -->
                    <form method="POST" action="{{ route('logout') }}" style="text-align: center;">
                        @csrf
                        <button type="submit" class="back-btn" style="background: none; border: none; cursor: pointer; text-decoration: underline; font-size: 0.85rem;">
                            {{ __('Log Out') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>