<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
  $db->del("kunjungan", ['id' => (int)$_POST['id']]);
  flash("Data kunjungan dihapus.");
}
pindah("./?page=kunjungan");
