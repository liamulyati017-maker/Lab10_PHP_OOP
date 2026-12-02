<?php
$id = getId();
$data = $db->getUser($id);
if (!$data) { notFound(); return; }
?>
<h2>Ubah User</h2>
<?php require __DIR__ . "/_form.php";
