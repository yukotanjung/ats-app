"use strict";

$(document).ready(function() {
    $('#modalVacancyDetail').on('hidden.bs.modal', function() {
        showLoadingVacancyDetail();
    })
})

function viewVacancyDetail(vid) {
    $('#modalVacancyDetail').modal('toggle');

    $.ajax({
        type: "POST",
        url: url_api + "/job/detail-posting-job",
        data: { vacancy_id : vid },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $('#vd_department_desc').html(response.data.department_desc || '-');
            $('#vd_sub_department').html(response.data.sub_department || '-');
            $('#vd_vacancy_name').html(response.data.vacancy_name || '-');
            $('#vd_job_level_desc').html(response.data.job_level_desc || '-');
            $('#vd_job_type_desc').html(response.data.job_type_desc || '-');
            $('#vd_city_name').html(ucwords(response.data.city_name) || '-');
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

            let publish_date = response.data.publish_date
                ? moment(new Date(response.data.publish_date)).format('DD-MM-YYYY')
                : '-';
            $('#vd_publish_date').html(publish_date);

            let expired_date = response.data.end_date
                ? moment(new Date(response.data.end_date)).format('DD-MM-YYYY')
                : '-';
            $('#vd_expired_date').html(expired_date);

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
                        case "major": $('#vd_major_desc').closest('tr').find('td').eq(0).append(required); break;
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
