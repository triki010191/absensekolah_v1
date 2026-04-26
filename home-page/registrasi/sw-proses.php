<?php
require_once'../../sw-library/sw-config.php';
require_once'../../sw-library/sw-function.php';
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

/** Registrasi  Siswa */

/** Siswa */
break;
case 'signup-siswa':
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

      if (empty($_POST['tempat_lahir'])) {
        $error[] = 'Tempat Lahir tidak boleh kosong';
      } else {
        $tempat_lahir = anti_injection($_POST['tempat_lahir']);
      }


      if (empty($_POST['telp'])) {
          $error[] = 'Telp tidak boleh kosong';
        } else {
          $telp = anti_injection($_POST['telp']);
      }

      if (empty($_POST['kelas'])) {
        $error[] = 'Kelas tidak boleh kosong';
      } else {
        $kelas = anti_injection($_POST['kelas']);
      }


      if (empty($_POST['lokasi'])) {
        $error[] = 'Lokasi tidak boleh kosong';
      } else {
        $lokasi = anti_injection($_POST['lokasi']);
    }

  
      if (empty($_POST['confirm_password'])) {
        $error[] = 'Konfirmasi Password tidak boleh kosong';
      } else {
        $confirm_password = htmlentities(strip_tags($_POST['confirm_password']));
      }
  
      if (empty($_POST['password'])) {
        $error[] = 'Password tidak boleh kosong';
      } else {
        $password = htmlentities(strip_tags($_POST['password']));
      }
      
    if (empty($error)) {
  
    $query="SELECT email from user where email='$email'";
    $result= $connection->query($query) or die($connection->error.__LINE__);
    if(!$result ->num_rows >0){
  
        if($password == $confirm_password){
          $password = password_hash($password,PASSWORD_DEFAULT);
          
            $add ="INSERT INTO user(nisn,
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
                      '0',
                      '$email',
                      '$password',
                      '$nama_lengkap',
                      '$tempat_lahir',
                      '$date', /* Tanggal lahir */
                      '', /* Jenis Kelamin */
                      '$kelas',
                      '$lokasi',
                      '', /** Alamat kosong */
                      '$telp',
                      'avatar.jpg',
                      '$date $time',
                      '$date $time',
                      '$time_online',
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
            echo'Sepertinya Password yang Anda masukkan tidak sama!';
          }}
        else{
          echo'Sepertinya Email "'.$email.'" sudah terdaftar!';
        }}
        
        else{           
            foreach ($error as $key => $values) {            
              echo"$values\n";
            }
        }


break; 
case 'signup-wali':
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
        $error[] = 'Tempat tidak boleh kosong';
      } else {
        $tempat_lahir = anti_injection($_POST['tempat_lahir']);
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

      if (empty($_POST['password'])) {
        $error[] = 'Password tidak boleh kosong';
      } else {
        $password = htmlentities(strip_tags($_POST['password']));
      }
  
      if (empty($_POST['confirm_password'])) {
        $error[] = 'Konfirmasi Password tidak boleh kosong';
      } else {
        $confirm_password = htmlentities(strip_tags($_POST['confirm_password']));
      }
  
     
      
    if (empty($error)) {
  
    $query="SELECT email FROM orangtua WHERE email='$email' AND username='$username'";
    $result= $connection->query($query) or die($connection->error.__LINE__);
    if(!$result ->num_rows >0){
  
        if($password == $confirm_password){
          $password = password_hash($password,PASSWORD_DEFAULT);
            // Konfigurasi SMTP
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
                      '$date', /* Tanggal lahir */
                      '', /* Jenis Kelamin */
                      '', /*Telp*/
                      '$kelas',
                      '$user_id',
                      '', /** Alamat */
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
            echo'Sepertinya Password yang Anda masukkan tidak sama!';
          }}
        else{
          echo'Sepertinya Email "'.$email.'" atau Username "'.$username.'" sudah terdaftar!';
        }}
        
        else{           
            foreach ($error as $key => $values) {            
              echo"$values\n";
            }
        }

    
break;
}