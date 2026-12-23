"use strict";

var getMasterAFA = function() {
    // $.ajax({
    //     url: url_api_mika + "/master/all-master",
    //     type: "POST",
    //     data: {
    //         personnel_area: '1',
    //         department: '1',
    //     },
    //     beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
    //     success: function(response) {
    //         $.each(response.data.personnel_area, function (key, value) {
    //             $("#formApplyForApplicant [name=afa_branch_id]").append("<option value=" + value.personnel_area_id + ">" + value.personnel_area_desc + "</option>");
    //         });

    //         $.each(response.data.department, function (key, value) {
    //             $("#formApplyForApplicant [name=afa_department_id]").append("<option value=" + value.department_id + ">" + value.department_desc + "</option>");
    //         });
    //     },
    // });
    $('#formApplyForApplicant input[name=vid]').prop('checked',false);
    $.ajax({
        type: 'POST',
        dataType: 'JSON',
        url: url_api_mika + '/job/list-fptk-candidate',
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            let assignFPTK = [];
            if (response.data.length > 0) {
                $.each(response.data, function(key, val) {
                    var client = '';
                    var client_name = val.client_name || '';

                    if(client_name != ''){
                        client = '<span class="d-flex text-color-miscellanous font-size-content-label-medium overflow-hidden w-auto" style="cursor: default; min-width: 5rem;"><iconify-icon icon="pixelarticons:buildings" style="color: #9ea3b1;" width="15" height="15"></iconify-icon>&nbsp'+ val.client_name +'</span>';
                    }

                    assignFPTK.push(`<tr class="oc-position" data-position="`+ val.vacancy_name +`" data-position_sap="`+ val.position +`" data-employer="`+ client_name +`" style="border-bottom:1px solid #e2e4e8">
                        <td class="py-2 text-center">
                            <input type="radio" name="afa_vacancy_id" id="offer-radio` + key + `" value="` + val.vacancy_id + `" style="width: 17px;height: 17px;margin-top: 5px;">
                        </td>
                        <td class="py-2">
                            <label class="d-flex flex-column cursor-pointer" for="offer-radio` + key + `">
                                <span class="text-color-high-contrast font-size-content-label-medium">` + val.position + `</span>
                                <span class="d-flex text-color-miscellanous font-size-content-label-medium overflow-hidden w-auto" style="cursor: default; min-width: 5rem;">` + val.vacancy_name + `</span>
                                <span class="d-flex text-color-miscellanous font-size-content-label-medium overflow-hidden w-auto" style="cursor: default; min-width: 5rem;">` + val.fptk_number + `</span>
                            </label>
                        </td>
                    </tr>`);
                });

                document.getElementById('listFPTKActive').innerHTML = assignFPTK.join('');
            } else $('#listFPTKActive').html(`<p class="text-color-high-contrast font-size-content-label-medium m-0"> No Data </p>`);

            // hideLoadingOC();
        }
    });
};

$(document).ready(function () {
    $('#formApplyForApplicant .select2').select2({  width: '100%' });
    getMasterAFA();
    afaForm();
    onChangeDirectoryAFA();

    $("#formApplyForApplicant [name=search]").keyup(function (e) {
        e.preventDefault();
        let val = $(this).val()
        $(`#listFPTKActive tbody tr`).addClass("d-none");
        $.each($(`#listFPTKActive tbody tr`), function (key, el) {
            if(el.dataset.position_sap.toLowerCase().includes(val.toLowerCase())) {
                el.classList.remove("d-none")
            }
        });
    });
});

function afaForm() {
    $("#formApplyForApplicant").validate({
        rules: {
            vacancy_id: {
                required: true
            },
        },
        messages: {
            vacancy_id: {
                required: "Vacancy is required"
            },
        },
        errorPlacement: function (error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function (label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function (form, event) {
            event.preventDefault();

            let vacancy_id = $("#formApplyForApplicant [name=afa_vacancy_id]:checked").val();
            let vname = $("#formApplyForApplicant [name=afa_vacancy_id]:checked").parent().parent().data("position");

            $(form).find('[type=submit]').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            $.ajax({
                type: "POST",
                url: url_api + "/tools/applicants/list-candidate",
                dataType: "json",
                data: {'vacancy_id': vacancy_id},
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                },
                success: function (response) {
                    if (response.meta.code == '200') {
                        // let vname = $("#formApplyForApplicant [name=afa_vacancy_id] option:selected").data('vacancy_name');
                        switchPage('Add New Menu', url_media_lokal + '/candidate/management/vacancy/applicant?id=' + encryptParameterURL(response.input.vacancy_id) +'&vname='+ encryptParameterURL(vname));
                        $("#formApplyForApplicant").trigger('reset');
                    } else {
                        errorSwal(response)
                    }
                },
                error: function () {
                    errorSwal();
                },
            }).always(function () {
                $(form).find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            });
        }
    })
}

function onChangeDirectoryAFA() {
    $("#formApplyForApplicant [name=afa_type]").on('change', function() {
        spinnerSelect2("add", "afa_department_id");
        $("#formApplyForApplicant [name=afa_department_id]").empty();
        $("#formApplyForApplicant [name=afa_department_id]").html('<option></option>');

        let val = this.value;
        if (val != '' && val != null) {
            $.ajax({
                url: url_api_mika + "/master/department-by-directorate",
                type: "POST",
                data: {
                    mika_type_id: $(this).find('option:selected').data('id')
                },
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token)
                },
                success: function(response) {
                    $.each(response.data, function (key, value) {
                        $("#formApplyForApplicant [name=afa_department_id]").append("<option value=" + value.department_id + ">" + value.department_desc + "</option>");
                    });
                }
            }).always(function() {
                spinnerSelect2("remove", "afa_department_id");
            });
        } else {
            spinnerSelect2("remove", "afa_department_id");
        }
    });

    $("#formApplyForApplicant [name=afa_department_id]").on('change', function() {
        spinnerSelect2("add", "afa_division_id");
        $("#formApplyForApplicant [name=afa_division_id]").empty();
        $("#formApplyForApplicant [name=afa_division_id]").html('<option></option>');

        let val = this.value;
        if (val != '' && val != null) {
            $.ajax({
                url: url_api_mika + "/master/division-by-department",
                type: "POST",
                data: {
                    department_id: val
                },
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token)
                },
                success: function(response) {
                    $.each(response.data, function (key, value) {
                        $("#formApplyForApplicant [name=afa_division_id]").append("<option value=" + value.division_id + ">" + value.division_desc + "</option>");
                    });
                }
            }).always(function() {
                spinnerSelect2("remove", "afa_division_id");
            });
        } else {
            spinnerSelect2("remove", "afa_division_id");
        }
    });

    $("#formApplyForApplicant [name=afa_division_id]").on('change', function() {
        spinnerSelect2("add", "afa_vacancy_id");
        $("#formApplyForApplicant [name=afa_vacancy_id]").empty();
        $("#formApplyForApplicant [name=afa_vacancy_id]").html('<option></option>');

        let val = this.value;
        if (val != '' && val != null) {
            $.ajax({
                url: url_api_mika + "/master/vacancy-active",
                type: "POST",
                data: {
                    branch_id: $("#formApplyForApplicant [name=afa_branch_id]").val(),
                    department_id: $('#formApplyForApplicant [name=afa_department_id]').val(),
                    division_id: val,
                },
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token)
                },
                success: function(response) {
                    $.each(response.data, function (key, value) {
                        $("#formApplyForApplicant [name=afa_vacancy_id]").append("<option value=" + value.vacancy_id + ">" + value.vacancy_name + "</option>");
                    });
                }
            }).always(function() {
                spinnerSelect2("remove", "afa_vacancy_id");
            });
        } else {
            spinnerSelect2("remove", "afa_vacancy_id");
        }
    });
}
