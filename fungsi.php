<?php
// Fungsi bantu tampilan & keamanan. CRUD tetap lewat class Database (config.php).

// escape output HTML (cegah XSS)
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// escape nilai sebelum dipakai di Database::save() yang menyambung string SQL
function q($s){ return addslashes(trim((string)$s)); }

// pindah halaman (header() tidak bisa dipakai karena HTML sudah tampil)
function pindah($url){
  echo "<script>window.location.href='".$url."';</script>";
  exit;
}

function flash($pesan,$tipe='success'){ $_SESSION['flash']=[$pesan,$tipe]; }

function tampil_flash(){
  if(isset($_SESSION['flash'])){
    list($p,$t)=$_SESSION['flash'];
    echo '<div class="alert alert-'.$t.' alert-dismissible fade show" role="alert">'.h($p).
         '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>';
    unset($_SESSION['flash']);
  }
}

function tgl($waktu){ return date('d-m-Y', strtotime($waktu)); }
function jam($waktu){ return date('H:i', strtotime($waktu)); }

// pembuka halaman: header judul + breadcrumb + container
function page_open($judul){
  echo '<main class="app-main">
  <div class="app-content-header"><div class="container-fluid"><div class="row">
    <div class="col-sm-6"><h1 class="mb-0 fs-3">'.h($judul).'</h1></div>
    <div class="col-sm-6"><ol class="breadcrumb float-sm-end">
      <li class="breadcrumb-item"><a href="./">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">'.h($judul).'</li>
    </ol></div>
  </div></div></div>
  <div class="app-content"><div class="container-fluid">';
  tampil_flash();
}
function page_close(){ echo '</div></div></main>'; }
