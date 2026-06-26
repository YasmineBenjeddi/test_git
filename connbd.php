<?php
class Database {
    private static $host = "localhost";
    private static $db_name = "fsegnbi3";   // ta base Chic Eyes
    private static $username = "root";
    private static $password = "";
    public static $conn = null;

    public static function getConnection() {
        if (self::$conn !== null) {
            return self::$conn;
        }
        try {
            self::$conn = new PDO(
                "mysql:host=" . self::$host . ";dbname=" . self::$db_name,
                self::$username,
                self::$password
            );
            self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "ERREUR de connexion : " . $e->getMessage();
        }
        return self::$conn;
    }
}
?>
