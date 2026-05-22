<?php
// ============================================================
//  db.php — MySQLi connection (singleton pattern)
// ============================================================

require_once dirname(__DIR__) . '/config.php';

function db(): mysqli {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            error_log('DB Connection failed: ' . $conn->connect_error);
            die('Database connection error. Please try again later.');
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}

// Shorthand: safe query with prepared statement
// Supports both calling styles:
//   db_query($sql, 'is', [$id, $str])  — explicit types
//   db_query($sql, [$id, $str])         — auto-detect types
function db_query(string $sql, string|array $types = '', array $params = []): mysqli_stmt|false {
    if (is_array($types)) {
        $params = $types;
        $types  = '';
        foreach ($params as $p) {
            if (is_int($p))    $types .= 'i';
            elseif (is_float($p)) $types .= 'd';
            else               $types .= 's';
        }
    }
    $stmt = db()->prepare($sql);
    if (!$stmt) {
        $err = 'DB prepare failed: ' . db()->error . ' | SQL: ' . $sql;
        error_log($err);
        throw new Exception($err);
    }
    if ($types && $params) {
        $stmt->bind_param($types, ...$params);
    }
    if (!$stmt->execute()) {
        $err = 'DB execute failed: ' . $stmt->error . ' | SQL: ' . $sql;
        error_log($err);
        throw new Exception($err);
    }
    return $stmt;
}

// Fetch all rows as associative array
function db_fetch_all(string $sql, string|array $types = '', array $params = []): array {
    $stmt = db_query($sql, $types, $params);
    if (!$stmt) return [];
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Fetch single row
function db_fetch_one(string $sql, string|array $types = '', array $params = []): array|null {
    $stmt = db_query($sql, $types, $params);
    if (!$stmt) return null;
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Insert / Update / Delete — returns affected rows
function db_execute(string $sql, string|array $types = '', array $params = []): int {
    $stmt = db_query($sql, $types, $params);
    if (!$stmt) return 0;
    return $stmt->affected_rows;
}

// Insert — returns last insert ID
function db_insert(string $sql, string|array $types = '', array $params = []): int {
    $stmt = db_query($sql, $types, $params);
    if (!$stmt) return 0;
    return db()->insert_id;
}
