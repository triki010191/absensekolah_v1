<?PHP
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}
else{
$query_role ="SELECT lihat,modifikasi,hapus FROM role WHERE modul_id='6' AND level_id='$current_user[level]'";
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
            <h6 class="h2 text-white d-inline-block mb-0">Waktu</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="./"><i class="fas fa-home"></i> Dashboard</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Waktu</li>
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
              <h3 class="mt-2 mb-0 text-left float-left">Waktu</h3>
            </div>';
            if($data_role['lihat']=='Y'){
              echo'
            <form class="form-add" role="form" method="post" action="#" autocomplete="off">
              <div class="table-responsive">
              <table class="table align-items-center table-flush">
                <thead class="thead-light">
                  <tr>
                    <th scope="col">Hari</th>
                    <th scope="col">Masuk</th>
                    <th scope="col">Batas Telat</th>
                    <th scope="col">Pulang</th>
                    <th scope="col">Status</th>
                  </tr>
                </thead>
                <tbody class="list">';
                
                $nama_hari = ["Senin","Selasa","Rabu","Kamis","Jumat","Sabtu","Minggu"];
                $i = 0;
                foreach($nama_hari as $values){$i++;
                  $query_waktu  ="SELECT * from waktu WHERE hari='$values'";
                  $result_waktu = $connection->query($query_waktu);
                  $data_waktu  = $result_waktu->fetch_assoc();
                  echo'
                  <tr>
                    <td scope="row">
                      <input class="d-none" type="input" style="display:none" name="item[]" value="'.anti_injection($values).'" required readonly>
                      '.$values.'
                    </td>
                    <td class="budget">
                      <input class="form-control timepicker" type="text" name="jam_masuk[]" value="'.$data_waktu['jam_masuk'].'" placeholder="Masuk">
                    </td>
                    <td>
                      <input class="form-control timepicker" type="text" name="jam_telat[]" value="'.$data_waktu['jam_telat'].'" placeholder="Batas Telat">
                    </td>
                    <td>
                      <input class="form-control timepicker" type="text" name="jam_pulang[]"  value="'.$data_waktu['jam_pulang'].'"  placeholder="Pulang">
                    </td>

                    <td>
                        <div class="selectdiv">
                          <label>
                              <select class="form-control" name="active[]">';
                              if($data_waktu['active'] == 'Y'){
                                echo'<option value="Y" selected>Aktif</option>';
                              }else{
                                echo'<option value="Y">Aktif</option>';
                              }
                              if($data_waktu['active'] == 'N'){
                                echo'<option value="N" selected>Tidak Aktif</option>';
                              }else{
                                echo'<option value="N">Tidak Aktif</option>';
                              }
                              echo'
                              </select>
                          </label>
                        </div>
                    </td>
                  </tr>';
                }
                echo' 
                </tbody>
              </table>
            </div>

            <div class="card-body">
              <button class="btn btn-primary btn-save" type="submit"><i class="far fa-save"></i> Simpan</button>
            </div>
   
         </form>';
            }else{
              hak_akses();
            }
            echo'
            </div>
          </div>
        </div>
      </div>';

      if($data_role['modifikasi']=='Y'){
        echo'
      <!-- Modal ADD -->
      <div  class="modal fade modal-add" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                <form class="form-add" role="form" action="#">
                    <input type="hidden" class="form-control id d-none" name="id" readonly>
                    <div class="modal-header">
                        <h5 class="modal-title">Modal Title <span class="modal-title-name text-info"></span></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">

                      <div class="form-group">
                          <label>Generate Qrcode</label>
                          <div class="input-group input-group-merge">
                            <input class="form-control qrcode randomValue" name="qrcode" readonly type="text">
                            <div class="input-group-append">
                              <span class="input-group-text btn-random text-info"><i class="fas fa-qrcode"></i></span>
                            </div>
                          </div>
                        </div>

                        <div class="form-group">
                            <label>Nama Waktu</label>
                            <input type="text" class="form-control lokasi-nama" name="lokasi_nama" required>
                        </div>

                        <div class="form-group">
                            <label>Alamat Lengkap</label>
                            <textarea class="form-control lokasi-alamat" name="lokasi_alamat" required></textarea>
                        </div>

                        <div class="form-group">
                          <label class="form-control-label">Status Aktif</label><br>
                          <label class="custom-toggle custom-toggle-info">
                            <input type="checkbox" name="lokasi_status" value="Y" checked>
                            <span class="custom-toggle-slider rounded-circle" data-label-off="No" data-label-on="Yes"></span>
                          </label>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn  btn-primary btn-save">Simpan</button>
                        <button type="button" class="btn  btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </form>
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

  