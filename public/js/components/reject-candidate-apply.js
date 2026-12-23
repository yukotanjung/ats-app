"use strict";

$(document).ready(function() {
    $("#reason_desc").html("<option disabled selected></option>").attr("disabled", false);

    // Get Master Reason
    $.ajax({
        url: url_api + "/master/all-reason-reject",
        type: "GET",
        beforeSend: function(xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token);
        },
        success: function(data) {
            let opts = []
            $.each(data.data, function(key, value) {
                opts.push(`<option value="` + value.reason_eng + `">` + value.reason_eng + `</option>`)
            });

            $("#reason_desc").append(opts.join(''));
        }
    });
})

// Reject Candidate
function rejectCandidateApply(vid, cid, name, email) {
    closeDropdown();
    closeModal();

    $("#modalRejectForm").modal('show');

    $('#full_name').val(name);
    $('#email').val(email);

    validateRejectForm(vid, cid);
}

// Validate Reject Form
function validateRejectForm(vid, cid) {
    // var encode_vid = encodeURI(vid);
    $("#rejectForm").validate({
        rules: {
            reason_desc: { required: true },
        },
        messages: {
            reason_desc: { required: "Reason must be filled" },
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
                url: url_media_lokal + '/candidate/reject-candidate-apply',
                data: formData,
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                },
                success: function(meta) {
                    if (meta.code == 200) {
                        getToast('block', 'Candidate has been Rejected!', 'Candidate Status has been Updated', 'error');
                        refreshData();
                        $("#rejectForm").trigger('reset');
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
