<?php

function getPDO(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $host = 'mysql';
        $port = 8080;
        $dbname = 'skillswap1';
        $user = 'root';
        $pass = 'root';
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";
        try {
            $pdo = new PDO($dsn, $user, $pass);
        } catch (PDOException $e) {
            exit('error');
        }
    }

    return $pdo;
}