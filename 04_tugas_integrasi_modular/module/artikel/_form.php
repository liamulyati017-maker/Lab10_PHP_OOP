<?php
// Dipakai bersama oleh tambah.php dan ubah.php ($data, $id sudah disiapkan).
$kategori = array_column($db->getAllKategori(), "nama", "id");
$status   = ["draft" => "Draft", "terbit" => "Terbit"];
$errors   = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach (["judul", "kategori_id", "status", "tag", "isi"] as $k) $data[$k] = input($k);

    if (!isValidPost())                             $errors[] = "Sesi form tidak valid, kirim ulang.";
    if ($data["judul"] === "")                      $errors[] = "Judul wajib diisi.";
    if (mb_strlen($data["judul"]) > 150)            $errors[] = "Judul maksimal 150 karakter.";
    if (!isset($kategori[$data["kategori_id"]]))    $errors[] = "Kategori wajib dipilih.";
    if (!isset($status[$data["status"]]))           $errors[] = "Status wajib dipilih.";
    if (mb_strlen($data["tag"]) > 100)              $errors[] = "Tag maksimal 100 karakter.";
    if ($data["isi"] === "")                        $errors[] = "Isi wajib diisi.";

    if (!$errors) {
        $id ? $db->updateArtikel($id, $data) : $db->insertArtikel($data);
        redirect("artikel/index", $id ? "Artikel berhasil diubah." : "Artikel berhasil ditambahkan.");
    }
}

$form = new Form("", "Simpan");
$form->addHidden("token", $_SESSION["token"]);
$form->addField("judul", "Judul", "text", [], true);
$form->addField("kategori_id", "Kategori", "select", ["" => "-- pilih --"] + $kategori, true);
$form->addField("status", "Status", "radio", $status, true, "draft");
$form->addField("tag", "Tag");
$form->addField("isi", "Isi", "textarea", [], true);
$form->setValues($data);

showErrors($errors);
$form->displayForm();
