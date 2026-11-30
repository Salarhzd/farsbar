<?php
$page = 'blog';
$posts = [
  [
    'title' => 'راهنمای کامل پایانه باربری اکبرآباد شیراز (1404)',
    'excerpt' => 'آدرس، ساعات کاری، نرخ کرایه، امکانات و مراحل کار در نظام حضوری پایانه اکبرآباد.',
    'url' => '/payane-akbarabad-shiraz.php',
    'cat' => '📍 راهنمای پایانه',
    'date' => '۵ دی ۱۴۰۴',
    'read' => '۱۲ دقیقه',
    'icon' => '🏢',
  ],
  [
    'title' => 'نقص مدرک = توقیف بار در پلیس‌راه فسا! (چک لیست کامل ۱۴۰۴)',
    'excerpt' => 'مدارک ضروری برای صدور بارنامه قانونی و جلوگیری از توقیف بار در پلیس‌راه‌های استان فارس.',
    'url' => '/madarak-barnameh.html',
    'cat' => '⚠️ هشدار مهم',
    'date' => '۹ دی ۱۴۰۴',
    'read' => '۱۰ دقیقه',
    'icon' => '📋',
  ],
];
?>
<!DOCTYPE html>
<html lang="fa-IR" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بلاگ باربری و حمل‌ونقل | فارس‌بار ۲۴</title>
    <meta name="description" content="مقالات و راهنمای باربری شیراز: پایانه اکبرآباد، مدارک بارنامه، نرخ کرایه و نکات مهم برای رانندگان و صاحبان بار.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://farsbar24.ir/blog/">
    <meta property="og:type" content="website">
    <meta property="og:title" content="بلاگ باربری و حمل‌ونقل | فارس‌بار ۲۴">
    <meta property="og:url" content="https://farsbar24.ir/blog/">
    <meta property="og:locale" content="fa_IR">
    <link rel="icon" href="/icon-192.png">
    <link rel="stylesheet" href="/includes-php/styles.css">
    <style>
        .blog-hero{margin-top:72px;padding:3.5rem 1.5rem;background:linear-gradient(135deg,var(--primary),var(--primary-light));color:#fff;text-align:center}
        .blog-hero h1{font-size:clamp(1.75rem,4vw,2.75rem);font-weight:900;margin-bottom:.75rem}
        .blog-hero p{color:rgba(255,255,255,.85);max-width:640px;margin:0 auto}
        .blog-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:1.75rem;padding:3rem 0}
        .post-card{background:#fff;border:2px solid var(--border);border-radius:18px;overflow:hidden;display:flex;flex-direction:column;transition:all .3s}
        .post-card:hover{border-color:var(--accent);transform:translateY(-5px);box-shadow:0 15px 40px rgba(0,0,0,.08)}
        .post-thumb{background:linear-gradient(135deg,#3b82f6,#8b5cf6);height:160px;display:flex;align-items:center;justify-content:center;font-size:3.5rem}
        .post-body{padding:1.5rem;display:flex;flex-direction:column;flex:1}
        .post-cat{display:inline-block;align-self:flex-start;background:var(--bg);color:var(--accent);border:1px solid var(--border);padding:.25rem .8rem;border-radius:20px;font-size:.8rem;font-weight:700;margin-bottom:.75rem}
        .post-title{font-size:1.2rem;font-weight:800;color:var(--primary);line-height:1.5;margin-bottom:.75rem}
        .post-excerpt{color:var(--text-light);line-height:1.8;margin-bottom:1.25rem;flex:1}
        .post-meta{display:flex;justify-content:space-between;font-size:.85rem;color:var(--text-light);border-top:1px solid var(--border);padding-top:.9rem}
        .post-more{color:var(--accent);font-weight:700}
        .breadcrumb{background:#fff;padding:1rem 0;border-bottom:1px solid var(--border)}
        .breadcrumb ul{display:flex;gap:.5rem;list-style:none;font-size:.9rem;color:var(--text-light)}
        .breadcrumb li:not(:last-child)::after{content:'←';margin-right:.5rem}
    </style>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Blog",
      "name": "بلاگ فارس‌بار ۲۴",
      "url": "https://farsbar24.ir/blog/",
      "inLanguage": "fa-IR"
    }
    </script>
</head>
<body>
    <?php include '../includes-php/header.php'; ?>

    <section class="blog-hero">
        <h1>بلاگ فارس‌بار ۲۴</h1>
        <p>راهنمای عملی برای رانندگان و صاحبان بار: بارنامه، پایانه اکبرآباد، نرخ کرایه و نکات مسیر</p>
    </section>

    <nav class="breadcrumb" aria-label="breadcrumb">
        <div class="container">
            <ul>
                <li><a href="/">خانه</a></li>
                <li>بلاگ</li>
            </ul>
        </div>
    </nav>

    <main id="main-content" class="container">
        <div class="blog-grid">
            <?php foreach ($posts as $p): ?>
            <article class="post-card">
                <a href="<?= htmlspecialchars($p['url']) ?>" class="post-thumb" aria-hidden="true" tabindex="-1"><?= $p['icon'] ?></a>
                <div class="post-body">
                    <span class="post-cat"><?= $p['cat'] ?></span>
                    <h2 class="post-title"><a href="<?= htmlspecialchars($p['url']) ?>"><?= htmlspecialchars($p['title']) ?></a></h2>
                    <p class="post-excerpt"><?= htmlspecialchars($p['excerpt']) ?></p>
                    <div class="post-meta">
                        <span>📅 <?= $p['date'] ?> · ⏱ <?= $p['read'] ?></span>
                        <a class="post-more" href="<?= htmlspecialchars($p['url']) ?>">ادامه مطلب</a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </main>

    <?php include '../includes-php/footer.php'; ?>
</body>
</html>
