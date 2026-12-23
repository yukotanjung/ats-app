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
var getMasterData = function(coid) {
    let master_1 = false;
    let master_2 = false;

    $.ajax({
        method: "get",
        url: url_api + '/master/all-master',
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            // Job Type
            // if (response.data.job_type.length > 0) {
            //     $(response.data.job_type).each(function(key, val) {
            //         $('#emp_type').append(`<option value="` + val.job_type_id + `">` + val.job_type_desc + `</option>`);
            //     });
            // }

            // Job Level
            if (response.data.job_level.length > 0) {
                $(response.data.job_level).each(function(key, val) {
                    $('#job_level').append(`<option value="` + val.job_level_id + `">` + val.job_level_desc + `</option>`);
                });
            }

            // City
            // if (response.data.city.length > 0) {
            //     $(response.data.city).each(function(key, val) {
            //         if (val.new_city_id != 0) 
            //             $('#city').append(`<option value="` + val.city_id + `" data-city="` + val.new_city_id + `">` + val.city_name + `</option>`);
            //     });
            // }

            master_1 = true;
        },
    });

    $.ajax({
        method: "post",
        url: url_api + '/tools/user-list/all-user-list',
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            if (response.data.length > 0) {
                $(response.data).each(function(key, val) {
                    $('#pic').append(`<option value="` + val.name + `">` + val.name + `</option>`);
                });
            }

            master_2 = true;
        },
    });

    let inter = setInterval(function () {
        if (master_1 && master_2) {
            formatCurrency();
            $('.select2').select2({ width: '100%'});
            // autocomplete(document.getElementById("location"));
            formDatePicker.init();
            getDetail(coid);

            clearInterval(inter);
        }
    }, 1000);    
}

$(document).ready(function() {
    if (!checkParams(['id', 'vid', 'coid'])) switchPage('Add New Menu', url_media_lokal);
    else {
        var id = GetURLParameter('id'),
            vid = GetURLParameter('vid'),
            coid = GetURLParameter('coid');

        pageTools(url_media_lokal + '/process/offering-letter', [
            [url_media_lokal, 'Dashboard'],
            ['#', 'Process'],
            [url_media_lokal + '/process/offering-letter', 'Offering Letter'],
            ['#', 'Edit Offering Letter'],
        ]);
        tabSwitcher(["employment-details-tab", "remuneration-benefits-tab", "onboarding-details-tab"], "all true");
        
        getCandidate(id);
        
        getMasterData(coid);
        // getDistrict();
        offeringLetterForm(vid, coid, id);
    }
});

// Get Offering Letter detail's
function getDetail(coid) {
    $.ajax({
        method: "post",
        url: url_api_mika + '/offering/detail-offering',
        data: { candidate_offering_id: decryptParameterURL(coid) },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $("#join_date").val(response.data.join_date).trigger('change');
            $("#emp_type").val(response.data.job_type).trigger("change");
            $("#job_level").val(response.data.job_level_id).trigger("change");
            $("#city").val(response.data.city_id).trigger("change");

            if (response.data.detail_salary != null) {
                $("#base_salary").val(response.data.detail_salary.main[0].value.toString().replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ","));
                $("#allowance").val(response.data.detail_salary.main[1].value.toString().replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ","));
                // $("#transport_allowance").val(response.data.detail_salary.main[2].value.toString().replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ","));
                // $("#bc_potential").val(response.data.detail_salary.main[3].value.toString().replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ","));

                // if (response.data.detail_salary.benefits != null) {
                //     let benefits = response.data.detail_salary.benefits;
                //     for (let i = 0; i < benefits.length; i++) {
                //         if (benefits[0].value == 1) $("#health_insurance").prop("checked", true);
                //         if (benefits[1].value == 1) $("#bpjs_ketenagakerjaan").prop("checked", true);
                //         if (benefits[2].value == 1) $("#work_equipment").prop("checked", true);
                //         if (benefits[3].value == 1) $("#religious_holiday_allowance").prop("checked", true);
                //         if (benefits[4].value == 1) $("#stock_options").prop("checked", true);
                //         if (benefits[5].value == 1) {
                //             $("#other_benefit").prop("checked", true).trigger('change');
                //             // $('.other-benefit').show()
                //             $("#other_benefit_detail").val(benefits[6].value).trigger('change');
                //         }
                //     }
                // }
            }
        },
    });
}

// Get Candidate detail's
function getCandidate(id) {
    $('#btn-view-profile').attr('href', '/candidate/profile?id=' + id);

    $.ajax({
        method: "post",
        url: url_api + '/candidate/detail-candidate-simple',
        data: { candidate_id: decryptParameterURL(id) },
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
        },
    });
}

// Form Offering Letter preparation
function offeringLetterForm(vid, coid, id) {
    vid = decryptParameterURL(vid);
    coid = decryptParameterURL(coid);
    id = decryptParameterURL(id);
    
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
        submitHandler: function(form, event) {
            event.preventDefault();
            // alert('tes')
            // console.log($('#form-employment-details').valid());
            if ($('#form-employment-details').valid()){
                var formData = $('#form-employment-details').serializeArray();
                formData.push({ name: "vacancy_id", value: vid }, { name: "candidate_offering_id", value: coid }, { name: "candidate_id", value: id })

                $('#btn-submit').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                $.ajax({
                    method: "post",
                    url: url_media_lokal + "/process/offering-letter/form/update",
                    data: formData,
                    success: function(response) {
                        if (response.code == "200") {
                            getToast("letter-blue", "Offering Letter has been Sent!", "Candidate status has been updated!", "success");
                            switchPage('Add New Submenu', url_media_lokal + '/process/offering-letter');
                        } else {
                            errorSwal(response)
                        }
                    },
                    error: function() {
                        errorSwal()
                    }
                }).always(function() {
                    $('#btn-submit').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
                });
            }
            else{
                tabFocusInvalid('employment-details');
            }
        }
    })

    $("input").on("change", function(){
        $(this).closest('.form-group').find('.form-text').html('');
    })

    $("select").on("change", function(){
        $(this).closest('.form-group').find('.form-text').html('');
    })

    
    // Tab 2
    // $("#form-remuneration-benefits").validate({
    //     ignore: [],
    //     rules: {
    //         base_salary: { 
    //             required: true, 
    //             number: true,
    //         },
    //         position_allowance: { 
    //             number: true,
    //         },
    //         transport_allowance: { 
    //             number: true,
    //         },
    //         bc_potential: { 
    //             number: true,
    //         },
    //         other_benefit_detail: { 
    //             number: true,
    //         },
    //     },
    //     messages: {
    //         base_salary: { 
    //             required: 'Base Salary is required', 
    //             number: "Please input a valid number",
    //         },
    //         position_allowance: { 
    //             number: "Please input a valid number",
    //         },
    //         transport_allowance: {
    //             number: "Please input a valid number",
    //         },
    //         bc_potential: { 
    //             number: "Please input a valid number",
    //         },
    //         other_benefit_detail: { 
    //             required: 'Other Benefit is required', 
    //             number: "Please input a valid number",
    //         },
    //     },
    //     errorPlacement: function(error, element) {
    //         $(element).closest('.form-group').find('.form-text').html(error.html());
    //     },
    //     success: function(label, element) {
    //         $(element).closest('.form-group').find('.form-text').html('');
    //     },
    //     submitHandler: function(form, event) {
    //         event.preventDefault();

    //         tabUnlockNext('onboarding-details', 2);
    //     },
    // });

    // Tab 3
    // $("#form-onboarding-details").validate({
    //     rules: {
    //         pic:      { required: true },
    //         toa:      { required: true },
    //         location: { required: true },
    //     },
    //     messages: {
    //         pic:      { required: 'Person In Charge (PIC) is required' },
    //         toa:      { required: 'Time of Arrival is required' },
    //         location: { required: 'Location is required' },
    //     },
    //     errorPlacement: function(error, element) {
    //         $(element).closest('.form-group').find('.form-text').html(error.html());
    //     },
    //     success: function(label, element) {
    //         $(element).closest('.form-group').find('.form-text').html('');
    //     },
    //     submitHandler: function(form, event) {
    //         event.preventDefault();

    //         if ($('#form-employment-details').valid()) {
    //             tabFocusInvalid('employment-details')
    //         } else if ($('#form-remuneration-benefits').valid()) {
    //             tabFocusInvalid('remuneration-benefits')
    //         } else {
    //             var formData = $('#form-employment-details, #form-remuneration-benefits, #form-onboarding-details').serialize();
    //             formData.push({ name: "vacancy_id", value: decryptParameterURL(vid) }, { name: "candidate_offering_id", value: decryptParameterURL(coid) }, { name: "candidate_id", value: decryptParameterURL(id) })

    //             $('#btn-submit').addClass('spinner spinner-white spinner-right').attr('disabled', true);
    //             $.ajax({
    //                 method: "post",
    //                 url: url_media_lokal + "/process/offering-letter/form/update",
    //                 data: formData,
    //                 success: function(response) {
    //                     if (response.code == "200") {
    //                         getToast("letter-blue", "Offering Letter has been Sent!", "Candidate status has been updated!", "success");
    //                         switchPage('Add New Submenu', url_media_lokal + '/process/offering-letter');
    //                     } else {
    //                         errorSwal(response)
    //                     }
    //                 },
    //                 error: function() {
    //                     errorSwal()
    //                 }
    //             }).always(function() {
    //                 $('#btn-submit').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
    //             });
    //         }
    //     },
    // });

    // Validation trigger
    // $("#form-employment-details .form-control, #form-remuneration-benefits .form-control, #form-onboarding-details .form-control").on('change keyup', function(e) {
    //     $(this).valid();

    //     if ($(e.target).is('#start_date')) $('#end_date').valid();
    //     else if ($(e.target).is('#end_date')) $('#start_date').valid();
    //     else if ($(e.target).is('#end_date')) $('#expiry_date').valid();
    // })

    // required other benefit
    // $("[name='other_benefit']").change(function() {
    //     if ($(this)[0].checked) {
    //         $('.other-benefit').show();
    //         $('#other_benefit_detail').rules('add', { required: true });
    //     } else {
    //         $('.other-benefit').hide();
    //         $('#other_benefit_detail').rules('remove', 'required');
    //     }
    // });
}

// Get District
function getDistrict() {
    $("#city").on('change', function(e) {
        spinnerSelect2('add', 'district');

        $.ajax({
            url: url_api + "/master/district-by-city",
            type: "POST",
            dataType: "json",
            data: {
                new_city_id: $("#city").find(':selected').data("city")
            },
            beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
            success: function(response) {
                let el = $("#district");

                el.html("<option disabled selected></option>");
                $.each(response.data, function(key, value) {
                    el.append("<option value=" + value.district_id + ">" + titleCase(value.district_name) + "</option>");
                });

                spinnerSelect2('remove', 'district');
            }
        })
    })
}

// Working Hour type
function whType(type) {
    $('#wh_type').html(type);
    $('[name="wh_type"]').val(type);
}

// Suggestion
function autocomplete(inp) {
    var currentFocus;

    inp.addEventListener("input", function(e) {
        var keyword = inp.value;
        $.ajax({
            url: url_api + "/tools/location/suggest",
            type: "POST",
            dataType: "json",
            data: { keyword: keyword },
            beforeSend: function(xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            success: function(data) {
                var tmp_locs = [];
                $.each(data.data, function(key, value) {
                    tmp_locs.push(value.address);
                });

                suggestInput(keyword, tmp_locs)
            },
        });

    });

    inp.addEventListener("keydown", function(e) {
        var x = document.getElementById(inp.id + "autocomplete-list");
        if (x) x = x.getElementsByTagName("div");
        if (e.keyCode == 40) {
            currentFocus++;
            addActive(x);
        } else if (e.keyCode == 38) { //up
            currentFocus--;
            addActive(x);
        } else if (e.keyCode == 13) {
            e.preventDefault();
            if (currentFocus > -1) {
                if (x) x[currentFocus].click();
            }
        }
    });

    function suggestInput(keyword, arr) {
        var a, b, i, val = keyword;

        closeAllLists();
        if (!val) { return false; }
        currentFocus = -1;

        a = document.createElement("DIV");
        a.setAttribute("id", inp.id + "autocomplete-list");
        a.setAttribute("class", "autocomplete-items overflow-auto");
        a.setAttribute("style", "max-height: 200px;");

        inp.parentNode.appendChild(a);

        if (arr.length < 1) closeAllLists();
        for (i = 0; i < arr.length; i++) {
            b = document.createElement("DIV");
            b.className += 'hoverable bg-hover-secondary border-radius-8 px-2 py-1';
            b.innerHTML += arr[i];
            b.innerHTML += "<input type='hidden' value='" + arr[i] + "'>";
            b.addEventListener("click", function(e) {
                $('[name="location"]').val(this.getElementsByTagName("input")[0].value);
                closeAllLists();
            });

            a.appendChild(b);
        }
    }

    function addActive(x) {
        if (!x) return false;
        removeActive(x);
        if (currentFocus >= x.length) currentFocus = 0;
        if (currentFocus < 0) currentFocus = (x.length - 1);
        x[currentFocus].classList.add("autocomplete-active");
    }

    function removeActive(x) {
        for (var i = 0; i < x.length; i++) {
            x[i].classList.remove("autocomplete-active");
        }
    }

    function closeAllLists(elmnt) {
        var x = document.getElementsByClassName("autocomplete-items");
        for (var i = 0; i < x.length; i++) {
            if (elmnt != x[i] && elmnt != inp) {
                x[i].parentNode.removeChild(x[i]);
            }
        }
    }

    document.addEventListener("click", function(e) {
        closeAllLists(e.target);
    });
}