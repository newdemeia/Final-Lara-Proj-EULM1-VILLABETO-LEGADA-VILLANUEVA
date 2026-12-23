
<x-app-layout>
    <style>
        .dash-page {
            width: 100%;
            color: #1d3026;
            font-family: 'DM Sans', sans-serif;
        }

        .dash-page * { box-sizing: border-box; }

        .dash-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            margin-bottom: 30px;
        }

        .dash-eyebrow {
            margin: 0 0 9px;
            color: #23754b;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.8px;
        }

        .dash-title {
            margin: 0;
            color: #193d2b;
            font: 800 clamp(25px, 3vw, 34px)/1.25 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -1.2px;
        }

        .dash-description {
            margin: 9px 0 0;
            color: #758278;
            font-size: 14px;
            line-height: 1.7;
        }

        .dash-account {
            display: inline-flex;
            flex-shrink: 0;
            align-items: center;
            gap: 9px;
            padding: 11px 15px;
            border: 1px solid #dce9df;
            border-radius: 12px;
            color: #285d3e;
            background: #fff;
            font-size: 12px;
            font-weight: 700;
        }

        .dash-account-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #2c9b61;
            box-shadow: 0 0 0 4px #e6f5eb;
        }

        .dash-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }

        .dash-card {
            min-width: 0;
            padding: 22px;
            border: 1px solid #e4ebe5;
            border-radius: 17px;
            background: #fff;
            box-shadow: 0 3px 12px rgba(27, 60, 40, .025);
            transition: transform .2s, box-shadow .2s;
        }

        .dash-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(27, 60, 40, .07);
        }

        .dash-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .dash-card-label {
            margin: 0;
            color: #66776b;
            font-size: 13px;
            font-weight: 600;
        }

        .dash-card-icon {
            display: grid;
            width: 45px;
            height: 45px;
            flex: 0 0 45px;
            place-items: center;
            border-radius: 13px;
        }

        .dash-card-icon svg {
            width: 22px;
            height: 22px;
        }

        .dash-green { color: #24744a; background: #e8f5ec; }
        .dash-blue { color: #3868ad; background: #eaf1fd; }
        .dash-orange { color: #b77825; background: #fff3df; }
        .dash-purple { color: #8056ac; background: #f3ebfc; }

        .dash-card-number {
            margin: 21px 0 5px;
            color: #193d2b;
            font: 800 34px/1.1 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -1px;
        }

        .dash-card-foot {
            margin: 0;
            color: #87938a;
            font-size: 12px;
            line-height: 1.6;
        }

        .dash-panels {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(280px, 1fr);
            gap: 20px;
            margin-top: 25px;
            align-items: stretch;
        }

        .dash-panel {
            min-width: 0;
            padding: 24px;
            border: 1px solid #e4ebe5;
            border-radius: 17px;
            background: #fff;
            box-shadow: 0 3px 12px rgba(27, 60, 40, .025);
        }

        .dash-panel-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 22px;
        }

        .dash-panel-title {
            margin: 0;
            color: #203d2c;
            font: 700 17px 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -.4px;
        }

        .dash-panel-description {
            margin: 7px 0 0;
            color: #87938a;
            font-size: 12px;
            line-height: 1.6;
        }

        .dash-period {
            flex-shrink: 0;
            padding: 8px 10px;
            border-radius: 9px;
            color: #26744b;
            background: #edf7ef;
            font-size: 11px;
            font-weight: 700;
        }

        .dash-chart-wrap {
            position: relative;
            width: 100%;
            height: 285px;
        }

        .dash-event-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .dash-event {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 14px;
            border: 1px solid #edf0ed;
            border-radius: 12px;
            background: #fff;
        }

        .dash-event-date {
            display: flex;
            width: 49px;
            min-width: 49px;
            min-height: 56px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            color: #26744b;
            background: #edf7ef;
        }

        .dash-event-month {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .dash-event-day {
            margin-top: 2px;
            font: 800 19px 'Plus Jakarta Sans', sans-serif;
        }

        .dash-event-info { min-width: 0; }

        .dash-event-name {
            margin: 2px 0 5px;
            overflow-wrap: anywhere;
            color: #2b4032;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.5;
        }

        .dash-event-venue {
            margin: 0;
            overflow-wrap: anywhere;
            color: #87938a;
            font-size: 11px;
            line-height: 1.5;
        }

        .dash-event-time {
            margin: 7px 0 0;
            color: #26744b;
            font-size: 11px;
            font-weight: 600;
        }

        .dash-empty {
            padding: 30px 18px;
            border: 1px dashed #dce7de;
            border-radius: 13px;
            background: #f9fbf9;
            text-align: center;
        }

        .dash-empty-icon {
            display: grid;
            width: 48px;
            height: 48px;
            margin: 0 auto 13px;
            place-items: center;
            border-radius: 14px;
            color: #26744b;
            background: #e8f5ec;
        }

        .dash-empty-icon svg { width: 23px; height: 23px; }

        .dash-empty-title {
            margin: 0;
            color: #304b39;
            font-size: 13px;
            font-weight: 700;
        }

        .dash-empty-text {
            margin: 7px 0 0;
            color: #87938a;
            font-size: 12px;
            line-height: 1.7;
        }

        .dash-quick {
            margin-top: 25px;
            padding: 24px;
            border: 1px solid #e4ebe5;
            border-radius: 17px;
            background: #fff;
        }

        .dash-quick-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }

        .dash-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 42px;
            padding: 0 16px;
            border: 1px solid #dce7de;
            border-radius: 10px;
            color: #315640;
            background: #fff;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s, border-color .2s;
        }

        .dash-action:hover {
            border-color: #a8cbb3;
            background: #f1f8f3;
        }

        .dash-action-primary {
            border-color: #1d7047;
            color: #fff;
            background: #1d7047;
        }

        .dash-action-primary:hover {
            border-color: #155536;
            color: #fff;
            background: #155536;
        }

        .dash-action svg { width: 16px; height: 16px; }

        .dash-footer {
            padding: 26px 0 4px;
            color: #96a198;
            font-size: 11px;
            text-align: center;
        }

        @media (max-width: 1200px) {
            .dash-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .dash-panels { grid-template-columns: minmax(0, 1.3fr) minmax(250px, 1fr); }
        }

        @media (max-width: 850px) {
            .dash-panels { grid-template-columns: minmax(0, 1fr); }
            .dash-chart-wrap { height: 260px; }
        }

        @media (max-width: 540px) {
            .dash-heading { align-items: flex-start; flex-direction: column; }
            .dash-title { font-size: 27px; }
            .dash-stats { grid-template-columns: minmax(0, 1fr); gap: 12px; }
            .dash-card { padding: 19px; }
            .dash-card-number { margin-top: 15px; }
            .dash-panel, .dash-quick { padding: 18px; }
            .dash-panel-heading { flex-direction: column; }
            .dash-period { align-self: flex-start; }
            .dash-chart-wrap { height: 230px; }
            .dash-quick-links { flex-direction: column; }
            .dash-action { width: 100%; }
        }
    </style>

    <div class="dash-page">
        <section class="dash-heading">
            <div>
                <p class="dash-eyebrow">YOUR ORGANIZATION WORKSPACE</p>
                <h1 class="dash-title">Welcome back, {{ auth()->user()->name }}.</h1>
                <p class="dash-description">
                    Here's an overview of your campus organizations and activities.
                </p>
            </div>

            {{ auth()->user()->isAdmin() ? 'Administrator' : '' }}
        </section>

        <section class="dash-stats" aria-label="System statistics">
            <article class="dash-card">
                <div class="dash-card-top">
                    <p class="dash-card-label">Organizations</p>
                    <span class="dash-card-icon dash-green">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 21h18M5 21V7l7-4 7 4v14M9 10h.01M15 10h.01M9 14h.01M15 14h.01M10 21v-4h4v4"/>
                        </svg>
                    </span>
                </div>
                <p class="dash-card-number">{{ number_format($organizationsCount) }}</p>
                <p class="dash-card-foot">Registered campus organizations</p>
            </article>

            <article class="dash-card">
                <div class="dash-card-top">
                    <p class="dash-card-label">Total Events</p>
                    <span class="dash-card-icon dash-blue">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path d="M16 3v4M8 3v4M3 10h18M8 14h3M8 17h6"/>
                        </svg>
                    </span>
                </div>
                <p class="dash-card-number">{{ number_format($eventsCount) }}</p>
                <p class="dash-card-foot">Events recorded in OrgTrack</p>
            </article>

            <article class="dash-card">
                <div class="dash-card-top">
                    <p class="dash-card-label">Attendance Records</p>
                    <span class="dash-card-icon dash-orange">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="m8 12 2.5 2.5L16 9"/>
                        </svg>
                    </span>
                </div>
                <p class="dash-card-number">{{ number_format($attendanceCount) }}</p>
                <p class="dash-card-foot">Recorded attendance entries</p>
            </article>

            <article class="dash-card">
                <div class="dash-card-top">
                    <p class="dash-card-label">Pending Proposals</p>
                    <span class="dash-card-icon dash-purple">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                        </svg>
                    </span>
                </div>
                <p class="dash-card-number">{{ number_format($pendingProposalCount) }}</p>
                <p class="dash-card-foot">Proposals awaiting review</p>
            </article>
        </section>

        <section class="dash-panels">
            <article class="dash-panel">
                <div class="dash-panel-heading">
                    <div>
                        <h2 class="dash-panel-title">Event overview</h2>
                        <p class="dash-panel-description">
                            Monthly event activity across the last six months.
                        </p>
                    </div>
                    <span class="dash-period">Last 6 months</span>
                </div>

                <div class="dash-chart-wrap">
                    <canvas id="eventsChart"
                            role="img"
                            aria-label="Bar chart showing the number of events per month"></canvas>
                </div>
            </article>

            <article class="dash-panel">
                <div class="dash-panel-heading">
                    <div>
                        <h2 class="dash-panel-title">Upcoming events</h2>
                        <p class="dash-panel-description">Your next scheduled activities.</p>
                    </div>
                </div>

                <div class="dash-event-list">
                    @forelse ($upcomingEvents as $event)
                        <div class="dash-event">
                            <div class="dash-event-date">
                                <span class="dash-event-month">
                                    {{ \Illuminate\Support\Carbon::parse($event->start_at)->format('M') }}
                                </span>
                                <span class="dash-event-day">
                                    {{ \Illuminate\Support\Carbon::parse($event->start_at)->format('d') }}
                                </span>
                            </div>

                            <div class="dash-event-info">
                                <p class="dash-event-name">{{ $event->title }}</p>
                                <p class="dash-event-venue">{{ $event->venue ?: 'Venue to be announced' }}</p>
                                <p class="dash-event-time">
                                    {{ \Illuminate\Support\Carbon::parse($event->start_at)->format('g:i A') }}
                                    ·
                                    {{ \Illuminate\Support\Carbon::parse($event->start_at)->format('Y') }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="dash-empty">
                            <span class="dash-empty-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                                    <path d="M16 3v4M8 3v4M3 10h18M8 14h.01M12 14h.01M16 14h.01"/>
                                </svg>
                            </span>
                            <p class="dash-empty-title">Nothing scheduled yet</p>
                            <p class="dash-empty-text">
                                Upcoming activities will appear here once events are recorded.
                            </p>
                        </div>
                    @endforelse
                </div>
            </article>
        </section>

        <section class="dash-quick">
            <div>
                <h2 class="dash-panel-title">Quick access</h2>
                <p class="dash-panel-description">
                    Jump to the sections available to your account.
                </p>
            </div>

            <div class="dash-quick-links">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="dash-action dash-action-primary">
                        Admin panel →
                    </a>

                    @if (Route::has('organizations.index'))
                        <a href="{{ route('organizations.index') }}" class="dash-action">
                            Manage organizations →
                        </a>
                    @endif
                @endif

                <a href="{{ route('profile.edit') }}" class="dash-action">
                    My profile →
                </a>
            </div>
        </section>

        <footer class="dash-footer">
            OrgTrack · Campus Organization Event Management System
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (() => {
            const canvas = document.getElementById('eventsChart');

            if (!canvas || typeof Chart === 'undefined') {
                return;
            }

            const labels = @json($chartLabels);
            const values = @json($chartData);

            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label: 'Events',
                        data: values,
                        backgroundColor: '#39865a',
                        hoverBackgroundColor: '#1d7047',
                        borderRadius: 7,
                        borderSkipped: false,
                        maxBarThickness: 38
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#183d2b',
                            padding: 12,
                            displayColors: false,
                            callbacks: {
                                label: context => `${context.parsed.y} event${context.parsed.y === 1 ? '' : 's'}`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0, padding: 10 },
                            border: { display: false },
                            grid: { color: '#edf1ed', drawTicks: false }
                        },
                        x: {
                            ticks: { maxRotation: 0, minRotation: 0 },
                            border: { display: false },
                            grid: { display: false }
                        }
                    }
                }
            });
        })();
    </script>
</x-app-layout>
