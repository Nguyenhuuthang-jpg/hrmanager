<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — ' : '' ?>HR Manager</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="app-wrap">
        <header class="topbar">
            <div class="topbar-inner container">
                <a href="index.php?action=list" class="brand">
                    <span class="brand-logo">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </span>
                    <span class="brand-text">
                        <span class="brand-title">HR Manager</span>
                        <span class="brand-desc">Quản lý hồ sơ nhân viên</span>
                    </span>
                </a>

                <nav class="nav">
                    <a href="index.php?action=list" class="nav-link" data-page="list">Danh sách</a>
                    <a href="index.php?action=create" class="nav-link" data-page="create">Thêm nhân viên</a>
                </nav>
            </div>
        </header>

        <main class="page">
            <div class="container">
