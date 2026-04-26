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


    /** Tambah User/Pegawai */
    $('.password').keypress(function( e ) {
        if(e.which === 32) 
        return false;
    });


    /** Login */

    $(".form-login").validate({
        // Specify validation rules
        rules: {
            field: {
                required: true
            },

            password: {
                required: true,
                minlength: 4,
                maxlength: 15
            },
        },

        // Specify validation error messages
        messages: {
            field: {
                required: "Silahkan masukkan data sesuai inputan",
            },
          password: {
            required: "Please provide a password",
            minlength: "Password anda paling sedikit berisi 6 karakter"
          },
        },
        // in the "action" attribute of the form when valid
        submitHandler: submitForm_Login
      });

    /* handle form submit */
    function submitForm_Login() { 
        var data = $(".form-login").serialize();
        $.ajax({    
            type : 'POST',
            url  : './module/home/sw-proses.php?action=login',
            data : data,
            cache: false,
            async: false,
            beforeSend: function() { 
                loading_login();
            },
            success: function (data) {
                if (data == 'success') {
                    swal({title: 'Berhasil!', text: 'Login berhasil.!', icon: 'success', timer: 1500,});
                    $(".form-login").trigger("reset");
                    setTimeout(function(){location.reload(); }, 1200);
                } else {
                    swal({title: 'Oops!', text: data, icon: 'error', timer: 2500,});
                }
            }
        });
            return false; 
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
  