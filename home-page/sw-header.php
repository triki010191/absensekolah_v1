<?php if(empty($connection)){
	echo'404';
} else {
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
        <link rel="icon" href="'.$base_url.'sw-content/'.$site_favicon.'" type="image/png">
        
        <link rel="stylesheet" href="./template/css/style.css">
        <link rel="stylesheet" href="./template/css/sw-custom.css">
        <link rel="stylesheet" href="./template/css/fontawesome\css\all.min.css">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
        <link rel="stylesheet" href="./template/js/plugins/datatables/dataTables.bootstrap.css">';
        echo'
</head>
<body>

<div class="loading"><div class="spinner-border text-primary" role="status"></div></div>
<div id="loader">
    <img src="./sw-content/'.$site_favicon.'" alt="icon" class="loading-icon">
</div>';
}?>