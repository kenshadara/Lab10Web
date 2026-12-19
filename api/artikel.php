
<?php

session_start();

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

header('Content-Type: application/json; charset=utf-8');

try {

    $db = new Database();

    $method = $_SERVER['REQUEST_METHOD'];

    // METHOD GET: Mengambil semua artikel
    if ($method === 'GET') {

        $data = $db->getAllArtikel();

        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // Memeriksa login untuk method selain GET
    if (!Auth::check()) {

        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);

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
            'message' => 'Format data tidak valid'
        ]);

        exit;
    }

    // METHOD POST: Menambahkan artikel
    if ($method === 'POST') {

        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {

            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ]);

            exit;
        }

        $hasil = $db->insertArtikel($judul, $isi);

        if ($hasil) {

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

    // METHOD PUT: Mengubah artikel
    elseif ($method === 'PUT') {

        $id = $input['id'] ?? 0;
        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {

            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'ID artikel tidak valid'
            ]);

            exit;
        }

        if ($judul === '' || $isi === '') {

            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ]);

            exit;
        }

        if (!$db->getArtikelById($id)) {

            http_response_code(404);

            echo json_encode([
                'success' => false,
                'message' => 'Artikel tidak ditemukan'
            ]);

            exit;
        }

        $hasil = $db->updateArtikel($id, $judul, $isi);

        if ($hasil) {

            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil diperbarui'
            ]);

        } else {

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Gagal memperbarui artikel'
            ]);
        }

        exit;
    }

    // METHOD DELETE: Menghapus artikel
    elseif ($method === 'DELETE') {

        $id = $input['id'] ?? 0;

        if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {

            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'ID artikel tidak valid'
            ]);

            exit;
        }

        if (!$db->getArtikelById($id)) {

            http_response_code(404);

            echo json_encode([
                'success' => false,
                'message' => 'Artikel tidak ditemukan'
            ]);

            exit;
        }

        $hasil = $db->deleteArtikel($id);

        if ($hasil) {

            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil dihapus'
            ]);

        } else {

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Gagal menghapus artikel'
            ]);
        }

        exit;
    }

    // METHOD TIDAK DIIZINKAN
    else {

        http_response_code(405);

        echo json_encode([
            'success' => false,
            'message' => 'Method tidak diizinkan'
        ]);

        exit;
    }

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
