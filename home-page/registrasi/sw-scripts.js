'use strict';

    /** Tambah User/Pegawai */
    $('.password').keypress(function( e ) {
        if(e.which === 32) 
        return false;
    });

    
    $(".kelas").change(function(){
        var kelas = $(this).val(); 
            $.ajax({
                type: 'POST',
                url  : './home-page/registrasi/sw-proses.php?action=dropdown',
                data: {kelas:kelas},
                cache: false,
                success: function(data){
                $(".siswa").html(data);
              }
          });
    });

    $(".form-registrasi-siswa").validate({
        // Specify validation rules
        rules: {
            field: {
                required: true,
                number: true,
            },
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 6,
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
          email: {
            required: "Silahkan masukkan alamat email anda",
            email: "Email seharusnya dalam format: @gmail.com"
          },
        },
        // in the "action" attribute of the form when valid
        submitHandler: submitForm_Registrasi_Siswa
      });

    /* handle form submit */
    function submitForm_Registrasi_Siswa() { 
        var data = $(".form-registrasi-siswa").serialize();
        $.ajax({    
            type : 'POST',
            url  : './home-page/registrasi/sw-proses.php?action=signup-siswa',
            data : data,
            cache: false,
            async: false,
            beforeSend: function() { 
                loading();
            },
            success: function (data) {
                if (data == 'success') {
                    swal({title: 'Berhasil!', text: 'Registrasi Anda berhasil.!', icon: 'success', timer: 3500,});
                    $(".form-registrasi-siswa").trigger("reset");
                    setTimeout("location.href = './';",3500);
                } else {
                    swal({title: 'Oops!', text: data, icon: 'error', timer: 3500,});
                }
            }
        });
            return false; 
    }


        /** Guru */
        $(".form-registrasi-guru").validate({
            // Specify validation rules
            rules: {
                field: {
                    required: true,
                    number: true,
                },
                email: {
                    required: true,
                    email: true
                },
                password: {
                    required: true,
                    minlength: 6,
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
            email: {
                required: "Silahkan masukkan alamat email anda",
                email: "Email seharusnya dalam format: @gmail.com"
            },
            },
            // in the "action" attribute of the form when valid
            submitHandler: submitForm_Registrasi_guru
        });

        /* handle form submit */
        function submitForm_Registrasi_guru() { 
            var data = $(".form-registrasi-guru").serialize();
            $.ajax({    
                type : 'POST',
                url  : './home-page/registrasi/sw-proses.php?action=signup-guru',
                data : data,
                cache: false,
                async: false,
        
                success: function (data) {
                    if (data == 'success') {
                        swal({title: 'Berhasil!', text: 'Registrasi Anda berhasil!', icon: 'success', timer: 3500,});
                        $(".form-registrasi-guru").trigger("reset");
                        setTimeout("location.href = './';",3500);
                    } else {
                        swal({title: 'Oops!', text: data, icon: 'error', timer: 3500,});
                    }
                }
            });
                return false; 
        }

    /** Wali */
    $(".form-registrasi-wali").validate({
        // Specify validation rules
        rules: {
            field: {
                required: true,
                number: true,
            },
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 6,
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
          email: {
            required: "Silahkan masukkan alamat email anda",
            email: "Email seharusnya dalam format: @gmail.com"
          },
        },
        // in the "action" attribute of the form when valid
        submitHandler: submitForm_Registrasi
      });

    /* handle form submit */
    function submitForm_Registrasi() { 
        var data = $(".form-registrasi-wali").serialize();
        $.ajax({    
            type : 'POST',
            url  : './home-page/registrasi/sw-proses.php?action=signup-wali',
            data : data,
            cache: false,
            async: false,
       
            success: function (data) {
                if (data == 'success') {
                    swal({title: 'Berhasil!', text: 'Registrasi Anda berhasil.!', icon: 'success', timer: 3500,});
                    $(".form-registrasi").trigger("reset");
                    setTimeout("location.href = './';",3500);
                } else {
                    swal({title: 'Oops!', text: data, icon: 'error', timer: 3500,});
                }
            }
        });
            return false; 
    }



   

    


    