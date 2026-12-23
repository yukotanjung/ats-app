"use strict";

$(document).ready(function () {
    // funcTestimony();
});

// Tab Testimony
function funcTestimony() {
    $("#form-comment").attr("action", url_media_lokal + "/about/add-comment");

    //act add/edit comment
    $("#form-comment").validate({
        ignore: [],
        rules: {
            name: { required: true },
            position: { required: true },
            comment: { required: true },
        },
        messages: {
            name: { required: "Name must be filled" },
            position: { required: "Position must be filled" },
            comment: { required: "Comment must be filled" },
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
                    $("#btn-submit-comment")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function () {
                    var type = $("#btn-submit-comment").html();

                    closeModal();
                    if (type == "Add Testimony")
                        getToast(
                            "testimoni-green",
                            "Testimony has been Added!",
                            "Testimony has been successfully added",
                            "success"
                        );
                    else
                        getToast(
                            "testimoni-blue",
                            "Testimony has been Updated!",
                            "Testimony information has been successfully updated",
                            "success"
                        );
                    $("#banner-bod").empty();
                    $("#bod-comment").empty();
                    getDataCompany();
                    $("#btn-submit-comment")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                },
                error: function (xhr) {
                    $("#btn-submit-comment")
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

    $("#comment_image").on("change", function () {
        var data = new FormData();
        var files = $("#comment_photo").get(0).files;
        if (files.length > 0) {
            $("#img-placeholder-comment").hide();
            data.append("file", files[0]);

            $.ajax({
                ignore: [],
                url: url_media_lokal + "/upload-file/comment", // Set the url for your upload script loc
                type: "POST",
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                success: function (response) {
                    $("#comment_photo_name").val(response);
                },
            });
        } else {
            $("#img-placeholder-comment").show();
        }
    });

    $("#modal-comment").on("hidden.bs.modal", function () {
        $("#comment_image_remove").trigger("click");
        $("#form-comment").find("input,textarea").val("").trigger("change");
        $("#form-comment").attr(
            "action",
            url_media_lokal + "/about/add-comment"
        );
        $("#modal-comment .modal-title").html("Add Comment");
        $("#btn-submit-comment").html("Add Testimony");
        hideLoadingTestimony();
    });

    $("#comment_image_remove").on("click", function () {
        var img = $("#comment_photo_name").val();
        $("#img-placeholder-comment").show();

        if (img != "") {
            $.ajax({
                url: url_media_lokal + "/upload-file/comment/remove", // Set the url for your upload script loc
                type: "POST",
                data: { filename: img },
                success: function (response) {
                    $("#comment_photo_name").val("");
                },
            });
        }
    });
}

function hideLoadingTestimony() {
    $("#loading-comment").hide();
    $("#form-comment").show("slow");
}

function showLoadingTestimony() {
    $("#form-comment").hide();
    $("#loading-comment").show("slow");
}

function editTestimony(banner_id, photo, name, email, position, comment) {
    showLoadingTestimony();
    $("#form-comment").attr(
        "action",
        url_media_lokal + "/about/update-comment"
    );
    $("#modal-comment .modal-title").html("Edit Testimony");
    $("#btn-submit-comment").html("Submit");

    $("#form-comment [name=banner_id]").val(banner_id);
    $("#form-comment [name=name]").val(name);
    $("#form-comment [name=email]").val(email);
    $("#form-comment [name=position]").val(position);
    $("#form-comment [name=comment]").val(decodeURI(comment));

    if (photo != null && photo != "") {
        $("#img-placeholder-comment").hide();
        $("#comment_photo_preview").css(
            "background-image",
            "url('" + url_photo_comment + "/" + photo + "')"
        );
    }
    hideLoadingTestimony();
}

function deleteTestimony(id) {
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
                url: url_media_lokal + "/about/delete-comment",
                data: { banner_id: id },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                },
                success: function (data) {
                    swal.close();
                    getToast(
                        "testimoni-red",
                        "Testimony has been Deleted!",
                        "Testimony has been successfully deleted",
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
// end Tab Testimony