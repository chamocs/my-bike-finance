<?php
/**
 * Database Migration Runner
 * Run this file once to create all tables
 * Access: http://localhost/Bike_Repair_Management_System-main/home_shop_management/migrate.php
 */

require_once 'includes/config.php';

// Create database first (without selecting it)
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";charset=utf8mb4",
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `" . DB_NAME . "`");
} catch (PDOException $e) {
    die("<h2 style='color:red'>Failed to connect: " . $e->getMessage() . "</h2>");
}

$migrations = glob(__DIR__ . '/migrations/*.sql');
sort($migrations);

$results = [];
$hasError = false;

foreach ($migrations as $file) {
    $name = basename($file);
    $sql = file_get_contents($file);
    
    // Split by semicolon but ignore empty statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    try {
        foreach ($statements as $stmt) {
            if (!empty($stmt)) {
                $pdo->exec($stmt);
            }
        }
        $results[] = ['file' => $name, 'status' => 'success', 'message' => 'Executed successfully'];
    } catch (PDOException $e) {
        $hasError = true;
        $results[] = ['file' => $name, 'status' => 'error', 'message' => $e->getMessage()];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Migration - Home & Shop Manager</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #0f172a; color: #e2e8f0; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .container { max-width: 700px; width: 90%; }
        h1 { font-size: 2rem; text-align: center; margin-bottom: 2rem; background: linear-gradient(135deg, #6366f1, #8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .card { background: #1e293b; border-radius: 12px; padding: 1.5rem; margin-bottom: 1rem; border-left: 4px solid #6366f1; }
        .card.success { border-left-color: #10b981; }
        .card.error { border-left-color: #ef4444; }
        .file-name { font-weight: 600; font-size: 1rem; }
        .status-badge { display: inline-block; padding: 2px 12px; border-radius: 20px; font-size: 0.8rem; margin-left: 10px; }
        .badge-success { background: #064e3b; color: #34d399; }
        .badge-error { background: #7f1d1d; color: #fca5a5; }
        .message { margin-top: 8px; font-size: 0.9rem; color: #94a3b8; }
        .btn { display: inline-block; padding: 12px 32px; background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; border-radius: 8px; text-decoration: none; font-weight: 600; margin-top: 2rem; transition: opacity 0.2s; }
        .btn:hover { opacity: 0.85; }
        .summary { text-align: center; margin-bottom: 1.5rem; padding: 1rem; background: #1e293b; border-radius: 12px; font-size: 1.1rem; }
        .summary span { color: #6366f1; font-weight: 700; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🗄️ Database Migration</h1>
        <div class="summary">
            Running <span><?= count($migrations) ?></span> migration files on database <span><?= DB_NAME ?></span>
        </div>
        <?php foreach ($results as $r): ?>
        <div class="card <?= $r['status'] ?>">
            <div class="file-name">
                <?= htmlspecialchars($r['file']) ?>
                <span class="status-badge badge-<?= $r['status'] ?>"><?= strtoupper($r['status']) ?></span>
            </div>
            <div class="message"><?= htmlspecialchars($r['message']) ?></div>
        </div>
        <?php endforeach; ?>
        <?php if (!$hasError): ?>
        <div style="text-align:center">
            <a href="index.php" class="btn">🚀 Go to Dashboard</a>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
