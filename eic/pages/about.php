<?php
/**
 * EIC College — About Page
 */
$page_title = 'About Us';
require_once BASE_PATH . '/includes/header.php';
?>

<!-- PAGE HERO -->
<div class="page-hero">
  <div class="container">
    <span class="section-tag">Est. 1998</span>
    <h1>About Everest Innovative College</h1>
    <p>A legacy of academic excellence, student development, and community impact spanning over 27 years.</p>
    
  </div>
</div>

<!-- INTRO -->
<section class="about-strip" style="padding:72px 0;">
  <div class="about-inner">
    <div class="about-img-wrap">
      <img src="<?php echo img('image2.jpg'); ?>" alt="EIC College Building">
      <div class="about-badge">
        <div class="num">27+</div>
        <div class="lbl">Years of<br>Journey</div>
      </div>
    </div>
    <div class="about-text">
      <span class="section-tag">Who We Are</span>
      <h2>A Premier Institution in the Heart of Kathmandu</h2>
      <p>Everest Innovative College (EIC), a premier wing of the <strong>Everest Innovative Education Network Pvt. Ltd.</strong>, is a leading academic institution dedicated to higher education in Nepal. Established in <strong>1998</strong> by a group of enthusiastic academicians, the college is situated in the peaceful academic hub of <strong>Solteemode, Kalimati, Kathmandu.</strong></p>
      <p>We believe in the infinite potential of the human brain and aim to cultivate it through inspiration and motivational counseling. EIC is specifically designed to cater to the needs of ambitious students pursuing university-level education — bridging the gap between classroom learning and real-world application.</p>
      <ul class="about-features">
        <li>Affiliated to Tribhuvan University &amp; NEB/HSEB</li>
        <li>Career-oriented college with 100% result history</li>
        <li>Classrooms equipped with audio-visual facilities</li>
        <li>Sophisticated computer lab with internet facility</li>
        <li>Well-equipped science laboratories</li>
        <li>Advanced library with textbooks &amp; reference books</li>
        <li>Transportation service across the valley</li>
        <li>Hygienic canteen &amp; student council</li>
      </ul>
    </div>
  </div>
</section>

<!-- MISSION / VISION / VALUES -->
<section style="padding:72px 0; background:var(--bg-section);">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Our Foundation</span>
      <h2 class="section-title">Mission, Vision &amp; Values</h2>
      <p class="section-sub">The core principles that have guided EIC for over two decades of excellence.</p>
    </div>
    <div class="mvv-grid">
      <div class="mvv-card">
        <div class="mvv-icon">🎯</div>
        <h3>Our Mission</h3>
        <p>To provide quality, accessible, and career-oriented higher education that equips students with academic knowledge, practical skills, and ethical values necessary to thrive in a rapidly changing world.</p>
      </div>
      <div class="mvv-card accent">
        <div class="mvv-icon">🌐</div>
        <h3>Our Vision</h3>
        <p>To be a center of excellence that imparts international-standard higher education, nurturing the innate potential of every student to become a globally competent citizen.</p>
      </div>
      <div class="mvv-card">
        <div class="mvv-icon">💡</div>
        <h3>Our Values</h3>
        <p>Guided by the <strong>6 D's</strong> — Destination, Dedication, Discipline, Discovery, Dynamism, and Development — we foster an environment of integrity, innovation, and lifelong learning.</p>
      </div>
    </div>
  </div>
</section>

<!-- HISTORY TIMELINE -->
<section style="padding:72px 0; background:var(--white);">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Our Journey</span>
      <h2 class="section-title">27 Years of Excellence</h2>
      <p class="section-sub">From a small institution to one of Kathmandu's most trusted colleges.</p>
    </div>
    <div class="timeline">
      <div class="tl-item">
        <div class="tl-year">1998</div>
        <div class="tl-content">
          <h4>Foundation</h4>
          <p>Everest Innovative College established in Solteemode, Kalimati by a group of dedicated academicians with a vision to provide quality education to Nepali students.</p>
        </div>
      </div>
      <div class="tl-item">
        <div class="tl-year">2002</div>
        <div class="tl-content">
          <h4>TU Affiliation</h4>
          <p>Received formal affiliation from Tribhuvan University, enabling the college to offer bachelor-level programs in management, humanities, and science.</p>
        </div>
      </div>
      <div class="tl-item">
        <div class="tl-year">2008</div>
        <div class="tl-content">
          <h4>BCA Program Launch</h4>
          <p>Introduced the Bachelor of Computer Applications (BCA) program, responding to the growing demand for IT-skilled professionals in Nepal's evolving economy.</p>
        </div>
      </div>
      <div class="tl-item">
        <div class="tl-year">2015</div>
        <div class="tl-content">
          <h4>BSc CSIT &amp; Expansion</h4>
          <p>Launched BSc Computer Science &amp; Information Technology and expanded campus facilities including a modern computer lab and science laboratory upgrades.</p>
        </div>
      </div>
      <div class="tl-item">
        <div class="tl-year">2020</div>
        <div class="tl-content">
          <h4>Digital Transformation</h4>
          <p>Transitioned to blended and online learning during challenging times, demonstrating EIC's commitment to uninterrupted education for all students.</p>
        </div>
      </div>
      <div class="tl-item">
        <div class="tl-year">2025</div>
        <div class="tl-content">
          <h4>27 Years Strong</h4>
          <p>Celebrating over 27 years of excellence with 2000+ students, 50+ faculty members, and a 99.9% pass rate — a proud legacy continuing to grow.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- LEADERSHIP TEAM -->
<section style="padding:72px 0; background:var(--bg-section);">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Leadership</span>
      <h2 class="section-title">Meet Our Team</h2>
      <p class="section-sub">Experienced educators and administrators dedicated to your success.</p>
    </div>
    <div class="team-grid">
      <?php
      $team = [
          ['name' => 'Deepak Kumar Jha',   'role' => 'Principal',             'initials' => 'DJ', 'img' => 'image7.jpg'],
          ['name' => 'Ram Prasad Sharma', 'role' => 'Head of Academics',     'initials' => 'RS', 'img' => 'ramsir.jpg'],
          ['name' => 'Hari Bahadur Thapa',   'role' => 'Head of IT Department', 'initials' => 'HB', 'img' => 'harisir.jpg'],
          ['name' => 'Kishor Kafle',             'role' => 'Head of BCA department',    'initials' => 'KK', 'img' => 'kishorsir.jpg'],
      ];
      foreach ($team as $member): ?>
      <div class="team-card">
        <div class="team-avatar-wrap">
          <img src="<?php echo img($member['img']); ?>" alt="<?php echo e($member['name']); ?>"
               onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
          <div class="team-avatar-fallback"><?php echo e($member['initials']); ?></div>
        </div>
        <h4><?php echo e($member['name']); ?></h4>
        <span><?php echo e($member['role']); ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FACILITIES -->
<section style="padding:72px 0; background:var(--white);">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Infrastructure</span>
      <h2 class="section-title">World-Class Facilities</h2>
    </div>
    <div class="facilities-grid">
      <?php
      $facilities = [
          ['icon' => '🏫', 'title' => 'Modern Classrooms',       'desc' => 'Spacious, well-lit classrooms equipped with audio-visual teaching aids for interactive learning.'],
          ['icon' => '💻', 'title' => 'Computer Laboratory',      'desc' => 'State-of-the-art computer lab with high-speed internet, updated software, and modern workstations.'],
          ['icon' => '🔬', 'title' => 'Science Laboratories',     'desc' => 'Fully equipped physics, chemistry, and biology labs supporting hands-on scientific exploration.'],
          ['icon' => '📚', 'title' => 'Library & Reading Room',   'desc' => 'A comprehensive library stocked with textbooks, reference materials, journals, and digital resources.'],
          ['icon' => '🏃', 'title' => 'Sports & Recreation',      'desc' => 'Facilities for cricket, volleyball, basketball, table tennis, badminton, and chess.'],
          ['icon' => '🚌', 'title' => 'Transportation',           'desc' => 'College bus service covering major routes across the Kathmandu valley for convenient commuting.'],
          ['icon' => '🍽️', 'title' => 'Hygienic Canteen',         'desc' => 'A clean, affordable canteen offering nutritious meals and snacks throughout the academic day.'],
          ['icon' => '🔒', 'title' => 'Safe Campus',              'desc' => 'Earthquake-resistant buildings with 24/7 CCTV surveillance ensuring a safe learning environment.'],
      ];
      foreach ($facilities as $f): ?>
      <div class="why-feature" style="padding:20px;">
        <div class="f-icon" style="width:44px;height:44px;font-size:22px;"><?php echo $f['icon']; ?></div>
        <div>
          <p style="font-weight:700;font-size:15px;color:var(--primary);margin-bottom:6px;"><?php echo e($f['title']); ?></p>
          <p style="font-size:13px;color:var(--text-light);line-height:1.6;"><?php echo e($f['desc']); ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- STATS -->
<div class="stats-bar">
  <div class="stats-grid">
    <div class="stat-item"><div class="n">27+</div><div class="l">Years of Excellence</div></div>
    <div class="stat-item"><div class="n">2000+</div><div class="l">Total Students</div></div>
    <div class="stat-item"><div class="n">50+</div><div class="l">Faculty Members</div></div>
    <div class="stat-item"><div class="n">99.9%</div><div class="l">Pass Rate</div></div>
  </div>
</div>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
