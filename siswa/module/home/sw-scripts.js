'use strict';
function loading_login(){
    $('.btn-login').prop("disabled", true);
      // add spinner to button
      $('.btn-login').html(
        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...'
      );
     window.setTimeout(function () {
      $('.btn-login').prop("disabled", false);
      $('.btn-login').html('<ion-icon name="log-in-outline"></ion-icon> Masuk'
      );
    }, 2000);
}



/* ------------------ LOAD DATA COUNT ABSENSI HOME ------------------*/
function loadDataCounter() {
    $.ajax({
        url: './module/home/sw-proses.php?action=load-data',
        type: 'POST',
        success: function(data) {
          $('.load-data').html(data);
        }
    });
}

$('.select-change').on('change', function() {
        var filter = this.value;
       $.ajax({
          url:"./module/home/sw-proses.php?action=load-data",
          method:"POST",
          data:{filter:filter},
          dataType:"text",
          cache: false,
          async: false,
            success: function (data) {
                $('.load-data').html(data);
            },
    });
});
  