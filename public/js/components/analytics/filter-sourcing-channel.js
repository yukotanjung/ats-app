"use strict";

function clearMikaType() {
    $('#filter_mika_type').val(null).trigger('change');
}

function clearMitraKeluarga() {
    $('#filter_mitra_keluarga').val(null).trigger('change');
}

function clearDepartment() {
    $('#filter_department').val(null).trigger('change');
}

function clearBagian() {
    $('#filter_bagian').val(null).trigger('change');
}

function clearVacancy() {
    $('#filter_vacancy').val(null).trigger('change');
}

function clearStatusKandidat() {
    $('#filter_status_kandidat').val(null).trigger('change');
}

function clearSumberSourcing() {
    $('#filter_sumber_sourcing').val(null).trigger('change');
}

$(document).ready(function () {
    $("#filter_mika_type").select2({
        width: "100%"
    });
    $("#btn-reset").on("click", clearMikaType);

    $("#filter_mitra_keluarga").select2({
        width: "100%"
    });
    $("#btn-reset").on("click", clearMitraKeluarga);

    $("#filter_department").select2({
        width: "100%"
    });
    $("#btn-reset").on("click", clearDepartment);

    $("#filter_bagian").select2({
        width: "100%"
    });
    $("#btn-reset").on("click", clearBagian);

    $("#filter_vacancy").select2({
        width: "100%"
    });
    $("#btn-reset").on("click", clearVacancy);

    $("#filter_status_kandidat").select2({
        width: "100%"
    });
    $("#btn-reset").on("click", clearStatusKandidat);

    $("#filter_sumber_sourcing").select2({
        width: "100%"
    });
    $("#btn-reset").on("click", clearSumberSourcing);
});

function reset() {
    $('#filter-sourcing-channel').trigger('reset');
    clearMikaType();
    clearMitraKeluarga();
    clearDepartment();
    clearBagian();
    clearVacancy();
    clearSumberSourcing();
    refreshData();

}

function filterDataKandidat(fdk) {
    $('#modalSourcingChannel').modal('toggle');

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
    $('#loading-sourcing-channel').hide();
    $('#filter-sourcing-channel').show('350')
}

function showLoadingVacancyDetail() {
    $('#filter-sourcing-channel').hide();
    $('#loading-sourcing-channel').show();
    $(`.vacancy-details`).html('-');
    $('#recruitment_process').empty();
    $('.required_criteria').remove();
}
