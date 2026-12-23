"use strict";

var EducationRepeater = function() {
    var element = $('#education_background_repeater');
    element.repeater({
        initEmpty: false,
        isFirstItemUndeletable: true,

        show: function() {
            $(this).slideDown();
            $(this).find('.form-control').removeAttr('data-id');
            $(this).find('.form-control').removeAttr('data-text');
            $(this).find('.form-control').removeAttr('data-value');

            initItem($(this));
        },

        hide: function(deleteElement) {
            $(this).slideUp(deleteElement);
        },
    });

    setTimeout(() => {
        element.find("[data-repeater-item]").each((key, value) => {
            initItem($(value))
        })
    }, 200);

    function initItem(element) {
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
        
        var master_educ = master_data.educ || [];
        master_educ.forEach(value => {
            $(".level_of_qualification").append("<option value="+ value.educ_id +">" + value.educ_desc +"</option>");
        });

        element.find('.level_of_qualification').val(function() { 
            return getSelectbyDataId(this) 
        });

        // element.find('.month-picker').val(function() { 
        //     let val = $(this).data('value');
        //     val = moment(new Date(val)).format('MM/YYYY');
           
        //     return val;
        // });
        
        // Validation
        element.find('.level_of_qualification').rules('add', { required: true, messages: { required: "Level of Qualification is required" } });
        element.find('.major').rules('add', { required: true, messages: { required: "Major is required" } });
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
        element.find('.school_name').rules('add', { required: true, messages: { required: "School Name is required" } });
        element.find('.graduated_level').rules('add', { required: true, messages: { required: "Graduated Level is required" } });
        element.find('.place').rules('add', { required: true, messages: { required: "Place is required" } });
        element.find('.gpa_grade').rules('add', { 
            required: true, 
            number: true, 
            messages: { 
                required: "GPA / Grade is required", 
                number: "Please input a valid number" 
            } 
        });
        
        element.find('.form-control').trigger('change');
    }
}

$(document).ready(function() {
    educationBackground = true;
});

// Get Education Background
function getEducationBackground(data) {
    let el_list = $('#education_background_repeater [data-repeater-list="education_background_repeater"]')
    let default_html = el_list.html();
    let html = [];

    if (data.length > 0) {
        data.forEach(value => {
            let tmp_html  = default_html;
    
            tmp_html = tmp_html.replace(`name="level_of_qualification"`, `name="level_of_qualification" data-id="`+ value.educ_id +`"`);
            tmp_html = tmp_html.replace(`name="major"`, `name="major" value="`+ value.major +`"`);
            tmp_html = tmp_html.replace(`name="start_year"`, `name="start_year" value="`+ (moment(new Date(value.start_year)).format('MM/YYYY')) +`"`);
            tmp_html = tmp_html.replace(`name="end_year"`, `name="end_year" value="`+ (moment(new Date(value.end_year)).format('MM/YYYY')) +`"`);
            tmp_html = tmp_html.replace(`name="school_name"`, `name="school_name" value="`+ value.institution_name +`"`);
            tmp_html = tmp_html.replace(`name="graduated_level"`, `name="graduated_level" value="`+ value.graduated_level +`"`);
            tmp_html = tmp_html.replace(`name="place"`, `name="place" value="`+ value.address +`"`);
            tmp_html = tmp_html.replace(`name="gpa_grade"`, `name="gpa_grade" value="`+ value.gpa +`"`);
    
            html.push(tmp_html);
        });
    } else {
        html.push(default_html);
    }
    
    el_list.html(html.join(''));
    EducationRepeater();
}

// Form Education Background
function formEducationBackground() {
    // Form Validation
    $('#form-education-background').validate({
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
                url: url_media_lokal + "/candidate-application-form/education-background/update",
                data: formData,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (response.code == '200') {
                        getToast("", "Education Background has been Updated!", "Education Background has been Updated", "success");
                        tabUnlockNext('training-courses', 3);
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
    $("#form-education-background .form-control").on('change keyup', function(e) {
        $(this).valid();
    });

    educationBackgroundReady = true;
}