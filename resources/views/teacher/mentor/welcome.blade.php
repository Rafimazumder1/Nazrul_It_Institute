@extends('layout.bioplate')

@section('title', 'Home Page')

@section('content')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700;800&display=swap');

        :root {
            --primary-green: #006A4E;
            --accent-red: #DA291C;
            --bg-light: #F9F9F9;
            --text-dark: #1A1A1A;
            --white: #FFFFFF;
            --border-color: #EAEAEA;
            --footer-bg: #1f2937;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            font-family: 'Hind Siliguri', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* ==============================================
               DUET STYLE TOP MENU
               ============================================== */
        .duet-topbar {
            background-color: #454d55;
            padding: 8px 0;
            color: #d1d5db;
        }

        .topbar-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1350px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .student-login-link {
            color: #f8b400;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: 0.3s;
            text-transform: uppercase;
        }

        .student-login-link:hover {
            color: var(--white);
        }

        .topbar-right-area {
            display: flex;
            align-items: center;
        }

        .top-menu-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
        }

        .top-menu-list li {
            border-right: 1px solid #6c757d;
        }

        .top-menu-list li:last-child {
            border-right: none;
        }

        .top-menu-list li a {
            color: #e2e8f0;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            padding: 0 14px;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: 0.3s;
        }

        .top-menu-list li a:hover {
            color: #10b981;
        }

        .top-social-icons {
            display: flex;
            gap: 8px;
            margin-left: 20px;
        }

        .top-social-icons a {
            background-color: #10b981;
            color: var(--white);
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            text-decoration: none;
            transition: 0.3s;
        }

        .top-social-icons a:hover {
            background-color: var(--white);
            color: #10b981;
        }

        /* --- Header --- */
        header {
            background-color: var(--white);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-top {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-section img {
            width: 75px;
            height: 75px;
            border-radius: 50%;
        }

        .logo-text h1 {
            color: var(--primary-green);
            font-size: 30px;
            font-weight: 800;
            margin: 0;
            line-height: 1.1;
        }

        .logo-text p {
            font-size: 16px;
            color: var(--accent-red);
            font-weight: 700;
            margin: 0;
        }

        /* --- Navbar & Mega Menu --- */
        .college-navbar {
            background-color: var(--primary-green);
            display: flex;
            justify-content: center;
            width: 100%;
            position: relative;
        }

        .menu-btn {
            display: none;
            color: var(--white);
            padding: 12px 20px;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
            width: 100%;
            text-align: center;
            background-color: var(--primary-green);
            border: none;
        }

        #menu-toggle {
            display: none;
        }

        .nav-links {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
            position: relative;
        }

        .nav-links>li {
            position: relative;
        }

        .nav-links>li.has-mega-menu {
            position: static;
        }

        .nav-links>li>a {
            text-decoration: none;
            color: var(--white);
            font-weight: 600;
            font-size: 16px;
            padding: 15px 22px;
            display: block;
            transition: 0.3s;
        }

        .nav-links>li>a:hover {
            background-color: var(--accent-red);
        }

        .college-dropdown {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: var(--white);
            min-width: 240px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            list-style: none;
            border-top: 3px solid var(--accent-red);
            padding: 5px 0;
            margin: 0;
            z-index: 100;
            border-radius: 0 0 8px 8px;
        }

        .college-dropdown li {
            border-bottom: 1px solid var(--border-color);
        }

        .college-dropdown li:last-child {
            border-bottom: none;
        }

        .college-dropdown li a {
            color: var(--text-dark);
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            font-size: 15px;
            font-weight: 600;
            transition: 0.3s;
        }

        .college-dropdown li a:hover {
            background-color: rgba(0, 106, 78, 0.05);
            color: var(--primary-green);
            padding-left: 25px;
        }

        .nav-links li:hover .college-dropdown {
            display: block;
        }

        /* Mega Menu */
        .mega-menu {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            width: 1000px;
            max-width: 95vw;
            background-color: var(--white);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
            border-top: 3px solid var(--accent-red);
            z-index: 100;
            display: none;
            padding: 40px;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            border-radius: 0 0 12px 12px;
            animation: fadeInUP 0.3s ease forwards;
        }

        .nav-links>li.has-mega-menu:hover .mega-menu {
            display: grid;
        }

        .mega-col h4 {
            font-size: 15px;
            font-weight: 800;
            color: var(--primary-green);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        .mega-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .mega-list li {
            margin-bottom: 12px;
        }

        .mega-list li a {
            color: #555;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .mega-list li a i {
            font-size: 12px;
            color: var(--accent-red);
            margin-right: 8px;
            transition: 0.3s;
            opacity: 0;
            transform: translateX(-5px);
        }

        .mega-list li a:hover {
            color: var(--primary-green);
            transform: translateX(5px);
            font-weight: 600;
        }

        .mega-list li a:hover i {
            opacity: 1;
            transform: translateX(0);
        }

        @keyframes fadeInUP {
            from {
                opacity: 0;
                transform: translate(-50%, 15px);
            }

            to {
                opacity: 1;
                transform: translate(-50%, 0);
            }
        }

        /* --- Floating Sidebar --- */
        .floating-sidebar {
            position: fixed;
            left: -260px;
            top: 25%;
            width: 260px;
            background: var(--white);
            box-shadow: 5px 5px 25px rgba(0, 0, 0, 0.15);
            z-index: 1050;
            transition: 0.4s ease;
            border-radius: 0 12px 12px 0;
            border-right: 4px solid var(--primary-green);
        }

        .floating-sidebar:hover {
            left: 0;
        }

        .fs-toggle-btn {
            position: absolute;
            right: -46px;
            top: 20px;
            background: var(--primary-green);
            color: var(--white);
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            border-radius: 0 8px 8px 0;
            cursor: pointer;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .fs-toggle-btn:hover {
            background: var(--accent-red);
        }

        .fs-header {
            padding: 18px 20px;
            background: rgba(0, 106, 78, 0.05);
            font-weight: 800;
            font-size: 16px;
            color: var(--primary-green);
            border-bottom: 1px solid #eee;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .fs-list {
            list-style: none;
            padding: 15px 20px;
            margin: 0;
        }

        .fs-list li {
            border-bottom: 1px dashed #eee;
            padding: 12px 0;
        }

        .fs-list li:last-child {
            border-bottom: none;
        }

        .fs-list li a {
            color: #444;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .fs-list li a i {
            color: var(--accent-red);
            font-size: 12px;
        }

        .fs-list li a:hover {
            color: var(--primary-green);
            padding-left: 5px;
        }

        /* --- Page Banner --- */
        .page-banner {
            background: linear-gradient(rgba(0, 106, 78, 0.85), rgba(0, 106, 78, 0.85)), url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            padding: 70px 20px;
            text-align: center;
            color: var(--white);
            margin-bottom: 50px;
        }

        .page-banner h2 {
            font-size: 38px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .breadcrumb {
            display: flex;
            justify-content: center;
            background: transparent;
            padding: 0;
            margin: 0;
        }

        .breadcrumb-item a {
            color: #FFD700;
            text-decoration: none;
            font-weight: bold;
        }

        .breadcrumb-item.active {
            color: var(--white);
        }

        .breadcrumb-item+.breadcrumb-item::before {
            color: var(--white);
        }

        /* ==============================================
               DUET Style Directory Tabs (Teacher Page)
               ============================================== */
        .t-tabs {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 15px;
            margin-bottom: 30px;
            border: none;
        }

        .t-btn {
            background: var(--white);
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 15px 5px;
            text-align: center;
            font-size: 17px;
            font-weight: bold;
            color: var(--text-dark);
            cursor: pointer;
            transition: 0.3s;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .t-btn:hover {
            border-color: var(--primary-green);
            transform: translateY(-3px);
        }

        .t-btn.active {
            background: var(--primary-green) !important;
            color: var(--white) !important;
            border-color: var(--primary-green);
        }

        .t-icon {
            font-size: 28px;
        }

        .s-tabs {
            border-bottom: 2px solid #ddd;
            margin-bottom: 25px;
            display: flex;
            overflow-x: auto;
            white-space: nowrap;
        }

        .s-tabs::-webkit-scrollbar {
            height: 5px;
        }

        .s-tabs::-webkit-scrollbar-thumb {
            background: var(--primary-green);
            border-radius: 10px;
        }

        .s-btn {
            border: none;
            background: transparent;
            padding: 10px 20px;
            font-weight: bold;
            font-size: 17px;
            color: #555;
            border-bottom: 3px solid transparent;
            cursor: pointer;
        }

        .s-btn.active {
            color: var(--primary-green);
            border-bottom-color: var(--accent-red);
            background: transparent;
        }

        .d-filters {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .f-btn {
            background: #f1f1f1;
            border: 1px solid #ccc;
            border-radius: 20px;
            padding: 6px 16px;
            font-size: 14px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .f-btn:hover {
            background: #e2e6ea;
        }

        .f-btn.active {
            background: var(--primary-green);
            color: var(--white);
            border-color: var(--primary-green);
        }

        /* --- DUET Style Grid Card Design --- */
        .teacher-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 20px;
        }

        .t-card {
            background: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: 0.3s;
            animation: fadeIn 0.4s ease;
            border-left: 4px solid var(--primary-green);
        }

        .t-card:hover {
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
            transform: translateY(-5px);
            border-left-color: var(--accent-red);
        }

        .card-top {
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }

        .t-img-wrap {
            width: 95px;
            height: 95px;
            border-radius: 50%;
            border: 2px solid var(--primary-green);
            padding: 3px;
            flex-shrink: 0;
            background: #fff;
        }

        .t-img-wrap.red-border {
            border-color: var(--accent-red);
        }

        .t-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .t-info {
            flex: 1;
        }

        .t-name {
            font-size: 17px;
            font-weight: 700;
            color: #111;
            line-height: 1.2;
            margin-bottom: 5px;
        }

        .t-desig {
            font-size: 12px;
            font-weight: 800;
            color: var(--primary-green);
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .t-desig.head {
            color: var(--accent-red);
        }

        .t-det p {
            font-size: 14px;
            color: #555;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }

        .t-det i {
            font-style: normal;
            color: var(--accent-red);
            font-size: 14px;
        }

        .profile-btn-wrap {
            text-align: right;
            margin-top: 15px;
            border-top: 1px dashed #f0f0f0;
            padding-top: 15px;
        }

        .profile-btn {
            display: inline-block;
            padding: 4px 14px;
            font-size: 14px;
            color: var(--primary-green);
            border: 1px solid var(--primary-green);
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .profile-btn:hover {
            background: var(--primary-green);
            color: #fff;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ==============================================
               DUET STYLE PREMIUM DARK FOOTER
               ============================================== */
        .premium-footer {
            background-color: var(--footer-bg);
            color: #a0aec0;
            padding: 80px 0 20px 0;
            position: relative;
            margin-top: 60px;
            font-family: 'Hind Siliguri', sans-serif;
        }

        .footer-badge {
            position: absolute;
            top: -22px;
            left: 10%;
            background-color: var(--primary-green);
            color: var(--white);
            font-size: 20px;
            font-weight: 800;
            padding: 10px 35px;
            border-radius: 4px;
            box-shadow: 0 10px 20px rgba(0, 106, 78, 0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .footer-col-title {
            color: var(--white);
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 25px;
            border-bottom: 2px solid #374151;
            padding-bottom: 10px;
            display: inline-block;
            width: max-content;
        }

        .footer-link-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-link-list li {
            margin-bottom: 12px;
        }

        .footer-link-list li a {
            color: #a0aec0;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-link-list li a::before {
            content: '\f105';
            font-family: 'FontAwesome';
            font-size: 12px;
            color: var(--primary-green);
        }

        .footer-link-list li a:hover {
            color: var(--white);
            padding-left: 5px;
        }

        .footer-contact-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-contact-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 15px;
            font-size: 14px;
            line-height: 1.6;
        }

        .footer-contact-list li i {
            background: var(--primary-green);
            color: var(--white);
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            flex-shrink: 0;
            font-size: 12px;
            margin-top: 3px;
        }

        .footer-map {
            border-radius: 6px;
            overflow: hidden;
            border: 2px solid #374151;
            margin-bottom: 20px;
        }

        .helpline-badges-container {
            background-color: var(--white);
            border-radius: 8px;
            padding: 5px;
            margin-top: 15px;
            display: inline-block;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .helpline-badges-container img {
            height: 45px;
            width: auto;
            border-radius: 4px;
        }

        .footer-bottom-bar {
            border-top: 1px solid #374151;
            padding-top: 25px;
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .admin-msg-btn {
            background: transparent;
            border: 2px solid var(--primary-green);
            color: var(--primary-green);
            padding: 8px 25px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .admin-msg-btn:hover {
            background: var(--primary-green);
            color: var(--white);
        }

        .copyright-text {
            color: #a0aec0;
            font-size: 13px;
            width: 100%;
            text-align: center;
            margin-top: 15px;
        }

        .copyright-text strong {
            color: var(--white);
        }

        .scroll-top-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--primary-green);
            color: var(--white);
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            opacity: 0;
            visibility: hidden;
            z-index: 999;
        }

        .scroll-top-btn.show {
            opacity: 1;
            visibility: visible;
        }

        .scroll-top-btn:hover {
            background: var(--accent-red);
            color: var(--white);
            transform: translateY(-5px);
        }

        /* --- Responsive Design --- */
        @media (max-width: 992px) {
            .t-tabs {
                grid-template-columns: repeat(3, 1fr);
            }

            .footer-bottom-bar {
                flex-direction: column;
                text-align: center;
                justify-content: center;
            }

            .footer-badge {
                left: 50%;
                transform: translateX(-50%);
            }

            .footer-col-title {
                width: 100%;
                border-bottom: none;
                text-align: center;
            }

            .helpline-badges-container img {
                height: 35px;
            }
        }

        @media (max-width: 768px) {
            .duet-topbar {
                display: none;
            }

            .topbar {
                flex-direction: column;
                gap: 10px;
                padding: 10px 20px;
                text-align: center;
            }

            .header-top {
                flex-direction: column;
                text-align: center;
            }

            .logo-section {
                flex-direction: column;
                gap: 10px;
            }

            .logo-text h1 {
                font-size: 26px;
            }

            .menu-btn {
                display: block;
            }

            .nav-links {
                display: none;
                flex-direction: column;
                width: 100%;
                background-color: var(--primary-green);
            }

            #menu-toggle:checked~.nav-links {
                display: flex;
            }

            .college-dropdown {
                position: static;
                box-shadow: none;
                border-top: none;
                background-color: #00503b;
            }

            .college-dropdown li a {
                color: var(--white);
                padding-left: 30px;
            }

            .t-tabs {
                grid-template-columns: repeat(2, 1fr);
            }

            .teacher-list {
                grid-template-columns: 1fr;
            }

            .helpline-badges-container img {
                height: auto;
                max-width: 100%;
            }
        }
    </style>
    </head>


        <!-- ==============================================
             NEW PREMIUM TOP MENU (DUET STYLE)
             ============================================== -->
        {{-- <div class="duet-topbar d-none d-lg-block">
            <div class="topbar-wrapper">
                <div class="topbar-left-area d-flex gap-4">
                    <a href="https://ims.lalmaigc.edu.bd/" target="_blank" class="student-login-link"><i
                            class="fa-solid fa-user-graduate"></i> STUDENTS PORTAL</a>
                    <a href="https://ims.lalmaigc.edu.bd/" target="_blank" class="student-login-link teacher"
                        style="color: #10b981;"><i class="fa-solid fa-chalkboard-user"></i> TEACHER PORTAL</a>
                </div>
                <div class="topbar-right-area">
                    <ul class="top-menu-list">
                        <li><a href="#"><i class="fa-solid fa-list-check"></i> OUR SERVICE</a></li>
                        <li><a href="#"><i class="fa-solid fa-pen-to-square"></i> ADMISSION</a></li>
                        <li><a href="#"><i class="fa-solid fa-cubes"></i>CLUBS & COMMUNITIES</a></li>
                        <li><a href="#"><i class="fa-solid fa-location-dot"></i> CUMILLA, BANGLADESH</a></li>
                    </ul>
                    <div class="top-social-icons">
                        <a href="https://www.facebook.com/share/1DZ711xWRW/"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div> --}}

        <!-- Topbar (Mobile Only) -->
        {{-- <div class="topbar d-lg-none flex-wrap gap-2 justify-content-center">
            <div class="w-100 text-center"><span style="color:#f1f1f1;"><i class="fa-solid fa-envelope me-1"></i>
                    info@nazrulitinstitute.com</span></div>
            <div class="topbar-right d-flex gap-3 justify-content-center w-100">
                <a href="https://ims.lalmaigc.edu.bd/" target="_blank" class="student-login-btn"><i
                        class="fa-solid fa-user-graduate"></i>STUDENT PORTAL</a>
                <a href="https://ims.lalmaigc.edu.bd/" target="_blank" class="student-login-btn"
                    style="background-color: #10b981; border-color: #10b981;"><i class="fa-solid fa-chalkboard-user"></i>
                    TEACHER PORTAL</a>
            </div>
        </div> --}}

        <!-- Header & Navbar -->
        {{-- <header>
            <div class="header-top">
                <div class="logo-section"><img src="{{ asset('image/NIT.png') }}" alt="Logo">
                    <div class="logo-text">
                        <h1>NAZRUL IT INSTITUTE</h1>
                        <p>YOUR IT DREAM START HERE</p>
                    </div>
                </div>
            </div>
            <nav class="college-navbar">
                <input type="checkbox" id="menu-toggle">
                <label for="menu-toggle" class="menu-btn"><i class="fa-solid fa-bars"></i> MENU</label>
                <ul class="nav-links">
                    <li><a href="newwebsite.html">HOME</a></li>
                    <li>
                        <a href="newwebsite_aboutus.html">ABOUT US ▾</a>
                        <ul class="college-dropdown">
                            <li><a href="history.html">INSTITUTE HISTORY</a></li>
                            <li><a href="history.html">MISSION & VISION</a></li>
                            <li><a href="history.html">CEO MASSAGE</a></li>
                            <li><a href="history.html">EXECUTIVE DIRECTOR MASSAGE</a></li>
                            <li><a href="history.html">INSTITUTE ACHIEVEMENTS</a></li>
                            <li><a href="history.html">PHOTO GALLERY</a></li>
                            <li><a href="history.html">VIDEO GALLERY</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">FREE COURSES ▾</a>
                        <ul class="college-dropdown">
                            <li><a href="history.html">ASSET PROJECT</a></li>
                            <li><a href="history.html">ICT SKILL DEVELOPMENT COURSE</a></li>
                        </ul>
                    </li>

                    <!-- MEGA MENU: প্রশাসন -->
                    <li class="has-mega-menu">
                        <a href="newwebsite_mentor.html">OUR MENTORS ▾</a>
                        <div class="mega-menu">
                            <div class="mega-col">
                                <h4>CEO & FOUNDER</h4>
                                <ul class="mega-list">
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> MD. NAZRUL ISLAM</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h4>ADVISOR PANEL</h4>
                                <ul class="mega-list">
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> 100% SCHOLARSHIP</a>
                                    </li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> 24/7 LIFETIME
                                            SUPPORT</a></li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> CAREER GUIDELINE</a>
                                    </li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> TOUR FACILITY</a></li>
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h4>OUR PROFESSIONAL TRAINER</h4>
                                <ul class="mega-list">
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> MD. NIMUL ISLAM</a>
                                    </li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> 24/7 LIFETIME
                                            SUPPORT</a></li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> CAREER GUIDELINE</a>
                                    </li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> TOUR FACILITY</a></li>
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h4>OUR EXECUTIVE</h4>
                                <ul class="mega-list">
                                    <li><a href="teachers.html"><i class="fa-solid fa-chevron-right"></i> HR & ADMIN</a>
                                    </li>
                                    <li><a href="staffs.html"><i class="fa-solid fa-chevron-right"></i> OFFICE
                                            EXECUTIVE</a></li>
                                </ul>
                            </div>
                        </div>
                    </li>

                    <!-- MEGA MENU: একাডেমিক -->
                    <li class="has-mega-menu">
                        <a href="#">COURSE ▾</a>
                        <div class="mega-menu">
                            <div class="mega-col">
                                <h4>INSTITUTE INFORMATION</h4>
                                <ul class="mega-list">
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> COURSE CALENDAR</a>
                                    </li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> COURSE MODULE</a></li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> CLASS SHEDULE</a></li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> EXAM SHEDULE</a></li>
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h4>OFFICE APPLICATION</h4>
                                <ul class="mega-list">
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> BASIC COMPURTER</a>
                                    </li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> BASIC TO ADVANCED</a>
                                    </li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> ADVANCED EXCEL WITH
                                            FREELANCING</a></li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> DATA ENTRY WITH
                                            FREELANCING</a></li>
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h4>DIGITAL MARKETING</h4>
                                <ul class="mega-list">
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> DIGITAL MARKETING FOR
                                            FREELANCING</a></li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> ......</a></li>
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h4>GRAPHIC DESIGN</h4>
                                <ul class="mega-list">
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i>PROFESSIONAL GRAPHIC
                                            DESIGNER</a></li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> GRAPHIC DESIGN FOR
                                            FREELANCING</a></li>
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h4>WEB DESIGN</h4>
                                <ul class="mega-list">
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> WEB DESIGN</a></li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> WEB DESIGN AND
                                            DEVELOPMENT FOR FREELANCING </a></li>
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h4>OUR PROFESSIONAL COURSES</h4>
                                <ul class="mega-list">
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> ACCOUNTING WITH
                                            FREELANCING</a></li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> PROFESSIONAL
                                            BACK-OFFICE SERVICE</a></li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> PROFESSIONAL CUSTOMER
                                            SERVICE</a></li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> PROFESSIONAL DIGITAL
                                            CONTENT MANAGEMENT</a></li>
                                </ul>
                            </div>
                        </div>
                    </li>

                    <!-- MEGA MENU: প্রশাসন -->
                    <li class="has-mega-menu">
                        <a href="#">OUR DEPARTMENT & FACILITY ▾</a>
                        <div class="mega-menu">
                            <div class="mega-col">
                                <h4>DEPARTMENT</h4>
                                <ul class="mega-list">
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> HR & ADMINISTATION</a>
                                    </li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> STUDENTS CARE</a></li>
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h4>FACILITY</h4>
                                <ul class="mega-list">
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> 100% SCHOLARSHIP</a>
                                    </li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> 24/7 LIFETIME
                                            SUPPORT</a></li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> CAREER GUIDELINE</a>
                                    </li>
                                    <li><a href="#"><i class="fa-solid fa-chevron-right"></i> TOUR FACILITY</a></li>
                                </ul>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a href="#">NOTICE BOARD ▾</a>
                        <ul class="college-dropdown">
                            <li><a href="all-notices.html">ALL NOTICE</a></li>
                            <li><a href="academic-notices.html">INSTITUTE NOTICE</a></li>
                            <li><a href="admission-notices.html">ADMISSION NOTICE</a></li>
                            <li><a href="news.html">NOTICE & UPDATE</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="events.html">EVENTS ▾</a>
                        <ul class="college-dropdown">
                            <li><a href="events.html">ALL EVENTS</a></li>
                            <li><a href="events.html">UPCOMING EVENTS</a></li>
                            <li><a href="events.html">PREVIOUS EVENTS</a></li>
                        </ul>
                    </li>
                    <li><a href="#">CONTACT</a></li>
                </ul>
            </nav>
        </header> --}}

        <!-- Floating Important Link Sidebar -->
        <div class="floating-sidebar d-none d-lg-block">
            <div class="fs-toggle-btn"><i class="fa-solid fa-link"></i></div>
            <div class="fs-header">IMPORTANT LINK</div>
            <ul class="fs-list">
                <li><a href="#"><i class="fa-solid fa-angle-right"></i> FREE COURSE</a></li>
                <li><a href="#"><i class="fa-solid fa-angle-right"></i> GOVT. FREE COURSES</a></li>
                <li><a href="#"><i class="fa-solid fa-angle-right"></i> OUR VALUEABLE COURSES</a></li>
                <li><a href="#"><i class="fa-solid fa-angle-right"></i> CAREER GUIDELINE</a></li>
                <li><a href="#"><i class="fa-solid fa-angle-right"></i> E-LEARNIG & EARNING</a></li>
                <li><a href="#"><i class="fa-solid fa-angle-right"></i> DOWNLOAD ADMISSION FROM</a></li>
            </ul>
        </div>



        <!-- Page Banner -->
        <section class="page-banner">
            <div class="container">
                <h2>OUR PROFESSIONAL TRAINER</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">HOME</a></li>
                        <li class="breadcrumb-item"><a href="#">ADMINISTRATION</a></li>
                        <li class="breadcrumb-item active" aria-current="page">OUR TRAINER PANEL</li>
                    </ol>
                </nav>
            </div>
        </section>

        <!-- Teacher Page Main Content -->
        <main class="container mb-5">

            <!-- Level 1: Main Departments (Programs) -->
            <ul class="nav nav-pills t-tabs" id="pills-tab" role="tablist">
                <li class="nav-item"><button class="nav-link t-btn active" data-bs-toggle="pill"
                        data-bs-target="#prog-admin"><span class="t-icon">🏛️</span> ADMINISTRATION</button></li>
                <li class="nav-item"><button class="nav-link t-btn" data-bs-toggle="pill"
                        data-bs-target="#prog-inter"><span class="t-icon">📚</span> OFFICE APPLICATION</button></li>
                <li class="nav-item"><button class="nav-link t-btn" data-bs-toggle="pill"
                        data-bs-target="#prog-hon"><span class="t-icon">🎓</span> DIGITAL MARKETING</button></li>
                <li class="nav-item"><button class="nav-link t-btn" data-bs-toggle="pill"
                        data-bs-target="#prog-bba"><span class="t-icon">💼</span> GRAPHIC DESIGN</button></li>
                <li class="nav-item"><button class="nav-link t-btn" data-bs-toggle="pill"
                        data-bs-target="#prog-deg"><span class="t-icon">📜</span> WEB DESIGN</button></li>
                <li class="nav-item"><button class="nav-link t-btn" data-bs-toggle="pill"
                        data-bs-target="#prog-deg"><span class="t-icon">📜</span> ACCOUNTING FOR FREELANCING</button></li>
                <li class="nav-item"><button class="nav-link t-btn" data-bs-toggle="pill"
                        data-bs-target="#prog-deg"><span class="t-icon">📜</span> PROFESSIONAL CUSTOMER SERVICES</button>
                </li>
                <li class="nav-item"><button class="nav-link t-btn" data-bs-toggle="pill"
                        data-bs-target="#prog-deg"><span class="t-icon">📜</span> PROFESSIONAL BACK-OFFICE
                        SERVICES</button></li>
                <li class="nav-item"><button class="nav-link t-btn" data-bs-toggle="pill"
                        data-bs-target="#prog-deg"><span class="t-icon">📜</span> PROFESSIONAL DIGITAL CONTENT
                        MANAGEMENT</button></li>
            </ul>

            <div class="tab-content">



                <!-- 1. Administration & Others -->
                {{-- <div class="tab-pane fade show active" id="prog-admin">
                <ul class="nav nav-tabs s-tabs"><li class="nav-item"><button class="nav-link s-btn active" data-bs-toggle="tab" data-bs-target="#adm-gen">ADMINISTRATION & OTHERS</button></li></ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="adm-gen">
                        <div class="d-filters"><button class="f-btn active" data-f="all">ALL</button> <button class="f-btn" data-f="prin">CEO | FOUNDER</button> <button class="f-btn" data-f="lib">EXCEUTIVE DIRECTOR</button> <button class="f-btn" data-f="ins">HR | ADMIN</button> <button class="f-btn" data-f="ped">OFFICE EXCEUTIVE</button></div>
                        <div class="teacher-list">
                            <!-- Ceo | Founder Card (Red Border) -->
                            <div class="t-card" data-d="prin">
                                <div class="card-top">
                                    <div class="t-img-wrap red-border"><img src="our mentor images/MENTOR-1 NAZRUL.png" class="t-img" alt="Teacher"></div>
                                    <div class="t-info">
                                        <div class="t-name">MD. NAZRUL ISLAM</div>
                                        <div class="t-desig head">CEO | FOUNDER</div>
                                        <div class="t-det">
                                            <p><i>🎓</i> ASSISTANT MASTER TRAINER IN ICT DIVISION</p>
                                            <p><i>📞</i> +88 01571-078111</p>
                                            <p><i>✉️</i> info@nazrulitinstitute.com</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile &gt;</a></div>
                            </div>
                            <!-- Executive Director -->
                            <div class="t-card" data-d="lib">
                                <div class="card-top">
                                    <div class="t-img-wrap"><img src="our mentor images/MENTOR-6 NAIMUL  SIR.jpg" class="t-img" alt="Teacher"></div>
                                    <div class="t-info">
                                        <div class="t-name">MD. NIMUL ISLAM</div>
                                        <div class="t-desig">EXCEUTIVE DIRECTOR</div>
                                        <div class="t-det"><p><i>🎓</i> VIRTUAL ASSISTANT | DATA ENTRY SPECIALIST</p><p><i>📞</i> +88 01XXXXXXX</p></div>
                                    </div>
                                </div>
                                <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile &gt;</a></div>
                            </div>
                            <!-- HR & ADMIN -->
                            <div class="t-card" data-d="ins">
                                <div class="card-top">
                                    <div class="t-img-wrap"><img src="our mentor images/MENTOR-9 MOON APU.png" class="t-img" alt="Teacher"></div>
                                    <div class="t-info">
                                        <div class="t-name">KHADIZA AKTER MONNI</div>
                                        <div class="t-desig">HR | ADMIN</div>
                                        <div class="t-det"><p><i>🎓</i> M.A IN NATIONAL UNIVERSITY</p><p><i>📞</i> +88 01XXXXXXX</p></div>
                                    </div>
                                </div>
                                <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile &gt;</a></div>
                            </div>
                            <!-- Office Executive -->
                            <div class="t-card" data-d="ped">
                                <div class="card-top">
                                    <div class="t-img-wrap"><img src="our mentor images/MENTOR-7 TANVIR.jpeg" class="t-img" alt="Teacher"></div>
                                    <div class="t-info">
                                        <div class="t-name">MD. TANVIR AHMED JOY</div>
                                        <div class="t-desig">OFFICE EXCEUTIVE</div>
                                        <div class="t-det"><p><i>🎓</i> OFFICE</p><p><i>📞</i> +88 01XXXXXXX</p></div>
                                    </div>
                                </div>
                                <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile &gt;</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}


                <div class="tab-pane fade show active" id="prog-admin">

                    <ul class="nav nav-tabs s-tabs">

                        <li class="nav-item">

                            <button class="nav-link s-btn active" data-bs-toggle="tab" data-bs-target="#adm-gen">

                                ADMINISTRATION & OTHERS

                            </button>

                        </li>

                    </ul>

                    <div class="tab-content">

                        <div class="tab-pane fade show active" id="adm-gen">

                            <!-- FILTER BUTTON -->

                            <div class="d-filters">

                                <button class="f-btn active" data-f="all">

                                    ALL

                                </button>

                                <button class="f-btn" data-f="ceo">

                                    CEO | FOUNDER

                                </button>

                                <button class="f-btn" data-f="director">

                                    EXCEUTIVE DIRECTOR

                                </button>

                                <button class="f-btn" data-f="admin">

                                    HR | ADMIN

                                </button>

                                <button class="f-btn" data-f="office">

                                    OFFICE EXCEUTIVE

                                </button>

                            </div>

                            <!-- TEACHER LIST -->

                            <div class="teacher-list">

                                @forelse($mentors as $mentor)
                                    <div class="t-card" data-d="{{ $mentor->category }}">

                                        <div class="card-top">

                                            <!-- IMAGE -->

                                            <div
                                                class="t-img-wrap
                                {{ $mentor->category == 'ceo' ? 'red-border' : '' }}">

                                                @if ($mentor->image)
                                                    <img src="{{ asset('uploads/mentor/' . $mentor->image) }}"
                                                        class="t-img" alt="{{ $mentor->name }}">
                                                @else
                                                    <img src="https://via.placeholder.com/150" class="t-img"
                                                        alt="Teacher">
                                                @endif

                                            </div>

                                            <!-- INFO -->

                                            <div class="t-info">

                                                <!-- NAME -->

                                                <div class="t-name">

                                                    {{ $mentor->name }}

                                                </div>

                                                <!-- DESIGNATION -->

                                                <div
                                                    class="t-desig
                                    {{ $mentor->category == 'ceo' ? 'head' : '' }}">

                                                    {{ $mentor->designation }}

                                                </div>

                                                <!-- DETAILS -->

                                                <div class="t-det">

                                                    @if ($mentor->details)
                                                        <p>

                                                            <i>🎓</i>

                                                            {{ $mentor->details }}

                                                        </p>
                                                    @endif

                                                    @if ($mentor->phone)
                                                        <p>

                                                            <i>📞</i>

                                                            {{ $mentor->phone }}

                                                        </p>
                                                    @endif

                                                    @if ($mentor->email)
                                                        <p>

                                                            <i>✉️</i>

                                                            {{ $mentor->email }}

                                                        </p>
                                                    @endif

                                                </div>

                                            </div>

                                        </div>

                                        <!-- PROFILE BUTTON -->

                                        <div class="profile-btn-wrap">

                                            <a href="#" class="profile-btn">

                                                👤 Profile >

                                            </a>

                                        </div>

                                    </div>

                                @empty

                                    <div class="text-center w-100 py-5">

                                        <h4>

                                            No Mentor Available

                                        </h4>

                                    </div>
                                @endforelse

                            </div>

                        </div>

                    </div>

                </div>

                <!-- 2. Office Application -->
                <div class="tab-pane fade" id="prog-inter">
                    <ul class="nav nav-tabs s-tabs">
                        <li class="nav-item"><button class="nav-link s-btn active" data-bs-toggle="tab"
                                data-bs-target="#int-sci">BASIC TO ADVANCED</button></li>
                        <li class="nav-item"><button class="nav-link s-btn" data-bs-toggle="tab"
                                data-bs-target="#int-hum">ADVANCED EXCEL WITH FREELANCING</button></li>
                        <li class="nav-item"><button class="nav-link s-btn" data-bs-toggle="tab"
                                data-bs-target="#int-bus">DATA ENTRY WITH FREELANCING</button></li>
                    </ul>
                    <div class="tab-content">

                        <!-- Basic to Advanced -->
                        <div class="tab-pane fade show active" id="int-sci">
                            <div class="d-filters"><button class="f-btn active" data-f="all">ALL</button> <button
                                    class="f-btn" data-f="lec">LEAD TRAINER</button> <button class="f-btn"
                                    data-f="dem">ASSISTANT TRAINER</button></div>
                            <div class="teacher-list">
                                <!-- Basic to Advance trainer -->
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img src="our mentor images/MENTOR-6 NAIMUL  SIR.jpg"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">MD. NIMUL ISLAM</div>
                                            <div class="t-desig">HEAD OF DEPARTMENT</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> VIRTUAL ASSISTANT | DATA ENTRY SPECIALIST</p>
                                                <p><i>📞</i> +88 015XXXXXXXX</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">শিপ্রা দত্ত</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> উদ্ভিদ বিজ্ঞান</p>
                                                <p><i>📞</i> +88 01XXXXXXX</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. মাহবুবুর রহমান</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> কৃষি শিক্ষা</p>
                                                <p><i>📞</i> +88 01XXXXXXX</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মুহম্মদ সোলায়মান চৌধুরী</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> গণিত</p>
                                                <p><i>📞</i> +88 01XXXXXXX</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">অর্জুন চন্দ্র কর</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> গণিত</p>
                                                <p><i>📞</i> +88 01XXXXXXX</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মোসাম্মৎ নাহিদা আক্তার</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> পরিসংখ্যান</p>
                                                <p><i>📞</i> ০১৭৮২ ১১৬৭১৭</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">জাকিয়া সুলতানা</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> রসায়ন</p>
                                                <p><i>📞</i> ০১৬৮৭ ৩৩৯</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মোসাম্মৎ তাহমিনা বেগম</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> পদার্থবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৭৩৮ ০৬৮১৮</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="dem">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">অমর কৃষ্ণ বনিক</div>
                                            <div class="t-desig">প্রদর্শক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> পদার্থবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৭১৬ ১২৫২০৯</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="dem">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">এ.কে.এম. সাজেদুল করিম</div>
                                            <div class="t-desig">প্রদর্শক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> জীববিজ্ঞান</p>
                                                <p><i>📞</i> ০১৭১৫ ১৭২০১৬</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="dem">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. মজিবুর রহমান</div>
                                            <div class="t-desig">প্রদর্শক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> আইসিটি</p>
                                                <p><i>📞</i> ০১৯১৩ ৬০৯৮০৭</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>

                        <!-- Advanced excel with Freelancing -->
                        <div class="tab-pane fade" id="int-hum">
                            <div class="d-filters"><button class="f-btn active" data-f="all">ALL</button> <button
                                    class="f-btn" data-f="lec">LEAD TRAINER</button><button class="f-btn"
                                    data-f="lec">ASSISTANT TRAINER</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img src="our mentor images/MENTOR-6 NAIMUL  SIR.jpg"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">MD. NIMUL ISLAM</div>
                                            <div class="t-desig">HEAD OF DEPARTMENT</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> VIRTUAL ASSISTANT | DATA ENTRY SPECIALIST</p>
                                                <p><i>📞</i> +88 015XXXXXXXX</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">এ.টি.এম. আবুল কাসেম</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> —</p>
                                                <p><i>📞</i> —</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. আবদুল জলিল</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ভূগোল</p>
                                                <p><i>📞</i> ০১৭১২ ৮৫৯৯৯৬</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. আবু তাহের</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> সমাজবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৭১৬ ৩৪৯৪১২</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. ফারুক আহম্মদ</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ইসলাম শিক্ষা</p>
                                                <p><i>📞</i> ০১৮২২ ৭১৮৪৪৭</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মোসাম্মৎ ফরিদা ইয়াছমিন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> রাষ্ট্রবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৮১৯ ১৪৪২১১</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">সুলতানা পারভীন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> বাংলা</p>
                                                <p><i>📞</i> ০১৭০৯ ৫১৬৫৭৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">শাকিলা জেসমিন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> বাংলা</p>
                                                <p><i>📞</i> ০১৮১৫ ৪৭৫৪৭৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. ওমর ফারুক</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ইতিহাস</p>
                                                <p><i>📞</i> ০১৮৪০ ৭৮২৬৫৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">জান্নাতুল ফেরদৌস</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> রাষ্ট্রবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৯০৭ ০৮৩৯৩০</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">শিরিন সুলতানা</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> —</p>
                                                <p><i>📞</i> —</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>

                        <!-- Data Entry With Freelancing -->
                        <div class="tab-pane fade" id="int-bus">
                            <div class="d-filters"><button class="f-btn active" data-f="all">ALL</button> <button
                                    class="f-btn" data-f="ap">LEAD TRAINER</button> <button class="f-btn"
                                    data-f="lec">ASSISTANT TRAINER</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="ap">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. মামুনুর রশিদ</div>
                                            <div class="t-desig">সহকারী অধ্যাপক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ব্যবস্থাপনা</p>
                                                <p><i>📞</i> ০১৯১৫ ৭৩২১০৪</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. আবু মুছা</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> হিসাববিজ্ঞান</p>
                                                <p><i>📞</i> ০১৯২০ ০৯৩০০৪</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. সাইফুল ইসলাম</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ব্যবস্থাপনা</p>
                                                <p><i>📞</i> ০১৮২৭ ৭০৯২০০</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">রুবিনা ইয়াছমিন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> মার্কেটিং</p>
                                                <p><i>📞</i> ০১৭১২ ৯৮৯৯০৪</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Digital Marketing -->
                <div class="tab-pane fade" id="prog-hon">
                    <ul class="nav nav-tabs s-tabs">
                        <li class="nav-item"><button class="nav-link s-btn active" data-bs-toggle="tab"
                                data-bs-target="#hon-eng">1101-ENGLISH</button></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="hon-eng">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. মহিব উল্লাহ</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ইংরেজি</p>
                                                <p><i>📞</i> ০১৬৮৫ ৯৮৫৭৮০</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">দীপিকা চৌধুরী</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ইংরেজি</p>
                                                <p><i>📞</i> ০১৬৭১ ১৪৬৪৪</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">উম্মে কুলহুম</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ইংরেজি</p>
                                                <p><i>📞</i> ০১৫৫৭ ০৯৩০০৬</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মাহমুদা হায়দার</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ইংরেজি</p>
                                                <p><i>📞</i> ০১৭৫৭ ৭৩৩১৬৮</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. Graphinc Design -->
                <div class="tab-pane fade" id="prog-bba">
                    <ul class="nav nav-tabs s-tabs">
                        <li class="nav-item"><button class="nav-link s-btn active" data-bs-toggle="tab"
                                data-bs-target="#bba-mgt">2601-MANAGEMENT</button></li>
                        <li class="nav-item"><button class="nav-link s-btn" data-bs-toggle="tab"
                                data-bs-target="#bba-acc">2501-ACCOUNTING</button></li>
                        <li class="nav-item"><button class="nav-link s-btn" data-bs-toggle="tab"
                                data-bs-target="#bba-mkt">2301-MARKETING</button></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="bba-mgt">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="ap">Assistant Professor</button> <button class="f-btn"
                                    data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="ap">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. মামুনুর রশিদ</div>
                                            <div class="t-desig">সহকারী অধ্যাপক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ব্যবস্থাপনা</p>
                                                <p><i>📞</i> ০১৯১৫ ৭৩২১০৪</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. সাইফুল ইসলাম</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ব্যবস্থাপনা</p>
                                                <p><i>📞</i> ০১৮২৭ ৭০৯২০০</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মোসা. আফরোজা বেগম</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ব্যবস্থাপনা</p>
                                                <p><i>📞</i> ০১৭১৬ ০৬৩১২৮</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মৌসুমী পারভীন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ব্যবস্থাপনা</p>
                                                <p><i>📞</i> ০১৭১১ ৭১৫০৮</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. আবু ইউসুফ</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ব্যবস্থাপনা</p>
                                                <p><i>📞</i> ০১৭১১ ০২০৬৬০</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">শারমিন ফাতেমা</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ব্যবস্থাপনা</p>
                                                <p><i>📞</i> ০১৯৫৬ ১০৮০০৬</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="bba-acc">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. আবু মুছা</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> হিসাববিজ্ঞান</p>
                                                <p><i>📞</i> ০১৯২০ ০৯৩০০৪</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">সৈয়দ আহম্মদ ভূঁইয়া</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> হিসাববিজ্ঞান</p>
                                                <p><i>📞</i> ০১৮৮৩ ৮৬৮৫৮২</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="bba-mkt">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">রুবিনা ইয়াছমিন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> মার্কেটিং</p>
                                                <p><i>📞</i> ০১৭১২ ৯৮৯৯০৪</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. সবুজ মিয়া</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> মার্কেটিং</p>
                                                <p><i>📞</i> ০১৯১৫ ৭৯৪২৩১</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. সোহাগ মিয়া</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> মার্কেটিং</p>
                                                <p><i>📞</i> ০১৭৪৬ ০৫৭০৮৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 5. Web Design -->
                <div class="tab-pane fade" id="prog-deg">
                    <ul class="nav nav-tabs s-tabs">
                        <li class="nav-item"><button class="nav-link s-btn active" data-bs-toggle="tab"
                                data-bs-target="#deg-ba">B.A.</button></li>
                        <li class="nav-item"><button class="nav-link s-btn" data-bs-toggle="tab"
                                data-bs-target="#deg-bss">B.S.S.</button></li>
                        <li class="nav-item"><button class="nav-link s-btn" data-bs-toggle="tab"
                                data-bs-target="#deg-bbs">B.B.S.</button></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="deg-ba">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">সুলতানা পারভীন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> বাংলা</p>
                                                <p><i>📞</i> ০১৭০৯ ৫১৬৫৭৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">শাকিলা জেসমিন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> বাংলা</p>
                                                <p><i>📞</i> ০১৮১৫ ৪৭৫৪৭৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. ওমর ফারুক</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ইতিহাস</p>
                                                <p><i>📞</i> ০১৮৪০ ৭৮২৬৫৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="deg-bss">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">ফেরদৌসী আক্তার</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> সমাজকর্ম</p>
                                                <p><i>📞</i> ০১৭১৭ ৮৩৪৮৯১</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. আবু তাহের</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> সমাজবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৭১৬ ৩৪৯৪১২</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মোসাম্মৎ ফরিদা ইয়াছমিন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> রাষ্ট্রবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৮১৯ ১৪৪২১১</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">জান্নাতুল ফেরদৌস</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> রাষ্ট্রবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৯০৭ ০৮৩৯৩০</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="deg-bbs">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">সৈয়দ আহম্মদ ভূঁইয়া</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> হিসাববিজ্ঞান</p>
                                                <p><i>📞</i> ০১৮৮৩ ৮৬৮৫৮২</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মোসা. আফরোজা বেগম</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ব্যবস্থাপনা</p>
                                                <p><i>📞</i> ০১৭১৬ ০৬৩১২৮</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 6. Accounting For Freelancing -->
                <div class="tab-pane fade" id="prog-deg">
                    <ul class="nav nav-tabs s-tabs">
                        <li class="nav-item"><button class="nav-link s-btn active" data-bs-toggle="tab"
                                data-bs-target="#deg-ba">B.A.</button></li>
                        <li class="nav-item"><button class="nav-link s-btn" data-bs-toggle="tab"
                                data-bs-target="#deg-bss">B.S.S.</button></li>
                        <li class="nav-item"><button class="nav-link s-btn" data-bs-toggle="tab"
                                data-bs-target="#deg-bbs">B.B.S.</button></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="deg-ba">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">সুলতানা পারভীন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> বাংলা</p>
                                                <p><i>📞</i> ০১৭০৯ ৫১৬৫৭৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">শাকিলা জেসমিন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> বাংলা</p>
                                                <p><i>📞</i> ০১৮১৫ ৪৭৫৪৭৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. ওমর ফারুক</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ইতিহাস</p>
                                                <p><i>📞</i> ০১৮৪০ ৭৮২৬৫৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="deg-bss">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">ফেরদৌসী আক্তার</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> সমাজকর্ম</p>
                                                <p><i>📞</i> ০১৭১৭ ৮৩৪৮৯১</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. আবু তাহের</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> সমাজবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৭১৬ ৩৪৯৪১২</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মোসাম্মৎ ফরিদা ইয়াছমিন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> রাষ্ট্রবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৮১৯ ১৪৪২১১</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">জান্নাতুল ফেরদৌস</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> রাষ্ট্রবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৯০৭ ০৮৩৯৩০</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="deg-bbs">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">সৈয়দ আহম্মদ ভূঁইয়া</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> হিসাববিজ্ঞান</p>
                                                <p><i>📞</i> ০১৮৮৩ ৮৬৮৫৮২</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মোসা. আফরোজা বেগম</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ব্যবস্থাপনা</p>
                                                <p><i>📞</i> ০১৭১৬ ০৬৩১২৮</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- 7. Professional Customer Services -->
                <div class="tab-pane fade" id="prog-deg">
                    <ul class="nav nav-tabs s-tabs">
                        <li class="nav-item"><button class="nav-link s-btn active" data-bs-toggle="tab"
                                data-bs-target="#deg-ba">B.A.</button></li>
                        <li class="nav-item"><button class="nav-link s-btn" data-bs-toggle="tab"
                                data-bs-target="#deg-bss">B.S.S.</button></li>
                        <li class="nav-item"><button class="nav-link s-btn" data-bs-toggle="tab"
                                data-bs-target="#deg-bbs">B.B.S.</button></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="deg-ba">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">সুলতানা পারভীন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> বাংলা</p>
                                                <p><i>📞</i> ০১৭০৯ ৫১৬৫৭৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">শাকিলা জেসমিন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> বাংলা</p>
                                                <p><i>📞</i> ০১৮১৫ ৪৭৫৪৭৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. ওমর ফারুক</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ইতিহাস</p>
                                                <p><i>📞</i> ০১৮৪০ ৭৮২৬৫৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="deg-bss">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">ফেরদৌসী আক্তার</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> সমাজকর্ম</p>
                                                <p><i>📞</i> ০১৭১৭ ৮৩৪৮৯১</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. আবু তাহের</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> সমাজবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৭১৬ ৩৪৯৪১২</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মোসাম্মৎ ফরিদা ইয়াছমিন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> রাষ্ট্রবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৮১৯ ১৪৪২১১</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">জান্নাতুল ফেরদৌস</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> রাষ্ট্রবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৯০৭ ০৮৩৯৩০</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="deg-bbs">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">সৈয়দ আহম্মদ ভূঁইয়া</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> হিসাববিজ্ঞান</p>
                                                <p><i>📞</i> ০১৮৮৩ ৮৬৮৫৮২</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মোসা. আফরোজা বেগম</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ব্যবস্থাপনা</p>
                                                <p><i>📞</i> ০১৭১৬ ০৬৩১২৮</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- 8. Professional Back-Office Services -->
                <div class="tab-pane fade" id="prog-deg">
                    <ul class="nav nav-tabs s-tabs">
                        <li class="nav-item"><button class="nav-link s-btn active" data-bs-toggle="tab"
                                data-bs-target="#deg-ba">B.A.</button></li>
                        <li class="nav-item"><button class="nav-link s-btn" data-bs-toggle="tab"
                                data-bs-target="#deg-bss">B.S.S.</button></li>
                        <li class="nav-item"><button class="nav-link s-btn" data-bs-toggle="tab"
                                data-bs-target="#deg-bbs">B.B.S.</button></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="deg-ba">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">সুলতানা পারভীন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> বাংলা</p>
                                                <p><i>📞</i> ০১৭০৯ ৫১৬৫৭৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">শাকিলা জেসমিন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> বাংলা</p>
                                                <p><i>📞</i> ০১৮১৫ ৪৭৫৪৭৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. ওমর ফারুক</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ইতিহাস</p>
                                                <p><i>📞</i> ০১৮৪০ ৭৮২৬৫৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="deg-bss">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">ফেরদৌসী আক্তার</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> সমাজকর্ম</p>
                                                <p><i>📞</i> ০১৭১৭ ৮৩৪৮৯১</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. আবু তাহের</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> সমাজবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৭১৬ ৩৪৯৪১২</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মোসাম্মৎ ফরিদা ইয়াছমিন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> রাষ্ট্রবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৮১৯ ১৪৪২১১</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">জান্নাতুল ফেরদৌস</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> রাষ্ট্রবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৯০৭ ০৮৩৯৩০</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="deg-bbs">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">সৈয়দ আহম্মদ ভূঁইয়া</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> হিসাববিজ্ঞান</p>
                                                <p><i>📞</i> ০১৮৮৩ ৮৬৮৫৮২</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মোসা. আফরোজা বেগম</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ব্যবস্থাপনা</p>
                                                <p><i>📞</i> ০১৭১৬ ০৬৩১২৮</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- 9. Professional Digital Content Management -->
                <div class="tab-pane fade" id="prog-deg">
                    <ul class="nav nav-tabs s-tabs">
                        <li class="nav-item"><button class="nav-link s-btn active" data-bs-toggle="tab"
                                data-bs-target="#deg-ba">B.A.</button></li>
                        <li class="nav-item"><button class="nav-link s-btn" data-bs-toggle="tab"
                                data-bs-target="#deg-bss">B.S.S.</button></li>
                        <li class="nav-item"><button class="nav-link s-btn" data-bs-toggle="tab"
                                data-bs-target="#deg-bbs">B.B.S.</button></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="deg-ba">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">সুলতানা পারভীন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> বাংলা</p>
                                                <p><i>📞</i> ০১৭০৯ ৫১৬৫৭৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">শাকিলা জেসমিন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> বাংলা</p>
                                                <p><i>📞</i> ০১৮১৫ ৪৭৫৪৭৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. ওমর ফারুক</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ইতিহাস</p>
                                                <p><i>📞</i> ০১৮৪০ ৭৮২৬৫৫</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="deg-bss">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">ফেরদৌসী আক্তার</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> সমাজকর্ম</p>
                                                <p><i>📞</i> ০১৭১৭ ৮৩৪৮৯১</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মো. আবু তাহের</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> সমাজবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৭১৬ ৩৪৯৪১২</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মোসাম্মৎ ফরিদা ইয়াছমিন</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> রাষ্ট্রবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৮১৯ ১৪৪২১১</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">জান্নাতুল ফেরদৌস</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> রাষ্ট্রবিজ্ঞান</p>
                                                <p><i>📞</i> ০১৯০৭ ০৮৩৯৩০</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="deg-bbs">
                            <div class="d-filters"><button class="f-btn active" data-f="all">All</button> <button
                                    class="f-btn" data-f="lec">Lecturer</button></div>
                            <div class="teacher-list">
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">সৈয়দ আহম্মদ ভূঁইয়া</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> হিসাববিজ্ঞান</p>
                                                <p><i>📞</i> ০১৮৮৩ ৮৬৮৫৮২</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                                <div class="t-card" data-d="lec">
                                    <div class="card-top">
                                        <div class="t-img-wrap"><img
                                                src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png"
                                                class="t-img" alt="Teacher"></div>
                                        <div class="t-info">
                                            <div class="t-name">মোসা. আফরোজা বেগম</div>
                                            <div class="t-desig">প্রভাষক</div>
                                            <div class="t-det">
                                                <p><i>🎓</i> ব্যবস্থাপনা</p>
                                                <p><i>📞</i> ০১৭১৬ ০৬৩১২৮</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="profile-btn-wrap"><a href="#" class="profile-btn">👤 Profile
                                            &gt;</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>

        <!-- ==============================================
             DUET STYLE PREMIUM DARK FOOTER
             ============================================== -->
        <footer class="premium-footer"
            style="background-color: var(--footer-bg); color: #a0aec0; padding: 80px 0 20px 0; position: relative; font-family: 'Hind Siliguri', sans-serif;">
            <div class="footer-badge"
                style="position: absolute; top: -22px; left: 10%; background-color: var(--primary-green); color: var(--white); font-size: 20px; font-weight: 800; padding: 10px 35px; border-radius: 4px; box-shadow: 0 10px 20px rgba(0, 106, 78, 0.3); text-transform: uppercase;">
                Get in Touch</div>

            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-4 col-md-6">
                        <h4 class="footer-col-title">STUDEENT SUPPORT</h4>
                        <ul class="footer-link-list">
                            <li><a href="#">COURSE CALENDAR</a></li>
                            <li><a href="#">FREE COURSE ADMISSION</a></li>
                            <li><a href="#">03 & O6 MONTH COURSE DETAILS</a></li>
                            <li><a href="#">ADMISSION FROM</a></li>
                        </ul>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <h4 class="footer-col-title">IMPORTANT LINK</h4>
                        <ul class="footer-link-list">
                            <li><a href="#">FREE COURSE</a></li>
                            <li><a href="#">GOVT. FREE COURSE</a></li>
                            <li><a href="apa-agreement.html">OUR VALUEABLE COURSES</a></li>
                            <li><a href="#">CAREER GUIDELINE</a></li>
                            <li><a href="news.html">E-LEARNING & EARNING</a></li>
                            <li><a href="news.html">DOWNLOAD ADMINISTATION FROM</a></li>
                        </ul>
                    </div>

                    <div class="col-lg-4 col-md-12">
                        <div class="footer-map">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14639.541533355525!2d91.1534000554199!3d23.464598500000008!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x37547f3f0db2dc1d%3A0x8f5695998aff4a9e!2sNAZRUL%20IT%20INSTITUTE!5e0!3m2!1sen!2sbd!4v1775994363465!5m2!1sen!2sbd"
                                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <ul class="footer-contact-list">
                            <li><i class="fa-solid fa-location-dot"></i>
                                <div><strong>ADDRESS:</strong> NAZRUL IT INSTITUTE, ADARSHA SADAR, CUMILLA-3500.</div>
                            </li>
                            <li><i class="fa-solid fa-phone"></i>
                                <div><strong>PHONE:</strong> +880 1571-078111</div>
                            </li>
                            <li><i class="fa-solid fa-envelope"></i>
                                <div><strong>E-mail:</strong> info@nazrulitinstitute.com</div>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="footer-bottom-bar">
                    <div class="d-flex align-items-center flex-wrap gap-3">
                        <a href="#" class="text-decoration-none d-flex align-items-center gap-2"
                            style="color: #a0aec0;">
                            <img src="image/NIT.png" alt="Logo"
                                style="width: 50px; height: 50px; border-radius: 100%;">
                            <span style="font-weight: 700;">NAZRUL IT INSTITUTE</span>
                        </a>

                    </div>
                    <div class="mt-3 mt-md-0"><a href="#" class="admin-msg-btn">MASSAGE TO ADMIN <i
                                class="fa-solid fa-angle-right"></i></a></div>
                    <div class="copyright-text">NAZRUL IT INSTITUTE &copy; 2026 | DEVELOPED BY <strong>SOHEL IT CARE
                            AGENCY</strong></div>
                </div>
            </div>
        </footer>

        <!-- Scroll to Top Button -->
        <a href="#" class="scroll-top-btn" id="scrollTopBtn"
            style="position: fixed; bottom: 30px; right: 30px; background: var(--primary-green); color: var(--white); width: 45px; height: 45px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 20px; text-decoration: none; box-shadow: 0 4px 15px rgba(0,0,0,0.3); transition: all 0.3s ease; opacity: 0; visibility: hidden; z-index: 999;"><i
                class="fa-solid fa-chevron-up"></i></a>

        <!-- Bootstrap 5 JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="navbar.js" defer></script>

        <script>
            // Custom Filter Logic for Teacher Designations
            document.addEventListener("DOMContentLoaded", function() {
                document.querySelectorAll('.f-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        let group = this.closest('.d-filters');
                        group.querySelectorAll('.f-btn').forEach(b => b.classList.remove('active'));
                        this.classList.add('active');

                        let filterVal = this.getAttribute('data-f');
                        let pane = this.closest('.tab-pane.active') || this.closest('.tab-pane');
                        pane.querySelectorAll('.t-card').forEach(card => {
                            if (filterVal === 'all' || card.getAttribute('data-d') ===
                                filterVal) {
                                card.style.display = 'flex';
                            } else {
                                card.style.display = 'none';
                            }
                        });
                    });
                });
            });

            // Mobile Menu Toggle
            function toggleMenu() {
                document.getElementById("navMenu").classList.toggle("active");
            }

            // Floating Sidebar Toggle
            const fsToggleBtn = document.querySelector('.fs-toggle-btn');
            if (fsToggleBtn) {
                const fSidebar = document.querySelector('.floating-sidebar');
                let fsOpen = false;

                fsToggleBtn.addEventListener('click', () => {
                    if (!fsOpen) {
                        fSidebar.style.left = '0';
                        fsToggleBtn.innerHTML = '<i class="fa-solid fa-times"></i>';
                        fsOpen = true;
                    } else {
                        fSidebar.style.left = '-260px';
                        fsToggleBtn.innerHTML = '<i class="fa-solid fa-link"></i>';
                        fsOpen = false;
                    }
                });
            }

            // Scroll to Top Logic
            const scrollTopBtn = document.getElementById("scrollTopBtn");
            window.onscroll = function() {
                if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
                    scrollTopBtn.style.opacity = "1";
                    scrollTopBtn.style.visibility = "visible";
                } else {
                    scrollTopBtn.style.opacity = "0";
                    scrollTopBtn.style.visibility = "hidden";
                }
            };
            scrollTopBtn.addEventListener("click", function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        </script>



        <script>
            // ================= FILTER =================

            const filterButtons =
                document.querySelectorAll(".f-btn");

            const mentorCards =
                document.querySelectorAll(".t-card");

            filterButtons.forEach(button => {

                button.addEventListener("click", () => {

                    // REMOVE ACTIVE

                    filterButtons.forEach(btn => {

                        btn.classList.remove("active");

                    });

                    // ADD ACTIVE

                    button.classList.add("active");

                    // GET FILTER VALUE

                    const filter =
                        button.getAttribute("data-f");

                    // LOOP CARD

                    mentorCards.forEach(card => {

                        if (

                            filter === "all" ||

                            card.getAttribute("data-d") ===
                            filter

                        ) {

                            card.style.display = "block";

                        } else {

                            card.style.display = "none";

                        }

                    });

                });

            });
        </script>

    @endsection
