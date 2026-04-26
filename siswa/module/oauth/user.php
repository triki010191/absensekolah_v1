<?PHP if(empty($connection)){
  	echo'Koneksi tidak ditemukan';
} else {
$expired_cookie = time() + 60 * 60 * 24 * 30;

$user ='';
if(empty($_COOKIE['user'])){
	echo'Tidak ada Cokies dari user';
	setcookie("user", "", time()-3600);
    setcookie('user', '', 0, '/');
	exit();
}
else{
    if(!empty($_COOKIE['user'])){ $user	=  convert("decrypt", $_COOKIE['user']);}
	$query_user = "SELECT * FROM user WHERE active='Y' AND user_id='$user'";
    $result_user = $connection->query($query_user);
	if($result_user->num_rows > 0){
		$data_user     = $result_user->fetch_assoc();
		extract($data_user);
	}else{
		echo 'Tidak ada user yang Login';
		setcookie('user', '', 0, '/');
		setcookie("user", "", time()-$expired_cookie);
		exit();
		//session_destroy();*/
	}
}

}