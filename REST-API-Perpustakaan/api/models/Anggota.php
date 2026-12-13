<?php
require_once __DIR__ . '/Resource.php';
class Anggota extends Resource {
    public function __construct(PDO $db) {
        parent::__construct($db, 'anggota');
    }
}

