
<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

Auth::startSession();

$method = $_SERVER['REQUEST_METHOD'];

try {

    // METHOD GET: Mengambil data artikel
    if ($method === 'GET') {

        $database = new Database();
        $data = $database->getAllArtikel();

        http_response_code(200);

        echo json_encode([
            'success' => true,
            'message' => 'Data artikel berhasil diambil',
            'data' => $data
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        exit;
    }

    // METHOD POST: Menambahkan artikel
    if ($method === 'POST') {

        // Memeriksa status login
        if (!Auth::check()) {

            http_response_code(401);

            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }

        // Membaca data JSON
        $input = json_decode(
            file_get_contents('php://input'),
            true
        );

        if (!is_array($input)) {

            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ]);

            exit;
        }

        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        // Validasi input
        if ($judul === '' || $isi === '') {

            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi artikel wajib diisi'
            ]);

            exit;
        }

        // Mengambil ID user dari session
        $id_user = Auth::userId();

        // Membuat koneksi database
        $database = new Database();

        // Menyimpan artikel
        $berhasil = $database->insertArtikel(
            $judul,
            $isi,
            $id_user
        );

        if ($berhasil) {

            http_response_code(201);

            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan'
            ]);

        } else {

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan artikel'
            ]);
        }

        exit;
    }

    // METHOD selain GET dan POST
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server atau koneksi database'
    ], JSON_UNESCAPED_UNICODE);
}
