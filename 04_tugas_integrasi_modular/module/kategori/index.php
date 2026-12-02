<h2>Daftar Kategori</h2>
<a class="tombol" href="<?= e(url("kategori/tambah")) ?>">Tambah Kategori</a>
<table class="data">
<tr><th>No</th><th>Nama</th><th>Aksi</th></tr>
<?php $rows = $db->getAllKategori(); ?>
<?php foreach ($rows as $i => $r): ?>
<tr>
    <td><?= $i + 1 ?></td>
    <td><?= e($r["nama"]) ?></td>
    <td>
        <a class="tombol" href="<?= e(url("kategori/ubah?id=" . $r["id"])) ?>">Ubah</a>
        <?= tombolHapus("kategori", $r["id"]) ?>
    </td>
</tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="3">Belum ada data.</td></tr><?php endif; ?>
</table>
