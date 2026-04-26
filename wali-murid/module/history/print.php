<?php session_start();
    require_once'../../../sw-library/sw-config.php'; 
    require_once'../../../sw-library/sw-function.php';
    include_once'../../../sw-library/vendor/autoload.php';
    require_once '../../module/oauth/user.php';


if(isset($_GET['from']) OR isset($_GET['to'])){
  $from = date('Y-m-d', strtotime($_GET['from']));
  $to   = date('Y-m-d', strtotime($_GET['to']));
  $filter ="tanggal BETWEEN '$from' AND '$to'";
} 
else{
  $filter ="MONTH(tanggal) ='$month'";
}

$query_absen ="SELECT tanggal,absen_in,absen_out,status_masuk,status_pulang,kehadiran FROM absen WHERE user_id='$data_user[user_id]' AND $filter ORDER BY absen_id DESC";
$result_absen = $connection->query($query_absen);
if($result_absen->num_rows > 0){
    

      $query_siswa ="SELECT nama_lengkap FROM user WHERE user_id='$data_user[user_id]'";
      $result_siswa = $connection->query($query_siswa);
      if($result_siswa->num_rows > 0){
          $data_siswa = $result_siswa->fetch_assoc();
          $siswa = strip_tags($data_siswa['nama_lengkap']);
      }else{
          $siswa = '';
      }

$mpdf = new \Mpdf\Mpdf();
ob_start();
echo'
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Data Absensi '.$siswa.'</title>
    <style>
    body{font-family:Arial,Helvetica,sans-serif}.container_box{position:relative}.container_box .row h3{padding:10px 0;line-height:25px;font-size:20px;margin:5px 0 15px;text-transform: uppercase;}.container_box .text-center{text-align:center}.container_box .content_box{position:relative}.container_box .content_box .des_info{margin:20px 0;text-align:right}.container_box h3{
      font-size:30px;}
    table.customTable{width:100%;background-color:#fff;border-collapse:collapse;border-width:1px;border-color:#b3b3b3;border-style:solid;color:#000}table.customTable td,table.customTable th{border-width:1px;border-color:#b3b3b3;border-style:solid;padding:5px;text-align:left}table.customTable thead{background-color:#f6f3f8}.text-center{text-align:center}.badge-danger,a.badge-danger{background:#ff396f!important}.badge-success,a.badge-success{background:#1dcc70!important}.badge-warning,a.badge-warning{background:#ffb400!important;color:#fff}.badge-info,a.badge-info{background:#754aed!important}.badge{font-size:12px;line-height:1em;border-radius:100px;letter-spacing:0;height:22px;min-width:22px;padding:0 6px;display:inline-flex;align-items:center;justify-content:center;font-weight:400;color:#fff}
    </style>
</head>
<body>
<section class="container_box">
      <div class="row">';
      if(isset($_GET['from']) OR isset($_GET['to'])){
         echo'<h3 class="text-center">DATA ABSENSI PER TANGGAl '.tanggal_ind($from).' S/D '.tanggal_ind($to).'<br>'.$siswa.'</h3>';
      }else{
        echo'<h3 class="text-center">DATA ABSENSI BULAN '.ambilbulan($month_en).' '.$year.'<br>'.$siswa.'</h3>';
      }
    echo'
      <div class="content_box">
        <table class="customTable">
          <thead>
            <tr>
              <th class="text-center">No.</th>
              <th>Tanggal</th>
              <th>Waktu Masuk</th>
              <th>Waktu Pulang</th>
            </tr>
          </thead>
        <tbody>';
        $no=0;
        while ($data_absen = $result_absen->fetch_assoc()){$no++;
          if($data_absen['status_masuk']=='Telat'){
            $status=' <span class="badge badge-danger" style="font-size:10px">Telat</span>';
          }
          elseif ($data_absen['status_masuk']='Tepat Waktu') {
            $status='<span class="badge badge-success" style="font-size:10px">Tepat Waktu</span>';
          }
          else{
            $status='';
          }
    
          if($data_absen['absen_out']=='00:00:00'){
            $status_pulang='<small class="badge badge-warning" style="font-size:10px">Belum Absen</small>';
          }
          elseif($data_absen['status_pulang']=='Pulang Cepat'){
            $status_pulang='<small class="badge badge-danger" style="font-size:10px">Pulang Cepat</small>';
          }
          else{
            $status_pulang='';
          }

       echo'<tr>
              <td class="text-center">'.$no.'</td>
              <td>'.tanggal_ind($data_absen['tanggal']).'</td>
              <td>'.$data_absen['absen_in'].' '.$status.'</td>
              <td>'.$data_absen['absen_out'].' '.$status_pulang.'</td>
            </tr>';
        }

      echo'<tbody>
      </table>';
      $query_in = "SELECT absen_id FROM absen WHERE kehadiran='Hadir' AND user_id='$data_user[user_id]' AND $filter";
      $absen_in = $connection->query($query_in);

      $query_out = "SELECT absen_id FROM absen WHERE absen_out>0 AND kehadiran='Hadir' AND user_id='$data_user[user_id]' AND $filter";
      $absen_out = $connection->query($query_out);

      $query_telat = "SELECT absen_id FROM absen WHERE status_masuk='Telat' AND kehadiran='Hadir' AND user_id='$data_user[user_id]' AND $filter";
      $absen_telat = $connection->query($query_telat);
      echo'
        <p>Masuk : <span class="badge badge-success">'.$absen_in->num_rows.'</span> |  Pulang : <span class="badge badge-danger">'.$absen_out->num_rows.'</span> | Terlambat : <span class="badge badge-info">'.$absen_telat->num_rows.'</span></p>


          <p style="margin-top:40px">Mengetahui,</p>
          <p style="margin-top:70px">_________________</p>

        </div>
      </div>
    </section>
</body>
</html>';
    $html = ob_get_contents(); 
    ob_end_clean();
    $mpdf->WriteHTML(utf8_encode($html));
    $mpdf->Output("Absensi-$date.pdf" ,'I');

  }else{
    echo'Data Absensi tidak ditemukan!';
  }

?>