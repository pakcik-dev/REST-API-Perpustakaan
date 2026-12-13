<?php
require_once __DIR__ . '/Resource.php';
class Buku extends Resource {
    public function __construct(PDO $db) {
        parent::__construct($db, 'buku');
    }
}

