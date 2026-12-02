<?php
function e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}

function url($path)
{
    return BASE_URL . "/" . $path;
}

function redirect($path, $pesan)
{
    $_SESSION["flash"] = $pesan;
    header("Location: " . url($path));
    exit;
}

/** Ambil satu nilai teks dari POST (array dari luar diabaikan). */
function input($key)
{
    $v = $_POST[$key] ?? "";
    return is_string($v) ? trim($v) : "";
}

/** True jika request POST berasal dari form aplikasi ini (anti-CSRF). */
function isValidPost()
{
    return $_SERVER["REQUEST_METHOD"] === "POST"
        && hash_equals($_SESSION["token"], input("token"));
}

function getId()
{
    return (int)filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
}

function notFound()
{
    http_response_code(404);
    echo "<h2>404 - Data tidak ditemukan</h2>";
}

function showErrors(array $errors)
{
    if (!$errors) return;
    echo '<div class="error"><ul>';
    foreach ($errors as $err) echo "<li>" . e($err) . "</li>";
    echo "</ul></div>";
}

function tombolHapus($module, $id)
{
    return '<form class="inline" method="POST" action="' . e(url("$module/hapus")) . '"'
        . ' onsubmit="return confirm(\'Hapus data ini?\')">'
        . '<input type="hidden" name="token" value="' . e($_SESSION["token"]) . '">'
        . '<input type="hidden" name="id" value="' . (int)$id . '">'
        . '<button class="hapus">Hapus</button></form>';
}
