<?php if(empty($connection)){
	header('location:./');
} else {
$mod = "home";
$mod = htmlentities(@$_GET['mod']);
  echo'
  <footer class="text-muted text-center d-none">
    <p>© 2024 - '.$year.' '.$site_name.' - Design By:
        <span class="credits">
            <a class="credits_a" id="mycredit" href="https://s-widodo.com"  target="_blank">S-widodo.com</a>
        </span>
    </p>
  </footer>

    <!-- Jquery -->
    <script src="./template/js/lib/jquery-3.4.1.min.js"></script>
    <script src="./template/js/lib/popper.min.js"></script>
    <script src="./template/js/lib/bootstrap.min.js"></script>
    <script src="https://unpkg.com/ionicons@5.4.0/dist/ionicons.js"></script>
    <!-- Base Js File -->
    <script src="./template/js/base.js"></script>
    <script src="./template/js/jquery.validate.min.js"></script>
    <script src="./template/js/sweetalert.min.js"></script>';
    if(file_exists('./home-page/'.$mod.'/sw-scripts.js')){
        echo'
        <script src="./home-page/'.$mod.'/sw-scripts.js"></script>';
    }else{
        echo'
        <script src="./home-page/home/sw-scripts.js"></script>';
    }
echo'  
</body>
</html>';
}