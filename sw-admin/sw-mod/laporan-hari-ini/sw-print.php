<?php session_start();
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}
else{
require_once '../../../sw-library/sw-config.php';
include('../../../sw-library/sw-function.php');
require_once '../../login/user.php';
include_once '../../../sw-library/vendor/autoload.php';
$no = 0;

switch (@$_GET['action']){
case 'print':
if(isset($_GET['tanggal'])){
  $tanggal = date('Y-m-d', strtotime($_GET['tanggal']));
  $filter ="absen.tanggal='$tanggal'";
} 
else{
  $tanggal = $date;
  $filter = "absen.tanggal='$date'";
}

if(isset($_GET['kelas'])){
  $kelas = anti_injection($_GET['kelas']);
  if($kelas !==''){
      $filter_kelas ="AND kelas='$kelas'";
  }else{
      $filter_kelas='';
  }
} 
else{
      $filter_kelas = "";
}

$query_absen ="SELECT absen.*,user.nisn,nama_lengkap,kelas FROM absen
INNER JOIN user ON absen.user_id = user.user_id WHERE $filter $filter_kelas ORDER BY absen.tanggal ASC";
$result_absen = $connection->query($query_absen);
if($result_absen->num_rows > 0){

  if(!empty($_GET['tipe']=='pdf')){
    $mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => 'A4-P']);
    ob_start();
  }

  if(!empty($_GET['tipe']=='excel')){
    header('Content-Type: application/vnd.ms-excel');  
    header('Content-disposition: attachment; filename=Laporan-hari-ini-'.$date.'.xls'); 
  }
  
echo'
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="s-widodo.com">
    <meta name="author" content="s-widodo.com">
    <title>Laporan Absensi hari ini</title>
    <style>

    body{font-family:Arial,Helvetica,sans-serif}
    .text-center{
      text-align: center;
    }
    
    .kop {
      position:relative;
      display:contents;
      margin:0px 0px 20px 0px;
    }

    .kop img{
      width:100%;
      height:auto;
    }

    table.datatable{
      width:100%;
      background-color:#fff;
      border-collapse:collapse;
      border-width:1px;
      border-color:#b3b3b3;
      border-style:solid;
      color:#000;
      margin:10px 0px 0px 0px;
  }
    table.datatable td,table.datatable th{
      border-width:1px;
      border-color:#b3b3b3;
      border-style:solid;
      padding:5px;text-align:left;
      
    }
    table.datatable th{
      background-color:#666666;
      color:#ffffff;
    }
    table.datatable td.text-center,
    table.datatable th.text-center{text-align:center}

    .badge {
      font-size: 66%;
      font-weight: 600;
      line-height: 1;
      display: inline-block;
      padding: 0.35rem 0.375rem;
      transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
      text-align: center;
      vertical-align: baseline;
      white-space: nowrap;
      border-radius: 0.375rem;
    }
    .badge-success {
      color: #1aae6f;
      background-color: #b0eed3;
    }
    
    .badge-danger {
      color: #f80031;
      background-color: #fdd1da;
    }

    .badge-warning {
      color: #f80;
      background-color: #fdd1da;
    }

    .rounded {
      border-radius: 0.375rem !important;
    }

    </style>';
    if(!empty($_GET['tipe']=='print')){
      echo'
      <script>
        window.onafterprint = window.close;
        window.print();
      </script>';
    }
    echo'
</head>
<body>

  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="kop text-center">
          <img src="../../../sw-content/'.strip_tags($site_kop).'" class="imaged w100 rounded">
        </div>

        <div class="mt-3">Laporan Absensi Tanggal : '.format_hari_tanggal($tanggal).'</div>
      </div>

      <div class="col-md-12">
          <table class="datatable mt-3">
              <thead>
                <tr>
                  <th style="width:20px" class="text-center">No</th>
                  <th>NISN</th>
                  <th>Nama</th>
                  <th>Kelas</th>
                  <th class="text-center">Jam Masuk</th>
                  <th class="text-center">Jam Pulang</th>
                </tr>
              </thead>
              <tbody>';
                while ($data_absen = $result_absen->fetch_assoc()){$no++;
                  $query_kelas ="SELECT * FROM kelas WHERE kelas_id='$data_absen[kelas]'";
                  $result_kelas = $connection->query($query_kelas);
                  $data_kelas = $result_kelas->fetch_assoc();

                  if($data_absen['kehadiran'] =='Hadir'){
                    $kehadiran = '';
                  }else{
                    $kehadiran ='<br><span class="badge badge-warning">'.strip_tags($data_absen['kehadiran']).'</span>';
                  }

                echo'
                <tr>
                  <td class="text-center">'.$no.'</td>
                  <td>'.strip_tags($data_absen['nisn']).'</td>
                  <td>'.strip_tags($data_absen['nama_lengkap']).'</td>
                  <td>'.strip_tags($data_kelas['nama_kelas']).'</td>
                  <td class="text-center">'.$data_absen['absen_in'].''.$kehadiran.'</td>
                  <td class="text-center">'.$data_absen['absen_out'].''.$kehadiran.'</td>
                </tr>';
                }
              echo'
              </tbody>
          </table>
      </div>
    </div>
  </div>
</body>
</html>';

if(!empty($_GET['tipe']=='pdf')){
  $former = error_reporting(E_ALL ^ E_NOTICE);
  $mpdf->debug = true;
  $mpdf->useSubstitutions=false;
  $mpdf->simpleTables = true;
  $html = ob_get_contents(); 
  ob_end_clean();
  $mpdf->WriteHTML(utf8_encode($html));
  $mpdf->Output("Laporan-hari-ini-$date.pdf" ,'I');
}

}else{
  echo'<div style="font-size:30px;text-align:center;margin-top:30px;">Data tidak ditemukan</div>
  <center><button onclick="window.close();" style="background:#111111;padding:8px 20px;color:#ffffff;border-radius:10px;">KEMBALI</button></center>';
}

break;
}}