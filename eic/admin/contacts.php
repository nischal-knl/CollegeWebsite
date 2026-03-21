<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
admin_require_login();

$page_title = 'Contact Messages';
$active_page = 'contacts';
$message = '';
$error = '';
$q = trim((string)($_GET['q'] ?? ''));
$subject = trim((string)($_GET['subject'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!admin_verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid security token. Please refresh and try again.';
    } else {
        $deleteId = (int)$_POST['delete_id'];
        if ($deleteId > 0) {
            try {
                $pdo = get_pdo();
                $select = $pdo->prepare('SELECT full_name, subject FROM contact_messages WHERE id = :id');
                $select->execute(['id' => $deleteId]);
                $row = $select->fetch();

                $stmt = $pdo->prepare('DELETE FROM contact_messages WHERE id = :id');
                $stmt->execute(['id' => $deleteId]);
                if ($stmt->rowCount() > 0) {
                    admin_log_activity(
                        'delete',
                        'contact_message',
                        $deleteId,
                        $row ? ('Deleted message by ' . (string)$row['full_name'] . ' (' . (string)($row['subject'] ?? 'No subject') . ')') : 'Deleted contact message'
                    );
                    $message = 'Contact message deleted successfully.';
                }
            } catch (Throwable $e) {
                $error = 'Failed to delete contact message.';
            }
        }
    }
}

$rows = [];
try {
    $pdo = get_pdo();
    $allowedSubjects = ['General Inquiry', 'Admission Inquiry', 'Program Information', 'Fee & Scholarship', 'Feedback / Suggestion', 'Other'];
    if ($subject !== '' && !in_array($subject, $allowedSubjects, true)) {
        $subject = '';
    }

    $sql = 'SELECT id, full_name, phone, email, subject, message, created_at
            FROM contact_messages
            WHERE 1=1';
    $params = [];

    if ($q !== '') {
        $sql .= ' AND (full_name LIKE :q OR phone LIKE :q OR email LIKE :q OR message LIKE :q)';
        $params['q'] = '%' . $q . '%';
    }
    if ($subject !== '') {
        $sql .= ' AND subject = :subject';
        $params['subject'] = $subject;
    }
    $sql .= ' ORDER BY id DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();
} catch (Throwable $e) {
    $error = $error !== '' ? $error : 'Could not load contact messages. Please run the SQL setup.';
}

require_once __DIR__ . '/partials/header.php';
?>
<section class="admin-section">
    <h1>Contact Messages</h1>
    <p class="muted">Read and delete messages submitted from the contact page.</p>

    <?php if ($message !== ''): ?><div class="alert ok"><?php echo admin_h($message); ?></div><?php endif; ?>
    <?php if ($error !== ''): ?><div class="alert error"><?php echo admin_h($error); ?></div><?php endif; ?>

    <form method="get" class="filter-bar">
        <input type="text" name="q" placeholder="Search name, phone, email, message..." value="<?php echo admin_h($q); ?>">
        <select name="subject">
            <option value="">All subjects</option>
            <?php foreach (['General Inquiry', 'Admission Inquiry', 'Program Information', 'Fee & Scholarship', 'Feedback / Suggestion', 'Other'] as $opt): ?>
                <option value="<?php echo admin_h($opt); ?>" <?php echo $subject === $opt ? 'selected' : ''; ?>>
                    <?php echo admin_h($opt); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filter</button>
        <a class="btn-secondary" href="contacts">Reset</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$rows): ?>
                    <tr><td colspan="8">No contact messages found.</td></tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?php echo (int)$row['id']; ?></td>
                            <td><?php echo admin_h((string)$row['full_name']); ?></td>
                            <td><?php echo admin_h((string)$row['phone']); ?></td>
                            <td><?php echo admin_h((string)($row['email'] ?? '-')); ?></td>
                            <td><?php echo admin_h((string)($row['subject'] ?? '-')); ?></td>
                            <td><?php echo admin_h((string)$row['message']); ?></td>
                            <td><?php echo admin_h((string)$row['created_at']); ?></td>
                            <td>
                                <form method="post" onsubmit="return confirm('Delete this message?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo admin_h(admin_csrf_token()); ?>">
                                    <input type="hidden" name="delete_id" value="<?php echo (int)$row['id']; ?>">
                                    <button class="btn-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/partials/footer.php'; ?>
