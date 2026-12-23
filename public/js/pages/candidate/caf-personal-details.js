"use strict";

$(document).ready(function() {
    personalDetails = true;
});

// Get Personal Details
function getPersonalDetails(data) {
    $('#email_address').val(data.email);
    $('#full_name').val(data.full_name);
    $('#birth_place').val(data.pob);
    $('#tmp_birth_date').val(moment(new Date(data.dob)).format('DD/MM/YYYY'));
    $('#birth_date').val(data.dob);
    $('#mobile_phone_number').val(data.phone);
    $('#gender').val(data.gender);
    $('#current_address').val(data.home_address);
    $('#marital_place').val(data.married_place);
    $('#marital_year').val(data.married_year);
    $('#marital_children').val(data.num_children);
    // $('#driving_license').val(data.driving_license);
    $('#owned_vehicle').val(data.owned_vehicle);
    // $('#type_vehicle').val(data.type_vehicle);
    $('#residential_status').val(data.residential_status);
    $('#heavy_illness').val(data.illness);
    $('#heavy_illness_desc').val(data.illness_specify);
    $('#heavy_accident_record').val(data.accident);
    $('#heavy_accident_record_my').val(data.accident_month_year);
    $('#smoking').val(data.smoking);

    $('#marital').val( function() { 
        return getSelectbyDataText(this, data.marital_status_eng) 
    });
    $('#religion').val( function() { 
        return getSelectbyDataText(this, data.religion_desc_en) 
    });

    // ethnic
    var master_ethnic = master_data.ethnic || [];
    master_ethnic.forEach((value, key) => {
        $("#ethnic").append("<option value="+ value.ethnic_id +" "+ (value.ethnic_desc == data.ethnic_desc ? 'selected' : '') +">" + value.ethnic_desc +"</option>");
    });

    let driving_license = data.driving_license;
    driving_license = driving_license ? driving_license.split(',') : [];
    (driving_license).forEach(value => {
        $('#form-personal-details [name="driving_license[]"][value='+ value +']').prop('checked', true);
    });

    let owned_vehicle_type = data.type_vehicle;
    owned_vehicle_type = owned_vehicle_type ? owned_vehicle_type.split(',') : [];
    (owned_vehicle_type).forEach(value => {
        $('#form-personal-details [name="owned_vehicle_type[]"][value='+ value +']').prop('checked', true);
    });

    $('#form-personal-details .form-control').trigger('change');
}

// Form Personal Details
function formPersonalDetails() {
    // select2
    $('#form-personal-details .select2, #form-vacancy-details .select2').select2({ width: '100%' })
    
    // birthdate
    $('#form-personal-details [name=tmp_birth_date]').datepicker({
        rtl: KTUtil.isRTL(),
        todayHighlight: true,
        orientation: "bottom left",
        templates: arrows,
        endDate: new Date(),
        format: 'dd/mm/yyyy',
        autoclose: true,
    }).on("changeDate", function(e) {
        let date = moment(new Date(e.date)).format('YYYY-MM-DD');
        $('[name="birth_date"]').val(date);
    });

    // marital
    $('#form-personal-details [name=marital]').on('change', function() {
        let val = this.value;

        if (val == '3') {
            $('#marital_add').show();
            $('#marital_place').rules('add', { required: true });
            $('#marital_year').rules('add', { required: true });
            $('#marital_children').rules('add', { required: true });
        } else {
            $('#marital_add').hide();
            $('#marital_place').rules('remove', 'required');
            $('#marital_year').rules('remove', 'required');
            $('#marital_children').rules('remove', 'required');
        }
    })
    $('#form-personal-details [name=marital_year]').datepicker({
        todayHighlight: true,
        orientation: "bottom left",
        templates: arrows,
        format: "yyyy",
        viewMode: "years", 
        minViewMode: "years",
        endDate: new Date(),
        autoclose: true,
    });

    // owned vehicle
    $('#form-personal-details [name=owned_vehicle]').on('change', function() {
        let val = this.value;

        if (val == '1') {
            $('#owned_vehicle_add').show();
            $('#form-personal-details [name="owned_vehicle_type[]"]').rules('add', { checkboxAtLeastOne: "[name='owned_vehicle_type[]']" });
        } else {
            $('#owned_vehicle_add').hide();
            $('#form-personal-details [name="owned_vehicle_type[]"]').rules('remove', 'checkboxAtLeastOne');
        }
    })

    // heavy illness
    $('#form-personal-details [name=heavy_illness]').on('change', function() {
        let val = this.value;

        if (val == '0') {
            $('#heavy_illness_add').show();
            $('#heavy_illness_desc').rules('add', { required: true });
        } else  {
            $('#heavy_illness_add').hide();
            $('#heavy_illness_desc').rules('remove', 'required');
        }
    })

    // heavy accident record
    $('#form-personal-details [name=heavy_accident_record]').on('change', function() {
        let val = this.value;

        if (val == '0') {
            $('#heavy_accident_record_add').show();
            $('#heavy_accident_record_my').rules('add', { required: true });
        } else {
            $('#heavy_accident_record_add').hide();
            $('#heavy_accident_record_my').rules('remove', 'required');
        }
    })
    $('#form-personal-details [name=heavy_accident_record_my]').datepicker({
        todayHighlight: true,
        orientation: "bottom left",
        templates: arrows,
        endDate: new Date(),
        format: 'mm/yyyy',
        autoclose: true,
        viewMode: "months", 
        minViewMode: "months"
    });

    // Form Validation
    $('#form-personal-details').validate({
        ignore: [],
        rules: {
            full_name: { required: true },
            marital: { required: true },
            marital_children: { number: true },
            gender: { required: true },
            birth_place: { required: true },
            birth_date: { required: true },
            current_address: { required: true },
            mobile_phone_number: { 
                required: true, 
                number: true
            },
            email_address: { 
                required: true, 
                email: true
            },
            owned_vehicle: { required: true },
            heavy_illness: { required: true },
            heavy_accident_record: { required: true },
            ethnic: { required: true },
            religion: { required: true },
            smoking: { required: true },
        },
        messages: {
            full_name: { required: "Full Name is required" },
            marital: { required: "Marital Status is required" },
            marital_place: { required: "Marital Place Status is required" },
            marital_year: { required: "Marital Year Status is required" },
            marital_children: { 
                required: "No. of Children Status is required", 
                number: "Please input a valid number"
            },
            gender: { required: "Gender is required" },
            birth_place: { required: "Birth Place is required" },
            birth_date: { required: "Birth Date is required" },
            current_address: { required: "Current Address is required" },
            email_address: { 
                required: "Email Address is required", 
                email: "Please input a valid email"
            },
            mobile_phone_number: { 
                required: "Mobile Phone Number is required", 
                number: "Please input a valid number"
            },
            owned_vehicle: { required: "Owned Vehicle is required" },
            "owned_vehicle_type[]": { checkboxAtLeastOne: "Vehicle Type is required" },
            heavy_illness: { required: "Heavy Illness is required" },
            heavy_illness_desc: { required: "Please specify if you have Heavy Illness" },
            heavy_accident_record: { required: "Heavy Accident Record is required" },
            heavy_accident_record_my: { required: "Month & Year of Heavy Accident Record is required" },
            ethnic: { required: "Ethnic / Race is required" },
            religion: { required: "Religion is required" },
            smoking: { required: "Smoking is required" },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            var formData = $(form).serializeArray();
            formData.push({
                name: 'param_ep',
                value: param_ep
            });
            formData.push({
                name: 'param_ci',
                value: param_ci
            });

            $(form).find('[type=submit]').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            $.ajax({
                ignore: [],
                type: "POST",
                url: url_media_lokal + "/candidate-application-form/personal-details/update",
                data: formData,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (response.code == '200') {
                        getToast("", "Personal Details has been Updated!", "Personal Details has been Updated", "success");
                        tabUnlockNext('family-details', 1);
                    } else {
                        errorSwal(response);
                    }
                },
            }).always(function() {
                $(form).find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            });
        }
    });

    // Validation trigger
    $("#form-personal-details .form-control").on('change keyup', function(e) {
        $(this).valid();
    });

    personalDetailsReady = true;
}