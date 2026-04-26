<?php
require_once'../../../sw-library/sw-config.php';
require_once'../../../sw-library/sw-function.php';
require_once'../../../sw-library/csrf.php';
require_once'../oauth/user.php';

$expired_cookie = time() + 60 * 60 * 24 * 30;

switch (@$_GET['action']){
case 'load-data':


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