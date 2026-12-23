"use strict";

$(document).ready(function() {
    modalStageHistory();
});

// modal satge history preparation
function modalStageHistory() {
    $('#modalStageHistory').on('hidden.bs.modal', function() {
        $('#stage-history-timeline').empty();
        showLoadingHistory();
    })
}

// get candidate stage results
function stageResult(vid, cid, iid, flow_id = null) {
    $('#modalStageHistory').modal('toggle');
    $.ajax({
        method: "post",
        url: url_api + "/interview/history-interview",
        data: {
            vacancy_id: vid,
            candidate_id: cid
        },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            let data = response.data;
            let history = [];

            if (data.length > 0) {
                data.forEach((element, index) => {
                    let status = ({
                        0: `<span class="d-flex align-items-center font-size-heading-3 font-weight-bold text-color-miscellanous gap-8">
                                <i class="fas fa-clock text-color-miscellanous"></i>
                                WAITING
                            </span>`,
                        1: `<span class="d-flex align-items-center font-size-heading-3 font-weight-bold text-color-primary-green-500 gap-8">
                                <i class="fas fa-check-circle text-color-primary-green-500"></i>
                                PASSED
                            </span>`,
                        2: `<span class="d-flex align-items-center font-size-heading-3 font-weight-bold text-color-primary-red gap-8">
                                <i class="fas fa-check-circle text-color-primary-red"></i>
                                FAILED
                            </span>`,
                    })[element.pass_status] ?? '';

                    // let btn_candidate_scoring_result =
                    //     `<a class="btn btn-sm btn-outline-secondary font-size-paragraphs-h4" href="`+ url_media_lokal +`/process/interview/scoring/result?id=`+ encryptParameterURL(cid) +`&iid=`+ encryptParameterURL(iid) +`">
                    //         <i class="fa fa-clipboard-list"></i> View Candidate Scoring Result
                    //     </a>`;

                    let btn_view_interview_files = (element.file_interview.length < 1)
                        ? `<button class="btn btn-sm btn-outline-secondary font-size-paragraphs-h4" style="cursor: default" disabled>
                            <i class="fas fa-sticky-note"></i> Interview Files
                        </button>`
                        : `<button class="btn btn-sm btn-outline-secondary font-size-paragraphs-h4" onclick="viewAttachment('`+ url_massive +`', 'Interview Files', '`+ encodeURI(element.file_interview || '-') +`')">
                            <i class="fas fa-sticky-note"></i> Interview Files
                        </button>`;

                    let btn_view_result_attachment = (element.pass_status == 0 || element.attachment.length < 1)
                        ? `<button class="btn btn-sm btn-outline-secondary font-size-paragraphs-h4" style="cursor: default" disabled>
                            <i class="fa fa-paperclip"></i> Result Attachment
                        </button>`
                        : `<button class="btn btn-sm btn-outline-secondary font-size-paragraphs-h4" onclick="viewAttachment('`+ url_attachment +`', 'Result Attachment', '`+ encodeURI(element.attachment || '-') +`')">
                            <i class="fa fa-paperclip"></i> Result Attachment
                        </button>`;

                    // let interviewFlowID = [1, 2, 3, 4, 5];
                    // let btn_candidate_scoring_result_simple = (element.pass_status == 0) || (!interviewFlowID.includes(flow_id))
                    //     ? `<button class="btn btn-sm btn-outline-secondary font-size-paragraphs-h4" style="cursor: default" disabled>
                    //         <i class="fas fa-sticky-note"></i> Result Details
                    //     </button>`
                    //     : `<button class="btn btn-sm btn-outline-secondary font-size-paragraphs-h4" onclick="viewScoringResult('`+ element.flow_desc +`', `+ element.interview_id +`, `+ flow_id +`)">
                    //         <i class="fas fa-sticky-note"></i> Result Details
                    //     </button>`;

                    let btn_candidate_scoring_result_simple = `<button class="btn btn-sm btn-outline-secondary font-size-paragraphs-h4" onclick="viewScoringResult('`+ element.flow_desc +`', `+ element.interview_id +`, `+ flow_id +`)">
                        <i class="fas fa-sticky-note"></i> Result Details
                    </button>`;

                    history.push(`
                        <div class="timeline-item align-items-start">
                        <div class="timeline-label font-weight-bolder text-dark-75 font-size-lg pt-2 ml-n3 mr-3">`+ moment(new Date(element.interview_date)).format('MMM DD, YYYY') +`</div>
                        <div class="timeline-badge">
                            <i class="fa fa-genderless text-disabled icon-xl pt-4"></i>
                        </div>
                        <div class="timeline-content pl-3">
                            <div class="d-flex flex-column w-100">
                                <div class="d-flex justify-content-between w-100">
                                    <span class="font-size-heading-1 font-weight-bolder pb-2">`+ (element.flow_desc || '-') +`</span>
                                    `+ status +`
                                </div>

                                <button class="btn btn-sm btn-outline-secondary btn-toggle-stage-details mr-auto mb-4 gap-8 `+ (index == (data.length-1) ? 'collapsed' : '') +`" type="button" data-toggle="collapse" data-target="#stageDetails-`+ index +`" aria-expanded="true" aria-controls="stageDetails-`+ index +`">
                                    <i class="far `+ (index == (data.length-1) ? 'fa-eye-slash' : 'fa-eye') +` icon-nm"></i>
                                    <span>`+ (index == (data.length-1) ? 'Hide' : 'Show') +` Details</span>
                                </button>

                                <div class="collapse border border-3 border-radius-8 p-4 `+ (index == (data.length-1) ? 'show' : '') +`" id="stageDetails-`+ index +`">
                                    <div class="d-flex gap-8 w-100 mb-4">
                                        `+ btn_view_interview_files +`
                                        `+ btn_view_result_attachment +`
                                        `+ btn_candidate_scoring_result_simple +`
                                    </div>

                                    <table class="table table-borderless w-100 mb-0">
                                        <tr>
                                            <td class="align-middle pt-1 pr-1 pb-1 pl-0" style="width: 3%">
                                                <i class="fa fa-user text-color-main-text"></i>
                                            </td>
                                            <td class="align-middle pt-0 pb-1" style="width: 97%">
                                                <span class="font-size-paragraphs-h4 text-color-main-text">`+ (element.pic || '-') +`</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="align-middle pt-1 pr-1 pb-1 pl-0" style="width: 3%">
                                                <i class="fas fa-calendar text-color-main-text"></i>
                                            </td>
                                            <td class="align-middle pt-0 pb-1" style="width: 97%">
                                                <span class="font-size-paragraphs-h4 text-color-main-text">`+ (element.interview_date ? moment(new Date(element.interview_date)).format('MMM DD, YYYY HH:mm') : '-') +`</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="align-middle pt-1 pr-1 pb-1 pl-0" style="width: 3%">
                                                <i class="fa fa-map-marker-alt text-color-main-text"></i>
                                            </td>
                                            <td class="align-middle pt-0 pb-1" style="width: 97%">
                                                <span class="font-size-paragraphs-h4 text-color-main-text">`+ (element.location || '-') +`</span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    `)
                });
            } else {
                history.push(`<div class="d-flex align-self-center text-center w-100 py-20">No history</div>`)
            }

            document.getElementById('stage-history-timeline').innerHTML = history.join('');
        },
        error: function() {
            errorSwal();
        }
    }).always(function() {
        hideLoadingHistory();
    });
}

// hide loading, show content
function hideLoadingHistory() {
    $('#loading-stage-history').hide();
    $('#stage-history').show(function() {
        $("#timeline").animate({
            scrollTop: $(this).height()
        }, 500);

        $('.btn-toggle-stage-details').on('click', function() {
            if ($(this).attr('aria-expanded') == 'true') {
                $(this).find('span').text('Show Details');
                $(this).find('i').removeClass('fa-eye-slash').addClass('fa-eye');
            } else {
                $(this).find('span').text('Hide Details');
                $(this).find('i').removeClass('fa-eye').addClass('fa-eye-slash');
            }
        })
    });
}

// show loading, hide content
function showLoadingHistory() {
    $('#stage-history').hide();
    $('#loading-stage-history').show();
}
