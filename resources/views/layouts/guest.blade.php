<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Account') | OrgTrack</title>
    <meta name="theme-color" content="#153c2d">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v=4">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}?v=4">

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            color: #17251e;
            background: #f5f7f4;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        button, input { font: inherit; }
        .auth-nav {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 4%;
            background: rgba(255, 255, 255, .92);
            border-bottom: 1px solid #e8ede8;
            width: 100%;
        }
        .brand { display: flex; align-items: center; gap: 11px; }
        .brand-mark {
            width: 43px; height: 43px; display: grid; place-items: center;
            color: white; background: #1c523c; border-radius: 13px;
            font-family: 'Manrope', sans-serif; font-size: 20px; font-weight: 800;
        }
        .brand-name { font: 800 22px 'Manrope', sans-serif; letter-spacing: -.8px; }
        .brand-name span { color: #37835b; }
        .nav-link {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            margin-left: auto;
            text-align: right;
            font-size: 14px;
            color: #647168;
            white-space: nowrap;
        }

        .nav-link strong {
            color: #245c40;
        }
        .auth-shell {
            min-height: calc(100vh - 82px); padding: 54px 6%;
            display: flex; align-items: center; justify-content: center;
        }
        .auth-grid {
            width: 100%; max-width: 1040px; display: grid;
            grid-template-columns: 1fr 1fr; overflow: hidden;
            background: white; border: 1px solid #e7ece7;
            border-radius: 25px; box-shadow: 0 22px 65px rgba(26,54,37,.08);
        }
        .auth-aside {
            position: relative; overflow: hidden; padding: 50px 44px;
            background: #153c2d; color: white; min-height: 570px;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .auth-aside:before, .auth-aside:after {
            content: ''; position: absolute; border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%; pointer-events: none;
        }
        .auth-aside:before { width: 390px; height: 390px; right: -180px; top: 70px; }
        .auth-aside:after { width: 290px; height: 290px; right: -130px; top: 120px; }
        .aside-content, .aside-footer, .aside-brand { position: relative; z-index: 1; }
        .aside-brand { display: flex; gap: 10px; align-items: center; font: 800 20px 'Manrope', sans-serif; }
        .aside-brand-mark {
            width: 38px; height: 38px; display: grid; place-items: center;
            border-radius: 12px; background: rgba(255,255,255,.14);
        }
        .eyebrow {
            color: #a8d7b7; text-transform: uppercase; letter-spacing: 2px;
            font-size: 11px; font-weight: 700;
        }
        .aside-content { margin: auto 0; padding: 40px 0; }
        .aside-content h1 {
            font: 800 clamp(32px, 4vw, 43px)/1.15 'Manrope', sans-serif;
            letter-spacing: -1.8px; margin: 16px 0;
        }
        .aside-content p { color: #c2d4c8; font-size: 15px; line-height: 1.85; max-width: 360px; }
        .aside-points { display: grid; gap: 16px; margin-top: 30px; }
        .aside-point { display: flex; gap: 12px; align-items: center; color: #e1eee5; font-size: 13px; }
        .check {
            width: 25px; height: 25px; display: grid; place-items: center;
            border-radius: 50%; background: rgba(153,220,174,.15); color: #b4e8c3;
        }
        .aside-footer { color: #a9c3b1; font-size: 12px; }
        .auth-form { padding: 52px 46px; display: flex; flex-direction: column; justify-content: center; }
        .form-heading { margin-bottom: 28px; }
        .form-heading .eyebrow { color: #38805a; }
        .form-heading h2 { font: 800 31px 'Manrope', sans-serif; letter-spacing: -1px; margin: 10px 0; }
        .form-heading p { color: #748078; font-size: 14px; line-height: 1.7; margin: 0; }
        .field { margin-bottom: 19px; }
        .field label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 8px; color: #34453a; }
        .input-wrap { position: relative; }
        .field input {
            width: 100%; min-height: 49px; padding: 13px 14px;
            border: 1px solid #dce4dc; border-radius: 10px;
            background: #fff; outline: none; color: #17251e;
            transition: border-color .2s, box-shadow .2s;
        }
        .field input:focus { border-color: #39815a; box-shadow: 0 0 0 4px rgba(57,129,90,.11); }
        .field input::placeholder { color: #a1aaa3; }
        .password-input { padding-right: 70px !important; }
        .toggle-password {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            border: 0; background: transparent; color: #477457;
            font-size: 12px; font-weight: 700; cursor: pointer;
        }
        .field-error { color: #c13b3b; font-size: 12px; margin-top: 7px; }
        .session-message {
            padding: 12px 14px; margin-bottom: 18px; border-radius: 10px;
            background: #eaf7ed; color: #23613b; font-size: 13px;
        }
        .form-options { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin: 1px 0 23px; font-size: 12px; }
        .remember { display: flex; align-items: center; gap: 7px; color: #67746a; }
        .remember input { accent-color: #245c40; }
        .text-link { color: #286844; font-weight: 700; }
        .text-link:hover { text-decoration: underline; }
        .primary-btn {
            width: 100%; min-height: 51px; display: inline-flex;
            align-items: center; justify-content: center; border: 0;
            border-radius: 10px; background: #1c523c; color: white;
            font-weight: 700; font-size: 14px; cursor: pointer;
            transition: background .2s, transform .2s;
        }
        .primary-btn:hover { background: #26704d; transform: translateY(-1px); }
        .form-bottom { text-align: center; color: #778179; font-size: 13px; margin-top: 23px; }
        .auth-footnote { margin-top: 23px; text-align: center; color: #a0aaa2; font-size: 11px; }
        @media(max-width: 760px) {
            .auth-nav { height: 70px; padding: 0 5%; }
            .auth-shell { padding: 28px 16px; }
            .auth-grid { max-width: 480px; grid-template-columns: 1fr; border-radius: 19px; }
            .auth-aside { min-height: auto; padding: 27px; }
            .aside-content { padding: 27px 0 18px; }
            .aside-content h1 { font-size: 29px; }
            .aside-content p { font-size: 13px; }
            .aside-points { gap: 11px; margin-top: 20px; }
            .aside-footer { margin-top: 12px; }
            .auth-form { padding: 32px 25px; }
            .form-heading h2 { font-size: 27px; }
        }
        @media(max-width: 380px) {
            .brand-name { font-size: 19px; }
            .nav-link { font-size: 12px; }
            .auth-form { padding: 27px 19px; }
        }
        .brand-logo {
            width: 44px;
            height: 44px;
            object-fit: contain;
            display: block;
            flex-shrink: 0;
        }
    </style>
</head>
<body>
    <header class="auth-nav">
        <a href="{{ url('/') }}" class="brand" aria-label="OrgTrack home">
            <img
                src="{{ asset('images/orgtrack-logo.png') }}"
                alt="OrgTrack Logo"
                class="brand-logo"
            >
            <span class="brand-name">Org<span>Track</span></span>
        </a>

        <a class="nav-link" href="{{ request()->routeIs('login') ? route('register') : route('login') }}">
            {{ request()->routeIs('login') ? 'New to OrgTrack?' : 'Already have an account?' }}
            <strong>{{ request()->routeIs('login') ? 'Create account' : 'Sign in' }}</strong>
        </a>
    </header>
    </header>

    <main class="auth-shell">
        <div class="auth-grid">
            <aside class="auth-aside">
                <div class="aside-brand">
 <div class="aside-brand">
                    <img
                        src="{{ asset('images/orgtrack-logo.png') }}"
                        alt="OrgTrack Logo"
                        class="brand-logo"
                    >
                    <span>OrgTrack</span>
                </div>
                    <span>OrgTrack</span>
                </div>

                <div class="aside-content">
                    <div class="eyebrow">Your campus. Connected.</div>
                    <h1>Make every organization moment count.</h1>
                    <p>Bring members, events, and attendance together in one organized space built for your campus community.</p>

                    <div class="aside-points">
                        <div class="aside-point"><span class="check">✓</span> Keep member records organized</div>
                        <div class="aside-point"><span class="check">✓</span> Coordinate events with confidence</div>
                        <div class="aside-point"><span class="check">✓</span> Track attendance more easily</div>
                    </div>
                </div>

                <div class="aside-footer">© {{ date('Y') }} OrgTrack · Organization Management System</div>
            </aside>

            <section class="auth-form">
                {{ $slot }}
                <div class="auth-footnote">Secure access for your organization community.</div>
            </section>
        </div>
    </main>
</body>
</html>
