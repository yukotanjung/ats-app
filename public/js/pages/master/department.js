"use strict";

$(document).ready(function () {
    pageTools(null, [
        [url_media_lokal, "Dashboard"],
        [url_media_lokal + '/Master Data', 'Master Data'],
        ["#", "Divisi"],
    ]);

    getDataTableCompany.init();
    funcDepartment();
});

var getDataTableCompany = (function () {
    var departmentlist = async function () {
        let ajax = {
            type: "GET",
            url: url_api + "/tools/department/list-department",
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + token);
            },
            data: function (data) {
                data.search = $('#search').val();
            },
            dataSrc: function (json) {
                let data = json.data;

                return data;
            }
        };
        let callback = null;
        let columns = [
            {
                data: "department_desc",
                name: "department_desc",
                render: function (data, type, row, meta) {
                    return data;
                },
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
                    let department_id = row["department_id"];
                    let department_desc = row["department_desc"];
                    let btn_activate = "";

                    switch (data) {
                        case 0:
                            btn_activate =
                                `<button onclick='changeFlag(` + department_id + `, 1, "` + encodeURI(department_desc) + `")' class="bd_department dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 256 256"><path fill="green" d="M170.83 101.17a4 4 0 0 1 0 5.66l-56 56a4 4 0 0 1-5.66 0l-24-24a4 4 0 0 1 5.66-5.66L112 154.34l53.17-53.17a4 4 0 0 1 5.66 0ZM228 128A100 100 0 1 1 128 28a100.11 100.11 0 0 1 100 100Zm-8 0a92 92 0 1 0-92 92a92.1 92.1 0 0 0 92-92Z"/></svg>
                                    <span class="align-middle my-auto">
                                        Activate
                                    </span>
                                </button>`;
                            break;
                        case 1:
                            btn_activate =
                                `<button onclick='changeFlag(` + department_id + `, 0, "` + encodeURI(department_desc) + `")' class="bd_department dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">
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
                            <button class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" data-toggle='modal' data-target='#modal-department' onclick="editDepartment('` + department_id + `', '` + department_desc + `')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
                                    <path fill="#ababab" d="m228.24 59.76l-32-32a6 6 0 0 0-8.48 0l-96 96A6 6 0 0 0 90 128v32a6 6 0 0 0 6 6h32a6 6 0 0 0 4.24-1.76l96-96a6 6 0 0 0 0-8.48ZM125.51 154H102v-23.51l66-66L191.51 88ZM200 79.51L176.49 56L192 40.49L215.51 64ZM222 120v88a14 14 0 0 1-14 14H48a14 14 0 0 1-14-14V48a14 14 0 0 1 14-14h88a6 6 0 0 1 0 12H48a2 2 0 0 0-2 2v160a2 2 0 0 0 2 2h160a2 2 0 0 0 2-2v-88a6 6 0 0 1 12 0Z"/>
                                </svg>
                                <span class="align-middle my-auto">
                                    Edit
                                </span>
                            </button>`;

                    let btn =
                        `<button type="button" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 justify-content-between" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Action
                                <i class="fa fa-angle-down p-0 mt-1 float-right"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right shadow-5 px-2">
                                ` + btn_edit + btn_activate + `
                            </div>`;

                    return btn;
                },
            },
        ];
        let columnDefs = [{
                targets: [0],
                defaultContent: "-",
                orderable: false,
                searchable: true,
                className: "align-middle text-color-main-text font-size-content-label-medium",
            },
            {
                targets: [1,2],
                defaultContent: "-",
                orderable: false,
                searchable: false,
                className: "align-middle text-color-main-text font-size-content-label-medium text-center",
            },
        ];
        let initComplete = null;

        $("#search").on('change', function() {
            $("#table-department").DataTable().search(this.value).draw();
        });

        getDataTable(
            "#table-department",
            ajax,
            callback,
            columns,
            columnDefs,
            initComplete
        );
    };

    return {
        init: function () {
            departmentlist();
        },
    };
})();

// Tab Department
function funcDepartment() {
    $("#form-department").attr(
        "action",
        url_media_lokal + "/master/add-department"
    );

    //act add/edit comment
    $("#form-department").validate({
        ignore: [],
        rules: {
            department_desc: {
                required: true
            },
        },
        messages: {
            department_desc: {
                required: "Name must be filled"
            },
        },
        errorPlacement: function (error, element) {
            $(element)
                .closest(".form-group")
                .find(".form-text")
                .html(error.html());
        },
        success: function (element) {
            $(element).closest(".form-group").find(".form-text").html("");
        },
        submitHandler: function (form, event) {
            event.preventDefault();
            var serializedData = $(form).serialize();

            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
            });

            $.ajax({
                url: $(form).attr("action"),
                type: "POST",
                data: serializedData,
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                    $("#btn-submit-department")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function () {
                    var type = $("#btn-submit-department").html();
                    let department = $(form).find('[name=department_desc]').val();

                    closeModal();
                    $("#table-department").DataTable().ajax.reload();
                    if (type == "Add Department")
                        getToast(
                            "department-green",
                            "Department has been Added!",
                            department + " has been successfully added",
                            "success"
                        );
                    else
                        getToast(
                            "department-blue",
                            "Department has been Updated!",
                            department + " has been successfully Updated!",
                            "success"
                        );
                    $("#btn-submit-department")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                },
                error: function (xhr) {
                    $("#btn-submit-department")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                    Swal.fire({
                        heightAuto: false,
                        title: "Oops! Something wrong just happened!",
                        text: xhr.responseText,
                        icon: "error",
                        confirmButtonText: "Dismiss",
                    });
                },
            });
        },
    });

    $("#modal-department").on("hidden.bs.modal", function () {
        $("#form-department").find("input").val("").trigger("change");
        $("#form-department").attr(
            "action",
            url_media_lokal + "/master/add-department"
        );
        $("#modal-department .modal-title").html("Add Department");
        $("#btn-submit-department").html("Add Department");
        $("#icon_preview").attr("icon", "bi:palette");
        hideLoadingDepartment();
    });
}

function hideLoadingDepartment() {
    $("#loading-department").hide();
    $("#form-department").show("slow");
}

function showLoadingDepartment() {
    $("#form-department").hide();
    $("#loading-department").show("slow");
}

function editDepartment(
    department_id,
    department_desc,
    head_name,
    head_email,
    icon
) {
    showLoadingDepartment();
    $("#form-department").attr(
        "action",
        url_media_lokal + "/master/update-department"
    );
    $("#modal-department .modal-title").html("Edit Divisi");
    $("#btn-submit-department").html("Submit");

    $("#form-department [name=department_id]").val(department_id);
    $("#form-department [name=icon]").val(icon);
    $("#form-department [name=department_desc]").val(department_desc);
    $("#form-department [name=head_name]").val(head_name);
    $("#form-department [name=head_email]").val(head_email);
    $("#icon_preview").attr("icon", icon);

    hideLoadingDepartment();
}

function changeFlag(id, flag, department) {
    let title = '';
    let text = '';
    department = decodeURI(department);

    if (flag === 1) {
        title = "Are you sure?";
        text = "You want to activate this divisi";
    } else {
        title = "Are you sure?";
        text = "You want to deactivate this divisi";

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
                url: url_media_lokal + "/master/change-department",
                data: {
                    department_id: id,
                    flag: flag
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                },
                success: function () {
                    swal.close();

                    if (flag === 1) {
                        getToast(
                            "department-actived",
                            "Divisi has been Activated!",
                            department + " has been successfully activated",
                            "success"
                        );
                    } else {
                        getToast(
                            "department-deactived",
                            "Divisi has been Deactivated!",
                            department + " has been successfully deactivated",
                            "success"
                        );
                    }
                    $("#table-department").DataTable().ajax.reload();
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
