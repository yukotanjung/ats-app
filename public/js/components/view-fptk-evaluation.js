"use strict";

$(document).ready(function() {
    $('#modalEvaluationFPTK').on('hidden.bs.modal', function() {
        showLoadingFPTKEvaluation();
    })
})

function viewFPTKEvaluation(id) {
    $('#modalEvaluationFPTK').modal('toggle');

    $.ajax({
        type: "POST",
        url: url_api_mika + "/job/detail-evaluation",
        data: {evaluation_id : id},
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            let fptk = {
                1: 'OK, FPTK sesuai',
                2: 'Pengiriman FPTK terlalu mendesak waktunya',
                3: 'FPTK tidak diisi dengan lengkap dan benar',
            }[response.data.fptk] ?? '-';

            let sourcing = {
                1: 'OK, sesuai time line',
                2: 'Sumber kandidat spesifik dan sulit',
                3: 'Menunggu periode kelulusan kampus',
            }[response.data.sourcing] ?? '-';
            
            let test_bidang = {
                1: 'OK, FPTK sesuai',
                2: 'Hasil Test Bidang Kerja banyak yang failed',
                3: 'Kesulitan kandidat mencari waktu untuk Test Bidang Kerja',
            }[response.data.test_bidang] ?? '-';
            
            let psikotest = {
                1: 'OK, FPTK sesuai',
                2: 'Hasil Psikotest banyak yang failed',
                3: 'Kesulitan kandidat mencari waktu untuk Psikotest',
            }[response.data.psikotest] ?? '-';
            
            let interview = {
                1: 'OK, FPTK sesuai',
                2: 'Kesibukan User mengatur jadwal interview',
                3: 'Banyak kandidat interview failed',
            }[response.data.interview] ?? '-';
            
            let nego_gaji = {
                1: 'OK, FPTK sesuai',
                2: 'Banyak kandidat tidak deal gaji',
            }[response.data.nego_gaji] ?? '-';
            
            let mcu = {
                1: 'OK, FPTK sesuai',
                2: 'Hasil MCU banyak yang unfit',
            }[response.data.mcu] ?? '-';

            $('#ef_fptk').html(fptk);
            $('#ef_fptk_summary').html(response.data.fptk_summary || '-');
            $('#ef_sourcing').html(sourcing || '-');
            $('#ef_sourcing_summary').html(response.data.sourcing_summary || '-');
            $('#ef_test_bidang').html(test_bidang || '-');
            $('#ef_test_bidang_summary').html(response.data.test_bidang_summary || '-');
            $('#ef_psikotest').html(psikotest || '-');
            $('#ef_psikotest_summary').html(response.data.psikotest_summary || '-');
            $('#ef_interview').html(interview || '-');
            $('#ef_interview_summary').html(response.data.interview_summary || '-');
            $('#ef_nego_gaji').html(nego_gaji || '-');
            $('#ef_nego_gaji_summary').html(response.data.nego_gaji_summary || '-');
            $('#ef_mcu').html(mcu || '-');
            $('#ef_mcu_summary').html(response.data.mcu_summary || '-');

            hideLoadingFPTKEvaluation();
        },
    });
}

function hideLoadingFPTKEvaluation() {
    $('#loading-evaluation-details').hide();
    $('#evaluation-details').show('350')
}

function showLoadingFPTKEvaluation() {
    $('#evaluation-details').hide();
    $('#loading-evaluation-details').show();
}