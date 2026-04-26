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

  if(isset($_COOKIE['user'])){
    require_once './module/oauth/user.php';
    $query_lokasi ="SELECT lokasi_nama,lokasi_alamat FROM lokasi WHERE lokasi_id='$data_user[lokasi]'";
    $result_lokasi = $connection->query($query_lokasi);
    if ($result_lokasi->num_rows > 0){
      $data_lokasi = $result_lokasi->fetch_assoc();
      $lokasi =''.strip_tags($data_lokasi['lokasi_nama'].' : '.$data_lokasi['lokasi_alamat']).'';
    }else{
      $lokasi ='-';
    }

    $query_absen = "SELECT absen_in,absen_out FROM absen WHERE tanggal='$date' AND user_id='$data_user[user_id]'";
    $result_absen  = $connection->query($query_absen);
    if($result_absen->num_rows > 0){
      $response = array();
      $response["data"] = array();
      while ($data_absen = $result_absen->fetch_assoc()){
        $data_row['absen_in'] = $data_absen['absen_in'];
        $data_row['absen_out'] = $data_absen['absen_out'];
        array_push($response['data'], $data_row);
      }
        $response = json_encode($response);
        $data = json_decode($response, true);
        $result_absen = $result_absen->num_rows;
    }else{
        $response ="tidak ada data";
        $result_absen ='';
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