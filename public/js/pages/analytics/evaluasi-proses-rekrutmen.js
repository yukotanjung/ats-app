"use strict";

var getdata = function () {
    let other_source = [];
    var datalist = function () {
        let ajax = {
            type: 'POST',
            url: url_api_mika + '/report/evaluation',
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            data: function (data) {
                data.min_date = $('#period_start').val();
                data.max_date = $('#period_end').val();
                data.branch_id = $('#filter_mitra_keluarga').val().join(',');
                data.mika_type_id = $('#filter_mika_type').val().join(',');
                data.id_user = $('#filter_nama_recruiter').val().join(',');
            },
        };
        let callback = function (settings) {
            $('.total-candidates').html($('#evaluasi-proses').DataTable().rows().count() + " Candidates");
            $('#submit-period').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
        };
        let columns = [{
            data: '',
            name: '',
            render: function (data, type, full, meta) {
                return `
                <table class="w-100">
                    <tbody>
                        <tr class="border border-bottom">
                            <td rowspan="26" class="border-0 px-0 w-20 align-top text-left">` + full['personnel_area_desc'] + `</td>
                            <td rowspan="26" class="border-0 px-0 w-10 align-top text-left">` + getMonthName(full['periode']) + `</td>
                            <td rowspan="4" class="border-0 px-0 w-15 align-top text-left">FPTK</td>
                            <td class="border-0 px-0 w-45">OK, FPTK sesuai</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['fptk_jumlah_1'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['fptk_total'] ? Math.round(full['fptk_jumlah_1'] / full['fptk_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 w-45">Pengiriman FPTK terlalu mendesak waktunya</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['fptk_jumlah_2'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['fptk_total'] ? Math.round(full['fptk_jumlah_2'] / full['fptk_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 w-45">FPTK tidak diisi dengan lengkap dan benar</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['fptk_jumlah_3'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['fptk_total'] ? Math.round(full['fptk_jumlah_3'] / full['fptk_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 font-weight-bold w-45">Total</td>
                            <td class="border-0 px-0 w-5 font-weight-bold text-center">` + full['fptk_total'] + `</td>
                            <td class="border-0 px-0 w-5 font-weight-bold text-center">100%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td rowspan="4" class="border-0 px-0 w-15 align-top text-left">Sourcing</td>
                            <td class="border-0 px-0 w-45">OK, sesuai time line</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['sourcing_jumlah_1'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['sourcing_total'] ? Math.round(full['sourcing_jumlah_1'] / full['sourcing_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 w-45">Sumber kandidat spesifik dan sulit</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['sourcing_jumlah_2'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['sourcing_total'] ? Math.round(full['sourcing_jumlah_2'] / full['sourcing_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 w-45">Menunggu periode kelulusan kampus</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['sourcing_jumlah_3'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['sourcing_total'] ? Math.round(full['sourcing_jumlah_3'] / full['sourcing_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 font-weight-bold w-45">Total</td>
                            <td class="border-0 px-0 w-5 font-weight-bold text-center">` + full['sourcing_total'] + `</td>
                            <td class="border-0 px-0 w-5 font-weight-bold text-center">100%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td rowspan="4" class="border-0 px-0 w-15 align-top text-left">Test Bidang Kerja</td>
                            <td class="border-0 px-0 w-45">OK, sesuai time line</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['test_bidang_jumlah_1'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['test_bidang_total'] ? Math.round(full['test_bidang_jumlah_1'] / full['test_bidang_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 w-45">Hasil Test Bidang Kerja banyak yang failed</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['test_bidang_jumlah_2'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['test_bidang_total'] ? Math.round(full['test_bidang_jumlah_2'] / full['test_bidang_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 w-45">Kesulitan kandidat mencari waktu untuk Test Bidang Kerja</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['test_bidang_jumlah_3'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['test_bidang_total'] ? Math.round(full['test_bidang_jumlah_3'] / full['test_bidang_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 font-weight-bold w-45">Total</td>
                            <td class="border-0 px-0 w-5 font-weight-bold text-center">` + full['test_bidang_total'] + `</td>
                            <td class="border-0 px-0 w-5 font-weight-bold text-center">100%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td rowspan="4" class="border-0 px-0 w-15 align-top text-left">Psikotes</td>
                            <td class="border-0 px-0 w-45">OK, sesuai time line</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['psikotest_jumlah_1'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['psikotest_total'] ? Math.round(full['psikotest_jumlah_1'] / full['psikotest_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 w-45">Hasil Psikotest banyak yang failed</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['psikotest_jumlah_2'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['psikotest_total'] ? Math.round(full['psikotest_jumlah_2'] / full['psikotest_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 w-45">Kesulitan kandidat mencari waktu untuk Psikotest</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['psikotest_jumlah_3'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['psikotest_total'] ? Math.round(full['psikotest_jumlah_3'] / full['psikotest_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 font-weight-bold w-45">Total</td>
                            <td class="border-0 px-0 w-5 font-weight-bold text-center">` + full['psikotest_total'] + `</td>
                            <td class="border-0 px-0 w-5 font-weight-bold text-center">100%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td rowspan="4" class="border-0 px-0 w-15 align-top text-left">Interview</td>
                            <td class="border-0 px-0 w-45">OK, sesuai time line</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['interview_jumlah_1'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['interview_total'] ? Math.round(full['interview_jumlah_1'] / full['interview_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 w-45">Kesibukan User mengatur jadwal interview</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['interview_jumlah_2'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['interview_total'] ? Math.round(full['interview_jumlah_2'] / full['interview_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 w-45">Banyak kandidat interview failed</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['interview_jumlah_3'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['interview_total'] ? Math.round(full['interview_jumlah_3'] / full['interview_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 font-weight-bold w-45">Total</td>
                            <td class="border-0 px-0 w-5 font-weight-bold text-center">` + full['interview_total'] + `</td>
                            <td class="border-0 px-0 w-5 font-weight-bold text-center">100%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td rowspan="3" class="border-0 px-0 align-top text-left">Negosiasi Gaji</td>
                            <td class="border-0 px-0 w-45">OK, sesuai time line</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['nego_gaji_jumlah_1'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['nego_gaji_total'] ? Math.round(full['nego_gaji_jumlah_1'] / full['nego_gaji_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 w-45">Banyak kandidat tidak deal gaji</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['nego_gaji_jumlah_2'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['nego_gaji_total'] ? Math.round(full['nego_gaji_jumlah_2'] / full['nego_gaji_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 font-weight-bold w-45">Total</td>
                            <td class="border-0 px-0 w-5 font-weight-bold text-center">` + full['nego_gaji_total'] + `</td>
                            <td class="border-0 px-0 w-5 font-weight-bold text-center">100%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td rowspan="3" class="border-0 px-0 align-top text-left">MCU</td>
                            <td class="border-0 px-0 w-45">OK, sesuai time line</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['mcu_jumlah_1'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['mcu_total'] ? Math.round(full['mcu_jumlah_1'] / full['mcu_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 w-45">Hasil MCU banyak yang unfit</td>
                            <td class="border-0 px-0 w-5 text-center">` + full['mcu_jumlah_2'] + `</td>
                            <td class="border-0 px-0 w-5 text-center">` + (full['mcu_total'] ? Math.round(full['mcu_jumlah_2'] / full['mcu_total'] * 100) : 0) + `%</td>
                        </tr>
                        <tr class="border border-bottom">
                            <td class="border-0 px-0 font-weight-bold w-45">Total</td>
                            <td class="border-0 px-0 w-5 font-weight-bold text-center">` + full['mcu_total'] + `</td>
                            <td class="border-0 px-0 w-5 font-weight-bold text-center">100%</td>
                        </tr>
                    </tbody>
                </table>`;
            }
        },{
            data: '',
            name: '',
        },{
            data: '',
            name: '',
        },{
            data: '',
            name: '',
        },{
            data: '',
            name: '',
        },{
            data: '',
            name: '',
        }];
        let columnDefs = [{
            targets: [0,1,2,3,4,5],
            defaultContent: "",
            orderable: true,
            searchable: true,
            className: 'line-height-0 p-0',
        }];
        let initComplete = function () {
            let c_name = GetURLParameter('c_name');

            if (checkParams(['c_name']))
                $('#search').val(decodeURIComponent(c_name)).change();
            $('#column_name').change(function () {

                var all_column = ["3", "4", "5", "6"];

                var remove_column = $('#column_name').val();

                var remaining_column = all_column.filter(function (obj) {
                    return remove_column.indexOf(obj) == -1;
                });

                $('#evaluasi-proses').DataTable().columns(remove_column).visible(false);

                $('#evaluasi-proses').DataTable().columns(remaining_column).visible(true);

            });

            source();
        };
        let addOptions = {
            scroller: true,
            scrollX: true,
            scrollY: '65vh',
            scrollCollapse: true,
            ordering: false,
        };
        $('#column_name').selectpicker();
        $('.select-filter').selectpicker();

        getDataTableEvaluasi("#evaluasi-proses", ajax, callback, columns, columnDefs, initComplete, addOptions);

        // $("#filter_mitra_keluarga").change(function () {
        //     refreshData();
        // });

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
                recruiter: '1',
            },
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token)
            },
            success: function (response) {
                $.each(response.data.personnel_area, function (key, value) {
                    $("#filter_mitra_keluarga").append("<option value=" + value.personnel_area_id + ">" + value.personnel_area_desc + "</option>");
                });

                $.each(response.data.recruiter, function (key, value) {
                    $("#filter_nama_recruiter").append("<option value=" + value.id_user + ">" + value.name + "</option>");
                });

                // $('#filter_mitra_keluarga, #period_report').select2({
                //     width: "100%",
                //     multiple: true
                // });

                $('#filter-evaluasi-proses-rekrutmen .selectpicker').selectpicker();
            },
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
        ['#', 'Evaluasi Proses Rekrutmen Rekap'],
    ]);

    // ! Button Export Excel
    $("#btn_export_excel_eval").on("click", () => {
        $("#btn_icon").hide();
        $("#btn_spinner").removeClass("d-none");
        $.ajax({
          type: 'POST',
          url: `${url_media_lokal}/export/analytics/evaluasi-proses`,
          data: {
              min_date : $('#period_start').val(),
              max_date : $('#period_end').val(),
              branch_id : $('#filter_mitra_keluarga').val().join(','),
              mika_type_id : $('#filter_mika_type').val().join(','),
              id_user : $('#filter_nama_recruiter').val().join(',')
          }, 
          success: (response) => {
              $("#btn_icon").show();
              $("#btn_spinner").addClass("d-none");
              window.location.href = response.data;
          }
        })
    })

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
    $("#evaluasi-proses").DataTable().ajax.reload();
}
