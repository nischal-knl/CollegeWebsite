<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
admin_require_login();

$page_title = 'Admission Enquiries';
$active_page = 'enquiries';
$message = '';
$error = '';
$q = trim((string)($_GET['q'] ?? ''));
$program = trim((string)($_GET['program'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!admin_verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid security token. Please refresh and try again.';
    } else {
        $deleteId = (int)$_POST['delete_id'];
        if ($deleteId > 0) {
            try {
                $pdo = get_pdo();
                $select = $pdo->prepare('SELECT full_name, program FROM admission_inquiries WHERE id = :id');
                $select->execute(['id' => $deleteId]);
                $row = $select->fetch();

                $stmt = $pdo->prepare('DELETE FROM admission_inquiries WHERE id = :id');
                $stmt->execute(['id' => $deleteId]);

                if ($stmt->rowCount() > 0) {
                    admin_log_activity(
                        'delete',
                        'admission_inquiry',
                        $deleteId,
                        $row ? ('Deleted inquiry for ' . (string)$row['full_name'] . ' (' . (string)$row['program'] . ')') : 'Deleted inquiry'
                    );
                    $message = 'Inquiry deleted successfully.';
                }
            } catch (Throwable $e) {
                $error = 'Failed to delete inquiry.';
            }
        }
    }
}

$rows = [];
try {
    $pdo = get_pdo();
    $allowedPrograms = ['+2 Science', '+2 Management', '+2 Humanities', 'BBS', 'BCA', 'BSW'];
    if ($program !== '' && !in_array($program, $allowedPrograms, true)) {
        $program = '';
    }

    $sql = 'SELECT id, full_name, phone, email, program, message, created_at
            FROM admission_inquiries
            WHERE 1=1';
    $params = [];

    if ($q !== '') {
        $sql .= ' AND (full_name LIKE :q OR phone LIKE :q OR email LIKE :q OR message LIKE :q)';
        $params['q'] = '%' . $q . '%';
    }
    if ($program !== '') {
        $sql .= ' AND program = :program';
        $params['program'] = $program;
    }
    $sql .= ' ORDER BY id DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();
} catch (Throwable $e) {
    $error = $error !== '' ? $error : 'Could not load enquiries. Please run the SQL setup.';
}

require_once __DIR__ . '/partials/header.php';
?>
<section class="admin-section">
    <h1>Admission Enquiries</h1>
    <p class="muted">Read and delete inquiry submissions from the admissions page.</p>

    <?php if ($message !== ''): ?><div class="alert ok"><?php echo admin_h($message); ?></div><?php endif; ?>
    <?php if ($error !== ''): ?><div class="alert error"><?php echo admin_h($error); ?></div><?php endif; ?>

    <form method="get" class="filter-bar">
        <input type="text" name="q" placeholder="Search name, phone, email, message..." value="<?php echo admin_h($q); ?>">
        <select name="program">
            <option value="">All programs</option>
            <?php foreach (['+2 Science', '+2 Management', '+2 Humanities', 'BBS', 'BCA', 'BSW'] as $opt): ?>
                <option value="<?php echo admin_h($opt); ?>" <?php echo $program === $opt ? 'selected' : ''; ?>>
                    <?php echo admin_h($opt); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filter</button>
        <a class="btn-secondary" href="enquiries">Reset</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Program</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$rows): ?>
                    <tr><td colspan="8">No enquiries found.</td></tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?php echo (int)$row['id']; ?></td>
                            <td><?php echo admin_h((string)$row['full_name']); ?></td>
                            <td><?php echo admin_h((string)$row['phone']); ?></td>
                            <td><?php echo admin_h((string)($row['email'] ?? '-')); ?></td>
                            <td><?php echo admin_h((string)$row['program']); ?></td>
                            <td><?php echo admin_h((string)($row['message'] ?? '')); ?></td>
                            <td><?php echo admin_h((string)$row['created_at']); ?></td>
                            <td>
                                <form method="post" onsubmit="return confirm('Delete this enquiry?');">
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
