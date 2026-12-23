"use strict";

var FamilyRepeater = function() {
    var element = $('#family_details_repeater');
    element.repeater({
        initEmpty: false,
        isFirstItemUndeletable: true,

        show: function() {
            $(this).slideDown();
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
        // console.log(element);
        element.find('.select2').select2({ width: '100%' });
        element.find('.tmp_birth_date').datepicker({
            rtl: KTUtil.isRTL(),
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows,
            endDate: new Date(),
            format: 'dd/mm/yyyy',
            autoclose: true,
        }).on("changeDate", function(e) {
            let date = moment(new Date(e.date)).format('YYYY-MM-DD');
            element.find('.birth_date').val(date);
        });
        
        var master_educ = master_data.educ || [];
        master_educ.forEach(value => {
            $(".education").append("<option value="+ value.educ_id +">" + value.educ_desc +"</option>");
        });

        element.find('.education').val(function() { 
            return getSelectbyDataText(this) 
        });
        element.find('.gender').val(function() { 
            return getSelectbyDataValue(this) 
        });
        element.find('.relationship').val(function() { 
            return getSelectbyDataText(this) 
        });

        // Validation
        element.find('.name').rules('add', { required: true, messages: { required: "Name is required" } });
        element.find('.education').rules('add', { required: true, messages: { required: "Education is required" } });
        element.find('.gender').rules('add', { required: true, messages: { required: "Gender is required" } });
        element.find('.birth_place').rules('add', { required: true, messages: { required: "Birth Place is required" } });
        element.find('.birth_date').rules('add', { required: true, messages: { required: "Birth Date is required" } });
        element.find('.relationship').rules('add', { required: true, messages: { required: "Relationship is required" } });
        
        element.find('.form-control').trigger('change');
    }
}

$(document).ready(function() {
    familyDetails = true;
});

// Get Family Details
function getFamilyDetails(data) {
    let el_list = $('#family_details_repeater [data-repeater-list="family_details_repeater"]')
    let default_html = el_list.html();
    let html = [];

    if (data.length > 0) {
        data.forEach(value => {
            let tmp_html  = default_html;

            tmp_html = tmp_html.replace(`name="name"`, `name="name" value="`+ value.name +`"`);
            tmp_html = tmp_html.replace(`name="education"`, `name="education" data-text="`+ value.educ_desc +`"`);
            tmp_html = tmp_html.replace(`name="gender"`, `name="gender" data-value="`+ value.gender +`"`);
            tmp_html = tmp_html.replace(`name="occupation"`, `name="occupation" value="`+ value.occupation +`"`);
            tmp_html = tmp_html.replace(`name="company"`, `name="company" value="`+ value.company +`"`);
            tmp_html = tmp_html.replace(`name="birth_place"`, `name="birth_place" value="`+ value.pob +`"`);
            tmp_html = tmp_html.replace(`name="tmp_birth_date"`, `name="tmp_birth_date" value="`+ (moment(new Date(value.dob)).format("DD/MM/YYYY")) +`"`);
            tmp_html = tmp_html.replace(`name="birth_date"`, `name="birth_date" value="`+ value.dob +`"`);
            tmp_html = tmp_html.replace(`name="relationship"`, `name="relationship" data-text="`+ value.relationship_desc +`"`);

            html.push(tmp_html);
        });
    } else {
        html.push(default_html);
    }
    
    el_list.html(html.join(''));
    FamilyRepeater();
}

// Form Family Details
function formFamilyDetails() {
    // Form Validation
    $('#form-family-details').validate({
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
                url: url_media_lokal + "/candidate-application-form/family-details/update",
                data: formData,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (response.code == '200') {
                        getToast("", "Family Details has been Updated!", "Family Details has been Updated", "success");
                        tabUnlockNext('education-background-details', 2);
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
    $("#form-family-details .form-control").on('change keyup', function(e) {
        $(this).valid();
    })

    familyDetailsReady = true;
}/* Calling the function getFamilyDetails. */
