"use strict";

$(document).ready(function () {

    pageTools(null, [
        [url_media_lokal, "Dashboard"],
        [url_media_lokal + '/Master Data', 'Master Data'],
        ["#", "Level"],
    ]);

    getDataTableCompany.init();
    funcLevel();
});

var getDataTableCompany = (function () {
    var levellist = async function () {
        let ajax = {
            type: "GET",
            url: url_api + "/tools/level/list-level",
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
                data: "job_level_desc",
                name: "job_level_desc",
                render: function (data, type, row, meta) {
                    return data;
                },
            },
            {
                data: "sla_date",
                name: "sla_date",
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
                    let job_level_id = row["job_level_id"];
                    let job_level_desc = row["job_level_desc"];
                    let sla_date = row["sla_date"] == null ? "" : row["sla_date"]
                    let btn_activate = "";

                    switch (data) {
                        case 0:
                            btn_activate =
                                `<button onclick='changeFlag(` + job_level_id + `, 1, "` + encodeURI(job_level_desc) + `")' class="bd_level dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 256 256"><path fill="green" d="M170.83 101.17a4 4 0 0 1 0 5.66l-56 56a4 4 0 0 1-5.66 0l-24-24a4 4 0 0 1 5.66-5.66L112 154.34l53.17-53.17a4 4 0 0 1 5.66 0ZM228 128A100 100 0 1 1 128 28a100.11 100.11 0 0 1 100 100Zm-8 0a92 92 0 1 0-92 92a92.1 92.1 0 0 0 92-92Z"/></svg>
                                    <span class="align-middle my-auto">
                                        Activate
                                    </span>
                                </button>`;
                            break;
                        case 1:
                            btn_activate =
                                `<button onclick='changeFlag(` + job_level_id + `, 0, "` + encodeURI(job_level_desc) + `")' class="bd_level dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">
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
                            <button class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" data-toggle='modal' data-target='#modal-level' onclick="editLevel('` + job_level_id + `', '` + job_level_desc + `', '` + sla_date + `' )">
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
            $("#table-level").DataTable().search(this.value).draw();
        });

        getDataTable(
            "#table-level",
            ajax,
            callback,
            columns,
            columnDefs,
            initComplete
        );
    };

    return {
        init: function () {
            levellist();
        },
    };
})();

// Tab Level
function funcLevel() {
    $("#form-level").attr(
        "action",
        url_media_lokal + "/master/add-level"
    );

    //act add/edit comment
    $("#form-level").validate({
        ignore: [],
        rules: {
            job_level_desc: {
                required: true
            },
            sla_date: {
                required: true,
                number : true,
            },
        },
        messages: {
            job_level_desc: {
                required: "Name must be filled"
            },
            sla_date: {
                required: "Minimum sla date must be filled",
                number : "Input provide number only",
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
                    $("#btn-submit-level")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function () {
                    var type = $("#btn-submit-level").html();
                    var level = $(form).find('[name=job_level_desc]').val();

                    closeModal();
                    $("#table-level").DataTable().ajax.reload();
                    if (type == "Add Level")
                        getToast(
                            "level-green",
                            "Level has been Added!",
                            level + " has been successfully added",
                            "success"
                        );
                    else
                        getToast(
                            "level-blue",
                            "Level has been Updated!",
                            level + " has been successfully Updated!",
                            "success"
                        );
                    $("#btn-submit-level")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                },
                error: function (xhr) {
                    $("#btn-submit-level")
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

    $("#modal-level").on("hidden.bs.modal", function () {
        $("#form-level").find("input").val("").trigger("change");
        $("#form-level").attr(
            "action",
            url_media_lokal + "/master/add-level"
        );
        $("#modal-level .modal-title").html("Add Level");
        $("#btn-submit-level").html("Add Level");
        $("#icon_preview").attr("icon", "bi:palette");
        hideLoadingLevel();
    });
}

function hideLoadingLevel() {
    $("#loading-level").hide();
    $("#form-level").show("slow");
}

function showLoadingLevel() {
    $("#form-level").hide();
    $("#loading-level").show("slow");
}

function editLevel(job_level_id,job_level_desc,sla_date) {
    showLoadingLevel();
    $("#form-level").attr(
        "action",
        url_media_lokal + "/master/update-level"
    );
    $("#modal-level .modal-title").html("Edit Level");
    $("#btn-submit-level").html("Submit");

    $("#form-level [name=job_level_id]").val(job_level_id);
    $("#form-level [name=job_level_desc]").val(job_level_desc);
    $("#form-level [name=sla_date]").val(sla_date);

    hideLoadingLevel();
}

function changeFlag(id, flag, level) {
    let title = '';
    let text = '';
    level = decodeURI(level);

    if (flag === 1) {
        title = "Are you sure?";
        text = "You want to activate this level";
    } else {
        title = "Are you sure?";
        text = "You want to deactivate this level";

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
                url: url_media_lokal + "/master/change-level",
                data: {
                    job_level_id: id,
                    flag: flag
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                },
                success: function () {
                    swal.close();

                    if (flag === 1) {
                        getToast(
                            "level-actived",
                            "Level has been Activated!",
                            level + " has been successfully activated",
                            "success"
                        );
                    } else {
                        getToast(
                            "level-deactived",
                            "Level has been Deactivated!",
                            level + " has been successfully deactivated",
                            "success"
                        );
                    }
                    $("#table-level").DataTable().ajax.reload();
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
