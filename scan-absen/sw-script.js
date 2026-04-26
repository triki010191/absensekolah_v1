/* On click password reset button */
$('.passwordResetBtn').click(function () {
  $('.forgot-show').show();
  $('.login-show').hide(); 
});

/* On click Loginbutton */
$('.loginBtn').click(function () {
  $('.forgot-show').hide();
  $('.login-show').show(); 
});


jQuery(function($) {
    setInterval(function() {
      var date = new Date(),
          time = date.toLocaleTimeString();
      $(".clock").html(time);
    }, 1000);
  });



var html5QrcodeScanner = new Html5QrcodeScanner(
"reader", { fps: 10, qrbox:280,facingMode: "environment"});
function onScanSuccess(decodedText, decodedResult) {
    var selected = document.querySelector('input[type=radio][name=tipe_absen]:checked');
    var tipe_absen = selected.value;

    var shutter = new Audio();
    shutter.src = navigator.userAgent.match(/Firefox/) ? '../template/js/plugins/html5-qrcode/audio/beep.mp3' : '../template/js/plugins/html5-qrcode/audio/beep.mp3';

    if(tipe_absen =='masuk') {
        var url = "./sw-proses.php?action=absen-in";
    }else{
        var url = "./sw-proses.php?action=absen-out";
    }

    $.ajax({
        type: "POST",
        url: url,
        data: {qrcode:decodedText},
        success: function (data) {
            var results = data.split("/");
            if (results[0]=='success') {
                    swal({title: 'Berhasil!', text:results[1], icon: 'success', timer: 2500,});
            } else {
                    swal({title: 'Oops!', text:data, icon: 'error',});
            }
        }
    });
}
html5QrcodeScanner.render(onScanSuccess);



/** Modal Absensi Berhasil */
function Modal(){
    $('.modal-absensi').modal('show');
    setTimeout(function(){
        $('.modal-absensi').modal('hide');
      }, 5000);
}


/** Scan Absensi Dengan mesin
$('.qrcode').focus();
$('body').click(function(){
    $('.qrcode').focus();
 }); */