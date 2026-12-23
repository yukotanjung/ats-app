"use strict";

$(document).ready(function () {
    // funcDepartment();
});

// Tab Department
function funcDepartment() {
    $("#form-department").attr(
        "action",
        url_media_lokal + "/about/add-department"
    );

    //act add/edit comment
    $("#form-department").validate({
        ignore: [],
        rules: {
            icon: { required: true },
            department_desc: { required: true },
            head_name: { required: true },
            head_email: {
                required: true,
                email: true,
            },
        },
        messages: {
            icon: { required: "Choose at least one icon" },
            department_desc: { required: "Name must be filled" },
            head_name: { required: "Head of Department must be filled" },
            head_email: {
                required: "Head of Department Email must be filled",
                email: "Please enter a valid email",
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
                type: "post",
                data: serializedData,
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                    $("#btn-submit-department")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function () {
                    var type = $("#btn-submit-department").html();
                    let department = $(form).find('[name=department_desc]');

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
            url_media_lokal + "/about/add-department"
        );
        $("#modal-department .modal-title").html("Add Department");
        $("#btn-submit-department").html("Add Department");
        $("#icon_preview").attr("icon", "bi:palette");
        hideLoadingDepartment();
    });

    $(".d-icon-list").on("click", function () {
        var icon = $(this).find("iconify-icon").data("ikon");
        $("#form-department [name=icon]").val(icon);
        $("#icon_preview").attr("icon", icon);
        $("#collapseIcon").collapse("toggle");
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
        url_media_lokal + "/about/update-department"
    );
    $("#modal-department .modal-title").html("Edit Department");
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
        text = "You want to activate this department";
    } else {
        title = "Are you sure?";
        text = "You want to deactivate this department";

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
                url: url_media_lokal + "/about/change-department",
                data: { department_id: id, flag: flag },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                },
                success: function () {
                    swal.close();

                    if (flag === 1) {
                        getToast(
                            "department-actived",
                            "Department has been Activated!",
                            department + " has been successfully activated",
                            "success"
                        );
                    } else {
                        getToast(
                            "department-deactived",
                            "Department has been Deactivated!",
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
// end Tab Department