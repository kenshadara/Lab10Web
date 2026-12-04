
<?php

require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();

    echo "<h2>Koneksi Database Berhasil!</h2>";
    echo "Database: latihan_oop";

    $db->close();

} catch (Throwable $e) {
    echo "Koneksi gagal: " . htmlspecialchars($e->getMessage());
}

?>
