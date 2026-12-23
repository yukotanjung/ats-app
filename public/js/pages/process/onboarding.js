"use strict";

var getdata = function () {
    var datalist = function () {
        let ajax = {
            type: 'POST',
            url: url_api_mika + '/onboard/list',
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            data: function (data) {
                data.status = $('#status option:selected').val();
            },
        };
        let callback = function (settings) {
            $('.onboard_data').html($('#table-onboarding').DataTable().rows().count() + " Applicants");
        };
        let columns = [{
            data: 'full_name',
            name: 'full_name',
            render: function (data, type, full, meta) {
                var email = full['email'];
                var photo = full['photo'];
                var candidate_id = full['candidate_id'];

                return (`
                        <div class="d-flex align-middle m-0 p-0 gap-8">
                            <div class="align-items-center m-0 p-0">
                                <img class="img-datatable img-view" src="https://api-careersite.wachid.dev/storage/` + photo + `" onerror="this.src='/media/candidate.png'" alt="">
                            </div>

                            <div class="my-auto mx-0">
                                <h5 class="text-color-primary-blue-500 font-size-heading-4 mb-2"><a href="`+ url_media_lokal + `/candidate/profile?id=` + encryptParameterURL(candidate_id) + `">` + data + `</a></h5>
                                <span class="text-color-main-text font-size-heading-6">` + email + `</span>
                            </div>
                        </div>
                    `);
            }
        }, {
            data: "vacancy_name",
            name: "vacancy_name"
        }, {
            data: 'join_date',
            name: 'join_date',
            render: function (data, type, full, meta) {
                // var status = full['status'];

                // switch (status) {
                //     case 5: return moment(new Date(data)).format('dddd, D MMM');
                //     case 2: return '-';
                //     default: return '-';
                // }

                return moment(new Date(data)).format('dddd, D MMMM YYYY');
            }
        }, {
            data: '',
            render: function (data, type, full, meta) {
                var vid = full['vacancy_id'];
                var cid = full['candidate_id'];
                var status = full['status'];
                var photo = (full["photo"] == null || full["photo"] == "") ? '-' : full["photo"];
                var full_name = (full["full_name"] == null || full["full_name"] == "") ? '-' : full["full_name"];
                var vacancy_name = (full["vacancy_name"] == null || full["vacancy_name"] == "") ? '-' : full["vacancy_name"];
                var job_kind = (full["job_kind"] == null || full["job_kind"] == "") ? '-' : full["job_kind"];
                var pic_name = (full["pic_name"] == null || full["pic_name"] == "") ? '-' : full["pic_name"];
                var pic_email = (full["pic_email"] == null || full["pic_email"] == "") ? '-' : full["pic_email"];
                var pic = pic_name + ' (' + pic_email + ')';
                var time = (full["join_date"] == null || full["join_date"] == "") ? '-' : full["join_date"];
                var address = (full["city_name"] == null || full["city_name"] == "") ? '-' : full["city_name"];
                var date_join = null;

                var sap_status_data = full['status_data'];
                var sap_status_integrate = full['status_integrate'];
                var sap_uptime_integrate = full['uptime_integrate'];

                let enCid = encryptParameterURL(cid)
                let enVid = encryptParameterURL(vid)

                let linkTalenta = `${url_media_lokal}/process/talenta/complete-data?id=${enCid}&vid=${enVid}`

                let sendTalenta = `${url_media_lokal}/process/talenta/send-data?id=${enCid}&vid=${enVid}`

                var details =
                    `<a onclick="getOBDetail('` + photo + `','` + full_name + `','` + vacancy_name + `','` + job_kind + `','` + pic + `','` + time + `','` + address + `')" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" data-toggle="modal" data-target="#modal-details">
                            <i class="fa fa-eye p-0 mt-1 float-right"></i>
                            <span class="align-middle my-auto">
                                Details
                            </span>
                        </a>`;

                var send_talenta = '';

                if(full['is_sent'] == 0){
                    let sync_talenta = ''
                    if(full['talenta_data'] != null){
                        sync_talenta =
                        `<a href="${sendTalenta}" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">
                            <i class="fas fa-paper-plane p-0 mt-1 float-right"></i>
                                <span class="align-middle my-auto">
                                    Send to Talenta
                                </span>
                        </a>`
                    }
                    send_talenta = `<a href="${linkTalenta}" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">
                            <i class="fa fa-edit p-0 mt-1 float-right"></i>
                            <span class="align-middle my-auto">
                                Complete Data
                            </span>
                        </a>
                         `+ sync_talenta +`
                        `;
                }

                var send_sap = "";
                if (sap_status_data == 1) {
                    if (sap_status_integrate == null || sap_status_integrate == 0) {
                        send_sap =
                            `<a href="#" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" onclick="sendDataSap(${cid}, ${vid})">
                                <i class="fas fa-paper-plane p-0 mt-1 float-right"></i>
                                <span class="align-middle my-auto">
                                    Send Data
                                </span>
                            </a>`
                    } else if (sap_status_integrate == 2) {
                        send_sap =
                            `<a href="#" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">
                                <i class="fas fa-paper-plane p-0 mt-1 float-right"></i>
                                <span class="align-middle my-auto">
                                    Process Integrate
                                </span>
                            </a>`
                    } else if (sap_status_integrate == 1) {
                        send_sap =
                            `<a href="#" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">
                                <i class="fas fa-check p-0 mt-1 float-right"></i>
                                <span class="align-middle my-auto">
                                    Integrated
                                </span>
                            </a>`
                    }
                }

                // Blacklist
                let blacklist =
                    `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="blacklistCandidate(` + vid + `,` + cid + `)">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 1.5C6.20156 1.5 1.5 6.20156 1.5 12C1.5 17.7984 6.20156 22.5 12 22.5C17.7984 22.5 22.5 17.7984 22.5 12C22.5 6.20156 17.7984 1.5 12 1.5ZM12 20.7188C7.18594 20.7188 3.28125 16.8141 3.28125 12C3.28125 9.91406 4.01484 7.99688 5.23828 6.49688L17.5031 18.7617C16.0031 19.9852 14.0859 20.7188 12 20.7188ZM18.7617 17.5031L6.49688 5.23828C7.99688 4.01484 9.91406 3.28125 12 3.28125C16.8141 3.28125 20.7188 7.18594 20.7188 12C20.7188 14.0859 19.9852 16.0031 18.7617 17.5031Z" fill="#ABABAB"/>
                        </svg>
                        <span class="align-middle my-auto">
                            Blacklist
                        </span>
                    </a>`;

                var action = '';

                action = details + send_talenta + blacklist;

                var btn = (`
                        <button type="button" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 justify-content-between" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Action
                            <i class="fa fa-angle-down p-0 mt-1 float-right"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right shadow-5 px-2">
                            `+ action + `
                        </div>
                    `);

                return btn;
            }
        }];
        let columnDefs = [{
            targets: [0, 1],
            defaultContent: "-",
            orderable: false,
            searchable: true,
            className: 'align-middle text-color-main-text font-size-heading-4 py-5',
        }, {
            targets: [2, 3],
            defaultContent: "-",
            orderable: false,
            searchable: false,
            className: 'align-middle text-center text-color-main-text font-size-heading-4 py-5',
        }
        ];
        let initComplete = function () {
            let c_name = GetURLParameter('c_name');

            if (checkParams(['c_name']))
                $('#search').val(decodeURIComponent(c_name)).change();
        };

        getDataTable("#table-onboarding", ajax, callback, columns, columnDefs, initComplete);
    };

    return {
        init: function () {
            datalist();
        },
    };
}();

$(document).ready(function () {
    pageTools(null, [
        [url_media_lokal, 'Dashboard'],
        ['#', 'Process'],
        ['#', 'Onboarding'],
    ]);

    modalOBDetail();
    getdata.init();
    $('.select2').select2({ width: "100%" });
    $('#reason_desc').select2({ placeholder: "Underqualified, Salary Expectation Too High" });

});

// Get Onboarding detail's
function getOBDetail(photo, full_name, vacancy_name, job_kind, pic, time, address) {
    time = moment(new Date(time)).format('dddd, D MMMM YYYY');

    $('#photo-can').attr('src', url_photo + '/' + photo);
    $('#fullname-can').html(full_name);
    $('#vacan-name').html(vacancy_name);
    $('#wt-can').html(job_kind);
    if(pic != '- (-)'){
        $('#pic').html(pic);
    }
    $('#tot').html(time);
    $('#loc').html(address);

    hideLoadingOBDetail();
}

// modal Onboarding
function modalOBDetail() {
    $('#modal-details').on('hidden.bs.modal', function () {
        $('#photo-can').attr('src', url_media_lokal + '/media/candidate.png');
        $('#fullname-can').html('-');
        $('#vacan-name').html('-');
        $('#wt-can').html('-');
        $('#pic').html('-');
        $('#tot').html('-');
        $('#loc').html('-');

        showLoadingSwalOBDetail();
    })
}

// Show loading, hide content - Modal Onboarding Detail
function showLoadingSwalOBDetail() {
    $('#loading-onboarding').show();
    $('#onboarding').hide();
}

// Hide loading, show content - Modal Onboarding Detail
function hideLoadingOBDetail() {
    $('#loading-onboarding').hide();
    $('#onboarding').show();
}

function refreshData() {
    $('#table-onboarding').DataTable().ajax.reload();
}

function sendDataSap(cid, vid) {
    Swal.fire({
        title: "Send data to SAP?",
        text: "Make sure all data is correct",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes"
    }).then(function (result) {
        if (result.isConfirmed) showLoadingSwal();
        if (result.value) {
            $.ajax({
                method: "post",
                url: url_api_mika + "/sap/send-data",
                data: {
                    candidate_id: cid,
                    vacancy_id: vid,
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                },
                success: function (response) {
                    if (response.meta.code == "200") {
                        if(response.meta.message == "success") {
                            getToast("list-green", "Successfully Send", "", "success");
                        } else {
                            getToast("list-yellow", "Failed To Send", "", "warning");
                        }
                        refreshData()
                    } else {
                        errorSwal(response)
                    }
                },
                error: function () {
                    errorSwal()
                }
            }).always(function () {
                swal.close();
            });
        } else {
            swal.close();
        }
    });
}
