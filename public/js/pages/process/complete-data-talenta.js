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

        getDataCandidate(id, vid)
        getDataMaster()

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
                        url: url_media_lokal + "/process/talenta/save-employee-data",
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

var getDataMaster = function () {

    getBranch()
    getOrganization()
    getJobPosition()
    getJobLevel()

    $('.select2').select2({
        width: '100%',
        allowClear: true
    });

}

var getBranch = function () {
    $.ajax({
        url: url_api + "/talenta/get-branch",
        type: "GET",
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        success: function (response) {

            $.each(response.data, function (key, value) {
                $("#branch").append("<option value='" + value.id + "'>" + value.name + "</option>");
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

var getOrganization = function () {
    $.ajax({
        url: url_api + "/talenta/get-organization",
        type: "GET",
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        success: function (response) {
            $.each(response.data, function (key, value) {
                $("#organization_name").append("<option value='" + value.name + "'>" + value.name + "</option>");
            });

        },
    });
}

var getJobPosition = function () {
    $.ajax({
        url: url_api + "/talenta/get-jobposition",
        type: "GET",
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        success: function (response) {
            $.each(response.data, function (key, value) {
                $("#job_position").append("<option value='" + value.name + "'>" + value.name + "</option>");
            });

        },
    });
}

var getJobLevel = function () {
    $.ajax({
        url: url_api + "/talenta/get-joblevel",
        type: "GET",
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        success: function (response) {
            $.each(response.data, function (key, value) {
                $("#job_level").append("<option value='" + value.title + "'>" + value.title + "</option>");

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
        success: function (response) {

            loaderForm($("#preloader"), "hide");
            setDataCandidate(response.data)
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

    $(".select2").val(null).trigger("change");

    if(data.full_name){
        let fullName = data.full_name.split(/(\s+)/);
         $("#form-employee [name=first_name]").val(fullName[0]);
         $("#form-employee [name=last_name]").val(data.full_name.replace(fullName[0],''));
    }
    if(data.email){ $("#form-employee [name=email]").val(data.email); }
    if(data.dob){ $("#form-employee [name=date_of_birth]").val(data.dob); }
    if(data.gender){ $("#form-employee [name=gender] option[data='" + data.gender + "']").prop('selected', true).trigger("change"); }
    if(data.marital_status_id){ $("#form-employee [name=marital_status] option[data='" + data.marital_status_id + "']").prop('selected', true).trigger("change"); }
    if(data.pob){ $("#form-employee [name=place_of_birth]").val(data.pob); }
    if(data.phone){ $("#form-employee [name=mobile_phone_number]").val(data.phone); }
    if(data.blood_type){ $("#form-employee [name=blood_type] option[data='" + data.blood_type + "']").prop('selected', true).trigger("change"); }
    if(data.religion_id){ $("#form-employee [name=religion] option[data='" + data.religion_id + "']").prop('selected', true).trigger("change"); }
    if(data.department_desc){ $("#form-employee [name=organization_name]").val(data.department_desc); }
    //if(data.vacancy_name){ $("#form-employee [name=job_position]").val(data.vacancy_name); }
    if(data.job_level_desc){ $("#form-employee [name=job_level]").val(data.job_level_desc); }
    if(data.job_type_id){ $("#form-employee [name=employment_status] option[data='" + data.job_type_id + "']").prop('selected', true).trigger("change"); }
    if(data.join_date){ $("#form-employee [name=join_date]").val(data.join_date); }
    if(data.id_number){ $("#form-employee [name=citizen_id]").val(data.id_number); }
    if(data.ktp_address){ $("#form-employee [name=citizen_address]").val(data.ktp_address); }
    if(data.home_address){ $("#form-employee [name=residential_address]").val(data.home_address); }
    if(data.postal_code){ $("#form-employee [name=postal_code]").val(data.postal_code); }
    if(data.salary){ $("#form-employee [name=basic_salary]").val(data.salary); }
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
