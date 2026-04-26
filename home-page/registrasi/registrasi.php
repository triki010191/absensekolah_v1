<?php if ($mod ==''){
    header('location:../404');
}else{

include_once 'home-page/sw-header.php';
echo'
<!-- App Capsule -->
    <div id="appCapsule">
        <div class="section mt-2 text-center">
            <img src="'.$base_url.'sw-content/'.$site_logo.'" height="40" class="mb-3">
            <h3>Registrasi</h3>
        </div>
        <div class="section mb-5 p-2">


    <div class="container mt--8 pb-5">
      <div class="row justify-content-center">
        <div class="col-lg-7 col-md-7">
          <div class="card border-0 mb-0">
            <div class="card-body">
                    <ul class="nav nav-tabs style1" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#siswa" role="tab">
                                Siswa
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#wali" role="tab">
                                Wali Murid
                            </a>
                        </li>
                    </ul>

                 <div class="tab-content mt-2">

                  <div class="tab-pane fade show pt-4 active" id="siswa" role="tabpanel">
                    <form class="form-registrasi-siswa" action="javascript:void(0);" autocomplete="off">
                    <div class="form-group basic">
                        <div class="input-wrapper">
                            <label class="label">NISN</label>
                            <input type="text" class="form-control" name="nisn" required>
                        </div>
                    </div>

                    <div class="form-group basic">
                        <div class="input-wrapper">
                            <label class="label">Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama_lengkap" required>
                        </div>
                    </div>

                    <div class="form-group basic">
                        <div class="input-wrapper">
                            <label class="label">E-mail</label>
                            <input type="email" class="form-control"  name="email" required>
                        </div>
                    </div>

                    <div class="form-group basic">
                        <div class="input-wrapper">
                            <label class="label">Tempat Lahir</label>
                            <input type="text" class="form-control" name="tempat_lahir" required>
                        </div>
                    </div>

                    <div class="form-group basic">
                        <div class="input-wrapper">
                            <label class="label">WhatApp Orang tua</label>
                            <input type="number" class="form-control" name="telp" required>
                            <small class="text-danger">Ex : 6283160901108</small>
                        </div>
                    </div>


                    <div class="form-group basic">
                        <div class="input-wrapper">
                            <label class="label">Kelas</label>
                            <select class="form-control" name="kelas" required>';
                                $query_kelas ="SELECT * FROM kelas ORDER BY nama_kelas ASC";
                                $result_kelas = $connection->query($query_kelas);
                                while ($data_kelas = $result_kelas->fetch_assoc()) {
                                echo'<option value="'.$data_kelas['kelas_id'].'">'.$data_kelas['nama_kelas'].'</option>';
                                }
                                echo'
                            </select>
                        </div>
                    </div>


                    <div class="form-group basic">
                        <div class="input-wrapper">
                            <label class="label">Lokasi Sekolah</label>
                            <select class="form-control" name="lokasi" required>';
                                $query_lokasi ="SELECT lokasi_id,lokasi_nama FROM lokasi ORDER BY lokasi_nama ASC";
                                $result_lokasi = $connection->query($query_lokasi);
                                while ($data_lokasi = $result_lokasi->fetch_assoc()) {
                                    echo'<option value="'.$data_lokasi['lokasi_id'].'">'.$data_lokasi['lokasi_nama'].'</option>';
                                }
                                echo'
                            </select>
                        </div>
                    </div>

                    <div class="form-group basic">
                        <div class="input-wrapper">
                            <label class="label" for="password1">Password</label>
                            <input type="password" class="form-control password" name="password" placeholder="Passworb baru">
                        </div>
                    </div>

                    <div class="form-group basic">
                        <div class="input-wrapper">
                            <label class="label">Konfirmasi Password</label>
                            <input type="password" class="form-control password" name="confirm_password" placeholder="Passworb baru">
                        </div>
                    </div>

                    <div class="form-group basic mt-2">
                        <button type="submit" class="btn btn-info btn-block btn-md">Registrasi</button>
                    </div>
                </form>

            </div>

                    
                  
            <div class="tab-pane fade show pt-4" id="wali" role="tabpanel">
                <form class="form-registrasi-wali" role="form" method="post" action="javascript:void(0);" autocomplete="off">

                <div class="form-group basic">
                    <label class="label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama_lengkap" required>
                </div>
        
                <div class="form-group basic">
                    <label class="label">E-mail</label>
                    <input type="email" class="form-control"  name="email" required>
                </div>
        
                <div class="form-group basic">
                    <label class="label">Username</label>
                    <input type="username" class="form-control" name="username" required>
                </div>
                        
                <div class="form-group basic">
                    <label class="label">Tempat Lahir</label>
                    <input type="text" class="form-control" name="tempat_lahir" required>
                </div>

                <div class="bg-secondary pl-1 pr-1 pt-1 card mb-2">
                    <p>Biodata Siswa</p>
                    <div class="form-group basic">
                        <label class="label">Kelas</label>
                        <select class="form-control kelas" name="kelas" required>
                        <option value="">Pilih Kelas</option>';
                        $query_kelas="SELECT kelas_id,nama_kelas FROM kelas ORDER BY kelas_id ASC";
                        $result_kelas = $connection->query($query_kelas);
                            while($data_kelas = $result_kelas->fetch_assoc()) { 
                            echo'<option value="'.$data_kelas['kelas_id'].'">'.$data_kelas['nama_kelas'].'</option>';
                            }
                        echo'
                        </select>
                    </div>

                    <div class="form-group basic">
                        <label class="label">Nama Siswa</label>
                        <select class="form-control siswa" name="user_id" required>
                        <option value="">Pilih Siswa</option>
                        </select>
                    </div>
                </div>
        
        
                <div class="form-group basic">
                    <label class="label" for="password1">Password</label>
                    <input type="password" class="form-control password" name="password" placeholder="Passworb baru">
                </div>
        
                <div class="form-group basic">
                    <label class="label">Konfirmasi Password</label>
                    <input type="password" class="form-control password" name="confirm_password" placeholder="Konfigurasi password">
                </div>
        
                <div class="form-group mt-2">
                        <button type="submit" class="btn btn-success btn-block btn-md">Registrasi</button>
                </div>
        
                </form>
            </div>

        </div>
    </div>
    </div>

            
        <div class="form-links mt-2">
        <div>
            <a href="./">Login</a>
        </div>
        <div><a href="forgot" class="text-muted">Lupa Password?</a></div>
    </div>

    </div>
</div>';
include_once 'home-page/sw-footer.php';
}?>