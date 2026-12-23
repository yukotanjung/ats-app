"use strict";

var tmp_candidate_name = '';
$(document).ready(function() {
    modalHireCandidate();
    formatCurrency();
    $('#formHire .summernote').summernote(snOptions);
});

// Modal hire Candidate Preparation
function modalHireCandidate() {
    $("#formHire").validate({
        ignore: [],
        rules: {
            iid:       { required: true },
            vid:       { required: true },
            cid:       { required: true },
            // pic_name:  { required: true },
            pic_email: {
            //     required: true,
                email: true
            },
            // salary:    {
            //     required: true,
            //     number: true,
            // },
            join_date: { required: true },
            subject:   { required: true },
            content:   { required: true },
        },
        messages: {
            iid:       { required: "Identifier not found" },
            vid:       { required: "Identifier not found" },
            cid:       { required: "Identifier not found" },
            // pic_name:  { required: "PIC Name is required" },
            pic_email: {
            //     required: "PIC Email is required",
                email: "Please input a valid email address"
            },
            // salary:    {
            //     required: "Salary is required",
            //     number: "Please input a valid number"
            // },
            join_date: { required: "Join Date is required" },
            subject:   { required: "Subject is required" },
            content:   { required: "Content is required" },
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

            $('#btn-hire').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            $.ajax({
                method: "post",
                url: url_media_lokal + "/process/hire",
                data: formData,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    closeModal();
                    refreshData();

                    if (response.code == '200')
                        getToast("job-green", "Candidate has been Hired", "Candidate Status has been Updated", "info");
                    else
                        errorSwal(response);
                },
                error: function() {
                    errorSwal();
                }
            }).always(function() {
                $('#btn-hire').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            });
        }
    });

    $('#formHire [name=join_date]').datepicker({
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        },
        startDate: new Date(),
        format: "yyyy-mm-dd",
        autoclose: true,
    });

    // Validation trigger
    $("#formHire .form-control").on('change keyup', function(e) {
        $(this).valid();
    })

    // Reset Hire Form
    $("#modalResult").on("hidden.bs.modal", function() {
        $("#formHire").trigger('reset');
        showLoadingHire();
    });
}

// Hire candidate
function hireCandidate(vid, cid, iid, cname, cemail) {
    $('#modalHire').modal('toggle');
    $('#formHire [name=vid]').val(vid);
    $('#formHire [name=cid]').val(cid);
    $('#formHire [name=iid]').val(iid);
    $('#formHire [name=cemail]').val(decodeURI(cemail));
    tmp_candidate_name = decodeURI(cname);

    $.ajax({
        method: "post",
        url: url_api + '/master/email-by-type',
        data: { type: 3 },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            if (response.meta.code == 200){
                let data = response.data[0];

                $('#formHire').trigger('reset');
                $('#formHire [name=content]').summernote('reset');

                let content = data.message;
                content = content.replace('[candidate]', '<b>'+tmp_candidate_name+'</b>');
                content = content.replace('[form-edit]', '<a href="'+url_cs+'/candidate/profile" target="_blank">'+url_cs+'/candidate/profile</a>');

                let el_subject = $('#formHire [name=subject]');
                let el_content = $('#formHire [name=content]');

                el_subject.val(data.subject);
                el_content.summernote('code', content);

                el_subject.change();
                el_content.change();

                hideLoadingHire();
            } else {
                errorSwal(response.meta);
            }
        },
        error: function() {
            errorSwal();
        }
    })
}

function hideLoadingHire() {
    $('#loading-hire').hide();
    $('#formHire').show();
}

function showLoadingHire() {
    $('#formHire').hide();
    $('#loading-hire').show();
}
