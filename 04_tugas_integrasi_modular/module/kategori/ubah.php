<?php
$id = getId();
$data = $db->getKategori($id);
if (!$data) { notFound(); return; }
?>
<h2>Ubah Kategori</h2>
<?php require __DIR__ . "/_form.php";
