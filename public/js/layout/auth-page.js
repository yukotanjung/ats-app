"use strict";

$(document).ready(function() {
    getContent(window.location.pathname);
    anyContent();
});

function showLoading() {
    $("#content").hide();
    $("#onLoading").fadeIn(250);
}

function hideLoading() {
    $("#onLoading").hide();
    $('#content').fadeIn(250);
}

function removeLSActive() {
    $(".link-active").remove();
    $(".script-active").remove();
}

function addLSActive(css, jshead, jsbody) {
    $.each(css, function(index, value) { $('head').append('<link class="link-active" rel="stylesheet" href="' + value + '">') }); // append css - head
    $.each(jshead, function(index, value) { $('head').append('<script class="script-active" src="' + value + '" type="text/javascript"></script>') }); // append js - head
    $.each(jsbody, function(index, value) { $('body').append('<script class="script-active" src="' + value + '" type="text/javascript"></script>') }); // append js - body
}

function replaceContent(page_title, page_description, content, href = '') {
    if (href != '') history.pushState(null, '', href);

    $(document).prop('title', page_title);
    $('#meta-description').prop('title', page_description);
    $('#content').html(content);
}

function anyContent() {
    $(document).on("click", "a", function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();

        var href   = $(this).attr('href');
        var origin = $(this)[0].origin;
        
        if (href != '#' && href != undefined && origin != window.location.origin) window.open(href);
        else if (href != '#' && href != undefined) getContent(href);
    });
}

function getContent(url) {
    showLoading();
    removeLSActive();
    
    url = (url == '/new-password') ? window.location.href+'&active=1' : url;
    
    $.ajax({
        method: "get",
        url: url,
        data: { 'active': '1' },
        success: function(response) {
            replaceContent(response.page_title, response.page_description, response.content, url);                    
            addLSActive(response.css, response.js.head, response.js.body)
            hideLoading();
        },
        error: function (xhr) {
            console.log(xhr.responseJSON);

            Swal.fire({
                title: "Oops! Something wrong just happened!",
                text: xhr.responseText,
                icon: "error",
                confirmButtonText: "Dismiss"
            })
        }
    });
}

function GetURLParameter(sParam) {
    var sPageURL = window.location.search.substring(1);
    var sURLVariables = sPageURL.split('&');
    
    for (var i = 0; i < sURLVariables.length; i++) {
        var sParameterName = sURLVariables[i].split('=');
        if (sParameterName[0] == sParam) return sParameterName[1];
    }
}

// Validate mandatory params - params = ['param1', 'param2', ..]
function checkParams(params, res = true) {
    $(params).each(function(i, obj) {
        if (GetURLParameter(obj) == undefined || 
            GetURLParameter(obj) == 'undefined' || 
            GetURLParameter(obj) == null ||
            GetURLParameter(obj) == 'null' ||
            GetURLParameter(obj) == '') return res = false;
    });
    
    return res;
}