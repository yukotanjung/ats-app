"use strict";

var getdata = function() {
    var datalist = function() {
        let ajax       = {
            type: 'POST',
            url: url_api_mika + '/interview/interview-list',
            beforeSend: function(xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            data: function(data) {
                data.flow_id = [6];
                data.status = $('#status option:selected').val();
            },
        };
        let callback   = function(settings) {
            $('.candidate-psikotest').html($('#table-psikotest').DataTable().rows().count() + " Applicants");
        };
        let columns    = [
            {
                data: 'full_name',
                name: 'full_name',
                render: function (data, type, full, meta) {
                    let photo  = full['photo'];
                    let cid    = full['candidate_id'];
                    let email  = full['email'];
                    let phone  = full['phone_country_code'] +``+ full['phone'];
                    let gender = `<svg width = "14" height = "13" viewBox = "0 0 14 13" fill = "none" xmlns = "http: //www.w3.org/2000/svg"><path fill-rule = "evenodd" clip-rule = "evenodd" d = "M8.22209 1.0699C8.10643 1.0699 7.99552 1.02395 7.91374 0.942174C7.83196 0.860395 7.78601 0.749479 7.78601 0.633825C7.78601 0.518172 7.83196 0.407255 7.91374 0.325476C7.99552 0.243697 8.10643 0.197754 8.22209 0.197754H12.5828C12.6985 0.197754 12.8094 0.243697 12.8911 0.325476C12.9729 0.407255 13.0189 0.518172 13.0189 0.633825V4.99454C13.0189 5.11019 12.9729 5.22111 12.8911 5.30289C12.8094 5.38467 12.6985 5.43061 12.5828 5.43061C12.4671 5.43061 12.3562 5.38467 12.2744 5.30289C12.1927 5.22111 12.1467 5.11019 12.1467 4.99454V1.6865L8.54565 5.28758C9.25366 6.15378 9.60168 7.25897 9.51773 8.37456C9.43377 9.49015 8.92427 10.5308 8.09459 11.2813C7.26491 12.0318 6.17853 12.4347 5.06014 12.4067C3.94174 12.3787 2.87689 11.9219 2.08582 11.1308C1.29475 10.3397 0.83797 9.27488 0.809962 8.15649C0.781954 7.03809 1.18486 5.95171 1.93534 5.12204C2.68582 4.29236 3.72648 3.78285 4.84207 3.6989C5.95766 3.61494 7.06284 3.96296 7.92904 4.67097L11.5301 1.0699H8.22209ZM5.16959 4.55847C4.24436 4.55847 3.35703 4.92601 2.70279 5.58025C2.04856 6.23448 1.68101 7.12181 1.68101 8.04704C1.68101 8.97227 2.04856 9.8596 2.70279 10.5138C3.35703 11.1681 4.24436 11.5356 5.16959 11.5356C6.09481 11.5356 6.98214 11.1681 7.63638 10.5138C8.29061 9.8596 8.65816 8.97227 8.65816 8.04704C8.65816 7.12181 8.29061 6.23448 7.63638 5.58025C6.98214 4.92601 6.09481 4.55847 5.16959 4.55847V4.55847Z" fill = "#64D1FE"></path></svg>`;

                    if(full['gender'] == 'Female'){
                        gender = `<svg width="11" height="17" viewBox="0 0 11 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M5.36133 1.07318C4.30046 1.07318 3.28305 1.49461 2.5329 2.24476C1.78276 2.9949 1.36133 4.01232 1.36133 5.07318C1.36133 6.13405 1.78276 7.15146 2.5329 7.90161C3.28305 8.65176 4.30046 9.07318 5.36133 9.07318C6.42219 9.07318 7.43961 8.65176 8.18976 7.90161C8.9399 7.15146 9.36133 6.13405 9.36133 5.07318C9.36133 4.01232 8.9399 2.9949 8.18976 2.24476C7.43961 1.49461 6.42219 1.07318 5.36133 1.07318V1.07318ZM0.361328 5.07318C0.36134 4.1056 0.642099 3.1588 1.16956 2.34762C1.69701 1.53644 2.4485 0.895725 3.33289 0.503187C4.21727 0.110649 5.19656 -0.0168506 6.15197 0.136152C7.10738 0.289155 7.99788 0.716086 8.71545 1.36517C9.43303 2.01425 9.94686 2.85759 10.1946 3.79292C10.4424 4.72825 10.4134 5.71537 10.1113 6.63457C9.80916 7.55377 9.2468 8.36556 8.49242 8.97148C7.73804 9.5774 6.82406 9.95143 5.86133 10.0482V12.0732H7.86133C7.99394 12.0732 8.12111 12.1259 8.21488 12.2196C8.30865 12.3134 8.36133 12.4406 8.36133 12.5732C8.36133 12.7058 8.30865 12.833 8.21488 12.9267C8.12111 13.0205 7.99394 13.0732 7.86133 13.0732H5.86133V15.5732C5.86133 15.7058 5.80865 15.833 5.71488 15.9267C5.62111 16.0205 5.49394 16.0732 5.36133 16.0732C5.22872 16.0732 5.10154 16.0205 5.00777 15.9267C4.91401 15.833 4.86133 15.7058 4.86133 15.5732V13.0732H2.86133C2.72872 13.0732 2.60154 13.0205 2.50777 12.9267C2.41401 12.833 2.36133 12.7058 2.36133 12.5732C2.36133 12.4406 2.41401 12.3134 2.50777 12.2196C2.60154 12.1259 2.72872 12.0732 2.86133 12.0732H4.86133V10.0482C3.62801 9.92423 2.4847 9.34659 1.65321 8.42732C0.821712 7.50806 0.361313 6.31271 0.361328 5.07318V5.07318Z" fill="#E1747A"></path></svg>`;
                    }

                    return (`<div class="d-flex align-middle m-0 p-0 gap-8">
                            <div class="align-items-center m-0 p-0">
                                <img class="img-datatable img-view" src="https://api-careersite.wachid.dev/storage/` + photo + `" onerror="this.src='/media/candidate.png'" alt="">
                            </div>

                            <div class="my-auto mx-0" style="line-height: 1.3;">
                                <h5 class="text-color-primary-blue-500 font-size-heading-4 mb-0">`+ gender +` <a href="` + url_media_lokal + `/candidate/profile?id=` + encryptParameterURL(cid) + `">` + data + `</a> (`+ age(full['dob']) +`)</h5>
                                <p class="text-color-main-text font-size-heading-5 mb-0">` + email + `</p>
                                <a href="https://wa.me/` + phone + `" target="_blank" style="font-size: 12px;">` + phone + `</a>
                            </div>
                        </div>`);
                }
            },{
                data: "vacancy_name",
                name: "vacancy_name",
                // render: function (data, type, full, meta) {
                //     return `<div class="d-flex flex-column">
                //                 <span class="font-size-heading-4 text-color-main-text mb-1">${data}</span>
                //                 <div class="btn-group d-flex w-fit-content">
                //                     <button class="btn btn-pill btn-outline-primary btn-sm w-fit-content font-size-heading-5 py-1 px-3 dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                //                         Directory Details
                //                     </button>
                //                     <div class="dropdown-menu dropdown-menu-lg p-3">
                //                         <table class="table table-borderless m-0">
                //                             <tr>
                //                                 <td class="font-size-paragraphs-h5 text-color-main-text align-top p-0">FPTK Number</td>
                //                                 <td class="font-size-paragraphs-h5 text-color-main-text align-top p-0"> : ${full['fptk_number']}</td>
                //                             <tr>
                //                             <tr>
                //                                 <td class="font-size-paragraphs-h5 text-color-main-text align-top p-0">Branch</td>
                //                                 <td class="font-size-paragraphs-h5 text-color-main-text align-top p-0"> : ${full['personnel_area_desc']}</td>
                //                             <tr>
                //                             <tr>
                //                                 <td class="font-size-paragraphs-h5 text-color-main-text align-top p-0">Directorate</td>
                //                                 <td class="font-size-paragraphs-h5 text-color-main-text align-top p-0"> : ${full['directorate_desc']}</td>
                //                             <tr>
                //                             <tr>
                //                                 <td class="font-size-paragraphs-h5 text-color-main-text align-top p-0">Department</td>
                //                                 <td class="font-size-paragraphs-h5 text-color-main-text align-top p-0"> : ${full['department_desc']}</td>
                //                             <tr>
                //                             <tr>
                //                                 <td class="font-size-paragraphs-h5 text-color-main-text align-top p-0">Division</td>
                //                                 <td class="font-size-paragraphs-h5 text-color-main-text align-top p-0"> : ${full['division_desc']}</td>
                //                             <tr>
                //                             <tr>
                //                                 <td class="font-size-paragraphs-h5 text-color-main-text align-top p-0">Section</td>
                //                                 <td class="font-size-paragraphs-h5 text-color-main-text align-top p-0"> : ${full['section_desc']}</td>
                //                             <tr>
                //                             <tr>
                //                                 <td class="font-size-paragraphs-h5 text-color-main-text align-top p-0">Position</td>
                //                                 <td class="font-size-paragraphs-h5 text-color-main-text align-top p-0"> : ${full['position']}</td>
                //                             <tr>
                //                         </table>
                //                     </div>
                //                 </div>
                //             </div>
                //         `
                // }
            },{
                data: "interview_date",
                name: "interview_date",
                render: function (data, type, row, meta) {
                    let tmp_tz = row['timezone'];
                    let date = moment(new Date(data)).format("MMM D, YYYY");
                    let time = moment(new Date(data)).format("HH:mm");
                    let result = date + `<p class="text-uppercase font-size-heading-5 mb-0"> `+ time + ` ` + tmp_tz + `</p>`;

                    return result;
                },
            },{
                data: 'pass_status',
                name: 'pass_status',
                render: function(data, type, full, meta) {
                    switch (data) {
                        case 0: return (`<span class="badge bg-primary-blue-400 text-white badge-pill font-size-content-label-strong py-3 px-5">Process</span>`);
                        case 1: return (`<span class="badge bg-primary-green-500 text-white badge-pill font-size-content-label-strong py-3 px-5">Passed</span>`);
                        case 2: return (`<span class="badge bg-primary-red text-white badge-pill font-size-content-label-strong py-3 px-5">Failed</span>`);
                        default: return (`<span class="badge badge-info badge-pill font-size-content-label-strong py-3 px-5">N/A</span>`);
                    }
                }
            },{
                data: '',
                render: function(data, type, full, meta) {
                    let iid         = full['interview_id'];
                    let vid         = full['vacancy_id'];
                    let vname       = full['vacancy_name'];
                    let cid         = full['candidate_id'];
                    let full_name   = full['full_name'];
                    let email       = full['email'];
                    let all_flow    = full['all_flow'];
                    let flow_id     = full['flow_id'];
                    let pass_status = full['pass_status'];
                    let btn         = '';

                    // btn Set Interview
                    let btn_interview = `
                        <a onclick="setInterview(` + vid + `, '` + vname + `', ` + cid + `, '` + email + `', '` + full_name + `')" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                            <svg class="stroke-gray-ab" title="stroke" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 4H6C3.79086 4 2 5.79086 2 8V18C2 20.2091 3.79086 22 6 22H18C20.2091 22 22 20.2091 22 18V8C22 5.79086 20.2091 4 18 4Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8 2V6M16 2V6M2 10H22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Next Process
                            </span>
                        </a>`;

                    // btn Hire
                    let btn_hire = `
                    <a onclick="hireCandidate(`+ vid +`, `+ cid +`, `+ iid +`, '`+ encodeURI(full_name) +`', '`+ encodeURI(email) +`')" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                        <svg class="stroke-gray-ab" title="stroke" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18 4H6C3.79086 4 2 5.79086 2 8V18C2 20.2091 3.79086 22 6 22H18C20.2091 22 22 20.2091 22 18V8C22 5.79086 20.2091 4 18 4Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M8 2V6M16 2V6M2 10H22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="align-middle my-auto">
                            Hire
                        </span>
                    </a>`;

                    // btn Reschedule
                    let btn_reschedule  =
                        `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="getInterview('` + iid + `', '` + cid + `', '`+ full['flow_id'] +`', '`+ full['flow_desc'] +`')">
                            <svg class="stroke-gray-ab" title="stroke" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 19H5C3.93913 19 2.92172 18.5786 2.17157 17.8284C1.42143 17.0783 1 16.0609 1 15V6C1 4.93913 1.42143 3.92172 2.17157 3.17157C2.92172 2.42143 3.93913 2 5 2H16C17.0609 2 18.0783 2.42143 18.8284 3.17157C19.5786 3.92172 20 4.93913 20 6V9M7 1V3M14 1V3M1 7H20M17.5 14.643L16 16.143" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16 21C18.7614 21 21 18.7614 21 16C21 13.2386 18.7614 11 16 11C13.2386 11 11 13.2386 11 16C11 18.7614 13.2386 21 16 21Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Detail & Reschedule
                            </span>
                        </a>`;

                    // btn Set Interview Result
                    // var btn_update_result =
                    //     `<a onclick="updateResult(` + iid + `, '`+ full_name +`', '`+ email +`')" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                    //         <svg class="stroke-gray-ab" title="stroke" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    //             <path d="M18 4H6C3.79086 4 2 5.79086 2 8V18C2 20.2091 3.79086 22 6 22H18C20.2091 22 22 20.2091 22 18V8C22 5.79086 20.2091 4 18 4Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    //             <path d="M8 2V6M16 2V6M2 10H22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    //         </svg>
                    //         <span class="align-middle my-auto">
                    //             Update Result
                    //         </span>
                    //     </a>`;
                    let btn_update_result = `
                        <a onclick="updateResult(` + iid + `)" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                            <svg class="stroke-gray-ab" title="stroke" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 4H6C3.79086 4 2 5.79086 2 8V18C2 20.2091 3.79086 22 6 22H18C20.2091 22 22 20.2091 22 18V8C22 5.79086 20.2091 4 18 4Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8 2V6M16 2V6M2 10H22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Update Result
                            </span>
                        </a>`;

                    // btn Stage Result
                    let btn_history = `
                        <a onclick="stageResult(` + vid + `, `+ cid +`, `+ iid +`)" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                            <svg class="stroke-gray-ab" title="stroke" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 4H6C3.79086 4 2 5.79086 2 8V18C2 20.2091 3.79086 22 6 22H18C20.2091 22 22 20.2091 22 18V8C22 5.79086 20.2091 4 18 4Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8 2V6M16 2V6M2 10H22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span class="align-middle my-auto">
                                View History
                            </span>
                        </a>`;

                    // btn Blacklist
                    let btn_blacklist =
                        `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="blacklistCandidate(` + vid + `,` + cid + `)">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 1.5C6.20156 1.5 1.5 6.20156 1.5 12C1.5 17.7984 6.20156 22.5 12 22.5C17.7984 22.5 22.5 17.7984 22.5 12C22.5 6.20156 17.7984 1.5 12 1.5ZM12 20.7188C7.18594 20.7188 3.28125 16.8141 3.28125 12C3.28125 9.91406 4.01484 7.99688 5.23828 6.49688L17.5031 18.7617C16.0031 19.9852 14.0859 20.7188 12 20.7188ZM18.7617 17.5031L6.49688 5.23828C7.99688 4.01484 9.91406 3.28125 12 3.28125C16.8141 3.28125 20.7188 7.18594 20.7188 12C20.7188 14.0859 19.9852 16.0031 18.7617 17.5031Z" fill="#ABABAB"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Blacklist
                            </span>
                        </a>`;

                    if(user_type == 'PAR'){
                        btn = (`
                            <button type="button" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 justify-content-between" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Action
                                <i class="fa fa-angle-down p-0 mt-1 float-right"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right shadow-5 px-2">
                                `+ btn_history +`
                            </div>
                        `);
                    } else if (pass_status == 2) {
                        btn = (`
                            <button type="button" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 justify-content-between" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Action
                                <i class="fa fa-angle-down p-0 mt-1 float-right"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right shadow-5 px-2">
                                `+ btn_history +`
                                `+ btn_blacklist +`
                            </div>
                        `);
                    } else if(pass_status == 1){
                        btn = (`
                            <button type="button" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 justify-content-between" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Action
                                <i class="fa fa-angle-down p-0 mt-1 float-right"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right shadow-5 px-2">
                                `+ (all_flow == 1 ? '' : btn_interview) +`
                                `+ btn_hire +`
                                `+ btn_history +`
                                `+ btn_blacklist +`
                            </div>
                        `);
                    } else {
                        btn = (`
                            <button type="button" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 justify-content-between" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Action
                                <i class="fa fa-angle-down p-0 mt-1 float-right"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right shadow-5 px-2">
                                `+ btn_update_result +`
                                `+ btn_reschedule +`
                                `+ btn_history +`
                                `+ btn_blacklist +`
                            </div>
                        `);
                    }

                    return btn;
                }
            }
        ];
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
        let initComplete = function() {
            let c_name = GetURLParameter('c_name');

            if (checkParams(['c_name']))
                $('#search').val(decodeURIComponent(c_name)).change();
        };

        getDataTable("#table-psikotest", ajax, callback, columns, columnDefs, initComplete);

        $("#status").change(function(event) {
            refreshData();
        });
    };

    return {
        init: function() {
            datalist();
        },
    };
}();

$(document).ready(function() {
    pageTools(null, [
        [url_media_lokal, 'Dashboard'],
        ['#', 'Process'],
        ['#', 'Psikotest'],
    ]);

    getdata.init();
    $('#status').select2({ width: "100%" });
});

function refreshData() {
    $('#table-psikotest').DataTable().ajax.reload();
}
