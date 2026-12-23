"use strict";

var department_user_list = [];
var getDepartment = function () {
    spinnerSelect2("add", "department_id");

    $.ajax({
        type: "POST",
        url: url_api + "/job/data-add-req",
        beforeSend: function (xhr) {
            xhr.setRequestHeader("Authorization", "Bearer " + token);
        },
        success: function (data) {
            $("#total_req").html(data.data.total_onprogress);
            $.each(data.data.department_user, function (key, value) {
                department_user_list.push(value.user);
                $("#department_id").append('<option value="' + value.department_id + '">' + value.department_desc + "</option>");
            });

            spinnerSelect2("remove", "department_id");
        },
    });
};

$(document).ready(function () {
    pageTools(url_media_lokal + "/job/management", [
        [url_media_lokal, "Dashboard"],
        [url_media_lokal + "/job/management", "Job Management"],
        ["#", "Job Requisition"],
    ]);

    getDepartment();
    validateJobRequisition();

    $(".select2").select2({ width: "100%" });
});

function validateJobRequisition() {
    $("#form_requisition").validate({
        rules: {
            department_id: { required: true },
            email_user: { required: true },
        },
        messages: {
            department_id: { required: "Department must be filled" },
            email_user: { required: "User must be filled" },
        },
        errorPlacement: function (error, element) {
            $(element).closest(".form-group").find(".form-text").html(error.html());
        },
        success: function (element) {
            $(element).closest(".form-group").find(".form-text").html("");
        },
        submitHandler: function (form, event) {
            event.preventDefault();
            var formData = $(form).serialize();

            $("#btn-submit")
                .addClass("spinner spinner-white spinner-right")
                .attr("disabled", true);
            $.ajax({
                type: "POST",
                url: url_media_lokal + "/job/requisition/send-requisition",
                data: formData,
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                },
                success: function (response) {
                    if (response.code == 200) {
                        getToast("send-blue", "Job Requisition Invite has been Sent!", "Your User Can Find This Invite in Their Email", "info");
                        $("#form_requisition .select2").val("").trigger("change");
                    } else {
                        errorSwal(response);
                    }
                },
            }).always(function () {
                $("#btn-submit").removeClass("spinner spinner-white spinner-right").attr("disabled", false);
            });
        },
    });
}

function get_user() {
    var department_id = $("#department_id").val();
    spinnerSelect2("add", "email_user");

    $.ajax({
        type: "POST",
        url: url_api + "/tools/department/list-user",
        data: { department_id: department_id },
        beforeSend: function (xhr) {
            xhr.setRequestHeader("Authorization", "Bearer " + token);
        },
        success: function (data) {
            let users = "<option></option>";

            $.each(data.data.user, function (key, value) {
                users += '<option value="' + value.id_user + "," + value.email_user + "," + value.name + "," + value.user_position + '">' + value.name + "</option>";
            });

            $("#email_user").html(users);
            spinnerSelect2("remove", "email_user");
        },
    });
}
