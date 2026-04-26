<?php if(empty($connection)){
	header('location:./');
} else {
$mod = "home";
$mod = htmlentities(@$_GET['mod']);
if(isset($_COOKIE['user'])){
    echo'
    <div class="appBottomMenu">
            <a href="./" class="item">
                <div class="col">
                    <ion-icon name="home-outline"></ion-icon>
                    <strong>Home</strong>
                </div>
            </a>
    
            <a href="./izin" class="item">
                <div class="col">
                    <ion-icon name="documents-outline"></ion-icon>
                    <strong>Izin</strong>
                </div>
            </a>
    
            <a href="./history" class="item">
                <div class="col">
                    <ion-icon name="document-text-outline"></ion-icon>
                    <strong>Laporan Absensi</strong>
                </div>
            </a>
    
            <a href="card" class="item">
                <div class="col">
                    <ion-icon name="id-card-outline"></ion-icon>
                    <strong>ID Card</strong>
                </div>
            </a>
            
            <a href="./profile" class="item">
                <div class="col">
                    <ion-icon name="person-outline"></ion-icon>
                    <strong>Profil</strong>
                </div>
            </a>
        </div>
    <!-- * App Bottom Menu -->';
}
  ob_end_flush();

  echo'
  <footer class="text-muted text-center d-none">
    <p>© 2024 - '.$year.' '.$site_name.' - Design By:
        <span class="credits">
            <a class="credits_a" id="mycredit" href="https://s-widodo.com"  target="_blank">S-widodo.com</a>
        </span>
    </p>
  </footer>

    <!-- Jquery -->
    <script src="../template/js/lib/jquery-3.4.1.min.js"></script>
    <!-- Bootstrap-->
    <script src="../template/js/lib/popper.min.js"></script>
    <script src="../template/js/lib/bootstrap.min.js"></script>
    <script src="../template/js/plugins/datepicker/bootstrap-datepicker.js"></script>
    <!-- Ionicons -->
    <script src="https://unpkg.com/ionicons@5.4.0/dist/ionicons.js"></script>
    <!-- Base Js File -->
    <script src="../template/js/base.js"></script>
    <script src="../template/js/jquery.validate.min.js"></script>
    <script src="../template/js/sweetalert.min.js"></script>
    <script src="../template/js/plugins/magnific-popup/jquery.magnific-popup.min.js"></script>
    <script src="../template/js/plugins/html5-qrcode/minified/html5-qrcode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.js"></script>';
    if(file_exists('./module/'.$mod.'/sw-scripts.js')){
    echo'
    <script src="module/'.$mod.'/sw-scripts.js"></script>';
    }else{
    echo'
    <script src="module/home/sw-scripts.js"></script>';
    }

if ($mod =='absen'){
    if(!$result_lokasi->num_rows > 0){
        echo'
        <script type="text/javascript">
            swal({title: "Oops!", text:"Lokasi Anda tidak ditemukan!", icon:"error", timer: 2500,});
        </script>';
    }else{
        $data_lokasi = $result_lokasi->fetch_assoc();?>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script type="text/javascript">
            var latitude_building =L.latLng(<?php echo $data_lokasi['lokasi_latitude'];?> ,<?php echo $data_lokasi['lokasi_longitude'];?>);
            navigator.geolocation.getCurrentPosition(function(location) {
            var latlng = new L.LatLng(location.coords.latitude, location.coords.longitude);
            var markerFrom = L.circleMarker(latitude_building, { color: "#F00", radius: 10 });
            var markerTo =  L.circleMarker(latlng);
            var from = markerFrom.getLatLng();
            var to = markerTo.getLatLng();
            var jarak = from.distanceTo(to).toFixed(0);
            var latitude =""+location.coords.latitude+","+location.coords.longitude+"";
            if (<?php echo $data_lokasi['lokasi_radius'];?> > jarak){
                swal({title: 'Success!', text:'Posisi Anda saat ini dalam radius', icon: 'success', timer: 3000,});
                $(".result-radius").html('Posisi Anda saat ini dalam radius');
                //console.log('radius: '+radius);
                console.log('jarak: '+jarak);
            
            }else{
                swal({title: 'Oops!', text:'Posisi Anda saat ini tidak didalam radius atau Jauh dari Radius!', icon: 'error', timer: 3000,});
                $(".result-radius").html('Posisi Anda saat ini tidak didalam radius atau Jauh dari Radius!');
                //console.log('radius: '+radius);
                console.log('jarak: '+jarak);
            }

                <?php if($result_absen > 0){
                    echo 'var url="./module/absen/sw-proses.php?action=absen-out"';
                }else{
                    echo 'var url="./module/absen/sw-proses.php?action=absen-in"';
                }?>

                var html5QrcodeScanner = new Html5QrcodeScanner(
                    "reader", { fps: 10, qrbox:280,facingMode: "environment"});
                function onScanSuccess(decodedText, decodedResult) {
                    document.getElementById("myaudio").play();
                    var dataString = 'qrcode='+decodedText+'&latitude='+latitude+'&radius='+jarak+'';
                    $.ajax({
                        type: "POST",
                        url:url,
                        data: dataString,
                        success: function (data) {
                                var results = data.split("/");
                            if (results[0]=='success') {
                                    swal({title: 'Berhasil!', text:results[1], icon: 'success', timer: 2500,});
                                    html5QrcodeScanner.clear();
                                    setTimeout("location.href = './';",2500);
                            } else {
                                swal({title: 'Oops!', text:data, icon: 'error',});
                            }
                        }
                    });
                    }
                html5QrcodeScanner.render(onScanSuccess);
             });
    </script>
<?php } }
echo'  
</body>
</html>';}