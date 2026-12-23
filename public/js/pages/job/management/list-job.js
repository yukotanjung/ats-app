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
    var totaljob = function () {
        $.ajax({
            url: url_api + "/job/total-job",
            type: "POST",
            dataType: "json",
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            success: function (response) {
                $("#jobPosted").html(response.data.total_publish_job);
                $("#activeJob").html(response.data.total_active_job);
                $("#expiredJob").html(response.data.total_expired_job);
                $("#draftJob").html(response.data.total_draft_job);
            },
        });
    }

    var vacancylist = function () {
        let ajax = {
            type: "POST",
            url: url_api + "/job/all-job",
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
            data: "city_name",
            name: "city_name",
            render: function (data, type, full, meta) {
                return ucwords(data)
            }
        }, {
            data: "total_vacan",
            name: "total_vacan",
            render: function (data, type, row) {
                return data == 1 ? 'Corporate' : 'Branch';
            },
        }, {
            data: "flag",
            name: "flag",
            render: function (data, type, row) {
                switch (data) {
                    case 1:
                        if (row['flag_expired'] == 1) return (`<span class="badge badge-pill bg-secondary-yellow-500 text-white font-size-heading-6 py-3 px-5 m-auto">Expired</span>`);
                        else return (`<span class="badge badge-pill bg-secondary-green-400 text-white font-size-heading-6 py-3 px-5 m-auto">Active</span>`);
                    case 3:
                        return (`<span class="badge badge-pill bg-secondary-red text-white font-size-heading-6 py-3 px-5 m-auto">Rejected</span>`);
                    case 4:
                        if (row['flag_expired'] == 1) return (`<span class="badge badge-pill bg-secondary-yellow-500 text-white font-size-heading-6 py-3 px-5 m-auto">Expired</span>`);
                        else return (`<span class="badge badge-pill bg-secondary-red text-white font-size-heading-6 py-3 px-5 m-auto">Inactive</span>`);
                    case 9:
                        return (`<span class="badge badge-pill bg-blue-purple text-white font-size-heading-6 py-3 px-5 m-auto">Draft</span>`);
                    default:
                        return (`<span class="font-size-heading-6 px-5 m-auto">N/A</span>`);
                }
            },
        }, {
            data: "flag",
            name: "flag",
            render: function (data, type, row) {
                let vid = row['vacancy_id'];
                let btn_all = '';
                let btn_activate = `
                        <a onclick="activateJob(` + vid + `)" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
                                <path fill="#ababab" d="M245.48 125.57c-.34-.78-8.66-19.23-27.24-37.81C201 70.54 171.38 50 128 50S55 70.54 37.76 87.76c-18.58 18.58-26.9 37-27.24 37.81a6 6 0 0 0 0 4.88c.34.77 8.66 19.22 27.24 37.8C55 185.47 84.62 206 128 206s73-20.53 90.24-37.75c18.58-18.58 26.9-37 27.24-37.8a6 6 0 0 0 0-4.88ZM128 194c-31.38 0-58.78-11.42-81.45-33.93A134.77 134.77 0 0 1 22.69 128a134.56 134.56 0 0 1 23.86-32.06C69.22 73.42 96.62 62 128 62s58.78 11.42 81.45 33.94A134.56 134.56 0 0 1 233.31 128C226.94 140.21 195 194 128 194Zm0-112a46 46 0 1 0 46 46a46.06 46.06 0 0 0-46-46Zm0 80a34 34 0 1 1 34-34a34 34 0 0 1-34 34Z"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Activate
                            </span>
                        </a>`;
                let btn_deactivate = `
                        <a onclick="deactivateJob(` + vid + `)" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
                                <path fill="#ababab" d="M245.48 125.57c-.34-.78-8.66-19.23-27.24-37.81C201 70.54 171.38 50 128 50S55 70.54 37.76 87.76c-18.58 18.58-26.9 37-27.24 37.81a6 6 0 0 0 0 4.88c.34.77 8.66 19.22 27.24 37.8C55 185.47 84.62 206 128 206s73-20.53 90.24-37.75c18.58-18.58 26.9-37 27.24-37.8a6 6 0 0 0 0-4.88ZM128 194c-31.38 0-58.78-11.42-81.45-33.93A134.77 134.77 0 0 1 22.69 128a134.56 134.56 0 0 1 23.86-32.06C69.22 73.42 96.62 62 128 62s58.78 11.42 81.45 33.94A134.56 134.56 0 0 1 233.31 128C226.94 140.21 195 194 128 194Zm0-112a46 46 0 1 0 46 46a46.06 46.06 0 0 0-46-46Zm0 80a34 34 0 1 1 34-34a34 34 0 0 1-34 34Z"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Deactivate
                            </span>
                        </a>`;
                let btn_edit = `
                        <a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="` + url_media_lokal + `/job/management/edit?id=` + encryptParameterURL(vid) + `&f=` + encryptParameterURL(data) + `">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
                                <path fill="#ababab" d="m228.24 59.76l-32-32a6 6 0 0 0-8.48 0l-96 96A6 6 0 0 0 90 128v32a6 6 0 0 0 6 6h32a6 6 0 0 0 4.24-1.76l96-96a6 6 0 0 0 0-8.48ZM125.51 154H102v-23.51l66-66L191.51 88ZM200 79.51L176.49 56L192 40.49L215.51 64ZM222 120v88a14 14 0 0 1-14 14H48a14 14 0 0 1-14-14V48a14 14 0 0 1 14-14h88a6 6 0 0 1 0 12H48a2 2 0 0 0-2 2v160a2 2 0 0 0 2 2h160a2 2 0 0 0 2-2v-88a6 6 0 0 1 12 0Z"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Edit
                            </span>
                        </a>`;
                let btn_extend = `
                        <a onclick="extendExpiration(` + vid + `)" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                            <svg class="stroke-gray-ab" title="stroke" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 4H6C3.79086 4 2 5.79086 2 8V18C2 20.2091 3.79086 22 6 22H18C20.2091 22 22 20.2091 22 18V8C22 5.79086 20.2091 4 18 4Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8 2V6M16 2V6M2 10H22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Extend
                            </span>
                        </a>`;
                let btn_detail = `
                        <a onclick="viewVacancyDetail(` + vid + `)" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
                                <path fill="#ababab" d="M245.48 125.57c-.34-.78-8.66-19.23-27.24-37.81C201 70.54 171.38 50 128 50S55 70.54 37.76 87.76c-18.58 18.58-26.9 37-27.24 37.81a6 6 0 0 0 0 4.88c.34.77 8.66 19.22 27.24 37.8C55 185.47 84.62 206 128 206s73-20.53 90.24-37.75c18.58-18.58 26.9-37 27.24-37.8a6 6 0 0 0 0-4.88ZM128 194c-31.38 0-58.78-11.42-81.45-33.93A134.77 134.77 0 0 1 22.69 128a134.56 134.56 0 0 1 23.86-32.06C69.22 73.42 96.62 62 128 62s58.78 11.42 81.45 33.94A134.56 134.56 0 0 1 233.31 128C226.94 140.21 195 194 128 194Zm0-112a46 46 0 1 0 46 46a46.06 46.06 0 0 0-46-46Zm0 80a34 34 0 1 1 34-34a34 34 0 0 1-34 34Z"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Detail
                            </span>
                        </a>`;

                switch (data) {
                    case 1:
                        if (row['flag_expired'] == 1) btn_all = btn_extend + btn_detail + btn_edit;
                        else btn_all = btn_detail + btn_edit + btn_deactivate;
                        break;

                    case 9:
                        btn_all = btn_detail + btn_edit;
                        break;

                    case 4:
                        if (row['flag_expired'] == 1) btn_all = btn_extend;
                        else btn_all = btn_activate;
                        break;

                    default:
                        return `<button type="button" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 justify-content-between disabled">
                                Action
                                <i class="fa fa-angle-down p-0 mt-1 float-right"></i>
                            </button>`;

                }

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
            targets: [0, 1, 2],
            defaultContent: "-",
            orderable: false,
            searchable: true,
            className: 'align-middle text-color-main-text font-size-heading-4 py-5',
        }, {
            targets: [3, 4],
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
            totaljob();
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

// Activate Job
function activateJob(vid) {
    closeDropdown();

    Swal.fire({
        title: "Are you sure?",
        text: "you want to activate this vacancy",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes"
    }).then(function (result) {
        if (result.isConfirmed) showLoadingSwal();
        if (result.value) {
            $.ajax({
                type: "POST",
                url: url_media_lokal + '/job/activate',
                data: {
                    vacancy_id: vid
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    refreshData()

                    if (response.meta.code == '200')
                        getToast('job-green', 'Vacancy has been Activated!', 'Vacancy status has been updated', 'info');
                    else
                        errorSwal(response.meta);
                },
                error: function (xhr) {
                    errorSwal()
                }
            }).always(function () {
                swal.close();
            });
        } else {
            swal.close();
        }
    });
}

// Deactivate Job
function deactivateJob(vid) {
    closeDropdown();

    Swal.fire({
        title: "Are you sure?",
        text: "you want to deactivate this vacancy",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes"
    }).then(function (result) {
        if (result.isConfirmed) showLoadingSwal();
        if (result.value) {
            $.ajax({
                type: "POST",
                url: url_media_lokal + '/job/deactivate',
                data: {
                    vacancy_id: vid
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    refreshData()

                    if (response.meta.code == '200')
                        getToast('job-green', 'Vacancy has been Deactivated!', 'Vacancy status has been updated', 'info');
                    else
                        errorSwal(response.meta);
                },
                error: function (xhr) {
                    errorSwal()
                }
            }).always(function () {
                swal.close();
            });
        } else {
            swal.close();
        }
    });
}

// extend exp
function extendExpiration(vid) {
    closeDropdown();
    $("#modalExtendExpiration").modal('toggle');

    $('#formExtendExpiration [name=vid]').val(vid);
}

// extend exp form preparation
function extendExpirationForm() {
    $("#formExtendExpiration").validate({
        rules: {
            vacancy_id: {
                required: true
            },
            expired_date: {
                required: true
            },
        },
        messages: {
            vacancy_id: {
                required: "Identifier not found!"
            },
            expired_date: {
                required: "Expired Date must be filled"
            },
        },
        errorPlacement: function (error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function (label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function (form, event) {
            event.preventDefault();

            let formData = $(form).serialize();

            $('#btnExtendExpiration').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            $.ajax({
                type: "POST",
                url: url_media_lokal + '/job/extend-expiration',
                data: formData,
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token)
                },
                success: function (response) {
                    closeModal();
                    refreshData();

                    if (response.code == '200')
                        getToast('job-green', 'Vacancy Expiration Date has been Updated!', 'Vacancy Expiration Date has been Updated', 'info');
                    else
                        errorSwal(response)
                },
                error: function () {
                    errorSwal();
                },
            }).always(function () {
                $('#btnExtendExpiration').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            });
        }
    })

    $("#modalExtendExpiration").on('hidden.bs.modal', function () {
        $('#formExtendExpiration').trigger('reset');
        $('#formExtendExpiration [name="date"]').datepicker("setDate", new Date());
    })
}

function refreshData() {
    $("#job_list").DataTable().ajax.reload();
}

function resetFilter() {
    $('#formJobManagementFilter .select2').val('').change();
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
