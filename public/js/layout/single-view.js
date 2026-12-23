"use strict";

const url_api = "https://api-module-dev.jobseeker.software/api/v1"
const url_photo = "https://assets.jobseeker.software/uploads/candidate/photo";
const url_resume = "https://assets.jobseeker.software/uploads/candidate/resume";
const url_document = "https://assets.jobseeker.software/uploads/candidate/document";
const url_logo_employer = "https://assets.jobseeker.software/uploads/employer/logo";
const url_photo_director = "https://assets.jobseeker.software/uploads/employer/director";
const url_photo_comment = "https://assets.jobseeker.software/uploads/employer/comment";
const url_certificate = "https://assets.jobseeker.software/uploads/candidate/certificate";
const url_media_lokal = window.location.origin;
const genRanHex = size => [...Array(size)].map(() => Math.floor(Math.random() * 16).toString(16)).join(''); // example: genRanHex(6), genRanHex(12)
const style = (function() {
    var style = document.createElement("style");
    style.appendChild(document.createTextNode(""));
    document.head.appendChild(style);

    return style;
})();
toastr.options = {
    "closeButton": true,
    "closeHtml": `
                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20.5 20.5L11.5 11.5M20.5 11.5L11.5 20.5" stroke="#5B6073" stroke-width="2" stroke-linecap="round"/>
                    <path d="M16 31C24.2843 31 31 24.2843 31 16C31 7.71573 24.2843 1 16 1C7.71573 1 1 7.71573 1 16C1 24.2843 7.71573 31 16 31Z" stroke="#5B6073" stroke-width="2"/>
                </svg>
            `,
    "debug": false,
    "newestOnTop": false,
    "progressBar": false,
    "positionClass": "toast-bottom-right",
    "preventDuplicates": false,
    "onclick": null,
    "showDuration": "3000",
    "hideDuration": "1000",
    "timeOut": "5000",
    "extendedTimeOut": "1000",
    "showEasing": "swing",
    "hideEasing": "linear",
    "showMethod": "fadeIn",
    "hideMethod": "fadeOut",
};

$(document).ready(function() {
    getContent();
});

// Toast - svg = svg name (/media/svg/notification/___.svg), title = notif title, content = notif content, type = success,info,warning,error
function getToast(svg, title, content, type) {
    toastr[type](content, title, { toastClass: 'toast ' + svg });
}

function showLoading() {
    $('#content').hide();
    $("#onLoading").show();
}

function hideLoading() {
    $("#onLoading").hide();
    $('#content').show('350');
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

function replaceContent(page_title, page_description, content) {
    $(document).prop('title', page_title);
    $('#meta-description').prop('title', page_description);
    $('#content').html(content);
}

function getContent() {
    showLoading();

    $.ajax({
        method: "get",
        url: window.location.pathname + window.location.search,
        data: { 'active': '1' },
        success: function(response) {
            replaceContent(response.page_title, response.page_description, response.content);
            addLSActive(response.css, response.js.head, response.js.body);
            hideLoading();
        },
        error: function(xhr) {
            console.log(xhr.responseJSON);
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

//Capital each letter of word
function titleCase(str) {
    var splitStr = str.toLowerCase().split(' ');
    for (var i = 0; i < splitStr.length; i++) {
        splitStr[i] = splitStr[i].charAt(0).toUpperCase() + splitStr[i].substring(1);
    }
    return splitStr.join(' ');
}

function spinnerSelect2(type, id) {
    if (type == 'add') {
        $("#" + id).prop('disabled', true);
        $('#select2-' + id + '-container').addClass('spinner spinner-primary spinner-right');
    } else if (type == 'remove') {
        $("#" + id).prop('disabled', false);
        $('#select2-' + id + '-container').removeClass('spinner spinner-primary spinner-right');
    } else if (type == 'remove, disable') {
        $("#" + id).prop('disabled', true);
        $('#select2-' + id + '-container').removeClass('spinner spinner-primary spinner-right');
    }
}

function spinnerInput(type, id) {
    var spinner = `<div class="spinner spinner-primary spinner-right">`;

    if (type == 'add') {
        $("#" + id).prop('disabled', true).wrap(spinner);
    } else if (type == 'remove') {
        $("#" + id).prop('disabled', false).unwrap()
    } else if (type == 'remove, disable') {
        $("#" + id).unwrap()
    } else if (type == 'add, all') {
        var els = $("#" + id + " input[type=text]");
        var elSelect2 = $("#" + id + " .select2");
        var elSelect2Show = $("#" + id + " .select2-selection__rendered");

        els.prop('disabled', true).wrap(spinner);
        elSelect2.prop('disabled', true);
        elSelect2Show.addClass('spinner spinner-primary spinner-right');
    } else if (type == 'remove, all') {
        var els = $("#" + id + " input[type=text]");
        var elSelect2 = $("#" + id + " .select2");
        var elSelect2Show = $("#" + id + " .select2-selection__rendered");

        els.prop('disabled', false).unwrap();
        elSelect2.prop('disabled', false);
        elSelect2Show.removeClass('spinner spinner-primary spinner-right');
    } else if (type == 'remove, disable, all') {
        var els = $("#" + id + " input[type=text]");
        var elSelect2Show = $("#" + id + " .select2-selection__rendered");

        els.unwrap()
        elSelect2Show.removeClass('spinner spinner-primary spinner-right');
    }
}

function formatCurrency() {
    $("input[data-type='currency']").on({
        change: function() { formatCurrency($(this)) },
        keyup: function() { formatCurrency($(this)) },
        blur: function() { formatCurrency($(this), "blur") }
    });


    function formatNumber(n) {
        // format number 1000000 to 1,234,567
        return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ",")
    }

    // $(".nominal_format").keyup(function(event) {
    //     if ((event.which >= 37 && event.which <= 40)) return;

    //     $(this).val(function(index, value) {
    //         return value
    //             .replace(/\D/g, "")
    //             .replace(/\B(?=(\d{3})+(?!\d))/g, ".")
    //             .replace(/^0+/, '');
    //     });
    // });

    function formatCurrency(input, blur) {
        // appends $ to value, validates decimal side
        // and puts cursor back in right position.

        // get input value
        var input_val = input.val();

        // don't validate empty input
        if (input_val === "") { return; }

        // original length
        var original_len = input_val.length;

        // initial caret position
        var caret_pos = input.prop("selectionStart");

        // check for decimal
        if (input_val.indexOf(".") >= 0) {

            // get position of first decimal
            // this prevents multiple decimals from
            // being filled
            var decimal_pos = input_val.indexOf(".");

            // split number by decimal point
            var left_side = input_val.substring(0, decimal_pos);
            var right_side = input_val.substring(decimal_pos);

            // add commas to left side of number
            left_side = formatNumber(left_side);

            // validate right side
            right_side = formatNumber(right_side);

            // On blur make sure 2 numbers after decimal
            // if (blur === "blur") {
            //     right_side += "00";
            // }

            // Limit decimal to only 2 digits
            // right_side = right_side.substring(0, 2);

            // join number by .
            // "Rp " +
            // input_val = left_side + "." + right_side;

        } else {
            // no decimal filled
            // add commas to number
            // remove all non-digits
            input_val = formatNumber(input_val);
            // input_val = "Rp " + input_val;

            // // final formatting
            // if (blur === "blur") {
            //     input_val += ".00";
            // }
        }

        // send updated string to input
        input.val(input_val);

        // put caret back in the right position
        var updated_len = input_val.length;
        caret_pos = updated_len - original_len + caret_pos;
        input[0].setSelectionRange(caret_pos, caret_pos);
    }
}