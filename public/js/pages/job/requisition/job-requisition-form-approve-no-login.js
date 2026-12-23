"use strict";

let vacancy_name = null;
$(document).ready(function() {
    if (!checkParams(['vid','ep','ai','level'])) switchPage('Add New Menu', url_media_lokal);
    else {
        var vid = GetURLParameter('vid');
        var ep = GetURLParameter('ep');
        var ai = GetURLParameter('ai');
        var level = GetURLParameter('level');

        viewVacancyDetail(vid, ep);
        getUserApprovaHistory(vid, ep);
        getApprovalRequisition(vid, ep, ai, level);
        approvalForm(vid, ep, ai, level);
    }
});

function viewVacancyDetail(vid, ep) {
    $.ajax({
        type: "POST",
        url: url_api + "/guest/detail-posting-job",
        data: {
            vacancy_id : vid,
            employer_id : ep,
        },
        success: function(response) {
            $('#form-title').html(response.data.requisition_type == 'fpk' ? 'Form Permintaan Karyawan' : 'Form Permintaan Internship');
            $('#vd_vacancy_name').html(response.data.vacancy_name || '-');
            $('#vd_department_desc').html(response.data.department_desc || '-');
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
            if(response.data.requisition_type == 'fpi'){
                $('#proposal').removeClass('d-none');
                $('#candidate_proposal').html(`<iframe src="https://api-careersite.wachid.dev/storage/`+response.data.candidate.file+`" width="100%" height="500px"></iframe>`);
            }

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

function approvalForm(vid, ep, ai, level) {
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
                    name: "employer_id",
                    value: ep,
                }, {
                    name: "approval_id",
                    value: ai,
                }, {
                    name: "approval_level",
                    value: level,
                }, {
                    name: "approval_status",
                    value: approval_status,
                }
            )

            $.ajax({
                method: "POST",
                url: url_media_lokal + '/guest/job-requisition/approve',
                dataType: "json",
                data: formData,
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                },
                success: function(response) {
                    btnSubmit.removeClass('spinner spinner-white spinner-primary spinner-right').attr('disabled', false);
                    location.reload()
                },
                error: function(error) {
                    errorSwal();
                }
            })
        },
    });
}

function getApprovalRequisition(vid, ep, ai, level) {
    $.ajax({
        method: "post",
        url: url_api_mika + "/guest/get-approval-req",
        data: {
            employer_id: ep,
            vacancy_id: vid,
            approval_id: ai,
            level: level,
        },
        success: function(response) {
            let data = response.data;

            if (data != null) {
                $('#loading-approval-action').hide();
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

function getUserApprovaHistory(vid, ep) {
    $.ajax({
        method: "post",
        url: url_api_mika + "/guest/list-approval-req",
        data: {
            vacancy_id: vid,
            employer_id: ep,
        },
        success: function(response) {
            let data = response.data;
            let history = [];

            if (data.length > 0) {
                history.push(`<div class="timeline-bar mt-5"></div>`);
                data.forEach((element, index) => {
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

                                    <button class="btn btn-sm btn-outline-secondary btn-toggle-approval-details mr-auto mb-4 gap-8 `+ (index == (data.length-1) ? 'collapsed' : '') +`" type="button" data-toggle="collapse" data-target="#approvalDetails-`+ index +`" aria-expanded="true" aria-controls="approvalDetails-`+ index +`">
                                        <i class="far `+ (index == (data.length-1) ? 'fa-eye-slash' : 'fa-eye') +` icon-nm"></i>
                                        <span>`+ (index == (data.length-1) ? 'Hide' : 'Show') +` Details</span>
                                    </button>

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
