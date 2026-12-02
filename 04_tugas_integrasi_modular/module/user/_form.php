<?php
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data["nama"]  = input("nama");
    $data["email"] = input("email");

    if (!isValidPost())                 $errors[] = "Sesi form tidak valid, kirim ulang.";
    if ($data["nama"] === "")           $errors[] = "Nama wajib diisi.";
    if (mb_strlen($data["nama"]) > 100) $errors[] = "Nama maksimal 100 karakter.";
    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL) || strlen($data["email"]) > 120) {
        $errors[] = "Email tidak valid.";
    }

    if (!$errors) {
        try {
            $id ? $db->updateUser($id, $data["nama"], $data["email"])
                : $db->insertUser($data["nama"], $data["email"]);
            redirect("user/index", "User berhasil disimpan.");
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() !== 1062) throw $ex;
            $errors[] = "Email sudah terdaftar.";
        }
    }
}

$form = new Form("", "Simpan");
$form->addHidden("token", $_SESSION["token"]);
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "email", [], true);
$form->setValues($data);

showErrors($errors);
$form->displayForm();
