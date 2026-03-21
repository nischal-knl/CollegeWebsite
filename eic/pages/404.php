<?php
/**
 * EIC College — 404 Not Found
 */
$page_title = 'Page Not Found';
require_once BASE_PATH . '/includes/header.php';
?>
<section style="padding:100px 0;text-align:center;background:var(--bg-light);min-height:60vh;display:flex;align-items:center;">
  <div class="container">
    <div style="font-size:80px;margin-bottom:16px;">📄</div>
    <h1 style="font-family:'Playfair Display',serif;font-size:48px;color:var(--primary);margin-bottom:12px;">404</h1>
    <h2 style="font-size:22px;color:var(--text);margin-bottom:16px;">Page Not Found</h2>
    <p style="color:var(--text-light);font-size:16px;max-width:400px;margin:0 auto 32px;">The page you are looking for doesn't exist or has been moved.</p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
      <a href="<?php echo page_url('home'); ?>" class="btn-primary" style="display:inline-block;">Go to Homepage</a>
      <a href="<?php echo page_url('contact'); ?>" style="display:inline-block;padding:12px 28px;border-radius:7px;border:2px solid var(--primary);color:var(--primary);font-weight:600;font-size:15px;">Contact Us</a>
    </div>
  </div>
</section>
<?php require_once BASE_PATH . '/includes/footer.php'; ?>
