"use strict";

$(document).ready(function() {
    $('#modalMatch').on('hidden.bs.modal', function() {
        showLoadingCandidateMatch();
    })
})

function viewVacancyDetail(vid, cid, el) {
    $('#modalMatch').modal('toggle');

    $.ajax({
        type: "POST",
        url: url_api_mika + "/candidate/match",
        data: { 
            vacancy_id : vid,
            candidate_id : cid,
        },
        beforeSend: function(xhr) { 
            xhr.setRequestHeader('Authorization', 'Bearer ' + token) 
        },
        success: function(response) {
            let match_percentage = response.data.match_percentage;
            if (match_percentage >= 50) {
                $(el).attr('class', 'cursor-pointer badge badge-pill bg-secondary-green-400 font-weight-bold text-white py-2 px-3 text-center w-fit-content');
            } else {
                $(el).attr('class', 'cursor-pointer badge badge-pill bg-secondary-red font-weight-bold text-white py-2 px-3 text-center w-fit-content');
            }
            $(el).html(match_percentage +'% Match');

            let data = response.data.result;

            // mandatory requirements
            let mandatory_requirements_html = [];
            $.map(data, function(value, key) {
                if (value.required === "true") {
                    mandatory_requirements_html.push(generateData(value, key, mandatory_requirements_html));
                    // return { [key]: value };
                }
            });
            $('#tbody-mandatory-requirements').html(mandatory_requirements_html.join(''))

            // requirements
            let requirements_html = [];
            $.map(data, function(value, key) {
                if (value.required === "false") {
                    requirements_html.push(generateData(value, key, requirements_html));
                    // return { [key]: value };
                }
            });
            $('#tbody-requirements').html(requirements_html.join(''))

            function generateData(value, key, html) {
                let checkbox_requirement = ({
                    'blind': 'Iya',
                    'str': 'Iya',
                    'brevet': 'Iya',
                    'btcls': 'Iya',
                    'ppgdon': 'Iya',
                    'iso': 'Iya',
                    'cert': 'Iya',
                })[key] ?? null;

                let checkbox_data = ({
                    'blind': (value.data || '-'),
                    'str': (value.data || '-'),
                    'brevet': (value.data || '-'),
                    'btcls': (value.data || '-'),
                    'ppgdon': (value.data || '-'),
                    'iso': (value.data || '-'),
                    'cert': (value.data || '-'),
                })[key] ?? null;
                
                var status = value.status == 'passed' 
                    ? `<span class="badge badge-pill bg-secondary-green-400 font-size-heading-5 font-weight-bold d-flex align-items-center gap-8 text-white py-2"><i class="fa fa-check-circle text-white"></i> Qualified</span>`
                    : `<span class="badge badge-pill bg-secondary-red font-size-heading-5 font-weight-bold d-flex align-items-center gap-8 text-white py-2"><i class="fa fa-times-circle text-white"></i> Unqualified</span>`

                var requirement = '';
                if (typeof value.requirement === 'object' && Array.isArray(value.requirement)) {
                    requirement = (value.requirement).join(', ');
                } else if (typeof value.requirement === 'object') {
                    requirement = $.map(value.requirement, function(value, key) {
                        return value;
                    }).join(' - ');
                } else {
                    requirement = value.requirement;
                }

                let type = ({
                    'gender': 'Gender',
                    'age': 'Age',
                    'major': 'Pendidikan',
                    'education': 'Strata',
                    'gpa': 'IPK',
                    'experience': 'Pengalaman',
                    'blind': 'Tidak Buta Warna',
                    'str': 'Memiliki STR yang Masih Berlaku',
                    'brevet': 'Memiliki Sertifikat Brevet yang Masih Berlaku',
                    'btcls': 'Memiliki Sertifikat Pelatihan BTCLS yang Masih Berlaku',
                    'ppgdon': 'Memiliki Sertifikat PPGDON yang Masih Berlaku',
                    'iso': 'Memiliki Sertifikat ISO yang Masih Berlaku',
                    'cert': 'Memiliki Sertifikat Ruang Khusus yang Masih Berlaku',
                })[key] ?? '-';

                html.push(`
                    <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                        <td class="text-color-main-text font-size-heading-5 w-30">`+ (type || '-') +`</td>
                        <td class="text-color-main-text font-size-heading-5 w-30">`+ (checkbox_requirement || (requirement || '-')) +`</td>
                        <td class="text-color-main-text font-size-heading-5 w-30">`+ (checkbox_data || (value.data || '-')) +`</td>
                        <td class="text-color-main-text font-size-heading-5 w-10">`+ (status || '-') +`</td>
                    </tr>
                `);

                return html;
            }

            hideLoadingCandidateMatch();
        },
    });
}

function hideLoadingCandidateMatch() {
    $('#loading-candidate-match').hide();
    $('#candidate-match').show('350')
}

function showLoadingCandidateMatch() {
    $('#candidate-match').hide();
    $('#loading-candidate-match').show();
    $('#tbody-mandatory-requirements').empty();
    $('#tbody-requirements').empty();
}