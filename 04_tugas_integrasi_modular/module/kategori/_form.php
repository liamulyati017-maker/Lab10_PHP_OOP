<?php
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data["nama"] = input("nama");

    if (!isValidPost())                $errors[] = "Sesi form tidak valid, kirim ulang.";
    if ($data["nama"] === "")          $errors[] = "Nama kategori wajib diisi.";
    if (mb_strlen($data["nama"]) > 100) $errors[] = "Nama maksimal 100 karakter.";

    if (!$errors) {
        try {
            $id ? $db->updateKategori($id, $data["nama"]) : $db->insertKategori($data["nama"]);
            redirect("kategori/index", "Kategori berhasil disimpan.");
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() !== 1062) throw $ex; // 1062 = data ganda
            $errors[] = "Nama kategori sudah ada.";
        }
    }
}

$form = new Form("", "Simpan");
$form->addHidden("token", $_SESSION["token"]);
$form->addField("nama", "Nama Kategori", "text", [], true);
$form->setValues($data);

showErrors($errors);
$form->displayForm();
