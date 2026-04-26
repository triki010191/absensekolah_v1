<?php
require_once'../../../sw-library/sw-config.php';


if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}
else{
  require_once'../../../sw-library/sw-function.php';
  //include_once'../../../sw-library/PDF/autoload.php';

if(empty(htmlentities($_GET['kelas']))){
  $kelas ='';
}else{
  $kelas = htmlentities($_GET['kelas']);
}

$query_user ="SELECT nisn,nama_lengkap,tanggal_lahir,kelas,tempat_lahir,jenis_kelamin,alamat,avatar FROM user WHERE kelas='$kelas' ORDER BY nama_lengkap ASC";
$result_user = $connection->query($query_user);
if($result_user->num_rows > 0){
    
echo'
<!DOCTYPE html>
<html>
<head>
  <title>Print ID Card</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <meta http-equiv="cache-control" content="no-cache">
  <meta http-equiv="Pragma" content="no-cache">
  <meta name="robots" content="noindex">
  <meta name="googlebot" content="noindex">
  <meta name="mobile-web-app-capable" content="yes">
  <link rel="icon" href="../sw-content/'.$site_favicon.'" type="image/png">
  <style>
    body{
      font-family:Arial,Helvetica,sans-serif;
    }
  

   
/* -----  ID Card -----------*/
.id-card{
  position: relative;
  width:340px;
  height:210px;
  margin:auto;
  border-radius:0px;
  overflow: hidden;
  box-shadow: 0 5px 20px 0 rgb(0 0 0 / 9%);
  margin:10px;
  display: inline-block;
  float:left;
}

.id-card .body-id-card{
  height:100%;
  width: 100%;
}

.id-card .body{
  padding:50px 10px;
}

.id-card .body-id-card .content-left{
  position: absolute;
  left: 20px;
  width: 90px;
}

.id-card .body-id-card .photo-siswa{
  width:70px;
  height:80px;
}

.id-card .body-id-card .photo-siswa img{
  width:70px;
  height:100px;
  object-fit: cover;

}

.id-card .body-id-card .barcode{
  position: relative;
  display: inline-block;
  overflow: hidden;
  text-align: center;
}

.id-card .body-id-card .barcode img{
  height:80px;
  width:80px;
  display: inline-block;
  object-fit: cover;
}


.id-card .body-id-card .content-right{
  float: left;
  margin-left:100px;
}

.id-card .body-id-card .deskripsi{
  margin:0px 0px 0px;
  text-align: left;
}

.id-card .body h4{
  font-size: 17px;
  padding: 0px;
  margin: 0px;
}

.id-card .body p{
  text-align:left;
  color:#111111;
  margin :0px;
  line-height:20px;
  font-size:14px;
}

.id-card .body-id-card p span{
  width:50px;
  display: inline-block;
}

</style>

<script>
  window.onafterprint = window.close;
  window.print();
</script>  

</head>
  <body>
    <div class="container">';
      while ($data_user = $result_user->fetch_assoc()){
        $query_template  = "SELECT foto FROM kartu_nama WHERE active='Y' LIMIT 1";
        $result_template = $connection->query($query_template);
        $data_template   = $result_template->fetch_assoc();
      
        $query_kelas = "SELECT nama_kelas FROM kelas WHERE kelas_id='$data_user[kelas]'";
        $result_kelas = $connection->query($query_kelas);
        $data_kelas = $result_kelas->fetch_assoc();
        
        if($data_user['avatar'] == NULL OR $data_user['avatar']=='avatar.jpg'){
          $avatar ='<img src="../../../sw-content/avatar/avatar.jpg" width="80">';
          }else{
          $avatar ='<img src="../../../sw-content/avatar/'.strip_tags($data_user['avatar']).'">';
        }
        echo'
        <div class="id-card">';
        if($result_template->num_rows > 0){
          echo'
            <div class="body-id-card text-center" id="divToPrint" style="background:url(../../../sw-content/template/'.$data_template['foto'].') no-repeat center; background-size:100%;">';
        }else{
          echo'
          <div class="body-id-card text-center" id="divToPrint" style="background:#eeeeee">';
        }

          echo'
            <div class="body">
                <div class="content-left">
                      <div class="photo-siswa">
                        '.$avatar.'
                      </div>
                  </div>
                
            
                  <div class="content-right">
                    <div class="deskripsi">
                      <h4>'.strip_tags($data_user['nama_lengkap']).'</h4>
                      <p><span>NISN</span>: '.$data_user['nisn'].'</p>
                      
                      <p><span>Kelas</span>: '.$data_kelas['nama_kelas'].'</p>

                      <div class="barcode">
                        <img class="img-responsive text-center" src="../../../sw-content/qrcode/'.strip_tags(seo_title($data_user['nisn'])).'.jpg" alt="QR CODE">
                      </div>
                    </div>
                
                  </div>

              </div>
            </div>
          </div>
          </div>';
     }
  echo'
  </div>
  </body>
</html>';
    }else{
      echo'Data yang Anda cari tidak ditemukan';
    }
}?>
