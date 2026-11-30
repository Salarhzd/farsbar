<?php $page = $page ?? 'home'; ?>
<header class="site-header">
  <div class="header-inner">
    <a href="/" class="logo"><span>🚛</span> فارس‌بار ۲۴</a>
    <button class="menu-toggle" aria-label="منو" onclick="document.getElementById('nav').classList.toggle('open')">☰</button>
    <nav id="nav" class="nav">
      <a href="/" class="<?= $page==='home'?'active':'' ?>">صفحه اصلی</a>
      <a href="/#services">خدمات</a>
      <a href="/#price">نرخ باربری</a>
      <a href="/blog" class="<?= $page==='blog'?'active':'' ?>">بلاگ</a>
      <a href="/#faq">سوالات متداول</a>
      <a href="/contact.php" class="<?= $page==='contact'?'active':'' ?>">تماس با ما</a>
    </nav>
    <a href="https://t.me/farsbar24" target="_blank" rel="noopener" class="header-cta">تلگرام</a>
  </div>
</header>
