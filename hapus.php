
<?php

require_once __DIR__ . '/../../class/Database.php';

$db = new Database();

$pesan = "";
$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);

// Proses penghapusan setelah tombol diklik
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if ($id > 0) {

        if ($db->deleteArtikel($id)) {
            $pesan = "Artikel berhasil dihapus!";
        } else {
            $pesan = "Artikel gagal dihapus.";
        }

        $id = 0;

    } else {
        $pesan = "ID artikel tidak valid.";
    }
}

// Mengambil data artikel
$artikel = null;

if ($id > 0) {
    $artikel = $db->getArtikelById($id);
}

?>

<h2>Hapus Artikel</h2>

<?php if ($pesan !== ""): ?>

    <p>
        <strong>
            <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
        </strong>
    </p>

    <p>
        <a href="/lab10_php_oop/artikel/index">
            Kembali ke Daftar Artikel
        </a>
    </p>

<?php elseif (!$artikel): ?>

    <p>Artikel tidak ditemukan.</p>

    <a href="/lab10_php_oop/artikel/index">
        Kembali ke Daftar Artikel
    </a>

<?php else: ?>

    <p>Apakah kamu yakin ingin menghapus artikel berikut?</p>

    <p>
        <strong>Judul:</strong>
        <?= htmlspecialchars($artikel['judul'], ENT_QUOTES, "UTF-8") ?>
    </p>

    <form method="POST">

        <input
            type="hidden"
            name="id"
            value="<?= (int)$artikel['id'] ?>"
        >

        <button type="submit">
            Ya, Hapus Artikel
        </button>

        <a href="/lab10_php_oop/artikel/index">
            Batal
        </a>

    </form>

<?php endif; ?>

<?php $db->close(); ?>
