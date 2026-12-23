"use strict";

var formDataScoring = null;
// var DZAttachmentResult = function() {
//     $('#r_attachment').dropzone({
//         url: url_media_lokal + "/upload-file/attachment",
//         paramName: "file", // The name that will be used to transfer the file
//         maxFilesize: 2, // MB
//         addRemoveLinks: true,
//         uploadMultiple: true,
//         acceptedFiles: "image/jpg,image/jpeg,image/png,application/pdf",
//         accept: function(file, done) {
//             done();
//         },
//         sending: function(file, xhr, formData) {
//             formData.append("_token", $('meta[name="csrf-token"]').attr('content'));
//         },
//         success: function(file, response) {
//             $('#formResult').append(`<input type="hidden" class="attachments" data-filename="`+ response[0] +`" name="filename[]" value=`+ response[0] +` required>`);
//         },
//         removedfile: function(file) {
//             file.previewElement.remove();
//             removeFile(file);
//         }
//     });
// }

$(document).ready(function() {
    // DZAttachmentResult();

    $('#formResult .summernote').summernote(snOptions);

    formResult();
})

// Update Result Form preparation
function formResult() {
    let formResult = $("#formResult");
    formResult.validate({
        ignore: [],
        rules: {
            pass_status: { required: true },
            result:      { required: true },
        },
        messages: {
            pass_status: { required: "Result Status is required" },
            result:      { required: "Notes is required" },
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
            formData = formData.concat(formDataScoring);

            $('#btn-update-result').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            $.ajax({
                method: "post",
                url: url_media_lokal + "/process/interview/scoring",
                data: formData,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    closeModal();

                    if (response.code == '200') {
                        getToast("interview", "Stage Result has been Updated", "Stage result has been updated", "warning");
                        switchPage('Add New Submenu', url_media_lokal + '/process/interview');
                    } else {
                        errorSwal(response);
                    }
                },
                error: function() {
                    errorSwal();
                }
            }).always(function() {
                $('#btn-update-result').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            });
        }
    });

    // Validation trigger
    $("#formResult .form-control").on('change keyup', function(e) {
        $(this).valid();
    })

    // Reset Schedule Form
    $("#modalResult").on("hidden.bs.modal", function() {
        $("#formResult").trigger('reset');
        $("#formResult [name=result]").summernote('reset');
        
        // removeAllFiles();
        showLoadingResult();
    });
}

// Show update result modal
function updateResult(iid, formData) {
    formDataScoring = formData;

    $('#modalResult').modal('toggle');
    $('#formResult [name=iid]').val(iid);

    hideLoadingResult();
}

// Remove a file
// function removeFile(file) {
//     let name = JSON.parse(file.xhr.responseText)[0];

//     $.ajax({
//         type: 'POST',
//         url: url_media_lokal + '/upload-file/attachment/remove',
//         data: { filename: name },
//         headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
//         success: function(data) {
//             $(`#formResult .attachments[data-filename="`+ name +`"]`).remove();
//         }
//     });
// }

// Remove all files
// function removeAllFiles() {
//     let files = $('#formResult .attachments');
    
//     files.each(function(i, element) {
//         let name = $(element).val();
    
//         $.ajax({
//             type: 'POST',
//             url: url_media_lokal + '/upload-file/attachment/remove',
//             data: { filename: name },
//             headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
//             success: function(data) {
//                 $(element).remove();

//                 Dropzone.forElement("#r_attachment").removeAllFiles(true);
//             }
//         });
//     });

// }

function hideLoadingResult() {
    $('#loading-result').hide();
    $('#formResult').show();
}

function showLoadingResult() {
    $('#formResult').hide();
    $('#loading-result').show();
}