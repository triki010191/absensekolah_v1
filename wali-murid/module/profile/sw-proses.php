<?php
require_once'../../../sw-library/sw-config.php';
require_once'../../../sw-library/sw-function.php';
require_once'../../../sw-library/csrf.php';
require_once'../../module/oauth/user.php';

$iB 			       = getBrowser();
$browser 		     = $iB['name'].' '.$iB['version'];
$ip 		         = $_SERVER['REMOTE_ADDR'];
$time_online     = time();

$max_size     = 5000000; //5MB
$allowed_ext  = array('jpg','jpeg','gif', 'png');
$uploadPath   = '../../../sw-content/avatar/';

function resizeImage($resourceType,$image_width,$image_height){
  $resizeWidth = 500;
  $resizeHeight = ($image_height/$image_width)*$resizeWidth;
  $imageLayer = imagecreatetruecolor($resizeWidth,$resizeHeight);
  imagecopyresampled($imageLayer,$resourceType,0,0,0,0,$resizeWidth,$resizeHeight, $image_width,$image_height);
  return $imageLayer;
}

switch (@$_GET['action']){
case 'dropdown':
  if (empty($_POST['kelas'])) {
    $kelas = '';
  } else {
    $kelas = anti_injection($_POST['kelas']);
  }

$query_siswa = "SELECT user_id,nama_lengkap FROM user WHERE kelas='$kelas'";
$result_siswa = $connection->query($query_siswa);
if($result_siswa->num_rows > 0) {
  while($data_siswa = $result_siswa->fetch_assoc()){
    echo'<option value="'.$data_siswa['user_id'].'">'.strip_tags($data_siswa['nama_lengkap']).'</option>';
  }
}else{
  echo'<option value="">Data tidak ditemukan</option>';
}

break;
case 'profile':
$error = array();

    if (empty($_POST['nama_lengkap'])) {
        $error[] = 'Nama Lengkap tidak boleh kosong';
      } else {
        $nama_lengkap = anti_injection($_POST['nama_lengkap']);
    }

    if (empty($_POST['email'])) {
      $error[] = 'Email tidak boleh kosong';
    } else {
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
          $error[] = "Email yang Anda masukan tidak valid"; 
        }else{
          $email = htmlentities(strip_tags($_POST['email']));
        }
    }


    if (empty($_POST['username'])) {
      $error[] = 'Username tidak boleh kosong';
    } else {
      $username = anti_injection($_POST['username']);
    }


    if (empty($_POST['tempat_lahir'])) {
      $error[] = 'Tempat Lahir tidak boleh kosong';
    } else {
      $tempat_lahir = anti_injection($_POST['tempat_lahir']);
    }

    if (empty($_POST['tanggal_lahir'])) {
        $error[] = 'Tanggal Lahir tidak boleh kosong';
      } else {
        $tanggal_lahir = date('Y-m-d', strtotime($_POST['tanggal_lahir']));
    }

    if (empty($_POST['jenis_kelamin'])) {
      $error[] = 'Jenis Kelamin tidak boleh kosong';
    } else {
      $jenis_kelamin = anti_injection($_POST['jenis_kelamin']);
    }
    if (empty($_POST['telp'])) {
      $error[] = 'No. Telp tidak boleh kosong';
    } else {
      $telp = anti_injection($_POST['telp']);
    }


    if (empty($_POST['kelas'])) {
      $error[] = 'Kelas tidak boleh kosong';
    } else {
      $kelas = anti_injection($_POST['kelas']);
    }

    if (empty($_POST['user_id'])) {
      $error[] = 'Kelas tidak boleh kosong';
    } else {
      $user_id = anti_injection($_POST['user_id']);
    }

    if (empty($_POST['alamat'])) {
      $error[] = 'Alamat Lengkap tidak boleh kosong';
    } else {
      $alamat = anti_injection($_POST['alamat']);
    }


  if (empty($error)) {
    $update="UPDATE orangtua SET nama_lengkap='$nama_lengkap',
            email='$email',
            username='$username',
            tempat_lahir='$tempat_lahir',
            tanggal_lahir='$tanggal_lahir',
            jenis_kelamin='$jenis_kelamin',
            telp='$telp',
            kelas='$kelas',
            user_id='$user_id',
            alamat='$alamat' WHERE orangtua_id='$data_user[orangtua_id]'";  
    if($connection->query($update) === false) { 
        die($connection->error.__LINE__); 
        echo'Data tidak berhasil disimpan!';
    } else{
        echo'success';
    }}
  else{
    foreach ($error as $key => $values) {            
      echo"$values\n";
    }
  }
 

break;
case 'password':
$error = array();

    if (empty($_POST['email'])) {
      $error[] = 'Email tidak boleh kosong';
    } else {
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
          $error[] = "Email yang Anda masukan tidak valid"; 
        }else{
          $email = htmlentities(strip_tags($_POST['email']));
        }
    }

    if (empty($_POST['password_lama'])) {
      $error[] = 'Password lama tidak boleh kosong';
    } else {
      $password_lama = htmlentities(strip_tags($_POST['password_lama']));
    }

    if (empty($_POST['password_baru'])) {
      $error[] = 'Password baru tidak boleh kosong';
    } else {
      $password_baru = htmlentities(strip_tags($_POST['password_baru']));
      $password_baru = password_hash($password_baru,PASSWORD_DEFAULT);
    }
  
      
    if (empty($error)) {
      if(password_verify($password_lama,$data_user['password'])) {

        $update="UPDATE orangtua SET email='$email',
                password='$password_baru' WHERE orangtua_id='$data_user[orangtua_id]'";
        if($connection->query($update) === false) { 
            die($connection->error.__LINE__); 
            echo'Data tidak berhasil disimpan!';
        } else{
            echo'success';
        }
    }else{
      echo'Password lama yang Anda masukkan tidak sesuai!';
    }
  }else{
    foreach ($error as $key => $values) {            
      echo"$values\n";
    }
  }


break;
case 'avatar':
  $file_name        = $_FILES['avatar']['name'];
  $fileExt          = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
  $file_size        = $_FILES['avatar']['size'];
  $file_tmp         = $_FILES['avatar']['tmp_name'];

  if(in_array($fileExt, $allowed_ext) === true){
    if ($file_size <= $max_size) {
      $sourceProperties = getimagesize($file_tmp);
      $uploadImageType  = $sourceProperties[2];
      $sourceImageWidth = $sourceProperties[0];
      $sourceImageHeight = $sourceProperties[1];
      
      $resizeFileName  = seo_title($file_name);
      $foto            = ''.$resizeFileName.'.'.$fileExt.'';  
      /** Hapus Avatar yg lama */
      $query ="SELECT avatar FROM orangtua WHERE orangtua_id='$data_user[orangtua_id]'";
      $result = $connection->query($query);
        if($result->num_rows > 0){
          $row = $result->fetch_assoc();
            /** Delete Avatar */
              if(file_exists("../../../sw-content/avatar/".strip_tags($row['avatar'])."")){
                if(strip_tags($row['avatar'])=='avatar.jpg'){
                  /**avatar default tidak kehapus */
                }else{
                  /** avatar udah diubah maka hapus */
                  unlink("../../../sw-content/avatar/".strip_tags($row['avatar']).""); 
                }
              }  
          }
          
           $update ="UPDATE orangtua SET avatar='$foto' WHERE orangtua_id='$data_user[orangtua_id]'";
            if($connection->query($update) === false) { 
               echo'Poto Profil Anda tidak dapat disimpan, Silahkan coba ulangi beberapa saat lagi.!';
            } else   {
              echo'success';
                switch ($uploadImageType) {
                  case IMAGETYPE_JPEG:
                      $resourceType = imagecreatefromjpeg($file_tmp); 
                      $imageLayer = resizeImage($resourceType,$sourceImageWidth,$sourceImageHeight);
                      imagejpeg($imageLayer,$uploadPath."".$resizeFileName.'.'. $fileExt);
                      break;
          
                  case IMAGETYPE_GIF:
                      $resourceType = imagecreatefromgif($file_tmp); 
                      $imageLayer = resizeImage($resourceType,$sourceImageWidth,$sourceImageHeight);
                      imagegif($imageLayer,$uploadPath."".$resizeFileName.'.'. $fileExt);
                      break;
          
                  case IMAGETYPE_PNG:
                      $resourceType = imagecreatefrompng($file_tmp); 
                      $imageLayer = resizeImage($resourceType,$sourceImageWidth,$sourceImageHeight);
                      imagepng($imageLayer,$uploadPath."".$resizeFileName.'.'. $fileExt);
                      break;
          
                  default:
                      $imageProcess = 0;
                  break;
                }
            }
          }else{ // Jika Gambar melebihi size 
              echo'File terlalu besar maksimal files 5MB!';  
           }         
       }else{
          echo 'File yang di unggah tidak sesuai dengan format, File harus jpg, jpeg, gif, png!';
      }
 

break;
}