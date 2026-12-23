"use strict";

$(document).ready(function() {
    // $('#modalShortlistCandidate').on('show.bs.modal', function() {
    //     showLoadingShortlistCandidate();
    // });
})

// Modal Shortlist Candidate
// function modalShortlistCandidate(obj) {
//     closeDropdown();

//     var candidate = JSON.parse(atob(obj));
//     $('#modalShortlistCandidate').modal('show');

//     $.ajax({
//         type: 'POST',
//         dataType: 'JSON',
//         url: url_api + '/job/all-job-not-shortlist',
//         data: {
//             candidate_id: candidate.candidate_id
//         },
//         beforeSend: function(xhr) {
//             xhr.setRequestHeader('Authorization', 'Bearer ' + token);
//         },
//         success: function(response) {
//             $('#shortlist-candidate_id').val(candidate.candidate_id);

//             var icon_gender = candidate.gender == 'Male' ? `<i class="fas fa-mars" style="color:#64D1FE"></i>` : `<i class="fas fa-venus" style="color:#E1747A"></i>`;
//             $('#headerShortlistCandidate').html(`
//                 <div class="d-flex flex-row m-0 p-0 w-100">
//                     <div class="align-self-center m-0 p-0">
//                         <img class="rounded-circle m-auto img-candidate" src="` + url_photo + `/` + candidate.photo + `" onerror="this.src='/media/candidate.png'" alt="" style="width: 100px; height: 100px;object-fit: cover;">
//                     </div>
//                     <div class="d-flex flex-column align-self-center m-0 py-0 pl-4 pr-0">
//                         <a href="` + url_media_lokal + `/candidate/profile?id=` + candidate.candidate_id + `"><span class="text-color-high-contrast font-size-heading-2">` + candidate.full_name + `</span></a>
//                         <span class="text-color-high-contrast font-size-content-caption">` + candidate.last_position + `</span>
//                         <span class="text-color-high-contrast font-size-content-caption">Age ` + candidate.age + `</span>
//                         <span class="text-color-high-contrast font-size-content-caption">Exp ` + candidate.total_exp + ` Years</span>
//                         <span class="text-color-miscellanous font-size-content-caption">` + icon_gender + ` ` + candidate.gender + `</span>
//                     </div>
//                 </div>
//             `);

//             $('#listVacancyShortlistCandidate').empty();
//             $.each(response.data, function(key, val) {
//                 $('#listVacancyShortlistCandidate').append(`
//                     <tr style="border-bottom:1px solid #e2e4e8">
//                         <td class="p-2 text-center">
//                             <input type="radio" name="vacancy_id" id="shortlist-radio` + key + `" value="` + val.vacancy_id + `" data-vname="`+ val.vacancy_name +`" style="width: 17px;height: 17px;margin-top: 5px;">
//                         </td>
//                         <td class="p-2">
//                             <p class="text-color-high-contrast font-size-content-caption m-0" style="font-size:13px !important">` + val.vacancy_name + `</p>
//                             <p class="text-color-miscellanous font-size-content-caption m-0" style="font-size:12px !important">` + val.city_name + `, ` + val.province_name + `</p>
//                         </td>
//                     </tr>
//                 `);
//             });

//             hideLoadingShortlistCandidate();
//         }
//     });

//     $('#shortlistCandidateForm').on('submit', function(e) {
//         e.preventDefault();

//         let formData = $(this).serializeArray();
//         formData.push({
//             name: 'vacancy_name',
//             value: $('input[name="vacancy_id"]:checked').data('vname'),
//         })
//         formData.push({
//             name: 'full_name',
//             value: candidate.full_name,
//         })
//         formData.push({
//             name: 'email',
//             value: candidate.email,
//         })

//         $(this).find('[type=submit]').addClass('spinner spinner-white spinner-right').attr("disabled", true);
//         $.ajax({
//             type: "POST",
//             url: url_media_lokal + '/candidate/shortlist-candidate',
//             data: formData,
//             success: function(response) {
//                 if (response.code == 200) {
//                     getToast('shortlist', 'Candidate has been Shortlisted!', 'Candidate Status has been Updated', 'info');
//                     $('#shortlistCandidateForm').trigger('reset');
//                     refreshData();
//                 } else {
//                     errorSwal(response);
//                 }
//             },
//             error: function(xhr) {
//                 errorSwal();
//             }
//         }).always(function() {
//             closeModal();
//             $('#shortlistCandidateForm').find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr("disabled", false);
//         });;
//     })

//     // $('#submitShortlistCandidate').click(function(e) {
//     //     e.preventDefault();
//     //     var vid   = $('input[name="vacancy_id"]:checked').val();
//     //     var vname = $('input[name="vacancy_id"]:checked').data('vname');
//     //     var cid   = candidate.candidate_id;
//     //     var cname = candidate.full_name;
//     //     var email = candidate.email;
//     //     shortlistCandidate(vid, vname, cid, cname, email);
//     // });
// }

// Shortlist Candidate
function shortlistCandidate(vid, vname, cid, cname, email) {
    closeDropdown();

    Swal.fire({
        title: "Are you sure?",
        text: "you want to shortlist this candidate",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes"
    }).then(function(result) {
        if (result.isConfirmed) showLoadingSwal();
        if (result.value) {
            $.ajax({
                type: "POST",
                url: url_media_lokal + '/candidate/shortlist-candidate',
                data: {
                    vacancy_id: vid,
                    vacancy_name: vname,
                    candidate_id: cid,
                    full_name: cname,
                    email: email,
                },
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                },
                success: function(meta) {
                    if (meta.code == 200) {
                        getToast('shortlist', 'Candidate has been Shortlisted!', 'Candidate Status has been Updated', 'info');
                        refreshData();
                    } else {
                        errorSwal(meta);
                    }
                },
                error: function(xhr) {
                    errorSwal(xhr.responseJSON.meta);
                }
            }).always(function() {
                closeModal();
                swal.close();
            });
        } else {
            swal.close();
        }
    });
}

// Unshortlist Candidate
function unshortlistCandidate(vid, cid) {
    closeDropdown();

    Swal.fire({
        title: "Are you sure?",
        text: "you want to unshortlist this candidate",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes"
    }).then(function(result) {
        if (result.isConfirmed) showLoadingSwal();
        if (result.value) {
            $.ajax({
                type: "POST",
                url: url_media_lokal + '/candidate/shortlisted/remove',
                data: {
                    vacancy_id: vid,
                    candidate_id: cid
                },
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    refreshData()

                    if (response.code == '200') 
                        getToast('unshortlist', 'Candidate has been Unshortlisted!', 'Candidate Information has been sent to Candidate List', 'warning');
                    else 
                        errorSwal(response);
                },
                error: function(xhr) {
                    errorSwal()
                }
            }).always(function() {
                swal.close();
            });
        } else {
            swal.close();
        }
    });
}

// function showLoadingShortlistCandidate() {
//     $('#shortlist-candidate').hide();
//     $('#loading-sc').show();
// }

// function hideLoadingShortlistCandidate() {
//     $('#loading-sc').hide();
//     $('#shortlist-candidate').show('350');
// }