
jQuery(function($) {
    setInterval(function() {
      var date = new Date(),
          time = date.toLocaleTimeString();
      $(".clock").html(time);
    }, 1000);
});


/** Scan Absensi Dengan mesin */
$('.qrcode').focus();
$('body').click(function(){
    $('.qrcode').focus();
 });


document.onload = function() {
   $('.qrcode').focus();
};

$(document).on('keyup', '.qrcode', function(event){
    var qrcode = $('.qrcode').val();
    setTimeout(function () {
    $.ajax({
        url: './sw-proses.php?action=absen',
        type: "POST",
        data: {qrcode:qrcode},
        dataType:'json',
        success: function (data) {
            setTimeout(function(){
                $(".form-absen").trigger('reset');
                $('.qrcode').focus();
                $('.qrcode').val('');
            }, 100);

            tampildata();
            function tampildata(){
                $('.nama-siswa').html(data.nama_siswa);
                $('.status-absen').html(data.status);
                $('.timestamp').html(data.timestamp);
                $('.avatar-absen').attr('src',''+data.avatar+'');

                window.setTimeout(function () {
                    $('.nama-siswa').html('Nama Siswa');
                    $('.status-absen').html('Status');
                    $('.timestamp').html('Waktu Absen');
                    $('.avatar-absen').attr('src','../template/img/image.png');
                }, 2000);
            }

            loaddata();
            loaddatacouter();
        },
    });
    }, 500); // Delay 0,5 detik
});


 loaddata();
 function loaddata(){
     $(".data-absensi").html('<div class="text-center text-white"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> <p>Loading data...</p></div>');
     $(".data-absensi").load("./sw-proses.php?action=data-absensi");
     $(".data-absensi-kelas").load("./sw-proses.php?action=data-kelas");
 }

 loaddatacouter();
 function loaddatacouter(){
     $.ajax({
        type: 'POST',
        url  : './sw-proses.php?action=data-counter',
        dataType:'json',
        success: function(response) {
            $('.ontime').html(response.on_time);
            $('.terlambat').html(response.terlambat);
            $('.belum-absen').html(response.belum_absen);
            $('.total-absen').html(response.total_absen);
            $('.persentase').html(response.persentase);

            $('.total-siswa').html(response.total_siswa);
            $('.total-kelas').html(response.total_kelas);
        }
    });

 }
 