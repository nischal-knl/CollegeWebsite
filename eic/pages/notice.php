<?php
/**
 * EIC College — Notice Board & Events Page
 */
$page_title = 'Notice Board & Events';
require_once BASE_PATH . '/includes/db.php';

$notices = [];
$events = [];
$color_palette = ['#2554a0', '#c0392b', '#27ae60', '#8e44ad', '#e67e22', '#154360'];

try {
    $pdo = eic_get_pdo();
    $noticeRows = $pdo->query(
        'SELECT id, title, description, tag, notice_date
         FROM notices
         WHERE is_published = 1
         ORDER BY notice_date DESC, id DESC
         LIMIT 30'
    )->fetchAll();

    foreach ($noticeRows as $index => $row) {
        $ts = strtotime((string)$row['notice_date']);
        $notices[] = [
            'day' => date('d', $ts ?: time()),
            'month' => date('M', $ts ?: time()),
            'year' => date('Y', $ts ?: time()),
            'title' => (string)$row['title'],
            'desc' => (string)$row['description'],
            'tag' => (string)$row['tag'],
            'color' => $color_palette[$index % count($color_palette)],
        ];
    }

    $eventRows = $pdo->query(
        'SELECT id, title, description, event_date, event_time, venue
         FROM events
         WHERE is_published = 1
         ORDER BY event_date ASC, id DESC
         LIMIT 30'
    )->fetchAll();

    foreach ($eventRows as $row) {
        $ts = strtotime((string)$row['event_date']);
        $events[] = [
            'day' => date('d', $ts ?: time()),
            'month' => date('M', $ts ?: time()),
            'year' => date('Y', $ts ?: time()),
            'title' => (string)$row['title'],
            'desc' => (string)$row['description'],
            'time' => (string)$row['event_time'],
            'venue' => (string)$row['venue'],
        ];
    }
} catch (Throwable $e) {
    // Keep page working even if tables are not ready.
}

require_once BASE_PATH . '/includes/header.php';
?>

<!-- PAGE HERO -->
<div class="page-hero">
  <div class="container">
    <span class="section-tag">Stay Updated</span>
    <h1>Notice Board &amp; Events</h1>
    <p>Important announcements, examination schedules, and upcoming events at EIC.</p>
    
  </div>
</div>

<section style="padding:72px 0;background:var(--bg-light);">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:36px;">

      <!-- NOTICES -->
      <div id="notices">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
          <div>
            <span class="section-tag">Announcements</span>
            <h2 class="section-title" style="margin-top:8px;font-size:26px;">Latest Notices</h2>
          </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:16px;">
          <?php if (!$notices): ?>
          <div style="background:#fff;border-radius:12px;padding:18px;color:var(--text-light);">No notices published yet.</div>
          <?php endif; ?>
          <?php foreach ($notices as $n): ?>
          <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 2px 12px rgba(0,0,0,.06);display:flex;gap:16px;align-items:flex-start;border-left:4px solid <?php echo $n['color']; ?>;">
            <div style="text-align:center;flex-shrink:0;background:var(--bg-section);border-radius:8px;padding:8px 12px;min-width:52px;">
              <div style="font-size:22px;font-weight:700;color:var(--primary);line-height:1;"><?php echo e($n['day']); ?></div>
              <div style="font-size:10px;text-transform:uppercase;color:var(--text-light);"><?php echo e($n['month']); ?></div>
              <div style="font-size:10px;color:var(--text-light);"><?php echo e($n['year']); ?></div>
            </div>
            <div style="flex:1;">
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                <span style="background:<?php echo $n['color']; ?>;color:#fff;font-size:10px;font-weight:700;padding:2px 8px;border-radius:3px;letter-spacing:.5px;text-transform:uppercase;"><?php echo e($n['tag']); ?></span>
              </div>
              <h4 style="font-size:15px;color:var(--text);margin-bottom:6px;"><?php echo e($n['title']); ?></h4>
              <p style="font-size:13px;color:var(--text-light);line-height:1.6;"><?php echo e($n['desc']); ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- EVENTS -->
      <div id="events">
        <div style="margin-bottom:24px;">
          <span class="section-tag">Calendar</span>
          <h2 class="section-title" style="margin-top:8px;font-size:26px;">Upcoming Events</h2>
        </div>
        <div style="display:flex;flex-direction:column;gap:16px;">
          <?php if (!$events): ?>
          <div style="background:#fff;border-radius:12px;padding:18px;color:var(--text-light);">No upcoming events published yet.</div>
          <?php endif; ?>
          <?php foreach ($events as $ev): ?>
          <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 2px 12px rgba(0,0,0,.06);">
            <div style="display:flex;gap:16px;align-items:flex-start;">
              <div style="text-align:center;flex-shrink:0;background:var(--primary);border-radius:8px;padding:8px 12px;min-width:52px;">
                <div style="font-size:22px;font-weight:700;color:var(--accent);line-height:1;"><?php echo e($ev['day']); ?></div>
                <div style="font-size:10px;text-transform:uppercase;color:rgba(255,255,255,.75);"><?php echo e($ev['month']); ?></div>
              </div>
              <div style="flex:1;">
                <h4 style="font-size:15px;color:var(--text);margin-bottom:6px;"><?php echo e($ev['title']); ?></h4>
                <p style="font-size:13px;color:var(--text-light);line-height:1.6;margin-bottom:10px;"><?php echo e($ev['desc']); ?></p>
                <div style="display:flex;gap:16px;font-size:12px;color:var(--text-light);">
                  <span>🕐 <?php echo e($ev['time']); ?></span>
                  <span>📍 <?php echo e($ev['venue']); ?></span>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- SUBSCRIBE CTA -->
<div style="background:var(--primary);padding:48px 0;text-align:center;">
  <div class="container">
    <h2 style="font-family:'Playfair Display',serif;font-size:28px;color:#fff;margin-bottom:10px;">Stay Informed</h2>
    <p style="color:rgba(255,255,255,.75);font-size:15px;margin-bottom:24px;">For the latest notices and updates, follow us on Facebook or contact the college office.</p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
      <a href="https://www.facebook.com/profile.php?id=100063807781791" target="_blank" class="btn-primary" style="display:inline-block;">Follow on Facebook</a>
      <a href="<?php echo page_url('contact'); ?>" class="btn-outline" style="display:inline-block;">Contact Us</a>
    </div>
  </div>
</div>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
