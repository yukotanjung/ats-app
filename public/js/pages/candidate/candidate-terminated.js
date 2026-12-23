"use strict";

var getdata = function () {
    var datalist = function () {
        let ajax = {
            type: 'POST',
            url: url_api_mika + '/candidate/terminated',
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
        };
        let callback = function (settings) {
            $('#total-shortlist').html($('#candidate-lock').DataTable().rows().count() + " Terminated Candidates");
        };
        let columns = [{
            data: 'full_name',
            name: 'full_name',
            render: function (data, type, full, meta) {
                let cid   = full['candidate_id'];
                let name  = full['full_name'];
                let photo = full['photo'];
                let nik   = full['nik'];

                if(name != null) {
                    return (`<div class="d-flex align-middle m-0 p-0 gap-8">
                            <div class="align-items-center m-0 p-0">
                                <img class="img-datatable img-view" src="` + url_photo + `/` + photo + `" onerror="this.src='/media/candidate.png'" alt="">
                            </div>

                            <div class="my-auto mx-0">
                                <h5 class="text-color-primary-blue-500 font-size-heading-4 mb-2"><a href="` + url_media_lokal + `/candidate/profile?id=` + encryptParameterURL(cid) + `">` + name + `</a></h5>
                                <span class="text-color-main-text font-size-heading-6">` + nik + `</span>
                            </div>
                        </div>`);
                } else {
                    return (`<div class="d-flex align-middle m-0 p-0 gap-8">
                            <div class="align-items-center m-0 p-0">
                                <img class="img-datatable img-view" src="` + url_photo + `/` + photo + `" onerror="this.src='/media/candidate.png'" alt="">
                            </div>

                            <div class="my-auto mx-0">
                                <h5 class="text-color-primary-blue-500 font-size-heading-4 mb-2"><a href="#">-</a></h5>
                                <span class="text-color-main-text font-size-heading-6">` + nik + `</span>
                            </div>
                        </div>`);
                }
            }
        }, {
            data: "reason",
            name: "reason",
        }];
        let columnDefs = [{
            targets: [0],
            defaultContent: "-",
            orderable: false,
            searchable: true,
            className: 'align-middle text-color-main-text font-size-heading-4 py-5',
        }, {
            targets: [1],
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

        getDataTable("#candidate-terminated", ajax, callback, columns, columnDefs, initComplete);

        $("#shortlisted_vacancy_id").change(function () {
            refreshData();
        });

        $("#search").on('change', function() {
            $("#candidate-terminated").DataTable().search(this.value).draw();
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
        ['#', 'Candidate Terminated'],
    ]);

    getdata.init();
    $('.select2').select2({
        width: "100%"
    });
});

function refreshData() {
    $("#candidate-terminated").DataTable().ajax.reload();
}
