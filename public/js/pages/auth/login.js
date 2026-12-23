"use strict";

$(document).ready(function() {
    $(".togglePassword").click(function (e) {
        e.preventDefault();
        var type = $(this).closest('.input-group').find(".form-control").attr("type");

        if(type == "password"){
            $(".fa-eye").removeClass('fa-eye').addClass('fa-eye-slash');
            $(this).closest('.input-group').find(".form-control").attr("type","text");
        }else if(type == "text"){
            $(".fa-eye-slash").removeClass('fa-eye-slash').addClass('fa-eye');
            $(this).closest('.input-group').find(".form-control").attr("type","password");
        }
    });

    $("#form-login").validate({
        rules: {
            email: {
                required: true,
                // email: true,
            },
            password: {
                required: true,
            },
        },
        messages: {
            email: {
                required: "Email is required!",
                // email: "Please enter a valid email address"
            },
            password: {
                required: "Password is required!",
            },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();
            var formData = $(form).serialize();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                method: "post",
                url: window.location.origin + "/login",
                dataType: "json",
                data: formData,
                beforeSend: function() {
                    $('#btn-login').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                },
                success: function(response) {
                    $('#btn-login').removeClass('spinner spinner-white spinner-right');

                    if (response.status == "success") window.location.href = '/';
                    else {
                        var el_email = $('input[name="email"]');
                        var el_password = $('input[name="password"]');
                        $('#btn-login').attr('disabled', false);

                        switch(response.code) {
                            case 405:
                                var email = response.message.email;
                                if (typeof(email) != "undefined" && email !== null) el_email.closest('.form-group').find('.form-text').html(email);

                                var password = response.message.password;
                                if (typeof(password) != "undefined" && password !== null) el_password.closest('.form-group').find('.form-text').html(email);
                                break;

                            case 402: el_email.closest('.form-group').find('.form-text').html("Email is not registered"); break;
                            case 403: el_password.closest('.form-group').find('.form-text').html("Password is incorrect"); break;
                            case 404: el_email.closest('.form-group').find('.form-text').html("Account is deactivated"); break;
                            case 401: el_email.closest('.form-group').find('.form-text').html("Please login first"); break;
                            case 406: case 407: default: el_email.closest('.form-group').find('.form-text').html(response.message); break;
                        }
                    }
                },
                error: function(xhr) {
                    $('#btn-login').removeClass('spinner spinner-white spinner-right').attr('disabled', false);

                    Swal.fire({
                        title: "Oops! Something wrong just happened!",
                        text: xhr.responseText,
                        icon: "error",
                        confirmButtonText: "Dismiss"
                    })
                }
            });
        },
    });
});
