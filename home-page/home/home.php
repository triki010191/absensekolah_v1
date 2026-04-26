<?php 
if ($mod ==''){
    header('location:../404');
    echo'kosong';
}else{
include_once 'home-page/sw-header.php';
echo'
 <!-- App Capsule -->
    <div id="appCapsule">
        <div class="section text-center">
                <img src="'.$base_url.'sw-content/'.$site_logo.'" height="40" class="mb-3">
            <h4>Login</h4>
            <p>Isi formulir untuk masuk</p>
        </div>
        <div class="section mb-5 p-2">
            <div class="container">
                <div class="row justify-content-md-center">
                    <div class="col col-lg-6">
                    <form class="form-login" role="form" method="post" action="javascript:;" autocomplete="off">
                        <div class="card">
                            <div class="card-body pb-1">
                                <div class="form-group basic">
                                    <div class="input-wrapper">
                                        <label class="label" for="email1">E-mail</label>
                                        <input type="text" class="form-control" name="username" placeholder="E-mail">
                                        <i class="clear-input"><ion-icon name="close-circle"></ion-icon></i>
                                    </div>
                                </div>
                
                                <div class="form-group basic">
                                    <div class="input-wrapper">
                                        <label class="label" for="password1">Password</label>
                                        <input type="password" class="form-control password"  name="password" placeholder="Kata sandi Anda">
                                        <i class="clear-input"><ion-icon name="close-circle"></ion-icon></i>
                                    </div>
                                </div>

                                <div class="form-group basic">
                                    <select name="tipe" class="form-control tipe">
                                        <option value="0">Pilih level login</option>
                                        <option value="siswa">Siswa</option>
                                        <option value="wali">Wali Murid</option>
                                    </select>
                                </div>

                                <div class="form-group basic">
                                    <div class="alert alert-warning">
                                        Untuk login siswa bisa menggunakan Email/NINS<br>
                                        Untuk Login Wali/Orang tua murid bisa menggunakan Email/Username
                                    </div>
                                </div>
                                
                                <div class="form-group basic mt-3">
                                    <button type="submit" class="btn btn-primary btn-block  btn-login"><ion-icon name="log-in-outline"></ion-icon> Masuk</button>';
                                    if($google_client_active=='Y'){
                                        echo'
                                    <a href="./oauth/google" class="btn btn-danger btn-block btn-google"><ion-icon name="logo-google"></ion-icon> Masuk Dengan Google</a>';
                                    }
                                    echo'
                                </div>

                            </div>
                        </div>

                        <div class="form-links mt-2">
                            <div>
                                <a href="registrasi">Mendaftar</a>
                            </div>
                            <div><a href="forgot" class="text-muted">Lupa Password?</a></div>
                        </div>

                    </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- * App Capsule -->';

  include_once'home-page/sw-footer.php';
} ?>