"use strict";

var filterID = [
    'branch_id',
    'department_id',
    'division_id',
    'vacancy_id',
    'apply_status',
    'gender',
    'city_code',
    'marital_status',
    'religion',
    'educ_code',
    'major_code',
    'str',
    'source_code',
];

var reportNames = [
    'Applicant',
    'StatusApplicant',
    'StatusProcess',
    'StatusFPTK',
    'Province',
    'City',
    'Gender',
    'Marital',
    'Educ',
    'Religion',
    'Institution'
];

function clearStatistik(filterID) {
    $('#fa_' + filterID).val(null).trigger('change');
    $('#fsa_' + filterID).val(null).trigger('change');
    $('#fsp_' + filterID).val(null).trigger('change');
    $('#ff_' + filterID).val(null).trigger('change');
    $('#fp_' + filterID).val(null).trigger('change');
    $('#fc_' + filterID).val(null).trigger('change');
    $('#fg_' + filterID).val(null).trigger('change');
    $('#fm_' + filterID).val(null).trigger('change');
    $('#fe_' + filterID).val(null).trigger('change');
    $('#fr_' + filterID).val(null).trigger('change');
    $('#fi_' + filterID).val(null).trigger('change');

}

$(document).ready(function () {
    $("#fa_" + filterID).select2({
        width: "100%"
    });
    $("#fsa_" + filterID).select2({
        width: "100%"
    });
    $("#fsp_" + filterID).select2({
        width: "100%"
    });
    $("#ff_" + filterID).select2({
        width: "100%"
    });
    $("#fp_" + filterID).select2({
        width: "100%"
    });
    $("#fc_" + filterID).select2({
        width: "100%"
    });
    $("#fg_" + filterID).select2({
        width: "100%"
    });
    $("#fm_" + filterID).select2({
        width: "100%"
    });
    $("#fe_" + filterID).select2({
        width: "100%"
    });
    $("#fr_" + filterID).select2({
        width: "100%"
    });
    $("#fi_" + filterID).select2({
        width: "100%"
    });
    $("#btn-reset").on("click", clearStatistik(filterID));
});

function reset(filterID, reportNames) {
    $('#formFilter' + reportNames).trigger('reset');
    clearStatistik(filterID);
    refreshData();

}



function filterDataKandidat(fdk) {
    $('#modalDataKandidat').modal('toggle');

    const sel = document.getElementById("source_report");


    sel.addEventListener("change", () => {
        let selectedOption = sel.options[sel.selectedIndex];
        console.log(selectedOption); // get the element
        console.log(selectedOption.value); //get the value attribute
        console.log(selectedOption.innerText); // get the inner text
    });
    // $.ajax({
    //     type: "POST",
    //     url: url_api_mika + "/job/detail-posting-job",
    //     data: {
    //         vacancy_id: vid,
    //     },
    //     beforeSend: function (xhr) {
    //         xhr.setRequestHeader('Authorization', 'Bearer ' + token)
    //     },
    //     data: function (data) {
    //         data.apply_from = $('#source_report option:selected').val();
    //         data.min_date = $('#period_start').val();
    //         data.max_date = $('#period_end').val();
    //     },
    //     success: function (response) {
    //         console.log(response.data);
    //         $('#vd_personnel_area_desc').html(response.data.personnel_area_desc || '-');
    //         $('#vd_directorate_desc').html(response.data.directorate_desc || '-');
    //         $('#vd_division_desc').html(response.data.division_desc || '-');
    //         $('#vd_section_desc').html(response.data.section_desc || '-');
    //         $('#vd_position').html(response.data.position || '-');
    //         $('#vd_vacancy_name').html(response.data.vacancy_name || '-');
    //         $('#vd_mika_type').html(response.data.mika_type || '-');
    //         $('#vd_job_func_desc').html(response.data.job_func_desc || '-');
    //         $('#vd_job_type_desc').html(response.data.job_type_desc || '-');
    //         $('#vd_contract_desc').html(response.data.contract_desc || '-');
    //         $('#vd_duration').html(response.data.duration || '-').append(' hari');
    //         $('#vd_total_vacan').html(response.data.total_vacan || '-');
    //         $('#vd_gender').html(response.data.gender || '-');
    //         $('#vd_major_desc').html(response.data.major_desc || '-');
    //         $('#vd_educ_desc').html(response.data.educ_desc || '-');
    //         $('#vd_min_exp').html(response.data.min_exp || '-').append(' tahun');
    //         $('#vd_gpa').html(response.data.gpa || '-');
    //         $('#vd_is_blind').html(response.data.is_blind == 1 ? 'Ya' : 'Tidak');
    //         $('#vd_is_str_active').html(response.data.is_str_active == 1 ? 'Ya' : 'Tidak');
    //         $('#vd_responsibility').html(response.data.responsibility || '-');
    //         $('#vd_other').html(response.data.other || '-');

    //         let age = '0';
    //         let min_age = response.data.min_age;
    //         let max_age = response.data.max_age;
    //         if (min_age && max_age)
    //             age = min_age + ' - ' + max_age;
    //         $('#vd_age').html(age + ' year(s)');

    //         let min_salary = formatCurrencyTextDisplay(response.data.min_salary);
    //         let max_salary = formatCurrencyTextDisplay(response.data.max_salary);
    //         $('#vd_range_salary').html((min_salary + ' - ' + max_salary) || '-');

    //         let arr_recruitment_process = response.data.recruitment_process;
    //         let recruitment_process = [];
    //         if (Object.keys(arr_recruitment_process).length > 0) {
    //             $.each(arr_recruitment_process, function (index, value) {
    //                 recruitment_process.push(`
    //                     <tr class="bg-hover-light-secondary cursor-revert border-bottom">
    //                         <td class="text-color-main-text font-size-heading-5 w-100">` + (index + 1) + '. ' + value.flow_desc + `</td>
    //                     </tr>
    //                 `)
    //             });
    //         } else {
    //             recruitment_process.push(`
    //                 <tr class="bg-hover-light-secondary cursor-revert border-bottom">
    //                     <td class="text-color-main-text font-size-heading-5 w-100">-</td>
    //                 </tr>
    //             `)
    //         }
    //         $('#recruitment_process').html(recruitment_process.join(''));

    //         let vacancy_filter = response.data.vacancy_filter;
    //         if (vacancy_filter != null) {
    //             vacancy_filter = vacancy_filter.split(",");
    //             let required = `<span class="required_criteria text-danger">*</span>`;
    //             vacancy_filter.forEach(element => {
    //                 switch (element) {
    //                     case "gender":
    //                         $('#vd_gender').closest('tr').find('td').eq(0).append(required);
    //                         break;
    //                     case "age":
    //                         $('#vd_age').closest('tr').find('td').eq(0).append(required);
    //                         break;
    //                     case "major":
    //                         $('#vd_major_desc').closest('tr').find('td').eq(0).append(required);
    //                         break;
    //                     case "education":
    //                         $('#vd_educ_desc').closest('tr').find('td').eq(0).append(required);
    //                         break;
    //                     case "experience":
    //                         $('#vd_min_exp').closest('tr').find('td').eq(0).append(required);
    //                         break;
    //                     case "gpa":
    //                         $('#vd_gpa').closest('tr').find('td').eq(0).append(required);
    //                         break;
    //                     case "blind":
    //                         $('#vd_is_blind').closest('tr').find('td').eq(0).append(required);
    //                         break;
    //                     case "str":
    //                         $('#vd_is_str_active').closest('tr').find('td').eq(0).append(required);
    //                         break;
    //                     default:
    //                         break;
    //                 }
    //             });
    //         }

    //         hideLoadingVacancyDetail();
    //     },
    // });
}

function hideLoadingVacancyDetail() {
    $('#loading-data-kandidat').hide();
    $('#filter-data-kandidat').show('350')
}

function showLoadingVacancyDetail() {
    $('#filter-data-kandidat').hide();
    $('#loading-data-kandidat').show();
    $(`.vacancy-details`).html('-');
    $('#recruitment_process').empty();
    $('.required_criteria').remove();
}
