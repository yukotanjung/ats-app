"use strict";

var getdata = function () {
    var datalist = function () {
        let ajax = {
            type: 'POST',
            url: url_api_mika + '/report/candidate',
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            data: function (data) {
                // data.apply_from = $('#source_report option:selected').val();
                data.min_date = $('#period_start').val();
                data.max_date = $('#period_end').val();
                data.min_age = $('#min_age').val();
                data.max_age = $('#max_age').val();
                data.branch_id = $('#filter_mitra_keluarga').val().join(',');
                data.department_id = $('#filter_department').val().join(',');
                data.division_id = $('#filter_bagian').val().join(',');
                data.vacancy_id = $('#filter_vacancy').val().join(',');
                data.apply_status = $('#filter_status_kandidat').val().join(',');
                data.min_age = $('#filter_min_age').val();
                data.max_age = $('#filter_max_age').val();
                data.gender = $('#filter_gender').val().join(',');
                data.city_id = $('#filter_kota').val().join(',');
                data.province_id = $('#filter_provinsi').val().join(',');
                data.marital_status_id = $('#filter_status_nikah').val().join(',');
                data.religion_id = $('#filter_religion').val().join(',');
                data.educ_code = $('#filter_s1').val().join(',');
                data.major_code = $('#filter_program_studi').val().join(',');
                data.str = $('#filter_str').val().join(',');
                data.source_id = $('#filter_sumber_sourcing').val().join(',');
                data.mika_type_id = $('#filter_mika_type').val().join(',');
            },
        };
        let callback = function (settings) {
            //
        };
        let columns = [{
            data: 'no',
            name: 'no',
            render: function (data, type, row, meta) {
                return (meta.row + 1)
            }
        }, {
            data: 'candidate_id',
            name: 'candidate_id'
        }, {
            data: 'full_name',
            name: 'full_name'
        }, {
            data: 'apply_status',
            name: 'apply_status',
            render: function (data, type, full, meta) {
                if (data == 'h') {
                    return "Hired";
                } else if (data == 'r' || data == 'ra') {
                    return "Failed";
                } else if (data == 'i') {
                    return "Lock";
                } else {
                    return "Open";
                }
            }
        }, {
            data: 'gender',
            name: 'gender',
            render: function (data, type, full, meta) {
                if (data == "Male") {
                    return "Laki - Laki";
                } else {
                    return "Perempuan";
                }
            }
        }, {
            data: 'dob',
            name: 'dob',
            render: function (data, type, full, meta) {
                let dob = moment(data);

                return (dob.isValid() ? dob.format('DD-MM-YYYY') : '-');
            }
        }, {
            data: 'email',
            name: 'email'
        }, {
            data: 'phone',
            name: 'phone'
        }, {
            data: 'marital_status_desc',
            name: 'marital_status_desc'
        }, {
            data: 'city_name',
            name: 'city_name'
        }, {
            data: 'region_name',
            name: 'region_name'
        }, {
            data: 'source_name',
            name: 'source_name'
        }, {
            data: 'religion_desc',
            name: 'religion_desc'
        }, {
            data: 'educ_desc',
            name: 'educ_desc'
        }, {
            data: 'major_desc',
            name: 'major_desc'
        }, {
            data: 'institution_desc',
            name: 'institution_desc'
        }, {
            data: 'vacancy_name',
            name: 'vacancy_name'
        }, {
            data: 'personnel_area_desc',
            name: 'personnel_area_desc'
        }, {
            data: 'str',
            name: 'str',
            render: function (data, type, full, meta) {
                if (data == 0) {
                    return "Tidak Aktif";
                } else {
                    return "Aktif";
                }
            }
        }, {
            data: 'itv1_date',
            name: 'itv1_date',
            render: function (data, type, full, meta) {
                let date = moment(data);

                return (date.isValid() ? date.format('DD-MM-YYYY') : '-');
            }
        }, {
            data: 'itv1_status',
            name: 'itv1_status',
            render: function (data, type, full, meta) {
                if (data == 1) {
                    return "Passed";
                } else if (data == 2) {
                    return "Failed";
                } else if (data == 0) {
                    return "Process";
                } else {
                    return "-";
                }
            }
        }, {
            data: 'itv2_date',
            name: 'itv2_date',
            render: function (data, type, full, meta) {
                let date = moment(data);

                return (date.isValid() ? date.format('DD-MM-YYYY') : '-');
            }
        }, {
            data: 'itv2_status',
            name: 'itv2_status',
            render: function (data, type, full, meta) {
                if (data == 1) {
                    return "Passed";
                } else if (data == 2) {
                    return "Failed";
                } else if (data == 0) {
                    return "Process";
                } else {
                    return "-";
                }
            }
        }, {
            data: 'itv3_date',
            name: 'itv3_date',
            render: function (data, type, full, meta) {
                let date = moment(data);

                return (date.isValid() ? date.format('DD-MM-YYYY') : '-');
            }
        }, {
            data: 'itv3_status',
            name: 'itv3_status',
            render: function (data, type, full, meta) {
                if (data == 1) {
                    return "Passed";
                } else if (data == 2) {
                    return "Failed";
                } else if (data == 0) {
                    return "Process";
                } else {
                    return "-";
                }
            }
        }, {
            data: 'itv4_date',
            name: 'itv4_date',
            render: function (data, type, full, meta) {
                let date = moment(data);

                return (date.isValid() ? date.format('DD-MM-YYYY') : '-');
            }
        }, {
            data: 'itv4_status',
            name: 'itv4_status',
            render: function (data, type, full, meta) {
                if (data == 1) {
                    return "Passed";
                } else if (data == 2) {
                    return "Failed";
                } else if (data == 0) {
                    return "Process";
                } else {
                    return "-";
                }
            }
        }, {
            data: 'itv5_date',
            name: 'itv5_date',
            render: function (data, type, full, meta) {
                let date = moment(data);

                return (date.isValid() ? date.format('DD-MM-YYYY') : '-');
            }
        }, {
            data: 'itv5_status',
            name: 'itv5_status',
            render: function (data, type, full, meta) {
                if (data == 1) {
                    return "Passed";
                } else if (data == 2) {
                    return "Failed";
                } else if (data == 0) {
                    return "Process";
                } else {
                    return "-";
                }
            }
        }, {
            data: 'itv6_date',
            name: 'itv6_date',
            render: function (data, type, full, meta) {
                let date = moment(data);

                return (date.isValid() ? date.format('DD-MM-YYYY') : '-');
            }
        }, {
            data: 'itv6_status',
            name: 'itv6_status',
            render: function (data, type, full, meta) {
                if (data == 1) {
                    return "Passed";
                } else if (data == 2) {
                    return "Failed";
                } else if (data == 0) {
                    return "Process";
                } else {
                    return "-";
                }
            }
        }, {
            data: 'join_date',
            name: 'join_date',
            render: function (data, type, full, meta) {
                let date = moment(data);

                return (date.isValid() ? date.format('DD-MM-YYYY') : '-');
            }
        }, {
            data: 'input_date',
            name: '',
            render: function (data, type, full, meta) {
                return '-';
            }
        }];
        let columnDefs = [{
            targets: [0, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32],
            defaultContent: "-",
            orderable: true,
            searchable: true,
            className: 'align-middle text-center text-color-main-text line-height-0',
        }, {
            targets: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17],
            defaultContent: "-",
            orderable: true,
            searchable: true,
            className: 'align-middle text-color-main-text line-height-0',
        }];
        let initComplete = function () {
            let c_name = GetURLParameter('c_name');

            source();
            if (checkParams(['c_name']))
                $('#search').val(decodeURIComponent(c_name)).change();

            $('#column_name').change(function () {
                $('#data-kandidat').DataTable().processing(true);

                var all_column = ["3", "4", "5", "6", "7", "8", "9", "10", "11", "12", "13", "14", "15", "16", "17", "18", "19", "20", "21", "22", "23", "24", "25", "26"];
                var tmp_remove_column = $('#column_name').val();
                var remove_column = '';
                tmp_remove_column.forEach((element, index) => {
                    if (index == 0)
                        remove_column += element;
                    else
                        remove_column += ',' + element;
                });
                remove_column = remove_column.split(',');
                var remaining_column = all_column.filter(function (obj) {
                    return remove_column.indexOf(obj) == -1;
                });

                $('#data-kandidat').DataTable().columns(remove_column).visible(true);
                $('#data-kandidat').DataTable().columns(remaining_column).visible(false);
                $('#data-kandidat').DataTable().processing(false);
            });
        };

        let addOptions = {
            scroller: true,
            scrollX: true,
            scrollY: '65vh',
            scrollCollapse: true,
            fixedHeader: true,
            fixedColumns: {
                left: 3
            },
        };
        getDataTableAnalytic("#data-kandidat", ajax, callback, columns, columnDefs, initComplete, addOptions);
    };

    var source = function () {

        $.ajax({
                url: url_api_mika + "/master/all-master",
                type: "POST",
                data: {
                    source: '1',
                    department: '1',
                    division: '1',
                    personnel_area: '1',
                    educ: '1',
                    major: '1',
                    religion: '1',
                    marital_status: '1',
                    region: '1',
                    city: '1',
                    vacancy_active: '1',
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token)
                },
                success: function (response) {

                    $.each(response.data.personnel_area, function (key, value) {
                        $("#filter_mitra_keluarga").append("<option value=" + value.personnel_area_id + ">" + value.personnel_area_desc + "</option>");
                    });

                    $.each(response.data.department, function (key, value) {
                        $("#filter_department").append("<option value=" + value.department_id + ">" + value.department_desc + "</option>");
                    });

                    $.each(response.data.division, function (key, value) {
                        $("#filter_bagian").append("<option value=" + value.division_id + ">" + value.division_desc + "</option>");
                    });

                    $.each(response.data.vacancy_active, function (key, value) {
                        $("#filter_vacancy").append(`<option value="'` + value.vacancy_name + `'">` + value.vacancy_name + `</option>`);
                    });

                    $.each(response.data.region, function (key, value) {
                        $("#filter_provinsi").append("<option value=" + value.province_id + ">" + value.region_name + "</option>");
                    });

                    $.each(response.data.city, function (key, value) {
                        $("#filter_kota").append("<option value=" + value.city_id + ">" + value.city_name + "</option>");
                    });

                    $.each(response.data.marital_status, function (key, value) {
                        $("#filter_status_nikah").append("<option value=" + value.marital_status_id + ">" + value.marital_status_desc + "</option>");
                    });

                    $.each(response.data.religion, function (key, value) {
                        $("#filter_religion").append("<option value=" + value.religion_id + ">" + value.religion_desc + "</option>");
                    });

                    $.each(response.data.educ, function (key, value) {
                        $("#filter_s1").append("<option value=" + value.educ_id + ">" + value.educ_desc + "</option>");
                    });

                    $.each(response.data.major, function (key, value) {
                        $("#filter_program_studi").append("<option value=" + value.major_code + ">" + value.major_desc + "</option>");
                    });

                    $.each(response.data.source, function (key, value) {
                        $("#filter_sumber_sourcing").append(`<option value="'` + value.source_id + `'">` + value.source_name + `</option>`);
                    });

                    $('#filter-data-kandidat .selectpicker').selectpicker();
                },
            },

        );
        $("#filter_mitra_keluarga, #filter_department, #filter_bagian, #filter_mika_type").change(function (event) {
            var valMitra = $("#filter_mitra_keluarga").val().join(',');
            var valDepartment = $("#filter_department").val().join(',');
            var valBagian = $("#filter_bagian").val().join(',');
            var valMika = $("#filter_mika_type").val().join(',');
            $.ajax({
                url: url_api_mika + "/master/position-rms",
                type: "POST",
                data: {
                    branch_id: valMitra,
                    department_id: valDepartment,
                    division_id: valBagian,
                    mika_type_id: valMika
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                    $("#filter_vacancy").empty();
                },
                success: function (response) {
                    $.each(response.data, function (key, value) {
                        $("#filter_vacancy").append(`<option value="'` + value.vacancy_name + `'">` + value.vacancy_name + `</option>`);
                    });

                    $('#filter-data-kandidat .selectpicker').selectpicker('refresh');
                },
            })
        });
        $("#filter_department, #filter_mika_type").change(function (event) {
            var val = $("#filter_department").val().join(',');
            var valMika = $("#filter_mika_type").val().join(',');
            $.ajax({
                url: url_api_mika + "/master/division-by-department",
                type: "POST",
                data: {
                    department_id: val,
                    mika_type_id: valMika
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                    $("#filter_bagian").empty();
                },
                success: function (response) {
                    $.each(response.data, function (key, value) {
                        $("#filter_bagian").append("<option value=" + value.division_id + ">" + value.division_desc + "</option>");
                    });

                    $('#filter-data-kandidat .selectpicker').selectpicker('refresh');
                },
            })
        });
        $("#filter_mika_type").change(function (event) {
            var valMika = $("#filter_mika_type").val().join(',');
            $.ajax({
                url: url_api_mika + "/master/department-by-directorate",
                type: "POST",
                data: {
                    mika_type_id: valMika
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                    $("#filter_department").empty();
                },
                success: function (response) {
                    $.each(response.data, function (key, value) {
                        $("#filter_department").append("<option value=" + value.department_id + ">" + value.department_desc + "</option>");
                    });

                    $('#filter-data-kandidat .selectpicker').selectpicker('refresh');
                },
            })
        });
        $("#filter_provinsi").change(function (event) {
            var val = $("#filter_provinsi").val();
            if (val != '') {
                $.ajax({
                    url: url_api_mika + "/master/city-by-region",
                    type: "POST",
                    data: {
                        province_id: val,
                    },
                    beforeSend: function (xhr) {
                        xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                        $("#filter_kota").empty();
                    },
                    success: function (response) {
                        $.each(response.data, function (key, value) {
                            $("#filter_kota").append("<option value=" + value.city_id + ">" + value.city_name + "</option>");
                        });

                        $('#filter-data-kandidat .selectpicker').selectpicker('refresh');
                    },
                })
            }
        });
    }

    return {
        init: function () {
            datalist();
        },
    };
}();

$(document).ready(function () {
    pageTools(url_media_lokal + '/analytics', [
        [url_media_lokal, 'Dashboard'],
        [url_media_lokal + '/analytics', 'Analytics'],
        ['#', 'Candidate Report'],
    ]);

    getdata.init();
    $('#column_name').selectpicker();

    var optDatePicker = {
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        },
        format: 'yyyy-mm-dd',
        autoclose: true,
    }

    $('#period_start').datepicker(optDatePicker);
    $('#period_end').datepicker(optDatePicker);
    $('#btn-reset').on('click', function() {
        reset();
    })
});

function refreshData() {
    $("#data-kandidat").DataTable().ajax.reload();
}

function reset() {
    $('#filter-data-kandidat').trigger('reset');
    $('#filter-data-kandidat .selectpicker').selectpicker('deselectAll');
    // refreshData();
}
