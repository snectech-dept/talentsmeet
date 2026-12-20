<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Live Leaderboard - {{ \App\Models\Setting::get('site_name', "SNEC Talents' Meet Edition 03") }}</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/1-01.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Goudy+Bookletter+1911&family=Sorts+Mill+Goudy&family=Josefin+Sans:wght@600;700&family=Open+Sans:wght@600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --ink: #092f49;
            --line: #103952;
            --paper: #eaf7fa;
            --cream: #fffaf0;
            --sand: #ffe6ab;
            --gold: #ffcf65;
            --amber: #F7BD35;
            --teal: #1DB0A8;
            --teal-dark: #14857F;
            --coral: #E14A4E;
            --lime: #8AC025;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
            margin: 0;
            padding: 0;
            background: #eaf7fa;
            color: var(--ink);
            font-family: "Open Sans", sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        body {
            padding: 14px;
            background:
                radial-gradient(ellipse at 78% 12%, rgba(255, 248, 214, 0.72), transparent 34%),
                linear-gradient(180deg, #69bcef 0%, #abe3fc 26%, #e8faff 62%, #fff6d9 88%, #ffe6ab 100%);
            background-attachment: fixed;
        }

        /* Outer Storybook Frame from home_screen */
        .story-frame {
            position: relative;
            min-height: calc(100vh - 28px);
            border: 6px solid var(--line);
            border-radius: 34px;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 82% 8%, rgba(255, 248, 214, 0.78), transparent 28%),
                linear-gradient(180deg, rgba(105, 188, 239, 0.88) 0%, rgba(171, 227, 252, 0.9) 24%, rgba(232, 250, 255, 0.94) 64%, rgba(255, 246, 217, 0.95) 88%, rgba(255, 230, 171, 0.96) 100%);
            box-shadow: 0 18px 40px rgba(9, 47, 73, 0.14);
        }

        /* Subtle paper grain overlay */
        .story-frame::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0.04;
            pointer-events: none;
            z-index: 1;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='175' height='175'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.56' numOctaves='3' stitchTiles='stitch'/%3E%3CfeColorMatrix type='saturate' values='0'/%3E%3C/filter%3E%3Cpath filter='url(%23n)' opacity='.8' d='M0 0H175V175H0Z'/%3E%3C/svg%3E");
        }

        /* Decorative clouds & coastal tideline */
        .sky-cloud {
            position: absolute;
            pointer-events: none;
            z-index: 0;
            opacity: 0.85;
        }

        .sky-cloud-left {
            top: 22px;
            left: 3%;
            width: 240px;
        }

        .sky-cloud-right {
            top: 56px;
            right: 4%;
            width: 190px;
            opacity: 0.68;
        }

        .beach-footer-wave {
            position: relative;
            z-index: 2;
            width: 100%;
            height: 76px;
            margin-top: 24px;
            overflow: hidden;
            pointer-events: none;
        }

        .beach-footer-wave svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .live-inner {
            position: relative;
            z-index: 3;
            max-width: 1220px;
            margin: 0 auto;
            padding: 28px 24px 10px;
        }

        /* Top Hero Header inside frame (no navbar) */
        .story-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 26px;
        }

        .story-brand {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .story-brand-logo {
            background: var(--cream);
            border: 3px solid var(--line);
            border-radius: 18px;
            padding: 8px 14px;
            box-shadow: 0 5px 0 -1px var(--paper), 0 5px 0 2px var(--line);
            flex-shrink: 0;
        }

        .story-brand-logo img {
            height: 46px;
            width: auto;
            display: block;
            object-fit: contain;
        }

        .story-eyebrow {
            font: 700 12px/1.2 "Open Sans", sans-serif;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--teal-dark);
            margin-bottom: 4px;
        }

        .story-title {
            font-family: "Goudy Bookletter 1911", "Sorts Mill Goudy", serif;
            font-weight: 400;
            font-size: clamp(32px, 4.4vw, 54px);
            line-height: 0.96;
            letter-spacing: -0.03em;
            text-transform: uppercase;
            color: var(--ink);
            margin: 0;
        }

        .story-subtitle {
            margin-top: 6px;
            font: 700 11.5px/1.45 "Open Sans", sans-serif;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--line);
            opacity: 0.85;
        }

        /* Signature Pill Buttons & Live Status Badge */
        .story-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .story-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font: 700 13px/1 "Josefin Sans", sans-serif;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--ink);
            background: var(--gold);
            border: 3px solid var(--line);
            border-radius: 999px;
            padding: 11px 22px 9px;
            box-shadow: 0 6px 0 -1px var(--paper), 0 6px 0 2px var(--line);
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .story-pill:hover {
            color: var(--ink);
            transform: translateY(3px);
            box-shadow: 0 3px 0 -1px var(--paper), 0 3px 0 2px var(--line);
        }

        .live-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px 9px;
            border-radius: 999px;
            border: 3px solid var(--line);
            font: 700 12px/1 "Open Sans", sans-serif;
            letter-spacing: 0.11em;
            text-transform: uppercase;
            box-shadow: 0 6px 0 -1px var(--paper), 0 6px 0 2px var(--line);
        }

        .live-status-connected {
            background: #e9fbf4;
            color: #094635;
        }

        .live-status-error {
            background: #ffecec;
            color: #8f1d22;
        }

        .live-status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            border: 2px solid var(--line);
            flex-shrink: 0;
        }

        .live-status-connected .live-status-dot {
            background: #1DB0A8;
            animation: livePulse 1.8s infinite;
        }

        .live-status-error .live-status-dot {
            background: #E14A4E;
        }

        .live-status-time {
            font-weight: 700;
            opacity: 0.78;
            font-size: 11px;
        }

        @keyframes livePulse {
            0% {
                box-shadow: 0 0 0 0 rgba(29, 176, 168, 0.55);
            }
            70% {
                box-shadow: 0 0 0 7px rgba(29, 176, 168, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(29, 176, 168, 0);
            }
        }

        /* ==============================================================
           Storybook Styling for tables.blade.php partial inside container
           ============================================================== */
        #live-leaderboard-container .nav-tabs {
            border-bottom: 0;
            gap: 12px;
            margin-bottom: 1.5rem !important;
        }

        #live-leaderboard-container .nav-tabs .nav-link {
            font-family: "Josefin Sans", sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: var(--ink);
            background: var(--cream);
            border: 3px solid var(--line);
            border-radius: 999px;
            padding: 12px 28px 10px !important;
            box-shadow: 0 6px 0 -1px var(--paper), 0 6px 0 2px var(--line);
            transition: transform 0.2s, box-shadow 0.2s, background 0.2s;
        }

        #live-leaderboard-container .nav-tabs .nav-link:hover {
            transform: translateY(2px);
            box-shadow: 0 4px 0 -1px var(--paper), 0 4px 0 2px var(--line);
        }

        #live-leaderboard-container .nav-tabs .nav-link.active {
            background: var(--gold);
            color: var(--ink);
            border-color: var(--line);
        }

        #live-leaderboard-container .nav-pills {
            gap: 10px !important;
            margin-bottom: 1.5rem !important;
        }

        #live-leaderboard-container .nav-pills .nav-link {
            font-family: "Open Sans", sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--ink);
            background: rgba(255, 250, 240, 0.9);
            border: 2.5px solid var(--line);
            border-radius: 999px;
            padding: 8px 18px !important;
            box-shadow: 0 4px 0 rgba(16, 57, 82, 0.22);
            transition: transform 0.18s, background 0.18s;
        }

        #live-leaderboard-container .nav-pills .nav-link.active {
            background: var(--teal);
            color: #ffffff;
            border-color: var(--line);
            box-shadow: 0 4px 0 var(--line);
        }

        #live-leaderboard-container .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            background: var(--cream) !important;
            border: 3.5px solid var(--line);
            border-radius: 22px !important;
            padding: 14px !important;
            box-shadow: 0 9px 0 -1px var(--paper), 0 9px 0 2px var(--line) !important;
        }

        #live-leaderboard-container .leaderboard-table {
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 14px;
            overflow: hidden;
            border: 2px solid var(--line);
            margin-bottom: 0;
        }

        #live-leaderboard-container .leaderboard-table thead {
            background: var(--line) !important;
            color: var(--cream) !important;
        }

        #live-leaderboard-container .leaderboard-table thead th {
            background: var(--line) !important;
            color: var(--cream) !important;
            font-family: "Open Sans", sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.13em;
            text-transform: uppercase;
            padding: 14px 12px;
            border-bottom: 3px solid var(--line);
        }

        #live-leaderboard-container .leaderboard-table tbody td {
            padding: 13px 12px;
            border-color: rgba(16, 57, 82, 0.14);
            color: var(--ink);
            font-weight: 600;
            font-size: 14.5px;
        }

        #live-leaderboard-container .leaderboard-table tbody tr {
            background: #ffffff;
            transition: background 0.2s, transform 0.2s;
        }

        #live-leaderboard-container .leaderboard-table tbody tr:nth-child(even) {
            background: #f7fcfe;
        }

        #live-leaderboard-container .leaderboard-table tbody tr:hover {
            background: #effaff;
        }

        #live-leaderboard-container .podium-row {
            background: linear-gradient(90deg, #fff5cf 0%, #ffe89e 100%) !important;
            font-weight: 700;
        }

        #live-leaderboard-container .podium-row td:first-child {
            font-size: 20px;
        }

        #live-leaderboard-container .leaderboard-table .text-primary {
            color: var(--teal-dark) !important;
            font-family: "Goudy Bookletter 1911", "Sorts Mill Goudy", serif;
            font-size: 22px !important;
            letter-spacing: 0.02em;
        }

        #live-leaderboard-container .leaderboard-table .badge {
            background: #fffaf0 !important;
            color: var(--ink) !important;
            border: 2px solid var(--line) !important;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 5px 11px;
        }

        #live-leaderboard-container .category-matrix-table th,
        #live-leaderboard-container .category-matrix-table td {
            white-space: nowrap;
        }

        @media (max-width: 760px) {
            body {
                padding: 8px;
            }

            .story-frame {
                min-height: calc(100vh - 16px);
                border-width: 4px;
                border-radius: 22px;
            }

            .live-inner {
                padding: 18px 14px 8px;
            }

            .story-brand {
                gap: 12px;
            }

            .story-brand-logo {
                padding: 6px 10px;
                border-radius: 14px;
            }

            .story-brand-logo img {
                height: 34px;
            }

            .story-subtitle {
                font-size: 10.5px;
                letter-spacing: 0.08em;
            }

            .live-status-pill,
            .story-pill {
                padding: 9px 15px 8px;
                font-size: 11.5px;
            }

            #live-leaderboard-container .nav-tabs .nav-link {
                font-size: 13px;
                padding: 10px 18px 8px !important;
            }

            #live-leaderboard-container .table-responsive {
                padding: 8px !important;
                border-radius: 16px !important;
            }

            #live-leaderboard-container .leaderboard-table thead th {
                font-size: 11px;
                padding: 10px 8px;
            }

            #live-leaderboard-container .leaderboard-table tbody td {
                font-size: 13px;
                padding: 10px 8px;
            }
        }
    </style>
</head>

<body>
    <main class="story-frame" id="live-leaderboard">
        {{-- Decorative Storybook Clouds matching home_screen --}}
        <svg class="sky-cloud sky-cloud-left" viewBox="0 0 300 80" aria-hidden="true">
            <path fill="#ffffff"
                d="M0 79c14-3 26-3 38-10-4-16 10-30 30-26 6-22 42-34 62-16 16-12 42-6 50 14 10-2 18 2 22 8 24 22 66 26 98 30z" />
        </svg>
        <svg class="sky-cloud sky-cloud-right" viewBox="0 0 300 80" aria-hidden="true">
            <path fill="#ffffff"
                d="M0 79c14-3 26-3 38-10-4-16 10-30 30-26 6-22 42-34 62-16 16-12 42-6 50 14 10-2 18 2 22 8 24 22 66 26 98 30z" />
        </svg>

        <div class="live-inner">
            {{-- Plain Page Header (No Navbar) --}}
            <div class="story-header">
                <div class="story-brand">
                    <div class="story-brand-logo">
                        <img src="{{ asset('assets/images/1-01.png') }}" alt="SNEC Talents' Meet">
                    </div>
                    <div>
                        <div class="story-eyebrow">{{ \App\Models\Setting::get('site_name', "SNEC TALENTS' MEET • EDITION 03") }}</div>
                        <h1 class="story-title">Live Leaderboard</h1>
                        <div class="story-subtitle">Real-time standings across institutions, streams &amp; sections</div>
                    </div>
                </div>

                <div class="story-actions">
                    <span id="live-status-badge"
                        class="live-status-pill live-status-connected"
                        role="status" aria-live="polite">
                        <span class="live-status-dot" aria-hidden="true"></span>
                        <span id="live-status-text">Live</span>
                        <span id="live-last-updated" class="live-status-time"></span>
                    </span>

                    <a href="{{ route('leaderboard.download') }}" class="story-pill">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                </div>
            </div>

            <div id="live-leaderboard-container">
                @include('leaderboard.tables')
            </div>
        </div>

        {{-- Decorative Coastal Sand Wave at bottom (No Footer) --}}
        <div class="beach-footer-wave" aria-hidden="true">
            <svg viewBox="0 0 1600 90" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="liveWetSand" x2="0" y2="1">
                        <stop stop-color="#f7ce88" />
                        <stop offset="0.7" stop-color="#ffe6ab" />
                    </linearGradient>
                    <path id="liveTideline"
                        d="M-10 38 Q120 14 260 40 T540 35 T840 34 T1120 29 T1400 42 Q1510 56 1610 26 V95 H-10Z" />
                </defs>
                <use href="#liveTideline" fill="#57d6d5" transform="translate(0 -12)" opacity="0.75" />
                <use href="#liveTideline" fill="url(#liveWetSand)" stroke="#fffdf1" stroke-width="6" />
            </svg>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const apiUrl = @json(route('api.leaderboard', [], false));
            const pollIntervalMs = 5000;
            const requestTimeoutMs = 4500;

            const container = document.getElementById('live-leaderboard-container');
            const statusBadge = document.getElementById('live-status-badge');
            const statusText = document.getElementById('live-status-text');
            const lastUpdatedEl = document.getElementById('live-last-updated');

            let currentHtml = container.innerHTML.trim();
            let inFlight = false;
            let pollTimer = null;

            function formatTime(date) {
                return date.toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
            }

            function setConnectedStatus(date) {
                statusBadge.classList.remove('live-status-error');
                statusBadge.classList.add('live-status-connected');
                statusText.textContent = 'Live';
                lastUpdatedEl.textContent = '• ' + formatTime(date);
            }

            function setErrorStatus() {
                statusBadge.classList.remove('live-status-connected');
                statusBadge.classList.add('live-status-error');
                statusText.textContent = 'Reconnecting…';
            }

            function captureActiveState() {
                const mainActive = container.querySelector('#fullLeaderboardTabs .nav-link.active');
                const instStreamActive = container.querySelector('#fullInstStreamTabs .nav-link.active');
                const catStreamActive = container.querySelector('#fullCatStreamTabs .nav-link.active');

                const scrollPositions = {};
                container.querySelectorAll('.tab-pane[id] .table-responsive').forEach((wrapper) => {
                    const pane = wrapper.closest('.tab-pane[id]');
                    if (pane && wrapper.scrollLeft > 0) {
                        scrollPositions[pane.id] = wrapper.scrollLeft;
                    }
                });

                return {
                    mainTabId: mainActive ? mainActive.id : null,
                    instStreamTabId: instStreamActive ? instStreamActive.id : null,
                    catStreamTabId: catStreamActive ? catStreamActive.id : null,
                    scrollPositions
                };
            }

            function activateTabInGroup(navSelector, contentSelector, buttonId) {
                if (!buttonId) return;
                const nav = container.querySelector(navSelector);
                const content = container.querySelector(contentSelector);
                const targetBtn = container.querySelector('#' + CSS.escape(buttonId));
                if (!nav || !content || !targetBtn) return;

                const targetPaneSelector = targetBtn.getAttribute('data-bs-target');
                const targetPane = targetPaneSelector ? container.querySelector(targetPaneSelector) : null;
                if (!targetPane) return;

                nav.querySelectorAll('.nav-link').forEach((btn) => {
                    btn.classList.remove('active');
                    btn.setAttribute('aria-selected', 'false');
                });
                Array.from(content.children).forEach((pane) => {
                    if (pane.classList.contains('tab-pane')) {
                        pane.classList.remove('show', 'active');
                    }
                });

                targetBtn.classList.add('active');
                targetBtn.setAttribute('aria-selected', 'true');
                targetPane.classList.add('show', 'active');
            }

            function restoreActiveState(state) {
                activateTabInGroup('#fullLeaderboardTabs', '#fullLeaderboardTabsContent', state.mainTabId);
                activateTabInGroup('#fullInstStreamTabs', '#fullInstStreamTabsContent', state.instStreamTabId);
                activateTabInGroup('#fullCatStreamTabs', '#fullCatStreamTabsContent', state.catStreamTabId);

                Object.entries(state.scrollPositions || {}).forEach(([paneId, scrollLeft]) => {
                    const wrapper = container.querySelector('#' + CSS.escape(paneId) + ' .table-responsive');
                    if (wrapper) {
                        wrapper.scrollLeft = scrollLeft;
                    }
                });
            }

            function scheduleNextPoll() {
                if (pollTimer) {
                    clearTimeout(pollTimer);
                }
                pollTimer = setTimeout(fetchLeaderboard, pollIntervalMs);
            }

            async function fetchLeaderboard() {
                if (inFlight) return;
                inFlight = true;

                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), requestTimeoutMs);

                try {
                    const separator = apiUrl.includes('?') ? '&' : '?';
                    const response = await fetch(`${apiUrl}${separator}_=${Date.now()}`, {
                        method: 'GET',
                        cache: 'no-store',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        signal: controller.signal
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}`);
                    }

                    const payload = await response.json();
                    if (typeof payload.html !== 'string') {
                        throw new Error('Invalid leaderboard payload');
                    }

                    const incomingHtml = payload.html.trim();
                    if (incomingHtml !== currentHtml) {
                        const savedState = captureActiveState();
                        container.innerHTML = incomingHtml;
                        restoreActiveState(savedState);
                        currentHtml = incomingHtml;
                    }

                    setConnectedStatus(new Date());
                } catch (err) {
                    // Keep last successful scores visible and retry automatically
                    setErrorStatus();
                } finally {
                    clearTimeout(timeoutId);
                    inFlight = false;
                    scheduleNextPoll();
                }
            }

            setConnectedStatus(new Date());
            scheduleNextPoll();
        });
    </script>
</body>

</html>
