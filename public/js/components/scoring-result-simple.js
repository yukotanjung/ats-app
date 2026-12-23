"use strict";

$(document).ready(function () {
    modalScoringResult();
});

// modal stage history preparation
function modalScoringResult() {
    $("#modalScoringResult").on("hidden.bs.modal", function () {
        $("#scoring-results").empty();
        $("#scoringResultTitle").text("Scoring");
        showLoadingScoringResult();
    });
}

function viewScoringResult(flow_desc, interview_id, flow_id = null) {
    $("#scoringResultTitle").text(flow_desc);
    $("#modalScoringResult").modal("toggle");
    $.ajax({
        method: "post",
        url: url_api + "/score/detail-scoring",
        data: { interview_id: interview_id },
        beforeSend: function (xhr) {
            xhr.setRequestHeader("Authorization", "Bearer " + token);
        },
        success: function (response) {
            $("#scoring-results-accordion").empty();

            if (response.data) {
                $("#scoring-results-accordion").append(
                    `<div class="timeline-bar mt-5">`
                );

                if (response.data.flow_id == 6) {
                    var scoring_item = "";
                    var group = 1;
                    var item = "";
                    var length = response.data.answer.length;
                    var sisa = length % 12;

                    $.each(response.data.answer, function (i, e) {
                        item += e.answer_number + "<br>";
                        if (
                            group == 12 ||
                            (i > length - sisa && group == sisa)
                        ) {
                            scoring_item += `<td>` + item + `</td>`;
                            item = "";
                            group = 0;
                        }
                        group++;
                    });

                    $("#scoring-results-accordion").append(
                        `
                        <div class="timeline-item align-items-start">
                            <div class="timeline-badge mt-3"></div>
                            <div class="timeline-content pl-3">
                                <div class="d-flex flex-column w-100">
                                    <div class="collapse border border-3 border-radius-8 p-4 show" id="approvalDetails-1">
                                        <table class="table table-borderless w-100 mb-0">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                            ` +
                            scoring_item +
                            `
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `
                    );
                } else if (response.data.flow_id == 7) {
                    $("#scoring-results-accordion").append(
                        `
                        <div class="timeline-item align-items-start">
                            <div class="timeline-badge mt-3"></div>
                            <div class="timeline-content pl-3">
                                <div class="d-flex flex-column w-100">
                                    <div class="collapse border border-3 border-radius-8 p-4 show" id="approvalDetails-1">
                                        <iframe src="https://api-careersite.wachid.dev/storage/` +
                            response.data.health_certificate +
                            `" width="100%" height="500px">
                                        </iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `
                    );
                } else {
                    $.each(response.data, function (index, element) {
                        var scoring_item = "";
                        $.each(
                            response.data[index].scoring_item,
                            function (i, e) {
                                if (e.item_id != 28 && e.item_id != 29) {
                                    scoring_item +=
                                        `
                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-60">` +
                                        e.item_name +
                                        `</td>
                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                    <td class="text-color-main-text font-size-heading-5 w-35">` +
                                        e.remarks +
                                        `</td>
                                </tr>
                            `;
                                }
                            }
                        );

                        $("#scoring-results-accordion").append(
                            `
                            <div class="timeline-item align-items-start">
                                <div class="timeline-badge mt-3"></div>
                                <div class="timeline-content pl-3">
                                    <div class="d-flex flex-column w-100">
                                        <div class="d-flex justify-content-between w-100">
                                            <span class="font-size-heading-1 font-weight-bold pb-2">` +
                                element.name +
                                ` (` +
                                element.email_user +
                                `)</span>
                                        </div>

                                        <div class="d-flex justify-content-start w-100">
                                            <button class="btn btn-sm btn-outline-secondary btn-toggle-approval-details mr-4 mb-4 gap-8 ` +
                                (index == response.data.length - 1
                                    ? "collapsed"
                                    : "") +
                                `" type="button" data-toggle="collapse" data-target="#approvalDetails-` +
                                index +
                                `" aria-expanded="true" aria-controls="approvalDetails-` +
                                index +
                                `">
                                                <i class="far ` +
                                (index == response.data.length - 1
                                    ? "fa-eye-slash"
                                    : "fa-eye") +
                                ` icon-nm"></i>
                                                <span>` +
                                (index == response.data.length - 1
                                    ? "Hide"
                                    : "Show") +
                                ` Details</span>
                                            </button>
                                        </div>

                                        <div class="collapse border border-3 border-radius-8 p-4 ` +
                                (index == response.data.length - 1
                                    ? "show"
                                    : "") +
                                `" id="approvalDetails-` +
                                index +
                                `">
                                            <table class="table table-borderless w-100 mb-0">
                                                ` +
                                scoring_item +
                                `
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `
                        );
                    });
                }

                $("#scoring-results-accordion").append(`</div>`);
            } else {
                $("#scoring-results-accordion").html(
                    `<div class="d-flex align-self-center text-center w-100 py-20">No history</div>`
                );
            }
        },
        error: function () {
            errorSwal();
        },
    }).always(function () {
        hideLoadingScoringResult();
    });
}

// hide loading, show content
function hideLoadingScoringResult() {
    $("#loading-scoring-result").hide();
    $("#scoring-result").show();
}

// show loading, hide content
function showLoadingScoringResult() {
    $("#scoring-result").hide();
    $("#loading-scoring-result").show();
}
