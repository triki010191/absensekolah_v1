<?php ob_start(); session_start();
  include_once 'sw-library/sw-config.php';
  include_once 'sw-library/sw-function.php';
  //ob_start("minify_html");
  $website_url        = $row_site['site_url'];
  $website_name       = $row_site['site_name'];
  $website_phone      = $row_site['site_phone'];
  $website_addres     = $row_site['site_address'];
  $website_logo       = $row_site['site_logo'];
  $website_email      = $row_site['site_email'];
  
  $mod = "home";
  if(!empty($_GET['mod'])){$mod = mysqli_escape_string($connection,@$_GET['mod']);}
  else {$mod ='home';}
include_once 'home-page/sw-header.php';
if(file_exists("home-page/$mod/$mod.php")){
    require_once("home-page/$mod/$mod.php");
}else{
  echo'404';
}
include_once 'home-page/sw-footer.php';
?>