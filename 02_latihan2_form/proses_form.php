<?php
// Latihan 2 - penerima POST
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

$label = [
    "nama" => "Nama Lengkap", "email" => "Email", "pass" => "Password",
    "tanggal_lahir" => "Tanggal Lahir", "jenis_kelamin" => "Jenis Kelamin",
    "agama" => "Agama", "hobi" => "Hobi", "alamat" => "Alamat",
];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Diterima</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="latihan">
<h2>Data Diterima</h2>
<?php if ($_SERVER["REQUEST_METHOD"] !== "POST"): ?>
    <p>Belum ada data yang dikirim.</p>
<?php else: ?>
    <table class="data">
    <?php foreach ($label as $key => $judul):
        $nilai = $_POST[$key] ?? "";
        if (is_array($nilai)) $nilai = implode(", ", array_filter($nilai, "is_string"));
        if ($key === "pass") $nilai = $nilai === "" ? "(kosong)" : "(terisi, tidak ditampilkan)";
        if ($nilai === "") $nilai = "-";
    ?>
        <tr><th><?= e($judul) ?></th><td><?= nl2br(e($nilai)) ?></td></tr>
    <?php endforeach; ?>
    </table>
<?php endif; ?>
<p><a href="form_input.php">Kembali ke form</a></p>
</body>
</html>
