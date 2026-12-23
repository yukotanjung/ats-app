"use strict";

$(document).ready(function() {    
    $(document).on("click", "a", function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();

        var href     = $(this).attr('href');
        var origin   = $(this)[0].origin;
        var pathname = $(this)[0].pathname;
        // var id       = $(this).attr('id');

        if (pathname == '/logout') window.location.href = href;
        else if (href != '#' && href != undefined && origin != url_media_lokal) window.open(href);
        else if (href != '#' && href != undefined) {
            if ($(this).parent().hasClass('menu-item') || $(this).parent().hasClass('topbar-item')) 
                switchPage('Add New Menu', href, { 'active': '1' });
            else 
                switchPage('Add New Submenu', href, { 'active': '1' });
        }
    });

    $(document).on('show.bs.dropdown', function() {
        $('.dataTables_scrollBody').css( "overflow", "inherit" );
    });

    $(document).on('hide.bs.dropdown', function() {
        $('.dataTables_scrollBody').css( "overflow", "auto" );
    });

    $(document).on('shown.bs.modal', function() {
        scrollOff();
    });

    $(document).on('hidden.bs.modal', function() {
        scrollOn()
    });
});