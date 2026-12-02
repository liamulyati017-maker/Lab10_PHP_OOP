<?php
// Hapus hanya lewat POST bertoken, bukan lewat link.
if (!isValidPost()) { redirect("artikel/index", "Permintaan hapus tidak valid."); }
$id = (int)input("id");
$ok = $db->deleteArtikel($id);
redirect("artikel/index", $ok ? "Artikel berhasil dihapus." : "Data tidak ditemukan.");
