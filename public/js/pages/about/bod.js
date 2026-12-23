"use strict";

$(document).ready(function () {
    // funcBod();
});

// Tab BOD
function funcBod() {
    $("#form-bod").attr("action", url_media_lokal + "/about/add-bod");

    //act add/edit bod
    $("#form-bod").validate({
        ignore: [],
        rules: {
            name: { required: true },
            email: {
                required: true,
                email: true,
            },
            position: { required: true },
        },
        messages: {
            name: { required: "Name must be filled" },
            email: {
                required: "Email must be filled",
                email: "Please enter a valid email",
            },
            position: { required: "Position must be filled" },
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
                    $("#btn-submit-bod")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function () {
                    var type = $("#btn-submit-bod").html();
                    let name = $(form).find('[name=name]');
                    let position = $(form).find('[name=position]');

                    closeModal();
                    if (type == "Add Director")
                        getToast(
                            "director-green",
                            "Director has been Added!",
                            name + " has been successfully added as " + position,
                            "success"
                        );
                    else
                        getToast(
                            "director-blue",
                            "Director has been Updated!",
                            name + " information has been successfully Updated!",
                            "success"
                        );
                    $("#banner-bod").empty();
                    $("#bod-comment").empty();
                    getDataCompany();
                    $("#btn-submit-bod")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                },
                error: function (xhr) {
                    $("#btn-submit-bod")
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

    $("#bod_image").on("change", function () {
        var data = new FormData();
        var files = $("#bod_photo").get(0).files;
        if (files.length > 0) {
            $("#img-placeholder-bod").hide();
            data.append("file", files[0]);

            $.ajax({
                ignore: [],
                url: url_media_lokal + "/upload-file/bod",
                type: "POST",
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                success: function (response) {
                    $("#bod_photo_name").val(response);
                },
            });
        } else {
            $("#img-placeholder-bod").show();
        }
    });

    $("#modal-bod").on("hidden.bs.modal", function () {
        $("#bod_image_remove").trigger("click");
        $("#form-bod").find("input").val("").trigger("change");
        $("#form-bod").attr("action", url_media_lokal + "/about/add-bod");
        $("#modal-bod .modal-title").html("Add BOD");
        $("#btn-submit-bod").html("Add Director");
        hideLoadingBod();
    });

    $("#bod_image_remove").on("click", function () {
        var img = $("#bod_photo_name").val();
        $("#img-placeholder-bod").show();

        if (img != "") {
            $.ajax({
                url: url_media_lokal + "/upload-file/bod/remove", // Set the url for your upload script loc
                type: "POST",
                data: { filename: img },
                success: function (response) {
                    $("#bod_photo_name").val("");
                },
            });
        }
    });
}

function hideLoadingBod() {
    $("#loading-bod").hide();
    $("#form-bod").show("slow");
}

function showLoadingBod() {
    $("#form-bod").hide();
    $("#loading-bod").show("slow");
}

function editBod(banner_id, photo, name, email, position) {
    showLoadingBod();
    $("#form-bod").attr("action", url_media_lokal + "/about/update-bod");
    $("#modal-bod .modal-title").html("Edit BOD");
    $("#btn-submit-bod").html("Submit");

    $("#form-bod [name=banner_id]").val(banner_id);
    $("#form-bod [name=name]").val(name);
    $("#form-bod [name=email]").val(email);
    $("#form-bod [name=position]").val(position);

    if (photo != null && photo != "") {
        $("#img-placeholder-bod").hide();
        $("#bod_photo_preview").css(
            "background-image",
            "url('" + url_photo_director + "/" + photo + "')"
        );
    }
    hideLoadingBod();
}

function deleteBod(id, name) {
    Swal.fire({
        heightAuto: false,
        title: "Are you sure want to delete this data?",
        text: "You cannot undo when you deleted this data",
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
                url: url_media_lokal + "/about/delete-bod",
                data: { banner_id: id },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                },
                success: function (data) {
                    swal.close();

                    getToast(
                        "director-red",
                        "Director has been Deleted!",
                        name + " has been successfully deleted!",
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
        }
    });
}
// end Tab BOD