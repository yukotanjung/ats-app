// "use strict";
var today = new Date();
var active_tab = [];
var additional_remuneration_tmp = [];
var additional_remuneration = [];
var remuneration_tmp = [];
var remuneration = [];
var arrows =  {
    leftArrow: '<i class="la la-angle-left"></i>',
    rightArrow: '<i class="la la-angle-right"></i>'
};

var formDatePicker = function() {

    // Date Picker
    var dtpicker = function() {
        $("#start_date").datepicker({
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows,
            format: "yyyy-mm-dd",
            autoclose: true,
        });

        $("#end_date").datepicker({
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows,
            format: "yyyy-mm-dd",
            autoclose: true,
        });

        $("#due_date").datepicker({
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows,
            format: "yyyy-mm-dd",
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

    return {
        init: function() {
            dtpicker();
            tpicker();
        }
    };
}();

var getAdditionalRemuneration = function(department_id) {
    $.ajax({
        url: url_api + "/offering/list-child-remuneration",
        type: "POST",
        data: {
            type: 'a',
            department: department_id,
        },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            additional_remuneration_tmp = response.data
            additional_remuneration = response.data
        }
    })
};

var getRemuneration = function(department_id) {
    $.ajax({
        url: url_api + "/offering/list-child-remuneration",
        type: "POST",
        data: {
            type: 'm',
            department: department_id,
        },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            remuneration_tmp = response.data
            remuneration = response.data
        }
    })
};

async function getMasterData () {
    const getMasterPromise = new Promise((resolve, reject) => {
        $.ajax({
          url: url_api + "/master/all-master-dynamic",
          type: "POST",
          data: {
            binar_job_type: 1
          },
          beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
          success: function (response) {
            console.log(response.data , "data")
            let job_type = response.data.binar_job_type
            job_type.forEach((jobType, index) => {
                const { job_type_desc, job_type_id } = jobType
                $("#emp_type").append(`<option value="${job_type_id}">${job_type_desc}</option>`)
            })
            resolve();
          },
          error: reject,
        });
      });

    const getJobLevelPromise = new Promise((resolve, reject) => {
        $.ajax({
            url: url_api + "/master/all-job-level",
            type: "GET",
            dataType: "json",
            beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
            success: async function(response) {
                // Job Level
                $.each(response.data, function(key, value) {
                    $("#job_level").append("<option value=" + value.job_level_id + ">" + value.grade + " - " + value.job_level_desc + "</option>");
                });
                $("#job_level").attr("disabled", false);
                resolve();
            },
            error: reject
        });
    });
  
    const getUserListPromise = new Promise((resolve, reject) => {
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
                resolve();
            },
            error: reject,
        });
    });
  
    try {
        await Promise.all([getMasterPromise, getJobLevelPromise, getUserListPromise]);
        formatCurrency();
        formDatePicker.init();
    } catch (error) {
      console.error(error);
    }
};  

// Get Candidate detail's
function getCandidate(id, vid, coid) {
    vid = decryptParameterURL(vid);
    coid = decryptParameterURL(coid);

    $('#btn-view-profile').attr('href', '/candidate/profile?id=' + id);
    $.ajax({
        method: "post",
        url: url_api + '/candidate/detail-candidate-simple',
        data: { candidate_id: decryptParameterURL(id) },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $('#candidate_id').val(decryptParameterURL(id));
            $('#vacancy_id').val(vid);
            $('#candidate_offering_id').val(coid);
            $('#candidate_photo').attr('src', url_photo + '/' + response.data.photo);
            $('#candidate_name').html(response.data.full_name);
            $('#candidate_gender').html(response.data.gender);
            $('#candidate_age').html(response.data.age);
            $('#candidate_phone').html(response.data.phone);
            $('#candidate_email').html(response.data.email);
            $('#candidate_location').html(response.data.city_name + ', ' + response.data.province_name);

            $('#full_name').val(response.data.full_name);

            $('#loading-candidate').hide();
            $('#candidate').show();
        },
    });
};

// Get Detail Offering
async function getDetailOffering(coid) {
  coid = decryptParameterURL(coid)

  await $.ajax({
    method: "post",
    url: url_api_mika + '/offering/detail-offering',
    data: { candidate_offering_id: coid },
    beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
    success: function(response) {
        const { 
          vacancy_name,
          department_desc,
          department_id,
          employer_id
         } = response.data;
         console.log(response.data)
        $('#position').html(vacancy_name);
        $('#department_desc').html(`( ${department_desc} )`);
        $('#department_id').val(department_id);
        $('#employer_id').val(employer_id)

        getAdditionalRemuneration(department_id);
        getRemuneration(department_id);
    },
  });
};

$(document).ready(async function() {
    if (!checkParams(['vid', 'id', 'coid'])) return switchPage('Add New Menu', url_media_lokal);
    try {
      // var iid   = GetURLParameter('iid');
      var vid   = GetURLParameter('vid');
      var id    = GetURLParameter('id');
      var coid  = GetURLParameter('coid');

      pageTools(url_media_lokal + '/process/offering-letter', [
          [url_media_lokal, 'Dashboard'],
          ['#', 'Process'],
          [url_media_lokal + '/process/offering-letter', 'Offering Letter'],
          ['#', 'Offering Letter Form'],
      ]);
      tabSwitcher(["employment-details-tab", "remuneration-benefits-tab", "onboarding-details-tab"], "all true");

      $("#form-employment-details .select2").not(".additional-remuneration").select2({
          width: "100%",
          allowClear: true,
      });

      $('.summernote').summernote(snOptions);

      getCandidate(id, vid, coid);
      offeringLetterForm(vid);
      await getDetailOffering(coid);
      await getMasterData();
      additionalRemunerationRepeater();
      formatCurrency();
      // await setValueAdditionalRemuneration(additional_remuneration);
      // getDistrict();

      $("#parent").removeClass("overlay-block");
      $("#spinner").attr("hidden", true);
    } catch (error) {
    //   console.log("ERROR : ", error)
    }
});

// function formatIDR(data) {
//     return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(data)
// }

async function setValueRemuneration(data) {
    let base_salary = "";
    let pos_allowance = "";
    let phone_allowance = "";
    let trans_allowance = "";

    data.forEach(el => {
        if(el.name == 'Base Salary') base_salary = el.value;
        if(el.name == 'Position Allowance') pos_allowance = el.value;
        if(el.name == 'Phone Allowance') phone_allowance = el.value;
        if(el.name == 'Transport Allowance') trans_allowance = el.value;
    });

    $("[name=base_salary]").val(base_salary).trigger("change");
    $("[name=position_allowance]").val(pos_allowance).trigger("change");
    $("[name=phone_allowance]").val(phone_allowance).trigger("change");
    $("[name=transport_allowance]").val(trans_allowance).trigger("change");
}

async function setValueAdditionalRemuneration(data) {
    let el_list = $('#additional_remuneration_repeater [data-repeater-list="additional_remuneration_repeater"]')
    let default_html = `<div data-repeater-item class="item-additional-remuneration">
        <div class="d-flex mb-4">
            <div class="flex-root form-group pl-0 m-0 col-6">
                <select class="form-control select2 additional-remuneration" name="item_name"  data-placeholder="Chosee Item Name" placeholder="Chosee Item Name">
                    <option></option>
                </select>
                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
            </div>
            <div class="flex-root form-group pl-0 m-0 col-6">
                <input type="text" name='item_value' class="form-control input" placeholder="Item Value"/>
                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
            </div>
            <div class="d-flex form-group m-0 w-auto">
                <span class="cursor-pointer mt-1 ml-4" data-repeater-delete="additional_remuneration_repeater">
                    <iconify-icon icon="uit:times-circle" class="text-color-primary-red" width="30" height="30"></iconify-icon>
                </span>
            </div>
        </div>
    </div>`
    let html = [];
    el_list.empty();
    
    if (data.length > 0) {
        data.forEach(value => {
            let additional_remuneration_tmp_html  = default_html;
            additional_remuneration_tmp_html      = additional_remuneration_tmp_html.replace(`name="item_name"`, `name="item_name" data-value="`+ value.other_name +`"`);
            
            html.push(additional_remuneration_tmp_html);
        });
    } else {
        html.push(default_html);
    }
    
    el_list.html(html.join(''));
    additionalRemunerationRepeater(data);
};

// Form Offering Letter preparation
function offeringLetterForm(vid) {
    vid = decryptParameterURL(vid);
    let start_date = $("#start_date")[0];
    let end_date = $("#end_date")[0];

    $("#allowance").val('115000'.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ","));
    // Tab 1
    $("#form-employment-details").validate({
        ignore: [],
        rules: {
            emp_type:    { required: true },
            job_level:   { required: true },
            due_date:    { required: true },
            base_salary: { required: true },
            start_date:  { required: true, dateLessThan: end_date },
            end_date:    { required: true, dateGreaterThan: start_date }
        },
        messages: {
            emp_type:    { required: 'Employment Type is required' },
            job_level:   { required: 'Job Level is required' },
            due_date:    { required: 'Due date is required' },
            base_salary: { required: 'Base Salary is required' },
            start_date:  { 
                required: 'Start date is required',
                dateLessThan: 'Start date must be less than end date' 
            },
            end_date:    { 
                required: 'End date is required',
                dateGreaterThan: 'End date must be greater than start date' 
            }
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: async function(form, event) {
            event.preventDefault();

            if ($('#form-employment-details').valid()) {
                var formData = $(form).serializeArray();
                let tmp = ""
                let result = await formData.map(el => {
                    if(el.name == "additional_remuneration_repeater[0][item_value]" && !el.value) {
                        tmp = el
                    } else {
                        return el
                    }
                }).filter(el => el);

                $('#btn-submit').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                $.ajax({
                    method: "post",
                    url: url_media_lokal + "/process/offering-letter/form/submit",
                    data: result,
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
            }else{
                tabFocusInvalid('employment-details')
            }

        },
    });

    $("input").on("change", function(){
        $(this).closest('.form-group').find('.form-text').html('');
    });

    $("select").on("change", function(){
        $(this).closest('.form-group').find('.form-text').html('');
    });

    $("#job_level").change(function() {
        if(this.value) {
            additional_remuneration = additional_remuneration_tmp.filter(el => el.job_level_id == this.value);
            remuneration = remuneration_tmp.filter(el => el.job_level_id == this.value);
        } else {
            additional_remuneration = [];
            remuneration = [];
        }
        setValueAdditionalRemuneration(additional_remuneration);
        setValueRemuneration(remuneration);
    });

    $("#emp_type").change(function() {
        if(this.value == 3 || this.value == 4) {
            $("#position_allowance, #phone_allowance, #transport_allowance").hide().change();
        } else {
            $("#position_allowance, #phone_allowance, #transport_allowance").show().change();
        }
    });
};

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
};

// repeater approval
var additionalRemunerationRepeater = function (data) {
    let element = $("#additional_remuneration_repeater");
    element.repeater({
        initEmpty: false,
        isFirstItemUndeletable: true,

        show: function () {
            $(this).slideDown();
            // $(".select2-container").remove()
            $(this).find("[name=item_value").val("")
            let el_item_name = $(this).find(".form-control.select2");
            el_item_name.removeAttr("data-value")
            initElement(el_item_name);
        },

        hide: function (deleteElement) {
            $(this).slideUp(deleteElement);
        },
    });
    
    setTimeout(function() {
        element.find('.form-control.select2').each(function() {
            let item_name = this;
            initElement(item_name, null)
        });
        element.find('.form-control.input').each(function(key, value) {
            let item_value = this;
            if(data) {
                $(item_value).attr("readonly", true)
                $(item_value).val(data[key]?.value)
                initElement(null, item_value)
            }
        });
    }, 200);

    async function initElement(el, el2) {
        $(el).html("<option disabled selected></option>");
        await $.each(additional_remuneration, function (key, value) {
            $(el).append(
                '<option value="' + value.other_name + `" >` +
                    value.other_name +
                "</option>"
            );
        });

        await $(el).val(function() { 
            return getSelectbyDataText(this) 
        });
    
        function getSelectbyDataText(el) {
            let value = $(el).data('value');
        
            let val = $(el).find("option").filter(function() {
                return $(this).text() == value;
            }).val();
        
            return val;
        }

        $(el).trigger("change")
        $(el).select2({ width: "100%" });
        $(el).rules("add", {
            // required: true,
            notSameValue: ".form-control.additional-remuneration",
            messages: {
                // required: "Additional remuneration is required",
                notSameValue: "This additional remuneration is already selected",
            },
        });
    }

};