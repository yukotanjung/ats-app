"use strict";

$(document).ready(function() {
    if (!checkParams(['e'])) window.location.href = "/";
    else {
        var e = GetURLParameter('e');

        $("#e").val(e);
        $("#form-change-password").validate({
            rules: {
                pass: {
                    required: true,
                    minlength: 12,
                    strongPassword: true
                },
                c_pass: {
                    required: true,
                    minlength: 12,
                    equalTo: '[name="pass"]'
                },
            },
            messages: {
                pass: {
                    required: "New password is required",
                    minlength: "Password must be at least 12 characters long",
                    strongPassword: "Password must contain at least one uppercase letter, one lowercase letter, one digit, and one special symbol"
                },
                c_pass: {
                    required: "Password confirmation is required",
                    minlength: "Password must be at least 12 characters long",
                    equalTo: "Password confirmation doesn't match"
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
                    url: window.location.origin + "/new-password",
                    dataType:"json",
                    data: formData,
                    beforeSend: function() {
                        $('#btn-change-password').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                    },
                    success:function(response){
                        $('#btn-change-password').removeClass('spinner spinner-white spinner-right');

                        if (response.code == 200) {
                            $('#title').html('Password Successfully Changed!');
                            $('.input-change-password').hide();
                            $('.sent-change-password').show();
                            location.href = window.location.origin + '/logout';
                        } else {
                            $('#btn-change-password').attr('disabled', false);
                            $('input[type="password"]').closest('.form-group').find('.form-text').html(response.message);
                        }
                    },
                    error: function(xhr) {
                        $('#btn-change-password').removeClass('spinner spinner-white spinner-right').attr('disabled', false);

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

        // Custom validation method for strong password
        $.validator.addMethod("strongPassword", function (value, element) {
            return this.optional(element) || /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+{}[\]:;<>,.?/~`|=\\\-])/i.test(value);
        }, "Password must contain at least one uppercase letter, one lowercase letter, one digit, and one special symbol");
    }
});
