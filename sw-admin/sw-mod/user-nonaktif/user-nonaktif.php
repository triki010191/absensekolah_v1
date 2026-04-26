<?PHP
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}
else{
$query_role ="SELECT lihat,modifikasi,hapus FROM role WHERE modul_id='2' AND level_id='$current_user[level]'";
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
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="./"><i class="fas fa-home"></i> Dashboard</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Siswa Tidak Aktif</li>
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
              <h3 class="mt-2 mb-0 text-left float-left">Siswa Tidak Aktif</h3>
            </div>';
            if($data_role['lihat']=='Y'){
              echo'
            <div class="table-responsive">
              <form class="form-table" action="javascript:void(0);" autocomplete="of">
              <table class="table align-items-center table-flush table-striped datatable-user">
                <thead class="thead-light">
                  <tr>
                  <th width="2" class="text-center">
                    <input type="checkbox" name="select-all" class="select-all">
                  </th>
                  <th width="4">No</th>
                    <th class="text-center" width="5">Avatar</th>
                    <th class="text-center" width="5">QRCODE</th>
                    <th>NISN</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>Tgl Lahir</th>
                    <th>Kelas</th>
                    <th>Status</th> 
                    <th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="11">
                          <div class="row">
                            <div class="col-md-1">
                              <label class="mt-3">Aksi Dipilih</label>
                            </div>
                            <div class="col-md-2">
                            <select class="form-control" name="active" required>
                              <option value="Y">Aktif</option>
                              <option value="N">Tidak Aktif</option>
                            </select>
                            </div>

                            <div class="col-md-2">
                              <select class="form-control kelas" name="kelas" required>';
                                $query_kelas ="SELECT * FROM kelas ORDER BY nama_kelas ASC";
                                $result_kelas = $connection->query($query_kelas);
                                while ($data_kelas = $result_kelas->fetch_assoc()) {
                                  echo'<option value="'.$data_kelas['kelas_id'].'">'.$data_kelas['nama_kelas'].'</option>';
                                }
                                echo'
                              </select>
                            </div>

                            <div class="col-md-2">
                              <button class="btn btn-primary btn-save" type="submit"><i class="far fa-save"></i> Simpan</button>
                            </div>
                        </th>
                    </tr>
                </tfoot>
              </table>
              </form>
            </div>';
          }else{
            hak_akses();
          }
          echo'
          </div>
        </div>
      </div>';
  break;
  }

  }else{
    /** Modul tidak ditemukan */
  }

}?>

  