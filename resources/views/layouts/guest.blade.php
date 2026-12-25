<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ \App\Models\Setting::get('site_name', "SNEC Talents' Meet • Edition 03") }}</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/1-01.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Goudy+Bookletter+1911&family=Sorts+Mill+Goudy&family=Josefin+Sans:wght@600;700&family=Open+Sans:wght@600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --ink: #092f49;
            --line: #103952;
            --paper: #eaf7fa;
            --cream: #fffaf0;
            --sand: #ffe6ab;
            --gold: #ffcf65;
            --teal: #1DB0A8;
            --teal-dark: #14857F;
            --coral: #E14A4E;
        }

        body {
            margin: 0;
            padding: 14px;
            min-height: 100vh;
            color: var(--ink);
            font-family: "Open Sans", sans-serif;
            background:
                radial-gradient(ellipse at 78% 12%, rgba(255, 248, 214, 0.72), transparent 34%),
                linear-gradient(180deg, #69bcef 0%, #abe3fc 26%, #e8faff 62%, #fff6d9 88%, #ffe6ab 100%);
            background-attachment: fixed;
        }

        .story-frame {
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: calc(100vh - 28px);
            border: 6px solid var(--line);
            border-radius: 34px;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 82% 8%, rgba(255, 248, 214, 0.78), transparent 28%),
                linear-gradient(180deg, rgba(105, 188, 239, 0.88) 0%, rgba(171, 227, 252, 0.9) 24%, rgba(232, 250, 255, 0.94) 64%, rgba(255, 246, 217, 0.95) 88%, rgba(255, 230, 171, 0.96) 100%);
            box-shadow: 0 18px 40px rgba(9, 47, 73, 0.14);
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

        .story-topbar {
            position: relative;
            z-index: 20;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 32px 5.4% 12px 6.6%;
        }

        .story-logo img {
            height: 54px;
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
            text-decoration: none;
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

        .story-auth-wrap {
            position: relative;
            z-index: 3;
            flex: 1 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px 32px;
        }

        .story-auth-card {
            width: 100%;
            max-width: 460px;
            color-scheme: light;
            background: var(--cream);
            border: 3.5px solid var(--line);
            border-radius: 24px;
            padding: 28px 26px;
            box-shadow: 0 9px 0 -1px var(--paper), 0 9px 0 2px var(--line);
        }

        .story-auth-card label,
        .story-auth-card label span {
            color: var(--ink) !important;
            font-weight: 700 !important;
        }

        .story-auth-card a {
            color: var(--teal-dark) !important;
            font-weight: 600;
        }

        .story-auth-card a:hover {
            color: var(--ink) !important;
        }

        .story-auth-card input[type="email"],
        .story-auth-card input[type="password"],
        .story-auth-card input[type="text"],
        .story-auth-card select {
            background: linear-gradient(180deg, #effaff 0%, #d8f3fc 100%) !important;
            background-color: #e4f6fd !important;
            color: var(--ink) !important;
            border: 2px solid var(--line) !important;
            border-radius: 12px !important;
            padding: 10px 14px !important;
            font-weight: 600;
            box-shadow: inset 0 2px 4px rgba(16, 57, 82, 0.08) !important;
        }

        .story-auth-card input[type="email"]:focus,
        .story-auth-card input[type="password"]:focus,
        .story-auth-card input[type="text"]:focus,
        .story-auth-card select:focus {
            background: #f2fbff !important;
            border-color: var(--teal) !important;
            box-shadow: 0 0 0 3px rgba(29, 176, 168, 0.25) !important;
            outline: none !important;
        }

        .story-auth-card input:-webkit-autofill,
        .story-auth-card input:-webkit-autofill:hover,
        .story-auth-card input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #e4f6fd inset !important;
            -webkit-text-fill-color: var(--ink) !important;
        }

        .story-auth-card input[type="checkbox"] {
            background-color: #e4f6fd !important;
            border: 2px solid var(--line) !important;
            color: var(--teal) !important;
            border-radius: 5px !important;
        }

        .story-auth-card input[type="checkbox"]:checked {
            background-color: var(--teal) !important;
            border-color: var(--line) !important;
        }

        .story-auth-card button[type="submit"] {
            background: var(--gold) !important;
            color: var(--ink) !important;
            border: 2.5px solid var(--line) !important;
            border-radius: 999px !important;
            padding: 10px 24px !important;
            font-family: "Josefin Sans", sans-serif !important;
            font-weight: 700 !important;
            letter-spacing: 0.08em !important;
            box-shadow: 0 4px 0 -1px var(--paper), 0 4px 0 1.5px var(--line) !important;
            transition: transform 0.18s, box-shadow 0.18s !important;
        }

        .story-auth-card button[type="submit"]:hover {
            transform: translateY(2px);
            box-shadow: 0 2px 0 -1px var(--paper), 0 2px 0 1.5px var(--line) !important;
        }

        .story-auth-title {
            font-family: "Goudy Bookletter 1911", "Sorts Mill Goudy", serif;
            font-size: 34px;
            line-height: 1;
            text-transform: uppercase;
            letter-spacing: -0.02em;
            color: var(--ink);
            text-align: center;
            margin-bottom: 18px;
        }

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
            text-decoration: none;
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
        }
    </style>
</head>

<body class="antialiased">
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

        <div class="story-auth-wrap">
            <div class="story-auth-card">
                <div class="story-auth-title">
                    {{ request()->routeIs('register') ? 'Register' : (request()->routeIs('password.*') ? 'Reset Password' : 'Portal Login') }}
                </div>
                {{ $slot }}
            </div>
        </div>

        @include('partials.footer')
    </main>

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
</body>

</html>
