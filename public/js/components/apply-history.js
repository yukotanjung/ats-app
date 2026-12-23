"use strict";

$(document).ready(function() {
    //
})

function viewApplyHistory(id, full_name) {
    id = decodeURI(id)

    $("#history").hide();
    $("#history-empty").hide();
    $("#history-loading").show();

    $("#modalHistoryApply").modal("toggle");
    $.ajax({
        type: "post",
        url: url_api_mika + '/candidate/apply-history',
        data: {
            candidate_id: id
        },
        dataType: "JSON",
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token);
        },
        success: function (response) {
            let val = response.data

            if(val.length == 0) {
                $("#history-empty").show();
            } else {
                let col_val = ""
                $.each(val, function (key, val) {
                    let apply_status = val.apply_status
                    let flow_id      = val.flow_id
                    console.log(apply_status);
                    // let filter_status   = val.filter_status

                    // let btn_goto_process = `<button type="button" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 justify-content-between" disabled>Action</button>`
                    let badge_status = ""
                    switch (apply_status) {
                        case 'h':
                            badge_status = `<span class="badge badge-pill bg-secondary-green-400 text-white font-size-paragraphs-h5 py-3 px-5 m-auto">Hired</span>`;
                            break;
                        case 'r':
                        case 'ra':
                            badge_status = `<span class="badge badge-pill bg-secondary-red text-white font-size-paragraphs-h5 py-3 px-5 m-auto">Failed</span>`;
                            break;
                        case 'i':
                            badge_status = `<span class="badge badge-pill bg-primary-blue-400 text-white font-size-paragraphs-h5 py-3 px-5 m-auto">Process</span>`;
                            break;
                        case 'l':
                            badge_status = `<span class="badge badge-pill bg-primary-blue-400 text-white font-size-paragraphs-h5 py-3 px-5 m-auto">Lock</span>`;
                            break;
                        default:
                            badge_status = `<span class="badge badge-pill badge-yellow text-white font-size-paragraphs-h5 py-3 px-5 m-auto">Open</span>`;
                            break;
                    }

                    let url_interview = '';
                    switch (flow_id) {
                        case 73: url_interview = url_media_lokal + '/process/test-bidang-kerja?c_name=' + encodeURIComponent(full_name); break;
                        case 74: url_interview = url_media_lokal + '/process/psikotest?c_name=' + encodeURIComponent(full_name); break;
                        case 75: url_interview = url_media_lokal + '/process/interview?c_name=' + encodeURIComponent(full_name); break;
                        case 76: url_interview = url_media_lokal + '/process/background-check?c_name=' + encodeURIComponent(full_name); break;
                        case 77: url_interview = url_media_lokal + '/process/nego-gaji?c_name=' + encodeURIComponent(full_name); break;
                        case 78: url_interview = url_media_lokal + '/process/mcu?c_name=' + encodeURIComponent(full_name); break;

                        default:
                            break;
                    }

                    col_val += "<tr>"
                    col_val += `<td class="font-size-paragraphs-h5 align-middle">${val.vacancy_name}</td>`
                    col_val += `<td class="text-center">${badge_status}</td>`
                    // col_val += `<td class="text-center"><a href="${url_interview}" class="btn btn-primary font-size-paragraphs-h5 btn-pill px-4">Go to Process</a></td>`
                    col_val += "</tr>"
                });

                $("#table-apply-history tbody").html(col_val);
                $("#history").show();
            }

            $("#history-loading").hide();
        }
    });
}
