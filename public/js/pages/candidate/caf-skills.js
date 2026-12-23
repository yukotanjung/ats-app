"use strict";

var tagify_other_skill = null
$(document).ready(function() {
    skills = true;
});

// Get Skills
function getSkills(data_language, data_skill) {
    // Foreign Languages
    let master_language = master_data.language || [];
    let language_ids = data_language.map(value => value.language_id);
    
    master_language.forEach((value, key) => {
        let selected = language_ids.includes(value.language_id) ? 'selected' : '';

        $("#foreign_languages").append("<option value="+ value.language_id +" "+ selected +">" + value.language_desc +"</option>");
    });

    // Other Skills
    data_skill = data_skill.map(value => value.skill);
    tagify_other_skill.addTags(data_skill);
}

// Form Skills
function formSkills() {
    // select2 multiple search adapter
    var Utils = $.fn.select2.amd.require('select2/utils');
    var Dropdown = $.fn.select2.amd.require('select2/dropdown');
    var DropdownSearch = $.fn.select2.amd.require('select2/dropdown/search');
    var CloseOnSelect = $.fn.select2.amd.require('select2/dropdown/closeOnSelect');
    var AttachBody = $.fn.select2.amd.require('select2/dropdown/attachBody');
    var dropdownAdapter = Utils.Decorate(Utils.Decorate(Utils.Decorate(Dropdown, DropdownSearch), CloseOnSelect), AttachBody);

    // foreign languages
    $('#foreign_languages').select2({ 
        width: '100%', 
        multiple: true,
        dropdownAdapter: dropdownAdapter,
        minimumResultsForSearch: 0,
        placeholder: function() {
            $(this).data('placeholder');
        }
    }).on('#foreign_languages select2:opening select2:closing', function (event) {
        var searchfield = $(this).parent().find('.select2-search__field');
        searchfield.prop('disabled', true);
    });

    // skills
    tagify_other_skill = new Tagify($('#other_skills')[0], {
        texts: { duplicate: "The skill is already in the list, please enter another skill" },
        originalInputValueFormat: valuesArr => valuesArr.map(item => item.value)
    });

    // Form Validation
    $('#form-skills').validate({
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
                url: url_media_lokal + "/candidate-application-form/skills/update",
                data: formData,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (response.code == '200') {
                        getToast("", "Skills has been Updated!", "Skills has been Updated", "success");
                        tabUnlockNext('employment-history', 5);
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
    $("#form-skills .form-control").on('change keyup', function(e) {
        $(this).valid();
    });

    skillsReady = true;
}