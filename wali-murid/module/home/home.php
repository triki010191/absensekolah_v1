<?php 
if ($mod ==''){
    header('location:../404');
    echo'kosong';
}else{
include_once 'module/sw-header.php';
if(isset($_COOKIE['wali'])){

 
echo'
<!-- App Capsule -->
    <div id="appCapsule">
        <!-- Wallet Card -->
        <div class="section wallet-card-section pt-1">
            <div class="wallet-card">
                <!-- Balance -->
                <div class="balance">
                    <div class="left">
                        <p>Selamat '.$salam.'<br>
                        <b>'.ucfirst($data_user['nama_lengkap']).'</b></p>
                    </div>
                </div>

                <!-- * Balance -->
                <!-- Wallet Footer -->
                <div class="wallet-footer">

                    <div class="item">
                        <a href="./history">
                            <div class="icon-wrapper bg-danger">
                                <ion-icon name="document-text-outline"></ion-icon>
                            </div>
                            <strong>Rekap Absensi</strong>
                        </a>
                    </div>

                    <div class="item">
                        <a href="./izin">
                            <div class="icon-wrapper bg-info">
                                <ion-icon name="documents-outline"></ion-icon>
                            </div>
                            <strong>Izin</strong>
                        </a>
                    </div>

                   <div class="item">
                        <a href="javascript:void(0);" class="btn-open-chat">
                            <div class="icon-wrapper bg-success">
                                <ion-icon name="chatbubble-ellipses-outline"></ion-icon>
                            </div>
                            <strong>Percakapan</strong>
                        </a>
                    </div>

                    <div class="item">
                        <a href="./profile">
                            <div class="icon-wrapper bg-warning">
                            <ion-icon name="person-outline"></ion-icon>
                            </div>
                            <strong>Profil</strong>
                        </a>
                    </div>
                </div>
                <!-- * Wallet Footer -->';
                    if($data_user['user_id']== 0 OR $data_user['user_id']== '' OR $data_user['alamat']==''){
                        echo' <hr>Silahkan lengkapi Profile Anda';
                    }else{
                        echo'<hr><b>Siswa : '.$siswa.'</b>';
                    }
                echo'
            </div>
        </div>
        <!-- Wallet Card -->


    <div class="section mt-4">
        <div class="section-title mb-1">Absensi Bulan
            <select class="select select-change text-primary" required>';
            $bulan_nama =array(1=>"Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
            for($bulan=1; $bulan<=12; $bulan++){
              if($bulan<=$month ) {
                echo'<option value="'.$bulan.'" selected>'.$bulan_nama[$bulan].'</option>';
              }else { 
                echo'<option value="'.$bulan.'">'.$bulan_nama[$bulan].'</option>'; 
              }
            }
              echo'
            </select><span class="text-primary">'.$year.'</span>
        </div>

        <div class="transactions">
            <div class="row">
                <div class="load-data" style="display:contents"></div>   
            </div>

        </div>
    </div>

   
        <div class="section mt-2 mb-2">
            <div class="section-title">1 Minggu Terakhir</div>
                <div class="transactions">';
                    $query_absen ="SELECT tanggal,absen_in,absen_out,status_masuk,status_pulang FROM absen WHERE YEARWEEK(tanggal)=YEARWEEK(NOW()) AND  user_id='$data_user[user_id]' ORDER BY absen_id ASC";
                    $result_absen = $connection->query($query_absen);
                    if($result_absen->num_rows > 0){
                        while($data_absen = $result_absen->fetch_assoc()){
                            if($data_absen['status_masuk']=='Telat'){
                                $status='<span class="text-primary">Telat</span>';
                              }
                              elseif ($data_absen['status']='Tepat Waktu') {
                                $status='<span class="text-primary">Tepat</span>';
                              }
                              else{
                                $status='';
                              }

                              if($data_absen['absen_out']=='00:00:00'){
                                $status_pulang='<small class="badge badge-warning" style="font-size:9px">Belum Absen</small>';
                              }
                              elseif($data_absen['status_pulang']=='Pulang Cepat'){
                                $status_pulang='<small class="badge badge-danger" style="font-size:9px">Pulang Cepat</small>';
                              }
                              else{
                                $status_pulang='';
                              }

                              if($data_absen['absen_out']=='00:00:00'){
                                $absen_pulang = 'Belum Absen';
                              }else{
                                $absen_pulang = $data_absen['absen_out'];
                              }
                            echo'
                             <a href="#" class="item">
                                <div class="detail">
                                    <div>
                                        <p class="mb-1">'.tgl_ind($data_absen['tanggal']).'</p>
                                        <p><span class="mr-2"><i class="fas fa-sign-in-alt text-success"></i> : '.$data_absen['absen_in'].'</span> 
                                        <span class="mr-2"><i class="fas fa-sign-out-alt text-danger"></i> : '.$absen_pulang.' '.$status_pulang.'</p>
                                    </div>
                                </div>
                                <div class="right">
                                    '.$status.'
                                </div>
                            </a>';
                        }
                    }else{
                        echo'<p>Saat ini belum ada Data Absensi</p>';
                    }
                  echo'     
                </div> 
            </div>
        </div>
</div>';

}
  include_once 'module/sw-footer.php';
} ?>