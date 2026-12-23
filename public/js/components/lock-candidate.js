"use strict";

$(document).ready(function() {
    //
})

// Lock Candidate
function lockCandidate(vid, cid) {
    closeDropdown();
    $("#modalLockForm").modal('show');
    validateLockForm(vid, cid);
}

// Validate Lock Form
function validateLockForm(vid, cid) {
    $("#lockForm").validate({
        rules: {
            lock_desc: { required: true },
        },
        messages: {
            lock_desc: { required: "Reason must be filled" },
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
                name: 'vid',
                value: vid,
            })
            formData.push({
                name: 'cid',
                value: cid,
            })

            $(form).find('[type=submit]').addClass('spinner spinner-white spinner-right').attr("disabled", true);
            $.ajax({
                type: "POST",
                url: url_media_lokal + '/candidate/lock-candidate',
                data: formData,
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                },
                success: function(meta) {
                    if (meta.code == 200) {
                        getToast('lock', 'Candidate has been Locked!', 'Candidate Information has been sent to Candidate Locked Page', 'warning');
                        refreshData();
                        $(form).trigger('reset');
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