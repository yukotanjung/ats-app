"use strict";

$(document).ready(function () {
    // funcAbout();
});

function funcAbout() {
    new KTImageInput('logo_image');

    $('#logo_image').on('change', function () {
        var data = new FormData();
        var files = $('#employer_logo').get(0).files;
        if (files.length > 0) {
            $('#img-placeholder-logo').hide();
            data.append("file[]", files[0]);
            data.append("path", "company");

            $.ajax({
                ignore: [],
                url: url_media_lokal + "/upload-file/global",
                type: 'POST',
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                success: function (response) {
                    $('#employer_logo_name').val(response);
                }
            });
        } else {
            $('#img-placeholder-logo').show();
        }
    })

    $('#logo_image_remove').on('click', function () {
        var img = $('#employer_logo_name').val();
        $('#img-placeholder-logo').show();

        if (img != '') {
            $.ajax({
                url: url_media_lokal + "/upload-file/global/remove",
                type: 'POST',
                data: {
                    'filename': img,
                    'path': 'company',
                },
                success: function (response) {
                    $('#employer_logo_name').val('');
                }
            });
        }
    })

    $("#btn-com-profile").click(function () {
        $("#com-profile-p").hide();
        $("#btn-com-profile").hide();
        $("#company-profile").show();
        $("#employer_profile").focus();
    });

    $("#cancel-com-profile").click(function () {
        hideAboutEditor();
    });

    //act edit profile
    $("#form-edit-profile").validate({
        ignore: [],
        rules: {
            employer_profile: {
                required: true,
            },
        },
        messages: {
            employer_profile: {
                required: "Company profile is required",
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
                url: url_media_lokal + "/about/update-profile",
                type: "post",
                data: serializedData,
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                    $("#btn-save-profile")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function () {
                    $("#btn-save-profile")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                    hideAboutEditor();
                    getToast(
                        "company",
                        "About Company has been Edited!",
                        "Your edits has been saved",
                        "success"
                    );

                    $("#banner-bod").empty();
                    $("#bod-comment").empty();
                    getDataCompany();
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
        },
    });

    //act edit company
    $("#form-edit-company").validate({
        ignore: [],
        rules: {
            employer_name: {
                required: true
            },
            city_id: {
                required: true
            },
            employee_email: {
                required: true,
                email: true,
            },
            website: {
                required: true,
                url: true,
            },
            phone: {
                required: true,
                number: true,
            },
        },
        messages: {
            employer_name: {
                required: "Company profile is required"
            },
            city_id: {
                required: "Company profile is required"
            },
            employee_email: {
                required: "Company profile is required",
                email: "Please enter a valid email",
            },
            website: {
                required: "Company profile is required",
                url: "Please enter a valid URL",
            },
            phone: {
                required: "Company profile is required",
                number: "Please enter a valid number",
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
                url: url_media_lokal + "/about/update-company",
                type: "post",
                data: serializedData,
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                    $("#btn-edit-company")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function () {
                    $("#btn-edit-company")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                    getToast(
                        "company",
                        "Company Data has been Edited!",
                        "Your edits has been saved",
                        "success"
                    );
                    $("#banner-bod").empty();
                    $("#bod-comment").empty();
                    getDataCompany();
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
            }).always(function () {
                $("#modal-about").modal("toggle");
            });
        },
    });

    function hideAboutEditor() {
        $("#com-profile-p").show();
        $("#btn-com-profile").show();
        $("#company-profile").hide();
    }
}
