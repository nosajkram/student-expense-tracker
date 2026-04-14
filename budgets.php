<?php
/**
 * Student Expense Tracker
 * File: includes/budgets.php
 * Description: CRUD functions for monthly budgets
 */

require_once __DIR__ . '/config.php';

// ══════════════════════════════════════════════════════════════
// CREATE
// ══════════════════════════════════════════════════════════════

/**
 * Create or update a budget entry (upsert).
 */
function budget_create(array $data): bool {
    $db  = get_db();
    $sql = "INSERT INTO budgets (month, year, category, amount)
            VALUES (:month, :year, :category, :amount)
            ON DUPLICATE KEY UPDATE amount = :amount2";
    $stmt = $db->prepare($sql);
    return $stmt->execute([
        ':month'    => (int)$data['month'],
        ':year'     => (int)$data['year'],
        ':category' => $data['category'],
        ':amount'   => $data['amount'],
        ':amount2'  => $data['amount'],
    ]);
}

// ══════════════════════════════════════════════════════════════
// READ
// ══════════════════════════════════════════════════════════════

/**
 * Fetch all budgets for a given month/year with actual spending.
 */
function budget_get_by_month(int $month, int $year): array {
    $db   = get_db();
    $stmt = $db->prepare("
        SELECT
            b.*,
            COALESCE(SUM(t.amount), 0) AS spent
        FROM budgets b
        LEFT JOIN transactions t
            ON t.category = b.category
           AND t.type     = 'expense'
           AND MONTH(t.date) = b.month
           AND YEAR(t.date)  = b.year
        WHERE b.month = :month AND b.year = :year
        GROUP BY b.id
        ORDER BY b.category
    ");
    $stmt->execute([':month' => $month, ':year' => $year]);
    return $stmt->fetchAll();
}

/**
 * Fetch a single budget record by ID.
 */
function budget_get_by_id(int $id): ?array {
    $db   = get_db();
    $stmt = $db->prepare("SELECT * FROM budgets WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Get total budget amount for a month/year.
 */
function budget_total(int $month, int $year): float {
    $db   = get_db();
    $stmt = $db->prepare("
        SELECT COALESCE(SUM(amount), 0) AS total
        FROM budgets WHERE month=:month AND year=:year
    ");
    $stmt->execute([':month' => $month, ':year' => $year]);
    return (float)$stmt->fetchColumn();
}

// ══════════════════════════════════════════════════════════════
// UPDATE
// ══════════════════════════════════════════════════════════════

function budget_update(int $id, float $amount): bool {
    $db   = get_db();
    $stmt = $db->prepare("UPDATE budgets SET amount=:amount WHERE id=:id");
    return $stmt->execute([':amount' => $amount, ':id' => $id]);
}

// ══════════════════════════════════════════════════════════════
// DELETE
// ══════════════════════════════════════════════════════════════

function budget_delete(int $id): bool {
    $db   = get_db();
    $stmt = $db->prepare("DELETE FROM budgets WHERE id = :id");
    return $stmt->execute([':id' => $id]);
}

// ══════════════════════════════════════════════════════════════
// VALIDATION
// ══════════════════════════════════════════════════════════════

function budget_validate(array $data): array {
    $errors = [];
    if (empty($data['month']) || $data['month'] < 1 || $data['month'] > 12) {
        $errors[] = 'Please select a valid month.';
    }
    if (empty($data['year']) || $data['year'] < 2000 || $data['year'] > 2100) {
        $errors[] = 'Please enter a valid year.';
    }
    if (empty($data['category'])) {
        $errors[] = 'Please select a category.';
    }
    if (empty($data['amount']) || !is_numeric($data['amount']) || (float)$data['amount'] <= 0) {
        $errors[] = 'Budget amount must be a positive number.';
    }
    return $errors;
}