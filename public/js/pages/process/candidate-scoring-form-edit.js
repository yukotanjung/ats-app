"use strict";

var min_score = 0;
var item_deleted = [];
var KTFormRepeater = function() {
    var section = function() {
        $('#questions').repeater({
            initEmpty: false,
            isFirstItemUndeletable: true,

            show: function() {
                $(this).slideDown();
            },

            hide: function(deleteElement) {
                var id = $(this).find('.item-id').val();

                if (id != 'new') item_deleted.push(id);
                $(this).slideUp(deleteElement);
            },
        });
    }

    return {
        init: function() {
            section();
        }
    };
}();

$(document).ready(function() {
    if (!checkParams(['sid', 'iid', 'id'])) switchPage('Add New Menu', url_media_lokal);
    else {
        var sid     = GetURLParameter('sid'),
            iid     = GetURLParameter('iid'),
            id     = GetURLParameter('id');

        pageTools(url_media_lokal + '/process/interview/scoring?iid='+ iid +'&id='+ id, [
            [url_media_lokal, 'Dashboard'],
            ['#', 'Process'],
            [url_media_lokal + '/process/interview', 'Interview'],
            [url_media_lokal + '/process/interview/scoring?iid='+ iid +'&id='+ id, 'Candidate Scoring'],
            ['#', 'Edit Candidate Scoring Form'],
        ]);
    
        scoringForm();
        getSection(sid, iid);
    }
});

// Get section detail's
function getSection(sid, iid) {
    sid = decryptParameterURL(sid);
    iid = decryptParameterURL(iid);

    $.ajax({
        method: "post",
        url: url_api + '/score/detail-section-with-item',
        data: { section_id: sid },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            min_score = parseInt(response.data.minimum_score);
            $('#title').val(response.data.section_name);
            $('#desc').val(response.data.description);
            $('#percentage').val(response.data.minimum_score);
            $('#sid').val(response.data.section_id);

            $(`#score [name="result['section_id']"]`).val(sid);
            $(`#score [name="iid"]`).val(iid);

            var items = [];
            $.each(response.data.item, function(index, value) {
                items.push(`
                    <div class="form-group m-0 p-0" data-repeater-item>
                        <div class="separator separator-danger text-color-primary-red font-size-heading-2 cursor-pointer my-10" data-repeater-delete="">Remove question</div>
                        <div class="card card-custom card-fit card-border gutter-b border-radius-8">
                            <div class="card-body">
                                <div class="form-group mt-0 mb-8 mx-0 p-0">
                                    <input type="hidden" class="item-id" name="'item_id'" value="` + value.item_id + `">
                                    <input type="text" class="form-control scoring-form scoring-form-question d-block text-color-main-text font-size-heading-2 h-auto" name="'item_name'" placeholder="Untitled Question*" value="` + value.item_name + `">
                                    <span class="form-text font-size-content-caption text-color-primary-red mt-2 mb-0"></span>
                                </div>
        
                                <div class="d-flex flex-row w-100 m-0 p-0">
                                    <span class="switch switch-lg switch-outline switch-icon switch-scoring-1 mr-8">
                                        <label>
                                            <input type="checkbox" disabled/>
                                            <span></span>
                                        </label>
                                    </span>
                                    <span class="switch switch-lg switch-outline switch-icon switch-scoring-2 mr-8">
                                        <label>
                                            <input type="checkbox" disabled/>
                                            <span></span>
                                        </label>
                                    </span>
                                    <span class="switch switch-lg switch-outline switch-icon switch-scoring-3 mr-8">
                                        <label>
                                            <input type="checkbox" disabled/>
                                            <span></span>
                                        </label>
                                    </span>
                                    <span class="switch switch-lg switch-outline switch-icon switch-scoring-4 mr-8">
                                        <label>
                                            <input type="checkbox" disabled/>
                                            <span></span>
                                        </label>
                                    </span>
                                    <span class="switch switch-lg switch-outline switch-icon switch-scoring-5 mr-8">
                                        <label>
                                            <input type="checkbox" disabled/>
                                            <span></span>
                                        </label>
                                    </span>
                        
                                </div>
                            </div>
                        </div>
                        <span class="form-text font-size-content-caption text-color-primary-red mt-2 mb-0"></span>
                    </div>
                `);
            });

            document.getElementById('items').innerHTML = items.join('');
            $('#loading-scoring').hide();
            $('#form-edit-scoring').show();

            KTFormRepeater.init();

            $.each(response.data, function(index, value) {
                $(`#form-edit-scoring [name="items[` + index + `]['item_name']"]`).rules('add', { required: true, messages: { required: "This field is required" } });
            });
        },
    });
}

// Scoring Form Preparation
function scoringForm() {
    $(document).on('click', "input:checkbox", function(e) {
        e.preventDefault();
    });
    
    $("#form-edit-scoring").validate({
        rules: {
            title: { required: true },
            desc: { required: true },
            percentage: {
                required: true,
                number: true,
                max: 100,
                min: 0
            },
        },
        messages: {
            title: { required: "This field is required" },
            desc: { required: "This field is required" },
            percentage: {
                required: "This field is required",
                number: "Please enter a valid number",
                max: "Maximum score is 100",
                min: "Minimum score is 0",
            },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();
            var formData = $(form).serialize() + "&item_deleted=" + item_deleted;

            $('#btn-form-edit-scoring').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            $.ajax({
                method: "post",
                url: url_media_lokal + "/process/interview/scoring/form/update",
                data: formData,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (response.code == 200) {
                        getToast("interview", "Scoring form has been Updated", "Scoring form has been Updated", "success");
                        switchPage('Add New Submenu', url_media_lokal + '/process/interview/scoring/?iid='+ iid +'&id=' + id);
                    } else {
                        errorSwal(response);
                    }
                },
            }).always(function() {
                $('#btn-form-edit-scoring').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            });
        },
    });
}