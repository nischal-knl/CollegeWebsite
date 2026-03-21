<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo admin_h($page_title ?? 'Admin Panel'); ?> | EIC Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body>
    <header class="admin-topbar">
        <div class="admin-topbar-inner">
            <a class="admin-brand" href="./">
                <img src="../assets/images/logo.png" alt="Everest Innovative College Logo" onerror="this.style.display='none'">
            </a>
            <nav class="admin-menu">
                <a href="./" class="<?php echo ($active_page ?? '') === 'dashboard' ? 'active' : ''; ?>">Dashboard</a>
                <a href="enquiries" class="<?php echo ($active_page ?? '') === 'enquiries' ? 'active' : ''; ?>">Enquiries</a>
                <a href="contacts" class="<?php echo ($active_page ?? '') === 'contacts' ? 'active' : ''; ?>">Contact Messages</a>
                <a href="notices" class="<?php echo ($active_page ?? '') === 'notices' ? 'active' : ''; ?>">Notices</a>
                <a href="events" class="<?php echo ($active_page ?? '') === 'events' ? 'active' : ''; ?>">Events</a>
                <a href="logs" class="<?php echo ($active_page ?? '') === 'logs' ? 'active' : ''; ?>">Activity Logs</a>
            </nav>
            <div class="admin-user">
                <span><?php echo admin_h((string)($_SESSION['admin_email'] ?? '')); ?></span>
                <a href="logout" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>
    <main class="admin-main">
