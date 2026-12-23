"use strict";

var total_items = 0;
var max_score_item = 0;
var min_score = 0;
var total = 0;
var result = "FAIL";
var validator = null;

var DZAttachmentResult = function() {
    $('#r_attachment').dropzone({
        url: url_media_lokal + "/upload-file/global",
        paramName: "file", // The name that will be used to transfer the file
        maxFilesize: 2, // MB
        addRemoveLinks: true,
        uploadMultiple: true,
        parallelUploads: 1,
        acceptedFiles: "image/jpg,image/jpeg,image/png,application/pdf",
        accept: function(file, done) {
            done();
        },
        sending: function(file, xhr, formData) {
            formData.append("_token", $('meta[name="csrf-token"]').attr('content'));
            formData.append("path", 'attachment');
        },
        success: function(file, response) {
            console.log(response);
            $('#score').append(`<input type="hidden" class="attachments" data-filename="`+ response[0] +`" name="filename[]" value=`+ response[0] +` required>`);
        },
        removedfile: function(file) {
            file.previewElement.remove();
            removeFile(file);
        }
    });
}

$(document).ready(function() {
    // if (!checkParams(['sid' ,'id', 'iid'])) switchPage('Add New Menu', url_media_lokal);
    // else {
        // var sid = 'RmVrYVBIZVdtdDlFRlhqODdOV1FJZz09';
        var sid = GetURLParameter('sid');
        var cid = GetURLParameter('cid');
        var iid = GetURLParameter('iid');
        var eid = GetURLParameter('eid');
        var uid = GetURLParameter('uid');

        // pageTools(url_media_lokal + '/process/interview/scoring?iid='+ iid +'&id='+ id, [
        //     [url_media_lokal, 'Dashboard'],
        //     ['#', 'Process'],
        //     [url_media_lokal + '/process/interview', 'Interview'],
        //     [url_media_lokal + '/process/interview/scoring?iid='+ iid +'&id='+ id, 'Candidate Scoring'],
        //     ['#', 'Candidate Scoring Form'],
        // ]);

        DZAttachmentResult();
        scoringForm();
        getCandidate(eid, iid, uid, cid);
        getSection(eid, uid, cid, iid, sid);
        // checkScoring(eid, iid, uid);
    // }
});

// Scoring Form Preparation
function scoringForm() {
    validator = $("#score").validate({
        ignore: [],
        rules: {
            // remarks: { required: true },
            // summary: { required: true },
            // result: { required: true },
        },
        messages: {
            // remarks: { required: "Interviewer's Remarks is required" },
            // summary: { required: "Conclusion is required" },
            // result: { required: "Result is required" },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            var formData = $(form).serializeArray();

            $('#btn-score').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            $.ajax({
                method: "post",
                url: url_media_lokal + "/candidate-scoring-submit",
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.meta.code == '200') {
                        getToast("interview", "Scoring form has been Submitted", "Scoring form has been Submitted", "success");
                        window.location.href = url_media_lokal + `/candidate-profile?eid=`+ $(`#score [name="eid"]`).val() +`&iid=`+ $(`#score [name="iid"]`).val() +`&uid=`+ $(`#score [name="uid"]`).val() +`&cid=`+ $(`#score [name="cid"]`).val();
                    } else {
                        errorSwal(response)
                    }
                },
            }).always(function() {
                $('#btn-score').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            });
        },
    });
}

function getCandidate(eid, iid, uid, cid) {
    $.ajax({
        method: "post",
        url: url_api + '/guest/detail-candidate-simple',
        data: {
            candidate_id: cid,
            employer_id: eid,
        },
        beforeSend: function(xhr) {  },
        success: function(response) {
            $('#candidate_photo').attr('src', url_photo + '/' + response.data.photo);
            $('#candidate_name').html(response.data.full_name);
            $('#candidate_gender').html(response.data.gender);
            $('#candidate_age').html(response.data.age);
            $('#candidate_phone').html(response.data.phone);
            $('#candidate_email').html(response.data.email);
            $('#candidate_location').html(response.data.city_name + ', ' + response.data.province_name);
            $('#title_candidate_gender').attr('title', response.data.gender);
            $('#title_candidate_age').attr('title', response.data.age);
            $('#title_candidate_phone').attr('title', response.data.phone);
            $('#title_candidate_email').attr('title', response.data.email);
            $('#title_candidate_location').attr('title', response.data.city_name + ', ' + response.data.province_name);
            $('#btn-view-profile').attr('href', url_media_lokal + `/candidate-profile?eid=`+eid+`&iid=`+iid+`&uid=`+uid+`&cid=`+cid+``)

            $('#sd_full_name').html(response.data.full_name || '-');
            $('#sd_position').html(response.data.position || '-');
            $('#sd_division').html(response.data.division || '-');
            $('#sd_department').html(response.data.department || '-');
            $('#sd_interview_date').html(response.data.interview_date || '-');
            $('#sd_location').html(response.data.location || '-');

            $('#score [name=full_name]').val(response.data.full_name);
            $('#score [name=email]').val(response.data.email);
        },
    });
}

// Get section detail's
function getSection(eid, uid, cid, iid, sid) {
    $.ajax({
        method: "post",
        url: url_api + '/guest/detail-section-with-item',
        data: {
            section_id: sid,
            employer_id: eid,
        },
        beforeSend: function(xhr) {  },
        success: function(response) {
            min_score = parseInt(response.data.minimum_score);

            $('#btn-section-name').html(response.data.section_name);
            $('#title').html(response.data.section_name);
            // $(`#score [name="result['section_name']"]`).val(response.data.section_name);
            // $('#desc').html(response.data.description);
            // $(`#score [name="result['description']"]`).val(response.data.description);
            $(`#score [name="result['section_id']"]`).val(sid);
            $(`#score [name="eid"]`).val(eid);
            $(`#score [name="uid"]`).val(uid);
            $(`#score [name="cid"]`).val(cid);
            $(`#score [name="iid"]`).val(iid);
            $(`#score [name="sid"]`).val(sid);
            // $('#score-confirm').html(min_score);

            total_items = response.data.item.length;
            max_score_item = 100 / parseInt(total_items);

            var items = [];
            // if(response.data.section_id == 2){
            //     $.each(response.data.item, function(index, value) {
            //         items.push(`
            //         <div class="col-12">
            //             <div class="card card-custom card-fit card-border gutter-b border-radius-8">
            //                 <div class="card-body form-group m-0 py-8">
            //                     <label class="d-block text-color-high-contrast font-size-paragraphs-h3 mb-2 mt-0 mx-0 p-0">` + (index + 1) + `.  ` + value.item_name + `<span class="text-color-primary-red">*</span></label>
            //                     <label class="d-block text-color-main-text font-size-heading-2 mb-8 mt-0 mx-0 p-0">` + value.item_desc + ` </label>
            //                     <input type="hidden" value="` + value.item_id + `" name="param[` + index + `][item_id]"/>
            //                     <input type="hidden" value="` + value.item_name + `" name="param[` + index + `][item_name]"/>
            //                     <div class="d-flex flex-row justify-content-center m-0 p-0 h-100 overflow-auto">
            //                         <span class="switch switch-lg switch-outline switch-icon switch-scoring-1 mx-10">
            //                             <label>
            //                                 <input type="checkbox" value="Kurang" name="param[` + index + `][remarks]" class="item-` + index + `"/>
            //                                 <span></span>
            //                             </label>
            //                         </span>
            //                         <span class="switch switch-lg switch-outline switch-icon switch-scoring-3 mx-10">
            //                             <label>
            //                                 <input type="checkbox" value="Cukup" name="param[` + index + `][remarks]" class="item-` + index + `"/>
            //                                 <span></span>
            //                             </label>
            //                         </span>
            //                         <span class="switch switch-lg switch-outline switch-icon switch-scoring-5 mx-10">
            //                             <label>
            //                                 <input type="checkbox" value="Baik" name="param[` + index + `][remarks]" class="item-` + index + `"/>
            //                                 <span></span>
            //                             </label>
            //                         </span>
            //                     </div>
            //                     <span class="d-block form-text font-size-heading-5 text-center text-color-primary-red mt-8 mb-0"></span>
            //                 </div>
            //             </div>
            //         </div>
            //         `);
            //     });
            // } else {
                $.each(response.data.item, function(index, value) {
                    var input = '';
                    var dataInput = value.data ? value.data.split(",") : '';

                    if(value.data_type == 'scoring'){
                        input += `
                            <span class="switch switch-lg switch-outline switch-icon switch-scoring-1 mx-2">
                            <label>
                                <input type="checkbox" value="Kurang" name="param[` + index + `][remarks]" class="item-` + index + `"/>
                                <span></span>
                            </label>
                            </span>
                            <span class="switch switch-lg switch-outline switch-icon switch-scoring-3 mx-2">
                                <label>
                                    <input type="checkbox" value="Cukup" name="param[` + index + `][remarks]" class="item-` + index + `"/>
                                    <span></span>
                                </label>
                            </span>
                            <span class="switch switch-lg switch-outline switch-icon switch-scoring-5 mx-2">
                                <label>
                                    <input type="checkbox" value="Baik" name="param[` + index + `][remarks]" class="item-` + index + `"/>
                                    <span></span>
                                </label>
                            </span>
                        `;
                    } else if(value.data_type == 'select'){
                        input = `<select class="form-control" name="param[` + index + `][remarks]" id="param[` + index + `][remarks]" data-placeholder="">`;
                        $.each(dataInput, function(i, v) {
                            input += `<option value="`+v+`">`+v+`</option>`;
                        });
                        input += `</select>`;
                    } else if (value.data_type == 'checkbox'){
                        $.each(dataInput, function(i, v) {
                            input += `
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption mx-2">
                                    <input type="checkbox" name="param[` + index + `][remarks]" class="form-control-checkbox" value="`+v+`" id="param[` + index + `][remarks]"/>
                                    <span></span>&nbsp
                                    `+v+`
                                </label>
                            `;
                        });
                    } else if (value.data_type == 'textbox'){
                        input = `<textarea name="param[` + index + `][remarks]" class="summernote form-control" placeholder=""></textarea>`;
                    } else if (value.data_type == 'number'){
                        input = `<input type="text" class="form-control" name="param[` + index + `][remarks]" min="1" placeholder="1"/>`;
                    }
                    items.push(`
                    <div class="col-6">
                        <div class="card card-custom card-fit card-border gutter-b border-radius-8">
                            <div class="card-body form-group m-0 py-8" style="min-height:210px">
                                <label class="d-block text-color-high-contrast font-size-paragraphs-h3 mb-2 mt-0 mx-0 p-0">` + (index + 1) + `.  ` + value.item_name + `<span class="text-color-primary-red">*</span></label>
                                <label class="d-block text-color-main-text font-size-heading-2 mb-8 mt-0 mx-0 p-0">` + value.item_desc + ` </label>
                                <input type="hidden" value="` + value.item_id + `" name="param[` + index + `][item_id]"/>
                                <input type="hidden" value="` + value.item_name + `" name="param[` + index + `][item_name]"/>
                                <div class="d-flex flex-row justify-content-center m-0 p-0 h-100 overflow-auto">
                                    `+ input +`
                                </div>
                                <span class="d-block form-text font-size-heading-5 text-center text-color-primary-red mt-8 mb-0"></span>
                            </div>
                        </div>
                    </div>
                    `);
                });
                $('.select2').not('.select2-multiple').select2({width: '100%', allowClear: true});
            // }

            document.getElementById('items').innerHTML = items.join('');

            $('#loading-candidate').hide();
            $('#loading-score').hide();
            $('#candidate').show();
            $('#score').show(function() {
                $.each(response.data.item, function(index, value) {
                    $(`#score [name="param[` + index + `]['item_score']"]`).rules('add', {
                        require_from_group: [1, ".item-" + index],
                        messages: { require_from_group: "Please select at least one option" }
                    });

                    validator.groups[".item-" + index] = `#score [name="param[` + index + `]['item_score']"]`;
                });
            });

            rbGroup();
        },
    });

    // Validate only one radio button selected in a group
    function rbGroup() {
        $("#score input[type=checkbox]").on('click', function() {
            let $box = $(this);
            let group = `#score input[type=checkbox][name="` + $box.attr('name') + `"]`;

            if ($box.is(":checked")) {
                $(group).prop("checked", false);
                $box.prop("checked", true);
            } else {
                $box.prop("checked", false);
            }
            // getTotalScore()
        });
    }

    // Update scoring status & get total scoring
    // function getTotalScore() {
    //     result = "PASSED";
    //     var tmp_total = 0;

    //     $("#score input[type=checkbox]:checked").each(function() {
    //         tmp_total += (parseInt(this.value) / 5) * max_score_item
    //     })

    //     total = tmp_total;

    //     if (total >= min_score) {
    //         result = "PASSED";
    //         $('.score-candidate').removeClass(' failed').addClass(' passed');
    //         $('#score [name="status"]').val('1');
    //         $(`#score [name="result['status_score']"]`).val(result);
    //     } else {
    //         result = "FAILED";
    //         $('.score-candidate').removeClass(' passed').addClass(' failed');
    //         $('#score [name="status"]').val('0');
    //         $(`#score [name="result['status_score']"]`).val(result);
    //     }

    //     $('#score-status').html(result);
    //     $('#score-total').html(total.toFixed(0));

    //     $(`#score [name="result['total_score']"]`).val(total.toFixed(0));
    // }
}

// Remove a file
function removeFile(file) {
    let name = JSON.parse(file.xhr.responseText)[0];

    $.ajax({
        type: 'POST',
        url: url_media_lokal + '/upload-file/global/remove',
        data: { filename: name },
        success: function(data) {
            $(`#score .attachments[data-filename="`+ name +`"]`).remove();
        }
    });
}

// Remove all files
function removeAllFiles() {
    let files = $('#score .attachments');

    files.each(function(i, element) {
        let name = $(element).val();

        $.ajax({
            type: 'POST',
            url: url_media_lokal + '/upload-file/global/remove',
            data: { filename: name },
            success: function(data) {
                $(element).remove();

                Dropzone.forElement("#r_attachment").removeAllFiles(true);
            }
        });
    });

}
