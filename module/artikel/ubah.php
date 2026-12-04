
<?php

require_once __DIR__ . '/../../class/Database.php';

$db = new Database();

$pesan = "";

// Mengambil ID artikel
$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);

// Mengambil data artikel
$artikel = $db->getArtikelById($id);

if (!$artikel) {
    echo "<h2>Artikel tidak ditemukan.</h2>";
    echo '<a href="/lab10_php_oop/artikel/index">Kembali</a>';
    $db->close();
    return;
}

// Proses update artikel
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {

        $pesan = "Judul dan isi artikel wajib diisi.";

    } else {

        if ($db->updateArtikel($id, $judul, $isi)) {

            $pesan = "Artikel berhasil diperbarui!";

            // Mengambil data terbaru
            $artikel = $db->getArtikelById($id);

        } else {

            $pesan = "Artikel gagal diperbarui.";
        }
    }
}

?>

<h2>Ubah Artikel</h2>

<?php if ($pesan !== ""): ?>
    <p>
        <strong>
            <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
        </strong>
    </p>
<?php endif; ?>

<form method="POST">

    <input type="hidden" name="id"
        value="<?= (int)$artikel['id'] ?>">

    <p>
        <label>Judul Artikel</label>
        <br>

        <input
            type="text"
            name="judul"
            value="<?= htmlspecialchars($artikel['judul'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >
    </p>

    <p>
        <label>Isi Artikel</label>
        <br>

        <textarea name="isi" rows="5" required><?= htmlspecialchars($artikel['isi'], ENT_QUOTES, 'UTF-8') ?></textarea>
    </p>

    <button type="submit">Update Artikel</button>

</form>

<p>
    <a href="/lab10_php_oop/artikel/index">
        Kembali ke Daftar Artikel
    </a>
</p>

<?php $db->close(); ?>
