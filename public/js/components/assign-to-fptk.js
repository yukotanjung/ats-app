"use strict";

$(document).ready(function() {
    formAssignToFPTK();
    searchOCPosition();
});

function assignToFPTK(obj) {
    closeDropdown();
    closeModal();
    sourceList();

    var candidate = JSON.parse(atob(obj));

    $('#modalAssignToFPTK').modal('toggle');
    $.ajax({
        type: 'POST',
        dataType: 'JSON',
        url: url_api_mika + '/job/list-fptk-candidate',
        data: {
            candidate_id: candidate.candidate_id
        },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            var icon_gender = candidate.gender == 'Male' ? `<i class="fas fa-mars text-color-miscellanous"></i>` : `<i class="fas fa-venus text-color-miscellanous"></i>`;

            $('#formAssignToFPTK [name=vacid]').val(candidate.vacancy_can_id);
            $('#formAssignToFPTK [name=cid]').val(candidate.candidate_id);
            $('#formAssignToFPTK [name=c_source]').val(candidate.source_id).trigger('change');
            $('#oc_candidate').html(`
                <div class="d-flex flex-row m-0 p-0 w-100">
                    <div class="align-self-center m-0 p-0">
                        <img class="rounded-circle m-auto img-candidate" src="` + url_photo + `/` + candidate.photo + `" onerror="this.src='/media/candidate.png'" alt="" style="width: 100px; height: 100px;object-fit: cover;">
                    </div>
                    <div class="d-flex flex-column align-self-center m-0 py-0 pl-4 pr-0">
                        <span class="text-color-high-contrast font-size-heading-2">` + candidate.full_name + `</span>
                        <span class="text-color-high-contrast font-size-content-caption">Age ` + candidate.age + `</span>
                        <span class="text-color-high-contrast font-size-content-caption">Exp ` + candidate.total_exp + ` Years</span>
                        <span class="text-color-miscellanous font-size-content-caption">` + icon_gender + ` ` + candidate.gender + `</span>
                    </div>
                </div>
            `);

            let assignFPTK = [];
            if (response.data.length > 0) {
                $.each(response.data, function(key, val) {
                    var client = '';
                    var client_name = val.client_name || '';

                    if(client_name != ''){
                        client = '<span class="d-flex text-color-miscellanous font-size-content-label-medium overflow-hidden w-auto" style="cursor: default; min-width: 5rem;"><iconify-icon icon="pixelarticons:buildings" style="color: #9ea3b1;" width="15" height="15"></iconify-icon>&nbsp'+ val.client_name +'</span>';
                    }

                    assignFPTK.push(`<tr class="oc-position" data-position="`+ val.vacancy_name +`" data-employer="`+ client_name +`" style="border-bottom:1px solid #e2e4e8">
                        <td class="py-2 text-center">
                            <input type="radio" name="vid" id="offer-radio` + key + `" value="` + val.vacancy_id + `" style="width: 17px;height: 17px;margin-top: 5px;">
                        </td>
                        <td class="py-2">
                            <label class="d-flex flex-column cursor-pointer" for="offer-radio` + key + `">
                                <span class="text-color-high-contrast font-size-content-label-medium">` + val.vacancy_name + `</span>
                                <span class="d-flex text-color-miscellanous font-size-content-label-medium overflow-hidden w-auto" style="cursor: default; min-width: 5rem;">` + val.department_desc + `</span>
                                <span class="d-flex text-color-miscellanous font-size-content-label-medium overflow-hidden w-auto" style="cursor: default; min-width: 5rem;">` + ucwords(val.city_name) + `</span>
                            </label>
                        </td>
                    </tr>`);
                });

                document.getElementById('listFPTKCandidate').innerHTML = assignFPTK.join('');
            } else $('#listFPTKCandidate').html(`<p class="text-color-high-contrast font-size-content-label-medium m-0"> No Data </p>`);

            hideLoadingOC();
        }
    });
}

function formAssignToFPTK() {
    $("#formAssignToFPTK").validate({
        ignore: [],
        rules: {
            vacid   : { required: true },
            cid     : { required: true },
            vid     : { required: true },
            c_source: { required: true },
        },
        messages: {
            vacid   : { required: "Identifier not found" },
            cid     : { required: "Identifier not found" },
            vid     : { required: "Please choose a vacancy" },
            c_source: { required: "Please choose source" },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(msg) {
            $('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            let formData = $(form).serialize();
            $('#btn-assign-to-fptk').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            $.ajax({
                type: "POST",
                url: url_media_lokal + '/job/assign-to-fptk',
                data: formData,
                beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                success: function(response) {
                    closeModal();
                    refreshData();

                    $('#listFPTKCandidate').empty();
                    $("#formAssignToFPTK [name=vid]").prop('checked', false);
                    $('#btn-assign-to-fptk').removeClass('spinner spinner-white spinner-right').attr('disabled', false);

                    if (response.code == 200) getToast("send-blue", "Candidate has been assigned!", "Candidate has been assigned to FPTK!", "info");
                    else errorSwal(response);
                },
                error: function() {
                    errorSwal();
                }
            });
        }
    })

    $("#modalAssignToFPTK").on('hidden.bs.modal', function() {
        $("#formAssignToFPTK").trigger('reset');
        $('#listFPTKCandidate').empty();

        showLoadingOC();
    });
}

function hideLoadingOC() {
    $('#loading-oc').hide();
    $('#offer-candidate').show('350');
}

function showLoadingOC() {
    $('#offer-candidate').hide();
    $('#loading-oc').show();
}

function searchOCPosition() {
    $("#formAssignToFPTK [name=search]").on('keyup change',function() {
        let val = $(this).val().toLowerCase();

        $(".oc-position").hide();
        if (val == "") $(".oc-position").show();
        else {
            $('.oc-position').each(function() {
                let position = $(this).data('position').toLowerCase().includes(val);
                let employer = $(this).data('employer').toLowerCase().includes(val);

                if (position || employer) $(this).show();
            });
        }
    });
}

function sourceList(){
    $.ajax({
        url: url_api_mika + "/master/all-master",
        type: "POST",
        beforeSend: function(xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        data: {
            source: '1',
        },
        success: function(response) {
            $("#formAssignToFPTK [name=c_source]").empty();
            $.each(response.data.source, function (key, value) {
                $("#formAssignToFPTK [name=c_source]").append("<option value='" + value.source_id + "'>" + value.source_name + "</option>");
            });
        },
    });
}
