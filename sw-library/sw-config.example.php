<?php  @session_start(); error_reporting(0);
// -------------- Koneksi Database ------------
// Salin file ini menjadi sw-config.php lalu sesuaikan nilai di bawah.
$DB_HOST 	= 'localhost';
$DB_NAME 	= 'aplikasi_absensi_sekolah_siswa';
$DB_USER 	= 'root';
$DB_PASSWD  = '';
// -------------- Koneksi Database ------------
@define("DB_HOST", $DB_HOST);
@define("DB_NAME", $DB_NAME);
@define("DB_USER", $DB_USER);
@define("DB_PASSWD" , $DB_PASSWD);

$connection = NEW mysqli( $DB_HOST, $DB_USER, $DB_PASSWD, $DB_NAME );
if ($connection->connect_error){
	echo"<style>
			body{
				background:#000000;
				color:#ffffff;
			}
		</style>
			<h3 style='text-align:center;font-size:25px;line-height:30px;'>
			Koneksi database gagal<br>Silahkan cek kembali konfigurasi Database Anda<br>".mysqli_connect_error();
	exit();
} else {
	$query_site  = "SELECT * FROM setting LIMIT 1";
	$result_site = $connection->query($query_site);
	$row_site    = $result_site->fetch_assoc();
	extract($row_site);
	date_default_timezone_set(''.$row_site['timezone'].'');

	$query_api 		= "SELECT phone,token,domain_server,whatsapp_tipe,active FROM whatsapp_api WHERE active='Y' LIMIT 1";
	$result_api 	= $connection->query($query_api);
	if($result_api->num_rows > 0){
		$data_api_wa 		= $result_api->fetch_assoc();
		$whatsapp_tipe 		= strip_tags($data_api_wa['whatsapp_tipe']);
		$whatsapp_active 	= strip_tags($data_api_wa['active']);
		$link 				= $data_api_wa['domain_server'];
		$token 				= strip_tags($data_api_wa['token']);
		$secret_key			= 'GANTI_DENGAN_SECRET_KEY_ANDA';
		$sender 			= strip_tags($data_api_wa['phone']);
	}else{
		$whatsapp_tipe 		= 'N';
		$whatsapp_active 	= 'N';
	}
	
}

if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}



if (!function_exists('base_url')) {
	function base_url($atRoot = false, $atCore = false, $parse = false) {
		if (isset($_SERVER['HTTP_HOST'])) {
			$http = isset($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off' ? 'https' : 'http';
			$hostname = $_SERVER['HTTP_HOST'];
			$dir = str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);
			$core = preg_split('@/@', str_replace($_SERVER['DOCUMENT_ROOT'], '', realpath(dirname(__FILE__) ?: '')), -1, PREG_SPLIT_NO_EMPTY);
			$core = $core[0] ?? '';
			$tmplt = $atRoot ? ($atCore ? "%s://%s/%s/" : "%s://%s/") : ($atCore ? "%s://%s/%s/" : "%s://%s%s");
			$end = $atRoot ? ($atCore ? $core : $hostname) : ($atCore ? $core : $dir);
			$base_url = sprintf($tmplt, $http, $hostname, $end);
		} else {
			$base_url = 'http://localhost/';
		}
		if ($parse) {
			$base_url = parse_url($base_url);
			if (isset($base_url['path']) && $base_url['path'] === '/') {
				$base_url['path'] = '';
			}
		}
		return $base_url;
	}
}
$base_url = base_url();?>
