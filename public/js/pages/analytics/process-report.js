"use strict";

var getdata = function() {
    var datalist = function() {
        let ajax       = {
            type: 'POST',
            url: url_api + '/report/process-analysis',
            beforeSend: function(xhr) { 
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            data: function(data) {
                data.department_id = $('#department_report option:selected').val();
            },
        };
        let callback   = function(settings) {
            $('.total-process').html($('#report').DataTable().rows().count() + " Processes");
            $('#submit-period').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
        };
        let columns    = [{
                data: 'vacancy_name',
                name: 'vacancy_name',
                render: function(data, type, full, meta) {
                    let department_desc = full['department_desc'];
                    let location = full['city_name'] + ', ' + full['province_name'];

                    return `<div class="d-flex flex-column align-middle m-0 p-0">
                            <h5 class="font-size-heading-4 font-weight-bold mb-2">` + data + `</h5>
                            <span class="font-size-heading-4">
                                <i class="la la-building-o"></i>
                                ` + department_desc + `
                            </span>
                            <span class="font-size-heading-4">
                                <i class="la la-map-pin"></i>
                                ` + location + `
                            </span>
                        </div>`;
                }
            }, {
                data: 'publish_date',
                name: 'publish_date',
                render: function(data, type, full, meta) {
                    let publish_date = moment(data);

                    return (publish_date.isValid() ? publish_date.format('YYYY-MM-DD') : '-');
                }
            }, {
                data: 'first_apply',
                name: 'first_apply',
                render: function(data, type, full, meta) {
                    let interval_apply = full['interval_apply'];
                    let publish_date = moment(data);
                    publish_date = publish_date.isValid() ? publish_date.format('YYYY-MM-DD') : '-';

                    return `<div class="d-flex flex-column align-middle m-0 p-0">
                            <h5 class="font-size-heading-4 mb-2">` + publish_date + `</h5>
                            <span class="font-size-heading-4">` + interval_apply + ` day(s)</span>
                        </div>`;
                }
            }, {
                data: 'first_interview',
                name: 'first_interview',
                render: function(data, type, full, meta) {
                    let interval_interview = full['interval_interview'];
                    let first_interview = moment(data);
                    first_interview = first_interview.isValid() ? first_interview.format('YYYY-MM-DD') : '-';

                    return `<div class="d-flex flex-column align-middle m-0 p-0">
                            <h5 class="font-size-heading-4 mb-2">` + first_interview + `</h5>
                            <span class="font-size-heading-4">` + interval_interview + ` day(s)</span>
                        </div>`;
                }
            }, {
                data: 'first_hire',
                name: 'first_hire',
                render: function(data, type, full, meta) {
                    let interval_hire = full['interval_hire'];
                    let first_hire = moment(data);
                    first_hire = first_hire.isValid() ? first_hire.format('YYYY-MM-DD') : '-';

                    return `<div class="d-flex flex-column align-middle m-0 p-0">
                            <h5 class="font-size-heading-4 mb-2">` + first_hire + `</h5>
                            <span class="font-size-heading-4">` + interval_hire + ` day(s)</span>
                        </div>`;
                }
            }, {
                data: 'interval_hire',
                name: 'interval_hire',
                render: function(data, type, full, meta) {
                    return data + ' day(s)';
                }
            },
        ];
        let columnDefs = [{
                targets: [1, 2, 3, 4, 5],
                defaultContent: "-",
                orderable: false,
                searchable: false,
                className: 'align-middle text-center text-color-main-text font-size-heading-4 py-5',
            }, {
                targets: [0],
                defaultContent: "-",
                orderable: false,
                searchable: true,
                className: 'align-middle text-color-main-text font-size-heading-4 py-5',
            }
        ];
        let initComplete = function() {
            //
        };

        getDataTable("#report", ajax, callback, columns, columnDefs, initComplete);

        $("#department_report").change(function() {
            refreshData();
        });
    };

    var department = function() {
        $.ajax({
            url: url_api + "/master/all-master-dynamic",
            type: "POST",
            data: { department: '1' },
            beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
            success: function(response) {
                let department = response.data.department;

                $.each(department, function(key, value) {
                    $("#department_report").append("<option value=" + value.department_id + ">" + value.department_desc + "</option>");
                });

                $('#department_report').select2({ width: "100%" });
            },
        });
    }

    return {
        init: function() {
            datalist();
            department();
        },
    };
}();

$(document).ready(function() {
    pageTools(url_media_lokal + '/analytics', [
        [url_media_lokal, 'Dashboard'],
        [url_media_lokal + '/analytics', 'Analytics'],
        ['#', 'Process & Analysis'],
    ]);

    getdata.init();
});

function refreshData() {
    $("#report").DataTable().ajax.reload();
}