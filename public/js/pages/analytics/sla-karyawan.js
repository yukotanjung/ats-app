"use strict";

var getdata = function () {
    var datalist = function () {
        let ajax = {
            type: 'POST',
            url: url_api + '/report/sla-report',
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            data: function (data) {
                data.search = $('#search').val();
            },
        }; 
        let callback = function (settings) {

        };
        let columns = [
        {
            data: 'no',
            name: 'no',
            render: function (data, type, row, meta) {
                return (meta.row + 1)
            }
        },
        {
            data: 'vacancy_name',
            name: 'vacancy_name'

        },
        {
            data: 'placement_date',
            name: 'placement_date'

        },
        {
            data: 'last_status',
            name: 'last_status',
            render: function (data, type, row, meta) {
                let status = 'Apply';
                switch (data) {
                    case "i":
                        status = 'Interview'
                        break;

                    case "s":
                        status = 'Shortlist'
                        break;

                    case "r":
                        status = 'Reject'
                        break;

                    case "h":
                        status = 'On boarding'
                        break;

                    case "ol":
                        status = 'Offering Letter'
                        break;

                    case "l":
                        status = 'Lock'
                        break;


                    default:
                        break;
                }

                return status;
            },
        },
        {
            data: 'new_status',
            name: 'new_status',
            render: function (data, type, row, meta) {
                let status = 'Apply';
                switch (data) {
                    case "i":
                        status = 'Interview'
                        break;

                    case "s":
                        status = 'Shortlist'
                        break;

                    case "r":
                        status = 'Reject'
                        break;

                    case "h":
                        status = 'On boarding'
                        break;

                    case "ol":
                        status = 'Offering Letter'
                        break;

                    case "l":
                        status = 'Lock'
                        break;


                    default:
                        break;
                }

                return status;
            },
        },
        {
            data: 'sla_fpk',
            name: 'sla_fpk',
            render: function (data, type, row, meta) {
                const sla_fpk = row.sla_fpk;
                const startDate = new Date(row.created_date);
                const endDate = new Date(row.last_date_approval);
                const holiday = row.total_holiday_fpk;
                const totalWeekendDays = getTotalWeekendDays(startDate, endDate);

                return (sla_fpk - holiday - totalWeekendDays);
            },
        },
        {
            data: 'sla_recruitment',
            name: 'sla_recruitment',
            render: function (data, type, row, meta) {
                const sla_recruitment = row.sla_recruitment;
                const publish_date = new Date(row.publish_date);
                const endDate = new Date(row.max_candidate_hire);
                const holiday = row.total_holiday_recruitment;
                const totalWeekendDays = getTotalWeekendDays(publish_date, endDate);

                return (sla_recruitment - holiday - totalWeekendDays);
            },
        },
        {
            data: 'total_vacan',
            name: 'total_vacan'
        },
        {
            data: 'total_apply',
            name: 'total_apply'
        },
        {
            data: 'total_interview',
            name: 'total_interview'
        },
        {
            data: 'total_assesment',
            name: 'total_assesment'
        },
        {
            data: 'total_mcu',
            name: 'total_mcu'
        },
        {
            data: 'total_hire',
            name: 'total_hire'
        }


        ];
        let columnDefs = [
        {

            targets: [0, 1, 2, 3],
            defaultContent: "-",
            orderable: true,
            searchable: true,
            className: 'align-middle text-color-main-text line-height-0',

        },
        {

            targets: [4, 5, 6, 7, 8, 9, 10, 11, 12],
            defaultContent: "0",
            orderable: true,
            searchable: true,
            className: 'align-middle text-color-main-text line-height-0',

        }
        ];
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

                $('#sla-karyawan').DataTable().columns(remove_column).visible(true);
                $('#sla-karyawan').DataTable().columns(remaining_column).visible(false);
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
        getDataTableAnalytic("#sla-karyawan", ajax, callback, columns, columnDefs, initComplete, addOptions);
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
        ['#', 'SLA Karyawan'],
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
    $("#sla-karyawan").DataTable().ajax.reload();
}

function reset() {
    $('#filter-pemenuhan-karyawan').trigger('reset');
    $('#filter-pemenuhan-karyawan .selectpicker').selectpicker('deselectAll');
    // refreshData();
}

function getTotalWeekendDays(startDate, endDate) {
    let totalWeekendDays = 0;
    let currentDate = new Date(startDate);
    
    // Loop through each day between the start and end dates
    while (currentDate <= endDate) {
        // Check if the current day is Saturday or Sunday
        if (currentDate.getDay() === 0 || currentDate.getDay() === 6) {
            totalWeekendDays++;
        }
        // Move to the next day
        currentDate.setDate(currentDate.getDate() + 1);
    }
    return totalWeekendDays;
}
