"use strict";

var active_tab = [];
var getMaster = function(vid) {
    $.ajax({
        url: url_api + "/master/all-master-dynamic",
        type: "POST",
        data: {
            department: '1',
            job_level: '1',
            job_type: '1',
            city: '1',
            educ: '1',
            major: '1',
        },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $.each(response.data.department, function (key, value) {
                $("#form-vacancy-information [name=department_id]").append("<option value=" + value.department_id + ">" + value.department_desc + "</option>");
            });
            $.each(response.data.job_level, function (key, value) {
                $("#form-vacancy-information [name=job_level_id]").append("<option value=" + value.job_level_id + ">" + value.job_level_desc + "</option>");
            });
            $.each(response.data.job_type, function (key, value) {
                $("#form-vacancy-information [name=job_type_id]").append("<option value=" + value.job_type_id + ">" + value.job_type_desc + "</option>");
            });
            $.each(response.data.city, function (key, value) {
                $("#form-vacancy-information [name=city_id]").append("<option value=" + value.city_id + ">" + ucwords(value.city_name) + "</option>");
            });
            $.each(response.data.educ, function (key, value) {
                $("#form-requirements [name=educ_id]").append("<option value=" + value.educ_id + ">" + value.educ_desc + "</option>");
            });
            $.each(response.data.major, function (key, value) {
                $("#form-requirements [name=major_id]").append("<option value=" + value.major_id + ">" + value.major_name + "</option>");
            });

            formPreparations();
            getDetailJobMaster(vid);
        },
    });
};
var getDetailJobMaster = function(vid) {
    $.ajax({
        url: url_api + "/job/detail-job-master",
        type: "POST",
        data: { job_master_id: vid },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $('#form-vacancy-information [name=vacancy_name]').val(response.data.vacancy_name).trigger('change');
            $('#form-vacancy-information [name=department_id]').val(response.data.department_id).trigger('change');
            $('#form-vacancy-information [name=job_level_id]').val(response.data.job_level_id).trigger('change');
            $('#form-vacancy-information [name=job_type_id]').val(response.data.job_type_id).trigger('change');
            $('#form-vacancy-information [name=city_id]').val(response.data.city_id).trigger('change');
            $('#form-vacancy-information [name=location]').val(response.data.location).trigger('change');
            $('#form-requirements [name=gender]').val(response.data.gender).trigger('change');
            $('#form-requirements [name=min_age]').val(response.data.min_age).trigger('change');
            $('#form-requirements [name=max_age]').val(response.data.max_age).trigger('change');
            $('#form-requirements [name=educ_id]').val(response.data.educ_id).trigger('change');
            $('#form-requirements [name=major_id]').val(response.data.major_id).trigger('change');
            $('#form-requirements [name=min_exp]').val(response.data.min_exp).trigger('change');
            $('#form-requirements [name=responsibility]').summernote('code', response.data.responsibility);
            $('#form-requirements [name=other]').summernote('code', response.data.other);

            let vacancy_filter = response.data.vacancy_filter;
            if (vacancy_filter != null) {
                vacancy_filter = vacancy_filter.split(",");
                vacancy_filter.forEach(element => {
                    switch (element) {
                        case "gender": $("#f_gender").prop("checked", true).trigger('change'); break;
                        case "age": $("#f_age").prop("checked", true).trigger('change'); break;
                        case "major": $("#f_major_id").prop("checked", true).trigger('change'); break;
                        case "education": $("#f_educ_id").prop("checked", true).trigger('change'); break;
                        case "experience": $("#f_min_exp").prop("checked", true).trigger('change'); break;
                        default: break;
                    }
                });
            }

            if (response.data.hide_range_salary == 1) $("#hide_range_salary").prop("checked", true).trigger('change');
        },
    });
};

$(document).ready(function() {
    pageTools(url_media_lokal + "/job/master", [
        [url_media_lokal, "Dashboard"],
        [url_media_lokal + "/job/master", "Job Master"],
        ["#", "Job Master Form"],
    ]);

    var vid = decryptParameterURL(GetURLParameter('id'));
    vacancyForm(vid);
});

function vacancyForm(vid) {
    $('#form-vacancy-information').validate({
        ignore: [],
        rules: {
            department_id: { required: true },
            vacancy_name: { required: true },
            min_salary: {
                number: true,
                salaryLessThan: "#max_salary",
            },
            max_salary: {
                number: true,
                salaryGreaterThan: "#min_salary",
            },
        },
        messages: {
            department_id: { required: 'Department is required' },
            vacancy_name: { required: 'Position is required' },
            min_salary: {
                required: "Minimum salary is required",
                number: "Please enter a valid number",
                salaryLessThan: "Min Salary must be less than Max Salary",
            },
            max_salary: {
                required: "Maximum salary is required",
                number: "Please enter a valid number",
                salaryGreaterThan: "Max Salary must be greater than Min Salary",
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

            tabUnlockNext('requirements', 1);
        }
    });

    $('#form-requirements').validate({
        ignore: [],
        rules: {
            min_age: {
                number: true,
                min: 17,
                max: 80,
                lessThan: '#max_age'
            },
            max_age: {
                number: true,
                min: 17,
                max: 80,
                greaterThan: '#min_age'
            },
            min_exp: {
                number: true,
                min: 0
            },
            responsibility: { required: true },
            other: { required: true },
        },
        messages: {
            gender: "Gender is required",
            min_age: {
                required: "Minimum Age is required",
                number: "Please enter a valid number",
                min: "Minimum Age is 17 years",
                max: "Maximum Age is 80 years",
                lessThan: "Min age must be less than max age"
            },
            max_age: {
                required: "Maximum Age is required",
                number: "Please enter a valid number",
                min: "Minimum Age is 17 years",
                max: "Maximum Age is 80 years",
                greaterThan: "Max age must be greater than min age"
            },
            educ_id: "Education is required",
            major_id: "Major is required",
            min_exp: {
                required: "Pengalaman is required",
                number: "Please enter a valid number",
                min: "Minimum Experience is 0 year"
            },
            responsibility: { required: "Responsibility is required" },
            other: { required: "Qualification is required" },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            if (!$('#form-vacancy-information').valid()) {
                tabFocusInvalid('vacancy-information')
            } else {
                let vacancy = $('#form-vacancy-information, #form-requirements').serializeArray();

                vacancy.push({
                        name: "job_master_id",
                        value: decryptParameterURL(GetURLParameter('id'))
                    },
                );

                $('#form-requirements').find('[type=submit]').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                $.ajax({
                    method: 'POST',
                    url: url_media_lokal + '/job/master/update',
                    data: vacancy,
                    dataType: 'JSON',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        if (response.meta.code == "200") {
                            getToast("job-green", "Your Job Master has been updated!", $('input[name=vacancy_name]').val() + " is updated", "success")

                            var url = url_media_lokal + '/job/master';
                            switchPage('Add New Submenu', url);
                        } else {
                            errorSwal(response.meta);
                        }
                    },
                    error: function() {
                        errorSwal();
                    }
                }).always(function() {
                    $('#form-requirements').find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
                })
            }
        }
    });

    $("#form-vacancy-information .form-control, #form-requirements .form-control, #form-requirements .form-control-checkbox").on('change keyup', function(e) {
        if ($(e.target).is("#min_age")) {
            let el_max = $("#max_age");

            if(this.value && el_max.val()) {
                $(this).rules("add", { lessThan: "#max_age" })
            } else {
                $(this).rules("remove", "lessThan")
            }

            el_max.valid();
        }
        else if ($(e.target).is("#max_age")) {
            let el_min = $("#min_age");

            if(this.value && el_min.val()) {
                $(this).rules("add", {greaterThan: "#min_age" })
            } else {
                $(this).rules("remove", "greaterThan")
            }

            el_min.valid();
        }
        else if ($(e.target).is("#min_salary")) $("#max_salary").valid();
        else if ($(e.target).is("#max_salary")) $("#min_salary").valid();
        else if ($(e.target).is("#f_gender")) {
            let el = $('#form-requirements [name=gender]');
            if(this.checked) {
                if (el.val() == 'All') {
                    el.val(null).change();
                }

                el.find('option[value="All"]').attr('disabled', true);
                el.closest('.form-group').find('label').eq(0).append('<span class="text-color-primary-red">*</span>')
                el.rules("add", { required: true })
            } else {
                el.find('option[value="All"]').attr('disabled', false);
                el.closest('.form-group').find('label').eq(0).find('span').remove()
                el.rules("remove", "required")
                el.closest(".form-group").find(".form-text").html("");
            }

            el.valid();
        } else if ($(e.target).is("#f_age")) {
            let el_min = $("#form-requirements [name=min_age]");
            let el_max = $("#form-requirements [name=max_age]");

            if(this.checked) {
                el_min.closest('.col-12.form-group').find('label').eq(0).append('<span class="text-color-primary-red">*</span>')
                el_min.rules("add", { required: true })
                el_max.rules("add", { required: true })
            } else {
                el_min.closest('.col-12.form-group').find('label').eq(0).find('span').remove()
                el_min.rules("remove", "required");
                el_min.closest(".form-group").find(".form-text").html("");
                el_max.rules("remove", "required");
                el_max.closest(".form-group").find(".form-text").html("");
            }

            el_min.valid();
            el_max.valid();
        } else if ($(e.target).is("#f_major_code")) {
            let el = $('#form-requirements [name="major_code[]"]');

            if(this.checked) {
                el.closest('.form-group').find('label').eq(0).append('<span class="text-color-primary-red">*</span>')
                el.rules("add", { required: true })
            } else {
                el.closest('.form-group').find('label').eq(0).find('span').remove()
                el.rules("remove", "required")
                el.closest(".form-group").find(".form-text").html("");
            }

            el.valid();
        } else if ($(e.target).is("#f_educ_code")) {
            let el = $('#form-requirements [name=educ_code]');

            if(this.checked) {
                el.closest('.form-group').find('label').eq(0).append('<span class="text-color-primary-red">*</span>')
                el.rules("add", { required: true })
            } else {
                el.closest('.form-group').find('label').eq(0).find('span').remove()
                el.rules("remove", "required")
                el.closest(".form-group").find(".form-text").html("");
            }

            el.valid();
        } else if ($(e.target).is("#f_min_exp")) {
            let el = $('#form-requirements [name=min_exp]');

            if(this.checked) {
                el.closest('.form-group').find('label').eq(0).append('<span class="text-color-primary-red">*</span>')
                el.rules("add", { required: true })
            } else {
                el.closest('.form-group').find('label').eq(0).find('span').remove()
                el.rules("remove", "required")
                el.closest(".form-group").find(".form-text").html("");
            }

            el.valid();
        } else if ($(e.target).is("#f_gpa")) {
            let el = $('#form-requirements [name=gpa]');

            if(this.checked) {
                el.closest('.form-group').find('label').eq(0).append('<span class="text-color-primary-red">*</span>')
                el.rules("add", { required: true })
            } else {
                el.closest('.form-group').find('label').eq(0).find('span').remove()
                el.rules("remove", "required")
                el.closest(".form-group").find(".form-text").html("");
            }

            el.valid();
        }

        $(this).valid();
    })

    getMaster(vid);
}

function formPreparations() {
    tabSwitcher(["vacancy-information-tab", "requirements-tab"], "first true");
    formatCurrency();

    // select2
    var Utils = $.fn.select2.amd.require('select2/utils');
    var Dropdown = $.fn.select2.amd.require('select2/dropdown');
    var DropdownSearch = $.fn.select2.amd.require('select2/dropdown/search');
    var CloseOnSelect = $.fn.select2.amd.require('select2/dropdown/closeOnSelect');
    var AttachBody = $.fn.select2.amd.require('select2/dropdown/attachBody');
    var dropdownAdapter = Utils.Decorate(Utils.Decorate(Utils.Decorate(Dropdown, DropdownSearch), CloseOnSelect), AttachBody);
    $('#form-vacancy-information .select2, #form-requirements .select2').not('.select2-multiple').select2({width: '100%', allowClear: true});
    $('#form-vacancy-information .select2-multiple, #form-requirements .select2-multiple').select2({
        // multiple: true,
        width: '100%',
        dropdownAdapter: dropdownAdapter,
        minimumResultsForSearch: 0,
        placeholder: function(){
            $(this).data('placeholder');
        }
    }).on('#form-requirements .select2-multiple select2:opening select2:closing', function (event) {
        var searchfield = $(this).parent().find('.select2-search__field');
        searchfield.prop('disabled', true);
    });
    $('.select2-container--default .select2-selection--multiple').css('min-height', '40px');
    $('.select2-container--default .select2-selection--multiple').css('cursor', 'pointer');
    $("#sortable").sortable({
        items: ".cb-drag",
        handle: ".drag-button"
    });
    $('#form-vacancy-information [name=placement_date]').datepicker({
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        },
        format: "dd/mm/yyyy",
        autoclose: true,
    });
    $("#form-vacancy-information [name=placement_date]").mask('00/00/0000');

    $('#form-requirements .summernote').summernote(snOptions);
    $('#form-vacancy-information, #form-requirements').find('input[type=text]').attr('autocomplete', 'nope');
    // onChangeDirectory();
}
