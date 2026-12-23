"use strict";

$(document).ready(function() {
    englishTest = true;
});

// Get Personal Details
function getEnglishTest(data) {
    $('#english').val(data);

    $('#form-english-test .form-control').trigger('change');
}

// Form Personal Details
function formEnglishTest() {
    // Form Validation
    $('#form-english-test').validate({
        ignore: [],
        rules: {
            english: { required: true },
        },
        messages: {
            english: { required: "English Translate is Required" },
        },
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

            $(form).find('[type=submit]').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            $.ajax({
                ignore: [],
                type: "POST",
                url: url_media_lokal + "/candidate-application-form/english-test/update",
                data: formData,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (response.code == '200') {
                        getToast("", "English Test has been Updated!", "English Test has been Updated", "success");
                        tabUnlockNext('vacancy-details', 7);
                    } else {
                        errorSwal(response);
                    }
                },
            }).always(function() {
                $(form).find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            });
        }
    });

    // Validation trigger
    $("#form-english-test .form-control").on('change keyup', function(e) {
        $(this).valid();
    });

    englishTestReady = true;
}