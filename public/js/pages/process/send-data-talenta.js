var idCandidate = ""
var idVacancy = ""

$(document).ready(function () {
    if (!checkParams(['vid', 'id'])) switchPage('Add New Menu', url_media_lokal);
    else {
        var vid       = GetURLParameter('vid');
        var id        = GetURLParameter('id');

        idCandidate   = id;
        idVacancy     = vid;

        pageTools(url_media_lokal + '/process/onboarding', [
            [url_media_lokal, 'Dashboard'],
            ['#', 'Process'],
            [url_media_lokal + '/process/onboarding', 'Onboarding'],
            ['#', 'Talenta Form'],
        ]);


        // loaderForm($("#preloader"), "show");


        getDataMaster(id, vid)

        $("#form-employee").validate({
            ignore: [],
            rules: {
            },
            errorPlacement: function (error, element) {
                $(element).closest('.form-group').find('.form-text').html(error.html());
            },
            success: function (label, element) {
                $(element).closest('.form-group').find('.form-text').html('');
            },
            submitHandler: function (form, event) {
                event.preventDefault();

                if ($(form).valid()) {
                    let formData = $(form).serializeArray();
                    let btnSubmit = $(form).closest('form').find(':submit');
                    btnSubmit.addClass('spinner spinner-white spinner-right').attr('disabled', true);

                    formData.push({
                        name: 'candidate_id',
                        value: decryptParameterURL(id)
                    }, {
                        name: 'vacancy_id',
                        value: decryptParameterURL(vid)
                    },)

                    $.ajax({
                        method: "post",
                        url: url_media_lokal + "/process/talenta/submit-data",
                        data: formData,
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        success: function (response) {
                            if (response.meta.code == "200") {
                                getToast("", "Data Saved", "", "success");
                               setTimeout(() => {
                                    window.location.href = url_media_lokal + '/process/onboarding'
                                }, 2000);
                            } else {
                                errorSwal(response)
                            }
                        },
                        error: function () {
                            errorSwal()
                        }
                    }).always(function () {
                        btnSubmit.removeClass('spinner spinner-white spinner-right').attr('disabled', false);
                    });
                }
            },
        })
    }
});

var getDataMaster = async function (id, vid) {


    await getDataCandidate(id, vid)


}

var getBranch = function (branch) {
    $.ajax({
        url: url_api + "/talenta/get-branch",
        type: "GET",
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        success: function (response) {

            $.each(response.data, function (key, value) {
                let selected = '';
                if(value.id == branch)selected="selected='selected'"
                $("#branch").append("<option "+selected+" value='" + value.id + "'>" + value.name + "</option>");
            });

        },
    });
}

var getBank = function () {
    $.ajax({
        url: url_api + "/talenta/get-bank",
        type: "GET",
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        success: function (response) {
            $.each(response.data, function (key, value) {
                $("#bank_name").append("<option value='" + value.id + "'>" + value.name + "</option>");

            });

        },
    });
}

var getOrganization = function (orgname) {
    $.ajax({
        url: url_api + "/talenta/get-organization",
        type: "GET",
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        success: function (response) {
            $.each(response.data, function (key, value) {
                let selected = '';
                if(value.name == orgname)selected="selected='selected'"
                $("#organization_name").append("<option "+selected+" value='" + value.name + "'>" + value.name + "</option>");
            });

        },
    });
}

var getJobPosition = function (jobposition) {
    $.ajax({
        url: url_api + "/talenta/get-jobposition",
        type: "GET",
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        success: function (response) {
            $.each(response.data, function (key, value) {
                let selected = '';
                if(value.name == jobposition)selected="selected='selected'"
                $("#job_position").append("<option "+selected+" value='" + value.name + "'>" + value.name + "</option>");
            });


        },
    });
}

var getJobLevel = function (job_level) {
    $.ajax({
        url: url_api + "/talenta/get-joblevel",
        type: "GET",
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        success: function (response) {
            $.each(response.data, function (key, value) {
                let selected = '';
                if(value.title == job_level)selected="selected='selected'"
                $("#job_level").append("<option "+selected+" value='" + value.title + "'>" + value.title + "</option>");

            });

        },
    });
}

var getDataCandidate = function (id, vid) {
    id = decryptParameterURL((id))
    vid = decryptParameterURL(vid)

    $.ajax({
        method: 'POST',
        url: url_api + '/candidate/get-detail',
        dataType: "json",
        data: {
            'candidate_id': id,
            'vacancy_id': vid,
        },
        beforeSend: function (xhr) {
            xhr.setRequestHeader("Authorization", "Bearer " + token);
            loaderForm($("#preloader"), "show");
        },
        success: async function (response) {

            await getBranch(response.data.talenta_data.branch)
            await getOrganization(response.data.talenta_data.organization_name)
            await getJobPosition(response.data.talenta_data.job_position)
            await getJobLevel(response.data.talenta_data.job_level)

            $('.select2').select2({
                width: '100%',
                allowClear: true
            });
            await setDataCandidate(response.data)
            loaderForm($("#preloader"), "hide");
        },
        error: function () {
        }
    })
}

function setDataCandidate(params) {
    let data    = params;
    let talenta = data.talenta_data
    let id      = decryptParameterURL(idCandidate);
    let vid     = decryptParameterURL(idVacancy);

    //$(".select2").val(null).trigger("change");

    if(talenta.first_name)$("#form-employee [name=first_name]").val(talenta.first_name);
    if(talenta.last_name)$("#form-employee [name=last_name]").val(talenta.last_name);
    if(talenta.email){ $("#form-employee [name=email]").val(talenta.email); }
    if(talenta.date_of_birth){ $("#form-employee [name=date_of_birth]").val(talenta.date_of_birth); }
    if(talenta.gender){ $("#form-employee [name=gender] option[data='" + talenta.gender + "']").prop('selected', true).trigger("change"); }
    if(talenta.marital_status){ $("#form-employee [name=marital_status] option[data='" + talenta.marital_status + "']").prop('selected', true).trigger("change"); }
    if(talenta.place_of_birth){ $("#form-employee [name=place_of_birth]").val(talenta.place_of_birth); }
    if(talenta.home_phone_number)$("#form-employee [name=home_phone_number]").val(talenta.home_phone_number);
    if(talenta.mobile_phone_number){ $("#form-employee [name=mobile_phone_number]").val(talenta.mobile_phone_number); }
    if(talenta.blood_type){ $("#form-employee [name=blood_type] option[data='" + talenta.blood_type + "']").prop('selected', true).trigger("change"); }
    if(talenta.religion){ $("#form-employee [name=religion] option[data='" + talenta.religion + "']").prop('selected', true).trigger("change"); }
    if(talenta.employment_status){ $("#form-employee [name=employment_status] option[data='" + talenta.employment_status + "']").prop('selected', true).trigger("change"); }
    if(talenta.join_date){ $("#form-employee [name=join_date]").val(talenta.join_date); }
    if(talenta.end_employment_status_date)$("#form-employee [name=end_employment_status_date]").val(talenta.end_employment_status_date)
    if(talenta.citizen_id_type){ $("#form-employee [name=citizen_id_type]").val(talenta.citizen_id_type); }
    if(talenta.citizen_id){ $("#form-employee [name=citizen_id]").val(talenta.citizen_id); }
    if(talenta.citizen_id_expired_date){ $("#form-employee [name=citizen_id_expired_date]").val(talenta.citizen_id_expired_date); }
    if(talenta.citizen_address){ $("#form-employee [name=citizen_address]").val(talenta.citizen_address); }
    if(talenta.residential_address){ $("#form-employee [name=residential_address]").val(talenta.residential_address); }
    if(talenta.postal_code){ $("#form-employee [name=postal_code]").val(talenta.postal_code); }
    if(talenta.basic_salary){ $("#form-employee [name=basic_salary]").val(talenta.basic_salary); }
    if(talenta.ptkp_status){ $('#form-employee [name=ptkp_status]').val(talenta.ptkp_status).trigger('change'); }
    if(talenta.tax_configuration){ $('#form-employee [name=tax_configuration]').val(talenta.tax_configuration).trigger('change'); }
    if(talenta.type_salary){ $('#form-employee [name=type_salary]').val(talenta.type_salary).trigger('change'); }
    if(talenta.salary_configuration){ $('#form-employee [name=salary_configuration]').val(talenta.salary_configuration).trigger('change'); }
    if(talenta.jht_configuration){ $('#form-employee [name=jht_configuration]').val(talenta.jht_configuration).trigger('change'); }
    if(talenta.employee_tax_status){ $('#form-employee [name=employee_tax_status]').val(talenta.employee_tax_status).trigger('change'); }
    if(talenta.jp_configuration){ $('#form-employee [name=jp_configuration]').val(talenta.jp_configuration).trigger('change'); }
    if(talenta.npp_bpjs_ketenagakerjaan){ $('#form-employee [name=npp_bpjs_ketenagakerjaan]').val(talenta.npp_bpjs_ketenagakerjaan); }
    if(talenta.overtime_status){ $('#form-employee [name=overtime_status]').val(talenta.overtime_status).trigger('change'); }
    if(talenta.bpjs_kesehatan_config){ $('#form-employee [name=bpjs_kesehatan_config]').val(talenta.bpjs_kesehatan_config).trigger('change'); }
    if(talenta.payment_schedule){ $("#form-employee [name=payment_schedule]").val(talenta.payment_schedule); }
    if(talenta.npwp){ $("#form-employee [name=npwp]").val(talenta.npwp); }
    if(talenta.bpjs_ketenagakerjaan){ $("#form-employee [name=bpjs_ketenagakerjaan]").val(talenta.bpjs_ketenagakerjaan); }
    if(talenta.bpjs_kesehatan){ $("#form-employee [name=bpjs_kesehatan]").val(talenta.bpjs_kesehatan); }
    if(talenta.taxable_date){ $("#form-employee [name=taxable_date]").val(talenta.taxable_date); }
    if(talenta.overtime_working_day_default){ $("#form-employee [name=overtime_working_day_default]").val(talenta.overtime_working_day_default); }
    if(talenta.overtime_day_off_default){ $("#form-employee [name=overtime_day_off_default]").val(talenta.overtime_day_off_default); }
    if(talenta.overtime_national_holiday_default){ $("#form-employee [name=overtime_national_holiday_default]").val(talenta.overtime_national_holiday_default); }
    if(talenta.beginning_netto){ $("#form-employee [name=beginning_netto]").val(talenta.beginning_netto); }
    if(talenta.pph21_paid){ $("#form-employee [name=pph21_paid]").val(talenta.pph21_paid); }
    if(talenta.bpjs_ketenagakerjaan_date){ $("#form-employee [name=bpjs_ketenagakerjaan_date]").val(talenta.bpjs_ketenagakerjaan_date); }
    if(talenta.bpjs_kesehatan_date){ $("#form-employee [name=bpjs_kesehatan_date]").val(talenta.bpjs_kesehatan_date); }
    if(talenta.jp_date){ $("#form-employee [name=jp_date]").val(talenta.jp_date); }
    if(talenta.prorate_type){ $("#form-employee [name=prorate_type]").val(talenta.prorate_type); }
    if(talenta.invite_ess){ $('#form-employee [name=invite_ess]').val(talenta.invite_ess).trigger('change'); }


}

function refreshDataCandidate() {
    loaderForm($("#preloader"), "show");
    $.ajax({
        method: "post",
        url: url_api + "/candidate/get-detail",
        data: {
            candidate_id: decryptParameterURL(idCandidate),
            vacancy_id: decryptParameterURL(idVacancy),
        },
        beforeSend: function (xhr) {
            xhr.setRequestHeader("Authorization", "Bearer " + token);
            loaderForm($("#preloader"), "show");
        },
        success: function (response) {
            loaderForm($("#preloader"), "hide");
            if (response.meta.code == "200") {
                getToast("", "Data Refreshed", "", "success");

                setDataCandidate(response.data)
            } else {
                errorSwal(response)
            }
        },
        error: function () {
            errorSwal()
        }
    }).always(function () {
        loaderForm($("#preloader"), "hide");
    });;
}
