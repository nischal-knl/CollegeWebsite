<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
admin_require_login();

$page_title = 'Manage Notices';
$active_page = 'notices';
$message = '';
$error = '';
$editNotice = null;

if (isset($_GET['edit_id'])) {
    $editId = (int)$_GET['edit_id'];
    if ($editId > 0) {
        try {
            $pdo = get_pdo();
            $stmt = $pdo->prepare('SELECT id, title, description, tag, notice_date FROM notices WHERE id = :id LIMIT 1');
            $stmt->execute(['id' => $editId]);
            $editNotice = $stmt->fetch() ?: null;
        } catch (Throwable $e) {
            $error = 'Could not load notice for editing.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_notice'])) {
    if (!admin_verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid security token. Please refresh and try again.';
    } else {
        $title = trim(strip_tags((string)($_POST['title'] ?? '')));
        $description = trim(strip_tags((string)($_POST['description'] ?? '')));
        $tag = trim(strip_tags((string)($_POST['tag'] ?? 'General')));
        $noticeDate = trim((string)($_POST['notice_date'] ?? ''));

        if ($title === '' || $description === '' || $noticeDate === '') {
            $error = 'Title, description, and date are required.';
        } elseif (strlen($title) > 180 || strlen($tag) > 60) {
            $error = 'Title or tag is too long.';
        } else {
            try {
                $pdo = get_pdo();
                $stmt = $pdo->prepare(
                    'INSERT INTO notices (title, description, tag, notice_date, is_published)
                     VALUES (:title, :description, :tag, :notice_date, 1)'
                );
                $stmt->execute([
                    'title' => $title,
                    'description' => $description,
                    'tag' => $tag !== '' ? $tag : 'General',
                    'notice_date' => $noticeDate,
                ]);
                $id = (int)$pdo->lastInsertId();
                admin_log_activity('create', 'notice', $id, 'Created notice: ' . $title);
                $message = 'Notice added successfully.';
                $_POST = [];
            } catch (Throwable $e) {
                $error = 'Failed to add notice.';
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_notice'])) {
    if (!admin_verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid security token. Please refresh and try again.';
    } else {
        $noticeId = (int)($_POST['notice_id'] ?? 0);
        $title = trim(strip_tags((string)($_POST['title'] ?? '')));
        $description = trim(strip_tags((string)($_POST['description'] ?? '')));
        $tag = trim(strip_tags((string)($_POST['tag'] ?? 'General')));
        $noticeDate = trim((string)($_POST['notice_date'] ?? ''));

        if ($noticeId <= 0 || $title === '' || $description === '' || $noticeDate === '') {
            $error = 'Title, description, and date are required.';
        } elseif (strlen($title) > 180 || strlen($tag) > 60) {
            $error = 'Title or tag is too long.';
        } else {
            try {
                $pdo = get_pdo();
                $stmt = $pdo->prepare(
                    'UPDATE notices
                     SET title = :title, description = :description, tag = :tag, notice_date = :notice_date
                     WHERE id = :id'
                );
                $stmt->execute([
                    'title' => $title,
                    'description' => $description,
                    'tag' => $tag !== '' ? $tag : 'General',
                    'notice_date' => $noticeDate,
                    'id' => $noticeId,
                ]);
                if ($stmt->rowCount() > 0) {
                    admin_log_activity('update', 'notice', $noticeId, 'Updated notice: ' . $title);
                }
                $message = 'Notice updated successfully.';
                $editNotice = null;
                $_POST = [];
            } catch (Throwable $e) {
                $error = 'Failed to update notice.';
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!admin_verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid security token. Please refresh and try again.';
    } else {
        $deleteId = (int)$_POST['delete_id'];
        if ($deleteId > 0) {
            try {
                $pdo = get_pdo();
                $select = $pdo->prepare('SELECT title FROM notices WHERE id = :id');
                $select->execute(['id' => $deleteId]);
                $row = $select->fetch();

                $stmt = $pdo->prepare('DELETE FROM notices WHERE id = :id');
                $stmt->execute(['id' => $deleteId]);
                if ($stmt->rowCount() > 0) {
                    admin_log_activity('delete', 'notice', $deleteId, 'Deleted notice: ' . (string)($row['title'] ?? ''));
                    $message = 'Notice deleted successfully.';
                }
            } catch (Throwable $e) {
                $error = 'Failed to delete notice.';
            }
        }
    }
}

$rows = [];
try {
    $pdo = get_pdo();
    $rows = $pdo->query('SELECT id, title, description, tag, notice_date, created_at FROM notices ORDER BY notice_date DESC, id DESC')->fetchAll();
} catch (Throwable $e) {
    $error = $error !== '' ? $error : 'Could not load notices. Please run SQL setup.';
}

require_once __DIR__ . '/partials/header.php';
?>
<section class="admin-section">
    <h1>Manage Notices</h1>
    <p class="muted">Add, edit, and delete notices for the public notice board.</p>

    <?php if ($message !== ''): ?><div class="alert ok"><?php echo admin_h($message); ?></div><?php endif; ?>
    <?php if ($error !== ''): ?><div class="alert error"><?php echo admin_h($error); ?></div><?php endif; ?>

    <div class="panel form-panel">
        <h2><?php echo $editNotice ? 'Edit Notice' : 'Add Notice'; ?></h2>
        <form method="post" class="admin-form">
            <input type="hidden" name="csrf_token" value="<?php echo admin_h(admin_csrf_token()); ?>">
            <?php if ($editNotice): ?>
                <input type="hidden" name="update_notice" value="1">
                <input type="hidden" name="notice_id" value="<?php echo (int)$editNotice['id']; ?>">
            <?php else: ?>
                <input type="hidden" name="create_notice" value="1">
            <?php endif; ?>
            <label>Title *</label>
            <input type="text" name="title" maxlength="180" value="<?php echo admin_h((string)($_POST['title'] ?? ($editNotice['title'] ?? ''))); ?>" required>
            <label>Tag</label>
            <input type="text" name="tag" maxlength="60" value="<?php echo admin_h((string)($_POST['tag'] ?? ($editNotice['tag'] ?? ''))); ?>" placeholder="Admission / Exam / Event">
            <label>Notice Date *</label>
            <input type="date" name="notice_date" value="<?php echo admin_h((string)($_POST['notice_date'] ?? ($editNotice['notice_date'] ?? date('Y-m-d')))); ?>" required>
            <label>Description *</label>
            <textarea name="description" rows="4" required><?php echo admin_h((string)($_POST['description'] ?? ($editNotice['description'] ?? ''))); ?></textarea>
            <div class="action-row">
                <button type="submit"><?php echo $editNotice ? 'Update Notice' : 'Add Notice'; ?></button>
                <?php if ($editNotice): ?>
                    <a class="btn-secondary" href="notices">Cancel Edit</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Tag</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$rows): ?>
                    <tr><td colspan="6">No notices found.</td></tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?php echo (int)$row['id']; ?></td>
                            <td><?php echo admin_h((string)$row['notice_date']); ?></td>
                            <td><?php echo admin_h((string)$row['tag']); ?></td>
                            <td><?php echo admin_h((string)$row['title']); ?></td>
                            <td><?php echo admin_h((string)$row['description']); ?></td>
                            <td>
                                <div class="action-row">
                                    <a class="btn-secondary" href="notices?edit_id=<?php echo (int)$row['id']; ?>">Edit</a>
                                    <form method="post" onsubmit="return confirm('Delete this notice?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo admin_h(admin_csrf_token()); ?>">
                                        <input type="hidden" name="delete_id" value="<?php echo (int)$row['id']; ?>">
                                        <button class="btn-danger" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/partials/footer.php'; ?>
