<?php
/**
 * Student Expense Tracker
 * File: includes/config.php
 * Description: Database connection using PDO with error handling
 */

// ── Database credentials ───────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'student_expense_tracker');
define('DB_USER', 'root');        // Change to your MySQL username
define('DB_PASS', '');            // Change to your MySQL password
define('DB_CHARSET', 'utf8mb4');

// ── Application settings ───────────────────────────────────────
define('APP_NAME', 'EduWallet');
define('APP_VERSION', '1.0');
define('CURRENCY', '₱');

// ── Transaction categories ─────────────────────────────────────
define('EXPENSE_CATEGORIES', [
    'Food', 'Transport', 'School', 'Personal',
    'Utilities', 'Entertainment', 'Healthcare', 'Clothing', 'Other'
]);
define('INCOME_CATEGORIES', [
    'Allowance', 'Part-time', 'Scholarship', 'Gift', 'Freelance', 'Other'
]);

/**
 * Returns a PDO database connection (singleton).
 */
function get_db(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        DB_HOST, DB_NAME, DB_CHARSET
    );
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        // Show a friendly error instead of exposing credentials
        die(render_db_error($e->getMessage()));
    }
    return $pdo;
}

/**
 * Sanitize a string value for safe display.
 */
function sanitize(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

/**
 * Format a number as Philippine Peso currency.
 */
function format_currency(float $amount): string {
    return CURRENCY . number_format($amount, 2);
}

/**
 * Return a Bootstrap badge class based on transaction type.
 */
function type_badge(string $type): string {
    return $type === 'income' ? 'success' : 'danger';
}

/**
 * Render a friendly DB error page (only shown when connection fails).
 */
function render_db_error(string $msg): string {
    return '<!DOCTYPE html><html><head><meta charset="utf-8">
    <title>Connection Error</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    </head><body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh">
    <div class="card shadow p-4 text-center" style="max-width:500px">
      <i class="text-danger fs-1">⚠️</i>
      <h4 class="mt-3">Database Connection Failed</h4>
      <p class="text-muted">Please check your database settings in <code>includes/config.php</code>
      and ensure XAMPP MySQL is running.</p>
      <code class="d-block bg-light p-2 rounded small text-start">' . htmlspecialchars($msg) . '</code>
    </div></body></html>';
}

// ── Start session ──────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Flash message helpers (set once, read once).
 */
function flash_set(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function flash_get(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}