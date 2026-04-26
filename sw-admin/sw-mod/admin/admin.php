<?PHP
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}
else{
  $query_role ="SELECT lihat,modifikasi,hapus FROM role WHERE modul_id='13' AND level_id='$current_user[level]'";
  $result_role = $connection->query($query_role);
  if($result_role->num_rows > 0){
    $data_role = $result_role->fetch_assoc();


  switch(@$_GET['op']){ 
    default:
echo'
<!-- Header -->
<div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-7">
            <h6 class="h2 text-white d-inline-block mb-0">Admin</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="./"><i class="fas fa-home"></i> Dashboard</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Admin</li>
                </ol>
              </nav>
            </div>
            
          </div>
        </div>
      </div>
    </div>
    <!-- Page content -->
    <div class="container-fluid mt--6">
      <!-- Table -->
      <div class="row">
        <div class="col">
          <div class="card pb-3">
            <!-- Card header -->
            <div class="card-header mb-2">
              <h3 class="mt-2 mb-0 text-left float-left">Data Admin</h3>
              <div class="float-right">';
              if($data_role['modifikasi']=='Y'){
                echo'
                <a href="./hak-akses" class="btn btn-info"><i class="fas fa-user-lock"></i> Hak Akses</a>
                <a href="'.$mod.'&op=add"  class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</a>';
              }else{
                echo'
                <button class="btn btn-info" disabled><i class="fas fa-user-lock"></i> Hak Akses</button>
                <button  class="btn btn-primary" disabled><i class="fas fa-plus"></i> Tambah</button>';
              }
              echo'
              </div>
            </div>
            <div class="table-responsive">';
            if($data_role['lihat']=='Y'){
              echo'
              <table class="table align-items-center table-flush table-striped datatable-user">
                <thead class="thead-light">
                  <tr>
                      <th width="8">No</th>
                      <th class="text-center">Avatar</th>
                      <th>Nama</th>
                      <th>Email</th>
                      <th>Telp</th>
                      <th>Tanggal Daftar</th>
                      <th>Tanggal Login</th>
                      <th>Level</th>
                      <th>Aktif</th>
                      <th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>';}
              else{
                hak_akses();
              }
              echo'
            </div>
          </div>
        </div>
      </div>';


/* -------------- Add -------------- */
break;
case 'add':
    echo'
    <!-- Header -->
<div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-7">
            <h6 class="h2 text-white d-inline-block mb-0">Admin</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="./"><i class="fas fa-home"></i> Dashboard</a></li>
                  <li class="breadcrumb-item"><a href="./'.$mod.'">Admin</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                </ol>
              </nav>
            </div>
            
          </div>
        </div>
      </div>
    </div>

    <!-- Page content -->
    <div class="container-fluid mt--6">
    <div class="card-wrapper">
    <!-- Form controls -->
    <div class="card">
      <!-- Card header -->
      <div class="card-header">
        <h3 class="mb-0">Tambah Data Admin</h3>
      </div>
      <!-- Card body -->
      <div class="card-body">';
      if($data_role['modifikasi']=='Y'){
        echo'
        <form class="form-add" role="form" method="post" action="#" autocomplete="off">
        <div class="form-group row">
            <label  class="col-sm-2 col-form-label">Nama lengkap</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="fullname" required>
            </div>
        </div>

        <div class="form-group row">
            <label  class="col-sm-2 col-form-label">No. Telp</label>
            <div class="col-sm-6">
                <input type="number" class="form-control" name="phone" required>
            </div>
        </div>

        <div class="form-group row">
            <label  class="col-sm-2 col-form-label">Email</label>
            <div class="col-sm-6">
                <input type="email" class="form-control email" name="email" required>
                <div class="email-response"></div>
            </div>
        </div>


        <div class="form-group row">
            <label class="col-sm-2 col-form-label">Username</label>
            <div class="col-sm-6">
                <input type="text" class="form-control password" name="username" required>
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-2 col-form-label">Password</label>
            <div class="col-sm-6">
              <div class="input-group input-group-merge">
                    <input type="password" class="form-control password" id="password-field"  name="password" required>
                <div class="input-group-append">
                  <span class="input-group-text"><span toggle="#password-field" class="fas fa-eye toggle-password"></span></span>
                </div>
              </div>
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-2 col-form-label">Level</label>
            <div class="col-sm-6">
                    <select class="form-control" name="level" required>
                        <option value="">-- Pilih level --</option>';
                        $query_level ="SELECT * FROM level ORDER BY level_id ASC";
                        $result_level = $connection->query($query_level);
                        while ($data_level = $result_level->fetch_assoc()){
                            echo'<option value="'.$data_level['level_id'].'">'.$data_level['level_nama'].'</option>';
                        }
                    echo'
                    </select>
            </div>
        </div>

        
        <div class="form-group row">
            <label class="col-sm-2 col-form-label">Aktif</label>
            <div class="col-sm-6">
              <label class="custom-toggle mt-2">
                <input type="checkbox" name="active" value="Y" checked>
                 <span class="custom-toggle-slider rounded-circle" data-label-off="No" data-label-on="Yes"></span>
              </label>
            </div>
        </div>
      <hr>

        <div class="form-group row">
            <label class="col-sm-2 col-form-label"></label>
            <div class="col-sm-6">
                <button class="btn btn-primary btn-save" type="submit"><i class="far fa-save"></i> Simpan</button>
                <a href="./'.$mod.'" class="btn btn-secondary" type="button"><i class="fas fa-undo"></i> Kembali</a>
            </div>
        </div>
    
      </form>';
      }else{
        hak_akses();
      }
      echo'
      </div>
    </div>
  </div>';


  /** Update Admin/User*/
  break;
  case 'update':
  if(!empty($_GET['id'])){
    $id     =  anti_injection(epm_decode($_GET['id']));  
    $query_user ="SELECT * FROM admin WHERE admin.admin_id='$id'";
    $result_user = $connection->query($query_user);

  echo'
  <div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-7">
            <h6 class="h2 text-white d-inline-block mb-0">Admin</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="./"><i class="fas fa-home"></i> Dashboard</a></li>
                  <li class="breadcrumb-item"><a href="./'.$mod.'">Admin</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Update</li>
                </ol>
              </nav>
            </div>
            
            </div>
          </div>
        </div>
      </div>

      <!-- Page content -->
      <div class="container-fluid mt--6">
      <div class="card-wrapper">
      <!-- Form controls -->
      <div class="card">
        <!-- Card header -->
        <div class="card-header">
          <h3 class="mb-0">Ubah Data Admin</h3>
        </div>
        <!-- Card body -->
        <div class="card-body">';
        if($result_user->num_rows > 0){
          $data_user  = $result_user->fetch_assoc();
          if($data_role['modifikasi']=='Y'){
          echo'
          <form class="form-update" role="form" method="post" action="#" autocomplete="off">
          <input type="hidden" class="d-none" name="id" value="'.epm_encode($data_user['admin_id']).'" required readonly>
          <div class="form-group row">
          <label  class="col-sm-2 col-form-label">Nama lengkap</label>
              <div class="col-sm-6">
                  <input type="text" class="form-control" name="fullname" value="'.strip_tags($data_user['fullname']).'" required>
              </div>
          </div>

      <div class="form-group row">
          <label  class="col-sm-2 col-form-label">No. Telp</label>
          <div class="col-sm-6">
              <input type="number" class="form-control" name="phone" value="'.strip_tags($data_user['phone']).'" required>
          </div>
      </div>

      <div class="form-group row">
          <label  class="col-sm-2 col-form-label">Email</label>
          <div class="col-sm-6">
              <input type="email" class="form-control" name="email" value="'.strip_tags($data_user['email']).'" required>
          </div>
      </div>


      <div class="form-group row">
          <label class="col-sm-2 col-form-label">Username</label>
          <div class="col-sm-6">
              <input type="text" class="form-control password" name="username" value="'.strip_tags($data_user['username']).'" required>
          </div>
      </div>

        <div class="form-group row">
            <label class="col-sm-2 col-form-label">Level</label>
            <div class="col-sm-6">
                    <select class="form-control" name="level" required>
                        <option value="">-- Pilih level --</option>';
                        $query_level ="SELECT * FROM level ORDER BY level_id ASC";
                        $result_level = $connection->query($query_level);
                        while ($data_level = $result_level->fetch_assoc()){
                            if($data_level['level_id']== $data_user['level']){
                              echo'<option value="'.$data_level['level_id'].'" selected>'.$data_level['level_nama'].'</option>';
                            }else{
                              echo'<option value="'.$data_level['level_id'].'">'.$data_level['level_nama'].'</option>';
                            }
                           
                        }
                    echo'
                    </select>
            </div>
        </div>

        
        <div class="form-group row">
            <label class="col-sm-2 col-form-label">Aktif</label>
            <div class="col-sm-6">
              <label class="custom-toggle mt-2">';
                if($data_user['active']=='Y'){
                  echo'<input type="checkbox" name="active" value="Y" checked>';
                }else{
                  echo'<input type="checkbox" name="active" value="Y">';
                }
                echo'
                <span class="custom-toggle-slider rounded-circle" data-label-off="No" data-label-on="Yes"></span>
              </label>
            </div>
        </div>
      <hr>

        <div class="form-group row">
            <label class="col-sm-2 col-form-label"></label>
            <div class="col-sm-6">
                <button class="btn btn-primary btn-save" type="submit"><i class="far fa-save"></i> Simpan</button>
                <a href="./'.$mod.'" class="btn btn-secondary" type="button"><i class="fas fa-undo"></i> Kembali</a>
            </div>
        </div>
      </form>';
              }else{
                hak_akses();
              }
          }else{
            theme_404();
          }
      echo'
      </div>
    </div>
  </div>';
}

  break;
  }
}else{
  theme_404();
}
}?>

  