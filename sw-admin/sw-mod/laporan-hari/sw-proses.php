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
case 'dropdown':
  if (empty($_POST['kelas'])) {
    $kelas = '';
  } else {
    $kelas = anti_injection($_POST['kelas']);
  }

$query_siswa = "SELECT user_id,nama_lengkap FROM user WHERE kelas='$kelas'";
$result_siswa = $connection->query($query_siswa);
if($result_siswa->num_rows > 0) {
echo'<option value="">Semua Siswa</option>';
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
if(!empty($_POST['kelas']) AND !empty($_POST['siswa'])){
  $kelas  = anti_injection($_POST['kelas']);
  $siswa  = anti_injection($_POST['siswa']);
  $filter_siswa = "WHERE kelas='$kelas' AND user_id='$siswa'";
  $pagination   = "WHERE kelas='$kelas' AND user_id='$siswa'";
}else{
  $kelas        = anti_injection($_POST['kelas']);
  $filter_siswa = "WHERE kelas='$kelas'";
  $pagination   = "WHERE kelas='$kelas'";
}


if(isset($_POST['kelas'])){
  $kelas  = anti_injection($_POST['kelas']);
  //$filter ="WHERE absen.user_id='$siswa'";
} 

$hari       = date("d");
$jumlahhari = date("t",mktime(0,0,0,$bulan,$hari,$tahun));
$kolom = $jumlahhari * 2;

$izin_list = [];
$jumlah_kolom = 0;
$query_status_izin = "SELECT nama FROM lain_lain WHERE tipe='izin'";
$result_status_izin = $connection->query($query_status_izin);
while ($row = $result_status_izin->fetch_assoc()) {
    $izin_list[] = "'{$row['nama']}'";
    $jumlah_kolom++;
}
$jumlah_kolom = $jumlah_kolom +  3;

echo'
<div class="table-responsive" style="overflow-x: auto!important;">
<table class="table align-items-center table-bordered datatable" style="width:100%">
  <thead class="thead-light">
    <tr>
      <th rowspan="3" width="40" class="text-center" style="vertical-align: middle;">No</th>
      <th rowspan="3" style="vertical-align: middle;">Nama Siswa</th>
      <th rowspan="3" style="vertical-align: middle;">Kelas</th>
      <th class="text-center" colspan="'.$kolom.'">'.ambilbulan($month).'</th>
      <th class="text-center" colspan="'.$jumlah_kolom.'">Keterangan</th>
    </tr>
    <tr>';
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
            $background = '#f6f9fc';
            $status     = '-';
          }
        }
      echo'
        <th width="50" colspan="2" class="text-center" style="background:'.$background.';color:'.$warna.'">'.date('D', strtotime($tanggal)).'<br>'.$d.'</th>';
    }
      echo'
      <th width="50" rowspan="2" class="text-center">H</th>
      <th width="50" rowspan="2" class="text-center">T</th>
      <th width="50" rowspan="2" class="text-center">A</th>';
      foreach ($izin_list as $izin_nama) {
        $izin_nama_escaped = $connection->real_escape_string($izin_nama);
        $izin_nama_escaped = str_replace(["\\'", "'"], "", $izin_nama_escaped)."";
      echo'<th width="50" rowspan="2" class="text-center">'.$izin_nama_escaped.'</th>';
      }
      echo'
      </tr>
      <tr>';
      for ($d=1;$d<=$jumlahhari;$d++) {
        echo'
        <th class="text-center">Masuk</th>
        <th class="text-center">Pulang</th>';
      }
      echo'
      </tr>
  </thead>
<tbody>';
    $limit=30; 
    $no =0;
    if(isset($_GET['halaman'])){
    $halaman = mysqli_real_escape_string($connection,$_GET['halaman']);}
    else{$halaman = 1;} $offset = ($halaman - 1) * $limit;

    $query_siswa ="SELECT user.user_id,user.nama_lengkap,kelas.nama_kelas FROM user
    INNER JOIN kelas  ON user.kelas = kelas.kelas_id $filter_siswa ORDER BY user.user_id ASC LIMIT $offset, $limit";
    $result_siswa = $connection->query($query_siswa);
    if($result_siswa->num_rows > 0){
      while ($data_siswa = $result_siswa->fetch_assoc()){$no++;
       echo'
      <tr>
        <td class="text-center">'.$no.'</td>
        <td width="150">'.strip_tags($data_siswa['nama_lengkap']).'</td>
        <td width="150">'.strip_tags($data_siswa['nama_kelas']).'</td>';
        for ($d=1;$d<=$jumlahhari;$d++){
          $tanggal  = ''.$tahun.'-'.$bulan.'-'.$d.'';
          $filter = "WHERE tanggal='$tanggal' AND MONTH(tanggal)='$bulan' AND year(tanggal)='$tahun' AND user_id='$data_siswa[user_id]'";

          $query_absen ="SELECT tanggal,absen_in,absen_out,status_masuk,status_pulang,kehadiran FROM absen $filter";
          $result_absen = $connection->query($query_absen);
            if($result_absen->num_rows > 0){
              $data_absen = $result_absen->fetch_assoc();

              if($data_absen['status_masuk']=='Tepat Waktu'){
                $status_masuk ='<span class="badge badge-success">'.$data_absen['status_masuk'].'</span>';
              }elseif($data_absen['status_masuk']=='Telat'){
                  $status_masuk ='<span class="badge badge-danger">'.$data_absen['status_masuk'].'</span>';
              }else{
                if($data_absen['kehadiran'] =='Izin'){
                  $status_masuk ='<span class="badge badge-warning">Izin</span>';
                }else{
                  $status_masuk ='';
                }
                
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

            echo'
              <td class="text-center">'.$data_absen['absen_in'].'<br>'.$status_masuk.'</td>
              <td class="text-center">'.$data_absen['absen_out'].'<br>'.$status_pulang.'</td>';
            }else{
              echo'
              <td class="text-center"><i class="fas fa-times"></i></td>
              <td class="text-center"><i class="fas fa-times"></i></td>';
            }
          }

          $filter_jumlah = "MONTH(tanggal)='$bulan' AND year(tanggal)='$tahun' AND user_id='$data_siswa[user_id]'";
          
          $query = "SELECT 
              SUM(CASE WHEN kehadiran = 'Hadir' THEN 1 ELSE 0 END) AS jumlah_hadir,
              SUM(CASE WHEN status_masuk = 'Telat' THEN 1 ELSE 0 END) AS jumlah_telat
            FROM absen WHERE $filter_jumlah";
          $result = $connection->query($query);
          $data = $result->fetch_assoc();
          $jumlah_hadir = strip_tags($data['jumlah_hadir']??'0');
          $jumlah_telat = strip_tags($data['jumlah_telat']??'0');

    
          $izin_nama_str = implode(",", $izin_list); // Format: 'Izin Sakit','Izin Dinas'
          $query_izin = "SELECT absen_id FROM absen WHERE $filter_jumlah AND kehadiran IN ($izin_nama_str)";
          $result_izin = $connection->query($query_izin);
          $jumlah_izin = $result_izin->num_rows;

          $alpha = $jumlahhari  - $jumlah_hadir - $jumlah_libur - $jumlah_libur_nasional - $jumlah_izin;

          echo'
          <td width="50" class="text-center"><span class="badge badge-success">0'.$jumlah_hadir.'</span></td>
          <td width="50" class="text-center"><span class="badge badge-warning">'.$jumlah_telat.'</span></td>
          <td width="50" class="text-center"><span class="badge badge-danger">'.$alpha.'</span></td>';
          foreach ($izin_list as $izin_nama) {
            $izin_nama_escaped = $connection->real_escape_string($izin_nama);
            $izin_nama_escaped = str_replace(["\\'", "'"], "", $izin_nama_escaped)."";
            $query_izin = "SELECT absen_id FROM absen WHERE $filter_jumlah AND kehadiran='$izin_nama_escaped'";
            $result_izin = $connection->query($query_izin);
            echo'<td width="50" class="text-center"><span class="badge badge-primary">'.$result_izin->num_rows.'</span></td>';
          }
          echo'
      </tr>';

      }

    echo'
      </tbody>
    </table>
  </div>
        <nav>
          <ul class="pagination justify-content-center mt-3">';
          $query_pagination = "SELECT COUNT(user_id) AS jumData FROM user $pagination";
          $result_pagination = $connection->query($query_pagination);
            $data  = $result_pagination->fetch_assoc();
            $jumData = $data['jumData'];
            $jumPage = ceil($jumData/$limit);
                //menampilkan link << Previou
                if ($halaman > 1){echo '<li class="page-item"><a class="page-link btn-pagination" href="javascript:void(0);" data-id="'.($halaman-1).'">«</a></li>';}
                //menampilkan urutan paging
                    for($i = 1; $i <= $jumPage; $i++){
                //mengurutkan agar yang tampil i+3 dan i-3
                    if ((($i >= $halaman - 1) && ($i <= $halaman + 4)) || ($i == 1) || ($i == $jumPage)){
                        if($i==$jumPage && $halaman <= $jumPage-4)
                            echo'<li class="disabled"><a href="#">..</a></li>';
                            if ($i == $halaman) echo '<li class="page-item active"><a class="page-link btn-pagination" href="#" data-id="'.$i.'">'.$i.'</a></li>';
                            else echo '<li class="page-item"><a class="page-link btn-pagination"  href="javascript:void(0)" data-id="'.$i.'">'.$i.'</a></li>';

                    if($i==1 && $halaman >= 4) echo '<li class="disabled"><a href="#">..</a></li>';

                }}

                //menampilkan link Next >>
                if ($halaman < $jumPage){echo'<li class="page-item"><a class="page-link btn-pagination" href="javascript:void(0);" data-id="'.($halaman+1).'">»</a></li>';
                }

          echo'
          </ul>
        </nav>';
  
    }else{
      echo'Tidak Ada data siswa';
    }

break;
}}?>