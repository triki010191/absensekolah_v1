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
            <div class="section-title">Data Izin</div>
                <div class="transactions">
                    <div class="load-data postList"></div>
                </div>
        </div>
    

        <div class="modal fade modal-izin" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false" style="z-index:10000">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"></h5>
                        <a href="javascript:void(0);" class="close" style="position: absolute;right:15px;top: 10px;"  data-dismiss="modal" aria-hidden="true"><ion-icon name="close-outline"></ion-icon></a>
                    </div>
                    <div class="modal-body">
                        <div class="action-sheet-content">
                            <form class="form-add" action="#" autocomplete="of">
                                <input type="hidden" name="id" class="d-none id" readonly>

                                <div class="form-group boxed">
                                    <label>Mulai Izin</label>
                                    <input type="text" class="form-control datepicker tanggal" name="tanggal" value="'.tanggal_ind($date).'" placeholder="'.tanggal_ind($date).'" required>
                                </div>

                                <div class="form-group boxed">
                                    <label>Sampai Tanggal</label>
                                    <input type="text" class="form-control datepicker tanggal-selesai" name="tanggal_selesai" value="'.tanggal_ind($date).'" placeholder="'.tanggal_ind($date).'" required>
                                </div>

                                <div class="form-group">
                                    <label class="form-control-label">Alasan</label>
                                    <select class="form-control alasan" name="alasan" required>';
                                        $query_status_izin="SELECT * FROM lain_lain WHERE tipe='izin'";
                                        $result_status_izin= $connection->query($query_status_izin);
                                        if ($result_status_izin->num_rows > 0) {
                                        while ($data_status = $result_status_izin->fetch_assoc()){
                                            echo'<option value="'.strip_tags($data_status['nama']??'').'">'.strip_tags($data_status['nama']??'').'</option>';
                                        }
                                        }else{
                                        echo'<option value="0">Data tidak ditemukan</option>';
                                        }
                                    echo'
                                    </select>
                                </div>

                                <div class="form-group boxed">
                                    <label>Keterangan</label>
                                    <textarea class="form-control keterangan" name="keterangan" rows="2" required></textarea>
                                </div>

                                <div class="form-group boxed">
                                <label>Upload Foto</label>
                                <div class="file-upload">
                                    <div class="image-upload-wrap">
                                    <input class="file-upload-input fileInput" type="file" name="files" onchange="readURL(this);" accept="image/*">
                                        <div class="drag-text">
                                        <i class="lni lni-cloud-upload"></i>
                                        <h3>Drag and drop files here</h3>
                                        </div>
                                    </div>
                                    <div class="file-upload-content">
                                        <img class="file-upload-image" src="sw-assets/img/media.png" alt="Upload" height="150">
                                        <div class="image-title-wrap">
                                            <button type="button" onclick="removeUpload()" class="btn btn-danger btn-sm">Ubah<span class="image-title"></span></button>
                                        </div>
                                    </div>
                                </div>
                                <span class="text-danger">Format foto harus JPG, JPEG, Kosongkan saja jika tidak ingin Upload foto</span>
                            </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-success btn-block">Simpan</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="btn-floating">
            <button type="submit" class="btn btn-add btn-primary">
                <i class="fa-solid fa-plus"></i>
            </button>
        </div>
</div>';

  }
  include_once 'module/sw-footer.php';
} ?>