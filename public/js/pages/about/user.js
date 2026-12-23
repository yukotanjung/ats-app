"use strict";

$(document).ready(function () {
    funcUser();
});

// Tab User
function funcUser() {
    // $("#form-user").attr("action", url_media_lokal + "/about/add-user");

    //act add/edit users
    $("#form-user").validate({
        ignore: [],
        rules: {
            // department_id: { required: true },
            name: { required: true },
            email_user: {
                required: true,
                email: true,
            },
            mobile_phone: {
                // required: true,
                number: true,
            },
            // user_position: { required: true },
            // password: {
            //     required: true,
            //     minlength: 8,
            // },
            // password_confirmation: {
            //     required: true,
            //     minlength: 8,
            //     equalTo: '[name="password"]',
            // },
        },
        messages: {
            // department_id: { required: "Department must be filled" },
            name: { required: "Name must be filled" },
            email_user: {
                required: "Email must be filled",
                email: "Please enter a valid email",
            },
            mobile_phone: {
                // required: "Mobile Phone must be filled",
                number: "Please enter a valid number",
            },
            // user_position: { required: "Position must be filled" },
            // password: {
            //     required: "Password must be filled",
            //     minlength: "Minimal 8 characters",
            // },
            // password_confirmation: {
            //     required: "Location must be filled",
            //     minlength: "Minimal 8 characters",
            //     equalTo: "Password confirmation doesn't match",
            // },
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
                // url: $(form).attr("action"),
                url: url_media_lokal + "/about/update-user",
                type: "POST",
                data: serializedData,
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                    $("#btn-submit-user")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function () {
                    var type = $("#btn-submit-user").html();
                    var name = $(form).find('[name=name]').val();

                    closeModal();
                    $("#table-users").DataTable().ajax.reload();
                    if (type == "Add User")
                        getToast(
                            "user-green",
                            "User has been Added!",
                            name + " has been successfully added!",
                            "success"
                        );
                    else
                        getToast(
                            "user-blue",
                            "User has been Updated!",
                            name + " information has been successfully updated!",
                            "success"
                        );
                    $("#btn-submit-user")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                },
                error: function (xhr) {
                    $("#btn-submit-user")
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

    $("#modal-user").on("hidden.bs.modal", function () {
        $("#form-user").find("input,select").val("").trigger("change");
        $("#form-user").attr("action", url_media_lokal + "/about/add-user");
        $("#modal-user .modal-title").html("Add User");
        $("#btn-submit-user").html("Add User");
        // $("#form-user").validate().settings.rules.password = { required: true };
        // $("#form-user").validate().settings.rules.password_confirmation = {
        //     required: true,
        // };
        hideLoadingUser();
    });
}

function hideLoadingUser() {
    $("#loading-location").hide();
    $("#form-location").show("slow");
}

function showLoadingUser() {
    $("#form-location").hide();
    $("#loading-location").show("slow");
}

function editUser(id_user) {
    showLoadingUser();
    $("#form-user").attr("action", url_media_lokal + "/about/update-user");
    // delete $("#form-user").validate().settings.rules.password.required;
    // delete $("#form-user").validate().settings.rules.password_confirmation
    //     .required;
    $("#modal-user .modal-title").html("Edit User");
    $("#btn-submit-user").html("Submit");

    $.ajax({
        url: url_api + "/tools/user-list/detail-user",
        type: "POST",
        dataType: "json",
        data: { id_user: id_user },
        beforeSend: function (xhr) {
            xhr.setRequestHeader("Authorization", "Bearer " + token);
        },
        success: function (response) {
            $("#id_user").val(response.data.id_user);
            // $("#department_id").val(response.data.department_id).trigger('change');
            $("#name").val(response.data.name);
            $("#email_user").val(response.data.email_user);
            $("#mobile_phone").val(response.data.mobile_phone);
            // $("#user_position").val(response.data.user_position);

            // $.ajax({
            //     url: url_api + "/tools/department/list-department",
            //     type: "GET",
            //     dataType: "json",
            //     beforeSend: function (xhr) {
            //         xhr.setRequestHeader("Authorization", "Bearer " + token);
            //     },
            //     success: function (res) {
            //         $.each(res.data, function (key, value) {
            //             $("#department_id").append(
            //                 "<option value='" +
            //                     value.department_id +
            //                     "'" +
            //                     (value.department_id ==
            //                     response.data.department_id
            //                         ? "selected"
            //                         : "") +
            //                     ">" +
            //                     value.department_desc +
            //                     "</option>"
            //             );
            //         });
            //     },
            // });

            hideLoadingUser();
        },
    });
}

function changeStatusUser(id_user, flag, name) {
    Swal.fire({
        heightAuto: false,
        title: "Are you sure want to change this user's status?",
        text: "You can change this later",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes",
    }).then(function (result) {
        if (result.isConfirmed) {
            var showLoadingSwal = function () {
                Swal.fire({
                    heightAuto: false,
                    title: "Please Wait !",
                    html: "<div class='spinner-border my-8' role='status'><span class='sr-only'>Processing Data...</span></div>",
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    onBeforeOpen: () => {
                        Swal.showLoadingSwal();
                    },
                });
            };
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
                url: url_media_lokal + "/about/change-user",
                data: { id_user: id_user, flag: flag },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                },
                success: function (data) {
                    swal.close();

                    if (flag === 1) {
                        getToast(
                            "user-actived",
                            "User has been Activated!",
                            name + " has been successfully activated",
                            "success"
                        );
                    } else {
                        getToast(
                            "user-actived",
                            "User has been Deactivated!",
                            name + " has been successfully deactivated",
                            "success"
                        );
                    }

                    $("#table-users").DataTable().ajax.reload();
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
        } else {
            swal.close();
        }
    });
}

function deleteUser(id_user, flag = 0) {
    changeStatusUser(id_user, flag); // ???
}

function approveUser(id_user, approval_user, name) {
    let title = '';
    let text = '';

    if (approval_user == '1') {
        title = "Are you sure want to set this user as approval?";
        text = "You can change this later";
    } else {
        title = "Are you sure want to unset this user as approval?";
        text = "You can change this later";
    }

    Swal.fire({
        heightAuto: false,
        title: "Are you sure want to set this user as approval?",
        text: "You can change this later",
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
                url: url_media_lokal + "/about/approve-user",
                data: { id_user: id_user, approval_user: approval_user },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                },
                success: function (data) {
                    swal.close();

                    if (approval_user == '1') {
                        getToast(
                            "draft",
                            "User Approval Status has been Updated!",
                            name + " has been set as User Approval!",
                            "success"
                        );
                    } else {
                        getToast(
                            "draft",
                            "User Approval Status has been Updated!",
                            name + " has been unset as User Approval!",
                            "success"
                        );
                    }

                    $("#table-users").DataTable().ajax.reload();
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
// end Tab User
