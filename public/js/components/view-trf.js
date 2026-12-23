"use strict";

$(document).ready(function() {
    trf();
})


function viewTRF(vid) {
    let filenameTRF = '';

    $('#titleTRF').text('TRF');
    $('#modalTRF').modal('toggle');

    $.ajax({
        method: "post",
        url: url_media_lokal + "/job/requisition/trf/view",
        data: { vacancy_id: vid },
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: function(response) {
            if (response.status == 'success') {
                let url = url_media_lokal + response.url;
                $('#trf .trf-preview').html(`<iframe src="` + url + `" class="h-100 w-100 border-radius-8"></iframe>`);

                filenameTRF = response.filename;
                removeTRF(response.filename);
            } else {
                errorSwal();
            }
        },
        error: function() {
            errorSwal();
        }
    }).always(function() {
        hideLoadingTRF();
    });

    function removeTRF(filename) {
        if (filename && filename == filenameTRF) {
            setTimeout(() => {
                $.ajax({
                    method: "post",
                    url: url_media_lokal + "/job/requisition/trf/delete",
                    data: { filename: filename },
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                });
            }, 2000);
        }
    }
}

function trf() {
    $('#modalTRF').on('hidden.bs.modal', function() {
        showLoadingTRF();
        $(this).find('iframe').remove();
    });
}

function hideLoadingTRF() {
    $('#loading-trf').hide();
    $('#trf').show();
}

function showLoadingTRF() {
    $('#trf').hide();
    $('#loading-trf').show();
}