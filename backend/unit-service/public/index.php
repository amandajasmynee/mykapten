<?php
// CORS (opsional, samakan dengan service lain)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PATCH, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit(); }

// 1) Autoload Composer
require_once __DIR__ . '/../vendor/autoload.php';

// 2) Koneksi DB (boot Eloquent)
require_once __DIR__ . '/../database/connection.php';

// 3) Daftarkan routes bramus
require_once __DIR__ . '/../routes/api.php';
