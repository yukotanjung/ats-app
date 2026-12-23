"use strict";

var getdata = function() {
    var datalist = function() {
        let ajax       = {
            type: 'POST',
            url: url_api + '/offering/list-data',
            beforeSend: function(xhr) { 
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            data: function(data) {
                data.status = $('#status_offer option:selected').val();
            },
        };
        let callback   = function(settings) {
            $('.candidate-offering').html($('#table-offering').DataTable().rows().count() + " Candidates");
        };
        let columns    = [{
                data: 'full_name',
                name: 'full_name',
                render: function(data, type, full, meta) {
                    var email = full['email'];
                    var photo = full['photo'];
                    var candidate_id = full['candidate_id'];

                    return (`
                        <div class="d-flex align-middle m-0 p-0 gap-8">
                            <div class="align-items-center m-0 p-0">
                                <img class="img-datatable img-view" src="`+ url_photo + `/` + photo +`" onerror="this.src='/media/candidate.png'" alt="">
                            </div>

                            <div class="my-auto mx-0">
                                <h5 class="text-color-primary-blue-500 font-size-heading-4 mb-2"><a href="`+ url_media_lokal +`/candidate/profile?id=` + encryptParameterURL(candidate_id) + `">` + data + `</a></h5>
                                <span class="text-color-main-text font-size-heading-6">` + email + `</span>
                            </div>
                        </div>
                    `);
                }
            }, {
                data: "vacancy_name",
                name: "vacancy_name"
            },
            {
                data: 'status',
                name: 'status',
                render: function(data, type, full, meta) {
                    let is_complete = full['is_complete'];
                    let status = `"> N/A`;

                    // if (data == 0 && is_complete == 0) return (`<span class="badge badge-pill bg-secondary-yellow-500 text-white font-size-content-label-strong py-3 px-5">Waiting for Document</span>`);
                    switch (data) {
                        case 0: status = `bg-blue-purple"> Ready to Offer`; break;
                        case 1: status = `bg-blue-6DA0FF"> Offer in Process`; break;
                        case 2: status = `bg-blue-6DA0FF"> Accepted`; break;
                        case 3: status = `bg-primary-red"> Cancel`; break;
                        case 4: status = `bg-secondary-yellow-500"> Returned`; break;
                        case 5: status = `bg-blue-6DA0FF"> Hired`; break;
                        default: break;
                    }

                    return (`<span class="badge badge-pill text-white font-size-content-label-strong py-3 px-5 `+ status +`</span>`);
                }
            },
            {
                data: 'candidate_id',
                name: 'candidate_id',
                render: function(data, type, full, meta) {
                    var is_complete = full['is_complete'];
                    var status      = full['status']
                    var vid         = full['vacancy_id'];
                    var cid         = full['candidate_id'];
                    var coid        = full['candidate_offering_id'];

                    if (is_complete == 0) {
                        return (`
                            <a href="` + url_media_lokal + `/process/offering-letter/candidate-file?cid=` + encryptParameterURL(cid) + `" class="btn btn-icon btn-circle disabled">
                                <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14.9993 21.6668H24.9993M14.9993 28.3335H19.9993M6.66602 6.66683V33.3335C6.66602 34.2176 7.0172 35.0654 7.64233 35.6905C8.26745 36.3156 9.11529 36.6668 9.99935 36.6668H29.9993C30.8834 36.6668 31.7312 36.3156 32.3564 35.6905C32.9815 35.0654 33.3327 34.2176 33.3327 33.3335V13.9035C33.3326 13.4594 33.2438 13.0198 33.0715 12.6106C32.8992 12.2013 32.6469 11.8306 32.3293 11.5202L24.9293 4.2835C24.3066 3.67459 23.4703 3.3336 22.5993 3.3335H9.99935C9.11529 3.3335 8.26745 3.68469 7.64233 4.30981C7.0172 4.93493 6.66602 5.78277 6.66602 6.66683V6.66683Z" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M23.332 3.3335V10.0002C23.332 10.8842 23.6832 11.7321 24.3083 12.3572C24.9335 12.9823 25.7813 13.3335 26.6654 13.3335H33.332"  stroke="#ABABAB" stroke-width="2" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        `);
                    } else {
                        return (`
                            <a href="` + url_media_lokal + `/process/offering-letter/candidate-file?cid=` + encryptParameterURL(cid) + `" class="btn btn-icon btn-circle">
                                <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14.9993 21.6668H24.9993M14.9993 28.3335H19.9993M6.66602 6.66683V33.3335C6.66602 34.2176 7.0172 35.0654 7.64233 35.6905C8.26745 36.3156 9.11529 36.6668 9.99935 36.6668H29.9993C30.8834 36.6668 31.7312 36.3156 32.3564 35.6905C32.9815 35.0654 33.3327 34.2176 33.3327 33.3335V13.9035C33.3326 13.4594 33.2438 13.0198 33.0715 12.6106C32.8992 12.2013 32.6469 11.8306 32.3293 11.5202L24.9293 4.2835C24.3066 3.67459 23.4703 3.3336 22.5993 3.3335H9.99935C9.11529 3.3335 8.26745 3.68469 7.64233 4.30981C7.0172 4.93493 6.66602 5.78277 6.66602 6.66683V6.66683Z" stroke="#0A84FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M23.332 3.3335V10.0002C23.332 10.8842 23.6832 11.7321 24.3083 12.3572C24.9335 12.9823 25.7813 13.3335 26.6654 13.3335H33.332" stroke="#0A84FF" stroke-width="2" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        `);
                    }
                }
            },
            {
                data: '',
                render: function(data, type, full, meta) {
                    let iid         = full['interview_id'];
                    let vid         = full['vacancy_id'];
                    let cid         = full['candidate_id'];
                    let cemail       = full['email'];
                    let coid        = full['candidate_offering_id'];
                    let status      = full['status'];
                    let is_complete = full['is_complete'];
                    let fresh_grad  = full['fresh_graduate'];
                    let full_name   = full['full_name'];
                    let lock        = full['lock'];
                    let locked_by   = full['locked_by'];
                    let param       = {
                        'lock': {
                            'flag': lock,
                            'locked_by': locked_by,
                        },
                        'full_name': full_name,
                    }

                    let btn_add_ol = 
                        `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="` + url_media_lokal + `/process/offering-letter/form?vid=` + encryptParameterURL(vid) + `&id=` + encryptParameterURL(cid) + `&coid=` + encryptParameterURL(coid) + `">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24">
                                <path fill="#ababab" d="M20 4H6c-1.103 0-2 .897-2 2v5h2V8l6.4 4.8a1.001 1.001 0 0 0 1.2 0L20 8v9h-8v2h8c1.103 0 2-.897 2-2V6c0-1.103-.897-2-2-2zm-7 6.75L6.666 6h12.668L13 10.75z"/><path fill="#ababab" d="M2 12h7v2H2zm2 3h6v2H4zm3 3h4v2H7z"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Offering Letter
                            </span>
                        </a>`;
                    let btn_cancel_ol = 
                        `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="cancelOfferingLetter(` + coid + `)">
                            <svg class="fill-primary-red" title="fill" width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 22.5C9.21523 22.5 6.54451 21.3938 4.57538 19.4246C2.60625 17.4555 1.5 14.7848 1.5 12C1.5 9.21523 2.60625 6.54451 4.57538 4.57538C6.54451 2.60625 9.21523 1.5 12 1.5C14.7848 1.5 17.4555 2.60625 19.4246 4.57538C21.3938 6.54451 22.5 9.21523 22.5 12C22.5 14.7848 21.3938 17.4555 19.4246 19.4246C17.4555 21.3938 14.7848 22.5 12 22.5ZM12 24C15.1826 24 18.2348 22.7357 20.4853 20.4853C22.7357 18.2348 24 15.1826 24 12C24 8.8174 22.7357 5.76516 20.4853 3.51472C18.2348 1.26428 15.1826 0 12 0C8.8174 0 5.76516 1.26428 3.51472 3.51472C1.26428 5.76516 0 8.8174 0 12C0 15.1826 1.26428 18.2348 3.51472 20.4853C5.76516 22.7357 8.8174 24 12 24V24Z"/>
                                <path d="M6.97034 6.96888C7.04001 6.89903 7.12277 6.84362 7.21389 6.80581C7.30501 6.768 7.40269 6.74854 7.50134 6.74854C7.59999 6.74854 7.69767 6.768 7.78879 6.80581C7.87991 6.84362 7.96267 6.89903 8.03234 6.96888L12.0013 10.9394L15.9703 6.96888C16.0401 6.89914 16.1229 6.84383 16.214 6.80609C16.3051 6.76835 16.4027 6.74893 16.5013 6.74893C16.6 6.74893 16.6976 6.76835 16.7887 6.80609C16.8798 6.84383 16.9626 6.89914 17.0323 6.96888C17.1021 7.03861 17.1574 7.12139 17.1951 7.2125C17.2329 7.30361 17.2523 7.40126 17.2523 7.49988C17.2523 7.59849 17.2329 7.69614 17.1951 7.78725C17.1574 7.87836 17.1021 7.96114 17.0323 8.03088L13.0618 11.9999L17.0323 15.9689C17.1021 16.0386 17.1574 16.1214 17.1951 16.2125C17.2329 16.3036 17.2523 16.4013 17.2523 16.4999C17.2523 16.5985 17.2329 16.6961 17.1951 16.7873C17.1574 16.8784 17.1021 16.9611 17.0323 17.0309C16.9626 17.1006 16.8798 17.1559 16.7887 17.1937C16.6976 17.2314 16.6 17.2508 16.5013 17.2508C16.4027 17.2508 16.3051 17.2314 16.214 17.1937C16.1229 17.1559 16.0401 17.1006 15.9703 17.0309L12.0013 13.0604L8.03234 17.0309C7.96261 17.1006 7.87982 17.1559 7.78872 17.1937C7.69761 17.2314 7.59996 17.2508 7.50134 17.2508C7.40272 17.2508 7.30507 17.2314 7.21396 17.1937C7.12286 17.1559 7.04007 17.1006 6.97034 17.0309C6.90061 16.9611 6.84529 16.8784 6.80756 16.7873C6.76982 16.6961 6.75039 16.5985 6.75039 16.4999C6.75039 16.4013 6.76982 16.3036 6.80756 16.2125C6.84529 16.1214 6.90061 16.0386 6.97034 15.9689L10.9408 11.9999L6.97034 8.03088C6.9005 7.96121 6.84508 7.87844 6.80727 7.78733C6.76946 7.69621 6.75 7.59853 6.75 7.49988C6.75 7.40122 6.76946 7.30354 6.80727 7.21242C6.84508 7.12131 6.9005 7.03854 6.97034 6.96888Z"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Cancel Offering Letter
                            </span>
                        </a>`;
                    let btn_detail_ol = 
                        `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="` + url_media_lokal + `/process/offering-letter/view?vid=` + encryptParameterURL(vid) + `&id=` + encryptParameterURL(cid) + `&coid=` + encryptParameterURL(coid) + `">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24">
                                <path fill="#ababab" d="M20 4H6c-1.103 0-2 .897-2 2v5h2V8l6.4 4.8a1.001 1.001 0 0 0 1.2 0L20 8v9h-8v2h8c1.103 0 2-.897 2-2V6c0-1.103-.897-2-2-2zm-7 6.75L6.666 6h12.668L13 10.75z"/>
                                <path fill="#ababab" d="M2 12h7v2H2zm2 3h6v2H4zm3 3h4v2H7z"/>
                            </svg>
                            <span class="align-middle my-auto">
                                View Offering Letter
                            </span>
                        </a>`;
                    let btn_send_privy_notif = 
                        `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="sendPrivyNotif(`+ coid +`, '`+ cemail +`')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 256 256">
                                <path fill="#ababab" d="M225.88 30.12a13.83 13.83 0 0 0-13.7-3.58h-.11L20.14 84.77A14 14 0 0 0 18 110.88l85.61 40.55a2.08 2.08 0 0 1 .95.95L145.12 238a13.87 13.87 0 0 0 12.61 8c.4 0 .81 0 1.21-.05a13.9 13.9 0 0 0 12.29-10.09l58.2-191.93v-.11a13.83 13.83 0 0 0-3.55-13.7Zm-8 10.4l-58.15 191.91v.11a1.88 1.88 0 0 1-1.76 1.45a1.86 1.86 0 0 1-2-1.14l-40-84.36l48.24-48.24a6 6 0 1 0-8.49-8.49L107.52 140l-84.37-40a2 2 0 0 1 .31-3.74h.11l191.91-58.18a1.94 1.94 0 0 1 1.92.52a2 2 0 0 1 .52 1.92Z"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Send Privy Notification
                            </span>
                        </a>`;
                    let btn_cancel_note = 
                        `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="cancellationNotes(`+ coid +`)">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256">
                                <path fill="#ababab" d="M90 96a6 6 0 0 1 6-6h64a6 6 0 0 1 0 12H96a6 6 0 0 1-6-6Zm6 38h64a6 6 0 0 0 0-12H96a6 6 0 0 0 0 12Zm32 20H96a6 6 0 0 0 0 12h32a6 6 0 0 0 0-12Zm94-106v108.69a13.94 13.94 0 0 1-4.1 9.9l-51.31 51.31a13.94 13.94 0 0 1-9.9 4.1H48a14 14 0 0 1-14-14V48a14 14 0 0 1 14-14h160a14 14 0 0 1 14 14ZM48 210h106v-50a6 6 0 0 1 6-6h50V48a2 2 0 0 0-2-2H48a2 2 0 0 0-2 2v160a2 2 0 0 0 2 2Zm153.52-44H166v35.52Z"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Cancellation Notes
                            </span>
                        </a>`;
                    let btn_reply_note = 
                        `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="replyNotes(`+ coid +`)">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 256 256">
                                <path fill="#ababab" d="M90 96a6 6 0 0 1 6-6h64a6 6 0 0 1 0 12H96a6 6 0 0 1-6-6Zm6 38h64a6 6 0 0 0 0-12H96a6 6 0 0 0 0 12Zm32 20H96a6 6 0 0 0 0 12h32a6 6 0 0 0 0-12Zm94-106v108.69a13.94 13.94 0 0 1-4.1 9.9l-51.31 51.31a13.94 13.94 0 0 1-9.9 4.1H48a14 14 0 0 1-14-14V48a14 14 0 0 1 14-14h160a14 14 0 0 1 14 14ZM48 210h106v-50a6 6 0 0 1 6-6h50V48a2 2 0 0 0-2-2H48a2 2 0 0 0-2 2v160a2 2 0 0 0 2 2Zm153.52-44H166v35.52Z"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Candidate Notes
                            </span>
                        </a>`;
                    let btn_edit_ol = 
                        `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="` + url_media_lokal + `/process/offering-letter/form/edit?vid=` + encryptParameterURL(vid) + `&id=` + encryptParameterURL(cid) + `&coid=` + encryptParameterURL(coid) + `">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 256 256">
                                <path fill="#ababab" d="m228.24 59.76l-32-32a6 6 0 0 0-8.48 0l-96 96A6 6 0 0 0 90 128v32a6 6 0 0 0 6 6h32a6 6 0 0 0 4.24-1.76l96-96a6 6 0 0 0 0-8.48ZM125.51 154H102v-23.51l66-66L191.51 88ZM200 79.51L176.49 56L192 40.49L215.51 64ZM222 120v88a14 14 0 0 1-14 14H48a14 14 0 0 1-14-14V48a14 14 0 0 1 14-14h88a6 6 0 0 1 0 12H48a2 2 0 0 0-2 2v160a2 2 0 0 0 2 2h160a2 2 0 0 0 2-2v-88a6 6 0 0 1 12 0Z"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Edit Offering Letter
                            </span>
                        </a>`;
                    let btn_hire = 
                        `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="hireCandidate(`+ vid +`, `+ cid +`)">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 256 256">
                                <path fill="#ababab" d="M170 56a6 6 0 0 1 6-6h18V32a6 6 0 0 1 12 0v18h18a6 6 0 0 1 0 12h-18v18a6 6 0 0 1-12 0V62h-18a6 6 0 0 1-6-6Zm58.59 55A101.9 101.9 0 1 1 145 27.41a6 6 0 1 1-2 11.83A91.66 91.66 0 0 0 128 38a89.95 89.95 0 0 0-65.51 151.64a77.53 77.53 0 0 1 40-31.38a46 46 0 1 1 51 0a77.53 77.53 0 0 1 40 31.38A89.65 89.65 0 0 0 218 128a91.76 91.76 0 0 0-1.24-15a6 6 0 1 1 11.83-2ZM128 154a34 34 0 1 0-34-34a34 34 0 0 0 34 34Zm0 64a89.58 89.58 0 0 0 56.56-20a66 66 0 0 0-113.12 0A89.58 89.58 0 0 0 128 218Z"/>
                            </svg>
                            <span class="align-middle my-auto">
                                Hire Candidate
                            </span>
                        </a>`;
                    let output_disabled = 
                        `<button type="button" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 justify-content-between disabled">
                            Action 
                            <i class="fa fa-angle-down p-0 mt-1 float-right"></i>
                        </button>`;
                    // let btn_request_document = 
                    //     `<a class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#" onclick="requestDocument('` + full_name + `', '` + cid + `', '` + email + `', '` + coid + `', '` + fresh_grad + `')">
                    //         <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    //             <path d="M9 13H15M9 17H12M4 4V20C4 20.5304 4.21071 21.0391 4.58579 21.4142C4.96086 21.7893 5.46957 22 6 22H18C18.5304 22 19.0391 21.7893 19.4142 21.4142C19.7893 21.0391 20 20.5304 20 20V8.342C20 8.07556 19.9467 7.81181 19.8433 7.56624C19.7399 7.32068 19.5885 7.09824 19.398 6.912L14.958 2.57C14.5844 2.20466 14.0826 2.00007 13.56 2H6C5.46957 2 4.96086 2.21071 4.58579 2.58579C4.21071 2.96086 4 3.46957 4 4V4Z" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    //             <path d="M14 2V6C14 6.53043 14.2107 7.03914 14.5858 7.41421C14.9609 7.78929 15.4696 8 16 8H20" stroke="#ABABAB" stroke-width="2" stroke-linejoin="round"/>
                    //         </svg>
                    //         <span class="align-middle my-auto">
                    //             Request Document
                    //         </span>
                    //     </a>`;                        

                    // if (status == 0 && is_complete == 0) return output_doc;
                    let lockedStatus = pButton(param);
                    let locked = lockedStatus[0];
                    let lockedAccess = lockedStatus[1];
                    let btnGoToLocked = 
                        `<button type="button" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 justify-content-between" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Action 
                            <i class="fa fa-angle-down p-0 mt-1 float-right"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right shadow-5 px-2">
                            `+ lockedStatus[2] +`
                        </div>`;
                    let btn = '';

                    if (locked) {
                        if (lockedAccess) {
                            btn = 
                                `<button type="button" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 justify-content-between" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Action 
                                    <i class="fa fa-angle-down p-0 mt-1 float-right"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right shadow-5 px-2">`;
    
                            switch (status) {
                                case 0: btn += btn_add_ol + btn_cancel_ol + `<hr class="my-3">` + lockedStatus[2] + `</div>`; break;
                                case 1: btn += btn_hire + btn_detail_ol + btn_cancel_ol + `<hr class="my-3">` + lockedStatus[2] + `</div>`; break;
                                case 2: btn += btn_detail_ol + btn_send_privy_notif + `</div>`; break;
                                case 3: btn += btn_cancel_note + `<hr class="my-3">` + lockedStatus[2] + `</div>`; break; // shows modal, can undo cancel from modal
                                case 4: btn += btn_reply_note + btn_edit_ol + btn_cancel_ol + `<hr class="my-3">` + lockedStatus[2] + `</div>`; break;
                                default: btn = output_disabled; break
                            }    
                        } else {
                            btn = btnGoToLocked;
                        }
                    } else {
                        btn = 
                                `<button type="button" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 justify-content-between" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Action 
                                    <i class="fa fa-angle-down p-0 mt-1 float-right"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right shadow-5 px-2">`;
    
                            switch (status) {
                                case 0: btn += btn_add_ol + btn_cancel_ol + `</div>`; break;
                                case 1: btn += btn_hire + btn_detail_ol + btn_cancel_ol + `</div>`; break;
                                case 2: btn += btn_detail_ol + btn_send_privy_notif + `</div>`; break;
                                case 3: btn += btn_cancel_note + `</div>`; break; // shows modal, can undo cancel from modal
                                case 4: btn += btn_reply_note + btn_edit_ol + btn_cancel_ol + `</div>`; break;
                                default: btn = output_disabled; break
                            }    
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

        getDataTable("#table-offering", ajax, callback, columns, columnDefs, initComplete);

        $("#status_offer").change(function(event) {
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
        ['#', 'Offering Letter'],
    ]);

    getdata.init();
    $('.select2').select2({ width: "100%" });
});

// Send request document to candidate
function requestDocument(full_name, cid, email, coid, fresh_grad) {
    closeDropdown();
    $.ajax({
        method: "post",
        url: url_media_lokal + "/process/offering-letter/request-document",
        dataType: "json",
        data: {
            full_name: full_name,
            candidate_id: cid,
            email: email,
            candidate_offering_id: coid,
            fresh_grad: fresh_grad,
        },
        success: function(response) {
            refreshData();
            
            if (response.code == "200")
                getToast("letter-blue", "Offering Letter has been Sent!", "Candidate status has been updated!", "success");
            else
                errorSwal(response);
        },
    });
}

function refreshData() {
    $('#table-offering').DataTable().ajax.reload();
}