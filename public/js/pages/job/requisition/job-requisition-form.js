"use strict";
var active_tab = [];
var arr_approval = [];

var getMaster = function() {
    $.ajax({
        url: url_api + "/master/all-master-dynamic",
        type: "POST",
        data: {
            department: '1',
            // sub_department: '1',
            job_level: '1',
            job_type: '1',
            city: '1',
            reason_request: '1',
            educ: '1',
            major: '1',
            approval: '1',
            job_master: '1',
        },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $.each(response.data.job_master, function (key, value) {
                $("#form-vacancy-information [name=vacancy_name]").append("<option value='" + value.vacancy_name + "' data-id='" + value.job_master_id + "'>" + value.vacancy_name + "</option>");
            });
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
            $.each(response.data.reason_request, function (key, value) {
                $("#form-vacancy-information [name=reason_request]").append("<option value=" + value.reason_id + ">" + value.reason + "</option>");
            });
            $.each(response.data.educ, function (key, value) {
                $("#form-requirements [name=educ_id]").append("<option value=" + value.educ_id + ">" + value.educ_desc + "</option>");
            });
            $.each(response.data.major, function (key, value) {
                $("#form-requirements [name=major_id]").append("<option value=" + value.major_id + ">" + value.major_name + "</option>");
            });
            $.each(response.data.approval, function (key, value) {
                $("#form-approval [name=assign_to]").append("<option value='" + value.id_user + "'>" + value.name + " [" + value.email_user + "]</option>");
            });
            $.each(response.data.approval, function (key, value) {
                $(".approval").append("<option value='" + value.id_user + "," + value.department_id + "'>" + value.name + " [" + value.email_user + "]</option>");
            });
            $(".approval").trigger("change")
            arr_approval = response.data.approval

            formPreparations();
        },
    });
};

$(document).ready(function() {
    pageTools(url_media_lokal + "/fptk/management", [
        [url_media_lokal, "Dashboard"],
        [url_media_lokal + "/job/requisition/list", "FPK Management"],
        ["#", "FPK Form"],
    ]);

    vacancyForm();
    approvalRepeater();

    $("#form-vacancy-information [name=job_level_id]").change(function(){
        let job_level_id = $("#job_level_id").val() == "" ? 0 : $("#job_level_id").val()

        $.ajax({
            method: 'GET',
            dataType : "json",
            url: url_media_lokal + '/master/show-level/' + job_level_id,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {

                let sla_date = response.sla_date == null ? 0 : response.sla_date
                $('#form-vacancy-information [name=placement_date]').val('');
                $('#form-vacancy-information [name=placement_date]').datepicker('destroy');
                var date_sla = new Date();
                date_sla.setDate(date_sla.getDate() + sla_date);
                var formattedDate = date_sla.toLocaleDateString('en-GB');
                $('#form-vacancy-information [name=placement_date]').val(formattedDate);
                $('#form-vacancy-information [name=placement_date]').datepicker({
                    todayHighlight: true,
                    orientation: "bottom left",
                    startDate: date_sla,
                    templates: {
                        leftArrow: '<i class="la la-angle-left"></i>',
                        rightArrow: '<i class="la la-angle-right"></i>'
                    },
                    format: "dd/mm/yyyy",
                    autoclose: true,
                });
            },
            error: function() {

            }
        })
    })
});

function vacancyForm() {
    $('#form-vacancy-information').validate({
        ignore: [],
        rules: {
            vacancy_name: { required: true },
            department_id: { required: true },
            job_level_id: { required: true },
            job_type_id: { required: true },
            city_id: { required: true },
            location: { required: true },
            reason_request: { required: true },
            replacement_name: {
                required: function(element) {
                    return $('#reason_request').val() != 1 && $('#reason_request').val() != 4 && $('#reason_request').val() != '';
                }
            },
            placement_date: {
                required: true,
                validDate: 'DD/MM/YYYY'
            },
            total_vacan: {
                required: true,
                number: true
            },
            total_subordinate: {
                required: false,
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
            assign_to: { required: true },
        },
        messages: {
            department_id: { required: 'Department is required' },
            sub_department_id: { required: 'Division is required' },
            vacancy_name: { required: 'Position is required' },
            job_level_id: { required: 'Level is required' },
            job_type_id: { required: 'Status is required' },
            location: { required: 'Location is required' },
            city_id: { required: 'City is required' },
            reason_request: { required: 'Reason Request is required' },
            replacement_name: { required: 'Replacement Name is required' },
            placement_date: { required: "Placement Date is required" },
            total_vacan: {
                required: "Number of Request is required",
                number: "Please enter a valid number",
            },
            total_subordinate: {
                required: "Number of Subordinate is required",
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
            assign_to: { required: 'User assign is required' },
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

            tabUnlockNext('approval', 2);

            // if (!$('#form-vacancy-information').valid()) {
            //     tabFocusInvalid('vacancy-information')
            // } else {
            //     let vacancy = $('#form-vacancy-information, #form-requirements').serializeArray();

            //     vacancy.push({
            //             name: "flag",
            //             value: 6
            //         },
            //     );

            //     $('#form-requirements').find('[type=submit]').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            //     $.ajax({
            //         method: 'POST',
            //         url: url_media_lokal + '/job/requisition/submit',
            //         data: vacancy,
            //         dataType: 'JSON',
            //         headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            //         success: function(response) {
            //             if (response.meta.code == "200") {
            //                 getToast("job-green", "Your FPK has been Sent!", $('input[name=vacancy_name]').val() + " is requested", "success")

            //                 var url = url_media_lokal + '/job/requisition';
            //                 switchPage('Add New Submenu', url);
            //             } else {
            //                 errorSwal(response.meta);
            //             }
            //         },
            //         error: function() {
            //             errorSwal();
            //         }
            //     }).always(function() {
            //         $('#form-requirements').find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            //     })
            // }
        }
    });

    $('#form-approval').validate({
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

            if (!$('#form-vacancy-information').valid()) {
                tabFocusInvalid('vacancy-information')
            } else if(!$('#form-requirements').valid()){
                tabFocusInvalid('requirements')
            } else {
                let vacancy = $('#form-vacancy-information, #form-requirements, #form-approval').serializeArray();

                vacancy.push({
                        name: "flag",
                        value: 6
                    },{
                        name: "requisition_type",
                        value: "fpk"
                    },{
                        name: "job_master_id",
                        value: $('#form-vacancy-information [name=vacancy_name]').find(':selected').data('id')
                    },
                );

                $('#form-approval').find('[type=submit]').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                $.ajax({
                    method: 'POST',
                    url: url_media_lokal + '/job/requisition/submit',
                    data: vacancy,
                    dataType: 'JSON',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        if (response.meta.code == "200") {
                            getToast("job-green", "Your FPK has been Sent!", $('#vacancy_name').val() + " is requested", "success")

                            var url = url_media_lokal + '/job/requisition';
                            switchPage('Add New Submenu', url);
                        } else {
                            errorSwal(response.meta);
                        }
                    },
                    error: function() {
                        errorSwal();
                    }
                }).always(function() {
                    $('#form-approval').find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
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
        } else if ($(e.target).is("#f_major_id")) {
            let el = $('#form-requirements [name="major_id"]');

            if(this.checked) {
                el.closest('.form-group').find('label').eq(0).append('<span class="text-color-primary-red">*</span>')
                el.rules("add", { required: true })
            } else {
                el.closest('.form-group').find('label').eq(0).find('span').remove()
                el.rules("remove", "required")
                el.closest(".form-group").find(".form-text").html("");
            }

            el.valid();
        } else if ($(e.target).is("#f_educ_id")) {
            let el = $('#form-requirements [name=educ_id]');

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

    getMaster();
}

function formPreparations() {
    tabSwitcher(["vacancy-information-tab", "requirements-tab", "approval-tab"], "first true");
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
    /*$('#form-vacancy-information [name=placement_date]').datepicker({
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        },
        format: "dd/mm/yyyy",
        autoclose: true,
    });*/
    $("#form-vacancy-information [name=placement_date]").mask('00/00/0000');

    $('#form-requirements .summernote').summernote(snOptions);
    // $('#form-vacancy-information, #form-requirements').find('input[type=text]').attr('autocomplete', false);

    Dropzone = $('#i_attachment').dropzone({
        url: url_media_lokal + "/upload-attachment", // Set the url for your upload script location
        paramName: "file", // The name that will be used to transfer the file
        // maxFiles: 5,
        maxFilesize: 2, // MB
        addRemoveLinks: true,
        uploadMultiple: true,
        parallelUploads: 1,
        acceptedFiles: "image/jpg,image/jpeg,image/png,application/pdf",
        accept: function(file, done) {
            done();
        },
        sending: function(file, xhr, formData) {
            formData.append("_token", $('meta[name="csrf-token"]').attr('content'));
            formData.append("path", '/assets/file-requisition/');
        },
        successmultiple: function(file, response) {
            response.forEach(element => {
                $('#form-vacancy-information').append(`<input type="hidden" class="i_attachments" data-filename="`+ element +`" name="filename[]" value=`+ element +` required>`);
            });
        },
        removedfile: function(file) {
            file.previewElement.remove();

            let name = JSON.parse(file.xhr.responseText)[0];
            // console.log(file);
            // console.log(JSON.parse(file.xhr.responseText)[0]);
            // console.log($(`#formSchedule .i_attachments[data-filename="`+ name +`"]`).remove());
            // console.log($(`#formSchedule`).serializeArray());
            // $(`#formSchedule .i_attachments[data-filename="`+ name +`"]`).remove();

            $.ajax({
                type: 'POST',
                url: url_media_lokal + '/delete-attachment',
                data: {
                    filename: name,
                    path: '/assets/file-requisition/',
                },
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            });
        }
    });
    onChangeDirectory();
}

function onChangeDirectory(){
    $("#form-vacancy-information [name=vacancy_name]").on('change', function() {
        $("#form-vacancy-information").find(':input').not('#vacancy_name').val('');
        $('#form-requirements').trigger('reset');
        $('#form-requirements [type=checkbox]').trigger('change');
        $('#form-requirements [name=responsibility]').summernote('code', null);
        $('#form-requirements [name=responsibility]').trigger('change');
        $('#form-requirements [name=other]').summernote('code', null);
        $('#form-requirements [name=other]').trigger('change');

        var job_master_id = $(this).find(':selected').data('id');
        if (job_master_id) {
            $.ajax({
                url: url_api + "/job/detail-job-master",
                type: "POST",
                data: { job_master_id: job_master_id },
                beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                success: function(response) {
                    $('#form-vacancy-information [name=department_id]').val(response.data.department_id).trigger('change');
                    $('#form-vacancy-information [name=job_level_id]').val(response.data.job_level_id).trigger('change');
                    $('#form-vacancy-information [name=job_type_id]').val(response.data.job_type_id).trigger('change');
                    $('#form-vacancy-information [name=city_id]').val(response.data.city_id).trigger('change');
                    $('#form-vacancy-information [name=location]').val(response.data.location).trigger('change');
                    $('#form-requirements [name=gender]').val(response.data.gender).trigger('change');
                    $('#form-requirements [name=min_age]').val(response.data.min_age).trigger('change');
                    $('#form-requirements [name=max_age]').val(response.data.max_age).trigger('change');
                    $('#form-requirements [name=major_id]').val(response.data.major_id).trigger('change');
                    $('#form-requirements [name=educ_id]').val(response.data.educ_id).trigger('change');
                    $('#form-requirements [name=min_exp]').val(response.data.min_exp).trigger('change');
                    $('#form-requirements [name=responsibility]').summernote('code', response.data.responsibility);
                    $('#form-requirements [name=responsibility]').trigger('change');
                    $('#form-requirements [name=other]').summernote('code', response.data.other);
                    $('#form-requirements [name=other]').trigger('change');
                    $('#form-requirements [name=job_level_id]').trigger('change');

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

                    formatCurrency();
                },
            });
        }
    })

    $("#form-vacancy-information [name=reason_request]").on('change', function() {
        if(this.value == 1 || this.value == 4 || this.value == ''){
            $('.reason_request').addClass('d-none');
        } else {
            $('.reason_request').removeClass('d-none');
        }
    });
}

var approvalRepeater = function () {
    let element = $("#approval_repeater");
    element.repeater({
        initEmpty: false,
        isFirstItemUndeletable: true,

        show: function () {
            $(this).slideDown();
            // $(".select2-container").remove()
            let approval = $(this).find(".form-control");
            initElement(approval);
        },

        hide: function (deleteElement) {
            $(this).slideUp(deleteElement);
        },
    });

    setTimeout(function () {
        element.find(".form-control").each(function () {
            let approval = this;
            initElement(approval);
        });
    }, 200);

    function initElement(el) {
        $(el).html("<option disabled selected></option>");
        $.each(arr_approval, function (key, value) {
            $(el).append(
                '<option value="' + value.id_user + "," + value.department_id + '">' +
                    value.name + ' [' + value.email_user + ']' +
                '</option>'
            );
        });

        $(el).trigger("change")
        $(el).select2({ width: "100%" });
        $(el).rules("add", {
            required: true,
            notSameValue: ".form-control.approval",
            messages: {
                required: "Approval is required",
                notSameValue: "This approval is already selected",
            },
        });

        $("#form-approval [name=assign_to]").select2({
            width: '100%'
        });
    }
};
