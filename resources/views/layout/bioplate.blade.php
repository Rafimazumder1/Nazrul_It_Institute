<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <title>BEST IT TRAINING INSTITUTE IN CUMILLA</title> --}}
    <title>@yield('title')</title>

    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- ===== GOOGLE SEARCH CONSOLE ===== -->
    <meta name="google-site-verification" content="PASTE_YOUR_CODE_HERE">
    
    <!-- Favicon -->
    <link rel="icon"href="{{ asset('image/favicon.ico.PNG') }}" type="image/png">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700;800&display=swap');

        :root {
            --primary-green: #006A4E;
            --accent-red: #DA291C;
            --bg-light: #F4F7F6;
            --text-dark: #1A1A1A;
            --white: #FFFFFF;
            --border-color: #EAEAEA;
            --footer-bg: #1f2937;
        }

        html {
            scroll-behavior: smooth; /* Smooth scrolling for APA link */
        }

        body { background-color: var(--bg-light); color: var(--text-dark); font-family: 'Hind Siliguri', sans-serif; margin: 0; padding: 0; overflow-x: hidden; }

        /* ==============================================
           DUET STYLE TOP MENU (Reverted to Original Clean Design)
           ============================================== */
        .duet-topbar { background-color: #454d55; padding: 8px 0; color: #d1d5db; }
        .topbar-wrapper { display: flex; justify-content: space-between; align-items: center; max-width: 1350px; margin: 0 auto; padding: 0 20px; }
        .student-login-link { color: #f8b400; font-weight: 700; font-size: 13px; text-decoration: none; display: flex; align-items: center; gap: 6px; transition: 0.3s; text-transform: uppercase;}
        .student-login-link:hover { color: var(--white); }
        .topbar-right-area { display: flex; align-items: center; }
        .top-menu-list { list-style: none; margin: 0; padding: 0; display: flex; align-items: center; }
        .top-menu-list li { border-right: 1px solid #6c757d; }
        .top-menu-list li:last-child { border-right: none; }
        .top-menu-list li a { color: #e2e8f0; text-decoration: none; font-size: 13px; font-weight: 600; padding: 0 14px; display: flex; align-items: center; gap: 6px; transition: 0.3s; }
        .top-menu-list li a:hover { color: #10b981; }
        .top-social-icons { display: flex; gap: 8px; margin-left: 20px; }
        .top-social-icons a { background-color: #10b981; color: var(--white); width: 26px; height: 26px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; text-decoration: none; transition: 0.3s; }
        .top-social-icons a:hover { background-color: var(--white); color: #10b981; }

        /* Mobile Topbar */
        .topbar { background-color: var(--primary-green); color: var(--white); padding: 8px 20px; display: flex; justify-content: space-between; align-items: center; font-size: 14px; font-weight: 500;}
        .student-login-btn { background-color: var(--accent-red); color: var(--white); text-decoration: none; padding: 5px 15px; border-radius: 20px; font-weight: 700; font-size: 13px; display: inline-flex; align-items: center; gap: 5px; transition: 0.3s; text-transform: uppercase; border: 1px solid var(--accent-red);}
        .student-login-btn:hover { background-color: var(--white); color: var(--accent-red); }

        /* --- Header --- */
        header { background-color: var(--white); box-shadow: 0 4px 15px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000; }
        .header-top { display: flex; justify-content: center; align-items: center; padding: 15px 20px; border-bottom: 1px solid var(--border-color); }
        .logo-section { display: flex; align-items: center; gap: 15px; }
        .logo-section img { width: 75px; height: 75px; border-radius: 50%; }
        .logo-text h1 { color: var(--primary-green); font-size: 30px; font-weight: 800; margin: 0; line-height: 1.1;}
        .logo-text p { font-size: 16px; color: var(--accent-red); font-weight: 700; margin: 0; }

        /* --- Navbar & Mega Menu --- */
        .college-navbar { background-color: var(--primary-green); display: flex; justify-content: center; width: 100%; position: relative;}
        .menu-btn { display: none; color: var(--white); padding: 12px 20px; cursor: pointer; font-size: 18px; font-weight: bold; width: 100%; text-align: center; background-color: var(--primary-green); border: none;}
        #menu-toggle { display: none; }
        .nav-links { list-style: none; display: flex; flex-wrap: wrap; justify-content: center; margin: 0; padding: 0; position: relative;}
        .nav-links > li { position: relative; }
        .nav-links > li.has-mega-menu { position: static; } 
        .nav-links > li > a { text-decoration: none; color: var(--white); font-weight: 600; font-size: 16px; padding: 15px 22px; display: block; transition: 0.3s; white-space: nowrap;}
        .nav-links > li > a:hover, .nav-links > li > a.active { background-color: var(--accent-red); }
        
        .college-dropdown { display: none; position: absolute; top: 100%; left: 0; background-color: var(--white); min-width: 240px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); list-style: none; border-top: 3px solid var(--accent-red); padding: 5px 0; margin: 0; z-index: 100; border-radius: 0 0 8px 8px;}
        .college-dropdown li { border-bottom: 1px solid var(--border-color); }
        .college-dropdown li:last-child { border-bottom: none; }
        .college-dropdown li a { color: var(--text-dark); text-decoration: none; padding: 12px 20px; display: block; font-size: 15px; font-weight: 600; transition: 0.3s; }
        .college-dropdown li a:hover { background-color: rgba(0,106,78,0.05); color: var(--primary-green); padding-left: 25px; }
        .nav-links li:hover .college-dropdown { display: block; }

        .mega-menu { position: absolute; top: 100%; left: 50%; transform: translateX(-50%); width: 1000px; max-width: 95vw; background-color: var(--white); box-shadow: 0 20px 40px rgba(0,0,0,0.12); border-top: 3px solid var(--accent-red); z-index: 100; display: none; padding: 40px; grid-template-columns: repeat(4, 1fr); gap: 40px; border-radius: 0 0 12px 12px; animation: fadeInUP 0.3s ease forwards; }
        .nav-links > li.has-mega-menu:hover .mega-menu { display: grid; }
        .mega-col h4 { font-size: 15px; font-weight: 800; color: var(--primary-green); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .mega-list { list-style: none; padding: 0; margin: 0; }
        .mega-list li { margin-bottom: 12px; }
        .mega-list li a { color: #555; text-decoration: none; font-size: 15px; font-weight: 500; transition: all 0.3s ease; display: flex; align-items: center; }
        .mega-list li a i { font-size: 12px; color: var(--accent-red); margin-right: 8px; transition: 0.3s; opacity: 0; transform: translateX(-5px); }
        .mega-list li a:hover { color: var(--primary-green); transform: translateX(5px); font-weight: 600;}
        .mega-list li a:hover i { opacity: 1; transform: translateX(0); }
        @keyframes fadeInUP { from { opacity: 0; transform: translate(-50%, 15px); } to { opacity: 1; transform: translate(-50%, 0); } }

        /* --- Floating Sidebar --- */
        .floating-sidebar { position: fixed; left: -260px; top: 25%; width: 260px; background: var(--white); box-shadow: 5px 5px 25px rgba(0,0,0,0.15); z-index: 1050; transition: 0.4s ease; border-radius: 0 12px 12px 0; border-right: 4px solid var(--primary-green); }
        .floating-sidebar:hover { left: 0; }
        .fs-toggle-btn { position: absolute; right: -46px; top: 20px; background: var(--primary-green); color: var(--white); width: 46px; height: 46px; display: flex; align-items: center; justify-content: center; font-size: 20px; border-radius: 0 8px 8px 0; cursor: pointer; box-shadow: 4px 0 10px rgba(0,0,0,0.1); transition: 0.3s; }
        .fs-toggle-btn:hover { background: var(--accent-red); }
        .fs-header { padding: 18px 20px; background: rgba(0,106,78,0.05); font-weight: 800; font-size: 16px; color: var(--primary-green); border-bottom: 1px solid #eee; text-transform: uppercase; letter-spacing: 0.5px;}
        .fs-list { list-style: none; padding: 15px 20px; margin: 0; }
        .fs-list li { border-bottom: 1px dashed #eee; padding: 12px 0;}
        .fs-list li:last-child { border-bottom: none; }
        .fs-list li a { color: #444; font-size: 14px; font-weight: 600; text-decoration: none; transition: 0.3s; display: flex; align-items: center; gap: 8px;}
        .fs-list li a i { color: var(--accent-red); font-size: 12px; }
        .fs-list li a:hover { color: var(--primary-green); padding-left: 5px; }

        /* --- Scrolling Notice --- */
        .scrolling-notice { background: var(--white); border-bottom: 1px solid var(--border-color); display: flex; align-items: center; overflow: hidden; position: relative; }
        .scrolling-title { background-color: var(--accent-red); color: var(--white); padding: 10px 25px; font-weight: bold; font-size: 16px; white-space: nowrap; position: relative; z-index: 2; }
        .scrolling-content { width: 100%; overflow: hidden; font-size: 16px; color: var(--primary-green); font-weight: 600; white-space: nowrap; box-sizing: border-box; }
        .marquee-text { display: inline-block; padding-left: 100%; animation: scrollNotice 40s linear infinite; }
        .scrolling-content:hover .marquee-text { animation-play-state: paused; cursor: pointer; }
        @keyframes scrollNotice { 0% { transform: translateX(0); } 100% { transform: translateX(-100%); } }

        /* --- Hero Slider --- */
        .banner-slider { position: relative; }
        .banner-img { width: 100%; height: 550px; object-fit: cover; }
        .banner-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(rgba(0, 90, 66, 0.8), rgba(0, 0, 0, 0.6)); z-index: 1; }
        .banner-caption { z-index: 2; bottom: 25%; text-align: center; }
        .banner-caption h2 { font-size: 48px; font-weight: 800; text-shadow: 2px 2px 8px rgba(0,0,0,0.5); margin-bottom: 15px; color: var(--white); letter-spacing: -0.5px;}
        .banner-caption p { font-size: 22px; color: #f1f1f1; text-shadow: 1px 1px 5px rgba(0,0,0,0.5); margin-bottom: 30px; font-weight: 500;}
        .banner-btn { background-color: var(--accent-red); color: var(--white); font-weight: bold; padding: 12px 35px; font-size: 16px; border-radius: 30px; text-decoration: none; transition: 0.3s; border: 2px solid var(--accent-red); display: inline-block; box-shadow: 0 5px 15px rgba(218,41,28,0.4);}
        .banner-btn:hover { background-color: transparent; color: var(--white); box-shadow: none;}
        .carousel-indicators { bottom: 50px; }

        /* --- Quick Links (Color Cards) --- */
        .quick-links-wrapper { margin-top: -60px; position: relative; z-index: 10; margin-bottom: 60px; }
        .quick-card { padding: 30px 20px; border-radius: 8px; text-align: center; text-decoration: none; color: var(--white) !important; display: block; position: relative; overflow: hidden; transition: transform 0.4s ease, box-shadow 0.4s ease; border: none; }
        .quick-card:hover { transform: translateY(-8px); }
        .bg-card-1 { background: linear-gradient(135deg, #107c65, #11998e); box-shadow: 0 10px 25px rgba(16, 124, 101, 0.4); }
        .bg-card-2 { background: linear-gradient(135deg, #f39c12, #f1c40f); box-shadow: 0 10px 25px rgba(243, 156, 18, 0.4); }
        .bg-card-3 { background: linear-gradient(135deg, #e74c3c, #e53935); box-shadow: 0 10px 25px rgba(231, 76, 60, 0.4); }
        .bg-card-4 { background: linear-gradient(135deg, #2c3e50, #2980b9); box-shadow: 0 10px 25px rgba(44, 62, 80, 0.4); }
        .quick-card .bg-icon { position: absolute; right: -20px; bottom: -20px; font-size: 110px; opacity: 0.15; transform: rotate(-15deg); transition: all 0.5s ease; z-index: 1; }
        .quick-card:hover .bg-icon { transform: rotate(0deg) scale(1.1); opacity: 0.25; }
        .quick-content { position: relative; z-index: 2; }
        .quick-icon { font-size: 40px; margin-bottom: 12px; color: var(--white); transition: 0.3s; display: inline-block;}
        .quick-card:hover .quick-icon { transform: scale(1.15); }
        .quick-card h4 { font-size: 22px; font-weight: 700; margin: 0; color: var(--white); }

        /* --- Section Headings --- */
        .section-header { text-align: center; margin-bottom: 50px; position: relative; display: flex; flex-direction: column; align-items: center; }
        .sub-title { display: inline-block; background: rgba(0, 106, 78, 0.08); color: var(--primary-green); padding: 6px 20px; border-radius: 30px; font-size: 14px; font-weight: 700; margin-bottom: 15px; letter-spacing: 1px; text-transform: uppercase; border: 1px solid rgba(0, 106, 78, 0.15); }
        .main-title { font-size: 38px; font-weight: 800; color: var(--text-dark); margin-bottom: 15px; line-height: 1.3; position: relative; padding-bottom: 15px; }
        .main-title span { color: var(--primary-green); }
        .main-title::after { content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 70px; height: 4px; background: var(--accent-red); border-radius: 2px; }
        .title-desc { font-size: 16px; color: #666; max-width: 650px; margin: 0 auto; line-height: 1.6; font-weight: 500; }

        /* --- Leadership & Notice Area --- */
        .main-content { max-width: 1200px; margin: 0 auto 50px auto; display: flex; gap: 30px; padding: 0 20px; }
        .leadership-section { flex: 2; background-color: var(--white); padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.04); border-top: 4px solid var(--primary-green); height: max-content;}
        .leadership-img-box { text-align: center; }
        .leadership-img-box img { width: 100%; max-width: 190px; height: 230px; object-fit: cover; border: 4px solid #f1f1f1; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .leadership-content { padding-left: 15px; }
        .internal-title { font-size: 24px; color: var(--primary-green); border-bottom: 2px solid var(--accent-red); padding-bottom: 8px; margin-bottom: 15px; display: inline-block; font-weight: bold; }
        .leadership-quote { font-size: 16px; line-height: 1.8; color: #555; text-align: justify; font-style: italic; margin-bottom: 15px; }
        .leadership-name { font-size: 18px; font-weight: 800; color: var(--text-dark); margin-bottom: 2px; }
        .leadership-designation { font-size: 14px; color: var(--accent-red); font-weight: 700; margin-bottom: 15px; }
        .read-more-btn { background-color: transparent; color: var(--primary-green); border: 2px solid var(--primary-green); padding: 8px 25px; border-radius: 30px; font-weight: 700; text-decoration: none; transition: 0.3s; display: inline-block; }
        .read-more-btn:hover { background-color: var(--primary-green); color: var(--white); }
        .carousel-indicators { bottom: -40px; }
        
        .duet-notice-board { flex: 1.2; background-color: var(--white); border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.04); overflow: hidden; display: flex; flex-direction: column; height: 430px; border: 1px solid #f1f1f1;}
        .duet-tabs { display: flex; background: #f8f9fa; border-bottom: 2px solid var(--primary-green); }
        .duet-tabs .nav-item { flex: 1; }
        .duet-tabs .nav-link { width: 100%; border-radius: 0; border: none; color: #777; font-weight: 700; font-size: 18px; padding: 15px 0; border-top: 3px solid transparent; transition: 0.3s; }
        .duet-tabs .nav-link.active { border-top: 3px solid var(--primary-green); background: #fff; color: var(--primary-green); border-bottom: 2px solid #fff; margin-bottom: -2px; }
        .duet-tab-content { padding: 20px 25px; overflow-y: auto; flex-grow: 1; }
        .duet-tab-content::-webkit-scrollbar { width: 5px; }
        .duet-tab-content::-webkit-scrollbar-thumb { background: var(--primary-green); border-radius: 5px; }
        .d-n-item { display: flex; align-items: flex-start; gap: 15px; padding-bottom: 15px; margin-bottom: 15px; border-bottom: 1px dashed #eee; transition: 0.3s; }
        .d-n-item:hover { transform: translateX(5px); }
        .d-n-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0;}
        .d-date-box { width: 60px; text-align: center; border: 1px solid var(--primary-green); border-radius: 4px; flex-shrink: 0; overflow: hidden; display: flex; flex-direction: column; }
        .d-month { background-color: var(--white); color: var(--primary-green); font-weight: 800; font-size: 13px; padding: 4px 0; }
        .d-year { background-color: var(--primary-green); color: var(--white); font-weight: bold; font-size: 13px; padding: 3px 0; }
        .d-n-info { display: flex; flex-direction: column; justify-content: center; }
        .d-n-title { color: var(--primary-green); font-size: 15px; font-weight: 700; text-decoration: none; line-height: 1.4; margin-bottom: 5px; transition: 0.3s; }
        .d-n-title:hover { color: var(--accent-red); text-decoration: underline;}
        .d-n-cat { color: #682c2c; font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 6px; }
        .view-all-btn-tab { display: block; text-align: center; color: var(--accent-red); font-weight: bold; text-decoration: none; margin-top: 15px; padding-top: 10px; border-top: 1px dashed #ddd; transition: 0.3s;}
        .view-all-btn-tab:hover { color: var(--primary-green); }

        /* --- Premium About Us --- */
        .premium-about-section { padding: 80px 0; background-color: var(--white); border-top: 1px solid #f1f1f1; border-bottom: 1px solid #f1f1f1;}
        .about-text-content { position: relative; z-index: 2; padding-right: 30px; margin-top: 20px;}
        .about-highlight-box { border-left: 4px solid var(--primary-green); padding-left: 20px; margin-bottom: 25px; background: linear-gradient(90deg, rgba(0,106,78,0.03) 0%, rgba(255,255,255,0) 100%); padding: 15px 20px; border-radius: 0 8px 8px 0; }
        .about-highlight-box p { font-size: 19px; font-weight: 600; color: #333; margin: 0; line-height: 1.6; }
        .about-paragraph { font-size: 16px; color: #666; line-height: 1.8; margin-bottom: 20px; text-align: justify; }
        .about-features { display: flex; flex-wrap: wrap; gap: 15px 25px; margin-bottom: 35px; }
        .about-features span { display: flex; align-items: center; gap: 8px; font-size: 16px; font-weight: 700; color: var(--text-dark); }
        .about-features span i { color: var(--primary-green); font-size: 18px; }
        .premium-about-btn { display: inline-flex; align-items: center; gap: 10px; background: var(--primary-green); color: var(--white); padding: 14px 35px; border-radius: 50px; font-weight: 700; font-size: 16px; text-decoration: none; box-shadow: 0 10px 20px rgba(0, 106, 78, 0.25); transition: all 0.3s ease; }
        .premium-about-btn:hover { background: var(--accent-red); color: var(--white); box-shadow: 0 10px 20px rgba(218, 41, 28, 0.25); transform: translateY(-3px); }

        .premium-about-images { position: relative; height: 520px; z-index: 2; }
        .img-wrapper { position: absolute; border-radius: 12px; overflow: hidden; box-shadow: 0 15px 40px rgba(0,0,0,0.12); transition: all 0.5s ease; border: 8px solid var(--white); background-color: var(--white); }
        .img-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; }
        .img-wrapper:hover { z-index: 10 !important; transform: translateY(-10px); box-shadow: 0 25px 50px rgba(0,0,0,0.2); border-color: var(--primary-green); }
        .img-wrapper:hover img { transform: scale(1.08); }
        .img-shape-1 { width: 65%; height: 360px; top: 0; right: 0; z-index: 1; }
        .img-shape-2 { width: 55%; height: 260px; bottom: 30px; left: 0; z-index: 3; }
        .img-shape-3 { width: 35%; height: 200px; top: 80px; left: 5%; z-index: 2; }
        .experience-card { position: absolute; bottom: 60px; right: 30px; background: var(--accent-red); color: var(--white); padding: 25px 30px; border-radius: 15px; text-align: center; box-shadow: 0 15px 35px rgba(218, 41, 28, 0.4); z-index: 5; animation: bounce 3s ease-in-out infinite; border: 4px solid var(--white); }
        .exp-number { font-size: 42px; font-weight: 800; line-height: 1; margin-bottom: 5px; }
        .exp-text { font-size: 15px; font-weight: 600; line-height: 1.3; }
        @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }

        /* --- Faculty Section --- */
        .faculty-section { padding: 80px 0; background-color: var(--bg-light); position: relative; }
        .faculty-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 25px; margin-top: 40px; }
        .faculty-card { background: var(--white); border-radius: 16px; padding: 40px 20px 20px; text-align: center; position: relative; z-index: 1; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: all 0.5s ease; border-bottom: 4px solid var(--primary-green); }
        .faculty-card::after { content: ''; position: absolute; right: -50px; top: -50px; width: 120px; height: 120px; background: rgba(0, 106, 78, 0.08); border-radius: 50%; z-index: -1; transition: all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94); }
        .faculty-card:hover::after { transform: scale(8); background: var(--primary-green); }
        .faculty-card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(0, 106, 78, 0.2); border-bottom-color: var(--accent-red); }
        .faculty-icon { font-size: 55px; color: var(--primary-green); margin-bottom: 20px; transition: 0.4s; }
        .faculty-title { font-size: 22px; font-weight: 800; color: var(--text-dark); margin-bottom: 10px; transition: 0.4s; }
        .faculty-desc { font-size: 15px; color: #666; font-weight: 500; transition: 0.4s; }
        .faculty-card:hover .faculty-icon { color: #FFD700; transform: scale(1.1); }
        .faculty-card:hover .faculty-title { color: var(--white); }
        .faculty-card:hover .faculty-desc { display: none; }
        .faculty-list { list-style: none; padding: 0; margin: 0; max-height: 0; opacity: 0; visibility: hidden; transition: all 0.5s ease; }
        .faculty-card:hover .faculty-list { max-height: 300px; opacity: 1; visibility: visible; margin-top: 15px; }
        .faculty-list li { font-size: 16px; color: rgba(255,255,255,0.95); font-weight: 600; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.2); width: 85%; margin: 0 auto; }
        .faculty-list li:last-child { border-bottom: none; }
        .faculty-explore-btn { display: inline-block; margin-top: 20px; padding: 8px 25px; border-radius: 30px; background: rgba(255,255,255,0.2); color: var(--white); text-decoration: none; font-weight: 700; opacity: 0; transform: translateY(20px); transition: 0.4s; border: 1px solid rgba(255,255,255,0.5); }
        .faculty-card:hover .faculty-explore-btn { opacity: 1; transform: translateY(0); }
        .faculty-explore-btn:hover { background: var(--white); color: var(--primary-green); }

        /* --- Stats Section --- */
        .premium-stats-section { padding: 80px 0; background: linear-gradient(rgba(0, 106, 78, 0.92), rgba(0, 106, 78, 0.92)), url('images/gallery-2.jpg') no-repeat center center / cover; background-attachment: fixed; color: var(--white); }
        .stat-card { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 15px; padding: 40px 20px; text-align: center; transition: 0.4s ease; height: 100%; }
        .stat-card:hover { transform: translateY(-10px); background: rgba(255, 255, 255, 0.12); box-shadow: 0 15px 35px rgba(0,0,0,0.2); border-color: rgba(255, 255, 255, 0.3); }
        .stat-icon-wrap { width: 80px; height: 80px; margin: 0 auto 20px auto; background: rgba(255, 255, 255, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 35px; color: #FFD700; transition: 0.4s; }
        .stat-card:hover .stat-icon-wrap { background: var(--accent-red); color: var(--white); transform: scale(1.1) rotate(5deg); }
        .stat-number { font-size: 48px; font-weight: 800; margin-bottom: 5px; display: flex; justify-content: center; align-items: center; line-height: 1; }
        .stat-text { font-size: 18px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; color: rgba(255, 255, 255, 0.85); }

        /* --- Gallery Section --- */
        .gallery-section { padding: 80px 0; background-color: var(--white); border-bottom: 1px solid #f1f1f1;}
        .gallery-tabs { gap: 15px; margin-bottom: 40px; border: none; justify-content: center;}
        .gallery-tabs .nav-link { background: #f8f9fa; color: #555; font-weight: 700; border-radius: 30px; padding: 10px 30px; transition: 0.3s; font-size: 16px; border: 1px solid #eee; }
        .gallery-tabs .nav-link:hover { background: rgba(0,106,78,0.05); color: var(--primary-green); border-color: rgba(0,106,78,0.2); }
        .gallery-tabs .nav-link.active { background: var(--primary-green); color: var(--white); border-color: var(--primary-green); box-shadow: 0 5px 15px rgba(0, 106, 78, 0.2); }
        .gallery-item { position: relative; border-radius: 12px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.08); aspect-ratio: 4/3; cursor: pointer; border: 3px solid var(--white);}
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .gallery-item:hover img { transform: scale(1.1); }
        .gallery-overlay { position: absolute; inset: 0; background: rgba(0, 106, 78, 0.6); display: flex; align-items: center; justify-content: center; opacity: 0; transition: 0.4s ease; }
        .gallery-item:hover .gallery-overlay { opacity: 1; }
        .gallery-overlay i { color: var(--white); font-size: 40px; transform: scale(0.5); transition: 0.4s ease; }
        .gallery-item:hover .gallery-overlay i { transform: scale(1); }
        .video-item .gallery-overlay { opacity: 1; background: rgba(0,0,0,0.2); }
        .video-item .gallery-overlay i { color: var(--white); font-size: 55px; text-shadow: 0 4px 10px rgba(0,0,0,0.5); transform: scale(1); }
        .video-item:hover .gallery-overlay { background: rgba(0,0,0,0.6); }
        .video-item:hover .gallery-overlay i { color: var(--accent-red); transform: scale(1.15); }

        /* --- Latest News --- */
        .latest-news-section { padding: 80px 0; background-color: var(--bg-light); border-bottom: 1px solid #f1f1f1;}
        .news-card { background: var(--white); border-radius: 12px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.04); transition: 0.4s ease; border: 1px solid #f1f1f1; height: 100%; display: flex; flex-direction: column;}
        .news-card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(0, 106, 78, 0.12); border-color: var(--primary-green); }
        .news-img-wrap { position: relative; height: 200px; overflow: hidden; }
        .news-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: 0.6s ease; }
        .news-card:hover .news-img-wrap img { transform: scale(1.1) rotate(2deg); }
        .news-date-badge { position: absolute; bottom: -15px; left: 20px; background: var(--accent-red); color: var(--white); padding: 5px 15px; border-radius: 8px; text-align: center; box-shadow: 0 5px 15px rgba(218, 41, 28, 0.3); z-index: 2; border: 3px solid var(--white); transition: 0.3s; }
        .news-card:hover .news-date-badge { background: var(--primary-green); box-shadow: 0 5px 15px rgba(0, 106, 78, 0.3); }
        .news-date-badge .day { display: block; font-size: 20px; font-weight: 800; line-height: 1.1; }
        .news-date-badge .month { display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; }
        .news-content { padding: 30px 20px 20px; flex-grow: 1; display: flex; flex-direction: column;}
        .news-meta { display: flex; gap: 15px; margin-bottom: 10px; font-size: 13px; color: #777; font-weight: 600; }
        .news-meta i { color: var(--primary-green); }
        .news-title { font-size: 18px; font-weight: 800; line-height: 1.4; margin-bottom: 12px; }
        .news-title a { color: var(--text-dark); text-decoration: none; transition: 0.3s; }
        .news-title a:hover { color: var(--primary-green); }
        .news-excerpt { font-size: 14px; color: #666; line-height: 1.6; margin-bottom: 20px; flex-grow: 1;}
        .read-more-link { display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 800; color: var(--primary-green); text-decoration: none; transition: 0.3s; text-transform: uppercase; letter-spacing: 0.5px; margin-top: auto;}
        .read-more-link:hover { color: var(--accent-red); gap: 12px; }
        .view-all-news-btn { display: inline-flex; align-items: center; gap: 8px; background: var(--primary-green); color: var(--white); padding: 12px 30px; border-radius: 30px; font-weight: 700; text-decoration: none; transition: 0.3s; border: 2px solid var(--primary-green); margin-top: 20px;}
        .view-all-news-btn:hover { background: transparent; color: var(--primary-green); }

        /* --- APA Section (Fixed DUET Style) --- */
        .apa-section { padding: 80px 0; background-color: var(--white); position: relative; border-bottom: 1px solid #f1f1f1;}
        .apa-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 40px; }
        .apa-card { background: var(--white); padding: 35px 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); border: 1px solid #eaeaea; transition: all 0.3s ease; }
        .apa-card:hover { box-shadow: 0 15px 35px rgba(0, 106, 78, 0.1); transform: translateY(-8px); border-color: rgba(0, 106, 78, 0.2); }
        .apa-icon-wrap { width: 70px; height: 70px; margin: 0 auto 20px auto; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 30px; color: var(--primary-green); background: rgba(0, 106, 78, 0.08); transition: 0.3s; }
        .apa-card:hover .apa-icon-wrap { background: var(--primary-green); color: var(--white); transform: scale(1.1); }
        .apa-card-title { text-align: center; font-size: 22px; font-weight: 800; color: var(--text-dark); margin-bottom: 15px; }
        .apa-card hr { border: none; height: 1px; background: #eee; margin: 0 0 20px 0; }
        .apa-list { list-style: none; padding: 0; margin: 0; }
        .apa-list li { margin-bottom: 12px; display: flex; align-items: flex-start; gap: 10px; }
        .apa-list li i { color: var(--primary-green); font-size: 12px; margin-top: 6px; }
        .apa-list li a { color: #555; text-decoration: none; font-size: 15px; font-weight: 600; line-height: 1.5; transition: 0.3s; }
        .apa-list li a:hover { color: var(--accent-red); }

        /* ==============================================
           DUET STYLE PREMIUM DARK FOOTER
           ============================================== */
        .premium-footer { background-color: var(--footer-bg); color: #a0aec0; padding: 80px 0 20px 0; position: relative; margin-top: 60px; font-family: 'Hind Siliguri', sans-serif; }
        .footer-badge { position: absolute; top: -22px; left: 10%; background-color: var(--primary-green); color: var(--white); font-size: 20px; font-weight: 800; padding: 10px 35px; border-radius: 4px; box-shadow: 0 10px 20px rgba(0, 106, 78, 0.3); text-transform: uppercase; letter-spacing: 1px; }
        .footer-col-title { color: var(--white); font-size: 18px; font-weight: 700; margin-bottom: 25px; border-bottom: 2px solid #374151; padding-bottom: 10px; display: inline-block; width: max-content;}
        .footer-link-list { list-style: none; padding: 0; margin: 0; }
        .footer-link-list li { margin-bottom: 12px; }
        .footer-link-list li a { color: #a0aec0; text-decoration: none; font-size: 15px; font-weight: 500; transition: 0.3s; display: flex; align-items: center; gap: 8px; }
        .footer-link-list li a::before { content: '\f105'; font-family: 'FontAwesome'; font-size: 12px; color: var(--primary-green); }
        .footer-link-list li a:hover { color: var(--white); padding-left: 5px; }
        .footer-contact-list { list-style: none; padding: 0; margin: 0; }
        .footer-contact-list li { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 15px; font-size: 14px; line-height: 1.6; }
        .footer-contact-list li i { background: var(--primary-green); color: var(--white); width: 25px; height: 25px; display: flex; align-items: center; justify-content: center; border-radius: 50%; flex-shrink: 0; font-size: 12px; margin-top: 3px; }
        .footer-map { border-radius: 6px; overflow: hidden; border: 2px solid #374151; margin-bottom: 20px; }
        
        .helpline-badges-container { background-color: var(--white); border-radius: 8px; padding: 5px; margin-top: 15px; display: inline-block; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .helpline-badges-container img { height: 45px; width: auto; border-radius: 4px; }

        .footer-bottom-bar { border-top: 1px solid #374151; padding-top: 25px; margin-top: 40px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; }
        .admin-msg-btn { background: transparent; border: 2px solid var(--primary-green); color: var(--primary-green); padding: 8px 25px; border-radius: 30px; font-size: 14px; font-weight: 700; text-decoration: none; transition: 0.3s; display: inline-flex; align-items: center; gap: 8px; }
        .admin-msg-btn:hover { background: var(--primary-green); color: var(--white); }
        .copyright-text { color: #a0aec0; font-size: 13px; width: 100%; text-align: center; margin-top: 15px;}
        .copyright-text strong { color: var(--white); }

        .scroll-top-btn { position: fixed; bottom: 30px; right: 30px; background: var(--primary-green); color: var(--white); width: 45px; height: 45px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 20px; text-decoration: none; box-shadow: 0 4px 15px rgba(0,0,0,0.3); transition: all 0.3s ease; opacity: 0; visibility: hidden; z-index: 999; }
        .scroll-top-btn.show { opacity: 1; visibility: visible; }
        .scroll-top-btn:hover { background: var(--accent-red); color: var(--white); transform: translateY(-5px); }

        /* --- Responsive Design --- */
        @media (max-width: 1200px) { .faculty-grid { grid-template-columns: repeat(2, 1fr); } .apa-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 992px) {
            .main-content { flex-direction: column; }
            .duet-notice-board { height: auto; min-height: 450px;}
            .premium-about-images { height: auto; display: flex; flex-direction: column; gap: 20px; margin-top: 40px; }
            .img-wrapper { position: static; width: 100%; height: 300px; border-width: 4px; }
            .img-shape-1, .img-shape-2, .img-shape-3 { width: 100%; height: 250px; }
            .experience-card { display: none; } 
            .stats-container { grid-template-columns: repeat(2, 1fr); }
            .footer-bottom-bar { flex-direction: column; text-align: center; justify-content: center; }
            .footer-badge { left: 50%; transform: translateX(-50%); }
            .footer-col-title { width: 100%; border-bottom: none; text-align: center;}
            .helpline-badges-container img { height: 35px; }
        }
        @media (max-width: 768px) {
            .duet-topbar { display: none; }
            .topbar { flex-direction: column; gap: 10px; padding: 10px 20px; text-align: center; }
            .header-top { flex-direction: column; text-align: center; }
            .logo-section { flex-direction: column; gap: 10px; }
            .logo-text h1 { font-size: 26px; }
            .menu-btn { display: block; }
            .nav-links { display: none; flex-direction: column; width: 100%; background-color: var(--primary-green); }
            #menu-toggle:checked ~ .nav-links { display: flex; }
            .college-dropdown { position: static; box-shadow: none; border-top: none; background-color: #00503b; }
            .college-dropdown li a { color: var(--white); padding-left: 30px; }
            .banner-img { height: 350px; }
            .banner-caption { bottom: 15%; padding: 0 15px; }
            .banner-caption h2 { font-size: 26px; }
            .banner-caption p { font-size: 16px; margin-bottom: 15px; }
            .stats-container { grid-template-columns: 1fr; }
            .faculty-grid, .apa-grid { grid-template-columns: 1fr; }
            .section-desc { padding: 0 15px; text-align: center; }
            .helpline-badges-container img { height: auto; max-width: 100%; }
        }
    </style>
</head>
<body>

    @include('layout.topber')

    @yield('content')



    @include('layout.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>