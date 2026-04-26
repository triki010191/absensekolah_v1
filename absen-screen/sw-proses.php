<?PHP require_once'../sw-library/sw-config.php';
require_once'../sw-library/sw-function.php';

$query_whatsapp_pesan = "SELECT * FROM whatsapp_pesan WHERE whatsapp_pesan_id='1' LIMIT 1";
$result_whatsapp_pesan = $connection->query($query_whatsapp_pesan);
$data_whatsapp_pesan = $result_whatsapp_pesan->fetch_assoc();

switch (@$_GET['action']){
case 'absen':

if($time_sekarang > $row_site['mulai_absen_masuk'] && $time_sekarang < $row_site['mulai_absen_pulang']){
/** Absen Masuk */
$error = array();
  if (empty($_POST['qrcode'])) {
    $error[] = 'QRCODE/RFID tidak boleh kosong';
  } else {
    $qrcode = anti_injection($_POST['qrcode']);
  }


if (empty($error)){

  if($row_site['tipe_absen'] =='qrcode'){
    $filter = "user.nisn='$qrcode'";
  }else{
    /** RFID */
    $filter = "user.rfid='$qrcode'";
  }

  $query_siswa ="SELECT user.user_id,user.nama_lengkap,user.nisn,user.telp,user.avatar,kelas.kelas_id,kelas.nama_kelas,user.avatar FROM user
  INNER JOIN kelas ON user.kelas = kelas.kelas_id WHERE $filter";
  $result_siswa = $connection->query($query_siswa);
  if ($result_siswa->num_rows > 0){
      $data_siswa = $result_siswa->fetch_assoc();

      if($data_siswa['avatar'] == NULL OR $data_siswa['avatar']=='avatar.jpg'){
          $avatar = '../sw-content/avatar/avatar.jpg';
      }else{
          if(file_exists('../sw-content/avatar/'.$data_siswa['avatar'].'')){
              $avatar = '../sw-content/avatar/'.$data_siswa['avatar'].'';
          }else{
              $avatar = '../sw-content/avatar/avatar.jpg';
          }
      }
          
      $query_wali  ="SELECT telp FROM orangtua WHERE user_id='$data_siswa[user_id]' LIMIT 1";
      $result_wali = $connection->query($query_wali);
      if ($result_wali->num_rows > 0){
        $data_wali = $result_wali->fetch_assoc();
        if($data_wali['telp']==''){
          $nomorwa        = htmlentities($data_siswa['telp']);
        }else{
          $nomorwa        = htmlentities($data_wali['telp']);
        }
      }else{
        $nomorwa        = htmlentities($data_siswa['telp']);
      }

      $query_waktu = "SELECT jam_masuk,jam_telat,jam_pulang FROM waktu WHERE hari='$hari_ini' AND active='Y'";
      $result_waktu = $connection->query($query_waktu);
      if($result_waktu->num_rows > 0){
        $data_waktu = $result_waktu->fetch_assoc();

        if ($time_absen <= $data_waktu['jam_telat'] ) {
          $status_masuk ='Tepat Waktu';
        } else {
          $status_masuk ='Telat';
        }

        if($data_waktu['jam_pulang'] > $time_absen){
          $status_pulang='Pulang Cepat';
        }else{
          $status_pulang ='';
        }


        $query_absen ="SELECT absen_id FROM absen WHERE tanggal='$date' AND user_id='$data_siswa[user_id]'";
        $result_absen = $connection->query($query_absen);
        if(!$result_absen->num_rows > 0) {

              
              /** Pesan Ke WhatsApp */
              if($whatsapp_tipe =='wablas'){
                $isipesan  = ''.strip_tags($data_whatsapp_pesan['pembukaan']).'<br>'.strip_tags($data_whatsapp_pesan['pesan_masuk']).'<br><br>-Nama: '.$data_siswa['nama_lengkap'].'<br>-Tanggal: '.tgl_ind($date).'<br>-Jam: '.$time_sekarang.'<br><br>'.strip_tags($data_whatsapp_pesan['penutupan']).'';
              }

              if($whatsapp_tipe =='universal'){
                $isipesan  = ''.strip_tags($data_whatsapp_pesan['pembukaan']).'%0A'.strip_tags($data_whatsapp_pesan['pesan_masuk']).'%0A%0A-Nama: '.$data_siswa['nama_lengkap'].'%0A-Tanggal: '.tgl_ind($date).'%0A-Jam: '.$time_sekarang.'%0A%0A'.strip_tags($data_whatsapp_pesan['penutupan']).'';
                $isipesan = str_replace(' ', '%20', $isipesan);
              }
              /** Pesan Ke WhatsApp */

            /** Jika belum ada makan tambah absen baru */
                $add ="INSERT INTO absen (user_id,
                        kelas_id,
                        tanggal,
                        jam_masuk,
                        jam_toleransi,
                        jam_pulang,
                        absen_in,
                        absen_out,
                        status_masuk,
                        status_pulang,
                        map_in,
                        map_out,
                        kehadiran,
                        keterangan) values('$data_siswa[user_id]',
                        '$data_siswa[kelas_id]',
                        '$date',
                        '$data_waktu[jam_masuk]',
                        '$data_waktu[jam_telat]',
                        '$data_waktu[jam_pulang]',
                        '$time_absen',
                        '00:00:00', /** Jam Pulang kosong */
                        '$status_masuk',
                        '', /** Status Pulang kosong */
                        '',
                        '', /** Latitude out */
                        'Hadir', /** 1. Hadir */
                        '-')"; /** Keterangan Kosong */
                  if($connection->query($add) === false) { 
                    echo'Sepertinya Sistem Kami sedang error!';
                    die($connection->error.__LINE__); 
                } else{
                    /** Tampilkan Jika sukses */
                    $data['nama_siswa']   = strip_tags($data_siswa['nama_lengkap']);
                    $data['status']       = strip_tags($status_masuk);
                    $data['timestamp']    = $time_absen;
                    $data['avatar']       = $avatar;
                    echo json_encode($data);
                    
                    if($whatsapp_tipe =='wablas'){
                      KirimWa($nomorwa,$isipesan,$link,$token,$secret_key);
                    }
                    if($whatsapp_tipe =='universal'){
                        KirimWa($sender,$nomorwa,$isipesan,$link,$token);
                    }
                }
              }else{
                /** Berikan notifikasi Absen masuk jika sudah terinput */
                $data['nama_siswa']   = strip_tags($data_siswa['nama_lengkap']);
                $data['status']       = strip_tags($status_masuk);
                $data['timestamp']    = $time_absen;
                $data['avatar']       = $avatar;
                echo json_encode($data);
              }

            }else{
              //echo'Hari ini tidak Ada jadwal/jam sekolah!';
              $data['nama_siswa']   = 'Nama Siswa';
              $data['status']       = 'Tidak ada jadwal';
              $data['timestamp']    = '-';
              $data['avatar']       = '../template/img/image.png';
              echo json_encode($data);
            }

        }else{
            //echo'User tidak ditemukan, silahkan hubungi Admin!';
              $data['nama_siswa']   = 'Nama Siswa';
              $data['status']       = 'User tidak ditemukan';
              $data['timestamp']    = '-';
              $data['avatar']       = '../template/img/image.png';
              echo json_encode($data);
        }
    }else{       
      $data['nama_siswa']   = 'Nama Siswa';
      $data['status']       = 'QRCODE/RFID tidak boleh kosong';
      $data['timestamp']    = '-';
      $data['avatar']       = '../template/img/image.png';
      echo json_encode($data);
  }

/*** ____________________________________________________________________  */
}else if($time_sekarang >= $row_site['mulai_absen_pulang']){
  /** Absen Pulang */
  
$error = array();

if (empty($_POST['qrcode'])) {
  $error[] = 'Barcode/Qr Code tidak boleh kosong';
} else {
  $qrcode= anti_injection($_POST['qrcode']);
}

if (empty($error)){
  if($row_site['tipe_absen'] =='qrcode'){
    $filter = "user.nisn='$qrcode'";
  }else{
    /** RFID */
    $filter = "user.rfid='$qrcode'";
  }

  $query_siswa ="SELECT user.user_id,user.nama_lengkap,user.nisn,user.telp,kelas.nama_kelas,user.avatar FROM user
  INNER JOIN kelas ON user.kelas = kelas.kelas_id WHERE $filter";
  $result_siswa = $connection->query($query_siswa);
  if ($result_siswa->num_rows > 0){

      $data_siswa = $result_siswa->fetch_assoc();

    if($data_siswa['avatar'] == NULL OR $data_siswa['avatar']=='avatar.jpg'){
        $avatar = '../sw-content/avatar/avatar.jpg';
    }else{
        if(file_exists('../sw-content/avatar/'.$data_siswa['avatar'].'')){
            $avatar = '../sw-content/avatar/'.$data_siswa['avatar'].'';
        }else{
            $avatar = '../sw-content/avatar/avatar.jpg';
        }
    }
      
      $query_wali  ="SELECT telp FROM orangtua WHERE user_id='$data_siswa[user_id]' LIMIT 1";
      $result_wali = $connection->query($query_wali);
      if ($result_wali->num_rows > 0){
        $data_wali = $result_wali->fetch_assoc();
        if($data_wali['telp']==''){
          $nomorwa        = htmlentities($data_siswa['telp']);
        }else{
          $nomorwa        = htmlentities($data_wali['telp']);
        }
      }else{
        $nomorwa        = htmlentities($data_siswa['telp']);
      }

      $query_waktu = "SELECT jam_masuk,jam_telat,jam_pulang FROM waktu WHERE hari='$hari_ini' AND active='Y'";
      $result_waktu = $connection->query($query_waktu);
      if($result_waktu->num_rows > 0){
        $data_waktu = $result_waktu->fetch_assoc();
  
          if($data_waktu['jam_pulang'] > $time_absen){
            $status_pulang='Pulang Cepat';
          }else{
            $status_pulang ='';
          }

          /** Pesan Ke WhatsApp */
          if($whatsapp_tipe =='wablas'){
            $isipesan  = ''.strip_tags($data_whatsapp_pesan['pembukaan']).'<br>'.strip_tags($data_whatsapp_pesan['pesan_pulang']).'<br><br>-Nama: '.$data_siswa['nama_lengkap'].'<br>-Tanggal: '.tgl_ind($date).'<br>-Jam: '.$time_sekarang.'<br><br>'.strip_tags($data_whatsapp_pesan['penutupan']).'';
          }

          if($whatsapp_tipe =='universal'){
            $isipesan  = ''.strip_tags($data_whatsapp_pesan['pembukaan']).'%0A'.strip_tags($data_whatsapp_pesan['pesan_pulang']).'%0A%0A-Nama: '.$data_siswa['nama_lengkap'].'%0A-Tanggal: '.tgl_ind($date).'%0A-Jam: '.$time_sekarang.'%0A%0A'.strip_tags($data_whatsapp_pesan['penutupan']).'';
            $isipesan = str_replace(' ', '%20', $isipesan);
          }
          /** Pesan Ke WhatsApp */

          $query_absen ="SELECT absen_id,absen_out FROM absen WHERE tanggal='$date' AND user_id='$data_siswa[user_id]'";
          $result_absen = $connection->query($query_absen);
          if($result_absen->num_rows > 0) {
            $data_absensi = $result_absen->fetch_assoc();

            if($data_absensi['absen_out']=='00:00:00'){
            /*Update Data Absensi */
              $update ="UPDATE absen SET absen_out='$time_absen',
                      status_pulang='$status_pulang' WHERE tanggal='$date' AND user_id='$data_siswa[user_id]'";
              if($connection->query($update) === false) { 
                echo'Sepertinya Sistem Kami sedang error!';
                die($connection->error.__LINE__); 
              } else{
                  $data['nama_siswa']   = strip_tags($data_siswa['nama_lengkap']);
                  $data['status']       = strip_tags($status_pulang);
                  $data['timestamp']    = $time_absen;
                  $data['avatar']       = $avatar;
                  echo json_encode($data);
                  
                  if($whatsapp_tipe =='wablas'){
                    KirimWa($nomorwa,$isipesan,$link,$token,$secret_key);
                  }
                  if($whatsapp_tipe =='universal'){
                      KirimWa($sender,$nomorwa,$isipesan,$link,$token);
                  }
              }
            }else{
                /*** Berikan notifikasi jika dobel input */
                $data['nama_siswa']   = strip_tags($data_siswa['nama_lengkap']);
                $data['status']       = strip_tags($status_masuk);
                $data['timestamp']    = $time_absen;
                $data['avatar']       = $avatar;
                echo json_encode($data);
            }
          }else{
            /** Jika Data absensi masuk tidak ditemukan!*/
            $data['nama_siswa']   = 'Nama Siswa';
            $data['status']       = 'Absensi Masuk tidak ditemukan';
            $data['timestamp']    = '-';
            $data['avatar']       = '../template/img/image.png';
            echo json_encode($data);
          }

        }else{
          //'Hari ini tidak Ada jadwal/jam sekolah!';
            $data['nama_siswa']   = 'Nama Siswa';
            $data['status']       = 'Tidak ada jadwal';
            $data['timestamp']    = '-';
            $data['avatar']       = '../template/img/image.png';
            echo json_encode($data);
        }

      }else{
        $data['nama_siswa']   = 'Nama Siswa';
        $data['status']       = 'User tidak ditemukan';
        $data['timestamp']    = '-';
        $data['avatar']       = '../template/img/image.png';
        echo json_encode($data);
      }

    }else{
      $data['nama_siswa']   = 'Nama Siswa';
      $data['status']       = 'QRCODE/RFID tidak boleh kosong';
      $data['timestamp']    = '-';
      $data['avatar']       = '../template/img/image.png';
      echo json_encode($data);
    }
}else{
  /*** Jika diluar jam sekolah */
  $data['nama_siswa']   = '-';
  $data['status']       = 'Absen sesuai waktu yang ditentukan';
  $data['timestamp']    = '-';
  $data['avatar']       = '../template/img/image.png';
  echo json_encode($data);
}


/** Data Absensi */
break;
case 'data-absensi':

if($time_sekarang > $row_site['mulai_absen_masuk'] && $time_sekarang < $row_site['mulai_absen_pulang']){
  $orderby = "ORDER BY absen.absen_in DESC";
}else if($time_sekarang >= $row_site['mulai_absen_pulang']){
  $orderby = "ORDER BY absen.absen_out DESC";
}else{
  $orderby ='';
}


$query_absen ="SELECT absen.tanggal,absen.absen_in,absen.absen_out,absen.status_masuk,absen.status_pulang,user.nama_lengkap,user.kelas,user.avatar FROM absen INNER JOIN user ON absen.user_id=user.user_id WHERE absen.tanggal='$date' $orderby LIMIT 4";
$result_absen = $connection->query($query_absen);
echo'
<table class="table">
    <thead>
        <tr class="text-white">
            <th class="text-white">Nama</th>
            <th class="text-white">Kelas</th>';
            if($time_sekarang > $row_site['mulai_absen_masuk'] && $time_sekarang < $row_site['mulai_absen_pulang']){
            echo'<th class="text-white">Masuk</th>';
            }else{
              echo'<th class="text-white">Pulang</th>';
            }
            echo'
            <th class="text-white">Status</th>
        </tr>
    </thead>
    <tbody>';
    if($result_absen->num_rows > 0){
      while($data_absen = $result_absen->fetch_assoc()){
  
        $query_kelas ="SELECT nama_kelas FROM kelas WHERE kelas_id='$data_absen[kelas]'";
        $result_kelas = $connection->query($query_kelas);
        $data_kelas = $result_kelas->fetch_assoc();
  
      if($data_absen['status_masuk']=='Telat'){
        $status='Telat';
      }
      elseif ($data_absen['status']='Tepat Waktu') {
        $status='Tepat';
      }
      else{
        $status='-';
      }

      if($data_absen['status_pulang']=='Pulang Cepat'){
        $status_pulang='Pulang Cepat';
      }
      else{
        $status_pulang='Tepat';
      }

      echo'
      <tr class="text-white">
          <td>'.strip_tags($data_absen['nama_lengkap']).'</td>
          <td>'.strip_tags($data_kelas['nama_kelas']).'</td>';
          if($row_site['mulai_absen_masuk'] < $time_sekarang && $row_site['mulai_absen_pulang'] > $time_sekarang){
          echo'<td class="text-white">'.$data_absen['absen_in'].'</td>
          <td>'.$status.'</td>';
          }else{
            echo'<td class="text-white">'.$data_absen['absen_out'].'</td>
            <td>'.$status_pulang.'</td>';
          }
        echo'
          
      </tr>';
    }}
    echo'
    </tbody>
</table>';


/** Data Kelas */
break;
case'data-kelas':
echo'
<div class="row">
    <div class="col-md-4">
        Nama Kelas
    </div>
    <div class="col-md-4">
        Total Siswa
    </div>
    <div class="col-md-4">
        Total Absen
    </div> 
</div>
<hr>
<div class="table-kelas">
    <div class="row marquee">';
        $query_kelas ="SELECT kelas_id,nama_kelas FROM kelas";
        $result_kelas = $connection->query($query_kelas);
        while($data_kelas = $result_kelas->fetch_assoc()){

          $query_siswa  = "SELECT user_id FROM user WHERE kelas='$data_kelas[kelas_id]' AND active='Y'";
          $result_siswa = $connection->query($query_siswa);

          $query_absen  = "SELECT absen_id FROM absen WHERE tanggal='$date' AND kehadiran='Hadir' AND kelas_id='$data_kelas[kelas_id]'";
          $result_absen = $connection->query($query_absen);

        echo'
        <div class="col-md-4">
            '.strip_tags($data_kelas['nama_kelas']).'
        </div>
        <div class="col-md-4">
          <span class="badge badge-primary">'.$result_siswa->num_rows.'</span>
        </div>
        <div class="col-md-4">
          <span class="badge badge-danger">'.$result_absen->num_rows.'</span>
        </div>';
        }
    echo'
    </div>
</div>';

/* Data Counter */
break;
case'data-counter':
$query_siswa = "SELECT user_id FROM user WHERE active='Y'";
$result_siswa = $connection->query($query_siswa);
$jumlah_siswa = $result_siswa->num_rows;

$query_absen ="SELECT absen_id FROM absen WHERE tanggal='$date' AND kehadiran='Hadir'";
$result_absen = $connection->query($query_absen);

$belum_absen  = $result_siswa->num_rows - $result_absen->num_rows;
$persentase   = round($result_absen->num_rows/$result_siswa->num_rows * 100,2);

$query_absen_ontime ="SELECT absen_id FROM absen WHERE tanggal='$date' AND kehadiran='Hadir' AND status_masuk='Tepat Waktu'";
$result_absen_ontime = $connection->query($query_absen_ontime);

$query_absen_telat ="SELECT absen_id FROM absen WHERE tanggal='$date' AND kehadiran='Hadir' AND status_masuk='Telat'";
$result_absen_telat = $connection->query($query_absen_telat);


$query_kelas ="SELECT kelas_id FROM kelas";
$result_kelas = $connection->query($query_kelas);

$data_counter['on_time']        = $result_absen_ontime->num_rows;
$data_counter['terlambat']      = $result_absen_telat->num_rows;
$data_counter['belum_absen']    = $belum_absen;
$data_counter['total_absen']    = $result_absen->num_rows;
$data_counter['persentase']     = $persentase;

$data_counter['total_siswa']    = $jumlah_siswa;
$data_counter['total_kelas']    = $result_kelas->num_rows;
echo json_encode($data_counter);
break;
}