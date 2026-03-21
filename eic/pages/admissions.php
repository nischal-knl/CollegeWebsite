<?php
/**
 * EIC College — Admissions Page
 */
$page_title = 'Admissions';
require_once BASE_PATH . '/includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$swal_type = '';
$swal_text = '';

if (isset($_SESSION['admission_alert']) && is_array($_SESSION['admission_alert'])) {
    $swal_type = (string)($_SESSION['admission_alert']['type'] ?? '');
    $swal_text = (string)($_SESSION['admission_alert']['text'] ?? '');
    unset($_SESSION['admission_alert']);
}

// Single source of truth — drives both the <select> options AND the allowlist check
$prog_options = ['+2 Science', '+2 Management', '+2 Humanities', 'BBS', 'BCA', 'BSW'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim(strip_tags((string)($_POST['full_name'] ?? '')));
    $phone   = preg_replace('/[^0-9+]/', '', (string)($_POST['phone'] ?? ''));
    $email   = trim((string)($_POST['email'] ?? ''));
    $program = trim(strip_tags((string)($_POST['program'] ?? '')));
    $message = trim(strip_tags((string)($_POST['message'] ?? '')));

    $errors = [];

    if ($name    === '') $errors[] = 'Full name is required.';
    if ($phone   === '') $errors[] = 'Phone number is required.';
    if ($program === '') $errors[] = 'Program of interest is required.';
    if (strlen($name)    > 120)  $errors[] = 'Full name is too long.';
    if (strlen($phone)   > 20)   $errors[] = 'Phone number is invalid.';
    if (strlen($message) > 4000) $errors[] = 'Message is too long.';

    // Validate against the same array that populates the dropdown
    if ($program !== '' && !in_array($program, $prog_options, true)) {
        $errors[] = 'Invalid program selected.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (empty($errors)) {
        try {
            $pdo = eic_get_pdo();
            eic_ensure_submission_tables($pdo);

            $stmt = $pdo->prepare(
                'INSERT INTO admission_inquiries (full_name, phone, email, program, message)
                 VALUES (:full_name, :phone, :email, :program, :message)'
            );
            $stmt->execute([
                ':full_name' => $name,
                ':phone'     => $phone,
                ':email'     => $email   !== '' ? $email   : null,
                ':program'   => $program,
                ':message'   => $message !== '' ? $message : null,
            ]);

            $_SESSION['admission_alert'] = [
                'type' => 'success',
                'text' => 'Inquiry submitted successfully. A counselor will contact you within 24 hours. Reference ID: #' . (int)$pdo->lastInsertId(),
            ];
            header('Location: ' . page_url('admissions'));
            exit;

        } catch (Throwable $e) {
            $msg = eic_form_db_error_message($e);
            $swal_type = 'error';
            $swal_text = $msg;
        }
    } else {
        $swal_type = 'error';
        $swal_text = implode(' ', $errors);
    }
}

require_once BASE_PATH . '/includes/header.php';
?>

<!-- PAGE HERO -->
<div class="page-hero">
  <div class="container">
    <span class="section-tag">New Intake Open</span>
    <h1>Admissions at EIC</h1>
    <p>Take the first step toward a transformative academic career. Applications are open for all programs.</p>
   
  </div>
</div>

<!-- PROCESS + FORM -->
<section style="padding:72px 0;background:var(--bg-light);">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start;">

      <!-- LEFT: Process -->
      <div>
        <span class="section-tag">How to Apply</span>
        <h2 class="section-title" style="margin-top:10px;">Simple 4-Step Admission Process</h2>
        <p class="section-sub" style="margin-bottom:32px;">Our admissions process is straightforward and student-friendly. Here's how to secure your place at EIC.</p>

        <div class="admission-steps">
          <?php
          $steps = [
              ['num' => '01', 'title' => 'Submit Inquiry',      'desc' => 'Fill out the inquiry form on this page or visit our campus. Our counselors will reach out promptly.'],
              ['num' => '02', 'title' => 'Document Submission', 'desc' => 'Bring required documents: SEE/SLC certificate, +2 marksheet (for bachelor\'s programs), 2 passport photos, and citizenship copy.'],
              ['num' => '03', 'title' => 'Counseling Session',  'desc' => 'Meet with our academic counselors to choose the best program aligned with your interests and goals.'],
              ['num' => '04', 'title' => 'Confirm Enrollment',  'desc' => 'Pay the admission fee, receive your student ID, and attend the orientation to officially begin your journey at EIC.'],
          ];
          foreach ($steps as $step): ?>
          <div class="adm-step">
            <div class="adm-step-num"><?php echo e($step['num']); ?></div>
            <div class="adm-step-body">
              <h4><?php echo e($step['title']); ?></h4>
              <p><?php echo e($step['desc']); ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <div style="margin-top:36px;padding:24px;background:#fff;border-radius:12px;border-left:4px solid var(--accent);">
          <h4 style="color:var(--primary);margin-bottom:10px;">📋 Required Documents</h4>
          <ul style="list-style:none;font-size:14px;color:var(--text);">
            <?php
            $docs = [
                'SEE / SLC Certificate &amp; Marksheet',
                '+2 Certificate &amp; Transcript (for bachelor\'s programs)',
                '2 copies of passport-size photographs',
                'Citizenship certificate (or birth certificate)',
                'Character certificate from previous institution',
                'Migration certificate (if applicable)',
            ];
            foreach ($docs as $d): ?>
            <li style="padding:6px 0;border-bottom:1px solid #eee;display:flex;gap:8px;">
              <span style="color:var(--accent);font-weight:700;">✓</span> <?php echo $d; ?>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div style="margin-top:20px;padding:20px;background:var(--primary);border-radius:12px;color:#fff;">
          <h4 style="margin-bottom:8px;">🎓 Scholarship Opportunities</h4>
          <p style="font-size:14px;color:rgba(255,255,255,.8);line-height:1.7;">Merit-based scholarships are available for outstanding students. Discounts are also provided for EIC alumni siblings, district toppers, and students with demonstrated financial need. Contact our office for details.</p>
        </div>
      </div>

      <!-- RIGHT: Inquiry Form -->
      <div>
        <div style="background:#fff;border-radius:16px;padding:36px;box-shadow:0 8px 32px rgba(0,0,0,.08);">
          <h3 style="font-family:'Playfair Display',serif;font-size:24px;color:var(--primary);margin-bottom:6px;">Send an Inquiry</h3>
          <p style="color:var(--text-light);font-size:14px;margin-bottom:24px;">Fill in your details and a counselor will contact you within 24 hours.</p>

          <form method="post" action="<?php echo page_url('admissions'); ?>" style="display:flex;flex-direction:column;gap:14px;" novalidate>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

              <!-- Full Name -->
              <div>
                <label class="form-label" for="adm_full_name">
                  Full Name <span style="color:red;" aria-hidden="true">*</span>
                </label>
                <input
                  class="form-input"
                  type="text"
                  id="adm_full_name"
                  name="full_name"
                  placeholder="Your full name"
                  autocomplete="name"
                  maxlength="120"
                  required
                  value="<?php echo e($_POST['full_name'] ?? ''); ?>"
                >
              </div>

              <!-- Phone -->
              <div>
                <label class="form-label" for="adm_phone">
                  Phone Number <span style="color:red;" aria-hidden="true">*</span>
                </label>
                <input
                  class="form-input"
                  type="tel"
                  id="adm_phone"
                  name="phone"
                  placeholder="98XXXXXXXX"
                  autocomplete="tel"
                  maxlength="20"
                  required
                  value="<?php echo e($_POST['phone'] ?? ''); ?>"
                >
              </div>

            </div>

            <!-- Email -->
            <div>
              <label class="form-label" for="adm_email">Email Address</label>
              <input
                class="form-input"
                type="email"
                id="adm_email"
                name="email"
                placeholder="your@email.com"
                autocomplete="email"
                maxlength="191"
                value="<?php echo e($_POST['email'] ?? ''); ?>"
              >
            </div>

            <!-- Program -->
            <div>
              <label class="form-label" for="adm_program">
                Program of Interest <span style="color:red;" aria-hidden="true">*</span>
              </label>
              <select
                class="form-input"
                id="adm_program"
                name="program"
                autocomplete="off"
                required
              >
                <option value="" disabled <?php echo empty($_POST['program']) ? 'selected' : ''; ?>>Select a program</option>
                <?php foreach ($prog_options as $opt): ?>
                <option value="<?php echo e($opt); ?>" <?php echo (($_POST['program'] ?? '') === $opt) ? 'selected' : ''; ?>>
                  <?php echo e($opt); ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Message -->
            <div>
              <label class="form-label" for="adm_message">Message / Query</label>
              <textarea
                class="form-input"
                id="adm_message"
                name="message"
                rows="4"
                placeholder="Any questions or specific requirements..."
                autocomplete="off"
                maxlength="4000"
                style="resize:none;"
              ><?php echo e($_POST['message'] ?? ''); ?></textarea>
            </div>

            <button
              type="submit"
              name="submit_inquiry"
              style="background:var(--accent);color:var(--dark);border:none;padding:14px;border-radius:8px;font-weight:700;font-size:15px;cursor:pointer;font-family:'DM Sans',sans-serif;transition:background .2s;"
              onmouseover="this.style.background='var(--accent-dark)'"
              onmouseout="this.style.background='var(--accent)'"
            >
              Submit Inquiry →
            </button>

          </form>
        </div>

        <!-- Contact Quick Info -->
        <div style="margin-top:20px;display:flex;flex-direction:column;gap:10px;">
          <div style="display:flex;gap:12px;align-items:center;font-size:14px;color:var(--text);">
            <span style="font-size:20px;" aria-hidden="true">📞</span>
            <span><strong>Call us:</strong> 01-4362010 / 01-4365350</span>
          </div>
          <div style="display:flex;gap:12px;align-items:center;font-size:14px;color:var(--text);">
            <span style="font-size:20px;" aria-hidden="true">📍</span>
            <span><strong>Visit us:</strong> Solteemode, Kalimati, Kathmandu</span>
          </div>
          <div style="display:flex;gap:12px;align-items:center;font-size:14px;color:var(--text);">
            <span style="font-size:20px;" aria-hidden="true">🕐</span>
            <span><strong>Office hours:</strong> Sun–Fri, 6:00 AM – 5:00 PM</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- SweetAlert2 flash notification -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if ($swal_type !== '' && $swal_text !== ''): ?>
<script>
Swal.fire({
  icon:               <?php echo json_encode($swal_type); ?>,
  title:              <?php echo json_encode($swal_type === 'success' ? 'Inquiry Sent!' : 'Oops…'); ?>,
  text:               <?php echo json_encode($swal_text); ?>,
  confirmButtonColor: '#1a3a6e'
});
</script>
<?php endif; ?>

<!-- PROGRAMS AT A GLANCE -->
<section style="padding:60px 0;background:var(--white);">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Programs</span>
      <h2 class="section-title">Programs Offered at EIC</h2>
    </div>
    <div class="program-grid">
      <?php
      $glance = [
          ['icon' => '🔬', 'title' => '+2 Science',    'duration' => '2 Yrs', 'affil' => 'NEB', 'id' => 'science'],
          ['icon' => '📊', 'title' => '+2 Management', 'duration' => '2 Yrs', 'affil' => 'NEB', 'id' => 'management'],
          ['icon' => '📖', 'title' => '+2 Humanities', 'duration' => '2 Yrs', 'affil' => 'NEB', 'id' => 'humanities'],
          ['icon' => '📈', 'title' => 'BBS',           'duration' => '4 Yrs', 'affil' => 'TU',  'id' => 'bbs'],
          ['icon' => '🖥️','title' => 'BCA',           'duration' => '4 Yrs', 'affil' => 'TU',  'id' => 'bca'],
          ['icon' => '🎓', 'title' => 'BSW',           'duration' => '4 Yrs', 'affil' => 'TU',  'id' => 'bsw'],
      ];
      foreach ($glance as $g): ?>
      <a href="<?php echo page_url('programs'); ?>#<?php echo e($g['id']); ?>" class="program-card" style="text-decoration:none;">
        <div class="card-head">
          <div class="icon"><?php echo $g['icon']; ?></div>
          <h3><?php echo e($g['title']); ?></h3>
          <p><?php echo e($g['affil']); ?> affiliated · <?php echo e($g['duration']); ?></p>
        </div>
        <div class="card-body">
          <p style="font-size:13.5px;color:var(--text-light);">Click to view full details, subjects, and career pathways.</p>
          <span class="card-link">View Program Details →</span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>