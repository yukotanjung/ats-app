"use strict";

var table_offered = $('#candidate-offered');

$(document).ready(function() {
    pageTools(url_media_lokal + '/candidate/explore', [
        [url_media_lokal, 'Dashboard'],
        ['#', 'Candidate'],
        [url_media_lokal + '/candidate/explore', 'Candidate Explore'],
        ['#', 'Candidate Offered'],
    ]);
    getCandidates();

    $('.select2').select2({ width: "100%" });
});

function getCandidates() {
    table_offered.DataTable({
        processing: true,
        searching: true,
        serverSide: false,
        ordering: false,
        bInfo: false,
        mark: true,
        paging: true,
        lengthChange: true,
        scrollX: true,
        pagingType: "simple_numbers",
        deferRender: true,
        ajax: {
            type: 'POST',
            url: url_api + '/job/list-offer-candidate',
            beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
            data: function(data) {
                data.route = '__getDataList';
                data.status = $('#status option:selected').val();
            },
        },
        drawCallback: function(settings) {
            $('#recordsTotalOffered').html(table_offered.DataTable().rows().count() + " Candidates");
        },
        lengthMenu: dt_lengthMenu,
        language: dt_language,
        columns: [{
                data: 'full_name',
                searchable: true,
                className: 'align-middle text-color-main-text font-size-heading-4 pl-0 py-5',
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
            },
            {
                data: 'vacancy_name',
                name: 'vacancy_name',
                searchable: false,
                className: 'align-middle text-center text-color-main-text font-size-heading-4 py-5',
            },
            {
                data: 'invitation_status',
                searchable: false,
                className: 'align-middle text-center text-color-main-text font-size-heading-4 py-5',
                render: function(data, type, full, meta) {
                    switch (data) {
                        case 0: return (`<span class="badge badge-pill badge-yellow text-white font-size-heading-6 py-3 px-5 m-auto">Waiting</span>`);
                        case 1: return (`<span class="badge badge-pill badge-primary text-white font-size-heading-6 py-3 px-5 m-auto">Offered</span>`);
                        case 2: return (`<span class="badge badge-pill bg-secondary-red text-white font-size-heading-6 py-3 px-5 m-auto">Rejected</span>`);
                        case 3: return (`<span class="badge badge-pill badge-secondary text-white font-size-heading-6 py-3 px-5 m-auto">Expired</span>`);
                        default: break;
                    }
                }
            },
            {
                data: 'invitation_date',
                searchable: false,
                className: 'align-middle text-center text-color-main-text font-size-heading-4 py-5',
                render: function(data, type, full, meta) {
                    return moment(new Date(data)).format('dddd, D MMM')
                }
            },
            {
                data: '',
                className: 'align-middle text-center text-color-main-text font-size-heading-4 py-5',
                orderable: false,
                searchable: false,
                render: function(data, type, full, meta) {
                    var vid = full['vacancy_id'];
                    var cid = full['candidate_id'];
                    var full_name = full['full_name'];
                    var email = full['email'];
                    var status = full['invitation_status'];

                    switch (status) {
                        case 1:
                            return (`<button type="button" class="btn btn-primary btn-base-pill btn-sm font-size-heading-6 px-5" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">More</button>
                            <div class="dropdown-menu dropdown-menu-right shadow-5 py-3 px-2">
                                <a class="dropdown-item text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 px-2" href="#" data-toggle="modal" data-target="#modalSchedule" onclick="addId('#candidate-offered', '` + vid + `', '` + cid + `', '` + email + `', '` + full_name + `')">
                                    <svg class="stroke-gray-ab" title="stroke" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M18 4H6C3.79086 4 2 5.79086 2 8V18C2 20.2091 3.79086 22 6 22H18C20.2091 22 22 20.2091 22 18V8C22 5.79086 20.2091 4 18 4Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8 2V6M16 2V6M2 10H22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span class="align-middle my-auto">
                                        Interview
                                    </span>
                                </a>
                                <a class="dropdown-item text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 px-2" href="#" onclick="rejectCandidateApply(` + vid + ',' + cid + `, '#candidate-offered')">
                                    <svg class="fill-primary-red" title="fill" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 22.5C9.21523 22.5 6.54451 21.3938 4.57538 19.4246C2.60625 17.4555 1.5 14.7848 1.5 12C1.5 9.21523 2.60625 6.54451 4.57538 4.57538C6.54451 2.60625 9.21523 1.5 12 1.5C14.7848 1.5 17.4555 2.60625 19.4246 4.57538C21.3938 6.54451 22.5 9.21523 22.5 12C22.5 14.7848 21.3938 17.4555 19.4246 19.4246C17.4555 21.3938 14.7848 22.5 12 22.5ZM12 24C15.1826 24 18.2348 22.7357 20.4853 20.4853C22.7357 18.2348 24 15.1826 24 12C24 8.8174 22.7357 5.76516 20.4853 3.51472C18.2348 1.26428 15.1826 0 12 0C8.8174 0 5.76516 1.26428 3.51472 3.51472C1.26428 5.76516 0 8.8174 0 12C0 15.1826 1.26428 18.2348 3.51472 20.4853C5.76516 22.7357 8.8174 24 12 24V24Z"/>
                                        <path d="M6.97034 6.96888C7.04001 6.89903 7.12277 6.84362 7.21389 6.80581C7.30501 6.768 7.40269 6.74854 7.50134 6.74854C7.59999 6.74854 7.69767 6.768 7.78879 6.80581C7.87991 6.84362 7.96267 6.89903 8.03234 6.96888L12.0013 10.9394L15.9703 6.96888C16.0401 6.89914 16.1229 6.84383 16.214 6.80609C16.3051 6.76835 16.4027 6.74893 16.5013 6.74893C16.6 6.74893 16.6976 6.76835 16.7887 6.80609C16.8798 6.84383 16.9626 6.89914 17.0323 6.96888C17.1021 7.03861 17.1574 7.12139 17.1951 7.2125C17.2329 7.30361 17.2523 7.40126 17.2523 7.49988C17.2523 7.59849 17.2329 7.69614 17.1951 7.78725C17.1574 7.87836 17.1021 7.96114 17.0323 8.03088L13.0618 11.9999L17.0323 15.9689C17.1021 16.0386 17.1574 16.1214 17.1951 16.2125C17.2329 16.3036 17.2523 16.4013 17.2523 16.4999C17.2523 16.5985 17.2329 16.6961 17.1951 16.7873C17.1574 16.8784 17.1021 16.9611 17.0323 17.0309C16.9626 17.1006 16.8798 17.1559 16.7887 17.1937C16.6976 17.2314 16.6 17.2508 16.5013 17.2508C16.4027 17.2508 16.3051 17.2314 16.214 17.1937C16.1229 17.1559 16.0401 17.1006 15.9703 17.0309L12.0013 13.0604L8.03234 17.0309C7.96261 17.1006 7.87982 17.1559 7.78872 17.1937C7.69761 17.2314 7.59996 17.2508 7.50134 17.2508C7.40272 17.2508 7.30507 17.2314 7.21396 17.1937C7.12286 17.1559 7.04007 17.1006 6.97034 17.0309C6.90061 16.9611 6.84529 16.8784 6.80756 16.7873C6.76982 16.6961 6.75039 16.5985 6.75039 16.4999C6.75039 16.4013 6.76982 16.3036 6.80756 16.2125C6.84529 16.1214 6.90061 16.0386 6.97034 15.9689L10.9408 11.9999L6.97034 8.03088C6.9005 7.96121 6.84508 7.87844 6.80727 7.78733C6.76946 7.69621 6.75 7.59853 6.75 7.49988C6.75 7.40122 6.76946 7.30354 6.80727 7.21242C6.84508 7.12131 6.9005 7.03854 6.97034 6.96888Z"/>
                                    </svg>
                                    <span class="align-middle my-auto">
                                        Reject
                                    </span>
                                </a>
                                <a class="dropdown-item text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 px-2" href="#" onclick="lockCandidate(` + vid + `,` + cid + `)">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M18 10.5H16.5V6C16.5 4.80653 16.0259 3.66193 15.182 2.81802C14.3381 1.97411 13.1935 1.5 12 1.5C10.8065 1.5 9.66193 1.97411 8.81802 2.81802C7.97411 3.66193 7.5 4.80653 7.5 6V10.5H6C5.60218 10.5 5.22064 10.658 4.93934 10.9393C4.65804 11.2206 4.5 11.6022 4.5 12V21C4.5 21.3978 4.65804 21.7794 4.93934 22.0607C5.22064 22.342 5.60218 22.5 6 22.5H18C18.3978 22.5 18.7794 22.342 19.0607 22.0607C19.342 21.7794 19.5 21.3978 19.5 21V12C19.5 11.6022 19.342 11.2206 19.0607 10.9393C18.7794 10.658 18.3978 10.5 18 10.5ZM9 6C9 5.20435 9.31607 4.44129 9.87868 3.87868C10.4413 3.31607 11.2044 3 12 3C12.7956 3 13.5587 3.31607 14.1213 3.87868C14.6839 4.44129 15 5.20435 15 6V10.5H9V6ZM18 21H6V12H18V21Z" fill="#B0B0B0"/>
                                    </svg>
                                    <span class="align-middle my-auto">
                                        Lock
                                    </span>
                                </a>
                                <a class="dropdown-item text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 px-2" href="#" onclick="shortlistCandidate(` + vid + `,` + cid + `)">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M15.8977 15.0563C16.4649 14.7516 17.1141 14.5781 17.8055 14.5781H17.8079C17.8782 14.5781 17.911 14.4938 17.8594 14.4469C17.1404 13.8016 16.319 13.2804 15.429 12.9047C15.4196 12.9 15.4102 12.8977 15.4008 12.893C16.8563 11.8359 17.8032 10.118 17.8032 8.17969C17.8032 4.96875 15.2063 2.36719 12.0024 2.36719C8.7985 2.36719 6.20397 4.96875 6.20397 8.17969C6.20397 10.118 7.15084 11.8359 8.60865 12.893C8.59928 12.8977 8.5899 12.9 8.58053 12.9047C7.53287 13.3477 6.59303 13.9828 5.78443 14.7938C4.98051 15.5962 4.34048 16.5475 3.90006 17.5945C3.46673 18.6198 3.23287 19.7184 3.211 20.8312C3.21037 20.8563 3.21476 20.8812 3.2239 20.9044C3.23304 20.9277 3.24675 20.949 3.26423 20.9669C3.2817 20.9848 3.30258 20.999 3.32564 21.0087C3.3487 21.0184 3.37347 21.0234 3.3985 21.0234H4.8024C4.90318 21.0234 4.98756 20.9414 4.9899 20.8406C5.03678 19.0313 5.761 17.3367 7.04303 16.0523C8.36725 14.7234 10.1297 13.9922 12.0047 13.9922C13.3337 13.9922 14.6087 14.3602 15.7079 15.0492C15.7361 15.067 15.7685 15.077 15.8019 15.0782C15.8352 15.0794 15.8682 15.0719 15.8977 15.0563V15.0563ZM12.0047 12.2109C10.9313 12.2109 9.92115 11.7914 9.15943 11.0297C8.78466 10.6559 8.48754 10.2116 8.28521 9.72248C8.08288 9.23335 7.97933 8.70902 7.98053 8.17969C7.98053 7.10391 8.40006 6.09141 9.15943 5.32969C9.91881 4.56797 10.929 4.14844 12.0047 4.14844C13.0805 4.14844 14.0883 4.56797 14.8501 5.32969C15.2248 5.70349 15.5219 6.14776 15.7243 6.63689C15.9266 7.12603 16.0302 7.65036 16.029 8.17969C16.029 9.25547 15.6094 10.268 14.8501 11.0297C14.0883 11.7914 13.0782 12.2109 12.0047 12.2109ZM20.6251 17.7891H18.6563V15.8203C18.6563 15.7172 18.5719 15.6328 18.4688 15.6328H17.1563C17.0532 15.6328 16.9688 15.7172 16.9688 15.8203V17.7891H15.0001C14.8969 17.7891 14.8126 17.8734 14.8126 17.9766V19.2891C14.8126 19.3922 14.8969 19.4766 15.0001 19.4766H16.9688V21.4453C16.9688 21.5484 17.0532 21.6328 17.1563 21.6328H18.4688C18.5719 21.6328 18.6563 21.5484 18.6563 21.4453V19.4766H20.6251C20.7282 19.4766 20.8126 19.3922 20.8126 19.2891V17.9766C20.8126 17.8734 20.7282 17.7891 20.6251 17.7891Z" fill="#ABABAB"/>
                                    </svg>
                                    <span class="align-middle my-auto">
                                        Shortlist
                                    </span>
                                </a>
                                <a class="dropdown-item text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 px-2" href="#" onclick="blacklistCandidate(` + vid + `,` + cid + `)">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 1.5C6.20156 1.5 1.5 6.20156 1.5 12C1.5 17.7984 6.20156 22.5 12 22.5C17.7984 22.5 22.5 17.7984 22.5 12C22.5 6.20156 17.7984 1.5 12 1.5ZM12 20.7188C7.18594 20.7188 3.28125 16.8141 3.28125 12C3.28125 9.91406 4.01484 7.99688 5.23828 6.49688L17.5031 18.7617C16.0031 19.9852 14.0859 20.7188 12 20.7188ZM18.7617 17.5031L6.49688 5.23828C7.99688 4.01484 9.91406 3.28125 12 3.28125C16.8141 3.28125 20.7188 7.18594 20.7188 12C20.7188 14.0859 19.9852 16.0031 18.7617 17.5031Z" fill="#ABABAB"/>
                                    </svg>
                                    <span class="align-middle my-auto">
                                        Blacklist
                                    </span>
                                </a>
                            </div>
                        `);
                        case 3:
                            return (`<button type="button" class="btn btn-primary btn-base-pill btn-sm font-size-heading-6 px-5" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">More</button>
                            <div class="dropdown-menu dropdown-menu-right shadow-5 py-3 px-2">
                                <a class="dropdown-item text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 px-2" href="#" onclick="reofferCandidate(` + vid + `,` + cid + `)">
                                    <svg width="24" height="20" viewBox="0 0 24 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M23.2734 10.4224C23.2734 9.46839 22.8812 8.72589 22.2159 8.26539C22.006 8.12163 21.777 8.00778 21.5357 7.92714C21.5621 7.8544 21.5846 7.78029 21.6032 7.70514C21.7434 7.13964 21.6459 6.56964 21.4157 6.08664C20.9672 5.14539 19.9269 4.37214 18.6827 4.47639L15.0617 4.64889C15.1502 4.52739 15.2327 4.40214 15.3062 4.27389C15.5387 3.86664 15.7149 3.37389 15.6812 2.83689C15.6467 2.27889 15.3917 1.76439 14.9252 1.32939C14.0342 0.500644 12.5814 0.281644 11.5937 0.970894C11.1992 1.24689 10.7912 1.53864 10.3772 1.83339C9.74492 2.28489 9.10217 2.74389 8.48042 3.16614C7.97342 3.51114 7.50017 3.81864 7.08692 4.05864C6.66242 4.30614 6.34142 4.46064 6.12992 4.52589C2.79542 5.55939 0.763672 8.59014 0.763672 11.4769C0.763672 14.8796 3.32267 18.5089 7.36442 18.7991L16.4627 19.3324C17.0439 19.3744 17.7212 19.1771 18.2589 18.7976C18.8162 18.4039 19.3014 17.7521 19.3014 16.8671C19.3014 16.6069 19.2662 16.3706 19.2099 16.1584H19.3479C19.9802 16.1584 20.5359 15.8569 20.9207 15.4534C21.3054 15.0499 21.5747 14.4889 21.5747 13.8784C21.5804 13.4876 21.5182 13.0989 21.3909 12.7294C21.6006 12.6706 21.8043 12.592 21.9992 12.4946C22.3367 12.3229 22.6629 12.0739 22.9037 11.7146C23.1474 11.3486 23.2734 10.9136 23.2734 10.4224ZM16.5557 17.8354L7.46717 17.3029C4.34942 17.0764 2.26367 14.2361 2.26367 11.4769C2.26367 9.25389 3.86117 6.79989 6.57392 5.95839C6.95417 5.84064 7.39592 5.61564 7.84142 5.35539C8.34609 5.05573 8.84062 4.7393 9.32417 4.40664C9.95267 3.97914 10.6292 3.49689 11.2757 3.03489C11.6867 2.74239 12.0857 2.45739 12.4532 2.20089C12.7629 1.98414 13.4372 1.99464 13.9037 2.42814C14.1234 2.63289 14.1767 2.80089 14.1842 2.93064C14.1939 3.08064 14.1467 3.27939 14.0042 3.52839C13.8593 3.77065 13.6839 3.99324 13.4822 4.19064C12.7967 4.58814 12.0212 5.01714 11.5922 5.25339C11.4394 5.33707 11.3205 5.47132 11.2559 5.6331C11.1913 5.79487 11.1851 5.97409 11.2382 6.13998C11.2913 6.30587 11.4006 6.44809 11.5471 6.54223C11.6937 6.63637 11.8685 6.67656 12.0414 6.65589L18.6954 5.97714L18.7682 5.97414C18.7787 5.97362 18.7892 5.97287 18.7997 5.97189C19.3307 5.92389 19.8369 6.26064 20.0619 6.73239C20.1692 6.95739 20.1894 7.17114 20.1474 7.34514C20.1144 7.47864 20.0334 7.63089 19.8482 7.77639L14.3837 7.99689C14.1876 8.00857 14.0039 8.09672 13.8721 8.2424C13.7403 8.38808 13.6709 8.57966 13.6789 8.77595C13.6868 8.97224 13.7715 9.15757 13.9146 9.2921C14.0578 9.42664 14.248 9.49963 14.4444 9.49539L20.2419 9.26214C20.3244 9.26214 20.4129 9.25989 20.5007 9.25839L20.6117 9.25614C20.9252 9.28614 21.1809 9.37314 21.3617 9.49914C21.5889 9.65664 21.7742 9.91914 21.7742 10.4216C21.7742 10.6481 21.7187 10.7869 21.6564 10.8806C21.5702 11.0003 21.4544 11.0957 21.3204 11.1574C20.9717 11.3344 20.4669 11.4094 19.9442 11.4184H19.9247C19.8399 11.4108 19.7548 11.4068 19.6697 11.4064L14.9394 11.1964C14.7417 11.1893 14.5491 11.2606 14.4037 11.3948C14.2583 11.529 14.1718 11.7152 14.1631 11.9129C14.1544 12.1106 14.2242 12.3037 14.3572 12.4502C14.4903 12.5967 14.6758 12.6846 14.8734 12.6949L19.6359 12.9064H19.6524C19.6899 12.9064 19.7274 12.9079 19.7649 12.9109C19.7837 12.9259 19.8062 12.9454 19.8294 12.9716C19.9097 13.0624 20.0747 13.3061 20.0747 13.8791C20.0747 14.0479 19.9944 14.2511 19.8347 14.4184C19.6772 14.5849 19.4942 14.6584 19.3472 14.6584H17.9064C17.8667 14.6584 17.8269 14.6614 17.7887 14.6674L13.5294 14.5009C13.3334 14.4975 13.1438 14.5711 13.0013 14.7058C12.8588 14.8405 12.7748 15.0256 12.7671 15.2215C12.7595 15.4174 12.8289 15.6086 12.9604 15.754C13.092 15.8994 13.2752 15.9875 13.4709 15.9994L17.5824 16.1606L17.6027 16.1906C17.7002 16.3391 17.8007 16.5626 17.8007 16.8671C17.8007 17.1484 17.6582 17.3846 17.3934 17.5721C17.1092 17.7724 16.7702 17.8511 16.5677 17.8361L16.5557 17.8354ZM7.46717 17.3029H7.46192H7.47167H7.46717Z" fill="#666666"/>
                                    </svg>
                                    <span class="align-middle my-auto">
                                        Reoffer
                                    </span>
                                </a>
                            </div>
                        `);
                        default:
                            return (`<button type="button" class="btn btn-secondary btn-base-pill btn-sm text-white font-size-heading-6 px-5">More</button>`);
                    }
                }
            }
        ],
        initComplete: function(settings, json) {
            table_offered.find('thead > tr, th').removeClass('align-middle text-center text-color-main-text font-size-heading-4 py-5');
            
            if (GetURLParameter('c_name') != '' 
                && GetURLParameter('c_name') != undefined) 
                    $('#search').val(decodeURIComponent(GetURLParameter('c_name'))).change();
        }
    });

    $("#status").change(function(e) {
        table_offered.DataTable().ajax.reload();
    })

    $("#search").on('keyup change', function() {
        table_offered.DataTable().search(this.value).draw();
    })
}

function refreshData() {
    table_offered.DataTable().ajax.reload();
}

function reofferCandidate(vid, cid) {
    Swal.fire({
        title: "Are you sure?",
        text: "you want to re-offer vacancy to this candidate",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes"
    }).then(function(result) {
        if (result.isConfirmed) showLoadingSwal();
        if (result.value) {
            $.ajax({
                type: "POST",
                url: url_media_lokal + '/candidate/reoffer-job',
                data: { vacancy_id: vid, candidate_id: cid },
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                },
                success: function(response) {
                    if (response.meta.code == 200) {
                        getToast('job', 'Candidate has been Reoffered!', 'Candidate Status has been Updated', 'info');
                        refreshData();
                        $('#joc').html(response.data.joc + ' Credits');
                    } else {
                        errorSwal(response.meta);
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