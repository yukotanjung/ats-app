"use strict";

var s_today           = new Date();
var s_todayStart      = new Date(s_today.setHours(s_today.getHours() + 1));
var s_todayEnd        = new Date(s_today.setHours(s_today.getHours() + 1));
var s_guestSelected   = [];
var s_guestMinimum    = 0;
var Dropzone          = null;
var DTPickerSchedue   = function() {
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
        let el_tmp_date   = $('#formSchedule [name="tmp_date"]');
        let el_date       = $('#formSchedule [name="date"]');
        let el_time_start = $('#formSchedule [name="time_start"]');
        let el_time_end   = $('#formSchedule [name="time_end"]');

        el_tmp_date.datepicker({
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrow_date,
            format: "DD, MM dd",
            autoclose: true,
            // startDate: new Date()
        }).datepicker("setDate", s_today).on("changeDate", function(e) {
            var date = moment(new Date(e.date)).format('YYYY-MM-DD');

            el_date.val(date);
            $('#formSchedule .datepicker').hide();
        });

        el_time_start.timepicker({
            minuteStep: 1,
            defaultTime: s_todayStart,
            showSeconds: false,
            showMeridian: false,
            icons: arrow_time
        });

        el_time_end.timepicker({
            minuteStep: 1,
            defaultTime: s_todayEnd,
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
var DZAttachmentInterview = function() {
    Dropzone = $('#i_attachment').dropzone({
        url: url_media_lokal + "/upload-file/attachment", // Set the url for your upload script location
        paramName: "file", // The name that will be used to transfer the file
        // maxFiles: 5,
        maxFilesize: 2, // MB
        addRemoveLinks: true,
        uploadMultiple: true,
        parallelUploads: 1,
        acceptedFiles: "image/jpg,image/jpeg,image/png,application/pdf",
        accept: function(file, done) {
            done();
        },
        sending: function(file, xhr, formData) {
            formData.append("_token", $('meta[name="csrf-token"]').attr('content'));
        },
        successmultiple: function(file, response) {
            response.forEach(element => {
                $('#formEmailTemplate').append(`<input type="hidden" class="i_attachments" data-filename="`+ element +`" name="filename[]" value=`+ element +` required>`);
            });
        },
        removedfile: function(file) {
            file.previewElement.remove();

            let name = JSON.parse(file.xhr.responseText)[0];
            // console.log(file);
            // console.log(JSON.parse(file.xhr.responseText)[0]);
            // console.log($(`#formSchedule .i_attachments[data-filename="`+ name +`"]`).remove());
            // console.log($(`#formSchedule`).serializeArray());
            // $(`#formSchedule .i_attachments[data-filename="`+ name +`"]`).remove();

            $.ajax({
                type: 'POST',
                url: url_media_lokal + '/upload-file/attachment/remove',
                data: { filename: name },
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            });
        }
    });
}

$(document).ready(function() {
    DTPickerSchedue.init();

    DZAttachmentInterview();
    textDateSchedule(s_today, s_todayStart, s_todayEnd);
    autoCompleteSchedule(document.getElementById("addGuest"), 'guest');
    autoCompleteSchedule(document.getElementById("addLocation"), 'location');

    $('#formSchedule .select2').select2({ width: "100%" });
    $('#formEmailTemplate .select2').select2({ width: "100%" });
    $('#formSchedule .summernote').summernote(snOptions);
    $('#formEmailTemplate .summernote').summernote(snOptions);

    formSchedule();
    searchFlow();
});

// Form Schedule preparation
function formSchedule() {
    // Validate Form Flow
    $("#formFlow").validate({
        ignore: [],
        rules: {
            flow_id: { required: true },
        },
        messages: {
            flow_id: { required: "Interview Flow is required" },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            // let flow = $('#formFlow [name=flow_id]:checked').data('flow');
            // let vname =  $('#formSchedule [name="vname"]').val();
            // let title = flow + ' - ' + vname;
            // let desc  = "Recruitment flow for " + vname;
            // nextToSchedule(title, desc);

            $('#btn-flow-next').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            $.ajax({
                method: "post",
                url: url_api + '/master/email-by-flow',
                data: { flow_id: $(form).find('[name=flow_id]:checked').val() },
                beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                success: function(response) {
                    if (response.meta.code == 200){
                        $('#formEmailTemplate').trigger('reset');
                        $('#formEmailTemplate [name=content]').summernote('reset');
                        $('#formEmailTemplate [name=subject]').closest('.form-group').hide();
                        $('#formEmailTemplate [name=content]').closest('.form-group').hide();

                        let el = $("#template_id");
                        el.html("<option disabled></option>");
                        if (response.data.length > 0) {
                            $.each(response.data, function(key, value) {
                                if (key == 0)
                                    el.append(`<option value="` + value.email_id + `" data-subject="`+ encodeURI(value.subject) +`" data-content="`+ encodeURI(value.message) +`" selected>` + titleCase(value.template_name) + `</option>`);
                                else
                                    el.append(`<option value="` + value.email_id + `" data-subject="`+ encodeURI(value.subject) +`" data-content="`+ encodeURI(value.message) +`">` + titleCase(value.template_name) + `</option>`);
                            });
                            el.append(`<option value="-1" data-subject="" data-content="">Manual</option>`);
                            $('#formEmailTemplate [name=send_email][value=1]').prop('checked', true);
                        } else {
                            el.append(`<option value="-1" data-subject="" data-content="" selected>Manual</option>`);
                            $('#formEmailTemplate [name=send_email][value=2]').prop('checked', true);
                        }
                        $('#formEmailTemplate [name=send_email]').change();
                        $('.divHospital, .divHospitalCustom').addClass('d-none');

                        let flow_id = $('#formFlow [name=flow_id]:checked').val();
                        let flow = $('#formFlow [name=flow_id]:checked').data('flow');
                        let vname =  $('#formSchedule [name="vname"]').val();
                        let title = flow + ' - ' + vname;
                        let desc  = "Tahapan " + flow + " untuk posisi " + vname;

                        nextToSchedule(title, desc, flow_id);
                    } else {
                        errorSwal(response.meta);
                    }
                },
                error: function() {
                    errorSwal();
                }
            }).done(function() {
                $('#btn-flow-next').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            });
        }
    });

    // Validate Form Schedule
    $("#formSchedule").validate({
        ignore: [],
        rules: {
            title:       { required: true },
            date:        { required: true },
            time_start:  {
                required: true,
                // timeLessThan: "#formSchedule [name=time_end]"
            },
            time_end:    {
                required: true,
                // timeGreaterThan: "#formSchedule [name=time_start]"
            },
            tz:          { required: true },
            // location:    { required: true },
            description: { required: true },
        },
        messages: {
            title:       { required: "Title is required" },
            date:        { required: "Date is required" },
            time_start:  {
                required: "Start Time is required",
                // timeGreaterThan: "Start Time must be earlier End Time"
            },
            time_end:    {
                required: "End Time is required",
                // timeGreaterThan: "End Time must be after Start Time"
            },
            tz:          { required: "Timezone is required" },
            // location:    { required: "Location is required" },
            description: { required: "Description is required" },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
            $('#btn-interview-next').prop('disabled', true);
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
            $('#btn-interview-next').prop('disabled', false);
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            if (s_guestSelected.length > s_guestMinimum) {
                nextToEmail();
                $('#template_id').change();
            } else {
                $(form).find('[name="guest"]').closest('.form-group').find('.form-text').html('Please add one more guest');
            }
        }
    });

    // Validate Form Email Template
    $("#formEmailTemplate").validate({
        ignore: [],
        rules: {
            template_id: { required: true },
            subject:     { required: true },
            content:     { required: true },
        },
        messages: {
            template_id: { required: "Email Template is required" },
            subject:     { required: "Subject is required" },
            content:     { required: "Content is required" },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
            $('#btn-flow-submit').prop('disabled', true);
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
            $('#btn-flow-submit').prop('disabled', false);
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            if (!$("#formSchedule").valid()) {
                backToSchedule();
                $("#formSchedule").validate().focusInvalid();
            } else if (s_guestSelected.length > s_guestMinimum) {
                let offset = ({
                    'wib': 0,
                    'wita': 1,
                    'wit': 2,
                })[$('#formSchedule').find('[name=tz]').val()] ?? 0;
                let time_start = $('#formSchedule').find('[name=time_start]');
                let time_end   = $('#formSchedule').find('[name=time_end]');

                time_start[0].value = moment(time_start.val(), 'HH:mm:ss').subtract(offset, 'hour').format('HH:mm:ss');
                time_end[0].value   = moment(time_end.val(), 'HH:mm:ss').subtract(offset, 'hour').format('HH:mm:ss');

                let formData = $("#formFlow, #formSchedule, #formEmailTemplate").serializeArray();
                let title = $('#formSchedule [name=title]').val();
                let candidate_id_enc = encryptParameterURL($('#formSchedule [name="cid"]').val());
                formData.push({
                    name: 'candidate_id_enc',
                    value: candidate_id_enc
                },{
                    name: 'branch_code',
                    value: $('#rs_branch').find('option:selected').data('code'),
                })

                $('#btn-email-submit').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                $.ajax({
                    method: "post",
                    url: url_media_lokal + "/process/interview/add",
                    dataType: "json",
                    data: formData,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        closeModal();
                        refreshData();

                        if (response.meta.code == '200')
                            getToast("interview", title + " has been Scheduled", response.data, "warning");
                        else
                            errorSwal(response.meta);
                    },
                    error: function() {
                        errorSwal();
                    }
                }).done(function() {
                    $('#btn-email-submit').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
                });
            } else {
                backToSchedule();
                $("#formSchedule").find('[name="guest"]').closest('.form-group').find('.form-text').html('Please add one more guest');
            }
        }
    });

    // Validation trigger
    $("#formFlow .form-control, #formSchedule .form-control, #formEmailTemplate .form-control").on('change keyup', function(e) {
        $(this).valid();

        if ($(e.target).is('#formSchedule [name=time_start]')) $('#formSchedule [name=time_end]').valid();
        else if ($(e.target).is('#formSchedule [name=time_end]')) $('#formSchedule [name=time_start]').valid();
        else if ($(e.target).is('#formSchedule [name=guest]')) $(e.target).closest('.form-group').find('.form-text').html('');
    })

    $('#formEmailTemplate [name=send_email]').on('change', function() {
        let value = $('#formEmailTemplate [name=send_email]:checked').val()

        if (value == '1') {
            $('#sendEmailDetails').show();
            $('#formEmailTemplate [name=template_id]').rules('add', { required: true });
            $('#formEmailTemplate [name=subject]').rules('add', { required: true });
            $('#formEmailTemplate [name=content]').rules('add', { required: true });
        } else {
            $('#sendEmailDetails').hide();
            $('#formEmailTemplate [name=template_id]').rules('remove', 'required');
            $('#formEmailTemplate [name=subject]').rules('remove', 'required');
            $('#formEmailTemplate [name=content]').rules('remove', 'required');
        }
    })

    // Email Template on change
    $('#template_id').on('change', function() {
        if($(this).val() == 11){
            $('.divHospital').removeClass('d-none');
        }else{
            $('.divHospital, .divHospitalCustom').addClass('d-none');
        }

        let subject = decodeURI($(this).find('option:selected').data('subject'));
        let content = decodeURI($(this).find('option:selected').data('content'));

        let form_schedule = $("#formSchedule");
        let candidate     = s_guestSelected[0][1];
        let employer      = employer_name;
        let vacancy       = form_schedule.find('[name=vname]').val();
        let date          = moment(new Date(form_schedule.find('[name=date]').val())).format('DD MMMM YYYY');
        let start_time    = form_schedule.find('[name=time_start]').val();
        let end_time      = form_schedule.find('[name=time_end]').val();
        let interviewer   = s_guestSelected.length > 1 ? s_guestSelected[1][1] : '[interviewer]';
        let timezone      = form_schedule.find('[name=tz] option:selected').text()
        let location      = form_schedule.find('[name=location]').val();
        let description   = form_schedule.find('[name=description]').val();

        content = content.replace('[candidate]', '<b>'+candidate+'</b>');
        content = content.replace('[employer]', '<b>'+employer+'</b>');
        content = content.replace('[vacancy]', '<b>'+vacancy+'</b>');
        content = content.replace(/\[date\]/g, '<b>'+date+'</b>');
        content = content.replace(/\[start_time\]/g, '<b>'+start_time+'</b>');
        content = content.replace(/\[end_time\]/g, '<b>'+end_time+'</b>');
        content = content.replace('[timezone]', '<b>'+timezone+'</b>');
        content = content.replace('[interviewer]', '<b>'+interviewer+'</b>');
        content = content.replace('[location]', '<b>'+location+'</b>');
        content = content.replace('[description]', '<b>'+description+'</b>');

        let el_subject = $('#formEmailTemplate [name=subject]');
        let el_content = $('#formEmailTemplate [name=content]');
        // let el_attachment = $('#i_attachment');

        el_subject.closest('.form-group').fadeIn(350);
        el_content.closest('.form-group').fadeIn(350);
        // el_attachment.closest('.form-group').fadeIn(350);

        el_subject.val(subject);
        el_content.summernote('code', $.parseHTML(content));

        el_subject.change();
        el_content.change();
    })

    $('#rs_name').on('change', function() {
        if($(this).val() == 'Custom'){
            $('.divHospitalCustom').removeClass('d-none');
        } else {
            $('.divHospitalCustom').addClass('d-none');
        }
        $('#rs_branch').val($(this).find('option:selected').data('branch')).trigger("change");
        $('#rs_address').val($(this).find('option:selected').data('address'));
    })

    // Reset Schedule Form
    $("#modalSchedule").on("hidden.bs.modal", function() {
        s_guestSelected = [];

        // textDateSchedule(today, todayStart, todayEnd);
        $("#formFlow").trigger('reset');
        $("#formSchedule").trigger('reset');
        $('#formSchedule .guests').empty();
        $('#formSchedule #time-text').show();
        $('#formSchedule #time-form').hide();
        $('#formSchedule [name="tmp_date"]').datepicker("setDate", s_today);
        $('#formSchedule [name="time_start"]').timepicker("setTime", s_todayStart);
        $('#formSchedule [name="time_end"]').timepicker("setTime", s_todayEnd);
        $('#formSchedule').find('.form-group').find('.form-text').empty();
        $("#formEmailTemplate").trigger('reset');
        $("#formEmailTemplate .summernote").summernote('reset');

        removeAllFiles();
        showLoadingSchedule();
    });

    // Back from Form Interview to Form Flow
    $('#btn-schedule-prev').click(function() {
        backToFlow();
    })

    // Back from Form Email Template to Form Schedule
    $('#btn-email-prev').click(function() {
        backToSchedule();
    })
}

// Suggestion
function autoCompleteSchedule(inp, type) {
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
                                if ($.inArray(value.email_user, $.map(s_guestSelected, function(v) { return v[0]; })) == -1) {
                                    tmp_users.push([value.email_user, value.name, value.id_user]);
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
                b.innerHTML += "<input type='hidden' name='" + arr[i][2] + "' id='" + arr[i][1] + "' value='" + arr[i][0] + "'>";
                b.addEventListener("click", function(e) {
                    var guestEmail = this.getElementsByTagName("input")[0].value;
                    var guestName  = this.getElementsByTagName("input")[0].id;
                    var guestID    = this.getElementsByTagName("input")[0].name;
                    inp.value = '';
                    s_guestSelected.push([guestEmail, guestName, guestID]);
                    updateGuestSelectedSchedule('#' + form);

                    $(this).closest('form').find('.guests').append(`
                        <div class="d-flex flex-row m-0 pt-0 pb-4 px-0">
                            <div class="pic_image" style="background-color: #` + genRanHex(6) + `;">` + guestEmail.charAt(0) + `</div>
                            <span class="pic_name text-color-main-text font-size-content-caption align-self-center pl-2">` + guestEmail + `</span>
                            <span class="align-self-center cursor-pointer ml-auto" onclick="deleteGuestSchedule($(this))">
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
function deleteGuestSchedule(el) {
    let form        = $(el).closest('form').attr('id');
    var email       = el.parent().find('.pic_name').html();
    s_guestSelected = $.grep(s_guestSelected, function(value) { return value[0] != email });

    el.parent().remove();
    updateGuestSelectedSchedule('#' + form);
}

// Update guest
function updateGuestSelectedSchedule(form) {
    $(form + ' [name="guestName[]"]').remove();
    $(form + ' [name="guestEmail[]"]').remove();
    $(form + ' [name="guestID[]"]').remove();
    $.each(s_guestSelected, function(index, value) {
        $(form + ' [name="guest"]').parent()
        .append('<input type="hidden" name="guestID[]" value="' + value[2] + '">')
        .append('<input type="hidden" name="guestName[]" value="' + value[1] + '">')
        .append('<input type="hidden" name="guestEmail[]" value="' + value[0] + '">');
    })
}

// Get flow list
function getFlow(vid, cid) {
    $.ajax({
        type: 'POST',
        dataType: 'JSON',
        url: url_api + '/interview/upcoming-flow',
        data: {
            vacancy_id: vid,
            candidate_id: cid,
        },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            let arr_flow = [];
            if (response.data.length > 0) {
                $.each(response.data, function(key, val) {
                    var status = (val.passed == 1)
                        ? '<span class="text-color-miscellanous">The candidate has passed/is currently following this interview flow</span>'
                        : '';

                    arr_flow.push(`<tr class="interview-flow" data-flow="`+ val.flow_desc +`" style="border-bottom:1px solid #e2e4e8">
                        <td class="align-middle text-center py-4" style="width: 8%">
                            <input type="radio" class="form-control" name="flow_id" data-flow="`+ val.flow_desc +`" id="flow-` + key + `" value="` + val.flow_id + `" style="width: 17px;height: 17px;" `+ (status != '' ? 'disabled' : '') +` `+ (key == 0 ? 'checked' : '') +`>
                        </td>
                        <td class="align-middle py-2" style="width: 92%">
                            <label class="d-flex flex-column cursor-pointer m-0" for="flow-` + key + `">
                                <span class="`+ (status != '' ? 'text-color-miscellanous' : '') +` font-size-content-label-medium">` + val.flow_desc + `</span>
                                `+ status +`
                            </label>
                        </td>
                    </tr>`);
                });

                document.getElementById('listFlow').innerHTML = arr_flow.join('');
            } else {
                $('#listFlow').html(`<p class="text-color-high-contrast font-size-content-label-medium m-0"> Data Interview Flow is empty </p>`);
            }

            hideLoadingSchedule();

            // if any flow is checked
            $('#formFlow [name=flow_id]').on('change', function() {
                let isChecked = ($('#formFlow [name=flow_id]:checked').length > 0) ? true : false;

                if (isChecked)
                    $('#btn-flow-next').prop('disabled', false)
                else
                    $('#btn-flow-next').prop('disabled', true)
            });
            $('#formFlow [name=flow_id]').change();
        }
    });
}

// Get hospital list
function getHospital() {
    $.ajax({
        url: url_api + "/master/all-master-dynamic",
        type: "POST",
        data: {
            hospital: '1',
            branch: '1',
        },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $("#rs_name, #rs_branch").empty();

            $("#rs_name").append(`<option>Choose Hospital</option>`);
            $.each(response.data.hospital, function (key, value) {
                $("#rs_name").append(`<option value="`+ value.name +`" data-address="`+ value.address +`" data-branch="`+ value.branch_id +`">`+ value.name +`</option>`);
            });

            $("#rs_branch").append(`<option>Choose Branch</option>`);
            $.each(response.data.branch, function (key, value) {
                $("#rs_branch").append(`<option value="`+ value.branch_id +`" data-code="`+ value.code +`">`+ value.code +` - `+ value.name +`</option>`);
            });

            $("#rs_name, #rs_branch").trigger("change")
        }
    });
}

// search flow
function searchFlow() {
    $("#formFlow [name=search]").on('keyup change',function() {
        let val = $(this).val().toLowerCase();

        $(".interview-flow").hide();
        if (val == "")
            $(".interview-flow").show();
        else {
            $('.interview-flow').each(function() {
                let flow = $(this).data('flow').toLowerCase().includes(val);

                if (flow)
                    $(this).show();
            });
        }
    });
}

// Add Interview
function setInterview(vid, vname, cid, c_email, full_name) {
    $('#modalSchedule').modal('toggle');

    s_guestSelected.push([c_email, full_name]);
    updateGuestSelectedSchedule('#formSchedule');

    $('#formSchedule [name="vid"]').val(vid);
    $('#formSchedule [name="vname"]').val(vname);
    $('#formSchedule [name="cid"]').val(cid);
    $('#formSchedule .guests')[0].innerHTML = `
        <div class="d-flex flex-row m-0 pt-0 pb-4 px-0">
            <div class="pic_image" style="background-color: #` + genRanHex(6) + `;">` + c_email.charAt(0) + `</div>
            <span class="pic_name text-color-main-text font-size-content-caption align-self-center pl-2">` + c_email + ` (Candidate)</span>
        </div>`;

    getFlow(vid, cid);
    getHospital();
}

// set date time text
function textDateSchedule(date, dateStart, dateEnd, offset = 0) {
    // update value date and time start, end
    var date_text   = moment(date).subtract(-offset, 'hour').format('dddd, DD MMMM YYYY');
    var date_value  = moment(date).subtract(-offset, 'hour').format('YYYY-MM-DD');
    let ts_text     = moment(dateStart, 'HH:mm:ss').subtract(-offset, 'hour').format('HH:mm');
    let te_text     = moment(dateEnd, 'HH:mm:ss').subtract(-offset, 'hour').format('HH:mm');

    $('#formSchedule #date_text').html(date_text + ' | ' + ts_text + ' - ' + te_text);
    $('#formSchedule [name="date"]').val(date_value);
    $('#formSchedule [name="time_start"]').val(ts_text);
    $('#formSchedule [name="time_end"]').val(te_text);
}

// show date time inputs
function changeTime() {
    $('#formSchedule #time-text').hide();
    $('#formSchedule #time-form').show();
}

// Remove all files
function removeAllFiles() {
    let files = $('#formEmailTemplate .i_attachments');

    files.each(function(i, element) {
        let name = $(element).val();
        $(element).remove();

        $.ajax({
            type: 'POST',
            url: url_media_lokal + '/upload-file/attachment/remove',
            data: { filename: name },
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(data) {
                // Dropzone.forElement("#i_attachment").removeAllFiles(true);
                $('#i_attachment').attr('class', 'dropzone dropzone-default dropzone-success py-15 dz-clickable');
                $('#i_attachment .dz-preview').remove();
            }
        });
    });

}

// Show loading modal
function showLoadingSchedule() {
    $('#subTitleSchedule').hide();
    $('#subTitleEmail').hide();
    $('#subTitleFlow').show();
    // $('#btn-flow-next').prop('disabled', true);
    // $('#btn-interview-next').prop('disabled', true);

    $('#formFlow').hide();
    $('#formSchedule').hide();
    $('#formEmailTemplate').hide();

    $('#loading-schedule').show();
}

// hide loading modal
function hideLoadingSchedule() {
    $('#loading-schedule').hide();

    $('#subTitleEmail').hide();
    $('#subTitleSchedule').hide();
    $('#subTitleFlow').show();

    $('#formEmailTemplate').hide();
    $('#formSchedule').hide();
    $('#formFlow').show();
}

// show form schedule
function nextToSchedule(title, desc, flow_id) {
    $('#subTitleFlow').hide();
    $('#subTitleSchedule').show();

    $('#formSchedule [name=title]').val(title);
    $('#formSchedule [name=description]').val(desc);
    if (flow_id == 75) {
        $('#formSchedule [name=cb_gmeet]').prop('checked', true);
        s_guestMinimum = 1;
        $('#formSchedule [name=guest]').change();
    } else {
        $('#formSchedule [name=cb_gmeet]').prop('checked', false);
        s_guestMinimum = 0;
        $('#formSchedule [name=guest]').change();
    }

    $('#formFlow').hide();
    $('#formSchedule').fadeIn(350);
}

// show form email
function nextToEmail() {
    $('#subTitleSchedule').hide();
    $('#subTitleEmail').show();

    $('#formSchedule').hide();
    $('#formEmailTemplate').fadeIn(350);
}

// show form flow
function backToFlow() {
    $('#subTitleSchedule').hide();
    $('#subTitleFlow').show();

    $('#formSchedule').hide();
    $('#formFlow').fadeIn(350);
}

// show form schedule
function backToSchedule() {
    $('#subTitleEmail').hide();
    $('#subTitleSchedule').show();

    $('#formEmailTemplate').hide();
    $('#formSchedule').fadeIn(350);
}
