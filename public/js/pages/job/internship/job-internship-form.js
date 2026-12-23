"use strict";
var active_tab = [];
var arr_approval = [];

var getMaster = function() {
    $.ajax({
        url: url_api + "/master/all-master-dynamic",
        type: "POST",
        data: {
            candidate: '1',
            department: '1',
            city: '1',
            major: '1',
            approval: '1',
        },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $.each(response.data.candidate, function (key, value) {
                $("#form-vacancy-information [name=candidate_id]").append("<option value=" + value.candidate_id + " data-file='"+ value.file +"'>" + value.full_name + " - " + value.email + "</option>");
            });
            $.each(response.data.department, function (key, value) {
                $("#form-vacancy-information [name=department_id]").append("<option value=" + value.department_id + ">" + value.department_desc + "</option>");
            });
            $.each(response.data.city, function (key, value) {
                $("#form-vacancy-information [name=city_id]").append("<option value=" + value.city_id + ">" + ucwords(value.city_name) + "</option>");
            });
            $.each(response.data.major, function (key, value) {
                $("#form-vacancy-information [name=major_id]").append("<option value=" + value.major_id + ">" + value.major_name + "</option>");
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
    pageTools(url_media_lokal + "/requisition", [
        [url_media_lokal, "Dashboard"],
        [url_media_lokal + "/job/internship", "FPI Management"],
        ["#", "FPI Form"],
    ]);

    vacancyForm();
    approvalRepeater();
});

function vacancyForm() {
    $('#form-vacancy-information').validate({
        ignore: [],
        rules: {
            vacancy_name: { required: true },
            candidate_id: { required: true },
            department_id: { required: true },
            city_id: { required: true },
            location: { required: true },
            total_vacan: {
                required: true,
                number: true
            },
            placement_date: {
                required: true,
                validDate: 'DD/MM/YYYY'
            },
            responsibility: { required: true },
            other: { required: true },
            reason_request: { required: true },
        },
        messages: {
            vacancy_name: { required: 'Position is required' },
            candidate_id: { required: 'Candidate is required' },
            department_id: { required: 'Department is required' },
            city_id: { required: 'City is required' },
            location: { required: 'Location is required' },
            total_vacan: {
                required: "Number of Request is required",
                number: "Please enter a valid number",
            },
            placement_date: { required: "Placement Date is required" },
            responsibility: { required: "Responsibility is required" },
            other: { required: "Qualification is required" },
            reason_request: { required: 'Reason Request is required' },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            tabUnlockNext('approval', 1);
        }
    });

    // $('#form-requirements').validate({
    //     ignore: [],
    //     rules: {
    //         min_age: {
    //             number: true,
    //             min: 17,
    //             max: 80,
    //             lessThan: '#max_age'
    //         },
    //         max_age: {
    //             number: true,
    //             min: 17,
    //             max: 80,
    //             greaterThan: '#min_age'
    //         },
    //         min_exp: {
    //             number: true,
    //             min: 0
    //         },
    //         responsibility: { required: true },
    //         other: { required: true },
    //     },
    //     messages: {
    //         gender: "Gender is required",
    //         min_age: {
    //             required: "Minimum Age is required",
    //             number: "Please enter a valid number",
    //             min: "Minimum Age is 17 years",
    //             max: "Maximum Age is 80 years",
    //             lessThan: "Min age must be less than max age"
    //         },
    //         max_age: {
    //             required: "Maximum Age is required",
    //             number: "Please enter a valid number",
    //             min: "Minimum Age is 17 years",
    //             max: "Maximum Age is 80 years",
    //             greaterThan: "Max age must be greater than min age"
    //         },
    //         educ_id: "Education is required",
    //         major_id: "Major is required",
    //         min_exp: {
    //             required: "Pengalaman is required",
    //             number: "Please enter a valid number",
    //             min: "Minimum Experience is 0 year"
    //         },
    //         responsibility: { required: "Responsibility is required" },
    //         other: { required: "Qualification is required" },
    //     },
    //     errorPlacement: function(error, element) {
    //         $(element).closest('.form-group').find('.form-text').html(error.html());
    //     },
    //     success: function(label, element) {
    //         $(element).closest('.form-group').find('.form-text').html('');
    //     },
    //     submitHandler: function(form, event) {
    //         event.preventDefault();

    //         tabUnlockNext('approval', 2);

    //         // if (!$('#form-vacancy-information').valid()) {
    //         //     tabFocusInvalid('vacancy-information')
    //         // } else {
    //         //     let vacancy = $('#form-vacancy-information, #form-requirements').serializeArray();

    //         //     vacancy.push({
    //         //             name: "flag",
    //         //             value: 6
    //         //         },
    //         //     );

    //         //     $('#form-requirements').find('[type=submit]').addClass('spinner spinner-white spinner-right').attr('disabled', true);
    //         //     $.ajax({
    //         //         method: 'POST',
    //         //         url: url_media_lokal + '/job/requisition/submit',
    //         //         data: vacancy,
    //         //         dataType: 'JSON',
    //         //         headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
    //         //         success: function(response) {
    //         //             if (response.meta.code == "200") {
    //         //                 getToast("job-green", "Your FPK has been Sent!", $('input[name=vacancy_name]').val() + " is requested", "success")

    //         //                 var url = url_media_lokal + '/job/requisition';
    //         //                 switchPage('Add New Submenu', url);
    //         //             } else {
    //         //                 errorSwal(response.meta);
    //         //             }
    //         //         },
    //         //         error: function() {
    //         //             errorSwal();
    //         //         }
    //         //     }).always(function() {
    //         //         $('#form-requirements').find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
    //         //     })
    //         // }
    //     }
    // });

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
            } else {
                let vacancy = $('#form-vacancy-information, #form-approval').serializeArray();

                vacancy.push({
                        name: "flag",
                        value: 6
                    },{
                        name: "requisition_type",
                        value: "fpi"
                    },{
                        name: "job_master_id",
                        value: 0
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
                            getToast("job-green", "Your FPK has been Sent!", $('input[name=vacancy_name]').val() + " is requested", "success")

                            var url = url_media_lokal + '/job/internship';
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

    $("#form-vacancy-information .form-control, #form-vacancy-information .form-control-checkbox").on('change keyup', function(e) {
        if ($(e.target).is("#f_major_id")) {
            let el = $('#form-vacancy-information [name="major_id[]"]');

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
    tabSwitcher(["vacancy-information-tab", "approval-tab"], "first true");
    formatCurrency();

    // select2
    var Utils = $.fn.select2.amd.require('select2/utils');
    var Dropdown = $.fn.select2.amd.require('select2/dropdown');
    var DropdownSearch = $.fn.select2.amd.require('select2/dropdown/search');
    var CloseOnSelect = $.fn.select2.amd.require('select2/dropdown/closeOnSelect');
    var AttachBody = $.fn.select2.amd.require('select2/dropdown/attachBody');
    var dropdownAdapter = Utils.Decorate(Utils.Decorate(Utils.Decorate(Dropdown, DropdownSearch), CloseOnSelect), AttachBody);
    $('#form-vacancy-information .select2').not('.select2-multiple').select2({width: '100%', allowClear: true});
    $('#form-vacancy-information .select2-multiple').select2({
        // multiple: true,
        width: '100%',
        dropdownAdapter: dropdownAdapter,
        minimumResultsForSearch: 0,
        placeholder: function(){
            $(this).data('placeholder');
        }
    }).on('#form-vacancy-information .select2-multiple select2:opening select2:closing', function (event) {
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

    $('#form-vacancy-information .summernote').summernote(snOptions);
    // $('#form-vacancy-information').find('input[type=text]').attr('autocomplete', false);
    // onChangeDirectory();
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
    }
};

$('#form-vacancy-information [name=candidate_id]').on('change', function() {
    var file = 'https://api-careersite.wachid.dev/storage/'+$(this).find('option:selected').data('file');
    $('#candidate_proposal').html(`<iframe src="`+file+`" width="100%" height="500px"></iframe>`);
});
