"use strict";

var active_tab = [];
var master_flow = [];
var mika_type_id = null;
var getJobMaster = function() {
    let ajax       = {
        type: "POST",
        url: url_api_mika + "/master/job-master",
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        data: function(data) {
            data.mika_type_id = $('#mikaType').val();
        },
    }
    let callback   = function(settings) {}
    let columns    = [{
            data: "position",
            name: "position",
            render: function(data, type, row) {
                return `<div class="d-flex flex-column">
                    <span class="font-size-heading-4 text-color-main-text">${data}</span>
                    <span class="font-size-heading-5 text-color-main-text font-italic">${row.position_rms}</span>
                </div>`
            }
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
                return `<button type="button" onclick="selectJobMaster(${data}, '${row.position_rms}')" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2" data-dismiss="modal">Select</button>`;
            },
        },
    ]
    let columnDefs = [{
            targets: [0, 1, 2, 3, 4],
            defaultContent: "-",
            orderable: false,
            searchable: true,
            className: 'align-middle text-color-main-text font-size-heading-4 py-5',
        }, {
            targets: [5],
            defaultContent: "-",
            orderable: false,
            searchable: false,
            className: 'align-middle text-center text-color-main-text font-size-heading-4 py-5',
        }
    ];
    let initComplete = null;

    getDataTable("#table-job-master", ajax, callback, columns, columnDefs, initComplete);
}
var getMaster = function(vid) {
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

            vacancyForm(vid);
            getDetailVacancy(vid);
        },
    });
};
var getDetailVacancy = function(vid) {
    $.ajax({
        url: url_api_mika + "/job/detail-posting-job",
        type: "POST",
        data: { vacancy_id: vid },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            // $("#vacancy_name").html(response.data.vacancy_name);
            $('.summernote').summernote(snOptions)

            mika_type_id = response.data.mika_type_id;
            if (mika_type_id == 2) {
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

            // $("#form-vacancy-information [name=product_id]").append("<option value=" +  + " selected>" + response.data.position + " (" + response.data.directorate_desc + ", " + response.data.department_desc + ", " + response.data.division_desc + ", " + response.data.section_desc + ")" + "</option>").trigger('change');
            $('#form-vacancy-information [name=mika_type_id]').val(response.data.mika_type_id).trigger('change');
            $('#form-vacancy-information [name=branch_id]').val(response.data.branch_id).trigger('change');
            $('#form-vacancy-information [name=product_id]').val(response.data.product_id).trigger('change');
            $('#form-vacancy-information [name=tmp_product_id]').val(response.data.vacancy_name).trigger('change');
            $('#form-vacancy-information [name=personnel_area_desc]').val(response.data.personnel_area_desc).trigger('change');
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
            $('#form-vacancy-information [name=vacancy_name_desc]').val(response.data.vacancy_name).trigger('change');
            $('#form-vacancy-information [name=vacancy_name]').val(response.data.vacancy_name).trigger('change');
            $('#form-vacancy-information [name=job_func_desc]').val(response.data.job_func_desc).trigger('change');
            $('#form-vacancy-information [name=job_func_id]').val(response.data.job_func_id).trigger('change');
            $('#form-vacancy-information [name=job_type_id]').val(response.data.job_type_id).trigger('change');
            $('#form-vacancy-information [name=job_kind_id]').val(response.data.job_kind_id).trigger('change');
            $('#form-vacancy-information [name=placement_date]').val(moment(new Date(response.data.placement_date)).format('DD/MM/YYYY')).trigger('change');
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
            $('#form-requirements [name=other]').summernote('code', response.data.other);

            let major_code = response.data.major_code || '-';
            $('#form-requirements [name="major_code[]"]').val(major_code.split(',')).trigger('change');

            let recruitment_process = response.data.recruitment_process;
            if (Object.keys(recruitment_process).length > 0) {
                let reverse_recruitment_process = Array.from(recruitment_process).reverse();
                reverse_recruitment_process.forEach(element => {
                    $("#recruitment_process_" + element.flow_id).prop("checked", true).trigger('change');
                    $("#recruitment_process_" + element.flow_id).on('click', function(e) {
                        e.preventDefault();
                        return false;
                    })
                    $("#recruitment_process_" + element.flow_id).closest('.cb-drag').prependTo('#sortable');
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

            formPreparations();
        },
    });
};

$(document).ready(function() {
    if (!checkParams(['id'])) switchPage('Add New Menu', url_media_lokal);
    else {
        var vid = decryptParameterURL(GetURLParameter('id'));

        pageTools('history_back', [
            [url_media_lokal, 'Dashboard'],
            [url_media_lokal + '/candidate/management', 'Candidate Management'],
            [url_media_lokal + '/candidate/management/vacancy/detail?id=' + decryptParameterURL(vid), 'Vacancy Detail'],
            ['#', "Edit Vacancy Detail's"],
        ]);

        getMaster(vid);
        getUserApprovaHistory(vid);
    }
});

function vacancyForm(vid) {
    $('#form-vacancy-information').validate({
        ignore: [],
        rules: {
            mika_type_id: { required: true },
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
            reason_request: { required: true },
            "recruitment_process[]": { required: true },
        },
        messages: {
            mika_type_id: { required: "Type is required" },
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
            reason_request: { required: "Reason Request is required" },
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
        submitHandler: function(form, event) {
            event.preventDefault();

            if (!$('#form-vacancy-information').valid()) {
                tabFocusInvalid('vacancy-information')
            } else {
                let formData = $('#form-vacancy-information, #form-requirements').serializeArray();

                formData.push({
                    name: "vacancy_id",
                    value: vid
                }, {
                    name: "flag",
                    value: 1
                }, {
                    name: "mika_type_id",
                    value: mika_type_id
                });

                $('#activateSubmit').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                $.ajax({
                    method: 'POST',
                    url: url_media_lokal + '/job/update',
                    data: formData,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        if (response.meta.code == "200") {
                            getToast("power-green", "Your Vacancy has been Activated!", "Vacancy status has been updated!", "success")

                            // var url = url_media_lokal + '/candidate/management/vacancy/detail?id=' + encryptParameterURL(vid);
                            let v_name = $('#form-vacancy-information [name=vacancy_name]').val();
                            let url = url_media_lokal + '/job/management?v_name=' + encodeURIComponent(v_name);
                            switchPage('Add New Menu', url)
                        } else {
                            errorSwal(response.meta);
                        }
                    },
                    error: function() {
                        errorSwal();
                    }
                }).always(function() {
                    $('#activateSubmit').removeClass('spinner spinner-white spinner-primary spinner-right').attr('disabled', false);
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
}

function formPreparations() {
    tabSwitcher(["vacancy-information-tab", "requirements-tab"], "all true");
    formatCurrency();

    $('#form-vacancy-information .form-control.select2, #form-requirements .form-control.select2').select2({ width: '100%', allowClear: true });
    $('#form-requirements .selectpicker-multiple').selectpicker();
    $("#sortable").sortable({ items: ".cb-drag", handle: ".drag-button" });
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
    $('.summernote').summernote(snOptions);
    $('#form-vacancy-information, #form-requirements').find('input[type=text]').attr('autocomplete', 'nope');

    onChangeDirectory();
}

function onChangeDirectory() {
    // Mika Type
    $("#form-vacancy-information [name=mika_type_id]").on('change', function() {
        $('#form-vacancy-information [name=product_id]').val(null).change();
        $('#form-vacancy-information [name=tmp_product_id]').val(null).change();
        getJobMaster();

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

    // Position
    $("#form-vacancy-information [name=product_id]").on('change', function() {
        $('#form-requirements [name=responsibility]').summernote('code', null);
        $('#form-requirements [name=responsibility]').trigger('change');
        $('#form-requirements [name=other]').summernote('code', null);
        $('#form-requirements [name=other]').trigger('change');
        $('#form-vacancy-information .form-control').not('[name=product_id], [name=branch_id], [name=mika_type_id]').val(null).change();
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
}

function getUserApprovaHistory(vid) {
    $.ajax({
        method: "post",
        url: url_api_mika + "/job/list-approval-req",
        data: { vacancy_id: vid },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            let data = response.data;
            let history = [];

            if (data.length > 0) {
                history.push(`<div class="timeline-bar mt-5"></div>`);
                data.forEach((element, index) => {
                    let status = ({
                        0: `<span class="d-flex align-items-center font-size-heading-3 font-weight-bold text-color-miscellanous gap-8">
                                <i class="fas fa-clock text-color-miscellanous"></i>
                                WAITING
                            </span>`,
                        1: `<span class="d-flex align-items-center font-size-heading-3 font-weight-bold text-color-primary-green-500 gap-8">
                                <i class="fas fa-check-circle text-color-primary-green-500"></i>
                                APPROVED
                            </span>`,
                        2: `<span class="d-flex align-items-center font-size-heading-3 font-weight-bold text-color-primary-red gap-8">
                                <i class="fas fa-check-circle text-color-primary-red"></i>
                                REJECTED
                            </span>`,
                    })[element.approval_status] ?? '';

                    history.push(`
                        <div class="timeline-item align-items-start">
                            <div class="timeline-badge mt-3"></div>
                            <div class="timeline-content pl-3">
                                <div class="d-flex flex-column w-100">
                                    <div class="d-flex justify-content-between w-100">
                                        <span class="font-size-heading-1 font-weight-bold pb-2">Step `+ element.approval_level +`</span>
                                        `+ status +`
                                    </div>

                                    <button class="btn btn-sm btn-outline-secondary btn-toggle-approval-details mr-auto mb-4 gap-8 `+ (index == (data.length-1) ? 'collapsed' : '') +`" type="button" data-toggle="collapse" data-target="#approvalDetails-`+ index +`" aria-expanded="true" aria-controls="approvalDetails-`+ index +`">
                                        <i class="far `+ (index == (data.length-1) ? 'fa-eye-slash' : 'fa-eye') +` icon-nm"></i>
                                        <span>`+ (index == (data.length-1) ? 'Hide' : 'Show') +` Details</span>
                                    </button>

                                    <div class="collapse border border-3 border-radius-8 p-4 `+ (index == (data.length-1) ? 'show' : '') +`" id="approvalDetails-`+ index +`">
                                        <table class="table table-borderless w-100 mb-0">
                                            <tr>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-1 pr-1 pb-1 pl-0 w-20">
                                                    Name
                                                </td>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-0 pb-1 w-80">
                                                    : `+ (element.approval_name || '-') +`
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-1 pr-1 pb-1 pl-0 w-20">
                                                    Position
                                                </td>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-0 pb-1 w-80">
                                                    : `+ (element.approval_position || '-') +`
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-1 pr-1 pb-1 pl-0 w-20">
                                                    Department
                                                </td>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-0 pb-1 w-80">
                                                    : `+ (element.department_desc || '-') +`
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-1 pr-1 pb-1 pl-0 w-20">
                                                    Approval Date
                                                </td>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-0 pb-1 w-80">
                                                    : `+ (element.approval_date ? moment(element.approval_date, "YYYY-MM-DD").format('DD MMMM YYYY') : '-') +`
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-1 pr-1 pb-1 pl-0 w-20">
                                                    Notes
                                                </td>
                                                <td class="align-middle font-size-paragraphs-h4 text-color-main-text pt-0 pb-1 w-80">
                                                    : `+ (element.approval_reason || '-') +`
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `)
                });
            } else {
                history.push(`<div class="d-flex align-self-center text-center w-100 py-20">No history</div>`)
            }

            document.getElementById('approval-history-timeline').innerHTML = history.join('');

            // hide loading, show content
            $('#loading-approval-history').hide();
            $('#approval-history').show(function() {
                $("#timeline").animate({
                    scrollTop: $(this).height()
                }, 500);

                $('.btn-toggle-approval-details').on('click', function() {
                    if ($(this).attr('aria-expanded') == 'true') {
                        $(this).find('span').text('Show Details');
                        $(this).find('i').removeClass('fa-eye-slash').addClass('fa-eye');
                    } else {
                        $(this).find('span').text('Hide Details');
                        $(this).find('i').removeClass('fa-eye').addClass('fa-eye-slash');
                    }
                })
            });
        },
        error: function() {
            errorSwal();
        }
    });
}
