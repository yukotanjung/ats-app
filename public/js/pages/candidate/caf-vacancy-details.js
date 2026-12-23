"use strict";

$(document).ready(function() {
    vacancyDetails = true;
});

// Get Vacancy Details
function getVacancyDetails(data) {
    $('#job_applied').val(data.job_applied);
    $('#outside_jabodetabek').val(data.outside_jabodetabek);
    $('#outside_jabodetabek_except').val(data.outside_jabodetabek_except);
    $('#rc_name').val(data.rc_name);
    $('#referred_by').val(data.referred_by);
    $('#placed_other_position').val(data.placed_position);
    $('#expected_salary').val(data.expected_salary);
    $('#contract_temporary_job').val(data.contract_job);
    $('#available_to_join').val(data.available_join);

    $('#form-vacancy-details .form-control').trigger('change');
}

// Form Vacancy Details
function formVacancyDetails() {
    // select2
    $('#form-vacancy-details .select2, #form-vacancy-details .select2').select2({ width: '100%' })

    // Willing to be stationed outside Jabodetabek
    $('#form-vacancy-details [name=outside_jabodetabek]').on('change', function() {
        let val = this.value;

        if (val == '1') {
            $('#outside_jabodetabek_add').show();
            $('#outside_jabodetabek_except').rules('add', { required: true });
        } else {
            $('#outside_jabodetabek_add').hide();
            $('#outside_jabodetabek_except').rules('remove', 'required');
        }
    });

    // Form Validation
    $('#form-vacancy-details').validate({
        ignore: [],
        rules: {
            job_applied: { required: true },
            available_to_join: { required: true },
            outside_jabodetabek: { required: true },
            // outside_jabodetabek_except: { required: true },
            rc_name: { required: true },
            // refered_by: { required: true },
            placed_other_position: { required: true },
            expected_salary: { required: true },
            contract_temporary_job: { required: true },
        },
        messages: {
            job_applied: { required: "Job Applied is required" },
            available_to_join: { required: "Available to Join is required" },
            outside_jabodetabek: { required: "Willing to be stationed outside Jabodetabek is required" },
            outside_jabodetabek_except: { required: "Except is required" },
            rc_name: { required: "RC's Name is required" },
            refered_by: { required: "Refered by is required" },
            placed_other_position: { required: "Willing to be Placed in the position other than mentioned is required" },
            expected_salary: { required: "Minimum expected salary / month is required" },
            contract_temporary_job: { required: "Willing to take contract / temporary job is required" },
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
                url: url_media_lokal + "/candidate-application-form/vacancy-details/update",
                data: formData,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (response.code == '200') {
                        getToast("", "Vacancy Details has been Updated!", "Vacancy Details has been Updated", "success");
                        tabUnlockNext('social-other-activities', 8);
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
    $("#form-vacancy-details .form-control").on('change keyup', function(e) {
        $(this).valid();
    });

    vacancyDetailsReady = true;
}