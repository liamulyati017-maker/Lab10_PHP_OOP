<?php
// Hapus hanya lewat POST bertoken, bukan lewat link.
if (!isValidPost()) { redirect("kategori/index", "Permintaan hapus tidak valid."); }
$id = (int)input("id");
try {
    $ok = $db->deleteKategori($id);
} catch (mysqli_sql_exception $ex) {
    if ($ex->getCode() !== 1451) throw $ex; // 1451 = masih dipakai tabel lain
    redirect("kategori/index", "Kategori masih dipakai artikel, tidak bisa dihapus.");
}
redirect("kategori/index", $ok ? "Kategori berhasil dihapus." : "Data tidak ditemukan.");
