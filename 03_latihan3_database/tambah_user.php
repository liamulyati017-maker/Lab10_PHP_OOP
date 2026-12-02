<?php
// Bagian 6 - integrasi class Form dan Database
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

$pesan = "";
$input = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = trim((string)($_POST["nama"] ?? ""));
    $email = trim((string)($_POST["email"] ?? ""));
    $input = compact("nama", "email");

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama wajib diisi dan email harus valid.";
    } else {
        try {
            $db = new Database();
            $db->insertUser($nama, $email);
            $pesan = "Data berhasil disimpan.";
            $input = [];
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Data gagal disimpan (email mungkin sudah terdaftar).";
        }
    }
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
$form->setValues($input);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Pengguna</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="latihan">
<h2>Form Input User (OOP)</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php $form->displayForm(); ?>
</body>
</html>
