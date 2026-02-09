<?php

namespace App\Infrastructure\Database;

use PDO;


class SqlDatabase {

    public static function getPDO():PDO
    {
        try {
            $host = getenv('DB_HOST');
            $dbname = getenv('DB_NAME');
            $user = getenv('DB_USER');
            $pass = getenv('DB_PASS');
            $dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";charset=utf8mb4";

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            return new PDO($dsn, $user, $pass, $options);
        } catch (\PDOException $e) {
            // En API, on renvoie toujours du JSON, même pour les erreurs de connexion
            http_response_code(500);
            echo json_encode(["error" => "Erreur de base de données : " . $e->getMessage()]);

            exit;
        }
    }

}
