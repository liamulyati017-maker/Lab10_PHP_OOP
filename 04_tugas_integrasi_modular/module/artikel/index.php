<h2>Daftar Artikel</h2>
<a class="tombol" href="<?= e(url("artikel/tambah")) ?>">Tambah Artikel</a>
<table class="data">
<tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Aksi</th></tr>
<?php $rows = $db->getAllArtikel(); ?>
<?php foreach ($rows as $i => $r): ?>
<tr>
    <td><?= $i + 1 ?></td>
    <td><?= e($r["judul"]) ?></td>
    <td><?= e($r["kategori"]) ?></td>
    <td><?= e($r["status"]) ?></td>
    <td><?= e($r["tag"]) ?></td>
    <td>
        <a class="tombol" href="<?= e(url("artikel/ubah?id=" . $r["id"])) ?>">Ubah</a>
        <?= tombolHapus("artikel", $r["id"]) ?>
    </td>
</tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="6">Belum ada data.</td></tr><?php endif; ?>
</table>
