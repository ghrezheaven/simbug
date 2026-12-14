<?php
$idu = (int)$_SESSION['id_user'];
$data = $db->sqlp("select waktu_masuk from kunjungan where id_user=? order by waktu_masuk desc limit 200", [$idu]);
page_open("Riwayat Saya");
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Riwayat Kunjungan</h3></div>
  <div class="card-body">
    <table class="table table-hover table-striped">
      <tr><th>No</th><th>Tanggal</th><th>Jam Masuk</th></tr>
      <?php $n = 0; foreach ($data as $d) { $n++; ?>
      <tr><td><?=$n;?></td><td><?=tgl($d['waktu_masuk']);?></td><td><?=jam($d['waktu_masuk']);?></td></tr>
      <?php } if ($n == 0) echo '<tr><td colspan="3" class="text-center text-secondary">Belum ada kunjungan.</td></tr>'; ?>
    </table>
  </div>
</div>
<?php page_close(); ?>
