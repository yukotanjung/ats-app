"use strict";

var getdata = function () {
    var datalist = function () {
        let ajax = {
            type: 'POST',
            url: url_api_mika + '/report/hasil-seleksi',
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            data: function (data) {
                data.min_date = $('#period_start').val();
                data.max_date = $('#period_end').val();
                data.branch_id = $('#filter_mitra_keluarga').val().join(',');
                data.department_id = $('#filter_department').val().join(',');
                data.division_id = $('#filter_bagian').val().join(',');
                data.vacancy_id = $('#filter_vacancy').val().join(',');
                data.mika_type_id = $('#filter_mika_type').val().join(',');
            },
        };
        let callback = function (settings) {
            $('.tfoot-seleksi-keseluruhan th').each(function () {
                let id = $(this).attr('id');
                let index = $(this).index();
                var testPanggil = $('#test_panggil').html();
                var testLulus = $('#test_lulus').html();
                var psiLulus = $('#psi_lulus').html();
                var intLulus = $('#int_lulus').html();
                var backLulus = $('#back_lulus').html();
                var negoLulus = $('#nego_lulus').html();
                var mcuLulus = $('#mcu_lulus').html();
                var hire = $('#hire_hired').html();
                var data = 0;
                switch (id) {
                    case "test_persen":
                        var hadir = $('#test_hadir').html();
                        var hasilPersen = testLulus / hadir * 100;

                        data = Math.ceil(hasilPersen) + '%';
                        break;
                    case "test_pro":
                        var hasilPro = testLulus / testPanggil * 100;

                        data = Math.ceil(hasilPro) + '%';
                        break;

                    case "psi_persen":
                        var hadir = $('#psi_hadir').html();
                        var hasilPersen = psiLulus / hadir * 100;

                        data = Math.ceil(hasilPersen) + '%';
                        break;
                    case "psi_pro":
                        var hasilPro = psiLulus / testPanggil * 100;

                        data = Math.ceil(hasilPro) + '%';
                        break;

                    case "int_persen":
                        var hadir = $('#int_hadir').html();
                        var hasilPersen = intLulus / hadir * 100;

                        data = Math.ceil(hasilPersen) + '%';
                        break;
                    case "int_pro":
                        var hasilPro = intLulus / testPanggil * 100;

                        data = Math.ceil(hasilPro) + '%';
                        break;

                    case "back_persen":
                        var check = $('#back_check').html();
                        var hasilPersen = backLulus / check * 100;

                        data = Math.ceil(hasilPersen) + '%';
                        break;
                    case "back_pro":
                        var hasilPro = backLulus / testPanggil * 100;

                        data = Math.ceil(hasilPro) + '%';
                        break;

                    case "nego_persen":
                        var hadir = $('#nego_hadir').html();
                        var hasilPersen = negoLulus / hadir * 100;

                        data = Math.ceil(hasilPersen) + '%';
                        break;
                    case "nego_pro":
                        var hasilPro = negoLulus / testPanggil * 100;

                        data = Math.ceil(hasilPro) + '%';
                        break;

                    case "mcu_persen":
                        var hadir = $('#mcu_hadir').html();
                        var hasilPersen = mcuLulus / hadir * 100;

                        data = Math.ceil(hasilPersen) + '%';
                        break;
                    case "mcu_pro":
                        var hasilPro = mcuLulus / testPanggil * 100;

                        data = Math.ceil(hasilPro) + '%';
                        break;

                    case "hire_persen":
                        var panggil = $('#hire_panggil').html();
                        var hasilPersen = hire / panggil * 100;

                        data = Math.ceil(hasilPersen) + '%';
                        break;
                    case "hire_pro":
                        var hasilPro = hire / testPanggil * 100;

                        data = Math.ceil(hasilPro) + '%';
                        break;

                    default:
                        if (id) {
                            data = $('#seleksi-keseluruhan').DataTable().column(index, {
                                page: 'current'
                            }).data().sum();
                        }
                        break;
                }
                $('#' + id).html(data);
            })
        };
        let columns = [{
                data: 'no',
                name: 'no',
                render: function (data, type, row, meta) {
                    return (meta.row + 1)
                }
            }, {
                data: 'personnel_area_desc',
                name: 'personnel_area_desc'
            }, {
                data: 'vacancy_name',
                name: 'vacancy_name'
            }, {
                data: 'department_desc',
                name: 'department_desc'
            }, {
                data: 'division_desc',
                name: 'division_desc'
            }, {
                data: 'code',
                name: 'code'
            }, {
                data: 'total_apply',
                name: 'total_apply'
            },
            // Test Bidang Kerja
            {
                data: 'itv1_total',
                name: 'itv1_total'
            }, {
                data: 'itv1_total_attend',
                name: 'itv1_total_attend'
            }, {
                data: 'itv1_total_passed',
                name: 'itv1_total_passed'
            }, {
                data: '',
                name: '',
                render: function (data, type, full, meta) {
                    var lulus = full['itv1_total_passed'];
                    var hadir = full['itv1_total_attend'];

                    if (lulus == 0) {
                        return "0%";
                    } else {
                        var kelulusan = hadir ? Math.round(lulus / hadir * 100) : 0;
                        return kelulusan + '%';
                    }
                }
            }, {
                data: '',
                name: '',
                render: function (data, type, full, meta) {
                    var lulus = full['itv1_total_passed'];
                    var panggil = full['itv1_total'];

                    if (lulus == 0) {
                        return "0%";
                    } else {
                        var proporsi = panggil ? Math.round(lulus / panggil * 100) : 0;
                        return proporsi + '%';
                    }
                }
            },
            // Psikotes
            {
                data: 'itv2_total',
                name: 'itv2_total'
            }, {
                data: 'itv2_total_attend',
                name: 'itv2_total_attend'
            }, {
                data: 'itv2_total_passed',
                name: 'itv2_total_passed'
            }, {
                data: '',
                name: '',
                render: function (data, type, full, meta) {
                    var lulus = full['itv2_total_passed'];
                    var hadir = full['itv2_total_attend'];

                    if (lulus == 0) {
                        return "0%";
                    } else {
                        var kelulusan = hadir ? Math.round(lulus / hadir * 100) : 0;
                        return kelulusan + '%';
                    }
                }
            }, {
                data: '',
                name: '',
                render: function (data, type, full, meta) {
                    var lulus = full['itv2_total_passed'];
                    var panggil = full['itv2_total'];

                    if (lulus == 0) {
                        return "0%";
                    } else {
                        var proporsi = panggil ? Math.round(lulus / panggil * 100) : 0;
                        return proporsi + '%';
                    }
                }
            },
            // Interview
            {
                data: 'itv3_total',
                name: 'itv3_total'
            }, {
                data: 'itv3_total_attend',
                name: 'itv3_total_attend'
            }, {
                data: 'itv3_total_passed',
                name: 'itv3_total_passed'
            }, {
                data: '',
                name: '',
                render: function (data, type, full, meta) {
                    var lulus = full['itv3_total_passed'];
                    var hadir = full['itv3_total_attend'];

                    if (lulus == 0) {
                        return "0%";
                    } else {
                        var kelulusan = hadir ? Math.round(lulus / hadir * 100) : 0;
                        return kelulusan + '%';
                    }
                }
            }, {
                data: '',
                name: '',
                render: function (data, type, full, meta) {
                    var lulus = full['itv3_total_passed'];
                    var panggil = full['itv3_total'];

                    if (lulus == 0) {
                        return "0%";
                    } else {
                        var proporsi = panggil ? Math.round(lulus / panggil * 100) : 0;
                        return proporsi + '%';
                    }
                }
            },
            // Background Check
            {
                data: 'itv4_total_attend',
                name: 'itv4_total_attend'
            }, {
                data: 'itv4_total_passed',
                name: 'itv4_total_passed'
            }, {
                data: '',
                name: '',
                render: function (data, type, full, meta) {
                    var lulus = full['itv4_total_passed'];
                    var hadir = full['itv4_total_attend'];

                    if (lulus == 0) {
                        return "0%";
                    } else {
                        var kelulusan = hadir ? Math.round(lulus / hadir * 100) : 0;
                        return kelulusan + '%';
                    }
                }
            }, {
                data: '',
                name: '',
                render: function (data, type, full, meta) {
                    var lulus = full['itv4_total_passed'];
                    var panggil = full['itv1_total'];

                    if (lulus == 0) {
                        return "0%";
                    } else {
                        var proporsi = panggil ? Math.round(lulus / panggil * 100) : 0;
                        return proporsi + '%';
                    }
                }
            },
            // Negosiasi Gaji
            {
                data: 'itv5_total',
                name: 'itv5_total'
            }, {
                data: 'itv5_total_attend',
                name: 'itv5_total_attend'
            }, {
                data: 'itv5_total_passed',
                name: 'itv5_total_passed'
            }, {
                data: '',
                name: '',
                render: function (data, type, full, meta) {
                    var lulus = full['itv5_total_passed'];
                    var hadir = full['itv5_total_attend'];

                    if (lulus == 0) {
                        return "0%";
                    } else {
                        var kelulusan = hadir ? Math.round(lulus / hadir * 100) : 0;
                        return kelulusan + '%';
                    }
                }
            }, {
                data: '',
                name: '',
                render: function (data, type, full, meta) {
                    var lulus = full['itv5_total_passed'];
                    var panggil = full['itv1_total'];

                    if (lulus == 0) {
                        return "0%";
                    } else {
                        var proporsi = panggil ? Math.round(lulus / panggil * 100) : 0;
                        return proporsi + '%';
                    }
                }
            },
            // MCU
            {
                data: 'itv6_total',
                name: 'itv6_total'
            }, {
                data: 'itv6_total_attend',
                name: 'itv6_total_attend'
            }, {
                data: 'itv6_total_passed',
                name: 'itv6_total_passed'
            }, {
                data: '',
                name: '',
                render: function (data, type, full, meta) {
                    var lulus = full['itv6_total_passed'];
                    var hadir = full['itv6_total_attend'];

                    if (lulus == 0) {
                        return "0%";
                    } else {
                        var kelulusan = hadir ? Math.round(lulus / hadir * 100) : 0;
                        return kelulusan + '%';
                    }
                }
            }, {
                data: '',
                name: '',
                render: function (data, type, full, meta) {
                    var lulus = full['itv6_total_passed'];
                    var panggil = full['itv1_total'];

                    if (lulus == 0) {
                        return "0%";
                    } else {
                        var proporsi = panggil ? Math.round(lulus / panggil * 100) : 0;
                        return proporsi + '%';
                    }
                }
            },
            // Hired
            {
                data: 'hiring',
                name: 'hiring'
            }, {
                data: 'hired',
                name: 'hired'
            }, {
                data: '',
                name: '',
                render: function (data, type, full, meta) {
                    var hired = full['hired'];
                    var panggil = full['hiring'];

                    if (hired == 0) {
                        return "0%";
                    } else {
                        var kelulusan = panggil ? Math.round(hired / panggil * 100) : 0;
                        return kelulusan + '%';
                    }
                }
            }, {
                data: '',
                name: '',
                render: function (data, type, full, meta) {
                    var hired = full['hired'];
                    var panggil = full['itv1_total'];

                    if (hired == 0) {
                        return "0%";
                    } else {
                        var proporsi = panggil ? Math.round(hired / panggil * 100) : 0;
                        return proporsi + '%';
                    }
                }
            },
        ];
        let columnDefs = [{
            targets: [0, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39],
            defaultContent: "-",
            orderable: true,
            searchable: true,
            className: 'align-middle text-center line-height-0',
        }, {
            targets: [1, 2, 3, 4, 5],
            defaultContent: "-",
            orderable: true,
            searchable: true,
            className: 'align-middle line-height-0',
        }];
        let initComplete = function () {
            let c_name = GetURLParameter('c_name');

            if (checkParams(['c_name']))
                $('#search').val(decodeURIComponent(c_name)).change();
            $('#column_name').change(function () {
                $('#seleksi-keseluruhan').DataTable().processing(true);

                var all_column = ["3", "4", "5", "6", "7", "8", "9", "10", "11", "12", "13", "14", "15", "16", "17", "18", "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31", "32", "33", "34", "35", "36", "37", "38", "39"];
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

                $('#seleksi-keseluruhan').DataTable().columns(remove_column).visible(true);
                $('#seleksi-keseluruhan').DataTable().columns(remaining_column).visible(false);
                $('#seleksi-keseluruhan').DataTable().processing(false);
            });

            source();
        };

        let addOptions = {
            scroller: true,
            scrollX: true,
            scrollY: '65vh',
            fixedHeader: true,
            scrollCollapse: true,
            fixedColumns: {
                left: 3
            }
        };
        getDataTableAnalytic("#seleksi-keseluruhan", ajax, callback, columns, columnDefs, initComplete, addOptions);
    };

    var source = function () {
        $.ajax({
            url: url_api_mika + "/master/all-master",
            type: "POST",
            data: {
                department: '1',
                division: '1',
                personnel_area: '1',
                vacancy_active: '1'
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

                $('#filter-seleksi-keseluruhan .selectpicker').selectpicker();
            },
        });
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

                    $('#filter-seleksi-keseluruhan .selectpicker').selectpicker('refresh');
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

                    $('#filter-seleksi-keseluruhan .selectpicker').selectpicker('refresh');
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

                    $('#filter-seleksi-keseluruhan .selectpicker').selectpicker('refresh');
                },
            })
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
        ['#', 'Seleksi Keseluruhan Report'],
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
    $('#btn-reset').on('click', function () {
        reset();
    })
});

function refreshData() {
    $("#seleksi-keseluruhan").DataTable().ajax.reload();
}

function reset() {
    $('#filter-seleksi-keseluruhan').trigger('reset');
    $('#filter-seleksi-keseluruhan .selectpicker').selectpicker('deselectAll');
    // refreshData();
}
