<?php 
include_once '../sw-library/sw-config.php';
include_once '../sw-library/sw-function.php';
ob_start("minify_html");
 echo'
 <!DOCTYPE html>
        <html>
        <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>'.strip_tags($site_name).'</title>
        <meta name="description" content="'.$site_name.'">
        <meta name="author" content="s-widodo.com">
        <meta name="robots" content="noindex">
        <meta name="robots" content="nofollow">
        <meta name="csrf-token" content="'.$_SESSION['csrf_token'].'">
        <!-- Favicon -->
        <link rel="icon" href="../sw-content/'.$site_favicon.'" type="image/png">
        
        <link rel="stylesheet" href="../template/css/style.css">
        <link rel="stylesheet" href="../template/css/sw-custom.css">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
        <link rel="stylesheet" href="../template/js/plugins/datepicker/datepicker3.css">
        <link rel="stylesheet" href="../template/js/plugins/datatables/dataTables.bootstrap.css">
        <link rel="stylesheet" href="../template/js/plugins/magnific-popup/magnific-popup.css">
        <style>
            .qrcode{
                padding: 20px 40px!important;
                height: 80px!important;
                width:400px!important;
                font-size:20px!important;
            }
        </style>
</head>
<body>

<div class="loading"><div class="spinner-border text-primary" role="status"></div></div>
<div id="loader">
    <img src="../sw-content/'.$site_favicon.'" alt="icon" class="loading-icon">
</div>

<!-- App Header -->
<div class="appHeader bg-primary text-light">
    <div class="pageTitle">
        <a href="./">
            <img src="../sw-content/'.$site_logo.'" alt="logo" class="logo">
        </a>
    </div>
</div>';

if(!isset($_COOKIE['ADMIN_KEY'])){
    echo'<center>Silahkan Login Dashboard Admin sebagai Admin terlebih dahulu</center>';

}else{

/** Tampilkan Layar Absensi */
echo'
<!-- App Capsule -->
<div id="appCapsule">
<!-- Wallet Card -->
    <div class="section wallet-card-section pt-1">
        <div class="wallet-card">

                <div class="balance">
                    <div class="left mr-2">
                        <span class="title"> Selamat '.$salam.'</span>
                    </div>
                    <div class="right">
                        <span>'.tgl_ind($date).'</span> <span class="clock"></span>
                    </div>
                </div>

  
                <h4 class="text-center">Arahkan QRCODE ke Kamera, Hanya bisa Absen dilokasi</h4>
                <div class="wallet-footer text-center">
                        <div class="container">
                            <div class="webcame text-center">
                                <div class="card bg-warning p-1">
                                    <div class="row justify-content-md-center">
                                        <div class="col-6 col-md-auto">
                                            <div class="custom-control custom-switch float-left mr-1">
                                                <input type="radio" name="tipe_absen" class="custom-control-input tipe-absen" id="menu-overlay" value="masuk" checked>
                                                <label class="custom-control-label" for="menu-overlay"></label>
                                            </div>Absen Masuk
                                        </div>
                                        <div class="col-6 col-md-auto">
                                            <div class="custom-control custom-switch float-left mr-1">
                                                <input type="radio" name="tipe_absen" class="custom-control-input tipe-absen" id="menu-pushcontent" value="pulang">
                                                <label class="custom-control-label" for="menu-pushcontent"></label>
                                            </div>Absen Pulang
                                        </div>
                                    </div>
                                </div>
                            
                                <div class="row mt-2">
                                    <div class="webcame text-center">
                                        <div id="reader"></div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

        </div>
    </div>
</div>


    <!-- Footer -->
    <div class="appBottomMenu d-none bg-primary">
        <span class="credits">
            <a class="credits_a" id="mycredit" href="https://s-widodo.com"  target="_blank">S-widodo.com</a>
        </span>
    </div>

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
    <script src="../template/js/sweetalert.min.js"></script>
    <script src="../template/js/plugins/html5-qrcode/html5-qrcode.min.js"></script>
    <script src="../scan-absen/sw-script.js"></script>';
    }
?>