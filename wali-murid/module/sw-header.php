<?php if(empty($connection)){
	header('location:./');
} else {

if(!empty($_COOKIE['wali'])){
    /** Notifikasi lve chat */
    $query_notifikasi_chat ="SELECT chat_id FROM chat WHERE status_admin='N' AND orangtua_id='$data_user[orangtua_id]'";
    $result_notifikasi_chat = $connection->query($query_notifikasi_chat);
}
    echo'
    <!DOCTYPE html>
        <html>
        <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        
        <title>'.strip_tags($site_name).'</title>
        <meta name="description" content="s-widodo.com 083160901108">
        <meta name="author" content="s-widodo.com">
        <meta name="robots" content="noindex">
        <meta name="robots" content="nofollow">
        <meta name="author" content="s-widodo.com">
        <meta http-equiv="Copyright" content="'.$site_name.'">
        <meta name="csrf-token" content="'.$_SESSION['csrf_token'].'">
        <!-- Favicon -->
        <link rel="icon" href="../sw-content/'.$site_favicon.'" type="image/png">
        
        <link rel="stylesheet" href="../template/css/style.css">
        <link rel="stylesheet" href="../template/css/sw-custom.css">
        <link rel="stylesheet" href="../template/css/fontawesome/css/all.min.css">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
        <link rel="stylesheet" href="../template/js/plugins/datepicker/datepicker3.css">
        <link rel="stylesheet" href="../template/js/plugins/datatables/dataTables.bootstrap.css">
        <link rel="stylesheet" href="../template/js/plugins/magnific-popup/magnific-popup.css">
        <link rel="stylesheet" href="../template/css/webcam.css">
        <link rel="stylesheet" href="../template/css/chat.css">';
        echo'
</head>';

if($mod =='home'){
    if(isset($_COOKIE['wali'])){
        echo'<body onload="loadDataCounter();">';
    }else{
        echo'<body>'; 
    }
}else{
    echo'<body>';
}
echo'
<div class="loading">
    <div class="spinner-border text-primary" role="status"></div>
</div>

<div id="loader">
    <img src="../sw-content/'.$site_favicon.'" alt="icon" class="loading-icon">
</div>';

if(isset($_COOKIE['wali'])){
  echo'
<!-- App Header -->
    <div class="appHeader bg-primary text-light">
        <div class="left">
            <a href="#" class="headerButton" data-toggle="modal" data-target="#sidebarPanel">
                <ion-icon name="menu-outline"></ion-icon>
            </a>
        </div>
        <div class="pageTitle">
            <a href="./">
                <img src="../sw-content/'.$site_logo.'" alt="logo" class="logo">
            </a>
        </div>

        <div class="right">
            <a href="javascript:void(0);" class="headerButton btn-open-chat">
                <ion-icon name="chatbubble-ellipses-outline"></ion-icon>
                <span class="badge badge-danger">'.$result_notifikasi_chat->num_rows.'</span>
            </a>

            <div class="headerButton" data-toggle="dropdown" id="dropdownMenuLink" aria-haspopup="true" aria-expanded="false">';
            if($data_user['avatar'] == NULL OR $data_user['avatar']=='avatar.jpg'){
                echo'<img src="../sw-content/avatar/avatar.jpg" class="imaged  w36" height="50">';
                }else{
                 if(file_exists('../sw-content/avatar/'.$data_user['avatar'].'')){
                    echo'<img src="data:image/gif;base64,'.base64_encode(file_get_contents('../sw-content/avatar/'.$data_user['avatar'].'')).'"  class="imaged  w36" height="50">';
                 }else{
                    echo'<img src="../sw-content/avatar/avatar.jpg" class="imaged  w36" height="50">';
                 }
            }?>
               <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                <a class="dropdown-item" onclick="location.href='./profile';"  href="./profile"><ion-icon size="small" name="person-outline"></ion-icon>Profil</a>

                <a class="dropdown-item" onclick="location.href='../logout';"  href="../logout"><ion-icon size="small" name="log-out-outline"></ion-icon>Keluar</a>
              </div>
    <?php echo'
            </div>
        </div>
            <div class="progress" style="display:none;position:absolute;top:50px;z-index:4;left:0px;width: 100%">
                <div id="progressBar" class="progress-bar progress-bar-striped bg-success" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%">
                    <span class="sr-only">0%</span>
                </div>
            </div>
    </div>


    <!-- App Sidebar -->
    <div class="modal fade panelbox panelbox-left" id="sidebarPanel" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body p-0">
                    <!-- profile box -->
                    <div class="profileBox pt-2 pb-2">
                        <div class="image-wrapper">';
                        if($data_user['avatar'] == NULL OR $data_user['avatar']=='avatar.jpg'){
                            echo'<img src="../sw-content/avatar/avatar.jpg" class="imaged  w36" height="50">';
                            }else{
                             if(file_exists('../sw-content/avatar/'.$data_user['avatar'].'')){
                                echo'<img src="data:image/gif;base64,'.base64_encode(file_get_contents('../sw-content/avatar/'.$data_user['avatar'].'')).'"  class="imaged  w36" height="50">';
                             }else{
                                echo'<img src="../sw-content/avatar/avatar.jpg" class="imaged  w36" height="50">';
                             }
                        }
                          echo'
                        </div>
                        <div class="in">
                            <strong>'.ucfirst($data_user['nama_lengkap']).'</strong>
                            <div class="text-muted">Siswa : '.strip_tags($siswa).'</div>
                        </div>
                        <a href="#" class="btn btn-link btn-icon sidebar-close" data-dismiss="modal">
                            <ion-icon name="close-outline"></ion-icon>
                        </a>
                    </div>
                    <!-- * profile box -->
              
                    <!-- menu -->
                    <div class="listview-title mt-1">Absen</div>
                    <ul class="listview flush transparent no-line image-listview">
                        <li>
                            <a href="./" class="item">
                                <div class="icon-box bg-primary">
                                    <ion-icon name="home-outline"></ion-icon>
                                </div> Home 
                            </a>
                        </li>


                        <li>
                            <a href="./history" class="item">
                                <div class="icon-box bg-primary">
                                    <ion-icon name="document-text-outline"></ion-icon>
                                </div>
                                  Rekap Absensi
                            </a>
                        </li>

                         <li>
                            <a href="./izin" class="item">
                                <div class="icon-box bg-primary">
                                   <ion-icon name="documents-outline"></ion-icon>
                                </div>
                                  Izin
                            </a>
                        </li>


                      
                        <li>
                            <a href="profile" class="item">
                                <div class="icon-box bg-primary">
                                    <ion-icon name="person-outline"></ion-icon>
                                </div>
                                    Profil
                            </a>
                        </li>

                        </li>
                        <li>
                            <a href="../logout" class="item">
                                <div class="icon-box bg-primary">
                                    <ion-icon name="log-out-outline"></ion-icon>
                                </div>
                                    Keluar
                            </a>
                        </li>

                    </ul>
                    <!-- * menu -->
                </div>
            </div>
        </div>
    </div>
    <!-- * App Sidebar -->';
  }
}?>