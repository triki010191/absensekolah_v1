<?php if(empty($connection)){
	header('location:./');
    exit();
} else {

$query_notifikasi_chat ="SELECT chat_id FROM chat WHERE status_user='N' AND admin_id='$current_user[admin_id]'";
$result_notifikasi_chat = $connection->query($query_notifikasi_chat);
    echo'
    <!DOCTYPE html>
        <html>
        <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="s-widodo.com">
        <meta name="author" content="s-widodo.com">
        <title>Dashboard</title>
        <!-- Favicon -->
        <link rel="icon" href="../sw-content/'.$site_favicon.'" type="image/png">
        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700">
        <!-- Icons -->
        <link rel="stylesheet" href="sw-assets/vendor/nucleo/css/nucleo.css" type="text/css">
        <link rel="stylesheet" href="sw-assets/vendor/@fortawesome/fontawesome-free/css/all.min.css" type="text/css">
        <!-- Page plugins -->
        <link rel="stylesheet" href="sw-assets/vendor/select2/dist/css/select2.min.css">
        <link rel="stylesheet" href="sw-assets/vendor/timepicker/bootstrap-timepicker.min.css">
        <link rel="stylesheet" href="sw-assets/vendor/datatables.net-bs4/css/dataTables.bootstrap4.min.css">
        <link rel="stylesheet" href="sw-assets/vendor/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css">
        <link rel="stylesheet" href="sw-assets/vendor/datatables.net-select-bs4/css/select.bootstrap4.min.css">
        <link rel="stylesheet" href="sw-assets/vendor/Magnific-Popup/magnific-popup.css">
        <!-- Argon CSS -->
        <link rel="stylesheet" href="sw-assets/css/app.css" type="text/css">
        <link rel="stylesheet" href="sw-assets/css/argon.css" type="text/css">';
        if($mod=='lokasi'){
            echo'
            <link rel="stylesheet" href="./sw-assets/vendor/leatfet/leaflet.css">
            <link rel="stylesheet" href="./sw-assets/vendor/leatfet/L.Control.Locate.min.css">';
        }
 echo'
 </head>';
        if($mod=='lokasi'){
            if(@$_GET['op'] == 'add' OR @$_GET['op'] == 'update'){
            echo'<body onload="lokasi();">';
            }else{
            echo'<body>';
            }
        }else{
            echo'<body>';
        }
    echo'
        <!-- Sidenav -->';
        /** Sidebar */
        include_once'sidebar.php';
        /** End Sidebar */
        echo'
        <div class="main-content" id="panel">
            <!-- Topnav -->
            <nav class="navbar navbar-top navbar-expand navbar-dark bg-primary border-bottom">
            <div class="container-fluid">
                <div class="collapse navbar-collapse d-flex justify-content-between" id="navbarSupportedContent">
                <ul class="navbar-nav align-items-center">
                 <li class="nav-item d-xl-none">
                    <!-- Sidenav toggler -->
                        <div class="pr-3 sidenav-toggler sidenav-toggler-dark" data-action="sidenav-pin" data-target="#sidenav-main">
                            <div class="sidenav-toggler-inner">
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                            </div>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../" target="_blank" role="button">
                            <i class="ni ni-laptop"></i>
                        </a> 
                    </li>

                </ul>

                <!-- Navbar links -->
                <ul class="navbar-nav align-items-center ml-md-auto">

                <li class="nav-item" style="position:relative">
                    <a class="nav-link btn-open-chat" href="javascript:void(0);" role="button">
                        <i class="far fa-comment-dots"></i>
                        <span class="badge rounded-pill badge-notification bg-danger notifikasi">'.$result_notifikasi_chat->num_rows.'</span>
                    </a> 
                </li>
                 
                <ul class="navbar-nav align-items-center ml-auto ml-md-0">
                    <li class="nav-item dropdown">
                    <a class="nav-link pr-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <div class="media align-items-center">
                        <span class="avatar avatar-sm rounded-circle">
                            <img src="sw-assets/avatar/'.$current_user['avatar'].'">
                        </span>
                        <div class="media-body ml-2 d-none d-lg-block">
                            <span class="mb-0 text-sm  font-weight-bold">'.strip_tags($current_user['fullname']).'</span>
                        </div>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <div class="dropdown-header noti-title">
                            <h6 class="text-overflow m-0">Welcome!</h6>
                        </div>
                        <a href="./profile" class="dropdown-item">
                            <i class="ni ni-single-02"></i>
                            <span>My profile</span>
                        </a>

                        <a href="./setting" class="dropdown-item">
                            <i class="ni ni-settings-gear-65"></i>
                            <span>Settings</span>
                        </a>
                
                        <div class="dropdown-divider"></div>
                            <a href="./logout" class="dropdown-item">
                                <i class="ni ni-user-run"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </li>
                </ul>
                </div>
            </div>
            </nav>
            <!-- Header -->';
            
}?>