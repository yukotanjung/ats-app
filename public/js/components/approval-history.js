"use strict";

$(document).ready(function() {
    modalApprovalHistory();
});

// modal satge history preparation
function modalApprovalHistory() {
    $('#modalApprovalHistory').on('hidden.bs.modal', function() {
        $('#approval-history-timeline').empty();
        showLoadingApprovalHistory();
    })
}

// get Approval History
function getApprovalHistory(vid) {
    $('#modalApprovalHistory').modal('toggle');
    $.ajax({
        method: "post",
        url: url_api + "/job/list-approval-req",
        data: { vacancy_id: vid },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            let data = response.data;
            let history = [];

            // if there any waiting/rejected approval
            let isAllApprove = (data.length > 0 && data.map((data) => {
                    return data.approval_status == 1
                }).indexOf(false) == -1)
                    ? true : false;
                    // console.log(isAllApprove);

            if (data.length > 0) {
                history.push(`<div class="timeline-bar mt-5"></div>`);
                let countApproval     = true;

                data.forEach((element, index) => {
                    let btnResendApproval = '';
                    if(element.approval_status == 0 && countApproval == true){
                        btnResendApproval = `
                            <button id="btnResendApproval" class="btn btn-sm btn-primary mr-auto mb-4 gap-8" onclick="resendApproval('`+ btoa(JSON.stringify(element)) +`')">
                                <i class="far fa-paper-plane icon-nm"></i> <span> Resend Email</span>
                            </button>
                        `;
                        countApproval = false;
                    }

                    let status = ({
                        0: `<span class="d-flex align-items-center font-size-heading-3 font-weight-bold text-color-miscellanous gap-8">
                                <i class="fas fa-clock text-color-miscellanous"></i>
                                WAITING
                            </span>`,
                        1: `<span class="d-flex align-items-center font-size-heading-3 font-weight-bold text-color-primary-green-500 gap-8">
                                <i class="fas fa-check-circle text-color-primary-green-500"></i>
                                APPROVED
                            </span>`,
                        2: `<span class="d-flex align-items-center font-size-heading-3 font-weight-bold text-color-primary-red gap-8">
                                <i class="fas fa-times-circle text-color-primary-red"></i>
                                REJECTED
                            </span>`,
                        3: `<span class="d-flex align-items-center font-size-heading-3 font-weight-bold text-dark gap-8">
                                <i class="fas fa-check-circle text-dark"></i>
                                CANCELED
                            </span>`,
                    })[element.approval_status] ?? '';

                    history.push(`
                        <div class="timeline-item align-items-start">
                            <div class="timeline-badge mt-3"></div>
                            <div class="timeline-content pl-3">
                                <div class="d-flex flex-column w-100">
                                    <div class="d-flex justify-content-between w-100">
                                        <span class="font-size-heading-1 font-weight-bold pb-2">Step `+ element.approval_level +`</span>
                                        `+ status +`
                                    </div>

                                    <div class="d-flex justify-content-start w-100">
                                        <button class="btn btn-sm btn-outline-secondary btn-toggle-approval-details mr-4 mb-4 gap-8 `+ (index == (data.length-1) ? 'collapsed' : '') +`" type="button" data-toggle="collapse" data-target="#approvalDetails-`+ index +`" aria-expanded="true" aria-controls="approvalDetails-`+ index +`">
                                            <i class="far `+ (index == (data.length-1) ? 'fa-eye-slash' : 'fa-eye') +` icon-nm"></i>
                                            <span>`+ (index == (data.length-1) ? 'Hide' : 'Show') +` Details</span>
                                        </button>
                                        `+ btnResendApproval +`
                                    </div>

                                    <div class="collapse border border-3 border-radius-8 p-4 `+ (index == (data.length-1) ? 'show' : '') +`" id="approvalDetails-`+ index +`">
                                        <table class="table table-borderless w-100 mb-0">
                                            <tr>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-1 pr-1 pb-1 pl-0 w-20">
                                                    Name
                                                </td>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-0 pb-1 w-80">
                                                    : `+ (element.approval_name || '-') +` (`+ (element.approval_email || '-') +`)
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-1 pr-1 pb-1 pl-0 w-20">
                                                    Position
                                                </td>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-0 pb-1 w-80">
                                                    : `+ (element.approval_position || '-') +`
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-1 pr-1 pb-1 pl-0 w-20">
                                                    Department
                                                </td>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-0 pb-1 w-80">
                                                    : `+ (element.department_desc || '-') +`
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-1 pr-1 pb-1 pl-0 w-20">
                                                    Approval Date
                                                </td>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-0 pb-1 w-80">
                                                    : `+ (element.approval_date ? moment(element.approval_date, "YYYY-MM-DD").format('DD MMMM YYYY') : '-') +` (`+ (element.approval_date ? moment(element.approval_date).format('HH:mm') : '-') +`)
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-1 pr-1 pb-1 pl-0 w-20">
                                                    Notes
                                                </td>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-0 pb-1 w-80">
                                                    : `+ (element.approval_reason || '-') +`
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

            // if (isAllApprove)
            //     $('#download-trf').show(function() {
            //         $(this).find('#btn-download-trf').on('click', function() {
            //             viewTRF(vid);
            //         })
            //     });
            // else
            //     $('#download-trf').hide(function() {
            //         $(this).find('#btn-download-trf').on('click', function() {
            //             return false;
            //         })
            //     });

            document.getElementById('approval-history-timeline').innerHTML = history.join('');
        },
        error: function() {
            errorSwal();
        }
    }).always(function() {
        hideLoadingApprovalHistory();
    });
}

// hide loading, show content
function hideLoadingApprovalHistory() {
    $('#loading-approval-history').hide();
    $('#approval-history').show(function() {
        $("#timeline").animate({
            scrollTop: $(this).height()
        }, 500);

        $('.btn-toggle-approval-details').on('click', function() {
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
function showLoadingApprovalHistory() {
    $('#approval-history').hide();
    $('#loading-approval-history').show();
}

function resendApproval(obj){
    let data = JSON.parse(atob(obj));
    console.log(data)
    $('#btnResendApproval').addClass('spinner spinner-white spinner-right').attr('disabled', true);
    $.ajax({
        type: "POST",
        dataType: "JSON",
        url: url_media_lokal + '/job/requisition/resend-approval',
        data: {
            vacancy_id     : data.vacancy_id,
            approval_id    : data.approval_id,
            approval_name  : data.approval_name,
            approval_level : data.approval_level,
            approval_email : data.approval_email,
        },
        beforeSend: function(xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token);
        },
        success: function(meta) {
            if (meta.code == 200) {
                getToast('Resend', 'Approval has been resend!', 'Approval has been resend via email', 'info');
            } else {
                errorSwal(meta);
            }
        },
        error: function(xhr) {
            errorSwal(xhr.responseJSON.meta);
        }
    }).always(function() {
        swal.close();
        $('#btnResendApproval').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
    });
}
