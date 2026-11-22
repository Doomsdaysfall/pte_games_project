<?php
namespace Database;

use PDOException;

class Database{
    public static \PDO|null $connection = null;
    
    public static function getConnection(): \PDO
    {
        if(self :: $connection === null) {
            try{
                self :: $connection = new \PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME .";charset=utf8mb4", DB_USER , DB_PASS);
                self :: $connection -> setAttribute(\PDO :: ATTR_ERRMODE, \PDO :: ERRMODE_EXCEPTION);
            }catch(PDOException $e){
                die("Database connection error: ".$e->getMessage());
            }
        }
        return self::$connection;
    }
    
    public static function executeQuery(string $query, array $params = []): \PDOStatement
    {
        $stmt = self::getConnection()->prepare($query);
        $stmt->execute($params);
        return $stmt;
    }
}