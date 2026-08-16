@extends('layout.bioplate')

@section('title', 'Home Page')

@section('content')

    <section>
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

        <!-- Scrolling Notice -->
        <div class="scrolling-notice">
            <div class="scrolling-title">LATEST UPDATE</div>
            <div class="scrolling-content">
                <div class="marquee-text">

                    @foreach ($notices as $notice)
                        {{ $notice->notice_text }}

                        &nbsp;&nbsp;&nbsp; | &nbsp;&nbsp;&nbsp;
                    @endforeach

                </div>
            </div>
        </div>

        <!-- Main Banner Slider -->
        <div id="mainBannerCarousel" class="carousel slide banner-slider" data-bs-ride="carousel" data-bs-interval="4000">
            <div class="carousel-indicators" style="bottom: 30px;">
                <button type="button" data-bs-target="#mainBannerCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#mainBannerCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#mainBannerCarousel" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="banner-overlay"></div>
                    <img src="image/1.....png" class="d-block w-100 banner-img" alt="College Field Aerial View">
                    <div class="carousel-caption banner-caption">
                        <h2>WELCOME TO NAZRUL IT INSTITUTE</h2>
                        <p>PRACTICAL IT TRAINING, EXPERT MENTORS & CAREER SUPPORT</p>
                        <a href="#" class="banner-btn">GET ADMISSION INFORMATION</a>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="banner-overlay"></div>
                    <img src="image/LAB-1.jpeg" class="d-block w-100 banner-img" alt="Main College Building">
                    <div class="carousel-caption banner-caption">
                        <h2>BUILD YOUR FUTURE IN A SMART IT LAB</h2>
                        <p>START YOUR SKILL JOURNEY TODAY</p>
                        <a href="#" class="banner-btn">COME VISIT OUR LAB</a>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="banner-overlay"></div>
                    <img src="image/LAB-2.jpeg" class="d-block w-100 banner-img" alt="College Bus">
                    <div class="carousel-caption banner-caption">
                        <h2>UPGRADE YOUR SKILLS WITH SMART IT TRAINING</h2>
                        <p>YOUR CAREER STARTS HERE</p>
                        <a href="#" class="banner-btn">OUR MILESTONES & ACHIEVEMENTS</a>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#mainBannerCarousel"
                data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
            <button class="carousel-control-next" type="button" data-bs-target="#mainBannerCarousel"
                data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>

        <!-- Quick Links (Color & Watermark Effect) -->
        <div class="container quick-links-wrapper">
            <div class="row justify-content-center g-4">
                <div class="col-lg-3 col-md-6">
                    <a href="#" class="quick-card bg-card-1">
                        <i class="fa-solid fa-graduation-cap bg-icon"></i>
                        <div class="quick-content">
                            <div class="quick-icon"><i class="fa-solid fa-user-plus"></i></div>
                            <h4>ADMISSION INFORMATION</h4>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <a href="#" class="quick-card bg-card-2">
                        <i class="fa-regular fa-calendar-check bg-icon"></i>
                        <div class="quick-content">
                            <div class="quick-icon"><i class="fa-regular fa-calendar-alt"></i></div>
                            <h4>CLASS SCHEDULE</h4>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <a href="#" class="quick-card bg-card-3">
                        <i class="fa-solid fa-chart-bar bg-icon"></i>
                        <div class="quick-content">
                            <div class="quick-icon"><i class="fa-solid fa-chart-line"></i></div>
                            <h4>RESULTS</h4>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <a href="#" class="quick-card bg-card-4">
                        <i class="fa-regular fa-credit-card bg-icon"></i>
                        <div class="quick-content">
                            <div class="quick-icon"><i class="fa-solid fa-building-columns"></i></div>
                            <h4>ONLINE PAYMENT</h4>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Leadership & Notice Area -->
        <div class="container">
            <div class="section-header">
                <span class="sub-title">INSTITUTE ADMISSION & UPDATE</span>
                <h2 class="main-title"> CEO MASSAGE & <span>NOTICE</span></h2>
            </div>
        </div>

        <section class="main-content">
            <div class="leadership-section">
                <div id="leadershipCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#leadershipCarousel" data-bs-slide-to="0"
                            class="active"></button>
                        <button type="button" data-bs-target="#leadershipCarousel" data-bs-slide-to="1"></button>
                    </div>
                    <div class="carousel-inner pb-4">
                        <div class="carousel-item active">
                            <div class="row align-items-center">
                                <div class="col-md-4 leadership-img-box"><img src="our mentor images/CEO UPDATE.png"
                                        alt="Principal"></div>
                                <div class="col-md-8 leadership-content">
                                    <h3 class="internal-title">CEO MASSAGE</h3>
                                    <p class="leadership-quote">"At Nazrul IT Institute, our mission is to empower learners
                                        with practical IT skills aligned with today’s job market. Through quality training,
                                        expert mentorship, and hands-on learning, we prepare students for successful careers
                                        in the digital world."</p>
                                    <div class="leadership-name">MD. NAZRUL ISLAM</div>
                                    <div class="leadership-designation">CEO & FOUNDER, NAZRUL IT INSTITUTE</div>
                                    <a href="#" class="read-more-btn">READ MORE ➔</a>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="row align-items-center">
                                <div class="col-md-4 leadership-img-box"><img
                                        src="our mentor images/MENTOR-6 NAIMUL  SIR.jpg" alt="Vice Principal"></div>
                                <div class="col-md-8 leadership-content">
                                    <h3 class="internal-title">EXECUTIVE DIRECTOR MASSAGE</h3>
                                    <p class="leadership-quote">"Welcome to our organization. As Executive Director, I am
                                        committed to integrity, innovation, and impact. Together, we empower communities,
                                        deliver quality services, and build sustainable futures. Thank you for your trust
                                        and partnership as we continue growing, learning, and creating meaningful change for
                                        those we serve every day globally together."</p>
                                    <div class="leadership-name">MD. NIMUL ISLAM</div>
                                    <div class="leadership-designation">EXECUTIVE DIRECTOR, NAZRUL IT INSTITUTE</div>
                                    <a href="#" class="read-more-btn">READ MORE ➔</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="duet-notice-board">
                <ul class="nav nav-tabs duet-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation"><button class="nav-link active" id="notice-tab"
                            data-bs-toggle="tab" data-bs-target="#notice-pane" type="button"
                            role="tab">Notices</button></li>
                    <li class="nav-item" role="presentation"><button class="nav-link" id="event-tab"
                            data-bs-toggle="tab" data-bs-target="#event-pane" type="button"
                            role="tab">Events</button></li>
                </ul>
                <div class="tab-content duet-tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="notice-pane" role="tabpanel">
                        @foreach ($latestNotices as $notice)
                            <div class="d-n-item">

                                <div class="d-date-box">

                                    <div class="d-month">

                                        {{ $notice->created_at->format('d M') }}

                                    </div>

                                    <div class="d-year">

                                        {{ $notice->created_at->format('Y') }}

                                    </div>

                                </div>

                                <div class="d-n-info">

                                    <a href="{{ route('notice.details', $notice->id) }}" class="d-n-title">

                                        {{ $notice->title }}

                                    </a>

                                    <div class="d-n-cat">

                                        <span>📁</span>

                                        {{ ucfirst($notice->type) }}

                                    </div>

                                </div>

                            </div>
                        @endforeach
                        <a href="{{ route('all.notices') }}"class="view-all-btn-tab">সকল নোটিশ দেখুন ➔</a>
                    </div>
                    <div class="tab-pane fade" id="event-pane" role="tabpanel">
                        <div class="d-n-item">
                            <div class="d-date-box">
                                <div class="d-month">10 MAR</div>
                                <div class="d-year">2026</div>
                            </div>
                            <div class="d-n-info"><a href="events.html" class="d-n-title">বার্ষিক ক্রীড়া প্রতিযোগিতা ও
                                    পুরষ্কার বিতরণী</a>
                                <div class="d-n-cat">📍 কলেজ মাঠ প্রাঙ্গণ | ⏰ সকাল ৯:০০ টা</div>
                            </div>
                        </div>
                        <div class="d-n-item">
                            <div class="d-date-box">
                                <div class="d-month">26 MAR</div>
                                <div class="d-year">2026</div>
                            </div>
                            <div class="d-n-info"><a href="events.html" class="d-n-title">মহান স্বাধীনতা ও জাতীয় দিবস
                                    উদযাপন</a>
                                <div class="d-n-cat">📍 কলেজ মিলনায়তন | ⏰ সকাল ১০:০০ টা</div>
                            </div>
                        </div>
                        <div class="d-n-item">
                            <div class="d-date-box" style="border-color: #f39c12;">
                                <div class="d-month" style="color: #f39c12;">14 APR</div>
                                <div class="d-year" style="background-color: #f39c12;">2026</div>
                            </div>
                            <div class="d-n-info"><a href="events.html" class="d-n-title" style="color: #d35400;">পহেলা
                                    বৈশাখ ও বর্ষবরণ অনুষ্ঠান</a>
                                <div class="d-n-cat">📍 ইনস্টিটিউট ক্যাম্পাস | ⏰ সকাল ৮:০০ টা</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Premium About Us Section -->
        <section class="premium-about-section">
            <div class="container">

                <div class="section-header">
                    <span class="sub-title">NAZRUL IT INSTITUTE</span>
                    <h2 class="main-title">ABOUT <span>US</span></h2>
                </div>

                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="about-text-content">
                            <div class="about-highlight-box">
                                <p>WELCOME TO NAZRUL IT INSTITUTE. WE ARE COMMITTED TO BUILDING A SKILLED, TECHNOLOGY-DRIVEN
                                    WORKFORCE FOR A MORDERN AND PROGRESSIVE NATION.
                                </p>
                            </div>
                            <p class="about-paragraph">
                                Nazrul IT Institute was established in a modern, inspiring, and technology-friendly
                                environment with the aim of promoting IT-based education. Founded through the initiative of
                                visionary individuals passionate about technology and with the support of respected members
                                of the local community, the institute has been continuously working to develop skilled and
                                competent human resources.

                            </p>
                            <div class="about-features">
                                <span><i class="fa-solid fa-circle-check"></i> QUALITY TRAINING</span>
                                <span><i class="fa-solid fa-circle-check"></i> DIGITAL ICT LAB</span>
                                <span><i class="fa-solid fa-circle-check"></i> SKILLED ICT TRAINER</span>
                            </div>
                            <a href="history.html" class="premium-about-btn">
                                <span>KNOW THE DETAILED HISTORY</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="premium-about-images">
                            <div class="img-wrapper img-shape-1"><img src="LAB IMAGE/qality training.jpeg"
                                    alt="Quality training"></div>
                            <div class="img-wrapper img-shape-2"><img src="LAB IMAGE/quality trainer.jpeg"
                                    alt="Quality trainer"></div>
                            <div class="img-wrapper img-shape-3"><img src="LAB IMAGE/2.jpg" alt="Digital lab"></div>
                            <div class="experience-card">
                                <div class="exp-number">03+</div>
                                <div class="exp-text">YEARS OF<br>GLORIOUS JOURNEY</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Faculty & Programs Section -->
        <section class="faculty-section">
            <div class="container">
                <div class="section-header">
                    <span class="sub-title">COURSE</span>
                    <h2 class="main-title">OUR <span>COURSE DEPARTMENT</span></h2>
                    <p class="title-desc">At Nazrul IT Institute, high-quality and industry-relevant training programs are
                        currently conducted across various modern and career-focused courses.
                    </p>
                </div>

                <div class="faculty-grid">
                    <!-- Program Card 1: Office Application -->
                    <div class="faculty-card">
                        <i class="fa-solid fa-laptop faculty-icon"></i>
                        <h3 class="faculty-title">OFFICE APPLICATION</h3>
                        <p class="faculty-desc">Professional Office Application training delivered by highly skilled
                            instructors with practical and modern teaching methods.</p>
                        <ul class="faculty-list">
                            <li><i class="fa-solid fa-check text-warning me-2"></i> BASIC COMPUTER</li>
                            <li><i class="fa-solid fa-check text-warning me-2"></i> BASIC TO ADVANCED</li>
                            <li><i class="fa-solid fa-check text-warning me-2"></i> ADVANCED EXCEL WITH FREELANCING</li>
                            <li><i class="fa-solid fa-check text-warning me-2"></i> DATA ENTRY WITH FREELANCING</li>
                        </ul>
                        <a href="teachers.html" class="faculty-explore-btn">SEE OUR PROFESSIONAL TRAINER</a>
                    </div>

                    <!-- Program Card 2: Digital Marketing -->
                    <div class="faculty-card">
                        <i class="fa-solid fa-bullhorn faculty-icon"></i>
                        <h3 class="faculty-title">DIGITAL MARKETING</h3>
                        <p class="faculty-desc">Advanced DIGITAL MARKETING training led by industry-expert instructors with
                            real-world strategies and hands-on experience.</p>
                        <ul class="faculty-list">
                            <li><i class="fa-solid fa-check text-warning me-2"></i>SOCIAL MEDIA MARKETING </li>
                            <li><i class="fa-solid fa-check text-warning me-2"></i> DIGITAL MARKETING WITH FREELANCING</li>
                        </ul>
                        <a href="teachers.html" class="faculty-explore-btn">SEE OUR PROFESSIONAL TRAINER</a>
                    </div>

                    <!-- Program Card 3: Graphic Design -->
                    <div class="faculty-card">
                        <i class="fa-solid fa-pen-nib faculty-icon"></i>
                        <h3 class="faculty-title">GRAPHIC DESIGN</h3>
                        <p class="faculty-desc">Professional GRAPHIC DESIGN course designed to build skilled manpower for
                            the corporate world.</p>
                        <ul class="faculty-list">
                            <li><i class="fa-solid fa-check text-warning me-2"></i>PROFESSIONAL GRAPHIC DESIGNER</li>
                            <li><i class="fa-solid fa-check text-warning me-2"></i> GRAPHIC DESIGN FOR FREELANCING</li>
                        </ul>
                        <a href="teachers.html" class="faculty-explore-btn">SEE OUR PROFESSIONAL TRAINER</a>
                    </div>

                    <!-- Program Card 4: Web Design -->
                    <div class="faculty-card">
                        <i class="fa-solid fa-code faculty-icon"></i>
                        <h3 class="faculty-title">WEB DESIGN</h3>
                        <p class="faculty-desc">Professional Web Design training focused on modern UI/UX, responsive
                            layouts, and industry-standard tools for real-world development.</p>
                        <ul class="faculty-list">
                            <li><i class="fa-solid fa-check text-warning me-2"></i> PROFESSIONAL WEB DESIGNER</li>
                            <li><i class="fa-solid fa-check text-warning me-2"></i> WEB DESIGN FOR FREELANCING</li>
                        </ul>
                        <a href="teachers.html" class="faculty-explore-btn">SEE OUR PROFESSIONAL TRAINER</a>
                    </div>

                    <!-- Program Card 5: Accounting for Freelancing -->
                    <div class="faculty-card">
                        <i class="fa-solid fa-calculator faculty-icon"></i>
                        <h3 class="faculty-title">ACCOUNTING FOR FREELANCING</h3>
                        <p class="faculty-desc">Professional Accounting for Freelancing training focused on managing
                            income, expenses, taxes, and financial reporting for online professionals.</p>
                        <ul class="faculty-list">
                            <li><i class="fa-solid fa-check text-warning me-2"></i>BASIC OF ACCOUNTING FOR FREELANCING</li>
                            <li><i class="fa-solid fa-check text-warning me-2"></i> PROFESSIONAL ACCOUNTING FOR FREELANCING
                            </li>
                        </ul>
                        <a href="teachers.html" class="faculty-explore-btn">SEE OUR PROFESSIONAL TRAINER</a>
                    </div>

                    <!-- Program Card 6: Professional Back-Office Service -->
                    <div class="faculty-card">
                        <i class="fa-solid fa-briefcase faculty-icon"></i>
                        <h3 class="faculty-title">PROFESSIONAL BACK-OFFICE SERVICE</h3>
                        <p class="faculty-desc">Professional Back-Office Services training focused on data management,
                            administrative support, and corporate workflow efficiency.</p>
                        <ul class="faculty-list">
                            <li><i class="fa-solid fa-check text-warning me-2"></i>BASIC OF PROFESSIONAL BACK-OFFICE
                                SERVICE</li>
                            <li><i class="fa-solid fa-check text-warning me-2"></i> PROFESSIONAL TRAINING FOR BACK-OFFICE
                                SERVICE</li>
                        </ul>
                        <a href="teachers.html" class="faculty-explore-btn">SEE OUR PROFESSIONAL TRAINER</a>
                    </div>

                    <!-- Program Card 7: Professional Customer Service -->
                    <div class="faculty-card">
                        <i class="fa-solid fa-headset faculty-icon"></i>
                        <h3 class="faculty-title">PROFESSIONAL CUSTOMER SERVICE</h3>
                        <p class="faculty-desc">Professional Customer Service training focused on communication skills,
                            client handling, and delivering excellent customer experience in corporate environments.</p>
                        <ul class="faculty-list">
                            <li><i class="fa-solid fa-check text-warning me-2"></i>BASIC OF PROFESSIONAL CUSTOMER SERVICE
                            </li>
                            <li><i class="fa-solid fa-check text-warning me-2"></i> PROFESSIONAL TRAINING FOR CUSTOMER
                                SERVICE</li>
                        </ul>
                        <a href="teachers.html" class="faculty-explore-btn">SEE OUR PROFESSIONAL TRAINER</a>
                    </div>

                    <!-- Program Card 8: Professional Digital Content Management -->
                    <div class="faculty-card">
                        <i class="fa-solid fa-folder-open faculty-icon"></i>
                        <h3 class="faculty-title">PROFESSIONAL DIGITAL CONTENT MANAGEMENT</h3>
                        <p class="faculty-desc">Professional Digital Content Management training focused on creating,
                            organizing, and managing digital content for effective online presence and branding.</p>
                        <ul class="faculty-list">
                            <li><i class="fa-solid fa-check text-warning me-2"></i>BASIC OF PROFESSIONAL DIGITAL CONTENT
                                MANAGEMENT</li>
                            <li><i class="fa-solid fa-check text-warning me-2"></i> PROFESSIONAL TRAINING FOR DIGITAL
                                CONTENT MANAGEMENT</li>
                        </ul>
                        <a href="teachers.html" class="faculty-explore-btn">SEE OUR PROFESSIONAL TRAINER</a>
                    </div>

                </div>
            </div>
        </section>

        <!-- Animated Statistics Section -->
        <section class="premium-stats-section">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="stat-card">
                            <div class="stat-icon-wrap"><i class="fa-solid fa-user-graduate"></i></div>
                            <div class="stat-number"><span class="counter-num" data-target="1000">0</span><span
                                    class="plus">+</span></div>
                            <div class="stat-text">TOTAL STUDENTS</div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="stat-card">
                            <div class="stat-icon-wrap"><i class="fa-solid fa-chalkboard-user"></i></div>
                            <div class="stat-number"><span class="counter-num" data-target="15">0</span><span
                                    class="plus">+</span></div>
                            <div class="stat-text">PROFESSIONAL TRAINER</div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="stat-card">
                            <div class="stat-icon-wrap"><i class="fa-solid fa-building-columns"></i></div>
                            <div class="stat-number"><span class="counter-num" data-target="10">0</span><span
                                    class="plus" style="color: #fff; font-size: 30px;"></span></div>
                            <div class="stat-text">COURSE DEPARTMENT</div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="stat-card">
                            <div class="stat-icon-wrap"><i class="fa-solid fa-award"></i></div>
                            <div class="stat-number"><span class="counter-num" data-target="95">0</span><span
                                    class="plus" style="color: #fff; font-size: 35px;">%</span></div>
                            <div class="stat-text">PASSING RATE</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- WORLD CLASS GALLERY SECTION -->
        <section class="gallery-section">
            <div class="container">
                <div class="section-header text-center">
                    <span class="sub-title">INSTITUTE GALLERY<span>
                            <h2 class="main-title">PHOTO & VIDEO <span>GALLERY</span></h2>
                            <p class="title-desc mt-3">Some memorable moments from the beautiful classrooms and various
                                colorful events of NAZRUL IT INSTITUTE.</p>
                </div>

                <!-- Gallery Tabs -->
                <ul class="nav nav-pills justify-content-center gallery-tabs" id="galleryTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="photo-tab" data-bs-toggle="tab"
                            data-bs-target="#photo-gallery" type="button" role="tab"><i
                                class="fa-solid fa-image"></i> PHOTOS</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="video-tab" data-bs-toggle="tab" data-bs-target="#video-gallery"
                            type="button" role="tab"><i class="fa-solid fa-circle-play"></i> VIDEOS</button>
                    </li>
                </ul>

                <!-- Gallery Content -->
                <div class="tab-content" id="galleryTabContent">
                    <!-- Photos Tab -->
                    <div class="tab-pane fade show active" id="photo-gallery" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-lg-4 col-md-6">
                                <div class="gallery-item"><img src="image/1 BATCH OUR ADVISOR BREEP.jpg"
                                        alt="1ST BATCH ADVISOR SIR BREFFING">
                                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="gallery-item"><img src="image/2ND BATCH OPENING CLASS.jpg"
                                        alt="2ND BATCH OPENING CLASS">
                                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="gallery-item"><img src="image/2ND BATCH CEO SIR CLASS TIME.jpg"
                                        alt="CEO SIR CLASS TIME">
                                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="gallery-item"><img src="image/2ND BATCH EXAM.jpg" alt="2ND BATCH EXAM">
                                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="gallery-item"><img src="image/7.jpg" alt="STUDENT CERTIFICATE">
                                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="gallery-item"><img src="image/STUDENT CERTIFICATION.jpeg"
                                        alt="STUDENT CERTIFICATE">
                                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Videos Tab -->
                    <div class="tab-pane fade" id="video-gallery" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-lg-4 col-md-6">
                                <div class="gallery-item video-item"><img src="images/gallery-1.jpeg" alt="Video">
                                    <div class="gallery-overlay"><i class="fa-solid fa-circle-play"></i></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="gallery-item video-item"><img src="images/gallery-2.jpeg" alt="Video">
                                    <div class="gallery-overlay"><i class="fa-solid fa-circle-play"></i></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="gallery-item video-item"><img src="images/gallery-3.jpeg" alt="Video">
                                    <div class="gallery-overlay"><i class="fa-solid fa-circle-play"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- LATEST NEWS SECTION -->
        <section class="latest-news-section">
            <div class="container">
                <div class="section-header text-center">
                    <span class="sub-title">UPDATE NEWS</span>
                    <h2 class="main-title">RECENTLY <span>NEWS</span></h2>
                    <p class="title-desc mt-3">Stay updated with the latest news, events, and important announcements from
                        <span>NAZRUL IT INSTITUTE.</span>
                    </p>
                </div>

                <div class="row g-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="news-card">
                            <div class="news-img-wrap">
                                <img src="images/news-iftar.jpg" alt="Iftar Doa">
                                <div class="news-date-badge"><span class="day">০৫</span><span
                                        class="month">মার্চ</span></div>
                            </div>
                            <div class="news-content">
                                <div class="news-meta"><span><i class="fa-solid fa-user-pen"></i> শিক্ষক পরিষদ</span>
                                </div>
                                <h3 class="news-title"><a href="news.html">শিক্ষক পরিষদের আয়োজনে ইফতার ও দোয়া অনুষ্ঠিত</a>
                                </h3>
                                <p class="news-excerpt">কুমিল্লার লালমাই সরকারি কলেজ শিক্ষক পরিষদের আয়োজনে ইফতার ও দোয়া
                                    অনুষ্ঠিত। কলেজের অধ্যক্ষ প্রফেসর ড. আ.ক.ম খলিলুর রহমান...</p>
                                <a href="news.html" class="read-more-link">বিস্তারিত পড়ুন <i
                                        class="fa-solid fa-arrow-right-long"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="news-card">
                            <div class="news-img-wrap">
                                <img src="images/news-21feb.jpg" alt="21st February">
                                <div class="news-date-badge"><span class="day">২১</span><span
                                        class="month">ফেব</span></div>
                            </div>
                            <div class="news-content">
                                <div class="news-meta"><span><i class="fa-solid fa-user-pen"></i> জাতীয় দিবস</span></div>
                                <h3 class="news-title"><a href="news.html">মহান শহীদ দিবস ও আন্তর্জাতিক মাতৃভাষা দিবস
                                        পালিত</a></h3>
                                <p class="news-excerpt">মহান শহীদ দিবস ও আন্তর্জাতিক মাতৃভাষা দিবসে প্রভাত ফেরী, কলেজ শহীদ
                                    মিনারে পুষ্প স্তবক অর্পণ, আলোচনা সভা ও দোয়া অনুষ্ঠিত...</p>
                                <a href="news.html" class="read-more-link">বিস্তারিত পড়ুন <i
                                        class="fa-solid fa-arrow-right-long"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="news-card">
                            <div class="news-img-wrap">
                                <img src="images/news-meeting.jpg" alt="Teachers Meeting">
                                <div class="news-date-badge"><span class="day">০৩</span><span
                                        class="month">ফেব</span></div>
                            </div>
                            <div class="news-content">
                                <div class="news-meta"><span><i class="fa-solid fa-user-pen"></i> শিক্ষক পরিষদ</span>
                                </div>
                                <h3 class="news-title"><a href="news.html">লালমাই সরকারি কলেজের শিক্ষক পরিষদের সভা
                                        অনুষ্ঠিত</a></h3>
                                <p class="news-excerpt">লালমাই সরকারি কলেজের শিক্ষক পরিষদের সভা অনুষ্ঠিত হয়। উক্ত সভায়
                                    সভাপতিত্ব করেন নতুন যোগদানকৃত অধ্যক্ষ প্রফেসর ড. আ.ক.ম খলিলুর রহমান...</p>
                                <a href="news.html" class="read-more-link">বিস্তারিত পড়ুন <i
                                        class="fa-solid fa-arrow-right-long"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="news-card">
                            <div class="news-img-wrap">
                                <img src="images/news-joining.jpg" alt="Principal Joining">
                                <div class="news-date-badge"><span class="day">২৯</span><span
                                        class="month">জানু</span></div>
                            </div>
                            <div class="news-content">
                                <div class="news-meta"><span><i class="fa-solid fa-user-pen"></i> কলেজ প্রশাসন</span>
                                </div>
                                <h3 class="news-title"><a href="news.html">লালমাই সরকারি কলেজে নতুন অধ্যক্ষের যোগদান</a>
                                </h3>
                                <p class="news-excerpt">লালমাই সরকারি কলেজে অধ্যক্ষ হিসেবে যোগদান করতে এলেন জনাব অধ্যাপক ড.
                                    আবুল কাসেম মোহাম্মদ খলিলুর রহমান। ফুল দিয়ে বরণ করেন...</p>
                                <a href="news.html" class="read-more-link">বিস্তারিত পড়ুন <i
                                        class="fa-solid fa-arrow-right-long"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <a href="news.html" class="view-all-news-btn">সকল খবর দেখুন <i
                            class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </section>

        <!-- DUET STYLE PREMIUM DARK FOOTER -->


        <!-- Scroll to Top Button -->
        <a href="#" class="scroll-top-btn" id="scrollTopBtn"><i class="fa-solid fa-chevron-up"></i></a>

        <!-- Bootstrap 5 JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="navbar.js" defer></script>

        <script>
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

            // Mobile Menu Toggle
            function toggleMenu() {
                document.getElementById("navMenu").classList.toggle("active");
            }

            // Scroll to Top Logic
            const scrollTopBtn = document.getElementById("scrollTopBtn");
            window.onscroll = function() {
                if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
                    scrollTopBtn.classList.add("show");
                } else {
                    scrollTopBtn.classList.remove("show");
                }
            };
            scrollTopBtn.addEventListener("click", function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Animated Statistics Counter
            document.addEventListener("DOMContentLoaded", () => {
                const counters = document.querySelectorAll('.counter-num');
                const speed = 150;

                const animateCounters = () => {
                    counters.forEach(counter => {
                        const updateCount = () => {
                            const target = +counter.getAttribute('data-target');
                            const count = +counter.innerText;
                            const inc = target / speed;

                            if (count < target) {
                                counter.innerText = Math.ceil(count + inc);
                                setTimeout(updateCount, 15);
                            } else {
                                counter.innerText = target;
                            }
                        };
                        updateCount();
                    });
                };

                const observer = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            animateCounters();
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.5
                });

                const statsSection = document.querySelector('.premium-stats-section');
                if (statsSection) {
                    observer.observe(statsSection);
                }
            });
        </script>
    </section>

@endsection
