const changePost = function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    var form = $("#form-change-password");

    form.validate({
        rules: {
            old_password: {
                required: true,
            },
            password: {
                required: true,
                minlength: 12,
                strongPassword: true
            },
            password_confirmation: {
                required: true,
                minlength: 12,
                equalTo: '[name="password"]'
            },
        },
        messages: {
            old_password: {
                required: "Current password must be filled"
            },
            password: {
                required: "New password is required",
                minlength: "Password must be at least 12 characters long",
                strongPassword: "Password must contain at least one uppercase letter, one lowercase letter, one digit, and one special symbol"
            },
            password_confirmation: {
                required: "Password confirmation is required",
                minlength: "Password must be at least 12 characters long",
                equalTo: "Password confirmation doesn't match"
            },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(msg) {
            $('.form-group').find('.form-text').html('');
        },
    });

    // Custom validation method for strong password
    $.validator.addMethod("strongPassword", function (value, element) {
        return this.optional(element) || /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+{}[\]:;<>,.?/~`|=\\\-])/i.test(value);
    }, "Password must contain at least one uppercase letter, one lowercase letter, one digit, and one special symbol");

    $("#btn-change-password").click(function(event) {
        event.preventDefault();
        let changesForm = form.serializeArray();
        if (form.valid()) {
            $.ajax({
                method: 'POST',
                url: url_media_lokal + '/change-password',
                dataType: "json",
                data: changesForm,
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                    $('#btn-change-password').addClass('spinner spinner-white spinner-right').attr('disabled', true);;
                },
                success: function(meta) {
                    $('#btn-change-password').removeClass('spinner spinner-white spinner-right').attr('disabled', false);;
                    if (meta['status'] == "success") {
                        form.modal('hide');
                        $("#old_password").val('');
                        $("#password").val('');
                        $("#password_confirmation").val('');
                        getToast("change-password", "Your password has been change!", "Success change password", "info")
                        $('#modalChangePassword').modal('hide');
                        location.href = url_media_lokal + '/logout';
                    } else if (meta['code'] == 406) {
                        getToast("change-password", "Wrong current password!", "Can't change password ", "error")
                    }
                }
            })

        } else {
            form.validate().focusInvalid();
        }

    });
}

jQuery(document).ready(function() {
    changePost();
})
