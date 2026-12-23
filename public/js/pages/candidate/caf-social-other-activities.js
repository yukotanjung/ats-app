"use strict";

var activities_spare_time, media_or_book;
var SocialOtherRepeater = function() {
    var element = $('#social_other_activities_repeater');
    element.repeater({
        initEmpty: false,
        isFirstItemUndeletable: true,

        show: function() {
            $(this).slideDown();

            initItem($(this), true);
        },

        hide: function(deleteElement) {
            $(this).slideUp(deleteElement);
        },
    });

    setTimeout(() => {
        element.find("[data-repeater-item]").each((key, value) => {
            if (key == 0) {
                initItem($(value), false);
                element.find('.social_other_activities_label').show();
            } else {
                initItem($(value), true);
            }

        })
    }, 200);

    function initItem(element, validate) {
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
        
        if (validate) {
            // Validation
            element.find('.organization').rules('add', { required: true, messages: { required: "Organization is required" } });
            element.find('.position').rules('add', { required: true, messages: { required: "Position is required" } });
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
        }
        
        element.find('.form-control').trigger('change');
    }
}

$(document).ready(function() {
    socialOtherActivities = true;
});

// Get SocialOther Background
function getSocialOtherActivities(data_activity_spare_time, data_media_or_book, data_organization) {
    let el_list = $('#social_other_activities_repeater [data-repeater-list="social_other_activities_repeater"]')
    let default_html = el_list.html();
    let html = [];

    if (data_organization.length > 0) {
        data_organization.forEach(value => {
            let tmp_html  = default_html;

            tmp_html = tmp_html.replace(`name="organization"`, `name="organization" value="`+ value.org_name +`"`);
            tmp_html = tmp_html.replace(`name="position"`, `name="position" value="`+ value.org_member +`"`);
            tmp_html = tmp_html.replace(`name="start_year"`, `name="start_year" value="`+ (moment(new Date(value.start_year)).format('MM/YYYY')) +`"`);
            tmp_html = tmp_html.replace(`name="end_year"`, `name="end_year" value="`+ (moment(new Date(value.end_year)).format('MM/YYYY')) +`"`);

            html.push(tmp_html);
        });
    } else {
        html.push(default_html);
    }
    
    el_list.html(html.join(''));

    activities_spare_time.addTags(data_activity_spare_time.split(','));
    media_or_book.addTags(data_media_or_book.split(','));
    SocialOtherRepeater();
}

// Form Social Other Activities
function formSocialOtherActivities() {
    activities_spare_time = new Tagify($('#activities_spare_time')[0], {
        originalInputValueFormat: valuesArr => valuesArr.map(item => item.value).join(',')
    })
    media_or_book = new Tagify($('#media_or_book')[0], {
        originalInputValueFormat: valuesArr => valuesArr.map(item => item.value).join(',')
    })

    // Form Validation
    $('#form-social-other-activities').validate({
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
                url: url_media_lokal + "/candidate-application-form/social-other-activities/update",
                data: formData,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (response.code == '200') {
                        getToast("", "Social & Other Activities has been Updated!", "Social & Other Activities has been Updated", "success");
                        tabUnlockNext('references', 9);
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
    $("#form-social-other-activities .form-control").on('change keyup', function(e) {
        $(this).valid();
    });

    socialOtherActivitiesReady = true;
}