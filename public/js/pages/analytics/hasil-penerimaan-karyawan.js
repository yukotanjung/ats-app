"use strict";

var getdata = function () {
    let other_source = [];
    var datalist = function () {
        let ajax = {
            type: 'POST',
            url: url_api_mika + '/report/hiring',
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
            $('.total-candidates').html($('#penerimaan-karyawan').DataTable().rows().count() + " Candidates");
            $('#submit-period').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            $('.tfoot-penerimaan-karyawan th').each(function () {
                let id = $(this).attr('id');
                let index = $(this).index();
                var panggil = $('#dipanggil').html();
                var data = 0;
                switch (id) {
                    case "pros":
                        var lulus = $('#lulus').html();
                        var prosentase = lulus / panggil * 100;

                        data = Math.round(prosentase) + '%';
                        break;

                    default:
                        if (id) {
                            data = $('#penerimaan-karyawan').DataTable().column(index, {
                                page: 'current'
                            }).data().sum();
                        }
                        break;
                }
                $('#' + id).html(data);
            })
        };
        let columns = [{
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
            name: 'division_desc',
        }, {
            data: 'hiring',
            name: 'hiring'
        }, {
            data: 'hired',
            name: 'hired'
        }, {
            data: '',
            name: '',
            render: function (data, type, full, meta) {
                var hiring = full['hiring'];
                var hired = full['hired'];

                if (hired == 0) {
                    return "0%";
                } else {
                    var hasil = hiring ? Math.round(hired / hiring * 100) : 0;
                    return hasil + '%';
                }
            }
        }];
        let columnDefs = [{
            targets: [4, 5, 6],
            defaultContent: "-",
            orderable: true,
            searchable: true,
            className: 'align-middle text-center text-color-main-text line-height-0',
        }, {
            targets: [0, 1, 2, 3],
            defaultContent: "-",
            orderable: true,
            searchable: true,
            className: 'align-middle text-color-main-text line-height-0',
        }];
        let initComplete = function () {
            let c_name = GetURLParameter('c_name');

            if (checkParams(['c_name']))
                $('#search').val(decodeURIComponent(c_name)).change();

            source();
        };
        // $('.selectpicker-multiple').selectpicker();

        let addOptions = {
            scroller: true,
            scrollX: true,
            scrollY: '65vh',
            fixedHeader: true,
            scrollCollapse: true,
            fixedColumns: {
                left: 2
            }
        };
        getDataTableAnalytic("#penerimaan-karyawan", ajax, callback, columns, columnDefs, initComplete, addOptions);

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

                $('#formFilterPenerimaanKaryawan').selectpicker({
                    width: "100%"
                });

                $('#filter-penerimaan-karyawan .selectpicker').selectpicker();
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

                    $('#filter-penerimaan-karyawan .selectpicker').selectpicker('refresh');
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

                    $('#filter-penerimaan-karyawan .selectpicker').selectpicker('refresh');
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

                    $('#filter-penerimaan-karyawan .selectpicker').selectpicker('refresh');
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
        ['#', 'Penerimaan Karyawan Report'],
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
    $("#penerimaan-karyawan").DataTable().ajax.reload();
}
