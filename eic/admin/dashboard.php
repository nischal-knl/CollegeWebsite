<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
admin_require_login();
$page_title = 'Dashboard';
$active_page = 'dashboard';

$cards = [
    'Admission Enquiries' => 0,
    'Contact Messages' => 0,
    'Notices' => 0,
    'Upcoming Events' => 0,
];

try {
    $pdo = get_pdo();
    $cards['Admission Enquiries'] = (int)$pdo->query('SELECT COUNT(*) FROM admission_inquiries')->fetchColumn();
    $cards['Contact Messages'] = (int)$pdo->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn();
    $cards['Notices'] = (int)$pdo->query('SELECT COUNT(*) FROM notices')->fetchColumn();
    $cards['Upcoming Events'] = (int)$pdo->query('SELECT COUNT(*) FROM events')->fetchColumn();
} catch (Throwable $e) {
    // Keep dashboard loading even before SQL setup.
}

require_once __DIR__ . '/partials/header.php';
?>
<section class="admin-section">
    <h1>Admin Dashboard</h1>
    <p class="muted">Manage public inquiries, contact submissions, notices, and upcoming events.</p>

    <div class="stat-grid">
        <?php foreach ($cards as $label => $count): ?>
            <article class="stat-card">
                <h3><?php echo admin_h($label); ?></h3>
                <p><?php echo admin_h((string)$count); ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once __DIR__ . '/partials/footer.php'; ?>
