<?php
require_once __DIR__ . '/Resource.php';
class Peminjaman extends Resource {
    public function __construct(PDO $db) {
        parent::__construct($db, 'peminjaman');
    }
}

