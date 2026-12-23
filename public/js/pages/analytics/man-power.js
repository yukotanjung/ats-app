"use strict";

var getdata = function () {
    var datalist = function () {
        let ajax = {
            type: 'POST',
            url: url_media_lokal + '/analytics/man-power-data',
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
            $('.tfoot-man-power th').each(function () {
                let id = $(this).attr('id');
                let index = $(this).index();
                if (id) {
                    var data = $('#man-power').DataTable().column(index + ':visible', {
                        page: 'current'
                    }).data().sum();
                    $('#' + id).html(data);
                }
            })
        };
        let columns = [{
                data: 'personnel_area_desc',
                name: 'personnel_area_desc'
            }, {
                data: 'position',
                name: 'position'
            }, {
                data: 'department_desc',
                name: 'department_desc'
            }, {
                data: 'division_desc',
                name: 'division_desc',
            },
            // Januari
            {
                data: 'standard_01',
                name: 'standard_01'
            }, {
                data: 'actual_01',
                name: 'actual_01'
            }, {
                data: 'deviasi_01',
                name: 'deviasi_01'
            },
            // Februari
            {
                data: 'standard_02',
                name: 'standard_02'
            }, {
                data: 'actual_02',
                name: 'actual_02'
            }, {
                data: 'deviasi_02',
                name: 'deviasi_02'
            },
            // Maret
            {
                data: 'standard_03',
                name: 'standard_03'
            }, {
                data: 'actual_03',
                name: 'actual_03'
            }, {
                data: 'deviasi_03',
                name: 'deviasi_03'
            },
            // April
            {
                data: 'standard_04',
                name: 'standard_04'
            }, {
                data: 'actual_04',
                name: 'actual_04'
            }, {
                data: 'deviasi_04',
                name: 'deviasi_04'
            },
            // Mei
            {
                data: 'standard_05',
                name: 'standard_05'
            }, {
                data: 'actual_05',
                name: 'actual_05'
            }, {
                data: 'deviasi_05',
                name: 'deviasi_05'
            },
            // Juni
            {
                data: 'standard_06',
                name: 'standard_06'
            }, {
                data: 'actual_06',
                name: 'actual_06'
            }, {
                data: 'deviasi_06',
                name: 'deviasi_06'
            },
            // Juli
            {
                data: 'standard_07',
                name: 'standard_07'
            }, {
                data: 'actual_07',
                name: 'actual_07'
            }, {
                data: 'deviasi_07',
                name: 'deviasi_07'
            },
            // Agustus
            {
                data: 'standard_08',
                name: 'standard_08'
            }, {
                data: 'actual_08',
                name: 'actual_08'
            }, {
                data: 'deviasi_08',
                name: 'deviasi_08'
            },
            // September
            {
                data: 'standard_09',
                name: 'standard_09'
            }, {
                data: 'actual_09',
                name: 'actual_09'
            }, {
                data: 'deviasi_09',
                name: 'deviasi_09'
            },
            // Oketober
            {
                data: 'standard_10',
                name: 'standard_10'
            }, {
                data: 'actual_10',
                name: 'actual_10'
            }, {
                data: 'deviasi_10',
                name: 'deviasi_10'
            },
            // November
            {
                data: 'standard_11',
                name: 'standard_11'
            }, {
                data: 'actual_11',
                name: 'actual_11'
            }, {
                data: 'deviasi_11',
                name: 'deviasi_11'
            },
            // Desember
            {
                data: 'standard_12',
                name: 'standard_12'
            }, {
                data: 'actual_12',
                name: 'actual_12'
            }, {
                data: 'deviasi_12',
                name: 'deviasi_12'
            },
        ];
        let columnDefs = [{
            targets: [4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39],
            defaultContent: "-",
            orderable: true,
            searchable: true,
            className: 'align-middle text-center text-color-main-text line-height-0',
        }, {
            targets: [0, 1, 2, 3, ],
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
                var all_column = ["4", "5", "6", "7", "8", "9", "10", "11", "12", "13", "14", "15", "16", "17", "18", "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31", "32", "33", "34", "35", "36", "37", "38", "39"];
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
                $('#man-power').DataTable().columns(remove_column).visible(true);
                $('#man-power').DataTable().columns(remaining_column).visible(false);
                // $('#man-power').DataTable().processing(false);
            });
            $('#column_name').change();
        };

        let addOptions = {
            scroller: true,
            scrollX: true,
            scrollY: '65vh',
            fixedHeader: true,
            scrollCollapse: true,
            fixedColumns: {
                left: 2
            },
            // drawCallback: function () {
            //     $('.tfoot-man-power th').each(function () {
            //         let id = $(this).attr('id');
            //         let index = $(this).index();
            //         if (id) {
            //             var data = $('#man-power').DataTable().column(index, {
            //                 page: 'current'
            //             }).data().sum();
            //             $('#' + id).html(data);
            //         }
            //     })
            // }
        };
        getDataTableAnalytic("#man-power", ajax, callback, columns, columnDefs, initComplete, addOptions);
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

                $('#filter-man-power .selectpicker').selectpicker();
            },
        });
        $("#filter_mitra_keluarga, #filter_department, #filter_bagian, #filter_mika_type").change(function (event) {
            var valMitra = $("#filter_mitra_keluarga").val().join(',');
            var valDepartment = $("#filter_department").val().join(',');
            var valBagian = $("#filter_bagian").val().join(',');
            var valMika = $("#filter_mika_type").val().join(',');
            $.ajax({
                url: url_api_mika + "/master/position-sap",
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
                        $("#filter_vacancy").append(`<option value="'` + value.position + `'">` + value.position + `</option>`);
                    });

                    $('#filter-man-power .selectpicker').selectpicker('refresh');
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

                    $('#filter-man-power .selectpicker').selectpicker('refresh');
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

                    $('#filter-man-power .selectpicker').selectpicker('refresh');
                },
            })
        });
    }

    return {
        init: function () {
            datalist();
            source();
        },
    };
}();

$(document).ready(function () {
    pageTools(url_media_lokal + '/analytics', [
        [url_media_lokal, 'Dashboard'],
        [url_media_lokal + '/analytics', 'Analytics'],
        ['#', 'Man Power Report'],
    ]);

    $('#btn_export_excel_man').on('click', function () {
        $("#btn_icon").hide();
        $("#btn_spinner").removeClass("d-none");
        var selectedMonths = $('#column_name :selected').map(function() {
            return $(this).data('month') + 1;
        }).get();

        $.ajax({
          type: 'POST',
          url: `${url_media_lokal}/export/analytics/man-power`,
          data: {
              min_date: $('#period_start').val(),
              max_date: $('#period_end').val(),
              branch_id: $('#filter_mitra_keluarga').val().join(','),
              department_id: $('#filter_department').val().join(','),
              division_id: $('#filter_bagian').val().join(','),
              vacancy_id: $('#filter_vacancy').val().join(','),
              mika_type_id: $('#filter_mika_type').val().join(','),
              month: $('#column_name').val().join(',')
          }, 
          success: (response) => {
              $("#btn_icon").show();
              $("#btn_spinner").addClass("d-none");
              window.location.href = response.data;
          }
        })
    })

    $('#column_name').selectpicker();
    getdata.init();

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

    let month = new Date().getMonth();
    let curMonth = $('#column_name [data-month=' + month + ']').val()
    $('#column_name').val(curMonth);
});

function refreshData() {
    $("#man-power").DataTable().ajax.reload();
}

function reset() {
    $('#filter-man-power').trigger('reset');
    $('#filter-man-power .selectpicker').selectpicker('deselectAll');
    // refreshData();
}
