'use strict';

$(".datepicker").datepicker({
    format: "dd-mm-yyyy",
    "autoclose": true
});


/* ------------------ LOAD DATA ------------------*/
loadData();
function loadData() {
    var from    = $('.from').val();
    var to      = $('.to').val();
    $.ajax({
        url: './module/history/sw-proses.php?action=load-data',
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


$(".from").change(function(){
    loadData();
});
  
  
$(".to").change(function(){
    loadData();
});

/** Loadmore Data Absensi */
$(document).on('click','.load-more',function(){
    var id = $(this).attr("data-id");
    var from    = $('.from').val();
    var to      = $('.to').val();
    $('.show_more').hide();
    $.ajax({
        type:'POST',
        url:'./module/history/sw-proses.php?action=readmore',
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


$(document).on('click', '.btn-update', function(){
    var id = $(this).attr("data-id");
    var keterangan = $(this).attr("data-keterangan");
    var tanggal = $(this).attr("data-tanggal");
    $('.id').val(id);
    $('.keterangan').val(keterangan);
    $('.modal-absen').modal('show');
    $('.modal-title').html('Tambah Keterangan Absen <span class="badge badge-primary">'+tanggal+'</span>');
    //$(".form-add").trigger("reset");
});

$(document).on('click', '.btn-close', function(){
    $('.modal-absen').modal('hide');
    $(".form-absen").trigger("reset");
});


 /** Tambah  */
 $('.form-absen').submit(function (e) {
    loading();
    e.preventDefault();
    $.ajax({
        url  : './module/history/sw-proses.php?action=update',
        type: "POST",
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        async: false,
        success: function (data) {
            if (data == 'success') {
                swal({title: 'Berhasil!', text: 'Data berhasil disimpan!', icon: 'success', timer: 1500,});
                loadData();
                $(".form-absen").trigger("reset");
                $('.modal-absen').modal('hide');
                $('.id').val('');
            } else {
                swal({title: 'Oops!', text: data, icon: 'error', timer: 1500,});
            }
        },
    });
});

$('.btn-print').click(function (e) {
        var from        = $('.from').val();
        var to          = $('.to').val();
        if(from==''){    
            var url = "../print-absensi";
        }else{
            var url = "../print-absensi?from="+from+"&to="+to+"";
        }
        window.open(url, '_blank');
});