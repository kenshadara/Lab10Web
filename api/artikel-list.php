
<?php

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

try {

    $db = new Database();
    $conn = $db->getConnection();

    // Mengambil parameter pencarian
    $keyword = trim($_GET['q'] ?? '');

    // Mengambil nomor halaman
    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

    $page = ($page && $page > 0) ? $page : 1;

    // Jumlah data setiap halaman
    $perPage = 10;

    $like = '%' . $keyword . '%';

    // Menghitung seluruh data yang cocok
    $countSql = "SELECT COUNT(*) AS total
                 FROM artikel
                 WHERE judul LIKE ?";

    $countStmt = $conn->prepare($countSql);
    $countStmt->bind_param("s", $like);
    $countStmt->execute();

    $countResult = $countStmt->get_result();
    $total = (int) $countResult->fetch_assoc()['total'];

    $countStmt->close();

    // Menghitung jumlah halaman
    $totalPages = (int) ceil($total / $perPage);

    // Menyesuaikan nomor halaman
    if ($totalPages > 0 && $page > $totalPages) {
        $page = $totalPages;
    }

    if ($totalPages === 0) {
        $page = 1;
    }

    // Menghitung posisi awal data
    $offset = ($page - 1) * $perPage;

    // Mengambil data artikel
    $dataSql = "SELECT id, judul, isi, created_at
                FROM artikel
                WHERE judul LIKE ?
                ORDER BY id DESC
                LIMIT ? OFFSET ?";

    $dataStmt = $conn->prepare($dataSql);

    $dataStmt->bind_param(
        "sii",
        $like,
        $perPage,
        $offset
    );

    $dataStmt->execute();

    $result = $dataStmt->get_result();

    $items = [];

    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }

    $dataStmt->close();
    $db->close();

    // Mengirim respons JSON
    echo json_encode([
        'success' => true,
        'data' => $items,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages
        ]
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    http_response_code(500);

    error_log($e->getMessage());

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data.'
    ]);
}
