"use strict";

$(document).ready(function() {
    getTestCase();
    closeModalTestCase();
    validateTestCase();
});

function setcase(table_id, vid, cid, photo, fullname, vacan, apply_date, seq_id) {
    var photocan = url_photo + '/' + photo;
    $("#photo-can").attr('src', photocan);
    $("#fullname-can").html(fullname);
    $("#vacan-name").html(vacan);
    $("#formAssignTestCase [name='vacancy_id_case']").val(vid);
    $("#formAssignTestCase [name='candidate_id_case']").val(cid);
    $("#formAssignTestCase [name='apply_date_case']").val(apply_date);
    $("#formAssignTestCase [name='seq_id_case']").val(seq_id);
    $("#formAssignTestCase [name='table_id']").val(table_id);
}

function getTestCase() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        type: "POST",
        url: url_api + '/job/list-test-case',
        beforeSend: function(xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token);
        },
        success: function(data) {
            $.each(data.data, function(key, value) {
                if (value.vacancy_id != 0) {
                    $("#select2_search_test_case").append('<option value="' + value.test_case + '">' + value.vacancy_name + '</option>');
                }
            })
        }
    });
}

function closeModalTestCase() {
    $('#modalAssignTestCase').on('hidde.bs.modal', function() {
        $("#photo-can").attr('src', url_media_lokal + '/media/candidate.png');
        $("#fullname-can").html('-');
        $("#vacan-name").html('-');
        $("#formAssignTestCase [name='vacancy_id_case']").val('');
        $("#formAssignTestCase [name='candidate_id_case']").val('');
        $("#formAssignTestCase [name='apply_date_case']").val('');
        $("#formAssignTestCase [name='seq_id_case']").val('');
        $("#formAssignTestCase [name='table_id']").val('');
    })
}

function validateTestCase() {
    $("#formAssignTestCase").validate({
        ignore: [],
        rules: {
            attachment: {
                required: true,
            },
            other: {
                required: true,
            },
        },
        messages: {
            attachment: {
                required: "Attachment must be filled",
            },
            other: {
                required: "Note must be filled",
            },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(msg) {
            $('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();
            var formData = $(form).serialize();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                method: "post",
                url: "/process/interview/send-assessment",
                dataType: "json",
                data: formData,
                beforeSend: function() {
                    $('#send-assessment').addClass('spinner spinner-white spinner-right').attr('disabled', true);;
                },
                success: function(response) {
                    $('#btn-add-interview').removeClass('spinner spinner-white spinner-right').attr('disabled', false);;

                    if (response.code == 200) {
                        var table_id = $("#formAssignTestCase [name='table_id']").val();
                        $(table_id).DataTable().ajax.reload();

                        $("#modalAssignTestCase").modal('toggle');
                        getToast("send-letter", "Test Case has been Sent!", response.data, "info");
                    } else {
                        getToast("send-letter", "Test Case has been Sent!", response.message, "info");
                    }
                },
            });
        },
    });
}