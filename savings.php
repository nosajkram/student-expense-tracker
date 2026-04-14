<?php
/**
 * Student Expense Tracker
 * File: includes/savings.php
 * Description: CRUD functions for savings goals
 */

require_once __DIR__ . '/config.php';

// ══════════════════════════════════════════════════════════════
// CREATE
// ══════════════════════════════════════════════════════════════

function savings_create(array $data): bool {
    $db  = get_db();
    $sql = "INSERT INTO savings_goals (title, target_amount, saved_amount, deadline, description, status)
            VALUES (:title, :target_amount, :saved_amount, :deadline, :description, :status)";
    $stmt = $db->prepare($sql);
    return $stmt->execute([
        ':title'         => $data['title'],
        ':target_amount' => $data['target_amount'],
        ':saved_amount'  => $data['saved_amount'] ?? 0,
        ':deadline'      => $data['deadline'],
        ':description'   => $data['description'] ?? '',
        ':status'        => $data['status'] ?? 'active',
    ]);
}

// ══════════════════════════════════════════════════════════════
// READ
// ══════════════════════════════════════════════════════════════

function savings_get_all(string $status = ''): array {
    $db     = get_db();
    $sql    = "SELECT * FROM savings_goals";
    $params = [];
    if ($status) {
        $sql .= " WHERE status = :status";
        $params[':status'] = $status;
    }
    $sql .= " ORDER BY deadline ASC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function savings_get_by_id(int $id): ?array {
    $db   = get_db();
    $stmt = $db->prepare("SELECT * FROM savings_goals WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Calculate percentage progress for a goal.
 */
function savings_progress(array $goal): float {
    if ($goal['target_amount'] <= 0) return 0;
    $pct = ($goal['saved_amount'] / $goal['target_amount']) * 100;
    return min(100, round($pct, 1));
}

/**
 * Determine Bootstrap color class based on progress.
 */
function savings_color(float $pct): string {
    if ($pct >= 100) return 'success';
    if ($pct >= 60)  return 'info';
    if ($pct >= 30)  return 'warning';
    return 'danger';
}

// ══════════════════════════════════════════════════════════════
// UPDATE
// ══════════════════════════════════════════════════════════════

function savings_update(int $id, array $data): bool {
    $db  = get_db();
    $sql = "UPDATE savings_goals
            SET title=:title, target_amount=:target_amount,
                saved_amount=:saved_amount, deadline=:deadline,
                description=:description, status=:status
            WHERE id=:id";
    $stmt = $db->prepare($sql);

    // Auto-complete if saved >= target
    $status = $data['status'] ?? 'active';
    if ((float)$data['saved_amount'] >= (float)$data['target_amount']) {
        $status = 'completed';
    }

    return $stmt->execute([
        ':title'         => $data['title'],
        ':target_amount' => $data['target_amount'],
        ':saved_amount'  => $data['saved_amount'],
        ':deadline'      => $data['deadline'],
        ':description'   => $data['description'] ?? '',
        ':status'        => $status,
        ':id'            => $id,
    ]);
}

// ══════════════════════════════════════════════════════════════
// DELETE
// ══════════════════════════════════════════════════════════════

function savings_delete(int $id): bool {
    $db   = get_db();
    $stmt = $db->prepare("DELETE FROM savings_goals WHERE id = :id");
    return $stmt->execute([':id' => $id]);
}

// ══════════════════════════════════════════════════════════════
// VALIDATION
// ══════════════════════════════════════════════════════════════

function savings_validate(array $data): array {
    $errors = [];
    if (empty($data['title'])) {
        $errors[] = 'Goal title is required.';
    }
    if (empty($data['target_amount']) || !is_numeric($data['target_amount']) || (float)$data['target_amount'] <= 0) {
        $errors[] = 'Target amount must be a positive number.';
    }
    if (isset($data['saved_amount']) && (!is_numeric($data['saved_amount']) || (float)$data['saved_amount'] < 0)) {
        $errors[] = 'Saved amount must be a non-negative number.';
    }
    if (isset($data['saved_amount']) && isset($data['target_amount'])
        && (float)$data['saved_amount'] > (float)$data['target_amount']) {
        $errors[] = 'Saved amount cannot exceed target amount.';
    }
    if (empty($data['deadline']) || !strtotime($data['deadline'])) {
        $errors[] = 'A valid deadline date is required.';
    }
    return $errors;
}