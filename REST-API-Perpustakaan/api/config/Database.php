<?php
class Database {
    private $host = 'localhost', $db = 'db_perpustakaan',
            $user = 'root', $pass = '';

    public function connect(): PDO {
        $pdo = new PDO("mysql:host=$this->host;dbname=$this->db;charset=utf8mb4",
            $this->user, $this->pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        return $pdo;
    }
}

