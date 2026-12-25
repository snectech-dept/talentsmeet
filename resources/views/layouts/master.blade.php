<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', $settings['site_name'] ?? "SNEC Talents' Meet • Edition 03")</title>
    <link rel="icon" type="image/png"
        href="{{ !empty($settings['favicon']) ? asset('storage/' . $settings['favicon']) : asset('assets/images/1-01.png') }}">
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
            padding: 10px;
            background:
                radial-gradient(ellipse at 78% 12%, rgba(255, 248, 214, 0.72), transparent 34%),
                linear-gradient(180deg, #69bcef 0%, #abe3fc 26%, #e8faff 62%, #fff6d9 88%, #ffe6ab 100%);
            background-attachment: fixed;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* Outer Storybook Frame matching home_screen.blade.php */
        .story-frame {
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: calc(100vh - 20px);
            border: 5px solid var(--line);
            border-radius: 26px;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 82% 8%, rgba(255, 248, 214, 0.78), transparent 28%),
                linear-gradient(180deg, rgba(105, 188, 239, 0.88) 0%, rgba(171, 227, 252, 0.9) 24%, rgba(232, 250, 255, 0.94) 64%, rgba(255, 246, 217, 0.95) 88%, rgba(255, 230, 171, 0.96) 100%);
            box-shadow: 0 18px 40px rgba(9, 47, 73, 0.14);
        }

        .story-frame::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0.04;
            pointer-events: none;
            z-index: 1;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='175' height='175'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.56' numOctaves='3' stitchTiles='stitch'/%3E%3CfeColorMatrix type='saturate' values='0'/%3E%3C/filter%3E%3Cpath filter='url(%23n)' opacity='.8' d='M0 0H175V175H0Z'/%3E%3C/svg%3E");
        }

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

        /* Top Chrome matching home_screen.blade.php nav */
        .story-topbar {
            position: relative;
            z-index: 20;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 16px 5.4% 6px 6.6%;
        }

        .story-logo {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
        }

        .story-logo img {
            height: 38px;
            width: auto;
            display: block;
            object-fit: contain;
        }

        .story-nav {
            display: flex;
            align-items: center;
            gap: clamp(32px, 5.5vw, 92px);
        }

        .story-nav a {
            position: relative;
            font: 700 12.5px/1 "Open Sans", sans-serif;
            letter-spacing: 0.17em;
            text-transform: uppercase;
            padding: 6px 0;
            color: var(--ink);
            transition: color 0.2s;
        }

        .story-nav a.is-active,
        .story-nav a:hover {
            color: var(--teal-dark);
        }

        .story-nav a svg {
            position: absolute;
            left: 100%;
            top: -4px;
            margin-left: 7px;
            width: 17px;
            height: 21px;
            opacity: 0;
            transform: translateY(-10px) rotate(-30deg);
            transform-origin: 50% 0;
            transition: opacity 0.2s, transform 0.55s cubic-bezier(0.3, 1.9, 0.5, 1);
            pointer-events: none;
        }

        .story-nav a:hover svg,
        .story-nav a.is-active svg {
            opacity: 1;
            transform: none;
        }

        .nav-toggle {
            display: none;
            width: 44px;
            height: 42px;
            border: 2.5px solid var(--line);
            border-radius: 12px;
            background: var(--cream);
            box-shadow: 0 3px 0 var(--line);
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 0;
            flex-shrink: 0;
        }

        .nav-toggle span {
            display: block;
            width: 20px;
            height: 2.5px;
            border-radius: 2px;
            background: var(--line);
            transition: transform 0.25s, opacity 0.2s;
        }

        .nav-toggle.open span:nth-child(1) {
            transform: translateY(7.5px) rotate(45deg);
        }

        .nav-toggle.open span:nth-child(2) {
            opacity: 0;
        }

        .nav-toggle.open span:nth-child(3) {
            transform: translateY(-7.5px) rotate(-45deg);
        }

        .mob-nav {
            display: none;
            position: absolute;
            left: 14px;
            right: 14px;
            top: 72px;
            z-index: 25;
            flex-direction: column;
            padding: 10px 14px;
            background: #ece7d8;
            border: 3px solid var(--line);
            border-radius: 20px;
            box-shadow: 0 8px 0 -2px var(--paper), 0 8px 0 1px var(--line);
            opacity: 0;
            transform: translateY(-10px) scale(0.97);
            pointer-events: none;
            transition: opacity 0.22s ease, transform 0.25s cubic-bezier(0.3, 1.5, 0.5, 1);
        }

        .mob-nav.open {
            opacity: 1;
            transform: none;
            pointer-events: auto;
        }

        .mob-nav a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 10px;
            font: 700 13px/1.1 "Open Sans", sans-serif;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--ink);
            border-bottom: 1.5px solid rgba(22, 19, 14, 0.12);
        }

        .mob-nav a:last-child {
            border-bottom: 0;
        }

        .mob-nav a.on {
            color: var(--teal);
        }

        .mob-nav a::after {
            content: "→";
            font-size: 14px;
            opacity: 0.45;
        }

        .mob-nav a.on::after {
            opacity: 1;
            color: var(--coral);
        }

        /* Main Public Content Container */
        .story-content {
            position: relative;
            z-index: 3;
            flex: 1 0 auto;
            padding: 8px 0 20px;
        }

        .story-page-head {
            text-align: center;
            margin-bottom: 14px;
        }

        .story-eyebrow {
            font: 700 12px/1.2 "Open Sans", sans-serif;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--teal-dark);
            margin-bottom: 6px;
        }

        .story-heading {
            font-family: "Goudy Bookletter 1911", "Sorts Mill Goudy", serif;
            font-weight: 400;
            font-size: clamp(34px, 4.6vw, 58px);
            line-height: 0.96;
            letter-spacing: -0.03em;
            text-transform: uppercase;
            color: var(--ink);
            margin: 0;
        }

        .story-lead {
            margin: 10px auto 0;
            max-width: 680px;
            font: 700 12px/1.6 "Open Sans", sans-serif;
            letter-spacing: 0.11em;
            text-transform: uppercase;
            color: var(--line);
            opacity: 0.85;
        }

        /* Reusable Storybook Components */
        .story-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font: 700 13px/1 "Josefin Sans", sans-serif;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--ink);
            background: var(--gold);
            border: 3px solid var(--line);
            border-radius: 999px;
            padding: 12px 26px 10px;
            box-shadow: 0 6px 0 -1px var(--paper), 0 6px 0 2px var(--line);
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
        }

        .story-pill:hover {
            color: var(--ink);
            transform: translateY(3px);
            box-shadow: 0 3px 0 -1px var(--paper), 0 3px 0 2px var(--line);
        }

        .story-pill-cream {
            background: var(--cream);
        }

        .story-card {
            background: var(--cream);
            border: 3.5px solid var(--line);
            border-radius: 22px;
            box-shadow: 0 9px 0 -1px var(--paper), 0 9px 0 2px var(--line);
            padding: 16px;
        }

        .story-table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            background: var(--cream);
            border: 3.5px solid var(--line);
            border-radius: 22px;
            padding: 14px;
            box-shadow: 0 9px 0 -1px var(--paper), 0 9px 0 2px var(--line);
        }

        .story-table {
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 14px;
            overflow: hidden;
            border: 2px solid var(--line);
            margin-bottom: 0;
            width: 100%;
        }

        .story-table thead th {
            background: var(--line) !important;
            color: var(--cream) !important;
            font-family: "Open Sans", sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.13em;
            text-transform: uppercase;
            padding: 14px 12px;
            border-bottom: 3px solid var(--line);
            white-space: nowrap;
        }

        .story-table tbody td {
            padding: 13px 12px;
            border-color: rgba(16, 57, 82, 0.14);
            color: var(--ink);
            font-weight: 600;
            font-size: 14.5px;
            vertical-align: middle;
        }

        .story-table tbody tr {
            background: #ffffff;
        }

        .story-table tbody tr:nth-child(even) {
            background: #f7fcfe;
        }

        .story-table tbody tr:hover {
            background: #effaff;
        }

        .story-badge {
            display: inline-block;
            background: var(--cream);
            color: var(--ink);
            border: 2px solid var(--line);
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 4px 11px;
        }

        /* Coastal Footer */
        .story-footer {
            position: relative;
            z-index: 2;
            margin-top: auto;
        }

        .beach-footer-wave {
            width: 100%;
            height: 68px;
            overflow: hidden;
            pointer-events: none;
        }

        .beach-footer-wave svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .story-footer-bar {
            background: #ffe6ab;
            padding: 8px 24px 18px;
            text-align: center;
        }

        .story-footer-links {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px 22px;
            margin-bottom: 8px;
        }

        .story-footer-links a {
            font: 700 11px/1.2 "Open Sans", sans-serif;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--ink);
            opacity: 0.85;
            transition: opacity 0.2s, color 0.2s;
        }

        .story-footer-links a:hover {
            opacity: 1;
            color: var(--teal-dark);
        }

        .story-footer-copy {
            font: 700 11px/1.4 "Open Sans", sans-serif;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--line);
            opacity: 0.72;
        }

        @media (max-width: 820px) {
            body {
                padding: 8px;
            }

            .story-frame {
                min-height: calc(100vh - 16px);
                border-width: 4px;
                border-radius: 22px;
            }

            .story-topbar {
                padding: 14px 16px 8px;
            }

            .story-logo img {
                height: 36px;
            }

            .story-nav {
                display: none;
            }

            .nav-toggle,
            .mob-nav {
                display: flex;
            }

            .story-table-wrap {
                padding: 8px;
                border-radius: 16px;
            }

            .story-table thead th {
                font-size: 11px;
                padding: 10px 8px;
            }

            .story-table tbody td {
                font-size: 13px;
                padding: 10px 8px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <main class="story-frame">
        <svg class="sky-cloud sky-cloud-left" viewBox="0 0 300 80" aria-hidden="true">
            <path fill="#ffffff"
                d="M0 79c14-3 26-3 38-10-4-16 10-30 30-26 6-22 42-34 62-16 16-12 42-6 50 14 10-2 18 2 22 8 24 22 66 26 98 30z" />
        </svg>
        <svg class="sky-cloud sky-cloud-right" viewBox="0 0 300 80" aria-hidden="true">
            <path fill="#ffffff"
                d="M0 79c14-3 26-3 38-10-4-16 10-30 30-26 6-22 42-34 62-16 16-12 42-6 50 14 10-2 18 2 22 8 24 22 66 26 98 30z" />
        </svg>

        @include('partials.header')

        <div class="story-content">
            @yield('content')
        </div>

        @include('partials.footer')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navToggle = document.getElementById('navToggle');
            const mobNav = document.getElementById('mobNav');
            if (!navToggle || !mobNav) return;

            function setMobNav(open) {
                navToggle.classList.toggle('open', open);
                mobNav.classList.toggle('open', open);
                navToggle.setAttribute('aria-expanded', String(open));
            }

            navToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                setMobNav(!mobNav.classList.contains('open'));
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') setMobNav(false);
            });

            document.addEventListener('click', (e) => {
                if (e.target.closest('#mobNav a') || !e.target.closest('#mobNav, #navToggle')) {
                    setMobNav(false);
                }
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
