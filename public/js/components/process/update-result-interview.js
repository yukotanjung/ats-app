"use strict";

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
    // let tmpSnOptions = snOptions;
    // tmpSnOptions['height'] = 150;
    // $('#formResult .summernote').summernote(tmpSnOptions);
    $('#formResult .select2').select2({ width: '100%' });

    formResult();
})

// Update Result Form preparation
function formResult() {
    let formResult = $("#formResult");
    formResult.validate({
        ignore: [],
        rules: {
            result: { required: true },
        },
        messages: {
            result: { required: "Hasil MCU is required" },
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

            $('#btn-update-result').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            $.ajax({
                method: "post",
                url: url_media_lokal + "/process/interview/result/update",
                data: formData,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    closeModal();
                    refreshData();

                    if (response.meta.code == '200')
                        getToast("interview", "Stage Result has been Updated", "Stage result has been updated", "warning");
                    else
                        errorSwal(response);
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
        // $("#formResult .summernote").summernote('reset');

        // removeAllFiles();
        showLoadingResult();
    });
}

// Show update result modal
function updateResult(iid, full_name, email) {
    $('#modalResult').modal('toggle');
    $('#formResult [name=iid]').val(iid);
    $('#formResult [name=full_name]').val(full_name);
    $('#formResult [name=email]').val(email);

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
