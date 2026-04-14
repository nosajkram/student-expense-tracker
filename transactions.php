<?php
/**
 * Student Expense Tracker
 * File: includes/transactions.php
 * Description: CRUD functions for income/expense transactions
 */

require_once __DIR__ . '/config.php';

// ══════════════════════════════════════════════════════════════
// CREATE
// ══════════════════════════════════════════════════════════════

/**
 * Insert a new transaction record.
 *
 * @param  array  $data  Keys: type, amount, category, description, date
 * @return bool   true on success
 */
function transaction_create(array $data): bool {
    $db  = get_db();
    $sql = "INSERT INTO transactions (type, amount, category, description, date)
            VALUES (:type, :amount, :category, :description, :date)";
    $stmt = $db->prepare($sql);
    return $stmt->execute([
        ':type'        => $data['type'],
        ':amount'      => $data['amount'],
        ':category'    => $data['category'],
        ':description' => $data['description'],
        ':date'        => $data['date'],
    ]);
}

// ══════════════════════════════════════════════════════════════
// READ
// ══════════════════════════════════════════════════════════════

/**
 * Fetch all transactions with optional filters and search.
 *
 * @param  array  $filters  Keys: type, category, search, date_from, date_to
 * @return array
 */
function transaction_get_all(array $filters = []): array {
    $db     = get_db();
    $sql    = "SELECT * FROM transactions WHERE 1=1";
    $params = [];

    if (!empty($filters['type'])) {
        $sql .= " AND type = :type";
        $params[':type'] = $filters['type'];
    }
    if (!empty($filters['category'])) {
        $sql .= " AND category = :category";
        $params[':category'] = $filters['category'];
    }
    if (!empty($filters['search'])) {
    $sql .= " AND (description LIKE :search1 OR category LIKE :search2)";
    $params[':search1'] = '%' . $filters['search'] . '%';
    $params[':search2'] = '%' . $filters['search'] . '%';
}
    if (!empty($filters['date_from'])) {
        $sql .= " AND date >= :date_from";
        $params[':date_from'] = $filters['date_from'];
    }
    if (!empty($filters['date_to'])) {
        $sql .= " AND date <= :date_to";
        $params[':date_to'] = $filters['date_to'];
    }

    $sql .= " ORDER BY date DESC, id DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Fetch a single transaction by ID.
 */
function transaction_get_by_id(int $id): ?array {
    $db   = get_db();
    $stmt = $db->prepare("SELECT * FROM transactions WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Get summary totals (total income, total expenses, balance).
 */
function transaction_get_summary(): array {
    $db   = get_db();
    $stmt = $db->query("
        SELECT
            COALESCE(SUM(CASE WHEN type='income'  THEN amount ELSE 0 END), 0) AS total_income,
            COALESCE(SUM(CASE WHEN type='expense' THEN amount ELSE 0 END), 0) AS total_expenses
        FROM transactions
    ");
    $row = $stmt->fetch();
    $row['balance'] = $row['total_income'] - $row['total_expenses'];
    return $row;
}

/**
 * Get recent transactions for the dashboard.
 */
function transaction_get_recent(int $limit = 5): array {
    $db   = get_db();
    $stmt = $db->prepare("SELECT * FROM transactions ORDER BY date DESC, id DESC LIMIT :limit");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Monthly expense breakdown by category (for chart).
 */
function transaction_monthly_by_category(int $month, int $year): array {
    $db   = get_db();
    $stmt = $db->prepare("
        SELECT category, SUM(amount) AS total
        FROM transactions
        WHERE type = 'expense'
          AND MONTH(date) = :month
          AND YEAR(date)  = :year
        GROUP BY category
        ORDER BY total DESC
    ");
    $stmt->execute([':month' => $month, ':year' => $year]);
    return $stmt->fetchAll();
}

/**
 * Last 6 months income vs expense totals (for bar chart).
 */
function transaction_last_6_months(): array {
    $db   = get_db();
    $stmt = $db->query("
        SELECT
            DATE_FORMAT(date, '%b %Y') AS label,
            MONTH(date) AS month,
            YEAR(date)  AS year,
            SUM(CASE WHEN type='income'  THEN amount ELSE 0 END) AS income,
            SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) AS expenses
        FROM transactions
        WHERE date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
        GROUP BY YEAR(date), MONTH(date)
        ORDER BY YEAR(date), MONTH(date)
    ");
    return $stmt->fetchAll();
}

// ══════════════════════════════════════════════════════════════
// UPDATE
// ══════════════════════════════════════════════════════════════

/**
 * Update an existing transaction.
 */
function transaction_update(int $id, array $data): bool {
    $db  = get_db();
    $sql = "UPDATE transactions
            SET type=:type, amount=:amount, category=:category,
                description=:description, date=:date
            WHERE id=:id";
    $stmt = $db->prepare($sql);
    return $stmt->execute([
        ':type'        => $data['type'],
        ':amount'      => $data['amount'],
        ':category'    => $data['category'],
        ':description' => $data['description'],
        ':date'        => $data['date'],
        ':id'          => $id,
    ]);
}

// ══════════════════════════════════════════════════════════════
// DELETE
// ══════════════════════════════════════════════════════════════

/**
 * Delete a transaction by ID.
 */
function transaction_delete(int $id): bool {
    $db   = get_db();
    $stmt = $db->prepare("DELETE FROM transactions WHERE id = :id");
    return $stmt->execute([':id' => $id]);
}

// ══════════════════════════════════════════════════════════════
// VALIDATION
// ══════════════════════════════════════════════════════════════

/**
 * Validate transaction form input.
 *
 * @return array  List of error messages (empty = valid)
 */
function transaction_validate(array $data): array {
    $errors = [];

    if (empty($data['type']) || !in_array($data['type'], ['income', 'expense'])) {
        $errors[] = 'Transaction type must be Income or Expense.';
    }
    if (empty($data['amount']) || !is_numeric($data['amount']) || (float)$data['amount'] <= 0) {
        $errors[] = 'Amount must be a positive number.';
    }
    if (empty($data['category'])) {
        $errors[] = 'Please select a category.';
    }
    if (empty($data['description'])) {
        $errors[] = 'Description is required.';
    }
    if (empty($data['date']) || !strtotime($data['date'])) {
        $errors[] = 'A valid date is required.';
    }

    return $errors;
}