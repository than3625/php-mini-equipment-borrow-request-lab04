<?php $view = $view ?? 'home'; ?>
<!DOCTYPE html> 
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Mini Equipment Borrow Request</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <nav class="navbar">
        <strong>Lab 04 - Equipment Borrow Request</strong>
        <a href="/">Home</a>
        <a href="/borrow-requests">Borrow Requests</a>
        <a href="/borrow-requests/create">Create Request</a>
        <a href="/dashboard">Dashboard</a>
        <a href="/login">Login</a>
        <form method="POST" action="/logout" class="inline-form">
            <button type="submit" class="link-button">Logout</button>
        </form>
    </nav>
    <main class="container">
        <?php if ($error = flash_get('error')): ?>
            <div class="alert error"><?= h($error) ?></div>
        <?php endif; ?>
        <?php if ($success = flash_get('success')): ?>
            <div class="alert success"><?= h($success) ?></div>
        <?php endif; ?>

        <?php require view_path($view) ?>
    </main>
</body>
</html>
