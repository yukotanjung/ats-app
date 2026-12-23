"use strict";

var vacancy_name     = null;
var ai               = null;
var level            = null;
var approval_id_user = null;

$(document).ready(function() {
    if (!checkParams(['id'])) switchPage('Add New Menu', url_media_lokal);
    else {
        var vid = decryptParameterURL(GetURLParameter('id'));

        pageTools('history_back', [
            [url_media_lokal, 'Dashboard'],
            [url_media_lokal + '/job/requisition', 'FPK Management'],
            ['#', "FPK Approve"],
        ]);

        getVacancyDetail(vid);
        getUserApprovaHistory(vid);
        getApprovalRequisition(vid);
        approvalForm(vid);
    }
});

function getVacancyDetail(vid) {
    $.ajax({
        type: "POST",
        url: url_api + "/job/detail-posting-job",
        data: {
            vacancy_id : vid,
        },
        beforeSend: function(xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token);
        },
        success: function(response) {
            $('#vd_department_desc').html(response.data.department_desc || '-');
            $('#vd_vacancy_name').html(response.data.vacancy_name || '-');
            $('#vd_job_level_desc').html(response.data.job_level_desc || '-');
            $('#vd_job_type_desc').html(response.data.job_type_desc || '-');
            $('#vd_city_name').html(ucwords(response.data.city_name) || '-');
            $('#vd_location').html(ucwords(response.data.location) || '-');
            $('#vd_total_vacan').html(response.data.total_vacan || '-');
            $('#vd_reason').html(response.data.reason || '-');
            $('#vd_replacement_name').html(response.data.replacement_name || '-');
            $('#vd_total_subordinate').html(response.data.total_subordinate || '-');
            $('#vd_hide_range_salary').html(response.data.hide_range_salary == 1 ? 'Yes' : 'No');
            $('#vd_reason_request').html(response.data.reason_request || '-');
            $('#vd_replacement_name').html(response.data.replacement_name || '-');
            $('#vd_gender').html(response.data.gender || '-');
            $('#vd_major_name').html(response.data.major_name || '-');
            $('#vd_educ_desc').html(response.data.educ_desc || '-');
            $('#vd_min_exp').html(response.data.min_exp || '0').append(' Years');
            $('#vd_responsibility').html(response.data.responsibility || '-');
            $('#vd_other').html(response.data.other || '-');

            let placement_date = response.data.placement_date
                ? moment(new Date(response.data.placement_date)).format('DD-MM-YYYY')
                : '-';
            $('#vd_placement_date').html(placement_date);

            let age = '0';
            let min_age = response.data.min_age;
            let max_age = response.data.max_age;
            if (min_age && max_age)
                age = min_age + ' - ' + max_age;
            $('#vd_age').html(age + ' year(s)');

            let min_salary = formatCurrencyTextDisplay(response.data.min_salary);
            let max_salary = formatCurrencyTextDisplay(response.data.max_salary);
            $('#vd_range_salary').html((min_salary + ' - ' + max_salary) || '-');

            let vacancy_filter = response.data.vacancy_filter;
            if (vacancy_filter != null) {
                vacancy_filter = vacancy_filter.split(",");
                let required = `<span class="required_criteria text-danger">*</span>`;
                vacancy_filter.forEach(element => {
                    switch (element) {
                        case "gender": $('#vd_gender').closest('tr').find('td').eq(0).append(required); break;
                        case "age": $('#vd_age').closest('tr').find('td').eq(0).append(required); break;
                        case "major": $('#vd_major_name').closest('tr').find('td').eq(0).append(required); break;
                        case "education": $('#vd_educ_desc').closest('tr').find('td').eq(0).append(required); break;
                        case "experience": $('#vd_min_exp').closest('tr').find('td').eq(0).append(required); break;
                        default: break;
                    }
                });
            }

            hideLoadingVacancyDetail();
        },
    });
}

function approvalForm(vid) {
    $("#form-approve").validate({
        ignore: [],
        errorPlacement: function (error, element) {
            $(element)
                .closest(".form-group")
                .find(".form-text")
                .html(error.html());
        },
        success: function (label, element) {
            $(element).closest(".form-group").find(".form-text").html("");
        },
        submitHandler: function (form, event) {
            event.preventDefault();
            let formData = $(form).serializeArray();
            let btnSubmit = $(form).find('button[type=submit]:focus');
                btnSubmit.addClass('spinner spinner-white spinner-right').attr('disabled', true);
            let approval_status = ({
                'cancel': 3,
                'deny': 2,
                'approve': 1,
            })[btnSubmit.attr('id')] ?? NULL;

            formData.push(
                {
                    name: "vacancy_name",
                    value: vacancy_name,
                }, {
                    name: "vacancy_id",
                    value: vid,
                }, {
                    name: "approval_id",
                    value: ai,
                }, {
                    name: "approval_level",
                    value: level,
                }, {
                    name: "approval_status",
                    value: approval_status,
                }, {
                    name: "id_user",
                    value: approval_id_user,
                },
            )

            $.ajax({
                method: "POST",
                url: url_media_lokal + '/job/requisition/approve/submit',
                dataType: "json",
                data: formData,
                headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
                success: function(response) {
                    if (response.meta.code == "200") {
                        getToast("job-green", "Your Approval has been Sent!", "Approval is submitted", "success")

                        // refreshData(vid);
                        switchPage('Add New Subenu', location.href);
                    } else {
                        errorSwal(response.meta);
                    }
                },
                error: function() {
                    errorSwal();
                }
            }).always(function() {
                btnSubmit.removeClass('spinner spinner-white spinner-primary spinner-right').attr('disabled', false);
            })
        },
    });
}

function getApprovalRequisition(vid) {
    $.ajax({
        method: "post",
        url: url_api_mika + "/job/get-approval-req",
        data: {
            vacancy_id: vid,
        },
        beforeSend: function(xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token);
        },
        success: function(response) {
            let data = response.data;

            if (data != null && (user_type == 'A' || id_user == data.user_id)) {
                if(data.user_id == 0){
                    $('#cancel').removeClass('d-none')
                }
                ai = data.approval_id;
                level = data.approval_level;
                approval_id_user = data.user_id;

                $('#approval-action').show();
            } else if (data != null && (user_type == 'HR' && data.user_id == 0)){
                $('#cancel').removeClass('d-none')
                ai = data.approval_id;
                level = data.approval_level;
                approval_id_user = data.user_id;

                $('#approval-action').show();
            } else {
                $('#approval-action').remove();
            }
        },
        error: function() {
            errorSwal();
        }
    });
}

function getUserApprovaHistory(vid) {
    $.ajax({
        method: "post",
        url: url_api_mika + "/job/list-approval-req",
        data: { vacancy_id: vid },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            let data = response.data;
            let history = [];

            if (data.length > 0) {
                history.push(`<div class="timeline-bar mt-5"></div>`);
                let countApproval     = true;

                data.forEach((element, index) => {
                    let btnResendApproval = '';
                    if(element.approval_status == 0 && countApproval == true){
                        btnResendApproval = `
                            <button id="btnResendApproval" class="btn btn-sm btn-primary mr-auto mb-4 gap-8" onclick="resendApproval('`+ btoa(JSON.stringify(element)) +`')">
                                <i class="far fa-paper-plane icon-nm"></i> <span> Resend Email</span>
                            </button>
                        `;
                        countApproval = false;
                    }

                    let status = ({
                        0: `<span class="d-flex align-items-center font-size-heading-3 font-weight-bold text-color-miscellanous gap-8">
                                <i class="fas fa-clock text-color-miscellanous"></i>
                                WAITING
                            </span>`,
                        1: `<span class="d-flex align-items-center font-size-heading-3 font-weight-bold text-color-primary-green-500 gap-8">
                                <i class="fas fa-check-circle text-color-primary-green-500"></i>
                                APPROVED
                            </span>`,
                        2: `<span class="d-flex align-items-center font-size-heading-3 font-weight-bold text-color-primary-red gap-8">
                                <i class="fas fa-check-circle text-color-primary-red"></i>
                                REJECTED
                            </span>`,
                        3: `<span class="d-flex align-items-center font-size-heading-3 font-weight-bold text-dark gap-8">
                                <i class="fas fa-check-circle text-dark"></i>
                                CANCELED
                            </span>`,
                    })[element.approval_status] ?? '';

                    history.push(`
                        <div class="timeline-item align-items-start">
                            <div class="timeline-badge mt-3"></div>
                            <div class="timeline-content pl-3">
                                <div class="d-flex flex-column w-100">
                                    <div class="d-flex justify-content-between w-100">
                                        <span class="font-size-heading-1 font-weight-bold pb-2">Step `+ element.approval_level +`</span>
                                        `+ status +`
                                    </div>

                                    <div class="d-flex justify-content-start w-100">
                                        <button class="btn btn-sm btn-outline-secondary btn-toggle-approval-details mr-4 mb-4 gap-8 `+ (index == (data.length-1) ? 'collapsed' : '') +`" type="button" data-toggle="collapse" data-target="#approvalDetails-`+ index +`" aria-expanded="true" aria-controls="approvalDetails-`+ index +`">
                                            <i class="far `+ (index == (data.length-1) ? 'fa-eye-slash' : 'fa-eye') +` icon-nm"></i>
                                            <span>`+ (index == (data.length-1) ? 'Hide' : 'Show') +` Details</span>
                                        </button>
                                        `+ btnResendApproval +`
                                    </div>

                                    <div class="collapse border border-3 border-radius-8 p-4 `+ (index == (data.length-1) ? 'show' : '') +`" id="approvalDetails-`+ index +`">
                                        <table class="table table-borderless w-100 mb-0">
                                            <tr>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-1 pr-1 pb-1 pl-0 w-20">
                                                    Name
                                                </td>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-0 pb-1 w-80">
                                                    : `+ (element.approval_name || '-') +` (`+ (element.approval_email || '-') +`)
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-1 pr-1 pb-1 pl-0 w-20">
                                                    Position
                                                </td>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-0 pb-1 w-80">
                                                    : `+ (element.approval_position || '-') +`
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-1 pr-1 pb-1 pl-0 w-20">
                                                    Department
                                                </td>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-0 pb-1 w-80">
                                                    : `+ (element.department_desc || '-') +`
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-1 pr-1 pb-1 pl-0 w-20">
                                                    Approval Date
                                                </td>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-0 pb-1 w-80">
                                                    : `+ (element.approval_date ? moment(element.approval_date, "YYYY-MM-DD").format('DD MMMM YYYY') : '-') +`
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-1 pr-1 pb-1 pl-0 w-20">
                                                    Notes
                                                </td>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-0 pb-1 w-80">
                                                    : `+ (element.approval_reason || '-') +`
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `)
                });
            } else {
                history.push(`<div class="d-flex align-self-center text-center w-100 py-20">No history</div>`)
            }

            document.getElementById('approval-history-timeline').innerHTML = history.join('');

            // hide loading, show content
            $('#loading-approval-history').hide();
            $('#approval-history').show(function() {
                $("#timeline").animate({
                    scrollTop: $(this).height()
                }, 500);

                $('.btn-toggle-approval-details').on('click', function() {
                    if ($(this).attr('aria-expanded') == 'true') {
                        $(this).find('span').text('Show Details');
                        $(this).find('i').removeClass('fa-eye-slash').addClass('fa-eye');
                    } else {
                        $(this).find('span').text('Hide Details');
                        $(this).find('i').removeClass('fa-eye').addClass('fa-eye-slash');
                    }
                })
            });
        },
        error: function() {
            errorSwal();
        }
    });
}

function hideLoadingVacancyDetail() {
    $('#loading-vacancy-detail').hide();
    $('#vacancy-detail').show('350')
}

function showLoadingVacancyDetail() {
    $('#vacancy-detail').hide();
    $('#loading-vacancy-detail').show();
    $(`.vacancy-details`).html('-');
    $('#recruitment_process').empty();
    $('.required_criteria').remove();
}

function resendApproval(obj){
    let data = JSON.parse(atob(obj));
    console.log(data)
    $('#btnResendApproval').addClass('spinner spinner-white spinner-right').attr('disabled', true);
    $.ajax({
        type: "POST",
        dataType: "JSON",
        url: url_media_lokal + '/job/requisition/resend-approval',
        data: {
            vacancy_id     : data.vacancy_id,
            approval_id    : data.approval_id,
            approval_name  : data.approval_name,
            approval_level : data.approval_level,
            approval_email : data.approval_email,
        },
        beforeSend: function(xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token);
        },
        success: function(meta) {
            if (meta.code == 200) {
                getToast('Resend', 'Approval has been resend!', 'Approval has been resend via email', 'info');
            } else {
                errorSwal(meta);
            }
        },
        error: function(xhr) {
            errorSwal(xhr.responseJSON.meta);
        }
    }).always(function() {
        swal.close();
        $('#btnResendApproval').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
    });
}


// function refreshData(vid) {
//     $('#approval-action').remove();
//     $('#loading-approval-history').show();
//     $('#approval-history').hide()
//     $('#approval-history-timeline').empty();
//     getUserApprovaHistory(vid);
// }
