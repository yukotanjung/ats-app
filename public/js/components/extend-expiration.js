"use strict";

$(document).ready(function() {
    extendExpirationForm();
})

// extend exp
function extendExpiration(vid) {
    closeDropdown();
    $("#modalExtendExpiration").modal('toggle');

    $('#formExtendExpiration [name=vid]').val(vid);
}

// extend exp form preparation
function extendExpirationForm() {
    $("#formExtendExpiration").validate({
        rules: {
            vacancy_id:  { required: true },
            expired_date: { required: true },
        },
        messages: {
            vacancy_id:  { required: "Identifier not found!" },
            expired_date: { required: "Expired Date must be filled" },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            let formData = $(form).serialize();

            $('#btnExtendExpiration').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            $.ajax({
                type: "POST",
                url: url_media_lokal + '/job/extend-expiration',
                data: formData,
                beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                success: function(response) {
                    closeModal();
                    refreshData();

                    if (response.code == '200') 
                        getToast('job-green', 'Vacancy Expiration Date has been Updated!', 'Vacancy Expiration Date has been Updated', 'info');
                    else 
                        errorSwal(response)
                },
                error: function() {
                    errorSwal();
                },
            }).always(function() {
                $('#btnExtendExpiration').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            });
        }
    })

    $("#modalExtendExpiration").on('hidden.bs.modal', function() {
        $('#formExtendExpiration').trigger('reset');
        $('#formExtendExpiration [name="tmp_date"]').datepicker("setDate", new Date());
    })

    $('#formExtendExpiration [name="tmp_date"]').datepicker({
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        },
        format: "dd MM yyyy",
        autoclose: true,
        startDate: new Date()
    }).datepicker("setDate", new Date()).on("changeDate", function(e) {
        var dateVal = new Date(e.date);
        dateVal = moment(dateVal).format('YYYY-MM-DD');

        $('#formExtendExpiration [name="date"]').val(dateVal);
    });
}