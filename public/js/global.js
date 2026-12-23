"use strict";

// URL 
const url_photo = "https://assets.jobseeker.software/uploads/candidate/photo";
const url_resume = "https://assets.jobseeker.software/uploads/candidate/resume";
const url_document = "https://assets.jobseeker.software/uploads/candidate/document";
const url_logo_employer = "https://assets.jobseeker.software/uploads/employer/logo";
const url_photo_director = "https://assets.jobseeker.software/uploads/employer/director";
const url_photo_comment = "https://assets.jobseeker.software/uploads/employer/comment";
const url_certificate = "https://assets.jobseeker.software/uploads/candidate/certificate";
const url_content = "https://assets.jobseeker.software/uploads/employer/gallery/content/";
const url_massive = "https://assets.karirpad.com/uploads/employer/massive";
const url_attachment = "https://assets.karirpad.com/uploads/employer/interview/attachment";
const url_api_services = "https://api-module.jobseeker.software/api/services/v1";
const url_media_lokal = window.location.origin;

// Timezone
const server_timezone_offset = 7;
const timezone_offset = server_timezone_offset - (-(new Date().getTimezoneOffset() / 60));

// DataTable's options
const dt_lengthMenu = [
    [10, 25, 50, -1],
    [10, 25, 50, "All"],
]
const dt_language = {
    paginate: {
        previous: "<i class='fa fa-angle-left' aria-hidden='true'></i>",
        next: " <i class='fa fa-angle-right' aria-hidden='true'></i> ",
    },
    lengthMenu: `
        <select class="form-control">
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
            <option value="100">100</option>
            <option value="-1">All</option>
        </select>`
}

// Socket.io
// const server = "https://node-app.karirpad.com";
// const socket = io.connect(server, {
//     transports: ["websocket"]
// });
// const eid           = '56233'; // employer id pake ini untuk chat
const audio = new Audio("https://cdn.freesound.org/previews/411/411089_5121236-lq.mp3");
var is_io_listening = 0;

// Summernote's options
var snOptions = {
    height: 300,
    inheritPlaceholder: true,
    toolbar: [
        ['style', ['bold', 'italic', 'underline', 'clear']],
        ['font', ['strikethrough', 'superscript', 'subscript']],
        ['fontsize', ['fontsize']],
        ['color', ['color']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['height', ['height']],
        ['view', ['codeview']],
    ],
    callbacks: {
        onPaste: function (e) {
            var bufferText = ((e.originalEvent || e).clipboardData || window.clipboardData).getData('text');
            e.preventDefault();
            document.execCommand('insertText', false, bufferText);
        }
    }
}

// Other
// const menu_aside = [
//     url_media_lokal + '/candidate/management',
//     url_media_lokal + '/candidate/rejected',
//     url_media_lokal + '/candidate/shortlisted',
//     url_media_lokal + '/candidate/locked',
//     url_media_lokal + '/candidate/blacklisted',
//     url_media_lokal + '/job/management',
//     url_media_lokal + '/job/posting',
//     url_media_lokal + '/job/requisition',
//     url_media_lokal + '/process/interview',
//     url_media_lokal + '/process/offering-letter',
//     url_media_lokal + '/process/onboarding',
//     url_media_lokal + '/analytics',
//     url_media_lokal + '/about',
//     url_media_lokal,
// ]
const currFormatter = new Intl.NumberFormat({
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
const genRanHex = size => [...Array(size)].map(() => Math.floor(Math.random() * 16).toString(16)).join(''); // example: genRanHex(6), genRanHex(12)
var interval = null;
var ajaxSwitchPage = null;
var latest_urlSwitchPage = null;
var historyLength = 0;

// Toast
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

$(document).ready(function () {
    // thumbnailPP();
    viewImage();
    // getBubbleUnread();
    formatCurrency();
    focusSelect2();
    // socketIO();
    additionalRulesJV();

    if (code == 'fc8473ec39cdae216b679052b788b7f848d56c7f') {
        $('#modalChangePassword').modal({
            backdrop: "static",
            keyboard: false
        });
        $('#btn-close-change-password').css('display', 'none');
    }
    setTimeout(function () {
        $('#kt_aside_menu').css('height', '90vh');
        $('#kt_aside_menu .menu-nav').css('overflow-x', 'visible');
    }, 200);
})

// Page Switcher
function switchPage(type, url, arr_data = {
    active: '1'
}) {
    // clearInterval(interval);
    if (ajaxSwitchPage != null) {
        // ajaxSwitchPage.abort();
        // ajaxSwitchPage = null;
        return false;
    }

    closeDropdownSelect2();
    closeDropdown();
    closeModal();
    showLoading();
    removeLSActive();
    scrollOff();

    ajaxSwitchPage = $.ajax({
        method: "get",
        url: url,
        data: arr_data,
        // beforeSend: function(xhr) {
        //     if (ajaxSwitchPage && latest_urlSwitchPage == url) ajaxSwitchPage.abort();
        // },
        success: function (response) {
            addLSActive(response.css, response.js.head);
            replaceContent(response.page_title, response.page_description, response.content);
            addScriptBody(response.js.body);
            hideLoading();
            scrollOn();
            getBubbleUnread();

            ajaxSwitchPage = null
            // latest_urlSwitchPage = url
            if (url.includes('/chat')) is_io_listening = 1;
        },
        error: function (xhr) {
            window.location.href = '/login';
        }
    });

    switch (type) {
        case "Add New Menu":
            historyLength += 1;
            window.history.pushState({
                page: historyLength,
                href: url
            }, 'Add New Menu', url);
            changeBgActive(url.split('?')[0]);

            break;
        case "Add New Submenu":
            historyLength += 1;
            window.history.pushState({
                page: historyLength,
                href: url
            }, 'Add New Submenu', url);
            url = url_media_lokal + url.split('?')[0];
            $.each(menu_aside, function (i, obj) {
                if (url.includes(obj)) return false;
                else changeBgActive(url)
            });

            break;
        case "Popstate":
            changeBgActive(url.split('?')[0]);
            break;
        default:
            historyLength += 1;
            window.history.pushState({
                page: historyLength,
                href: url
            }, '');
            changeBgActive(url.split('?')[0]);
            break;
    }

    // Show loading switch page
    function showLoading() {
        $("#main-content").hide();
        $("#onLoading").fadeIn(250);
    }

    // hide loading switch page
    function hideLoading() {
        $("#onLoading").fadeOut(250);
        $('#main-content').show();
    }

    // Change Active Background Menu
    async function changeBgActive(href) {
        // remove active bg menu
        $('.menu-item-open').removeClass('menu-item-open');

        var menuItemActive = $('.menu-item-active a.menu-link > span > svg');
        if (menuItemActive.attr('title') == 'fill')
            menuItemActive.removeAttr('class').addClass('fill-text-hierarchy')
        else
            menuItemActive.removeAttr('class').addClass('stroke-text-hierarchy');

        $('a.menu-link').removeClass('bg-primary-blue-500-10').parent().removeClass('menu-item-active');
        $('a.menu-link .menu-bullet').removeClass('text-color-primary-blue-500').addClass('text-color-text-hierarchy');
        $('a.menu-link .menu-text').removeClass('text-color-primary-blue-500').addClass('text-color-text-hierarchy');

        // add active bg menu
        $.each(menu_aside, function (i, obj) {
            if (!url_media_lokal.includes('127.0.0.1') && !url_media_lokal.includes('localhost')) {
                obj = obj.replace('http://', 'https://')
            }

            if (href.includes(obj)) {
                if (obj == url_media_lokal && href != obj) return false;

                $('a[href="' + obj + '"].menu-link').addClass('bg-primary-blue-500-10').parent().addClass('menu-item-active');
                $('.menu-item-active').closest('.menu-item-submenu', this).addClass(' menu-item-open').find('.menu-submenu').removeAttr('style');

                var menuItemActive = $('.menu-item-active a.menu-link > span > svg');
                if (menuItemActive.attr('title') == 'fill')
                    menuItemActive.removeAttr('class').addClass('fill-primary-blue-500')
                else
                    menuItemActive.removeAttr('class').addClass('stroke-primary-blue-500');

                $('a[href="' + obj + '"].menu-link .menu-bullet').removeClass('text-color-text-hierarchy').addClass('text-color-primary-blue-500')
                $('a[href="' + obj + '"].menu-link .menu-text').removeClass('text-color-text-hierarchy').addClass('text-color-primary-blue-500');

                return false;
            }
        });
    }

    // remove Link and Script Active
    function removeLSActive() {
        $(".link-active").remove();
        $(".script-active").remove();
    }

    // add Link and Script Active (head)
    function addLSActive(css, jshead) {
        let head = $('head');

        css.forEach(function (value, index) {
            (value.indexOf('http') != -1) ? head.append(value): head.append('<link class="link-active" rel="stylesheet" href="' + value + '">') // append css - head
        });

        jshead.forEach(function (value, index) {
            (value.indexOf('http') != -1) ? head.append(value): head.append('<script class="script-active" src="' + value + '" type="text/javascript"></script>') // append js - head
        });
    }

    // add Script Active (body)
    function addScriptBody(jsbody) {
        let body = $('body');

        jsbody.forEach(function (value, index) {
            (value.indexOf('http') != -1) ? body.append(value): body.append('<script class="script-active" src="' + value + '" type="text/javascript"></script>') // append js - body
        })
    }

    // replace content, title, and meta
    function replaceContent(page_title, page_description, content) {
        document.title = page_title;
        document.getElementsByTagName('meta').description.content = page_description;
        document.getElementById('main-content').innerHTML = content;
    }
}

// Socket IO
async function socketIO() {
    socket.emit('employer-connected', eid);
    socket.on('send_message_can_' + eid, (data) => {
        if (data['candidate_id'].toString() == $('#croom-cid').val()) {
            appendMessage('receiver', data['message'], '0', new Date(data['send_date']));
            readChat(data['candidate_id'].toString());
        } else {
            $.when(getBubbleUnread()).done(function () {
                audio.play();
            })
        }
    })
}

// View Image on click
async function viewImage() {
    $(document).on('click', ".img-datatable, .img-pp, .img-explore-list, .c-img-vignette, .croom-photo", function (e) {
        e.preventDefault();

        if ($('.c-img-vignette').is(e.target)) $("#full-image").attr("src", $(this).closest('.c-wrap').find('.img-explore-box').attr("src"));
        else $("#full-image").attr("src", $(this).attr("src"));

        $('#image-viewer').show();
        scrollOff();
    });

    $("#image-viewer .close").click(function (e) {
        e.preventDefault();

        $('#image-viewer').hide();
        scrollOn();
    });
}

// Close All Dropdown
async function closeDropdown() {
    $('.dropdown-menu.show').removeClass('show');
}

// Close All Dropdown Select2
async function closeDropdownSelect2() {
    $('.select2-dropdown').hide()
}

// Close All Modal
async function closeModal() {
    $('.modal').modal('hide');
}

// enable scroll body
async function scrollOn() {
    $('html, body').css({
        overflow: 'auto'
    });
}

// disable scroll body
async function scrollOff() {
    $('html, body').css({
        overflow: 'hidden'
    });
}

// scroll up
async function scrollUp() {
    $("html, body").animate({
        scrollTop: 0
    }, 500);
}

// Auto focus on search field select2 after open
async function focusSelect2() {
    setTimeout(function () {
        $(document).on('select2:open', () => {
            document.querySelector('.select2-search__field').focus();
        });
    }, 200);
}

// Datatable
function getDataTable(table, ajax, callback, columns, columnDefs, initComplete, addOptions = {}) {
    let options = {
        processing: true,
        bDestroy: true,
        searching: true,
        serverSide: false,
        ordering: false,
        bInfo: false,
        mark: true,
        paging: true,
        lengthChange: true,
        // scrollX: true,
        pagingType: "simple_numbers",
        deferRender: true,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
        buttons: [{
                extend: 'pdfHtml5',
                exportOptions: {
                    columns: ':visible'
                },
                orientation: 'landscape',
                pageSize: 'LEGAL',
                className: 'd-none'
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: ':visible'
                },
                className: 'd-none'
            }
        ],
        language: {
            paginate: {
                previous: "<i class='fa fa-angle-left' aria-hidden='true'></i>",
                next: " <i class='fa fa-angle-right' aria-hidden='true'></i> ",
            },
            lengthMenu: `
                <select class="form-control">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="-1">All</option>
                </select>`
        },
        ajax: ajax,
        drawCallback: callback,
        createdRow: function (row, data, dataIndex) {
            $(row).addClass('bg-hover-light-secondary cursor-revert');
        },
        columns: columns,
        columnDefs: columnDefs,
        dom: '<"top"Blp<"clear">>rt<"bottom"ip<"clear">>',
        initComplete: function (settings, json) {
            $('.table_th').removeClass('font-size-heading-4 py-5');

            $('#btn_export_pdf').on('click', function () {
                $('.buttons-pdf').click();
            })

            $('#btn_export_excel').on('click', function () {
                $('.buttons-excel').click();
            })

            if (initComplete) initComplete();
        }
    };

    if (Object.keys(addOptions).length > 0) {
        Object.assign(options, addOptions);
    }

    $(table).DataTable(options);
    $("#search").on('keyup change', function () {
        $(table).DataTable().search($(this).val()).draw();
    });
}

function getDataTableAnalytic(table, ajax, callback, columns, columnDefs, initComplete, addOptions = {}) {
    let options = {
        processing: true,
        bDestroy: true,
        searching: true,
        serverSide: false,
        ordering: true,
        bInfo: false,
        mark: true,
        paging: true,
        lengthChange: true,
        // scrollX: true,
        pagingType: "simple_numbers",
        deferRender: true,
        scroller: true,
        buttons: [{
                extend: 'pdfHtml5',
                exportOptions: {
                    columns: ':visible'
                },
                orientation: 'landscape',
                pageSize: 'LEGAL',
                className: 'd-none'
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: ':visible'
                },
                className: 'd-none'
            }
        ],
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
        language: {
            paginate: {
                previous: "<i class='fa fa-angle-left' aria-hidden='true'></i>",
                next: " <i class='fa fa-angle-right' aria-hidden='true'></i> ",
            },
            lengthMenu: `
                    <select class="form-control select2">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="-1">All</option>
                    </select>`
        },
        ajax: ajax,
        drawCallback: callback,
        createdRow: function (row, data, dataIndex) {
            $(row).addClass('bg-hover-light-secondary cursor-revert');
        },
        columns: columns,
        columnDefs: columnDefs,
        // dom: '<"top"l<"clear">>rt<"bottom"ip<"clear">>',
        dom: '<"top"Bl<"clear">>rt<"bottom"ip<"clear">>',
        // dom: '<"bottom"Blprt<"clear">>',
        initComplete: function (settings, json) {
            $('.table_th').removeClass('font-size-heading-4 py-5');

            // $('.buttons-pdf').hide();
            $('#btn_export_pdf').on('click', function () {
                $('.buttons-pdf').click();
            })
            // $('.buttons-excel').hide();
            $('#btn_export_excel').on('click', function () {
                $('.buttons-excel').click();
            })

            if (initComplete) initComplete();
        }
    };

    if (Object.keys(addOptions).length > 0) {
        Object.assign(options, addOptions);
    }

    $(table).DataTable(options);
    $("#search").on('keyup change', function () {
        $(table).DataTable().search($(this).val()).draw();
    });
}

function getDataTableEvaluasi(table, ajax, callback, columns, columnDefs, initComplete, addOptions = {}) {
    let options = {
        processing: true,
        bDestroy: true,
        searching: true,
        serverSide: false,
        ordering: true,
        bInfo: false,
        mark: true,
        paging: true,
        lengthChange: true,
        // scrollX: true,
        pagingType: "simple_numbers",
        deferRender: true,
        scroller: true,
        buttons: [{
                extend: 'pdfHtml5',
                exportOptions: {
                    columns: ':visible'
                },
                orientation: 'landscape',
                pageSize: 'LEGAL',
                className: 'd-none'
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: ':visible'
                },
                className: 'd-none'
            }
        ],
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
        language: {
            paginate: {
                previous: "<i class='fa fa-angle-left' aria-hidden='true'></i>",
                next: " <i class='fa fa-angle-right' aria-hidden='true'></i> ",
            },
            lengthMenu: `
                    <select class="form-control select2">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="-1">All</option>
                    </select>`
        },
        ajax: ajax,
        drawCallback: callback,
        createdRow: function (row, data, dataIndex) {
            $(row).addClass('bg-hover-light-secondary cursor-revert');
            $('td:eq(0)', row).attr('colspan', 7);
        },
        columns: columns,
        columnDefs: columnDefs,
        dom: '<"top"Bl<"clear">>rt<"bottom"ip<"clear">>',
        initComplete: function (settings, json) {
            $('#btn_export_pdf').on('click', () => {
                $('.buttons-pdf').click()
            })
            $('#btn_export_excel').on('click', () => {
                $('.buttons-excel').click()
            })

            if (initComplete) initComplete();
        }
    };

    if (Object.keys(addOptions).length > 0) {
        Object.assign(options, addOptions);
    }

    $(table).DataTable(options);
    $("#search").on('keyup change', function () {
        $(table).DataTable().search($(this).val()).draw();
    });
}

function getDataTableStatistik(table, ajax, callback, columns, columnDefs, initComplete, buttons, addOptions = {}) {
    let options = {
        processing: true,
        bDestroy: true,
        searching: true,
        serverSide: false,
        ordering: true,
        bInfo: false,
        mark: true,
        paging: true,
        lengthChange: true,
        // scrollX: true,
        pagingType: "simple_numbers",
        deferRender: true,
        scroller: true,
        buttons: buttons,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
        order: [2, 'desc'],
        language: {
            paginate: {
                previous: "<i class='fa fa-angle-left' aria-hidden='true'></i>",
                next: " <i class='fa fa-angle-right' aria-hidden='true'></i> ",
            },
            lengthMenu: `
                    <select class="form-control select2">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="-1">All</option>
                    </select>`
        },
        ajax: ajax,
        drawCallback: callback,
        createdRow: function (row, data, dataIndex) {
            $(row).addClass('bg-hover-light-secondary cursor-revert');
        },
        columns: columns,
        columnDefs: columnDefs,
        // dom: '<"top"l<"clear">>rt<"bottom"ip<"clear">>',
        dom: '<"top"Bl<"clear">>rt<"bottom"ip<"clear">>',
        // dom: '<"bottom"Blprt<"clear">>',
        initComplete: function (settings, json) {
            $('.table_th').removeClass('font-size-heading-4 py-5');

            if (initComplete) initComplete();
        }
    };

    if (Object.keys(addOptions).length > 0) {
        Object.assign(options, addOptions);
    }

    $(table).DataTable(options);
    $("#search").on('keyup change', function () {
        $(table).DataTable().search($(this).val()).draw();
    });
}

function getDataTableServer(table, ajax, callback, columns, columnDefs, initComplete, addOptions = {}) {
    let options = {
        processing: true,
        bDestroy: true,
        searching: true,
        serverSide: true,
        ordering: false,
        bInfo: false,
        mark: true,
        paging: true,
        lengthChange: true,
        // scrollX: true,
        pagingType: "simple_numbers",
        deferRender: true,
        buttons: [{
                extend: 'pdfHtml5',
                exportOptions: {
                    columns: ':visible'
                },
                orientation: 'landscape',
                pageSize: 'LEGAL',
                className: 'd-none'
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: ':visible'
                },
                className: 'd-none'
            }
        ],
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
        language: {
            paginate: {
                previous: "<i class='fa fa-angle-left' aria-hidden='true'></i>",
                next: " <i class='fa fa-angle-right' aria-hidden='true'></i> ",
            },
            lengthMenu: `
                <select class="form-control">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="-1">All</option>
                </select>`
        },
        ajax: ajax,
        drawCallback: callback,
        createdRow: function (row, data, dataIndex) {
            $(row).addClass('bg-hover-light-secondary cursor-revert');
        },
        columns: columns,
        columnDefs: columnDefs,
        dom: '<"top"Blp<"clear">>rt<"bottom"ip<"clear">>',
        initComplete: function (settings, json) {
            $('.table_th').removeClass('font-size-heading-4 py-5');

            $('#btn_export_pdf').on('click', function () {
                $('.buttons-pdf').click();
            })

            $('#btn_export_excel').on('click', function () {
                $('.buttons-excel').click();
            })
            if (initComplete) initComplete();
        }
    };

    if (Object.keys(addOptions).length > 0) {
        Object.assign(options, addOptions);
    }

    $(table).DataTable(options);
    $("#search").on('change', function () {
        $(table).DataTable().search($(this).val()).draw();
    });
}

function getDataTableMaster(table, datas, columns) {
    let options = {
        processing: true,
        bDestroy: true,
        searching: true,
        serverSide: false,
        ordering: false,
        bInfo: false,
        // mark: true,
        paging: true,
        lengthChange: true,
        pagingType: "simple_numbers",
        // deferRender: true,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
        language: {
            paginate: {
                previous: "<i class='fa fa-angle-left' aria-hidden='true'></i>",
                next: " <i class='fa fa-angle-right' aria-hidden='true'></i> ",
            },
            lengthMenu: `
                <select class="form-control">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="-1">All</option>
                </select>`
        },
        createdRow: function (row, data, dataIndex) {
            $(row).addClass('bg-hover-light-secondary cursor-revert');
        },
        columns: columns,
        data: datas,
        dom: '<"top"lp<"clear">>rt<"bottom"ip<"clear">>',
        // initComplete: function (settings, json) {
        //     //
        // }
    };

    $(table).DataTable(options);
    $("#search").on('keyup change', function () {
        $(table).DataTable().search($(this).val()).draw();
    });

    return $(table);
}

function getDataTableMPP(table, datas, columns, initComplete) {
    let options = {
        processing: true,
        bDestroy: true,
        searching: true,
        serverSide: false,
        ordering: true,
        bInfo: false,
        // mark: true,
        paging: true,
        lengthChange: true,
        pagingType: "simple_numbers",
        // deferRender: true,
        scroller: true,
        scrollX: true,
        scrollY: '65vh',
        // autoWidth: true,
        fixedHeader: true,
        scrollCollapse: true,
        buttons: [{
                extend: 'pdfHtml5',
                exportOptions: {
                    columns: ':visible'
                },
                title: 'MPP',
                orientation: 'landscape',
                pageSize: 'LEGAL',
                className: 'd-none'
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: ':visible'
                },
                title: 'MPP',
                className: 'd-none'
            }
        ],
        lengthMenu: [
            [20, 50, 100, -1],
            [20, 50, 100, "All"],
        ],
        language: {
            paginate: {
                previous: "<i class='fa fa-angle-left' aria-hidden='true'></i>",
                next: " <i class='fa fa-angle-right' aria-hidden='true'></i> ",
            },
            lengthMenu: `
                <select class="form-control">
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="-1">All</option>
                </select>`
        },
        createdRow: function (row, data, dataIndex) {
            $(row).addClass('bg-hover-light-secondary cursor-revert');
        },
        columns: columns,
        data: datas,
        // dom: '<"top"lp<"clear">>rt<"bottom"ip<"clear">>',
        dom: '<"top"Bl<"clear">>rt<"bottom"ip<"clear">>',
        fixedColumns: {
            left: 6
        },
        initComplete: function (settings, json) {
            // initComplete();
            $('.table_th').removeClass('font-size-heading-4 py-5');

            // $('.buttons-pdf').hide();
            $('#btn_export_pdf').on('click', function () {
                $('.buttons-pdf').click();
            })
            // $('.buttons-excel').hide();
            $('#btn_export_excel').on('click', function () {
                $('.buttons-excel').click();
            })

            if (initComplete) initComplete();
        }
    };

    $(table).DataTable(options);
    $("#search").on('keyup change', function () {
        $(table).DataTable().search($(this).val()).draw();
    });

    return $(table);
}

// if hex color light
function wc_hex_is_light(color) {
    const hex = color.replace('#', '');
    const c_r = parseInt(hex.substring(0, 0 + 2), 16);
    const c_g = parseInt(hex.substring(2, 2 + 2), 16);
    const c_b = parseInt(hex.substring(4, 4 + 2), 16);
    const brightness = ((c_r * 299) + (c_g * 587) + (c_b * 114)) / 1000;

    return brightness > 155;
}

// Toast - svg = svg name (/media/svg/notification/___.svg), title = notif title, content = notif content, type = success,info,warning,error
function getToast(svg, title, content, type) {
    toastr[type](content, title, {
        toastClass: 'toast ' + svg
    });
}

// bubble unread (chat, notification, schedule)
async function getBubbleUnread() {
    // let locInterval = setInterval(function() {
    $.ajax({
        url: url_api + '/total-notification',
        type: "POST",
        dataType: "json",
        beforeSend: function (xhr) {
            xhr.setRequestHeader("Authorization", "Bearer " + token)
        },
        success: function (response) {
            if (response.meta.code == 200) {
                if (parseInt(response.data.chat) > 0) $('#total-chat').html(response.data.chat).show();
                else $('#total-chat').hide();

                if (parseInt(response.data.bell) > 0) $('#total-notif').html(response.data.bell).show();
                else $('#total-notif').hide();

                if (parseInt(response.data.calendar) > 0) $('#total-calendar').html(response.data.calendar).show();
                else $('#total-calendar').hide();
            }
            // else if (response.meta.code == 401)
            // clearInterval(locInterval);
        },
        error: function () {
            // clearInterval(locInterval);
        }
    });
    // }, 60000);
}

// repeater - funct = function name, interval = 1000 (use millisecond)
function repeater(funct, seconds) {
    interval = setInterval(function () {
        funct();
    }, seconds);
}

// Capital each letter of word
function titleCase(str) {
    var splitStr = str.toLowerCase().split(' ');

    for (var i = 0; i < splitStr.length; i++) {
        splitStr[i] = splitStr[i].charAt(0).toUpperCase() + splitStr[i].substring(1);
    }

    return splitStr.join(' ');
}

// Validate mandatory params - params = ['param1', 'param2', ..]
function checkParams(params, res = true) {
    $(params).each(function (i, obj) {
        if (GetURLParameter(obj) == undefined ||
            GetURLParameter(obj) == 'undefined' ||
            GetURLParameter(obj) == null ||
            GetURLParameter(obj) == 'null' ||
            GetURLParameter(obj) == '')
            return res = false;
    });

    return res;
}

// Get Parameter in URL
function GetURLParameter(sParam) {
    var sPageURL = window.location.search.substring(1);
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

// Form tab switcher
function tabSwitcher(tabs, status) {
    if (status == "all true") {
        $.each(tabs, function (index, value) {
            if (index == 0) active_tab.push({
                name: value,
                status: 'true'
            })
            else active_tab.push({
                name: value,
                status: 'true'
            })
        });
    } else if (status == "first true") {
        $.each(tabs, function (index, value) {
            if (index == 0) active_tab.push({
                name: value,
                status: 'true'
            })
            else active_tab.push({
                name: value,
                status: 'false'
            })
        });
    }

    // change tab on click tab header, if form is valid
    $('#myTab .nav-link').on('click', function () {
        if (!$(this).hasClass('active')) {
            var el = $(this);
            var id = el.attr('id');
            $.each(active_tab, function (index, value) {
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

    $('.back, .next').on('click', function (e) {
        let id = $(this).data('tab');
        let new_id = '';

        $.each(active_tab, function (index, value) {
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
    $('#' + tab + '-tab').addClass(' active');
    $('#' + tab + '').addClass(' active show');

    active_tab[tab_number]['status'] = 'true';
    scrollUp();
}

// Form tab switcher - focus invalid
function tabFocusInvalid(tab) {
    $('#myTab .nav-link.active').removeClass(' active');
    $('#myTabContent .tab-pane.active.show').removeClass(' active show');
    $('#' + tab + '-tab').addClass(' active');
    $('#' + tab + '').addClass(' active show');
    $('#form-' + tab + '').validate().focusInvalid();
}

function age(dob) {
    dob = new Date(dob);
    var today = new Date();
    var age = Math.floor((today - dob) / (365.25 * 24 * 60 * 60 * 1000));
    return age;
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

// DATE FORMATTER - ex. 2023-01-01
function getMonthName(month) {
    var data = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    return data[month - 1];
}

// Currency formatter for Text
function formatCurrencyText(string) {
    return currFormatter.format(string);
}

function formatCurrencyTextDisplay(string) {
    return currFormatterDisplay.format(string);
}

// Currency formatter for Form
function formatCurrency() {
    $("input[data-type='currency']").on({
        change: function () {
            formatCurrency($(this))
        },
        keyup: function () {
            formatCurrency($(this))
        },
        blur: function () {
            formatCurrency($(this), "blur")
        }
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
        if (input_val === "") {
            return;
        }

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

// Date difference in month
function monthDiff(dateFrom, dateTo) {
    return dateTo.getMonth() - dateFrom.getMonth() + (12 * (dateTo.getFullYear() - dateFrom.getFullYear()))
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

// Close Socket Listener
// function closeSocketListen() {
//     is_io_listening = 0;

//     socket.off("candidate-connected");
//     socket.off("employer-disconnected");
// }

// Button back and breadcrumb
function pageTools(back_url, breadcrumb_items) {
    // btn back
    if (back_url == 'history_back') {
        $('#back_page').attr('onclick', 'history.back(-1)');
    } else if (back_url != null) {
        $('#back_page').attr('href', back_url);
    }

    // breadcrumb
    let breadcrumb = [];
    // breadcrumb_items.forEach(element => {
    //     breadcrumb.push(`<li class="breadcrumb-item text-muted">
    //         <a href="`+ element[0] +`" class="text-muted font-size-content-label-strong">`+ element[1] +`</a>
    //     </li>`)
    // });
    breadcrumb_items.forEach(element => {
        breadcrumb.push(`<li class="breadcrumb-item text-muted font-size-content-label-strong">` + element[1] + `</li>`)
    });
    document.getElementById('breadcrumb').innerHTML = breadcrumb.join('');
}

// Phone number formatter
function phoneTo62(nohp) {
    nohp = nohp.replace(" ", "");
    nohp = nohp.replace("(", "");
    nohp = nohp.replace(")", "");
    nohp = nohp.replace(".", "");

    let hp = '';

    if (nohp.substring(0, 3) == '+62')
        hp = nohp.trim();
    else if (nohp.substring(0, 1) == '0')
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
                msg += `<li class="text-color-primary-red text-left">` + err_msg + `</li>`;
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

// Show Loading Swal
function showLoadingSwal() {
    Swal.fire({
        title: 'Please Wait !',
        html: "<div class='spinner-border my-8' role='status'><span class='sr-only'>Processing Data...</span></div>",
        allowOutsideClick: false,
        showConfirmButton: false,
        onBeforeOpen: () => {
            Swal.showLoadingSwal()
        },
    });
}

// Additional JQuery Validation
function additionalRulesJV() {
    $.validator.addMethod('notSameValue', function (value, element, param) {
        let arr_val = $(param).map(function () {
            return (!$(this).is(element) && this.value) ?
                this.value :
                null;
        }).get();

        return !arr_val.includes(value);
    }, 'This recruitment prosess is already selected');

    $.validator.addMethod("checkboxAtLeastOne", function (value, element, param) {
        return $(param + ":checked").length > 0;
    }, '');

    $.validator.addMethod('monthGreaterThan', function (value, element, param) {
        if (value == '' || value == null) return true;
        else {
            return moment(param, "MM/YYYY").isBefore(moment(value, 'MM/YYYY'));
        }
    }, '');

    $.validator.addMethod('monthLessThan', function (value, element, param) {
        if (value == '' || value == null) return true;
        else {
            return moment(value, "MM/YYYY").isBefore(moment(param, 'MM/YYYY'));
        }
    }, '');

    $.validator.addMethod('dateGreaterThan', function (value, element, param) {
        if (value == '' || value == null) return true;
        else {
            let v_param = $(param).val();
            return moment(v_param, "YYYY-MM-DD").isBefore(moment(value, 'YYYY-MM-DD'));
        }
    }, '');

    $.validator.addMethod('dateLessThan', function (value, element, param) {
        if (value == '' || value == null) return true;
        else {
            let v_param = $(param).val();
            return moment(value, "YYYY-MM-DD").isBefore(moment(v_param, 'YYYY-MM-DD'));
        }
    }, '');

    $.validator.addMethod('timeGreaterThan', function (value, element, param) {
        if (value == '' || value == null) return true;
        else {
            let v_param = $(param).val();
            return moment(v_param, "HH:mm").isBefore(moment(value, 'HH:mm'));
        }
    }, '');

    $.validator.addMethod('timeLessThan', function (value, element, param) {
        if (value == '' || value == null) return true;
        else {
            let v_param = $(param).val();
            return moment(value, "HH:mm").isBefore(moment(v_param, 'HH:mm'));
        }
    }, '');

    $.validator.addMethod('salaryGreaterThan', function (value, element, param) {
        if (value == '' || value == null) return true;
        else {
            let v_param = $(param).val();
            if (value > 0 || v_param > 0) {
                return parseInt(v_param.replaceAll(",", "")) < parseInt(value.replaceAll(",", ""));
            } else {
                return true
            }
        }
    }, '');

    $.validator.addMethod('salaryLessThan', function (value, element, param) {
        if (value == '' || value == null) return true;
        else {
            let v_param = $(param).val();
            if (value > 0 || v_param > 0) {
                return parseInt(value.replaceAll(",", "")) < parseInt(v_param.replaceAll(",", ""));
            } else {
                return true
            }
        }
    }, '');

    $.validator.addMethod('greaterThan', function (value, element, param) {
        if (value == '' || value == null) return true;
        else {
            let v_param = $(param).val();
            return parseInt(v_param) < parseInt(value);
        }
    }, '');

    $.validator.addMethod('lessThan', function (value, element, param) {
        if (value == '') return true;
        else {
            let v_param = $(param).val();
            return parseInt(value) < parseInt(v_param);
        }
    }, '');

    $.validator.addMethod('filesize', function (value, element, param) {
        return this.optional(element) || (element.files[0].size <= param * 1000000)
    }, '');

    $.validator.addMethod("validDate", function (value, element, param) {
        return moment(value, param).isValid();
    }, "Date format is invalid");
}

// Check if json
function isJsonString(str) {
    try {
        JSON.parse(str);
    } catch (e) {
        return false;
    }
    return true;
}

// Clear TimePicker
function clearTimePicker(el) {
    $('#' + el).on('change', function () {
        if ($('#' + el).val() != '') $('#clear_' + el).show();
        else $('#clear_' + el).hide();
    });

    $('#btn_' + el).off('click').on('click', function () {
        $('#' + el).val('').trigger('change');
        $('[name=' + el + ']').val('').trigger('change');
    });
}

// Candidate Management Global Button
function cmButton(param) {
    let hired = param['hired'];
    let lock = param['lock'];
    let locked_by = lock['locked_by'];
    let request_lock = lock['request_lock'];
    let reason_lock = encodeURI(lock['reason_lock']);
    let process = param['process'];
    let flow_id = param['process']['flow_id'];
    let reject = param['reject'];
    let reason_reject = encodeURI(reject['reason_reject']);
    let blacklist = param['blacklist'];
    let blacklisted_by = blacklist['blacklisted_by'];
    let request_blacklist = blacklist['request_blacklist'];
    let reason_blacklist = encodeURI(blacklist['reason_blacklist']);
    let shortlist = param['shortlist'];

    let vacid = param['vacid'] ? param['vacid'] : 0;
    let vid = param['vid'];
    let vname = param['vname'];
    let cid = param['cid'];
    let full_name = param['full_name'];
    let photo = param['photo'] ? param['photo'] : '-';
    let gender = param['gender'] ? param['gender'] : '-';
    let age = param['age'] ? param['age'] : '-';
    let total_exp = param['total_exp'] ? param['total_exp'] : '-';
    let cemail = param['email'];
    let page = param['page'];
    let fptk = param['fptk'] ? param['fptk'] : '-';
    let source = param['source'] ? param['source'] : '01';

    let btn = '';
    let btnLock = '';
    let btnBlacklist = '';
    let btnReject = '';
    let btnShortlist = '';
    let btnProcess = '';
    let btnApplyHistory = '';

    let btnReason = '';
    let btnReasonReject = '';
    let btnReasonLock = '';
    let btnReasonBlacklist = '';

    let btnGoTo = '';
    let btnGoToLock = '';
    let btnGoToBlacklist = '';
    let btnGoToReject = '';
    let btnGoToShortlist = '';
    let btnGoToProcess = '';

    let lockedAccess = false;

    if (lock['flag'] === 1) {
        if (locked_by == email_user) {
            btnLock =
                `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="unlockCandidate(` + vid + `,` + cid + `)">
                    <svg width="18" height="21" viewBox="0 0 18 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16 6H14C14 4.93913 13.5786 3.92172 12.8284 3.17157C12.0783 2.42143 11.0609 2 10 2C8.93913 2 7.92172 2.42143 7.17157 3.17157C6.42143 3.92172 6 4.93913 6 6V9H15C15.7956 9 16.5587 9.31607 17.1213 9.87868C17.6839 10.4413 18 11.2044 18 12V18C18 18.7956 17.6839 19.5587 17.1213 20.1213C16.5587 20.6839 15.7956 21 15 21H3C2.20435 21 1.44129 20.6839 0.87868 20.1213C0.316071 19.5587 0 18.7956 0 18V12C0 11.2044 0.316071 10.4413 0.87868 9.87868C1.44129 9.31607 2.20435 9 3 9H4V6C4 4.4087 4.63214 2.88258 5.75736 1.75736C6.88258 0.632141 8.4087 0 10 0C11.5913 0 13.1174 0.632141 14.2426 1.75736C15.3679 2.88258 16 4.4087 16 6ZM15 11H3C2.73478 11 2.48043 11.1054 2.29289 11.2929C2.10536 11.4804 2 11.7348 2 12V18C2 18.2652 2.10536 18.5196 2.29289 18.7071C2.48043 18.8946 2.73478 19 3 19H15C15.2652 19 15.5196 18.8946 15.7071 18.7071C15.8946 18.5196 16 18.2652 16 18V12C16 11.7348 15.8946 11.4804 15.7071 11.2929C15.5196 11.1054 15.2652 11 15 11Z" fill="#ABABAB"/>
                    </svg>
                    <span class="align-middle my-auto">
                        Unlock
                    </span>
                </a>`;
        } else {
            if (request_lock === 1) {
                btnLock =
                    `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
                            <path fill="#ababab" d="M128 26a102 102 0 1 0 102 102A102.12 102.12 0 0 0 128 26Zm0 192a90 90 0 1 1 90-90a90.1 90.1 0 0 1-90 90Zm62-90a6 6 0 0 1-6 6h-56a6 6 0 0 1-6-6V72a6 6 0 0 1 12 0v50h50a6 6 0 0 1 6 6Z"/>
                        </svg>
                        <span class="align-middle my-auto font-italic">
                            Requested (Unlock)
                        </span>
                    </a>`;
            } else {
                btnLock =
                    `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="requestUnlockCandidate(` + vid + `,` + cid + `,'` + full_name + `','` + locked_by + `')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
                            <path fill="#ababab" d="M225.88 30.12a13.83 13.83 0 0 0-13.7-3.58h-.11L20.14 84.77A14 14 0 0 0 18 110.88l85.61 40.55a2.08 2.08 0 0 1 .95.95L145.12 238a13.87 13.87 0 0 0 12.61 8c.4 0 .81 0 1.21-.05a13.9 13.9 0 0 0 12.29-10.09l58.2-191.93v-.11a13.83 13.83 0 0 0-3.55-13.7Zm-8 10.4l-58.15 191.91v.11a1.88 1.88 0 0 1-1.76 1.45a1.86 1.86 0 0 1-2-1.14l-40-84.36l48.24-48.24a6 6 0 1 0-8.49-8.49L107.52 140l-84.37-40a2 2 0 0 1 .31-3.74h.11l191.91-58.18a1.94 1.94 0 0 1 1.92.52a2 2 0 0 1 .52 1.92Z"/>
                        </svg>
                        <span class="align-middle my-auto">
                            Request Unlock
                        </span>
                    </a>`;
            }
        }

        btnGoToLock =
            `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="` + url_media_lokal + `/candidate/locked?c_name=` + encodeURIComponent(full_name) + `">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <path fill="#ababab" d="M18 19H6c-.55 0-1-.45-1-1V6c0-.55.45-1 1-1h5c.55 0 1-.45 1-1s-.45-1-1-1H5a2 2 0 0 0-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2v-6c0-.55-.45-1-1-1s-1 .45-1 1v5c0 .55-.45 1-1 1zM14 4c0 .55.45 1 1 1h2.59l-9.13 9.13a.996.996 0 1 0 1.41 1.41L19 6.41V9c0 .55.45 1 1 1s1-.45 1-1V4c0-.55-.45-1-1-1h-5c-.55 0-1 .45-1 1z"/>
                </svg>
                <span class="align-middle my-auto">
                    Go to Candidate Locked
                </span>
            </a>`;

        btnReasonLock =
            `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="viewLockReason('` + reason_lock + `')">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
                    <path fill="#ababab" d="M90 96a6 6 0 0 1 6-6h64a6 6 0 0 1 0 12H96a6 6 0 0 1-6-6Zm6 38h64a6 6 0 0 0 0-12H96a6 6 0 0 0 0 12Zm32 20H96a6 6 0 0 0 0 12h32a6 6 0 0 0 0-12Zm94-106v108.69a13.94 13.94 0 0 1-4.1 9.9l-51.31 51.31a13.94 13.94 0 0 1-9.9 4.1H48a14 14 0 0 1-14-14V48a14 14 0 0 1 14-14h160a14 14 0 0 1 14 14ZM48 210h106v-50a6 6 0 0 1 6-6h50V48a2 2 0 0 0-2-2H48a2 2 0 0 0-2 2v160a2 2 0 0 0 2 2Zm153.52-44H166v35.52Z"/>
                </svg>
                <span class="align-middle my-auto">
                    Lock Reason
                </span>
            </a>`;
    } else {
        btnLock =
            `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="lockCandidate(` + vid + `,` + cid + `)">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M18 10.5H16.5V6C16.5 4.80653 16.0259 3.66193 15.182 2.81802C14.3381 1.97411 13.1935 1.5 12 1.5C10.8065 1.5 9.66193 1.97411 8.81802 2.81802C7.97411 3.66193 7.5 4.80653 7.5 6V10.5H6C5.60218 10.5 5.22064 10.658 4.93934 10.9393C4.65804 11.2206 4.5 11.6022 4.5 12V21C4.5 21.3978 4.65804 21.7794 4.93934 22.0607C5.22064 22.342 5.60218 22.5 6 22.5H18C18.3978 22.5 18.7794 22.342 19.0607 22.0607C19.342 21.7794 19.5 21.3978 19.5 21V12C19.5 11.6022 19.342 11.2206 19.0607 10.9393C18.7794 10.658 18.3978 10.5 18 10.5ZM9 6C9 5.20435 9.31607 4.44129 9.87868 3.87868C10.4413 3.31607 11.2044 3 12 3C12.7956 3 13.5587 3.31607 14.1213 3.87868C14.6839 4.44129 15 5.20435 15 6V10.5H9V6ZM18 21H6V12H18V21Z" fill="#B0B0B0"/>
                </svg>
                <span class="align-middle my-auto">
                    Lock
                </span>
            </a>`;
    }

    if (blacklist['flag'] === 1) {
        // if (blacklisted_by == email_user) {
        btnBlacklist =
            `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="unblacklistCandidate(` + vid + `,` + cid + `)">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 512 512">
                        <path fill="none" stroke="#ababab" stroke-linecap="round" stroke-miterlimit="10" stroke-width="32" d="m400 148l-21.12-24.57A191.43 191.43 0 0 0 240 64C134 64 48 150 48 256s86 192 192 192a192.09 192.09 0 0 0 181.07-128"/>
                        <path fill="#ababab" d="M464 97.42V208a16 16 0 0 1-16 16H337.42c-14.26 0-21.4-17.23-11.32-27.31L436.69 86.1C446.77 76 464 83.16 464 97.42Z"/>
                    </svg>
                    <span class="align-middle my-auto">
                        Unblacklist
                    </span>
                </a>`;
        // }
        // else {
        //     if (request_blacklist === 1) {
        //         btnBlacklist =
        //             `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
        //                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
        //                     <path fill="#ababab" d="M128 26a102 102 0 1 0 102 102A102.12 102.12 0 0 0 128 26Zm0 192a90 90 0 1 1 90-90a90.1 90.1 0 0 1-90 90Zm62-90a6 6 0 0 1-6 6h-56a6 6 0 0 1-6-6V72a6 6 0 0 1 12 0v50h50a6 6 0 0 1 6 6Z"/>
        //                 </svg>
        //                 <span class="align-middle my-auto font-italic">
        //                     Requested (Unblacklist)
        //                 </span>
        //             </a>`;
        //     } else {
        //         btnBlacklist =
        //             `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="requestUnblacklistCandidate(` + vid + `,` + cid + `,'` + full_name + `','` + blacklisted_by + `')">
        //                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
        //                     <path fill="#ababab" d="M225.88 30.12a13.83 13.83 0 0 0-13.7-3.58h-.11L20.14 84.77A14 14 0 0 0 18 110.88l85.61 40.55a2.08 2.08 0 0 1 .95.95L145.12 238a13.87 13.87 0 0 0 12.61 8c.4 0 .81 0 1.21-.05a13.9 13.9 0 0 0 12.29-10.09l58.2-191.93v-.11a13.83 13.83 0 0 0-3.55-13.7Zm-8 10.4l-58.15 191.91v.11a1.88 1.88 0 0 1-1.76 1.45a1.86 1.86 0 0 1-2-1.14l-40-84.36l48.24-48.24a6 6 0 1 0-8.49-8.49L107.52 140l-84.37-40a2 2 0 0 1 .31-3.74h.11l191.91-58.18a1.94 1.94 0 0 1 1.92.52a2 2 0 0 1 .52 1.92Z"/>
        //                 </svg>
        //                 <span class="align-middle my-auto">
        //                     Request Unblacklist
        //                 </span>
        //             </a>`;
        //     }
        // }

        btnGoToBlacklist =
            `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="` + url_media_lokal + `/candidate/blacklisted?c_name=` + encodeURIComponent(full_name) + `">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <path fill="#ababab" d="M18 19H6c-.55 0-1-.45-1-1V6c0-.55.45-1 1-1h5c.55 0 1-.45 1-1s-.45-1-1-1H5a2 2 0 0 0-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2v-6c0-.55-.45-1-1-1s-1 .45-1 1v5c0 .55-.45 1-1 1zM14 4c0 .55.45 1 1 1h2.59l-9.13 9.13a.996.996 0 1 0 1.41 1.41L19 6.41V9c0 .55.45 1 1 1s1-.45 1-1V4c0-.55-.45-1-1-1h-5c-.55 0-1 .45-1 1z"/>
                </svg>
                <span class="align-middle my-auto">
                    Go to Candidate Blacklisted
                </span>
            </a>`;

        btnReasonBlacklist =
            `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="viewBlacklistReason('` + reason_blacklist + `')">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
                    <path fill="#ababab" d="M90 96a6 6 0 0 1 6-6h64a6 6 0 0 1 0 12H96a6 6 0 0 1-6-6Zm6 38h64a6 6 0 0 0 0-12H96a6 6 0 0 0 0 12Zm32 20H96a6 6 0 0 0 0 12h32a6 6 0 0 0 0-12Zm94-106v108.69a13.94 13.94 0 0 1-4.1 9.9l-51.31 51.31a13.94 13.94 0 0 1-9.9 4.1H48a14 14 0 0 1-14-14V48a14 14 0 0 1 14-14h160a14 14 0 0 1 14 14ZM48 210h106v-50a6 6 0 0 1 6-6h50V48a2 2 0 0 0-2-2H48a2 2 0 0 0-2 2v160a2 2 0 0 0 2 2Zm153.52-44H166v35.52Z"/>
                </svg>
                <span class="align-middle my-auto">
                    Blacklist Reason
                </span>
            </a>`;
    } else {
        btnBlacklist =
            `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="blacklistCandidate(` + vid + `,` + cid + `)">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 1.5C6.20156 1.5 1.5 6.20156 1.5 12C1.5 17.7984 6.20156 22.5 12 22.5C17.7984 22.5 22.5 17.7984 22.5 12C22.5 6.20156 17.7984 1.5 12 1.5ZM12 20.7188C7.18594 20.7188 3.28125 16.8141 3.28125 12C3.28125 9.91406 4.01484 7.99688 5.23828 6.49688L17.5031 18.7617C16.0031 19.9852 14.0859 20.7188 12 20.7188ZM18.7617 17.5031L6.49688 5.23828C7.99688 4.01484 9.91406 3.28125 12 3.28125C16.8141 3.28125 20.7188 7.18594 20.7188 12C20.7188 14.0859 19.9852 16.0031 18.7617 17.5031Z" fill="#ABABAB"/>
                </svg>
                <span class="align-middle my-auto">
                    Blacklist
                </span>
            </a>`;
    }

    if (reject['flag'] === 1) {
        btnGoToReject =
            `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="` + url_media_lokal + `/candidate/failed?c_name=` + encodeURIComponent(full_name) + `">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <path fill="#ababab" d="M18 19H6c-.55 0-1-.45-1-1V6c0-.55.45-1 1-1h5c.55 0 1-.45 1-1s-.45-1-1-1H5a2 2 0 0 0-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2v-6c0-.55-.45-1-1-1s-1 .45-1 1v5c0 .55-.45 1-1 1zM14 4c0 .55.45 1 1 1h2.59l-9.13 9.13a.996.996 0 1 0 1.41 1.41L19 6.41V9c0 .55.45 1 1 1s1-.45 1-1V4c0-.55-.45-1-1-1h-5c-.55 0-1 .45-1 1z"/>
                </svg>
                <span class="align-middle my-auto">
                    Go to Candidate Failed
                </span>
            </a>`;

        btnReasonReject =
            `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="viewRejectReason('` + decodeURI(reason_reject) + `', '` + decodeURI(process['status']) + `')">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
                    <path fill="#ababab" d="M90 96a6 6 0 0 1 6-6h64a6 6 0 0 1 0 12H96a6 6 0 0 1-6-6Zm6 38h64a6 6 0 0 0 0-12H96a6 6 0 0 0 0 12Zm32 20H96a6 6 0 0 0 0 12h32a6 6 0 0 0 0-12Zm94-106v108.69a13.94 13.94 0 0 1-4.1 9.9l-51.31 51.31a13.94 13.94 0 0 1-9.9 4.1H48a14 14 0 0 1-14-14V48a14 14 0 0 1 14-14h160a14 14 0 0 1 14 14ZM48 210h106v-50a6 6 0 0 1 6-6h50V48a2 2 0 0 0-2-2H48a2 2 0 0 0-2 2v160a2 2 0 0 0 2 2Zm153.52-44H166v35.52Z"/>
                </svg>
                <span class="align-middle my-auto">
                    Reject Reason
                </span>
            </a>`;
    } else {
        btnReject =
            `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="rejectCandidateApply(` + vid + `,` + cid + `,'` + full_name + `','` + cemail + `')">
                <svg class="fill-primary-red" title="fill" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 22.5C9.21523 22.5 6.54451 21.3938 4.57538 19.4246C2.60625 17.4555 1.5 14.7848 1.5 12C1.5 9.21523 2.60625 6.54451 4.57538 4.57538C6.54451 2.60625 9.21523 1.5 12 1.5C14.7848 1.5 17.4555 2.60625 19.4246 4.57538C21.3938 6.54451 22.5 9.21523 22.5 12C22.5 14.7848 21.3938 17.4555 19.4246 19.4246C17.4555 21.3938 14.7848 22.5 12 22.5ZM12 24C15.1826 24 18.2348 22.7357 20.4853 20.4853C22.7357 18.2348 24 15.1826 24 12C24 8.8174 22.7357 5.76516 20.4853 3.51472C18.2348 1.26428 15.1826 0 12 0C8.8174 0 5.76516 1.26428 3.51472 3.51472C1.26428 5.76516 0 8.8174 0 12C0 15.1826 1.26428 18.2348 3.51472 20.4853C5.76516 22.7357 8.8174 24 12 24V24Z"/>
                    <path d="M6.97034 6.96888C7.04001 6.89903 7.12277 6.84362 7.21389 6.80581C7.30501 6.768 7.40269 6.74854 7.50134 6.74854C7.59999 6.74854 7.69767 6.768 7.78879 6.80581C7.87991 6.84362 7.96267 6.89903 8.03234 6.96888L12.0013 10.9394L15.9703 6.96888C16.0401 6.89914 16.1229 6.84383 16.214 6.80609C16.3051 6.76835 16.4027 6.74893 16.5013 6.74893C16.6 6.74893 16.6976 6.76835 16.7887 6.80609C16.8798 6.84383 16.9626 6.89914 17.0323 6.96888C17.1021 7.03861 17.1574 7.12139 17.1951 7.2125C17.2329 7.30361 17.2523 7.40126 17.2523 7.49988C17.2523 7.59849 17.2329 7.69614 17.1951 7.78725C17.1574 7.87836 17.1021 7.96114 17.0323 8.03088L13.0618 11.9999L17.0323 15.9689C17.1021 16.0386 17.1574 16.1214 17.1951 16.2125C17.2329 16.3036 17.2523 16.4013 17.2523 16.4999C17.2523 16.5985 17.2329 16.6961 17.1951 16.7873C17.1574 16.8784 17.1021 16.9611 17.0323 17.0309C16.9626 17.1006 16.8798 17.1559 16.7887 17.1937C16.6976 17.2314 16.6 17.2508 16.5013 17.2508C16.4027 17.2508 16.3051 17.2314 16.214 17.1937C16.1229 17.1559 16.0401 17.1006 15.9703 17.0309L12.0013 13.0604L8.03234 17.0309C7.96261 17.1006 7.87982 17.1559 7.78872 17.1937C7.69761 17.2314 7.59996 17.2508 7.50134 17.2508C7.40272 17.2508 7.30507 17.2314 7.21396 17.1937C7.12286 17.1559 7.04007 17.1006 6.97034 17.0309C6.90061 16.9611 6.84529 16.8784 6.80756 16.7873C6.76982 16.6961 6.75039 16.5985 6.75039 16.4999C6.75039 16.4013 6.76982 16.3036 6.80756 16.2125C6.84529 16.1214 6.90061 16.0386 6.97034 15.9689L10.9408 11.9999L6.97034 8.03088C6.9005 7.96121 6.84508 7.87844 6.80727 7.78733C6.76946 7.69621 6.75 7.59853 6.75 7.49988C6.75 7.40122 6.76946 7.30354 6.80727 7.21242C6.84508 7.12131 6.9005 7.03854 6.97034 6.96888Z"/>
                </svg>
                <span class="align-middle my-auto">
                    Reject
                </span>
            </a>`;
    }

    if (shortlist['flag'] === 1) {
        if (page.toLowerCase() == 'candidate shortlisted') {
            btnShortlist =
                `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="unshortlistCandidate(` + vid + `,` + cid + `)">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 512 512">
                        <path fill="none" stroke="#ababab" stroke-linecap="round" stroke-miterlimit="10" stroke-width="32" d="m400 148l-21.12-24.57A191.43 191.43 0 0 0 240 64C134 64 48 150 48 256s86 192 192 192a192.09 192.09 0 0 0 181.07-128"/>
                        <path fill="#ababab" d="M464 97.42V208a16 16 0 0 1-16 16H337.42c-14.26 0-21.4-17.23-11.32-27.31L436.69 86.1C446.77 76 464 83.16 464 97.42Z"/>
                    </svg>
                    <span class="align-middle my-auto">
                        Unshortlist
                    </span>
                </a>`;
        }
        btnGoToShortlist =
            `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="` + url_media_lokal + `/candidate/shortlisted?c_name=` + encodeURIComponent(full_name) + `">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <path fill="#ababab" d="M18 19H6c-.55 0-1-.45-1-1V6c0-.55.45-1 1-1h5c.55 0 1-.45 1-1s-.45-1-1-1H5a2 2 0 0 0-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2v-6c0-.55-.45-1-1-1s-1 .45-1 1v5c0 .55-.45 1-1 1zM14 4c0 .55.45 1 1 1h2.59l-9.13 9.13a.996.996 0 1 0 1.41 1.41L19 6.41V9c0 .55.45 1 1 1s1-.45 1-1V4c0-.55-.45-1-1-1h-5c-.55 0-1 .45-1 1z"/>
                </svg>
                <span class="align-middle my-auto">
                    Go to Candidate Shortlisted
                </span>
            </a>`;
    } else {
        btnShortlist =
            `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="shortlistCandidate(` + vid + `, '` + vname + `', ` + cid + `, '` + full_name + `', '` + cemail + `')">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15.8977 15.0563C16.4649 14.7516 17.1141 14.5781 17.8055 14.5781H17.8079C17.8782 14.5781 17.911 14.4938 17.8594 14.4469C17.1404 13.8016 16.319 13.2804 15.429 12.9047C15.4196 12.9 15.4102 12.8977 15.4008 12.893C16.8563 11.8359 17.8032 10.118 17.8032 8.17969C17.8032 4.96875 15.2063 2.36719 12.0024 2.36719C8.7985 2.36719 6.20397 4.96875 6.20397 8.17969C6.20397 10.118 7.15084 11.8359 8.60865 12.893C8.59928 12.8977 8.5899 12.9 8.58053 12.9047C7.53287 13.3477 6.59303 13.9828 5.78443 14.7938C4.98051 15.5962 4.34048 16.5475 3.90006 17.5945C3.46673 18.6198 3.23287 19.7184 3.211 20.8312C3.21037 20.8563 3.21476 20.8812 3.2239 20.9044C3.23304 20.9277 3.24675 20.949 3.26423 20.9669C3.2817 20.9848 3.30258 20.999 3.32564 21.0087C3.3487 21.0184 3.37347 21.0234 3.3985 21.0234H4.8024C4.90318 21.0234 4.98756 20.9414 4.9899 20.8406C5.03678 19.0313 5.761 17.3367 7.04303 16.0523C8.36725 14.7234 10.1297 13.9922 12.0047 13.9922C13.3337 13.9922 14.6087 14.3602 15.7079 15.0492C15.7361 15.067 15.7685 15.077 15.8019 15.0782C15.8352 15.0794 15.8682 15.0719 15.8977 15.0563V15.0563ZM12.0047 12.2109C10.9313 12.2109 9.92115 11.7914 9.15943 11.0297C8.78466 10.6559 8.48754 10.2116 8.28521 9.72248C8.08288 9.23335 7.97933 8.70902 7.98053 8.17969C7.98053 7.10391 8.40006 6.09141 9.15943 5.32969C9.91881 4.56797 10.929 4.14844 12.0047 4.14844C13.0805 4.14844 14.0883 4.56797 14.8501 5.32969C15.2248 5.70349 15.5219 6.14776 15.7243 6.63689C15.9266 7.12603 16.0302 7.65036 16.029 8.17969C16.029 9.25547 15.6094 10.268 14.8501 11.0297C14.0883 11.7914 13.0782 12.2109 12.0047 12.2109ZM20.6251 17.7891H18.6563V15.8203C18.6563 15.7172 18.5719 15.6328 18.4688 15.6328H17.1563C17.0532 15.6328 16.9688 15.7172 16.9688 15.8203V17.7891H15.0001C14.8969 17.7891 14.8126 17.8734 14.8126 17.9766V19.2891C14.8126 19.3922 14.8969 19.4766 15.0001 19.4766H16.9688V21.4453C16.9688 21.5484 17.0532 21.6328 17.1563 21.6328H18.4688C18.5719 21.6328 18.6563 21.5484 18.6563 21.4453V19.4766H20.6251C20.7282 19.4766 20.8126 19.3922 20.8126 19.2891V17.9766C20.8126 17.8734 20.7282 17.7891 20.6251 17.7891Z" fill="#ABABAB"/>
                </svg>
                <span class="align-middle my-auto">
                    Shortlist
                </span>
            </a>`;
    }

    if (process['flag'] === 1) {
        if (process['status'] == 'i') {
            let url_interview = '';
            switch (flow_id) {
                case 73:
                    url_interview = url_media_lokal + '/process/test-bidang-kerja?c_name=' + encodeURIComponent(full_name);
                    break;
                case 74:
                    url_interview = url_media_lokal + '/process/psikotest?c_name=' + encodeURIComponent(full_name);
                    break;
                case 75:
                    url_interview = url_media_lokal + '/process/interview?c_name=' + encodeURIComponent(full_name);
                    break;
                case 76:
                    url_interview = url_media_lokal + '/process/background-check?c_name=' + encodeURIComponent(full_name);
                    break;
                case 77:
                    url_interview = url_media_lokal + '/process/nego-gaji?c_name=' + encodeURIComponent(full_name);
                    break;
                case 78:
                    url_interview = url_media_lokal + '/process/mcu?c_name=' + encodeURIComponent(full_name);
                    break;

                default:
                    break;
            }
            btnGoToProcess =
                `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="` + url_interview + `">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path fill="#ababab" d="M18 19H6c-.55 0-1-.45-1-1V6c0-.55.45-1 1-1h5c.55 0 1-.45 1-1s-.45-1-1-1H5a2 2 0 0 0-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2v-6c0-.55-.45-1-1-1s-1 .45-1 1v5c0 .55-.45 1-1 1zM14 4c0 .55.45 1 1 1h2.59l-9.13 9.13a.996.996 0 1 0 1.41 1.41L19 6.41V9c0 .55.45 1 1 1s1-.45 1-1V4c0-.55-.45-1-1-1h-5c-.55 0-1 .45-1 1z"/>
                    </svg>
                    <span class="align-middle my-auto">
                        Go to Process
                    </span>
                </a>`;
        } else if (process['status'] == 'ol') {
            btnGoToProcess =
                `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="` + url_media_lokal + `/process/offering-letter?c_name=` + encodeURIComponent(full_name) + `">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path fill="#ababab" d="M18 19H6c-.55 0-1-.45-1-1V6c0-.55.45-1 1-1h5c.55 0 1-.45 1-1s-.45-1-1-1H5a2 2 0 0 0-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2v-6c0-.55-.45-1-1-1s-1 .45-1 1v5c0 .55-.45 1-1 1zM14 4c0 .55.45 1 1 1h2.59l-9.13 9.13a.996.996 0 1 0 1.41 1.41L19 6.41V9c0 .55.45 1 1 1s1-.45 1-1V4c0-.55-.45-1-1-1h-5c-.55 0-1 .45-1 1z"/>
                    </svg>
                    <span class="align-middle my-auto">
                        Go to Candidate Offering Letter
                    </span>
                </a>`;
        } else if (process['status'] == 'h') {
            btnGoToProcess =
                `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="` + url_media_lokal + `/process/onboarding?c_name=` + encodeURIComponent(full_name) + `">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path fill="#ababab" d="M18 19H6c-.55 0-1-.45-1-1V6c0-.55.45-1 1-1h5c.55 0 1-.45 1-1s-.45-1-1-1H5a2 2 0 0 0-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2v-6c0-.55-.45-1-1-1s-1 .45-1 1v5c0 .55-.45 1-1 1zM14 4c0 .55.45 1 1 1h2.59l-9.13 9.13a.996.996 0 1 0 1.41 1.41L19 6.41V9c0 .55.45 1 1 1s1-.45 1-1V4c0-.55-.45-1-1-1h-5c-.55 0-1 .45-1 1z"/>
                    </svg>
                    <span class="align-middle my-auto">
                        Go to Candidate Onboarding
                    </span>
                </a>`;
        }
    } else {
        // if (fptk == '-') {
        //     let candidate = {
        //         'candidate_id': cid,
        //         'gender': gender,
        //         'photo': photo,
        //         'full_name': full_name,
        //         'last_position': '-',
        //         'age': age,
        //         'total_exp': total_exp,
        //         'email': cemail,
        //         'vacancy_can_id': vacid,
        //         'source_id': source,
        //     }

        //     btnProcess =
        //         `<a onclick="assignToFPTK('` + btoa(JSON.stringify(candidate)) + `')" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
        //             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
        //                 <path fill="#ababab" d="M22 5.5H9c-1.1 0-2 .9-2 2v9a2 2 0 0 0 2 2h13c1.11 0 2-.89 2-2v-9a2 2 0 0 0-2-2m0 11H9V9.17l6.5 3.33L22 9.17v7.33m-6.5-5.69L9 7.5h13l-6.5 3.31M5 16.5c0 .17.03.33.05.5H1c-.552 0-1-.45-1-1s.448-1 1-1h4v1.5M3 7h2.05c-.02.17-.05.33-.05.5V9H3c-.55 0-1-.45-1-1s.45-1 1-1m-2 5c0-.55.45-1 1-1h3v2H2c-.55 0-1-.45-1-1Z"/>
        //             </svg>
        //             <span class="align-middle my-auto">
        //                 Assign to FPTK
        //             </span>
        //         </a>`;
        // } else {
            btnProcess =
                `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="setInterview(` + vid + `, '` + vname + `', ` + cid + `, '` + cemail + `', '` + full_name + `')">
                    <svg class="stroke-gray-ab" title="stroke" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 4H6C3.79086 4 2 5.79086 2 8V18C2 20.2091 3.79086 22 6 22H18C20.2091 22 22 20.2091 22 18V8C22 5.79086 20.2091 4 18 4Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M8 2V6M16 2V6M2 10H22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="align-middle my-auto">
                        Process
                    </span>
                </a>`;
        // }
    }

    if (lock['flag'] === 1) {
        // if (locked_by == email_user)
        //     lockedAccess = true;
        // else
        lockedAccess = false;
    } else {
        lockedAccess = true;
    }

    // btnApplyHistory =
    //         `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="viewApplyHistory(`+ cid +`)">
    //             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
    //                 <g fill="none" stroke="#ababab" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5">
    //                     <path d="M5.636 18.364A9 9 0 1 0 3 12.004V14"/><path d="m1 12l2 2l2-2m6-4v5h5"/>
    //                 </g>
    //             </svg>
    //             <span class="align-middle my-auto">
    //             History
    //             </span>
    //         </a>`;

    switch (page.toLowerCase()) {
        case 'candidate management':
            if (hired['flag'] == 1) {
                btn = (btnApplyHistory || '')
                btnGoTo = (btnGoToProcess || '');
            } else if (blacklist['flag'] === 1) {
                btn = (btnApplyHistory || '')
                btnGoTo = (btnGoToBlacklist || '');
            } else if (reject['flag'] === 1) {
                btn = (btnApplyHistory || '')
                btnGoTo = (btnGoToReject || '');
            } else if (!lockedAccess) {
                btn = (btnApplyHistory || '') + (btnBlacklist || '');
                btnGoTo = (btnGoToBlacklist || '') + (btnGoToProcess || '');
            } else if (process['flag'] === 1) {
                btn = (btnApplyHistory || '') + (btnBlacklist || '')
                btnGoTo = (btnGoToBlacklist || '') + (btnGoToProcess || '');
            } else {
                btn = (btnApplyHistory || '') + (btnProcess || '') + (btnShortlist || '') + (btnReject || '') + (btnBlacklist || '');
                btnGoTo = (btnGoToShortlist || '') + (btnGoToProcess || '');
            }

            btnGoTo = (btnGoTo != '' && btn != '') ?
                '<hr class="my-3">' + btnGoTo :
                btnGoTo;

            break;

        case 'candidate shortlisted':
            if (hired['flag'] == 1) {
                btn = (btnApplyHistory || '')
                btnGoTo = (btnGoToProcess || '');
            } else if (blacklist['flag'] === 1) {
                btn = (btnApplyHistory || '')
                btnGoTo = (btnGoToBlacklist || '');
            } else if (reject['flag'] === 1) {
                btn = (btnApplyHistory || '')
                btnGoTo = (btnGoToReject || '');
            } else if (!lockedAccess) {
                btn = (btnApplyHistory || '')
                btnGoTo = (btnGoToProcess || '');
            } else if (process['flag'] === 1) {
                btn = (btnApplyHistory || '') + (btnBlacklist || '')
                btnGoTo = (btnGoToBlacklist || '') + (btnGoToProcess || '');
            } else {
                btn = (btnApplyHistory || '') + (btnProcess || '') + (btnShortlist || '') + (btnReject || '') + (btnBlacklist || '');
                btnGoTo = (btnGoToReject || '') + (btnGoToBlacklist || '') + (btnGoToProcess || '');
            }

            btnGoTo = (btnGoTo != '' && btn != '') ?
                '<hr class="my-3">' + btnGoTo :
                btnGoTo;

            break;

        case 'candidate rejected':
            // if (lockedAccess) {
            btn = (btnApplyHistory || '') + (btnBlacklist || '');
            // }

            btnReason = btn != '' ?
                `<hr class="my-3">` + btnReasonReject :
                btnReasonReject;
            btnGoTo = (btnGoToShortlist || '') + (btnGoToBlacklist || '');
            btnGoTo = (btnGoTo != '' && (btn != '' || btnReason != '')) ?
                '<hr class="my-3">' + btnGoTo :
                btnGoTo;
            break;

        case 'candidate blacklisted':
            // if (lockedAccess) {
            btn = (btnApplyHistory || '') + (btnBlacklist || '');
            // }

            btnReason = (btnReasonBlacklist != '' && btn != '') ?
                `<hr class="my-3">` + btnReasonBlacklist :
                btnReasonBlacklist;

            // btnGoTo = (btnGoToShortlist || '') + (btnGoToReject || '');
            btnGoTo = '';
            btnGoTo = (btnGoTo != '' && (btn != '' || btnReason != '')) ?
                '<hr class="my-3">' + btnGoTo :
                btnGoTo;
            break;

        case 'candidate terminated':
            btn = (btnApplyHistory || '');
            break;

        default:
            break;
    }

    let buttons = {
        'btn': btn,
        'btnGoTo': btnGoTo,
        'btnReason': btnReason,
    }

    return buttons;
}

// Process Global Button
function pButton(param) {
    let lock = param['lock'];
    let locked_by = lock['locked_by'];
    let full_name = param['full_name'];
    let locked = false;
    let lockedAccess = false;

    let btnGoTo =
        `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="` + url_media_lokal + `/candidate/locked?c_name=` + encodeURIComponent(full_name) + `">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                <path fill="#ababab" d="M18 19H6c-.55 0-1-.45-1-1V6c0-.55.45-1 1-1h5c.55 0 1-.45 1-1s-.45-1-1-1H5a2 2 0 0 0-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2v-6c0-.55-.45-1-1-1s-1 .45-1 1v5c0 .55-.45 1-1 1zM14 4c0 .55.45 1 1 1h2.59l-9.13 9.13a.996.996 0 1 0 1.41 1.41L19 6.41V9c0 .55.45 1 1 1s1-.45 1-1V4c0-.55-.45-1-1-1h-5c-.55 0-1 .45-1 1z"/>
            </svg>
            <span class="align-middle my-auto">
                Go to Candidate Locked
            </span>
        </a>`;

    if (lock['flag'] === 1) {
        locked = true;
        if (locked_by == email_user)
            lockedAccess = true;
    }

    let button = [
        locked,
        lockedAccess,
        btnGoTo
    ]

    return button;
}

// Loader
function loaderForm(el, state) {
    if (state == "show") {
        el.addClass("d-block").removeClass("d-none");
    } else if (state == "hide") {
        el.addClass("d-none").removeClass("d-block");
    }
}

function ucwords(str) {
    return str.toLowerCase().replace(/\b[a-z]/g, function(letter) {
        return letter.toUpperCase();
    });
}
