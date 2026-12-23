"use strict";

var chartApplicant = null;
var chartStatusApplicant = null;
var chartStatusProcess = null;
var chartStatusFPTK = null;
var chartProvince = null;
var chartCity = null;
var chartGender = null;
var chartMarital = null;
var chartEduc = null;
var chartReligion = null;
var chartInstitution = null;
var reportNames = [
    'Applicant',
    'StatusApplicant',
    'StatusProcess',
    'StatusFPTK',
    'Province',
    'City',
    'Gender',
    'Marital',
    'Educ',
    'Religion',
    'Institution'
];

var optionsDonut = {
    series: [],
    labels: [],
    dataLabels: {
        enabled: false,
    },
    chart: {
        width: '100%',
        type: 'donut',
        toolbar: {
            show: false
        },
        zoom: {
            enabled: false,
        },
        dropShadow: {
            enabled: true,
            enabledOnSeries: false,
            top: 0,
            left: 0,
            blur: 3,
            opacity: 0.15
        },
    },
    plotOptions: {
        pie: {
            offsetX: 0,
            offsetY: 0,
            customScale: 1,
            donut: {
                size: '60%',
                background: 'transparent',
                labels: {
                    show: true,
                    name: {
                        show: false,
                    },
                    value: {
                        show: true,
                    },
                    total: {
                        show: true,
                        showAlways: true,
                    }
                }
            },
        },
    },
    legend: {
        show: true,
        showForNullSeries: true,
        showForZeroSeries: true,
        position: 'right',
        horizontalAlign: 'left',
        width: 220,
        height: '100%',
        markers: {
            radius: 0,
        },
    },
    stroke: {
        show: false,
    },
    noData: {
        text: "Loading...",
        align: "center",
        verticalAlign: "middle",
    },
    colors: [],
};

var getMaster = function () {
    $.ajax({
        url: url_api_mika + "/master/all-master",
        type: "POST",
        data: {
            department: '1',
            division: '1',
            vacancy_active: '1',
            city: '1',
            marital_status: '1',
            religion: '1',
            educ: '1',
            major: '1',
            source: '1',
            personnel_area: '1'
        },
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        success: function (response) {
            reportNames.forEach(reportName => {
                addMasterSelect(response.data, reportName);
            });
        },
    });

    async function addMasterSelect(data, reportName) {
        $.each(data.personnel_area, function (key, value) {
            $("#formFilter" + reportName + " [name=branch_id]").append("<option value='" + value.personnel_area_id + "'>" + value.personnel_area_desc + "</option>");
        });
        $.each(data.department, function (key, value) {
            $("#formFilter" + reportName + " [name=department_id]").append("<option value='" + value.department_id + "'>" + value.department_desc + "</option>");
        });
        $.each(data.division, function (key, value) {
            $("#formFilter" + reportName + " [name=division_id]").append("<option value='" + value.division_id + "'>" + value.division_desc + "</option>");
        });
        $.each(data.vacancy_active, function (key, value) {
            $("#formFilter" + reportName + " [name=vacancy_id]").append(`<option value="'` + value.vacancy_name + `'">` + value.vacancy_name + `</option>`);
        });
        $.each(data.city, function (key, value) {
            $("#formFilter" + reportName + " [name=city_code]").append("<option value='" + value.city_id + "'>" + value.city_name + "</option>");
        });
        $.each(data.marital_status, function (key, value) {
            $("#formFilter" + reportName + " [name=marital_status]").append("<option value='" + value.marital_status_id + "'>" + value.marital_status_desc + "</option>");
        });
        $.each(data.religion, function (key, value) {
            $("#formFilter" + reportName + " [name=religion]").append("<option value='" + value.religion_id + "'>" + value.religion_desc + "</option>");
        });
        $.each(data.educ, function (key, value) {
            $("#formFilter" + reportName + " [name=educ_code]").append("<option value='" + value.educ_id + "'>" + value.educ_desc + "</option>");
        });
        $.each(data.major, function (key, value) {
            $("#formFilter" + reportName + " [name=major_code]").append("<option value='" + value.major_code + "'>" + value.major_desc + "</option>");
        });
        $.each(data.source, function (key, value) {
            $("#formFilter" + reportName + " [name=source_code]").append(`<option value="'` + value.source_id + `'">` + value.source_name + `</option>`);
        });
        $("#formFilter" + reportName + " .selectpicker").selectpicker();
    }
}

var dataPieChart = async function (chart, data, id_chart) {
    var labels = new Array();
    var series = new Array();
    var colors = new Array();
    var noData = true;
    if (data.length > 0) {
        noData = false;
        $(data).each(function (index, value) {
            if (value.desc != 'All') {
                labels.push(value.desc);
                series.push(value.total);

                var randomColor = genRanHex(6);
                while (colors.includes(randomColor) || randomColor == 'ffffff') {
                    randomColor = genRanHex(6);
                }
                colors.push('#' + randomColor);
            }
        });
    }

    // console.log(chart);
    if (!noData) {
        chart.updateOptions({
            series: series,
            labels: labels,
            colors: colors,
        });
    } else {
        chart.updateOptions({
            labels: labels,
            colors: colors,
            noData: {
                text: "No data",
                align: "left",
                verticalAlign: "top",
            },
        });
    }

    hideLoadingChart('chart' + id_chart, 'pc-' + id_chart + '-loading');
}

var removeDataPieChart = function (chart) {
    chart.updateOptions({
        series: [],
        labels: [],
        colors: [],
        noData: {
            text: "Loading...",
            align: "center",
            verticalAlign: "middle",
        },
    });
}

var hideLoadingChart = function (chart, loading) {
    $('#' + loading).hide()
    $('#' + chart).fadeIn('500');
}

var getDataApplicant = async function () {
    chartApplicant = new ApexCharts(document.querySelector("#chartApplicant"), optionsDonut)
    chartApplicant.render();
    let table = "#tableApplicant";
    let ajax = {
        type: 'POST',
        url: url_api_mika + '/report/statistic/applicant',
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        data: function (data) {
            let branch_id = $('#formFilterApplicant [name=branch_id]').val();
            let department_id = $('#formFilterApplicant [name=department_id]').val();
            let division_id = $('#formFilterApplicant [name=division_id]').val();
            let vacancy_id = $('#formFilterApplicant [name=vacancy_id]').val();
            let apply_status = $('#formFilterApplicant [name=apply_status]').val();
            let min_age = $('#formFilterApplicant [name=min_age]').val();
            let max_age = $('#formFilterApplicant [name=max_age]').val();
            let gender = $('#formFilterApplicant [name=gender]').val();
            let city_code = $('#formFilterApplicant [name=city_code]').val();
            let marital_id = $('#formFilterApplicant [name=marital_status]').val();
            let religion_id = $('#formFilterApplicant [name=religion]').val();
            let educ_code = $('#formFilterApplicant [name=educ_code]').val();
            let major_code = $('#formFilterApplicant [name=major_code]').val();
            let str = $('#formFilterApplicant [name=str]').val();
            let source_id = $('#formFilterApplicant [name=source_id]').val();

            data.branch_id = branch_id ? branch_id.join(',') : null;
            data.department_id = department_id ? department_id.join(',') : null;
            data.division_id = division_id ? division_id.join(',') : null;
            data.vacancy_id = vacancy_id ? vacancy_id.join(',') : null;
            data.apply_status = apply_status ? apply_status.join(',') : null;
            // data.min_age = min_age ? min_age.join(',') : null;
            // data.max_age = max_age ? max_age.join(',') : null;
            data.gender = gender ? gender.join(',') : null;
            data.city_code = city_code ? city_code.join(',') : null;
            data.marital_id = marital_id ? marital_id.join(',') : null;
            data.religion_id = religion_id ? religion_id.join(',') : null;
            data.educ_code = educ_code ? educ_code.join(',') : null;
            data.major_code = major_code ? major_code.join(',') : null;
            data.str = str ? str.join(',') : null;
            data.source_id = source_id ? source_id.join(',') : null;
        },
        "dataSrc": function (json) {
            var data = json.data;

            dataPieChart(chartApplicant, data, 'Applicant');
            var res_data = $.map(data, (val, i) => {
                return val;
            })

            $('#formFilterApplicant').find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            return res_data;
        }
    };
    let callback = function (settings) {
        // $('.total-candidates').html($(table).DataTable().rows().count() + " Candidates");
        // $('#submit-period').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
    };
    let columns = [{
        data: 'desc',
        name: 'desc'
    }, {
        data: 'total',
        name: 'total'
    }, {
        data: 'prosentase',
        name: 'prosentase',
        render: function (data, type, full, meta) {
            return data + '%';
        }
    }];
    let columnDefs = [{
        targets: [1, 2],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-right text-color-main-text line-height-0',
    }, {
        targets: [0],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-color-main-text line-height-0',
    }];
    let initComplete = function () {
        $('#btn_export_pdf_applicant').on('click', function () {
            $('.buttons-pdf-applicant').click();
        })
        // $('.buttons-excel').hide();
        $('#btn_export_excel_applicant').on('click', function () {
            $('.buttons-excel-applicant').click();
        })
    };

    let buttons = [{
            extend: 'pdfHtml5',
            exportOptions: {
                columns: ':visible'
            },
            orientation: 'landscape',
            pageSize: 'LEGAL',
            className: 'd-none buttons-pdf-applicant'
        },
        {
            extend: 'excelHtml5',
            exportOptions: {
                columns: ':visible'
            },
            className: 'd-none buttons-excel-applicant'
        }
    ];

    let addOptions = {
        rowCallback: function (row, data, index) {
            var total = data.total;
            var prosentase = data.prosentase;

            if (data.desc == "All") {
                $('#total-tableApplicant').html(total);
                $('#prosentase-tableApplicant').html(prosentase + "%");
                $(row).hide();
            }
        }
    };

    getDataTableStatistik(table, ajax, callback, columns, columnDefs, initComplete, buttons, addOptions);

    // $("#period_report").change(function () {
    //     let val = this.value;

    //     if (val == 'All') {
    //         $('#form-period').hide();
    //         $('#form-period').trigger('reset');
    //         refreshData();
    //     } else {
    //         $('#form-period').show();
    //     }
    // });

    function refreshData() {
        $(table).DataTable().ajax.reload();
    }
};

var getDataStatusApplicant = async function () {
    chartStatusApplicant = new ApexCharts(document.querySelector("#chartStatusApplicant"), optionsDonut)
    chartStatusApplicant.render();
    let table = "#tableStatusApplicant";
    let ajax = {
        type: 'POST',
        url: url_api_mika + '/report/statistic/status-applicant',
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        data: function (data) {
            let branch_id = $('#formFilterStatusApplicant [name=branch_id]').val();
            let department_id = $('#formFilterStatusApplicant [name=department_id]').val();
            let division_id = $('#formFilterStatusApplicant [name=division_id]').val();
            let vacancy_id = $('#formFilterStatusApplicant [name=vacancy_id]').val();
            let apply_status = $('#formFilterStatusApplicant [name=apply_status]').val();
            let min_age = $('#formFilterStatusApplicant [name=min_age]').val();
            let max_age = $('#formFilterStatusApplicant [name=max_age]').val();
            let gender = $('#formFilterStatusApplicant [name=gender]').val();
            let city_code = $('#formFilterStatusApplicant [name=city_code]').val();
            let marital_id = $('#formFilterStatusApplicant [name=marital_id]').val();
            let religion_id = $('#formFilterStatusApplicant [name=religion_id]').val();
            let educ_code = $('#formFilterStatusApplicant [name=educ_code]').val();
            let major_code = $('#formFilterStatusApplicant [name=major_code]').val();
            let str = $('#formFilterStatusApplicant [name=str]').val();
            let source_id = $('#formFilterStatusApplicant [name=source_id]').val();

            data.branch_id = branch_id ? branch_id.join(',') : null;
            data.department_id = department_id ? department_id.join(',') : null;
            data.division_id = division_id ? division_id.join(',') : null;
            data.vacancy_id = vacancy_id ? vacancy_id.join(',') : null;
            data.apply_status = apply_status ? apply_status.join(',') : null;
            // data.min_age = min_age ? min_age.join(',') : null;
            // data.max_age = max_age ? max_age.join(',') : null;
            data.gender = gender ? gender.join(',') : null;
            data.city_code = city_code ? city_code.join(',') : null;
            data.marital_id = marital_id ? marital_id.join(',') : null;
            data.religion_id = religion_id ? religion_id.join(',') : null;
            data.educ_code = educ_code ? educ_code.join(',') : null;
            data.major_code = major_code ? major_code.join(',') : null;
            data.str = str ? str.join(',') : null;
            data.source_id = source_id ? source_id.join(',') : null;
        },
        "dataSrc": function (json) {
            var data = json.data;

            dataPieChart(chartStatusApplicant, data, 'StatusApplicant');
            var res_data = $.map(data, (val, i) => {
                return val;
            })

            $('#formFilterStatusApplicant').find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            return res_data;
        }
    };
    let callback = function (settings) {
        // $('.total-candidates').html($(table).DataTable().rows().count() + " Candidates");
        // $('#submit-period').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
    };
    let columns = [{
        data: 'desc',
        name: 'desc'
    }, {
        data: 'total',
        name: 'total'
    }, {
        data: 'prosentase',
        name: 'prosentase',
        render: function (data, type, full, meta) {
            return data + '%';
        }
    }];
    let columnDefs = [{
        targets: [1, 2],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-right text-color-main-text line-height-0',
    }, {
        targets: [0],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-color-main-text line-height-0',
    }];
    let initComplete = function () {
        $('#btn_export_pdf_status_applicant').on('click', function () {
            $('.buttons-pdf-status-applicant').click();
        })
        // $('.buttons-excel').hide();
        $('#btn_export_excel_status_applicant').on('click', function () {
            $('.buttons-excel-status-applicant').click();
        })
    };

    let buttons = [{
            extend: 'pdfHtml5',
            exportOptions: {
                columns: ':visible'
            },
            orientation: 'landscape',
            pageSize: 'LEGAL',
            className: 'd-none buttons-pdf-status-applicant'
        },
        {
            extend: 'excelHtml5',
            exportOptions: {
                columns: ':visible'
            },
            className: 'd-none buttons-excel-status-applicant'
        }
    ];

    let addOptions = {
        rowCallback: function (row, data, index) {
            var total = data.total;
            var prosentase = data.prosentase;

            if (data.desc == "All") {
                $('#total-tableStatusApplicant').html(total);
                $('#prosentase-tableStatusApplicant').html(prosentase + "%");
                $(row).hide();
            }
        }
    };

    getDataTableStatistik(table, ajax, callback, columns, columnDefs, initComplete, buttons, addOptions);

    // $("#period_report").change(function () {
    //     let val = this.value;

    //     if (val == 'All') {
    //         $('#form-period').hide();
    //         $('#form-period').trigger('reset');
    //         refreshData();
    //     } else {
    //         $('#form-period').show();
    //     }
    // });

    function refreshData() {
        $(table).DataTable().ajax.reload();
    }
};

var getDataStatusProcess = async function () {
    chartStatusProcess = new ApexCharts(document.querySelector("#chartStatusProcess"), optionsDonut)
    chartStatusProcess.render();
    let table = "#tableStatusProcess";
    let ajax = {
        type: 'POST',
        url: url_api_mika + '/report/statistic/status-process',
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        data: function (data) {
            let branch_id = $('#formFilterStatusProcess [name=branch_id]').val();
            let department_id = $('#formFilterStatusProcess [name=department_id]').val();
            let division_id = $('#formFilterStatusProcess [name=division_id]').val();
            let vacancy_id = $('#formFilterStatusProcess [name=vacancy_id]').val();
            let apply_status = $('#formFilterStatusProcess [name=apply_status]').val();
            let min_age = $('#formFilterStatusProcess [name=min_age]').val();
            let max_age = $('#formFilterStatusProcess [name=max_age]').val();
            let gender = $('#formFilterStatusProcess [name=gender]').val();
            let city_code = $('#formFilterStatusProcess [name=city_code]').val();
            let marital_id = $('#formFilterStatusProcess [name=marital_id]').val();
            let religion_id = $('#formFilterStatusProcess [name=religion_id]').val();
            let educ_code = $('#formFilterStatusProcess [name=educ_code]').val();
            let major_code = $('#formFilterStatusProcess [name=major_code]').val();
            let str = $('#formFilterStatusProcess [name=str]').val();
            let source_id = $('#formFilterStatusProcess [name=source_id]').val();

            data.branch_id = branch_id ? branch_id.join(',') : null;
            data.department_id = department_id ? department_id.join(',') : null;
            data.division_id = division_id ? division_id.join(',') : null;
            data.vacancy_id = vacancy_id ? vacancy_id.join(',') : null;
            data.apply_status = apply_status ? apply_status.join(',') : null;
            // data.min_age = min_age ? min_age.join(',') : null;
            // data.max_age = max_age ? max_age.join(',') : null;
            data.gender = gender ? gender.join(',') : null;
            data.city_code = city_code ? city_code.join(',') : null;
            data.marital_id = marital_id ? marital_id.join(',') : null;
            data.religion_id = religion_id ? religion_id.join(',') : null;
            data.educ_code = educ_code ? educ_code.join(',') : null;
            data.major_code = major_code ? major_code.join(',') : null;
            data.str = str ? str.join(',') : null;
            data.source_id = source_id ? source_id.join(',') : null;
        },
        "dataSrc": function (json) {
            var data = json.data;

            dataPieChart(chartStatusProcess, data, 'StatusProcess');
            var res_data = $.map(data, (val, i) => {
                return val;
            })

            $('#formFilterStatusProcess').find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            return res_data;
        }
    };
    let callback = function (settings) {
        // $('.total-candidates').html($(table).DataTable().rows().count() + " Candidates");
        // $('#submit-period').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
    };
    let columns = [{
        data: 'desc',
        name: 'desc'
    }, {
        data: 'total',
        name: 'total'
    }, {
        data: 'prosentase',
        name: 'prosentase',
        render: function (data, type, full, meta) {
            return data + '%';
        }
    }];
    let columnDefs = [{
        targets: [1, 2],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-right text-color-main-text line-height-0',
    }, {
        targets: [0],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-color-main-text line-height-0',
    }];
    let initComplete = function () {
        $('#btn_export_pdf_status_process').on('click', function () {
            $('.buttons-pdf-status-proses').click();
        })
        // $('.buttons-excel').hide();
        $('#btn_export_excel_status_process').on('click', function () {
            $('.buttons-excel-status-proses').click();
        })
    };

    let buttons = [{
            extend: 'pdfHtml5',
            exportOptions: {
                columns: ':visible'
            },
            orientation: 'landscape',
            pageSize: 'LEGAL',
            className: 'd-none buttons-pdf-status-proses'
        },
        {
            extend: 'excelHtml5',
            exportOptions: {
                columns: ':visible'
            },
            className: 'd-none buttons-excel-status-proses'
        }
    ];

    let addOptions = {
        rowCallback: function (row, data, index) {
            var total = data.total;
            var prosentase = data.prosentase;

            if (data.desc == "All") {
                $('#total-tableStatusProcess').html(total);
                $('#prosentase-tableStatusProcess').html(prosentase + "%");
                $(row).hide();
            }
        }
    };

    getDataTableStatistik(table, ajax, callback, columns, columnDefs, initComplete, buttons, addOptions);

    // $("#period_report").change(function () {
    //     let val = this.value;

    //     if (val == 'All') {
    //         $('#form-period').hide();
    //         $('#form-period').trigger('reset');
    //         refreshData();
    //     } else {
    //         $('#form-period').show();
    //     }
    // });

    function refreshData() {
        $(table).DataTable().ajax.reload();
    }
};

var getDataStatusFPTK = async function () {
    chartStatusFPTK = new ApexCharts(document.querySelector("#chartStatusFPTK"), optionsDonut)
    chartStatusFPTK.render();
    let table = "#tableStatusFPTK";
    let ajax = {
        type: 'POST',
        url: url_api_mika + '/report/statistic/status-fptk',
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        data: function (data) {
            let branch_id = $('#formFilterStatusFPTK [name=branch_id]').val();
            let department_id = $('#formFilterStatusFPTK [name=department_id]').val();
            let division_id = $('#formFilterStatusFPTK [name=division_id]').val();
            let vacancy_id = $('#formFilterStatusFPTK [name=vacancy_id]').val();
            let apply_status = $('#formFilterStatusFPTK [name=apply_status]').val();
            let min_age = $('#formFilterStatusFPTK [name=min_age]').val();
            let max_age = $('#formFilterStatusFPTK [name=max_age]').val();
            let gender = $('#formFilterStatusFPTK [name=gender]').val();
            let city_code = $('#formFilterStatusFPTK [name=city_code]').val();
            let marital_id = $('#formFilterStatusFPTK [name=marital_id]').val();
            let religion_id = $('#formFilterStatusFPTK [name=religion_id]').val();
            let educ_code = $('#formFilterStatusFPTK [name=educ_code]').val();
            let major_code = $('#formFilterStatusFPTK [name=major_code]').val();
            let str = $('#formFilterStatusFPTK [name=str]').val();
            let source_id = $('#formFilterStatusFPTK [name=source_id]').val();

            data.branch_id = branch_id ? branch_id.join(',') : null;
            data.department_id = department_id ? department_id.join(',') : null;
            data.division_id = division_id ? division_id.join(',') : null;
            data.vacancy_id = vacancy_id ? vacancy_id.join(',') : null;
            data.apply_status = apply_status ? apply_status.join(',') : null;
            // data.min_age = min_age ? min_age.join(',') : null;
            // data.max_age = max_age ? max_age.join(',') : null;
            data.gender = gender ? gender.join(',') : null;
            data.city_code = city_code ? city_code.join(',') : null;
            data.marital_id = marital_id ? marital_id.join(',') : null;
            data.religion_id = religion_id ? religion_id.join(',') : null;
            data.educ_code = educ_code ? educ_code.join(',') : null;
            data.major_code = major_code ? major_code.join(',') : null;
            data.str = str ? str.join(',') : null;
            data.source_id = source_id ? source_id.join(',') : null;
        },
        "dataSrc": function (json) {
            var data = json.data;

            dataPieChart(chartStatusFPTK, data, 'StatusFPTK');
            var res_data = $.map(data, (val, i) => {
                return val;
            })

            $('#formFilterStatusFPTK').find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            return res_data;
        }
    };
    let callback = function (settings) {
        // $('.total-candidates').html($(table).DataTable().rows().count() + " Candidates");
        // $('#submit-period').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
    };
    let columns = [{
        data: 'desc',
        name: 'desc'
    }, {
        data: 'total',
        name: 'total'
    }, {
        data: 'prosentase',
        name: 'prosentase',
        render: function (data, type, full, meta) {
            return data + '%';
        }
    }];
    let columnDefs = [{
        targets: [1, 2],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-right text-color-main-text line-height-0',
    }, {
        targets: [0],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-color-main-text line-height-0',
    }];
    let initComplete = function () {
        $('#btn_export_pdf_status_fptk').on('click', function () {
            $('.buttons-pdf-status-fptk').click();
        })
        // $('.buttons-excel').hide();
        $('#btn_export_excel_status_fptk').on('click', function () {
            $('.buttons-excel-status-fptk').click();
        })
    };

    let buttons = [{
            extend: 'pdfHtml5',
            exportOptions: {
                columns: ':visible'
            },
            orientation: 'landscape',
            pageSize: 'LEGAL',
            className: 'd-none buttons-pdf-status-fptk'
        },
        {
            extend: 'excelHtml5',
            exportOptions: {
                columns: ':visible'
            },
            className: 'd-none buttons-excel-status-fptk'
        }
    ];

    let addOptions = {
        rowCallback: function (row, data, index) {
            var total = data.total;
            var prosentase = data.prosentase;

            if (data.desc == "All") {
                $('#total-tableStatusFPTK').html(total);
                $('#prosentase-tableStatusFPTK').html(prosentase + "%");
                $(row).hide();
            }
        }
    };

    getDataTableStatistik(table, ajax, callback, columns, columnDefs, initComplete, buttons, addOptions);

    // $("#period_report").change(function () {
    //     let val = this.value;

    //     if (val == 'All') {
    //         $('#form-period').hide();
    //         $('#form-period').trigger('reset');
    //         refreshData();
    //     } else {
    //         $('#form-period').show();
    //     }
    // });

    function refreshData() {
        $(table).DataTable().ajax.reload();

    }
};

var getDataProvince = async function () {
    chartProvince = new ApexCharts(document.querySelector("#chartProvince"), optionsDonut)
    chartProvince.render();
    let table = "#tableProvince";
    let ajax = {
        type: 'POST',
        url: url_api_mika + '/report/statistic/province',
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        data: function (data) {
            let branch_id = $('#formFilterProvince [name=branch_id]').val();
            let department_id = $('#formFilterProvince [name=department_id]').val();
            let division_id = $('#formFilterProvince [name=division_id]').val();
            let vacancy_id = $('#formFilterProvince [name=vacancy_id]').val();
            let apply_status = $('#formFilterProvince [name=apply_status]').val();
            let min_age = $('#formFilterProvince [name=min_age]').val();
            let max_age = $('#formFilterProvince [name=max_age]').val();
            let gender = $('#formFilterProvince [name=gender]').val();
            let city_code = $('#formFilterProvince [name=city_code]').val();
            let marital_id = $('#formFilterProvince [name=marital_id]').val();
            let religion_id = $('#formFilterProvince [name=religion_id]').val();
            let educ_code = $('#formFilterProvince [name=educ_code]').val();
            let major_code = $('#formFilterProvince [name=major_code]').val();
            let str = $('#formFilterProvince [name=str]').val();
            let source_id = $('#formFilterProvince [name=source_id]').val();

            data.branch_id = branch_id ? branch_id.join(',') : null;
            data.department_id = department_id ? department_id.join(',') : null;
            data.division_id = division_id ? division_id.join(',') : null;
            data.vacancy_id = vacancy_id ? vacancy_id.join(',') : null;
            data.apply_status = apply_status ? apply_status.join(',') : null;
            // data.min_age = min_age ? min_age.join(',') : null;
            // data.max_age = max_age ? max_age.join(',') : null;
            data.gender = gender ? gender.join(',') : null;
            data.city_code = city_code ? city_code.join(',') : null;
            data.marital_id = marital_id ? marital_id.join(',') : null;
            data.religion_id = religion_id ? religion_id.join(',') : null;
            data.educ_code = educ_code ? educ_code.join(',') : null;
            data.major_code = major_code ? major_code.join(',') : null;
            data.str = str ? str.join(',') : null;
            data.source_id = source_id ? source_id.join(',') : null;
        },
        "dataSrc": function (json) {
            var data = json.data;

            dataPieChart(chartProvince, data, 'Province');
            var res_data = $.map(data, (val, i) => {
                return val;
            })

            $('#formFilterProvince').find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            return res_data;
        }
    };
    let callback = function (settings) {
        // $('.total-candidates').html($(table).DataTable().rows().count() + " Candidates");
        // $('#submit-period').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
    };
    let columns = [{
        data: 'desc',
        name: 'desc'
    }, {
        data: 'total',
        name: 'total'
    }, {
        data: 'prosentase',
        name: 'prosentase',
        render: function (data, type, full, meta) {
            return data + '%';
        }
    }];
    let columnDefs = [{
        targets: [1, 2],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-right text-color-main-text line-height-0',
    }, {
        targets: [0],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-color-main-text line-height-0',
    }];
    let initComplete = function () {
        $('#btn_export_pdf_province').on('click', function () {
            $('.buttons-pdf-province').click();
        })
        // $('.buttons-excel').hide();
        $('#btn_export_excel_province').on('click', function () {
            $('.buttons-excel-province').click();
        })
    };

    let buttons = [{
            extend: 'pdfHtml5',
            exportOptions: {
                columns: ':visible'
            },
            orientation: 'landscape',
            pageSize: 'LEGAL',
            className: 'd-none buttons-pdf-province'
        },
        {
            extend: 'excelHtml5',
            exportOptions: {
                columns: ':visible'
            },
            className: 'd-none buttons-excel-province'
        }
    ];

    let addOptions = {
        rowCallback: function (row, data, index) {
            var total = data.total;
            var prosentase = data.prosentase;

            if (data.desc == "All") {
                $('#total-tableProvince').html(total);
                $('#prosentase-tableProvince').html(prosentase + "%");
                $(row).hide();
            }
        }
    };

    getDataTableStatistik(table, ajax, callback, columns, columnDefs, initComplete, buttons, addOptions);

    // $("#period_report").change(function () {
    //     let val = this.value;

    //     if (val == 'All') {
    //         $('#form-period').hide();
    //         $('#form-period').trigger('reset');
    //         refreshData();
    //     } else {
    //         $('#form-period').show();
    //     }
    // });

    function refreshData() {
        $(table).DataTable().ajax.reload();

    }
};

var getDataCity = async function () {
    chartCity = new ApexCharts(document.querySelector("#chartCity"), optionsDonut)
    chartCity.render();
    let table = "#tableCity";
    let ajax = {
        type: 'POST',
        url: url_api_mika + '/report/statistic/city',
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        data: function (data) {
            let branch_id = $('#formFilterCity [name=branch_id]').val();
            let department_id = $('#formFilterCity [name=department_id]').val();
            let division_id = $('#formFilterCity [name=division_id]').val();
            let vacancy_id = $('#formFilterCity [name=vacancy_id]').val();
            let apply_status = $('#formFilterCity [name=apply_status]').val();
            let min_age = $('#formFilterCity [name=min_age]').val();
            let max_age = $('#formFilterCity [name=max_age]').val();
            let gender = $('#formFilterCity [name=gender]').val();
            let city_code = $('#formFilterCity [name=city_code]').val();
            let marital_id = $('#formFilterCity [name=marital_id]').val();
            let religion_id = $('#formFilterCity [name=religion_id]').val();
            let educ_code = $('#formFilterCity [name=educ_code]').val();
            let major_code = $('#formFilterCity [name=major_code]').val();
            let str = $('#formFilterCity [name=str]').val();
            let source_id = $('#formFilterCity [name=source_id]').val();

            data.branch_id = branch_id ? branch_id.join(',') : null;
            data.department_id = department_id ? department_id.join(',') : null;
            data.division_id = division_id ? division_id.join(',') : null;
            data.vacancy_id = vacancy_id ? vacancy_id.join(',') : null;
            data.apply_status = apply_status ? apply_status.join(',') : null;
            // data.min_age = min_age ? min_age.join(',') : null;
            // data.max_age = max_age ? max_age.join(',') : null;
            data.gender = gender ? gender.join(',') : null;
            data.city_code = city_code ? city_code.join(',') : null;
            data.marital_id = marital_id ? marital_id.join(',') : null;
            data.religion_id = religion_id ? religion_id.join(',') : null;
            data.educ_code = educ_code ? educ_code.join(',') : null;
            data.major_code = major_code ? major_code.join(',') : null;
            data.str = str ? str.join(',') : null;
            data.source_id = source_id ? source_id.join(',') : null;
        },
        "dataSrc": function (json) {
            var data = json.data;

            dataPieChart(chartCity, data, 'City');
            var res_data = $.map(data, (val, i) => {
                return val;
            })

            $('#formFilterCity').find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            return res_data;
        }
    };
    let callback = function (settings) {
        // $('.total-candidates').html($(table).DataTable().rows().count() + " Candidates");
        // $('#submit-period').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
    };
    let columns = [{
        data: 'desc',
        name: 'desc'
    }, {
        data: 'total',
        name: 'total'
    }, {
        data: 'prosentase',
        name: 'prosentase',
        render: function (data, type, full, meta) {
            return data + '%';
        }
    }];
    let columnDefs = [{
        targets: [1, 2],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-right text-color-main-text line-height-0',
    }, {
        targets: [0],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-color-main-text line-height-0',
    }];
    let initComplete = function () {
        $('#btn_export_pdf_city').on('click', function () {
            $('.buttons-pdf-city').click();
        })
        // $('.buttons-excel').hide();
        $('#btn_export_excel_city').on('click', function () {
            $('.buttons-excel-city').click();
        })
    };

    let buttons = [{
            extend: 'pdfHtml5',
            exportOptions: {
                columns: ':visible'
            },
            orientation: 'landscape',
            pageSize: 'LEGAL',
            className: 'd-none buttons-pdf-city'
        },
        {
            extend: 'excelHtml5',
            exportOptions: {
                columns: ':visible'
            },
            className: 'd-none buttons-excel-city'
        }
    ];

    let addOptions = {
        rowCallback: function (row, data, index) {
            var total = data.total;
            var prosentase = data.prosentase;

            if (data.desc == "All") {
                $('#total-tableCity').html(total);
                $('#prosentase-tableCity').html(prosentase + "%");
                $(row).hide();
            }
        }
    };

    getDataTableStatistik(table, ajax, callback, columns, columnDefs, initComplete, buttons, addOptions);

    // $("#period_report").change(function () {
    //     let val = this.value;

    //     if (val == 'All') {
    //         $('#form-period').hide();
    //         $('#form-period').trigger('reset');
    //         refreshData();
    //     } else {
    //         $('#form-period').show();
    //     }
    // });

    function refreshData() {
        $(table).DataTable().ajax.reload();

    }
};

var getDataGender = async function () {
    chartGender = new ApexCharts(document.querySelector("#chartGender"), optionsDonut)
    chartGender.render();
    let table = "#tableGender";
    let ajax = {
        type: 'POST',
        url: url_api_mika + '/report/statistic/gender',
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        data: function (data) {
            let branch_id = $('#formFilterGender [name=branch_id]').val();
            let department_id = $('#formFilterGender [name=department_id]').val();
            let division_id = $('#formFilterGender [name=division_id]').val();
            let vacancy_id = $('#formFilterGender [name=vacancy_id]').val();
            let apply_status = $('#formFilterGender [name=apply_status]').val();
            let min_age = $('#formFilterGender [name=min_age]').val();
            let max_age = $('#formFilterGender [name=max_age]').val();
            let gender = $('#formFilterGender [name=gender]').val();
            let city_code = $('#formFilterGender [name=city_code]').val();
            let marital_id = $('#formFilterGender [name=marital_id]').val();
            let religion_id = $('#formFilterGender [name=religion_id]').val();
            let educ_code = $('#formFilterGender [name=educ_code]').val();
            let major_code = $('#formFilterGender [name=major_code]').val();
            let str = $('#formFilterGender [name=str]').val();
            let source_id = $('#formFilterGender [name=source_id]').val();

            data.branch_id = branch_id ? branch_id.join(',') : null;
            data.department_id = department_id ? department_id.join(',') : null;
            data.division_id = division_id ? division_id.join(',') : null;
            data.vacancy_id = vacancy_id ? vacancy_id.join(',') : null;
            data.apply_status = apply_status ? apply_status.join(',') : null;
            // data.min_age = min_age ? min_age.join(',') : null;
            // data.max_age = max_age ? max_age.join(',') : null;
            data.gender = gender ? gender.join(',') : null;
            data.city_code = city_code ? city_code.join(',') : null;
            data.marital_id = marital_id ? marital_id.join(',') : null;
            data.religion_id = religion_id ? religion_id.join(',') : null;
            data.educ_code = educ_code ? educ_code.join(',') : null;
            data.major_code = major_code ? major_code.join(',') : null;
            data.str = str ? str.join(',') : null;
            data.source_id = source_id ? source_id.join(',') : null;
        },
        "dataSrc": function (json) {
            var data = json.data;

            dataPieChart(chartGender, data, 'Gender');
            var res_data = $.map(data, (val, i) => {
                return val;
            })

            $('#formFilterGender').find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            return res_data;
        }
    };
    let callback = function (settings) {
        // $('.total-candidates').html($(table).DataTable().rows().count() + " Candidates");
        // $('#submit-period').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
    };
    let columns = [{
        data: 'desc',
        name: 'desc'
    }, {
        data: 'total',
        name: 'total'
    }, {
        data: 'prosentase',
        name: 'prosentase',
        render: function (data, type, full, meta) {
            return data + '%';
        }
    }];
    let columnDefs = [{
        targets: [1, 2],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-right text-color-main-text line-height-0',
    }, {
        targets: [0],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-color-main-text line-height-0',
    }];
    let initComplete = function () {
        $('#btn_export_pdf_gender').on('click', function () {
            $('.buttons-pdf-gender').click();
        })
        // $('.buttons-excel').hide();
        $('#btn_export_excel_gender').on('click', function () {
            $('.buttons-excel-gender').click();
        })
    };

    let buttons = [{
            extend: 'pdfHtml5',
            exportOptions: {
                columns: ':visible'
            },
            orientation: 'landscape',
            pageSize: 'LEGAL',
            className: 'd-none buttons-pdf-gender'
        },
        {
            extend: 'excelHtml5',
            exportOptions: {
                columns: ':visible'
            },
            className: 'd-none buttons-excel-gender'
        }
    ];

    let addOptions = {
        rowCallback: function (row, data, index) {
            var total = data.total;
            var prosentase = data.prosentase;

            if (data.desc == "All") {
                $('#total-tableGender').html(total);
                $('#prosentase-tableGender').html(prosentase + "%");
                $(row).hide();
            }
        }
    };

    getDataTableStatistik(table, ajax, callback, columns, columnDefs, initComplete, buttons, addOptions);

    // $("#period_report").change(function () {
    //     let val = this.value;

    //     if (val == 'All') {
    //         $('#form-period').hide();
    //         $('#form-period').trigger('reset');
    //         refreshData();
    //     } else {
    //         $('#form-period').show();
    //     }
    // });

    function refreshData() {
        $(table).DataTable().ajax.reload();

    }
};

var getDataMarital = async function () {
    chartMarital = new ApexCharts(document.querySelector("#chartMarital"), optionsDonut)
    chartMarital.render();
    let table = "#tableMarital";
    let ajax = {
        type: 'POST',
        url: url_api_mika + '/report/statistic/marital',
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        data: function (data) {
            let branch_id = $('#formFilterMarital [name=branch_id]').val();
            let department_id = $('#formFilterMarital [name=department_id]').val();
            let division_id = $('#formFilterMarital [name=division_id]').val();
            let vacancy_id = $('#formFilterMarital [name=vacancy_id]').val();
            let apply_status = $('#formFilterMarital [name=apply_status]').val();
            let min_age = $('#formFilterMarital [name=min_age]').val();
            let max_age = $('#formFilterMarital [name=max_age]').val();
            let gender = $('#formFilterMarital [name=gender]').val();
            let city_code = $('#formFilterMarital [name=city_code]').val();
            let marital_id = $('#formFilterMarital [name=marital_id]').val();
            let religion_id = $('#formFilterMarital [name=religion_id]').val();
            let educ_code = $('#formFilterMarital [name=educ_code]').val();
            let major_code = $('#formFilterMarital [name=major_code]').val();
            let str = $('#formFilterMarital [name=str]').val();
            let source_id = $('#formFilterMarital [name=source_id]').val();

            data.branch_id = branch_id ? branch_id.join(',') : null;
            data.department_id = department_id ? department_id.join(',') : null;
            data.division_id = division_id ? division_id.join(',') : null;
            data.vacancy_id = vacancy_id ? vacancy_id.join(',') : null;
            data.apply_status = apply_status ? apply_status.join(',') : null;
            // data.min_age = min_age ? min_age.join(',') : null;
            // data.max_age = max_age ? max_age.join(',') : null;
            data.gender = gender ? gender.join(',') : null;
            data.city_code = city_code ? city_code.join(',') : null;
            data.marital_id = marital_id ? marital_id.join(',') : null;
            data.religion_id = religion_id ? religion_id.join(',') : null;
            data.educ_code = educ_code ? educ_code.join(',') : null;
            data.major_code = major_code ? major_code.join(',') : null;
            data.str = str ? str.join(',') : null;
            data.source_id = source_id ? source_id.join(',') : null;
        },
        "dataSrc": function (json) {
            var data = json.data;

            dataPieChart(chartMarital, data, 'Marital');
            var res_data = $.map(data, (val, i) => {
                return val;
            })

            $('#formFilterMarital').find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            return res_data;
        }
    };
    let callback = function (settings) {
        // $('.total-candidates').html($(table).DataTable().rows().count() + " Candidates");
        // $('#submit-period').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
    };
    let columns = [{
        data: 'desc',
        name: 'desc'
    }, {
        data: 'total',
        name: 'total'
    }, {
        data: 'prosentase',
        name: 'prosentase',
        render: function (data, type, full, meta) {
            return data + '%';
        }
    }];
    let columnDefs = [{
        targets: [1, 2],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-right text-color-main-text line-height-0',
    }, {
        targets: [0],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-color-main-text line-height-0',
    }];
    let initComplete = function () {
        $('#btn_export_pdf_marital').on('click', function () {
            $('.buttons-pdf-marital').click();
        })
        // $('.buttons-excel').hide();
        $('#btn_export_excel_marital').on('click', function () {
            $('.buttons-excel-marital').click();
        })
    };

    let buttons = [{
            extend: 'pdfHtml5',
            exportOptions: {
                columns: ':visible'
            },
            orientation: 'landscape',
            pageSize: 'LEGAL',
            className: 'd-none buttons-pdf-marital'
        },
        {
            extend: 'excelHtml5',
            exportOptions: {
                columns: ':visible'
            },
            className: 'd-none buttons-excel-marital'
        }
    ];

    let addOptions = {
        rowCallback: function (row, data, index) {
            var total = data.total;
            var prosentase = data.prosentase;

            if (data.desc == "All") {
                $('#total-tableMarital').html(total);
                $('#prosentase-tableMarital').html(prosentase + "%");
                $(row).hide();
            }
        }
    };

    getDataTableStatistik(table, ajax, callback, columns, columnDefs, initComplete, buttons, addOptions);

    // $("#period_report").change(function () {
    //     let val = this.value;

    //     if (val == 'All') {
    //         $('#form-period').hide();
    //         $('#form-period').trigger('reset');
    //         refreshData();
    //     } else {
    //         $('#form-period').show();
    //     }
    // });

    function refreshData() {
        $(table).DataTable().ajax.reload();
    }
};

var getDataEduc = async function () {
    chartEduc = new ApexCharts(document.querySelector("#chartEduc"), optionsDonut)
    chartEduc.render();
    let table = "#tableEduc";
    let ajax = {
        type: 'POST',
        url: url_api_mika + '/report/statistic/educ',
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        data: function (data) {
            let branch_id = $('#formFilterEduc [name=branch_id]').val();
            let department_id = $('#formFilterEduc [name=department_id]').val();
            let division_id = $('#formFilterEduc [name=division_id]').val();
            let vacancy_id = $('#formFilterEduc [name=vacancy_id]').val();
            let apply_status = $('#formFilterEduc [name=apply_status]').val();
            let min_age = $('#formFilterEduc [name=min_age]').val();
            let max_age = $('#formFilterEduc [name=max_age]').val();
            let gender = $('#formFilterEduc [name=gender]').val();
            let city_code = $('#formFilterEduc [name=city_code]').val();
            let marital_id = $('#formFilterEduc [name=marital_id]').val();
            let religion_id = $('#formFilterEduc [name=religion_id]').val();
            let educ_code = $('#formFilterEduc [name=educ_code]').val();
            let major_code = $('#formFilterEduc [name=major_code]').val();
            let str = $('#formFilterEduc [name=str]').val();
            let source_id = $('#formFilterEduc [name=source_id]').val();

            data.branch_id = branch_id ? branch_id.join(',') : null;
            data.department_id = department_id ? department_id.join(',') : null;
            data.division_id = division_id ? division_id.join(',') : null;
            data.vacancy_id = vacancy_id ? vacancy_id.join(',') : null;
            data.apply_status = apply_status ? apply_status.join(',') : null;
            // data.min_age = min_age ? min_age.join(',') : null;
            // data.max_age = max_age ? max_age.join(',') : null;
            data.gender = gender ? gender.join(',') : null;
            data.city_code = city_code ? city_code.join(',') : null;
            data.marital_id = marital_id ? marital_id.join(',') : null;
            data.religion_id = religion_id ? religion_id.join(',') : null;
            data.educ_code = educ_code ? educ_code.join(',') : null;
            data.major_code = major_code ? major_code.join(',') : null;
            data.str = str ? str.join(',') : null;
            data.source_id = source_id ? source_id.join(',') : null;
        },
        "dataSrc": function (json) {
            var data = json.data;

            dataPieChart(chartEduc, data, 'Educ');
            var res_data = $.map(data, (val, i) => {
                return val;
            })

            $('#formFilterEduc').find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            return res_data;
        }
    };
    let callback = function (settings) {
        // $('.total-candidates').html($(table).DataTable().rows().count() + " Candidates");
        // $('#submit-period').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
    };
    let columns = [{
        data: 'desc',
        name: 'desc'
    }, {
        data: 'total',
        name: 'total'
    }, {
        data: 'prosentase',
        name: 'prosentase',
        render: function (data, type, full, meta) {
            return data + '%';
        }
    }];
    let columnDefs = [{
        targets: [1, 2],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-right text-color-main-text line-height-0',
    }, {
        targets: [0],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-color-main-text line-height-0',
    }];
    let initComplete = function () {
        $('#btn_export_pdf_educ').on('click', function () {
            $('.buttons-pdf-educ').click();
        })
        // $('.buttons-excel').hide();
        $('#btn_export_excel_educ').on('click', function () {
            $('.buttons-excel-educ').click();
        })
    };

    let buttons = [{
            extend: 'pdfHtml5',
            exportOptions: {
                columns: ':visible'
            },
            orientation: 'landscape',
            pageSize: 'LEGAL',
            className: 'd-none buttons-pdf-educ'
        },
        {
            extend: 'excelHtml5',
            exportOptions: {
                columns: ':visible'
            },
            className: 'd-none buttons-excel-educ'
        }
    ];

    let addOptions = {
        rowCallback: function (row, data, index) {
            var total = data.total;
            var prosentase = data.prosentase;

            if (data.desc == "All") {
                $('#total-tableEduc').html(total);
                $('#prosentase-tableEduc').html(prosentase + "%");
                $(row).hide();
            }
        }
    };

    getDataTableStatistik(table, ajax, callback, columns, columnDefs, initComplete, buttons, addOptions);

    // $("#period_report").change(function () {
    //     let val = this.value;

    //     if (val == 'All') {
    //         $('#form-period').hide();
    //         $('#form-period').trigger('reset');
    //         refreshData();
    //     } else {
    //         $('#form-period').show();
    //     }
    // });

    function refreshData() {
        $(table).DataTable().ajax.reload();
    }
};

var getDataReligion = async function () {
    chartReligion = new ApexCharts(document.querySelector("#chartReligion"), optionsDonut)
    chartReligion.render();
    let table = "#tableReligion";
    let ajax = {
        type: 'POST',
        url: url_api_mika + '/report/statistic/religion',
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        data: function (data) {
            let branch_id = $('#formFilterReligion [name=branch_id]').val();
            let department_id = $('#formFilterReligion [name=department_id]').val();
            let division_id = $('#formFilterReligion [name=division_id]').val();
            let vacancy_id = $('#formFilterReligion [name=vacancy_id]').val();
            let apply_status = $('#formFilterReligion [name=apply_status]').val();
            let min_age = $('#formFilterReligion [name=min_age]').val();
            let max_age = $('#formFilterReligion [name=max_age]').val();
            let gender = $('#formFilterReligion [name=gender]').val();
            let city_code = $('#formFilterReligion [name=city_code]').val();
            let marital_id = $('#formFilterReligion [name=marital_id]').val();
            let religion_id = $('#formFilterReligion [name=religion_id]').val();
            let educ_code = $('#formFilterReligion [name=educ_code]').val();
            let major_code = $('#formFilterReligion [name=major_code]').val();
            let str = $('#formFilterReligion [name=str]').val();
            let source_id = $('#formFilterReligion [name=source_id]').val();

            data.branch_id = branch_id ? branch_id.join(',') : null;
            data.department_id = department_id ? department_id.join(',') : null;
            data.division_id = division_id ? division_id.join(',') : null;
            data.vacancy_id = vacancy_id ? vacancy_id.join(',') : null;
            data.apply_status = apply_status ? apply_status.join(',') : null;
            // data.min_age = min_age ? min_age.join(',') : null;
            // data.max_age = max_age ? max_age.join(',') : null;
            data.gender = gender ? gender.join(',') : null;
            data.city_code = city_code ? city_code.join(',') : null;
            data.marital_id = marital_id ? marital_id.join(',') : null;
            data.religion_id = religion_id ? religion_id.join(',') : null;
            data.educ_code = educ_code ? educ_code.join(',') : null;
            data.major_code = major_code ? major_code.join(',') : null;
            data.str = str ? str.join(',') : null;
            data.source_id = source_id ? source_id.join(',') : null;
        },
        "dataSrc": function (json) {
            var data = json.data;

            dataPieChart(chartReligion, data, 'Religion');
            var res_data = $.map(data, (val, i) => {
                return val;
            })

            $('#formFilterReligion').find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            return res_data;
        }
    };
    let callback = function (settings) {
        // $('.total-candidates').html($(table).DataTable().rows().count() + " Candidates");
        // $('#submit-period').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
    };
    let columns = [{
        data: 'desc',
        name: 'desc'
    }, {
        data: 'total',
        name: 'total'
    }, {
        data: 'prosentase',
        name: 'prosentase',
        render: function (data, type, full, meta) {
            return data + '%';
        }
    }];
    let columnDefs = [{
        targets: [1, 2],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-right text-color-main-text line-height-0',
    }, {
        targets: [0],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-color-main-text line-height-0',
    }];
    let initComplete = function () {
        $('#btn_export_pdf_religion').on('click', function () {
            $('.buttons-pdf-religion').click();
        })
        // $('.buttons-excel').hide();
        $('#btn_export_excel_religion').on('click', function () {
            $('.buttons-excel-religion').click();
        })
    };

    let buttons = [{
            extend: 'pdfHtml5',
            exportOptions: {
                columns: ':visible'
            },
            orientation: 'landscape',
            pageSize: 'LEGAL',
            className: 'd-none buttons-pdf-religion'
        },
        {
            extend: 'excelHtml5',
            exportOptions: {
                columns: ':visible'
            },
            className: 'd-none buttons-excel-religion'
        }
    ];

    let addOptions = {
        rowCallback: function (row, data, index) {
            var total = data.total;
            var prosentase = data.prosentase;

            if (data.desc == "All") {
                $('#total-tableReligion').html(total);
                $('#prosentase-tableReligion').html(prosentase + "%");
                $(row).hide();
            }
        }
    };

    getDataTableStatistik(table, ajax, callback, columns, columnDefs, initComplete, buttons, addOptions);

    // $("#period_report").change(function () {
    //     let val = this.value;

    //     if (val == 'All') {
    //         $('#form-period').hide();
    //         $('#form-period').trigger('reset');
    //         refreshData();
    //     } else {
    //         $('#form-period').show();
    //     }
    // });

    function refreshData() {
        $(table).DataTable().ajax.reload();
    }
};

var getDataInstitution = async function () {
    chartInstitution = new ApexCharts(document.querySelector("#chartInstitution"), optionsDonut)
    chartInstitution.render();
    let table = "#tableInstitution";
    let ajax = {
        type: 'POST',
        url: url_api_mika + '/report/statistic/institution',
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        data: function (data) {
            let branch_id = $('#formFilterInstitution [name=branch_id]').val();
            let department_id = $('#formFilterInstitution [name=department_id]').val();
            let division_id = $('#formFilterInstitution [name=division_id]').val();
            let vacancy_id = $('#formFilterInstitution [name=vacancy_id]').val();
            let apply_status = $('#formFilterInstitution [name=apply_status]').val();
            let min_age = $('#formFilterInstitution [name=min_age]').val();
            let max_age = $('#formFilterInstitution [name=max_age]').val();
            let gender = $('#formFilterInstitution [name=gender]').val();
            let city_code = $('#formFilterInstitution [name=city_code]').val();
            let marital_id = $('#formFilterInstitution [name=marital_id]').val();
            let religion_id = $('#formFilterInstitution [name=religion_id]').val();
            let educ_code = $('#formFilterInstitution [name=educ_code]').val();
            let major_code = $('#formFilterInstitution [name=major_code]').val();
            let str = $('#formFilterInstitution [name=str]').val();
            let source_id = $('#formFilterInstitution [name=source_id]').val();

            data.branch_id = branch_id ? branch_id.join(',') : null;
            data.department_id = department_id ? department_id.join(',') : null;
            data.division_id = division_id ? division_id.join(',') : null;
            data.vacancy_id = vacancy_id ? vacancy_id.join(',') : null;
            data.apply_status = apply_status ? apply_status.join(',') : null;
            // data.min_age = min_age ? min_age.join(',') : null;
            // data.max_age = max_age ? max_age.join(',') : null;
            data.gender = gender ? gender.join(',') : null;
            data.city_code = city_code ? city_code.join(',') : null;
            data.marital_id = marital_id ? marital_id.join(',') : null;
            data.religion_id = religion_id ? religion_id.join(',') : null;
            data.educ_code = educ_code ? educ_code.join(',') : null;
            data.major_code = major_code ? major_code.join(',') : null;
            data.str = str ? str.join(',') : null;
            data.source_id = source_id ? source_id.join(',') : null;
        },
        "dataSrc": function (json) {
            var data = json.data;

            dataPieChart(chartInstitution, data, 'Institution');
            var res_data = $.map(data, (val, i) => {
                return val;
            })

            $('#formFilterInstitution').find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            return res_data;
        }
    };
    let callback = function (settings) {
        // $('.total-candidates').html($(table).DataTable().rows().count() + " Candidates");
        // $('#submit-period').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
    };
    let columns = [{
        data: 'desc',
        name: 'desc'
    }, {
        data: 'total',
        name: 'total'
    }, {
        data: 'prosentase',
        name: 'prosentase',
        render: function (data, type, full, meta) {
            return data + '%';
        }
    }];
    let columnDefs = [{
        targets: [1, 2],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-right text-color-main-text line-height-0',
    }, {
        targets: [0],
        defaultContent: "-",
        orderable: true,
        searchable: true,
        className: 'align-middle text-color-main-text line-height-0',
    }];
    let initComplete = function () {
        $('#btn_export_pdf_institution').on('click', function () {
            $('.buttons-pdf-institution').click();
        })
        // $('.buttons-excel').hide();
        $('#btn_export_excel_institution').on('click', function () {
            $('.buttons-excel-institution').click();
        })
    };

    let buttons = [{
            extend: 'pdfHtml5',
            exportOptions: {
                columns: ':visible'
            },
            orientation: 'landscape',
            pageSize: 'LEGAL',
            className: 'd-none buttons-pdf-institution'
        },
        {
            extend: 'excelHtml5',
            exportOptions: {
                columns: ':visible'
            },
            className: 'd-none buttons-excel-institution'
        }
    ];

    let addOptions = {
        rowCallback: function (row, data, index) {
            var total = data.total;
            var prosentase = data.prosentase;

            if (data.desc == "All") {
                $('#total-tableInstitution').html(total);
                $('#prosentase-tableInstitution').html(prosentase + "%");
                $(row).hide();
            }
        }
    };

    getDataTableStatistik(table, ajax, callback, columns, columnDefs, initComplete, buttons, addOptions);

    // $("#period_report").change(function () {
    //     let val = this.value;

    //     if (val == 'All') {
    //         $('#form-period').hide();
    //         $('#form-period').trigger('reset');
    //         refreshData();
    //     } else {
    //         $('#form-period').show();
    //     }
    // });

    function refreshData() {
        $(table).DataTable().ajax.reload();
    }
};

$(document).ready(function () {
    pageTools(url_media_lokal + '/analytics', [
        [url_media_lokal, 'Dashboard'],
        [url_media_lokal + '/analytics', 'Report'],
        ['#', 'Statistik Candidate'],
    ]);

    getDataApplicant();
    getDataStatusApplicant();
    getDataStatusProcess();
    getDataStatusFPTK();
    getDataProvince();
    getDataCity();
    getDataGender();
    getDataMarital();
    getDataEduc();
    getDataReligion();
    getDataInstitution();
    formFilters();
    getMaster();
});

function refreshData(table) {
    $('#' + table).DataTable().ajax.reload();
}

function resetFormFilter(name) {
    $('#formFilter' + name).trigger('reset');
    $('#formFilter' + name + ' .selectpicker').selectpicker('deselectAll');
}

function formFilters() {
    reportNames.forEach(filter_name => {
        $('#formFilter' + filter_name).validate({
            ignore: [],
            rules: {},
            messages: {},
            errorPlacement: function (error, element) {
                var el = $(element).closest('.form-group');
                var err_el = `<span class="form-text font-size-content-caption text-color-primary-red mb-0">${error.html()}</span>`

                if (el.find('.form-text').length > 0) {
                    el.find('.form-text').html(error.html());
                } else {
                    el.append(err_el);
                }
            },
            success: function (label, element) {
                $(element).closest('.form-group').find('.form-text').remove();
            },
            submitHandler: function (form, event) {
                event.preventDefault();

                $(form).find('[type=submit]').addClass('spinner spinner-white spinner-right').attr('disabled', true);

                switch (filter_name) {
                    case 'Applicant':
                        removeDataPieChart(chartApplicant);
                        break;
                    case 'StatusApplicant':
                        removeDataPieChart(chartStatusApplicant);
                        break;
                    case 'StatusProcess':
                        removeDataPieChart(chartStatusProcess);
                        break;
                    case 'StatusFPTK':
                        removeDataPieChart(chartStatusFPTK);
                        break;
                    case 'Province':
                        removeDataPieChart(chartProvince);
                        break;
                    case 'City':
                        removeDataPieChart(chartCity);
                        break;
                    case 'Gender':
                        removeDataPieChart(chartGender);
                        break;
                    case 'Marital':
                        removeDataPieChart(chartMarital);
                        break;
                    case 'Educ':
                        removeDataPieChart(chartEduc);
                        break;
                    case 'Religion':
                        removeDataPieChart(chartReligion);
                        break;
                    case 'Institution':
                        removeDataPieChart(chartInstitution);
                        break;
                    default:
                        break;
                }

                refreshData('table' + filter_name);
                $('#modalFilter' + filter_name).modal('toggle');
            }
        });
    });

}
