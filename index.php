<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BaryoConnect - Barangay Services Digitalized</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; scroll-behavior: smooth; }
        body { background: #F8FAFC; overflow-x: hidden; }
        
        .navbar-custom {
            background: rgba(255,255,255,0.9); backdrop-filter: blur(20px);
            padding: 15px 0; position: fixed; top: 0; left: 0; right: 0;
            z-index: 1000; box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        }
        .navbar-brand { font-weight: 700; font-size: 1.4rem; color: #065F46 !important; text-decoration: none; }
        .navbar-brand i { color: #F5A623; }
        .btn-nav { padding: 10px 24px; border-radius: 50px; font-weight: 600; font-size: 0.85rem; transition: all 0.3s ease; text-decoration: none; display: inline-block; }
        .btn-nav-outline { background: transparent; border: 2px solid #065F46; color: #065F46; }
        .btn-nav-outline:hover { background: #065F46; color: white; }
        .btn-nav-solid { background: #065F46; color: white; border: 2px solid #065F46; }
        .btn-nav-solid:hover { background: #064E3B; border-color: #064E3B; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(6,95,70,0.3); color: white; }
        
        .hero-section {
            padding: 160px 0 100px;
            background: linear-gradient(170deg, #F0FDF6 0%, #F8FAFC 50%, #F1F5F9 100%);
            position: relative; overflow: hidden;
        }
        .hero-section::before { content: ''; position: absolute; top: -300px; right: -200px; width: 700px; height: 700px; background: radial-gradient(circle, rgba(6,95,70,0.04) 0%, transparent 70%); border-radius: 50%; }
        .hero-section::after { content: ''; position: absolute; bottom: -100px; left: -100px; width: 400px; height: 400px; background: radial-gradient(circle, rgba(245,166,35,0.06) 0%, transparent 70%); border-radius: 50%; }
        
        .hero-badge { display: inline-flex; align-items: center; gap: 8px; background: white; color: #065F46; padding: 8px 20px; border-radius: 50px; font-size: 0.8rem; font-weight: 600; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.03); }
        .hero-badge .dot { width: 8px; height: 8px; background: #10B981; border-radius: 50%; animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.3; } }
        
        .hero-section h1 { font-size: 3.2rem; font-weight: 800; color: #0F172A; line-height: 1.2; margin-bottom: 16px; letter-spacing: -1.5px; }
        .hero-section h1 span { color: #065F46; }
        .hero-subtitle { font-size: 1.1rem; color: #64748B; max-width: 500px; line-height: 1.7; margin-bottom: 30px; }
        
        .hero-image { position: relative; z-index: 2; }
        .hero-image .floating-card { background: white; border-radius: 16px; padding: 15px 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.06); position: absolute; }
        .hero-image .card-1 { top: 0; right: 10px; animation: float 4s ease-in-out infinite; }
        .hero-image .card-2 { bottom: 20px; left: 0; animation: float 5s ease-in-out infinite 1s; }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-12px); } }
        
        .features-section { padding: 100px 0; background: white; }
        .section-label { display: inline-block; color: #065F46; font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 12px; }
        .section-title { font-size: 2.2rem; font-weight: 700; color: #0F172A; margin-bottom: 16px; letter-spacing: -1px; }
        .section-subtitle { color: #64748B; font-size: 1rem; max-width: 600px; margin: 0 auto 50px; }
        
        .feature-card { background: white; border-radius: 20px; padding: 30px 24px; border: 1px solid #F1F5F9; transition: all 0.3s ease; text-align: center; height: 100%; }
        .feature-card:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(0,0,0,0.05); border-color: rgba(6,95,70,0.15); }
        .feature-icon { width: 60px; height: 60px; border-radius: 18px; display: flex; align-items: center; justify-content: center; margin: 0 auto 18px; font-size: 1.4rem; background: #F0FDF6; color: #065F46; }
        .feature-card h5 { font-weight: 700; color: #0F172A; margin-bottom: 8px; }
        .feature-card p { color: #94A3B8; font-size: 0.85rem; margin: 0; }
        
        .services-section { padding: 100px 0; background: #F8FAFC; }
        .service-card-landing { background: white; border-radius: 16px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.03); border: 1px solid #F1F5F9; display: flex; align-items: center; gap: 16px; transition: all 0.3s ease; height: 100%; }
        .service-card-landing:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.04); }
        .svc-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0; background: #F0FDF6; color: #065F46; }
        .service-card-landing h6 { font-weight: 600; color: #0F172A; margin: 0; font-size: 0.9rem; }
        .service-card-landing small { color: #94A3B8; font-size: 0.75rem; }
        
        .cta-section { padding: 100px 0; background: linear-gradient(135deg, #065F46, #0F172A); position: relative; overflow: hidden; }
        .cta-section::before { content: ''; position: absolute; top: -50px; right: -50px; width: 300px; height: 300px; background: rgba(245,166,35,0.1); border-radius: 50%; }
        .cta-section h2 { font-size: 2.4rem; font-weight: 700; color: white; margin-bottom: 16px; position: relative; z-index: 1; }
        .cta-section p { color: rgba(255,255,255,0.8); font-size: 1rem; max-width: 500px; position: relative; z-index: 1; }
        .btn-cta { padding: 14px 36px; border-radius: 50px; font-weight: 600; font-size: 1rem; transition: all 0.3s ease; position: relative; z-index: 1; text-decoration: none; display: inline-block; }
        .btn-cta-primary { background: white; color: #065F46; border: none; }
        .btn-cta-primary:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(0,0,0,0.2); color: #065F46; }
        .btn-cta-outline { background: transparent; color: white; border: 2px solid rgba(255,255,255,0.5); }
        .btn-cta-outline:hover { background: rgba(255,255,255,0.1); border-color: white; color: white; }
        
        .footer-section { background: #0F172A; color: rgba(255,255,255,0.6); padding: 40px 0 20px; font-size: 0.85rem; }
        .footer-section h6 { color: white; font-weight: 600; margin-bottom: 12px; }
        .footer-section a { color: rgba(255,255,255,0.5); text-decoration: none; transition: color 0.2s; }
        .footer-section a:hover { color: white; }
        
        @media (max-width: 768px) {
            .hero-section h1 { font-size: 2.2rem; }
            .hero-section { padding: 120px 0 60px; }
            .section-title { font-size: 1.7rem; }
            .cta-section h2 { font-size: 1.8rem; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom" id="navbar">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="bi bi-building me-2"></i>BaryoConnect</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                    <li class="nav-item"><a class="nav-link" href="#features" style="color:#334155;font-weight:500;">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services" style="color:#334155;font-weight:500;">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about" style="color:#334155;font-weight:500;">About</a></li>
                    <li class="nav-item ms-lg-3"><a href="user/html/login.html" class="btn-nav btn-nav-outline">Sign In</a></li>
                    <li class="nav-item"><a href="user/html/signup.html" class="btn-nav btn-nav-solid">Register</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 position-relative" style="z-index:2;">
                    <div class="hero-badge"><span class="dot"></span> Now Serving Online</div>
                    <h1>Your Barangay, <span>Digitalized</span></h1>
                    <p class="hero-subtitle">Request barangay documents, track applications, and connect with your local government—all from the comfort of your home.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="user/html/signup.html" class="btn-nav btn-nav-solid btn-lg">Get Started Free</a>
                        <a href="#features" class="btn-nav btn-nav-outline btn-lg">Learn More</a>
                    </div>
                    <div class="d-flex gap-4 mt-4">
                        <small class="text-muted"><i class="bi bi-check-circle-fill text-success me-1"></i> No paperwork</small>
                        <small class="text-muted"><i class="bi bi-check-circle-fill text-success me-1"></i> Real-time tracking</small>
                        <small class="text-muted"><i class="bi bi-check-circle-fill text-success me-1"></i> Free to use</small>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="hero-image text-center position-relative">
                        <div style="width:350px;height:350px;background:linear-gradient(135deg,#065F46,#0F172A);border-radius:30px;display:inline-flex;align-items:center;justify-content:center;box-shadow:0 20px 60px rgba(6,95,70,0.15);">
                            <i class="bi bi-building" style="font-size:8rem;color:rgba(255,255,255,0.15);"></i>
                        </div>
                        <div class="floating-card card-1">
                            <div class="d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill text-success"></i><strong style="font-size:0.85rem;">Document Ready</strong></div>
                            <small class="text-muted">Your Barangay Clearance is ready!</small>
                        </div>
                        <div class="floating-card card-2">
                            <div class="d-flex align-items-center gap-2"><i class="bi bi-clock text-warning"></i><strong style="font-size:0.85rem;">Processing</strong></div>
                            <small class="text-muted">Request being reviewed</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features-section" id="features">
        <div class="container text-center">
            <div class="section-label">Why Choose BaryoConnect</div>
            <h2 class="section-title">Built for the Community</h2>
            <p class="section-subtitle">Everything you need to access barangay services quickly and efficiently.</p>
            <div class="row g-4">
                <div class="col-md-4"><div class="feature-card"><div class="feature-icon"><i class="bi bi-clock"></i></div><h5>Available 24/7</h5><p>Request documents anytime—no need to wait for office hours.</p></div></div>
                <div class="col-md-4"><div class="feature-card"><div class="feature-icon"><i class="bi bi-shield-check"></i></div><h5>Secure & Verified</h5><p>Your identity is verified securely. All documents are official.</p></div></div>
                <div class="col-md-4"><div class="feature-card"><div class="feature-icon"><i class="bi bi-phone"></i></div><h5>Mobile Friendly</h5><p>Access from any device—smartphone, tablet, or computer.</p></div></div>
                <div class="col-md-4"><div class="feature-card"><div class="feature-icon"><i class="bi bi-bell"></i></div><h5>Real-time Updates</h5><p>Get notified when your document status changes.</p></div></div>
                <div class="col-md-4"><div class="feature-card"><div class="feature-icon"><i class="bi bi-file-earmark-text"></i></div><h5>8 Document Types</h5><p>From Clearance to Protection Orders—all in one place.</p></div></div>
                <div class="col-md-4"><div class="feature-card"><div class="feature-icon"><i class="bi bi-people"></i></div><h5>Community First</h5><p>Designed specifically for barangay residents and officials.</p></div></div>
            </div>
        </div>
    </section>

    <section class="services-section" id="services">
        <div class="container text-center">
            <div class="section-label">Our Services</div>
            <h2 class="section-title">All Your Barangay Needs</h2>
            <p class="section-subtitle">Request any of these documents online.</p>
            <div class="row g-3">
                <div class="col-md-3"><div class="service-card-landing"><div class="svc-icon"><i class="bi bi-file-earmark-check"></i></div><div><h6>Barangay Clearance</h6><small>Employment, permits</small></div></div></div>
                <div class="col-md-3"><div class="service-card-landing"><div class="svc-icon"><i class="bi bi-house-heart"></i></div><div><h6>Certificate of Residency</h6><small>Proof of residence</small></div></div></div>
                <div class="col-md-3"><div class="service-card-landing"><div class="svc-icon"><i class="bi bi-file-medical"></i></div><div><h6>Certificate of Indigency</h6><small>Medical, scholarship</small></div></div></div>
                <div class="col-md-3"><div class="service-card-landing"><div class="svc-icon"><i class="bi bi-person-badge"></i></div><div><h6>Barangay ID</h6><small>Official identification</small></div></div></div>
                <div class="col-md-3"><div class="service-card-landing"><div class="svc-icon"><i class="bi bi-person-heart"></i></div><div><h6>Solo Parent</h6><small>DSWD benefits</small></div></div></div>
                <div class="col-md-3"><div class="service-card-landing"><div class="svc-icon"><i class="bi bi-person-raised-hand"></i></div><div><h6>Senior Citizen</h6><small>Discounts, benefits</small></div></div></div>
                <div class="col-md-3"><div class="service-card-landing"><div class="svc-icon"><i class="bi bi-person-wheelchair"></i></div><div><h6>PWD Certification</h6><small>PWD benefits</small></div></div></div>
                <div class="col-md-3"><div class="service-card-landing"><div class="svc-icon"><i class="bi bi-shield-shaded"></i></div><div><h6>Protection Order</h6><small>VAWC cases</small></div></div></div>
            </div>
        </div>
    </section>

    <section class="cta-section text-center" id="about">
        <div class="container position-relative" style="z-index:2;">
            <h2>Ready to Get Started?</h2>
            <p class="mx-auto mb-4">Join hundreds of residents already using BaryoConnect for their document needs.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="user/html/signup.html" class="btn-cta btn-cta-primary">Create Free Account</a>
                <a href="user/html/login.html" class="btn-cta btn-cta-outline">Sign In</a>
            </div>
        </div>
    </section>

    <footer class="footer-section">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3"><h6><i class="bi bi-building me-2"></i>BaryoConnect</h6><p class="small mb-0">Barangay Services Digitalized.<br>Making local government accessible.</p></div>
                <div class="col-md-4 mb-3"><h6>Quick Links</h6><a href="user/html/login.html" class="d-block mb-1">Sign In</a><a href="user/html/signup.html" class="d-block mb-1">Register</a></div>
                <div class="col-md-4 mb-3"><h6>Contact</h6><p class="small mb-0">Barangay San Jose<br>Calaca City, Batangas</p></div>
            </div>
            <hr style="border-color:rgba(255,255,255,0.1);">
            <p class="text-center mb-0 small">© 2026 BaryoConnect. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.addEventListener('scroll', () => {
            document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
        });
    </script>
</body>
</html>