<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#153c2d">

    <title>OrgTrack — Your Campus, Connected</title>
    <meta name="description" content="OrgTrack helps school organizations manage members, events, and attendance in one place.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin: 0; color: #17251e; background: #fff; font-family: 'DM Sans', sans-serif; }
        a { color: inherit; text-decoration: none; }
        .container { width: min(1160px, 90%); margin: 0 auto; }
        .navbar { height: 82px; display: flex; align-items: center; background: white; border-bottom: 1px solid #edf0ec; }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; gap: 24px; }
        .brand { display: flex; align-items: center; gap: 11px; }
        .brand-mark { width: 43px; height: 43px; display: grid; place-items: center; border-radius: 13px; background: #1c523c; color: white; font: 800 20px 'Manrope', sans-serif; }
        .brand-name { font: 800 22px 'Manrope', sans-serif; letter-spacing: -.8px; }
        .brand-name span { color: #37835b; }
        .nav-links { display: flex; align-items: center; gap: 31px; color: #647168; font-size: 14px; }
        .nav-links a:hover { color: #1c523c; }
        .nav-actions { display: flex; align-items: center; gap: 18px; font-size: 14px; font-weight: 700; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 9px; min-height: 46px; padding: 0 21px; border-radius: 9px; font-weight: 700; font-size: 14px; transition: .2s ease; }
        .btn-primary { background: #1c523c; color: white; box-shadow: 0 7px 16px rgba(28,82,60,.12); }
        .btn-primary:hover { background: #26704d; transform: translateY(-1px); }
        .btn-outline { border: 1px solid #dce5dc; color: #284c36; background: white; }
        .btn-outline:hover { background: #f5f8f4; }
.brand-logo {
    width: 44px;
    height: 44px;
    object-fit: contain;
    display: block;
    flex-shrink: 0;
}

.hero {
    overflow: hidden;
    position: relative;
    isolation: isolate;
    padding: 82px 0 90px;

    background:
        linear-gradient(
            90deg,
            rgba(235, 245, 235, 0.72) 0%,
            rgba(235, 245, 235, 0.56) 45%,
            rgba(235, 245, 235, 0.30) 100%
        ),
        url('/images/campus-background.webp') center center / cover no-repeat;
}

.hero:before {
    content: '';
    position: absolute;
    inset: 0;
    z-index: -1;

    background: linear-gradient(
        180deg,
        rgba(255, 255, 255, 0.02) 0%,
        rgba(21, 60, 45, 0.12) 100%
    );

    pointer-events: none;
}


.hero:after {
    content: '';
    position: absolute;
    width: 330px;
    height: 330px;
    right: -135px;
    top: -135px;
    border: 1px solid rgba(28, 82, 60, 0.18);
    border-radius: 50%;
    pointer-events: none;
}

        .hero-grid { position: relative; z-index: 1; display: grid; grid-template-columns: 1.05fr .95fr; gap: 70px; align-items: center; }
        .eyebrow { display: inline-flex; align-items: center; gap: 9px; color: #31724e; background: #e4f0e4; padding: 9px 13px; border-radius: 100px; text-transform: uppercase; font-size: 11px; font-weight: 800; letter-spacing: 1.2px; }
        .eyebrow-dot { width: 7px; height: 7px; border-radius: 50%; background: #37835b; }
        h1, h2, h3 { font-family: 'Manrope', sans-serif; }
        .hero h1 { max-width: 610px; margin: 22px 0 18px; font-size: clamp(42px, 5.2vw, 67px); line-height: 1.08; letter-spacing: -3px; font-weight: 800; }
        .hero h1 span { color: #37835b; }
        .hero-copy { max-width: 520px; color: #000502; font-size: 16px; line-height: 1.9; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 13px; margin-top: 30px; }
        .hero-note { display: flex; align-items: center; gap: 10px; color: #000502; font-size: 12px; margin-top: 24px; }
        .hero-note strong { color: #395642; }
        .dashboard-preview { background: white; border: 1px solid #e1e9df; border-radius: 20px; padding: 23px; box-shadow: 0 28px 65px rgba(26,54,37,.11); transform: rotate(1deg); }
        .preview-top { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding-bottom: 20px; border-bottom: 1px solid #edf0ec; }
        .preview-title { font: 800 15px 'Manrope', sans-serif; }
        .preview-tag { color: #2d774c; background: #e8f5e9; padding: 7px 10px; border-radius: 8px; font-size: 10px; font-weight: 800; }
        .preview-greeting { margin: 22px 0 16px; }
        .preview-greeting small { color: #8b958d; font-size: 11px; }
        .preview-greeting h3 { font-size: 22px; margin: 6px 0; letter-spacing: -.7px; }
        .preview-greeting p { color: #7d887f; font-size: 12px; margin: 0; }
        .preview-stats { display: grid; grid-template-columns: repeat(3,1fr); gap: 10px; }
        .stat { background: #f6f8f5; padding: 14px 11px; border-radius: 12px; }
        .stat-icon { width: 30px; height: 30px; display: grid; place-items: center; border-radius: 9px; background: #e4f0e4; color: #2b7049; font-weight: 800; }
        .stat strong { display: block; font: 800 22px 'Manrope', sans-serif; margin-top: 12px; }
        .stat span { display: block; color: #788379; font-size: 10px; margin-top: 3px; }
        .preview-event { margin-top: 17px; padding: 15px; display: flex; align-items: center; gap: 12px; border: 1px solid #edf0ec; border-radius: 12px; }
        .event-date { text-align: center; padding: 9px 11px; background: #e7f2e5; color: #2e7149; border-radius: 9px; font-weight: 800; font-size: 11px; }
        .event-date strong { display: block; font-size: 18px; }
        .event-info { flex: 1; }
        .event-info strong { display: block; font-size: 12px; }
        .event-info span { display: block; color: #89928b; font-size: 10px; margin-top: 4px; }
        .event-status { font-size: 10px; font-weight: 700; color: #2e7149; }
        .section { padding: 88px 0; }
        .section-heading { text-align: center; max-width: 650px; margin: 0 auto 43px; }
        .section-heading .eyebrow { margin-bottom: 13px; }
        .section-heading h2 { font-size: clamp(30px, 4vw, 42px); line-height: 1.2; letter-spacing: -1.6px; margin: 0 0 14px; }
        .section-heading p { color: #718076; font-size: 15px; line-height: 1.8; margin: 0; }
        .feature-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 21px; }
        .feature-card { border: 1px solid #e7ece6; border-radius: 17px; padding: 28px; background: white; transition: .2s ease; }
        .feature-card:hover { transform: translateY(-4px); border-color: #c8ddc9; box-shadow: 0 15px 35px rgba(26,54,37,.06); }
        .feature-icon { width: 49px; height: 49px; display: grid; place-items: center; background: #e9f3e7; color: #286a45; border-radius: 14px; font-size: 22px; font-weight: 800; }
        .feature-card h3 { font-size: 19px; margin: 22px 0 10px; }
        .feature-card p { color: #758178; font-size: 14px; line-height: 1.8; margin: 0; }
        .workflow { background: #f4f7f2; }
        .steps { display: grid; grid-template-columns: repeat(3,1fr); gap: 26px; }
        .step { padding: 25px; border-top: 2px solid #d8e6d7; }
        .step-number { color: #3b8056; font: 800 13px 'Manrope', sans-serif; letter-spacing: 1px; }
        .step h3 { margin: 15px 0 9px; font-size: 19px; }
        .step p { color: #748077; font-size: 14px; line-height: 1.8; }
        .cta { padding: 72px 0; }
        .cta-panel { background: #153c2d; border-radius: 22px; padding: 48px; display: flex; align-items: center; justify-content: space-between; gap: 30px; color: white; }
        .cta-panel h2 { font-size: clamp(27px, 4vw, 38px); letter-spacing: -1.2px; margin: 0 0 10px; }
        .cta-panel p { color: #c2d4c8; line-height: 1.8; font-size: 14px; margin: 0; max-width: 580px; }
        .cta-panel .btn { background: white; color: #1c523c; white-space: nowrap; }
        .footer { border-top: 1px solid #e8ede8; padding: 25px 0; }
        .footer-inner { display: flex; justify-content: space-between; align-items: center; gap: 18px; color: #849087; font-size: 12px; }
        .footer-links { display: flex; gap: 20px; }
        @media(max-width: 900px) {
            .nav-links { display: none; }
            .hero { padding: 60px 0; }
            .hero-grid { grid-template-columns: 1fr; gap: 45px; }
            .dashboard-preview { max-width: 560px; width: 100%; margin: 0 auto; transform: none; }
            .feature-grid { gap: 13px; }
            .feature-card { padding: 21px; }
            .hero {background-position: center; padding: 60px 0;
}
        }
        @media(max-width: 650px) {
            .navbar { height: 72px; }
            .nav-actions { gap: 12px; }
            .nav-actions .btn { min-height: 40px; padding: 0 13px; }
            .brand-name { font-size: 20px; }
            .hero h1 { letter-spacing: -2px; }
            .hero-copy { font-size: 14px; }
            .feature-grid, .steps { grid-template-columns: 1fr; }
            .section { padding: 64px 0; }
            .section-heading { margin-bottom: 30px; }
            .cta { padding: 45px 0; }
            .cta-panel { padding: 30px 24px; align-items: flex-start; flex-direction: column; }
            .footer-inner { flex-direction: column; text-align: center; }
            .preview-stats { gap: 7px; }
            .stat { padding: 11px 8px; }
            .stat strong { font-size: 19px; }
            .event-status { display: none; }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="container nav-inner">
            <a href="{{ url('/') }}" class="brand">
    <img
        src="{{ asset('images/orgtrack-logo.png') }}"
        alt="OrgTrack Logo"
        class="brand-logo"
    >
    <span class="brand-name">Org<span>Track</span></span>
</a>

            <nav class="nav-links" aria-label="Main navigation">
                <a href="#features">Features</a>
                <a href="#workflow">How it works</a>
                <a href="#about">About OrgTrack</a>
            </nav>

            <div class="nav-actions">
                @auth
                    <a class="btn btn-primary" href="{{ route('dashboard') }}">Go to dashboard &rarr;</a>
                @else
                    <a href="{{ route('login') }}">Sign in</a>
                    <a class="btn btn-primary" href="{{ route('register') }}">Get started &rarr;</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-grid">
                <div>
                    <div class="eyebrow"><span class="eyebrow-dot"></span> Organization management</div>
                    <h1>Your campus.<br>Your organizations.<br><span>One connected space.</span></h1>
                    <p class="hero-copy">
                        OrgTrack helps school organizations stay organized with a central place for member records, events, and attendance. Spend less time managing details and more time building your campus community.
                    </p>

                    <div class="hero-actions">
                        @auth
                            <a class="btn btn-primary" href="{{ route('dashboard') }}">Open dashboard &rarr;</a>
                        @else
                            <a class="btn btn-primary" href="{{ route('register') }}">Create your account &rarr;</a>
                            <a class="btn btn-outline" href="{{ route('login') }}">I already have an account</a>
                        @endauth
                    </div>

                    <div class="hero-note">
                        <strong>Simple.</strong> Organized. Connected.
                        <span>·</span>
                        Built for campus organizations
                    </div>
                </div>

                <div class="dashboard-preview" aria-label="Illustrative OrgTrackdashboard preview">
                    <div class="preview-top">
                        <div class="preview-title">OrgTrack Overview</div>
                        <span class="preview-tag">WORKSPACE PREVIEW</span>
                    </div>

                    <div class="preview-greeting">
                        <small>YOUR ORGANIZATION AT A GLANCE</small>
<h3>Everything in sync.</h3>
                        <p>A simple view of the things that keep your group moving.</p>
                    </div>

                    <div class="preview-stats">
                        <div class="stat">
                            <div class="stat-icon">M</div>
                            <strong>Members</strong>
                            <span>Member records</span>
                        </div>
                        <div class="stat">
                            <div class="stat-icon">E</div>
                            <strong>Events</strong>
                            <span>Planned activities</span>
                        </div>
                        <div class="stat">
                            <div class="stat-icon">A</div>
                            <strong>Attendance</strong>
                            <span>Participation</span>
                        </div>
                    </div>

                    <div class="preview-event">
                        <div class="event-date"><strong>01</strong> EVENT</div>
                        <div class="event-info">
                            <strong>Plan your next activity</strong>
                            <span>Keep event information organized in one place.</span>
                        </div>
                        <div class="event-status">ORGANIZED</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="features">
            <div class="container">
<div class="section-heading">
                    <div class="eyebrow">One platform, three modules</div>
                    <h2>Everything your organization needs to stay in sync.</h2>
                    <p>Keep essential organization information in one place with clear, connected modules designed to simplify everyday management.</p>
                </div>
                    <p>Keep essential organization information in one place with clear, connected modules designed to simplify everyday management.</p>
                </div>

                <div class="feature-grid">
                    <article class="feature-card">
                        <div class="feature-icon">01</div>
                        <h3>Member Management</h3>
                        <p>Maintain member information, keep records consistent, and find the details you need without searching through scattered files.</p>
                    </article>

                    <article class="feature-card">
                        <div class="feature-icon">02</div>
                        <h3>Event Management</h3>
                        <p>Organize activities with clear event details, schedules, and information your organization can refer to when planning.</p>
                    </article>

                    <article class="feature-card">
                        <div class="feature-icon">03</div>
                        <h3>Attendance Tracking</h3>
                        <p>Record participation and connect attendance entries to events, helping your team maintain organized records.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="section workflow" id="workflow">
            <div class="container">
                <div class="section-heading">
                    <div class="eyebrow">A clearer workflow</div>
                    <h2>Less scattered information. More organized work.</h2>
                    <p>OrgTrack brings the core tasks of managing a school organization into one easy-to-follow workflow.</p>
                </div>

                <div class="steps">
                    <article class="step">
                        <div class="step-number">STEP 01</div>
                        <h3>Sign in securely</h3>
                        <p>Access your workspace through your account and the permissions assigned to your role.</p>
                    </article>

                    <article class="step">
                        <div class="step-number">STEP 02</div>
                        <h3>Manage your records</h3>
                        <p>Work with member and event information using dedicated management pages.</p>
                    </article>

                    <article class="step">
                        <div class="step-number">STEP 03</div>
                        <h3>Keep attendance organized</h3>
                        <p>Maintain participation records associated with the activities your organization conducts.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="cta" id="about">
            <div class="container">
                <div class="cta-panel">
                    <div>
                        <h2>Ready to bring your organization together?</h2>
                        <p>Start with OrgTrack and build a more organized way to manage your campus organization's information.</p>
                    </div>
                    @auth
                        <a class="btn" href="{{ route('dashboard') }}">Go to dashboard &rarr;</a>
                    @else
                        <a class="btn" href="{{ route('register') }}">Get started with OrgTrack &rarr;</a>
                    @endauth
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container footer-inner">
            <a href="{{ url('/') }}" class="brand">
    <img
        src="{{ asset('images/orgtrack-logo.png') }}"
        alt="OrgTrack Logo"
        class="brand-logo"
    >
    <span class="brand-name">Org<span>Track</span></span>
</a>
            <div>© {{ date('Y') }} OrgTrack. Organization Management System.</div>
            <div class="footer-links">
                <a href="{{ route('login') }}">Sign in</a>
                <a href="{{ route('register') }}">Register</a>
            </div>
        </div>
    </footer>
</body>
</html>
