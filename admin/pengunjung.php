<?php
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
if ($cari === '') {
  $data = $db->sql("select u.*, (select count(*) from kunjungan k where k.id_user=u.id) total from users u where u.role='pengunjung' order by u.nama");
} else {
  $data = $db->sqlp("select u.*, (select count(*) from kunjungan k where k.id_user=u.id) total from users u where u.role='pengunjung' and (u.nama like ? or u.user like ?) order by u.nama", ["%$cari%", "%$cari%"]);
}
page_open("Data Pengunjung");
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Manajemen Pengunjung</h3></div>
  <div class="card-body">
    <form method="get" action="./" class="row g-2 mb-3">
      <input type="hidden" name="page" value="pengunjung">
      <div class="col-auto"><a href="./?page=tambah-pengunjung" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a></div>
      <div class="col-sm-4"><input type="text" name="cari" class="form-control" placeholder="Cari nama / username" value="<?=h($cari);?>"></div>
      <div class="col-auto"><button type="submit" class="btn btn-success">Cari</button></div>
    </form>
    <div class="table-responsive">
    <table class="table table-hover table-striped">
      <tr><th>No</th><th>Nama</th><th>Username</th><th>Jenis</th><th>Total Kunjungan</th><th>Opsi</th></tr>
      <?php $n = 0; foreach ($data as $d) { $n++; ?>
      <tr>
        <td><?=$n;?></td>
        <td><?=h($d['nama']);?></td>
        <td><?=h($d['user']);?></td>
        <td><?=h(ucfirst($d['jenis']));?></td>
        <td><?=$d['total'];?></td>
        <td>
          <a href="./?page=edit-pengunjung&id=<?=(int)$d['id'];?>" class="btn btn-sm btn-warning">Edit</a>
          <form method="post" action="./?page=hapus-pengunjung" class="d-inline" onsubmit="return confirm('Hapus pengunjung beserta riwayat kunjungannya?');">
            <input type="hidden" name="id" value="<?=(int)$d['id'];?>">
            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
      <?php } if ($n == 0) echo '<tr><td colspan="6" class="text-center text-secondary">Belum ada data.</td></tr>'; ?>
    </table>
    </div>
  </div>
</div>
<?php page_close(); ?>
