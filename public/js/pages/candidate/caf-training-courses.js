"use strict";

var TrainingCoursesRepeater = function() {
    var element = $('#training_courses_repeater');
    element.repeater({
        initEmpty: false,
        isFirstItemUndeletable: true,

        show: function() {
            $(this).slideDown();
            $(this).find('.form-control').removeAttr('data-text');
            $(this).find('.form-control').removeAttr('data-value');

            initItem($(this), true);
        },

        hide: function(deleteElement) {
            $(this).slideUp(deleteElement);
        },
    });

    setTimeout(() => {
        element.find("[data-repeater-item]").each((key, value) => {
            if (key == 0) 
                initItem($(value), false);
            else
                initItem($(value), true);
        })
    }, 200);

    function initItem(element, validate) {
        element.find('.select2').select2({ width: '100%' });
        element.find('.start_year, .end_year').datepicker({
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows,
            endDate: new Date(),
            format: 'mm/yyyy',
            autoclose: true,
            viewMode: "months", 
            minViewMode: "months"
        });

        // element.find('.month-picker').val(function() { 
        //     let val = $(this).data('value');
        //     val = moment(new Date(val)).format('MM/YYYY');
           
        //     return val;
        // });

        element.find('.certificate').val(function() { 
            return getSelectbyDataValue(this) 
        });
        
        if (validate) {
            // Validation
            element.find('.name').rules('add', { required: true, messages: { required: "Name of Training / Courses is required" } });
            element.find('.start_year').rules('add', { 
                required: true, 
                monthLessThan: element.find('.end_year').val(),
                messages: { 
                    required: "Start Period is required",
                    monthLessThan: "Start Period must be before than End Period" 
                } 
            });
            element.find('.end_year').rules('add', { 
                required: true, 
                monthGreaterThan: element.find('.start_year').val(),
                messages: { 
                    required: "End Period is required",
                    monthGreaterThan: "Start Period must be before than End Period" 
                } 
            });
            element.find('.held_by').rules('add', { required: true, messages: { required: "Held by is required" } });
            element.find('.certificate').rules('add', { required: true, messages: { required: "Certificate is required" } });
            element.find('.place').rules('add', { required: true, messages: { required: "Place is required" } });
        }
        
        element.find('.form-control').trigger('change');
    }
}

$(document).ready(function() {
    trainingCourses = true;
});

// Get Training & Courses
function getTrainingCourses(data) {
    let el_list = $('#training_courses_repeater [data-repeater-list="training_courses_repeater"]')
    let default_html = el_list.html();
    let html = [];

    if (data.length > 0) {
        data.forEach(value => {
            let tmp_html  = default_html;

            tmp_html = tmp_html.replace(`name="name"`, `name="name" value="`+ value.topic +`"`);
            tmp_html = tmp_html.replace(`name="start_year"`, `name="start_year" value="`+ (moment(new Date(value.start_year)).format('MM/YYYY')) +`"`);
            tmp_html = tmp_html.replace(`name="end_year"`, `name="end_year" value="`+ (moment(new Date(value.end_year)).format('MM/YYYY')) +`"`);
            tmp_html = tmp_html.replace(`name="held_by"`, `name="held_by" value="`+ value.organized_by +`"`);
            tmp_html = tmp_html.replace(`name="certificate"`, `name="certificate" data-value="`+ value.certificate +`"`);
            tmp_html = tmp_html.replace(`name="place"`, `name="place" value="`+ value.location +`"`);

            html.push(tmp_html);
        });
    } else {
        html.push(default_html);
    }
    
    el_list.html(html.join(''));
    TrainingCoursesRepeater();
}

// Form Training & Courses
function formTrainingCourses() {
    // Form Validation
    $('#form-training-courses').validate({
        ignore: [],
        rules: {},
        messages: {},
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            var formData = $(form).serializeArray();
            formData.push({
                name: 'param_ep',
                value: param_ep
            });
            formData.push({
                name: 'param_ci',
                value: param_ci
            });

            $(form).find('[type=submit]').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            $.ajax({
                ignore: [],
                type: "POST",
                url: url_media_lokal + "/candidate-application-form/training-courses/update",
                data: formData,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (response.code == '200') {
                        getToast("", "Training & Courses has been Updated!", "Training & Courses has been Updated", "success");
                        tabUnlockNext('skills', 4);
                    } else {
                        errorSwal(response);
                    }
                },
            }).always(function() {
                $(form).find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            });
        }
    });

    // Validation trigger
    $("#form-training-courses .form-control").on('change keyup', function(e) {
        $(this).valid();
    });

    trainingCoursesReady = true;
}