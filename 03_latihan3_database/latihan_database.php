<?php
// Latihan 3 - baca, insert, delete dengan prepared statement
require_once __DIR__ . '/class/Database.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

function tampilUsers(Database $db)
{
    $users = $db->getAllUsers();
    if (!$users) { echo "<p>(tabel kosong)</p>"; return; }
    echo "<ul>";
    foreach ($users as $u) echo "<li>#" . e($u["id"]) . " " . e($u["nama"]) . " - " . e($u["email"]) . "</li>";
    echo "</ul>";
}

echo "<h2>Latihan 3 - Class Database</h2>";
try {
    $db = new Database();
    echo "<p>Koneksi berhasil.</p>";

    // Email dibuat unik agar halaman bisa diuji berulang kali.
    $email = "uji" . time() . "@contoh.test";
    $db->insertUser("O'Brien \"Uji\"", $email);
    echo "<p>Insert berhasil.</p>";
    tampilUsers($db);

    try {
        $db->insertUser("Duplikat", $email);
    } catch (mysqli_sql_exception $e) {
        echo "<p>Insert kedua gagal (sesuai harapan): email sudah dipakai.</p>";
    }

    foreach ($db->getAllUsers() as $u) {
        if ($u["email"] === $email) {
            echo $db->deleteUser($u["id"]) ? "<p>Delete berhasil.</p>" : "<p>Delete gagal.</p>";
        }
    }
    tampilUsers($db);
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "<p>Operasi database gagal.</p>";
}
