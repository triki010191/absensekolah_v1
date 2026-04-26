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
case 'filtering':

if(!$_POST['kelas'] =='' AND !$_POST['tanggal'] =='') {
  $tanggal = date('Y-m-d', strtotime($_POST['tanggal']));
  $kelas = anti_injection($_POST['kelas']);
  $filter ="user.kelas='$kelas' AND absen.tanggal='$tanggal'";
} 
else{
  $tanggal = $date;
  $filter = "absen.tanggal='$date'";
}

$limit=30; 
$no =0;
if(isset($_GET['halaman'])){
$halaman = mysqli_real_escape_string($connection,$_GET['halaman']);}
else{$halaman = 1;} $offset = ($halaman - 1) * $limit;

$query_absen ="SELECT absen.*,user.nisn,user.nama_lengkap,kelas.nama_kelas FROM absen
  INNER JOIN user ON absen.user_id = user.user_id
  INNER JOIN kelas ON user.kelas = kelas.kelas_id WHERE $filter ORDER BY absen.absen_in ASC LIMIT $offset, $limit";
  $result_absen = $connection->query($query_absen);
  
  echo'
    <table class="table align-items-center table-flush table-striped datatable" style="width:100%">
      <thead class="thead-light">
        <tr>
          <th class="text-center" width="5">No</th>
          <th>NISN</th>
          <th>Nama</th>
          <th>Kelas</th>
          <th>Jam Masuk</th>
          <th>Jam Pulang</th>
        </tr>
      </thead>
      <tbody>';
      if($result_absen->num_rows > 0){
        while($data_absen = $result_absen->fetch_assoc()){
          $no++;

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
            <td>'.strip_tags($data_absen['nama_kelas']).'</td>
            <td>'.$data_absen['absen_in'].''.$kehadiran.'</td>
            <td>'.$data_absen['absen_out'].''.$kehadiran.'</td>
          </tr>';
      }}
      echo'
      </tbody>
    </table>

    <nav>
    <ul class="pagination justify-content-center">';
    $query_pagination = "SELECT COUNT(absen.absen_id) AS jumData FROM absen
    INNER JOIN user ON absen.user_id = user.user_id
    INNER JOIN kelas ON user.kelas = kelas.kelas_id WHERE $filter";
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
                      if ($i == $halaman) echo '<li class="page-item active"><a class="page-link btn-pagination"href="#" data-id="'.$i.'">'.$i.'</a></li>';
                      else echo '<li class="page-item"><a class="page-link btn-pagination"  href="javascript:void(0)" data-id="'.$i.'">'.$i.'</a></li>';

              if($i==1 && $halaman >= 4) echo '<li class="disabled"><a href="#">..</a></li>';

          }}

          //menampilkan link Next >>
          if ($halaman < $jumPage){echo'<li class="page-item"><a class="page-link btn-pagination" href="javascript:void(0);" data-id="'.($halaman+1).'">»</a></li>';
          }

    echo'
    </ul>
  </nav>';?>
  <script type="text/javascript">
    $(".load-data .datatable").dataTable({
      "iDisplayLength":35,
      "aLengthMenu": [[35, 40, 50, -1], [35, 40, 50, "All"]],
      paginate :false,
      language: {
          paginate: {
            previous: "<i class='fas fa-angle-left'>",
            next: "<i class='fas fa-angle-right'>"
          }
        },
  });
  </script>
<?php
break;
}}