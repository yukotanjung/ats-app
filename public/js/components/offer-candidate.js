"use strict";

$(document).ready(function() {
    $('#modalOfferCandidate').on('show.bs.modal', function() {
        showLoadingOfferCandidate();
    });
})

// Modal Offer Candidate
function modalOfferCandidate(obj) {
    closeDropdown();

    var candidate = JSON.parse(atob(obj));
    $('#modalOfferCandidate').modal('show');

    $.ajax({
        type: 'POST',
        dataType: 'JSON',
        url: url_api + '/job/all-job-not-offer',
        data: {
            candidate_id: candidate.candidate_id
        },
        beforeSend: function(xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token);
        },
        success: function(response) {
            $('#offer_job-candidate_id').val(candidate.candidate_id);

            var icon_gender = candidate.gender == 'Male' ? `<i class="fas fa-mars text-color-miscellanous"></i>` : `<i class="fas fa-venus text-color-miscellanous"></i>`;
            $('#headerOfferCandidate').html(`
                <div class="d-flex flex-row m-0 p-0 w-100">
                    <div class="align-self-center m-0 p-0">
                        <img class="rounded-circle m-auto img-candidate" src="` + url_photo + `/` + candidate.photo + `" onerror="this.src='/media/candidate.png'" alt="" style="width: 100px; height: 100px;object-fit: cover;">
                    </div>
                    <div class="d-flex flex-column align-self-center m-0 py-0 pl-4 pr-0">
                        <a href="` + url_media_lokal + `/candidate/profile?id=` + candidate.candidate_id + `"><span class="text-color-high-contrast font-size-heading-2">` + candidate.full_name + `</span></a>
                        <span class="text-color-high-contrast font-size-content-caption">` + (candidate.last_position || '-') + `</span>
                        <span class="text-color-high-contrast font-size-content-caption">Age ` + candidate.age + `</span>
                        <span class="text-color-high-contrast font-size-content-caption">Exp ` + candidate.total_exp + ` Years</span>
                        <span class="text-color-miscellanous font-size-content-caption">` + icon_gender + ` ` + candidate.gender + `</span>
                    </div>
                </div>
            `);

            $('#listVacancyOfferCandidate').empty();
            $.each(response.data, function(key, val) {
                $('#listVacancyOfferCandidate').append(`
                    <tr style="border-bottom:1px solid #e2e4e8">
                        <td class="p-2 text-center">
                            <input type="radio" name="vacancy_id" id="offer_job-radio` + key + `" value="` + val.vacancy_id + `" style="width: 17px;height: 17px;margin-top: 5px;">
                        </td>
                        <td class="p-2">
                            <p class="text-color-high-contrast font-size-content-caption m-0" style="font-size:13px !important">` + val.vacancy_name + `</p>
                            <p class="text-color-miscellanous font-size-content-caption m-0" style="font-size:12px !important">` + val.city_name + `, ` + val.province_name + `</p>
                        </td>
                    </tr>
                `);
            });

            hideLoadingOfferCandidate();
        }
    });

    $('#offerCandidateForm').on('submit', function(e) {
        e.preventDefault();

        let formData = $(this).serialize();

        $(this).find('[type=submit]').addClass('spinner spinner-white spinner-right').attr("disabled", true);
        $.ajax({
            type: "POST",
            url: url_media_lokal + '/candidate/offer-job',
            data: formData,
            success: function(response) {
                if (response.meta.code == 200) {
                    getToast("unlock", "Offer has been Sent!", "Candidate has accepted the offer!", "success");
                    $('#joc').html(response.data.joc + ' Credits');
                    $(this).trigger('reset');
                    refreshData();
                } else {
                    errorSwal(response.meta);
                }
            },
            error: function() {
                errorSwal();
            }
        }).always(function() {
            closeModal();
            $('#offerCandidateForm').find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr("disabled", false);
        });;
    })
}

function showLoadingOfferCandidate() {
    $('#offer-candidate').hide();
    $('#loading-oc').show();
}

function hideLoadingOfferCandidate() {
    $('#loading-oc').hide();
    $('#offer-candidate').show('350');
}
