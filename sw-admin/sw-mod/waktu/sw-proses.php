<?php session_start();
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}
else{
require_once'../../../sw-library/sw-config.php';
include('../../../sw-library/sw-function.php');
require_once'../../login/user.php';
require_once'../../../sw-library/phpqrcode/qrlib.php'; 

switch (@$_GET['action']){
/* ---------- ADD  ---------- */
case 'add':
    $item = $_POST['item'];
    for($i = 0; $i < sizeof($item); $i++){
      $hari         = htmlentities($item[$i]);
      $jam_masuk    = $_POST["jam_masuk"][$i];
      $jam_telat    = $_POST["jam_telat"][$i];
      $jam_pulang   = $_POST["jam_pulang"][$i];
      $active       = $_POST["active"][$i];

      $update="UPDATE waktu SET jam_masuk='$jam_masuk',
      jam_telat='$jam_telat',
      jam_pulang='$jam_pulang',
      active='$active' WHERE hari='$hari'";
      
      $connection->query($update);
    }
    echo'success';
 
  
   

break;
}}