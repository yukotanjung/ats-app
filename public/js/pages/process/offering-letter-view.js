'use strict';

$(document).ready(function() {
    if (!checkParams(['id', 'vid', 'coid'])) switchPage('Add New Menu', url_media_lokal);
    else {
        var id = GetURLParameter('id'),
            coid = GetURLParameter('coid'),
            vid = GetURLParameter('vid');

        pageTools(url_media_lokal + '/process/offering-letter', [
            [url_media_lokal, 'Dashboard'],
            ['#', 'Process'],
            [url_media_lokal + '/process/offering-letter', 'Offering Letter'],
            ['#', 'View Offering Letter'],
        ]);
        
        getOL(coid);
        undoCancelOffering(coid);

        $('#btn-edit-offering').attr('href', '/process/offering-letter/form/edit?coid=' + coid + '&id=' + id + '&vid=' + vid);
    }
});

// Get Offering Letter Deatail's
function getOL(coid) {
    $.ajax({
        method: "post",
        url: url_media_lokal + "/process/offering-letter/generate-pdf",
        dataType: "json",
        data: { candidate_offering_id: decryptParameterURL(coid) },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            console.log(response, "response");
            $('#offering-letter-pdf').prop('src', response.url);

            if (response.status == 'success') 
                setTimeout(() => { 
                    deletePDF(response.filename) 
                }, 2000)
        },
    });

    // Delete temporary file
    var deletePDF = function(filename) {
        $.ajax({
            method: "get",
            url: url_media_lokal + "/offering/letter/delete-pdf",
            dataType: "json",
            data: { filename: filename },
            beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
            success: function(response) {},
        });
    }

}

// Cancel Offering Letter
function undoCancelOffering(coid) {
    $('#btn-cancel-offering').click(function() {
        closeDropdown();

        Swal.fire({
            title: "Are you sure?",
            text: "you want to cancel this offering lettter",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes"
        }).then(function(result) {
            if (result.isConfirmed) showLoadingSwal();
            if (result.value) {
                $.ajax({
                    type: "POST",
                    url: url_media_lokal + '/process/offering-letter/cancel',
                    data: { candidate_offering_id: decryptParameterURL(coid) },
                    beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                    success: function(response) {
                        if (response.code == 200) {
                            getToast('power-red', 'Offering Letter has been Cancel!', 'Candidate Status has been Updated', 'error');
                            $("#table-offering").DataTable().ajax.reload();
                            switchPage('Add New Submenu', url_media_lokal + '/process/offering-letter');
                        } else {
                            errorSwal(response);
                        }
                    },
                    error: function(xhr) {
                        errorSwal()
                    }
                }).always(function() {
                    swal.close();
                });
            } else {
                swal.close();
            }
        });
    });
}