<?php
require_once __DIR__ . '/../config.php';
class Database
{
private static ?PDO $pdo = null;
public static function getConnexion(): PDO
{
    if(self::$pdo == null){
        try{
            self::$pdo = new PDO(DSN, USER, PASS, OPTIONS);
        } catch(PDOException $e) {
            exit("Erreur de Connexion");
        }
    }
return self::$pdo;
}
}
?>