"use strict";

var KTFormRepeater = function() {
    var section = function() {
        $('#questions').repeater({
            initEmpty: false,
            isFirstItemUndeletable: true,

            show: function() {
                $(this).slideDown();
            },

            hide: function(deleteElement) {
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
    if (!checkParams(['iid', 'id'])) switchPage('Add New Menu', url_media_lokal);
    else {
        var iid = GetURLParameter("iid"),
            id = GetURLParameter("id");

        pageTools(url_media_lokal + '/process/interview/scoring?iid='+ iid +'&id='+ id, [
            [url_media_lokal, 'Dashboard'],
            ['#', 'Process'],
            [url_media_lokal + '/process/interview', 'Interview'],
            [url_media_lokal + '/process/interview/scoring?iid='+ iid +'&id='+ id, 'Candidate Scoring'],
            ['#', 'New Candidate Scoring Form'],
        ]);
    
        scoringForm();
    }
    
});

// Scoring Form Preparation
function scoringForm() {
    KTFormRepeater.init();
        
    $("input:checkbox").on('click', function(e) {
        e.preventDefault();
    });

    $("#form-add-scoring").validate({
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

            // validate questions 
            var validQuestions = false;
            var params = '';

            $.each($('#questions').repeaterVal()[''], function(index, value) {
                if (value.questions == '') {
                    $('[name="['+index+'][questions]"]').closest('.form-group').find('.form-text').html('This field is required');
                    $('[name="['+index+'][questions]"]').focus();
                    validQuestions = false;

                    return false;
                } else {
                    params += "&questions[]=" + value.questions;
                    $('.form-group').find('.form-text').html('');
                    validQuestions = true;
                }
            });
            
            if (validQuestions) {
                var formData = $(form).serialize() + params;

                $('#btn-form-add-scoring').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                $.ajax({
                    method: "post",
                    url: url_media_lokal + "/process/interview/scoring/form",
                    dataType: "json",
                    data: formData,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        if (response.code == 200) {
                            getToast("shortlist","Scoring Form has been Created", "Scoring Form has been Created", "success");
                            switchPage('Add New Submenu', url_media_lokal + '/process/interview/scoring?iid='+ iid +'&id='+ id);
                        } else {
                            errorSwal(response);
                        }
                    },
                }).always(function() {
                    $('#btn-form-add-scoring').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
                });
            }
        },
    });
}