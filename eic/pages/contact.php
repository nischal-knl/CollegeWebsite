<?php
/**
 * EIC College — Contact Page
 */
$page_title = 'Contact Us';
require_once BASE_PATH . '/includes/db.php';

// session already started by index.php
$swal_type = '';
$swal_text = '';

// Pick up flash alert from a previous POST-redirect
if (isset($_SESSION['contact_alert']) && is_array($_SESSION['contact_alert'])) {
    $swal_type = (string)($_SESSION['contact_alert']['type'] ?? '');
    $swal_text = (string)($_SESSION['contact_alert']['text'] ?? '');
    unset($_SESSION['contact_alert']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim(strip_tags((string)($_POST['full_name'] ?? '')));
    $phone   = preg_replace('/[^0-9+]/', '', (string)($_POST['phone'] ?? ''));
    $email   = trim((string)($_POST['email'] ?? ''));
    $subject = trim(strip_tags((string)($_POST['subject'] ?? '')));
    $message = trim(strip_tags((string)($_POST['message'] ?? '')));

    $errors = [];
    if ($name    === '')   $errors[] = 'Full name is required.';
    if ($phone   === '')   $errors[] = 'Phone number is required.';
    if ($message === '')   $errors[] = 'Please enter your message.';
    if (strlen($name)    > 120)  $errors[] = 'Full name is too long (max 120 characters).';
    if (strlen($phone)   > 20)   $errors[] = 'Phone number is invalid.';
    if (strlen($subject) > 120)  $errors[] = 'Subject is too long.';
    if (strlen($message) > 4000) $errors[] = 'Message is too long (max 4000 characters).';

    $allowed_subjects = ['General Inquiry', 'Admission Inquiry', 'Program Information', 'Fee & Scholarship', 'Feedback / Suggestion', 'Other', ''];
    if (!in_array($subject, $allowed_subjects, true)) {
        $errors[] = 'Invalid subject selected.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (empty($errors)) {
        try {
            $pdo = eic_get_pdo();
            eic_ensure_submission_tables($pdo);

            $stmt = $pdo->prepare(
                'INSERT INTO contact_messages (full_name, phone, email, subject, message)
                 VALUES (:full_name, :phone, :email, :subject, :message)'
            );
            $stmt->execute([
                ':full_name' => $name,
                ':phone'     => $phone,
                ':email'     => $email   !== '' ? $email   : null,
                ':subject'   => $subject !== '' ? $subject : null,
                ':message'   => $message,
            ]);

            $_SESSION['contact_alert'] = [
                'type' => 'success',
                'text' => 'Your message has been submitted. We will get back to you within one business day. Reference ID: #' . (int)$pdo->lastInsertId(),
            ];
            header('Location: ' . page_url('contact'));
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
    <span class="section-tag">Get in Touch</span>
    <h1>Contact Us</h1>
    <p>We're here to answer your questions. Reach out to us anytime during office hours.</p>
    
  </div>
</div>

<!-- CONTACT INFO CARDS -->
<section style="padding:60px 0;background:var(--bg-light);">
  <div class="container">

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;margin-bottom:56px;">
      <?php
      $contacts = [
          ['icon' => '📍', 'title' => 'Address',      'lines' => ['Solteemode, Kalimati,', 'Kathmandu, Nepal']],
          ['icon' => '📞', 'title' => 'Phone',        'lines' => ['01-4362010', '01-4365350']],
          ['icon' => '✉',  'title' => 'Email',        'lines' => ['everestic1@gmail.com']],
          ['icon' => '🕐', 'title' => 'Office Hours', 'lines' => ['Sun – Fri: 6:00 AM – 5:00 PM', 'Saturday: Closed']],
      ];
      foreach ($contacts as $c): ?>
      <div style="background:#fff;border-radius:14px;padding:24px;text-align:center;box-shadow:0 4px 16px rgba(0,0,0,.06);border-top:4px solid var(--accent);">
        <div style="font-size:32px;margin-bottom:10px;" aria-hidden="true"><?php echo $c['icon']; ?></div>
        <h4 style="color:var(--primary);font-size:15px;font-weight:700;margin-bottom:8px;"><?php echo e($c['title']); ?></h4>
        <?php foreach ($c['lines'] as $line): ?>
        <p style="font-size:14px;color:var(--text-light);line-height:1.6;"><?php echo e($line); ?></p>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- FORM + MAP -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start;">

      <!-- ══ CONTACT FORM ══ -->
      <div style="background:#fff;border-radius:16px;padding:36px;box-shadow:0 4px 24px rgba(0,0,0,.07);">
        <h3 style="font-family:'Playfair Display',serif;font-size:24px;color:var(--primary);margin-bottom:6px;">Send a Message</h3>
        <p style="color:var(--text-light);font-size:14px;margin-bottom:24px;">We typically respond within one business day.</p>

        <form method="post" action="<?php echo page_url('contact'); ?>" style="display:flex;flex-direction:column;gap:16px;" novalidate>

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

            <!-- Full Name -->
            <div>
              <label class="form-label" for="contact_full_name">
                Full Name <span style="color:red;" aria-hidden="true">*</span>
              </label>
              <input
                class="form-input"
                type="text"
                id="contact_full_name"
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
              <label class="form-label" for="contact_phone">
                Phone Number <span style="color:red;" aria-hidden="true">*</span>
              </label>
              <input
                class="form-input"
                type="tel"
                id="contact_phone"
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
            <label class="form-label" for="contact_email">
              Email Address
            </label>
            <input
              class="form-input"
              type="email"
              id="contact_email"
              name="email"
              placeholder="your@email.com"
              autocomplete="email"
              maxlength="191"
              value="<?php echo e($_POST['email'] ?? ''); ?>"
            >
          </div>

          <!-- Subject -->
          <div>
            <label class="form-label" for="contact_subject">Subject</label>
            <select
              class="form-input"
              id="contact_subject"
              name="subject"
              autocomplete="off"
            >
              <option value="" disabled <?php echo empty($_POST['subject']) ? 'selected' : ''; ?>>Select a subject</option>
              <?php
              $subjects = ['General Inquiry', 'Admission Inquiry', 'Program Information', 'Fee & Scholarship', 'Feedback / Suggestion', 'Other'];
              foreach ($subjects as $s): ?>
              <option value="<?php echo e($s); ?>" <?php echo (($_POST['subject'] ?? '') === $s) ? 'selected' : ''; ?>>
                <?php echo e($s); ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Message -->
          <div>
            <label class="form-label" for="contact_message">
              Message <span style="color:red;" aria-hidden="true">*</span>
            </label>
            <textarea
              class="form-input"
              id="contact_message"
              name="message"
              rows="5"
              placeholder="Write your message here..."
              autocomplete="off"
              maxlength="4000"
              required
              style="resize:none;"
            ><?php echo e($_POST['message'] ?? ''); ?></textarea>
          </div>

          <button
            type="submit"
            name="submit_contact"
            style="background:var(--accent);color:var(--dark);border:none;padding:14px;border-radius:8px;font-weight:700;font-size:15px;cursor:pointer;font-family:'DM Sans',sans-serif;transition:background .2s;"
            onmouseover="this.style.background='var(--accent-dark)'"
            onmouseout="this.style.background='var(--accent)'"
          >
            Send Message →
          </button>

        </form>
      </div>

      <!-- ══ MAP + DIRECTIONS ══ -->
      <div>
        <h3 style="font-family:'Playfair Display',serif;font-size:24px;color:var(--primary);margin-bottom:16px;">Find Us</h3>

        <div style="border-radius:14px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.1);margin-bottom:24px;">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.6368105992515!2d85.28944807526526!3d27.697617976188106!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb18674481e16f%3A0x613e54448b32af40!2sEverest%20Innovative%20College!5e0!3m2!1sen!2snp!4v1774086045469!5m2!1sen!2snp"
            width="100%" height="280" style="border:0;display:block;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="Everest Innovative College on Google Maps">
          </iframe>
        </div>

        <div style="background:#fff;border-radius:14px;padding:24px;box-shadow:0 4px 16px rgba(0,0,0,.06);">
          <h4 style="color:var(--primary);font-size:16px;font-weight:700;margin-bottom:16px;">How to Reach Us</h4>
          <?php
          $directions = [
              ['icon' => '🚌', 'mode' => 'Public Bus',     'desc' => 'Take any bus heading to Kalimati from Ratnapark or Koteshwor. Get off at Kalimati Chowk and walk 5 minutes west toward Solteemode.'],
              ['icon' => '🚕', 'mode' => 'Taxi / Cab',     'desc' => "Tell your driver \"Solteemode, Kalimati\" — it's a well-known locality. Approximately 15–20 minutes from Ratnapark in normal traffic."],
              ['icon' => '🏍️','mode' => 'Private Vehicle','desc' => 'From Kalimati Chowk, head west on the ring road for 300 m. EIC is on the left side, easily visible from the main road.'],
          ];
          foreach ($directions as $d): ?>
          <div style="display:flex;gap:12px;margin-bottom:14px;padding-bottom:14px;border-bottom:1px solid #f0f0f0;">
            <span style="font-size:22px;flex-shrink:0;" aria-hidden="true"><?php echo $d['icon']; ?></span>
            <div>
              <strong style="font-size:14px;color:var(--text);"><?php echo e($d['mode']); ?></strong>
              <p style="font-size:13px;color:var(--text-light);line-height:1.6;margin-top:3px;"><?php echo e($d['desc']); ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <div style="margin-top:20px;padding:20px;background:var(--primary);border-radius:12px;">
          <h4 style="margin-bottom:12px;font-size:15px;color:#fff;">Connect with Us</h4>
          <div style="display:flex;flex-direction:column;gap:8px;font-size:14px;">
            <a href="https://www.facebook.com/profile.php?id=100063807781791" target="_blank" rel="noopener" style="color:var(--accent);">📘 Facebook — EIC College Official</a>
            <a href="mailto:everestic1@gmail.com" style="color:var(--accent);">✉ everestic1@gmail.com</a>
            <a href="https://eiccollege.edu.np" target="_blank" rel="noopener" style="color:var(--accent);">🌐 www.eiccollege.edu.np</a>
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
  title:              <?php echo json_encode($swal_type === 'success' ? 'Message Sent!' : 'Oops…'); ?>,
  text:               <?php echo json_encode($swal_text); ?>,
  confirmButtonColor: '#1a3a6e'
});
</script>
<?php endif; ?>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>