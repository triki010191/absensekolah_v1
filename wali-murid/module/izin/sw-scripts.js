'use strict';
$(".datepicker").datepicker({
    format: "dd-mm-yyyy",
    "autoclose": true
});



/** Upload Drag and Drop */
function readURL(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        $('.image-upload-wrap').hide();
        $('.file-upload-image').attr('src', e.target.result);
        $('.file-upload-content').show();
        //$('.image-title').html(input.files[0].name);
      };
      reader.readAsDataURL(input.files[0]);
    } else {
      removeUpload();
    }
  }

  function removeUpload() {
    $('.file-upload-input').replaceWith($('.file-upload-input').clone());
    $('.file-upload-content').hide();
    $('.image-upload-wrap').show();
    $('.fileInput').val('');
  }
  $('.image-upload-wrap').bind('dragover', function () {
      $('.image-upload-wrap').addClass('image-dropping');
  });
      $('.image-upload-wrap').bind('dragleave', function () {
      $('.image-upload-wrap').removeClass('image-dropping');
  });


/* ------------------ LOAD DATA ------------------*/
loadData();
function loadData() {
    var from = $('.from').val();
    var to   = $('.to').val();
    $.ajax({
        url: './module/izin/sw-proses.php?action=load-data',
        type: 'POST',
        data:{from:from,to:to},
        dataType:"text",
        cache: false,
        async: false,
        success: function(data) {
          $('.load-data').html(data);
        }
    });
}

  

/** Loadmore Data izin */
$(document).on('click','.load-more',function(){
  var id = $(this).attr("data-id");
  var from = $('.from').val();
  var to   = $('.to').val();
  $('.show_more').hide();
  $.ajax({
      type:'POST',
      url:'./module/izin/sw-proses.php?action=readmore',
      data:{id:id,from:from,to:to},
      beforeSend:function(){
          $(".load-more").text("Loading...");
      },
      success:function(data){
          $('.show_more_main'+id).remove();
          $('.postList').append(data);
          $(".load-more").text("Show more");
      }
  });
});

$(".from").change(function(){
  loadData();
});


$(".to").change(function(){
  loadData();
});

/* -------- MODAL ADD -------- */
$(document).on('click', '.btn-add', function(){
    $('.modal-izin').modal('show');
    $('.modal-title').html('Tambah Data Izin');
    $(".form-add").trigger("reset");
    $('.id').val('');

    $('.file-upload-image').attr('src','./sw-assets/img/upload.png');
    $('.image-upload-wrap').show();
    $('.file-upload-content').hide();
});

  /** Tambah  */
  $('.form-add').submit(function (e) {
    loading();
    e.preventDefault();
    $.ajax({
        url  : './module/izin/sw-proses.php?action=add',
        type: "POST",
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        async: false,
        beforeSend: function () { 
          loading();
        },
        success: function (data) {
            if (data == 'success') {
                swal({title: 'Berhasil!', text: 'Data berhasil disimpan.!', icon: 'success', timer: 1500,});
                loadData();
                $(".form-add").trigger("reset");
                $('.modal-izin').modal('hide');
            } else {
                swal({title: 'Oops!', text: data, icon: 'error', timer: 1500,});
            }

        },
        complete: function () {
            $(".loading").hide();
        },
    });
});


/**  Update */
$(document).on('click', '.btn-update', function(){
    var id = $(this).attr('data-id');
    $('.modal-izin').modal('show');
    $('.modal-title').html('Ubah Data Izin');
    $('.tanggal').prop('readonly', true);
    $('.tanggal-selesai').prop('readonly', true);
    $.ajax({
        type: 'POST',
        url  : './module/izin/sw-proses.php?action=get-data-update',
        data: {id:id},
        dataType:'json',
        success: function(response) {
            $('.id').val(response.izin_id);
            $('.kelas').val(response.kelas_id);
            $('.siswa').val(response.user_id);
            $('.tanggal').val(response.tanggal);
            $('.tanggal-selesai').val(response.tanggal_selesai);
            $('.alasan').val(response.alasan);
            $('.keterangan').val(response.keterangan);

            if(!response.files ==''){
              $('.file-upload-image').attr('src','./sw-content/surat-izin/'+response.files+'');
              $('.image-upload-wrap').hide();
              $('.file-upload-content').show();
            }
           

        }, error: function(response){
            console.log(response.responseText);
        }
    });
});


$(document).on('click', '.btn-dropdown-update', function(){
      var kelas = $(this).attr('data-kelas');
      $.ajax({
          type: 'POST',
          url  : './module/izin/sw-proses.php?action=dropdown-kelas',
          data: {kelas:kelas},
          cache: false,
          success: function(data){
          $(".siswa").html(data);
        }
    });
});


/** Hapus data izin */
$(document).on('click', '.btn-delete', function(){ 
    var id = $(this).attr("data-id");
      swal({
        text: "Anda yakin ingin menghapus data ini?",
        icon: "warning",
          buttons: {
            cancel: true,
            confirm: true,
          },
        value: "yes",
      })

      .then((value) => {
        if(value) {
            loading();
            $.ajax({  
                 url:'./module/izin/sw-proses.php?action=delete',
                 type:'POST',    
                 data:{id:id},  
                success:function(data){ 
                    if (data == 'success') {
                        swal({title: 'Berhasil!', text: 'Data berhasil dihapus.!', icon: 'success', timer: 2500,});
                        loadData();
                    } else {
                        swal({title: 'Gagal!', text: data, icon: 'error', timer:2500,});
                        
                    }
                 }  
            });  
       } else{  
        return false;
    }  
});
}); 

$('.btn-print').click(function (e) {
        var from        = $('.from').val();
        var to          = $('.to').val();
        if(from==''){    
            var url = "./print-absensi";
        }else{
            var url = "./print-absensi?from="+from+"&to="+to+"";
        }
        window.open(url, '_blank');
});