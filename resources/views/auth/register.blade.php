
<x-guest-layout>

    <!-- Registration Heading -->
    <h1 class="auth-title">
        Create Your Account
    </h1>

    <p class="auth-subtitle">
        Join Sumiram Sai Realtors today
    </p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label
                for="name"
                :value="__('Name')"
                class="auth-label"
            />

            <x-text-input
                id="name"
                class="auth-input mt-1"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
                placeholder="Enter your full name"
            />

            <x-input-error
                :messages="$errors->get('name')"
                class="mt-2"
            />
        </div>

        <!-- Email Address -->
        <div class="auth-field">
            <x-input-label
                for="email"
                :value="__('Email Address')"
                class="auth-label"
            />

            <x-text-input
                id="email"
                class="auth-input mt-1"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
                placeholder="Enter your email address"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />
        </div>

        <!-- Password -->
        <div class="auth-field">
            <x-input-label
                for="password"
                :value="__('Password')"
                class="auth-label"
            />

            <x-text-input
                id="password"
                class="auth-input mt-1"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Enter your password"
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />
        </div>

        <!-- Confirm Password -->
        <div class="auth-field">
            <x-input-label
                for="password_confirmation"
                :value="__('Confirm Password')"
                class="auth-label"
            />

            <x-text-input
                id="password_confirmation"
                class="auth-input mt-1"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Confirm your password"
            />

            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="mt-2"
            />
        </div>

        <!-- Form Actions -->
        <div class="auth-actions">

            <a
                href="{{ route('login') }}"
                class="auth-link"
            >
                Already registered? Login
            </a>

            <x-primary-button class="auth-button">
                {{ __('Register') }}
            </x-primary-button>

        </div>

    </form>

</x-guest-layout>
