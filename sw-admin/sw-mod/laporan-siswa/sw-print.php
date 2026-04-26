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
$warna      = '';
$background = '';
$jumlah_libur = 0;
$jumlah_libur_nasional = 0;
$jumlah_izin = 0;

if(isset($_GET['bulan']) OR isset($_GET['tahun'])){
  $bulan    = anti_injection($_GET['bulan']);
  $tahun    = anti_injection($_GET['tahun']);
} else{
  $bulan    = date ("m");
  $tahun    = date("Y");
}

/** Filter Siswa */
if(isset($_GET['siswa'])){
  $siswa  = anti_injection($_GET['siswa']);
  //$filter ="WHERE absen.user_id='$siswa'";
} 
else{
  //$filter = "";
}

$hari       = date("d");
$jumlahhari = date("t",mktime(0,0,0,$bulan,$hari,$tahun));

$query_siswa ="SELECT user.nama_lengkap,kelas.nama_kelas FROM user 
INNER JOIN kelas ON user.kelas = kelas.kelas_id WHERE user.user_id='$siswa'";
$result_siswa = $connection->query($query_siswa);
if($result_siswa->num_rows > 0){
  $data_siswa = $result_siswa->fetch_assoc();
  
  
  if(!empty($_GET['tipe']=='pdf')){
    $mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => 'A4-L']);
    ob_start();
  }

  if(!empty($_GET['tipe']=='excel')){
    header('Content-Type: application/vnd.ms-excel');  
    header('Content-disposition: attachment; filename=Laporan-'.$bulan.'-'.$data_siswa['nama_lengkap'].'.xls'); 
  }

echo'
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="s-widodo.com">
    <meta name="author" content="s-widodo.com">
    <title>Laporan Absensi Siswa</title>
    <style>

    body{font-family:Arial,Helvetica,sans-serif}
    .text-center{
      text-align: center;
    }
    
    .kop {
      position:relative;
      display:contents;
      margin:20px 0px 20px 0px;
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
    
    .badge-info{
      color: #0080c0;
      background-color: #4aa5ff;
    }

    .rounded {
      border-radius: 0.375rem !important;
    }

    .footer-count{
      position:relative;
      display: inline-block;
    }
    .footer-count p{
      display: inline-block;
      font-size:14px;
      margin-right:10px;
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
        
        <div class="mt-3">
        <p>Nama Siswa : '.$data_siswa['nama_lengkap'].'<br>
        Laporan Absensi Bulan : '.ambilbulan($bulan).' '.$tahun.'</p>
        </div>
      </div>

      <div class="col-md-12">
          <table class="datatable mt-3">
              <thead>
                <tr>
                  <th class="text-center" width="10">No</th>
                  <th>Tanggal</th>
                  <th>Siswa</th>
                  <th>Kelas</th>
                  <th>Tolerasi</th>
                  <th>Jam Masuk</th>
                  <th>Jam Pulang</th>
                  <th class="text-center">Status</th>
                </tr>
              </thead>
              <tbody>';
                              
for ($d=1;$d<=$jumlahhari;$d++) {
  $tanggal  = ''.$tahun.'-'.$bulan.'-'.$d.'';
  $hari_libur     = date('D',strtotime($tanggal));

  /** Menentukan Hari Libur Umum */
    $query_jumat  ="SELECT libur_hari FROM libur WHERE libur_hari='Jumat' AND active='Y'";
    $result_jumat = $connection->query($query_jumat);
    if($result_jumat->num_rows >0 ){
      $jumat = 'Fri';
    }else{
      $jumat ='';
    }

    $query_sabtu ="SELECT libur_hari FROM libur WHERE libur_hari='Sabtu' AND active='Y'";
    $result_sabtu= $connection->query($query_sabtu);
    if($result_sabtu->num_rows >0 ){
      $sabtu = 'Sat';
    }else{
      $sabtu ='';
    }

    $query_minggu ="SELECT libur_hari FROM libur WHERE libur_hari='Minggu' AND active='Y'";
    $result_minggu = $connection->query($query_minggu);
    if($result_minggu->num_rows >0 ){
      $minggu = 'Sun';
    }else{
      $minggu ='';
    }
/** End Menentukan Hari Libur Umum */


    if($hari_libur == $jumat OR $hari_libur == $sabtu OR $hari_libur == $minggu){
      $warna      ='#ffffff';
      $background ='#FF0000';
      $status     = 'Libur';
      $jumlah_libur++;
    }else{
      $query_libur  = "SELECT libur_tanggal,keterangan FROM libur_nasional WHERE libur_tanggal='$tanggal'";
    $result_libur = $connection->query($query_libur);
      if($result_libur->num_rows > 0){
        $data_libur = $result_libur->fetch_assoc();
        $warna='#ffffff';
        $background ='#FF0000';
        $jumlah_libur_nasional++;
        $status     = strip_tags($data_libur['keterangan']);
      }else{
        $warna      = '#111111';
        $background = 'transparent';
        $status     = '-';
      }
    }

  if(isset($_GET['bulan']) OR isset($_GET['tahun']) OR isset($_GET['siswa'])){
    $siswa  = anti_injection($_GET['siswa']);
    $bulan    = anti_injection($_GET['bulan']);
    $tahun    = anti_injection($_GET['tahun']);
    $filter = "WHERE absen.tanggal='$tanggal' AND MONTH(absen.tanggal)='$bulan' AND year(absen.tanggal)='$tahun' AND absen.user_id='$siswa'";


  $query_absen ="SELECT absen.user_id,absen.jam_toleransi,absen.tanggal,absen.absen_in,absen.absen_out,absen.status_masuk,absen.status_pulang,absen.kehadiran,user.nisn,user.nama_lengkap FROM absen
  INNER JOIN user ON absen.user_id = user.user_id $filter ORDER BY absen.tanggal ASC";
  $result_absen = $connection->query($query_absen);
  if($result_absen->num_rows > 0){
    $data_absen = $result_absen->fetch_assoc();

      if($data_absen['kehadiran']=='Izin'){
        $warna      ='#ffffff';
        $background ='#03acca';
        $status     = 'Izin';
        $jumlah_izin++;
      }

      if($data_absen['status_masuk']=='Tepat Waktu'){
        $status_masuk ='<span class="badge badge-success">'.$data_absen['status_masuk'].'</span>';
      }else{
          $status_masuk ='<span class="badge badge-danger">'.$data_absen['status_masuk'].'</span>';
      }

      if($data_absen['absen_out']=='00:00:00'){
        $status_pulang='';
        if($data_absen['status_pulang']=='Tepat Waktu'){
          $status_pulang ='<span class="badge badge-success">'.$data_absen['status_pulang'].'</span>';
        }else{
            $status_pulang ='<span class="badge badge-danger">'.$data_absen['status_pulang'].'</span>';
        }
      }


    if($status == 'Libur'){
      $status = 'Libur';
    }else{
      $status = '<span class="badge badge-info">'.strip_tags($data_absen['kehadiran']).'</span>';
    }

  echo'         
        <tr style="background:'.$background.';color:'.$warna.'">
          <td>'.$d.'</td>
          <td>'.tanggal_ind($tanggal).'</td>
          <td>'.strip_tags($data_siswa['nama_lengkap']).'</td>
          <td>'.strip_tags($data_siswa['nama_kelas']).'</td>
          <td>'.strip_tags($data_absen['jam_toleransi']).'</td>
          <td>'.$data_absen['absen_in'].' '.$status_masuk.'</td>
          <td>'.$data_absen['absen_out'].' '.$status_pulang.'</td>
          <td class="text-center">'.$status.'</td>
        </tr>';
        }else{
          echo'
          <tr style="background:'.$background.';color:'.$warna.'">
            <td>'.$d.'</td>
            <td>'.tanggal_ind($tanggal).'</td>
            <td>'.strip_tags($data_siswa['nama_lengkap']).'</td>
            <td>'.strip_tags($data_siswa['nama_kelas']).'</td>
            <td>-</td>
            <td>-</td>
            <td>-</td>
            <td class="text-center">'.$status.'</td>
          </tr>';
        }

        }else{
          echo'Silahkan Pilih Filter';
        }

      }
      echo'
    </tbody>
  </table>';
    $filter_jumlah = "MONTH(tanggal)='$bulan' AND year(tanggal)='$tahun' AND user_id='$siswa'";
    $query = "SELECT 
      SUM(CASE WHEN kehadiran = 'Hadir' THEN 1 ELSE 0 END) AS jumlah_hadir,
      SUM(CASE WHEN status_masuk = 'Telat' THEN 1 ELSE 0 END) AS jumlah_telat
    FROM absen WHERE $filter_jumlah";
    $result = $connection->query($query);
    $data = $result->fetch_assoc();
    $jumlah_hadir = $data['jumlah_hadir'];
    $jumlah_telat = $data['jumlah_telat'];

    $izin_list = [];
    $query_status_izin = "SELECT nama FROM lain_lain WHERE tipe='izin'";
    $result_status_izin = $connection->query($query_status_izin);
    while ($row = $result_status_izin->fetch_assoc()) {
        $izin_list[] = "'{$row['nama']}'";
    }

    $izin_nama_str = implode(",", $izin_list); // Format: 'Izin Sakit','Izin Dinas'
    $query_izin = "SELECT absen_id FROM absen WHERE $filter_jumlah AND kehadiran IN ($izin_nama_str)";
    $result_izin = $connection->query($query_izin);
    $jumlah_izin = $result_izin->num_rows;


    $alpha = $jumlahhari - $jumlah_hadir -  $jumlah_libur - $jumlah_libur_nasional - $jumlah_izin;

    echo'
      <table style="margin-top:15px">
        <tr>
          <td>Hadir : <span class="badge badge-success">'.$jumlah_hadir.'</span></td>
          <td>Terlambat : <span class="badge badge-info">'.$jumlah_telat.'</span></td>
          <td>Alpha : <span class="badge badge-danger">'.$alpha.'</span></td>';
          foreach ($izin_list as $izin_nama) {
            $izin_nama_escaped = $connection->real_escape_string($izin_nama);
            $izin_nama_escaped = str_replace(["\\'", "'"], "", $izin_nama_escaped)."";
            $query_izin = "SELECT absen_id FROM absen WHERE $filter_jumlah AND kehadiran='$izin_nama_escaped'";
            $result_izin = $connection->query($query_izin);
          echo'
          <td>'.$izin_nama_escaped.' : <span class="badge badge-info">'.$result_izin->num_rows.'</span></td>';
          }
          echo'
          
        </td>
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
      $mpdf->Output("Laporan-$bulan-".strip_tags($data_siswa['nama_lengkap']).".pdf" ,'I');
    }

  }else{
    echo'<div style="font-size:30px;text-align:center;margin-top:30px;">Data tidak ditemukan</div>
    <center><button onclick="window.close();" style="background:#111111;padding:8px 20px;color:#ffffff;border-radius:10px;">KEMBALI</button></center>';
  }


break;
}}