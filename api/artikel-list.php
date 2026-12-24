
<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../class/Database.php';

try {

    // Mengambil parameter pencarian dan halaman
    $keyword = trim($_GET['q'] ?? '');
    $page = max(1, (int) ($_GET['page'] ?? 1));

    // Jumlah artikel per halaman
    $perPage = 10;

    // Membuat koneksi database
    $database = new Database();
    $conn = $database->getConnection();

    // Menyiapkan pencarian
    if ($keyword !== '') {

        $search = '%' . $keyword . '%';

        // Menghitung seluruh artikel yang sesuai pencarian
        $sqlCount = "SELECT COUNT(*) AS total
                     FROM artikel
                     WHERE judul LIKE ? OR isi LIKE ?";

        $stmtCount = $conn->prepare($sqlCount);
        $stmtCount->bind_param("ss", $search, $search);

    } else {

        // Menghitung seluruh artikel
        $sqlCount = "SELECT COUNT(*) AS total FROM artikel";

        $stmtCount = $conn->prepare($sqlCount);
    }

    $stmtCount->execute();
    $resultCount = $stmtCount->get_result();
    $totalItems = (int) $resultCount->fetch_assoc()['total'];

    $stmtCount->close();

    // Menghitung jumlah halaman
    $totalPages = (int) ceil($totalItems / $perPage);

    // Menyesuaikan halaman jika melebihi jumlah halaman
    if ($totalPages > 0 && $page > $totalPages) {
        $page = $totalPages;
    }

    $offset = ($page - 1) * $perPage;

    // Mengambil data artikel
    if ($keyword !== '') {

        $sql = "SELECT *
                FROM artikel
                WHERE judul LIKE ? OR isi LIKE ?
                ORDER BY id_artikel DESC
                LIMIT ? OFFSET ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssii",
            $search,
            $search,
            $perPage,
            $offset
        );

    } else {

        $sql = "SELECT *
                FROM artikel
                ORDER BY id_artikel DESC
                LIMIT ? OFFSET ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $perPage, $offset);
    }

    $stmt->execute();

    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);

    $stmt->close();

    // Mengirim respons JSON
    http_response_code(200);

    echo json_encode([
        'success' => true,
        'message' => 'Data artikel berhasil diambil',
        'data' => $data,
        'pagination' => [
            'currentPage' => $page,
            'perPage' => $perPage,
            'totalItems' => $totalItems,
            'totalPages' => $totalPages
        ]
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data artikel'
    ], JSON_UNESCAPED_UNICODE);
}
