<?php
$idu = (int)$_SESSION['id_user'];
$hariIni = date('Y-m-d');

// check-in: maksimal 1x per hari
if (isset($_POST['ccheckin'])) {
  $sudah = $db->sqlp("select id from kunjungan where id_user=? and date(waktu_masuk)=?", [$idu, $hariIni]);
  if (count($sudah) > 0) {
    flash("Kamu sudah check-in hari ini.", "warning");
  } else {
    $db->insert("kunjungan", ['id_user' => $idu, 'waktu_masuk' => date('Y-m-d H:i:s')]);
    flash("Check-in berhasil. Selamat berolahraga!");
  }
  pindah("./");
}

$hariIniRow = $db->sqlp("select waktu_masuk from kunjungan where id_user=? and date(waktu_masuk)=? limit 1", [$idu, $hariIni]);
$bulan = $db->sqlp("select count(*) c from kunjungan where id_user=? and date_format(waktu_masuk,'%Y-%m')=?", [$idu, date('Y-m')])[0]['c'];
$total = $db->countWhere("kunjungan", ['id_user' => $idu]);
page_open("Check-in Gym");
?>
<div class="row">
  <div class="col-lg-6">
    <div class="card mb-4">
      <div class="card-header"><h3 class="card-title">Halo, <?=h($_SESSION['nama']);?></h3></div>
      <div class="card-body text-center">
        <p class="fs-5 mb-1"><?=date('d-m-Y');?></p>
        <?php if (count($hariIniRow) > 0) { ?>
          <div class="alert alert-success">Sudah check-in hari ini pukul <b><?=jam($hariIniRow[0]['waktu_masuk']);?></b>.</div>
        <?php } else { ?>
          <p>Kamu belum check-in hari ini.</p>
          <form method="post" action="./"><button type="submit" name="ccheckin" value="1" class="btn btn-primary btn-lg"><i class="bi bi-box-arrow-in-right"></i> Check-in Sekarang</button></form>
        <?php } ?>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-6"><div class="small-box text-bg-success"><div class="inner"><h3><?=$bulan;?></h3><p>Kunjungan Bulan Ini</p></div></div></div>
  <div class="col-lg-3 col-6"><div class="small-box text-bg-primary"><div class="inner"><h3><?=$total;?></h3><p>Total Kunjungan</p></div></div></div>
</div>
<?php page_close(); ?>
