<?php if ($mod ==''){
    header('location:../404');
    echo'kosong';
}else{
include_once 'module/sw-header.php';

if(isset($_COOKIE['user'])){

  echo'<!-- App Capsule -->
    <div id="appCapsule">
        <div class="section mt-3 text-center">
            <div class="avatar-section">
                <input type="file" class="upload avatar" name="file" accept=".jpg, .jpeg, ,gif, .png">
                <a href="#">';
                if($data_user['avatar'] == NULL OR $data_user['avatar']=='avatar.jpg'){
                    echo'<img src="../sw-content/avatar/avatar.jpg" id="output" class="imaged w100 rounded" height="100">';
                    }else{
                     if(file_exists('../sw-content/avatar/'.$data_user['avatar'].'')){
                        echo'<img src="data:image/gif;base64,'.base64_encode(file_get_contents('../sw-content/avatar/'.$data_user['avatar'].'')).'" id="output" class="imaged w100 rounded" height="100">';
                     }else{
                        echo'<img src="../sw-content/avatar/avatar.jpg" id="output" class="imaged w100 rounded" height="100">';
                     }
                }
                echo'
                    <span class="button">
                        <ion-icon name="camera-outline"></ion-icon>
                    </span>
                </a>
            </div>
        </div>

        <div class="section mt-2 mb-2">
            <div class="section-title">Profil</div>
            <div class="card">
                <div class="card-body">
                <ul class="nav nav-tabs style1" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#profile" role="tab">
                            Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#password" role="tab">
                            Ubah Password
                        </a>
                    </li>
                </ul>
                    <div class="tab-content mt-2">
                        <div class="tab-pane fade show active" id="profile" role="tabpanel">
                            <form class="form-profile" role="form" method="post" action="javascript:;" autocomplete="off">

                                <div class="form-group boxed">
                                    <div class="input-wrapper">
                                        <label class="label" for="text4">NISN</label>
                                        <input type="text" class="form-control" name="nisn" value="'.$data_user['nisn'].'" required>
                                    </div>
                                </div>

                                <div class="form-group boxed">
                                    <div class="input-wrapper">
                                        <label class="label" for="text4">Nama Lengkap</label>
                                        <input type="text" class="form-control" name="nama_lengkap" value="'.$data_user['nama_lengkap'].'" required>
                                    </div>
                                </div>

                                <div class="form-group boxed">
                                    <div class="input-wrapper">
                                        <label class="label" for="text4">Email</label>
                                        <input type="text" class="form-control" name="email" value="'.$data_user['email'].'" required>
                                    </div>
                                </div>

                                <div class="form-group boxed">
                                    <div class="input-wrapper">
                                        <label class="label" for="text4">Tempat Lahir</label>
                                        <input type="text" class="form-control" name="tempat_lahir" value="'.strip_tags($data_user['tempat_lahir']).'" required>
                                    </div>
                                </div>

                                <div class="form-group boxed">
                                    <div class="input-wrapper">
                                        <label class="label" for="text4">Tanggal Lahir</label>
                                        <input type="text" class="form-control datepicker" name="tanggal_lahir" value="'.tanggal_ind($data_user['tanggal_lahir']).'" required>
                                    </div>
                                </div>

                                <div class="form-group boxed">
                                    <div class="input-wrapper">
                                        <label class="label" for="text4">Jenis Kelamin</label>
                                        <select class="form-control" name="jenis_kelamin" required>';
                                        if($data_user['jenis_kelamin'] =='Laki-laki'){
                                          echo'<option value="Laki-laki" selected>Laki-laki</option>';
                                        }else{
                                            echo'<option value="Laki-laki">Laki-laki</option>';
                                        }
                                        if($data_user['jenis_kelamin'] =='Perempuan'){
                                            echo'<option value="Perempuan" selected>Perempuan</option>';
                                        }else{
                                            echo'<option value="Perempuan">Perempuan</option>';
                                        }
                                        echo'
                                      </select>
                                    </div>
                                </div>

                                <div class="form-group boxed">
                                    <div class="input-wrapper">
                                        <label class="label" for="text4">Kelas</label>
                                        <select class="form-control" name="kelas" required>';
                                        $query_kelas ="SELECT * FROM kelas ORDER BY nama_kelas ASC";
                                        $result_kelas = $connection->query($query_kelas);
                                        while ($data_kelas = $result_kelas->fetch_assoc()) {
                                            if($data_kelas['kelas_id'] == $data_user['kelas']) {
                                            echo'<option value="'.$data_kelas['kelas_id'].'" selected>'.$data_kelas['nama_kelas'].'</option>';
                                            }else{
                                            echo'<option value="'.$data_kelas['kelas_id'].'">'.$data_kelas['nama_kelas'].'</option>';
                                            }
                                        }
                                        echo'
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group boxed">
                                    <div class="input-wrapper">
                                        <label class="label" for="text4">Lokasi/Tempat Sekolah</label>
                                        <select class="form-control" name="lokasi" required>';
                                        $query_lokasi ="SELECT lokasi_id,lokasi_nama FROM lokasi ORDER BY lokasi_nama ASC";
                                        $result_lokasi = $connection->query($query_lokasi);
                                        while ($data_lokasi = $result_lokasi->fetch_assoc()) {
                                        if($data_lokasi['lokasi_id'] == $data_user['lokasi']) {
                                            echo'<option value="'.$data_lokasi['lokasi_id'].'" selected>'.$data_lokasi['lokasi_nama'].'</option>';
                                        }else{
                                            echo'<option value="'.$data_lokasi['lokasi_id'].'">'.$data_lokasi['lokasi_nama'].'</option>';
                                        }
                                        }
                                        echo'
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group boxed">
                                    <div class="input-wrapper">
                                        <label class="label" for="text4">No. WhatsApp</label>
                                        <input type="number" class="form-control" name="telp" value="'.strip_tags($data_user['telp']).'" required>
                                    </div>
                                </div>

                                <div class="form-group boxed">
                                    <div class="input-wrapper">
                                        <label class="label" for="text4">Alamat Rumah</label>
                                        <textarea class="form-control" name="alamat" rows="3" required>'.strip_tags($data_user['alamat']).'</textarea>
                                    </div>
                                </div>
                                <hr>
                                <button type="submit" class="btn btn-primary btn-loading btn-md mr-1">Simpan</button>
                            </form>
                        </div>

                        <div class="tab-pane fade" id="password" role="tabpanel">
                        <form class="form-password" role="form" method="post" action="javascript:;" autocomplete="off">
                                <h4 class="mt-2 mb-2">Pengaturan Password</h4>
                                <div class="form-group boxed">
                                    <div class="input-wrapper">
                                        <label class="label" for="text4">Email</label>
                                        <input type="email" class="form-control" name="email" value="'.$data_user['email'].'" style="background:#eeeeee" readonly>
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>

                                <div class="form-group boxed">
                                    <div class="input-wrapper">
                                        <label class="label" for="email4">Password lama</label>
                                        <input type="password" class="form-control password" name="password_lama" required>
                                    </div>
                                </div>

                                <div class="form-group boxed">
                                    <div class="input-wrapper">
                                        <label class="label" for="email4">Password baru</label>
                                        <input type="password" class="form-control password" name="password_baru" required>
                                    </div>
                                </div>

                                <hr>
                                <button type="submit" class="btn btn-primary btn-md mr-1 btn-loading">Simpan</button>
                            </form>
                        </div>
            
                    </div>


            </div>
        </div>
    </div>

</div>
<!-- * App Capsule -->';

  }
  include_once 'module/sw-footer.php';
} ?>