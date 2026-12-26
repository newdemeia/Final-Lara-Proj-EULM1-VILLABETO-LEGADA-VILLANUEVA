<x-guest-layout>

<div class="form-heading">
    <div class="eyebrow">Welcome back</div>
    <h2>Sign in to OrgTrack</h2>
    <p>Enter your account details to continue to your workspace.</p>
</div>

@if (session('status'))
    <div class="session-message">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="field">
        <label for="email">Email address</label>
        <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="you@example.com"
            required
            autofocus
            autocomplete="username"
        >
        @error('email')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field">
        <label for="password">Password</label>
        <div class="input-wrap">
            <input
                id="password"
                class="password-input"
                type="password"
                name="password"
                placeholder="Enter your password"
                required
                autocomplete="current-password"
            >
            <button class="toggle-password" type="button" data-toggle-password="password">Show</button>
        </div>
        @error('password')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-options">
        <label class="remember" for="remember_me">
            <input id="remember_me" type="checkbox" name="remember">
            Remember me
        </label>

        @if (Route::has('password.request'))
            <a class="text-link" href="{{ route('password.request') }}">Forgot password?</a>
        @endif
    </div>

    <button type="submit" class="primary-btn">Sign in to your account &rarr;</button>
</form>

<div class="form-bottom">
    Don't have an account?
    <a class="text-link" href="{{ route('register') }}">Please create one</a>
</div>

<script>
    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(button.dataset.togglePassword);
            const showPassword = input.type === 'password';

            input.type = showPassword ? 'text' : 'password';
            button.textContent = showPassword ? 'Hide' : 'Show';
        });
    });
</script>
</x-guest-layout>
