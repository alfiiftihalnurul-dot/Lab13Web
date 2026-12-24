
<?php

$fileDatabase = __DIR__ . '/class/Database.php';

if (!file_exists($fileDatabase)) {
    die("File Database.php tidak ditemukan!");
}

require_once $fileDatabase;

if (!class_exists('Database')) {
    die("Class Database tidak ditemukan dalam file!");
}

try {
    $database = new Database();
} catch (Exception $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
