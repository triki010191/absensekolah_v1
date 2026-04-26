<?php session_start();
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}
else{
require_once'../../../sw-library/sw-config.php';
include('../../../sw-library/sw-function.php');
require_once'../../login/user.php';

switch (@$_GET['action']){
/* ---------- ADD  ---------- */
case 'add':
    $error = array();
    if (empty($_POST['id'])) {
      $id = '';
    } else {
      $id = anti_injection($_POST['id']);
    }

    if (empty($_POST['hari'])) {
      $error[] = 'Hari tidak boleh kosong';
    } else {
      $hari = anti_injection($_POST['hari']);
    }


    if (empty($_POST['admin_id'])) {
      $error[] = 'Guru tidak boleh kosong';
    } else {
      $admin_id = anti_injection($_POST['admin_id']);
    }

    if (empty($_POST['status'])) {
      $status = 'N';
    } else {
      $status = anti_injection($_POST['status']);
    }

  if (empty($error)) {
  $query  = "SELECT jadwal_id FROM jadwal WHERE jadwal_id='$id'";
  $result = $connection->query($query);
  if(!$result ->num_rows >0){
    
        /* ---- Tambah data ------*/
        $query_jadwal ="SELECT jadwal_id FROM jadwal WHERE admin_id='$admin_id' AND hari='$hari'";
        $result_jadwal = $connection->query($query_jadwal);
        if(!$result_jadwal->num_rows > 0){

          $add ="INSERT INTO jadwal(admin_id,
                        hari,
                        status) values('$admin_id',
                        '$hari',
                        '$status')";
            if($connection->query($add) === false) { 
                die($connection->error.__LINE__); 
                echo'Data tidak berhasil disimpan!';
            } else{
                echo'success';
            }
            } else{
              echo 'Data Jadwal ini sudah ada!';
            }
        }else{
          /* --  Update data -- */
          $update="UPDATE jadwal SET admin_id='$admin_id',
                    hari='$hari',
                    status='$status' WHERE jadwal_id='$id'"; 
          if($connection->query($update) === false) { 
              die($connection->error.__LINE__); 
              echo'Data tidak berhasil disimpan!';
          } else{
              echo'success';
          }
    }
  }
  else{           
      foreach ($error as $key => $values) {            
        echo"$values\n";
      }
  }



/** Data Update Jadwal */
break;
case 'get-data-update':
$id             = anti_injection(epm_decode($_POST['id']));
$query_jadwal   = "SELECT * FROM jadwal WHERE  jadwal_id='$id'";
$result_jadwal  = $connection->query($query_jadwal);
if($result_jadwal->num_rows > 0){
  while ($data_jadwal = $result_jadwal->fetch_assoc()) {
    $data['jadwal_id']        = $data_jadwal["jadwal_id"];
    $data['admin_id']         = $data_jadwal["admin_id"];
    $data['hari']             = htmlentities($data_jadwal["hari"]);
  }
  echo json_encode($data);
}else{

}


/** --------- Set Active Lokasi ------- */

break;
case 'active':
  $id = htmlentities($_POST['id']);
  $active = htmlentities($_POST['active']);
  $update="UPDATE jadwal SET status='$active' WHERE jadwal_id='$id'";
  if($connection->query($update) === false) { 
    echo 'error';
    die($connection->error.__LINE__); 
  }
  else{
    echo'success';
  }
  

/* --------------- Delete ------------*/
    break;
    case 'delete':
        $id       = anti_injection(epm_decode($_POST['id']));
            /* Script Delete Data ------------*/
              $deleted = "DELETE FROM jadwal WHERE jadwal_id='$id'";
              if($connection->query($deleted) === true) {
                echo'success';
              } else { 
                //tidak berhasil
                echo'Data tidak berhasil dihapus.!';
                die($connection->error.__LINE__);
              }

    

break;
}}