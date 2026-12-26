<x-guest-layout>

<div class="form-heading">
    <div class="eyebrow">Join the community</div>
    <h2>Create your account</h2>
    <p>Get started with a new OrgTrack account. It only takes a minute.</p>
</div>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="field">
        <label for="name">Full name</label>
        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name') }}"
            placeholder="Enter your full name"
            required
            autofocus
            autocomplete="name"
        >
        @error('name')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field">
        <label for="email">Email address</label>
        <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="you@example.com"
            required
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
                placeholder="Create a strong password"
                required
                autocomplete="new-password"
            >
            <button class="toggle-password" type="button" data-toggle-password="password">Show</button>
        </div>
        @error('password')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field">
        <label for="password_confirmation">Confirm password</label>
        <div class="input-wrap">
            <input
                id="password_confirmation"
                class="password-input"
                type="password"
                name="password_confirmation"
                placeholder="Enter your password again"
                required
                autocomplete="new-password"
            >
            <button class="toggle-password" type="button" data-toggle-password="password_confirmation">Show</button>
        </div>
        @error('password_confirmation')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="primary-btn">Create my account &rarr;</button>
</form>

<div class="form-bottom">
    Already registered?
    <a class="text-link" href="{{ route('login') }}">Sign in instead</a>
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
