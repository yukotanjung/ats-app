"use strict";

$(document).ready(function () {
    // funcLocation();
});

function funcLocation() {
    $("#form-location").attr("action", url_media_lokal + "/about/add-location");

    $("#table-location").on("click", ".be_address", function (e) {
        showLoadingLocation();

        var address_id = $(this).data("id");
        var address_name = $(this).data("name");
        var address = $(this).data("address");
        var city_id = $(this).data("city-id");

        // tag = $(this).data('tag');
        $("#address_id").val(address_id);
        $("#location_name").val(address_name);
        $("#location_address").val(address);
        $("#city_id").val(city_id).trigger("change");
        $("#form-location").attr(
            "action",
            url_media_lokal + "/about/update-location"
        );
        $("#modal-location .modal-title").html("Edit Location");
        $("#btn-submit-location").html("Submit");

        $.ajax({
            url: url_api + "/master/all-city",
            type: "GET",
            dataType: "json",
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + token);
            },
            success: function (res) {
                $.each(res.data, function (key, value) {
                    $("#edit-city-id").append(
                        "<option value='" +
                            value.city_id +
                            "'" +
                            (value.city_id == city_id ? "selected" : "") +
                            ">" +
                            value.city_name +
                            "</option>"
                    );
                });

                hideLoadingLocation();
            },
        });
    });

    $("#table-location").on("click", ".bd_address", function (e) {
        var address_id = $(this).data("id");
        var address_name = $(this).data("address_name");

        Swal.fire({
            heightAuto: false,
            title: "Are you sure want to delete this location?",
            text: "You cannot undo when you deleted the location",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes",
        }).then(function (result) {
            if (result.isConfirmed) {
                showLoadingSwal();
            }
            if (result.value) {
                $.ajax({
                    type: "POST",
                    url: url_media_lokal + "/about/delete-location",
                    headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr( "content" ) },
                    data: { address_id: address_id },
                    success: function (data) {
                        swal.close();
                        getToast(
                            "location-green",
                            "Location has been Deleted!",
                            address_name + " has been successfully deleted!",
                            "success"
                        );
                        $("#table-location").DataTable().ajax.reload();
                    },
                    error: function (xhr) {
                        errorSwal();
                    },
                });
            }
        });
    });

    //act add/edit location
    $("#form-location").validate({
        ignore: [],
        rules: {
            address_name: { required: true },
            address: { required: true },
            city_id: { required: true },
        },
        messages: {
            address_name: { required: "Location is required" },
            address: { required: "Address is required" },
            city_id: { required: "City is required" },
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
                    $("#btn-submit-location")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function () {
                    var type = $("#btn-submit-location").html();
                    var address_name = $(form).find("[name=address_name]").val();

                    closeModal();
                    $("#table-location").DataTable().ajax.reload();
                    if (type == "Add Location")
                        getToast(
                            "draft",
                            "Location has been Added!",
                            address_name + " has been successfully added!",
                            "success"
                        );
                    else
                        getToast(
                            "draft",
                            "Location has been Updated!",
                            address_name + " has been successfully updated!",
                            "success"
                        );
                    $("#btn-submit-location")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                },
                error: function (xhr) {
                    $("#btn-submit-location")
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

    $("#modal-location").on("hidden.bs.modal", function () {
        $("#form-location").find("input,select").val("").trigger("change");
        $("#form-location").attr(
            "action",
            url_media_lokal + "/about/add-location"
        );
        $("#modal-location .modal-title").html("Add Location");
        $("#btn-submit-location").html("Add Location");
        hideLoadingLocation();
    });

    function hideLoadingLocation() {
        $("#loading-location").hide();
        $("#form-location").show("slow");
    }

    function showLoadingLocation() {
        $("#form-location").hide();
        $("#loading-location").show("slow");
    }
}