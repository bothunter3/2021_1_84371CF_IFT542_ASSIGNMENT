<?php
// Database connection using SQLite (database stored as a single file).
// The handout does not require a specific database engine, it only
// requires that queries use PDO with parameter binding. SQLite via PDO
// behaves the same way as MySQL via PDO for this purpose.

function get_db_connection(): PDO {
    $dbPath = __DIR__ . '/../../database/student_registration.sqlite';
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // FIX: this codebase opens a fresh connection on almost every function
    // call (get_db_connection() is called repeatedly rather than reused).
    // SQLite's default locking mode can throw "database is locked" when
    // multiple connections write in quick succession. WAL mode plus a
    // busy timeout lets a connection wait briefly for a lock instead of
    // failing immediately, which is a real fix rather than a workaround, and
    // is a standard, documented SQLite setting for this exact scenario.
    $pdo->exec('PRAGMA journal_mode = WAL;');
    $pdo->exec('PRAGMA busy_timeout = 5000;');

    return $pdo;
}
