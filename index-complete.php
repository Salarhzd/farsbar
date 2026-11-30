<?php 
// تعیین صفحه فعال برای navigation
$page = 'home'; 
?>
<!DOCTYPE html>
<html lang="fa-IR" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>باربری شیراز و صدور بارنامه دولتی | فارس‌بار ۲۴ | تامین بار برگشتی ☎ 0991-752-2023</title>
    
    <meta name="description" content="باربری شیراز فارس‌بار ۲۴ - صدور فوری بارنامه دولتی در پایانه اکبرآباد، تامین بار برگشتی، حمل بار پتروشیمی و کشاورزی. نرخ مصوب 1404 | خدمات 24 ساعته">
    <meta name="keywords" content="باربری شیراز, صدور بارنامه شیراز, اعلام بار فارس, بار برگشتی شیراز, پایانه اکبرآباد, حمل بار پتروشیمی, بارنامه دولتی, باربری جهرم, باربری مرودشت, نرخ باربری 1404">
    <meta name="author" content="فارس‌بار ۲۴">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <meta name="theme-color" content="#0f172a">
    <link rel="canonical" href="https://farsbar24.ir/">
    
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/png" sizes="192x192" href="/icon-192.png">
    <link rel="apple-touch-icon" href="/icon-192.png">
    <link rel="sitemap" type="application/xml" href="/sitemap.xml">

    <meta name="geo.region" content="IR-07">
    <meta name="geo.placename" content="شیراز">
    <meta name="geo.position" content="29.5918;52.5836">
    <meta name="ICBM" content="29.5918, 52.5836">

    <meta property="og:type" content="website">
    <meta property="og:title" content="باربری شیراز و صدور بارنامه دولتی | فارس‌بار ۲۴">
    <meta property="og:description" content="صدور بارنامه دولتی، حمل بار، تامین بار برگشتی - نرخ مصوب 1404 - پایانه اکبرآباد شیراز">
    <meta property="og:url" content="https://farsbar24.ir/">
    <meta property="og:image" content="https://farsbar24.ir/images/og-image.jpg">
    <meta property="og:locale" content="fa_IR">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="باربری شیراز و صدور بارنامه دولتی | فارس‌بار ۲۴">
    <meta name="twitter:description" content="صدور بارنامه دولتی، حمل بار، تامین بار برگشتی - نرخ مصوب 1404">

    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🚛</text></svg>">
    
    <!-- CSS مشترک -->
    <link rel="stylesheet" href="/includes-php/styles.css">
    
    <!-- Page Specific Styles -->
    <style>
        /* Status Bar */
        .status-bar {
            background: linear-gradient(135deg, #10b981, #059669);
            padding: 0.75rem;
            margin-top: 72px;
            animation: slideDown 0.5s ease;
        }

        .status-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            color: white;
            font-weight: 500;
            text-align: center;
            flex-wrap: wrap;
        }

        .pulse-dot {
            width: 12px;
            height: 12px;
            background: white;
            border-radius: 50%;
            animation: pulse 2s infinite;
            flex-shrink: 0;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.1); }
        }

        @keyframes slideDown {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Hero Section */
        .hero {
            padding: 4rem 1.5rem 5rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            position: relative;
            overflow: hidden;
            color: white;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.15), transparent);
            border-radius: 50%;
            animation: float 20s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(-50px, 50px) scale(1.1); }
        }

        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: clamp(1.75rem, 5vw, 3rem);
            font-weight: 900;
            line-height: 1.3;
            margin-bottom: 1rem;
        }

        .hero h2 {
            font-size: clamp(1.5rem, 4vw, 2.5rem);
            font-weight: 800;
            color: var(--accent);
            margin-bottom: 1.5rem;
        }

        .hero-subtitle {
            font-size: 1.15rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2rem;
            max-width: 700px;
        }

        .hero-badges {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 2.5rem;
        }

        .badge {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 0.5rem 1.25rem;
            border-radius: 25px;
            font-weight: 500;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .hero-cta {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-primary, .btn-secondary {
            padding: 1rem 2rem;
            border-radius: var(--radius);
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--accent);
            color: white;
            box-shadow: var(--shadow-lg);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            background: var(--accent-hover);
        }

        .btn-secondary {
            background: white;
            color: var(--primary);
        }

        .btn-secondary:hover {
            background: #f1f5f9;
        }

        /* Trust Section */
        .trust-section {
            padding: 3rem 0;
            background: white;
        }

        .trust-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            text-align: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .trust-item {
            padding: 1.5rem;
        }

        .trust-number {
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--accent);
            margin-bottom: 0.5rem;
            display: block;
        }

        .trust-label {
            color: var(--text-light);
            font-weight: 500;
        }

        /* Services */
        .services {
            padding: 4rem 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
            padding: 0 1.5rem;
        }

        .section-header h3 {
            font-size: 2rem;
            font-weight: 900;
            color: var(--primary);
            margin-bottom: 0.75rem;
        }

        .section-header p {
            color: var(--text-light);
            font-size: 1.1rem;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            padding: 0 1.5rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .service-card {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            border: 2px solid var(--border);
            transition: all 0.3s ease;
        }

        .service-card:hover {
            border-color: var(--accent);
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.05);
        }

        .service-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }

        .service-card h4 {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.75rem;
        }

        .service-card p {
            color: var(--text-light);
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }

        .service-features {
            list-style: none;
        }

        .service-features li {
            padding: 0.5rem 0;
            padding-right: 1.5rem;
            position: relative;
            color: #475569;
        }

        .service-features li::before {
            content: '✓';
            position: absolute;
            right: 0;
            color: var(--success);
            font-weight: bold;
        }

        /* SEO Content */
        .seo-content {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 3rem 1.5rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.03);
        }

        .seo-content h3 {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--primary);
            margin: 2rem 0 1rem;
            border-right: 4px solid var(--accent);
            padding-right: 1rem;
        }

        .seo-content h3:first-of-type {
            margin-top: 0;
        }

        .seo-content p {
            color: #475569;
            line-height: 1.9;
            margin-bottom: 1.25rem;
        }

        .seo-content ul {
            margin: 1.5rem 0;
            padding-right: 2rem;
            list-style-type: disc;
        }

        .seo-content li {
            margin: 0.75rem 0;
            color: #475569;
            line-height: 1.8;
        }

        .internal-links {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin: 1.5rem 0;
        }

        .internal-link {
            background: var(--bg);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            color: var(--accent);
            font-weight: 600;
            border: 1px solid var(--border);
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .internal-link:hover {
            background: var(--accent);
            color: white;
        }

        /* Price Table */
        .price-section {
            padding: 0 1.5rem;
            margin-bottom: 4rem;
        }

        .price-table-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .price-table {
            width: 100%;
            border-collapse: collapse;
        }

        .price-table thead {
            background: var(--primary);
            color: white;
        }

        .price-table th {
            padding: 1.25rem;
            text-align: right;
            font-weight: 700;
        }

        .price-table td {
            padding: 1.25rem;
            border-bottom: 1px solid var(--border);
            color: #475569;
            font-weight: 500;
        }

        .price-table tbody tr:hover {
            background: #f8fafc;
        }

        .price-value {
            font-weight: 700;
            color: var(--primary);
            direction: ltr;
            text-align: right;
        }

        .price-note {
            max-width: 1200px;
            margin: 1rem auto 0;
            padding: 1rem;
            background: #fef3c7;
            border-radius: 10px;
            border-right: 4px solid #f59e0b;
            font-size: 0.9rem;
            color: #92400e;
        }

        /* CTA Banner */
        .cta-banner {
            padding: 0 1.5rem;
            margin: 4rem 0;
        }

        .cta-content {
            max-width: 1200px;
            margin: 0 auto;
            background: linear-gradient(135deg, var(--primary-light), #0f172a);
            padding: 3rem 2rem;
            border-radius: 20px;
            text-align: center;
            color: white;
        }

        .cta-content h3 {
            font-size: 2rem;
            font-weight: 900;
            margin-bottom: 1rem;
        }

        .cta-content p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* FAQ */
        .faq {
            max-width: 900px;
            margin: 4rem auto;
            padding: 0 1.5rem;
        }

        .faq-item {
            background: white;
            margin-bottom: 1rem;
            border-radius: 12px;
            border: 2px solid var(--border);
            overflow: hidden;
        }

        .faq-question {
            width: 100%;
            padding: 1.5rem;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 700;
            color: var(--primary);
            background: none;
            border: none;
            text-align: right;
            font-size: 1rem;
            transition: background 0.2s;
        }

        .faq-question:hover {
            background: #f8fafc;
        }

        .faq-icon {
            color: var(--accent);
            font-weight: bold;
            transition: transform 0.3s ease;
            flex-shrink: 0;
            margin-left: 1rem;
        }

        .faq-question[aria-expanded="true"] .faq-icon {
            transform: rotate(180deg);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s cubic-bezier(0, 1, 0, 1);
        }
        
        .faq-question[aria-expanded="true"] + .faq-answer {
            max-height: 1000px;
            transition: max-height 0.3s ease-in-out;
        }

        .faq-answer-content {
            padding: 0 1.5rem 1.5rem;
            color: var(--text-light);
            line-height: 1.8;
            border-top: 1px solid #f1f5f9;
        }

        /* Float Buttons */
        .float-buttons {
            position: fixed;
            bottom: 2rem;
            left: 2rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            z-index: 999;
        }

        .float-btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            transition: all 0.3s;
        }

        .float-btn:hover {
            transform: scale(1.1);
        }

        .float-btn.call {
            background: var(--accent);
            color: white;
        }

        .float-btn.whatsapp {
            background: #25D366;
            color: white;
        }

        .float-btn.telegram {
            background: #0088cc;
            color: white;
        }

        /* Mobile Bottom Bar */
        .mobile-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            padding: 1rem;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
            z-index: 999;
            display: none;
        }

        .mobile-bar .btn-primary {
            width: 100%;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .hero {
                padding: 2rem 1rem 3rem;
            }

            .services-grid {
                grid-template-columns: 1fr;
            }

            .trust-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }

            .float-buttons {
                display: none;
            }

            .mobile-bar {
                display: block;
            }

            .price-table {
                display: none;
            }
        }
    </style>

    <!-- Structured Data -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "باربری شیراز فارس‌بار ۲۴",
      "telephone": "+989917522023",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "پایانه بار اکبرآباد، بلوار مدرس",
        "addressLocality": "شیراز",
        "addressRegion": "فارس",
        "addressCountry": "IR"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": "29.5918",
        "longitude": "52.5836"
      },
      "openingHoursSpecification": [{
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": ["Saturday","Sunday","Monday","Tuesday","Wednesday","Thursday"],
        "opens": "08:00",
        "closes": "20:00"
      }]
    }
    </script>

    <!-- Matomo -->
    <script>
      var _paq = window._paq = window._paq || [];
      _paq.push(['trackPageView']);
      _paq.push(['enableLinkTracking']);
      (function() {
        var u="//farsbar24.ir/analytics/matomo/";
        _paq.push(['setTrackerUrl', u+'matomo.php']);
        _paq.push(['setSiteId', '1']);
        var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
        g.async=true; g.src=u+'matomo.js'; s.parentNode.insertBefore(g,s);
      })();
    </script>
</head>
<body>
    <?php include 'includes-php/header.php'; ?>

    <div class="status-bar">
        <div class="status-content">
            <div class="pulse-dot"></div>
            <strong>وضعیت پایانه اکبرآباد:</strong>
            <span>خلوت - صدور بارنامه زیر 15 دقیقه ⚡</span>
        </div>
    </div>

    <main id="main-content">
        <section class="hero">
            <div class="hero-content">
                <h1>باربری شیراز و صدور بارنامه دولتی</h1>
                <h2>با بار برگشتی تضمینی!</h2>
                <p class="hero-subtitle">
                    صدور فوری بارنامه دولتی در پایانه اکبرآباد + تامین بار برگشتی برای رانندگان | نرخ مصوب 1404
                </p>
                <div class="hero-badges">
                    <span class="badge">✓ بارنامه دولتی رسمی</span>
                    <span class="badge">✓ بیمه کامل محموله</span>
                    <span class="badge">✓ تامین بار برگشتی</span>
                    <span class="badge">✓ بدون صف و معطلی</span>
                </div>
                <div class="hero-cta">
                    <a href="tel:09917522023" class="btn-primary">
                        <span>📞</span> استعلام بار برگشتی
                    </a>
                    <a href="#services" class="btn-secondary">
                        <span>📋</span> خدمات ما
                    </a>
                </div>
            </div>
        </section>

        <section class="trust-section">
            <div class="trust-grid">
                <div class="trust-item">
                    <span class="trust-number">15+</span>
                    <span class="trust-label">سال تجربه</span>
                </div>
                <div class="trust-item">
                    <span class="trust-number">1200+</span>
                    <span class="trust-label">راننده فعال</span>
                </div>
                <div class="trust-item">
                    <span class="trust-number">24/7</span>
                    <span class="trust-label">پشتیبانی</span>
                </div>
                <div class="trust-item">
                    <span class="trust-number">4.8★</span>
                    <span class="trust-label">رضایت مشتریان</span>
                </div>
            </div>
        </section>

        <section id="services" class="services">
            <div class="section-header">
                <h3>خدمات باربری شیراز فارس‌بار ۲۴</h3>
                <p>از صدور بارنامه تا حمل بار به سراسر کشور</p>
            </div>

            <div class="services-grid">
                <article class="service-card">
                    <span class="service-icon">📜</span>
                    <h4>صدور فوری بارنامه دولتی شیراز</h4>
                    <p>صدور بارنامه دولتی در کمتر از 15 دقیقه با نرخ مصوب 1404 - بدون صف و معطلی در پایانه اکبرآباد شیراز</p>
                    <ul class="service-features">
                        <li>بارنامه الکترونیکی رسمی</li>
                        <li>بیمه متصدی حمل کامل</li>
                        <li>نرخ مصوب سازمان راهداری</li>
                        <li>پشتیبانی 24 ساعته</li>
                    </ul>
                </article>

                <article class="service-card">
                    <span class="service-icon">🔄</span>
                    <h4>تامین بار برگشتی به شیراز</h4>
                    <p>تخصص ما پیدا کردن بار برگشتی از شهرهای مختلف به شیراز و فارس - خالی برنگردید!</p>
                    <ul class="service-features">
                        <li>لیست روزانه بارهای برگشتی</li>
                        <li>مشاوره مسیر و جبران هزینه</li>
                        <li>اتصال مستقیم به صاحبان بار</li>
                        <li>حذف واسطه‌ها</li>
                    </ul>
                </article>

                <article class="service-card">
                    <span class="service-icon">⚗️</span>
                    <h4>حمل بار پتروشیمی از شیراز</h4>
                    <p>باربری تخصصی حمل محصولات پتروشیمی از شیراز و مرودشت به سراسر کشور</p>
                    <ul class="service-features">
                        <li>حمل اوره، آمونیاک و کود</li>
                        <li>تانکر استاندارد ADR</li>
                        <li>تسویه سریع و قانونی</li>
                        <li>راهنمایی کامل HSE</li>
                    </ul>
                </article>

                <article class="service-card">
                    <span class="service-icon">🍊</span>
                    <h4>حمل محصولات کشاورزی فارس</h4>
                    <p>باربری تامین بار مرکبات، خرما و محصولات باغی از جهرم، فسا و داراب</p>
                    <ul class="service-features">
                        <li>حمل مرکبات (پرتقال، نارنگی)</li>
                        <li>تریلی یخچالی مدرن</li>
                        <li>حفظ کیفیت محصول</li>
                        <li>ارسال به شهرهای بزرگ</li>
                    </ul>
                </article>

                <article class="service-card">
                    <span class="service-icon">🏭</span>
                    <h4>باربری صنعتی و سنگین</h4>
                    <p>حمل بار صنعتی، ماشین‌آلات و محصولات معدنی با ناوگان تخصصی</p>
                    <ul class="service-features">
                        <li>تریلی کف‌کش و کمرشکن</li>
                        <li>مصالح ساختمانی</li>
                        <li>محصولات معدنی</li>
                        <li>بیمه کامل بار</li>
                    </ul>
                </article>

                <article class="service-card">
                    <span class="service-icon">💰</span>
                    <h4>مشاوره مسیر و هزینه حمل</h4>
                    <p>مشاوره تخصصی برای انتخاب بهترین مسیر و کاهش هزینه‌های حمل‌ونقل</p>
                    <ul class="service-features">
                        <li>تحلیل هزینه سفر</li>
                        <li>بهترین مسیرها</li>
                        <li>کاهش هزینه سوخت</li>
                        <li>مشاوره رایگان 24 ساعته</li>
                    </ul>
                </article>
            </div>
        </section>

        <section class="seo-content">
            <h3>باربری شیراز فارس‌بار ۲۴؛ بهترین انتخاب برای صدور بارنامه و حمل بار</h3>
            <p>
                <strong>باربری شیراز فارس‌بار ۲۴</strong> با بیش از 15 سال تجربه در صنعت حمل‌ونقل، به‌عنوان یکی از معتبرترین مراکز <strong>صدور بارنامه دولتی</strong> و ارائه خدمات باربری در استان فارس شناخته می‌شود.
            </p>

            <nav class="internal-links">
                <a href="#services" class="internal-link">خدمات باربری</a>
                <a href="#price" class="internal-link">نرخ حمل بار</a>
                <a href="#faq" class="internal-link">سوالات متداول</a>
                <a href="tel:09917522023" class="internal-link">تماس فوری</a>
            </nav>

            <h3>صدور بارنامه دولتی در شیراز با نرخ مصوب 1404</h3>
            <p>
                یکی از مهم‌ترین دغدغه‌های رانندگان محترم، صدور سریع و قانونی <strong>بارنامه دولتی</strong> است. فارس‌بار ۲۴ با دسترسی مستقیم به سامانه راهداری، <strong>بارنامه الکترونیکی</strong> را در کمتر از 15 دقیقه صادر می‌کند.
            </p>

            <h3>تامین بار برگشتی؛ راهکار جبران هزینه سوخت</h3>
            <p>
                می‌دانیم که با افزایش قیمت سوخت، بازگشت خالی از سفر چه هزینه سنگینی دارد. به همین دلیل یکی از تخصص‌های اصلی <strong>باربری فارس‌بار ۲۴</strong>، <strong>تامین بار برگشتی</strong> است.
            </p>

            <p style="margin-top: 2rem; padding: 1.5rem; background: #fef3c7; border-radius: 12px; border-right: 4px solid #f59e0b;">
                <strong>📞 تماس با باربری فارس‌بار ۲۴:</strong> برای صدور بارنامه، استعلام نرخ، تامین بار برگشتی با شماره <strong style="color: var(--accent); font-size: 1.2rem;">0991-752-2023</strong> تماس بگیرید.
            </p>
        </section>

        <section id="price" class="price-section">
            <div class="section-header">
                <h3>نرخ تقریبی باربری از شیراز (1404)</h3>
                <p>قیمت‌های به‌روز بر اساس تعرفه مصوب سازمان راهداری</p>
            </div>

            <div class="price-table-container">
                <table class="price-table">
                    <thead>
                        <tr>
                            <th>مقصد</th>
                            <th>نوع ماشین</th>
                            <th>نرخ تقریبی (تومان)</th>
                            <th>زمان تحویل</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>تهران</td>
                            <td>تریلی 20 تن</td>
                            <td class="price-value">42,000,000 - 48,000,000</td>
                            <td>2-3 روز</td>
                        </tr>
                        <tr>
                            <td>مشهد</td>
                            <td>تریلی 20 تن</td>
                            <td class="price-value">52,000,000 - 60,000,000</td>
                            <td>3-4 روز</td>
                        </tr>
                        <tr>
                            <td>اصفهان</td>
                            <td>کامیون 10 تن</td>
                            <td class="price-value">25,000,000 - 30,000,000</td>
                            <td>1-2 روز</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="price-note">
                ⚠️ <strong>توجه:</strong> نرخ‌های فوق تقریبی است. برای استعلام دقیق با <strong>0991-752-2023</strong> تماس بگیرید.
            </div>
        </section>

        <section class="cta-banner">
            <div class="cta-content">
                <h3>🚚 نیاز به صدور بارنامه یا بار برگشتی دارید؟</h3>
                <p>همین الان با باربری فارس‌بار ۲۴ تماس بگیرید - پشتیبانی 24 ساعته</p>
                <div class="cta-buttons">
                    <a href="tel:09917522023" class="btn-primary">
                        <span>📞</span> 0991-752-2023
                    </a>
                    <a href="#services" class="btn-secondary">
                        <span>📋</span> خدمات ما
                    </a>
                </div>
            </div>
        </section>

        <section id="faq" class="faq">
            <div class="section-header">
                <h3>سوالات متداول درباره باربری شیراز</h3>
                <p>پاسخ به رایج‌ترین سوالات رانندگان و صاحبان بار</p>
            </div>

            <div class="faq-item">
                <button class="faq-question" aria-expanded="false" onclick="toggleFAQ(this)">
                    <span>قیمت صدور بارنامه دولتی در شیراز چقدر است؟</span>
                    <span class="faq-icon">▼</span>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        هزینه صدور بارنامه دولتی بر اساس تعرفه مصوب سازمان راهداری محاسبه می‌شود. برای استعلام دقیق با 0991-752-2023 تماس بگیرید.
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question" aria-expanded="false" onclick="toggleFAQ(this)">
                    <span>آیا واقعاً بار برگشتی پیدا می‌کنید؟</span>
                    <span class="faq-icon">▼</span>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        بله قطعاً. تامین بار برگشتی یکی از تخصص‌های اصلی فارس‌بار ۲۴ است. ما روزانه لیست بارهای برگشتی داریم.
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question" aria-expanded="false" onclick="toggleFAQ(this)">
                    <span>پایانه اکبرآباد شیراز کجاست؟</span>
                    <span class="faq-icon">▼</span>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        پایانه بار اکبرآباد در جنوب شرقی شیراز، در انتهای بلوار مدرس واقع شده است.
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes-php/footer.php'; ?>

    <div class="float-buttons">
        <a href="tel:09917522023" class="float-btn call">
            <span>📞</span>
        </a>
        <a href="https://wa.me/989917522023" class="float-btn whatsapp" target="_blank">
            <span>💬</span>
        </a>
        <a href="https://t.me/barfars" class="float-btn telegram" target="_blank">
            <span>✈️</span>
        </a>
    </div>

    <div class="mobile-bar">
        <a href="tel:09917522023" class="btn-primary">
            <span>📞</span> تماس برای بارنامه و بار برگشتی
        </a>
    </div>

    <script>
        // FAQ Toggle
        function toggleFAQ(button) {
            const isExpanded = button.getAttribute('aria-expanded') === 'true';
            
            document.querySelectorAll('.faq-question').forEach(btn => {
                btn.setAttribute('aria-expanded', 'false');
            });

            if (!isExpanded) {
                button.setAttribute('aria-expanded', 'true');
            }
        }
    </script>
</body>
</html>
