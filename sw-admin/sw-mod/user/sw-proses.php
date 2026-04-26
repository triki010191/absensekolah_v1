<?php use PHPMailer\PHPMailer\PHPMailer;
      use PHPMailer\PHPMailer\Exception;
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}
else{
require_once'../../../sw-library/sw-config.php';
require_once'../../../sw-library/sw-function.php';
require_once'../../login/user.php';
require_once'../../../sw-library/PHPMailer/Exception.php';
require_once'../../../sw-library/PHPMailer/PHPMailer.php';
require_once'../../../sw-library/PHPMailer/SMTP.php';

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
/* ---------- ADD  ---------- */
case 'add':
  $error = array();

    if (empty($_POST['nisn'])) {
      $error[] = 'NISN tidak boleh kosong';
    } else {
      $nisn = anti_injection($_POST['nisn']);
    }

    if (empty($_POST['rfid'])) {
      $rfid ='';
    } else {
      $rfid = anti_injection($_POST['rfid']);
    }

    if (empty($_POST['nama_lengkap'])) {
        $error[] = 'Nama Lengkap tidak boleh kosong';
      } else {
        $nama_lengkap = mysqli_real_escape_string($connection,$_POST['nama_lengkap']);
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

    if (empty($_POST['password'])) {
      $error[] = 'Password tidak boleh kosong';
    } else {
      $password = anti_injection($_POST['password']);
      $password = password_hash($password,PASSWORD_DEFAULT);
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

if (empty($_FILES['foto']['name'])){
  if (empty($error)) {
        $query_user   ="SELECT max(user_id) as kode_max FROM user";
        $result_user  = $connection->query($query_user);
        $row_user     = $result_user->fetch_assoc();
        $user_id      = $row_user['kode_max'];
        

        $add ="INSERT INTO user(
                    nisn,
                    rfid,
                    email,
                    password,
                    nama_lengkap,
                    tempat_lahir,
                    tanggal_lahir,
                    jenis_kelamin,
                    kelas,
                    lokasi,
                    alamat,
                    telp,
                    avatar,
                    tanggal_registrasi,
                    tanggal_login,
                    time,
                    ip,
                    browser,
                    status,
                    active) values(
                    '$nisn',
                    '$rfid',
                    '$email',
                    '$password',
                    '$nama_lengkap',
                    '$tempat_lahir',
                    '$tanggal_lahir',
                    '$jenis_kelamin',
                    '$kelas',
                    '$lokasi',
                    '$alamat',
                    '$telp',
                    'avatar.jpg',
                    '$date $time',
                    '$date $time',
                    '$timein',
                    '$ip',
                    '$browser',
                    'Offline',
                    'Y')";
        if($connection->query($add) === false) { 
              die($connection->error.__LINE__); 
              echo'Data tidak berhasil disimpan!';
          } else{
              echo'success';
          }
        }
      else{           
          foreach ($error as $key => $values) {            
            echo"$values\n";
          }
      }

}else{

  $file_name        = $_FILES['foto']['name'];
  $fileExt          = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
  $file_size        = $_FILES['foto']['size'];
  $file_tmp         = $_FILES['foto']['tmp_name'];
      
  if(in_array($fileExt, $allowed_ext) === true){
    if ($file_size <= $max_size) {

  $sourceProperties = getimagesize($file_tmp);
  $uploadImageType  = $sourceProperties[2];
  $sourceImageWidth = $sourceProperties[0];
  $sourceImageHeight = $sourceProperties[1];
  
  $resizeFileName  = seo_title($file_name);
  $foto            = ''.$resizeFileName.'.'.$fileExt.'';

  $add ="INSERT INTO user(
                    nisn,
                    rfid,
                    email,
                    password,
                    nama_lengkap,
                    tempat_lahir,
                    tanggal_lahir,
                    jenis_kelamin,
                    kelas,
                    lokasi,
                    alamat,
                    telp,
                    avatar,
                    tanggal_registrasi,
                    tanggal_login,
                    time,
                    ip,
                    browser,
                    status,
                    active) values(
                    '$nisn',
                    '$rfid',
                    '$email',
                    '$password',
                    '$nama_lengkap',
                    '$tempat_lahir',
                    '$tanggal_lahir',
                    '$jenis_kelamin',
                    '$kelas',
                    '$lokasi',
                    '$alamat',
                    '$telp',
                    '$foto',
                    '$date $time',
                    '$date $time',
                    '$timein',
                    '$ip',
                    '$browser',
                    'Offline',
                    'Y')";
    
        if($connection->query($add) === false) { 
              die($connection->error.__LINE__); 
              echo'Data tidak berhasil disimpan!';
          } else{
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
      }else{
        echo 'Foto terlalu besar Maksimal Size 5MB.!';
      }
      }else{
        echo'Gambar/Foto yang di unggah tidak sesuai dengan format, Berkas harus berformat JPG,JPEG,GIF..!';
      }
    
}


/* -------------- Update ----------*/
break;
case 'update':
$error = array();
    if (empty($_POST['id'])) {
      $error[] = 'ID tidak ditemukan';
    } else {
      $id = anti_injection(epm_decode($_POST['id']));
    }

    if (empty($_POST['nisn'])) {
      $error[] = 'NISN tidak boleh kosong';
    } else {
      $nisn = anti_injection($_POST['nisn']);
    }

    if (empty($_POST['rfid'])) {
      $rfid ='';
    } else {
      $rfid = anti_injection($_POST['rfid']);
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


if (empty($_FILES['foto']['name'])){
  if (empty($error)) {
    $update="UPDATE user SET rfid='$rfid',
            nisn='$nisn',
            email='$email',
            nama_lengkap='$nama_lengkap',
            tempat_lahir='$tempat_lahir',
            tanggal_lahir='$tanggal_lahir',
            jenis_kelamin='$jenis_kelamin',
            kelas='$kelas',
            lokasi='$lokasi',
            alamat='$alamat',
            telp='$telp' WHERE user_id='$id'"; 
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


}else{
  $file_name        = $_FILES['foto']['name'];
  $fileExt          = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
  $file_size        = $_FILES['foto']['size'];
  $file_tmp         = $_FILES['foto']['tmp_name'];
      
  if(in_array($fileExt, $allowed_ext) === true){
    if ($file_size <= $max_size) {

  $sourceProperties = getimagesize($file_tmp);
  $uploadImageType  = $sourceProperties[2];
  $sourceImageWidth = $sourceProperties[0];
  $sourceImageHeight = $sourceProperties[1];
  
      $resizeFileName  = seo_title($file_name);
      $foto            = ''.$resizeFileName.'.'.$fileExt.'';
  
      $update="UPDATE user SET nisn='$nisn',
            rfid='$rfid',
            email='$email',
            nama_lengkap='$nama_lengkap',
            tempat_lahir='$tempat_lahir',
            tanggal_lahir='$tanggal_lahir',
            jenis_kelamin='$jenis_kelamin',
            kelas='$kelas',
            lokasi='$lokasi',
            alamat='$alamat',
            telp='$telp',
            avatar='$foto' WHERE user_id='$id'";
            
        if($connection->query($update) === false) { 
            die($connection->error.__LINE__); 
            echo'Data tidak berhasil disimpan!';
        } else{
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
    }else{
      echo 'Foto terlalu besar Maksimal Size 5MB.!';
    }
    }else{
      echo'Gambar/Foto yang di unggah tidak sesuai dengan format, Berkas harus berformat JPG,JPEG,GIF..!';
    }
}



/*------------ Forgot/Resset Password -----------*/
break;
case 'forgot':
$error = array();
  if (empty($_POST['id'])) {
      $error[] = 'ID tidak ditemukan, Silahkan coba kembali';
    } else {
      $id       = anti_injection(epm_decode($_POST['id']));
  }

  $password = '123456';
  $password = password_hash($password,PASSWORD_DEFAULT);
  
    $query_user="SELECT nama_lengkap,email from user WHERE user_id='$id'";
    $result_user= $connection->query($query_user);
		if($result_user ->num_rows >0){
		  $row_user = $result_user->fetch_assoc();
        
      // Konfigurasi SMTP
	      if($gmail_active =='Y'){
	        $mail = new PHPMailer;
	        $mail->isSMTP();
	        $mail->Host = $gmail_host;
	        $mail->Username = $gmail_username; // Email Pengirim
	        $mail->Password = $gmail_password; // Isikan dengan Password email pengirim
	        $mail->Port = $gmail_port;
	        $mail->SMTPAuth = true;
	        $mail->SMTPSecure = 'ssl';
	        //$mail->SMTPDebug = 2; // Aktifkan untuk melakukan debugging

	        $mail->setFrom($gmail_username, $site_name);  //Email Pengirim
	        $mail->addAddress($row_user['email'], $row_user['nama_lengkap']); // Email Penerima

	        $mail->isHTML(true); // Aktifkan jika isi emailnya berupa html
	        // Subjek email
	        $mail->Subject = 'Resset password Baru | '.$site_name.'';

	        $mailContent = '<h1>'.$site_name.'</h1><br>
	            <h3>Halo, '.$row_user['nama_lengkap'].'</h3><br>
	            <p>Selamat akun anda berahsil kami reset ulang, silahkan login dengan password baru dibawah ini<br>
	            Email : '.$row_user['email'].'
	            <b>Password Baru Anda : 123456</b><br>
	            IP : '.$ip.'<br>Browser : '.$browser.'<br><br><br><br>
	            Harap simpan baik-baik akun Anda.<br><br>
	            Hormat Kami,<br>'.$site_name.'<br>Email otomatis, Mohon tidak membalas email ini</p>';
	        $mail->Body = $mailContent;
	        //$mail->AddEmbeddedImage(''.$site_name.'', '../../../sw-content/'.$site_logo.''); //Logo 
	      }

  if(empty($error)){
      $update="UPDATE user SET password='$password' WHERE user_id='$id'";
        if($connection->query($update) === false) { 
          die($connection->error.__LINE__); 
          echo'Sepertinya Sistem Kami sedang error!';
        } else{
          echo'success';
          if($gmail_active =='Y'){
            if($mail->send()){
              //echo 'Pesan telah terkirim';
            }else{
              echo 'Mailer Error: Send email hanya bekerja saat online';
            }
          }
        }
      }else{
        echo'Akun Anda tidak ditemukan, silahkan cek kembali.!';
      }
    }else{           
        foreach ($error as $key => $values) {            
          echo $values;
        }
    }



/** Setactive user */
break;
case 'active':
  $id = htmlentities($_POST['id']);
  $active = htmlentities($_POST['active']);
  $update="UPDATE user SET active='$active' WHERE user_id='$id'";
  if($connection->query($update) === false) { 
    echo 'error';
    die($connection->error.__LINE__); 
  }
  else{
    echo'success';
  }


/** Kenaikan Update */
break;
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

/* ----- Import -------*/
break;
case 'import':
include '../../../sw-library/excel_reader2.php';

if (isset($_FILES['file_excel']['tmp_name'])) {
  $file = $_FILES['file_excel']['tmp_name'];

  // Baca file Excel
  $data = new Spreadsheet_Excel_Reader($file, false);
  // Ambil jumlah baris
  $jumlah_baris = $data->rowcount($sheet_index = 0);
// jumlah default data yang berhasil di import
  $berhasil = 0;

    for ($i=2; $i<=$jumlah_baris; $i++){
      $nisn           = htmlspecialchars($data->val($i, 1), ENT_QUOTES, 'UTF-8');
      $rfid           = htmlspecialchars($data->val($i, 2), ENT_QUOTES, 'UTF-8');
      $email          = htmlspecialchars($data->val($i, 3), ENT_QUOTES, 'UTF-8');
      $password       = htmlspecialchars($data->val($i, 4), ENT_QUOTES, 'UTF-8');
      $password       = password_hash($password,PASSWORD_DEFAULT);
      $nama_lengkap   = htmlspecialchars($data->val($i, 5), ENT_QUOTES, 'UTF-8');
      $tempat_lahir   = htmlspecialchars($data->val($i, 6), ENT_QUOTES, 'UTF-8');
      $jenis_kelamin  = htmlspecialchars($data->val($i, 7), ENT_QUOTES, 'UTF-8');
      $kelas          = htmlspecialchars($data->val($i, 8), ENT_QUOTES, 'UTF-8');
      $lokasi         = htmlspecialchars($data->val($i, 9), ENT_QUOTES, 'UTF-8');
      $alamat         = htmlspecialchars($data->val($i, 10), ENT_QUOTES, 'UTF-8');
      $telp           = htmlspecialchars($data->val($i, 11), ENT_QUOTES, 'UTF-8');

      if($nisn != ""){
          // Check berdasarkan nisn dan email
          $query  = "SELECT user_id FROM user WHERE nisn='$nisn' AND email='$email'";
          $result = $connection->query($query);
          if($result->num_rows > 0){
              $row = $result->fetch_assoc();
            // Update member data in the database

              $update="UPDATE user SET nisn='$nisn',
                    email='$email',
                    password='$password',
                    nama_lengkap='$nama_lengkap',
                    tempat_lahir='$tempat_lahir',
                    jenis_kelamin='$jenis_kelamin',
                    kelas='$kelas',
                    lokasi='$lokasi',
                    alamat='$alamat',
                    telp='$telp' WHERE nisn='$nisn' AND email='$email'";
                if($connection->query($update) === false) {
                  die($connection->error.__LINE__); 
                  echo 'Data Siswa Tidak dapat diimport!';
                } else   {
                  //echo'success';
                }
            }else{
            // Insert  data in the database
                $add ="INSERT INTO user(
                      nisn,
                      rfid,
                      email,
                      password,
                      nama_lengkap,
                      tempat_lahir,
                      tanggal_lahir,
                      jenis_kelamin,
                      kelas,
                      lokasi,
                      alamat,
                      telp,
                      avatar,
                      tanggal_registrasi,
                      tanggal_login,
                      time,
                      ip,
                      browser,
                      status,
                      active) values('$nisn',
                        '$rfid',
                        '$email',
                        '$password',
                        '$nama_lengkap',
                        '$tempat_lahir',
                        '$date',
                        '$jenis_kelamin',
                        '$kelas',
                        '$lokasi',
                        '$alamat',
                        '$telp',
                        'avatar.jpg',
                        '$date $time',
                        '$date $time',
                        '$timein',
                        '$ip',
                        '$browser',
                        'Offline',
                        'Y')";
                if($connection->query($add) === false) {
                  die($connection->error.__LINE__); 
                  echo 'Tidak data disimpan!';
                }else{
                  //success
                }
          }
      }
      $berhasil++; 
    }
    echo'success';
}

break;
}}