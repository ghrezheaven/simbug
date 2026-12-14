<?php
$p = isset($_GET['page']) ? $_GET['page'] : '';

switch ($p) {
	case 'riwayat':
		require_once 'riwayat.php';
		break;
	default:
		require_once 'dashboard.php';
		break;
}
