"use strict";

$(document).ready(function() {
    attachment();
})

function viewAttachment(url, title, file = '') {
    // file = JSON.parse(file);
    file = decodeURI(file);
    let re = /(?:\.([^.]+))?$/;

    $('#titleAttachment').text(title);
    $('#modalAttachment').modal('toggle');

    if (isJsonString(file)) {
        file = file.replaceAll(`&quot;`, `"`);
        file = JSON.parse(file);
        // console.log('if');
    } else {
        file = file.split(',');
    }

    let thumbnails = []
    let attachment = [];
    file.forEach((data, index) => {
        let el = '';
        let file_type = re.exec(data)[1];
        file = url + '/' + data;

        if (file_type == 'pdf') 
            attachment.push(`<div class="w-100 h-100 attachment-file file-`+ index +`" style="`+ (index == 0 ? '' : 'display: none;') +`">
                    <div class="d-flex w-100 h-100 align-items-center">
                        <iframe src="` + file + `" class="h-100 w-100 border-radius-8"></iframe>
                    </div>
                </div>`);
        else 
            attachment.push(`<div class="w-100 h-100 attachment-file file-`+ index +`" style="`+ (index == 0 ? '' : 'display: none;') +`">
                    <div class="d-flex w-100 h-100 align-items-center">
                        <img src="` + file +`" onerror="this.src='` + url_media_lokal + `/media/error/bg2.jpg'" class="w-100 h-100" style="object-fit: contain; background: none;">
                    </div>
                </div>`);  

        thumbnails.push(`<td class="py-4 pr-2 text-nowrap">
                <btn class="attachment-thumbnails-item px-4 py-2 btn btn-outline-primary border-radius-8 font-size-heading-3 `+ (index == 0 ? 'active' : '') +`" data-file="file-`+ index +`">
                    <i class="fas fa-paperclip icon-md"></i> File `+ (index+1) +`
                </btn>
            </td>`);

    });

    $('#attachment .attachment-preview').html(attachment.join(''));
    $('#attachment .attachment-thumbnails').html(thumbnails.join(''));
    $('#attachment .attachment-thumbnails-item').on('click', function() {
        let file = $(this).data('file');

        $('#attachment .attachment-thumbnails-item.active').removeClass('active');
        $(this).addClass('active');

        $('#attachment .attachment-file').hide();
        $('#attachment .attachment-file.' + file).show();
    })

    hideLoadingAttachment();
}

function attachment() {
    $('#modalAttachment').on('hidden.bs.modal', function() {
        showLoadingAttachment();
    });
}

function hideLoadingAttachment() {
    $('#loading-attachment').hide();
    $('#attachment').show();
}

function showLoadingAttachment() {
    $('#attachment').hide();
    $('#loading-attachment').show();
}