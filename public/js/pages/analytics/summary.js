"use strict";

var cat, cnh, ce, ca, cg = null;
var url, data, xaxis     = null;
var applicants           = '#6952E0',
    qualified            = '#8B7FE8',
    offered              = '#FD71EF',
    hired                = '#68D8EE',
    rejected             = '#B7DAFC';
var color                = ['#E4007E','#050774','#0A84FF','#64D1FE','#6952E0','#8A7FE8','#B4D7FB','#B2B2B2'];
var year_now             = parseInt(new Date().getFullYear());
var KTApexCharts         = function() {
    var app_trends = function() {
        var options = {
            series: [],
            chart: {
                type: 'bar',
                height: 350,
                stacked: true,
                toolbar: {
                    show: false
                },
                dropShadow: {
                    enabled: true,
                    enabledOnSeries: false,
                    top: 0,
                    left: 0,
                    blur: 3,
                    opacity: 0.15
                }
            },
            dataLabels: {
                enabled: false
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    // startingShape: 'rounded',
                    // endingShape: 'rounded',
                    // borderRadius: 5,
                    columnWidth: '30%',
                    dataLabels: {
                        total: {
                            enabled: false,
                            style: {
                                fontSize: '13px',
                                fontWeight: 900
                            }
                        }
                    }
                },
            },
            noData: {
                text: 'Loading...'
            },
            xaxis: {
                categories: [],
            },
            yaxis: {
                labels: {
                    show: true,
                    align: 'right',
                    minWidth: 0,
                    maxWidth: 160,
                    offsetX: 0,
                    offsetY: 0,
                    rotate: 0,
                    formatter: (val) => { return val },
                },
            },
            fill: {
                opacity: 1
            },
            tooltip: {
                y: {
                    formatter: function(val) {
                        return val
                    }
                }
            },
            legend: {
                show: false
            },
            colors: [rejected, offered, hired, qualified, applicants]
        };

        cat = new ApexCharts(document.querySelector("#chart-application-trends"), options)
        cat.render();
        getApplicationTrends('year')
        hideLoadingChart('chart-application-trends', 'cat-loading');
    }

    var number_hired = function() {
        var options = {
            series: [],
            chart: {
                height: 350,
                type: 'line',
                
                zoom: {
                    enabled: false
                },
                dropShadow: {
                    enabled: true,
                    enabledOnSeries: undefined,
                    top: 0,
                    left: 0,
                    blur: 3,
                    color: '#000',
                    opacity: 0.15
                },
                toolbar: {
                    show: false,
                }
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'straight'
            },
            markers: {
                size: 5,
            },
            grid: {
                row: {
                    colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
                    opacity: 0.5
                },
            },
            xaxis: {
                categories: [],
            },
            yaxis: {
                min: 0,
                labels: {
                    show: true,
                    align: 'right',
                    formatter: (val) => { 
                        return parseInt(val);
                    },
                },
            },
            noData: {
                text: 'Loading...'
            },
            colors: [color[4]]
        };

        cnh = new ApexCharts(document.querySelector("#chart-number-hired"), options)
        cnh.render();
        getNumberHired('year')
        hideLoadingChart('chart-number-hired', 'cnh-loading');
    }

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

    var app_edu = function() {
        ce = new ApexCharts(document.querySelector("#chart-app-edu"), optionsDonut)
        ce.render();
        getAppEducation('year');
        hideLoadingChart('chart-app-edu', 'ce-loading');
    }

    var app_age = function() {
        ca = new ApexCharts(document.querySelector("#chart-app-age"), optionsDonut)
        ca.render();
        getAppAge('year');
        hideLoadingChart('chart-app-age', 'ca-loading');
    }

    var gender = function() {
        cg = new ApexCharts(document.querySelector("#chart-gender"), optionsDonut)
        cg.render();
        getGender('year');
        hideLoadingChart('chart-gender', 'cg-loading');
    }

    return {
        init: function() {
            app_trends();
            number_hired();
            app_edu();
            app_age();
            gender();
        }
    };
}();
var getDataUserActivity = function() {
    let table_user_activity = $('#table-user-activity');
    var datalist = function() {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        table_user_activity.DataTable({
            // destroy: true,
            processing: true,
            bDestroy: true,
            searching: false,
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
                type: 'POST',
                url: url_api + '/report/user-activity',
                data: function(data) {
                    data.route = '__getDataList';
                },
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer ' + token);
                }
            },
            lengthMenu: dt_lengthMenu,
            language: dt_language,
            // dom: '<"top"l>rt<"bottom left"pi><"caption right"><"clear">',
            columns: [{
                    data: 'name',
                    className: 'align-middle text-color-main-text font-size-heading-5 text-center',
                    render: function(data, type, full, meta) {
                        return full['name'];
                    }
                },
                {
                    data: 'job_count',
                    className: 'align-middle text-color-main-text font-size-heading-5 text-center',
                    render: function(data, type, full, meta) {
                        return full['job_count'];
                    }
                },
                {
                    data: 'hire_count',
                    className: 'align-middle text-color-main-text font-size-heading-5 text-center',
                    render: function(data, type, full, meta) {
                        return full['hire_count'];
                    }
                },
                {
                    data: 'reject_count',
                    className: 'align-middle text-color-main-text font-size-heading-5 text-center',
                    render: function(data, type, full, meta) {
                        return full['reject_count'];
                    }
                },
                {
                    data: 'interview_count',
                    className: 'align-middle text-color-main-text font-size-heading-5 text-center',
                    render: function(data, type, full, meta) {
                        return full['interview_count'];
                    }
                },
                {
                    data: 'lock_count',
                    className: 'align-middle text-color-main-text font-size-heading-5 text-center',
                    render: function(data, type, full, meta) {
                        return full['lock_count'];
                    }
                },
                {
                    data: 'blacklist_count',
                    className: 'align-middle text-color-main-text font-size-heading-5 text-center',
                    render: function(data, type, full, meta) {
                        return full['blacklist_count'];
                    }
                },
            ],
        });
    };

    return {
        init: function() {
            datalist();
        },
    };
}();

function removeDataChart(chart) {
    chart.updateOptions({ xaxis: { categories: [] } });
    chart.updateSeries([]);
}

function removeDataPieChart(chart) {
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

function getApplicationTrends(type) {
    var cat_year = $('#cat-year');
    var year = (cat_year.val() != '') ? cat_year.val() : year_now;
    var month = $('#cat-month').val();

    if (type == 'year') {
        url = url_api + '/report/apply-trend';
        data = { year: year };
        xaxis = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    } else if (type == 'quarter') {
        url = url_api + '/report/apply-trend-quarter';
        data = { year: year };
        xaxis = ['Quarter I', 'Quarter II', 'Quarter III', 'Quarter IV'];
    } else if (type == 'month') {
        url = url_api + '/report/apply-trend-weekly';
        data = {
            year: year,
            month: month
        };
        xaxis = ['Week I', 'Week II', 'Week III', 'Week IV', 'Week V'];
    }

    $.ajax({
        method: "post",
        url: url,
        data: data,
        beforeSend: function(xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            $("#percentage").html('0');
        },
        success: function(response) {
            var percentage = (response.data.percentage > 0) ? response.data.percentage.toFixed(2) : '0';
            $("#percentage").html(percentage);
            $("#total_applicants").html(response.data.total_applicants);
            $("#total_qualified").html(response.data.total_qualified);
            $("#total_hired").html(response.data.total_hired);
            $("#total_rejected").html(response.data.total_rejected);
            $("#total_offered").html(response.data.total_offered);

            var year_start = parseInt(response.data.avaliable_data[0].year);
            var years = year_now - year_start;
            for (let i = 0; i <= years; i++) {
                var year_add = year_now - i;
                if (cat_year.find("option[value='" + year_add + "']").length < 1) {
                    var newOption = new Option(year_add, year_add, false, false);
                    cat_year.append(newOption);
                    if (cat_year.val() == '') cat_year.val(year_add).trigger('change');
                }
            }

            cat.updateOptions({ xaxis: { categories: xaxis } });
            cat.updateSeries([{
                name: response.data.rejected.name,
                data: response.data.rejected.data
            }, {
                name: response.data.offered.name,
                data: response.data.offered.data
            }, {
                name: response.data.hired.name,
                data: response.data.hired.data
            }, {
                name: response.data.qualified.name,
                data: response.data.qualified.data
            }, {
                name: response.data.applicants.name,
                data: response.data.applicants.data
            }]);
        },
    });
}

function getNumberHired(type = 'year', vid = '', vac = 'reset') {
    let url, url_table  = null;
    var cnh_year   = $('#cnh-year');
    var cnh_item   = $('#cnh-item');
    var year       = (cnh_year.val() != '') ? cnh_year.val() : year_now;
    var month      = $('#cnh-month').val();
    var dataSet    = new Array();
    var columnSet  = new Array();
    var vrow       = new Array();
    var rowTotal   = '';
    vrow[0]        = 'Total';
    vrow[1] = vrow[2] = vrow[3] = vrow[4] = vrow[5] = vrow[6] = vrow[7] = vrow[8] = vrow[9] = vrow[10] = vrow[11] = vrow[12] = 0;

    if (type == 'year') {
        url         = url_api + '/report/hired-number';
        url_table   = url_api + '/report/hired-number-table';
        data        = { 
                        vacancy_id: vid,
                        year: year 
                    };
        xaxis       = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        columnSet   = [
                        { title: "Job" },
                        { title: "Jan" },
                        { title: "Feb" },
                        { title: "Mar" },
                        { title: "Apr" },
                        { title: "May" },
                        { title: "Jun" },
                        { title: "Jul" },
                        { title: "Aug" },
                        { title: "Sep" },
                        { title: "Oct" },
                        { title: "Nov" },
                        { title: "Dec" },
                    ];
        rowTotal    = `<tr>
                        <td class="font-weight-bold">TOTAL</td>
                        <td class="font-weight-bold"></td>
                        <td class="font-weight-bold"></td>
                        <td class="font-weight-bold"></td>
                        <td class="font-weight-bold"></td>
                        <td class="font-weight-bold"></td>
                        <td class="font-weight-bold"></td>
                        <td class="font-weight-bold"></td>
                        <td class="font-weight-bold"></td>
                        <td class="font-weight-bold"></td>
                        <td class="font-weight-bold"></td>
                        <td class="font-weight-bold"></td>
                        <td class="font-weight-bold"></td>
                    </tr>`;
    } else if (type == 'quarter') {
        url         = url_api + '/report/hired-number';
        url_table   = url_api + '/report/hired-number-table-quarter';
        data        = { 
                        vacancy_id: vid,
                        year: year 
                    };
        xaxis       = ['Quarter I', 'Quarter II', 'Quarter III', 'Quarter IV'];
        columnSet   = [
                        { title: "Job" },
                        { title: "Quarter I" },
                        { title: "Quarter II" },
                        { title: "Quarter III" },
                        { title: "Quarter IV" },
                    ];
        rowTotal    = `<tr>
                        <td class="font-weight-bold">TOTAL</td>
                        <td class="font-weight-bold"></td>
                        <td class="font-weight-bold"></td>
                        <td class="font-weight-bold"></td>
                        <td class="font-weight-bold"></td>
                    </tr>`;
    } else if (type == 'month') {
        url         = url_api + '/report/hired-number-weekly';
        url_table   = url_api + '/report/hired-number-table-weekly';
        data        = {
                        vacancy_id: vid,
                        year: year,
                        month: month
                    };
        xaxis       = ['Week I', 'Week II', 'Week III', 'Week IV', 'Week V'];
        columnSet   = [
                        { title: "Job" },
                        { title: "Week I" },
                        { title: "Week II" },
                        { title: "Week III" },
                        { title: "Week IV" },
                        { title: "Week V" },
                    ];
        rowTotal    = `<tr>
                    <td class="font-weight-bold">TOTAL</td>
                    <td class="font-weight-bold"></td>
                    <td class="font-weight-bold"></td>
                    <td class="font-weight-bold"></td>
                    <td class="font-weight-bold"></td>
                    <td class="font-weight-bold"></td>
                </tr>`;
    }

    // graph
    $.ajax({
        method: "post",
        url: url,
        data: data,
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            let year_start = parseInt(response.data.avaliable_data[0].year);
            let years      = year_now - year_start;
            let data       = [];

            for (let i = 0; i <= years; i++) {
                let year_add = year_now - i;
                if (cnh_year.find("option[value='" + year_add + "']").length < 1) {
                    let newOption = new Option(year_add, year_add, false, false);
                    cnh_year.append(newOption);
                    if (cnh_year.val() == '') cnh_year.val(year_add).trigger('change');
                }
            }

            if (type == 'year') data = response.data.year;
            else if (type == 'quarter') data = response.data.quarter;
            else if (type == 'month') data = response.data.weekly;

            cnh.updateOptions({ xaxis: { categories: xaxis } });
            cnh.updateSeries([{ name: ((vac == 'reset') ? 'All Vacancy' : vac), data: data }]);
        },
    });

    // table
    $.ajax({
        method: "post",
        url: url_table,
        data: data,
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            // vacancy filter
            if (vac == 'reset') {
                let arr_vac = response.data.list_vacancy || [];

                cnh_item.html('<option value="" data-name="All Vacancy" selected>All</option>')
                if (cnh_item.val() != '') cnh_item.val('').trigger('change');

                $(arr_vac).each(function(i, val) {
                    let newOption = new Option(val.vacancy_name, val.vacancy_id, false, false);
                    cnh_item.append(newOption);
                })
            }

            // vacancy table
            let arr_vac_table = response.data.list_vacancy_table || [];
            let vacs          = Object.keys(arr_vac_table);

            $('#table-cnh-wrapper').html(`
                <table class="table border-0 w-100" id="table-number-hired">
                    <thead></thead>
                    <tbody>`+rowTotal+`</tbody>
                </table>
            `);

            let datatable = $('#table-number-hired').DataTable( {
                bDestroy: true,
                processing: true,
                searching: false,
                ordering: false,
                scrollX: true,
                pagingType: "simple_numbers",
                lengthMenu: [
                    [4, 10, 25, 50, -1],
                    [4, 10, 25, 50, "All"],
                ],
                language: {
                    paginate: {
                        previous: "<i class='fa fa-angle-left' aria-hidden='true'></i>",
                        next: " <i class='fa fa-angle-right' aria-hidden='true'></i> ",
                    },
                    lengthMenu: `
                        <select class="form-control">
                            <option value="4">4</option>
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="-1">All</option>
                        </select>`,
                },
                columns: columnSet,
                columnDefs: [{
                    targets: '_all',
                    className: "text-color-text-hierarchy-2 font-size-heading-5 text-center"
                }],
                createdRow: function (row, data, index) {
                    if (type == 'year') getTotalCNH(data, 12);
                    else if (type == 'quarter') getTotalCNH(data, 4);
                    else if (type == 'month') getTotalCNH(data, 5);
                },
                drawCallback: function() {
                    if (type == 'year') setTotalCNH(12);
                    else if (type == 'quarter') setTotalCNH(4);
                    else if (type == 'month') setTotalCNH(5);   
                }
            } );

            if (vacs[0] != 'data_null') {
                $(vacs).each(function(i, val) {
                    let tmp_arr_vac = [];
    
                    tmp_arr_vac.push(vacs[i]);
                    $(arr_vac_table[val]).each(function(j, val2) {
                        tmp_arr_vac.push(parseInt(val2));
                    })
    
                    dataSet.push(tmp_arr_vac);
                })
                
                datatable.rows.add(dataSet);
                datatable.draw();
            }
        },
    });

    function getTotalCNH(data, colng) {
        for (let index = 1; index <= colng; index++) {
            let val = data[index] || 0;
            vrow[index] += parseInt(val);
        }
    }

    function setTotalCNH(colng) {
        for (let index = 1; index <= colng; index++) {
            $('#table-number-hired tbody td').eq(index).html(vrow[index]);
        }
    }
}

function getAppEducation(type) {
    var el_year = $('#ce-year');
    var quarter = $('#ce-quarter').val();
    var month = $('#ce-month').val();
    var year = (el_year.val() != '') ? el_year.val() : year_now;
    var url = null;

    switch (type) {
        case 'year':
            url = url_api + '/report/applicants-education';
            data = { year: year };
            break;
        case 'quarter':
            url = url_api + '/report/applicants-education-quarter';
            data = { year: year, quarter: quarter };
            break;
        case 'month':
            url = url_api + '/report/applicants-education-monthly';
            data = { year: year, month: month };
            break;
        default:
            break;
    }

    $.ajax({
        method: "post",
        url: url,
        data: data,
        beforeSend: function(xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token);
        },
        success: function(response) {
            if (el_year.val() == '') {
                var year_start = parseInt(response.data.avaliable_data[0].year);
                var years = year_now - year_start;
                for (let i = 0; i <= years; i++) {
                    var year_add = year_now - i;
                    if (el_year.find("option[value='" + year_add + "']").length < 1) {
                        var newOption = new Option(year_add, year_add, false, false);
                        el_year.append(newOption);
                        if (el_year.val() == '') el_year.val(year_add).trigger('change');
                    }
                }
            }

            var labels = new Array();
            var series = new Array();
            var colors = new Array();
            var noData = true;
            $(response.data.data_apply).each(function(index, value) {
                if (value.data > 0) noData = false;
                labels.push(value.name);
                series.push(value.data);
                colors.push(color[index+1]);
            });

            if (!noData) ce.updateOptions({ 
                series: series, 
                labels: labels, 
                colors: colors,
            });
            else ce.updateOptions({ 
                labels: labels, 
                colors: colors,
                noData: {
                    text: "No data",
                    align: "left",
                    verticalAlign: "top",
                },
            });
        }
    });
}

function getAppAge(type) {
    var el_year = $('#ca-year');
    var quarter = $('#ca-quarter').val();
    var month = $('#ca-month').val();
    var year = (el_year.val() != '') ? el_year.val() : year_now;
    var url = null;

    switch (type) {
        case 'year':
            url = url_api + '/report/applicants-age';
            data = { year: year };
            break;
        case 'quarter':
            url = url_api + '/report/applicants-age-quarter';
            data = { year: year, quarter: quarter };
            break;
        case 'month':
            url = url_api + '/report/applicants-age-monthly';
            data = { year: year, month: month };
            break;
        default:
            break;
    }

    $.ajax({
        method: "post",
        url: url,
        data: data,
        beforeSend: function(xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token);
        },
        success: function(response) {
            if (el_year.val() == '') {
                var year_start = parseInt(response.data.avaliable_data[0].year);
                var years = year_now - year_start;
                for (let i = 0; i <= years; i++) {
                    var year_add = year_now - i;
                    if (el_year.find("option[value='" + year_add + "']").length < 1) {
                        var newOption = new Option(year_add, year_add, false, false);
                        el_year.append(newOption);
                        if (el_year.val() == '') el_year.val(year_add).trigger('change');
                    }
                }
            }

            var labels = new Array();
            var series = new Array();
            var colors = new Array();
            var noData = true;
            $(response.data.data_apply).each(function(index, value) {
                if (value.data > 0) noData = false;
                labels.push(value.name);
                series.push(value.data);
                colors.push(color[index]);
            });

            if (!noData) ca.updateOptions({ 
                series: series, 
                labels: labels, 
                colors: colors,
                noData: {
                    text: "Loading...",
                    align: "center",
                    verticalAlign: "middle",
                },
            });
            else ca.updateOptions({ 
                labels: labels, 
                colors: colors,
                noData: {
                    text: "No data",
                    align: "left",
                    verticalAlign: "top",
                },
            });
        }
    });
}

function getGender(type) {
    var el_year = $('#cg-year');
    var quarter = $('#cg-quarter').val();
    var month = $('#cg-month').val();
    var year = (el_year.val() != '') ? el_year.val() : year_now;
    var url = null;

    switch (type) {
        case 'year':
            url = url_api + '/report/applicants-gender';
            data = { year: year };
            break;
        case 'quarter':
            url = url_api + '/report/applicants-gender-quarter';
            data = { year: year, quarter: quarter };
            break;
        case 'month':
            url = url_api + '/report/applicants-gender-monthly';
            data = { year: year, month: month };
            break;
        default:
            break;
    }

    $.ajax({
        method: "post",
        url: url,
        data: data,
        beforeSend: function(xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token);
        },
        success: function(response) {
            if (el_year.val() == '') {
                var year_start = parseInt(response.data.avaliable_data[0].year);
                var years = year_now - year_start;
                for (let i = 0; i <= years; i++) {
                   var year_add = year_now - i;
                    if (el_year.find("option[value='" + year_add + "']").length < 1) {
                        var newOption = new Option(year_add, year_add, false, false);
                        el_year.append(newOption);
                        if (el_year.val() == '') el_year.val(year_add).trigger('change');
                    }
                }
            }

            var labels = new Array();
            var series = new Array();
            var colors = new Array();
            var noData = true;
            $(response.data.data_apply).each(function(index, value) {
                if (value.data > 0) noData = false;
                labels.push(value.name);
                series.push(value.data);
                colors.push(color[index]);
            });

            if (!noData) cg.updateOptions({ 
                series: series, 
                labels: labels, 
                colors: colors,
                noData: {
                    text: "Loading...",
                    align: "center",
                    verticalAlign: "middle",
                },
            });
            else cg.updateOptions({ 
                labels: labels, 
                colors: colors,
                noData: {
                    text: "No data",
                    align: "left",
                    verticalAlign: "top",
                },
            });
        }
    });
}

$(document).ready(function() {
    pageTools(url_media_lokal, [
        [url_media_lokal, 'Dashboard'],
        ['#', 'Analytics'],
    ]);

    $('.select2').not('#cat-item, #cnh-item, #ce-item, #ca-item, #cg-item').select2({ width: '100%' });
    var cat_month = $('#cat-month').next(".select2-container");
    var cnh_month = $('#cnh-month').next(".select2-container");
    var ce_month = $('#ce-month').next(".select2-container");
    var ca_month = $('#ca-month').next(".select2-container");
    var cg_month = $('#cg-month').next(".select2-container");
    var ce_quarter = $('#ce-quarter').next(".select2-container");
    var ca_quarter = $('#ca-quarter').next(".select2-container");
    var cg_quarter = $('#cg-quarter').next(".select2-container");

    cat_month.hide();
    cnh_month.hide();
    ce_month.hide();
    ca_month.hide();
    cg_month.hide();
    ce_quarter.hide();
    ca_quarter.hide();
    cg_quarter.hide();
    KTApexCharts.init();
    getDataUserActivity.init();

    // chart application trends
    $('#cat-item').select2();
    $('#cat-year, #cat-month').on('change', function() {
        var type = $('[name="cat_type"]:checked').val();
        removeDataChart(cat);
        getApplicationTrends(type);
    });
    $('#btn-cat-type').on('change', function() {
        var type = $('[name="cat_type"]:checked').val();
        (type == 'month') ? cat_month.show(): cat_month.hide();
        removeDataChart(cat);
        getApplicationTrends(type);
    });
    $("#cat-item").on("change", function() {
        var selectedSeries = this.value;
        $('.cat-total-item').removeClass('active');

        $.each(['Rejected', 'Offered', 'Hired', 'Qualified', 'Applicants'], function(index, value) {
            if (selectedSeries == 'All') cat.showSeries(value);
            else if (selectedSeries == value) {
                $('[data-id="'+selectedSeries+'"]').addClass('active');
                cat.showSeries(selectedSeries);
            } else cat.hideSeries(value)
        })
    });

    // chart number of hired
    $('#cnh-item').select2();
    $('#cnh-year, #cnh-month').on('change', function() {
        var type = $('[name="cnh_type"]:checked').val();
        removeDataChart(cnh);
        getNumberHired(type);
    });
    $('#btn-cnh-type').on('change', function() {
        var type = $('[name="cnh_type"]:checked').val();
        (type == 'month') ? cnh_month.show(): cnh_month.hide();
        removeDataChart(cnh);
        getNumberHired(type);
    });
    $("#cnh-item").on("change", function() {
        var type = $('[name="cnh_type"]:checked').val();
        var vac  = $(this).find(':selected').text();
        var vid  = $(this).val();

        (type == 'month') ? cnh_month.show(): cnh_month.hide();
        removeDataChart(cnh);
        getNumberHired(type, vid, vac);
        $('#cnh-vac').html(vac);
    });

    // chart application education
    $('#ce-item').select2();
    $('#ce-year, #ce-month, #ce-quarter').on('change', function() {
        var type = $('[name="ce_type"]:checked').val();
        removeDataPieChart(ce);
        getAppEducation(type);
    });
    $('#btn-ce-type').on('change', function() {
        var type = $('[name="ce_type"]:checked').val();
        (type == 'month') ? ce_month.show(): ce_month.hide();
        (type == 'quarter') ? ce_quarter.show(): ce_quarter.hide();
        removeDataPieChart(ce);
        getAppEducation(type);
    });
    var ce_prev_item = '';
    $("#ce-item").on("change", function() {
        var selectedSeries = this.value;
        if (ce_prev_item != '' && ce_prev_item != 'All') ce.hideSeries(ce_prev_item);
        if (selectedSeries != 'All') ce.toggleSeries(selectedSeries);
        ce_prev_item = selectedSeries;
    });

    // chart application age
    $('#ca-item').select2({ width: '100%' });
    $('#ca-year, #ca-month, #ca-quarter').on('change', function() {
        var type = $('[name="ca_type"]:checked').val();
        removeDataPieChart(ca);
        getAppAge(type);
    });
    $('#btn-ca-type').on('change', function() {
        var type = $('[name="ca_type"]:checked').val();
        (type == 'month') ? ca_month.show(): ca_month.hide();
        (type == 'quarter') ? ca_quarter.show(): ca_quarter.hide();
        removeDataPieChart(ca);
        getAppAge(type);
    });
    var ca_prev_item = '';
    $("#ca-item").on("change", function() {
        var selectedSeries = this.value;
        if (ca_prev_item != '' && ca_prev_item != 'All') ca.hideSeries(ca_prev_item);
        if (selectedSeries != 'All') ca.toggleSeries(selectedSeries);
        ca_prev_item = selectedSeries;
    });

    // chart gender
    $('#cg-item').select2();
    $('#cg-year, #cg-month, #cg-quarter').on('change', function() {
        var type = $('[name="cg_type"]:checked').val();
        removeDataPieChart(cg);
        getGender(type);
    });
    $('#btn-cg-type').on('change', function() {
        var type = $('[name="cg_type"]:checked').val();
        (type == 'month') ? cg_month.show(): cg_month.hide();
        (type == 'quarter') ? cg_quarter.show(): cg_quarter.hide();
        removeDataPieChart(cg);
        getGender(type);
    });
    var cg_prev_item = '';
    $("#cg-item").on("change", function() {
        var selectedSeries = this.value;
        if (cg_prev_item != '' && cg_prev_item != 'All') cg.hideSeries(cg_prev_item);
        if (selectedSeries != 'All') cg.toggleSeries(selectedSeries);
        cg_prev_item = selectedSeries;
    });
});

function hideLoadingChart(chart, loading) {
    $('#' + loading).hide()
    $('#' + chart).fadeIn('500');
}
