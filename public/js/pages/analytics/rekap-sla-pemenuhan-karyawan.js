"use strict";
var max = 0;
var numbers = [4, 5];

var getdata = function () {
    let other_source = [];
    var datalist = function () {
        let ajax = {
            type: 'POST',
            url: url_media_lokal + '/analytics/rekap-sla-pemenuhan-karyawan-data',
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            data: function (data) {
                data.min_date = $('#period_start').val();
                data.max_date = $('#period_end').val();
                data.mika_type_id = $('#filter_mika_type').val().join(',');
                data.branch_id = $('#filter_mitra_keluarga').val().join(',');
                data.vacancy_id = $('#filter_vacancy').val().join(',');
                data.id_user = $('#filter_nama_recruiter').val().join(',');
            },
        };
        let callback = function (settings) {
            $('.total-candidates').html($('#sla-pemenuhan-karyawan').DataTable().rows().count() + " Candidates");
            $('#submit-period').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
        };
        let columns = [{
            data: 'branch',
            name: 'branch'
        }, {
            data: 'name',
            name: 'name'
        }, {
            data: 'indikator',
            name: 'indikator'
        }, {
            data: 'Jan',
            name: 'Jan'
        }, {
            data: 'Feb',
            name: 'Feb'
        }, {
            data: 'Mar',
            name: 'Mar'
        }, {
            data: 'Apr',
            name: 'Apr'
        }, {
            data: 'May',
            name: 'May'
        }, {
            data: 'Jun',
            name: 'Jun'
        }, {
            data: 'Jul',
            name: 'Jul'
        }, {
            data: 'Aug',
            name: 'Aug'
        }, {
            data: 'Sep',
            name: 'Sep'
        }, {
            data: 'Oct',
            name: 'Oct'
        }, {
            data: 'Nov',
            name: 'Nov'
        }, {
            data: 'Dec',
            name: 'Dec'
        }, {
            data: 'All',
            name: 'All'
        }, {
            data: 'remark',
            name: 'remark'
        }];
        let columnDefs = [{
            targets: [3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15],
            defaultContent: "-",
            orderable: true,
            searchable: true,
            className: 'align-middle text-center text-color-main-text line-height-0',
        }, {
            targets: [0, 1, 2, 16],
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

                var all_column = ["3", "4", "5", "6", "7", "8", "9", "10", "11", "12", "13", "14", "15", "16"];

                var remove_column = $('#column_name').val();

                var remaining_column = all_column.filter(function (obj) {
                    return remove_column.indexOf(obj) == -1;
                });

                $('#sla-pemenuhan-karyawan').DataTable().columns(remove_column).visible(true);

                $('#sla-pemenuhan-karyawan').DataTable().columns(remaining_column).visible(false);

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
            },
            ordering: false,
            rowCallback: function (row, data, index) {
                max = $('#sla-pemenuhan-karyawan').DataTable().rows().count();

                while (numbers[numbers.length - 1] < max) {
                    var lastNumber = numbers[numbers.length - 1];

                    if (lastNumber % 7 === 0) {
                        numbers.push(lastNumber + 4);
                        numbers.push(lastNumber + 5);
                    } else {
                        numbers.push(lastNumber + 6);
                        numbers.push(lastNumber + 7);
                    }
                }

                numbers = numbers.filter(function (number) {
                    return number <= max;
                });

                if (jQuery.inArray(index, numbers) !== -1) {
                    $(row).find('td').css('background-color', 'yellow');
                }
            }
        };
        $('#column_name').selectpicker();
        // $('.selectpicker-multiple').selectpicker();

        getDataTableAnalytic("#sla-pemenuhan-karyawan", ajax, callback, columns, columnDefs, initComplete, addOptions);

        $("#period_report").change(function () {
            let val = this.value;

            if (val == 'all') {
                $('#form-period').hide();
                $('#form-period').trigger('reset');
                refreshData();
            } else {
                $('#form-period').show();
            }
        });
    };

    var source = function () {
        $.ajax({
            url: url_api_mika + "/master/all-master",
            type: "POST",
            data: {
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

                $.each(response.data.vacancy_active, function (key, value) {
                    $("#filter_vacancy").append(`<option value="'` + value.vacancy_name + `'">` + value.vacancy_name + `</option>`);
                });

                $.each(response.data.recruiter, function (key, value) {
                    $("#filter_nama_recruiter").append("<option value=" + value.id_user + ">" + value.name + "</option>");
                });

                $('#formFilterPemenuhanKaryawan').selectpicker({
                    width: "100%"
                });

                $('#filter-sla-pemenuhan-karyawan .selectpicker').selectpicker();
            },
        });
        $("#filter_mitra_keluarga, #filter_mika_type").change(function (event) {
            var valMitra      = $("#filter_mitra_keluarga").val().join(',');
            var valMika       = $("#filter_mika_type").val().join(',');
            $.ajax({
                url: url_api_mika + "/master/position-rms",
                type: "POST",
                data: {
                    branch_id: valMitra,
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

                    $('#filter-sla-pemenuhan-karyawan .selectpicker').selectpicker('refresh');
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
        ['#', 'SLA Pemenuhan Karyawan Rekap'],
    ]);

    getdata.init();
    periodReport();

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
});

function periodReport() {
    $('#form-period').validate({
        ignore: [],
        rules: {
            period_start: {
                required: true,
                dateLessThan: '#period_end'
            },
            period_end: {
                required: true,
                dateGreaterThan: '#period_start'
            },
        },
        messages: {
            period_start: {
                required: "Start Period is required",
                dateLessThan: "Start Period must be before End Period"
            },
            period_end: {
                required: "End Period is required",
                dateGreaterThan: "End Period must be after Start Period"
            },
        },
        errorPlacement: function (error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function (label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function (form, event) {
            event.preventDefault();

            $('#submit-period').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            refreshData();
        }
    });
}

function refreshData() {
    $("#sla-pemenuhan-karyawan").DataTable().ajax.reload();
}
