"use strict";

$(document).ready(function () {
    // funCandidateScoring();
});

// Tab Candidate Scoring
function funCandidateScoring() {
    $("#form-candidate-scoring").validate({
        ignore: [],
        rules: {
            item_name: { required: true },
        },
        messages: {
            item_name: { required: "Item is required" },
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
                url: url_media_lokal + url_candidate_scoring,
                type: "POST",
                data: serializedData,
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                    $("#btn-submit-candidate-scoring")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function () {
                    var type = $("#btn-submit-candidate-scoring").html();

                    closeModal();
                    $("#table-candidate-scoring").DataTable().ajax.reload();
                    if (type == "Create")
                        getToast(
                            "scoring-file-blue",
                            "Candidate Scoring Item has been Added!",
                            "Success add data",
                            "success"
                        );
                    else
                        getToast(
                            "scoring-file-yellow",
                            "Candidate Scoring Item has been Updated!",
                            "Success edit data",
                            "success"
                        );
                    $("#btn-submit-candidate-scoring")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                },
                error: function (xhr) {
                    $("#btn-submit-candidate-scoring")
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

    $("#modal-candidate-scoring").on("hidden.bs.modal", function () {
        url_whatsapp_template = "/about/add-candidate-scoring"
        $("#form-candidate-scoring").find("input").val("").trigger("change");
        $("#modal-candidate-scoring .modal-title").html("Add Candidate Scoring");
        $("#btn-submit-candidate-scoring").html("Create");
        hideLoadingCandidateScoring();
    });
}

function editCandidateScoring (
    item_id,
    item_name,
) {
    url_candidate_scoring = "/about/update-candidate-scoring"
    $("#modal-canidate-scoring .modal-title").html("Edit Whatsapp Template");
    $("#btn-submit-candidate-scoring").html("Update");

    $("#form-candidate-scoring [name='item_id']").val(item_id)
    $("#form-candidate-scoring [name='item_name']").val(item_name)
    hideLoadingCandidateScoring()
}

function hideLoadingCandidateScoring() {
    $("#loading-candidate-scoring").hide();
    $("#form-candidate-scoring").show("slow");
}

function showLoadingCandidateScoring() {
    $("#loading-candidate-scoring").show("slow");
    $("#form-candidate-scoring").hide();
}
// End Candidate Scoring