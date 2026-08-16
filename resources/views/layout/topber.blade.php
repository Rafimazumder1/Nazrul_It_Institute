<div class="duet-topbar d-none d-lg-block">
    <div class="topbar-wrapper">
        <div class="topbar-left-area d-flex gap-4">
            <a href="{{ route('login') }}" target="_blank" class="student-login-link"><i
                    class="fa-solid fa-user-graduate"></i> STUDENTS PORTAL</a>
            <a href="{{ route('login') }}" target="_blank" class="student-login-link teacher" style="color: #10b981;"><i
                    class="fa-solid fa-chalkboard-user"></i> TEACHER PORTAL</a>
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
                <a href="https://www.youtube.com/@NazrulIT_Institute"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Topbar (Mobile Only) -->
<div class="topbar d-lg-none flex-wrap gap-2 justify-content-center">
    <div class="w-100 text-center"><span style="color:#f1f1f1;"><i class="fa-solid fa-envelope me-1"></i>
            info@nazrulitinstitute.com</span></div>
    <div class="topbar-right d-flex gap-3 justify-content-center w-100">
        <a href="https://ims.lalmaigc.edu.bd/" target="_blank" class="student-login-btn"><i
                class="fa-solid fa-user-graduate"></i>STUDENT PORTAL</a>
        <a href="https://ims.lalmaigc.edu.bd/" target="_blank" class="student-login-btn"
            style="background-color: #10b981; border-color: #10b981;"><i class="fa-solid fa-chalkboard-user"></i>
            TEACHER PORTAL</a>
    </div>
</div>

<!-- Header & Navbar -->
<header>
    <div class="header-top">
        <div class="logo-section"><img src="{{ asset('image/NIT.png') }}" alt="Logo">
            <div class="logo-text">
                <h1>NAZRUL IT INSTITUTE</h1>
                <p>YOUR IT DREAM START HERE</p>
            </div>
        </div>
        {{-- <div class="-mb-px ml-5">
            <a href="certificate verification.html" class="btn btn-primary">Certificate Verification</a>
        </div> --}}
    </div>
    <nav class="college-navbar">
        <input type="checkbox" id="menu-toggle">
        <label for="menu-toggle" class="menu-btn"><i class="fa-solid fa-bars"></i> MENU</label>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}">HOME</a></li>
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
            {{-- <li>
                <a href="#">FREE COURSES ▾</a>
                <ul class="college-dropdown">
                    <li><a href="gov_project.html">GOVERNMENT PROJECT</a></li>
                    <li><a href="####">ICT SKILL DEVELOPMENT COURSE</a></li>
                </ul>
            </li> --}}


            {{-- free course dropdown menu --}}
            <li>

                <a href="#">

                    FREE COURSES ▾

                </a>

                <ul class="college-dropdown">

                    @foreach ($courseCategories as $category)
                        <li>

                            <a href="{{ route('course.category.show', $category->slug) }}">

                                {{ strtoupper($category->name) }}

                            </a>

                        </li>
                    @endforeach

                </ul>

            </li>



            <!-- MEGA MENU: প্রশাসন -->
            <li>
                <a href="{{ route('paid.course.all') }}">PAID COURSE ▾</a>

                <ul class="college-dropdown">

                    <li>
                        <a href="{{ route('paid.course.all') }}">
                            ALL COURSES
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('paid.course.online') }}">
                            ONLINE COURSES
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('paid.course.offline') }}">
                            OFFLINE COURSES
                        </a>
                    </li>

                </ul>
            </li>

            <!-- MEGA MENU: একাডেমিক -->
            {{-- <li class="has-mega-menu">
                <a href="#">COURSE ▾</a>
                <div class="mega-menu">
                    <div class="mega-col">
                        <h4>INSTITUTE INFORMATION</h4>
                        <ul class="mega-list">
                            <li><a href="#"><i class="fa-solid fa-chevron-right"></i> COURSE CALENDAR</a></li>
                            <li><a href="#"><i class="fa-solid fa-chevron-right"></i> COURSE MODULE</a></li>
                            <li><a href="#"><i class="fa-solid fa-chevron-right"></i> CLASS SHEDULE</a></li>
                            <li><a href="#"><i class="fa-solid fa-chevron-right"></i> EXAM SHEDULE</a></li>
                        </ul>
                    </div>
                    <div class="mega-col">
                        <h4>OFFICE APPLICATION</h4>
                        <ul class="mega-list">
                            <li><a href="#"><i class="fa-solid fa-chevron-right"></i> BASIC COMPURTER</a></li>
                            <li><a href="#"><i class="fa-solid fa-chevron-right"></i> BASIC TO ADVANCED</a></li>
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
                            <li><a href="#"><i class="fa-solid fa-chevron-right"></i> WEB DESIGN AND DEVELOPMENT
                                    FOR FREELANCING </a></li>
                        </ul>
                    </div>
                    <div class="mega-col">
                        <h4>OUR PROFESSIONAL COURSES</h4>
                        <ul class="mega-list">
                            <li><a href="#"><i class="fa-solid fa-chevron-right"></i> ACCOUNTING WITH
                                    FREELANCING</a></li>
                            <li><a href="#"><i class="fa-solid fa-chevron-right"></i> PROFESSIONAL BACK-OFFICE
                                    SERVICE</a></li>
                            <li><a href="#"><i class="fa-solid fa-chevron-right"></i> PROFESSIONAL CUSTOMER
                                    SERVICE</a></li>
                            <li><a href="#"><i class="fa-solid fa-chevron-right"></i> PROFESSIONAL DIGITAL
                                    CONTENT MANAGEMENT</a></li>
                        </ul>
                    </div>
                </div>
            </li> --}}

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
                            <li><a href="#"><i class="fa-solid fa-chevron-right"></i> 100% SCHOLARSHIP</a></li>
                            <li><a href="#"><i class="fa-solid fa-chevron-right"></i> 24/7 LIFETIME SUPPORT</a>
                            </li>
                            <li><a href="#"><i class="fa-solid fa-chevron-right"></i> CAREER GUIDELINE</a></li>
                            <li><a href="#"><i class="fa-solid fa-chevron-right"></i> TOUR FACILITY</a></li>
                        </ul>
                    </div>
                </div>
            </li>
            <li>
                <a href="#">NOTICE BOARD ▾</a>
                <ul class="college-dropdown">
                    <li><a href="{{ route('all.notices') }}">ALL NOTICE</a></li>
                    <li><a href="{{ route('institute.notices') }}">INSTITUTE NOTICE</a></li>
                    <li><a href="{{ route('admission.notices') }}">ADMISSION NOTICE</a></li>
                    {{-- <li><a href="news.html">NOTICE & UPDATE</a></li> --}}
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
            <li><a href="{{ route('certificate.verify') }}"class="btn btn-danger ml-3 ">Certificate Verification</a>
            </li>

        </ul>
    </nav>
</header>
