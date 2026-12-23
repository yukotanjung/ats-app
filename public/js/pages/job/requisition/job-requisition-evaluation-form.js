"use strict";

$(document).ready(function() {
    if (!checkParams(['id', 'bid'])) switchPage('Add New Menu', url_media_lokal);
    else {
        var vid = decryptParameterURL(GetURLParameter('id'));
        var bid = decryptParameterURL(GetURLParameter('bid'));

        pageTools(url_media_lokal + "/fptk/management", [
            [url_media_lokal, "Dashboard"],
            [url_media_lokal + "/job/requisition/list", "FPK Management"],
            ["#", "FPTK Evaluation Form"],
        ]);

        $('#form-fptk-evaluation .select2').select2({
            width: '100%',
        });

        fptkEvaluationForm(vid, bid);
    }
});

function fptkEvaluationForm(vid, bid) {
    $('#form-fptk-evaluation').validate({
        ignore: [],
        rules: {
            fptk : { required: true },
            sourcing : { required: true },
            test_bidang : { required: true },
            psikotest : { required: true },
            interview : { required: true },
            nego_gaji : { required: true },
            mcu : { required: true },
        },
        messages: {
            fptk : { required: "FPTK is required" },
            sourcing : { required: "Sourcing is required" },
            test_bidang : { required: "Test Bidang Kerja is required" },
            psikotest : { required: "Psikotest is required" },
            interview : { required: "Interview is required" },
            nego_gaji : { required: "Negosiasi Gaji is required" },
            mcu : { required: "Medical Check Up (MCU) is required" },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            let fptk = $(form).serializeArray();
            fptk.push({
                    name: "vacancy_id",
                    value: vid
                }, {
                    name: "branch_id",
                    value: bid
                }
            );

            $(form).find('[type=submit]').addClass('spinner spinner-white spinner-right').attr('disabled', true);
            $.ajax({
                method: 'POST',
                url: url_media_lokal + '/job/requisition/evaluation/submit',
                data: fptk,
                dataType: 'JSON',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (response.meta.code == "200") {
                        getToast("job-green", "Your FPK evaluation has been Sent!", "Your FPK evaluation has been Sent", "success")

                        var url = url_media_lokal + '/job/requisition';
                        switchPage('Add New Submenu', url);
                    } else {
                        errorSwal(response.meta);
                    }
                },
                error: function() {
                    errorSwal();
                }
            }).always(function() {
                $(form).find('[type=submit]').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
            })
        }
    });

    $("#form-vacancy-information .form-control, #form-requirements .form-control, #form-requirements .form-control-checkbox").on('change keyup', function(e) {
        $(this).valid();
    })
}
