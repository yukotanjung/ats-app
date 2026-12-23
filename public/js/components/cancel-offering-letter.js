"use strict";

$(document).ready(function() {
    //
})

// Cancel Offering Letter Candidate
function cancelOfferingLetter(coid) {
    closeDropdown();
    closeModal();

    $("#modalCancelOL").modal('show');

    validateCancelOLForm(coid);
}

// Validate Cancel Offering Letter Form 
function validateCancelOLForm(coid) {
    // var encode_vid = encodeURI(vid);
    $("#cancelOLForm").validate({
        rules: {
            note_cancel: { required: true },
        },
        messages: {
            note_cancel: { required: "Note is required" },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            let formData = $(form).serializeArray();
            formData.push({
                name: 'candidate_offering_id',
                value: coid,
            })

            $(form).find('[type=submit]').addClass('spinner spinner-white spinner-right').attr("disabled", true);
            $.ajax({
                type: "POST",
                url: url_media_lokal + '/process/offering-letter/cancel',
                data: formData,
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                },
                success: function(meta) {
                    if (meta.code == 200) {
                        getToast('block', 'Offering Letter has been Cancelled!', 'Offering Letter Status has been Updated', 'error');
                        refreshData();
                        $("#cancelOLForm").trigger('reset');
                    } else {
                        errorSwal(meta);
                    }
                },
                error: function(xhr) {
                    errorSwal(xhr.responseJSON.meta);
                }
            }).always(function() {
                closeModal();
                $(form).find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr("disabled", false);
            });
        }
    })
}

// Undo Cancel Offering Letter Candidate
function undoCancelOffering(coid) {
    closeDropdown();

    $.ajax({
        method: "post",
        url: url_media_lokal + "/process/offering-letter/cancel/undo",
        data: { candidate_offering_id: coid },
        success: function(response) {
            refreshData();
            
            if (response.code == "200") 
                getToast('power-green', 'Offering Letter has been Undo to Cancel!', 'Candidate Status has been Updated', 'success');
            else
                errorSwal(response);
        },
    });

}
