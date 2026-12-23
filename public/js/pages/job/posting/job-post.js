"use strict";

var active_tab = [];
// var getJobMaster = function() {
//     let mika_type_id = $('#mikaType').val();
//     $("#form-vacancy-information [name=product_id]").empty();
//     $("#form-vacancy-information [name=product_id]").append("<option></option>");
//     $.ajax({
//         url: url_api_mika + "/master/job-master",
//         type: "POST",
//         data: { mika_type_id: mika_type_id },
//         beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
//         success: function(response) {
//             $.each(response.data, function (key, value) {
//                 $("#form-vacancy-information [name=product_id]").append("<option value=" + value.job_master_id + ">" + value.position_rms + "</option>");
//             });

//             $("#form-vacancy-information [name=product_id]").select2({
//                 width: '100%'
//             });
//         }
//     });
// }
var arr_directorate = [];
var getMaster = function() {
    $.ajax({
        url: url_api + "/master/all-master-dynamic",
        type: "POST",
        data: {
            department: '1',
            sub_department: '1',
            job_level: '1',
            job_type: '1',
            city: '1',
            reason_request: '1',
            educ: '1',
            major: '1',
        },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $.each(response.data.department, function (key, value) {
                $("#form-vacancy-information [name=department_id]").append("<option value=" + value.department_id + ">" + value.department_desc + "</option>");
            });
            $.each(response.data.sub_department, function (key, value) {
                $("#form-vacancy-information [name=sub_department_id]").append("<option value=" + value.sub_department_id + ">" + value.sub_department + "</option>");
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
            $.each(response.data.reason_request, function (key, value) {
                $("#form-vacancy-information [name=reason_request]").append("<option value=" + value.reason_id + ">" + value.reason + "</option>");
            });
            $.each(response.data.educ, function (key, value) {
                $("#form-requirements [name=educ_id]").append("<option value=" + value.educ_id + ">" + value.educ_desc + "</option>");
            });
            $.each(response.data.major, function (key, value) {
                $("#form-requirements [name=major_id]").append("<option value=" + value.major_id + ">" + value.major_name + "</option>");
            });

            formPreparations();
        },
    });
};

$(document).ready(function() {
    pageTools(url_media_lokal + '/job/management', [
        [url_media_lokal, 'Dashboard'],
        [url_media_lokal + '/job/management', 'Job Management'],
        ['#', 'Job Posting'],
    ]);

    getMaster();
    // getJobMaster();
});

function vacancyForm() {
    $('#form-vacancy-information').validate({
        ignore: [],
        rules: {
            department_id: { required: true },
            sub_department_id: { required: true },
            vacancy_name: { required: true },
            job_level_id: { required: true },
            job_type_id: { required: true },
            city_id: { required: true },
            reason_request: { required: true },
            replacement_name: { required: true },
            placement_date: {
                required: true,
                validDate: 'DD/MM/YYYY'
            },
            total_vacan: {
                required: true,
                number: true
            },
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
            sub_department_id: { required: 'Division is required' },
            vacancy_name: { required: 'Position is required' },
            job_level_id: { required: 'Level is required' },
            job_type_id: { required: 'Status is required' },
            city_id: { required: 'Location is required' },
            reason_request: { required: 'Reason Request is required' },
            replacement_name: { required: 'Replacement Name is required' },
            placement_date: { required: "Placement Date is required" },
            total_vacan: {
                required: "Number of Employee Needed is required",
                number: "Please enter a valid number",
            },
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
    });

    $("#form-requirements button[type=submit]").click(function(e) {
        e.preventDefault();

        if ($('#form-requirements').valid()) {
            if (!$('#form-vacancy-information').valid()) {
                tabFocusInvalid('vacancy-information')
            } else {
                let vacancy = $('#form-vacancy-information, #form-requirements').serializeArray();
                let el_id   = $(this).attr('id');
                let flag    = (el_id == 'postingSubmit') ? 1 : 9; // 1 = post, 9 = draft

                vacancy.push({
                    name: "flag",
                    value: flag
                });

                $('#form-requirements').find('[type=submit]').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                $.ajax({
                    method: 'POST',
                    url: url_media_lokal + '/job/posting/controller',
                    data: vacancy,
                    dataType: 'JSON',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        if (response.meta.code == "200") {
                            let pos = $('#form-vacancy-information [name=vacancy_name]').val()

                            if (flag == 1) getToast("job-green", "Your Job has been Posted!", pos + " is now active", "success")
                            else getToast("job-green", "Your Job has been Drafted!", "You can edit your vacancy later", "success")

                            var url = url_media_lokal + '/job/management?v_name=' + encodeURIComponent(pos);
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
        } else {
            $('#form-requirements').validate().focusInvalid();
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

    formPreparations();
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
        multiple: true,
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
    onChangeDirectory();
}

function onChangeDirectory() {
    // $.ajax({
    //     url: url_api_mika + "/master/department-by-directorate",
    //     type: "POST",
    //     beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
    //     success: function(response) {
    //         $.each(response.data, function (key, value) {
    //             $("#form-vacancy-information [name=department_id]").append(`<option value="` + value.department_id + `" `+ (response.data.length == 1 ? 'selected' : '') +`>` + value.department_desc + `</option>`);
    //         });
    //         $("#form-vacancy-information [name=department_id]").change();
    //     }
    // }).always(function() {
    //     spinnerSelect2("remove", "department_id");
    // });

    // $.ajax({
    //     url: url_api_mika + "/master/division-by-department",
    //     type: "POST",
    //     beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
    //     success: function(response) {
    //         $.each(response.data, function (key, value) {
    //             $("#form-vacancy-information [name=division_id]").append(`<option value="` + value.division_id + `" `+ (response.data.length == 1 ? 'selected' : '') +`>` + value.division_desc + `</option>`);
    //         });
    //         $("#form-vacancy-information [name=division_id]").change();
    //     }
    // }).always(function() {
    //     spinnerSelect2("remove", "division_id");
    // });

    // $.ajax({
    //     url: url_api_mika + "/master/section-by-division",
    //     type: "POST",
    //     beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
    //     success: function(response) {
    //         $.each(response.data, function (key, value) {
    //             $("#form-vacancy-information [name=section_id]").append(`<option value="` + value.section_id + `"  `+ (response.data.length == 1 ? 'selected' : '') +`>` + value.section_desc + `</option>`);
    //         });
    //         $("#form-vacancy-information [name=section_id]").change();
    //     }
    // }).always(function() {
    //     spinnerSelect2("remove", "section_id");
    // });

    // $.ajax({
    //     url: url_api_mika + "/master/job-master",
    //     type: "POST",
    //     beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
    //     success: function(response) {
    //         $.each(response.data, function (key, value) {
    //             $("#form-vacancy-information [name=product_id]").append(`<option value="` + value.job_master_id + `"  `+ (response.data.length == 1 ? 'selected' : '') +`>` + value.position_rms + `</option>`);
    //         });
    //         $("#form-vacancy-information [name=product_id]").change();
    //     }
    // }).always(function() {
    //     spinnerSelect2("remove", "product_id");
    // });

    $.ajax({
        url: url_api_mika + "/master/job-master",
        type: "POST",
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $.each(response.data, function (key, value) {
                $("#form-vacancy-information [name=product_id]").append(`<option value="` + value.job_master_id + `"  `+ (response.data.length == 1 ? 'selected' : '') +`>` + value.position_rms + `</option>`);
            });
            $("#form-vacancy-information [name=product_id]").change();
        }
    }).always(function() {
        spinnerSelect2("remove", "product_id");
    });

    // // Mika Type
    // $("#form-vacancy-information [name=mika_type_id]").on('change', function() {
    //     spinnerSelect2("add", "directorate_id");
    //     $("#form-vacancy-information [name=directorate_id]").val(null).change();
    //     $("#form-vacancy-information [name=department_id]").val(null).change();
    //     $("#form-vacancy-information [name=division_id]").val(null).change();
    //     $("#form-vacancy-information [name=section_id]").val(null).change();
    //     $('#form-vacancy-information [name=product_id]').val(null).change();

    //     if (this.value == '2') {
    //         $('.corporate').hide();
    //         $('.hospital').show();
    //         $('.corporate:hidden .form-control').each((index, element) => {
    //             $(element).rules('remove', 'required');
    //         });

    //         $("#form-vacancy-information [name=directorate_id]").html('<option></option><option value="0" selected>-</option>');
    //         $("#form-vacancy-information [name=directorate_id]").trigger('change');
    //     } else {
    //         $('.hospital').hide();
    //         $('.corporate').show();
    //         $('.hospital:hidden .form-control').each((index, element) => {
    //             $(element).rules('remove', 'required');
    //         });

    //         $("#form-vacancy-information [name=directorate_id]").html('<option></option>');
    //         $.each(arr_directorate, function (key, value) {
    //             $("#form-vacancy-information [name=directorate_id]").append("<option value=" + value.directorate_id + ">" + value.directorate_desc + "</option>");
    //         });
    //     }
    //     spinnerSelect2("remove", "directorate_id");
    // });

    // // Directorate
    // $("#form-vacancy-information [name=directorate_id]").on('change', function() {
    //     spinnerSelect2("add", "department_id");
    //     $("#form-vacancy-information [name=department_id]").html('<option></option>');

    //     let val = this.value;
    //     if (val != null && val != '') {
    //         $.ajax({
    //             url: url_api_mika + "/master/department-by-directorate",
    //             type: "POST",
    //             data: {
    //                 mika_type_id: $("#form-vacancy-information [name=mika_type_id]").val(),
    //                 directorate_id: val
    //             },
    //             beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
    //             success: function(response) {
    //                 $.each(response.data, function (key, value) {
    //                     $("#form-vacancy-information [name=department_id]").append(`<option value="` + value.department_id + `" `+ (response.data.length == 1 ? 'selected' : '') +`>` + value.department_desc + `</option>`);
    //                 });
    //                 $("#form-vacancy-information [name=department_id]").change();
    //             }
    //         }).always(function() {
    //             spinnerSelect2("remove", "department_id");
    //         });
    //     } else {
    //         spinnerSelect2("remove", "department_id");
    //     }
    // });

    // // Department
    // $("#form-vacancy-information [name=department_id]").on('change', function() {
    //     spinnerSelect2("add", "division_id");
    //     $("#form-vacancy-information [name=division_id]").html('<option></option>');

    //     let val = this.value;
    //     if (val != null && val != '') {
    //         $.ajax({
    //             url: url_api_mika + "/master/division-by-department",
    //             type: "POST",
    //             data: {
    //                 mika_type_id: $("#form-vacancy-information [name=mika_type_id]").val(),
    //                 department_id: val
    //             },
    //             beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
    //             success: function(response) {
    //                 $.each(response.data, function (key, value) {
    //                     $("#form-vacancy-information [name=division_id]").append(`<option value="` + value.division_id + `" `+ (response.data.length == 1 ? 'selected' : '') +`>` + value.division_desc + `</option>`);
    //                 });
    //                 $("#form-vacancy-information [name=division_id]").change();
    //             }
    //         }).always(function() {
    //             spinnerSelect2("remove", "division_id");
    //         });
    //     } else {
    //         spinnerSelect2("remove", "division_id");
    //     }
    // });

    // // Division
    // $("#form-vacancy-information [name=division_id]").on('change', function() {
    //     spinnerSelect2("add", "section_id");
    //     $("#form-vacancy-information [name=section_id]").html("<option></option>");

    //     let val = this.value;
    //     if (val != null && val != '') {
    //         $.ajax({
    //             url: url_api_mika + "/master/section-by-division",
    //             type: "POST",
    //             data: { division_id: val },
    //             beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
    //             success: function(response) {
    //                 $.each(response.data, function (key, value) {
    //                     $("#form-vacancy-information [name=section_id]").append(`<option value="` + value.section_id + `"  `+ (response.data.length == 1 ? 'selected' : '') +`>` + value.section_desc + `</option>`);
    //                 });
    //                 $("#form-vacancy-information [name=section_id]").change();
    //             }
    //         }).always(function() {
    //             spinnerSelect2("remove", "section_id");
    //         });
    //     } else {
    //         spinnerSelect2("remove", "section_id");
    //     }
    // });

    // // Section
    // $("#form-vacancy-information [name=section_id]").on('change', function() {
    //     spinnerSelect2("add", "product_id");
    //     $("#form-vacancy-information [name=product_id]").html("<option></option>");

    //     let val = this.value;
    //     if (val != null && val != '') {
    //         $.ajax({
    //             url: url_api_mika + "/master/job-master",
    //             type: "POST",
    //             data: {
    //                 mika_type_id: $('#form-vacancy-information [name=mika_type_id]').val(),
    //                 directorate_id: $('#form-vacancy-information [name=directorate_id]').val(),
    //                 department_id: $('#form-vacancy-information [name=department_id]').val(),
    //                 division_id: $('#form-vacancy-information [name=division_id]').val(),
    //                 section_id: this.value
    //             },
    //             beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
    //             success: function(response) {
    //                 $.each(response.data, function (key, value) {
    //                     $("#form-vacancy-information [name=product_id]").append(`<option value="` + value.job_master_id + `"  `+ (response.data.length == 1 ? 'selected' : '') +`>` + value.position_rms + `</option>`);
    //                 });
    //                 $("#form-vacancy-information [name=product_id]").change();
    //             }
    //         }).always(function() {
    //             spinnerSelect2("remove", "product_id");
    //         });
    //     } else {
    //         spinnerSelect2("remove", "product_id");
    //     }
    // });

    // Position
    $("#form-vacancy-information [name=product_id]").on('change', function() {
        $('#form-requirements [name=responsibility]').summernote('code', null);
        $('#form-requirements [name=responsibility]').trigger('change');
        $('#form-requirements [name=other]').summernote('code', null);
        $('#form-requirements [name=other]').trigger('change');
        $('#form-vacancy-information').find(`
            [name=position],
            [name=vacancy_name],
            [name=job_func_desc],
            [name=job_func_id],
            [name=job_type_id],
            [name=job_kind_id],
            [name=duration],
            [name=total_vacan],
            [name=min_salary],
            [name=max_salary]`).val(null).change();
        $('#form-vacancy-information [name="recruitment_process[]"]').prop("checked", false);
        $('#form-requirements').trigger('reset');
        $('#form-requirements [type=checkbox]').trigger('change');
        $("#sortable").sortable('cancel');

        let product_id = this.value;
        if (product_id) {
            $.ajax({
                url: url_api_mika + "/master/job-master-detail",
                type: "POST",
                data: { job_master_id: product_id },
                beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                success: function(response) {
                    $('#form-vacancy-information [name=mika_type_id]').val(response.data.mika_type_id).trigger('change');
                    // $('#form-vacancy-information [name=directorate_desc]').val(response.data.directorate_desc).trigger('change');
                    $('#form-vacancy-information [name=directorate_id]').val(response.data.directorate_id).trigger('change');
                    // $('#form-vacancy-information [name=department_desc]').val(response.data.department_desc).trigger('change');
                    $('#form-vacancy-information [name=department_id]').val(response.data.department_id).trigger('change');
                    // $('#form-vacancy-information [name=division_desc]').val(response.data.division_desc).trigger('change');
                    $('#form-vacancy-information [name=division_id]').val(response.data.division_id).trigger('change');
                    // $('#form-vacancy-information [name=section_desc]').val(response.data.section_desc).trigger('change');
                    $('#form-vacancy-information [name=section_id]').val(response.data.section_id).trigger('change');
                    // $('#form-vacancy-information [name=position_desc]').val(response.data.position).trigger('change');
                    // $('#form-vacancy-information [name=vacancy_name_desc]').val(response.data.position_rms).trigger('change');
                    $('#form-vacancy-information [name=position]').val('-').trigger('change');
                    $('#form-vacancy-information [name=vacancy_name]').val(response.data.position_rms).trigger('change');
                    $('#form-vacancy-information [name=job_func_desc]').val(response.data.job_func_desc).trigger('change');
                    $('#form-vacancy-information [name=job_func_id]').val(response.data.job_func_id).trigger('change');
                    $('#form-vacancy-information [name=job_type_id]').val(response.data.job_type_id).trigger('change');
                    $('#form-vacancy-information [name=job_kind_id]').val(response.data.job_kind_id).trigger('change');
                    $('#form-vacancy-information [name=duration]').val(response.data.duration).trigger('change');
                    $('#form-vacancy-information [name=total_vacan]').val(response.data.total_vacan).trigger('change');
                    $('#form-vacancy-information [name=min_salary]').val(response.data.min_salary).trigger('change');
                    $('#form-vacancy-information [name=max_salary]').val(response.data.max_salary).trigger('change');
                    $('#form-vacancy-information [name=reason_request]').val(response.data.reason_request).trigger('change');
                    $('#form-requirements [name=gender]').val(response.data.gender).trigger('change');
                    $('#form-requirements [name=min_age]').val(response.data.min_age).trigger('change');
                    $('#form-requirements [name=max_age]').val(response.data.max_age).trigger('change');
                    $('#form-requirements [name=educ_code]').val(response.data.educ_code).trigger('change');
                    $('#form-requirements [name=min_exp]').val(response.data.min_exp).trigger('change');
                    $('#form-requirements [name=gpa]').val(response.data.gpa).trigger('change');
                    $('#form-requirements [name=is_blind]').val(response.data.is_blind).trigger('change');
                    $('#form-requirements [name=is_str_active]').val(response.data.is_str_active).trigger('change');
                    $('#form-requirements [name=responsibility]').summernote('code', response.data.responsibility);
                    $('#form-requirements [name=responsibility]').trigger('change');
                    $('#form-requirements [name=other]').summernote('code', response.data.other);
                    $('#form-requirements [name=other]').trigger('change');

                    let major_code = response.data.major_code || '-';
                    $('#form-requirements [name="major_code[]"]').val(major_code.split(',')).trigger('change');

                    let recruitment_process = response.data.recruitment_process;
                    if (Object.keys(recruitment_process).length > 0) {
                        recruitment_process.forEach(element => {
                            $("#recruitment_process_" + element.flow_id).prop("checked", true).trigger('change');
                        });
                    }

                    let vacancy_filter = response.data.vacancy_filter;
                    if (vacancy_filter != null) {
                        vacancy_filter = vacancy_filter.split(",");
                        vacancy_filter.forEach(element => {
                            switch (element) {
                                case "gender": $("#f_gender").prop("checked", true).trigger('change'); break;
                                case "age": $("#f_age").prop("checked", true).trigger('change'); break;
                                case "major": $("#f_major_code").prop("checked", true).trigger('change'); break;
                                case "education": $("#f_educ_code").prop("checked", true).trigger('change'); break;
                                case "experience": $("#f_min_exp").prop("checked", true).trigger('change'); break;
                                case "gpa": $("#f_gpa").prop("checked", true).trigger('change'); break;
                                default: break;
                            }
                        });
                    }

                    if (response.data.hide_range_salary == 1) $("#hide_range_salary").prop("checked", true).trigger('change');
                    if (response.data.is_blind == 1) $("#is_blind").prop("checked", true).trigger('change');
                    if (response.data.is_str_active == 1) $("#is_str_active").prop("checked", true).trigger('change');
                    if (response.data.is_brevet == 1) $("#is_brevet").prop("checked", true).trigger('change');
                    if (response.data.is_btcls == 1) $("#is_btcls").prop("checked", true).trigger('change');
                    if (response.data.is_ppgdon == 1) $("#is_ppgdon").prop("checked", true).trigger('change');
                    if (response.data.is_iso == 1) $("#is_iso").prop("checked", true).trigger('change');
                    if (response.data.is_cert == 1) $("#is_cert").prop("checked", true).trigger('change');

                    formatCurrency();
                },
            });
        }
    })
}
