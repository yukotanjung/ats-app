"use strict";

var getMaster = function () {
    $.ajax({
        url: url_api_mika + "/master/all-master-candidate",
        type: "POST",
        data: {
            major: '1',
            educ: '1',
            religion: '1', 
            city: '1'
        },
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        success: function (response) {
            $.each(response.data.educ, function (key, value) {
                $("#formCandidatePoolFilter [name=cpf_educ]").append(`<option value="` + value.educ_code + `">` + value.educ_desc + `</option>`);
            });
            $.each(response.data.major, function (key, value) {
                $("#formCandidatePoolFilter [name=cpf_major]").append(`<option value="` + value.major + `">` + value.major + `</option>`);
            });
            $.each(response.data.religion, function (key, value) {
                $("#formCandidatePoolFilter [name=cpf_religion_id]").append("<option value=" + value.religion_id + ">" + value.religion_desc + "</option>");
            });
            $.each(response.data.city, function (key, value) {
                $("#formCandidatePoolFilter [name=cpf_city_id]").append("<option value='" + value.city_id + "'>" + value.city_name + "</option>");
            });

            $('#formCandidatePoolFilter .select2').select2({
                width: "100%"
            });
        },
    });
};


var getdata = function () {
    var datalist = function () {
        let ajax = {
            type: 'POST',
            url: url_api_mika + '/candidate/pool',
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            data: function (data) {
                data.search      = $('#search').val();
                data.educ       = $('#formCandidatePoolFilter [name=cpf_educ]').val();
                data.major       = $('#formCandidatePoolFilter [name=cpf_major]').val();
                data.religion_id = $('#formCandidatePoolFilter [name=cpf_religion_id]').val();
                data.city_id     = $('#formCandidatePoolFilter [name=cpf_city_id]').val();
            },
        };
        let callback = function (settings) {
            $('#total-pool').html(this.api().page.info().recordsTotal + " Pool Candidates");
        };
        let columns = [{
            data: 'full_name',
            name: 'full_name',
            render: function (data, type, full, meta) {
                let photo  = full['photo'];
                let cid    = full['candidate_id'];
                let email  = full['email'].toLowerCase();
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
        }, {
            data: 'last_position',
            name: 'last_position',
            render: function (data, type, full, meta) {
                let position = '<p class = "m-0">-</p>';
                let exp      = full['total_exp'];

                if(data && exp){
                    position = `<p class="mb-3">`+ data +`</p><p class="m-0">`+ exp +` years</p>`;
                } else if(data){
                    position = `<p class="mb-3">`+ data +`</p><p class="m-0">-</p>`;
                } else if(exp){
                    position = `<p class="mb-3">-</p><p class="m-0">`+ exp +` years</p>`;
                }

                return (`<div class="my-auto font-size-heading-4 m-0" style="line-height: 1;text-transform:capitalize">
                            `+ position +`
                        </div>`);
            }
        }, {
            data: 'educ_desc',
            name: 'educ_desc',
            render: function (data, type, full, meta) {
                let educ  = '<p class="m-0">-</p>';
                let major = full['major'];

                if(data && major){
                    educ = `<p class="mb-3">`+ data +`</p><p class="m-0">`+ major +`</p>`;
                } else if(data){
                    educ = `<p class="mb-3">`+ data +`</p><p class="m-0">-</p>`;
                } else if(major){
                    educ = `<p class="mb-3">-</p><p class="m-0">`+ major +`</p>`;
                }

                return (`<div class="my-auto font-size-heading-4 m-0" style="line-height: 1;text-transform:capitalize">
                            `+ educ +`
                        </div>`);
            }
        }, {
            data: 'religion_desc',
            name: 'religion_desc',
        }, {
            data: 'city_name',
            name: 'city_name',
        }, {
            data: 'cv',
            name: 'cv',
            render: function (data, type, full, meta) {
                let cv = full["cv"];

                if(!cv)
                    return `<a href="#"><iconify-icon icon="akar-icons:file" style="color: #9098a1;" width="40" height="40" ></iconify-icon></a>`;

                return `<a href="#" onclick="viewCV('${cv}')"><iconify-icon icon="akar-icons:file" style="color: #0A84FF;" width="40" height="40" ></iconify-icon></a>`;
            }
        }, {
            data: '',
            name: '',
            render: function (data, type, full, meta) {
                let cid = full['candidate_id'];
                let candidate_id = encodeURI(full['candidate_id']);
                let candidate = {
                    'candidate_id': cid,
                    'gender': full['gender'],
                    'photo': full['photo'],
                    'full_name': full['full_name'],
                    'last_position': full['last_position'],
                    'age': age(full['dob']),
                    'total_exp': full['total_exp'],
                    'email': full['email'],
                    'vacancy_can_id':0,
                    'source_id':'01',
                }
                
                let btn_assign = '';
                if(`${full['is_blacklisted']}` == 0){
                    btn_assign =
                    `<a onclick="assignToFPTK('`+ btoa(JSON.stringify(candidate)) +`')" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path fill="#ababab" d="M22 5.5H9c-1.1 0-2 .9-2 2v9a2 2 0 0 0 2 2h13c1.11 0 2-.89 2-2v-9a2 2 0 0 0-2-2m0 11H9V9.17l6.5 3.33L22 9.17v7.33m-6.5-5.69L9 7.5h13l-6.5 3.31M5 16.5c0 .17.03.33.05.5H1c-.552 0-1-.45-1-1s.448-1 1-1h4v1.5M3 7h2.05c-.02.17-.05.33-.05.5V9H3c-.55 0-1-.45-1-1s.45-1 1-1m-2 5c0-.55.45-1 1-1h3v2H2c-.55 0-1-.45-1-1Z"/>
                        </svg>
                        <span class="align-middle my-auto">
                            Assign to FPK
                        </span>
                    </a>`;
                }
                
                let btn_history =
                    `<a onclick="viewApplyHistory(${candidate_id}, '${full['full_name']}')" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <g fill="none" stroke="#ababab" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5">
                                <path d="M5.636 18.364A9 9 0 1 0 3 12.004V14"/><path d="m1 12l2 2l2-2m6-4v5h5"/>
                            </g>
                        </svg>
                        <span class="align-middle my-auto">
                            History
                        </span>
                    </a>`;

                let btn =
                    `<button type="button" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 justify-content-between" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Action
                        <i class="fa fa-angle-down p-0 mt-1 float-right"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right shadow-5 px-2">
                        ${btn_assign}
                        ${btn_history}
                    </div>`;

                return btn;
            }
        }];
        let columnDefs = [{
            targets: [0, 1, 2, 4],
            defaultContent: "-",
            orderable: false,
            searchable: true,
            className: 'align-middle text-color-main-text font-size-heading-4 py-5',
        }, {
            targets: [3, 5, 6],
            defaultContent: "-",
            orderable: false,
            searchable: false,
            className: 'align-middle text-center text-color-main-text font-size-heading-4 py-5',
        }];
        let initComplete = function () {
            let c_name = GetURLParameter('c_name');

            if (checkParams(['c_name']))
                $('#search').val(decodeURIComponent(c_name)).change();
        };
 
        getDataTableServer("#candidate-pool", ajax, callback, columns, columnDefs, initComplete);

        $("#search").on('change', function() {
            $("#candidate-pool").DataTable().search(this.value).draw();
        })

        $("#formCandidatePoolFilter").on('submit', function (e) {
            e.preventDefault();
            refreshData();
            $("#modalCandidatePoolFilter").modal('hide')
        });
        // $("#shortlisted_vacancy_id").change(function () {
        //     refreshData();
        // });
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
        [url_media_lokal + '/candidate', 'Candidate'],
        ['#', 'Candidate Pool'],
    ]);

    getMaster();

    getdata.init();
    $('.select2').select2({
        width: "100%"
    });
});

function refreshData() {
    $("#candidate-pool").DataTable().ajax.reload();
}

function viewCV(url) {
    url = decodeURI(url);

    $("#resume").hide();
    $("#resume-loading").show();
    $("#modalCV").modal("toggle");

    let file = url_resume + "/" + url;
    $.ajax({
        method: "post",
        url: url_media_lokal + '/check-file',
        data: { url: file },
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: function(response) {
            let resume = '';
            if (response) {
                resume = `<iframe src="` + file + `" class="w-100 border-radius-8" style="height: 80vh"></iframe>`;
            } else {
                resume = `
                    <div class="w-fit-content mx-auto pr-10 mb-4">
                        <div class="alert alert-custom alert-light-primary fade border-radius-24 show" role="alert">
                            <div class="alert-icon"><i class="flaticon-exclamation-2"></i></div>
                            <div class="alert-text font-size-paragraphs-h2"> Candidate resume not found! </div>
                        </div>
                    </div>`;
            }

            document.getElementById("resume").innerHTML = resume;

            $("#resume-loading").hide();
            $("#resume").show('350');
        }
    });
}

// function viewApplyHistory(id) {
//     id = decodeURI(id)

//     $("#history").hide();
//     $("#history-empty").hide();
//     $("#history-loading").show();

//     $("#modalHistoryApply").modal("toggle");
//     $.ajax({
//         type: "get",
//         url: url_api_mika + '/candidate/apply-history',
//         data: {
//             id: id
//         },
//         dataType: "JSON",
//         beforeSend: function (xhr) {
//             xhr.setRequestHeader('Authorization', 'Bearer ' + token);
//         },
//         success: function (response) {
//             let val = response.data

//             if(val.length == 0) {
//                 $("#history-empty").show();
//             } else {
//                 let col_val = ""
//                 $.each(val, function (key, val) {
//                     let apply_status    = val.apply_status
//                     let filter_status   = val.filter_status

//                     let badge_status = ""
//                     switch (apply_status) {
//                         case 'h':
//                             badge_status = `<span class="badge badge-pill bg-secondary-green-400 text-white font-size-heading-6 py-3 px-5 m-auto">Hired</span>`;
//                         case 'o':
//                             badge_status = `<span class="badge badge-pill bg-secondary-yellow-500 text-white font-size-heading-6 py-3 px-5 m-auto">Offered</span>`;
//                         case 'ol':
//                             badge_status = `<span class="badge badge-pill bg-primary-blue-500 text-white font-size-heading-6 py-3 px-5 m-auto">Offering Letter</span>`;
//                         case 'r':
//                         case 'ra':
//                             badge_status = `<span class="badge badge-pill bg-secondary-red text-white font-size-heading-6 py-3 px-5 m-auto">Rejected</span>`;
//                         case 's':
//                             badge_status = `<span class="badge badge-pill bg-blue-purple text-white font-size-heading-6 py-3 px-5 m-auto">Shortlist</span>`;
//                         case 'i':
//                             badge_status = `<span class="badge badge-pill bg-primary-blue-400 text-white font-size-heading-6 py-3 px-5 m-auto">Interview</span>`;
//                         default:
//                             if (filter_status == 1)
//                                 badge_status = `<span class="badge badge-pill badge-pink text-white font-size-heading-6 py-3 px-5 m-auto">Qualified</span>`;
//                             else if (filter_status == 0)
//                                 badge_status = `<span class="badge badge-pill badge-yellow text-white font-size-heading-6 py-3 px-5 m-auto">Received</span>`;
//                             break;
//                     }

//                     col_val += "<tr>"
//                     col_val += `<td>${val.vacancy_name}</td>`
//                     col_val += `<td>${badge_status}</td>`
//                     col_val += `<td>-</td>`
//                     col_val += "</tr>"
//                 });

//                 $("#table-apply-history tbody").html(col_val);
//                 $("#history").show();
//             }

//             $("#history-loading").hide();
//         }
//     });
// }
