"use strict";

var today           = new Date();
var todayStart      = new Date(today.setHours(today.getHours() + 1));
var todayEnd        = new Date(today.setHours(today.getHours() + 1));
var guestSelected   = [];
var guestMinimum    = 0;
var gc_meet_link    = null;
var DTPicker = function() {
    var arrow_date = {
        leftArrow: '<i class="la la-angle-left"></i>',
        rightArrow: '<i class="la la-angle-right"></i>'
    }
    var arrow_time = {
        up: 'la la-angle-up',
        down: 'la la-angle-down'
    }

    // Date & Time Picker
    var dtpicker = function() {
        let el_tmp_date   = $('#formReschedule [name="tmp_date"]');
        let el_date       = $('#formReschedule [name="date"]');
        let el_time_start = $('#formReschedule [name="time_start"]');
        let el_time_end   = $('#formReschedule [name="time_end"]');

        el_tmp_date.datepicker({
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrow_date,
            format: "DD, MM dd",
            autoclose: true,
            // startDate: new Date()
        }).datepicker("setDate", today).on("changeDate", function(e) {
            var date = moment(new Date(e.date)).format('YYYY-MM-DD');

            el_date.val(date);
            $('#formReschedule .datepicker').hide();
        });

        el_time_start.timepicker({
            minuteStep: 1,
            defaultTime: todayStart,
            showSeconds: false,
            showMeridian: false,
            icons: arrow_time
        });

        el_time_end.timepicker({
            minuteStep: 1,
            defaultTime: todayEnd,
            showSeconds: false,
            showMeridian: false,
            icons: arrow_time
        });
    }

    return {
        init: function() {
            dtpicker();
        }
    };
}();

$(document).ready(function() {
    DTPicker.init();

    autocomplete(document.getElementById("re-addGuest"), 'guest');
    autocomplete(document.getElementById("re-addLocation"), 'location');
    $('#formReschedule .select2').select2({ width: "100%" });

    formReschedule();
});

// Form Reschedule preparation
function formReschedule() {
    $("#formReschedule").validate({
        ignore: [],
        rules: {
            title:       { required: true },
            date:        { required: true },
            time_start:  {
                required: true,
                timeLessThan: "#formReschedule [name=time_end]"
            },
            time_end:    {
                required: true,
                timeGreaterThan: "#formReschedule [name=time_start]"
            },
            tz:          { required: true },
            // location:    { required: true },
            description: { required: true },
            // guest:       { email: true },
        },
        messages: {
            title:       { required: "Title is required" },
            date:        { required: "Date is required" },
            time_start:  {
                required: "Start Time is required",
                timeLessThan: "Start Time must be earlier End Time"
            },
            time_end:    {
                required: "End Time is required",
                timeGreaterThan: "Start Time must be earlier End Time"
            },
            tz:          { required: "Timezone is required" },
            location:    { required: "Location is required" },
            description: { required: "Description is required" },
            // guest:       { email: "Please enter a valid email address" },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).find('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            if (guestSelected.length > guestMinimum) {
                let offset = ({
                    'wib': 0,
                    'wita': 1,
                    'wit': 2,
                })[$(form).find('[name=tz]').val()] ?? 0;
                let time_start = $(form).find('[name=time_start]');
                let time_end   = $(form).find('[name=time_end]');

                time_start[0].value = moment(time_start.val(), 'HH:mm:ss').subtract(offset, 'hour').format('HH:mm:ss');
                time_end[0].value   = moment(time_end.val(), 'HH:mm:ss').subtract(offset, 'hour').format('HH:mm:ss');

                let formData = $(form).serializeArray();
                let title    = $('#formReschedule [name=title]').val();
                let gmeet_old = gc_meet_link != null ? '1' : '0';

                formData.push({
                    name: 'gmeet_old',
                    value: gmeet_old
                })

                $('#btn-reschedule').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                $.ajax({
                    method: "post",
                    url: url_media_lokal + "/process/interview/update",
                    dataType: "json",
                    data: formData,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        closeModal();
                        refreshData();

                        if (response.meta.code == '200')
                            getToast("interview", "Reschedule Request has been Submitted", title + " has been rescheduled", "warning");
                        else
                            errorSwal(response.meta);
                    },
                    error: function() {
                        errorSwal();
                    }
                }).always(function() {
                    $('#btn-reschedule').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
                });
            } else $(form).find('[name="guest"]').closest('.form-group').find('.form-text').html('Please add one more guest');
        }
    });

    // Validation trigger
    $("#formReschedule .form-control").on('change keyup', function(e) {
        $(this).valid();

        if ($(e.target).is('#formReschedule [name=time_start]')) $('#formReschedule [name=time_end]').valid();
        else if ($(e.target).is('#formReschedule [name=time_end]')) $('#formReschedule [name=time_start]').valid();
    })

    // Reset Reschedule Form
    $("#modalReschedule").on("hidden.bs.modal", function() {
        guestSelected = [];

        $("#formReschedule").trigger('reset');
        $('#formReschedule .guests').html('');
        $('#formReschedule [name="tmp_date"]').datepicker("setDate", today);
        $('#formReschedule [name="time_start"]').timepicker("setTime", todayStart);
        $('#formReschedule [name="time_end"]').timepicker("setTime", todayEnd);
        $('#formReschedule').find('.form-group').find('.form-text').html('');

        hideRescheduleForm();
        showLoadingReschedule();
    });

    // accept or reject reschedule interview
    let formReqReschedule = $("#form-req-reschedule");
    formReqReschedule.validate({
        ignore: [],
        rules: {
            iid: { required: true },
            vid: { required: true },
            cid: { required: true },
        },
        messages: {
            iid: { required: "Identifier not found!" },
            vid: { required: "Identifier not found!" },
            cid: { required: "Identifier not found!" },
        },
        errorPlacement: function(error, element) {
            $('#req-reschedule-err-msg').html(error.html());
        },
        success: function(msg) {
            $('#req-reschedule-err-msg').html('');
        }
    });

    $('#btn-reject-reschedule').on('click', function(e) {
        e.preventDefault();
        submitReqReschedule('rejected', this);
    });

    $('#btn-accept-reschedule').on('click', function(e) {
        e.preventDefault();
        submitReqReschedule('accepted', this);
    });

    // Submit request reschedule interview
    function submitReqReschedule(type, el) {
        let url = (type == 'accepted') ? 'reschedule/accept' : 'reschedule/reject';

        if (formReqReschedule.valid()) {
            var formData = formReqReschedule.serialize();
            let title    = formData[0].value;

            $(el).addClass('spinner spinner-white spinner-right');
            $.ajax({
                method: "post",
                url: url_media_lokal + '/process/pre-interview/' + url,
                dataType: "json",
                data: formData,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    closeModal();

                    if (response.meta.code == '200')
                        getToast("interview", "Reschedule Request has been " + type, title + " has been Rescheduled", "warning");
                    else
                        errorSwal();
                },
                error: function(xhr) {
                    errorSwal()
                }
            }).always(function() {
                $(el).removeClass('spinner spinner-white spinner-right');
            });
        } else {
            formReqReschedule.validate().focusInvalid();
        }
    }
}

// Suggestion
function autocomplete(inp, type) {
    var currentFocus;
    let toTyping;
    var form = $(inp).closest('form').attr('id');

    inp.addEventListener("keyup", function(e) {
        var keyword = inp.value;

        if (keyword.length >= 3) {
            clearTimeout(toTyping);
            toTyping = setTimeout(() => {
                if (type == "guest") {
                    $.ajax({
                        url: url_api + "/tools/user-list/suggest",
                        type: "POST",
                        dataType: "json",
                        data: { keyword: keyword },
                        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                        success: function(data) {
                            var tmp_users = [];
                            $.each(data.data, function(key, value) {
                                if ($.inArray(value.email_user, $.map(guestSelected, function(v) { return v[0]; })) == -1) {
                                    tmp_users.push([value.email_user, value.name]);
                                }
                            });

                            suggestInput(keyword, tmp_users, type)
                        },
                    });
                } else {
                    $.ajax({
                        url: url_api + "/tools/location/suggest",
                        type: "POST",
                        dataType: "json",
                        data: { keyword: keyword },
                        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                        success: function(data) {
                            var tmp_locs = [];
                            $.each(data.data, function(key, value) {
                                tmp_locs.push(value.address);
                            });

                            suggestInput(keyword, tmp_locs, type)
                        },
                    });
                }
            }, 250);
        }
    });

    inp.addEventListener("keydown", function(e) {
        var x = document.getElementById(inp.id + "autocomplete-list");

        if (x) x = x.getElementsByTagName("div");
        if (e.keyCode == 40) {
            currentFocus++;
            addActive(x);
        } else if (e.keyCode == 38) { //up
            currentFocus--;
            addActive(x);
        } else if (e.keyCode == 13) {
            e.preventDefault();
            if (currentFocus > -1) {
                if (x) x[currentFocus].click();
            }
        }
    });

    function suggestInput(keyword, arr, type) {
        var a, b, i, val = keyword;

        closeAllLists();
        if (!val) { return false; }
        currentFocus = -1;

        a = document.createElement("DIV");
        a.setAttribute("id", inp.id + "autocomplete-list");
        a.setAttribute("class", "autocomplete-items overflow-auto shadow border-radius-8 p-2");
        a.setAttribute("style", "max-height: 200px;");

        inp.parentNode.appendChild(a);

        if (arr.length < 1) closeAllLists();
        for (i = 0; i < arr.length; i++) {
            b = document.createElement("DIV");
            b.className += 'hoverable bg-hover-secondary border-radius-8 px-2 py-1';

            if (type == 'guest') {
                b.innerHTML += arr[i][0];
                b.innerHTML += "<input type='hidden' id='" + arr[i][1] + "' value='" + arr[i][0] + "'>";
                b.addEventListener("click", function(e) {
                    var guestEmail = this.getElementsByTagName("input")[0].value;
                    var guestName = this.getElementsByTagName("input")[0].id;
                    inp.value = '';
                    guestSelected.push([guestEmail, guestName]);
                    updateGuestSelected('#' + form);

                    $(this).closest('form').find('.guests').append(`
                        <div class="d-flex flex-row m-0 mb-2 p-0">
                            <div class="pic_image" style="background-color: #` + genRanHex(6) + `;">` + guestEmail.charAt(0) + `</div>
                            <span class="pic_name text-color-main-text font-size-content-caption align-self-center pl-2" data-email="`+ guestEmail +`">` + guestEmail + `</span>
                            <span class="align-self-center cursor-pointer ml-auto" onclick="deleteGuest($(this))">
                                <svg width="20" height="20" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M20.875 20.875L12.125 12.125M20.875 12.125L12.125 20.875" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                                    <path d="M16.5013 31.0834C24.5555 31.0834 31.0846 24.5542 31.0846 16.5001C31.0846 8.44593 24.5555 1.91675 16.5013 1.91675C8.44715 1.91675 1.91797 8.44593 1.91797 16.5001C1.91797 24.5542 8.44715 31.0834 16.5013 31.0834Z" stroke="#ABABAB" stroke-width="2"/>
                                </svg>
                            </span>
                        </div>
                    `);
                    closeAllLists();
                });
            } else {
                b.innerHTML += arr[i];
                b.innerHTML += "<input type='hidden' value='" + arr[i] + "'>";
                b.addEventListener("click", function(e) {
                    $(this).closest('form').find('[name=location]').val(this.getElementsByTagName("input")[0].value);
                    closeAllLists();
                });
            }
            a.appendChild(b);
        }
    }

    function addActive(x) {
        if (!x) return false;
        removeActive(x);
        if (currentFocus >= x.length) currentFocus = 0;
        if (currentFocus < 0) currentFocus = (x.length - 1);
        x[currentFocus].classList.add("autocomplete-active");
    }

    function removeActive(x) {
        for (var i = 0; i < x.length; i++) {
            x[i].classList.remove("autocomplete-active");
        }
    }

    function closeAllLists(elmnt) {
        var x = document.getElementsByClassName("autocomplete-items");
        for (var i = 0; i < x.length; i++) {
            if (elmnt != x[i] && elmnt != inp) {
                x[i].parentNode.removeChild(x[i]);
            }
        }
    }

    document.addEventListener("click", function(e) {
        closeAllLists(e.target);
    });
}

// Delete guest
function deleteGuest(el) {
    let form        = $(el).closest('form').attr('id');
    var email       = el.parent().find('.pic_name').data('email');
    guestSelected   = $.grep(guestSelected, function(value) { return value[0] != email });

    el.parent().remove();
    updateGuestSelected('#' + form);
}

// Update guest
function updateGuestSelected(form) {
    $(form + ' [name="guestName[]"]').remove();
    $(form + ' [name="guestEmail[]"]').remove();
    $.each(guestSelected, function(index, value) {
        $(form + ' [name="guest"]').parent()
            .append('<input type="hidden" name="guestName[]" value="' + value[1] + '">')
            .append('<input type="hidden" name="guestEmail[]" value="' + value[0] + '">');
    })
}

// Detail Interview
function getInterview(iid, cid, flow_id, flow_desc = "") {
    if (flow_id == 75) guestMinimum = 1;

    $('#rescheduleProcess').html(flow_desc ? flow_desc.toUpperCase() : "PROCESS SCHEDULE");

    $('#modalReschedule').modal('toggle');
    $.ajax({
        type: "POST",
        url: url_api + "/interview/detail-interview",
        dataType: 'json',
        data: {
            interview_id: iid,
            candidate_id: cid,
        },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            gc_meet_link = response.data.gc_meet_link;

            $('#form-req-reschedule [name="vid"]').val(response.data.vacancy_id);
            $('#form-req-reschedule [name="cid"]').val(response.data.candidate_id);
            $('#form-req-reschedule [name="iid"]').val(response.data.interview_id);
            $('#reschedule-can-photo').attr('src', url_photo + '/' + response.data.photo);
            $('#reschedule-can-name').html(response.data.full_name);
            $('#reschedule-can-name').attr('href', '/candidate/profile?id=' + encryptParameterURL(response.data.candidate_id));
            $('#reschedule-vac-name').html(response.data.vacancy_name);
            $('#reschedule-work-location').html(response.data.work_location || "-");
            $('#reschedule-location').html(response.data.location || "-");
            $('#reschedule-notes').html(response.data.other || "-");
            $('#reschedule-tz').html(({
                'wib': '(GMT+07:00) Western Indonesian Time',
                'wita': '(GMT+08:00) Center Indonesian Time',
                'wit': '(GMT+09:00) Eastern Indonesian Time',
            })[response.data.timezone] ?? 'Timezone not defined');
            $('#reschedule-gmeet').html(`<a href="`+ (gc_meet_link || "") +`" class="btn btn-primary border-radius-8 gap-8 btn-sm d-flex mt-1">
                <iconify-icon icon="logos:google-meet" width="18" height="14.84"></iconify-icon>
                Google Meet
            </a>`);
            $('#reschedule-gmeet-url').html(gc_meet_link || "");

            $('#reschedule-req').html(response.data.reschedule_count + ' times');
            if (response.data.request_date_start !== null) {
                let reqDate         = dateFormat3(new Date(response.data.request_date_start)) + ' - ' + dateFormat3(new Date(response.data.request_date_end));
                let reqTimeStart    = new Date('01/01/2022 ' + response.data.request_time_start).toLocaleTimeString('en-us', { hour: '2-digit', minute: '2-digit', hour12: false });
                let reqTimeEnd      = new Date('01/01/2022 ' + response.data.request_time_end).toLocaleTimeString('en-us', { hour: '2-digit', minute: '2-digit', hour12: false });

                $('#reschedule-req-date').html(reqDate);
                $('#reschedule-req-time').html(reqTimeStart + ' - ' + reqTimeEnd);
            }

            let offset = ({
                'wib': 0,
                'wita': 1,
                'wit': 2,
            })[response.data.timezone] ?? 0;
            let interview_date = moment(new Date(response.data.interview_date)).subtract(-offset, 'hour');
            let idate          = interview_date.format('YYYY-MM-DD');
            let tmp_idate      = interview_date.format('dddd, MMMM DD');
            interview_date     = interview_date.format('DD MMMM YYYY');
            let start_time     = moment(response.data.start_time, "HH:mm:ss").subtract(-offset, 'hour').format('HH:mm:ss');
            let end_time       = moment(response.data.end_time, "HH:mm:ss").subtract(-offset, 'hour').format('HH:mm:ss');

            textDate(interview_date, start_time, end_time);

            $('#formReschedule [name="title"]').val(response.data.title).trigger('change');
            $('#formReschedule [name="vid"]').val(response.data.vacancy_id).trigger('change');
            $('#formReschedule [name="cid"]').val(response.data.candidate_id).trigger('change');
            $('#formReschedule [name="iid"]').val(response.data.interview_id).trigger('change');
            // $('#formReschedule [name="tmp_date"]').datepicker('setDate', new Date(idate)).trigger('change');
            $('#formReschedule [name="tmp_date"]').val(tmp_idate).trigger('change');
            $('#formReschedule [name="date"]').val(idate).trigger('change');
            $('#formReschedule [name="time_start"]').timepicker("setTime", start_time);
            $('#formReschedule [name="time_end"]').timepicker("setTime", end_time);
            $('#formReschedule [name="tz"]').val(response.data.timezone).trigger('change');
            $('#formReschedule [name="location"]').val(response.data.location).trigger('change');
            $('#formReschedule [name="description"]').val(response.data.other).trigger('change');

            guestSelected           = [];
            let pic                 = response.data.pic;
            let email               = response.data.email;
            let html_guest          = [];
            let html_guest_input    = [];

            $.each(pic, function(index, value) {
                guestSelected.push([email[index], value]);
                updateGuestSelected('#formReschedule');
                let btnDeleteInterviewer =
                    `<span class="align-self-center cursor-pointer ml-auto" onclick="deleteGuest($(this))">
                        <svg width="20" height="20" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20.875 20.875L12.125 12.125M20.875 12.125L12.125 20.875" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                            <path d="M16.5013 31.0834C24.5555 31.0834 31.0846 24.5542 31.0846 16.5001C31.0846 8.44593 24.5555 1.91675 16.5013 1.91675C8.44715 1.91675 1.91797 8.44593 1.91797 16.5001C1.91797 24.5542 8.44715 31.0834 16.5013 31.0834Z" stroke="#ABABAB" stroke-width="2"/>
                        </svg>
                    </span>`;


                // if (response.data.candidate_email != email[index]) {
                    html_guest.push(`<li> <span class="text-color-high-contrast font-size-paragraphs-text align-self-center pl-2">` + value + ` - ` + email[index] + ` `+ (response.data.candidate_email == email[index] ? '(Candidate)' : '') +`</span> </li>`);
                    html_guest_input.push(`
                        <div class="d-flex flex-row m-0 mb-2 p-0">
                            <div class="pic_image" style="background-color: #` + genRanHex(6) + `;">` + (email[index]).charAt(0) + `</div>
                            <span class="pic_name text-color-main-text font-size-content-caption align-self-center pl-2" data-email="`+ email[index] +`">` + email[index] + ` `+ (response.data.candidate_email == email[index] ? '(Candidate)' : '') +`</span>
                            `+ (response.data.candidate_email != email[index] ? btnDeleteInterviewer : '') +`
                        </div>
                    `);
                // }

            });

            document.getElementById('reschedule-interviewer').innerHTML = html_guest.join('');
            $('#formReschedule .guests')[0].innerHTML = html_guest_input.join('');

            if (gc_meet_link != null) $('#formReschedule [name="cb_gmeet"]').prop('checked', true);
            if (response.data.status == 3) {
                $('#btn-reject-reschedule').show();
                $('#btn-accept-reschedule').show();
                $('#btn-cancel-reschedule').hide();
                $('#btn-show-reschedule').hide();
            }

            hideLoadingReschedule();
        },
        error: function() {
            closeModal();
            errorSwal();
        }
    });
}

// update value date and time start, end
function textDate(date, dateStart, dateEnd, offset = 0) {
    let ts_text = moment(dateStart, 'HH:mm:ss').subtract(-offset, 'hour').format('HH:mm');
    let te_text = moment(dateEnd, 'HH:mm:ss').subtract(-offset, 'hour').format('HH:mm');

    $('#reschedule-date').html(date);
    $('#reschedule-time').html(ts_text + ' - ' + te_text);
}

// Hide Loading Reschedule
function hideLoadingReschedule() {
    $('#loading-reschedule').hide();
    $('#reschedule').show('slow');
}

// Show Loading Reschedule
function showLoadingReschedule() {
    $('#reschedule').hide();
    $('#loading-reschedule').show();
}

// Hide Reschedule Form
function hideRescheduleForm() {
    $('#formReschedule').hide();
    $('#form-req-reschedule').fadeIn(250);
}

// Show Reschedule Form
function showRescheduleForm() {
    $('#form-req-reschedule').hide();
    $('#formReschedule').fadeIn(250);
}
