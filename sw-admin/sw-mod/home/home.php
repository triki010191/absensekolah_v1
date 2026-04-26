<?PHP
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}else{
$query_user  ="SELECT user_id FROM user";
$result_user =$connection->query($query_user);


$query_kelas = "SELECT kelas_id FROM kelas";
$result_kelas = $connection->query($query_kelas);

echo'
<!-- Header -->
    <div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-12 col-12">
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                  <li class="breadcrumb-item active">Dashboards</li>
                </ol>
              </nav>
            </div>
          </div>
          <!-- Card stats -->
          <div class="row">
            <div class="col-xl-3 col-md-6">
              <div class="card card-stats">
                <!-- Card body -->
                <div class="card-body">
                  <div class="row">
                    <div class="col">
                      <h5 class="card-title text-uppercase text-muted mb-0">User/Siswa</h5>
                      <span class="h2 font-weight-bold mb-0">'.$result_user->num_rows.'</span>
                    </div>
                    <div class="col-auto">
                      <div class="icon icon-shape bg-gradient-red text-white rounded-circle shadow">
                        <i class="fas fa-user"></i>
                      </div>
                    </div>
                  </div>
                  <p class="mt-3 mb-0 text-sm">
                    <span class="text-nowrap">Since last month</span>
                  </p>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-md-6">
              <a href="kelas">
              <div class="card card-stats">
                <!-- Card body -->
                <div class="card-body">
                  <div class="row">
                    <div class="col">
    
                      <h5 class="card-title text-uppercase text-muted mb-0">Kelas</h5>
                      <span class="h2 font-weight-bold mb-0">'.$result_kelas->num_rows.'</span>
                    </div>
                    <div class="col-auto">
                      <div class="icon icon-shape bg-gradient-orange text-white rounded-circle shadow">
                        <i class="fas fa-user-graduate"></i>
                      </div>
                    </div>
                  </div>
                  <p class="mt-3 mb-0 text-sm">
                    <span class="text-nowrap">Since last month</span>
                  </p>
                </div>
              </div>
              </a>
            </div>

            <div class="col-xl-3 col-md-6">
            <a href="admin">
              <div class="card card-stats">
                <!-- Card body -->
                <div class="card-body">
                  <div class="row">
                    <div class="col">
                      <h5 class="card-title text-uppercase text-muted mb-0">Admin</h5>
                      <span class="h2 font-weight-bold mb-0"></span>
                    </div>
                    <div class="col-auto">
                      <div class="icon icon-shape bg-gradient-green text-white rounded-circle shadow">
                        <i class="fas fa-user-lock"></i>
                      </div>
                    </div>
                  </div>
                  <p class="mt-3 mb-0 text-sm">
                  <span class="text-nowrap">Halaman Admin</span>
                  </p>
                </div>
              </div>
              </a>
            </div>

            <div class="col-xl-3 col-md-6">
            <a href="pengaturan">
              <div class="card card-stats">
                <!-- Card body -->
                <div class="card-body">
                  <div class="row">
                    <div class="col">
                      <h5 class="card-title text-uppercase text-muted mb-0">Pengaturan</h5>
                      <span class="h2 font-weight-bold mb-0"></span>
                    </div>
                    <div class="col-auto">
                      <div class="icon icon-shape bg-gradient-info text-white rounded-circle shadow">
                        <i class="fas fa-cogs"></i>
                      </div>
                    </div>
                  </div>
                  <p class="mt-3 mb-0 text-sm">
                    <span class="text-nowrap">Pengaturan web</span>
                  </p>
                </div>
              </div>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Page content -->
    <div class="container-fluid mt--6">
      
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-header border-0">
              <div class="row align-items-center">
                <div class="col">
                  <h3 class="mb-0">Statistik</h3>
                </div>
                
              </div>
            </div>

                  <div class="card-body">

                      <canvas id="linechart" style="height:300px"></canvas>
            
                  </div>

          </div>
        </div>
        
      </div>';
      $date = date("d-m-Y",strtotime("-6 days"));
        $D = substr($date,0,2);
        $M = substr($date,3,2)-1;
        $Y = substr($date,6,4);
        $tgl_skrg = date("Y-m-d");
        $seminggu = strtotime("-1 week +1 day",strtotime($tgl_skrg));
        $hasilnya = date('Y-m-d', $seminggu);
        //visitor
        for ($i=0; $i<=6; $i++){
          $tgl_pengujung   = strtotime("+$i day",strtotime($hasilnya));
          $hasil_pengujung = date("Y-m-d", $tgl_pengujung);
          $tanggal_visitor []= tgl_ind($hasil_pengujung);

          $query_absensi ="SELECT absen_id FROM absen WHERE tanggal='$hasil_pengujung'";
          $result_absensi = $connection->query($query_absensi);
          $absensi [] = $result_absensi->num_rows;

        }
      $tanggal_visitor = implode('","',$tanggal_visitor);?>

<script src="sw-assets/vendor/chart.js/dist/Chart.min.js"></script>
<script type="text/javascript">
     var ctx = document.getElementById("linechart").getContext("2d");
      var data = {
        labels :["<?php echo $tanggal_visitor;?>"],
          datasets: [
          {
              label: "Absensi Siswa",
              fill: false,
              lineTension: 0.1,
              backgroundColor: "#29B0D0",
              borderColor: "#29B0D0",
              pointHoverBackgroundColor: "#29B0D0",
              pointHoverBorderColor: "#29B0D0",
              data:<?php echo json_encode($absensi);?>
              },

          ]
      };
      
      var myBarChart = new Chart(ctx, {
        type: 'line',
        data: data,
        options: {
        legend: {
        display: true
      },
     
        scales: {
        yAxes: [{
        ticks: {
        min: 0,
      }
      }],
        xAxes: [{
        gridLines: {
        color: "rgba(0, 0, 0, 0)",
        }
      }]
      }}
});
</script>
<?php }?>
