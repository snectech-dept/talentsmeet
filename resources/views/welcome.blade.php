<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Talents' Meet 2026</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Add AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1DB0A8;
            --primary-dark: #106E69;
            --secondary: #106E69;
            --accent: #E14A4E;
            --accent-coral: #F55A5F;
            --accent-green: #96C227;
            --accent-yellow: #F7BD35;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #96C227;
            --warning: #F7BD35;
            --danger: #E14A4E;
            --info: #1DB0A8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .btn {
            display: inline-block;
            padding: 12px 28px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
        }

        .section {
            padding: 80px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 70px;
            height: 4px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            border-radius: 2px;
        }

        .section-title p {
            color: #666;
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto;
        }

        /* Header & Navigation */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        header.scrolled {
            padding: 10px 0;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo img {
            height: 50px;
            margin-right: 10px;
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
        }

        .nav-links li {
            margin: 0 15px;
        }

        .nav-links a {
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .hamburger {
            display: none;
            cursor: pointer;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1514525253161-7a46d19cd819?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            display: flex;
            align-items: center;
            text-align: center;
            position: relative;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .countdown {
            display: flex;
            justify-content: center;
            margin: 40px 0;
        }

        .countdown-item {
            margin: 0 15px;
            text-align: center;
        }

        .countdown-number {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 5px;
        }

        .countdown-label {
            font-size: 0.9rem;
            text-transform: uppercase;
            opacity: 0.8;
        }

        /* About Section */
        .about-content {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 40px;
        }

        .about-text {
            flex: 1;
            min-width: 300px;
        }

        .about-text h3 {
            font-size: 2rem;
            margin-bottom: 20px;
            color: var(--primary);
        }

        .about-image {
            flex: 1;
            min-width: 300px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .about-image img {
            width: 100%;
            height: auto;
            display: block;
        }

        /* Events Section */
        .events {
            background-color: #f8f9fa;
            position: relative;
        }

        .events-container {
            display: flex;
            overflow-x: auto;
            padding: 20px 0;
            scroll-behavior: smooth;
            gap: 20px;
            scrollbar-width: none;
            /* Hide scrollbar for Firefox */
        }

        .events-container::-webkit-scrollbar {
            display: none;
            /* Hide scrollbar for Chrome, Safari and Opera */
        }

        .event-card {
            min-width: 300px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .event-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .event-image {
            height: 200px;
            overflow: hidden;
        }

        .event-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .event-card:hover .event-image img {
            transform: scale(1.1);
        }

        .event-details {
            padding: 20px;
        }

        .event-details h3 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: var(--primary);
        }

        .event-details p {
            color: #666;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .event-meta {
            display: flex;
            justify-content: space-between;
            color: #888;
            font-size: 0.8rem;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        /* Event navigation arrows */
        .event-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 10;
            transition: all 0.3s ease;
        }

        .event-nav:hover {
            background: var(--primary);
            color: white;
        }

        .event-nav.prev {
            left: 10px;
        }

        .event-nav.next {
            right: 10px;
        }

        /* Gallery Section */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            height: 250px;
            cursor: pointer;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.7), transparent);
            display: flex;
            align-items: flex-end;
            padding: 20px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-overlay h4 {
            color: white;
            font-size: 1.1rem;
        }

        /* FAQ Section */
        .faq {
            background-color: #f8f9fa;
        }

        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .faq-item {
            background: white;
            border-radius: 8px;
            margin-bottom: 15px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }

        .faq-question {
            padding: 20px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 500;
        }

        .faq-question i {
            transition: transform 0.3s ease;
        }

        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }

        .faq-answer {
            padding: 0 20px;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
        }

        .faq-item.active .faq-answer {
            padding: 0 20px 20px;
            max-height: 300px;
        }

        /* Contact Section */
        .contact-container {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
        }

        .contact-info {
            flex: 1;
            min-width: 300px;
        }

        .contact-info h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: var(--primary);
        }

        .contact-details {
            margin-top: 30px;
        }

        .contact-details div {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .contact-details i {
            width: 40px;
            height: 40px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }

        .contact-form {
            flex: 1;
            min-width: 300px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 1rem;
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 60px 0 30px;
        }

        .footer-content {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column {
            flex: 1;
            min-width: 200px;
        }

        .footer-column h3 {
            font-size: 1.2rem;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--primary);
        }

        .footer-column ul li {
            margin-bottom: 10px;
        }

        .footer-column ul li a {
            opacity: 0.8;
            transition: opacity 0.3s ease;
        }

        .footer-column ul li a:hover {
            opacity: 1;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            opacity: 0.8;
            font-size: 0.9rem;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 2.8rem;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .event-nav {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .hero {
                background: linear-gradient(rgba(0, 0, 0, 0.72), rgba(0, 0, 0, 0.72)), url('{{ asset('assets/images/WebPhone.jpg') }}') !important;
                background-size: cover !important;
                background-position: center top !important;
            }

            .nav-links {
                position: fixed;
                top: 80px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 80px);
                background: white;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                transition: all 0.3s ease;
            }

            .nav-links.active {
                left: 0;
            }

            .nav-links li {
                margin: 15px 0;
            }

            .hamburger {
                display: block;
            }

            .hero h1 {
                font-size: 2.3rem;
            }

            .countdown-number {
                font-size: 2rem;
            }
        }

        @media (max-width: 576px) {
            .hero h1 {
                font-size: 2rem;
            }

            .countdown-item {
                margin: 0 8px;
            }

            .countdown-number {
                font-size: 1.8rem;
            }

            .section {
                padding: 60px 0;
            }
        }
    </style>
</head>

<body>
    <!-- Header & Navigation -->
    <header>
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <div class="logo-text">TalentsMeet'25</div>
                </div>
                <ul class="nav-links">
                    <li><a href="#home">Dashboard</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#events">Events</a></li>
                    <li><a href="#gallery">Gallery</a></li>
                    <li><a href="#faq">FAQ</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <div class="hamburger">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home" data-aos="fade-in" data-aos-duration="1200">
        <div class="container">
            <div class="hero-content">
                <h1 data-aos="fade-up" data-aos-delay="200">Talents Meet 2025</h1>
                <p data-aos="fade-up" data-aos-delay="300">Where Creativity Meets Opportunity - A Platform for Young
                    Talents to Shine</p>

                <div class="countdown" data-aos="fade-up" data-aos-delay="400">
                    <div class="countdown-item">
                        <div class="countdown-number" id="days">00</div>
                        <div class="countdown-label">Days</div>
                    </div>
                    <div class="countdown-item">
                        <div class="countdown-number" id="hours">00</div>
                        <div class="countdown-label">Hours</div>
                    </div>
                    <div class="countdown-item">
                        <div class="countdown-number" id="minutes">00</div>
                        <div class="countdown-label">Minutes</div>
                    </div>
                    <div class="countdown-item">
                        <div class="countdown-number" id="seconds">00</div>
                        <div class="countdown-label">Seconds</div>
                    </div>
                </div>

                <a href="#events" class="btn" data-aos="fade-up" data-aos-delay="500">Explore Events</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section" id="about">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>About The Event</h2>
                <p>Talents Meet 2025 is a premier inter-collegiate festival that brings together the brightest minds and
                    most talented individuals from across the region.</p>
            </div>

            <div class="about-content">
                <div class="about-text" data-aos="fade-right" data-aos-delay="200">
                    <h3>Where Talent Meets Opportunity</h3>
                    <p>Talents Meet is an annual cultural and technical extravaganza that provides a platform for
                        students to showcase their skills, learn from experts, and compete with the best talents from
                        various institutions.</p>
                    <p>With over 50 events spanning technical, cultural, literary, and fine arts categories, Talents
                        Meet 2025 promises to be bigger and better than ever before.</p>
                    <p>Our mission is to foster creativity, innovation, and healthy competition among the youth while
                        providing them with opportunities for personal and professional growth.</p><br>
                    <a href="#" class="btn">Download Brochure</a>
                </div>
                <div class="about-image" data-aos="fade-left" data-aos-delay="300">
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="About Talents Meet">
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section class="section events" id="events">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Events & Competitions</h2>
                <p>Explore our diverse range of stage and non-stage events that cater to various talents and interests.
                </p>
            </div>

            <div class="events-wrapper" style="position: relative;">
                <div class="event-nav prev" id="eventPrev">
                    <i class="fas fa-chevron-left"></i>
                </div>

                <div class="events-container" id="eventsContainer">
                    <div class="event-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="event-image">
                            <img src="https://images.pexels.com/photos/1105666/pexels-photo-1105666.jpeg"
                                alt="Dance Competition">
                        </div>
                        <div class="event-details">
                            <h3>Dance Competition</h3>
                            <p>Showcase your dancing skills in solo or group categories. Various dance forms are
                                welcome.</p>
                            <div class="event-meta">
                                <span><i class="far fa-calendar"></i> 15 Oct 2025</span>
                                <span><i class="fas fa-map-marker-alt"></i> Main Stage</span>
                            </div>
                        </div>
                    </div>

                    <div class="event-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="event-image">
                            <img src="https://images.unsplash.com/photo-1584697964358-3e14ca57658b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                alt="Coding Challenge">
                        </div>
                        <div class="event-details">
                            <h3>Coding Challenge</h3>
                            <p>Test your programming skills in this intense competitive coding event.</p>
                            <div class="event-meta">
                                <span><i class="far fa-calendar"></i> 16 Oct 2025</span>
                                <span><i class="fas fa-map-marker-alt"></i> Tech Lab 3</span>
                            </div>
                        </div>
                    </div>

                    <div class="event-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="event-image">
                            <img src="https://images.unsplash.com/photo-1518609878373-06d740f60d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                alt="Music Battle">
                        </div>
                        <div class="event-details">
                            <h3>Music Battle</h3>
                            <p>Individual and group competitions for vocal and instrumental performances.</p>
                            <div class="event-meta">
                                <span><i class="far fa-calendar"></i> 17 Oct 2025</span>
                                <span><i class="fas fa-map-marker-alt"></i> Auditorium</span>
                            </div>
                        </div>
                    </div>

                    <div class="event-card" data-aos="fade-up" data-aos-delay="400">
                        <div class="event-image">
                            <img src="https://images.unsplash.com/photo-1542744095-fcf48d80b0fd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                alt="Robotics Workshop">
                        </div>
                        <div class="event-details">
                            <h3>Robotics Workshop</h3>
                            <p>Learn and build robotics projects with experts in the field.</p>
                            <div class="event-meta">
                                <span><i class="far fa-calendar"></i> 18 Oct 2025</span>
                                <span><i class="fas fa-map-marker-alt"></i> Innovation Center</span>
                            </div>
                        </div>
                    </div>

                    <div class="event-card" data-aos="fade-up" data-aos-delay="500">
                        <div class="event-image">
                            <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                alt="Debate Competition">
                        </div>
                        <div class="event-details">
                            <h3>Debate Competition</h3>
                            <p>Showcase your oratory skills and critical thinking abilities.</p>
                            <div class="event-meta">
                                <span><i class="far fa-calendar"></i> 19 Oct 2025</span>
                                <span><i class="fas fa-map-marker-alt"></i> Seminar Hall 2</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="event-nav next" id="eventNext">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </div>

            <div style="text-align: center; margin-top: 30px;" data-aos="fade-up">
                <a href="#" class="btn">View All Events</a>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="section" id="gallery">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Gallery</h2>
                <p>Take a look at moments from previous editions of Talents Meet.</p>
            </div>

            <div class="gallery-grid">
                <div class="gallery-item" data-aos="zoom-in" data-aos-delay="100">
                    <img src="https://images.pexels.com/photos/1105666/pexels-photo-1105666.jpeg" alt="Gallery Image">
                    <div class="gallery-overlay">
                        <h4>Dance Performance</h4>
                    </div>
                </div>

                <div class="gallery-item" data-aos="zoom-in" data-aos-delay="200">
                    <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="Gallery Image">
                    <div class="gallery-overlay">
                        <h4>Coding Competition</h4>
                    </div>
                </div>

                <div class="gallery-item" data-aos="zoom-in" data-aos-delay="300">
                    <img src="https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="Gallery Image">
                    <div class="gallery-overlay">
                        <h4>Robotics Exhibition</h4>
                    </div>
                </div>

                <div class="gallery-item" data-aos="zoom-in" data-aos-delay="400">
                    <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="Gallery Image">
                    <div class="gallery-overlay">
                        <h4>Art Display</h4>
                    </div>
                </div>

                <div class="gallery-item" data-aos="zoom-in" data-aos-delay="500">
                    <img src="https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="Gallery Image">
                    <div class="gallery-overlay">
                        <h4>Music Performance</h4>
                    </div>
                </div>

                <div class="gallery-item" data-aos="zoom-in" data-aos-delay="600">
                    <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="Gallery Image">
                    <div class="gallery-overlay">
                        <h4>Drama Act</h4>
                    </div>
                </div>

                <div class="gallery-item" data-aos="zoom-in" data-aos-delay="200">
                    <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="Gallery Image">
                    <div class="gallery-overlay">
                        <h4>Coding Competition</h4>
                    </div>
                </div>

                <div class="gallery-item" data-aos="zoom-in" data-aos-delay="500">
                    <img src="https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="Gallery Image">
                    <div class="gallery-overlay">
                        <h4>Music Performance</h4>
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin-top: 30px;" data-aos="fade-up">
                <a href="#" class="btn">View Full Gallery</a>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section faq" id="faq">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Frequently Asked Questions</h2>
                <p>Find answers to common questions about Talents Meet 2025.</p>
            </div>

            <div class="faq-container">
                <div class="faq-item" data-aos="fade-up" data-aos-delay="100">
                    <div class="faq-question">
                        <span>Who can participate in Talents Meet 2025?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Talents Meet 2025 is open to all undergraduate and postgraduate students from recognized
                            colleges and universities. Some events may have specific eligibility criteria which will be
                            mentioned in the event rules.</p>
                    </div>
                </div>

                <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                    <div class="faq-question">
                        <span>How can I register for events?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>You can register for events through our official website. Create an account, select the
                            events you wish to participate in, and complete the registration process. Some events may
                            require additional information or auditions.</p>
                    </div>
                </div>

                <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
                    <div class="faq-question">
                        <span>Is there a registration fee?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Registration fees vary by event. Some events are free to participate in, while others may
                            have a nominal fee to cover materials and resources. Check the individual event pages for
                            specific fee information.</p>
                    </div>
                </div>

                <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
                    <div class="faq-question">
                        <span>Can I participate in multiple events?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, you can participate in multiple events as long as the event schedules don't conflict. We
                            recommend checking the event timetable before registering to avoid any scheduling issues.
                        </p>
                    </div>
                </div>

                <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                    <div class="faq-question">
                        <span>How will the results be announced?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Results will be announced on our website and through our mobile app. Winners will be notified
                            personally and prizes will be distributed during the closing ceremony or through your
                            institution coordinator.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section" id="contact">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Contact Us</h2>
                <p>Have questions or need assistance? Get in touch with our team.</p>
            </div>

            <div class="contact-container">
                <div class="contact-info" data-aos="fade-right" data-aos-delay="200">
                    <h3>Get In Touch</h3>
                    <p>We're here to answer any questions you may have about Talents Meet 2025. Reach out to us and
                        we'll respond as soon as we can.</p>

                    <div class="contact-details">
                        <div>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Address, City, State - 123456</span>
                        </div>
                        <div>
                            <i class="fas fa-phone-alt"></i>
                            <span>+1 234 567 8900</span>
                        </div>
                        <div>
                            <i class="fas fa-envelope"></i>
                            <span>info@talentsmeet2025.com</span>
                        </div>
                        <div>
                            <i class="fas fa-clock"></i>
                            <span>Monday - Friday: 9AM - 5PM</span>
                        </div>
                    </div>
                </div>

                <div class="contact-form" data-aos="fade-left" data-aos-delay="300">
                    <form>
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" class="form-control" placeholder="Your Name">
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" class="form-control" placeholder="Your Email">
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" class="form-control" placeholder="Subject">
                        </div>

                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" class="form-control" placeholder="Your Message"></textarea>
                        </div>

                        <button type="submit" class="btn">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column" data-aos="fade-up" data-aos-delay="100">
                    <h3>Talents Meet 2025</h3>
                    <p>Where Creativity Meets Opportunity - A Platform for Young Talents to Shine</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div class="footer-column" data-aos="fade-up" data-aos-delay="200">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#home">Dashboard</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#events">Events</a></li>
                        <li><a href="#gallery">Gallery</a></li>
                        <li><a href="#faq">FAQ</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-column" data-aos="fade-up" data-aos-delay="300">
                    <h3>Important Links</h3>
                    <ul>
                        <li><a href="#">Schedule</a></li>
                        <li><a href="#">Results</a></li>
                        <li><a href="#">Leaderboard</a></li>
                        <li><a href="#">Brochure</a></li>
                        <li><a href="#">Manual</a></li>
                        <li><a href="#">Certificates</a></li>
                    </ul>
                </div>

                <div class="footer-column" data-aos="fade-up" data-aos-delay="400">
                    <h3>Newsletter</h3>
                    <p>Subscribe to our newsletter to get the latest updates about events and schedules.</p><br>
                    <form>
                        <div class="form-group">
                            <input type="email" class="form-control" placeholder="Your Email Address">
                        </div>
                        <button type="submit" class="btn">Subscribe</button>
                    </form>
                </div>
            </div>

            <div class="copyright">
                <p>&copy; 2025 Talents Meet. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- AOS Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            offset: 100,
            once: true,
            easing: 'ease-in-out'
        });

        // Countdown Timer
        function updateCountdown() {
            const eventDate = new Date('October 15, 2025 00:00:00').getTime();
            const now = new Date().getTime();
            const distance = eventDate - now;

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('days').innerText = days.toString().padStart(2, '0');
            document.getElementById('hours').innerText = hours.toString().padStart(2, '0');
            document.getElementById('minutes').innerText = minutes.toString().padStart(2, '0');
            document.getElementById('seconds').innerText = seconds.toString().padStart(2, '0');
        }

        setInterval(updateCountdown, 1000);
        updateCountdown();

        // FAQ Toggle
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const item = question.parentElement;
                item.classList.toggle('active');
            });
        });

        // Mobile Navigation
        const hamburger = document.querySelector('.hamburger');
        const navLinks = document.querySelector('.nav-links');

        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });

        // Header Scroll Effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Smooth Scrolling for Navigation Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();

                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });

                    // Close mobile menu if open
                    navLinks.classList.remove('active');
                }
            });
        });

        // Events Auto-scroll Functionality
        const eventsContainer = document.getElementById('eventsContainer');
        const eventPrev = document.getElementById('eventPrev');
        const eventNext = document.getElementById('eventNext');
        const eventCards = document.querySelectorAll('.event-card');
        const cardWidth = eventCards[0].offsetWidth + 20; // Width + gap

        // Manual navigation
        eventPrev.addEventListener('click', () => {
            eventsContainer.scrollBy({ left: -cardWidth, behavior: 'smooth' });
        });

        eventNext.addEventListener('click', () => {
            eventsContainer.scrollBy({ left: cardWidth, behavior: 'smooth' });
        });

        // Auto-scroll
        let autoScrollInterval = setInterval(() => {
            // Check if we're at the end
            if (eventsContainer.scrollLeft + eventsContainer.offsetWidth >= eventsContainer.scrollWidth - 10) {
                // Scroll back to the beginning
                eventsContainer.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                // Scroll to the next card
                eventsContainer.scrollBy({ left: cardWidth, behavior: 'smooth' });
            }
        }, 3000); // Scroll every 3 seconds

        // Pause auto-scroll on hover
        eventsContainer.addEventListener('mouseenter', () => {
            clearInterval(autoScrollInterval);
        });

        eventsContainer.addEventListener('mouseleave', () => {
            autoScrollInterval = setInterval(() => {
                if (eventsContainer.scrollLeft + eventsContainer.offsetWidth >= eventsContainer.scrollWidth - 10) {
                    eventsContainer.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    eventsContainer.scrollBy({ left: cardWidth, behavior: 'smooth' });
                }
            }, 3000);
        });
    </script>
</body>

</html>