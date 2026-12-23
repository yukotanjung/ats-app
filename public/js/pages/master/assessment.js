"use strict";

$(document).ready(function () {
    pageTools(null, [
        [url_media_lokal, "Dashboard"],
        [url_media_lokal + '/Master Data', 'Master Data'],
        ["#", "Assessment"],
    ]);

    $('.select2').select2({ width: "100%" });

    getDataTableCompany.init();
    getMaster();
    funcCity();
    KTFormRepeater.init();
});

function getMaster() {
    $.ajax({
        url: url_api + "/master/all-master-dynamic",
        type: "POST",
        data: {
            province: '1',
        },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $("#province_id").empty();

            $("#province_id").append(`<option>Choose Province</option>`);
            $.each(response.data.province, function (key, value) {
                $("#province_id").append(`<option value="`+ value.province_id +`">`+ value.province_name +`</option>`);
            });

            $("#province_id").trigger("change")
        }
    });
}

var KTFormRepeater = function() {

    // Private functions
    var demo1 = function() {
        $('#kt_repeater_1').repeater({
            initEmpty: false,

            defaultValues: {
                'text-input': 'foo'
            },

            show: function () {
                $(this).slideDown();
            },

            hide: function (deleteElement) {
                $(this).slideUp(deleteElement);
            }
        });
    }

    return {
        // public functions
        init: function() {
            demo1();
        }
    };
}();

var getDataTableCompany = (function () {
    var citylist = async function () {
        let ajax = {
            type: "GET",
            url: url_api + "/tools/city/list-city",
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + token);
            },
            data: function (data) {
                //
            },
            dataSrc: function (json) {
                let data = json.data;

                return data;
            }
        };
        let callback = null;
        let columns = [
            {
                data: "city_name",
                name: "city_name",
                render: function (data, type, row, meta) {
                    return data;
                },
            },
            {
                data: "province_name",
                name: "province_name",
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
                    let city_id = row["city_id"];
                    let city_name = row["city_name"];
                    let province_id = row["province_id"];
                    let btn_activate = "";

                    switch (data) {
                        case 0:
                            btn_activate =
                                `<button onclick='changeFlag(` + city_id + `, 1, "` + encodeURI(city_name) + `")' class="bd_city dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 256 256"><path fill="green" d="M170.83 101.17a4 4 0 0 1 0 5.66l-56 56a4 4 0 0 1-5.66 0l-24-24a4 4 0 0 1 5.66-5.66L112 154.34l53.17-53.17a4 4 0 0 1 5.66 0ZM228 128A100 100 0 1 1 128 28a100.11 100.11 0 0 1 100 100Zm-8 0a92 92 0 1 0-92 92a92.1 92.1 0 0 0 92-92Z"/></svg>
                                    <span class="align-middle my-auto">
                                        Activate
                                    </span>
                                </button>`;
                            break;
                        case 1:
                            btn_activate =
                                `<button onclick='changeFlag(` + city_id + `, 0, "` + encodeURI(city_name) + `")' class="bd_city dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">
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
                            <button class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" data-toggle='modal' data-target='#modal-city' onclick="editCity('` + city_id + `', '` + city_name + `', '` + province_id + `')">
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
                targets: [0,1],
                defaultContent: "-",
                orderable: false,
                searchable: false,
                className: "align-middle text-color-main-text font-size-content-label-medium",
            },
            {
                targets: [2,3],
                defaultContent: "-",
                orderable: false,
                searchable: false,
                className: "align-middle text-color-main-text font-size-content-label-medium text-center",
            },
        ];
        let initComplete = null;

        getDataTable(
            "#table-city",
            ajax,
            callback,
            columns,
            columnDefs,
            initComplete
        );
    };

    return {
        init: function () {
            citylist();
        },
    };
})();

// Tab City
function funcCity() {
    $("#form-city").attr(
        "action",
        url_media_lokal + "/master/add-city"
    );

    //act add/edit comment
    $("#form-city").validate({
        ignore: [],
        rules: {
            city_name: {
                required: true
            },
        },
        messages: {
            city_name: {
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
                    $("#btn-submit-city")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function () {
                    var type = $("#btn-submit-city").html();
                    var city = $(form).find('[name=city_name]').val();

                    closeModal();
                    $("#table-city").DataTable().ajax.reload();
                    if (type == "Add City")
                        getToast(
                            "city-green",
                            "City has been Added!",
                            city + " has been successfully added",
                            "success"
                        );
                    else
                        getToast(
                            "city-blue",
                            "City has been Updated!",
                            city + " has been successfully Updated!",
                            "success"
                        );
                    $("#btn-submit-city")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                },
                error: function (xhr) {
                    $("#btn-submit-city")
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

    $("#modal-city").on("hidden.bs.modal", function () {
        $("#form-city").find("input").val("").trigger("change");
        $("#form-city").attr(
            "action",
            url_media_lokal + "/master/add-city"
        );
        $("#modal-city .modal-title").html("Add City");
        $("#btn-submit-city").html("Add City");
        $("#icon_preview").attr("icon", "bi:palette");
        hideLoadingCity();
    });
}

function hideLoadingCity() {
    $("#loading-city").hide();
    $("#form-city").show("slow");
}

function showLoadingCity() {
    $("#form-city").hide();
    $("#loading-city").show("slow");
}

function editCity(city_id,city_name,province_id) {
    showLoadingCity();
    $("#form-city").attr(
        "action",
        url_media_lokal + "/master/update-city"
    );
    $("#modal-city .modal-title").html("Edit City");
    $("#btn-submit-city").html("Submit");

    $("#form-city [name=city_id]").val(city_id);
    $("#form-city [name=city_name]").val(city_name);
    $("#form-city [name=province_id]").val(province_id).trigger("change");

    hideLoadingCity();
}

function changeFlag(id, flag, city) {
    let title = '';
    let text = '';
    city = decodeURI(city);

    if (flag === 1) {
        title = "Are you sure?";
        text = "You want to activate this city";
    } else {
        title = "Are you sure?";
        text = "You want to deactivate this city";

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
                url: url_media_lokal + "/master/change-city",
                data: {
                    city_id: id,
                    flag: flag
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                },
                success: function () {
                    swal.close();

                    if (flag === 1) {
                        getToast(
                            "city-actived",
                            "City has been Activated!",
                            city + " has been successfully activated",
                            "success"
                        );
                    } else {
                        getToast(
                            "city-deactived",
                            "City has been Deactivated!",
                            city + " has been successfully deactivated",
                            "success"
                        );
                    }
                    $("#table-city").DataTable().ajax.reload();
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
