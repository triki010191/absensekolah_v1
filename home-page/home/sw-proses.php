<?php
require_once'../../sw-library/sw-config.php';
require_once'../../sw-library/sw-function.php';
$expired_cookie = time() + 60 * 60 * 24 * 30;


switch (@$_GET['action']){

case 'login':
$error = array();
  if (empty($_POST['username'])) { 
      $error[] = 'Nisn / Email tidak boleh kosong';
    } else { 
      $username = anti_injection($_POST['username']);
  }

  if (empty($_POST['password'])) { 
      $error[] = 'Password tidak boleh kosong';
    } else {
      $password_hash = htmlentities(strip_tags($_POST['password']));
  }

  if (empty($_POST['tipe'])) { 
    $error[] = 'Level Login tidak boleh kosong';
  } else { 
    $tipe = anti_injection($_POST['tipe']);
  }
  

if (empty($error)){
  $time_online = time();
  if($tipe=='siswa'){
      if(filter_var($username, FILTER_VALIDATE_EMAIL)){
        $query_login ="SELECT user_id,email,nama_lengkap,password,active FROM user WHERE email='$username'";
        $result_login       = $connection->query($query_login);
      }else{
        $query_login ="SELECT user_id,email,nama_lengkap,password,active FROM user WHERE nisn='$username'";
        $result_login       = $connection->query($query_login);
      }

      if($result_login->num_rows > 0){
        $row_user    = $result_login->fetch_assoc();
        if($row_user['active'] == 'Y'){

            $USER_KEY   = convert("encrypt", strip_tags($row_user['user_id']));
            $TOKEN_KEY  = convert("encrypt", strip_tags($row_user['email']));

            /* ---------- Update Status Online --------- */
            $update_user = "UPDATE user SET tanggal_login='$date $time', time='$time_online', status='Online' WHERE user_id='$row_user[user_id]'";
            $connection->query($update_user);
          /* ---------- Update Status Online --------- */
            //verify password 
              if(password_verify($password_hash,$row_user['password'])) {
                  setcookie('user', $USER_KEY, $expired_cookie, '/');
                  setcookie('token', $USER_KEY, $expired_cookie, '/');
                  echo'siswa';
              }else{
                  echo "Username/Email dan password yang Anda masukkan salah!";
              }
        } else{
          echo'Saat ini akun Anda belum aktif, silahkan hubungi Admin!';
        }
      }else {
        echo'Akun Anda Tidak ditemukan!';
      }

  
    /** Wali murid */
    }elseif($tipe =='wali'){
        /** Login Wali murid*/
        if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
          $query_login = "SELECT orangtua_id,email,nama_lengkap,password FROM orangtua WHERE email='$username'";
        }else{
          $query_login = "SELECT orangtua_id,email,nama_lengkap,password FROM orangtua WHERE username='$username'";
        }

        $result_login       = $connection->query($query_login);
        if($result_login->num_rows > 0){
            $row_user    = $result_login->fetch_assoc();
            $orangtua_id  = convert("encrypt", strip_tags($row_user['orangtua_id']));
          
            /* ---------- Update Status Online --------- */
            $update_user = "UPDATE orangtua SET tanggal_login='$date $time' status='Online' WHERE orangtua_id='$row_user[orangtua_id]'";
            $connection->query($update_user);
          /* ---------- Update Status Online --------- */

            //verify password 
              if(password_verify($password_hash,$row_user['password'])) {
                  setcookie('wali', $orangtua_id, $expired_cookie, '/');
                  echo'wali';
              }else{
                  echo "Username/Email dan password yang Anda masukkan salah!";
              }

          }else {
            echo'Akun Anda Tidak ditemukan!';
          }

    }else{
      echo'Silahkan pilih level Login!';
    }

  }else{       
    foreach ($error as $key => $values) {            
         echo"$values\n";
       }
 }
 


/** Load data counter */
break;
case 'load-data':
require_once '../../module/oauth/user.php';

if(isset($_POST['filter'])){
  $filter = strip_tags($_POST['filter']);
  $filter ="MONTH(tanggal) ='$filter' AND year(tanggal) = '$year'"; 
} 
else{
  $filter ="MONTH(tanggal) ='$month' AND year(tanggal) = '$year'";
}

$query_in = "SELECT absen_id FROM absen WHERE kehadiran='Hadir' AND user_id='$data_user[user_id]' AND $filter";
$absen_in = $connection->query($query_in);


$query_out = "SELECT absen_id FROM absen WHERE absen_out>0 AND kehadiran='Hadir' AND user_id='$data_user[user_id]' AND $filter";
$absen_out = $connection->query($query_out);

$query_izin = "SELECT absen_id FROM absen WHERE kehadiran='Izin' AND user_id='$data_user[user_id]' AND $filter";
$absen_izin = $connection->query($query_izin);

$query_telat = "SELECT absen_id FROM absen WHERE status_masuk='Telat' AND user_id='$data_user[user_id]' AND $filter";
$absen_telat = $connection->query($query_telat);


echo'
  <!-- item -->
  <div class="col-6 col-md-3 mb-2">
      <a href="javascript:void(0)" class="item">
          <div class="detail">
              <div class="icon-block text-primary">
                  <ion-icon name="log-in"></ion-icon>
              </div>
              <div>
                  <strong class="text-primary">IN</strong>
                  <p>'.$absen_in->num_rows.'</p>
              </div>
          </div>
      </a>
  </div>
  <!-- * item -->

  <!-- item -->
  <div class="col-6 col-md-3 mb-2">
      <a href="javascript:void(0)" class="item">
          <div class="detail">
              <div class="icon-block text-warning">
                  <ion-icon name="log-out"></ion-icon>
              </div>
              <div>
                  <strong class="text-warning">OUT</strong>
                  <p>'.$absen_out->num_rows.'</p>
              </div>
          </div>
      </a>
  </div>
  <!-- * item -->


  <!-- item -->
  <div class="col-6 col-md-3 mb-2">
      <a href="javascript:void(0)" class="item">
          <div class="detail">
              <div class="icon-block text-success">
                  <ion-icon name="person"></ion-icon>
              </div>
              <div>
                  <strong>Izin</strong>
                  <p>'.$absen_izin->num_rows.'</p>
              </div>
          </div>
      </a>
  </div>
  <!-- * item -->

  <!-- item -->
  <div class="col-6 col-md-3">
      <a href="javascript:void(0)" class="item">
          <div class="detail">
              <div class="icon-block text-danger">
                <ion-icon name="alarm"></ion-icon>
              </div>
              <div>
                  <strong>Terlambat</strong>
                  <p>'.$absen_telat->num_rows.'</p>
              </div>
          </div>
      </a>
  </div>
  <!-- * item -->';
    
break;
}