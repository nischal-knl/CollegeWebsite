<?php
/**
 * EIC College — Academic Programs Page
 */
$page_title = 'Academic Programs';

$programs = [
    [
        'id'       => 'science',
        'icon'     => '🔬',
        'title'    => '+2 Science',
        'subtitle' => 'Higher Secondary Education',
        'affil'    => 'NEB (National Examination Board)',
        'duration' => '2 Years',
        'img'      => 'image3.jpg',
        'desc'     => 'The +2 Science program at EIC is designed to build a strong foundation in the natural sciences and mathematics, preparing students for careers in medicine, engineering, and technology. Students gain both theoretical knowledge and hands-on laboratory experience.',
        'subjects' => ['Physics', 'Chemistry', 'Biology / Mathematics', 'Computer Science', 'English', 'Nepali'],
        'career'   => ['Medical (MBBS, BDS, Nursing)', 'Engineering (BE, B.Arch)', 'BSc / BSc CSIT', 'Research &amp; Academia'],
    ],
    [
        'id'       => 'management',
        'icon'     => '📊',
        'title'    => '+2 Management',
        'subtitle' => 'Higher Secondary Education',
        'affil'    => 'NEB (National Examination Board)',
        'duration' => '2 Years',
        'img'      => 'mgmt.jpg',
        'desc'     => 'The +2 Management stream is ideal for students who aspire to build careers in business, commerce, and finance. This program covers fundamentals of accountancy, economics, and business studies with practical applications.',
        'subjects' => ['Accountancy', 'Economics', 'Business Studies', 'Finance / Statistics', 'Computer Application', 'English'],
        'career'   => ['BBA / BBS / BCA', 'Chartered Accountancy (CA)', 'Banking &amp; Finance', 'Entrepreneurship'],
    ],
    [
        'id'       => 'humanities',
        'icon'     => '📖',
        'title'    => '+2 Humanities',
        'subtitle' => 'Higher Secondary Education',
        'affil'    => 'NEB (National Examination Board)',
        'duration' => '2 Years',
        'img'      => 'humanities.jpg',
        'desc'     => 'The +2 Humanities program offers a broad academic foundation in social sciences, literature, and languages. It cultivates critical thinking, communication, and analytical skills essential for a diverse range of professional and academic pathways.',
        'subjects' => ['Social Studies', 'Nepali Literature', 'English Literature', 'Economics / Psychology', 'Optional Mathematics', 'History'],
        'career'   => ['BA / Law / Education', 'Civil Services (Loksewa)', 'Journalism &amp; Media', 'NGO / Development Sector'],
    ],
   
    [
        'id'       => 'bbs',
        'icon'     => '📈',
        'title'    => 'BBS',
        'subtitle' => 'Bachelor of Business Studies',
        'affil'    => 'Tribhuvan University (TU)',
        'duration' => '4 Years',
        'img'      => 'bba.jpg',
        'desc'     => 'The BBS program offers a thorough grounding in business, commerce, and management disciplines. It is one of the most sought-after business degrees in Nepal, producing graduates who are ready for the corporate world and further academic pursuits.',
        'subjects' => ['Business Mathematics', 'Principles of Management', 'Accounting', 'Economics', 'Business Law', 'Marketing'],
        'career'   => ['Accountant / Auditor', 'Bank Officer', 'Business Analyst', 'MBS / MBA Studies'],
    ],
    [
        'id'       => 'bca',
        'icon'     => '🖥️',
        'title'    => 'BCA',
        'subtitle' => 'Bachelor of Computer Applications',
        'affil'    => 'Tribhuvan University (TU)',
        'duration' => '4 Years (8 Semesters)',
        'img'      => 'image2.jpg',
        'desc'     => 'The BCA program is a technology-focused degree designed to produce industry-ready software developers and IT professionals. Students gain hands-on experience with programming languages, databases, networking, web development, and software engineering.',
        'subjects' => ['C / C++ Programming', 'Data Structures &amp; Algorithms', 'Database Management', 'Web Technology', 'Software Engineering', 'Computer Networks'],
        'career'   => ['Software Developer', 'Web Designer / Developer', 'Database Administrator', 'MCA / MSc IT Studies'],
    ],
   
    [
        'id'       => 'BSW',
        'icon'     => '🎓',
        'title'    => 'BSW',
        'subtitle' => 'Bachelor of Social Science',
        'affil'    => 'Tribhuvan University (TU)',
        'duration' => '4 Years',
        'img'      => 'image10.jpg',
        'desc'     => 'The Bachelor of Social Work at EIC offers an intellectually rich curriculum spanning social sciences, languages, and humanities. The program nurtures critical thinkers, communicators, and problem-solvers suited for public service, education, and media careers.',
        'subjects' => ['English Literature', 'Nepali Literature', 'Economics', 'Political Science', 'History', 'Sociology'],
        'career'   => ['Teaching / Education', 'Civil Services (Loksewa)', 'Journalism / Media'],
    ],
];

require_once BASE_PATH . '/includes/header.php';
?>

<!-- PAGE HERO -->
<div class="page-hero">
  <div class="container">
    <span class="section-tag">TU &amp; NEB Affiliated</span>
    <h1>Academic Programs</h1>
    <p>Discover our full range of +2 and bachelor-level programs designed for the ambitions of the 21st century.</p>
   
  </div>
</div>

<!-- PROGRAM FILTER NAV -->
<div style="background:var(--bg-light);padding:18px 0;position:sticky;top:72px;z-index:90;box-shadow:0 2px 8px rgba(0,0,0,.06);">
  <div class="container" style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;">
    <?php foreach ($programs as $p): ?>
    <a href="#<?php echo e($p['id']); ?>" style="padding:7px 18px;border-radius:20px;font-size:13px;font-weight:600;background:#fff;color:var(--text);border:1px solid #ddd;transition:all .2s;"
       onmouseover="this.style.background='var(--primary)';this.style.color='#fff';"
       onmouseout="this.style.background='#fff';this.style.color='var(--text)';">
      <?php echo $p['icon']; ?> <?php echo e($p['title']); ?>
    </a>
    <?php endforeach; ?>
  </div>
</div>

<!-- PROGRAM SECTIONS -->
<?php foreach ($programs as $i => $p):
    $is_even = ($i % 2 === 0);
    $bg      = $is_even ? 'var(--white)' : 'var(--bg-section)';
?>
<section id="<?php echo e($p['id']); ?>" style="padding:72px 0;background:<?php echo $bg; ?>;">
  <div class="container">
    <div class="prog-detail-grid" style="<?php echo $is_even ? '' : 'direction:rtl;'; ?>">
      <div class="prog-img-col" style="direction:ltr;">
        <img src="<?php echo img($p['img']); ?>" alt="<?php echo e($p['title']); ?>"
             style="width:100%;border-radius:16px;box-shadow:8px 14px 36px rgba(26,58,110,.15);">
      </div>
      <div class="prog-info-col" style="direction:ltr;">
        <span class="section-tag"><?php echo e($p['affil']); ?></span>
        <h2 class="section-title" style="margin-top:10px;"><?php echo $p['icon']; ?> <?php echo e($p['title']); ?></h2>
        <p style="color:var(--text-light);font-size:14px;margin-bottom:16px;"><?php echo e($p['subtitle']); ?> · <?php echo e($p['duration']); ?></p>
        <p style="color:var(--text);font-size:15px;line-height:1.8;margin-bottom:20px;"><?php echo $p['desc']; ?></p>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
          <div>
            <h4 style="color:var(--primary);font-size:14px;font-weight:700;margin-bottom:10px;text-transform:uppercase;letter-spacing:.5px;">Core Subjects</h4>
            <ul style="list-style:none;">
              <?php foreach ($p['subjects'] as $sub): ?>
              <li style="font-size:13.5px;padding:5px 0;border-bottom:1px solid #eee;display:flex;gap:8px;align-items:center;">
                <span style="color:var(--accent);font-weight:700;">›</span> <?php echo $sub; ?>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div>
            <h4 style="color:var(--primary);font-size:14px;font-weight:700;margin-bottom:10px;text-transform:uppercase;letter-spacing:.5px;">Career Pathways</h4>
            <ul style="list-style:none;">
              <?php foreach ($p['career'] as $c): ?>
              <li style="font-size:13.5px;padding:5px 0;border-bottom:1px solid #eee;display:flex;gap:8px;align-items:center;">
                <span style="color:var(--accent);font-weight:700;">✓</span> <?php echo $c; ?>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>

        <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap;">
          <a href="<?php echo page_url('admissions'); ?>" class="btn-primary" style="display:inline-block;">Apply Now</a>
          <a href="<?php echo page_url('contact'); ?>" style="display:inline-block;padding:12px 28px;border-radius:7px;border:2px solid var(--primary);color:var(--primary);font-weight:600;font-size:15px;">Enquire</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endforeach; ?>

<!-- CTA -->
<div style="background:var(--primary);padding:56px 0;text-align:center;">
  <div class="container">
    <h2 style="font-family:'Playfair Display',serif;font-size:32px;color:#fff;margin-bottom:14px;">Ready to Begin Your Academic Journey?</h2>
    <p style="color:rgba(255,255,255,.75);font-size:16px;margin-bottom:28px;">Apply now or contact our admissions team for guidance on choosing the right program.</p>
    <a href="<?php echo page_url('admissions'); ?>" class="btn-primary" style="display:inline-block;font-size:16px;padding:14px 36px;">Apply for Admission</a>
  </div>
</div>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
