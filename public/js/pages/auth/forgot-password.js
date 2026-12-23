"use strict";

$(document).ready(function() {
    $("#form-forgot-password").validate({
        rules: {
            email_user: {
                required: true,
                email: true,
            },
        },
        messages: {
            email_user: {
                required: "Email is registered",
                email: "Please enter a valid email address"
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
                url: window.location.origin + "/forgot-password",
                dataType:"json",
                data: formData,
                beforeSend: function() {
                    $('#btn-forgot-password').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                },
                success: function(response){
                    $('#btn-forgot-password').removeClass('spinner spinner-white spinner-right').attr('disabled', false);

                    if (response.status == "success") {
                        $('.input-email-forgot-password').hide();
                        $('.sent-forgot-password').fadeIn('500');
                    } else {
                        var el_email = $('input[name="email_user"]');

                        if (response.code == 400) el_email.closest('.form-group').find('.form-text').html("Email is not registered");
                        else el_email.closest('.form-group').find('.form-text').html(response.message);
                    }
                },
                error: function(xhr) {
                    $('#btn-forgot-password').removeClass('spinner spinner-white spinner-right').attr('disabled', false);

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