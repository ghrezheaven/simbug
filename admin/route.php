<?php
$p = isset($_GET['page']) ? $_GET['page'] : '';

switch ($p) {
	case 'pengunjung':
		require_once 'pengunjung.php';
		break;
	case 'tambah-pengunjung':
	case 'edit-pengunjung':
		require_once 'form-pengunjung.php';
		break;
	case 'hapus-pengunjung':
		require_once 'delete-pengunjung.php';
		break;
	case 'kunjungan':
		require_once 'kunjungan.php';
		break;
	case 'hapus-kunjungan':
		require_once 'delete-kunjungan.php';
		break;
	default:
		require_once 'dashboard.php';
		break;
}
