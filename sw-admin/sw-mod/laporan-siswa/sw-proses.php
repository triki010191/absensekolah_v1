<?php session_start();
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}
else{
require_once'../../../sw-library/sw-config.php';
require_once'../../../sw-library/sw-function.php';
require_once'../../login/user.php';

switch (@$_GET['action']){
case 'dropdown':
  if (empty($_POST['kelas'])) {
    $kelas = '';
  } else {
    $kelas = anti_injection($_POST['kelas']);
  }

$query_siswa = "SELECT user_id,nama_lengkap FROM user WHERE kelas='$kelas'";
$result_siswa = $connection->query($query_siswa);
if($result_siswa->num_rows > 0) {
  while($data_siswa = $result_siswa->fetch_assoc()){
    echo'<option value="'.$data_siswa['user_id'].'">'.strip_tags($data_siswa['nama_lengkap']).'</option>';
  }
}else{
  echo'<option value="">Data tidak ditemukan</option>';
}


break;
case 'filtering':
$warna      = '';
$background = '';
$jumlah_libur = 0;
$jumlah_libur_nasional = 0;
$jumlah_izin = 0;

if(isset($_POST['bulan']) OR isset($_POST['tahun'])){
  $bulan    = anti_injection($_POST['bulan']);
  $tahun    = anti_injection($_POST['tahun']);
} else{
  $bulan    = date ("m");
  $tahun    = date("Y");
}

/** Filter Siswa */
if(isset($_POST['siswa'])){
  $siswa  = anti_injection($_POST['siswa']);
  //$filter ="WHERE absen.user_id='$siswa'";
} 
else{
  //$filter = "";
}

$hari       = date("d");
$jumlahhari = date("t",mktime(0,0,0,$bulan,$hari,$tahun));
echo'
<table class="table align-items-center table-flush table-striped datatable" style="width:100%">
  <thead class="thead-light">
    <tr>
      <th class="text-center" width="10">No</th>
      <th>Tanggal</th>
      <th>Siswa</th>
      <th>Kelas</th>
      <th>Tolerasi</th>
      <th>Jam Masuk</th>
      <th>Jam Pulang</th>
      <th class="text-center">Status</th>
      <th class="text-center">Aksi</th>
    </tr>
  </thead>
<tbody>';
                
for ($d=1;$d<=$jumlahhari;$d++) {
  $tanggal  = ''.$tahun.'-'.$bulan.'-'.$d.'';
  $hari_libur = date('D',strtotime($tanggal));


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

  if(isset($_POST['bulan']) OR isset($_POST['tahun']) OR isset($_POST['siswa'])){
    $siswa  = anti_injection($_POST['siswa']);
    $bulan    = anti_injection($_POST['bulan']);
    $tahun    = anti_injection($_POST['tahun']);
    $filter = "WHERE absen.tanggal='$tanggal' AND MONTH(absen.tanggal)='$bulan' AND year(absen.tanggal)='$tahun' AND absen.user_id='$siswa'";

  $query_absen ="SELECT absen.user_id,absen.jam_toleransi,absen.tanggal,absen.absen_in,absen.absen_out,absen.status_masuk,absen.status_pulang,absen.map_in,absen.map_out,absen.kehadiran,user.nisn,user.nama_lengkap,kelas.nama_kelas FROM absen
  INNER JOIN user ON absen.user_id = user.user_id
  INNER JOIN kelas ON user.kelas = kelas.kelas_id $filter";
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
      }else{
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

    if($data_absen['map_in'] =='-' OR $data_absen['map_in'] ==''){
      $map_in ='';
    }else{
      $map_in = '<a href="https://www.google.com/maps/place/'.$data_absen['map_in'].'" class="btn btn-success btn-sm" target="_blank"><i class="fas fa-map-marker-alt"></i> IN</a>';
    }

    if($data_absen['map_out'] =='-' OR $data_absen['map_out'] ==''){
      $map_out ='';
    }else{
      $map_out = '<a href="https://www.google.com/maps/place/'.$data_absen['map_out'].'" class="btn btn-info btn-sm" target="_blank"><i class="fas fa-map-marker-alt"></i> OUT</a>';
    }

  echo'         
    <tr style="background:'.$background.';color:'.$warna.'">
      <td>'.$d.'</td>
      <td>'.tanggal_ind($tanggal).'</td>
      <td>'.strip_tags($data_absen['nama_lengkap']).'</td>
      <td>'.strip_tags($data_absen['nama_kelas']).'</td>
      <td>'.strip_tags($data_absen['jam_toleransi']).'</td>
      <td>'.$data_absen['absen_in'].' '.$status_masuk.'</td>
      <td>'.$data_absen['absen_out'].' '.$status_pulang.'</td>
      <td class="text-center">'.$status.'</td>
      <td class="text-center">'.$map_in.' '.$map_out.'</td>
    </tr>';
  }else{
    echo'
    <tr style="background:'.$background.';color:'.$warna.'">
      <td>'.$d.'</td>
      <td>'.tanggal_ind($tanggal).'</td>
      <td>-</td>
      <td>-</td>
      <td>-</td>
      <td>-</td>
      <td>-</td>
      <td class="text-center">'.$status.'</td>
      <td class="text-center">-</td>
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

  $alpha = $jumlahhari  - $jumlah_hadir - $jumlah_libur - $jumlah_libur_nasional - $jumlah_izin;

echo'
<div class="card-body">
  <div class="row">
      <div class="col-md-2">
        <p>Hadir : <span class="badge badge-success">'.$jumlah_hadir.'</span></p>
      </div>

      <div class="col-md-2">
          <p>Terlambat : <span class="badge badge-info">'.$jumlah_telat.'</span></p>
      </div>
        
      <div class="col-md-2">
        <p>Alpha : <span class="badge badge-danger">'.$alpha.'</span></p>
      </div>';
       foreach ($izin_list as $izin_nama) {
        $izin_nama_escaped = $connection->real_escape_string($izin_nama);
        $izin_nama_escaped = str_replace(["\\'", "'"], "", $izin_nama_escaped)."";
        $query_izin = "SELECT absen_id FROM absen WHERE $filter_jumlah AND kehadiran='$izin_nama_escaped'";
        $result_izin = $connection->query($query_izin);
      echo'
      <div class="col-md-2">
        <p>'.$izin_nama_escaped.' : <span class="badge badge-info">'.$result_izin->num_rows.'</span></p>
      </div>';
      }
    echo'
  </div>
</div>';?>

  <script type="text/javascript">
      $(".load-data .datatable").dataTable({
        "iDisplayLength":35,
        "aLengthMenu": [[35, 40, 50, -1], [35, 40, 50, "All"]],
        language: {
            paginate: {
              previous: "<i class='fas fa-angle-left'>",
              next: "<i class='fas fa-angle-right'>"
            }
          },
    });
    $(".open-popup-link").magnificPopup({type:"image"});
  </script>

<?php
break;
}}