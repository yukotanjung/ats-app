'use strict'
var KTDropzone = function() {
    var addTestCase = function() {
        $('#test-case').dropzone({
            url: "/upload-file/test-case", // Set the url for your upload script location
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
                $('#formAddTestCase [name="filename"]').val(response);
                // $(this).addClass(' dz-max-files-reached-disable');
                $('#test-case').addClass(' dz-max-files-reached-disable');
                $('#test-case .dz-remove').css('pointer-events', 'all');
            },
            removedfile: function(file) {
                removeFile()
                $('#test-case').removeClass(' dz-max-files-reached-disable');

                var _ref;
                return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
            }
        });
    }

    return {
        init: function() {
            addTestCase();
        }
    };
}();

function removeFile() {
    var name = $('#formAddTestCase [name="filename"]').val();
    
    $.ajax({
        type: 'POST',
        url: '/upload-file/test-case/remove',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        data: { filename: name },
        success: function(data) {
            $('[name="filename"]').val('');
        }
    });

    Dropzone.forElement("#test-case").removeAllFiles(true);
}

$(document).ready(function() {
    if (Dropzone.instances.length > 0) Dropzone.instances.forEach(dz => dz.destroy())
    KTDropzone.init();

    $("#formAddTestCase").validate({
        rules: {
            filename: { required: true },
            vid: { required: true },
        },
        messages: {
            filename: { required: "This field is required" },
            vid: { required: "ID not found" },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();
            
            var formData = $('#formAddTestCase').serialize();

            $('#btn-add-test-case').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            $.ajax({
                method: "post",
                url: "/candidate/management/vacancy/add-test-case",
                dataType: "json",
                data: formData,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    closeModal();

                    if (response.code == "200") 
                        getToast("", "Test Case has been Uploaded!", "Test Case has been Updated", "info")
                    else 
                        errorSwal(response);
                },
                error: function() {
                    errorSwal()
                }
            }).always(function() {
                $('#btn-add-test-case').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            });


        },
    });

    $("#modalAddTestCase").on("hidden.bs.modal", function() {
        removeFile();
    });

    $("#modalAddTestCase").on("shown.bs.modal", function() {
        $('[name="vid"]').val(decryptParameterURL(GetURLParameter('id')));
    });
});