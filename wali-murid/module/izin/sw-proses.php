<?php
require_once'../../../sw-library/sw-config.php';
require_once'../../../sw-library/sw-function.php';
require_once'../../../sw-library/csrf.php';
require_once '../../module/oauth/user.php';

$max_size = 5000000; //5MB
$allowed_ext = array('jpg','jpeg','gif', 'png');
$uploadPath       = '../../sw-content/surat-izin/';

function resizeImage($resourceType,$image_width,$image_height){
  $resizeWidth = 500;
  $resizeHeight = ($image_height/$image_width)*$resizeWidth;
  $imageLayer = imagecreatetruecolor($resizeWidth,$resizeHeight);
  imagecopyresampled($imageLayer,$resourceType,0,0,0,0,$resizeWidth,$resizeHeight, $image_width,$image_height);
  return $imageLayer;
}


switch (@$_GET['action']){
  case 'load-data':

  if(isset($_POST['from']) OR isset($_POST['to'])){
    $from = date('Y-m-d', strtotime($_POST['from']));
    $to   = date('Y-m-d', strtotime($_POST['to']));
    $filter ="tanggal BETWEEN '$from' AND '$to'";
  } 
  else{
    $filter ="MONTH(tanggal) ='$month'";
  }

$query_izin = "SELECT izin_id,tanggal,tanggal_selesai,keterangan,status FROM izin WHERE user_id='$data_user[user_id]' AND $filter ORDER BY izin_id DESC";
  $result_izin = $connection->query($query_izin);
  if($result_izin->num_rows > 0){
    while ($data_izin = $result_izin->fetch_assoc()){
      $izin_id = anti_injection($data_izin['izin_id']);

      if($data_izin['status'] =='Y'){
        $status_izin = '<small class="badge badge-primary ml-1" style="font-size:9px">Disetujui</small>';
      }elseif($data_izin['status'] =='N'){
        $status_izin = '<small class="badge badge-danger ml-1" style="font-size:9px">Tidak disetujui</small>';
      }else{
        $status_izin = '<small class="badge badge-warning ml-1" style="font-size:9px">Proses</small>';
      }
      

      echo'
      <div class="item">
           <div class="detail">
               <div>
                   <p class="mb-1">'.tanggal_ind($data_izin['tanggal']).' '.$status_izin.'</p>
                   <p>Tanggal Izin : '.tanggal_ind($data_izin['tanggal']).' s/d '.tanggal_ind($data_izin['tanggal_selesai']).'<br>
                   Keterangan : '.strip_tags($data_izin['keterangan']).'</p>
               </div>
           </div>';
           if($data_izin['status'] == 'Y'){

           }else{
          echo'
           <div class="right">
              <a href="javascript:void(0);" class="btn-link text-dark btn-update mr-1" data-id="'.epm_encode($data_izin['izin_id']).'" title="Edit">
                  <i class="fa-solid fa-pencil"></i>
              </a>

              <a href="javascript:void(0);" class="btn-link text-dark btn-delete" data-id="'.epm_encode($data_izin['izin_id']).'" title="Hapus">
                  <ion-icon name="trash-outline"></ion-icon>
              </a>
            </div>';
           }
          echo'
       </div>';
    }

    echo'
    <div class="text-center show_more_main'.$izin_id.' mt-4">
        <button data-id="'.$izin_id.'" class="btn btn-light rounded load-more">Show more</button>
    </div>';
  }else{
    echo'<div class="alert alert-secondary">Saat ini data Izin masih kosong</div>';
  }

/** Moad More Izin */
break;
case 'readmore':
  if(isset($_POST['from']) OR isset($_POST['to'])){
    $from = date('Y-m-d', strtotime($_POST['from']));
    $to   = date('Y-m-d', strtotime($_POST['to']));
    $filter ="AND tanggal BETWEEN '$from' AND '$to'";
  } 
  else{
    $filter ="AND MONTH(tanggal) ='$month'";
  }

  $id = anti_injection($_POST['id']);

  $showLimit = 10;
  $query_izin ="SELECT izin_id,tanggal,tanggal_selesai,keterangan,status FROM izin WHERE user_id='$data_user[user_id]' AND izin_id < $id $filter ORDER BY izin_id DESC LIMIT $showLimit";
  $result_izin = $connection->query($query_izin);
  if($result_izin->num_rows > 0){
    while ($data_izin = $result_izin->fetch_assoc()){
      $izin_id = anti_injection($data_izin['izin_id']);

      if($data_izin['status'] =='Y'){
        $status_izin = '<small class="badge badge-primary ml-1" style="font-size:9px">Disetujui</small>';
      }elseif($data_izin['status'] =='N'){
        $status_izin = '<small class="badge badge-danger ml-1" style="font-size:9px">Tidak disetujui</small>';
      }else{
        $status_izin = '<small class="badge badge-warning ml-1" style="font-size:9px">Proses</small>';
      }
      echo'
      <div class="item">
            <div class="detail">
                <div>
                    <p class="mb-1">'.tanggal_ind($data_izin['tanggal']).' '.$status_izin.'</p>
                    <p>Tanggal Izin : '.tanggal_ind($data_izin['tanggal']).' s/d '.tanggal_ind($data_izin['tanggal_selesai']).'<br>
                    Keterangan : '.strip_tags($data_izin['keterangan']).'</p>
                </div>
            </div>';
            if($data_izin['status'] == 'Y'){

            }else{
          echo'
            <div class="right">
              <a href="javascript:void(0);" class="btn-link text-dark btn-update mr-1" data-id="'.epm_encode($data_izin['izin_id']).'" title="Edit">
                  <i class="fa-solid fa-pencil"></i>
              </a>

              <a href="javascript:void(0);" class="btn-link text-dark btn-delete" data-id="'.epm_encode($data_izin['izin_id']).'" title="Hapus">
                  <ion-icon name="trash-outline"></ion-icon>
              </a>
            </div>';
            }
          echo'
        </div>';
    }

    echo'
    <div class="text-center show_more_main'.$izin_id.' mt-4">
        <button data-id="'.$izin_id.'" class="btn btn-light rounded load-more">Show more</button>
    </div>';

  }else{
    echo'<div class="alert alert-secondary">Saat ini data Izin sudah tidak ada lagi!</div>';
  }

  

/* ---------- ADD  ---------- */
break;
case 'add':
    $error = array();
    if (empty($_POST['id'])) {
      $id = '';
    } else {
      $id = anti_injection($_POST['id']);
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
  $query  = "SELECT izin_id FROM izin WHERE user_id='$data_user[user_id]' AND izin_id='$id'";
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
                        status) values('$data_user[user_id]',
                        '$tanggal',
                        '$tanggal_selesai',
                        '',
                        '$alasan',
                        '$keterangan',
                        '$time_absen',
                        '$date',
                        '-')";
            if($connection->query($add) === false) { 
                die($connection->error.__LINE__); 
                echo'Data tidak berhasil disimpan!';
            } else{
                  echo'success';
  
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
                        status) values('$data_user[user_id]',
                        '$tanggal',
                        '$tanggal_selesai',
                        '$foto',
                        '$alasan',
                        '$keterangan',
                        '$time_absen',
                        '$date',
                        '-')";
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
  
        }else{
          /* --  Update data -- */
          if (empty($_FILES['files']['name'])){
            /** Update Tanpa Upload Foto */
              $update="UPDATE izin SET tanggal='$tanggal',
                    tanggal_selesai='$tanggal_selesai',
                    keterangan='$keterangan',
                    time='$time_absen',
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
            
            $update="UPDATE izin SET tanggal='$tanggal',
                  tanggal_selesai='$tanggal_selesai',
                  files='$foto',
                  alasan='$alasan',
                  keterangan='$keterangan',
                  time='$time_absen',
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
  }else{           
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
      $data['izin_id']  = $data_izin["izin_id"];
      $data['tanggal']        = tanggal_ind($data_izin["tanggal"]);
      $data['tanggal_selesai']= strip_tags($data_izin["tanggal_selesai"]);
      $data['alasan']         = strip_tags($data_izin["alasan"]);
      $data['keterangan']     = strip_tags($data_izin["keterangan"]);
      $data['files']          = strip_tags($data_izin["files"]);
    echo json_encode($data);
  }else{
  
  }
  

/* --------------- Delete ------------*/
break;
case 'delete':
  $id       = anti_injection(epm_decode($_POST['id']));
  $query_izin ="SELECT user_id,files FROM izin WHERE izin_id='$id'";
  $result_izin = $connection->query($query_izin);
  if($result_izin->num_rows > 0){
    $row = $result_izin->fetch_assoc();
      /** Delete Avatar */
      $files = strip_tags($row['files']);
      $tmpfile = "../../sw-content/surat-izin/".$files;
        if(file_exists("../sw-content/surat-izin/$files")){
            unlink ($tmpfile); 
        }

      /* Script Delete Data ------------*/
        $deleted = "DELETE FROM izin WHERE izin_id='$id'";
        if($connection->query($deleted) === true) {
          echo'success';
        } else { 
          //tidak berhasil
          echo'Data tidak berhasil dihapus.!';
          die($connection->error.__LINE__);
        }

  }else{
    echo 'Data  tidak ditemukan!';
  }
  
    break;
}