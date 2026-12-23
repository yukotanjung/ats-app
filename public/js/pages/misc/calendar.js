"use strict";

var calendar = null;
var TODAY_START = new Date(moment().startOf('month'))
var TODAY_END = new Date(moment().endOf('month'))
var todayDate = moment().startOf('second'); // date now
var TN = todayDate.format('HH:mm:ss') // time now
var TODAY = new Date(todayDate.format('YYYY-MM-DD'))

var pencil = `<iconify-icon style="color: black;" icon="ph:pencil-simple" width="15" height="15"></iconify-icon>`;
var trash = `<iconify-icon style="color: black;" icon="ph:trash" width="15" height="15"></iconify-icon>`;
var close = `<iconify-icon style="color: black;" icon="material-symbols:close-rounded" width="15" height="15"></iconify-icon>`;
var guests = `<iconify-icon style="color: black;" icon="bi:people" width="24" height="24"></iconify-icon>`;

function getDayName(dateStr) {
    var date = new Date(dateStr);
    return date.toLocaleDateString('en-US', { weekday: 'long' });
}

function getMonthName(dateStr) {
    var date = new Date(dateStr);
    return date.toLocaleDateString('en-US', { month: 'long' });
}

function getTime(dateStr) {
    var date = new Date(dateStr);
    return date.toLocaleString('en-US', { hour: 'numeric', minute: 'numeric', hour12: true });
}

function deleteEvent(eid, calendar) {
    Swal.fire({
        title: "Are you sure?",
        text: "Deleted events can't be recover",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes"
    }).then(function(result) {
        if (result.value) {
            $.ajax({
                type: "GET",
                url: url_media_lokal + '/calendar/delete-event',
                data: { event_id: eid },
                success: function(response) {
                    if (response.code == 200) {
                        getToast("interview", "Event has been deleted!", "Event has been deleted!", "success");
                        showLoadingCalendar();
                        calendar.refetchEvents();
                    } else swal(response.message, 'error');
                },
                error: function(xhr) {
                    Swal.fire({
                        title: "Oops! Something wrong just happened!",
                        text: xhr.responseText,
                        icon: "error",
                        confirmButtonText: "Dismiss"
                    })
                }
            });
        }
    });
}

function hideCalendarLoading(content) {
    document.getElementById('content_cal').innerHTML = content;
    $('#loading_cal').hide();
    $('#content_cal').fadeIn('250');
}

function showLoadingCalendar() {
    $(".fc-view-container").hide();
    $("#kt_calendar").append(`
        <div id="loading-calendar" class="text-center w-100 py-4">
            <div class="ssc-square border-radius-8 w-100" style="height: 500px"></div>
        </div>
    `);
}

function hideLoadingCalendar() {
    $("#loading-calendar").remove();
    $('.fc-view-container').show();
}

function fulldate(date) {
    return date.getFullYear() + '-' + ("0" + (date.getMonth() + 1)).slice(-2) + '-' + ("0" + date.getDate()).slice(-2);
}

function fulldateNormal(date) {
    return moment(date).format('YYYY-MM-DD');
}

function fulldatetime(date) {
    return date.getFullYear() + '/' + ("0" + (date.getMonth() + 1)).slice(-2) + '/' + ("0" + date.getDate()).slice(-2) + ", " + date.getHours() + ":" + date.getMinutes();
}

var KTCalendarBasic = function() {
    return {
        //main function to initiate the module
        init: function() {
            var calendarEl = document.getElementById('kt_calendar');
            
            if (calendar == null) {
                calendar = new FullCalendar.Calendar(calendarEl, {
                    plugins: ['bootstrap5', 'interaction', 'dayGrid', 'timeGrid'],
                    themeSystem: 'bootstrap5',
                    isRTL: KTUtil.isRTL(),
                    header: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,dayGridWeek,dayGridDay'
                    },
                    allDayDefault: false,
                    height: 800,
                    contentHeight: 780,
                    aspectRatio: 3, // see: https://fullcalendar.io/docs/aspectRatio
                    nowIndicator: true,
                    now: fulldate(TODAY) + 'T' + TN,
                    views: {
                        dayGridMonth: {
                            eventLimit: 3,
                            buttonText: 'month'
                        },
                        timeGridWeek: {
                            eventLimit: 3,
                            buttonText: 'week'
                        },
                        timeGridDay: { buttonText: 'day' }
                    },
                    defaultView: 'dayGridMonth',
                    defaultDate: fulldate(TODAY),
                    displayEventTime: false,
                    editable: false,
                    eventLimit: true, // allow "more" link when too many events
                    navLinks: true,
                    loading: function(isLoading) {
                        if (isLoading == true) showLoadingSwal();
                        else swal.close();
                    },
                    events: {
                        url: url_media_lokal + '/calendar/data',
                        method: 'GET',
                        extraParams: function() {},
                        failure: function(xhr) {
                            // console.log(xhr.responseJSON);
                            Swal.fire({
                                title: "Oops! Something wrong just happened!",
                                text: "There was an error while fetching events!",
                                icon: "error",
                                confirmButtonText: "Dismiss"
                            })
                        },
                        success: function() {
                            hideLoadingCalendar();
                        }
                    },
                    eventClick: function(info) {
                        console.log(info);
                        info.jsEvent.preventDefault();
                        var element = $(info.el);
    
                        let event_id = info.event.extendedProps.gc_event_id;
                        let interview_id = info.event.id;
                        let candidate_id = info.event.extendedProps.cid;
                        let full_name = info.event.extendedProps.full_name;
                        if (info.event.extendedProps && info.event.extendedProps.description) {
                            // date
                            let dateStart = new Date(info.event.start);
                            let dateEnd = new Date(info.event.end);
                            let fullDateStart = fulldatetime(dateStart);
                            let fullDateEnd = fulldatetime(dateEnd);
                            let dateInterview = getDayName(fullDateStart) + ', ' + getMonthName(fullDateStart) + ' ' + dateStart.getDate() + ' . ' + getTime(fullDateStart) + ' - ' + getTime(fullDateEnd);
    
                            // tools
                            if (new Date() <= new Date(dateStart)) {
                                var tools = `
                                <div class="d-flex gap-4 align-items-center justify-content-end">
                                    <button class="btn btn-link m-0 p-0" id="reschedule" onclick="cal_reschedule('`+ interview_id +`', '`+ candidate_id +`')">
                                        <span id="pencil_svg"></span>
                                    </button>
                                    <button class="btn btn-link m-0 p-0" id="deleteEvent" onclick="cal_deleteEvent('`+ interview_id +`')">
                                        <span id="trash_svg"></span>
                                    </button>
                                    <button class="btn btn-link m-0 p-0" id="closePopover">
                                        <span id="close_svg"></span>
                                    </button>
                                </div>`;
                            } else {
                                var tools = `
                                <div class="d-flex gap-4 align-items-center justify-content-end">
                                    <button class="btn btn-link m-0 p-0" id="closePopover">
                                        <span id="close_svg"></span>
                                    </button>
                                </div>`;
                            }
    
                            // pic
                            let email = info.event.extendedProps.email;
                            let pic = info.event.extendedProps.pic;
                            let pic_length = pic.length;
                            let pic_names = [];
                            let pic_yes = 0;
                            let pic_awaiting = 0;
    
                            $.ajax({
                                method: "post",
                                url: url_api + '/calendar/detail-event',
                                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                                dataType: 'json',
                                data: { 'event_id': event_id },
                                beforeSend: function(xhr) {
                                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                                    element.data('content', `
                                        <div class="row border-radius-8 h-auto py-4 px-6 m-0" style="width: 300px;">
                                            <div class="col-12 overlay overlay-block h-100 w-100 p-20" id="loading_cal">
                                                <div class="overlay-wrapper"></div>
                                                <div class="overlay-layer bg-transparent">
                                                    <div class="spinner spinner-track spinner-primary mr-4"></div>
                                                </div>
                                            </div>
                                            <div class="col-12 row m-0 p-0" id="content_cal"></div>
                                        </div>
                                    `);
                                    element.data('html', true);
                                    element.data("toggle", 'popover');
                                    element.data("trigger", 'click');
                                    element.data('placement', 'bottom');
                                    KTApp.initPopover(element);
                                    element.popover('show');
                                },
                                success: function(response) {
                                    // gmeet
                                    let link = '';
                                    let gmeet_link = info.event.extendedProps.gc_meet_link;
                                    if (gmeet_link != '' && gmeet_link != null && gmeet_link != undefined && new Date(dateStart) >= new Date()) {
                                        link = `
                                            <div class="col-2 align-self-center m-0 p-0">
                                                <img class="m-auto" src="/media/figma/gmeet.png" alt="" height="20" width="20">
                                            </div>
                                            <div class="col-10 d-flex flex-column m-0 p-0">
                                                <a href="` + gmeet_link + `" class="btn btn-primary border-radius-8 text-color-white font-size-content-label-medium mr-auto py-1 px-2" id="meet_url_btn">Join with Google Meet</a>
                                            </div>
                                            <div class="col-2 m-0 pt-0 pb-4 px-0"></div>
                                            <div class="col-10 m-0 pt-0 pb-4 line-height-normal px-0">
                                                <span class="text-color-disabled-contrast font-size-display-tiny-letters">` + gmeet_link + `</span>
                                            </div>
                                        `;
                                    }
    
                                    // pic
                                    console.log(pic);
                                    console.log(email);
                                    $.each(pic, function(index, value) {
                                        if (pic_length === 1 && value == '0') return false;
                                        else {
                                            if ($.inArray(email[index], response.data.attendees) !== -1 && 
                                                response.data.attendees.responseStatus != 'accepted') pic_yes += 1;
                                            else pic_awaiting += 1;

                                            let name = value;
                                            let intials = name.charAt(0);
                                            let is_candidate = (full_name == name) ? ' (Candidate)' : '';
                                            pic_names.push(`
                                                <div class="d-flex flex-row m-0 pt-0 pb-2 px-0">
                                                    <div class="pic_image" style="background-color: #` + genRanHex(6) + `;">` + intials + `</div>
                                                    <span class="text-color-high-contrast font-size-content-caption pl-2">` + name + is_candidate + `</span>
                                                </div>
                                            `);
                                        }
                                    })
    
                                    var fullHtml = `
                                        <div class="col-12 m-0 pt-0 pb-4 px-0" id="tools_cal">`+ tools +`</div>
                                        <div class="col-2 m-0 pt-0 pb-4 px-0"></div>
                                        <div class="col-10 d-flex flex-column m-0 pt-0 pb-4 px-0">
                                            <span class="text-color-main-text font-size-heading-2" id="title">` + info.event.title + `</span>
                                            <span class="text-color-main-text font-size-content-caption" id="time">` + dateInterview + `</span>
                                        </div>
                                        <div class="col-12 row m-0 p-0" id="meet_url_cal">` + link + `</div>
                                        <div class="col-2 align-self-top m-0 pt-1 pb-4 px-0"><span id="guests_svg"></span></div>
                                        <div class="col-10 d-flex flex-column line-height-normal m-0 pt-0 pb-4 px-0">
                                            <span class="text-color-main-text font-size-content-caption-medium">` + pic_length + ` guests</span>
                                            <span class="text-color-disabled-contrast font-size-display-tiny-letters pt-1">` + pic_yes + ` yes</span>
                                            <span class="text-color-disabled-contrast font-size-display-tiny-letters">` + pic_awaiting + ` awaiting</span>
                                        </div>
                                        <div class="col-2 align-self-top m-0 pt-0 pb-2 px-0"></div>
                                        <div class="col-10 d-flex flex-column m-0 pt-0 pb-2 px-0">` + pic_names.join('') + `</div>
                                    `;
    
                                    hideCalendarLoading(fullHtml);
                                    $('#pencil_svg').prop('outerHTML', pencil);
                                    $('#trash_svg').prop('outerHTML', trash);
                                    $('#close_svg').prop('outerHTML', close);
                                    $('#guests_svg').prop('outerHTML', guests);
                                },
                                error: function(e) {
                                    // pic                             
                                    $.each(pic, function(index, value) {
                                        if (pic_length === 1 && value == '0') return false;
                                        else {
                                            let name = value;
                                            let intials = name.charAt(0);
                                            pic_names.push(`
                                                <div class="d-flex flex-row m-0 pt-0 pb-2 px-0">
                                                    <div class="pic_image" style="background-color: #` + genRanHex(6) + `;">` + intials + `</div>
                                                    <span class="text-color-high-contrast font-size-content-caption align-self-center pl-2">` + name + `</span>
                                                </div>
                                            `);
                                        }
                                    })
    
                                    var fullHtml = `
                                        <div class="col-12 m-0 pt-0 pb-4 px-0" id="tools_cal">`+ tools +`</div>
                                        <div class="col-2 m-0 pt-0 pb-4 px-0"></div>
                                        <div class="col-10 d-flex flex-column m-0 pt-0 pb-4 px-0">
                                            <span class="text-color-main-text font-size-heading-2" id="title">` + info.event.title + `</span>
                                            <span class="text-color-main-text font-size-content-caption" id="time">` + dateInterview + `</span>
                                        </div>
                                        <div class="col-2 align-self-top m-0 pt-1 pb-4 px-0"><span id="guests_svg"></span></div>
                                        <div class="col-10 d-flex flex-column line-height-normal m-0 pt-0 pb-4 px-0">
                                            <span class="text-color-main-text font-size-content-caption-medium">` + pic_length + ` guests</span>
                                            <span class="text-color-disabled-contrast font-size-display-tiny-letters pt-1">` + pic_yes + ` yes</span>
                                            <span class="text-color-disabled-contrast font-size-display-tiny-letters">` + pic_awaiting + ` awaiting</span>
                                        </div>
                                        <div class="col-2 align-self-top m-0 pt-0 pb-2 px-0"></div>
                                        <div class="col-10 d-flex flex-column m-0 pt-0 pb-2 px-0">` + pic_names.join('') + `</div>
                                    `;
    
                                    hideCalendarLoading(fullHtml);
                                    $('#close_svg').prop('outerHTML', close);
                                    $('#guests_svg').prop('outerHTML', guests);
                                }
                            });
                        }
    
                        $('#kt_wrapper, #kt_aside').on('click', function(e) {
                            if (!element.is(e.target) &&
                                element.has(e.target).length === 0 &&
                                $('.popover').has(e.target).length === 0) {
                                    element.popover('hide');
                            }
                        });
    
                        $(document).on('click', '#closePopover, #reschedule, #deleteEvent', function(e) {
                            element.popover('hide');
                        });
                    },
                    customButtons: {
                        prev: {
                            click: function(e) {
                                e.stopPropagation();
                                e.stopImmediatePropagation();
                                $('.popover.show').popover('hide');
    
                                calendar.removeAllEvents();
                                calendar.prev();
                            }
                        },
                        next: {
                            click: function(e) {
                                e.stopPropagation();
                                e.stopImmediatePropagation();
                                $('.popover.show').popover('hide');
                                
                                calendar.removeAllEvents();
                                calendar.next();
                            }
                        },
                        today: {
                            text: 'TODAY',
                            click: function(e) {
                                e.stopPropagation();
                                e.stopImmediatePropagation();
                                $('.popover.show').popover('hide');
                                
                                calendar.removeAllEvents();
                                calendar.today();
                            }
                        },
                    },
                });

                calendar.render();
                calendar.today();
                showLoadingCalendar();
            }
        }
    };
}();

$(document).ready(function() {
    pageTools(url_media_lokal, [
        [url_media_lokal, 'Dashboard'],
        ['#', 'Calendar'],
    ]);

    KTCalendarBasic.init();
});

function cal_reschedule(iid, cid) {
    getInterview(iid, cid, '', '', calendar);
}

function cal_deleteEvent(iid) {
    deleteEvent(iid, calendar);
}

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

function refreshData() {
    calendar.refetchEvents();
}