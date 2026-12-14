<?php
$hariIni = date('Y-m-d');
$bulanIni = date('Y-m');

$totalPengunjung = $db->countWhere("users", ['role' => 'pengunjung']);
$kHari  = $db->sqlp("select count(*) c from kunjungan where date(waktu_masuk)=?", [$hariIni])[0]['c'];
$kBulan = $db->sqlp("select count(*) c from kunjungan where date_format(waktu_masuk,'%Y-%m')=?", [$bulanIni])[0]['c'];

// jam per jam (semua data) -> jam tersibuk
$perJam = $db->sql("select hour(waktu_masuk) j, count(*) c from kunjungan group by j order by j");
$jamMap = []; $maxJam = 0; $jamSibuk = '-';
foreach ($perJam as $r) {
  $jamMap[(int)$r['j']] = (int)$r['c'];
  if ($r['c'] > $maxJam) { $maxJam = (int)$r['c']; $jamSibuk = sprintf('%02d:00', $r['j']); }
}

// 7 hari terakhir
$awal = date('Y-m-d', strtotime('-6 days'));
$rows = $db->sqlp("select date(waktu_masuk) t, count(*) c from kunjungan where date(waktu_masuk)>=? group by t", [$awal]);
$harian = [];
foreach ($rows as $r) { $harian[$r['t']] = (int)$r['c']; }
$maxHari = max(1, $harian ? max($harian) : 1);

page_open("Dashboard Admin");
?>
<div class="row">
  <div class="col-md-3 col-6"><div class="small-box text-bg-primary"><div class="inner"><h3><?=$totalPengunjung;?></h3><p>Total Pengunjung Terdaftar</p></div></div></div>
  <div class="col-md-3 col-6"><div class="small-box text-bg-success"><div class="inner"><h3><?=$kHari;?></h3><p>Kunjungan Hari Ini</p></div></div></div>
  <div class="col-md-3 col-6"><div class="small-box text-bg-warning"><div class="inner"><h3><?=$kBulan;?></h3><p>Kunjungan Bulan Ini</p></div></div></div>
  <div class="col-md-3 col-6"><div class="small-box text-bg-danger"><div class="inner"><h3><?=$jamSibuk;?></h3><p>Jam Tersibuk</p></div></div></div>
</div>

<div class="row">
  <div class="col-lg-6">
    <div class="card mb-4">
      <div class="card-header"><h3 class="card-title">Kunjungan 7 Hari Terakhir</h3></div>
      <div class="card-body">
        <?php for ($i = 6; $i >= 0; $i--) {
          $t = date('Y-m-d', strtotime("-$i days")); $c = isset($harian[$t]) ? $harian[$t] : 0; ?>
          <div class="d-flex align-items-center mb-2">
            <div style="width:90px"><?=tgl($t);?></div>
            <div class="progress flex-grow-1" role="progressbar" aria-valuenow="<?=$c;?>" aria-valuemin="0" aria-valuemax="<?=$maxHari;?>">
              <div class="progress-bar" style="width: <?=round($c / $maxHari * 100);?>%"></div>
            </div>
            <div class="ms-2" style="width:30px"><?=$c;?></div>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card mb-4">
      <div class="card-header"><h3 class="card-title">Kunjungan per Jam (semua data)</h3></div>
      <div class="card-body">
        <?php for ($j = 6; $j <= 21; $j++) { $c = isset($jamMap[$j]) ? $jamMap[$j] : 0; ?>
          <div class="d-flex align-items-center mb-1">
            <div style="width:60px"><?=sprintf('%02d:00', $j);?></div>
            <div class="progress flex-grow-1" role="progressbar" aria-valuenow="<?=$c;?>" aria-valuemin="0" aria-valuemax="<?=max(1,$maxJam);?>">
              <div class="progress-bar bg-danger" style="width: <?=$maxJam ? round($c / $maxJam * 100) : 0;?>%"></div>
            </div>
            <div class="ms-2" style="width:30px"><?=$c;?></div>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>
</div>
<?php page_close(); ?>
