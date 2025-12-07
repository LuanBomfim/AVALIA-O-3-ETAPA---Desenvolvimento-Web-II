<?php
class Database {
    private static $pdo = null;

    public static function getConnection() {
        if (self::$pdo == null) {
            try {
                self::$pdo = new PDO('mysql:host=localhost;dbname=rede;charset=utf8mb4', 'root', '');
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                die("Erro JBChat: " . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}
?>