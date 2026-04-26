<?php if ($mod ==''){
    header('location:../404');
}else{
if(isset($_COOKIE['user'])){
$query_lokasi  ="SELECT lokasi_latitude,lokasi_longitude,lokasi_radius FROM lokasi WHERE lokasi_id='$data_user[lokasi]'";
$result_lokasi = $connection->query($query_lokasi);

include_once 'module/sw-header.php';
echo'
    <!-- App Capsule -->
    <div id="appCapsule">
        <!-- Wallet Card -->
        <div class="section wallet-card-section pt-1">
            <div class="wallet-card">
                <div class="balance">
                    <div class="left">
                        <span class="title">Selamat '.$salam.'</span>
                        <h4>'.ucfirst($data_user['nama_lengkap']).'</h4>
                    </div>
                    <div class="right">
                        <span class="title">'.tanggal_ind($date).'</span>
                        <h4><span class="clock"></span></h4>
                    </div>
                </div>
                <!-- * Balance -->
        
                <h4 class="text-center">Arahkan Kamera ke Qrcode</h4>
                <div class="wallet-footer text-center">
                        <div class="webcame text-center">
                            <div id="reader"></div>
                            <audio id="myaudio" class="d-none">
                                <source src="./module/sw-assets/js/plugins/html5-qrcode/audio/beep.mp3" type="audio/mpeg">
                            </audio>
                            <p class="text-center">Arahkan Kamera ke Qrcode!</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- Card -->
    </div>';
}
include_once 'module/sw-footer.php';
}?>