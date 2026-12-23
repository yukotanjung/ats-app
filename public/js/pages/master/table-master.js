"use strict";

var table_name = $('#table-master');
$(document).ready(function () {
    pageTools(null, [
        [url_media_lokal, 'Dashboard'],
        [url_media_lokal + '/Master Data', 'Master Data'],
        ['#', 'Table Master'],
    ]);
    
    // table_name = getDataTableMaster("#table-master");
    // $("#table-master").DataTable({
    //     processing: true,
    //     paging: true,
    //     lengthChange: true,
    //     pagingType: "simple_numbers",
    //     lengthMenu: [
    //         [10, 25, 50, -1],
    //         [10, 25, 50, "All"],
    //     ],
    //     language: {
    //         paginate: {
    //             previous: "<i class='fa fa-angle-left' aria-hidden='true'></i>",
    //             next: " <i class='fa fa-angle-right' aria-hidden='true'></i> ",
    //         },
    //         lengthMenu: `
    //             <select class="form-control">
    //                 <option value="10">10</option>
    //                 <option value="25">25</option>
    //                 <option value="50">50</option>
    //                 <option value="100">100</option>
    //                 <option value="-1">All</option>
    //             </select>`
    //     },
    //     data: [],
    //     columns: []
    // });
    
    $("#table-name").change(function () {
        refreshData();
    });
    getTableName();
});

function getTableName() {
    spinnerSelect2('add', 'table-name');
    $('#table-name').select2({ width: '100%' });
    $.ajax({
        url: url_api_mika + "/master/mika-table",
        type: "POST",
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        success: function (response) {
            $.each(response.data, function (key, value) {
                $("#table-name").append(`<option value="` + value + `" `+ (key == 0 ? 'selected' : '') +`>` + value + `</option>`);
            })

            spinnerSelect2('remove', 'table-name');
            // $('#table-name').change();
            getDataMaster();
        },
    });
}

function getDataMaster() {
    // $("#table-master").DataTable().clear();
    $.ajax({
        type: 'POST',
        url: url_api_mika + '/master/mika-column',
        data: { table: $('#table-name option:selected').val() },
        beforeSend: function (xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function (response) {
            let data = response.data;
            let datas = data.value;
            let columns = $.map( data.column, function( val, i ) {
                return {
                    defaultContent: "-",
                    orderable: false,
                    searchable: true,
                    className: 'align-middle text-color-main-text font-size-heading-4 py-5',
                    title: val,
                    data: val,
                    name: val,
                };
            });

            // $("#table-master").DataTable().rows.add(datas);
            // $("#table-master").DataTable().draw();

            getDataTableMaster("#table-master", datas, columns);
            hideLoadingMaster();
        } 
    })
}

function refreshData() {
    showLoadingMaster();
    table_name.DataTable().destroy();
    table_name.html(`
        <thead></thead>
        <tbody></tbody>
    `);
    getDataMaster()
    // $("#table-master").DataTable().ajax.reload();
}

function showLoadingMaster() {
    $('#content-table-master-loading').show();
    $('#content-table-master').hide();
}

function hideLoadingMaster() {
    $('#content-table-master').show();
    $('#content-table-master-loading').hide();
}