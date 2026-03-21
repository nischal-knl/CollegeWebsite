<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo e($page_title ?? 'Everest Innovative College'); ?> | Quality Education Since 1998</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/main.css">
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
  <div class="topbar-inner">
    <div class="topbar-left">
      <span>📍 Solteemode, Kalimati, Kathmandu</span>
      <span>📞 01-4362010 / 4365350</span>
      <span>✉ everestic1@gmail.com</span>
    </div>
    <div>
      <a href="https://www.facebook.com/profile.php?id=100063807781791" target="_blank">Facebook</a>
      <a href="<?php echo page_url('admissions'); ?>">Admissions Portal</a>
    </div>
  </div>
</div>

<!-- TICKER -->
<div class="ticker">
  <div class="ticker-inner">
    
    <div class="ticker-track">
      <span>🎓 Admissions Open for 2025-26 — Apply Now for  BBS, BCA, +2 Science, Management &amp; Humanities</span>
      <span>📢 Scholarship opportunities available for outstanding students — Contact the admission office</span>
      <span>🏆 EIC celebrates 27+ years of academic excellence and 100% pass rate</span>
      <span>📅 Orientation program for new students — Visit the college office for details</span>
      <span>🎓 Admissions Open for 2025-26 — Apply Now for BBS, BCA, +2 Science, Management &amp; Humanities</span>
      <span>📢 Scholarship opportunities available for outstanding students — Contact the admission office</span>
      <span>🏆 EIC celebrates 27+ years of academic excellence and 100% pass rate</span>
      <span>📅 Orientation program for new students — Visit the college office for details</span>
    </div>
  </div>
</div>

<!-- NAVBAR -->
<nav>
  <div class="nav-inner">
    <a href="<?php echo page_url('home'); ?>" class="logo" style="display:flex;align-items:center;gap:12px;">
      <img src="<?php echo img('logo.png'); ?>" alt="EIC Logo" onerror="this.style.display='none'">
      <div class="logo-text">
        <strong>Everest Innovative College</strong>
        <span>Affiliated to Tribhuvan University &amp; NEB</span>
      </div>
    </a>
    <div class="nav-links">
      <a href="<?php echo page_url('home'); ?>" class="<?php echo active_class('home'); ?>">Home</a>
      <a href="<?php echo page_url('about'); ?>" class="<?php echo active_class('about'); ?>">About</a>
      <div class="dropdown">
        <a href="<?php echo page_url('programs'); ?>">Academics ▾</a>
        <div class="dropdown-menu">
          <a href="<?php echo page_url('programs'); ?>#science">+2 Science</a>
          <a href="<?php echo page_url('programs'); ?>#management">+2 Management</a>
          <a href="<?php echo page_url('programs'); ?>#humanities">+2 Humanities</a>
          <a href="<?php echo page_url('programs'); ?>#BSW">BSW</a>
          <a href="<?php echo page_url('programs'); ?>#bbs">BBS</a>
          <a href="<?php echo page_url('programs'); ?>#bca">BCA</a>
        
        </div>
      </div>
      <a href="<?php echo page_url('gallery'); ?>" class="<?php echo active_class('gallery'); ?>">Gallery</a>
      <a href="<?php echo page_url('notice'); ?>" class="<?php echo active_class('notice'); ?>">Notice</a>
      <a href="<?php echo page_url('contact'); ?>" class="<?php echo active_class('contact'); ?>">Contact</a>
      <a href="<?php echo page_url('admissions'); ?>" class="nav-cta">Enroll Now</a>
    </div>
    <div class="hamburger" id="hamburger-btn">
      <span></span><span></span><span></span>
    </div>
  </div>
  <!-- Mobile Menu -->
  <div class="mobile-menu" id="mobile-menu">
    <a href="<?php echo page_url('home'); ?>">Home</a>
    <a href="<?php echo page_url('about'); ?>">About</a>
    <a href="<?php echo page_url('programs'); ?>">Academics</a>
    <a href="<?php echo page_url('gallery'); ?>">Gallery</a>
    <a href="<?php echo page_url('notice'); ?>">Notice</a>
    <a href="<?php echo page_url('contact'); ?>">Contact</a>
    <a href="<?php echo page_url('admissions'); ?>" class="nav-cta" style="display:inline-block;margin:10px 16px;">Enroll Now</a>
  </div>
</nav>
