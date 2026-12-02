<?php
// Front controller: semua request aplikasi masuk lewat file ini.
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/functions.php";
session_start();
$_SESSION["token"] ??= bin2hex(random_bytes(16));

define("BASE_URL", rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/"));

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";

// Whitelist route: hanya file yang terdaftar di sini yang bisa dipanggil.
$routes = [];
foreach (["artikel", "kategori", "user"] as $m) {
    foreach (["index", "tambah", "ubah", "hapus"] as $p) {
        $routes["$m/$p"] = __DIR__ . "/module/$m/$p.php";
    }
}
$routeKey = count($segments) > 2 ? "" : "$module/$page";

// Konten modul ditampung dulu agar modul masih bisa melakukan redirect.
ob_start();
try {
    if (isset($routes[$routeKey])) {
        $db = new Database();
        require $routes[$routeKey];
    } else {
        http_response_code(404);
        echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    ob_clean();
    http_response_code(500);
    echo "<h2>Terjadi kesalahan</h2><p>Periksa koneksi database dan error log.</p>";
}
$content = ob_get_clean();

include __DIR__ . "/template/header.php";
echo $content;
include __DIR__ . "/template/footer.php";
