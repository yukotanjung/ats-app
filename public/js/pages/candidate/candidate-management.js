"use strict";

let searchParams = new URLSearchParams(window.location.search)

var getMaster = function () {
    $.ajax({
        url: url_api + "/master/all-master-dynamic",
        type: "POST",
        data: {
            department: '1',
            vacancy_active: '1',
            educ: '1',
            major: '1',
            city: '1',
        },
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        success: function (response) {
            $.each(response.data.department, function (key, value) {
                $("#formCandidateManagementFilter [name=cmf_department_id]").append("<option value=" + value.department_id + ">" + value.department_desc + "</option>");
            });
            $.each(response.data.vacancy_active, function (key, value) {
                $("#formCandidateManagementFilter [name=cmf_vacancy_id]").append("<option value='" + value.vacancy_name + "'>" + value.vacancy_name + "</option>");
            });
            $.each(response.data.educ, function (key, value) {
                $("#formCandidateManagementFilter [name=cmf_educ]").append("<option value=" + value.educ_id + ">" + value.educ_desc + "</option>");
            });
            $.each(response.data.major, function (key, value) {
                $("#formCandidateManagementFilter [name=cmf_major]").append("<option value='" + value.major_name + "'>" + value.major_name + "</option>");
            });
            $.each(response.data.city, function (key, value) {
                $("#formCandidateManagementFilter [name=cmf_city_id]").append("<option value=" + value.city_id + ">" + value.city_name + "</option>");
            });

            $('#formCandidateManagementFilter .select2').select2({
                width: "100%"
            });
        },
    });

};

var getdata = function () {
    var datalist = function () {
        let ajax = {
            type: 'POST',
            url: url_api + '/candidate/management',
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            data: function (data) {
                data.search = $('#search').val();
                data.department_id = $('#formCandidateManagementFilter [name=cmf_department_id]').val();
                data.vacancy_id = searchParams.has('vid') ? decryptParameterURL(searchParams.get('vid')) : $('#formCandidateManagementFilter [name=cmf_vacancy_id]').val();
                data.status = $('#formCandidateManagementFilter [name=cmf_status]').val();
                data.gender = $('#formCandidateManagementFilter [name=cmf_gender]').val();
                data.educ = $('#formCandidateManagementFilter [name=cmf_educ]').val();
                data.major = $('#formCandidateManagementFilter [name=cmf_major]').val();
                data.city_id = $('#formCandidateManagementFilter [name=cmf_city_id]').val();

                var min_date = $('#formCandidateManagementFilter [name=cmf_min_date]').val();
                if (min_date)
                    min_date = dateFormat7(min_date);
                data.min_date = min_date;

                var max_date = $('#formCandidateManagementFilter [name=cmf_max_date]').val();
                if (max_date)
                    max_date = dateFormat7(max_date);
                data.max_date = max_date;
            },
        };
        let callback = function (settings) {
            $('#total-management').html(this.api().page.info().recordsTotal + " Applicant");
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
                let totalVacancy = full['total_vacancy'] > 1 ? `<span onclick="viewApplyHistory(${cid}, '${full['full_name']}')" class="badge badge-pill badge-yellow text-white">`+full['total_vacancy']+`</span>` : '';
                let ats_user = $('.ats-user-loged').text();

                let panggilan = 'Bpk';
                let panggilanEnd = 'Pak';
                if(full['gender'] == 'Female'){
                    panggilan = 'Ibu';
                    panggilanEnd = 'Bu';
                }

                let waTemplate = 'Halo%2C%20selamat%20siang%20'+ panggilan +'%20'+ full['full_name'] +'.%20Perkenalkan%20saya%20'+ ats_user +'%20selaku%20Recruiter%20dari%20PT%20Agrinesia%20Raya%2C%20Salam%20kenal%20ya%20'+ panggilanEnd +'.%0A%0AAdapun%20saya%20mendapatkan%20nomor%20'+ panggilanEnd +'%20'+  full['full_name']+'%20dari%20referensi%20%20dimana%20saat%20ini%20kami%20ada%20posisi%20vacant%20sebagai%20'+ full['vacancy_name'] +'.%20Apakah%20'+ panggilan.toLowerCase() +'%20available%20untuk%20melakukan%20interview%20pertama%20via%20video%20conference%20ya%20'+ panggilanEnd + '%3F';

                if(full['gender'] == 'Female'){
                    gender = `<svg width="11" height="17" viewBox="0 0 11 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M5.36133 1.07318C4.30046 1.07318 3.28305 1.49461 2.5329 2.24476C1.78276 2.9949 1.36133 4.01232 1.36133 5.07318C1.36133 6.13405 1.78276 7.15146 2.5329 7.90161C3.28305 8.65176 4.30046 9.07318 5.36133 9.07318C6.42219 9.07318 7.43961 8.65176 8.18976 7.90161C8.9399 7.15146 9.36133 6.13405 9.36133 5.07318C9.36133 4.01232 8.9399 2.9949 8.18976 2.24476C7.43961 1.49461 6.42219 1.07318 5.36133 1.07318V1.07318ZM0.361328 5.07318C0.36134 4.1056 0.642099 3.1588 1.16956 2.34762C1.69701 1.53644 2.4485 0.895725 3.33289 0.503187C4.21727 0.110649 5.19656 -0.0168506 6.15197 0.136152C7.10738 0.289155 7.99788 0.716086 8.71545 1.36517C9.43303 2.01425 9.94686 2.85759 10.1946 3.79292C10.4424 4.72825 10.4134 5.71537 10.1113 6.63457C9.80916 7.55377 9.2468 8.36556 8.49242 8.97148C7.73804 9.5774 6.82406 9.95143 5.86133 10.0482V12.0732H7.86133C7.99394 12.0732 8.12111 12.1259 8.21488 12.2196C8.30865 12.3134 8.36133 12.4406 8.36133 12.5732C8.36133 12.7058 8.30865 12.833 8.21488 12.9267C8.12111 13.0205 7.99394 13.0732 7.86133 13.0732H5.86133V15.5732C5.86133 15.7058 5.80865 15.833 5.71488 15.9267C5.62111 16.0205 5.49394 16.0732 5.36133 16.0732C5.22872 16.0732 5.10154 16.0205 5.00777 15.9267C4.91401 15.833 4.86133 15.7058 4.86133 15.5732V13.0732H2.86133C2.72872 13.0732 2.60154 13.0205 2.50777 12.9267C2.41401 12.833 2.36133 12.7058 2.36133 12.5732C2.36133 12.4406 2.41401 12.3134 2.50777 12.2196C2.60154 12.1259 2.72872 12.0732 2.86133 12.0732H4.86133V10.0482C3.62801 9.92423 2.4847 9.34659 1.65321 8.42732C0.821712 7.50806 0.361313 6.31271 0.361328 5.07318V5.07318Z" fill="#E1747A"></path></svg>`;
                }

                return (`<div class="d-flex align-middle m-0 p-0 gap-8">
                        <div class="align-items-center m-0 p-0">
                            <img class="img-datatable img-view" src="https://api-careersite.wachid.dev/storage/` + photo + `" onerror="this.src='/media/candidate.png'" alt="">
                        </div>

                        <div class="my-auto mx-0" style="line-height: 1.3;">
                            <h5 class="text-color-primary-blue-500 font-size-heading-4 mb-0">`+ gender +` <a href="` + url_media_lokal + `/candidate/profile?id=` + encryptParameterURL(cid) + `">` + data + `</a> (`+ age(full['dob']) +`) `+ totalVacancy +`</h5>
                            <p class="text-color-main-text font-size-heading-5 mb-0">` + email + `</p>
                            <a href="https://wa.me/` + phone + `?text=`+ waTemplate +`" target="_blank" style="font-size: 12px;">` + phone + `</a>
                        </div>
                    </div>`);
            }
        }, {
            data: "vacancy_name",
            name: "vacancy_name",
        }, {
            data: 'cv',
            name: 'cv',
            render: function (data, type, full, meta) {
                let cv = full["cv"];

                if (!cv)
                    return `<a href="#"><iconify-icon icon="akar-icons:file" style="color: #9098a1;" width="40" height="40" ></iconify-icon></a>`;

                return `<a href="#" onclick="viewCV('${cv}')"><iconify-icon icon="akar-icons:file" style="color: #0A84FF;" width="40" height="40" ></iconify-icon></a>`;
            }
        }, {
            data: 'apply_status',
            name: 'apply_status',
            render: function (data, type, full, meta) {
                var apply_status = full['apply_status'];
                var filter_status = full['filter_status'];

                switch (apply_status) {
                    case 'h':
                        return (`<span class="badge badge-pill bg-secondary-green-400 text-white font-size-heading-6 py-3 px-5 m-auto">Hired</span>`);
                    case 'r':
                    case 'ra':
                        return (`<span class="badge badge-pill bg-secondary-red text-white font-size-heading-6 py-3 px-5 m-auto">Failed</span>`);
                    case 'i':
                        return (`<span class="badge badge-pill bg-primary-blue-400 text-white font-size-heading-6 py-3 px-5 m-auto">Process</span>`);
                    case 'l':
                        return (`<span class="badge badge-pill bg-primary-blue-400 text-white font-size-heading-6 py-3 px-5 m-auto">Lock</span>`);
                    case 's':
                        return `<span class="badge badge-pill bg-blue-purple text-white font-size-heading-6 py-3 px-5 m-auto">Shortlist</span>`;
                    default:
                        return (`<span class="badge badge-pill badge-yellow text-white font-size-heading-6 py-3 px-5 m-auto">Open</span>`);
                }
            },
        }, {
            data: '',
            name: '',
            render: function (data, type, full, meta) {
                var vacid = full['vacancy_can_id'];
                var vid = full['vacancy_id'];
                var vname = full['vacancy_name'];
                var cid = full['candidate_id'];
                var apply_status = full['apply_status'];
                var full_name = full['full_name'];
                var photo = full['photo'];
                var gender = full['gender'];
                var age = full['age'];
                var total_exp = full['total_exp'];
                var email = full['email'];
                var lock = apply_status == 'l' ? 1 : 0;
                var locked_by = full['locked_by'];
                var blacklist = full['blacklist'];
                var blacklisted_by = full['blacklisted_by'];
                var reason_blacklist = full['reason_blacklist'];
                var reject = full['apply_status'] == 'r' || full['apply_status'] == 'ra' ? 1 : 0;
                var reason_reject = full['reason_reject'];
                var shortlist = full['shortlist'];
                var process = (apply_status == 'i' || apply_status == 'h') ? 1 : 0;
                var hired = apply_status == 'h' ? 1 : 0;
                var flow_id = full['flow_id'];
                var fptk = full['fptk_number'];
                var source = full['source'];

                let param = {
                    'page': 'candidate management',
                    'process': {
                        'flag': process,
                        'status': apply_status,
                        'flow_id': flow_id,
                    },
                    'shortlist': {
                        'flag': shortlist,
                    },
                    'reject': {
                        'flag': reject,
                        'reason_reject': reason_reject,
                    },
                    'lock': {
                        'flag': lock,
                        'locked_by': locked_by,
                    },
                    'blacklist': {
                        'flag': blacklist,
                        'blacklisted_by': blacklisted_by,
                        'request_blacklist': 0,
                        'reason_blacklist': reason_blacklist,
                    },
                    'hired': {
                        'flag': hired
                    },
                    'vacid': vacid,
                    'vid': vid,
                    'vname': vname,
                    'cid': cid,
                    'full_name': full_name,
                    'photo': photo,
                    'gender': gender,
                    'age': age,
                    'total_exp': total_exp,
                    'email': email,
                    'fptk': fptk,
                    'source': source,
                }

                var btnLock = `<button type="button" class="btn btn-block btn-secondary text-white btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2" disabled="true" style="cursor: no-drop;">Action</button>`;

                let allBtn = cmButton(param);

                var action = ``;
                action = allBtn['btn'] + ` ` + allBtn['btnReason'] + ` ` + allBtn['btnGoTo'];

                let btn =
                    `<button type="button" class="btn btn-block btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 justify-content-between" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Action
                            <i class="fa fa-angle-down p-0 mt-1 float-right"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right shadow-5 px-2">
                            `+ action +`
                        </div>`;

                return lock ? btnLock : btn;
            }
        }];
        let columnDefs = [{
            targets: [0, 1, 2],
            defaultContent: "-",
            orderable: false,
            searchable: true,
            className: 'align-middle text-color-main-text font-size-heading-4 py-5',
        }, {
            targets: [3, 4],
            defaultContent: "-",
            orderable: false,
            searchable: false,
            className: 'align-middle text-center text-color-main-text font-size-heading-4 py-5',
        }];
        let initComplete = function () {
            let c_name = GetURLParameter('c_name');
            let v_name = GetURLParameter('v_name');

            if (checkParams(['c_name']))
                $('#search').val(decodeURIComponent(c_name)).change();

            if (checkParams(['v_name']))
                $('#search').val(decodeURIComponent(v_name)).change();
        };

        getDataTableServer("#candidate-management", ajax, callback, columns, columnDefs, initComplete);

        $("#formCandidateManagementFilter").on('submit', function (e) {
            e.preventDefault();
            refreshData();
            $("#modalCandidateManagementFilter").modal('hide')
        });

        $("#search").on('change', function () {
            $("#candidate-management").DataTable().search(this.value).draw();
        })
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
        ['#', 'Candidate Management'],
    ]);

    //? Export EXCEL from Controller
    $("#btn_export_excel_candidate").on('click', () => {
        let min_date = $('#formCandidateManagementFilter [name=cmf_min_date]').val();
        let max_date = $('#formCandidateManagementFilter [name=cmf_max_date]').val();

        $("#btn_icon").hide();
        $("#btn_spinner").removeClass("d-none");
        $.ajax({
            type: "POST",
            url: `${url_media_lokal}/export/analytics/candidate-management`,
            data: {
                search : $('#search').val(),
                type : $('#formCandidateManagementFilter [name=cmf_type]').val(),
                branch_id : $('#formCandidateManagementFilter [name=cmf_branch_id]').val(),
                department_id : $('#formCandidateManagementFilter [name=cmf_department_id]').val(),
                division_id : $('#formCandidateManagementFilter [name=cmf_division_id]').val(),
                vacancy_id : $('#formCandidateManagementFilter [name=cmf_vacancy_id]').val(),
                filter : $('#formCandidateManagementFilter [name=cmf_filter]').val(),
                status : $('#formCandidateManagementFilter [name=cmf_status]').val(),
                gender : $('#formCandidateManagementFilter [name=cmf_gender]').val(),
                educ : $('#formCandidateManagementFilter [name=cmf_educ]').val(),
                major : $('#formCandidateManagementFilter [name=cmf_major]').val(),
                religion_id : $('#formCandidateManagementFilter [name=cmf_religion_id]').val(),
                city_id : $('#formCandidateManagementFilter [name=cmf_city_id]').val(),
                min_date : min_date ? dateFormat7(min_date) : min_date,
                max_date : max_date ? dateFormat7(max_date) : max_date,
                start : 0,
                length : $('#candidate-management').DataTable().data().count()
            },
            success: (response) => {
                $("#btn_icon").show();
                $("#btn_spinner").addClass("d-none");
                window.location.href = response.data;
            }
        })
    })

    getdata.init();
    getMaster();
    // onChangeDirectory()
    $('.select2').select2({
        width: "100%"
    });
    $('#formCandidateManagementFilter [name=min_date], #formCandidateManagementFilter [name=max_date]').datepicker({
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        },
        format: "dd/mm/yyyy",
        autoclose: true,
    });
    $("#formCandidateManagementFilter [name=min_date], #formCandidateManagementFilter [name=max_date]").mask('00/00/0000', {
        placeholder: "dd/mm/yyyy"
    });
});

function refreshData() {
    $("#candidate-management").DataTable().ajax.reload();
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
        data: {
            url: file
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            let resume = '';
            if (response) {
                resume = `<iframe src="https://api-careersite.wachid.dev/storage/` + file + `" class="w-100 border-radius-8" style="height: 80vh"></iframe>`;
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
