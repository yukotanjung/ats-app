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
                $("#formRequisitionManagementFilter [name=rmf_branch_id]").append("<option value=" + value.personnel_area_id + ">" + value.personnel_area_desc + "</option>");
            });
            $.each(response.data.department, function (key, value) {
                $("#formRequisitionManagementFilter [name=rmf_department_id]").append("<option value=" + value.department_id + ">" + value.department_desc + "</option>");
            });
            $.each(response.data.division, function (key, value) {
                $("#formRequisitionManagementFilter [name=rmf_division_id]").append("<option value=" + value.division_id + ">" + value.division_desc + "</option>");
            });
            $.each(response.data.vacancy_active, function (key, value) {
                $("#formRequisitionManagementFilter [name=rmf_vacancy_id]").append("<option value='" + value.vacancy_name + "'>" + value.vacancy_name + "</option>");
            });

            $('#formRequisitionManagementFilter .select2').select2({
                width: "100%"
            });
        },
    });
};
var getRequisitions = function () {
    var totalRequisition = function () {
        $.ajax({
            url: url_api + "/job/total-req",
            type: "POST",
            dataType: "json",
            data: {
                requisition_type : 'fpk',
            },
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            success: function (response) {
                $("#fptkTotal").html(response.data.total_req);
                $("#fptkInProgress").html(response.data.total_processed_req);
                $("#fptkRejected").html(response.data.total_rejected_req);
                $("#fptkApproved").html(response.data.total_approved_job);
                $("#fptkRevised").html(response.data.total_revised_job);
                $("#fptkPublished").html(response.data.total_publish_job);
                $("#fptkClosed").html(response.data.total_closed_job);
                $("#fptkFullfillment").html(response.data.total_fullfillment_job);
            },
        });
    }

    var requisitionList = function () {
        let ajax = {
            type: 'POST',
            url: url_api + '/job/all-requisition',
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            data: function (data) {
                data.requisition_type = 'fpk';
                data.search = $('#search').val();
                data.status = $('#formRequisitionManagementFilter [name=rmf_status]').val();
            },
        };
        let callback = function (settings) {
            // $('.total-requisition').html($('#requisition_list').DataTable().rows().count() + " Requisitions");
        };
        let columns = [{
            data: "vacancy_name",
            name: "vacancy_name",
            render: function (data, type, full, meta) {
                let vname = full['vacancy_name']
                return `<div class="d-flex flex-column">
                            <a class="text-color-primary-blue-500" href="`+url_media_lokal+`/candidate/management?vid=` + encryptParameterURL(vname) + `">
                                <span class="font-size-heading-4 text-color-primary-blue-500">${ucwords(data)} (${full['total_vacan']})</span>
                            </a>
                        </div>`
            }
        }, {
            data: "department_desc",
            name: "department_desc",
        }, {
            data: "location",
            name: "location",
            render: function (data, type, full, meta) {
                return `<div class="d-flex flex-column">
                            <span class="font-size-heading-4 text-color-main-text">${data ?? '-'}</span>
                            <span class="font-size-heading-5 text-color-main-text">${ucwords(full['city_name'])}</span>
                        </div>`
            }
        }, {
            data: 'name',
            name: 'name',
            render: function (data, type, full, meta) {
                return `<div class="d-flex flex-column">
                            <span class="font-size-heading-4 text-color-main-text">${data}</span>
                            <span class="font-size-heading-5 text-color-main-text">${full['email']}</span>
                        </div>`
            }
        }, {
            data: 'status',
            name: 'status',
            render: function (data, type, full, meta) {
                switch (data) {
                    case 'progress':
                        return `<span class="badge badge-pill text-white py-3 px-5" style="background-color:#ffcf32">Progress</span>`;
                    case 'reject':
                        return `<span class="badge badge-pill text-white py-3 px-5" style="background-color:#ff0000">Rejected</span>`;
                    case 'done':
                        return `<span class="badge badge-pill text-white py-3 px-5" style="background-color:#71cb86">Approved</span>`;
                    case 'revised':
                        return `<span class="badge badge-pill text-white py-3 px-5" style="background-color:#ff7f00">Revised</span>`;
                    case 'publish':
                        return `<span class="badge badge-pill text-white py-3 px-5" style="background-color:#0a84ff">Published</span>`;
                    case 'close':
                        return `<span class="badge badge-pill text-white py-3 px-5" style="background-color:#2fdfef">Canceled</span>`;
                    case 'fulfillment':
                        return `<span class="badge badge-pill text-white py-3 px-5" style="background-color:#9400d3">Fulfillment</span>`;
                    default:
                        ''
                }
            }
        }, {
            data: '',
            name: '',
            render: function (data, type, full, meta) {
                let vid         = full['vacancy_id'];;
                let approval_id = full['approval_id'];
                let vname       = full['vacancy_name'];
                let bid         = full['branch_id'];
                let status      = full['status'];
                let evaluation  = full['evaluation'];

                let btn_approval_history = `
                        <a onclick="getApprovalHistory(` + vid + `)" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 256 256"><path fill="#ababab" d="M148 80a4 4 0 0 1 4-4h96a4 4 0 0 1 0 8h-96a4 4 0 0 1-4-4Zm100 44h-96a4 4 0 0 0 0 8h96a4 4 0 0 0 0-8Zm0 48h-72a4 4 0 0 0 0 8h72a4 4 0 0 0 0-8Zm-100.13 19a4 4 0 0 1-2.87 4.87a3.87 3.87 0 0 1-1 .13a4 4 0 0 1-3.87-3c-6.71-26.08-32-45-60.13-45s-53.41 18.92-60.13 45a4 4 0 1 1-7.74-2c5.92-23 24.57-41.14 47.52-48a44 44 0 1 1 40.7 0c22.95 6.86 41.65 25 47.52 48ZM80 140a36 36 0 1 0-36-36a36 36 0 0 0 36 36Z"/></svg>
                            <span class="align-middle my-auto">
                            Approval History
                            </span>
                        </a>`;

                let btn_cancel = `
                    <a onclick="updateStatusReq(`+ approval_id +`, 3)" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 256 256"><path fill="red" d="M162.83 98.83L133.66 128l29.17 29.17a4 4 0 0 1-5.66 5.66L128 133.66l-29.17 29.17a4 4 0 0 1-5.66-5.66L122.34 128L93.17 98.83a4 4 0 0 1 5.66-5.66L128 122.34l29.17-29.17a4 4 0 1 1 5.66 5.66ZM228 128A100 100 0 1 1 128 28a100.11 100.11 0 0 1 100 100Zm-8 0a92 92 0 1 0-92 92a92.1 92.1 0 0 0 92-92Z"/></svg>
                        <span class="align-middle my-auto">
                        Cancel
                        </span>
                    </a>`;

                let btn_close = `
                    <a onclick="updateStatusReq(`+ approval_id +`, 4)" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 256 256"><path fill="red" d="M162.83 98.83L133.66 128l29.17 29.17a4 4 0 0 1-5.66 5.66L128 133.66l-29.17 29.17a4 4 0 0 1-5.66-5.66L122.34 128L93.17 98.83a4 4 0 0 1 5.66-5.66L128 122.34l29.17-29.17a4 4 0 1 1 5.66 5.66ZM228 128A100 100 0 1 1 128 28a100.11 100.11 0 0 1 100 100Zm-8 0a92 92 0 1 0-92 92a92.1 92.1 0 0 0 92-92Z"/></svg>
                        <span class="align-middle my-auto">
                        Cancel
                        </span>
                    </a>`;

                let btn_fulfill = `
                    <a onclick="updateStatusReq(`+ approval_id +`, 6)" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 256 256"><path fill="green" d="M170.83 101.17a4 4 0 0 1 0 5.66l-56 56a4 4 0 0 1-5.66 0l-24-24a4 4 0 0 1 5.66-5.66L112 154.34l53.17-53.17a4 4 0 0 1 5.66 0ZM228 128A100 100 0 1 1 128 28a100.11 100.11 0 0 1 100 100Zm-8 0a92 92 0 1 0-92 92a92.1 92.1 0 0 0 92-92Z"/></svg>
                        <span class="align-middle my-auto">
                        Fulfillment
                        </span>
                    </a>`;

                let btn_edit_fptk = `
                    <a href="`+ url_media_lokal +`/job/requisition/edit?id=` + encryptParameterURL(vid) + `&f=`+ encryptParameterURL('1') +`" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
                            <path fill="#ababab" d="m228.24 59.76l-32-32a6 6 0 0 0-8.48 0l-96 96A6 6 0 0 0 90 128v32a6 6 0 0 0 6 6h32a6 6 0 0 0 4.24-1.76l96-96a6 6 0 0 0 0-8.48ZM125.51 154H102v-23.51l66-66L191.51 88ZM200 79.51L176.49 56L192 40.49L215.51 64ZM222 120v88a14 14 0 0 1-14 14H48a14 14 0 0 1-14-14V48a14 14 0 0 1 14-14h88a6 6 0 0 1 0 12H48a2 2 0 0 0-2 2v160a2 2 0 0 0 2 2h160a2 2 0 0 0 2-2v-88a6 6 0 0 1 12 0Z"/>
                        </svg>
                        <span class="align-middle my-auto">
                            Edit
                        </span>
                    </a>`;

                let link_btn_details = '#';
                link_btn_details = ({
                    'done': url_media_lokal +`/job/requisition/detail?id=` + encryptParameterURL(vid),
                    'publish': url_media_lokal +`/job/requisition/approve?id=` + encryptParameterURL(vid),
                })[status] ?? url_media_lokal +`/job/requisition/approve?id=` + encryptParameterURL(vid);
                // if (user_type == 'A' || user_type == 'HR') {
                // } else {
                //     // link_btn_details = ({
                //     //     'publish': url_media_lokal +`/job/management/?vname=` + encodeURIComponent(vname),
                //     // })[status] ?? url_media_lokal +`/job/requisition/approve?id=` + encryptParameterURL(vid);
                //     link_btn_details = url_media_lokal +`/job/requisition/approve?id=` + encryptParameterURL(vid);
                // }

                let btn_details =
                    `<a href="` + link_btn_details + `" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
                                <path fill="#ababab" d="M245.48 125.57c-.34-.78-8.66-19.23-27.24-37.81C201 70.54 171.38 50 128 50S55 70.54 37.76 87.76c-18.58 18.58-26.9 37-27.24 37.81a6 6 0 0 0 0 4.88c.34.77 8.66 19.22 27.24 37.8C55 185.47 84.62 206 128 206s73-20.53 90.24-37.75c18.58-18.58 26.9-37 27.24-37.8a6 6 0 0 0 0-4.88ZM128 194c-31.38 0-58.78-11.42-81.45-33.93A134.77 134.77 0 0 1 22.69 128a134.56 134.56 0 0 1 23.86-32.06C69.22 73.42 96.62 62 128 62s58.78 11.42 81.45 33.94A134.56 134.56 0 0 1 233.31 128C226.94 140.21 195 194 128 194Zm0-112a46 46 0 1 0 46 46a46.06 46.06 0 0 0-46-46Zm0 80a34 34 0 1 1 34-34a34 34 0 0 1-34 34Z"/>
                            </svg>
                            <span class="align-middle my-auto">
                                View
                            </span>
                        </a>`;

                let btn_view = `
                        <a onclick="viewVacancyDetail(` + vid + `)" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
                                <path fill="#ababab" d="M245.48 125.57c-.34-.78-8.66-19.23-27.24-37.81C201 70.54 171.38 50 128 50S55 70.54 37.76 87.76c-18.58 18.58-26.9 37-27.24 37.81a6 6 0 0 0 0 4.88c.34.77 8.66 19.22 27.24 37.8C55 185.47 84.62 206 128 206s73-20.53 90.24-37.75c18.58-18.58 26.9-37 27.24-37.8a6 6 0 0 0 0-4.88ZM128 194c-31.38 0-58.78-11.42-81.45-33.93A134.77 134.77 0 0 1 22.69 128a134.56 134.56 0 0 1 23.86-32.06C69.22 73.42 96.62 62 128 62s58.78 11.42 81.45 33.94A134.56 134.56 0 0 1 233.31 128C226.94 140.21 195 194 128 194Zm0-112a46 46 0 1 0 46 46a46.06 46.06 0 0 0-46-46Zm0 80a34 34 0 1 1 34-34a34 34 0 0 1-34 34Z"/>
                            </svg>
                            <span class="align-middle my-auto">
                                View
                            </span>
                        </a>`;

                let btn_print_fptk =
                    `<a href="#" onclick="printFPTK(` + vid + `)" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
                                <path fill="#ababab" d="M214.67 74H198V40a6 6 0 0 0-6-6H64a6 6 0 0 0-6 6v34H41.33C28.47 74 18 83.87 18 96v80a6 6 0 0 0 6 6h34v34a6 6 0 0 0 6 6h128a6 6 0 0 0 6-6v-34h34a6 6 0 0 0 6-6V96c0-12.13-10.47-22-23.33-22ZM70 46h116v28H70Zm116 164H70v-52h116Zm40-40h-28v-18a6 6 0 0 0-6-6H64a6 6 0 0 0-6 6v18H30V96c0-5.51 5.08-10 11.33-10h173.34c6.25 0 11.33 4.49 11.33 10Zm-28-54a10 10 0 1 1-10-10a10 10 0 0 1 10 10Z"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Print FPTK
                            </span>
                        </a>`;

                let all_btn = '';
                switch (status) {
                    case 'publish':
                        all_btn = btn_view + btn_edit_fptk + btn_close + btn_fulfill + btn_approval_history //+ btn_print_fptk
                        break;
                    case 'done':
                        all_btn = btn_details + btn_close + btn_fulfill + btn_approval_history //+ btn_print_fptk
                        break;
                    case 'cancel':
                        all_btn = btn_view + btn_approval_history
                        break;
                    case 'close':
                        all_btn = btn_view + btn_approval_history //+ btn_print_fptk
                        break;
                    default:
                        all_btn = btn_details + btn_approval_history
                        break;
                }

                let btn =
                    `<button type="button" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 justify-content-between" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Action
                            <i class="fa fa-angle-down p-0 mt-1 float-right"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right shadow-5 px-2">
                            ` + all_btn + `
                        </div>`;

                return btn;
            }
        }];
        let columnDefs = [{
            targets: [0, 1, 2, 3],
            defaultContent: "-",
            orderable: false,
            searchable: true,
            className: 'align-middle text-color-main-text font-size-heading-4 py-5',
        }, {
            targets: [4, 5],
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

        getDataTable("#requisition_list", ajax, callback, columns, columnDefs, initComplete);

        $("#formRequisitionManagementFilter").on('submit', function (e) {
            e.preventDefault();
            refreshData();
            $("#modalRequisitionManagementFilter").modal('hide')
        });

        $("#search").on('change keyup', function () {
            refreshData();
        });
    }

    return {
        init: function () {
            totalRequisition();
            requisitionList();
        }
    }

}();

$(document).ready(function () {
    getRequisitions.init();
    // getMaster();
    // rmFilter();
    $('.select2').select2({
        width: "100%"
    });
});

function refreshData() {
    $('#requisition_list').DataTable().ajax.reload();
}

function printFPTK(vid) {
    let url = url_media_lokal + `/export/job/fptk?vacancy_id=` + vid;

    window.open(url);
}

function resetFilter() {
    $('#formRequisitionManagementFilter .select2').val('').change();
}

// function rmFilter() {
//     $("#formRequisitionManagementFilter [name=rmf_branch_id]").on('change', function () {
//         $("#formRequisitionManagementFilter [name=rmf_directorate_id]").html('<option></option>');
//         $("#formRequisitionManagementFilter [name=rmf_department_id]").html('<option></option>');
//         $("#formRequisitionManagementFilter [name=rmf_division_id]").html('<option></option>');
//         $("#formRequisitionManagementFilter [name=rmf_vacancy_id]").html('<option></option>');
//         $("#formRequisitionManagementFilter [name=rmf_type]").change();
//     });

//     $("#formRequisitionManagementFilter [name=rmf_type]").on('change', function () {
//         spinnerSelect2("add", "rmf_department_id");
//         $("#formRequisitionManagementFilter [name=rmf_department_id]").html('<option></option>');
//         $("#formRequisitionManagementFilter [name=rmf_division_id]").html('<option></option>');
//         $("#formRequisitionManagementFilter [name=rmf_vacancy_id]").html('<option></option>');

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
//                         $("#formRequisitionManagementFilter [name=rmf_department_id]").append("<option value=" + value.department_id + ">" + value.department_desc + "</option>");
//                     });
//                 }
//             }).always(function () {
//                 spinnerSelect2("remove", "rmf_department_id");
//             });
//         } else {
//             spinnerSelect2("remove", "rmf_department_id");
//         }
//     });

//     $("#formRequisitionManagementFilter [name=rmf_department_id]").on('change', function () {
//         spinnerSelect2("add", "rmf_division_id");
//         $("#formRequisitionManagementFilter [name=rmf_division_id]").html('<option></option>');
//         $("#formRequisitionManagementFilter [name=rmf_vacancy_id]").html('<option></option>');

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
//                         $("#formRequisitionManagementFilter [name=rmf_division_id]").append("<option value=" + value.division_id + ">" + value.division_desc + "</option>");
//                     });
//                 }
//             }).always(function () {
//                 spinnerSelect2("remove", "rmf_division_id");
//             });
//         } else {
//             spinnerSelect2("remove", "rmf_division_id");
//         }
//     });

//     $("#formRequisitionManagementFilter [name=rmf_division_id]").on('change', function () {
//         spinnerSelect2("add", "rmf_vacancy_id");
//         $("#formRequisitionManagementFilter [name=rmf_vacancy_id]").html('<option></option>');

//         let val = this.value;
//         if (val != '' && val != null) {
//             $.ajax({
//                 url: url_api_mika + "/master/vacancy-active",
//                 type: "POST",
//                 data: {
//                     branch_id: $("#formRequisitionManagementFilter [name=rmf_branch_id]").val(),
//                     department_id: $('#formRequisitionManagementFilter [name=rmf_department_id]').val(),
//                     division_id: val,
//                 },
//                 beforeSend: function (xhr) {
//                     xhr.setRequestHeader('Authorization', 'Bearer ' + token)
//                 },
//                 success: function (response) {
//                     $.each(response.data, function (key, value) {
//                         $("#formRequisitionManagementFilter [name=rmf_vacancy_id]").append("<option value=" + value.vacancy_id + ">" + value.vacancy_name + "</option>");
//                     });
//                 }
//             }).always(function () {
//                 spinnerSelect2("remove", "rmf_vacancy_id");
//             });
//         } else {
//             spinnerSelect2("remove", "rmf_vacancy_id");
//         }
//     });
// }

function updateStatusReq(approval_id, approval_status) {
    closeDropdown();

    var status = '';
    if(approval_status == 3){
        status = 'cancel';
    } else if (approval_status == 4) {
        status = 'cancel';
    }

    Swal.fire({
        title: "Are you sure?",
        text: "you want to "+ status +" this FPTK",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes"
    }).then(function(result) {
        if (result.isConfirmed) showLoadingSwal();
        if (result.value) {
            $.ajax({
                type: "POST",
                dataType: "JSON",
                url: url_media_lokal + '/job/requisition/update-status',
                data: {
                    approval_id: approval_id,
                    approval_status: approval_status,
                },
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                },
                success: function(meta) {
                    if (meta.code == 200) {
                        if(approval_status == 3){
                            status = 'Canceled';
                        } else if (approval_status == 4) {
                            status = 'Canceled';
                        }
                        getToast(status, 'FPK has been '+ status +'!', 'FPK has been Updated', 'info');
                        refreshData();
                    } else {
                        errorSwal(meta);
                    }
                },
                error: function(xhr) {
                    errorSwal(xhr.responseJSON.meta);
                }
            }).always(function() {
                closeModal();
                swal.close();
            });
        } else {
            swal.close();
        }
    });
}
