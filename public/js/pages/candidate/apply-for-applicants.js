"use strict";

var getData = (function () {
    var table_apply = $("#candidate-applicants");

    var datalist = function () {
        table_apply.DataTable({
            processing: true,
            bDestroy: true,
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
                type: "POST",
                url: url_api + "/tools/applicants/list-candidate",
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                },
                data: function (data) {
                    data.route = "__getDataList";
                    data.vacancy_id = decryptParameterURL(GetURLParameter("id"));
                    data.city_id = $("#select-city").val();
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                },
            },
            rowId: 'candidate_id',
            lengthMenu: dt_lengthMenu,
            language: dt_language,
            rowGroup: {
                dataSrc: 'tr'
            },

            columns: [{
                    data: "candidate_id",
                    orderable: false,
                    searchable: false,
                    className: 'align-middle text-center text-color-main-text font-size-heading-4 py-7',
                    render: function (data, type, full, meta) {
                        var candidate_id = full["candidate_id"];
                        var output = `
                			<div ><input type="checkbox"  onchange="checkRow(` + candidate_id + `)" class="form-control selectbox check-candidate id-` + candidate_id + `" id="` + candidate_id + `"  name="id" value="` +
                            candidate_id +
                            `"/></div>
                		`;

                        return output;
                    },
                },

                {
                    data: "full_name",
                    searchable: true,
                    className: 'align-middle text-color-main-text font-size-heading-4 pl-0 py-7',
                    render: function (data, type, full, meta) {
                        var cid = full["candidate_id"];
                        var full_name = full["full_name"];
                        var email = full["email"];
                        var photo = full["photo"];
                        var output =
                            `<div class="row align-middle m-0 p-0">
								<div class="col-2 align-items-center m-0 p-0">
									<img class="img-datatable w-100" src="` + url_photo + `/` + photo + `" onerror="this.src='` + url_media_lokal + `/media/candidate.png'" alt="">
								</div>

								<div class="col-10 d-flex flex-column my-auto mx-0">
                                    <h5 class="text-color-primary-blue-500 font-size-heading-4 mb-2"><a href="` + url_media_lokal + `/candidate/profile?id=` + encryptParameterURL(cid) + `">` + full_name + `</a></h5>
									<span class="text-color-main-text font-size-heading-6">` + email + `</span>
								</div>
							</div>`;

                        return output;
                    },
                },
                {
                    data: "gender",
                    searchable: false,
                    className: 'align-middle text-center text-color-main-text font-size-heading-4 py-7',
                    render: function (data, type, full, meta) {
                        if (data == null) return '-';
                        else return data;
                    },
                },
                {
                    data: "user",
                    searchable: false,
                    className: 'align-middle text-center text-color-main-text font-size-heading-4 py-7',
                    render: function (data, type, full, meta) {
                        var age = full["age"];

                        return age;
                    },
                },
                {
                    data: "city_name",
                    searchable: false,
                    className: 'align-middle text-center text-color-main-text font-size-heading-4 py-7',
                    render: function (data, type, full, meta) {
                        var city_name = full["city_name"];
                        var province_name = full["province_name"];
                        if (province_name == null && city_name == null) return "-";
                        else return city_name + ", " + province_name;
                    },
                },
                {
                    data: "",
                    className: "align-middle text-center text-color-main-text font-size-heading-4 py-7",
                    orderable: false,
                    searchable: false,
                    render: function (data, type, full, meta) {
                        var cv = full["cv"];

                        return `<a href="https://assets.jobseeker.software/uploads/candidate/resume/` + cv + `" target="_blank"><iconify-icon icon="akar-icons:file" style="color: #0A84FF;" width="40" height="40" ></iconify-icon></a>`;
                    },
                },
            ],
            initComplete: function (settings, json) {
                table_apply.find('thead > tr, th').removeClass('align-middle text-color-main-text font-size-heading-4 py-7');
            }
        });

        $("#search_candidate_apply").keyup(function (event) {
            table_apply.DataTable().search(this.value).draw();
        });

        $("#select-city").change(function (event) {
            table_apply.DataTable().ajax.reload();
        });
    };

    var getLocation = function () {
        $.ajax({
            type: "GET",
            url: url_api + "/master/all-city",
            dataType: "json",
            data: {},
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + token);
            },
            success: function (response) {
                var setdata = [];
                for (let i = 0; i < response.data.length; i++) {
                    var dataSet = {};
                    dataSet.id = response.data[i].city_id;
                    dataSet.text = response.data[i].city_name;
                    setdata.push(dataSet);
                }
                $("#select-city").select2({
                    data: setdata,
                });
            },
        });
    };

    var getLocation = function () {
        $.ajax({
            type: "POST",
            url: url_api_mika + "/master/all-master",
            dataType: "json",
            data: {
                source: '1'
            },
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + token);
            },
            success: function (response) {
                $.each(response.data.source, function (key, value) {
                    $("#source_id").append("<option value=" + value.source_id + ">" + value.source_name + "</option>");
                });
            },
        });
    };

    return {
        init: function () {
            datalist();
            getLocation();
        },
    };
})();

$(document).ready(function () {
    if (!checkParams(['id', 'vname'])) switchPage('Add New Menu', url_media_lokal);
    else {
        pageTools(url_media_lokal, [
            [url_media_lokal, 'Dashboard'],
            ['#', 'Candidate'],
            ['#', 'Explore Candidate'],
        ]);

        $('.vname').text(decryptParameterURL(GetURLParameter('vname')));

        formatCurrency();
        getData.init();
        $('.select2').select2({
            width: "100%"
        });
        $('.dataTables_filter').hide();
    }

    // $("#candidate-applicants tbody").on("click", "tr,td, .check-candidate", function() {
    //     $(this).toggleClass("selected");
    // });

    var table = $("#candidate-applicants").DataTable();

    $("#check-all").on("click", function (e) {
        var cols = table.column(0).nodes(),
            row = table.rows().nodes(),
            state = this.checked;

        for (var i = 0; i < cols.length; i += 1) cols[i].querySelector("input[type='checkbox']").checked = state;

        if (($('#check-all').is(':checked')))
            for (let j = 0; j < row.length; j++) $(row[j]).addClass('selected');
        else
            for (let j = 0; j < row.length; j++) $(row[j]).removeClass('selected');
    });

    $("#button").click(function () {
        $("#checkCandidate").modal();

        var setdata = [];
        var setlist = [];
        document.getElementById("apply-suc").innerHTML =
            `You're Adding <b  id="sum" class="text-color-primary-blue-500">` +
            table.rows(".selected").data().length +
            `</b> Candidates to ` + decryptParameterURL(GetURLParameter('vname'));

        // console.log(table.rows(".selected").data().length);
        for (let i = 0; i < table.rows(".selected").data().length; i++) {
            var datalist = {}
            var dataSet = table.rows(".selected").data()[i].candidate_id;

            setdata.push(dataSet);
            setlist.push(datalist);

            document.getElementById("listSelected").innerHTML += `<div class="row lists ` + table.rows(".selected").data()[i].candidate_id + `" onclick="checkRow(` + table.rows(".selected").data()[i].candidate_id + `)" id=` + table.rows(".selected").data()[i].candidate_id + `>` +
                `<div class="col-2 mt-2 mb-2"><img class="img-fluid w-100" src="` + url_photo + `/` + table.rows(".selected").data()[i].photo + `" onerror="this.src='` + url_media_lokal + `/media/candidate.png'" alt="" style="border-radius: 8px; background-color:white !important"></div>` +
                `<div class="col-8 mt-2 mb-2 align-self-center"><h5 class="text-color-primary-blue-500 font-size-heading-4">` + table.rows(".selected").data()[i].full_name + `</h5><span class="text-color-main-text font-size-heading-6">` + table.rows(".selected").data()[i].email + `</span></div>` +
                `<div class="col-2 mt-2 mb-2 align-self-center"><button type="button" class="btn" onclick="deleteList(` + table.rows(".selected").data()[i].candidate_id + `)"><i class="fa fa-trash" style="color: red"></i></button </div>` +
                `</div>`;
        }

        var inp = document.getElementById("candidateList");
        inp.value = setdata;
    });

    $(".close").click(function () {
        $("#listSelected").empty();
    });

    $("#candidateSubmit").click(function () {
        var inp = document.getElementById("candidateList");
        let words = inp.value,
            wordArray = words.split(",");

        $.ajax({
            type: "POST",
            url: url_api_mika + "/tools/applicants/apply-candidate",
            dataType: "json",
            data: {
                vacancy_id: decryptParameterURL(GetURLParameter("id")),
                source_id: $('[name=source_id]').val(),
                candidate_id: wordArray,
            },
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + token);
                $('#candidateSubmit').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            },
            success: function (response) {
                $('#candidateSubmit').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
                table.ajax.reload();
                $('#checkCandidate').modal('hide');
                getToast("send-blue", "Apply Successfully!", "Apply Successfully", "info");
            },
        });
    });
});

function deleteList(params) {
    $('.' + params).remove();
    var inp = document.getElementById("candidateList");

    val = JSON.parse("[" + inp.value + "]");
    let setVal = []

    for (let i = 0; i < val.length; i++) {
        if (val[i] == params) delete val[i];
        else setVal.push(val[i]);
    }

    inp.value = setVal;
    $("#sum").html(setVal.length);
}

function checkRow(params) {
    if ($('.id-' + params).is(':checked'))
        $("#" + params).addClass("selected");
    else
        $("#" + params).removeClass("selected");

    addCandidate();
}

function addCandidate() {
    if ($('.check-candidate:checked').length > 0)
        $('#button')
            .addClass("btn-primary")
            .removeClass("btn-secondary")
            .prop('disabled', false);
    else
        $('#button')
            .removeClass("btn-primary")
            .addClass("btn-secondary")
            .prop('disabled', true);
}
