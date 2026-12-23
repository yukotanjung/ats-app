"use strict";

var total_items = 0;
var max_score_item = 0;
var min_score = 0;
var result = "FAIL";

$(document).ready(function() {
    if (!checkParams(['id', 'iid'])) switchPage('Add New Menu', url_media_lokal);
    else {
        var id = GetURLParameter('id'),
            iid = GetURLParameter('iid');

        pageTools(url_media_lokal + '/process/interview', [
            [url_media_lokal, 'Dashboard'],
            ['#', 'Process'],
            [url_media_lokal + '/process/interview', 'Interview'],
            ['#', 'Candidate Scoring Result'],
        ]);
        
        $(document).on('click', "input:checkbox", function(e) {
            e.preventDefault();
        });

        getCandidate(id);
        getSection(iid);
    }
});

// Get Candidate Detail
function getCandidate(id) {
    $.ajax({
        method: "post",
        url: url_api + '/candidate/detail-candidate-simple',
        data: { candidate_id: decryptParameterURL(id) },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $('#candidate_photo').attr('src', url_photo + '/' + response.data.photo);
            $('#candidate_name').html(response.data.full_name);
            $('#candidate_gender').html(response.data.gender);
            $('#candidate_age').html(response.data.age);
            $('#candidate_phone').html(response.data.phone);
            $('#candidate_email').html(response.data.email);
            $('#candidate_location').html(response.data.city_name + ', ' + response.data.province_name);
            $('#btn-view-profile').attr('href', '/candidate/profile?id=' + id);
        },
    });
}

// Get section detail's
function getSection(iid) {
    $.ajax({
        method: "post",
        url: url_api + '/score/detail-result',
        data: { interview_id: decryptParameterURL(iid) },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            if (response.meta.code == 200) {
                var tmp_result_data = [];

                $.each(response.data.result_data, function(index, value) {
                    tmp_result_data.push(value);
                })

                $('#remarks').html(response.data.result);
                $('#title').html(tmp_result_data[1]);
                $('#desc').html(tmp_result_data[2]);
                $('#score-total').html(tmp_result_data[3]);
                $('#score-status').html(tmp_result_data[4]);

                if (tmp_result_data[4] == 'PASSED') 
                    $('.score-candidate').addClass('passed');
                else 
                    $('.score-candidate').addClass('failed');

                var items = [];
                $.each(response.data.result_score, function(index, value) {
                    var tmp_arr = [];

                    $.each(value, function(index2, value2) {
                        tmp_arr.push(value2);
                    }) 

                    items.push(`
                        <div class="card card-custom card-fit card-border gutter-b border-radius-8">
                            <div class="card-body form-group m-0 py-8">
                                <label class="d-block text-color-high-contrast font-size-paragraphs-h3 mb-8 mt-0 mx-0 p-0">` + (index + 1) + `.  ` + tmp_arr[1] + ` </label>
                                <div class="d-flex flex-row justify-content-between m-0 p-0 h-100 overflow-auto">
                                    <span class="switch switch-lg switch-outline switch-icon switch-scoring-1 mr-6">
                                        <label>
                                            <input type="checkbox" ` + ((tmp_arr[2] == '1') ? 'checked' : '') + `/>
                                            <span></span>
                                        </label>
                                    </span>
                                    <span class="switch switch-lg switch-outline switch-icon switch-scoring-2 mr-6">
                                        <label>
                                            <input type="checkbox" ` + ((tmp_arr[2] == '2') ? 'checked' : '') + `/>
                                            <span></span>
                                        </label>
                                    </span>
                                    <span class="switch switch-lg switch-outline switch-icon switch-scoring-3 mr-6">
                                        <label>
                                            <input type="checkbox" ` + ((tmp_arr[2] == '3') ? 'checked' : '') + `/>
                                            <span></span>
                                        </label>
                                    </span>
                                    <span class="switch switch-lg switch-outline switch-icon switch-scoring-4 mr-6">
                                        <label>
                                            <input type="checkbox" ` + ((tmp_arr[2] == '4') ? 'checked' : '') + `/>
                                            <span></span>
                                        </label>
                                    </span>
                                    <span class="switch switch-lg switch-outline switch-icon switch-scoring-5 mr-6">
                                        <label>
                                            <input type="checkbox" ` + ((tmp_arr[2] == '5') ? 'checked' : '') + `/>
                                            <span></span>
                                        </label>
                                    </span>
                                </div>
                            </div>
                        </div>
                    `);
                });

                document.getElementById('items').innerHTML = item.join('');

                $('#loading-candidate').hide();
                $('#loading-score').hide();
                $('#candidate').show();
                $('#score').show();
            } else {
                errorSwal(response.meta);
            }
        },
    });
}