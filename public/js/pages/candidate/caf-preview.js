"use strict";

$(document).ready(function() {
    if (!checkParams(['id'])) switchPage('Add New Menu', url_media_lokal);
    else {
        var id = decryptParameterURL(GetURLParameter('id'));

        pageTools(url_media_lokal + '/candidate/profile?id='+GetURLParameter('id'), [
            [url_media_lokal, 'Dashboard'],
            ['#', 'Candidate'],
            [url_media_lokal + '/candidate/profile?id='+GetURLParameter('id'), 'Candidate Profile'],
        ]);

        getCandidate(id);
        generatePDF(id);
    }
});

// Get Candidate detail's
function getCandidate(id) {
    // $('#btn-view-profile').attr('href', '/candidate/profile?id=' + cid);

    $.ajax({
        url: url_api + "/candidate/detail-candidate",
        type: "POST",
        dataType: "json",
        data: { candidate_id: id },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $('#candidate_photo').attr('src', url_photo + '/' + response.data.photo);
            $('#candidate_name').html(response.data.full_name);
            $('#candidate_gender').html(response.data.gender);
            $('#candidate_age').html(response.data.age);
            $('#candidate_phone').html(response.data.phone);
            $('#candidate_email').html(response.data.email);
            $('#candidate_location').html(response.data.city_name + ', ' + response.data.province_name);

            $('#loading-candidate').hide();
            $('#candidate').show();

            $("#full_name").val(response.data.full_name);
            $("#email_send").val(response.data.email);
        },
    });
}

function generatePDF(id) {
    $.ajax({
        url:"/candidate/application/generate-caf",
        type: "POST",
        dataType: "json",
        data: { candidate_id: id },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            if (response.status == 'success') {
                $('#caf-pdf').prop('src', response.url);
                setTimeout(() => {
                    deletePDF(response.filename);
                }, 2000);
                $('#no-data').prop('hidden', true);

            }else{
                $('#caf-pdf').prop('hidden', true);
                $('#no-data').prop('hidden', false);
            }

        },
    });

    var deletePDF = function(filename) {
        $.ajax({
            method: "get",
            url: "/candidate/application/delete-pdf",
            dataType: "json",
            data: { filename: filename },
            success: function(response) {
            },
        });
    }
}

