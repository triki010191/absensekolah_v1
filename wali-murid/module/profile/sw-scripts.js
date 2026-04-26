'use strict';
    $(".datepicker").datepicker({
        format: "dd-mm-yyyy",
        "autoclose": true
    });

    /** Tambah User/Pegawai */
    $('.password').keypress(function( e ) {
        if(e.which === 32) 
        return false;
    });


    $(".kelas").change(function(){
        var kelas = $(this).val(); 
            $.ajax({
                type: 'POST',
                url  : './module/profile/sw-proses.php?action=dropdown',
                data: {kelas:kelas},
                cache: false,
                success: function(data){
                $(".siswa").html(data);
              }
          });
    });


    /** Profile */

    $(".form-profile").validate({
        // Specify validation rules
        rules: {
            field: {
                required: true
            },

            email: {
                required: true,
                email: true
            },
        },

        // Specify validation error messages
        messages: {
            field: {
                required: "Silahkan masukkan data sesuai inputan",
            },
          email: {
            required: "Masukkan email dengan benar",
          },
        },
        // in the "action" attribute of the form when valid
        submitHandler: submitForm_Profile
      });

    /* handle form submit */
    function submitForm_Profile() { 
        var data = $(".form-profile").serialize();
        $.ajax({    
            type : 'POST',
            url  : './module/profile/sw-proses.php?action=profile',
            data : data,
            cache: false,
            async: false,
            beforeSend: function() { 
                loading();
            },
            success: function (data) {
                if (data == 'success') {
                    swal({title: 'Berhasil!', text: 'Profile berhasil disimpan.!', icon: 'success', timer: 1500,});

                } else {
                    swal({title: 'Oops!', text: data, icon: 'error', timer: 2500,});
                }
            }
        });
            return false; 
    }


/* Password */
$(".form-password").validate({
    // Specify validation rules
    rules: {
        field: {
            required: true
        },

        email: {
            required: true,
            email: true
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
      email: {
        required: "Masukkan email dengan benar",
      },
      password: {
        required: "Please provide a password",
        minlength: "Password anda paling sedikit berisi 6 karakter"
      },
    },
    // in the "action" attribute of the form when valid
    submitHandler: submitForm_Password
  });

/* handle form submit */
function submitForm_Password() { 
    var data = $(".form-password").serialize();
    $.ajax({    
        type : 'POST',
        url  : './module/profile/sw-proses.php?action=password',
        data : data,
        cache: false,
        async: false,
        beforeSend: function() { 
            loading();
        },
        success: function (data) {
            if (data == 'success') {
                swal({title: 'Berhasil!', text: 'Password Anda berhasil disimpan.!', icon: 'success', timer: 1500,});
                $(".form-password").trigger("reset");
            } else {
                swal({title: 'Oops!', text: data, icon: 'error', timer: 2500,});
            }
        }
    });
        return false; 
}



$(document).on('change','.avatar',function(){
    var file_data = $('.avatar').prop('files')[0];  
    var image_name = file_data.name;
    var image_extension = image_name.split('.').pop().toLowerCase();

    if(jQuery.inArray(image_extension,['gif','jpg','jpeg','png']) == -1){
      swal({title: 'Oops!', text: 'File yang di unggah tidak sesuai dengan format, File harus jpg, jpeg, gif, png.!', icon: 'error', timer: 2000,});
    }

    var form_data = new FormData();
    form_data.append("avatar",file_data);
    $.ajax({
      url:'./module/profile/sw-proses.php?action=avatar',
      method:'POST',
      data:form_data,
      contentType:false,
      cache:false,
      processData:false,
      beforeSend:function(){
        loading();
      },
      success:function(data){
            if (data == 'success') {
                swal({title: 'Behasil!', text:'Photo Profil berhasil disimpan!', icon: 'success', timer: 1500,});
                setTimeout(function(){location.reload(); }, 1600);
            } else {
                swal({title: 'Oops!', text: data, icon: 'error', timer: 2000,});
            }
      }
    });
});