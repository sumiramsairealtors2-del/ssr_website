
<x-guest-layout>

    

    <!-- Main Login Section -->

    <main>

        <div style="width:100%; max-width:530px;">

            <!-- Login Card -->

            <div>

                <!-- Company Logo -->

                <div class="auth-logo">

                    <a href="{{ url('/') }}">

                        <img
                            src="{{ asset('images/logo.png') }}"
                            alt="Sumiram Sai Realtors">

                    </a>

                </div>


                <!-- Heading -->

                <div class="auth-heading">

                    <h1>Welcome Back</h1>

                    <p>
                        Sign in to continue to your dashboard.
                    </p>

                </div>


                <!-- Session Status -->

                <x-auth-session-status
                    class="mb-4"
                    :status="session('status')"
                />


                <!-- Login Form -->

                <form
                    method="POST"
                    action="{{ route('login') }}"
                    class="auth-form">

                    @csrf


                    <!-- Email Address -->

                    <div class="auth-field">

                        <label for="email" class="auth-label">
                            Email
                        </label>

                        <div class="auth-input-group">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="auth-input-icon"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round">

                                <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7" />

                                <rect x="2" y="4" width="20" height="16" rx="2" />

                            </svg>

                            <input
                                id="email"
                                class="auth-input"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="you@example.com"
                                required
                                autofocus
                                autocomplete="username">

                        </div>

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2"
                        />

                    </div>


                    <!-- Password -->

                    <div class="auth-field">

                        <label for="password" class="auth-label">
                            Password
                        </label>

                        <div class="auth-input-group">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="auth-input-icon"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round">

                                <rect width="18" height="11" x="3" y="11" rx="2" />

                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />

                            </svg>

                            <input
                                id="password"
                                class="auth-input"
                                type="password"
                                name="password"
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password">

                            <button
                                type="button"
                                class="auth-password-toggle"
                                onclick="toggleAuthPassword('password', this)"
                                aria-label="Show password">

                                <i class="fa-regular fa-eye"></i>

                            </button>

                        </div>

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-2"
                        />

                    </div>


                    <!-- Remember Me & Forgot Password -->

                    <div class="auth-options">

                        <label for="remember_me" class="auth-remember">

                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember">

                            <span>Remember me</span>

                        </label>


                        @if (Route::has('password.request'))

                            <a
                                class="auth-link"
                                href="{{ route('password.request') }}">

                                Forgot password?

                            </a>

                        @endif

                    </div>


                    <!-- Login Button -->

                    <button type="submit" class="auth-button">

                        Sign in

                    </button>

                </form>


                <!-- Register Link -->

                <p class="auth-register">

                    Don't have an account?

                    <a href="{{ route('register') }}">
                        Sign up
                    </a>

                </p>


            </div>


            <!-- Footer -->

            <p class="auth-footer">

                &copy; {{ date('Y') }} Sumiram Sai Realtors.

                All rights reserved.

            </p>

        </div>

    </main>


    <!-- Password Show / Hide Script -->

    <script>

        function toggleAuthPassword(id, button) {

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
