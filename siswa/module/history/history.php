<?php 
if ($mod ==''){
    header('location:../404');
    echo'kosong';
}else{
include_once 'module/sw-header.php';
if(isset($_COOKIE['user'])){
echo'<!-- App Capsule -->
<div id="appCapsule">

    <div class="section mt-2">
        <div class="card">
            <div class="card-body">
                <div class="row text-center justify-content-md-center">
                    <div class="col-6 col-md-6">
                        <div class="form-group boxed">
                            <input type="text" class="form-control datepicker from" name="from" placeholder="Tanggal Awal" value="'.tanggal_ind($date).'" required>       
                        </div>
                    </div>

                    <div class="col-6 col-md-6">
                        <div class="form-group boxed">
                            <input type="text" name="to" class="form-control datepicker to" value="'.tanggal_ind($date).'">
                        </div> 
                    </div>

                </div>       
            </div>
        </div>
    </div>

    <div class="section mt-2">
    <div class="section-title">Data Absensi</div>
        <div class="transactions">
            <div class="load-data postList"></div>
        </div>
    </div>

        <div class="modal fade modal-absen" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-sm modal-dialog-centered" role="document">
                <div class="modal-content">
                <form class="form-absen" role="form" method="post" action="#" autocomplete="off">
                    
                    <div class="modal-header">
                        <h5 class="modal-title"></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" class="form-control id d-none" name="id" readonly>
                        <div class="form-group">
                            <label class="form-control-label">Keterangan</label>
                            <textarea class="form-control keterangan" name="keterangan" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success btn-block btn-save">Simpan</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="btn-floating">
            <button type="submit" class="btn btn-print btn-success">
                <i class="fa-solid fa-print"></i>
            </button>
        </div>

</div>';

  }
  include_once 'module/sw-footer.php';
} ?>