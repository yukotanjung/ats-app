"use strict";

var getdata = function() {
    var datalist = function() {
        let ajax       = {
            type: 'POST',
            url: url_api + '/candidate/locked',
            beforeSend: function(xhr) { 
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            data: function(data) {
                data.vacancy_id = $('#vacancy_lock option:selected').val();
            },
        };
        let callback   = function(settings) {
            $('.total-lock').html($('#candidate-lock').DataTable().rows().count() + " Locked Candidates");
        };
        let columns    = [{
                data: 'full_name',
                name: 'full_name',
                render: function(data, type, full, meta) {
                    let photo = full['photo'];
                    let cid   = full['candidate_id'];
                    let email = full['email'];

                    return (`<div class="d-flex align-middle m-0 p-0 gap-8">
                        <div class="align-items-center m-0 p-0">
                            <img class="img-datatable img-view" src="`+ url_photo + `/` + photo +`" onerror="this.src='/media/candidate.png'" alt="">
                        </div>

                        <div class="my-auto mx-0">
                            <h5 class="text-color-primary-blue-500 font-size-heading-4 mb-2"><a href="`+ url_media_lokal +`/candidate/profile?id=` + encryptParameterURL(cid) + `">` + data + `</a></h5>
                            <span class="text-color-main-text font-size-heading-6">` + email + `</span>
                        </div>
                    </div>`);
                }
            }, {
                data: 'vacancy_name',
                name: 'vacancy_name',
            }, {
                data: 'city_name',
                name: 'city_name',
                render: function(data, type, full, meta) {
                    let province_name = full['province_name'];
                    let location = '-';
                    
                    if (data || province_name) 
                        location = (data || '- ') + ', ' + (province_name || '-');

                    return location;
                }
            }, {
                data: 'lock_date',
                name: 'lock_date',
                render: function(data, type, full, meta) {
                    return moment(new Date(data)).format('MMM DD, YYYY');
                }
            }, {
                data: 'user',
                name: 'user',
            }, {
                data: 'user',
                name: 'user',
                render: function(data, type, full, meta) {
                    var vid               = full['vacancy_id'];
                    var vname             = full['vacancy_name'];
                    var cid               = full['candidate_id'];
                    var apply_status      = full['apply_status'];
                    var full_name         = full['full_name'];
                    var email             = full['email'];

                    var lock              = full['lock'];
                    var locked_by         = full['locked_by'];
                    var request_lock      = full['request_lock'];
                    var description       = full['description'];
                    
                    var blacklist         = full['blacklist'];
                    var blacklisted_by    = full['blacklisted_by'];
                    // var request_blacklist = full['request_blacklist'];

                    var reject            = full['reject'];
                    var rejected_by_name  = full['rejected_by_name'];
                    var rejected_by_email = full['rejected_by_email'];

                    var shortlist         = full['shortlist'];
                    var process           = full['process'];
                    var apply_status      = full['apply_status'];

                    let param        = {
                        'page': 'candidate locked',
                        'lock': {
                            'flag': lock,
                            'locked_by': locked_by,
                            'request_lock': request_lock,
                            'reason_lock': description,
                        },
                        'blacklist': {
                            'flag': blacklist,
                            'blacklisted_by': blacklisted_by,
                            'request_blacklist': 0,
                            'reason_blacklist': description,
                        },
                        'reject': {
                            'flag': reject,
                            'rejected_by_name': rejected_by_name,
                            'rejected_by_email': rejected_by_email,
                            'reason_reject': '',
                        },
                        'shortlist': {
                            'flag': shortlist,
                        },
                        'process': {
                            'flag': process,
                            'status': apply_status,
                        },
                        'vid': vid,
                        'vname': vname,
                        'cid': cid,
                        'full_name': full_name,
                        'email': email,
                    }
                    
                    let allBtn  = cmButton(param);
                    let btn = 
                            `<button type="button" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 justify-content-between" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Action 
                                <i class="fa fa-angle-down p-0 mt-1 float-right"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right shadow-5 px-2">
                                `+ allBtn['btn'] +`
                                `+ allBtn['btnReason'] +`
                                `+ allBtn['btnGoTo'] +`
                            </div>`;

                    return btn;
                }
            }
        ];
        let columnDefs = [{
                targets: [0, 1, 2, 3, 4],
                defaultContent: "-",
                orderable: false,
                searchable: true,
                className: 'align-middle text-color-main-text font-size-heading-4 py-5',
            }, {
                targets: [5],
                defaultContent: "-",
                orderable: false,
                searchable: false,
                className: 'align-middle text-center text-color-main-text font-size-heading-4 py-5',
            }
        ];
        let initComplete = function() {
            let c_name = GetURLParameter('c_name');

            if (checkParams(['c_name'])) 
                $('#search').val(decodeURIComponent(c_name)).change();
        };

        getDataTable("#candidate-lock", ajax, callback, columns, columnDefs, initComplete);

        $("#vacancy_lock").change(function() {
            refreshData();
        });
    };

    var vacancy = function() {
        $.ajax({
            type: "POST",
            url: url_api + '/candidate/vacancy-candidate-lock',
            beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
            success: function(data) {
                $.each(data.data, function(key, value) {
                    if (value.vacancy_id != 0) 
                        $("#vacancy_lock").append('<option value="' + value.vacancy_id + '">' + value.vacancy_name + '</option>');
                });

                datalist();
            }
        });
    }

    return {
        init: function() {
            vacancy();
        },
    };
}();

$(document).ready(function() {
    pageTools(null, [
        [url_media_lokal, 'Dashboard'],
        [url_media_lokal + '/candidate', 'Candidate'],
        ['#', 'Candidate Locked'],
    ]);

    getdata.init();
    $('#vacancy_lock').select2({ width: "100%" });

    $('#modalLockedReason').on('hidden.bs.modal', function() {
        $('#lock_reason').empty();
    });
});

// Unlock Candidate
function unlockCandidate(vid, cid) {
    closeDropdown();

    Swal.fire({
        title: "Are you sure?",
        text: "you want to unlock this candidate",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes"
    }).then(function(result) {
        if (result.isConfirmed) showLoadingSwal();
        if (result.value) {
            $.ajax({
                type: "POST",
                url: url_media_lokal + '/candidate/locked/remove-lock',
                data: {
                    vacancy_id: vid,
                    candidate_id: cid
                },
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    refreshData()

                    if (response.code == '200') 
                        getToast('unlock', 'Candidate has been Unlocked!', 'Candidate Information has been sent to Candidate List', 'warning');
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

function requestUnlockCandidate(vid, cid, cname, email) {
    closeDropdown();

    Swal.fire({
        title: "Are you sure?",
        text: "you want to request unlock this candidate",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes"
    }).then(function(result) {
        if (result.isConfirmed) showLoadingSwal();
        if (result.value) {
            $.ajax({
                type: "POST",
                url: url_media_lokal + '/candidate/locked/request-remove-lock/',
                data: {
                    vacancy_id: vid,
                    candidate_id: cid,
                    candidate_name: cname,
                    user_email: email,
                    request_type: 'unlock'
                },
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                },
                success: function(meta) {
                    if (meta.code == 200) {
                        getToast('unlock', 'Candidate has been Unlocked!', 'Candidate Status has been Updated', 'info');
                        refreshData();
                    } else {
                        errorSwal(meta);
                    }

                    swal.close();
                    $("#candidate-lock").DataTable().ajax.reload();
                },
                error: function(xhr) {
                    errorSwal(xhr.responseJSON.meta);
                }
            }).always(function() {
                closeDropdown();
                swal.close();
            });
        } else {
            swal.close();
        }
    });
}

function viewLockReason(reason) {
    reason = decodeURI(reason);
    
    $('#modalLockedReason').modal('toggle');
    $('#lock_reason').text((reason !== 'undefined') ? reason : 'No reason');
}

function refreshData() {
    $("#candidate-lock").DataTable().ajax.reload();
}