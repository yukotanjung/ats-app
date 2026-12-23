"use strict";

var getdata = function () {
    var datalist = function () {
        let ajax = {
            type: 'POST',
            url: url_api_mika + '/report/sla-report',
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            data: function (data) {
                data.min_date = $('#period_start').val();
                data.max_date = $('#period_end').val();
                data.mika_type_id = $('#filter_mika_type').val().join(',');
                data.branch_id = $('#filter_mitra_keluarga').val().join(',');
                data.department_id = $('#filter_department').val().join(',');
                data.division_id = $('#filter_bagian').val().join(',');
                data.vacancy_id = $('#filter_vacancy').val().join(',');
                data.id_user = $('#filter_nama_recruiter').val().join(',');
                data.sla = $('#filter_sla').val().join(',');
            },
        };
        let callback = function (settings) {
            $('.tfoot-pemenuhan-karyawan th').each(function () {
                let id = $(this).attr('id');
                let index = $(this).index();
                var jmlKry = $('#jumlah').html();
                var data = 0;
                switch (id) {
                    case "waktu_lebih":
                        var waktuSLA = $('#waktu_sesuai').html();
                        var prosentase = waktuSLA / jmlKry * 100

                        data = Math.round(prosentase) + '%';
                        break;
                    case "persen_lebih":
                        var persenSLA = $('#persen_sesuai').html();
                        var prosentase = persenSLA / jmlKry * 100

                        data = Math.round(prosentase) + '%';
                        break;

                    default:
                        if (id) {
                            data = $('#pemenuhan-karyawan').DataTable().column(index, {
                                page: 'current'
                            }).data().sum();
                            break;
                        }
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
            data: 'fptk_number',
            name: 'fptk_number'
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
            data: 'name',
            name: 'name'
        }, {
            data: 'request_date',
            name: 'request_date',
            render: function (data, type, full, meta) {
                let user_req = moment(data);

                return (user_req.isValid() ? user_req.format('DD-MM-YYYY') : '-');
            }
        }, {
            data: 'approval_date_1',
            name: 'approval_date_1',
            render: function (data, type, full, meta) {
                let user_req = moment(data);

                return (user_req.isValid() ? user_req.format('DD-MM-YYYY') : '-');
            }
        }, {
            data: 'approval_date_3',
            name: 'approval_date_3',
            render: function (data, type, full, meta) {
                let approve_atasan = moment(data);

                return (approve_atasan.isValid() ? approve_atasan.format('DD-MM-YYYY') : '-');
            }
        }, {
            data: 'approval_date_4',
            name: 'approval_date_4',
            render: function (data, type, full, meta) {
                let approve_hrd = moment(data);

                return (approve_hrd.isValid() ? approve_hrd.format('DD-MM-YYYY') : '-');
            }
        }, {
            data: 'total_vacan',
            name: 'total_vacan'
        }, {
            data: 'duration',
            name: 'duration'
        }, {
            data: 'target',
            name: 'target',
            render: function (data, type, full, meta) {
                let target_pemenuhan = moment(data);

                return (target_pemenuhan.isValid() ? target_pemenuhan.format('DD-MM-YYYY') : '-');
            }
        }, {
            data: 'hiring_date',
            name: 'hiring_date',
            render: function (data, type, full, meta) {
                let rec_hiring = moment(data);

                return (rec_hiring.isValid() ? rec_hiring.format('DD-MM-YYYY') : '-');
            }
        }, {
            data: 'join_date',
            name: 'join_date',
            render: function (data, type, full, meta) {
                let act_hiring = moment(data);

                return (act_hiring.isValid() ? act_hiring.format('DD-MM-YYYY') : '-');
            }
        }, {
            data: 'jumlah_hari_pemenuhan',
            name: 'jumlah_hari_pemenuhan'
        }, {
            data: 'waktu_sesuai',
            name: 'waktu_sesuai'
        }, {
            data: '',
            name: '',
            render: function (data, type, full, meta) {
                var waktu = full['waktu_sesuai'];
                var jml = full['total_vacan'];
                if (waktu == 0 && jml == 0) {
                    return '0';
                } else {
                    var hasil = jml ? Math.round(waktu / jml * 100) : 0;
                    return hasil + '%';
                }
            }
        }, {
            data: 'waktu_melebihi',
            name: 'waktu_melebihi'
        }, {
            data: '',
            name: '',
            render: function (data, type, full, meta) {
                var persen = full['waktu_melebihi'];
                var kar = full['total_vacan'];
                if (persen == 0 && kar == 0) {
                    return '0';
                } else {
                    var hasil = kar ? Math.round(persen / kar * 100) : 0;
                    return hasil + '%';
                }
            }
        }, {
            data: 'note',
            name: 'note'
        }];
        let columnDefs = [{
            targets: [0, 11, 12, 17, 18, 19, 20],
            defaultContent: "-",
            orderable: true,
            searchable: true,
            className: 'align-middle text-center text-color-main-text line-height-0',
        }, {
            targets: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 13, 14, 15, 16, 21],
            defaultContent: "-",
            orderable: true,
            searchable: true,
            className: 'align-middle text-color-main-text line-height-0',
        }];
        let initComplete = function () {
            let c_name = GetURLParameter('c_name');

            if (checkParams(['c_name']))
                $('#search').val(decodeURIComponent(c_name)).change();

            $('#column_name').change(function () {
                var all_column = ["3", "4", "5", "6", "7", "8", "9", "10", "11", "12", "13", "14", "15", "16", "17", "18", "19", "20", "21"];
                var remove_column = $('#column_name').val();
                var remaining_column = all_column.filter(function (obj) {
                    return remove_column.indexOf(obj) == -1;
                });

                $('#pemenuhan-karyawan').DataTable().columns(remove_column).visible(true);
                $('#pemenuhan-karyawan').DataTable().columns(remaining_column).visible(false);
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
                left: 4
            }
        };
        getDataTableAnalytic("#pemenuhan-karyawan", ajax, callback, columns, columnDefs, initComplete, addOptions);
    };

    var source = function () {
        $.ajax({
            url: url_api_mika + "/master/all-master",
            type: "POST",
            data: {
                department: '1',
                division: '1',
                personnel_area: '1',
                vacancy_active: '1',
                recruiter: '1',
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

                $.each(response.data.recruiter, function (key, value) {
                    $("#filter_nama_recruiter").append("<option value=" + value.id_user + ">" + value.name + "</option>");
                });

                $('#filter-pemenuhan-karyawan .selectpicker').selectpicker();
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

                    $('#filter-pemenuhan-karyawan .selectpicker').selectpicker('refresh');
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

                    $('#filter-pemenuhan-karyawan .selectpicker').selectpicker('refresh');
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

                    $('#filter-pemenuhan-karyawan .selectpicker').selectpicker('refresh');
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
        ['#', 'SLA Pemenuhan Karyawan Report'],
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
    $("#pemenuhan-karyawan").DataTable().ajax.reload();
}

function reset() {
    $('#filter-pemenuhan-karyawan').trigger('reset');
    $('#filter-pemenuhan-karyawan .selectpicker').selectpicker('deselectAll');
    // refreshData();
}
