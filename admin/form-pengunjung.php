<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$edit = ($_GET['page'] == 'edit-pengunjung' && $id > 0);
$d = ['nama' => '', 'user' => '', 'jenis' => 'mahasiswa'];
if ($edit) {
  $d = $db->get("users", ['id' => $id, 'role' => 'pengunjung']);
  if (!$d) { flash("Data tidak ditemukan.", "danger"); pindah("./?page=pengunjung"); }
}

if (isset($_POST['csimpan'])) {
  $nama  = trim($_POST['nama']);
  $user  = trim($_POST['user']);
  $jenis = ($_POST['jenis'] == 'staf') ? 'staf' : 'mahasiswa';
  $pass  = $_POST['pass'];
  $err = '';

  if ($nama === '' || $user === '') $err = "Nama dan username wajib diisi.";
  elseif (!$edit && strlen($pass) < 6) $err = "Password minimal 6 karakter.";
  elseif ($edit && $pass !== '' && strlen($pass) < 6) $err = "Password baru minimal 6 karakter.";
  else {
    $cek = $db->sqlp("select id from users where user=? and id<>?", [$user, $id]);
    if (count($cek) > 0) $err = "Username sudah dipakai.";
  }

  if ($err === '') {
    if ($edit) {
      $set = ['nama' => q($nama), 'user' => q($user), 'jenis' => $jenis];
      if ($pass !== '') $set['pass'] = md5($pass);
      $db->save("users", $set, ['id' => $id]);
      flash("Pengunjung berhasil diubah.");
    } else {
      $db->insert("users", ['user' => $user, 'pass' => md5($pass), 'nama' => $nama, 'role' => 'pengunjung', 'jenis' => $jenis]);
      flash("Pengunjung berhasil ditambah.");
    }
    pindah("./?page=pengunjung");
  }
  $d = ['nama' => $nama, 'user' => $user, 'jenis' => $jenis];
  flash($err, "danger");
}

page_open($edit ? "Edit Pengunjung" : "Tambah Pengunjung");
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Form Pengunjung</h3></div>
  <form method="post" action="">
    <div class="card-body">
      <div class="mb-3"><label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" value="<?=h($d['nama']);?>" required></div>
      <div class="mb-3"><label class="form-label">Username</label>
        <input type="text" name="user" class="form-control" value="<?=h($d['user']);?>" required></div>
      <div class="mb-3"><label class="form-label">Jenis</label>
        <select name="jenis" class="form-select">
          <option value="mahasiswa" <?=$d['jenis'] == 'mahasiswa' ? 'selected' : '';?>>Mahasiswa</option>
          <option value="staf" <?=$d['jenis'] == 'staf' ? 'selected' : '';?>>Staf</option>
        </select></div>
      <div class="mb-3"><label class="form-label">Password <?=$edit ? '(kosongkan jika tidak diubah)' : '';?></label>
        <input type="password" name="pass" class="form-control" <?=$edit ? '' : 'required';?>></div>
    </div>
    <div class="card-footer">
      <button type="submit" name="csimpan" value="1" class="btn btn-primary">Simpan</button>
      <a href="./?page=pengunjung" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div>
<?php page_close(); ?>
