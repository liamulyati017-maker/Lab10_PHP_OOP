<h2>Daftar User</h2>
<a class="tombol" href="<?= e(url("user/tambah")) ?>">Tambah User</a>
<table class="data">
<tr><th>No</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
<?php $rows = $db->getAllUsers(); ?>
<?php foreach ($rows as $i => $r): ?>
<tr>
    <td><?= $i + 1 ?></td>
    <td><?= e($r["nama"]) ?></td>
    <td><?= e($r["email"]) ?></td>
    <td>
        <a class="tombol" href="<?= e(url("user/ubah?id=" . $r["id"])) ?>">Ubah</a>
        <?= tombolHapus("user", $r["id"]) ?>
    </td>
</tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="4">Belum ada data.</td></tr><?php endif; ?>
</table>
