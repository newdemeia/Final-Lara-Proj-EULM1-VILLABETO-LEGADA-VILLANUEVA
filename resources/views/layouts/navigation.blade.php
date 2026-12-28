
<aside class="ot-sidebar">
    <a href="{{ route('dashboard') }}" class="ot-brand">
        <span class="ot-brand-mark">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <rect x="3" y="5" width="18" height="16" rx="3"></rect>
                <path d="M7 3v4M17 3v4M3 10h18"></path>
                <path d="m8 15 2.2 2.2L16 12"></path>
            </svg>
        </span>

        <span>
            <span class="ot-brand-name">OrgTrack</span>
            <span class="ot-brand-caption" style="display:block">Campus organization portal</span>
        </span>
    </a>

    <div class="ot-nav-label">WORKSPACE</div>

    <nav class="ot-nav-list" aria-label="Main navigation">
        <a href="{{ route('dashboard') }}"
           class="ot-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="8" height="8" rx="2"></rect>
                <rect x="13" y="3" width="8" height="5" rx="2"></rect>
                <rect x="13" y="10" width="8" height="11" rx="2"></rect>
                <rect x="3" y="13" width="8" height="8" rx="2"></rect>
            </svg>
            Dashboard
        </a>

        @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}"
               class="ot-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3 20 7v5c0 5-3.4 7.8-8 9-4.6-1.2-8-4-8-9V7l8-4Z"></path>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
                Admin Panel
            </a>

            @if (Route::has('organizations.index'))
                <a href="{{ route('organizations.index') }}"
                   class="ot-nav-link {{ request()->routeIs('organizations.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18M5 21V7l7-4 7 4v14M9 10h.01M15 10h.01M9 14h.01M15 14h.01M10 21v-4h4v4"></path>
                    </svg>
                    Organizations
                </a>
            @endif
        @endif


        @if (Route::has('event-proposals.index'))
            <a href="{{ route('event-proposals.index') }}"
               class="ot-nav-link {{ request()->routeIs('event-proposals.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 3h9l3 3v15H6zM14 3v5h5M9 12h6M9 16h6"></path>
                </svg>
                Event Proposals
            </a>
        @endif

```blade
        @if (Route::has('events.index'))
            <a href="{{ route('events.index') }}"
               class="ot-nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                     aria-hidden="true">
                    <rect x="3" y="5" width="18" height="16" rx="3"></rect>
                    <path d="M7 3v4M17 3v4M3 10h18"></path>
                </svg>
                Events
            </a>
        @endif

        @if (Route::has('attendances.index'))
            <a href="{{ route('attendances.index') }}"
               class="ot-nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                     aria-hidden="true">
                    <path d="M8 3v3M16 3v3M4 8h16"></path>
                    <rect x="4" y="5" width="16" height="16" rx="2"></rect>
                    <path d="m8 14 2.5 2.5L16 11"></path>
                </svg>
                Attendance Records
            </a>
        @endif
```

        <a href="{{ route('profile.edit') }}"
           class="ot-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="4"></circle>
                <path d="M4 21v-2a8 8 0 0 1 16 0v2"></path>
            </svg>
            My Profile
        </a>
    </nav>

    <div class="ot-sidebar-bottom">
        <p>{{ auth()->user()->name }}</p>
        <small>{{ auth()->user()->email }}</small>

        <form method="POST" action="{{ route('logout') }}" style="margin-top:14px">
            @csrf
            <button type="submit"
                    style="width:100%;padding:10px 12px;border:1px solid #42664f;border-radius:9px;background:transparent;color:#e5f2e9;text-align:left;font:600 12px 'DM Sans',sans-serif;cursor:pointer">
                Sign out →
            </button>
        </form>
    </div>
</aside>
