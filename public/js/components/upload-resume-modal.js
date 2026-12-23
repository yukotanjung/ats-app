'use strict';

var arr_c_email = [];

function showBtnAddEmail(el) {
    $(el).closest('.form-group').find('.form-text').html('');
    $(el).removeClass('border-radius-8');
    $(el).closest('.input-group').find('.input-group-append').show();
}

function hideBtnAddEmail(el) {
    $(el).addClass(' border-radius-8');
    $(el).closest('.input-group').find('.input-group-append').hide();
}

$(document).ready(function() {
    $('#c_source_modal').select2();

    $.ajax({
        url: url_api + "/master/all-master-dynamic",
        type: "POST",
        data: {
            employee: '1',
        },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $("#form-send-link [name=employee]").empty();
            $.each(response.data.employee, function (key, value) {
                $("#form-send-link [name=employee]").append("<option value=" + value.employee_id + ">" + value.email + "</option>");
            });
            $('#form-send-link .select2').not('.select2-multiple').select2({width: '100%', allowClear: true});
        },
    });

    $("#form-send-link").validate({
        rules: {
            employee: {
                required: true
            },
            c_email_modal: {
                required: true,
                email: true,
            },
        },
        messages: {
            employee: {
                required: "This field is required"
            },
            c_email_modal: {
                required: "This field is required",
                email: "Please enter a valid email address"
            },
        },
        errorPlacement: function(error, element) {
            if (arr_c_email.length < 1) {
                $(element).closest('.form-group').find('.form-text').html(error.html());
                hideBtnAddEmail(element);
            }
        },
        success: function(msg) {
            var element = $('[name="c_email_modal"]');
            showBtnAddEmail(element);

            var c_email = $(element).val();
            $('.input-group-append').find('.btn').off('click').on('click', function() {
                if (!element.valid()) $(element).closest('.form-group').find('.form-text').html('Please enter a valid email address');
                else if ($.inArray(c_email, arr_c_email) === -1) {
                    $('#candidate-email-list').append(`
                            <td class="cel-item m-0 py-0 pl-0 pr-2">
                                <div class="border-radius-pill border-primary-green-500 text-color-primary-green-500 font-size-content-caption-medium text-nowrap m-0 px-4 py-2">
                                    <span class="cel-email pr-2">` + c_email + `</span>
                                    <span class="cel-btn cursor-pointer">
                                        <svg width="20" height="21" viewBox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M17.5831 4.74998L15.7498 2.91669L9.99982 8.75002L4.2498 2.91669L2.4165 4.74998L8.24984 10.5L2.4165 16.25L4.2498 18.0833L9.99982 12.25L15.7498 18.0833L17.5831 16.25L11.7498 10.5L17.5831 4.74998Z" fill="#00C867"/>
                                        </svg>
                                    </span>
                                </div>
                            </td>
                        `).find('.cel-btn').on('click', function() {
                        var parent = $(this).closest('.cel-item');
                        arr_c_email = $.grep(arr_c_email, function(value) {
                            return value != parent.find('.cel-email').html();
                        });
                        parent.remove();
                    });

                    arr_c_email.push(c_email);
                    $('[name="c_email_modal"]').val('');
                    hideBtnAddEmail(element);
                } else $(element).closest('.form-group').find('.form-text').html('Email is already added');
            });
        },
        submitHandler: function(form, event) {
            event.preventDefault();
            // var c_source = $('[name="c_source_modal"]');
            var c_email = $('[name="c_email_modal"]');

            // if (!c_source.valid()) c_source.closest('.form-group').find('.form-text').html('This field is required');
            if (arr_c_email.length < 1) c_email.closest('.form-group').find('.form-text').html('Please add at least one email address');
            else {
                $('#modalSendLinkConfirmation').modal('toggle').on('shown.bs.modal');
            }
        },
    });

    $('#btn-confirm').on('click', function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var c_source = $('[name="c_source_modal"]').val();
        $.ajax({
            type: "POST",
            url: '/candidate/resume/send-link',
            dataType: 'json',
            data: {
                employee: $("#form-send-link [name=employee]").val(),
                arr_c_email: arr_c_email,
                c_source: c_source,
            },
            beforeSend: function() {
                $('#btn-confirm').addClass('spinner spinner-white spinner-right').attr('disabled', true);;
            },
            success: function(response) {
                $('#btn-confirm').removeClass('spinner spinner-white spinner-right').attr('disabled', false);;
                if (response.code == '200') {
                    getToast("send-blue", "Upload resume email has been sent!", "Upload resume email has been sent!", "info");
                    $('#modalSendLink').modal('hide');
                    $('#modalSendLinkConfirmation').modal('hide');
                    $('#candidate-email-list').html('');
                    arr_c_email = [];
                } else {
                    getToast("send-blue", "Upload resume email has been sent!", response.data, "error");
                }
            }
        });
    })

    var el = $('[name="c_email_modal"]');
    $(el).on('keyup change', function() {
        if ($(el).valid()) {
            showBtnAddEmail(el);
        }
    });
})
