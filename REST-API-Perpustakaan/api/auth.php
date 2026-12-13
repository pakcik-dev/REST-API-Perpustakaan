<?php
// Kunci contoh untuk praktikum lokal (slide 31), bukan kunci produksi.
define('API_KEY', 'abc123');
function authApiKey(): void {
    $key = $_SERVER['HTTP_X_API_KEY'] ?? '';
    if (!hash_equals(API_KEY, $key)) {
        sendResponse(401, ['error' => 'API key tidak valid']);
    }
}

