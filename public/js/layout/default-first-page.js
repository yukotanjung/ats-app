"use strict";

$(document).ready(function() {
    // load first content
    var first_href = window.location.href;
    first_href = (first_href.slice(-1) == '/') ? first_href.slice(0, -1) : first_href;
    switchPage('First Page', first_href, { active: '1' });

    // back or forward browser
    $(window).on('popstate', function(e) {
        if (url_media_lokal == window.location.origin) {
            e.preventDefault();
            switchPage('Popstate', window.location.href, { active: '1' });
        }
    });

    if (menu_aside.filter(element => element.includes("/job/management")).length > 0) {
        $('#btn_shortcut').html(`<a href="/job/posting" class="btn btn-primary btn-base-default btn-base-pill d-inline-flex py-0 mt-0 mb-9 w-100 mr-auto">
            <span class="text-nowrap font-size-content-label-medium font-weight-bold col-9">Post a Job</span>
            <i class="far fa-edit text-white font-size-content-label-medium col-3"></i>
        </a>`);
    } else if (menu_aside.filter(element => element.includes("/job/requisition")).length > 0) {
        $('#btn_shortcut').html(`<a href="/job/requisition/form" class="btn btn-primary btn-base-default btn-base-pill d-inline-flex py-0 mt-0 mb-9 w-100 mr-auto">
            <span class="text-nowrap font-size-content-label-medium font-weight-bold col-9">Create FPK</span>
            <i class="far fa-edit text-white font-size-content-label-medium col-3"></i>
        </a>`);
    }
    $('#btn_shortcut').show();
});
