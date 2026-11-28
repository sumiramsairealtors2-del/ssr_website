<x-guest-layout>

    <!-- Heading -->
    <h1 class="auth-title">
        Welcome Back
    </h1>

    <p class="auth-subtitle">
        Login to your account
    </p>

    <!-- Session Status -->
    <x-auth-session-status
        class="mb-4"
        :status="session('status')"
    />

    <!-- Login Form -->
    <form method="POST" action="{{ route('login') }}">

        @csrf

        <!-- Email Address -->
        <div class="auth-field">

            <label for="email" class="auth-label">
                Email Address
            </label>

            <input
                id="email"
                class="auth-input"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
            >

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

            <input
                id="password"
                class="auth-input"
                type="password"
                name="password"
                required
                autocomplete="current-password"
            >

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />

        </div>

        <!-- Remember Me -->
        <div class="auth-field">

            <label for="remember_me" class="auth-remember">

                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                >

                <span>
                    Remember me
                </span>

            </label>

        </div>

        <!-- Form Actions -->
        <div class="auth-actions">

            @if (Route::has('password.request'))

                <a
                    class="auth-link"
                    href="{{ route('password.request') }}"
                >
                    Forgot your password?
                </a>

            @endif

            <button type="submit" class="auth-button">
                Log in
            </button>

        </div>

    </form>

</x-guest-layout>