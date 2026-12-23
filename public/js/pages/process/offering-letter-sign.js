'use strict';

var KTDropzone = function() {
    var sign = function() {
        $('#document').dropzone({
            ignore: [],
            url: url_media_lokal + "/offering/letter/document/upload", // Set the url for your upload script location
            paramName: "file", // The name that will be used to transfer the file
            maxFiles: 1,
            maxFilesize: 2, // MB
            addRemoveLinks: true,
            uploadMultiple: false,
            acceptedFiles: "image/jpg,image/jpeg,image/png,application/pdf",
            accept: function(file, done) {
                done();
            },
            sending: function(file, xhr, formData) {
                formData.append("_token", $('meta[name="csrf-token"]').attr('content'));
            },
            success: function(file, response) {
                $(`#form-submit-offering [name="document"]`).val(response);
                $('#document').addClass(' dz-max-files-reached-disable');
                $('#document .dz-remove').css('pointer-events', 'all');
            },
            canceled: function() {
                //
            },
            removedfile: function(file) {
                removeFile($(`#form-submit-offering [name="document"]`), '#document-npwp');
                $('#document').removeClass(' dz-max-files-reached-disable');
                var _ref;
                return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
            }
        });
    }

    return {
        init: function() {
            sign();
        }
    };
}();

var getOfferingDetail = function(candidate_offering_id) {
    $.ajax({
        method: "post",
        url: url_api_mika + '/offering/detail',
        data: { candidate_offering_id: candidate_offering_id },
        success: function(response) {
            $("#full_name").val(response.data.full_name);
            $("#vacancy_name").val(response.data.vacancy_name);
            $("#employer_name").val(response.data.employer_name);
            $("#vacancy_id").val(response.data.vacancy_id);
            $("#candidate_id").val(response.data.candidate_id);
            $("#email").val(response.data.email);
            $("#job_type_id").val(response.data.job_type_id);

            if((response.data.status == 1 && Date.parse(response.data.due_date) < new Date()) || response.data.status == 3) {
                $("#review-document").remove();
                $("#upload-document").remove();
                $("#response").attr("hidden", false);
                $("#response h3").text('Link is already expired!');
            } else if(response.data.status == 2 || response.data.status == 4 || response.data.status == 5) {
                $("#upload-document").remove();
                $("#response").attr("hidden", false);
                $("#response h3").text('Offering Letter has been responded.');
            }
        }
    });
}

function removeFile() {
    var el = $('#form-submit-offering [name="document"]');
    var name = el.val();

    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: 'POST',
        url: url_media_lokal + '/offering/letter/document/remove',
        data: { filename: name },
        success: function(data) {
            el.val('');
        }
    });

    KTDropzone.forElement("#document").removeAllFiles(true);
}

function generatePDF(cid, coid) {
    $.ajax({
        method: "get",
        url: url_media_lokal + "/offering/letter/generate-pdf",
        dataType: "json",
        data: { candidate_id: cid, candidate_offering_id: coid },
        success: function(response) {
            $('#offering-letter-pdf').prop('src', response.url);
            if (response.status == 'success') {
                setTimeout(() => {
                    deletePDF(response.filename);
                }, 2000)
            }
        },
        error: function(error) {
            $('#offering-letter-pdf').hide();
        }
    });

    var deletePDF = function(filename) {
        $.ajax({
            method: "get",
            url: "/offering/letter/delete-pdf",
            dataType: "json",
            data: { filename: filename },
            success: function(response) {

            },
        });
    }
}

function actionOffering(employer_id, candidate_offering_id) {
    $("#form-return-offering").validate({
        ignore: [],
        rules: {
            description: { required: true },
        },
        messages: {
            description: { required: "Notes is required" },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(msg) {
            $('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();
            var formData = $(form).serializeArray();
            formData.push({ name: 'employer_id', value: employer_id }, { name: 'candidate_offering_id', value: candidate_offering_id })

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                ignore: [],
                method: "post",
                url: url_media_lokal + "/offering/letter/return",
                dataType: "json",
                data: formData,
                beforeSend: function() {
                    $('#btn-submit-return').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                },
                success: function(response) {
                    getOfferingDetail(candidate_offering_id)
                    closeModal();
                    $('#btn-submit-return').removeClass('spinner spinner-white spinner-right').attr('disabled', false);

                    if (response.meta.code == 200) getToast("upload", "Return has been Sent!", "Offering letter has been updated!", "success");
                    else getToast("upload", "Return has been Sent!", "Offering letter has been updated!", "error");
                },
            });
        },
    })

    $("#form-submit-offering").validate({
        ignore: [],
        rules: {
            document: { required: true },
        },
        messages: {
            document: { required: "Please upload your document first" },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(msg) {
            $('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();
            var formData = $(form).serializeArray();
            formData.push({ name: 'employer_id', value: employer_id }, { name: 'candidate_offering_id', value: candidate_offering_id });

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                ignore: [],
                method: "post",
                url: url_media_lokal + "/offering/letter/sign",
                dataType: "json",
                data: formData,
                beforeSend: function() {
                    $('#btn-submit-offering').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                },
                success: function(response) {
                    getOfferingDetail(candidate_offering_id)
                    $('#btn-submit-offering').removeClass('spinner spinner-white spinner-right').attr('disabled', false);

                    if (response.code == 200) getToast("upload", "Offering letter has been Sent!", "Offering letter has been updated!", "success");
                    else getToast("upload", "Offering letter has been Sent!", "Offering letter has been updated!", "error");
                },
                error: function(error) {
                    errorSwal(error)
                }
            });
        },
    });
}

$(document).ready(function() {
    if (!checkParams(['vid', 'cid', 'coid'])) window.location.href = "/";
    else {
        var vid = GetURLParameter('vid'),
            cid = GetURLParameter('cid'),
            coid = GetURLParameter('coid'),
            ed = GetURLParameter('ed');

        KTDropzone.init();
        generatePDF(cid, coid);
        getOfferingDetail(coid);

        actionOffering(ed, coid);
    }
});