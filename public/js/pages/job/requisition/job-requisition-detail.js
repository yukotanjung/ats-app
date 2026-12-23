"use strict";

var active_tab = [];
var master_flow = [];
// var mika_type_id = null;
var getMaster = function(vid) {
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
            vacancyForm(vid);
            getDetailVacancy(vid);
        },
    });
};
var getDetailVacancy = function(vid) {
    $.ajax({
        url: url_api + "/job/detail-posting-job",
        type: "POST",
        data: { vacancy_id: vid },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $('#form-vacancy-information [name=vacancy_name]').val(response.data.vacancy_name).trigger('change');
            $('#form-vacancy-information [name=department_id]').val(response.data.department_id).trigger('change');
            $('#form-vacancy-information [name=job_level_id]').val(response.data.job_level_id).trigger('change');
            $('#form-vacancy-information [name=job_type_id]').val(response.data.job_type_id).trigger('change');
            $('#form-vacancy-information [name=city_id]').val(response.data.city_id).trigger('change');
            $('#form-vacancy-information [name=location]').val(response.data.location).trigger('change');
            $('#form-vacancy-information [name=total_vacan]').val(response.data.total_vacan).trigger('change');
            $('#form-vacancy-information [name=reason_request]').val(response.data.reason_request).trigger('change');
            if(response.data.reason_request == 1){ $('.reason_request').addClass('d-none'); }
            else{ $('.reason_request').removeClass('d-none'); }
            $('#form-vacancy-information [name=replacement_name]').val(response.data.replacement_name).trigger('change');
            $('#form-vacancy-information [name=placement_date]').val(moment(new Date(response.data.placement_date)).format('DD/MM/YYYY')).trigger('change');
            $('#form-vacancy-information [name=total_subordinate]').val(response.data.total_subordinate).trigger('change');
            $('#form-vacancy-information [name=min_salary]').val(response.data.min_salary).trigger('change');
            $('#form-vacancy-information [name=max_salary]').val(response.data.max_salary).trigger('change');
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

            formatCurrency();
        },
    });
};

$(document).ready(function() {
    if (!checkParams(['id'])) switchPage('Add New Menu', url_media_lokal);
    else {
        var vid = decryptParameterURL(GetURLParameter('id'));

        pageTools('history_back', [
            [url_media_lokal, 'Dashboard'],
            [url_media_lokal + '/job/requisition', 'FPK Management'],
            ['#', "FPK Detail"],
        ]);

        getMaster(vid);
        getUserApprovaHistory(vid);

        $("#form-vacancy-information [name=reason_request]").on('change', function() {
            if(this.value == 1 || this.value == ''){
                $('.reason_request').addClass('d-none');
            } else {
                $('.reason_request').removeClass('d-none');
            }
        });
    }
});

function vacancyForm(vid) {
    $('#form-vacancy-information').validate({
        ignore: [],
        rules: {
            department_id: { required: true },
            vacancy_name: { required: true },
            job_level_id: { required: true },
            job_type_id: { required: true },
            city_id: { required: true },
            location: { required: true },
            reason_request: { required: true },
            replacement_name: {
                required: function(element) {
                    return $('#reason_request').val() != 1 && $('#reason_request').val() != '';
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
            job_level_id: { required: 'Level is required' },
            job_type_id: { required: 'Status is required' },
            city_id: { required: 'City is required' },
            location: { required: 'Location is required' },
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

    var btnSubmit = '';
    var flag = '';
    var status = '';
    $('#activateSubmit').on('click', function() {
        btnSubmit = 'activateSubmit';
        flag = 1;
        status = 'Activated';
    });
    
    $('#revisedSubmit').on('click', function() {
        btnSubmit = 'revisedSubmit';
        flag = 7;
        status = 'Revised';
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
                Swal.fire({
                    icon: 'warning',
                    title: "Anda yakin akan melakukan aktivasi?",
                    showCancelButton: true,
                    confirmButtonText: "Yakin",
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#form-vacancy-information .form-control, #form-requirements .form-control').prop('disabled', false);
                        let formData = $('#form-vacancy-information, #form-requirements').serializeArray();

                        formData.push({
                            name: "vacancy_id",
                            value: vid
                        }, {
                            name: "flag",
                            value: flag
                        }); 

                        $('#'+btnSubmit).addClass('spinner spinner-white spinner-right').attr('disabled', true);
                        $.ajax({
                            method: 'POST',
                            url: url_media_lokal + '/job/update',
                            data: formData,
                            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                            success: function(response) {
                                if (response.meta.code == "200") {
                                    getToast("power-green", "Your Vacancy has been "+status+"!", "Vacancy status has been updated!", "success")

                                    // var url = url_media_lokal + '/candidate/management/vacancy/detail?id=' + encryptParameterURL(vid);
                                    let v_name = $('#form-vacancy-information [name=vacancy_name]').val();
                                    // let url = url_media_lokal + '/job/management?v_name=' + encodeURIComponent(v_name);
                                    var url = url_media_lokal + '/job/requisition';
                                    switchPage('Add New Menu', url)
                                } else {
                                    errorSwal(response.meta);
                                }
                            },
                            error: function() {
                                errorSwal();
                            }
                        }).always(function() {
                            $('#'+btnSubmit).removeClass('spinner spinner-white spinner-primary spinner-right').attr('disabled', false);
                        })
                    } else {
                        Swal.close();
                    }
                });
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
    // $("#sortable").sortable({
    //     items: ".cb-drag",
    //     handle: ".drag-button"
    // });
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
    $("#form-vacancy-information [name=placement_date]").mask('00/00/0000', {
        placeholder: "dd/mm/yyyy"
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
    $('#form-vacancy-information, #form-requirements').find('input[type=text]').attr('autocomplete', 'nope');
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
