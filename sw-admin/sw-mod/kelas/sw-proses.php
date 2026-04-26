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
    $id = anti_injection($_POST['id']);

    if (empty($_POST['nama_kelas'])) {
      $error[] = 'Nama tidak boleh kosong';
    } else {
      $nama_kelas = anti_injection($_POST['nama_kelas']);
    }


  if (empty($error)) {

  $query="SELECT kelas_id from kelas where kelas_id='$id'";
  $result= $connection->query($query) or die($connection->error.__LINE__);
  if(!$result ->num_rows >0){
    
        /* ---- Tambah data ------*/
          $query_kelas="SELECT nama_kelas from kelas WHERE nama_kelas='$nama_kelas'";
          $result_kelas = $connection->query($query_kelas);
          if(!$result_kelas->num_rows > 0){

        $add ="INSERT INTO kelas(nama_kelas) values('$nama_kelas')";
          if($connection->query($add) === false) { 
              die($connection->error.__LINE__); 
              echo'Data tidak berhasil disimpan!';
          } else{
              echo'success';
          }
          } else{
            echo 'Posisi/Jabatan '.$nama_kelas.' sudah ada!';
          }
      }else{
        /* --  Update data -- */
        $update="UPDATE kelas SET nama_kelas='$nama_kelas' WHERE kelas_id='$id'"; 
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

  
/* --------------- Delete ------------*/
    break;
    case 'delete':
        $id       = anti_injection(epm_decode($_POST['id']));
        $query_kelas ="SELECT kelas.kelas_id,user.kelas FROM kelas
        JOIN user ON kelas.kelas_id =user.kelas WHERE kelas.kelas_id='$id'";
        $result_kelas = $connection->query($query_kelas);
        if(!$result_kelas->num_rows > 0){
          $row = $result_kelas->fetch_assoc();
            /* Script Delete Data ------------*/
              $deleted = "DELETE FROM kelas WHERE kelas_id='$id'";
              if($connection->query($deleted) === true) {
                echo'success';
              } else { 
                //tidak berhasil
                echo'Data tidak berhasil dihapus.!';
                die($connection->error.__LINE__);
              }

        }else{
          echo 'Data Kelas ini aktif atau digunakan!';
        }
   

break;
}}