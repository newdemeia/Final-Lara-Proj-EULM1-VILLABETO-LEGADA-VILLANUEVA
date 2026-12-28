
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>OrgTrack | Organization Management</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v=4">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}?v=4">


    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --ot-green: #176b45;
            --ot-green-dark: #104b33;
            --ot-green-light: #e9f5ee;
            --ot-bg: #f5f7f5;
            --ot-text: #202b25;
            --ot-muted: #78857d;
            --ot-border: #e7ece8;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            color: var(--ot-text);
            background: var(--ot-bg);
        }

        .ot-shell { min-height: 100vh; }

        .ot-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 40;
            display: flex;
            flex-direction: column;
            width: 252px;
            padding: 28px 18px;
            color: #eaf5ed;
            background: linear-gradient(180deg, #153f2e 0%, #103326 100%);
        }

        .ot-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 30px;
            color: white;
            text-decoration: none;
        }

        .ot-brand-mark {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border: 1px solid #4c8768;
            border-radius: 13px;
            background: #245a40;
        }

        .ot-brand-mark svg { width: 24px; height: 24px; }

        .ot-brand-name {
            font: 800 21px 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -.7px;
        }

        .ot-brand-caption {
            margin-top: 3px;
            color: #b6d0bf;
            font-size: 11px;
        }

        .ot-nav-label {
            padding: 8px 12px 12px;
            color: #9fbea9;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .ot-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 3px 0;
            padding: 12px 13px;
            border: 1px solid transparent;
            border-radius: 10px;
            color: #d3e4d9;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background .2s, color .2s;
        }

        .ot-nav-link:hover {
            color: white;
            background: #24543e;
        }

        .ot-nav-link.active {
            color: white;
            border-color: #37694f;
            background: #285b41;
            box-shadow: inset 3px 0 #8bd2a5;
        }

        .ot-nav-link svg { width: 19px; height: 19px; flex-shrink: 0; }

        .ot-sidebar-bottom {
            margin-top: auto;
            padding: 16px 10px 0;
            border-top: 1px solid #315742;
        }

        .ot-sidebar-bottom p {
            margin: 0;
            color: #e8f2eb;
            font-size: 12px;
            font-weight: 600;
        }

        .ot-sidebar-bottom small {
            display: block;
            margin-top: 5px;
            color: #a9c6b3;
            font-size: 11px;
        }

        .ot-main { min-height: 100vh; margin-left: 252px; }

        .ot-topbar {
            position: sticky;
            top: 0;
            z-index: 30;
            display: flex;
            min-height: 76px;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 14px 36px;
            border-bottom: 1px solid var(--ot-border);
            background: rgba(255,255,255,.94);
            backdrop-filter: blur(12px);
        }

        .ot-topbar-title {
            font: 700 15px 'Plus Jakarta Sans', sans-serif;
        }

        .ot-topbar-subtitle {
            margin-top: 4px;
            color: var(--ot-muted);
            font-size: 12px;
        }

        .ot-user {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .ot-avatar {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border-radius: 12px;
            color: var(--ot-green);
            background: var(--ot-green-light);
            font-weight: 800;
        }

        .ot-user-name { font-size: 12px; font-weight: 700; }
        .ot-user-role { margin-top: 3px; color: var(--ot-muted); font-size: 11px; }

        .ot-content { padding: 30px 36px 36px; }

        .ot-content > main { width: 100%; max-width: 1500px; margin: auto; }

        .ot-mobile-brand { display: none; }

        @media (max-width: 900px) {
            .ot-sidebar { width: 215px; padding: 22px 12px; }
            .ot-main { margin-left: 215px; }
            .ot-topbar { padding: 14px 22px; }
            .ot-content { padding: 24px 22px; }
        }

        @media (max-width: 640px) {
            .ot-sidebar {
                position: static;
                width: 100%;
                padding: 14px 16px;
            }

            .ot-brand { padding: 0 4px 14px; }
            .ot-nav-label, .ot-sidebar-bottom { display: none; }

            .ot-nav-list {
                display: flex;
                gap: 6px;
                overflow-x: auto;
                padding-bottom: 2px;
            }

            .ot-nav-link {
                flex-shrink: 0;
                gap: 7px;
                margin: 0;
                padding: 9px 11px;
                font-size: 12px;
            }

            .ot-nav-link svg { width: 16px; height: 16px; }
            .ot-main { margin-left: 0; }
            .ot-topbar { position: static; min-height: 65px; padding: 12px 18px; }
            .ot-content { padding: 20px 15px; }
        }
    </style>
</head>

<body>
<div class="ot-shell">
    @include('layouts.navigation')

    <div class="ot-main">
        <header class="ot-topbar">
            <div>
                <div class="ot-topbar-title">Organization Event Management</div>
                <div class="ot-topbar-subtitle">Your campus activities, organized.</div>
            </div>

            @auth
                <div class="ot-user">
                    <div class="ot-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="ot-user-name">{{ auth()->user()->name }}</div>
                        <div class="ot-user-role">
                            {{ auth()->user()->isAdmin() ? 'LCO Administrator' : (auth()->user()->organization?->org_name ? auth()->user()->organization->org_name.' officer' : 'Not yet assigned') }}
                        </div>
                    </div>
                </div>
            @endauth
        </header>

        <div class="ot-content">
            <main>
                @isset($header)
                    <div class="mb-6">{{ $header }}</div>
                @endisset

                {{ $slot }}
            </main>
        </div>
    </div>
</div>
</body>
</html>
