<?php
/**
 * EIC College — Home Page
 * Rendered via index.php router.
 */

$page_title = 'Everest Innovative College | Quality Education Since 1998';

// Notices data (could later be pulled from a DB)
$notices = [
    ['day' => '18', 'month' => 'Mar', 'title' => 'Admission Open 2025-26',       'desc'  => 'Applications invited for all programs'],
    ['day' => '15', 'month' => 'Mar', 'title' => 'Scholarship Exam Schedule',    'desc'  => 'Merit-based scholarships available'],
    ['day' => '10', 'month' => 'Mar', 'title' => 'Exam Routine Published',        'desc'  => 'Semester-end examinations timetable'],
    ['day' => '05', 'month' => 'Mar', 'title' => 'Industrial Visit — BSW 4th Sem','desc' => 'Visit to Hetauda Industrial Corridor'],
    ['day' => '01', 'month' => 'Mar', 'title' => 'Annual Sports Meet 2082',       'desc'  => 'Inter-department sports competition'],
];

$events = [
    ['day' => '25', 'month' => 'Mar', 'title' => 'Orientation Program 2025',  'desc' => 'Welcome ceremony for new students'],
    ['day' => '02', 'month' => 'Apr', 'title' => 'Science Exhibition 2082',   'desc' => 'Student project showcases'],
    ['day' => '10', 'month' => 'Apr', 'title' => 'Career Counseling Session', 'desc' => 'Higher education guidance seminar'],
    ['day' => '18', 'month' => 'Apr', 'title' => 'Annual Cultural Program',   'desc' => 'EIC Fest — Music, Dance & Drama'],
    ['day' => '25', 'month' => 'Apr', 'title' => 'Graduation Ceremony 2025',  'desc' => 'Celebrating our graduating batch'],
];

$programs = [
    [
        'icon'  => '🔬',
        'title' => '+2 Science',
        'sub'   => 'HSEB affiliated · 2 years',
        'items' => ['Physics, Chemistry, Biology', 'Mathematics & Computer', 'Lab-based learning', 'Medical & Engineering prep'],
        'id'    => 'science',
    ],
    [
        'icon'  => '📊',
        'title' => '+2 Management',
        'sub'   => 'HSEB affiliated · 2 years',
        'items' => ['Accountancy & Finance', 'Business Studies', 'Economics & Statistics', 'Computer Application'],
        'id'    => 'management',
    ],
    [
        'icon'  => '💼',
        'title' => ' BBS',
        'sub'   => 'TU affiliated · 4 years',
        'items' => ['Bachelor of Business Admin', 'Bachelor of Business Studies', 'Management & Leadership', 'Internship & Field Visits'],
        'id'    => 'bba',
    ],
    [
        'icon'  => '💻',
        'title' => 'BCA',
        'sub'   => 'TU affiliated · 4 years',
        'items' => ['Computer Applications', 'Computer Science & IT', 'Programming & Databases', 'Modern Tech curriculum'],
        'id'    => 'csit',
    ],
    [
        'icon'  => '📖',
        'title' => 'BSW',
        'sub'   => 'TU affiliated · 4 years',
        'items' => ['Social Work', 'Career focused'],
        'id'    => 'ba',
    ],
];

$testimonials = [
    [
        'text'   => 'Everest Innovative College enhances the quality of students by ascertaining their potentialities. I am gracious towards the college for helping me encounter the prospects within me.',
        'name'   => 'Sameekshya Subedi',
        'role'   => 'BCA 2018 Batch Topper',
        'avatar' => 'SS',
        'img'    => img('image6.jpg'),
    ],
    [
        'text'   => 'Our college has the finest environment with veteran and bosom educators. It feels like home. I am grateful towards the conducts that college executes for the students every day.',
        'name'   => 'Mehedii Hassan',
        'role'   => 'BSW Graduate',
        'avatar' => 'MH',
        'img'    => '',
    ],
    [
        'text'   => 'The faculty at EIC are not just teachers — they are mentors who guide you toward your goals. The career counseling here genuinely changed the direction of my professional life.',
        'name'   => 'Pratik Rai',
        'role'   => 'BCA 2022 Batch',
        'avatar' => 'PR',
        'img'    => '',
    ],
];

require_once BASE_PATH . '/includes/header.php';
?>

<!-- ══ HERO ══════════════════════════════════════════════════ -->
<section class="hero">
  <div class="hero-inner">
    <div class="hero-text">
      <span class="section-tag">Est. 1998 · Solteemode, Kathmandu</span>
      <h1>Quality Education<br>Trusted by <span>1000+</span><br>Students</h1>
      <p>Everest Innovative College is a herald in education in the South-West of Kathmandu Valley, providing quality education of international level to produce globally competent citizens.</p>
      <div class="hero-btns">
        <a href="<?php echo page_url('admissions'); ?>" class="btn-primary">Apply for Admission</a>
        <a href="#about" class="btn-outline">Learn More</a>
      </div>
    </div>
    <div class="hero-stats">
      <div class="stat-card"><div class="num">27+</div><div class="label">Years of Excellence</div></div>
      <div class="stat-card"><div class="num">2000+</div><div class="label">Total Students</div></div>
      <div class="stat-card"><div class="num">99.9%</div><div class="label">Pass Rate</div></div>
      <div class="stat-card"><div class="num">100%</div><div class="label">Results History</div></div>
    </div>
  </div>
</section>

<!-- ══ ABOUT ══════════════════════════════════════════════════ -->
<section class="about-strip" id="about">
  <div class="about-inner">
    <div class="about-img-wrap">
      <img src="<?php echo img('image1.jpg'); ?>" alt="EIC College Campus">
      <div class="about-badge">
        <div class="num">27+</div>
        <div class="lbl">Years of<br>Journey</div>
      </div>
    </div>
    <div class="about-text">
      <span class="section-tag">About EIC</span>
      <h2>Best College of Kathmandu Valley</h2>
      <p>Everest Innovative College (EIC), a premier wing of the <strong>Everest Innovative Education Network Pvt. Ltd.</strong>, is a leading academic institution dedicated to higher education in Nepal. Established since 1998 by a group of enthusiastic academicians, the college is situated in the peaceful academic hub of <strong>Solteemode, Kalimati, Kathmandu.</strong></p>
      <p>We believe in the infinite potential of the human brain and aim to cultivate it through inspiration and motivational counseling. EIC is specifically designed to cater to the needs of ambitious students pursuing university-level education.</p>
      <ul class="about-features">
        <li>Classrooms equipped with audio-visual facilities</li>
        <li>Career-oriented college with 100% result history</li>
        <li>Sophisticated computer lab with internet facility</li>
        <li>Well-equipped science laboratories</li>
        <li>Advanced library with textbooks &amp; reference books</li>
        <li>Transportation service across the valley</li>
      </ul>
      <a href="<?php echo page_url('contact'); ?>" class="btn-primary" style="display:inline-block;">Contact Us</a>
    </div>
  </div>
</section>

<!-- ══ PROGRAMS ═══════════════════════════════════════════════ -->
<section class="programs" id="programs">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Academic Programs</span>
      <h2 class="section-title">Providing Academic Programs</h2>
      <p class="section-sub">Everest Innovative College offers a diverse range of programs designed to meet the challenges of the 21st century through practical approaches and research-based education.</p>
    </div>
    <div class="program-grid">
      <?php foreach ($programs as $prog): ?>
      <div class="program-card" id="<?php echo e($prog['id']); ?>">
        <div class="card-head">
          <div class="icon"><?php echo $prog['icon']; ?></div>
          <h3><?php echo e($prog['title']); ?></h3>
          <p><?php echo e($prog['sub']); ?></p>
        </div>
        <div class="card-body">
          <ul>
            <?php foreach ($prog['items'] as $item): ?>
            <li><?php echo e($item); ?></li>
            <?php endforeach; ?>
          </ul>
          <a href="<?php echo page_url('programs'); ?>#<?php echo e($prog['id']); ?>" class="card-link">Explore Program →</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ STATS BAR ══════════════════════════════════════════════ -->
<div class="stats-bar">
  <div class="stats-grid">
    <div class="stat-item"><div class="n">27+</div><div class="l">Years of Excellence</div></div>
    <div class="stat-item"><div class="n">2000+</div><div class="l">Total Students</div></div>
    <div class="stat-item"><div class="n">50+</div><div class="l">Faculty Members</div></div>
    <div class="stat-item"><div class="n">99.9%</div><div class="l">Pass Rate</div></div>
  </div>
</div>

<!-- ══ WHY EIC ════════════════════════════════════════════════ -->
<section class="why" id="why">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Why EIC</span>
      <h2 class="section-title">Why EIC Is The Best?</h2>
    </div>
    <div class="why-grid">
      <div>
        <div class="why-tabs">
          <div class="why-tab active" onclick="showTab('bachelor', this)">Bachelor's Programs</div>
          <div class="why-tab" onclick="showTab('why', this)">Why EIC?</div>
          <div class="why-tab" onclick="showTab('vision', this)">Our Vision</div>
        </div>
        <div class="why-content-box">
          <div class="why-content active" id="tab-bachelor">
            <p><strong>Our Core Focus for Bachelor's Programs</strong> is professional excellence with a globally competitive edge. All programs are affiliated to Tribhuvan University and run by qualified, experienced faculty.</p>
            <ul class="why-list">
              <li><span class="bullet">★</span> Academic Excellence — focused on delivering 100% results</li>
              <li><span class="bullet">★</span> Professional Environment — tailored university-level rigor</li>
              <li><span class="bullet">★</span> Career Orientation — specialized counseling &amp; practical skills</li>
              <li><span class="bullet">★</span> Research-based education with seminars &amp; case studies</li>
              <li><span class="bullet">★</span> Project works, field visits &amp; industry exposure</li>
            </ul>
          </div>
          <div class="why-content" id="tab-why">
            <p>Everest Innovative College stands apart through its commitment to holistic development, disciplined learning, and student-centered approaches.</p>
            <ul class="why-list">
              <li><span class="bullet">✓</span> Earthquake-withstanding buildings with CCTV surveillance</li>
              <li><span class="bullet">✓</span> Affordable fee structure with hygienic canteen</li>
              <li><span class="bullet">✓</span> Student council for leadership development</li>
              <li><span class="bullet">✓</span> Sports: cricket, volleyball, basketball, TT, badminton, chess</li>
              <li><span class="bullet">✓</span> Career counseling for home &amp; abroad studies</li>
              <li><span class="bullet">✓</span> Co-curricular: quiz, debate, oratory, essay writing</li>
            </ul>
          </div>
          <div class="why-content" id="tab-vision">
            <p>Our vision is to be a <strong>center of excellence</strong> that imparts international-standard higher education, nurturing the innate potential of every student.</p>
            <ul class="why-list">
              <li><span class="bullet">🌐</span> <strong>Global Competency</strong> — preparing students for international arenas</li>
              <li><span class="bullet">💡</span> <strong>Innate Potential</strong> — discovering unique talents &amp; leadership skills</li>
              <li><span class="bullet">🔬</span> <strong>Innovation &amp; Ethics</strong> — research mindset with high discipline</li>
              <li><span class="bullet">🎯</span> Mission driven by the <strong>6 D's</strong>: Destination, Dedication, Discipline, Discovery, Dynamism, Development</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="why-features-grid">
        <div class="why-feature"><div class="f-icon">🏛️</div><p>Spacious &amp; bright classrooms with comfortable furniture</p></div>
        <div class="why-feature"><div class="f-icon">📚</div><p>Advanced library with textbooks &amp; reference journals</p></div>
        <div class="why-feature"><div class="f-icon">🔬</div><p>Well-equipped science &amp; computer laboratories</p></div>
        <div class="why-feature"><div class="f-icon">👨‍🏫</div><p>Qualified, dedicated &amp; cooperative teacher team</p></div>
        <div class="why-feature"><div class="f-icon">🚌</div><p>Transportation service across the valley</p></div>
        <div class="why-feature"><div class="f-icon">🏆</div><p>100% result history — proven academic track record</p></div>
        <div class="why-feature"><div class="f-icon">🎓</div><p>Holistic record of students' achievements &amp; profiles</p></div>
        <div class="why-feature"><div class="f-icon">🌱</div><p>Career counseling for further studies at home &amp; abroad</p></div>
      </div>
    </div>
  </div>
</section>

<!-- ══ GALLERY ════════════════════════════════════════════════ -->
<section class="gallery" id="gallery">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Gallery</span>
      <h2 class="section-title">Life at Everest Innovative College</h2>
      <p class="section-sub">Glimpses of our vibrant campus, events, and student life.</p>
    </div>
    <div class="gallery-grid">
      <div class="gallery-item tall" style="min-height:300px;">
        <img src="<?php echo img('image2.jpg'); ?>" alt="EIC Students">
        <div class="gallery-overlay">+</div>
      </div>
      <div class="gallery-item" style="height:185px;">
        <img src="<?php echo img('image3.jpg'); ?>" alt="Campus">
        <div class="gallery-overlay">+</div>
      </div>
      <div class="gallery-item" style="height:185px;">
        <img src="<?php echo img('image1.jpg'); ?>" alt="Campus 2">
        <div class="gallery-overlay">+</div>
      </div>
      <div class="gallery-item" style="height:185px;">
        <img src="<?php echo img('image4.jpg'); ?>" alt="Events">
        <div class="gallery-overlay">+</div>
      </div>
      <div class="gallery-item" style="height:185px;">
        <img src="<?php echo img('image5.jpg'); ?>" alt="Students">
        <div class="gallery-overlay">+</div>
      </div>
    </div>
    <div style="text-align:center;margin-top:32px;">
      <a href="<?php echo page_url('gallery'); ?>" class="btn-primary" style="display:inline-block;">View Full Gallery</a>
    </div>
  </div>
</section>

<!-- ══ TESTIMONIALS ═══════════════════════════════════════════ -->
<section class="testimonials">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Student Voices</span>
      <h2 class="section-title">What They Say About Us</h2>
    </div>
    <div class="testi-grid">
      <?php foreach ($testimonials as $t): ?>
      <div class="testi-card">
        <div class="quote">"</div>
        <p><?php echo e($t['text']); ?></p>
        <div class="testi-author">
          <?php if (!empty($t['img'])): ?>
            <img src="<?php echo e($t['img']); ?>" alt="<?php echo e($t['name']); ?>"
                 style="width:46px;height:46px;border-radius:50%;object-fit:cover;"
                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
            <div class="testi-avatar" style="display:none;"><?php echo e($t['avatar']); ?></div>
          <?php else: ?>
            <div class="testi-avatar"><?php echo e($t['avatar']); ?></div>
          <?php endif; ?>
          <div class="testi-info">
            <strong><?php echo e($t['name']); ?></strong>
            <span><?php echo e($t['role']); ?></span>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ NOTICE & EVENTS ════════════════════════════════════════ -->
<section class="notice-events" id="notice">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Updates</span>
      <h2 class="section-title">Notice &amp; Events</h2>
    </div>
    <div class="notice-grid">

      <!-- Notices -->
      <div class="notice-box">
        <div class="notice-box-head">
          <h3>📋 Latest Notices</h3>
          <a href="<?php echo page_url('notice'); ?>">View All →</a>
        </div>
        <ul class="notice-list">
          <?php foreach ($notices as $n): ?>
          <li>
            <div class="notice-date">
              <div class="d"><?php echo e($n['day']); ?></div>
              <div class="m"><?php echo e($n['month']); ?></div>
            </div>
            <div class="notice-info">
              <strong><?php echo e($n['title']); ?></strong>
              <span><?php echo e($n['desc']); ?></span>
            </div>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Events -->
      <div class="notice-box">
        <div class="notice-box-head">
          <h3>📅 Upcoming Events</h3>
          <a href="<?php echo page_url('notice'); ?>#events">View All →</a>
        </div>
        <ul class="notice-list">
          <?php foreach ($events as $ev): ?>
          <li>
            <div class="notice-date">
              <div class="d"><?php echo e($ev['day']); ?></div>
              <div class="m"><?php echo e($ev['month']); ?></div>
            </div>
            <div class="notice-info">
              <strong><?php echo e($ev['title']); ?></strong>
              <span><?php echo e($ev['desc']); ?></span>
            </div>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

    </div>
  </div>
</section>

<!-- ══ AFFILIATIONS ═══════════════════════════════════════════ -->
<div class="affiliations">
  <div class="affil-inner">
    <p>Affiliated &amp; Recognized by</p>
    <div class="affil-logos">
      <img src="<?php echo img('affil1.png'); ?>" alt="Tribhuvan University" onerror="this.style.display='none'">
      <img src="<?php echo img('affil2.jpg'); ?>" alt="NEB/HSEB"             onerror="this.style.display='none'">
      <img src="<?php echo img('affil3.png'); ?>" alt="Govt. of Nepal"       onerror="this.style.display='none'">
      <span style="font-size:14px;font-weight:700;color:#555;letter-spacing:1px;">Tribhuvan University</span>
      <span style="font-size:14px;font-weight:700;color:#555;letter-spacing:1px;">NEB / HSEB</span>
      <span style="font-size:14px;font-weight:700;color:#555;letter-spacing:1px;">Govt. of Nepal</span>
    </div>
  </div>
</div>

<!-- ══ CONTACT ════════════════════════════════════════════════ -->
<section class="contact-strip" id="contact">
  <div class="contact-inner">
    <div class="contact-text">
      <span style="background:var(--accent);color:var(--dark);font-size:12px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;padding:4px 14px;border-radius:4px;display:inline-block;margin-bottom:14px;">Get in Touch</span>
      <h2>Start Your Journey at Everest Innovative College</h2>
      <p>We welcome intelligent and hardworking students from all corners of the country. Fill out the inquiry form and our admissions team will reach out to you promptly.</p>
      <div class="contact-details">
        <div class="cd"><span class="cd-icon">📍</span><span>Solteemode, Kalimati, Kathmandu, Nepal</span></div>
        <div class="cd"><span class="cd-icon">📞</span><span>01-4362010 / 01-4365350</span></div>
        <div class="cd"><span class="cd-icon">✉</span><span>everestic1@gmail.com</span></div>
        <div class="cd"><span class="cd-icon">🕐</span><span>Sun–Fri: 6:00 AM – 5:00 PM</span></div>
      </div>
    </div>
    <div>
      <form class="contact-form" method="post" action="<?php echo page_url('contact'); ?>">
        <input type="text"  name="full_name" placeholder="Your Full Name">
        <input type="tel"   name="phone"     placeholder="Phone Number">
        <input type="email" name="email"     placeholder="Email Address">
        <select name="program">
          <option value="" disabled selected>Select Program of Interest</option>
          <?php
          $prog_options = ['+2 Science', '+2 Management', '+2 Humanities', 'BBS', 'BCA'];
          foreach ($prog_options as $opt): ?>
            <option value="<?php echo e($opt); ?>"><?php echo e($opt); ?></option>
          <?php endforeach; ?>
        </select>
        <textarea name="message" placeholder="Your message or query..."></textarea>
        <button type="submit" class="submit-btn">Submit Inquiry</button>
      </form>
    </div>
  </div>
</section>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
