<?php session_start();
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}
else{
require_once'../../../sw-library/sw-config.php';
include('../../../sw-library/sw-function.php');
require_once'../../login/user.php';
include('../../../sw-library/PHPMailer/PHPMailerAutoload.php');

$iB 			       = getBrowser();
$browser 		     = $iB['name'].' '.$iB['version'];
$ip 		         = $_SERVER['REMOTE_ADDR'];
$time_online     = time();

    $max_size = 5000000; //5MB
    $allowed_ext = array('jpg','jpeg','gif', 'png');
    $uploadPath       = '../../../sw-content/avatar/';
    
    function resizeImage($resourceType,$image_width,$image_height){
      $resizeWidth = 500;
      $resizeHeight = ($image_height/$image_width)*$resizeWidth;
      $imageLayer = imagecreatetruecolor($resizeWidth,$resizeHeight);
      imagecopyresampled($imageLayer,$resourceType,0,0,0,0,$resizeWidth,$resizeHeight, $image_width,$image_height);
      return $imageLayer;
    }

switch (@$_GET['action']){
/** Kenaikan Update */
case'kenaikan':
$error = array();

  if (empty($_POST['active'])) {
    $error[] = 'Status Siswa harus dipilih';
  } else {
    $active = anti_injection($_POST['active']);
  }

  if (empty($_POST['kelas'])) {
    $error[] = 'Kelas harus dipilih';
  } else {
    $kelas = anti_injection($_POST['kelas']);
  }

  $idArr = $_POST['id'];

if (empty($error)) {
  foreach($idArr as $id){ 
    $update="UPDATE user SET kelas='$kelas', active='$active' WHERE user_id='$id'";
    $connection->query($update);
  }
  echo 'success';
}else{
    foreach ($error as $key => $values) {            
      echo"$values\n";
    }
}


/* --------------- Delete ------------*/
break;
case 'delete':
        $id       = anti_injection(epm_decode($_POST['id']));
        /* Script Delete Foto Lama dan Qr Code ------------*/
        $query ="SELECT avatar from user where user_id='$id'";
        $result = $connection->query($query);
        if($result->num_rows > 0){
          $row = $result->fetch_assoc();
            /** Delete Avatar */
            $avatar_delete = strip_tags($row['avatar']);
            $tmpfile_aavatar = "../../../sw-content/avatar/".$avatar_delete;
              if(file_exists("../../../sw-content/avatar/$avatar_delete")){
                 if($avatar_delete==='avatar.jpg'){
                  /**avatar default tidak kehapus */
                 }else{
                  /** avatar udah diubah maka hapus */
                  unlink ($tmpfile_avatar); 
                 }
              }
              
          }
    /* Script Delete Data ------------*/
      $deleted  = "DELETE FROM user WHERE user_id='$id'";
      if($connection->query($deleted) === true) {
          echo'success';
        } else { 
          //tidak berhasil
          echo'Data tidak berhasil dihapus.!';
          die($connection->error.__LINE__);
      }

break;
}}