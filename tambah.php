
<?php

require_once __DIR__ . '/../../class/Database.php';
require_once __DIR__ . '/../../class/Form.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {

        $pesan = "Judul dan isi artikel wajib diisi.";

    } else {

        try {
            $db = new Database();

            if ($db->insertArtikel($judul, $isi)) {
                $pesan = "Artikel berhasil ditambahkan!";
            } else {
                $pesan = "Artikel gagal ditambahkan.";
            }

            $db->close();

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan artikel.";
        }
    }
}

$form = new Form("", "Simpan Artikel");

$form->addField("judul", "Judul Artikel");
$form->addField("isi", "Isi Artikel", "textarea");

?>

<h2>Tambah Artikel</h2>

<?php if ($pesan !== ""): ?>
    <p>
        <strong>
            <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
        </strong>
    </p>
<?php endif; ?>

<?php $form->displayForm(); ?>

<p>
    <a href="/lab10_php_oop/artikel/index">
        Kembali ke Daftar Artikel
    </a>
</p>
