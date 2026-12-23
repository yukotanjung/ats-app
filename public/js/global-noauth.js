"use strict";

const url_photo          = "https://assets.jobseeker.software/uploads/candidate/photo";
const url_resume         = "https://assets.jobseeker.software/uploads/candidate/resume";
const url_media_lokal    = window.location.origin;
const currFormatter      = new Intl.NumberFormat({
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0
});
const currFormatterDisplay = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    currencyDisplay: 'code',
    maximumFractionDigits: 0
});
toastr.options           = {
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

// Summernote's options
var snToolbar            = [
    ['style', ['bold', 'italic', 'underline', 'clear']],
    ['font', ['strikethrough', 'superscript', 'subscript']],
    ['fontsize', ['fontsize']],
    ['color', ['color']],
    ['para', ['ul', 'ol', 'paragraph']],
    ['height', ['height']],
    ['view', ['codeview']],
]

$(document).ready(function() {
    formatCurrency();
    focusSelect2();
    getContent();
    additionalRulesJV();
})

function getContent() {
    showLoading();

    $.ajax({
        method: "get",
        url: window.location.pathname + window.location.search,
        data: { 'active': '1' },
        success: function(response) {
            addLSActive(response.css, response.js.head);
            replaceContent(response.page_title, response.page_description, response.content);
            addScriptBody(response.js.body);
            hideLoading();
            scrollOn();
        },
        error: function(xhr) {
            errorSwal()
        }
    });

    // Show loading switch page
    function showLoading() {
        $("#content").hide();
        $("#onLoading").fadeIn(250);
    }

    // hide loading switch page
    function hideLoading() {
        $("#onLoading").fadeOut(250);
        $('#content').show();
    }

    // add Link and Script Active (head)
    function addLSActive(css, jshead) {
        let head = $('head');

        css.forEach(function(value, index) {
            (value.indexOf('http') != -1) ? head.append(value): head.append('<link class="link-active" rel="stylesheet" href="' + value + '">') // append css - head
        });

        jshead.forEach(function(value, index) {
            (value.indexOf('http') != -1) ? head.append(value): head.append('<script class="script-active" src="' + value + '" type="text/javascript"></script>') // append js - head
        });
    }

    // add Script Active (body)
    function addScriptBody(jsbody) {
        let body = $('body');

        jsbody.forEach(function(value, index) {
            (value.indexOf('http') != -1) ? body.append(value): body.append('<script class="script-active" src="' + value + '" type="text/javascript"></script>') // append js - body
        })
    }

    // replace content, title, and meta
    function replaceContent(page_title, page_description, content) {
        document.title = page_title;
        document.getElementsByTagName('meta').description.content = page_description;
        document.getElementById('content').innerHTML = content;
    }
}

// Toast - svg = svg name (/media/svg/notification/___.svg), title = notif title, content = notif content, type = success,info,warning,error
function getToast(svg, title, content, type) {
    toastr[type](content, title, { toastClass: 'toast ' + svg });
}

// enable scroll body
async function scrollOn() {
    $('html, body').css({ overflow: 'auto' });
}

// disable scroll body
async function scrollOff() {
    $('html, body').css({ overflow: 'hidden' });
}

// scroll up
async function scrollUp() {
    $("html, body").animate({
        scrollTop: 0
    }, 500);
}

// Auto focus on search field select2 after open
async function focusSelect2(){
    setTimeout(function(){
        $(document).on('select2:open', () => {
            document.querySelector('.select2-search__field').focus();
        });
    }, 200);
}

// Validate mandatory params - params = ['param1', 'param2', ..]
function checkParams(params, res = true) {
    $(params).each(function(i, obj) {
        if (GetURLParameter(obj) == undefined
            || GetURLParameter(obj) == 'undefined'
            || GetURLParameter(obj) == null
            || GetURLParameter(obj) == 'null'
            || GetURLParameter(obj) == '')
                return res = false;
    });

    return res;
}

// Form tab switcher
function tabSwitcher(tabs, status) {
    if (status == "all true") {
        $.each(tabs, function(index, value)  {
            if (index == 0) active_tab.push({ name: value, status: 'true' })
            else active_tab.push({ name: value, status: 'true' })
        });
    } else if (status == "first true") {
        $.each(tabs, function(index, value)  {
            if (index == 0) active_tab.push({ name: value, status: 'true' })
            else active_tab.push({ name: value, status: 'false' })
        });
    }

    // change tab on click tab header, if form is valid
    $('#myTab .nav-link').on('click', function() {
        if (!$(this).hasClass('active')) {
            var el = $(this);
            var id = el.attr('id');
            $.each(active_tab, function(index, value) {
                if (value.name == id && value.status == 'true') {
                    $('#myTab .nav-link.active').removeClass(' active');
                    $('#myTabContent .tab-pane.active.show').removeClass(' active show');

                    el.addClass(' active');
                    $('#' + id.replace('-tab', '')).addClass(' active show');

                    return false;
                }
            });
        }
    });

    $('.back, .next').on('click', function(e) {
        let id     = $(this).data('tab');
        let new_id = '';

        $.each(active_tab, function(index, value) {
            if (value.name == id && value.status == 'true') {
                new_id = value.name;
                return false;
            }
        });

        if (new_id != '') {
            $('#myTab .nav-link.active').removeClass(' active');
            $('#myTabContent .tab-pane.active.show').removeClass(' active show');
            $('#' + new_id).addClass(' active');
            $('#' + new_id.replace('-tab', '')).addClass(' active show');
        }

        scrollUp();
    })
}

// Form tab switcher - unlock next
function tabUnlockNext(tab, tab_number) {
    $('#myTab .nav-link.active').removeClass(' active');
    $('#myTabContent .tab-pane.active.show').removeClass(' active show');
    $('#'+ tab +'-tab').addClass(' active');
    $('#'+ tab +'').addClass(' active show');

    active_tab[tab_number]['status'] = 'true';
    setTimeout(() => { scrollUp() }, 150);
}

// Form tab switcher - focus invalid
function tabFocusInvalid(tab) {
    $('#myTab .nav-link.active').removeClass(' active');
    $('#myTabContent .tab-pane.active.show').removeClass(' active show');
    $('#'+ tab +'-tab').addClass(' active');
    $('#'+ tab +'').addClass(' active show');
    $('#form-'+ tab +'').validate().focusInvalid();
}

// Get Parameter in URL
function GetURLParameter(sParam) {
    var sPageURL      = window.location.search.substring(1);
    var sURLVariables = sPageURL.split('&');

    for (var i = 0; i < sURLVariables.length; i++) {
        var sParameterName = sURLVariables[i].split('=');

        if (sParameterName[0] == sParam)
            return sParameterName[1];
    }
}

// Spinner loading for form-control - Select2
function spinnerSelect2(type, id) {
    if (type == 'add') {
        $("#" + id).prop('disabled', true);
        $('#select2-' + id + '-container').addClass('spinner spinner-track spinner-primary spinner-right flex-root');
    } else if (type == 'remove') {
        $("#" + id).prop('disabled', false);
        $('#select2-' + id + '-container').removeClass('spinner spinner-track spinner-primary spinner-right flex-root');
    } else if (type == 'remove, disable') {
        $("#" + id).prop('disabled', true);
        $('#select2-' + id + '-container').removeClass('spinner spinner-track spinner-primary spinner-right flex-root');
    }
}

// Spinner loading for form-control - All
function spinnerInput(type, id) {
    var spinner = `<div class="spinner spinner-track spinner-primary spinner-right flex-root">`;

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
        elSelect2Show.addClass('spinner spinner-track spinner-primary spinner-right flex-root');
    } else if (type == 'add, all, select2') {
        var elSelect2 = $("#" + id + " .select2");
        var elSelect2Show = $("#" + id + " .select2-selection__rendered");

        elSelect2.prop('disabled', true);
        elSelect2Show.addClass('spinner spinner-track spinner-primary spinner-right flex-root');
    } else if (type == 'remove, all') {
        var els = $("#" + id + " input[type=text]");
        var elSelect2 = $("#" + id + " .select2");
        var elSelect2Show = $("#" + id + " .select2-selection__rendered");

        els.prop('disabled', false).unwrap();
        elSelect2.prop('disabled', false);
        elSelect2Show.removeClass('spinner spinner-track spinner-primary spinner-right flex-root');
    } else if (type == 'remove, all, select2') {
        var elSelect2 = $("#" + id + " .select2");
        var elSelect2Show = $("#" + id + " .select2-selection__rendered");

        elSelect2.prop('disabled', false);
        elSelect2Show.removeClass('spinner spinner-track spinner-primary spinner-right flex-root');
    } else if (type == 'remove, disable, all') {
        var els = $("#" + id + " input[type=text]");
        var elSelect2Show = $("#" + id + " .select2-selection__rendered");

        els.unwrap()
        elSelect2Show.removeClass('spinner spinner-track spinner-primary spinner-right flex-root');
    }
}

// Currency formatter for Text
function formatCurrencyText(string) {
    return currFormatter.format(string);
}
function formatCurrencyTextDisplay(string) {
    return currFormatterDisplay.format(string);
}

// Close All Dropdown
async function closeDropdown() {
    $('.dropdown-menu.show').removeClass('show');
}

// Close All Modal
async function closeModal() {
    $('.modal').modal('hide');
}

// Currency formatter for Form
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

// Encrypt parameter
function encryptParameterURL(param) {
    if (param != null && param != undefined && param != '')
        param = encodeURI('e' + btoa(param));

    return param;
}

// Decrypt parameter
function decryptParameterURL(param) {
    if (param != null && param != undefined && param != '')
        param = atob(decodeURI(param).replace('e', ''));

    return param;
}

// Phone number formatter
function phoneTo62(nohp) {
    nohp = nohp.replace(" ", "");
    nohp = nohp.replace("(", "");
    nohp = nohp.replace(")", "");
    nohp = nohp.replace(".", "");

    let hp = '';

    if (nohp.substring(0,3) == '+62')
        hp = nohp.trim();
    else if (nohp.substring(0,1) == '0')
        hp = '62' + nohp.substring(1);
    else
        hp = nohp.trim();

    return hp;
}

// Response error Swal
function errorSwal(response = "") {
    let msg = "Failed! Please try again later.";
    let arr_keys = [];

    if (response.code == "403")
        msg = "Data is already exist.";
    else if (response.code == "404")
        msg = "Sorry, the data is not found. Please contact our admin.";
    else if (response.code == "409")
        msg = "Sorry, your file is failed to reach our system. Please try again later.";
    else if (response.code == "444")
        msg = response.message;
    else if (response.code == "500")
        msg = "Sorry, our server is under maintenance. Please try again later.";
    else if (response.code == "405") {
        let message = response.message;
        arr_keys = Object.keys(message);
        // msg = `Please check the required fields again and re-submit the form.`;

        msg += `<br><br><ul>`;
        arr_keys.forEach(field_name => {
            message[field_name].forEach(err_msg => {
                msg += `<li class="text-color-primary-red text-left">`+ err_msg + `</li>`;
            });
        });

        msg += `</ul>`;
    }

    Swal.fire({
        title: "Failed!",
        html: msg,
        icon: "error",
        confirmButtonText: "Dismiss"
    })
}

// Capital each letter of word
function titleCase(str) {
    var splitStr = str.toLowerCase().split(' ');

    for (var i = 0; i < splitStr.length; i++) {
        splitStr[i] = splitStr[i].charAt(0).toUpperCase() + splitStr[i].substring(1);
    }

    return splitStr.join(' ');
}

// Additional JQuery Validation
function additionalRulesJV() {
    $.validator.addMethod('notSameValue', function(value, element, param) {
        let arr_val = $(param).map(function(){
            return (!$(this).is(element) && this.value)
                ? this.value
                : null;
        }).get();

        return !arr_val.includes(value);
    }, 'This recruitment prosess is already selected');

    $.validator.addMethod("checkboxAtLeastOne", function(value, element, param) {
        return $(param + ":checked").length > 0;
    }, '');

    $.validator.addMethod('monthGreaterThan', function(value, element, param) {
        if (value == '' || value == null) return true;
        else {
            return moment(param, "MM/YYYY").isBefore(moment(value, 'MM/YYYY'));
        }
    }, '');

    $.validator.addMethod('monthLessThan', function(value, element, param) {
        if (value == '' || value == null) return true;
        else {
            return moment(value, "MM/YYYY").isBefore(moment(param, 'MM/YYYY'));
        }
    }, '');

    $.validator.addMethod('dateGreaterThan', function(value, element, param) {
        if (value == '' || value == null) return true;
        else {
            let v_param = $(param).val();
            return moment(v_param, "YYYY-MM-DD").isBefore(moment(value, 'YYYY-MM-DD'));
        }
    }, '');

    $.validator.addMethod('dateLessThan', function(value, element, param) {
        if (value == '' || value == null) return true;
        else {
            let v_param = $(param).val();
            return moment(value, "YYYY-MM-DD").isBefore(moment(v_param, 'YYYY-MM-DD'));
        }
    }, '');

    $.validator.addMethod('timeGreaterThan', function(value, element, param) {
        if (value == '' || value == null) return true;
        else {
            let v_param = $(param).val();
            return moment(v_param, "HH:mm").isBefore(moment(value, 'HH:mm'));
        }
    }, '');

    $.validator.addMethod('timeLessThan', function(value, element, param) {
        if (value == '' || value == null) return true;
        else {
            let v_param = $(param).val();
            return moment(value, "HH:mm").isBefore(moment(v_param, 'HH:mm'));
        }
    }, '');

    $.validator.addMethod('salaryGreaterThan', function(value, element, param) {
        if (value == '' || value == null) return true;
        else {
            let v_param = $(param).val();
            return parseInt(v_param.replaceAll(",", "")) < parseInt(value.replaceAll(",", ""));
        }
    }, '');

    $.validator.addMethod('salaryLessThan', function(value, element, param) {
        if (value == '' || value == null) return true;
        else {
            let v_param = $(param).val();
            return parseInt(value.replaceAll(",", "")) < parseInt(v_param.replaceAll(",", ""));
        }
    }, '');

    $.validator.addMethod('greaterThan', function(value, element, param) {
        if (value == '' || value == null) return true;
        else {
            let v_param = $(param).val();
            return parseInt(v_param) < parseInt(value);
        }
    }, '');

    $.validator.addMethod('gessThan', function(value, element, param) {
        if (value == '') return true;
        else {
            let v_param = $(param).val();
            return parseInt(value) < parseInt(v_param);
        }
    }, '');
}

function ucwords(str) {
    return str.toLowerCase().replace(/\b[a-z]/g, function(letter) {
        return letter.toUpperCase();
    });
}

// DATE FORMATTER - ex. January 2023
function dateFormat(date) {
    return moment(new Date(date)).format('MMMM YYYY');
}

// DATE FORMATTER - ex. Sunday, 01 Jan
function dateFormat2(date) {
    return moment(new Date(date)).format('dddd, DD MMM');
}

// DATE FORMATTER - ex. Jan 01, 2023
function dateFormat3(date) {
    return moment(new Date(date)).format('MMM DD, YYYY');
}

// DATE FORMATTER - ex. Sunday, 01 January 2023
function dateFormat4(date) {
    return moment(new Date(date)).format('dddd, DD MMMM YYYY');
}

// DATE FORMATTER - ex. 01 January 2023
function dateFormat5(date) {
    return moment(new Date(date)).format('DD MMMM YYYY');
}

// DATE FORMATTER - ex. 01/01/2023
function dateFormat6(date) {
    return moment(new Date(date)).format('DD/MM/YYYY');
}

// DATE FORMATTER - ex. 2023-01-01
function dateFormat7(date) {
    return moment(new Date(date)).format('YYYY-MM-DD');
}

// DATE FORMATTER - ex. 2023
function dateFormat8(date) {
    return moment(new Date(date)).format('YYYY');
}
