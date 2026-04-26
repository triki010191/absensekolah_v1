<?php session_start();
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}
else{
require_once'../../../sw-library/sw-config.php';
require_once'../../../sw-library/sw-function.php';
require_once'../../login/user.php';

$max_size = 5000000; //5MB
$allowed_ext = array('jpg','jpeg','gif', 'png');
$uploadPath       = '../../../sw-content/surat-izin/';

function resizeImage($resourceType,$image_width,$image_height){
  $resizeWidth = 500;
  $resizeHeight = ($image_height/$image_width)*$resizeWidth;
  $imageLayer = imagecreatetruecolor($resizeWidth,$resizeHeight);
  imagecopyresampled($imageLayer,$resourceType,0,0,0,0,$resizeWidth,$resizeHeight, $image_width,$image_height);
  return $imageLayer;
}

switch (@$_GET['action']){

case 'add':
    $error = array();
    if (empty($_POST['id'])) {
      $id = '';
    } else {
      $id = anti_injection($_POST['id']);
    }

    if (empty($_POST['user_id'])) {
      $error[] = 'Siswa tidak boleh kosong';
    } else {
      $user_id = anti_injection($_POST['user_id']);
    }

    if (empty($_POST['tanggal'])) {
      $error[] = 'Tanggal tidak boleh kosong';
    } else {
      $tanggal = date('Y-m-d', strtotime($_POST['tanggal']));
    }

    if (empty($_POST['tanggal_selesai'])) {
      $error[] = 'Tanggal Selesai tidak boleh kosong';
    } else {
      $tanggal_selesai = date('Y-m-d', strtotime($_POST['tanggal_selesai']));
    }

    if (empty($_POST['alasan'])) {
      $error[] = 'Alasan tidak boleh kosong';
    } else {
      $alasan = anti_injection($_POST['alasan']);
    }

    if (empty($_POST['keterangan'])) {
      $error[] = 'Keterangan tidak boleh kosong';
    } else {
      $keterangan = anti_injection($_POST['keterangan']);
    }

  if (empty($error)) {
    $query_siswa  = "SELECT kelas FROM user WHERE user_id='$user_id'";
    $result_siswa = $connection->query($query_siswa);
    $data_siswa   = $result_siswa->fetch_assoc();

    $query  = "SELECT izin_id FROM izin WHERE user_id='$user_id' AND izin_id='$id'";
    $result = $connection->query($query);
    if(!$result ->num_rows >0){
        
      if (empty($_FILES['files']['name'])){
          $add ="INSERT INTO izin(user_id,
                  tanggal,
                  tanggal_selesai,
                  files,
                  alasan,
                  keterangan,
                  time,
                  date,
                  status) values('$user_id',
                  '$tanggal',
                  '$tanggal_selesai',
                  '',
                  '$alasan',
                  '$keterangan',
                  '$time',
                  '$date',
                  'Y')";
            if($connection->query($add) === false) { 
                die($connection->error.__LINE__); 
                echo'Data tidak berhasil disimpan!';
            } else{
                echo'success';
                
                while (strtotime($tanggal) <= strtotime($tanggal_selesai)) {
                  $add_absen ="INSERT INTO absen (user_id,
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
                                keterangan) values('$user_id',
                                '$data_siswa[kelas]',
                                '$tanggal',
                                '00:00:00',
                                '00:00:00',
                                '00:00:00',
                                '00:00:00',
                                '00:00:00', /** Jam Pulang kosong */
                                '-',
                                '-',
                                '$alasan',
                                '$alasan', /** Status Pulang kosong */
                                '$alasan',
                                '$alasan' /** Keterangan kosong  */)";
                  $connection->query($add_absen);
                  $tanggal = date('Y-m-d',strtotime('+1 days',strtotime($tanggal)));
                }
                
               
            }
          }else{
            /** Tambah Data Izin Dengan Foto */
            $file_name        = $_FILES['files']['name'];
            $fileExt          = pathinfo($_FILES['files']['name'], PATHINFO_EXTENSION);
            $file_size        = $_FILES['files']['size'];
            $file_tmp         = $_FILES['files']['tmp_name'];
                
            if(in_array($fileExt, $allowed_ext) === true){
              if ($file_size <= $max_size) {
          
            $sourceProperties = getimagesize($file_tmp);
            $uploadImageType  = $sourceProperties[2];
            $sourceImageWidth = $sourceProperties[0];
            $sourceImageHeight = $sourceProperties[1];
            
            $resizeFileName  = md5($file_name);
            $foto            = ''.$resizeFileName.'.'.$fileExt.'';

            $add ="INSERT INTO izin(user_id,
                        tanggal,
                        tanggal_selesai,
                        files,
                        alasan,
                        keterangan,
                        time,
                        date,
                        status) values('$user_id',
                        '$tanggal',
                        '$tanggal_selesai',
                        '$foto',
                        '$alasan',
                        '$keterangan',
                        '$time',
                        '$date',
                        'Y')";
            if($connection->query($add) === false) { 
                die($connection->error.__LINE__); 
                echo'Data tidak berhasil disimpan!';
            } else{
                echo'success';
                  while (strtotime($tanggal) <= strtotime($tanggal_selesai)) {
                    $add_absen ="INSERT INTO absen (user_id,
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
                                  keterangan) values('$user_id',
                                  '$data_siswa[kelas]',
                                  '$tanggal',
                                  '00:00:00',
                                  '00:00:00',
                                  '00:00:00',
                                  '00:00:00',
                                  '00:00:00', /** Jam Pulang kosong */
                                  '-',
                                  '-',
                                  '',
                                  '',
                                  '$alasan',
                                  '$alasan')";
                    $connection->query($add_absen);
                    $tanggal = date('Y-m-d',strtotime('+1 days',strtotime($tanggal)));
                  }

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
  
        }else{
          /* --  Update data -- */
          if (empty($_FILES['files']['name'])){
            /** Update Tanpa Upload Foto */
            $update="UPDATE izin SET user_id='$user_id',
                    alasan='$alasan',
                    keterangan='$keterangan',
                    time='$time',
                    date='$date' WHERE izin_id='$id'"; 
            if($connection->query($update) === false) { 
                die($connection->error.__LINE__); 
                echo'Data tidak berhasil disimpan!';
            } else{
                echo'success';
            }
          
          }else{
            /** Update Dengan Upload foto */
            $file_name        = $_FILES['files']['name'];
            $fileExt          = pathinfo($_FILES['files']['name'], PATHINFO_EXTENSION);
            $file_size        = $_FILES['files']['size'];
            $file_tmp         = $_FILES['files']['tmp_name'];
                
            if(in_array($fileExt, $allowed_ext) === true){
              if ($file_size <= $max_size) {
          
            $sourceProperties = getimagesize($file_tmp);
            $uploadImageType  = $sourceProperties[2];
            $sourceImageWidth = $sourceProperties[0];
            $sourceImageHeight = $sourceProperties[1];
            
            $resizeFileName  = md5($file_name);
            $foto            = ''.$resizeFileName.'.'.$fileExt.'';
            
            $update="UPDATE izin SET user_id='$user_id',
                    kelas_id='$kelas_id',
                    files='$foto',
                    alasan='$alasan',
                    keterangan='$keterangan',
                    time='$time',
                    date='$date' WHERE izin_id='$id'"; 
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
    }
  }
  else{           
      foreach ($error as $key => $values) {            
        echo"$values\n";
      }
  }


/** Data Update izin */
  break;
  case 'get-data-update':
  $id             = anti_injection(epm_decode($_POST['id']));
  $query_izin   = "SELECT * FROM izin WHERE izin_id='$id'";
  $result_izin  = $connection->query($query_izin);
  if($result_izin->num_rows > 0){
    $data_izin = $result_izin->fetch_assoc();
      $data['izin_id']        = $data_izin["izin_id"];
      $data['user_id']        = $data_izin["user_id"];
      $data['tanggal']        = tanggal_ind($data_izin["tanggal"]);
      $data['tanggal_selesai']= strip_tags($data_izin["tanggal_selesai"]);
      $data['alasan']         = strip_tags($data_izin["alasan"]);
      $data['keterangan']     = strip_tags($data_izin["keterangan"]);
      $data['files']          = strip_tags($data_izin["files"]);
    echo json_encode($data);
  }else{

  }
  



/** --------- Set Status ------ */
break;
case 'setujui':
  $id       = anti_injection(epm_decode($_POST['id']));
  $status   = htmlentities($_POST['status']);

      $query_izin = "SELECT * FROM izin WHERE  izin_id='$id'";
      $result_izin = $connection->query($query_izin);
      if($result_izin->num_rows > 0){
        $data_izin = $result_izin->fetch_assoc();
        $tanggal          = $data_izin['tanggal'];
        $tanggal_selesai  = $data_izin['tanggal_selesai'];

        $query_siswa = "SELECT kelas FROM user WHERE user_id='$data_izin[user_id]'";
        $result_siswa = $connection->query($query_siswa);
        $data_siswa = $result_siswa->fetch_assoc();
      
        if($data_izin['status'] =='N' OR $data_izin['status'] =='-'){
            $update = "UPDATE izin SET status='$status' WHERE izin_id='$id'";
            if($connection->query($update) === false) { 
              echo'error';
              die($connection->error.__LINE__); 
            }else{
              echo'success';
                while (strtotime($tanggal) <= strtotime($tanggal_selesai)) {
                $add_absen ="INSERT INTO absen (user_id,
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
                      keterangan) values('$data_izin[user_id]',
                      '$data_siswa[kelas]',
                      '$tanggal',
                      '00:00:00',
                      '00:00:00',
                      '00:00:00',
                      '00:00:00',
                      '00:00:00',
                      '-',
                      '-',
                      '',
                      '', 
                      '$data_izin[alasan]',
                      '$data_izin[alasan]')";
                $connection->query($add_absen);
                $tanggal = date('Y-m-d',strtotime('+1 days',strtotime($tanggal)));
              }
            }
          }else{
            echo'Sebelumnya Data ini Sudah disetujui!';
          }
      }else{
        echo'Data tidak ditemukan!';
      }

  
break;
case 'tolak':
      $id       = anti_injection(epm_decode($_POST['id']));
      $status   = htmlentities($_POST['status']);
    
          $query_izin = "SELECT user_id,tanggal,tanggal_selesai,status FROM izin WHERE izin_id='$id'";
          $result_izin = $connection->query($query_izin);
          if($result_izin->num_rows > 0){
            $data_izin = $result_izin->fetch_assoc();
            $start = date('Y-m-d',strtotime('-1 days',strtotime($data_izin['tanggal'])));
            $finish = date('Y-m-d',strtotime('-1 days',strtotime($data_izin['tanggal_selesai'])));
              
          if($data_izin['status'] =='Y' OR $data_izin['status'] =='-'){
              $update = "UPDATE izin SET status='$status' WHERE izin_id='$id'";
              if($connection->query($update) === false) { 
                echo'error';
                die($connection->error.__LINE__); 
              }else{
                echo'success';
                while (strtotime($start) <= strtotime($finish)) {
                  $start = date('Y-m-d',strtotime('+1 days',strtotime($start)));
                  $deleted_absen = "DELETE FROM absen WHERE tanggal='$start' AND user_id='$data_izin[user_id]'";
                  $connection->query($deleted_absen);
                }
            }
          }else{
            echo'Sebelumnya Data ini Sudah disetujui!';
          }
      }else{
        echo'Data tidak temukan!';
      }
  

/* --------------- Delete ------------*/
    break;
    case 'delete':
        $id       = anti_injection(epm_decode($_POST['id']));
        $query_izin ="SELECT user_id,tanggal,tanggal_selesai,files,status FROM izin WHERE izin_id='$id'";
        $result_izin = $connection->query($query_izin);
        if($result_izin->num_rows > 0){
          $data_izin = $result_izin->fetch_assoc();
          $start = date('Y-m-d',strtotime('-1 days',strtotime($data_izin['tanggal'])));
          $finish = date('Y-m-d',strtotime('-1 days',strtotime($data_izin['tanggal_selesai'])));

            /** Delete Avatar */
            $files = strip_tags($data_izin['files']);
            $tmpfile = "../../../sw-content/surat-izin/".$files;
              if(file_exists("../../sw-content/surat-izin/$files")){
                  unlink ($tmpfile); 
              }

            /* Script Delete Data ------------*/
              $deleted = "DELETE FROM izin WHERE izin_id='$id'";
              if($connection->query($deleted) === true) {
                echo'success';
                if($data_izin['status'] =='Y'){
                  while (strtotime($start) <= strtotime($finish)) {
                    $start = date('Y-m-d',strtotime('+1 days',strtotime($start)));
                    $deleted_absen = "DELETE FROM absen WHERE tanggal='$start' AND user_id='$data_izin[user_id]'";
                    $connection->query($deleted_absen);
                  }
                }

              } else { 
                //tidak berhasil
                echo'Data tidak berhasil dihapus.!';
                die($connection->error.__LINE__);
              }

        }else{
          echo 'Data  tidak ditemukan!';
        }
   

break;
}}