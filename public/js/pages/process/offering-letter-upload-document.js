'use strict';

var active_tab = {
    0: { name: 'ktp-tab', status: 'true' },
    1: { name: 'npwp-tab', status: 'false' },
    2: { name: 'kk-tab', status: 'false' },
    3: { name: 'paklaring-tab', status: 'false' },
    4: { name: 'payment-slip-tab', status: 'false' },
};

var KTDropzone = function () {
    var addKtp = function () {
        $('#document-ktp').dropzone({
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
            success: function (file, response) {
                $(`#form-ktp [name="document[ktp]"]`).val(response);
                $('#document-ktp').addClass(' dz-max-files-reached-disable');
                $('#document-ktp .dz-remove').css('pointer-events', 'all');
            },
            removedfile: function (file) {
                removeFile($(`#form-ktp [name="document[ktp]"]`), '#document-ktp');
                $('#document-ktp').removeClass(' dz-max-files-reached-disable');
                var _ref;
                return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
            }
        });
    }
    var addNpwp = function () {
        $('#document-npwp').dropzone({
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
            success: function (file, response) {
                $(`#form-npwp [name="document[npwp]"]`).val(response);
                $('#document-npwp').addClass(' dz-max-files-reached-disable');
                $('#document-npwp .dz-remove').css('pointer-events', 'all');
            },
            removedfile: function (file) {
                removeFile($(`#form-npwp [name="document[npwp]"]`), '#document-npwp');
                $('#document-npwp').removeClass(' dz-max-files-reached-disable');
                var _ref;
                return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
            }
        });
    }
    var addKk = function () {
        $('#document-kk').dropzone({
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
            success: function (file, response) {
                $(`#form-kk [name="document[kk]"]`).val(response);
                $('#document-kk').addClass(' dz-max-files-reached-disable');
                $('#document-kk .dz-remove').css('pointer-events', 'all');
            },
            removedfile: function (file) {
                removeFile($(`#form-kk [name="document[kk]"]`), '#document-kk');
                $('#document-kk').removeClass(' dz-max-files-reached-disable');
                var _ref;
                return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
            }
        });
    }
    var addPaklaring = function () {
        $('#document-paklaring').dropzone({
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
            success: function (file, response) {
                $(`#form-paklaring [name="document[paklaring]"]`).val(response);
                $('#document-paklaring').addClass(' dz-max-files-reached-disable');
                $('#document-paklaring .dz-remove').css('pointer-events', 'all');
            },
            removedfile: function (file) {
                removeFile($(`#form-paklaring [name="document[paklaring]"]`), '#document-paklaring');
                $('#document-paklaring').removeClass(' dz-max-files-reached-disable');
                var _ref;
                return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
            }
        });
    }
    var addPaymentSlip = function () {
        $('#document-payment-slip').dropzone({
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
            success: function (file, response) {
                $(`#form-payment-slip [name="document[slipgaji]"]`).val(response);
                $('#document-payment-sli').addClass(' dz-max-files-reached-disable');
                $('#document-payment-sli .dz-remove').css('pointer-events', 'all');
            },
            removedfile: function (file) {
                removeFile($(`#form-payment-slip [name="document[slipgaji]"]`), '#document-payment-slip');
                $('#document-payment-sli').removeClass(' dz-max-files-reached-disable');
                var _ref;
                return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
            }
        });
    }
    var addAdditional = function () {
        $('#document-additional').dropzone({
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
            success: function (file, response) {
                $(`#form-additional [name="document[additional]"]`).val(response);
                $('#document-additional').addClass(' dz-max-files-reached-disable');
                $('#document-additional .dz-remove').css('pointer-events', 'all');
            },
            removedfile: function (file) {
                removeFile($(`#form-additional [name="document[additional]"]`), '#document-additional');
                $('#document-additional').removeClass(' dz-max-files-reached-disable');
                var _ref;
                return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
            }
        });
    }

    return {
        init: function() {
            addKtp();
            addNpwp();
            addKk();
            addPaklaring();
            addPaymentSlip();
            addAdditional();
        }
    };
}();

$(document).ready(function() {
    if (!checkParams(['eid', 'cid', 'coid'])) window.location.href = "/";
    else {
        var eid = GetURLParameter('eid'),
            cid = GetURLParameter('cid'),
            coid = GetURLParameter('coid');
        
        KTDropzone.init();
    
        $('#employer_id').val(eid);
        $('#candidate_id').val(cid);
        $('#candidate_offering_id').val(coid);
    
        // change tab on click tab header, if form is valid
        $('#tabCI .nav-link').on('click', function() {
            if (!$(this).hasClass('active')) {
                var el = $(this);
                var id = el.attr('id');
                $.each(active_tab, function(index, value) {
                    if (value.name == id && value.status == 'true') {
                        $('#tabCI .nav-link.active').removeClass(' active');
                        $('#tabCIContent .tab-pane.active.show').removeClass(' active show');
    
                        el.addClass(' active');
                        $('#' + id.replace('-tab','')).addClass(' active show');
    
                        return false;
                    }
                });
            }
        });
    
        $("#form-ktp").validate({
            ignore: [],
            rules: {
                'document[ktp]': { required: true },
            },
            messages: {
                'document[ktp]': { required: "KTP is required" },
            },
            errorPlacement: function (error, element) {
                $(element).closest('.form-group').find('.form-text').html(error.html());
            },
            success: function (element) {
                $(element).closest('.form-group').find('.form-text').html('');
            },
            submitHandler: function (form, event) {
                event.preventDefault();
    
                $('#ktp-tab').removeClass(' active');
                $('#ktp').removeClass(' active show');
                $('#npwp-tab').addClass(' active');
                $('#npwp').addClass(' active show');
                $("html, #npwp-tab").animate({ignore: [],scrollTop: 0});
    
                active_tab[1]['status'] = 'true';
            },
        });
        $("#form-npwp").validate({
            ignore: [],
            rules: {
                'document[npwp]': { required: true },
            },
            messages: {
                'document[npwp]': { required: "NPWP is required" },
            },
            errorPlacement: function (error, element) {
                $(element).closest('.form-group').find('.form-text').html(error.html());
            },
            success: function (element) {
                $(element).closest('.form-group').find('.form-text').html('');
            },
            submitHandler: function (form, event) {
                event.preventDefault();
    
                $('#npwp-tab').removeClass(' active');
                $('#npwp').removeClass(' active show');
                $('#kk-tab').addClass(' active');
                $('#kk').addClass(' active show');
                $("html, #kk-tab").animate({ignore: [],scrollTop: 0});
    
                active_tab[2]['status'] = 'true';
            },
        });
        $("#form-kk").validate({
            ignore: [],
            rules: {
                'document[kk]': { required: true },
            },
            messages: {
                'document[kk]': { required: "KK is required" },
            },
            errorPlacement: function (error, element) {
                $(element).closest('.form-group').find('.form-text').html(error.html());
            },
            success: function (element) {
                $(element).closest('.form-group').find('.form-text').html('');
            },
            submitHandler: function (form, event) {
                event.preventDefault();
    
                $('#kk-tab').removeClass(' active');
                $('#kk').removeClass(' active show');
                $('#paklaring-tab').addClass(' active');
                $('#paklaring').addClass(' active show');
                $("html, #paklaring-tab").animate({ignore: [],scrollTop: 0});
    
                active_tab[3]['status'] = 'true';
            },
        });
        $("#form-paklaring").validate({
            ignore: [],
            rules: {
                'document[paklaring]': { required: true },
            },
            messages: {
                'document[paklaring]': { required: "Paklaring is required" },
            },
            errorPlacement: function (error, element) {
                $(element).closest('.form-group').find('.form-text').html(error.html());
            },
            success: function (element) {
                $(element).closest('.form-group').find('.form-text').html('');
            },
            submitHandler: function (form, event) {
                event.preventDefault();
    
                $('#paklaring-tab').removeClass(' active');
                $('#paklaring').removeClass(' active show');
                $('#payment-slip-tab').addClass(' active');
                $('#payment-slip').addClass(' active show');
                $("html, #payment-slip-tab").animate({ignore: [],scrollTop: 0});
    
                active_tab[4]['status'] = 'true';
            },
        });
        $("#form-payment-slip").validate({
            ignore: [],
            rules: {
                'document[payment_slip]': { required: true },
            },
            messages: {
                'document[payment_slip]': { required: "Payment Slip is required" },
            },
            errorPlacement: function (error, element) {
                $(element).closest('.form-group').find('.form-text').html(error.html());
            },
            success: function (element) {
                $(element).closest('.form-group').find('.form-text').html('');
            },
            submitHandler: function (form, event) {
                event.preventDefault();
    
                var formData = $('#form-ktp, #form-npwp, #form-kk, #form-paklaring, #form-payment-slip, #form-additional').serialize();
                modalConfirm(formData);
            },
        });
    }
})

function removeFile(el, idform) {
    var name = el.val();
    $.ajax({
        ignore: [],
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: 'POST',
        url: url_media_lokal + '/offering/letter/document/remove',
        data: { filename: name },
        success: function (data){
            el.val('');
        }
    });

    Dropzone.forElement(idform).removeAllFiles(true);
}

function modalConfirm(formData) {
    $('#modalConfirm').modal('toggle');
    $('#btn-confirm').on('click', function() {
        submit(formData);
    })
}

function submit(formData) {
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        ignore: [],
        method: "post",
        url: url_media_lokal + "/offering/letter/upload-document",
        dataType: "json",
        data: formData,
        beforeSend: function () {
            $('#btn-confirm').addClass('spinner spinner-white spinner-right').attr('disabled', true);
        },
        success: function (response) {
            closeModal();
            $('#btn-confirm').removeClass('spinner spinner-white spinner-right').attr('disabled', false);

            if (response.meta.code == 200) getToast("upload", "Document has been Sent!", "Document has been updated!", "success");
            else getToast("upload", "Document has been Sent!", "Document has been updated!", "error");
        },
    });
}