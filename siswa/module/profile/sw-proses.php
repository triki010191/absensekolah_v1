<?php
require_once'../../../sw-library/sw-config.php';
require_once'../../../sw-library/sw-function.php';
require_once'../../module/oauth/user.php';

$iB 			       = getBrowser();
$browser 		     = $iB['name'].' '.$iB['version'];
$ip 		         = $_SERVER['REMOTE_ADDR'];
$time_online     = time();

$max_size = 2000000; //2MB
$allowedMimes = ['image/jpeg', 'image/png', 'image/gif'];
$target_dir       = '../../../sw-content/avatar/';

if (!is_dir($target_dir)) {
  mkdir($target_dir, 0755, true);
}

function resizeImage($resourceType,$image_width,$image_height){
  $resizeWidth = 500;
  $resizeHeight = ($image_height/$image_width)*$resizeWidth;
  $imageLayer = imagecreatetruecolor($resizeWidth,$resizeHeight);
  imagecopyresampled($imageLayer,$resourceType,0,0,0,0,$resizeWidth,$resizeHeight, $image_width,$image_height);
  return $imageLayer;
}

switch (@$_GET['action']){
case 'profile':
$error = array();
    if (empty($_POST['nisn'])) {
      $error[] = 'NISN tidak boleh kosong';
    } else {
      $nisn = anti_injection($_POST['nisn']);
    }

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


    if (empty($_POST['lokasi'])) {
      $error[] = 'Lokasi Kerja tidak boleh kosong';
    } else {
      $lokasi = anti_injection($_POST['lokasi']);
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

    if (empty($_POST['kelas'])) {
      $error[] = 'Kelas tidak boleh kosong';
    } else {
      $kelas = anti_injection($_POST['kelas']);
    }


    if (empty($_POST['alamat'])) {
      $error[] = 'Alamat Lengkap tidak boleh kosong';
    } else {
      $alamat = anti_injection($_POST['alamat']);
    }

    if (empty($_POST['telp'])) {
      $error[] = 'No. Telp tidak boleh kosong';
    } else {
      $telp = anti_injection($_POST['telp']);
    }

  if (empty($error)) {
    $update="UPDATE user SET nisn='$nisn',
            email='$email',
            nama_lengkap='$nama_lengkap',
            tempat_lahir='$tempat_lahir',
            tanggal_lahir='$tanggal_lahir',
            jenis_kelamin='$jenis_kelamin',
            kelas='$kelas',
            lokasi='$lokasi',
            alamat='$alamat',
            telp='$telp' WHERE user_id='$data_user[user_id]'"; 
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

        $update="UPDATE user SET email='$email',
                password='$password_baru' WHERE user_id='$data_user[user_id]'"; 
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
  $error = array();
  
  if (empty($_FILES['file']['name'])){
    $error[] = 'Foto Avatar tidak boleh kosong';
  } else {
    $fileTmpPath = $_FILES["file"]["tmp_name"];
    $fileName = $_FILES["file"]["name"];
    $fileSize = $_FILES["file"]["size"];
    $imageFileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Validasi MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $fileTmpPath);
    finfo_close($finfo);
  }

  if (empty($error)){

    if (in_array($mime, $allowedMimes)) {
      if ($fileSize < 2000000) {

        $sourceProperties = getimagesize($fileTmpPath);
        $uploadImageType  = $sourceProperties[2];
        $sourceImageWidth = $sourceProperties[0];
        $sourceImageHeight = $sourceProperties[1];

        // Simpan file dengan nama acak
        $newFileName = 'avatar'.uniqid('', true) . '.' . $imageFileType;
        $target_file = $target_dir.$newFileName;

        $query_avatar ="SELECT avatar FROM user WHERE user_id='$data_user[user_id]'";
        $result_avatar = $connection->query($query_avatar);
        if($result_avatar->num_rows > 0){
          $data_avatar = $result_avatar->fetch_assoc();
          if(file_exists("../../../sw-content/avatar/".$data_avatar['avatar']."")){
            unlink ('../../../sw-content/avatar/'.$data_avatar['avatar'].'');
          }
        }

        $update="UPDATE user SET avatar='$newFileName' WHERE user_id='$data_user[user_id]'"; 
        if($connection->query($update) === false) { 
          echo'Sepertinya Sistem Kami sedang error!';
          die($connection->error.__LINE__); 
        } else{
          echo'success';

          switch ($uploadImageType) {
            case IMAGETYPE_JPEG:
                $resourceType = imagecreatefromjpeg($fileTmpPath); 
                $imageLayer = resizeImage($resourceType,$sourceImageWidth,$sourceImageHeight);
                imagejpeg($imageLayer,$target_file);
                break;
    
            case IMAGETYPE_GIF:
                $resourceType = imagecreatefromgif($fileTmpPath); 
                $imageLayer = resizeImage($resourceType,$sourceImageWidth,$sourceImageHeight);
                imagegif($imageLayer,$target_file);
                break;
    
            case IMAGETYPE_PNG:
                $resourceType = imagecreatefrompng($fileTmpPath); 
                $imageLayer = resizeImage($resourceType,$sourceImageWidth,$sourceImageHeight);
                imagepng($imageLayer,$target_file);
                break;
    
            default:
                $imageProcess = 0;
            break;
          }
        }
    }else{
      echo 'Foto yang Anda upload terlalu besar maksimal harus 2MB!';
    }

  }else{
    echo 'Foto yang dibolehkan harus format JPG, JPEG dan GIF!';
  }

  }else{
    foreach ($error as $key => $values) {            
      echo"$values\n";
    }
  }

break;
}