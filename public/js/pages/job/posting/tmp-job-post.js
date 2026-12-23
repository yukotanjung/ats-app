"use strict";

var active_tab = [];
var arr_job_master = [];
var getJobMaster = function() {
    let mika_type_id = $('#mikaType').val();
    // $("#form-vacancy-information [name=product_id]").empty();
    // $("#form-vacancy-information [name=product_id]").append("<option></option>");
    // $.ajax({
    //     url: url_api_mika + "/master/job-master",
    //     type: "POST",
    //     data: { mika_type_id: mika_type_id },
    //     beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
    //     success: function(response) {
    //         arr_job_master = response.data;
    //         // $.each(response.data, function (key, value) {
    //         //     $("#form-vacancy-information [name=product_id]").append("<option value=" + value.job_master_id + ">" + value.position + " (" + value.directorate_desc + ", " + value.department_desc + ", " + value.division_desc + ", " + value.section_desc + ")" + "</option>");
    //         // });

            
    //     }
    // });

    let ajax       = {
        type: "POST",
        url: url_api_mika + "/master/job-master",
        data: function(data) {
            data.mika_type_id = mika_type_id;
        },
        beforeSend: function(xhr) { 
            xhr.setRequestHeader('Authorization', 'Bearer ' + token);
        }
    }
    let callback   = function(settings) {
        // 
    }
    let columns    = [
        {
            data: "position_rms",
            name: "position_rms",
        }, {
            data: "position",
            name: "position",
        }, {
            data: "directorate_desc",
            name: "directorate_desc",
        }, {
            data: "department_desc",
            name: "department_desc",
        }, {
            data: "division_desc",
            name: "division_desc",
        }, {
            data: "section_desc",
            name: "section_desc",
        }, {
            data: "job_master_id",
            name: "job_master_id",
            render: function(data, type, row) {
                let btn = 
                    `<button type="button" onclick="selectJobMaster(`+ data +`, '`+ row['position_rms'] + ` ( `+ row['position'] +` )` +`')" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2" data-dismiss="modal">
                        Select
                    </button>`;

                return btn;
            },
        },
    ]
    let columnDefs = [{
            targets: [0, 1, 2, 3, 4, 5],
            defaultContent: "-",
            orderable: false,
            searchable: true,
            className: 'align-middle text-color-main-text font-size-heading-4 py-5',
        }, {
            targets: [6],
            defaultContent: "-",
            orderable: false,
            searchable: false,
            className: 'align-middle text-center text-color-main-text font-size-heading-4 py-5',
        }
    ];
    let initComplete = null;

    getDataTable("#table-job-master", ajax, callback, columns, columnDefs, initComplete);
}
var getMaster = function() {
    $.ajax({
        url: url_api_mika + "/master/all-master",
        type: "POST",
        data: { 
            personnel_area: '1',
            job_type: '1',
            contract: '1',
            major: '1',
            educ: '1',
            flow: '1',
        },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $.each(response.data.personnel_area, function (key, value) {
                $("#form-vacancy-information [name=branch_id]").append("<option value=" + value.personnel_area_id + ">" + value.personnel_area_desc + "</option>");
            });

            $.each(response.data.job_type, function (key, value) {
                $("#form-vacancy-information [name=job_type_id]").append("<option value=" + value.job_type_id + ">" + value.job_type_desc + "</option>");
            });

            $.each(response.data.contract, function (key, value) {
                $("#form-vacancy-information [name=job_kind_id]").append("<option value=" + value.contract_id + ">" + value.contract_desc + "</option>");
            });

            $.each(response.data.major, function (key, value) {
                $("#form-requirements [name='major_code[]']").append("<option value=" + value.major_code + ">" + value.major_desc + "</option>");
            });

            $.each(response.data.educ, function (key, value) {
                $("#form-requirements [name=educ_code]").append("<option value=" + value.educ_code + ">" + value.educ_desc + "</option>");
            });

            let el = $('#sortable');
            let flows = [];
            $.each(response.data.flow, function (key, value) {
                let tmp_el = el.html();
                tmp_el = tmp_el.replaceAll("flow_desc", value.flow_desc);
                tmp_el = tmp_el.replaceAll("flow_id", value.flow_id);
                flows.push(tmp_el);
            });
            el.html(flows.join(''));
            el.show();

            vacancyForm();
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
    getJobMaster();
});

function vacancyForm() {
    $('#form-vacancy-information').validate({
        ignore: [],
        rules: {
            product_id: { required: true },
            branch_id: { required: true },
            directorate_id: { required: true },
            department_id: { required: true },
            division_id: { required: true },
            section_id: { required: true },
            position: { required: true },
            job_type_id: { required: true },
            job_kind_id: { required: true },
            placement_date: { required: true },
            duration: { required: true },
            total_vacan: {
                required: true,
                number: true
            },
            min_salary: { 
                // required: true, 
                number: true,
                salaryLessThan: "#max_salary",
            },
            max_salary: { 
                // required: true, 
                number: true,
                salaryGreaterThan: "#min_salary",
            },
            "recruitment_process[]": { required: true },
        },
        messages: {
            product_id: { required: "Job Master is required" },
            branch_id: { required: "Branch is required" },
            directorate_id: { required: "Direktorat is required" },
            department_id: { required: "Department is required" },
            division_id: { required: "Bagian is required" },
            section_id: { required: "Seksi is required" },
            position: { required: "Position is required" },
            job_type_id: { required: "Job Type is required" },
            job_kind_id: { required: "Employment Contract is required" },
            placement_date: { required: "Placement Date is required" },
            duration: { required: "SLA (Target Pemenuhan Hari) is required" },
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
            "recruitment_process[]": { required: "Recruitment Flow is required" },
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
            gpa: { 
                number: true,
                min: 0
            },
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
            "major_code[]": "Pendidikan is required",
            educ_code: "Strata is required",
            min_exp: { 
                required: "Pengalaman is required",
                number: "Please enter a valid number",
                min: "Minimum Experience is 0 year" 
            },
            gpa: { 
                required: "IPK is required",
                number: "Please enter a valid number",
                min: "Minimum GPA is 0",
            },
            responsibility: { required: "Pengetahuan & Keterampilan is required" },
            other: { required: "Persyaratan Fisik & Psikologis is required" },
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
                let mika_type_id = $('#mikaType').val();

                vacancy.push({ 
                        name: "flag", 
                        value: flag
                    }, {
                        name: "mika_type_id", 
                        value: mika_type_id
                    }
                );
    
                $('#form-requirements').find('[type=submit]').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                $.ajax({
                    method: 'POST',
                    url: url_media_lokal + '/job/posting/controller',
                    data: vacancy,
                    dataType: 'JSON',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        if (response.meta.code == "200") {
                            if (flag == 1) 
                                getToast("job-green", "Your Job has been Posted!", $('input[name=position_desc]').val() + " Vacancy is Now Active", "success")
                            else
                                getToast("job-green", "Your Job has been Drafted!", "You can edit your vacancy later", "success")

                            var url = url_media_lokal + '/candidate/management/vacancy/detail?id=' + encryptParameterURL(response.data);
                            switchPage('Add New Submenu', url);
                        } else {
                            errorSwal(response.meta);
                        }
                    },
                    error: function(xhr) {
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
    var Utils = $.fn.select2.amd.require('select2/utils');
    var Dropdown = $.fn.select2.amd.require('select2/dropdown');
    var DropdownSearch = $.fn.select2.amd.require('select2/dropdown/search');
    var CloseOnSelect = $.fn.select2.amd.require('select2/dropdown/closeOnSelect');
    var AttachBody = $.fn.select2.amd.require('select2/dropdown/attachBody');
    var dropdownAdapter = Utils.Decorate(Utils.Decorate(Utils.Decorate(Dropdown, DropdownSearch), CloseOnSelect), AttachBody);

    tabSwitcher(["vacancy-information-tab", "requirements-tab"], "all true");
    formatCurrency();
    $('#mikaType')
        .select2({ width: "100%" })
        .on('change', function() {
            $('#form-requirements [name=responsibility]').summernote('code', null);
            $('#form-requirements [name=other]').summernote('code', null);
            $('#form-vacancy-information [name=product_id]').val('').change();
            $('#form-vacancy-information').trigger('reset').find('.form-control').change();
            $('#form-requirements').trigger('reset').find('.form-control').change();
            getJobMaster();
            tabUnlockNext('vacancy-information', 1);

            if (this.value == '2') {
                $('.corporate').hide();
                $('.hospital').show();
                $('.corporate:hidden .form-control').each((index, element) => {
                    $(element).rules('remove', 'required');
                });
            } else {
                $('.hospital').hide();
                $('.corporate').show();
                $('.hospital:hidden .form-control').each((index, element) => {
                    $(element).rules('remove', 'required');
                });
            }
    });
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
    $('#form-vacancy-information .select2, #form-requirements .select2').not('.select2-multiple').select2({ 
        width: '100%',
        allowClear: true
    });
    $('#form-requirements .select2-multiple').select2({
        width: '100%',
        multiple: true,
        dropdownAdapter: dropdownAdapter,
        minimumResultsForSearch: 0,
        placeholder: function(){
            $(this).data('placeholder');
        }
    }).on('#form-requirements .select2-multiple select2:opening select2:closing', function (event) {
        var searchfield = $(this).parent().find('.select2-search__field');
        searchfield.prop('disabled', true);
    });
    $('.select2-readonly')
        .on('select2:opening', (e) => { e.preventDefault() })
        .on('select2:keydown', (e) => { e.preventDefault() })
    $('.summernote').summernote(snOptions);
    $("#form-vacancy-information [name=product_id]").on('change', function() {
        $('#form-requirements [name=responsibility]').summernote('code', null);
        $('#form-requirements [name=responsibility]').trigger('change');
        $('#form-requirements [name=other]').summernote('code', null);
        $('#form-requirements [name=other]').trigger('change');
        $('#form-vacancy-information').find(`
            [name=directorate_desc], 
            [name=directorate_id], 
            [name=department_desc], 
            [name=department_id], 
            [name=division_desc], 
            [name=division], 
            [name=section_desc], 
            [name=section_id], 
            [name=position_desc], 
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
                    $('#form-vacancy-information [name=directorate_desc]').val(response.data.directorate_desc).trigger('change');
                    $('#form-vacancy-information [name=directorate_id]').val(response.data.directorate_id).trigger('change');
                    $('#form-vacancy-information [name=department_desc]').val(response.data.department_desc).trigger('change');
                    $('#form-vacancy-information [name=department_id]').val(response.data.department_id).trigger('change');
                    $('#form-vacancy-information [name=division_desc]').val(response.data.division_desc).trigger('change');
                    $('#form-vacancy-information [name=division_id]').val(response.data.division_id).trigger('change');
                    $('#form-vacancy-information [name=section_desc]').val(response.data.section_desc).trigger('change');
                    $('#form-vacancy-information [name=section_id]').val(response.data.section_id).trigger('change');
                    $('#form-vacancy-information [name=position_desc]').val(response.data.position).trigger('change');
                    $('#form-vacancy-information [name=position]').val(response.data.position).trigger('change');
                    $('#form-vacancy-information [name=vacancy_name_desc]').val(response.data.position_rms).trigger('change');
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

                    if (response.data.hide_range_salary == 1) {
                        $("#hide_range_salary").prop("checked", true).trigger('change');
                    }
                    if (response.data.is_blind == 1) {
                        $("#is_blind").prop("checked", true).trigger('change');
                    }
                    if (response.data.is_str_active == 1) {
                        $("#is_str_active").prop("checked", true).trigger('change');
                    }
                    if (response.data.is_brevet == 1) {
                        $("#is_brevet").prop("checked", true).trigger('change');
                    }
                    if (response.data.is_btcls == 1) {
                        $("#is_btcls").prop("checked", true).trigger('change');
                    }
                    if (response.data.is_ppgdon == 1) {
                        $("#is_ppgdon").prop("checked", true).trigger('change');
                    }
                    if (response.data.is_iso == 1) {
                        $("#is_iso").prop("checked", true).trigger('change');
                    }
                    if (response.data.is_cert == 1) {
                        $("#is_cert").prop("checked", true).trigger('change');
                    }

                    formatCurrency();
                },
            });
        }
    })  
    $('#form-vacancy-information, #form-requirements').find('input[type=text]').attr('autocomplete', 'nope');
}

function selectJobMaster(id, position_rms) {
    $("#form-vacancy-information [name=product_id]").val(id).change();
    $("#form-vacancy-information [name=tmp_product_id]").val(position_rms).change();
}