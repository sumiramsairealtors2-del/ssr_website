
<x-guest-layout>



    <main class="ssr-register flex min-h-dvh flex-col items-center justify-center gap-6 px-4 py-12">

        <div class="register-container card w-full max-w-md border-0 bg-default shadow-lg">

            <!-- Company Logo -->
            <div class="register-logo card-body p-6 sm:p-8">
                <a href="{{ url('/') }}">
                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="Sumiram Sai Realtors">
                </a>
            </div>

            <!-- Heading -->
            <div class="register-heading">

                <h1>Create an account</h1>

                <p>
                    Get started with Sumiram Sai Realtors in less than a minute.
                </p>

            </div>

            <!-- Registration Form -->
            <form
                method="POST"
                action="{{ route('register') }}"
                class="register-form">

                @csrf

                <!-- Full Name -->
                <div class="form-field">

                    <label for="name">Full name</label>

                    <div class="register-input-group">

                        <svg class="input-icon" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>

                        </svg>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="John Doe"
                            autocomplete="name"
                            required
                            autofocus>

                    </div>

                    <x-input-error :messages="$errors->get('name')" class="register-error" />

                </div>

                <!-- Email -->
                <div class="form-field">

                    <label for="email">Email</label>

                    <div class="register-input-group">

                        <svg class="input-icon" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">

                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path d="m22 7-10 6L2 7"/>

                        </svg>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="you@example.com"
                            autocomplete="username"
                            required>

                    </div>

                    <x-input-error :messages="$errors->get('email')" class="register-error" />

                </div>

                <!-- Password -->
                <div class="form-field">

                    <label for="password">Password</label>

                    <div class="register-input-group">

                        <svg class="input-icon" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">

                            <rect x="3" y="11" width="18" height="11" rx="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>

                        </svg>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="At least 8 characters"
                            autocomplete="new-password"
                            required>

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('password', this)"
                            aria-label="Show password">

                            <i class="fa-regular fa-eye"></i>

                        </button>

                    </div>

                    <x-input-error :messages="$errors->get('password')" class="register-error" />

                </div>

                <!-- Confirm Password -->
                <div class="form-field">

                    <label for="password_confirmation">
                        Confirm password
                    </label>

                    <div class="register-input-group">

                        <svg class="input-icon" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">

                            <rect x="3" y="11" width="18" height="11" rx="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>

                        </svg>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Repeat your password"
                            autocomplete="new-password"
                            required>

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('password_confirmation', this)"
                            aria-label="Show password">

                            <i class="fa-regular fa-eye"></i>

                        </button>

                    </div>

                    <x-input-error :messages="$errors->get('password_confirmation')" class="register-error" />

                </div>

                <!-- Terms & Conditions -->
                <div class="register-terms">

                    <input
                        type="checkbox"
                        id="terms"
                        name="terms"
                        required>

                    <label for="terms">
                        I agree to the

                        <a href="#" class="link">
                            Terms
                        </a>

                        &

                        <a href="#" class="link">
                            Privacy Policy
                        </a>
                    </label>

                </div>

                <!-- Submit Button -->
                <button type="submit" class="register-submit">
                    Create account
                </button>

            </form>

            <!-- Login Link -->
            <p class="register-login">

                Already have an account?

                <a href="{{ route('login') }}">
                    Sign in
                </a>

            </p>

        </div>

    </main>

    <!-- Password Toggle -->
    <script>
        function togglePassword(id, button) {

            const input = document.getElementById(id);
            const icon = button.querySelector('i');

            if (input.type === 'password') {

                input.type = 'text';

                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');

                button.setAttribute('aria-label', 'Hide password');

            } else {

                input.type = 'password';

                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');

                button.setAttribute('aria-label', 'Show password');

            }
        }
    </script>

</x-guest-layout>
