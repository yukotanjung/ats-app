"use strict";

var getdata = function() {
    let other_source = [];
    var datalist = function() {
        let ajax       = {
            type: 'POST',
            url: url_api + '/report/applicant',
            beforeSend: function(xhr) { 
                xhr.setRequestHeader('Authorization', 'Bearer ' + token);
            },
            data: function(data) {
                data.apply_from = $('#source_report option:selected').val();
                data.min_date = $('#period_start').val();
                data.max_date = $('#period_end').val();
            },
        };
        let callback   = function(settings) {
            $('.total-candidates').html($('#report').DataTable().rows().count() + " Candidates");
            $('#submit-period').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
        };
        let columns    = [{
                data: 'candidate_id',
                name: 'candidate_id'
            }, {
                data: 'full_name',
                name: 'full_name',
                render: function(data, type, full, meta) {
                    let email = full['email'];

                    return `<div class="d-flex flex-column align-middle m-0 p-0">
                            <h5 class="font-size-heading-4 mb-2">` + data + `</h5>
                            <span class="font-size-heading-6">` + email + `</span>
                        </div>`;
                }
            }, {
                data: 'age',
                name: 'age',
            }, {
                data: 'apply_date',
                name: 'apply_date',
                render: function(data, type, full, meta) {
                    let apply_date = moment(data);
                    
                    return (apply_date.isValid() ? apply_date.format('YYYY-MM-DD HH:mm:ss') : '-');
                }
            }, {
                data: 'apply_from',
                name: 'apply_from',
                render: function(data, type, full, meta) {
                    other_source.push(data);

                    return data;
                }
            },
        ];
        let columnDefs = [{
                targets: [0, 2, 3, 4],
                defaultContent: "-",
                orderable: false,
                searchable: true,
                className: 'align-middle text-center text-color-main-text font-size-heading-4 py-5',
            }, {
                targets: [1],
                defaultContent: "-",
                orderable: false,
                searchable: true,
                className: 'align-middle text-color-main-text font-size-heading-4 py-5',
            }
        ];
        let initComplete = function() {
            let c_name = GetURLParameter('c_name');

            if (checkParams(['c_name'])) 
                $('#search').val(decodeURIComponent(c_name)).change();

            source();
        };

        getDataTable("#report", ajax, callback, columns, columnDefs, initComplete);

        $("#source_report").change(function() {
            refreshData();
        });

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

    var source = function() {
        $.ajax({
            url: url_api + "/master/all-master-dynamic",
            type: "POST",
            data: { source: '1' },
            beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
            success: function(response) {
                let source = response.data.source;

                $.each(source, function(key, value) {
                    $("#source_report").append("<option value=" + value.source_name + ">" + value.source_name + "</option>");
                });
                
                other_source = other_source.filter((value, index, array) => {
                    return array.indexOf(value) === index;
                });
                other_source = other_source.filter((s) => { return !source.includes(s) });

                $.each(other_source, function(key, value) {
                    $("#source_report").append("<option value=" + value + ">" + value + "</option>");
                });

                $('#source_report, #period_report').select2({ width: "100%" });
            },
        });
    }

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
        ['#', 'Candidate Report'],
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