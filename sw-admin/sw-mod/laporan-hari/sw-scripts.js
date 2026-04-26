'use strict';
function loading(){
    $('.btn-save').prop("disabled", true);
      // add spinner to button
      $('.btn-save').html(
        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...'
      );
     window.setTimeout(function () {
      $('.btn-save').prop("disabled", false);
      $('.btn-save').html('<i class="far fa-save"></i> Simpan'
      );
    }, 2000);
}


$('.timepicker').timepicker({
    showInputs: false,
    showMeridian: false,
    use24hours: true,
    format :'HH:mm'
});

$("body").on("click", ".datepicker", function(){
    $(this).datepicker({
      format: 'dd-mm-yyyy',
      autoclose:true
    });
    $(this).datepicker("show");
});



/** Dropdown */
$(".kelas").change(function(){
    var kelas = $(this).val(); 
        $.ajax({
            type: 'POST',
            url  : './sw-mod/laporan-hari/sw-proses.php?action=dropdown',
            data: {kelas:kelas},
            cache: false,
            success: function(data){
            $(".siswa").html(data);
          }
      });
});


$(document).on('click', '.btn-filter', function(){
    loadData();
});

loadData();
function loadData() {
    var kelas = $('.kelas').val();
    var siswa = $('.siswa').val();
    var bulan = $('.bulan').val();
    var tahun = $('.tahun').val();

    /*if(kelas == '' || bulan == '' || tahun == ''){
        swal({title: 'Oops!', text: 'Silahkan pilih filter datanya', icon: 'error', timer: 1500,});
    }else{*/
        $.ajax({
            type: 'POST',
            url  : './sw-mod/laporan-hari/sw-proses.php?action=filtering',
            data: {kelas:kelas,siswa:siswa,bulan:bulan,tahun:tahun},
            cache: false,
            success: function(data){
                $(".load-data").html(data);
            }
        });
   // }  
};


/** Pagination */

$(document).on('click', '.btn-pagination', function(){ 
    var kelas = $('.kelas').val();
    var siswa = $('.siswa').val();
    var bulan = $('.bulan').val();
    var tahun = $('.tahun').val();
    var halaman = $(this).attr("data-id");

    $.ajax({
        url: './sw-mod/laporan-hari/sw-proses.php?action=filtering&halaman='+halaman+'',
        method:"POST",
        data: {kelas:kelas,siswa:siswa,bulan:bulan,tahun:tahun},
        dataType:"text",
        cache: false,
        async: false,
        success: function (data) {
            $('.load-data').html(data);
        },
    });
});


/** Print */
$(document).on('click', '.btn-print', function(){
    var tipe        = $(this).attr("data-tipe");
    var kelas   = $('.kelas').val();
    var siswa   = $('.siswa').val();
    var bulan   = $('.bulan').val();
    var tahun   = $('.tahun').val();
    var url     = "./sw-mod/laporan-hari/sw-print.php?action=print&kelas="+kelas+"&siswa="+siswa+"&bulan="+bulan+"&tahun="+tahun+"&tipe="+tipe+""; 
    window.open(url, '_blank');
});


