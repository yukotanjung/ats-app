"use strict";

var ReferencesRepeater = function() {
    var element = $('#references_repeater');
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
            if (key == 0) 
                initItem($(value), false);
            else 
                initItem($(value), true);
        })
    }, 200);

    function initItem(element, validate) {
        element.find('.phone').rules('add', { number: true, messages: { number: "Please input a valid number" } });

        if (validate) {
            // Validation
            element.find('.name').rules('add', { required: true, messages: { required: "Name is required" } });
            element.find('.address').rules('add', { required: true, messages: { required: "Address is required" } });
            element.find('.phone').rules('add', { required: true, messages: { required: "Phone is required" } });
            element.find('.company').rules('add', { required: true, messages: { required: "Company is required" } });
            element.find('.position').rules('add', { required: true, messages: { required: "Position is required" } });
            element.find('.relationship').rules('add', { required: true, messages: { required: "Relationship is required" } });
        }
        
        element.find('.form-control').trigger('change');
    }
}

$(document).ready(function() {
    references = true;
});

// Get References
function getReferences(data) {
    let el_list = $('#references_repeater [data-repeater-list="references_repeater"]')
    let default_html = el_list.html();
    let html = [];

    if (data.length > 0) {
        data.forEach(value => {
            let tmp_html  = default_html;

            tmp_html = tmp_html.replace(`name="name"`, `name="name" value="`+ value.ref_name +`"`);
            tmp_html = tmp_html.replace(`name="address"`, `name="address" value="`+ value.address +`"`);
            tmp_html = tmp_html.replace(`name="phone"`, `name="phone" value="`+ value.phone +`"`);
            tmp_html = tmp_html.replace(`name="company"`, `name="company" value="`+ value.company +`"`);
            tmp_html = tmp_html.replace(`name="position"`, `name="position" value="`+ value.position +`"`);
            tmp_html = tmp_html.replace(`name="relationship"`, `name="relationship" value="`+ value.relation +`"`);

            html.push(tmp_html);
        });
    } else {
        html.push(default_html);
    }
    
    el_list.html(html.join(''));

    ReferencesRepeater();
}

// Form Social Other Activities
function formReferences() {
    // Form Validation
    $('#form-references').validate({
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
                url: url_media_lokal + "/candidate-application-form/references/update",
                data: formData,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (response.code == '200') {
                        getToast("", "References has been Updated!", "References has been Updated", "success");

                        $('#modalSign').modal('toggle');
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
    $("#form-references .form-control").on('change keyup', function(e) {
        $(this).valid();
    });

    referencesReady = true;
}