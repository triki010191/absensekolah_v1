<?php
require_once'../../../sw-library/sw-config.php';
require_once'../../../sw-library/sw-function.php';
require_once'../oauth/user.php';

$query_whatsapp_pesan = "SELECT * FROM whatsapp_pesan WHERE whatsapp_pesan_id='1' LIMIT 1";
$result_whatsapp_pesan = $connection->query($query_whatsapp_pesan);
$data_whatsapp_pesan = $result_whatsapp_pesan->fetch_assoc();

$time_absen = DATE('H:i:s');

  switch (@$_GET['action']){
    case 'absen-in':
    $error = array();
      if (empty($_POST['qrcode'])) { 
          $error[] = 'Qrcode tidak boleh kosong';
        } else { 
          $qrcode  = htmlentities($_POST['qrcode']);
      }

      if (empty($_POST['latitude'])) { 
          $error[] = 'Lokasi tidak boleh kosong';
        } else {
          $latitude = htmlentities(strip_tags($_POST['latitude']));
      }

      if (empty($_POST['radius'])) { 
        $radius =0;
      } else {
        $radius = htmlentities(strip_tags($_POST['radius']));
    }

    
    if (empty($error)){
      /** Cek Qrcode User yg absen */
      $query_siswa ="SELECT user.user_id,lokasi.lokasi_radius FROM user
      LEFT JOIN lokasi ON user.lokasi = lokasi.lokasi_id WHERE user.user_id='$data_user[user_id]' AND user.nisn='$qrcode'";
      $result_siswa = $connection->query($query_siswa);
      if ($result_siswa->num_rows > 0){
          $data_siswa     = $result_siswa->fetch_assoc();
          
          $query_wali  ="SELECT telp FROM orangtua WHERE user_id='$data_user[user_id]' LIMIT 1";
          $result_wali = $connection->query($query_wali);
          if ($result_wali->num_rows > 0){
            $data_wali = $result_wali->fetch_assoc();

            if($data_wali['telp']==''){
                $nomorwa        = htmlentities($data_user['telp']);
              }else{
                $nomorwa        = htmlentities($data_wali['telp']);
              }
            }else{
              $nomorwa        = htmlentities($data_user['telp']);
            }

        if($data_siswa['lokasi_radius'] > $radius){
          $query_waktu = "SELECT jam_masuk,jam_telat,jam_pulang FROM waktu WHERE hari='$hari_ini' AND active='Y'";
          $result_waktu = $connection->query($query_waktu);
          if($result_waktu->num_rows > 0){
            $data_waktu = $result_waktu->fetch_assoc();

            if ($time_absen <= $data_waktu['jam_telat'] ) {
              $status_masuk ='Tepat Waktu';
            } else {
              $status_masuk ='Telat';
            }

            /** Cek Absensi Hari ini berdasarkan tanggal sekarang */
            $query_absen ="SELECT absen_id FROM absen WHERE tanggal='$date' AND user_id='$data_user[user_id]'";
            $result_absen = $connection->query($query_absen);
            if(!$result_absen->num_rows > 0) {

             /** Pesan Ke WhatsApp */
             if($whatsapp_tipe =='wablas'){
              $isipesan  = ''.strip_tags($data_whatsapp_pesan['pembukaan']).'<br>'.strip_tags($data_whatsapp_pesan['pesan_masuk']).'<br><br>-Nama: '.$data_user['nama_lengkap'].'<br>-Tanggal: '.tgl_ind($date).'<br>-Jam: '.$time_sekarang.'<br><br>'.strip_tags($data_whatsapp_pesan['penutupan']).'';
            }

            if($whatsapp_tipe =='universal'){
              $isipesan  = ''.strip_tags($data_whatsapp_pesan['pembukaan']).'%0A'.strip_tags($data_whatsapp_pesan['pesan_masuk']).'%0A%0A-Nama: '.$data_user['nama_lengkap'].'%0A-Tanggal: '.tgl_ind($date).'%0A-Jam: '.$time_sekarang.'%0A%0A'.strip_tags($data_whatsapp_pesan['penutupan']).'';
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
                            keterangan) values('$data_user[user_id]',
                            '$data_user[kelas]',
                            '$date',
                            '$data_waktu[jam_masuk]',
                            '$data_waktu[jam_telat]',
                            '$data_waktu[jam_pulang]',
                            '$time_absen',
                            '00:00:00', /** Jam Pulang kosong */
                            '$status_masuk',
                            '', /** Status Pulang kosong */
                            '$latitude',
                            '-', /** Latitude out */
                            'Hadir', /** 1. Hadir */
                            '-')"; /** Keterangan Kosong */

                      if($connection->query($add) === false) { 
                        echo'Sepertinya Sistem Kami sedang error!';
                        die($connection->error.__LINE__); 
                    } else{
                        echo'success/Terimakasih "'.$data_user['nama_lengkap'].'", Absensi Anda berhasil pada Tanggal '.tanggal_ind($date).' dan Jam : '.$time_absen.' Selamat Belajar!';
                        
                        if($whatsapp_tipe =='wablas'){
                          KirimWa($nomorwa,$isipesan,$link,$token,$secret_key);
                        }

                        if($whatsapp_tipe =='universal'){
                          KirimWa($sender,$nomorwa,$isipesan,$link,$token);
                        }
                    }

                  }else{
                    /** Berikan notifikasi Absen masuk jika sudah terinput */
                    echo'success/Terimakasih "'.$data_user['nama_lengkap'].'", Absensi Anda berhasil pada Tanggal '.tanggal_ind($date).' dan Jam : '.$time_absen.' Selamat Belajar!';
                  }

                }else{
                  echo'Hari ini tidak Ada jadwal/jam sekolah!';
                }

              }else{
                echo'Posisi Anda saat ini di radius '.$radius.'M, tidak ditempat atau Jauh dari Radius..!';
              }

            }else{
              echo'Qr code  tidak ditemukan, silahkan hubungi Admin!';
            }
        }else{       
          foreach ($error as $key => $values) {            
              echo"$values\n";
          }
      }

  
break;
case 'absen-out':
$error = array();
      if (empty($_POST['qrcode'])) { 
          $error[] = 'Qrcode tidak boleh kosong';
        } else { 
          $qrcode  = htmlentities($_POST['qrcode']);
      }

      if (empty($_POST['latitude'])) { 
          $error[] = 'Lokasi tidak boleh kosong';
        } else {
          $latitude = htmlentities(strip_tags($_POST['latitude']));
      }

      if (empty($_POST['radius'])) { 
        $radius = 0;
      } else {
        $radius = htmlentities(strip_tags($_POST['radius']));
    }

    
    if (empty($error)){
      /** Cek Qrcode User yg absen */
      $query_siswa ="SELECT user.user_id,lokasi.lokasi_radius FROM user
      LEFT JOIN lokasi ON user.lokasi = lokasi.lokasi_id WHERE user.user_id='$data_user[user_id]' AND user.nisn='$qrcode'";
      $result_siswa = $connection->query($query_siswa);
      if ($result_siswa->num_rows > 0){
          $data_siswa     = $result_siswa->fetch_assoc();
          
        $query_wali  ="SELECT telp FROM orangtua WHERE user_id='$data_user[user_id]' LIMIT 1";
        $result_wali = $connection->query($query_wali);
        if ($result_wali->num_rows > 0){
          $data_wali = $result_wali->fetch_assoc();
          if($data_wali['telp']==''){
            $nomorwa        = htmlentities($data_user['telp']);
          }else{
            $nomorwa        = htmlentities($data_wali['telp']);
          }
        }else{
          $nomorwa        = htmlentities($data_user['telp']);
        }

        if($data_siswa['lokasi_radius'] > $radius){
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
            $isipesan  = ''.strip_tags($data_whatsapp_pesan['pembukaan']).'<br>'.strip_tags($data_whatsapp_pesan['pesan_pulang']).'<br><br>-Nama: '.$data_user['nama_lengkap'].'<br>-Tanggal: '.tgl_ind($date).'<br>-Jam: '.$time_sekarang.'<br><br>'.strip_tags($data_whatsapp_pesan['penutupan']).'';
          }

          if($whatsapp_tipe =='universal'){
            $isipesan  = ''.strip_tags($data_whatsapp_pesan['pembukaan']).'%0A'.strip_tags($data_whatsapp_pesan['pesan_pulang']).'%0A%0A-Nama: '.$data_user['nama_lengkap'].'%0A-Tanggal: '.tgl_ind($date).'%0A-Jam: '.$time_sekarang.'%0A%0A'.strip_tags($data_whatsapp_pesan['penutupan']).'';
            $isipesan = str_replace(' ', '%20', $isipesan);
          }
          /** Pesan Ke WhatsApp */

            /** Cek Absensi Hari ini berdasarkan tanggal sekarang */
            $query_absen ="SELECT absen_id FROM absen WHERE tanggal='$date' AND user_id='$data_user[user_id]'";
            $result_absen = $connection->query($query_absen);
            if($result_absen->num_rows > 0) {
                
                      $update ="UPDATE absen SET absen_out='$time_absen',
                                      status_pulang='$status_pulang',
                                      map_out='$latitude' WHERE tanggal='$date' AND user_id='$data_user[user_id]'";
                    
                      if($connection->query($update) === false) { 
                        echo'Sepertinya Sistem Kami sedang error!';
                        die($connection->error.__LINE__); 
                    } else{
                       echo'success/Selamat Anda berhasil Absen Pulang pada Tanggal '.tanggal_ind($date).' dan Jam : '.$time_absen.', Sampai ketemu besok "'.$data_user['nama_lengkap'].'"!';
                       
                      if($whatsapp_tipe =='wablas'){
                        KirimWa($nomorwa,$isipesan,$link,$token,$secret_key);
                      }

                      if($whatsapp_tipe =='universal'){
                          KirimWa($sender,$nomorwa,$isipesan,$link,$token);
                      }

                    }
                  }else{
                    /** Berikan notifikasi Absen masuk jika sudah terinput */
                    echo'success/Selamat Anda berhasil Absen Pulang pada Tanggal '.tanggal_ind($date).' dan Jam : '.$time_absen.', Sampai ketemu besok "'.$data_user['nama_lengkap'].'"!';
                  }

                }else{
                  echo'Hari ini tidak Ada jadwal/jam sekolah!';
                }

              }else{
                echo'Posisi Anda saat ini di radius '.$radius.'M, tidak ditempat atau Jauh dari Radius..!';
              }

            }else{
              echo'Qr code tidak ditemukan, silahkan hubungi Admin!';
            }
        }else{       
          foreach ($error as $key => $values) {            
              echo"$values\n";
          }
      }

break;
}