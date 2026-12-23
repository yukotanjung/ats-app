"use strict";

var getdata = function() {
    var datalist = function() {
        let ajax       = {
            type: 'POST',
            url: url_api + '/report/number-vacancy',
            beforeSend: function(xhr) { 
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            data: function(data) {
                data.min_date = $('#period_start').val();
                data.max_date = $('#period_end').val();
            },
        };
        let callback   = function(settings) {
            $('.total-jobs').html($('#report').DataTable().rows().count() + " Vacancies");
            $('#submit-period').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
        };
        let columns    = [{
                data: 'publish_date',
                name: 'publish_date',
                render: function(data, type, full, meta) {
                    let publish_date = moment(data);
                    
                    return (publish_date.isValid() ? publish_date.format('YYYY-MM-DD') : '-');
                }
            },  {
                data: 'active_vacancy',
                name: 'active_vacancy'
            }, {
                data: 'inactive_vacancy',
                name: 'inactive_vacancy'
            }, {
                data: 'range',
                name: 'range',
                render: function(data, type, full, meta) {
                    return data + ' day(s)';
                }
            },
        ];
        let columnDefs = [{
                targets: [0, 1, 2, 3],
                defaultContent: "-",
                orderable: false,
                searchable: true,
                className: 'align-middle text-center text-color-main-text font-size-heading-4 py-5',
            },
        ];
        let initComplete = function() {
            //
        };

        getDataTable("#report", ajax, callback, columns, columnDefs, initComplete);

        $("#period_report").change(function() {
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

    return {
        init: function() {
            datalist();
        },
    };
}();

$(document).ready(function() {
    pageTools(url_media_lokal + '/analytics', [
        [url_media_lokal, 'Dashboard'],
        [url_media_lokal + '/analytics', 'Analytics'],
        ['#', 'Vacancy Report'],
    ]);

    getdata.init();
    periodReport();
    $('#period_report').select2({ width: "100%" });

    var optDatePicker = {
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        },
        endDate: new Date(),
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
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            $('#submit-period').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            refreshData();
        }
    });
}

function refreshData() {
    $("#report").DataTable().ajax.reload();
}