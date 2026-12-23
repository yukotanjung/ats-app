"use strict";

$(document).ready(function () {

    pageTools(null, [
        [url_media_lokal, "Dashboard"],
        [url_media_lokal + '/Master Data', 'Master Data'],
        ["#", "Holiday"],
    ]);

    getDataTableHoliday.init();
    funcHoliday();
});

var getDataTableHoliday = (function () {
    var holidayList = async function () {
        let ajax = {
            type: "GET",
            url: url_api + "/tools/holiday",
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
                data: "date",
                name: "date",
                render: function (data, type, row, meta) {
                    let holidayDate = moment(new Date(data)).format("MMM D, YYYY");
                    return holidayDate;
                },
            },
            {
                data: "description",
                name: "description",
                render: function (data, type, row, meta) {
                    return data;
                },
            },
            {
                data: "id",
                name: "id",
                render: function (data, type, row) {
                    let holiday_id = row["id"];
                    let date = row["date"]
                    let description = row['description']
                    let btn_delete =
                                `<button onclick='deleteHoliday(` + holiday_id + `)' class="bd_level dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 256 256"><path fill="red" d="M162.83 98.83L133.66 128l29.17 29.17a4 4 0 0 1-5.66 5.66L128 133.66l-29.17 29.17a4 4 0 0 1-5.66-5.66L122.34 128L93.17 98.83a4 4 0 0 1 5.66-5.66L128 122.34l29.17-29.17a4 4 0 1 1 5.66 5.66ZM228 128A100 100 0 1 1 128 28a100.11 100.11 0 0 1 100 100Zm-8 0a92 92 0 1 0-92 92a92.1 92.1 0 0 0 92-92Z"/></svg>
                                    <span class="align-middle my-auto">
                                        Delete
                                    </span>
                                </button>`;

                    let btn_edit = `
                            <button class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" data-toggle='modal' data-target='#modal-holiday' onclick="editHoliday('` + holiday_id + `', '` + date + `', '` + description + `')">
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
                                ` + btn_edit + btn_delete + `
                            </div>`;

                    return btn;
                },
            },
        ];
        let columnDefs = [{
                targets: [0],
                defaultContent: "-",
                orderable: false,
                searchable: false,
                className: "align-middle text-color-main-text font-size-content-label-medium",
            },
            {
                targets: [1],
                defaultContent: "-",
                orderable: false,
                searchable: true,
                className: "align-middle text-color-main-text font-size-content-label-medium text-center",
            },
            {
                targets: [2],
                defaultContent: "-",
                orderable: false,
                searchable: false,
                className: "align-middle text-color-main-text font-size-content-label-medium text-center",
            },
        ];
        let initComplete = null;

        $("#search").on('change', function() {
            $("#table-holiday").DataTable().search(this.value).draw();
        });

        getDataTable(
            "#table-holiday",
            ajax,
            callback,
            columns,
            columnDefs,
            initComplete
        );
    };

    return {
        init: function () {
            holidayList();
        },
    };
})();

function funcHoliday() {

    $('#form-holiday [name=holiday_date]').datepicker({
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        },
        format: "dd/mm/yyyy",
        autoclose: true,
    });

    $("#form-holiday").attr(
        "action",
        url_media_lokal + "/master/add-holiday"
    );

    //act add/edit comment
    $("#form-holiday").validate({
        ignore: [],
        rules: {
            holiday_date: {
                required: true
            },
            description: {
                required: true,
            },
        },
        messages: {
            holiday_date: {
                required: "Date must be filled"
            },
            description: {
                required: "Description must be filled",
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
                    $("#btn-submit-holiday")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function () {
                    var type = $("#btn-submit-holiday").html();
                    var description = $(form).find('[name=description]').val();

                    closeModal();
                    $("#table-holiday").DataTable().ajax.reload();
                    if (type == "Add Holiday")
                        getToast(
                            "level-green",
                            "Holiday has been Added!",
                            description + " has been successfully added",
                            "success"
                        );
                    else
                        getToast(
                            "level-blue",
                            "Holiday has been Updated!",
                            description + " has been successfully Updated!",
                            "success"
                        );
                    $("#btn-submit-holiday")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                },
                error: function (xhr) {
                    $("#btn-submit-holiday")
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

    $("#modal-holiday").on("hidden.bs.modal", function () {
        $("#form-holiday").find("input").val("").trigger("change");
        $("#form-holiday").attr(
            "action",
            url_media_lokal + "/master/add-holiday"
        );
        $("#modal-holiday .modal-title").html("Add Holiday");
        $("#btn-submit-holiday").html("Add Holiday");
        $("#icon_preview").attr("icon", "bi:palette");
        hideLoadingHoliday();
    });

}

function hideLoadingHoliday() {
    $("#loading-holiday").hide();
    $("#form-holiday").show("slow");
}

function showLoadingHoliday() {
    $("#form-holiday").hide();
    $("#loading-holiday").show("slow");
}

function editHoliday(id,date,description) {
    showLoadingHoliday();
    $("#form-holiday").attr(
        "action",
        url_media_lokal + "/master/update-holiday"
    );
    $("#modal-holiday .modal-title").html("Edit Holiday");
    $("#btn-submit-holiday").html("Submit");

    $("#form-holiday [name=id]").val(id);
    $("#form-holiday [name=holiday_date]").val(moment(new Date(date)).format("DD/MM/YYYY"));
    $("#form-holiday [name=description]").val(description);

    hideLoadingHoliday();
}

function deleteHoliday(id) {
    let title = "Are you sure?";
    let text = "You want to delete this data";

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
                url: url_media_lokal + "/master/delete-holiday",
                data: {
                    id: id,
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                },
                success: function () {
                    swal.close();

                    getToast(
                        "level-deactived",
                        "Holiday has been deleted!",
                        "Data holiday has been successfully deleted",
                        "success"
                    );
                    $("#table-holiday").DataTable().ajax.reload();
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
