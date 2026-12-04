<?php
$pageTitle = $pageTitle ?? 'Clinic Appointment System';
$activePage = $activePage ?? 'dashboard';
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — CarePulse Clinic</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
            </div>
            <div>
                <div class="brand-name">CarePulse</div>
                <div class="brand-sub">Clinic Manager</div>
            </div>
        </div>

        <nav class="sidebar-nav" aria-label="Main Navigation">
            <a href="index.php" class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="doctors.php" class="nav-link <?= $activePage === 'doctors' ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M16 11h6"/></svg>
                <span>Doctors</span>
            </a>
            <a href="patients.php" class="nav-link <?= $activePage === 'patients' ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span>Patients</span>
            </a>
            <a href="appointments.php" class="nav-link <?= $activePage === 'appointments' ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                <span>Appointments</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="clinic-status">
                <span class="status-dot"></span>
                <span>System Online</span>
            </div>
        </div>
    </aside>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="menu-toggle" id="menuToggle" aria-label="Toggle Menu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
                </button>
                <h1 class="page-title"><?= e($pageTitle) ?></h1>
            </div>
            <div class="topbar-right">
                <span class="date-pill"><?= date('D, M j, Y') ?></span>
            </div>
        </header>

        <main class="main-content">
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>" role="alert" data-auto-dismiss="4500">
                    <span><?= e($flash['message']) ?></span>
                    <button type="button" class="alert-close" aria-label="Dismiss">&times;</button>
                </div>
            <?php endif; ?>
