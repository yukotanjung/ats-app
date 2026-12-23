"use strict";

// var FormDropzone = function() {
//     var organizationStructure = function() {
//         $('#organization_structure').dropzone({
//             url: url_media_lokal + "/candidate-application-form/file", // Set the url for your upload script location
//             paramName: "file", // The name that will be used to transfer the file
//             maxFiles: 1,
//             maxFilesize: 2, // MB
//             addRemoveLinks: true,
//             uploadMultiple: false,
//             acceptedFiles: "image/jpg,image/jpeg,image/png,application/pdf",
//             accept: function(file, done) {
//                 done();
//             },
//             sending: function(file, xhr, formData) {
//                 formData.append("_token", $('meta[name="csrf-token"]').attr('content'));
//             },
//             success: function(file, response) {
//                 $('#form-employment-history [name="filename"]').val(response);
//                 $('#organization_structure').addClass(' dz-max-files-reached-disable');
//                 $('#organization_structure .dz-remove').css('pointer-events', 'all');
//             },
//             removedfile: function(file) {
//                 removeFile()
//                 $('#organization_structure').removeClass(' dz-max-files-reached-disable');

//                 var _ref;
//                 return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
//             }
//         });
//     }

//     return {
//         init: function() {
//             organizationStructure();
//         }
//     };
// }();
var EmploymentRepeater = function() {
    var element = $('#employment_history_repeater');
    element.repeater({
        initEmpty: false,
        isFirstItemUndeletable: true,

        show: function() {
            if (!isMax(element)) {
                $(this).find('textarea').empty();
                $(this).slideDown();

                initItem($(this));
            }
        },

        hide: function(deleteElement) {
            $(this).slideUp(deleteElement);

            element.find('[data-repeater-create="employment_history_repeater"]').show();
        },
    });

    setTimeout(() => {
        element.find("[data-repeater-item]").each((key, value) => {
            initItem($(value))
        })
    }, 200);

    function initItem(element) {
        formatCurrency();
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
        
        // Validation
        element.find('.company_name').rules('add', { required: true, messages: { required: "Company Name is required" } });
        element.find('.line_of_business').rules('add', { required: true, messages: { required: "Line of Business is required" } });
        element.find('.position').rules('add', { required: true, messages: { required: "Position is required" } });
        element.find('.monthly_remuneration').rules('add', { required: true, messages: { required: "Monthly Remuneration is required" } });        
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
        element.find('.address').rules('add', { required: true, messages: { required: "Address is required" } });
        element.find('.telephone').rules('add', { 
            required: true, 
            number: true, 
            messages: { 
                required: "Telephone is required", 
                number: "Please input a valid number", 
            } 
        });
        element.find('.job_description').rules('add', { required: true, messages: { required: "Job Description & Responsibility is required" } });
        element.find('.resignation_reason').rules('add', { required: true, messages: { required: "Resignation Reason is required" } });
        
        element.find('.form-control').trigger('change');
    }

    function isMax(element) {
        var repeaterItems = element.find("[data-repeater-item]");
        if (repeaterItems.length <= 3) {
            if (repeaterItems.length == 3) 
                element.find('[data-repeater-create="employment_history_repeater"]').hide();
            else
                element.find('[data-repeater-create="employment_history_repeater"]').show();

            return false;
        } else {
            return true;
        }
    }
}

$(document).ready(function() {
    employmentHistory = true;

    // FormDropzone.init();
});

// Get Employment Background
function getEmploymentHistory(data) {
    let el_list = $('#employment_history_repeater [data-repeater-list="employment_history_repeater"]')
    let default_html = el_list.html();
    let html = [];

    if (data.length > 0) {
        data.forEach(value => {
            let tmp_html  = default_html;

            tmp_html = tmp_html.replace(`name="company_name"`, `name="company_name" value="`+ value.company_name +`"`);
            tmp_html = tmp_html.replace(`name="line_of_business"`, `name="line_of_business" value="`+ value.business_line +`"`);
            tmp_html = tmp_html.replace(`name="position"`, `name="position" value="`+ value.position +`"`);
            tmp_html = tmp_html.replace(`name="monthly_remuneration"`, `name="monthly_remuneration" value="`+ value.last_drawn_salary +`"`);
            tmp_html = tmp_html.replace(`name="start_year"`, `name="start_year" value="`+ (moment(new Date(value.start_year)).format('MM/YYYY')) +`"`);
            tmp_html = tmp_html.replace(`name="end_year"`, `name="end_year" value="`+ (moment(new Date(value.end_year)).format('MM/YYYY')) +`"`);
            tmp_html = tmp_html.replace(`name="address"`, `name="address" value="`+ value.company_address +`"`);
            tmp_html = tmp_html.replace(`name="telephone"`, `name="telephone" value="`+ value.phone +`"`);
            tmp_html = tmp_html.replace(`name="job_description"></textarea>`, `name="job_description">`+ value.job_desc +`</textarea>`);
            tmp_html = tmp_html.replace(`name="resignation_reason"></textarea>`, `name="resignation_reason">`+ value.reason_for_leaving +`</textarea>`);

            html.push(tmp_html);
        });
    } else {
        html.push(default_html);
    }

    el_list.html(html.join(''));
    EmploymentRepeater();
}

// Form Employment Background
function formEmploymentHistory() {
    // Form Validation
    $('#form-employment-history').validate({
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
                url: url_media_lokal + "/candidate-application-form/employment-history/update",
                data: formData,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (response.code == '200') {
                        getToast("", "Employment History has been Updated!", "Employment History has been Updated", "success");
                        tabUnlockNext('english-test', 6);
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
    $("#form-employment-history .form-control").on('change keyup', function(e) {
        $(this).valid();
    });

    employmentHistoryReady = true;
}

// remove file
// function removeFile() {
//     var name = $('#form-employment-history [name="filename"]').val();
    
//     $.ajax({
//         type: 'POST',
//         url: url_media_lokal + '/candidate-application-form/file/remove',
//         headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
//         data: { filename: name },
//         success: function(data) {
//             $('#form-employment-history [name="filename"]').val('');
            
//             Dropzone.forElement("#organization_structure").removeAllFiles(true);
//         }
//     });

// }