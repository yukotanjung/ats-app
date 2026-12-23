"use strict";

var getMaster = function () {
    $.ajax({
        url: url_api_mika + "/master/all-master",
        type: "POST",
        data: {
            personnel_area: '1',
            department: '1',
            division: '1',
            vacancy_active: '1'
        },
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        success: function (response) {
            $.each(response.data.personnel_area, function (key, value) {
                $("#formJobManagementFilter [name=jmf_branch_id]").append("<option value=" + value.personnel_area_id + ">" + value.personnel_area_desc + "</option>");
            });
            $.each(response.data.department, function (key, value) {
                $("#formJobManagementFilter [name=jmf_department_id]").append("<option value=" + value.department_id + ">" + value.department_desc + "</option>");
            });
            $.each(response.data.division, function (key, value) {
                $("#formJobManagementFilter [name=jmf_division_id]").append("<option value=" + value.division_id + ">" + value.division_desc + "</option>");
            });
            $.each(response.data.vacancy_active, function (key, value) {
                $("#formJobManagementFilter [name=jmf_vacancy_id]").append("<option value='" + value.vacancy_name + "'>" + value.vacancy_name + "</option>");
            });

            $('#formJobManagementFilter .select2').select2({
                width: "100%"
            });
        },
    });
};
var DTPicker = function () {
    var arrows = {
        leftArrow: '<i class="la la-angle-left"></i>',
        rightArrow: '<i class="la la-angle-right"></i>'
    }

    var dtpicker = function () {
        let el_date = $('#formExtendExpiration [name="date"]');
        let el_tmp_date = $('#formExtendExpiration [name="tmp_date"]');

        el_tmp_date.datepicker({
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows,
            format: "dd MM yyyy",
            autoclose: true,
            startDate: new Date()
        }).datepicker("setDate", new Date()).on("changeDate", function (e) {
            var dateVal = new Date(e.date);
            dateVal = moment(dateVal).format('YYYY-MM-DD');

            el_date.val(dateVal);
            $('#formExtendExpiration .datepicker').hide();
        });
    }

    return {
        init: function () {
            dtpicker();
        }
    };
}();
var getjobs = function () {
    var vacancylist = function () {
        let ajax = {
            type: "POST",
            url: url_api + "/job/all-job-master",
            data: function (data) {
                // data.search = $('#search').val();
                // data.type = $('#formJobManagementFilter [name=jmf_type]').val();
                // data.branch_id = $('#formJobManagementFilter [name=jmf_branch_id]').val();
                // data.department_id = $('#formJobManagementFilter [name=jmf_department_id]').val();
                // data.division_id = $('#formJobManagementFilter [name=jmf_division_id]').val();
                // data.vacancy_id = $('#formJobManagementFilter [name=jmf_vacancy_id]').val();
                // data.flag = $('#formJobManagementFilter [name=jmf_flag]').val();
            },
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            }
        }
        let callback = function (settings) {
            // $('#totalJob').html(total_posted_job + " Job Posted");
        }
        let columns = [{
            data: "vacancy_name",
            name: "vacancy_name",
        }, {
            data: "department_desc",
            name: "department_desc",
        },
        {
            data: "flag",
            name: "flag",
            render: function (data, type, row) {
                let flag = "";

                switch (data) {
                    case 0:
                        flag = `<span class="text-color-primary-red text-nowrap font-weight-bold font-size-content-label-medium py-3 px-5 m-auto">
                                <i class="fas fa-circle icon-sm text-color-primary-red"></i>
                                Inactive
                            </span>`;
                        break;
                    case 1:
                        flag = `<span class="text-color-primary-green-500 text-nowrap font-weight-bold font-size-content-label-medium py-3 px-5 m-auto">
                                <i class="fas fa-circle icon-sm text-color-primary-green-500"></i>
                                Active</
                            span>`;
                        break;
                    default:
                        flag =
                            '<span class="font-size-content-label-medium py-3 px-5 m-auto">N/A</span>';
                        break;
                }

                return flag;
            },
        },
        {
            data: "flag",
            name: "flag",
            render: function (data, type, row) {
                let vid = row['job_master_id'];
                let vacancy_name = row['vacancy_name'];
                let btn_all = '';
                let btn_activate = "";

                switch (data) {
                    case 0:
                        btn_activate =
                            `<button onclick='changeFlag(` + vid + `, 1, "` + encodeURI(vacancy_name) + `")' class="bd_job_master dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 256 256"><path fill="green" d="M170.83 101.17a4 4 0 0 1 0 5.66l-56 56a4 4 0 0 1-5.66 0l-24-24a4 4 0 0 1 5.66-5.66L112 154.34l53.17-53.17a4 4 0 0 1 5.66 0ZM228 128A100 100 0 1 1 128 28a100.11 100.11 0 0 1 100 100Zm-8 0a92 92 0 1 0-92 92a92.1 92.1 0 0 0 92-92Z"/></svg>
                                <span class="align-middle my-auto">
                                    Activate
                                </span>
                            </button>`;
                        break;
                    case 1:
                        btn_activate =
                            `<button onclick='changeFlag(` + vid + `, 0, "` + encodeURI(vacancy_name) + `")' class="bd_job_master dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 256 256"><path fill="red" d="M162.83 98.83L133.66 128l29.17 29.17a4 4 0 0 1-5.66 5.66L128 133.66l-29.17 29.17a4 4 0 0 1-5.66-5.66L122.34 128L93.17 98.83a4 4 0 0 1 5.66-5.66L128 122.34l29.17-29.17a4 4 0 1 1 5.66 5.66ZM228 128A100 100 0 1 1 128 28a100.11 100.11 0 0 1 100 100Zm-8 0a92 92 0 1 0-92 92a92.1 92.1 0 0 0 92-92Z"/></svg>
                                <span class="align-middle my-auto">
                                    Deactivate
                                </span>
                            </button>`;
                        break;
                    default:
                        break;
                }

                let btn_edit = `
                        <a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="` + url_media_lokal + `/job/master/edit?id=` + encryptParameterURL(vid) +`">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
                                <path fill="#ababab" d="m228.24 59.76l-32-32a6 6 0 0 0-8.48 0l-96 96A6 6 0 0 0 90 128v32a6 6 0 0 0 6 6h32a6 6 0 0 0 4.24-1.76l96-96a6 6 0 0 0 0-8.48ZM125.51 154H102v-23.51l66-66L191.51 88ZM200 79.51L176.49 56L192 40.49L215.51 64ZM222 120v88a14 14 0 0 1-14 14H48a14 14 0 0 1-14-14V48a14 14 0 0 1 14-14h88a6 6 0 0 1 0 12H48a2 2 0 0 0-2 2v160a2 2 0 0 0 2 2h160a2 2 0 0 0 2-2v-88a6 6 0 0 1 12 0Z"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Edit
                            </span>
                        </a>`;

                let btn_detail = `
                        <a onclick="viewJobMasterDetail(` + vid + `)" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
                                <path fill="#ababab" d="M245.48 125.57c-.34-.78-8.66-19.23-27.24-37.81C201 70.54 171.38 50 128 50S55 70.54 37.76 87.76c-18.58 18.58-26.9 37-27.24 37.81a6 6 0 0 0 0 4.88c.34.77 8.66 19.22 27.24 37.8C55 185.47 84.62 206 128 206s73-20.53 90.24-37.75c18.58-18.58 26.9-37 27.24-37.8a6 6 0 0 0 0-4.88ZM128 194c-31.38 0-58.78-11.42-81.45-33.93A134.77 134.77 0 0 1 22.69 128a134.56 134.56 0 0 1 23.86-32.06C69.22 73.42 96.62 62 128 62s58.78 11.42 81.45 33.94A134.56 134.56 0 0 1 233.31 128C226.94 140.21 195 194 128 194Zm0-112a46 46 0 1 0 46 46a46.06 46.06 0 0 0-46-46Zm0 80a34 34 0 1 1 34-34a34 34 0 0 1-34 34Z"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Detail
                            </span>
                        </a>`;


                btn_all = btn_detail + btn_edit + btn_activate;

                let btn =
                    `<button type="button" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 justify-content-between" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Action
                            <i class="fa fa-angle-down p-0 mt-1 float-right"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right shadow-5 px-2">
                            ` + btn_all + `
                        </div>`;

                return btn;
            },
        }, ]
        let columnDefs = [{
            targets: [0, 1],
            defaultContent: "-",
            orderable: false,
            searchable: true,
            className: 'align-middle text-color-main-text font-size-heading-4 py-5',
        }, {
            targets: [2,3],
            defaultContent: "-",
            orderable: false,
            searchable: false,
            className: 'align-middle text-center text-color-main-text font-size-heading-4 py-5',
        }];
        let initComplete = function () {
            let v_name = GetURLParameter('v_name');

            if (checkParams(['v_name']))
                $('#search').val(decodeURIComponent(v_name)).change();
        };

        getDataTable("#job_list", ajax, callback, columns, columnDefs, initComplete);

        $("#formJobManagementFilter").on('submit', function (e) {
            e.preventDefault();
            refreshData();
            $("#modalJobManagementFilter").modal('hide')
        });

        $("#search").on('change keyup', function () {
            refreshData();
        });
    }

    return {
        init: function () {
            vacancylist();
        }
    }

}();

$(document).ready(function () {
    DTPicker.init();
    getjobs.init();
    // getMaster();
    // jmFilter();
    $('.select2').select2({
        width: "100%"
    });
});

function viewJobMasterDetail(vid) {
    $('#modalVacancyDetail').modal('toggle');

    $.ajax({
        type: "POST",
        url: url_api + "/job/detail-job-master",
        data: { job_master_id : vid },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $('#vd_vacancy_name').html(response.data.vacancy_name || '-');
            $('#vd_department_desc').html(response.data.department_desc || '-');
            $('#vd_job_level_desc').html(response.data.job_level_desc || '-');
            $('#vd_job_type_desc').html(response.data.job_type_desc || '-');
            $('#vd_city_name').html(response.data.city_name ? ucwords(response.data.city_name) : '-');
            $('#vd_location').html(response.data.location ? ucwords(response.data.location) : '-');
            $('#vd_gender').html(response.data.gender || '-');
            $('#vd_major_name').html(response.data.major_name || '-');
            $('#vd_educ_desc').html(response.data.educ_desc || '-');
            $('#vd_min_exp').html(response.data.min_exp || '0').append(' Years');
            $('#vd_responsibility').html(response.data.responsibility || '-');
            $('#vd_other').html(response.data.other || '-');

            let age = '0';
            let min_age = response.data.min_age;
            let max_age = response.data.max_age;
            if (min_age && max_age)
                age = min_age + ' - ' + max_age;
            $('#vd_age').html(age + ' year(s)');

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

function refreshData() {
    $("#job_list").DataTable().ajax.reload();
}

function resetFilter() {
    $('#formJobManagementFilter .select2').val('').change();
}

function changeFlag(id, flag, job_master) {
    let title = '';
    let text = '';
    job_master = decodeURI(job_master);

    if (flag === 1) {
        title = "Are you sure?";
        text = "You want to activate this job master";
    } else {
        title = "Are you sure?";
        text = "You want to deactivate this job master";

    }

    Swal.fire({
        heightAuto: false,
        title: title,
        text: text,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes",
    }).then(function (result) {
        if (result.isConfirmed) {
            showLoadingSwal();
        }

        if (result.value) {
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
            });
            $.ajax({
                type: "POST",
                url: url_media_lokal + "/job/master/flag",
                data: {
                    job_master_id: id,
                    flag: flag
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                },
                success: function () {
                    swal.close();

                    if (flag === 1) {
                        getToast(
                            "job-master-actived",
                            "Job Master has been Activated!",
                            job_master + " has been successfully activated",
                            "success"
                        );
                    } else {
                        getToast(
                            "job-master-deactived",
                            "Job Master has been Deactivated!",
                            job_master + " has been successfully deactivated",
                            "success"
                        );
                    }
                    $("#job_list").DataTable().ajax.reload();
                },
                error: function (xhr) {
                    Swal.fire({
                        heightAuto: false,
                        title: "Oops! Something wrong just happened!",
                        text: xhr.responseText,
                        icon: "error",
                        confirmButtonText: "Dismiss",
                    });
                },
            });
        }
    });
}


// function jmFilter() {
//     $("#formJobManagementFilter [name=jmf_branch_id]").on('change', function () {
//         $("#formJobManagementFilter [name=jmf_directorate_id]").html('<option></option>');
//         $("#formJobManagementFilter [name=jmf_department_id]").html('<option></option>');
//         $("#formJobManagementFilter [name=jmf_division_id]").html('<option></option>');
//         $("#formJobManagementFilter [name=jmf_vacancy_id]").html('<option></option>');
//         $("#formJobManagementFilter [name=jmf_type]").change();
//     });

//     $("#formJobManagementFilter [name=jmf_type]").on('change', function () {
//         spinnerSelect2("add", "jmf_department_id");
//         $("#formJobManagementFilter [name=jmf_department_id]").html('<option></option>');
//         $("#formJobManagementFilter [name=jmf_division_id]").html('<option></option>');
//         $("#formJobManagementFilter [name=jmf_vacancy_id]").html('<option></option>');

//         let val = this.value;
//         if (val != '' && val != null) {
//             $.ajax({
//                 url: url_api_mika + "/master/department-by-directorate",
//                 type: "POST",
//                 data: {
//                     mika_type_id: val
//                 },
//                 beforeSend: function (xhr) {
//                     xhr.setRequestHeader('Authorization', 'Bearer ' + token)
//                 },
//                 success: function (response) {
//                     $.each(response.data, function (key, value) {
//                         $("#formJobManagementFilter [name=jmf_department_id]").append("<option value=" + value.department_id + ">" + value.department_desc + "</option>");
//                     });
//                 }
//             }).always(function () {
//                 spinnerSelect2("remove", "jmf_department_id");
//             });
//         } else {
//             spinnerSelect2("remove", "jmf_department_id");
//         }
//     });

//     $("#formJobManagementFilter [name=jmf_department_id]").on('change', function () {
//         spinnerSelect2("add", "jmf_division_id");
//         $("#formJobManagementFilter [name=jmf_division_id]").html('<option></option>');
//         $("#formJobManagementFilter [name=jmf_vacancy_id]").html('<option></option>');

//         let val = this.value;
//         if (val != '' && val != null) {
//             $.ajax({
//                 url: url_api_mika + "/master/division-by-department",
//                 type: "POST",
//                 data: {
//                     department_id: val
//                 },
//                 beforeSend: function (xhr) {
//                     xhr.setRequestHeader('Authorization', 'Bearer ' + token)
//                 },
//                 success: function (response) {
//                     $.each(response.data, function (key, value) {
//                         $("#formJobManagementFilter [name=jmf_division_id]").append("<option value=" + value.division_id + ">" + value.division_desc + "</option>");
//                     });
//                 }
//             }).always(function () {
//                 spinnerSelect2("remove", "jmf_division_id");
//             });
//         } else {
//             spinnerSelect2("remove", "jmf_division_id");
//         }
//     });

//     $("#formJobManagementFilter [name=jmf_division_id]").on('change', function () {
//         spinnerSelect2("add", "jmf_vacancy_id");
//         $("#formJobManagementFilter [name=jmf_vacancy_id]").html('<option></option>');

//         let val = this.value;
//         if (val != '' && val != null) {
//             $.ajax({
//                 url: url_api_mika + "/master/vacancy-active",
//                 type: "POST",
//                 data: {
//                     branch_id: $("#formJobManagementFilter [name=jmf_branch_id]").val(),
//                     department_id: $('#formJobManagementFilter [name=jmf_department_id]').val(),
//                     division_id: val,
//                 },
//                 beforeSend: function (xhr) {
//                     xhr.setRequestHeader('Authorization', 'Bearer ' + token)
//                 },
//                 success: function (response) {
//                     $.each(response.data, function (key, value) {
//                         $("#formJobManagementFilter [name=jmf_vacancy_id]").append("<option value=" + value.vacancy_id + ">" + value.vacancy_name + "</option>");
//                     });
//                 }
//             }).always(function () {
//                 spinnerSelect2("remove", "jmf_vacancy_id");
//             });
//         } else {
//             spinnerSelect2("remove", "jmf_vacancy_id");
//         }
//     });
// }
