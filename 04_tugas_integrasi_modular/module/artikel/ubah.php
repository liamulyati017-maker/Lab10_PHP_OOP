<?php
$id = getId();
$data = $db->getArtikel($id);
if (!$data) { notFound(); return; }
?>
<h2>Ubah Artikel</h2>
<?php require __DIR__ . "/_form.php";
