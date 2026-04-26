<?php
require_once'../../../sw-library/sw-config.php';
require_once'../../../sw-library/sw-function.php';
require_once'../../module/oauth/user.php';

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

  $query_absen ="SELECT * FROM absen WHERE user_id='$data_user[user_id]' AND $filter ORDER BY absen_id DESC";
  $result_absen = $connection->query($query_absen);
  if($result_absen->num_rows > 0){
    while ($data_absen = $result_absen->fetch_assoc()){
      $absen_id = htmlentities($data_absen['absen_id']);

      if($data_absen['status_masuk']=='Telat'){
        $status=' <span class="badge badge-danger" style="font-size:9px">Telat</span>';
      }elseif ($data_absen['status_masuk']='Tepat Waktu') {
        $status='<span class="badge badge-success" style="font-size:9px">Tepat Waktu</span>';
      }
      else{
        $status='';
      }

      if($data_absen['absen_out']==''){
        $status_pulang='<small class="badge badge-warning" style="font-size:9px">Belum Absen</small>';
      }
      elseif($data_absen['status_pulang']=='Pulang Cepat'){
        $status_pulang='<small class="badge badge-danger" style="font-size:9px">Pulang Cepat</small>';
      }
      else{
        $status_pulang='';
      }

      if($data_absen['absen_out']=='00:00:00'){
        $absen_pulang = 'Belum Absen';
      }else{
        $absen_pulang = $data_absen['absen_out'];
      }

      echo'
      <div class="item" style="padding: 10px 10px!important;">
           <div class="detail">
               <div>
                   <p class="mb-1">'.tgl_ind($data_absen['tanggal']).'</p>
                   <p><span class="mr-2"><i class="fas fa-sign-in-alt text-success"></i> :
                    '.$data_absen['absen_in'].''.$status.'</span> 
                   <span class="mr-2"><i class="fas fa-sign-out-alt text-danger"></i> : 
                   '.$absen_pulang.''.$status_pulang.'</p>
               </div>
           </div>
           
          <div class="right">
              <div class="price text-danger">
                <a href="javascript:void(0);" class="btn-link text-dark btn-update" data-id="'.epm_encode($data_absen['absen_id']).'" data-keterangan="'.strip_tags($data_absen['keterangan']).'" data-tanggal="'.tanggal_ind($data_absen['tanggal']).'" data-toggle="tooltip" data-placement="top" title="Beri keterangan">
                  <i class="fa-solid fa-pencil"></i>
                </a>
              </div>
          </div>
       </div>';
    }
    echo'
    <div class="text-center show_more_main'.$absen_id.' mt-4">
        <button data-id="'.$absen_id.'" class="btn btn-light rounded load-more">Show more</button>
    </div>';
  }else{
    echo'<div class="alert alert-secondary">Saat ini data kehadiran masih kosong</div>';
  }



break;
case 'readmore':
  $id = anti_injection($_POST['id']);

  if(isset($_POST['from']) OR isset($_POST['to'])){
    $from   = date('Y-m-d', strtotime($_POST['from']));
    $to     = date('Y-m-d', strtotime($_POST['to']));
    $filter = "tanggal BETWEEN '$from' AND '$to'";
  } 
  else{
    $filter = "MONTH(tanggal) ='$month'";
  }

  $query_count    = "SELECT COUNT(absen_id) AS total FROM absen WHERE user_id='$data_user[user_id]' AND $filter AND absen_id < $id ORDER BY absen_id DESC";
  $result_count   = $connection->query($query_count);
  $data_count     = $result_count->fetch_assoc();
  $totalRowCount  = $data_count['total'];

  $showLimit = 15;

  $query_absen ="SELECT * FROM absen WHERE user_id='$data_user[user_id]' AND $filter AND absen_id < $id ORDER BY absen_id DESC LIMIT $showLimit";
  $result_absen = $connection->query($query_absen);
  if($result_absen->num_rows > 0){
    while ($data_absen = $result_absen->fetch_assoc()){
      $absen_id = htmlentities($data_absen['absen_id']);

      if($data_absen['status_masuk']=='Telat'){
        $status=' <span class="badge badge-danger" style="font-size:9px">Telat</span>';
      }elseif ($data_absen['status_masuk']='Tepat Waktu') {
        $status='<span class="badge badge-success" style="font-size:9px">Tepat Waktu</span>';
      }
      else{
        $status='';
      }

      if($data_absen['absen_out']==''){
        $status_pulang='<small class="badge badge-warning" style="font-size:9px">Belum Absen</small>';
      }
      elseif($data_absen['status_pulang']=='Pulang Cepat'){
        $status_pulang='<small class="badge badge-danger" style="font-size:9px">Pulang Cepat</small>';
      }
      else{
        $status_pulang='';
      }

      if($data_absen['absen_out']=='00:00:00'){
        $absen_pulang = 'Belum Absen';
      }else{
        $absen_pulang = $data_absen['absen_out'];
      }

      echo'
      <div class="item" style="padding: 10px 10px!important;">
           <div class="detail">
               <div>
                   <p class="mb-1">'.tgl_ind($data_absen['tanggal']).'</p>
                   <p><span class="mr-2"><i class="fas fa-sign-in-alt text-success"></i> :
                    '.$data_absen['absen_in'].''.$status.'</span> 
                   <span class="mr-2"><i class="fas fa-sign-out-alt text-danger"></i> : 
                   '.$absen_pulang.''.$status_pulang.'</p>
               </div>
           </div>
           
          <div class="right">
              <div class="price text-danger">
                <a href="javascript:void(0);" class="btn-link text-dark btn-update" data-id="'.epm_encode($data_absen['absen_id']).'" data-keterangan="'.strip_tags($data_absen['keterangan']).'" data-tanggal="'.tanggal_ind($data_absen['tanggal']).'" data-toggle="tooltip" data-placement="top" title="Beri keterangan">
                  <i class="fa-solid fa-pencil"></i>
                </a>
              </div>
          </div>
       </div>';
    }

    if($totalRowCount > $showLimit){
      echo'
      <div class="text-center show_more_main'.$absen_id.' mt-4">
          <button data-id="'.$absen_id.'" class="btn btn-light rounded load-more">Show more</button>
      </div>';
    }
  }else{
    echo'<div class="alert alert-secondary">Saat ini data kehadiran tidak ada lagi!</div>';
  }




/** Update Keterangan */
break;
case 'update':
  $error = array();
    if (empty($_POST['id'])) {
      $error[] = 'ID tidak boleh kosong';
    } else {
      $id = htmlentities(epm_decode($_POST['id']));
    }

    if (empty($_POST['keterangan'])) {
        $error[] = 'Keterangan tidak boleh kosong';
      } else {
        $keterangan = anti_injection($_POST['keterangan']);
    }

    
  if (empty($error)) {
    $update="UPDATE absen SET keterangan='$keterangan' WHERE absen_id='$id' AND user_id='$data_user[user_id]'"; 
    if($connection->query($update) === false) { 
        die($connection->error.__LINE__); 
        echo'Data tidak berhasil disimpan!';
    } else{
        echo'success';
    }

  }else{
    foreach ($error as $key => $values) {            
      echo"$values\n";
    }
  }


break;
}