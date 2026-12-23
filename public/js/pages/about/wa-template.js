"use strict";

$(document).ready(function () {
    // funcWhatsappTemplate();
});

// Tab Whatsapp Template
function funcWhatsappTemplate() {

    //act add/edit whatsapp template
    $("#form-whatsapp-template").validate({
        ignore: [],
        rules: {
            title: { required: true },
            message: { required: true }
        },
        messages: {
            title: { required: "Title is required" },
            message: { required: "Message is required" }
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
                url: url_media_lokal + url_whatsapp_template,
                type: "POST",
                data: serializedData,
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                    $("#btn-submit-whatsapp-template")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function () {
                    var type = $("#btn-submit-whatsapp-template").html();

                    closeModal();
                    $("#table-whatsapp").DataTable().ajax.reload();
                    if (type == "Create")
                        getToast(
                            "company",
                            "WhatsApp Template has been Added!",
                            "WhatsApp Template has been successfullt added",
                            "success"
                        );
                    else
                        getToast(
                            "company",
                            "WhatsApp Template has been Updated!",
                            "WhatsApp Template has been successfullt updated",
                            "success"
                        );
                    $("#btn-submit-whatsapp-template")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                },
                error: function (xhr) {
                    $("#btn-submit-whatsapp-template")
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

    $("#modal-whatsapp").on("hidden.bs.modal", function () {
        url_whatsapp_template = "/about/add-whatsapp-template"
        $("#form-whatsapp-template").find("input").val("").trigger("change");
        $("#form-whatsapp-template").find("textarea").val("").trigger("change");
        $("#modal-whatsapp .modal-title").html("Add Whatsapp Template");
        $("#btn-submit-whatsapp-template").html("Create");
        hideLoadingTemplatewhatsapp();
    });

    $("#table-whatsapp").on("click", ".bd_whatsapp", function (e) {
        var whatsapp_id = $(this).data("id");

        Swal.fire({
            heightAuto: false,
            title: "Are you sure want to delete this whatsapp template?",
            text: "You cannot undo when you deleted the whatsapp template",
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
                    url: url_media_lokal + "/about/delete-whatsapp-template",
                    data: { whatsapp_id: whatsapp_id },
                    beforeSend: function (xhr) {
                        xhr.setRequestHeader(
                            "Authorization",
                            "Bearer " + token
                        );
                    },
                    success: function (data) {
                        swal.close();
                        getToast(
                            "company",
                            "WhatsApp Template has been Deleted!",
                            "WhatsApp Template has been successfullt deleted",
                            "success"
                        );
                        $("#table-whatsapp").DataTable().ajax.reload();
                    },
                    error: function (xhr) {
                        errorSwal();
                    },
                });
            }
        });
    });

    $("#button-add-candidate").click(function (){
        const sampleDearCandidate = '[candidate]'
        let prevMessage = $("#form-whatsapp-template [name=message]").val()
        $("#form-whatsapp-template [name=message]").val(prevMessage + sampleDearCandidate)
    })
}

function showLoadingTemplateWhatsapp() {
    $("#form-whatsapp-template").hide();
    $("#loading-whatsapp").show("slow");
}

function hideLoadingTemplatewhatsapp() {
    $("#loading-whatsapp").hide();
    $("#form-whatsapp-template").show("slow");
}

function editTemplateWhatsapp(
    whatsapp_id,
    title,
    message
) {
    showLoadingTemplateWhatsapp();
    url_whatsapp_template = "/about/update-whatsapp-template"
    $("#modal-whatsapp .modal-title").html("Edit Whatsapp Template");
    $("#btn-submit-whatsapp-template").html("Update");

    $("#form-whatsapp-template [name=whatsapp_id]").val(whatsapp_id);
    $("#form-whatsapp-template [name=title]").val(title);
    $("#form-whatsapp-template [name=message]").val(decodeURI(message));

    hideLoadingTemplatewhatsapp();
}
// end Tab Whatsapp Template