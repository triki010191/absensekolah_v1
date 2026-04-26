<?PHP if(empty($connection)){
  	echo'Koneksi tidak ditemukan';
} else {
$expired_cookie = time() + 60 * 60 * 24 * 30;

$wali ='';
if(empty($_COOKIE['wali'])){
	echo'Tidak ada Cokies dari user';
	setcookie("wali", "", time()-3600);
    setcookie('wali', '', 0, '/');
	exit();
}
else{
    if(!empty($_COOKIE['wali'])){ $wali =  convert("decrypt", $_COOKIE['wali']);}
	$query_user = "SELECT * FROM orangtua WHERE orangtua_id='$wali'";
    $result_user = $connection->query($query_user);
	if($result_user->num_rows > 0){
		$data_user     = $result_user->fetch_assoc();
	}else{
		echo 'Tidak ada Wali Murid yang Login';
		setcookie('wali', '', 0, '/');
		setcookie("wali", "", time()-$expired_cookie);
		exit();
	}
}

}