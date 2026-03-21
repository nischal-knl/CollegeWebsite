<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
admin_require_login();

$page_title = 'Manage Events';
$active_page = 'events';
$message = '';
$error = '';
$editEvent = null;

if (isset($_GET['edit_id'])) {
    $editId = (int)$_GET['edit_id'];
    if ($editId > 0) {
        try {
            $pdo = get_pdo();
            $stmt = $pdo->prepare('SELECT id, title, description, event_date, event_time, venue FROM events WHERE id = :id LIMIT 1');
            $stmt->execute(['id' => $editId]);
            $editEvent = $stmt->fetch() ?: null;
        } catch (Throwable $e) {
            $error = 'Could not load event for editing.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_event'])) {
    if (!admin_verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid security token. Please refresh and try again.';
    } else {
        $title = trim(strip_tags((string)($_POST['title'] ?? '')));
        $description = trim(strip_tags((string)($_POST['description'] ?? '')));
        $eventDate = trim((string)($_POST['event_date'] ?? ''));
        $eventTime = trim(strip_tags((string)($_POST['event_time'] ?? '')));
        $venue = trim(strip_tags((string)($_POST['venue'] ?? '')));

        if ($title === '' || $description === '' || $eventDate === '' || $eventTime === '' || $venue === '') {
            $error = 'Title, description, date, time, and venue are required.';
        } elseif (strlen($title) > 180 || strlen($eventTime) > 40 || strlen($venue) > 140) {
            $error = 'One or more fields are too long.';
        } else {
            try {
                $pdo = get_pdo();
                $stmt = $pdo->prepare(
                    'INSERT INTO events (title, description, event_date, event_time, venue, is_published)
                     VALUES (:title, :description, :event_date, :event_time, :venue, 1)'
                );
                $stmt->execute([
                    'title' => $title,
                    'description' => $description,
                    'event_date' => $eventDate,
                    'event_time' => $eventTime,
                    'venue' => $venue,
                ]);
                $id = (int)$pdo->lastInsertId();
                admin_log_activity('create', 'event', $id, 'Created event: ' . $title);
                $message = 'Event added successfully.';
                $_POST = [];
            } catch (Throwable $e) {
                $error = 'Failed to add event.';
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_event'])) {
    if (!admin_verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid security token. Please refresh and try again.';
    } else {
        $eventId = (int)($_POST['event_id'] ?? 0);
        $title = trim(strip_tags((string)($_POST['title'] ?? '')));
        $description = trim(strip_tags((string)($_POST['description'] ?? '')));
        $eventDate = trim((string)($_POST['event_date'] ?? ''));
        $eventTime = trim(strip_tags((string)($_POST['event_time'] ?? '')));
        $venue = trim(strip_tags((string)($_POST['venue'] ?? '')));

        if ($eventId <= 0 || $title === '' || $description === '' || $eventDate === '' || $eventTime === '' || $venue === '') {
            $error = 'Title, description, date, time, and venue are required.';
        } elseif (strlen($title) > 180 || strlen($eventTime) > 40 || strlen($venue) > 140) {
            $error = 'One or more fields are too long.';
        } else {
            try {
                $pdo = get_pdo();
                $stmt = $pdo->prepare(
                    'UPDATE events
                     SET title = :title, description = :description, event_date = :event_date, event_time = :event_time, venue = :venue
                     WHERE id = :id'
                );
                $stmt->execute([
                    'title' => $title,
                    'description' => $description,
                    'event_date' => $eventDate,
                    'event_time' => $eventTime,
                    'venue' => $venue,
                    'id' => $eventId,
                ]);
                if ($stmt->rowCount() > 0) {
                    admin_log_activity('update', 'event', $eventId, 'Updated event: ' . $title);
                }
                $message = 'Event updated successfully.';
                $editEvent = null;
                $_POST = [];
            } catch (Throwable $e) {
                $error = 'Failed to update event.';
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
                $select = $pdo->prepare('SELECT title FROM events WHERE id = :id');
                $select->execute(['id' => $deleteId]);
                $row = $select->fetch();

                $stmt = $pdo->prepare('DELETE FROM events WHERE id = :id');
                $stmt->execute(['id' => $deleteId]);
                if ($stmt->rowCount() > 0) {
                    admin_log_activity('delete', 'event', $deleteId, 'Deleted event: ' . (string)($row['title'] ?? ''));
                    $message = 'Event deleted successfully.';
                }
            } catch (Throwable $e) {
                $error = 'Failed to delete event.';
            }
        }
    }
}

$rows = [];
try {
    $pdo = get_pdo();
    $rows = $pdo->query('SELECT id, title, description, event_date, event_time, venue, created_at FROM events ORDER BY event_date ASC, id DESC')->fetchAll();
} catch (Throwable $e) {
    $error = $error !== '' ? $error : 'Could not load events. Please run SQL setup.';
}

require_once __DIR__ . '/partials/header.php';
?>
<section class="admin-section">
    <h1>Manage Upcoming Events</h1>
    <p class="muted">Add, edit, and delete events shown on the public notice page.</p>

    <?php if ($message !== ''): ?><div class="alert ok"><?php echo admin_h($message); ?></div><?php endif; ?>
    <?php if ($error !== ''): ?><div class="alert error"><?php echo admin_h($error); ?></div><?php endif; ?>

    <div class="panel form-panel">
        <h2><?php echo $editEvent ? 'Edit Event' : 'Add Event'; ?></h2>
        <form method="post" class="admin-form">
            <input type="hidden" name="csrf_token" value="<?php echo admin_h(admin_csrf_token()); ?>">
            <?php if ($editEvent): ?>
                <input type="hidden" name="update_event" value="1">
                <input type="hidden" name="event_id" value="<?php echo (int)$editEvent['id']; ?>">
            <?php else: ?>
                <input type="hidden" name="create_event" value="1">
            <?php endif; ?>
            <label>Title *</label>
            <input type="text" name="title" maxlength="180" value="<?php echo admin_h((string)($_POST['title'] ?? ($editEvent['title'] ?? ''))); ?>" required>
            <label>Event Date *</label>
            <input type="date" name="event_date" value="<?php echo admin_h((string)($_POST['event_date'] ?? ($editEvent['event_date'] ?? date('Y-m-d')))); ?>" required>
            <label>Event Time *</label>
            <input type="text" name="event_time" maxlength="40" value="<?php echo admin_h((string)($_POST['event_time'] ?? ($editEvent['event_time'] ?? ''))); ?>" placeholder="10:00 AM" required>
            <label>Venue *</label>
            <input type="text" name="venue" maxlength="140" value="<?php echo admin_h((string)($_POST['venue'] ?? ($editEvent['venue'] ?? ''))); ?>" required>
            <label>Description *</label>
            <textarea name="description" rows="4" required><?php echo admin_h((string)($_POST['description'] ?? ($editEvent['description'] ?? ''))); ?></textarea>
            <div class="action-row">
                <button type="submit"><?php echo $editEvent ? 'Update Event' : 'Add Event'; ?></button>
                <?php if ($editEvent): ?>
                    <a class="btn-secondary" href="events">Cancel Edit</a>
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
                    <th>Time</th>
                    <th>Venue</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$rows): ?>
                    <tr><td colspan="7">No events found.</td></tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?php echo (int)$row['id']; ?></td>
                            <td><?php echo admin_h((string)$row['event_date']); ?></td>
                            <td><?php echo admin_h((string)$row['event_time']); ?></td>
                            <td><?php echo admin_h((string)$row['venue']); ?></td>
                            <td><?php echo admin_h((string)$row['title']); ?></td>
                            <td><?php echo admin_h((string)$row['description']); ?></td>
                            <td>
                                <div class="action-row">
                                    <a class="btn-secondary" href="events?edit_id=<?php echo (int)$row['id']; ?>">Edit</a>
                                    <form method="post" onsubmit="return confirm('Delete this event?');">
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
