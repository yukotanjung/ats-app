"use strict";

$(document).ready(function () {
    // funcMasterRemunerations();
});

// Master Remunerations
function funcMasterRemunerations() {

    $("#form-master-remunerations-main").validate({
        ignore: [],
        rules: {
            id_parent_remuneration: { required: true },
            value: { required: true },
            job_level_id: { required: true }
        },
        messages: {
            id_parent_remuneration: { required: "Item name is required" },
            value: { required: "Value is required" },
            job_level_id: { required: "Level is required" },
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
                url: url_media_lokal + url_master_remunerations_main,
                type: "POST",
                data: serializedData,
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                    $("#btn-submit-master-remunerations-main")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function (response) {
                    var type = $("#btn-submit-master-remunerations-main").html();
                    let value = $(form).find('[name=value]').val();

                    closeModal();
                    $("#table-remunerations").DataTable().ajax.reload();
                    if(response.code == 405) {
                        Swal.fire({
                            heightAuto: false,
                            title: "Oops! Something wrong just happened!",
                            text: response.message,
                            icon: "error",
                            confirmButtonText: "Dismiss",
                        });
                    } else {
                        if (type == "Create")
                            getToast(
                                "draft",
                                "Remuneration has been Added!",
                                value + " has been successfully added",
                                "success"
                            );
                        else
                            getToast(
                                "draft",
                                "Remuneration has been Updated!",
                                value + " has been successfully updated",
                                "success"
                            );
                    }
                    $("#btn-submit-master-remunerations-main")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                },
                error: function (xhr) {
                    $("#btn-submit-master-remunerations-main")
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

    $("#form-master-remunerations-additional").validate({
        ignore: [],
        rules: {
            other_name: { required: true },
            value: { required: true },
            job_level_id: { required: true },
        },
        messages: {
            other_name: { required: "Item is required" },
            value: { required: "Value is required" },
            job_level_id: { required: "Level is required" },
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
                url: url_media_lokal + url_master_remunerations_additional,
                type: "POST",
                data: serializedData,
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                    $("#btn-submit-master-remunerations-additional")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function () {
                    var type = $("#btn-submit-master-remunerations-additional").html();
                    let value = $(form).find('[name=value]').val();

                    closeModal();
                    $("#table-remunerations").DataTable().ajax.reload();
                    if (type == "Create")
                        getToast(
                            "draft",
                            "Additional Remuneration has been Added!",
                            value + " has been successfully added",
                            "success"
                        );
                    else
                        getToast(
                            "draft",
                            "Additional Remuneration has been Updated!",
                            value + " has been successfully updated",
                            "success"
                        );
                    $("#btn-submit-master-remunerations-additional")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                },
                error: function (xhr) {
                    $("#btn-submit-master-remunerations-additional")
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

    $("#modal-master-remunerations").on("hidden.bs.modal", function () {
        url_master_remunerations_main = "/about/add-master-remunerations-main";
        url_master_remunerations_additional = "/about/add-master-remunerations-additional";
        $("#select_tag_form").val("m").change().attr("disabled", false)
        $("#form-master-remunerations-main").find("input").val("").trigger("change");
        $("#form-master-remunerations-additional").find("input").val("").trigger("change");
        $("#form-master-remunerations-main").find("select").val("").trigger("change");
        $("#form-master-remunerations-additional").find("select").val("").trigger("change");
        $("#modal-master-remunerations .modal-title").html("Add Master Remunerations");
        $("#btn-submit-master-remunerations-main").html("Create");
        $("#btn-submit-master-remunerations-additional").html("Create");
        hideLoadingMasterremuneration();
    });

    $("#select_tag_form").change(function() {
        let value = $(this).val()
        if(value == "m") {
            $("#form-master-remunerations-main").show();
            $("#form-master-remunerations-additional").hide();
        } else {
            $("#form-master-remunerations-main").hide();
            $("#form-master-remunerations-additional").show();
        }
    })

    $("#table-remunerations").on("click", ".bd_master_remuneration", function (e) {
        var id_child_remuneration = $(this).data("id");
        var value = $(this).data("value");

        Swal.fire({
            heightAuto: false,
            title: "Are you sure want to delete this master remuneration?",
            text: "You cannot undo when you deleted the master remuneration",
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
                    url: url_media_lokal + "/about/delete-master-remuneration",
                    data: { id_child_remuneration: id_child_remuneration },
                    beforeSend: function (xhr) {
                        xhr.setRequestHeader(
                            "Authorization",
                            "Bearer " + token
                        );
                    },
                    success: function (data) {
                        swal.close();
                        getToast(
                            "draft",
                            "Remuneration has been Deleted!",
                            value + " has been successfully deleted",
                            "success"
                        );
                        $("#table-remunerations").DataTable().ajax.reload();
                    },
                    error: function (xhr) {
                        errorSwal();
                    },
                });
            }
        });
    });
}

function editMasterRemuneration(
    id_child_remuneration,
    id_parent_remuneration,
    value,
    department_id,
    job_level_id,
    other_name,
    tag 
) {

    showLoadingMasterRemuneration();
    url_master_remunerations_main = "/about/update-master-remuneration"
    url_master_remunerations_additional = "/about/update-master-remuneration"
    $("#modal-master-remunerations .modal-title").html("Edit Master Remuneration");
    $("#btn-submit-master-remunerations-main").html("Update");
    $("#btn-submit-master-remunerations-additional").html("Update");
    $("#select_tag_form").val(tag).change().attr("disabled", true)

    if(tag == "m") {
        $("#form-master-remunerations-main [name=id_child_remuneration]").val(id_child_remuneration);
        $("#form-master-remunerations-main [name=id_parent_remuneration]").val(id_parent_remuneration).change();
        $("#form-master-remunerations-main [name=value]").val(value);
        $("#form-master-remunerations-main [name=department_id]").val(department_id).change();
        $("#form-master-remunerations-main [name=job_level_id]").val(job_level_id).change();
    } else {
        $("#form-master-remunerations-additional [name=id_child_remuneration]").val(id_child_remuneration);
        $("#form-master-remunerations-additional [name=other_name]").val(other_name);
        $("#form-master-remunerations-additional [name=value]").val(value);
        $("#form-master-remunerations-additional [name=department_id]").val(department_id).change();
        $("#form-master-remunerations-additional [name=job_level_id]").val(job_level_id).change();
    }

    hideLoadingMasterremuneration();
}

function showLoadingMasterRemuneration() {
    $("#loading-master-remunerations").show("slow");
    $("#form-master-remunerations").hide();
}

function hideLoadingMasterremuneration() {
    $("#loading-master-remunerations").hide();
    $("#form-master-remunerations").show("slow");
}

function refreshDataRemuneration() {
    $("#table-remunerations").DataTable().ajax.reload();
}
// end Master Remunerations