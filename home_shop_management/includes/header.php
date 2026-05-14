<?php
require_once __DIR__ . '/config.php';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Home & Shop Management System - Manage your home expenses, loans, shop income, and employees in one place.">
    <title><?= $pageTitle ?? APP_NAME ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <!-- Stylesheet -->
    <link rel="stylesheet" href="<?= getAssetUrl('css/style.css') ?>">
</head>
<body>
<div class="app-layout">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon">🏠</div>
            <div class="logo-text"><span>Home</span> & Shop<br>Manager</div>
        </div>
        <nav class="sidebar-nav">
            <!-- Dashboard -->
            <div class="sidebar-section">
                <div class="sidebar-section-label">Overview</div>
            </div>
            <a href="<?= getPageUrl('index.php') ?>" class="nav-item <?= $currentPage === 'index.php' ? 'active' : '' ?>">
                <span class="nav-icon">📊</span> Dashboard
            </a>

            <!-- HOME SECTION -->
            <div class="sidebar-section">
                <div class="sidebar-section-label">🏠 Home</div>
            </div>
            <a href="<?= getPageUrl('pages/home_loans.php') ?>" class="nav-item <?= $currentPage === 'home_loans.php' ? 'active' : '' ?>">
                <span class="nav-icon">🏦</span> Home Loans
            </a>
            <a href="<?= getPageUrl('pages/home_bills.php') ?>" class="nav-item <?= $currentPage === 'home_bills.php' ? 'active' : '' ?>">
                <span class="nav-icon">⚡</span> Utility Bills
            </a>
            <a href="<?= getPageUrl('pages/home_expenses.php') ?>" class="nav-item <?= $currentPage === 'home_expenses.php' ? 'active' : '' ?>">
                <span class="nav-icon">💸</span> Other Expenses
            </a>

            <!-- SHOP SECTION -->
            <div class="sidebar-section">
                <div class="sidebar-section-label">🏪 Shop</div>
            </div>
            <a href="<?= getPageUrl('pages/employees.php') ?>" class="nav-item <?= $currentPage === 'employees.php' ? 'active' : '' ?>">
                <span class="nav-icon">👥</span> Employees
            </a>
            <a href="<?= getPageUrl('pages/attendance.php') ?>" class="nav-item <?= $currentPage === 'attendance.php' ? 'active' : '' ?>">
                <span class="nav-icon">📅</span> Attendance
            </a>
            <a href="<?= getPageUrl('pages/salary.php') ?>" class="nav-item <?= $currentPage === 'salary.php' ? 'active' : '' ?>">
                <span class="nav-icon">💰</span> Salary
            </a>
            <a href="<?= getPageUrl('pages/shop_loans.php') ?>" class="nav-item <?= $currentPage === 'shop_loans.php' ? 'active' : '' ?>">
                <span class="nav-icon">🏦</span> Shop Loan
            </a>
            <a href="<?= getPageUrl('pages/shop_bills.php') ?>" class="nav-item <?= $currentPage === 'shop_bills.php' ? 'active' : '' ?>">
                <span class="nav-icon">💡</span> Shop Bills
            </a>
            <a href="<?= getPageUrl('pages/income.php') ?>" class="nav-item <?= $currentPage === 'income.php' ? 'active' : '' ?>">
                <span class="nav-icon">📈</span> Income
            </a>
            <a href="<?= getPageUrl('pages/expenses.php') ?>" class="nav-item <?= $currentPage === 'expenses.php' ? 'active' : '' ?>">
                <span class="nav-icon">📉</span> Expenses
            </a>

            <!-- REPORTS -->
            <div class="sidebar-section">
                <div class="sidebar-section-label">📊 Reports</div>
            </div>
            <a href="<?= getPageUrl('pages/reports.php') ?>" class="nav-item <?= $currentPage === 'reports.php' ? 'active' : '' ?>">
                <span class="nav-icon">📋</span> Income/Outcome
            </a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- TOPBAR -->
        <header class="topbar">
            <div class="topbar-left">
                <div>
                    <div class="topbar-title"><?= $pageTitle ?? APP_NAME ?></div>
                    <div class="topbar-subtitle"><?= $pageSubtitle ?? 'Manage your finances efficiently' ?></div>
                </div>
            </div>
            <div class="topbar-right">
                <div class="date-badge">📅 <?= date('d M Y') ?></div>
            </div>
        </header>

        <!-- PAGE BODY -->
        <main class="page-content">
<?php
function getPageUrl($path) {
    return '/Bike_Repair_Management_System-main/home_shop_management/' . ltrim($path, '/');
}
function getAssetUrl($path) {
    return '/Bike_Repair_Management_System-main/home_shop_management/assets/' . ltrim($path, '/');
}
?>
