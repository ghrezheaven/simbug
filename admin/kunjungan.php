<?php
$dari   = isset($_GET['dari']) && $_GET['dari'] !== '' ? $_GET['dari'] : date('Y-m-01');
$sampai = isset($_GET['sampai']) && $_GET['sampai'] !== '' ? $_GET['sampai'] : date('Y-m-d');
$data = $db->sqlp("select k.id, k.waktu_masuk, u.nama, u.user, u.jenis from kunjungan k join users u on u.id=k.id_user
                   where date(k.waktu_masuk) between ? and ? order by k.waktu_masuk desc limit 500", [$dari, $sampai]);
page_open("Data Kunjungan");
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Riwayat Kunjungan Gym</h3></div>
  <div class="card-body">
    <form method="get" action="./" class="row g-2 mb-3">
      <input type="hidden" name="page" value="kunjungan">
      <div class="col-sm-3"><label class="form-label">Dari</label><input type="date" name="dari" class="form-control" value="<?=h($dari);?>"></div>
      <div class="col-sm-3"><label class="form-label">Sampai</label><input type="date" name="sampai" class="form-control" value="<?=h($sampai);?>"></div>
      <div class="col-auto align-self-end"><button type="submit" class="btn btn-success">Tampilkan</button></div>
    </form>
    <p class="text-secondary">Total: <b><?=count($data);?></b> kunjungan (maks. 500 baris).</p>
    <div class="table-responsive">
    <table class="table table-hover table-striped">
      <tr><th>No</th><th>Tanggal</th><th>Jam</th><th>Nama</th><th>Username</th><th>Jenis</th><th>Opsi</th></tr>
      <?php $n = 0; foreach ($data as $d) { $n++; ?>
      <tr>
        <td><?=$n;?></td><td><?=tgl($d['waktu_masuk']);?></td><td><?=jam($d['waktu_masuk']);?></td>
        <td><?=h($d['nama']);?></td><td><?=h($d['user']);?></td><td><?=h(ucfirst($d['jenis']));?></td>
        <td>
          <form method="post" action="./?page=hapus-kunjungan" class="d-inline" onsubmit="return confirm('Hapus data kunjungan ini?');">
            <input type="hidden" name="id" value="<?=(int)$d['id'];?>">
            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
      <?php } if ($n == 0) echo '<tr><td colspan="7" class="text-center text-secondary">Tidak ada data.</td></tr>'; ?>
    </table>
    </div>
  </div>
</div>
<?php page_close(); ?>
