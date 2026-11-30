<?php
require_once __DIR__ . '/config.php';

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        try {
            // First connect without DB selected to ensure DB exists
            $dsn_no_db = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $pdo_init = new PDO($dsn_no_db, DB_USER, DB_PASS, $options);
            
            // Check if database exists
            $stmt = $pdo_init->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
            if ($stmt->rowCount() == 0) {
                // Import godrive.sql to set up database automatically
                $sql_file = __DIR__ . '/../database/godrive.sql';
                if (file_exists($sql_file)) {
                    $sql_content = file_get_contents($sql_file);
                    $pdo_init->exec($sql_content);
                } else {
                    $pdo_init->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                }
            }

            // Now connect with DB selected
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

        } catch (PDOException $e) {
            die("Database Connection Error: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->pdo;
    }
}

function getDB() {
    return Database::getInstance();
}
