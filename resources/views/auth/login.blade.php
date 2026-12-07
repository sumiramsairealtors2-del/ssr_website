
<x-guest-layout>

    <style>
        /* =====================================
           LOGIN PAGE DESIGN
        ===================================== */

        .auth-page {
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
            background:
                radial-gradient(ellipse at 12% 15%, rgba(190, 151, 226, .85), transparent 42%),
                radial-gradient(ellipse at 85% 20%, rgba(76, 153, 199, .85), transparent 45%),
                radial-gradient(ellipse at 80% 85%, rgba(176, 129, 196, .75), transparent 45%),
                linear-gradient(120deg, #a8b9e0, #8eadd1, #a99bce);
            background-attachment: fixed;
            font-family: Arial, Helvetica, sans-serif;
        }

        .auth-page * {
            box-sizing: border-box;
        }

        /* Login Card */
        .auth-card {
            width: 100%;
            max-width: 530px;
            padding: 38px;
            background: #fff;
            border-radius: 11px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, .10);
        }

        /* Logo */
        .auth-logo {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 30px;
        }

        .auth-logo img {
            max-width: 220px;
            max-height: 50px;
            width: auto;
            object-fit: contain;
        }

        /* Heading */
        .auth-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .auth-heading h1 {
            color: #555b63;
            font-size: 27px;
            font-weight: 700;
            line-height: 1.3;
            margin: 0 0 5px;
        }

        .auth-heading p {
            color: #666b72;
            font-size: 15px;
            margin: 0;
        }

        /* Form */
        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .auth-field {
            width: 100%;
        }

        .auth-label {
            display: block;
            color: #50565c;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        /* Input Group */
        .auth-input-group {
            position: relative;
            width: 100%;
        }

        .auth-input-icon {
            position: absolute;
            top: 50%;
            left: 18px;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            color: #747b80;
            pointer-events: none;
        }

        .auth-input {
            width: 100% !important;
            height: 46px !important;
            border: 1px solid #dedede !important;
            border-radius: 10px !important;
            background: #fff !important;
            color: #343a40 !important;
            font-size: 15px !important;
            padding: 10px 48px 10px 52px !important;
            outline: none !important;
            box-shadow: none !important;
            transition: border-color .2s ease;
        }

        .auth-input::placeholder {
            color: #999 !important;
            opacity: 1;
        }

        .auth-input:focus {
            border-color: #2196f3 !important;
            box-shadow: 0 0 0 2px rgba(33, 150, 243, .08) !important;
        }

        /* Password Toggle */
        .auth-password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            padding: 4px;
            color: #777e83;
            cursor: pointer;
            font-size: 17px;
        }

        .auth-password-toggle:hover {
            color: #2196f3;
        }

        /* Remember & Forgot */
        .auth-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .auth-remember {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #343a40;
            font-size: 14px;
            cursor: pointer;
        }

        .auth-remember input {
            width: 19px;
            height: 19px;
            margin: 0;
            accent-color: #2196f3;
            cursor: pointer;
        }

        /* Links */
        .auth-link {
            color: #2196f3;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-link:hover {
            text-decoration: underline;
        }

        /* Login Button */
        .auth-button {
            width: 100%;
            height: 46px;
            border: none;
            border-radius: 9px;
            background: #2196f3;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s ease;
        }

        .auth-button:hover {
            background: #1685df;
        }

        /* Register Link */
        .auth-register {
            text-align: center;
            color: #666b72;
            font-size: 15px;
            margin: 28px 0 0;
        }

        .auth-register a {
            color: #2196f3;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-register a:hover {
            text-decoration: underline;
        }

        /* Session and Validation Messages */
        .auth-page .mt-2,
        .auth-page .mb-4 {
            font-size: 13px;
        }

        .auth-page .mt-2 {
            color: #dc3545;
        }

        /* Footer */
        .auth-footer {
            text-align: center;
            color: rgba(255, 255, 255, .9);
            font-size: 14px;
            margin-top: 20px;
        }

        /* Responsive */
        @media(max-width: 576px) {

            .auth-page {
                padding: 20px 14px;
            }

            .auth-card {
                padding: 28px 20px;
            }

            .auth-heading h1 {
                font-size: 24px;
            }

            .auth-heading p {
                font-size: 13px;
            }

            .auth-options {
                align-items: flex-start;
            }

        }
    </style>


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
