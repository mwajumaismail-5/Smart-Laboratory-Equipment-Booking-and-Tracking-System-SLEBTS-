<?php $user = current_user(); $message = flash(); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SLEBTS</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script defer src="assets/js/app.js"></script>
</head>
<body>
<?php if ($user): ?>
<aside class="sidebar">
    <div class="brand"><span>SL</span><strong>SLEBTS</strong></div>
    <nav>
        <a href="index.php?page=dashboard">Dashboard</a>
        <a href="index.php?page=equipment">Equipment</a>
        <?php if ($user['role'] === 'student'): ?>
            <a href="index.php?page=bookings">My Bookings</a>
        <?php endif; ?>
        <?php if (in_array($user['role'], ['admin','technician'], true)): ?>
            <a href="index.php?page=requests">Requests</a>
            <a href="index.php?page=borrowings">Borrowings</a>
            <a href="index.php?page=maintenance">Maintenance</a>
        <?php endif; ?>
        <?php if ($user['role'] === 'admin'): ?>
            <a href="index.php?page=users">Users</a>
            <a href="index.php?page=students">Students</a>
            <a href="index.php?page=technicians">Technicians</a>
            <a href="index.php?page=categories">Categories</a>
            <a href="index.php?page=reports">Reports</a>
        <?php endif; ?>
    </nav>
</aside>
<main class="app-shell">
    <header class="topbar">
        <button class="menu-toggle" type="button" aria-label="Open menu">☰</button>
        <div>
            <p class="eyebrow">Smart Laboratory Equipment Booking and Tracking System</p>
            <h1><?= e(ucwords(str_replace('_', ' ', $page))) ?></h1>
        </div>
        <div class="account">
            <span><?= e($user['name']) ?></span>
            <small><?= e(strtoupper($user['role'])) ?></small>
            <a class="btn ghost" href="index.php?page=logout">Logout</a>
        </div>
    </header>
<?php else: ?>
<main class="auth-shell">
<?php endif; ?>
<?php if ($message): ?>
    <div class="alert <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
<?php endif; ?>
