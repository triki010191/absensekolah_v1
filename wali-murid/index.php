<?php ob_start(); session_start();
  include_once '../sw-library/sw-config.php';
  include_once '../sw-library/sw-function.php';
  ob_start("minify_html");
  $website_url        = $row_site['site_url'];
  $website_name       = $row_site['site_name'];
  $website_phone      = $row_site['site_phone'];
  $website_addres     = $row_site['site_address'];
  $website_logo       = $row_site['site_logo'];
  $website_email      = $row_site['site_email'];

  if(isset($_COOKIE['wali'])){
    require_once './module/oauth/user.php';
    $query_siswa ="SELECT nama_lengkap FROM user WHERE user_id='$data_user[user_id]'";
    $result_siswa = $connection->query($query_siswa);
    if($result_siswa->num_rows > 0){
        $data_siswa = $result_siswa->fetch_assoc();
        $siswa = strip_tags($data_siswa['nama_lengkap']);
    }else{
        $siswa = 'Siswa belum dipilih';
    }
  }else{
    header('location:../');
  }
  
$mod = "home";
if(!empty($_GET['mod'])){
  $mod = htmlentities($_GET['mod']);
}
else {$mod ='home';}

if(file_exists("module/$mod/$mod.php")){
    require_once("module/$mod/$mod.php");
}else{
   echo'404';
}



?>