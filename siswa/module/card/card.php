<?php 
if ($mod ==''){
    header('location:../404');
    echo'kosong';
}else{
include_once 'module/sw-header.php';
require_once '../sw-library/phpqrcode/qrlib.php'; 

if(isset($_COOKIE['user'])){
      $tempdir = '../sw-content/qrcode/';
      #parameter inputan
      $isi_teks = strip_tags($data_user['nisn']);
      $namafile = ''.seo_title($data_user['nisn']).'.jpg';
      if(file_exists('../sw-content/qrcode/'.$namafile.'')){
          $namafile = $namafile;
        }else{
          $quality = 'L'; //ada 4 pilihan, L (Low), M(Medium), Q(Good), H(High)
          $ukuran = 5; //batasan 1 paling kecil, 10 paling besar
          $padding = 1;
          QRCode::png($isi_teks,$tempdir.$namafile,$quality,$ukuran,$padding);
        }

      $query_template  = "SELECT foto FROM kartu_nama WHERE active='Y' LIMIT 1";
      $result_template = $connection->query($query_template);
      $data_template   = $result_template->fetch_assoc();

      $query_kelas = "SELECT nama_kelas FROM kelas WHERE kelas_id='$data_user[kelas]'";
      $result_kelas = $connection->query($query_kelas);
      $data_kelas = $result_kelas->fetch_assoc();

  echo'
  <!-- App Capsule -->
    <div id="appCapsule">
        <!-- Wallet Card -->
        <div class="section wallet-card-section pt-1 mb-4">
            <div class="wallet-card">
                <div class="text-center" style="overflow:auto">
                    <!-- * ID Card -->
                    <div class="id-card">';
                    if($result_template->num_rows > 0){
                      echo'
                        <div class="body-id-card text-center" id="divToPrint" style="background:url(../sw-content/template/'.$data_template['foto'].') no-repeat center; background-size:100%;">';
                    }else{
                      echo'
                      <div class="body-id-card text-center" id="divToPrint" style="background:#eeeeee">';
                    }

                      echo'
                        <div class="body">
                          <div class="content-left">
                                <div class="photo-siswa">';
                                  if($data_user['avatar'] ==''){
                                    echo'<img src="../sw-content/avatar/avatar.jpg" alt="image" class="imaged w70">';
                                  }elseif($data_user['avatar'] =='avatar.jpg'){
                                    echo'<img src="../sw-content/avatar/avatar.jpg" alt="image" class="imaged w70">';
                                  }else{
                                    echo'<img src="../sw-content/avatar/'.$data_user['avatar'].'" alt="'.$data_user['nisn'].'" class="imaged w70">';
                                  }
                                echo'
                                </div>
                            </div>
                          
                      
                            <div class="content-right">
                              <div class="deskripsi">
                                <h4>'.strip_tags($data_user['nama_lengkap']).'</h4>
                                <p><span>NISN</span>: '.$data_user['nisn'].'</p>
                                
                                <p><span>Kelas</span>: '.$data_kelas['nama_kelas'].'</p>

                                <div class="barcode">
                                  <img class="img-responsive text-center" src="../sw-content/qrcode/'.strip_tags(seo_title($data_user['nisn'])).'.jpg" alt="QR CODE">
                                </div>
                              </div>
                           
                                
                            </div>

                          </div>
                        </div>
                      </div>
                      </div>
                    <hr>
                    <div class="text-center">
                      <a href="#" class="btn btn-success btn-Convert-Html2Image"><ion-icon name="cloud-download-outline"></ion-icon> Download</a>
                      <div id="previewImage" class="d-none"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Wallet Card --> 
    </div>';
  }
  include_once 'module/sw-footer.php';
}?>