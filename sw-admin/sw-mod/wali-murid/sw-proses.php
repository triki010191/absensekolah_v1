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

$iB 			       = getBrowser();
$browser 		     = $iB['name'].' '.$iB['version'];
$ip 		         = $_SERVER['REMOTE_ADDR'];
$time_online     = time();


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




/* ---------- ADD  ---------- */
break;
case 'add':
  $error = array();

    if (empty($_POST['nama_lengkap'])) {
        $error[] = 'Nama Lengkap tidak boleh kosong';
      } else {
        $nama_lengkap = mysqli_real_escape_string($connection, $_POST['nama_lengkap']);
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


    if (empty($_POST['password'])) {
      $error[] = 'Password tidak boleh kosong';
    } else {
      $password = anti_injection($_POST['password']);
      $password = password_hash($password,PASSWORD_DEFAULT);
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

    if (empty($_POST['user_id'])) {
      $error[] = 'Siswa tidak boleh kosong';
    } else {
      $user_id = anti_injection($_POST['user_id']);
    }

    if (empty($_POST['telp'])) {
      $error[] = 'Telp tidak boleh kosong';
    } else {
      $telp = anti_injection($_POST['telp']);
    }

    if (empty($_POST['alamat'])) {
      $error[] = 'Alamat tidak boleh kosong';
    } else {
      $alamat = anti_injection($_POST['alamat']);
    }

  if (empty($error)) {
        $add ="INSERT INTO orangtua(nama_lengkap,
                    email,
                    username,
                    password,
                    tempat_lahir,
                    tanggal_lahir,
                    jenis_kelamin,
                    telp,
                    kelas,
                    user_id,
                    alamat,
                    avatar,
                    tanggal_registrasi,
                    tanggal_login,
                    time,
                    ip,
                    browser,
                    status) values('$nama_lengkap',
                    '$email',
                    '$username',
                    '$password',
                    '$tempat_lahir',
                    '$tanggal_lahir',
                    '$jenis_kelamin',
                    '$telp',
                    '$kelas',
                    '$user_id',
                    '$alamat',
                    'avatar.jpg',
                    '$date',
                    '$date',
                    '$time',
                    '$ip',
                    '$browser',
                    'Offline')";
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


/* -------------- Update ----------*/
break;
case 'update':
$error = array();
    if (empty($_POST['id'])) {
      $error[] = 'ID tidak ditemukan';
    } else {
      $id = anti_injection(epm_decode($_POST['id']));
    }

    if (empty($_POST['nama_lengkap'])) {
      $error[] = 'Nama Lengkap tidak boleh kosong';
    } else {
      $nama_lengkap = mysqli_real_escape_string($connection, $_POST['nama_lengkap']);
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


    if (empty($_POST['kelas'])) {
      $error[] = 'Kelas tidak boleh kosong';
    } else {
      $kelas = anti_injection($_POST['kelas']);
    }

    if (empty($_POST['user_id'])) {
      $error[] = 'Siswa tidak boleh kosong';
    } else {
      $user_id = anti_injection($_POST['user_id']);
    }

    if (empty($_POST['telp'])) {
      $error[] = 'Telp tidak boleh kosong';
    } else {
      $telp = anti_injection($_POST['telp']);
    }

    if (empty($_POST['alamat'])) {
      $error[] = 'Alamat tidak boleh kosong';
    } else {
      $alamat = anti_injection($_POST['alamat']);
    }


  if (empty($error)) {
    $update="UPDATE orangtua SET nama_lengkap='$nama_lengkap',
            email='$email',
            tempat_lahir='$tempat_lahir',
            tanggal_lahir='$tanggal_lahir',
            jenis_kelamin='$jenis_kelamin',
            telp='$telp',
            kelas='$kelas',
            user_id='$user_id',
            alamat='$alamat' WHERE orangtua_id='$id'"; 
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



/*------------ Forgot/Resset Password -----------*/
break;
case 'forgot':
require_once '../../../sw-library/PHPMailer/Exception.php';
require_once '../../../sw-library/PHPMailer/PHPMailer.php';
require_once '../../../sw-library/PHPMailer/SMTP.php';

$error = array();
  if (empty($_POST['id'])) {
      $error[] = 'ID tidak ditemukan, Silahkan coba kembali';
    } else {
      $id       = anti_injection(epm_decode($_POST['id']));
  }

  $password = '123456';
  $password = password_hash($password,PASSWORD_DEFAULT);
  
    $query_user="SELECT nama_lengkap,email  FROM orangtua WHERE orangtua_id='$id'";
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
          $mail->Port = 587; 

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
	      }

  if(empty($error)){
      $update="UPDATE orangtua SET password='$password' WHERE orangtua_id='$id'";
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



/* --------------- Delete ------------*/
break;
case 'delete':
      $id       = anti_injection(epm_decode($_POST['id']));
    /* Script Delete Data ------------*/
      $deleted  = "DELETE FROM orangtua WHERE orangtua_id='$id'";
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
// Allowed mime types
$csvMimes = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');

if(!empty($_FILES['files']['name']) && in_array($_FILES['files']['type'], $csvMimes)){
        // If the file is uploaded
        if(is_uploaded_file($_FILES['files']['tmp_name'])){
            // Open uploaded CSV file with read-only mode
            $csvFile = fopen($_FILES['files']['tmp_name'], 'r');
    
            // Skip the first line
            fgetcsv($csvFile);
            
            // Parse data from CSV file line by line
            while(($line = fgetcsv($csvFile)) !== FALSE){
                // Get row data -------- //
                $nama_lengkap     = mysqli_real_escape_string($connection,$line[0]);
                $email            = anti_injection($line[2]);
                $username         = anti_injection($line[3]);
                $password         = anti_injection($line[4]);
                $password         = password_hash($password,PASSWORD_DEFAULT);
                $tempat_lahir     = anti_injection($line[5]);
                $tanggal_lahir    = date('Y-m-d', strtotime($line[6]));
                $jenis_kelamin    = anti_injection($line[7]);
                $telp             = anti_injection($line[8]);
                $alamat           = anti_injection($line[9]);

              // Check berdasa  ID
              $query  = "SELECT orangtua_id FROM orangtua WHERE email='$email' AND username='$username'";
              $result = $connection->query($query);
              if($result->num_rows > 0){
                  $row = $result->fetch_assoc();
                // Update member data in the database
                $update="UPDATE orangtua SET 
                        nama_lengkap='$nama_lengkap',
                        email='$email',
                        tempat_lahir='$tempat_lahir',
                        tanggal_lahir='$tanggal_lahir',
                        jenis_kelamin='$jenis_kelamin',
                        telp='$telp',
                        alamat='$alamat', WHERE email='$email'"; 
                }else{
                  
                // Insert  data in the database
                  $add ="INSERT INTO orangtua(
                          nama_lengkap,
                          email,
                          username,
                          password,
                          tempat_lahir,
                          tanggal_lahir,
                          jenis_kelamin,
                          telp,
                          kelas,
                          user_id,
                          alamat,
                          avatar,
                          tanggal_registrasi,
                          tanggal_login,
                          time,
                          ip,
                          browser,
                          status) values('$nama_lengkap',
                            '$email',
                            '$username',
                            '$password',
                            '$tempat_lahir',
                            '$tanggal_lahir',
                            '$jenis_kelamin',
                            '$telp',
                            '0', /** Kelas */
                            '0', /** Siswa */
                            '$alamat',
                            'avatar.jpg',
                            '$date',
                            '$date',
                            '$time',
                            '$ip',
                            '$browser',
                            'Offline')";
                    if($connection->query($add) === false) {
                        echo'Data Wali Tidak dapat di Import!';
                        die($connection->error.__LINE__); 
                    }else{
                        //echo'success';
                    }
                }
            }
            
            // Close opened CSV file
            fclose($csvFile);
           echo'success';
        }else{
            echo'Data Wali tidak berhasil di import!';
        }
    }else{
          echo'File tidak sesuai format, Upload file CSV.!';

    }

break;
}}