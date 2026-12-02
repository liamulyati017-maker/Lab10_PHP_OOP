<?php
// Hapus hanya lewat POST bertoken, bukan lewat link.
if (!isValidPost()) { redirect("user/index", "Permintaan hapus tidak valid."); }
$id = (int)input("id");
$ok = $db->deleteUser($id);
redirect("user/index", $ok ? "User berhasil dihapus." : "Data tidak ditemukan.");
