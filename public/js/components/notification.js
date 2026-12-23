"use strict";

function showNoDataNotif(type) {
    $('.notif-content-wrapper').hide();
    $('#loading-notif').hide();
    $('#no-data-notif-type').html(type);
    $('#no-data-notif').show();
}

function showLoadingNotif() {
    $('#no-data-notif').hide();
    $('.notif-content-wrapper').hide();
    $('#loading-notif').show();
}

function hideLoadingNotif() {
    $('#loading-notif').hide();
    $('.notif-content-wrapper').show();
}

function showLoadingNotifMore() {
    $('#btn-notif').hide();
    $('#loading-notif-more').show();
}

function hideLoadingNotifMore() {
    $('#loading-notif-more').hide();
    $('#btn-notif').show();
}

function changeNotifActive(type) {
    $('.notif.notif-active').removeClass(' notif-active');
    $('.notif[data-type='+ type +']').addClass(' notif-active');
}

function notifActive(type) {
    changeNotifActive(type);
    // getNotification(type)
}

function dateNotif(date) {
    return date.toLocaleString('en-us', { day: 'numeric', month: 'long', year: 'numeric' }) + ', ' +
        date.toLocaleTimeString('en-us', { hour: '2-digit', minute: '2-digit', hour12: false });
}

function getNotification(type, page = 1) {
    let url = url_api_mika + '/' + type + '-notification';
    page = parseInt(page);

    if (page > 1) showLoadingNotifMore();
    else showLoadingNotif();

    if ($('.notif.notif-active').html().toLowerCase() != type.toLowerCase()) changeNotifActive();

    $.ajax({
        url: url,
        type: "POST",
        dataType: "json",
        data: {
            limit: 10,
            page: page
        },
        beforeSend: function(xhr) { xhr.setRequestHeader("Authorization", "Bearer " + token) },
        success: function(response) {
            if (response.meta.code == '200') {
                var next_page = page + 1;
                var btn_notif = $('#btn-notif');
                if (btn_notif.data('type') != 'type') $('.notif-content-wrapper').scrollTop(0);
                btn_notif.data({ 'type': type, 'page': next_page });

                var notif = '';
                $.each(response.data.data, function(index, value) {
                    let message = '';
                    let url = '#';
                    let flow_url = '';
                    let type_status = '';
                    let notif_date = dateNotif(new Date(value.date));
                    let status = (value.read_status == '1')
                        ? 'read'
                        : '';

                    if (value.type == 'apply') {
                        url = url_media_lokal + '/process/'+ flow_url +'?c_name=' + encodeURIComponent(value.full_name);
                        message = 'Has applied for ' + value.vacancy_name;
                    } else if (value.type == 'interview') {
                        type_status = ({
                            1: 'Has been scheduled for',
                            3: 'Want to reschedule for',
                        })[value.status] ?? 'Notification for';
                        flow_url = ({
                            73: 'test-bidang-kerja',
                            74: 'psikotest',
                            75: 'interview',
                            76: 'background-check',
                            77: 'nego-gaji',
                            78: 'mcu',
                        })[value.flow_id] ?? '';
                        url = url_media_lokal + '/candidate/management?c_name=' + encodeURIComponent(value.full_name);
                        message = type_status + ' ' + value.flow_desc + ' - ' + value.vacancy_name;
                    } else if (value.type == 'fptk') {
                        type_status = ({
                            0: 'Has been requested by ',
                            1: 'Has been approved by ',
                            2: 'Has been rejected by ',
                            3: 'Has been published',
                        })[value.status] ?? '';

                        url       = url_media_lokal + '/job/requisition?v_name=' + encodeURIComponent(value.vacancy_name);
                        message   = type_status + ' ' + `<b>${value.name}</b>`;

                        status = (value.read_date == null)
                        ? ''
                        : 'read';
                    } else if (value.type == 'form') {
                        url = url_media_lokal + '/process/onboarding?c_name=' + encodeURIComponent(value.full_name)
                        message = `Has completed candidate form`
                    }

                    if(type != 'fptk') {
                        notif += `
                                <a class="row bg-hover-secondary border-radius-8 mt-0 mb-4 mx-0 py-2 px-4" href="#" onclick="readNotification(` + value.id + `, '` + value.type + `', '` + status + `', '` + url + `')">
                                    <div class="col-2 d-flex align-self-center m-0 p-0">
                                        <span class="symbol symbol-40">
                                            <img class="img-notif" alt="photo" src="` + url_photo + `/` + value.photo + `" onerror="this.src='` + url_media_lokal + `/media/candidate.png'" loading="lazy"/>
                                        </span>
                                    </div>

                                    <div class="col-9 d-flex flex-column m-0 p-0">
                                        <span class="text-color-main-text font-size-paragraphs-text font-weight-bold line-height-1 pb-1">` + value.full_name + `</span>
                                        <span class="text-color-main-text font-size-paragraphs-label pb-1">` + message + `</span>
                                        <span class="text-color-disabled-contrast font-size-paragraphs-label pb-1">` + notif_date + `</span>
                                    </div>
                                    <div class="col-1 d-flex align-self-center m-0 p-0">
                                        <svg class="notif-status ` + status + ` m-auto" width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect width="8" height="8" rx="4" fill="#20229B"/>
                                        </svg>
                                    </div>
                                </a>
                            `;
                    } else {
                        let type_notif = `${value.type}_${value.status}`

                        notif += `
                                <a class="row bg-hover-secondary border-radius-8 mt-0 mb-4 mx-0 py-2 px-4" href="#" onclick="readNotification(` + value.id + `, '` + type_notif + `', '` + status + `', '` + url + `')">
                                    <div class="col-11 d-flex flex-column m-0 p-0">
                                        <span class="text-color-main-text font-size-paragraphs-text font-weight-bold line-height-1 pb-1">` + value.vacancy_name + `</span>
                                        <span class="text-color-main-text font-size-paragraphs-label pb-1">` + message + `</span>
                                        <span class="text-color-disabled-contrast font-size-paragraphs-label pb-1">` + notif_date + `</span>
                                    </div>
                                    <div class="col-1 d-flex align-self-center m-0 p-0">
                                        <svg class="notif-status ` + status + ` m-auto" width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect width="8" height="8" rx="4" fill="#20229B"/>
                                        </svg>
                                    </div>
                                </a>
                            `;
                    }
                });

                if (page == 1) {
                    if (response.data.data.length == 0) {
                        showNoDataNotif(type);
                    } else {
                        $('.notif-content').html(notif);
                        hideLoadingNotif();

                        if (next_page <= response.data.last_page) btn_notif.show();
                        else btn_notif.hide();
                    }
                } else if (next_page <= response.data.last_page) {
                    $('.notif-content').append(notif);
                    hideLoadingNotifMore();
                } else {
                    $('.notif-content').append(notif);
                    $('#loading-notif-more').hide();
                }
            }
        },
    });
}

function readNotification(id, type, status, url) {
    $('.dropdown-menu.show').removeClass('show');
    switchPage('Add New Menu', url);

    if (status != 'read') {
        $.ajax({
            url: url_api_mika + '/read-notification',
            type: "POST",
            dataType: "json",
            data: {
                id: id,
                type: type
            },
            beforeSend: function(xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + token);
            },
            success: function(r) {
                getBubbleUnread();
            },
        });
    }
}

$(document).ready(function() {
    // getNotification('applicants', 1);
    $('#btn-notif').on('click', function() {
        var type = $(this).data('type');
        var page = $(this).data('page');

        // getNotification(type, page);
    });

    $('.dropdown-menu.dorpdown-notif').on('hidden.bs.dropdown', function(e) {
        scrollOn();
        $('#btn-notif').data({ 'type': 'applicants', 'page': '1' }).show();
    })

    $('.dropdown-menu.dorpdown-notif').on('show.bs.dropdown', function(e) {
        scrollOff()
    })
});
