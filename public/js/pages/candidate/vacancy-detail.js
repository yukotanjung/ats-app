'use strict'

var getData = function() {
    var totalcandidate = function(vid) {
        $.ajax({
            type: "POST",
            url: url_api + "/job/highlight-vacancy",
            data: { vacancy_id: vid },
            beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
            success: function(response) {
                $("#vacancy_name").html(response.data.vacancy_name);

                switch (response.data.flag) {
                    case 1: $('#vacancy_status').addClass('badge-success').html("Active"); break;
                    case 2: $('#vacancy_status').addClass('badge-success').html("Moderation"); break;
                    case 3: $('#vacancy_status').addClass('badge-danger').html("Reject"); break;
                    case 4: $('#vacancy_status').addClass('badge-danger').html("Inactive"); break;
                    case 6: $('#vacancy_status').addClass('badge-success').html("Requisition"); break;
                    case 9: $('#vacancy_status').addClass('badge-warning').html("Draft"); break;
                    default:
                }

                if (Object.keys(response.data).length !== 0) {
                    $("#total_view").html(response.data.total_view);
                    $("#total_apply").html(response.data.total_apply);
                    $('#total-applicant').html(response.data.total_apply + " Applicants");
                    $("#total_pass").html(response.data.total_pass);
                    $("#end_date").html(dateFormat3(new Date(response.data.end_date)));
                } else {
                    $("#total_view").html(0);
                    $("#total_apply").html(0);
                    $("#total_pass").html(0);
                    $("#end_date").html('-');
                }
            },
        });
    }

    var candidatelist = function(vid) {
        let ajax       = {
            type: "POST",
            url: url_api + "/job/applicants",
            beforeSend: function(xhr) { 
                xhr.setRequestHeader('Authorization', 'Bearer ' + token); 
            },
            data: function(data) {
                data.vacancy_id = vid;
                data.status = $('#apply_status option:selected').val();
            },
        };
        let callback   = null;
        let columns    = [{
                data: "full_name",
                render: function(data, type, full, meta) {
                    let photo = full['photo'];
                    let cid   = full['candidate_id'];
                    let email = full['email'];

                    return (`<div class="d-flex align-middle m-0 p-0 gap-8">
                        <div class="align-items-center m-0 p-0">
                            <img class="img-datatable img-view" src="`+ url_photo + `/` + photo +`" onerror="this.src='/media/candidate.png'" alt="">
                        </div>

                        <div class="my-auto mx-0">
                            <h5 class="text-color-primary-blue-500 font-size-heading-4 mb-2"><a href="`+ url_media_lokal +`/candidate/profile?id=` + encryptParameterURL(cid) + `&vid=` + encryptParameterURL(vid) + `">` + data + `</a></h5>
                            <span class="text-color-main-text font-size-heading-6">` + email + `</span>
                        </div>
                    </div>`);
                }
            }, {
                data: 'apply_date',
                name: 'apply_date',
                render: function(data, type, full, meta) {
                    return moment(new Date()).format('MMM DD, YYYY');
                }
            }, {
                data: "city_name",
                name: "city_name",
            }, {
                data: "experience",
                render: function(data) {
                    return `<p class="text-center mb-1"> ` + data + `</p> <span class="text-center">Year(s)</span>`;
                }
            }, {
                data: "apply_status",
                render: function(data, type, full, meta) {
                    var apply_status = full['apply_status'];
                    var filter_status = full['filter_status'];

                    switch (apply_status) {
                        case 'h': 
                            return (`<span class="badge badge-pill bg-secondary-green-400 text-white font-size-heading-6 py-3 px-5 m-auto">Hired</span>`);
                        case 'o': 
                            return (`<span class="badge badge-pill bg-secondary-yellow-500 text-white font-size-heading-6 py-3 px-5 m-auto">Offered</span>`);
                        case 'ol': 
                            return (`<span class="badge badge-pill bg-primary-blue-500 text-white font-size-heading-6 py-3 px-5 m-auto">Offering Letter</span>`);
                        case 'r': 
                        case 'ra': 
                            return (`<span class="badge badge-pill bg-secondary-red text-white font-size-heading-6 py-3 px-5 m-auto">Rejected</span>`);
                        case 's': 
                            return (`<span class="badge badge-pill bg-blue-purple text-white font-size-heading-6 py-3 px-5 m-auto">Shortlist</span>`);
                        case 'i': 
                            return (`<span class="badge badge-pill bg-primary-blue-400 text-white font-size-heading-6 py-3 px-5 m-auto">Interview</span>`);
                        default:
                            if (filter_status == 1) 
                                return (`<span class="badge badge-pill badge-pink text-white font-size-heading-6 py-3 px-5 m-auto">Qualified</span>`);
                            else if (filter_status == 0) 
                                return (`<span class="badge badge-pill badge-yellow text-white font-size-heading-6 py-3 px-5 m-auto">Received</span>`);
                            break;
                    }
                },
            }, {
                data: "vacancy_can_id",
                name: "vacancy_can_id",
                render: function(data, type, full, meta) {
                    var vname             = full['vacancy_name'];
                    var cid               = full['candidate_id'];
                    var apply_status      = full['apply_status'];
                    var full_name         = full['full_name'];
                    var email             = full['email'];

                    var lock              = full['lock'];
                    var locked_by         = full['locked_by'];
                    // var request_lock    = full['request_lock'];
                    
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
                        'page': 'vacancy detail',
                        'lock': {
                            'flag': lock,
                            'locked_by': locked_by,
                            'request_lock': 0,
                            'reason_lock': '',
                        },
                        'blacklist': {
                            'flag': blacklist,
                            'blacklisted_by': blacklisted_by,
                            'request_blacklist': 0,
                            'reason_blacklist': '',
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
                                `+ allBtn['btnGoTo'] +`
                            </div>`;

                    return btn;
                }
            }
        ];
        let columnDefs = [{
                targets: [0, 1, 2],
                defaultContent: "-",
                orderable: false,
                searchable: true,
                className: 'align-middle text-color-main-text font-size-heading-4 py-5',
            }, {
                targets: [3, 4, 5],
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

        getDataTable("#candidate-vacancy-detail", ajax, callback, columns, columnDefs, initComplete);

        $("#apply_status").change(function() {
            refreshData()
        });
    }

    return {
        init: function(vid) {
            vid = decryptParameterURL(vid);

            totalcandidate(vid);
            candidatelist(vid);
        }
    }

}();

$(document).ready(function() {
    if (!checkParams(['id'])) switchPage('Add New Menu', url_media_lokal);
    else {
        var vid = GetURLParameter('id');
        
        pageTools('history_back', [
            [url_media_lokal, 'Dashboard'],
            ['#', 'Candidate'],
            [url_media_lokal + '/candidate/management', 'Candidate Management'],
            ['#', 'Vacancy Detail'],
        ]);

        getData.init(vid);

        $('.select2').select2({ width: "100%" });
        $(".edit-vac").prop("href", url_media_lokal + '/candidate/management/vacancy/edit?id=' + vid + '&f=' + encryptParameterURL('9'));
    }
});

function refreshData() {
    $("#candidate-vacancy-detail").DataTable().ajax.reload();
}