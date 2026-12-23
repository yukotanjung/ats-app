"use strict";

$(document).on('ready', function() {
    // 
})

// Blacklist Candidate
function blacklistCandidate(vid, cid) {
    closeDropdown();
    $("#modalBlacklistForm").modal('show');
    validateBlacklistForm(vid, cid);
}

// Validate Blacklist Form
function validateBlacklistForm(vid, cid) {
    $("#blacklistForm").validate({
        rules: {
            blacklist_desc: { required: true },
        },
        messages: {
            blacklist_desc: { required: "Reason must be filled" },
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
                url: url_media_lokal + '/candidate/blacklist-candidate',
                data: formData,
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                },
                success: function(meta) {
                    if (meta.code == 200) {
                        getToast('block', 'Candidate has been Blacklisted!', 'Candidate Information has been sent to Candidate Blacklist Page', 'error');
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