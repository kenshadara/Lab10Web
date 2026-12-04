
<?php

require_once __DIR__ . '/../../class/Database.php';

$db = new Database();
$artikels = $db->getAllArtikel();

?>

<h2>Daftar Artikel</h2>

<p>
    <a href="/lab10_php_oop/artikel/tambah">
        + Tambah Artikel
    </a>
</p>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Isi</th>
        <th>Tanggal Dibuat</th>
        <th>Aksi</th>
    </tr>

    <?php if (count($artikels) > 0): ?>

        <?php $no = 1; ?>

        <?php foreach ($artikels as $artikel): ?>

            <tr>
                <td><?= $no++ ?></td>

                <td>
                    <?= htmlspecialchars($artikel['judul']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($artikel['isi']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($artikel['created_at']) ?>
                </td>

                <td>
                    <a href="/lab10_php_oop/artikel/ubah?id=<?= $artikel['id'] ?>">
                        Edit
                    </a>

                    |

                    <a href="/lab10_php_oop/artikel/hapus?id=<?= $artikel['id'] ?>">
                        Hapus
                    </a>
                </td>
            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="5">Belum ada data artikel.</td>
        </tr>

    <?php endif; ?>

</table>

<?php $db->close(); ?>
