<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
admin_require_login();

$page_title = 'Activity Logs';
$active_page = 'logs';
$error = '';
$rows = [];

try {
    $pdo = get_pdo();
    $rows = $pdo->query(
        'SELECT id, admin_email, action, entity_type, entity_id, details, created_at
         FROM admin_activity_logs
         ORDER BY id DESC
         LIMIT 300'
    )->fetchAll();
} catch (Throwable $e) {
    $error = 'Could not load activity logs. Please run SQL setup.';
}

require_once __DIR__ . '/partials/header.php';
?>
<section class="admin-section">
    <h1>Admin Activity Logs</h1>
    <p class="muted">Tracks add/delete changes performed in the admin panel.</p>

    <?php if ($error !== ''): ?><div class="alert error"><?php echo admin_h($error); ?></div><?php endif; ?>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Admin</th>
                    <th>Action</th>
                    <th>Entity</th>
                    <th>Entity ID</th>
                    <th>Details</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$rows): ?>
                    <tr><td colspan="7">No activity logs found.</td></tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?php echo (int)$row['id']; ?></td>
                            <td><?php echo admin_h((string)$row['admin_email']); ?></td>
                            <td><?php echo admin_h((string)$row['action']); ?></td>
                            <td><?php echo admin_h((string)$row['entity_type']); ?></td>
                            <td><?php echo admin_h((string)($row['entity_id'] ?? '-')); ?></td>
                            <td><?php echo admin_h((string)($row['details'] ?? '')); ?></td>
                            <td><?php echo admin_h((string)$row['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/partials/footer.php'; ?>
