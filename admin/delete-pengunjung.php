<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
  $id = (int)$_POST['id'];
  // hanya role pengunjung yang bisa dihapus; kunjungan ikut terhapus (ON DELETE CASCADE)
  $db->del("users", ['id' => $id, 'role' => 'pengunjung']);
  flash("Pengunjung dihapus.");
}
pindah("./?page=pengunjung");
