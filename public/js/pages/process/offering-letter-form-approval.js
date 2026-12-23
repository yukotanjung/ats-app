"use strict";

var today = new Date();
var active_tab = [];
var formDatePicker = function() {
    var arrows;
    arrows = {
        leftArrow: '<i class="la la-angle-left"></i>',
        rightArrow: '<i class="la la-angle-right"></i>'
    }

    // Date Picker
    var dtpicker = function() {
        let start_date  = $('#start_date');
        let end_date    = $('#end_date');
        let expiry_date = $('#expiry_date');
        let join_date   = $('#join_date');

        start_date.datepicker({
            rtl: KTUtil.isRTL(),
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows,
            startDate: today,
            format: "yyyy-mm-d",
            autoclose: true,
        }).on("changeDate", function(e) {
            end_date.datepicker('setStartDate', addDay($(this).val()));
        });

        end_date.datepicker({
            rtl: KTUtil.isRTL(),
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows,
            startDate: today,
            format: "yyyy-mm-d",
            autoclose: true,
        }).on("changeDate", function(e) {
            expiry_date.datepicker('setStartDate', addDay($(this).val()));
        });

        expiry_date.datepicker({
            rtl: KTUtil.isRTL(),
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows,
            startDate: today,
            format: "yyyy-mm-d",
            autoclose: true,
        });

        join_date.datepicker({
            rtl: KTUtil.isRTL(),
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows,
            startDate: today,
            format: "yyyy-mm-d",
            autoclose: true,
        });
    }

    // Time Picker
    var tpicker = function() {
        $('#toa').timepicker({
            minuteStep: 1,
            showSeconds: false,
            showMeridian: false,
            defaultTime: '',
            icons: {
                up: 'fas fa-angle-up',
                down: 'fas fa-angle-down'
            }
        });
    }

    // Add 1 day
    function addDay(date) {
        var tmp_date = new Date(date);
        tmp_date = tmp_date.setDate(tmp_date.getDate() + 1);

        return new Date(tmp_date);
    }

    return {
        init: function() {
            dtpicker();
            tpicker();
        }
    };
}();
var getMasterData = function(ed) {
    $.ajax({
        method: "POST",
        url: url_api + '/all-job-level',
        success: function(response) {
            // Job Level
            if (response.data.length > 0) {
                $(response.data).each(function(key, val) {
                    $('#job_level').append(`<option value="` + val.job_level_id + `">` + val.job_level_desc + `</option>`);
                });
            }
        },
    });
    
}

$(document).ready(function() {
    if (!checkParams(['ed', 'cid', 'coid']))  window.location.href = '/';
    else {
        var ed              = GetURLParameter('ed'),
            cid             = GetURLParameter('cid'),
            vid             = GetURLParameter('vid'),
            coid            = GetURLParameter('coid'),
            approval_id     = GetURLParameter('aid'),
            s_level         = GetURLParameter('s_level'),

            r_level          = GetURLParameter('r_level');

            let  level;
                
            if (s_level != undefined) {
                level = s_level;
            }else if(r_level != undefined){
                level = r_level;
            }
    
        tabSwitcher(["employment-details-tab", "remuneration-benefits-tab", "onboarding-details-tab"], "all true");
        
        getCandidate(cid, ed);
        
        getMasterData(ed);
        formatCurrency();
        $('.select2').select2({ width: '100%'});
        // autocomplete(document.getElementById("location"));
        formDatePicker.init();
        getDetail(ed, coid, approval_id, level);
        // getDistrict();
        offeringLetterForm(ed, vid, coid, cid,approval_id, r_level,s_level);
    }
});

// Get Offering Letter detail's
function getDetail(ed,coid,approval_id, level) {
    $.ajax({
        method: "post",
        url: url_api + '/detail-approval-offering',
        data: {employer_id:ed, candidate_offering_id: coid, approval_id: approval_id, approval_level: level },
        success: function(response) {
            $("#join_date").val(response.data.join_date).trigger('change');
            $("#emp_type").val(response.data.job_type).trigger("change");
            $("#job_level").val(response.data.job_level_id).trigger("change");
            $("#city").val(response.data.city_id).trigger("change");

            if (response.data.detail_salary != null) {
                $("#base_salary").val(response.data.detail_salary.main[0].value.toString().replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ","));
                $("#allowance").val(response.data.detail_salary.main[1].value.toString().replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ","));
            }
        },
    });
}

// Get Candidate detail's
function getCandidate(cid, ed) {
    // $('#btn-view-profile').attr('href', '/candidate/profile?id=' + cid);

    $.ajax({
        method: "post",
        url: url_api + '/detail-candidate-simple',
        data: { candidate_id: cid, employer_id: ed },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $('#candidate_photo').attr('src', url_photo + '/' + response.data.photo);
            $('#candidate_name').html(response.data.full_name);
            $('#candidate_gender').html(response.data.gender);
            $('#candidate_age').html(response.data.age);
            $('#candidate_phone').html(response.data.phone);
            $('#candidate_email').html(response.data.email);
            $('#candidate_location').html(response.data.city_name + ', ' + response.data.province_name);

            $('#loading-candidate').hide();
            $('#candidate').show();

            $("#full_name").val(response.data.full_name);
            $("#email_send").val(response.data.email);
        },
    });
}

// Form Offering Letter preparation
function offeringLetterForm(ed, vid, coid, cid,approval_id, r_level,s_level){
    
    // Tab 1
    $("#form-employment-details").validate({
        ignore: [],
        rules: {
            emp_type:    { required: true },
            job_level:   { required: true },
            city:        { required: true },
            join_date:   { required: true,}
        },
        messages: {
            emp_type:    { required: 'Employment Type is required' },
            job_level:   { required: 'Job Level is required' },
            city:        { required: 'City is required' },
            join_date:  {required: 'Join Date is required'}
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
    })

    $('#btn-approve').click(function(e) {
        e.preventDefault();

        if ($('#form-employment-details').valid()){
            $('#btn-approve').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            var formData = $('#form-employment-details').serializeArray();
            formData.push({ name: "employer_id", value: ed },{ name: "vacancy_id", value: vid }, 
                          { name: "candidate_offering_id", value: coid }, { name: "candidate_id", value: cid },
                          { name: "approval_id", value: approval_id },
                          { name: "approval_status", value: 1},
                          { name: "r_level", value: r_level}, { name: "s_level", value: s_level})
            $.ajax({
                method: "POST",
                 url: url_media_lokal + "/offering/letter/approval",
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.code == "200") {
                        getToast("letter-blue", "Offering Letter has been Approved!", "Candidate status has been updated!", "success");
                        $('#btn-approve').removeClass('spinner spinner-white spinner-right').attr('disabled', true);
                    } else {
                        errorSwal(response)
                    }
                },
                error: function() {
                    errorSwal()
                }
            }).always(function() {
                $('#btn-approve').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            });
        }
        else {
            $('#form-employment-details').validate().focusInvalid();
        }
    })

    $('#btn-reject').click(function(e) {
        e.preventDefault();

        if ($('#form-employment-details').valid()){
            $('#btn-reject').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            var formData = $('#form-employment-details').serializeArray();
            formData.push({ name: "employer_id", value: ed },{ name: "vacancy_id", value: vid }, 
                            { name: "candidate_offering_id", value: coid }, { name: "candidate_id", value: cid },
                            { name: "approval_id", value: approval_id },
                            { name: "approval_status", value: 2},
                            { name: "r_level", value: r_level}, { name: "s_level", value: s_level})
            $.ajax({
                method: "POST",
                 url: url_media_lokal + "/offering/letter/approval",
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.code == "200") {
                        getToast("block", "Offering Letter has been Rejected!", "Candidate status has been updated!", "error");
                        $('#btn-reject').removeClass('spinner spinner-white spinner-right').attr('disabled', true);
                    } else {
                        errorSwal(response)
                    }
                },
                error: function() {
                    errorSwal()
                }
            }).always(function() {
                $('#btn-reject').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            });
        }
        else {
            $('#form-employment-details').validate().focusInvalid();
        }
    })

    $("input").on("change", function(){
        $(this).closest('.form-group').find('.form-text').html('');
    })

    $("select").on("change", function(){
        $(this).closest('.form-group').find('.form-text').html('');
    })

}
