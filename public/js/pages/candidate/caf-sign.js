"use strict";

$(document).ready(function() {
    sign = true;
});

// form sign
function formSign() {
    $('#agree').on('change', function() {
        let isChecked = $(this).is(':checked');

        if (isChecked) 
            $('#form-sign').find('[type=submit]').attr('disabled', false);
        else
            $('#form-sign').find('[type=submit]').attr('disabled', true);
        
    })

    // Validation
    $('#form-sign').validate({
        ignore: [],
        rules: {
            signed_date: { required: true },
        },
        messages: {},
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            var formData = $(form).serializeArray();
            formData.push({
                name: 'param_ep',
                value: param_ep
            });
            formData.push({
                name: 'param_ci',
                value: param_ci
            });

            let agree = $(form).find('[name=agree]:checked').val();

            if (agree == 1) {
                $(form).find('[type=submit]').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                $.ajax({
                    ignore: [],
                    type: "POST",
                    url: url_media_lokal + "/candidate-application-form/submit",
                    data: formData,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        if (response.code == '200') {
                            getToast("", "Candidate Application Form has been Submitted!", "Candidate Application Form has been Submitted", "success");

                            $('#modalSign').modal('hide');
                            $('#caf').hide();
                            $('#caf-submitted').show();
                            $('#caf').remove();
                        } else {
                            errorSwal(response);
                        }
                    },
                }).always(function() {
                    $(form).find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
                });
            }
        }
    });
}