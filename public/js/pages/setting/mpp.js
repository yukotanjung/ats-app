"use strict"

var arr_directorate = [];
var getMaster = function() {
    $.ajax({
        url: url_api_mika + "/master/all-master",
        type: "POST",
        data: { directorate: '1' },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            arr_directorate = response.data.directorate;
        },
    });
};

$(document).ready(function () {
    pageTools(null, [
        [url_media_lokal, "Dashboard"],
        ["#", "Setting"],
        ["#", "MPP"],
    ]);
    getMaster();

    $('#formMPPFilter .select2').select2({ width: "100%" });
    $('#formMPPFilter [name=mpf_period]').datepicker({
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        },
        format: "yyyy-mm",
        autoclose: true,
        viewMode: "months",
        minViewMode: "months"
    }).datepicker("setDate", moment(new Date()).format('YYYY-MM'));
    $("#formMPPFilter [name=mpf_period]").mask('0000-00');

    mppList();
    mpFilter();

    setTimeout(() => {
        var Utils = $.fn.select2.amd.require('select2/utils');
        var Dropdown = $.fn.select2.amd.require('select2/dropdown');
        var DropdownSearch = $.fn.select2.amd.require('select2/dropdown/search');
        var CloseOnSelect = $.fn.select2.amd.require('select2/dropdown/closeOnSelect');
        var AttachBody = $.fn.select2.amd.require('select2/dropdown/attachBody');
        var dropdownAdapter = Utils.Decorate(Utils.Decorate(Utils.Decorate(Dropdown, DropdownSearch), CloseOnSelect), AttachBody);
        $('#formMPPFilter .select2-multiple').select2({
            width: '100%',
            multiple: true,
            dropdownAdapter: dropdownAdapter,
            minimumResultsForSearch: 0,
        })
        .on('#formMPPFilter .select2-multiple select2:opening select2:closing', function (event) {
            var searchfield = $(this).parent().find('.select2-search__field');
            searchfield.prop('disabled', true);
        });
        $('.select2-container--default .select2-selection--multiple').css('min-height', '40px');
        $('.select2-container--default .select2-selection--multiple').css('cursor', 'pointer');
    }, 1000);
});

function mppList() {
    $.ajax({
        type: 'POST',
        url: url_api_mika + '/master/mpp',
        data: {
            mika_type_id: $('#formMPPFilter [name=mpf_type]').val(),
            directorate_id: $('#formMPPFilter [name=mpf_directorate_id]').val() ? $('#formMPPFilter [name=mpf_directorate_id]').val().join(',') : null,
            department_id: $('#formMPPFilter [name=mpf_department_id]').val() ? $('#formMPPFilter [name=mpf_department_id]').val().join(',') : null,
            division_id: $('#formMPPFilter [name=mpf_division_id]').val() ? $('#formMPPFilter [name=mpf_division_id]').val().join(',') : null,
            section_id: $('#formMPPFilter [name=mpf_section_id]').val() ? $('#formMPPFilter [name=mpf_section_id]').val().join(',') : null,
            period: $('#formMPPFilter [name=mpf_period]').val() + '-01' || new Date(),
        },
        beforeSend: function (xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function (response) {
            let data = response.data;
            let columns = [];
            let datas = [];
            let initComplete = function() {
                $('[contenteditable].standard-mpp-new').each(function(i, val) {
                    $(val).on('focusout', function() {
                        updateStandardMPP(this);
                    })

                    $(val).on('keypress',function(e) {
                        if(e.which == 13) {
                            e.preventDefault();
                            $(this).blur();
                        }
                    });
                })

                // $('[data-toggle="popover"]').popover()
            }

            if (data.length > 0) {
                columns.push({
                    orderable: false,
                    searchable: false,
                    className: 'align-middle text-center text-color-main-text text-nowrap py-1',
                    data: 'mika_type',
                    name: 'mika_type',
                    width: 'auto',
                    render: function (data, type, row, meta) {
                        return meta.row + 1;
                    },
                }, {
                    defaultContent: "-",
                    orderable: false,
                    searchable: true,
                    className: 'align-middle text-color-main-text text-nowrap py-1',
                    data: 'directorate_desc',
                    name: 'directorate_desc',
                    width: 'auto',
                }, {
                    defaultContent: "-",
                    orderable: false,
                    searchable: true,
                    className: 'align-middle text-color-main-text text-nowrap py-1',
                    data: 'department_desc',
                    name: 'department_desc',
                    width: 'auto',
                }, {
                    defaultContent: "-",
                    orderable: false,
                    searchable: true,
                    className: 'align-middle text-color-main-text text-nowrap py-1',
                    data: 'division_desc',
                    name: 'division_desc',
                    width: 'auto',
                }, {
                    defaultContent: "-",
                    orderable: false,
                    searchable: true,
                    className: 'align-middle text-color-main-text text-nowrap py-1',
                    data: 'section_desc',
                    name: 'section_desc',
                    width: 'auto',
                }, {
                    defaultContent: "-",
                    orderable: false,
                    searchable: true,
                    className: 'align-middle text-color-main-text text-nowrap py-1',
                    // title: 'position',
                    name: 'position',
                    width: 'auto',
                    data: 'position',
                    // render: function(data, type, full, meta) {
                    //     return `<div class="d-flex flex-row gap-8 justify-content-between align-items-center">
                    //             <span class="text-color-main-text mb-1">${data}</span>
                    //             <div class="btn-group d-flex w-fit-content dropright">
                    //                 <button class="btn btn-pill btn-outline-primary btn-sm w-fit-content py-1 px-3 dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    //                     <i class="far fa-building icon-nm"></i>
                    //                 </button>
                    //                 <div class="dropdown-menu dropdown-menu-lg shadow-lg p-3 ml-6">
                    //                     <table class="table table-borderless m-0">
                    //                         <tr>
                    //                             <td class="text-color-main-text align-top p-0">Type</td>
                    //                             <td class="text-color-main-text align-top p-0">: <b>${full['mika_type']}</b></td>
                    //                         <tr>
                    //                         <tr>
                    //                             <td class="text-color-main-text align-top p-0">Directorate</td>
                    //                             <td class="text-color-main-text align-top p-0">: <b>${full['directorate_desc']}</b></td>
                    //                         <tr>
                    //                         <tr>
                    //                             <td class="text-color-main-text align-top p-0">Department</td>
                    //                             <td class="text-color-main-text align-top p-0">: <b>${full['department_desc']}</b></td>
                    //                         <tr>
                    //                         <tr>
                    //                             <td class="text-color-main-text align-top p-0">Division</td>
                    //                             <td class="text-color-main-text align-top p-0">: <b>${full['division_desc']}</b></td>
                    //                         <tr>
                    //                         <tr>
                    //                             <td class="text-color-main-text align-top p-0">Section</td>
                    //                             <td class="text-color-main-text align-top p-0">: <b>${full['section_desc']}</b></td>
                    //                         <tr>
                    //                         <tr>
                    //                             <td class="text-color-main-text align-top p-0">Position (RMS)</td>
                    //                             <td class="text-color-main-text align-top p-0">: <b>${full['position_rms']}</b></td>
                    //                         <tr>
                    //                     </table>
                    //                 </div>
                    //             </div>
                    //         </div>
                    //     `
                    // },
                },
                // {
                //     defaultContent: "-",
                //     orderable: false,
                //     searchable: true,
                //     className: 'align-middle text-color-main-text text-nowrap py-1',
                //     data: 'position_rms',
                //     name: 'position_rms',
                //     width: 'auto',
                // },
                );
                $.each( data[0].mpp, function( i, mpp ) {
                    columns.push({
                            defaultContent: "-",
                            orderable: false,
                            searchable: false,
                            className: 'align-middle text-center text-color-main-text py-1',
                            // title: 'Standard MPP',
                            data: 'standard_mpp_' + i,
                            name: 'standard_mpp_' + i,
                            width: 'auto',
                            render: function(data, type, full, meta) {
                                return `
                                    <div class="standard-mpp">
                                        <div class="standard-mpp-new border-0 cursor-pointer" title="Click to edit Standard MPP" contenteditable="true" data-index="${i}" data-branch="${full['branch_id_' + i]}" data-job-master="${full['job_master_id_' + i]}">${data}</div>
                                        <input type="hidden" name="standard-mpp-old" value="${data}">
                                    </div>
                                `;
                            }
                        }, {
                            defaultContent: "-",
                            orderable: false,
                            searchable: false,
                            className: 'align-middle text-center text-color-main-text py-1',
                            // title: 'Aktual MPP',
                            data: 'actual_mpp_' + i,
                            name: 'actual_mpp_' + i,
                            width: 'auto',
                            render: function(data, type, full, meta) {
                                return `<span class="actual-mpp-${i}">${data}</span>`;
                            }
                        }, {
                            defaultContent: "-",
                            orderable: false,
                            searchable: false,
                            className: 'align-middle text-center text-color-main-text py-1',
                            // title: 'Deviasi',
                            data: 'deviasi_' + i,
                            name: 'deviasi_' + i,
                            width: 'auto',
                            render: function(data, type, full, meta) {
                                return `<span class="deviasi-${i}">${data}</span>`;
                            }
                        },
                    );
                });

                datas = $.map( data, function( val, i ) {
                    var tmp_data = []
                    tmp_data.push({
                        'position': val.position,
                        'mika_type': val.mika_type,
                        'directorate_desc': val.directorate_desc,
                        'department_desc': val.department_desc,
                        'division_desc': val.division_desc,
                        'section_desc': val.section_desc,
                        // 'position_rms': val.position_rms,
                    })
                    $.each( val.mpp, function( i, mpp ) {
                        Object.assign(tmp_data[0], {
                            ['job_master_id_' + i]: mpp.job_master_id,
                            ['branch_id_' + i]: mpp.branch_id,
                            ['standard_mpp_' + i ]: mpp.standard_mpp,
                            ['actual_mpp_' + i ]: mpp.actual_mpp,
                            ['deviasi_' + i ]: mpp.deviasi,
                        })
                    });

                    return tmp_data;
                });

                let thead = `<tr>
                    <th class="text-color-text-hierarchy-2 border bg-secondary align-middle text-nowrap" rowspan="2">No</th>
                    <th class="text-color-text-hierarchy-2 border bg-secondary align-middle text-nowrap" rowspan="2">Direktorat</th>
                    <th class="text-color-text-hierarchy-2 border bg-secondary align-middle text-nowrap" rowspan="2">Departemen</th>
                    <th class="text-color-text-hierarchy-2 border bg-secondary align-middle text-nowrap" rowspan="2">Bagian</th>
                    <th class="text-color-text-hierarchy-2 border bg-secondary align-middle text-nowrap" rowspan="2">Seksi</th>
                    <th class="text-color-text-hierarchy-2 border bg-secondary align-middle text-nowrap" rowspan="2">Position</th>
                    `;
                // let tmp_branch_name = new Set(data.flatMap(item => item.mpp[1100].map(mpp => mpp.branch_name)));
                let tmp_branch_name = Object.values(data[0].mpp).map(item => item.branch_name);
                tmp_branch_name     = Array.from(tmp_branch_name);
                $.each(tmp_branch_name, (i, val) => { thead += `<th class="text-color-text-hierarchy-2 border bg-secondary align-middle text-nowrap text-center" colspan="3">${val}</th>` });
                thead += `</tr><tr>`;
                $.each(tmp_branch_name, (i, val) => {
                    thead += `
                        <th class="text-color-text-hierarchy-2 border bg-secondary align-middle text-nowrap text-center" title="Standard MPP">Standard</th>
                        <th class="text-color-text-hierarchy-2 border bg-secondary align-middle text-nowrap" title="Aktual MPP">Actual</th>
                        <th class="text-color-text-hierarchy-2 border bg-secondary align-middle text-nowrap" title="Deviasi">Deviasi</th>`
                });
                thead += `</tr>`;

                $('#table-mpp-thead').html(thead);
            }
            getDataTableMPP("#table-mpp", datas, columns, initComplete);
            hideLoadingMPP();
        }
    }).always(function() {
        $('#formMPPFilter [type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
    })
};

function mpFilter() {
    $("#formMPPFilter [name=mpf_type]").on('change', function() {
        spinnerSelect2("add", "mpf_directorate_id");
        $("#formMPPFilter [name=mpf_directorate_id]").html('<option></option>');
        $("#formMPPFilter [name=mpf_directorate_id]").change();
        $("#formMPPFilter [name=mpf_department_id]").html('<option></option>');
        $("#formMPPFilter [name=mpf_department_id]").change();
        $("#formMPPFilter [name=mpf_division_id]").html('<option></option>');
        $("#formMPPFilter [name=mpf_division_id]").change();
        $("#formMPPFilter [name=mpf_section_id]").html('<option></option>');
        $("#formMPPFilter [name=mpf_section_id]").change();
        $('#formMPPFilter [name=mpf_product_id]').html('<option></option>');
        $('#formMPPFilter [name=mpf_product_id]').change();

        if (this.value == '2') {
            $("#formMPPFilter [name=mpf_directorate_id]").html('<option></option><option value="0">-</option>');
            $("#formMPPFilter [name=mpf_directorate_id]").trigger('change');
        } else {
            $("#formMPPFilter [name=mpf_directorate_id]").html('<option></option>');
            $.each(arr_directorate, function (key, value) {
                $("#formMPPFilter [name=mpf_directorate_id]").append("<option value=" + value.directorate_id + ">" + value.directorate_desc + "</option>");
            });
        }
        spinnerSelect2("remove", "mpf_directorate_id");
    });
    $("#formMPPFilter [name=mpf_type]").change();

    $("#formMPPFilter [name=mpf_directorate_id]").on('change', function() {
        spinnerSelect2("add", "mpf_department_id");
        $("#formMPPFilter [name=mpf_department_id]").html('<option></option>');
        $("#formMPPFilter [name=mpf_department_id]").change();
        $("#formMPPFilter [name=mpf_division_id]").html('<option></option>');
        $("#formMPPFilter [name=mpf_division_id]").change();
        $("#formMPPFilter [name=mpf_section_id]").html('<option></option>');
        $("#formMPPFilter [name=mpf_section_id]").change();

        let val = $(this).val();
        if (val != '' && val != null) {
            $.ajax({
                url: url_api_mika + "/master/department-by-directorate",
                type: "POST",
                data: { department_id: val },
                beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                success: function(response) {
                    $.each(response.data, function (key, value) {
                        $("#formMPPFilter [name=mpf_department_id]").append("<option value=" + value.department_id + ">" + value.department_desc + "</option>");
                    });
                }
            }).always(function() {
                spinnerSelect2("remove", "mpf_department_id");
            });
        } else {
            spinnerSelect2("remove", "mpf_department_id");
        }
    });

    $("#formMPPFilter [name=mpf_department_id]").on('change', function() {
        spinnerSelect2("add", "mpf_division_id");
        $("#formMPPFilter [name=mpf_division_id]").html('<option></option>');
        $("#formMPPFilter [name=mpf_division_id]").change();
        $("#formMPPFilter [name=mpf_section_id]").html('<option></option>');
        $("#formMPPFilter [name=mpf_section_id]").change();

        let val = $(this).val();
        if (val != '' && val != null) {
            $.ajax({
                url: url_api_mika + "/master/division-by-department",
                type: "POST",
                data: { department_id: val.join(',') },
                beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                success: function(response) {
                    $.each(response.data, function (key, value) {
                        $("#formMPPFilter [name=mpf_division_id]").append("<option value=" + value.division_id + ">" + value.division_desc + "</option>");
                    });
                }
            }).always(function() {
                spinnerSelect2("remove", "mpf_division_id");
            });
        } else {
            spinnerSelect2("remove", "mpf_division_id");
        }
    });

    $("#formMPPFilter [name=mpf_division_id]").on('change', function() {
        spinnerSelect2("add", "mpf_section_id");
        $("#formMPPFilter [name=mpf_section_id]").html('<option></option>');
        $("#formMPPFilter [name=mpf_section_id]").change();

        let val = $(this).val();
        if (val != '' && val != null) {
            $.ajax({
                url: url_api_mika + "/master/section-by-division",
                type: "POST",
                data: { division_id: val.join(',') },
                beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                success: function(response) {
                    $.each(response.data, function (key, value) {
                        $("#formMPPFilter [name=mpf_section_id]").append("<option value=" + value.section_id + ">" + value.section_desc + "</option>");
                    });
                }
            }).always(function() {
                spinnerSelect2("remove", "mpf_section_id");
            });
        } else {
            spinnerSelect2("remove", "mpf_section_id");
        }
    });

    $("#formMPPFilter").validate({
        ignore: [],
        rules: {
            mpf_type: { required: true },
            mpf_period: { required: true },
        },
        messages: {
            mpf_type: { required: "Type is required" },
            mpf_period: { required: "Period is required" },
        },
        errorPlacement: function (error, element) {
            $(element).closest(".form-group").find(".form-text").html(error.html());
        },
        success: function (element) {
            $(element).closest(".form-group").find(".form-text").html("");
        },
        submitHandler: function (form, event) {
            event.preventDefault();

            $("#formMPPFilter [type=submit]").addClass('spinner spinner-white spinner-right').attr('disabled', true);
            $('#modalMPPFilter').modal('hide');
            // $("#table-mpp").DataTable().ajax.reload();
            refreshData();
        },
    });
}

function resetFilter() {
    $('#formMPPFilter .select2-multiple').val('').change();
    $('#formMPPFilter [name=mpf_period]').datepicker("setDate", moment(new Date()).format('YYYY-MM'));
}

function refreshData() {
    showLoadingMPP();
    $("#table-mpp").DataTable().destroy();
    $("#table-mpp").attr('class', 'table border-0 w-100');
    $("#table-mpp").html(`<thead id="table-mpp-thead"></thead><tbody></tbody>`);

    setTimeout(() => {
        mppList();
    }, 500);
}

function showLoadingMPP() {
    $('#content-table-mpp-loading').show();
    $('#content-table-mpp').hide();
}

function hideLoadingMPP() {
    $('#content-table-mpp').show();
    $('#content-table-mpp-loading').hide();
}

function updateStandardMPP(el) {
    let mppOld = $(el).closest('.standard-mpp').find('[name=standard-mpp-old]');
    // let val = event.target.innerText;
    let val = $(el).html();
    if ($.isNumeric(val) && parseFloat(val) >= 0) {
        // $(el).addClass('spinner spinner-white spinner-right').attr('disabled', true);
        let index = $(el).data('index');
        let formData = {
            'job_master_id' : $(el).data('job-master'),
            'branch_id' : $(el).data('branch'),
            'standard_mpp' : val,
            'period' : $('#formMPPFilter [name=mpf_period]').val() + '-01',
        }

        $.ajax({
            url: url_media_lokal + "/setting/mpp/update",
            type: "POST",
            data: formData,
            beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
            success: function(response) {
                if (response.meta.code == 200) {
                    mppOld.val(val);
                    getToast("", "Success!", "Standard MPP has been updated", "success")

                    let actual_mpp = $(el).closest('tr').find('.actual-mpp-' + index).html();
                    let deviasi = actual_mpp - val;
                    $(el).closest('tr').find('.deviasi-' + index).html(deviasi);
                } else {
                    $(el).html(mppOld.val());
                    getToast("", "Failed!", response.meta.message , "error");
                    // errorSwal();
                }
            },
            error: function(response) {
                getToast("", "Failed!", response.meta.message , "error");
                // errorSwal();
            }
        })
        // .always(function() {
        //     $(el).removeClass('spinner spinner-white spinner-right').attr('disabled', false);
        // });
    } else {
        // errorSwal({ 'message': 'The value is not a number or not greater than zero.' })
        $(el).html(mppOld.val());
    }
}
