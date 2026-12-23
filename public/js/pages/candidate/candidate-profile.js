"use strict";
// const { includes } = require("lodash");

$(document).ready(function () {
    if (!checkParams(['id'])) switchPage('Add New Menu', url_media_lokal);
    else {
        var id = decryptParameterURL(GetURLParameter('id'));
        var vid = checkParams(['id']) ? decryptParameterURL(GetURLParameter('vid')) : false;

        if (vid)
            readApplication(id, vid);

        pageTools(null, [
            [url_media_lokal, 'Dashboard'],
            ['#', 'Candidate'],
            ['#', 'Candidate Profile'],
        ]);

        getCandidate(id);
        // $("#btn-send-caf").prop("href", "/candidate-application-form?ep="+employer_id+"&ci="+GetURLParameter('id'));
        $("#btn-download-caf").prop("href", "/candidate/application/preview-caf-pdf?id=" + GetURLParameter('id'));
        // $('#btn-biodata-pdf').click(function () {
        //     // printBiodata(id)
        //     window.open(url_api_cs + '/storage/' + response.data.cv);
        // });
    }
});

function printBiodata(candidate_id) {
    let url = url_media_lokal + `/candidate/biodataPDF?candidate_id=` + candidate_id;
    // console.log(url)

    window.open(url);
}

// Get candidate detail's
function getCandidate(id) {
    $.ajax({
        url: url_api_mika + "/candidate/profile",
        type: "POST",
        dataType: "json",
        data: {
            candidate_id: id
        },
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        success: function (response) {
            var candidate_last_exp = (response.data.experience.length > 0) ? response.data.experience[response.data.experience.length - 1]['position'] : '<i class="text-color-text-2 font-size-heading-4 m-0 p-0">(No recent experience)</i>';
            var full_name = response.data.full_name;
            var email = response.data.email
            $('#candidate_photo').attr('src', url_api_cs + '/storage/' + response.data.photo);
            $('#candidate_name').html(response.data.full_name);
            $('#candidate_last_exp').html(candidate_last_exp);
            $('#candidate_gender').html(response.data.gender);
            $('#candidate_age').html(response.data.age);
            $('#candidate_phone').html(response.data.phone);
            $('#candidate_email').html(response.data.email);
            $('#candidate_location').html(response.data.city_name + ', ' + response.data.province_name);
            $('#title_candidate_gender').attr('title', response.data.gender)
            $('#title_candidate_age').attr('title', response.data.age)
            $('#title_candidate_phone').attr('title', response.data.phone)
            $('#title_candidate_email').attr('title', response.data.email)
            $('#title_candidate_location').attr('title', response.data.city_name + ', ' + response.data.province_name)
            $('#btn-chat').attr('href', url_media_lokal + `/chat?cid=` + encryptParameterURL(response.data.candidate_id) +
                `&photo=` + encryptParameterURL(response.data.photo) +
                `&name=` + encryptParameterURL(response.data.full_name));
                // $('#btn-biodata-pdf').attr('href', url_media_lokal + `/candidate/biodataPDF?candidate_id=` + (response.data.candidate_id)).attr('target', '_blank');
                
            if(response.data.cv == ''){
                $('#btn-biodata-pdf').addClass('d-none');
            } else { 
                $('#btn-biodata-pdf').attr('href', url_api_cs + '/storage/' + response.data.cv).attr('target', '_blank');   
            }
            
                
                
            $('#loading-candidate').hide();
            $('#candidate').fadeIn(250);

            // biodata 1
            // var language = '-';
            // if (response.data.language.length > 0) {
            //     var arrLanguage = [];
            //     $(response.data.language).each(function (key, val) {
            //         arrLanguage[key] = val.language_desc;
            //     });
            //     language = arrLanguage.join(",");
            // }
            $('#bd1_name').html(response.data.full_name || '-');
            $('#bd1_gender').html(response.data.gender || '-');
            $('#bd1_place').html(response.data.pob || '-');
            $('#bd1_birth').html(response.data.dob == "0000-00-00" || response.data.dob == "1970-01-01" ? "-" : response.data.dob);
            $('#bd1_age').html(response.data.age || '-');
            $('#bd1_merried').html(response.data.marital_status_desc || '-');
            $('#bd1_religion').html(response.data.religion_desc || '-');

            $('#bd1_ktp').html(response.data.id_number || '-');
            $('#bd1_location_ktp').html(response.data.ktp_publish_location || '-');
            $('#bd1_tgl_terbit_ktp').html(response.data.ktp_publish_date == "0000-00-00" || response.data.ktp_publish_date == "1970-01-01"  ? "-" : response.data.ktp_publish_date);

            // if (response.data.str == 1) {
            //     $('#bd1_nama_mitra').html(response.data.str_number || '-');
            //     $('#bd1_bagian_mitra').html(response.data.str_publish_location || '-');
            //     $('#bd1_jabatan_mitra').html(response.data.str_publish_date || '-');
            //     $('#bd1_lokasi_mitra').html(response.data.str_end_date || '-');
            // } else {
            //     $('#bd1_memiliki_str, #bd1_no_str, #bd1_lokasi_terbit_str, #bd1_tgl_terbit_str, #bd1_tgl_str_habis').hide();
            // }
            $('#bd1_memiliki_str').html(response.data.str == 1 ? 'Ya' : 'Tidak');
            $('#bd1_no_str').html(response.data.str_number || '-');
            $('#bd1_lokasi_terbit_str').html(response.data.str_publish_location || '-');
            $('#bd1_tgl_terbit_str').html(response.data.str_publish_date == "0000-00-00" || response.data.str_publish_date == "1970-01-01" ? "-" : response.data.str_publish_date);
            $('#bd1_tgl_str_habis').html(response.data.str_end_date == "0000-00-00" || response.data.str_end_date == "1970-01-01" ? "-" : response.data.str_end_date);

            $('#bd1_alamat').html(response.data.ktp_address || '-');
            $('#bd1_rt').html(response.data.ktp_rtrw || '-');
            $('#bd1_kota').html(response.data.ktp_city_name || '-');
            $('#bd1_kec').html(response.data.ktp_district_name || '-');
            $('#bd1_provinsi').html(response.data.ktp_region_name || '-');
            $('#bd1_negara').html(response.data.ktp_country || '-');
            $('#bd1_kode_pos').html(response.data.ktp_postal_code || '-');

            $('#bd1_alamat_domi').html(response.data.home_address || '-');
            $('#bd1_rt_domi').html(response.data.rtrw || '-');
            $('#bd1_kota_domi').html(response.data.dom_city_name || '-');
            $('#bd1_kec_domi').html(response.data.dom_district_name || '-');
            $('#bd1_prov_domi').html(response.data.dom_region_name || '-');
            $('#bd1_negara_domi').html(response.data.country || '-');
            $('#bd1_kode_pos_domi').html(response.data.postal_code || '-');

            var number = 1;
            response.data.education.forEach((element, index) => {
                let html =
                    `<table>
                        <tr>
                            <td>${number}.</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-10">Nama Institusi Pendidikan</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 vacancy-details w-60">` + (element.institution_name || '-') + `</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Strata Pendidikan</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + (element.educ_desc || '-') + `</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Jurusan Pendidikan</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + (element.major_desc || '-') + `</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Tahun Mulai</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + (dateFormat8(element.start_year) || '-') + `</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Tahun Lulus</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + (dateFormat8(element.end_year) || '-') + `</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">IPK</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + (element.gpa || '-') + `</td>
                        </tr>
                    </table>`;
                number++;
                if (index == 0) {
                    html = "<div id='education' aria-labelledby='headingOne' data-parent='#accordionExample'>" + html + "</div>"
                    $('#pendidikan_arrayFrst').append(html);
                } else {
                    $('#pendidikan_array').append(html);
                }

            });
            // $('#vd_nama_institusi').html(response.data.education.institution_name || '-');
            // $('#vd_pendidikan').html(response.data.education.educ_desc || '-');
            // $('#vd_jurusan').html(response.data.education.major_desc || '-');
            // $('#bd1_thn_masuk').html(response.data.education.start_year || '-');
            // $('#bd1_thn_lulus').html(response.data.education.end_year || '-');
            // $('#bd1_ipk').html(response.data.education.gpa || '-');

            var number = 1;
            response.data.course.forEach((element, index) => {
                let start_year    = element.start_year == "0000-00-00" || element.start_year == "1970-01-01" ? "-" : element.start_year
                let end_year      = element.end_year == "0000-00-00" || element.end_year == "1970-01-01" ? "-" : element.end_year

                let pelatihan =
                    `<table>
                        <tr>
                            <td>${number}.</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Nama Pelatihan</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + (element.topic || '-') + `</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Penyelenggara</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + (element.organized_by || '-') + `</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Tahun Mulai</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + start_year + `</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Tahun Selesai</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + end_year + `</td>
                        </tr>
                    </table>`;
                number++;
                if (index == 0) {
                    pelatihan = "<div id='sertifikasi' aria-labelledby='headingtwo' data-parent='#accordionSertif'>" + pelatihan + "</div>"
                    $('#pelatihan_arrayFrst').append(pelatihan);
                } else {
                    $('#pelatihan_array').append(pelatihan);
                }
            });
            // $('#bd1_pelatihan').html(response.data.course.topic || '-');
            // $('#bd1_penyelenggara').html(response.data.course.organized_by || '-');
            // $('#bd1_tahun_mulai').html(response.data.course.start_year || '-');
            // $('#bd1_tahun_selesai').html(response.data.course.end_year || '-');

            var number = 1;
            response.data.experience.forEach((element, index) => {
                let start_year    = element.start_year == "0000-00-00" || element.start_year == "1970-01-01" ? "-" : element.start_year
                let end_year      = element.end_year == "0000-00-00" && element.until_now == "1" ? "Until Now" : element.end_year

                let pengalaman_kerja =
                    `<table>
                        <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                            <td>${number}.</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Nama Perusahaan</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + (element.company_name || '-') + `</td>
                        </tr>
                        <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                            <td></td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Lokasi Perusahaan</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + (element.company_address || '-') + `</td>
                        </tr>
                        <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                            <td></td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Industri Perusahaan</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + (element.industry_desc || '-') + `</td>
                        </tr>
                        <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                            <td></td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Status Kepegawaian</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + (element.contract_desc || '-') + `</td>
                        </tr>
                        <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                            <td></td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Posisi Kerja</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + (element.position || '-') + `</td>
                        </tr>
                        <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                            <td></td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Mulai Bekerja Dari</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + start_year + `</td>
                        </tr>
                        <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                            <td></td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Sampai Dengan</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + end_year + `</td>
                        </tr>
                        <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                            <td></td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Gaji Terakhir</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + (formatCurrencyText(element.last_drawn_salary) || '-') + `</td>
                        </tr>
                        <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                            <td></td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Alasan Keluar</td>
                            <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                            <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details">` + (element.reason_for_leaving || '-') + `</td>
                        </tr>
                    </table>`;
                number++;
                if (index == 0) {
                    pengalaman_kerja = "<div id='experience' aria-labelledby='headingExp' data-parent='#accordionExp'>" + pengalaman_kerja + "</div>"
                    $('#pengalamanfrst').append(pengalaman_kerja);
                } else {
                    $('#pengalaman').append(pengalaman_kerja);
                }
            });
            // $('#bd1_experience').html(response.data.experience == 0 ? 'Ya' : 'Tidak');
            // $('#bd1_nama_perusahaan').html(response.data.experience.company_name || '-');
            // $('#bd1_lokasi').html(response.data.experience.company_address || '-');
            // $('#bd1_industri').html(response.data.experience.industry_desc || '-');
            // $('#bd1_kepegawaian').html(response.data.experience.contract_desc || '-');
            // $('#bd1_posisi').html(response.data.experience.position || '-');
            // $('#bd1_mulai_kerja').html(response.data.experience.start_year || '-');
            // $('#bd1_akhir_kerja').html(response.data.experience.end_year || '-');
            // $('#bd1_gaji').html(response.data.experience.last_drawn_salary || '-');
            // $('#bd1_alasan').html(response.data.experience.reason_for_leaving || '-');

            $('#bd1_no_hp').html(response.data.phone || '-');
            $('#bd1_email').html(response.data.email || '-');
            $('#bd1_tinggi').html(response.data.height || '-');
            $('#bd1_berat').html(response.data.weight || '-');
            $('#bd1_lembur_mitra').html(response.data.working_overtime == 1 ? 'Ya' : 'Tidak');
            $('#bd1_weekend_mitra').html(response.data.working_holiday == 1 ? 'Ya' : 'Tidak');
            $('#bd1_shift_mitra').html(response.data.working_shift == 1 ? 'Ya' : 'Tidak');
            $('#bd1_cabang_mitra').html(response.data.all_branch == 1 ? 'Ya' : 'Tidak');
            $('#bd1_gaji_gross').html(formatCurrencyText(response.data.expected_salary) || '-');
            $('#bd1_tgl_gabung').html(response.data.join_date == "0000-00-00" || response.data.join_date == "1970-01-01"  ? "-" : response.data.join_date);

            $('#bd1_cert1').html(response.data.brevet ? '<a href="https://assets.jobseeker.software/uploads/candidate/document/'+response.data.brevet_file+'"><i class="fa fa-link" style="font-size: 11px;color:#0a84ff !important"></i> File</a>' : '-');
            $('#bd1_cert2').html(response.data.btcls ? '<a href="https://assets.jobseeker.software/uploads/candidate/document/'+response.data.btcls_file+'"><i class="fa fa-link" style="font-size: 11px;color:#0a84ff !important"></i> File</a>' : '-');
            $('#bd1_cert3').html(response.data.ppgdon ? '<a href="https://assets.jobseeker.software/uploads/candidate/document/'+response.data.ppgdon_file+'"><i class="fa fa-link" style="font-size: 11px;color:#0a84ff !important"></i> File</a>' : '-');
            $('#bd1_cert4').html(response.data.iso ? '<a href="https://assets.jobseeker.software/uploads/candidate/document/'+response.data.iso_file+'"><i class="fa fa-link" style="font-size: 11px;color:#0a84ff !important"></i> File</a>' : '-');
            $('#bd1_cert5').html(response.data.cert ? '<a href="https://assets.jobseeker.software/uploads/candidate/document/'+response.data.cert_file+'"><i class="fa fa-link" style="font-size: 11px;color:#0a84ff !important"></i> File</a>' : '-');

            $('#bd1_hubungan_karyawan_mitra').html(response.data.referral ? 'Ya' : 'Tidak');
            let relation = {
                1: 'Teman',
                2: 'Saudara Kandung',
                3: 'Saudara Dari Ayah',
                4: 'Saudara Dari Ibu',
            } [response.data.referral_relation] ?? '-';
            $('#bd1_ya').html(relation);
            $('#bd1_nama_mitra').html(response.data.referral_name || '-');
            $('#bd1_bagian_mitra').html(response.data.referral_division || '-');
            $('#bd1_jabatan_mitra').html(response.data.referral_position || '-');
            $('#bd1_lokasi_mitra').html(response.data.referral_location || '-');

            // Biodata 2
            $('#candidate_education').empty();

            $('#bd2_nama').html(response.data.emergency.contact_name || '-');
            $('#bd2_gender').html(response.data.emergency.gender || '-');
            $('#bd2_no_hp').html(response.data.emergency.phone || '-');
            $('#bd2_alamat_dom').html(response.data.emergency.address || '-');
            $('#bd2_hub').html(response.data.emergency.relation || '-');

            $('#bd2_bank_detail_type').html(response.data.bank_type || '-');
            $('#bd2_paye').html(response.data.bank_payee || '-');
            $('#bd2_bank_country').html(response.data.bank_country || '-');
            $('#bd2_bank_key').html(response.data.bank_key || '-');
            $('#bd2_bank_acc').html(response.data.bank_account || '-');
            $('#bd2_payemnt').html(response.data.payment_method || '-');
            $('#bd2_payment_curr').html(response.data.payment_currency || '-');

            $('#bd2_no_kk').html(response.data.no_kk || '-');
            $('#bd2_lokasi_kk').html(response.data.kk_publish_location || '-');
            $('#bd2_tgl_terbit_kk').html(response.data.kk_publish_date || '-');
            $('#bd2_suku').html(response.data.ethnic || '-');

            $('#bd2_no_npwp').html(response.data.npwp_number || '-');
            $('#bd2_tgl_reg_npwp').html(response.data.npwp_register_date || '-');

            var number = 1;
            response.data.family.forEach((element, index) => {
                let family = '';
                // switch (element.relationship_id) {
                //     case 1:
                //         family = 'Pasangan';
                //         break;
                //     case 2:
                //         family = 'Anak';
                //         break;
                //     case 3:
                //         family = 'Ayah';
                //         break;
                //     case 4:
                //         family = 'Ibu';
                //         break;
                //     default:
                //         break;
                // }
                family =
                    `<table>
                    <tr>
                        <td>${number}.</td>
                        <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Hubungan Keluarga</td>
                        <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                        <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_hub_kel">` + element.relationship_desc_id + `</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Nama Lengkap</td>
                        <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                        <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" >` + (element.name || '-') + `</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Jenis Kelamin</td>
                        <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                        <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" >` + (element.gender || '-') + `</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Tempat Lahir</td>
                        <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                        <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" >` + (element.pob || '-') + `</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Tanggal Lahir</td>
                        <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                        <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" >` + (element.dob == "0000-00-00" || element.dob == "1970-01-01"  ? "-" : element.dob) + `</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Pekerjaan</td>
                        <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                        <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" >` + (element.occupation || '-') + `</td>
                    </tr>
                    </table>`
                number++;
                if (index == 0) {
                    family = "<div id='keluarga' aria-labelledby='headingExp' data-parent='#accordionFam'>" + family + "</div>"
                    $('#jenis_familyFrst').append(family)
                } else {
                    $('#jenis_family').append(family)
                }
            });
            // $('#bd2_hub_kel').html(response.data.family.relationship_id == 1 ? 'Ya' : 'Tidak');
            // $('#bd2_nama_kel').html(response.data.family.name || '-');
            // $('#bd2_gender_kel').html(response.data.family.gender || '-');
            // $('#bd2_place_kel').html(response.data.family.pob || '-');
            // $('#bd2_tgl_lahir_kel').html(response.data.family.dob || '-');
            // $('#bd2_pekerjaan_kel').html(response.data.family.occupation || '-');

            $('#bd2_bpjs_kerja').html(response.data.bpjs_tk || '-');
            $('#bd2_bpjs_sehat').html(response.data.bpjs_kes || '-');
            $('#bd2_bpjs_sehat_class').html(response.data.bpjs_kes_class || '-');

            $('#bd2_uk_baju').html(response.data.clothes_size || '-');
            $('#bd2_uk_celana').html(response.data.pants_size || '-');
            $('#bd2_uk_sepatu').html(response.data.shoes_size || '-');
            $('#bd2_gol_darah').html(response.data.blood_type || '-');

            if (response.data.wear_glasses == 1) {
                $('#bd2_kacamata').html('Ya');
                $('#bd2_minus_left').html(response.data.minus_glasses_left || '-');
                $('#bd2_minus_right').html(response.data.minus_glasses_right || '-');
                $('#bd2_plus_left').html(response.data.plus_glasses_left || '-');
                $('#bd2_plus_right').html(response.data.plus_glasses_right || '-');
                $('#bd2_silinder_left').html(response.data.cylinder_glasses_left || '-');
                $('#bd2_silinder_right').html(response.data.cylinder_glasses_right || '-');
            } else {
                $('#bd2_kacamata, #bd2_minus_left, #bd2_minus_right, #bd2_plus_left, #bd2_plus_right, #bd2_silinder_left, #bd2_silinder_right').hide();
            }
            // $('#bd2_kacamata').html(response.data.wear_glasses == 1 ? 'Ya' : 'Tidak');
            // $('#bd2_minus_left').html(response.data.minus_glasses_left || '-');
            // $('#bd2_minus_right').html(response.data.minus_glasses_right || '-');
            // $('#bd2_plus_left').html(response.data.plus_glasses_left || '-');
            // $('#bd2_plus_right').html(response.data.plus_glasses_right || '-');
            // $('#bd2_silinder_left').html(response.data.cylinder_glasses_left || '-');
            // $('#bd2_silinder_right').html(response.data.cylinder_glasses_right || '-');
            $('#bd2_merokok').html(response.data.smoker == 1 ? 'Ya' : 'Tidak');

            // if (response.data.education.length > 0) {
            //     $(response.data.education).each(function (key, val) {
            //         var hr = (key == response.data.education.length - 1) ? '' : '<hr>';
            //         var mb = (key == response.data.education.length - 1) ? 'pb-0' : 'pb-8';

            //         $('#candidate_education').append(`
            //             <table class="table w-50 ` + mb + `">
            //                 <tr>
            //                     <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">Education</td>
            //                     <td class="font-size-paragraphs-h4 text-color-secondary-blue-600 border-0 pl-0">` + val.educ_desc_en + `</td>
            //                 </tr>
            //                 <tr>
            //                     <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">University</td>
            //                     <td class="font-size-paragraphs-h4 text-color-main-text border-0 pl-0">` + val.institution_name + `</td>
            //                 </tr>
            //                 <tr>
            //                     <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">Major</td>
            //                     <td class="font-size-paragraphs-h4 text-color-main-text border-0 pl-0">` + val.major + `</td>
            //                 </tr>
            //                 <tr>
            //                     <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">GPA</td>
            //                     <td class="font-size-paragraphs-h4 text-color-main-text border-0 pl-0">` + val.gpa + `</td>
            //                 </tr>
            //             </table>` + hr);
            //     });
            // } else {
            //     $('#candidate_education').append(`<p class="font-size-paragraphs-h4 text-color-main-text text-center my-10">No Data Available</p>`)
            // }

            // resume
            // console.log(response.data.cv, "CV")
            var resume = response.data.cv;
            var url_resume = "https://assets.jobseeker.software/uploads/candidate/resume";
            if (resume != '') {
                var ext = resume.substr(resume.length - 3);
                if (ext == 'pdf' || ext == 'jpg' || ext == 'png') {
                    $('#candidate_cv').attr('src', url_resume + '/' + response.data.cv + '#zoom=100');
                }
            }
            // if (response.data.video != '') {
            //     $('#video_resume').append(`
            //         <iframe height="315" src="` + url_resume + `/video/` + response.data.video + `#zoom=100" class="mt-4 iframe-video w-100"></iframe>
            //     `);
            // }

            // experience
            $('#candidate_experience').empty();
            if (response.data.experience.length > 0) {
                $(response.data.experience).each(function (key, val) {
                    // <div class="pb-5">
                    //     <img src="` + url_media_lokal + `/media/project-logos/8.png" class="align-self-start img-fluid"/>
                    // </div>
                    var hr = (key == response.data.experience.length - 1) ? '' : '<hr>';
                    var mb = (key == response.data.experience.length - 1) ? 'pb-0' : 'pb-8';
                    var working_location = val.city_name == null || val.city_name == '' ? '-' : val.city_name + ', ' + val.province_name;
                    var industry = val.company_industry_desc == null || val.company_industry_desc == '' ? '-' : val.company_industry_desc;
                    var job_desc = val.job_desc == null || val.job_desc == '' ? '-' : val.job_desc;
                    var achievement = val.achievement == null || val.achievement == '' ? '-' : val.achievement;
                    var reason_for_leaving = val.reason_for_leaving == null || val.reason_for_leaving == '' ? '-' : val.reason_for_leaving;

                    $('#candidate_experience').append(`
                        <table class="table w-50 ` + mb + `">
                                <tr>
                                    <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">Position</td>
                                    <td class="font-size-paragraphs-h4 text-color-secondary-blue-600 border-0 pl-0">` + val.position + `</td>
                                </tr>
                                <tr>
                                    <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">Company</td>
                                    <td class="font-size-paragraphs-h4 text-color-main-text border-0 pl-0">` + val.company_name + `</td>
                                </tr>
                                <tr>
                                    <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">Period</td>
                                    <td class="font-size-paragraphs-h4 text-color-main-text border-0 pl-0">` + dateFormat(val.start_year) + ` - ` + dateFormat(val.end_year) + ` ∘ ` + val.period_month + `</td>
                                </tr>
                                <tr>
                                    <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">Work Location</td>
                                    <td class="font-size-paragraphs-h4 text-color-main-text border-0 pl-0">` + working_location + `</td>
                                </tr>
                                <tr>
                                    <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">Industry</td>
                                    <td class="font-size-paragraphs-h4 text-color-main-text border-0 pl-0">` + industry + `</td>
                                </tr>
                                <tr>
                                    <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">Job Description</td>
                                    <td class="font-size-paragraphs-h4 text-color-main-text border-0 pl-0">` + job_desc + `</td>
                                </tr>
                                <tr>
                                    <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">Achievement</td>
                                    <td class="font-size-paragraphs-h4 text-color-main-text border-0 pl-0">` + achievement + `</td>
                                </tr>
                                <tr>
                                    <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">Reason for Resigning</td>
                                    <td class="font-size-paragraphs-h4 text-color-main-text border-0 pl-0">` + reason_for_leaving + `</td>
                                </tr>
                                <tr>
                                    <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">Salary</td>
                                    <td class="font-size-paragraphs-h4 text-color-main-text border-0 pl-0">` + formatCurrencyText(val.last_drawn_salary) + `</td>
                                </tr>
                            </table>` + hr);
                });
            } else {
                $('#candidate_experience').append(`<p class="font-size-paragraphs-h4 text-color-main-text text-center my-10">No Data Available</p>`)
            }

            // certificate
            $('#candidate_certification').empty();
            // if (response.data.course.length > 0) {
            //     $(response.data.course).each(function (key, val) {
            //         // <img src="` + url_media_lokal + `/media/project-logos/9.png" class="align-self-start img-fluid"/>
            //         var hr = (key == response.data.course.length - 1) ? '' : '<hr>';
            //         var mb = (key == response.data.course.length - 1) ? 'pb-0' : 'pb-8';
            //         var credentials = (val.certificate_file != '') ? credentials = `<a href="` + url_certificate + '/' + val.certificate_file + `" target="_blank" class="btn btn-outline-primary font-size-content-label-medium py-1 px-2">Show Credential <iconify-icon icon="material-symbols:arrow-outward-rounded"></iconify-icon></a>` : '';

            //         $('#candidate_certification').append(`<table class="table ` + mb + `">
            //                 <tr>
            //                     <td class="d-flex flex-column border-0 pl-0">
            //                         <span class="font-size-paragraphs-h4 font-weight-bold text-color-main-text mb-1">` + val.topic + `</span>
            //                         <span class="font-size-paragraphs-h5 text-color-main-text mb-1">` + val.organized_by + `</span>
            //                         <span class="font-size-paragraphs-h5 text-color-miscellanous mb-2">Validity ` + dateFormat(val.start_year) + ` - ` + dateFormat(val.end_year) + `</span>
            //                         <div>` + credentials + `</div>
            //                     </td>
            //                 </tr>
            //             </table>` + hr);
            //     });
            // } else {
            //     $('#candidate_certification').append(`<p class="font-size-paragraphs-h4 text-color-main-text text-center my-10">No Data Available</p>`)
            // }

            // socmed
            $('#candidate_socmed').empty();
            // if (response.data.sosmed.length > 0) {
            //     var website = '-';
            //     var instagram = '-';
            //     var linkedin = '-';
            //     var facebook = '-';
            //     var twitter = '-';
            //     var google = '-';
            //     var tiktok = '-';

            //     $(response.data.sosmed).each(function (key, val) {
            //         if (val.provider_name.toLowerCase() == 'website') {
            //             website = val.username;
            //         } else if (val.provider_name.toLowerCase() == 'instagram') {
            //             instagram = val.username;
            //         } else if (val.provider_name.toLowerCase() == 'linkedin') {
            //             linkedin = val.username;
            //         } else if (val.provider_name.toLowerCase() == 'facebook') {
            //             facebook = val.username;
            //         } else if (val.provider_name.toLowerCase() == 'twitter') {
            //             twitter = val.username;
            //         } else if (val.provider_name.toLowerCase() == 'google') {
            //             google = val.username;
            //         } else if (val.provider_name.toLowerCase() == 'tiktok') {
            //             tiktok = val.username;
            //         }
            //     });

            //     $('#candidate_socmed').append(`
            //         <table class="table w-50">
            //             <tr>
            //                 <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">
            //                     <img src="` + url_media_lokal + `/media/svg/social-icons/website.svg" class="img-fluid mr-3">
            //                     Website
            //                 </td>
            //                 <td class="font-size-paragraphs-h4 text-color-secondary-blue-600 border-0 pl-0">
            //                     ` + website + `
            //                 </td>
            //             </tr>
            //             <tr>
            //                 <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">
            //                     <img src="` + url_media_lokal + `/media/svg/social-icons/instagram-fill.svg" class="img-fluid mr-3">
            //                     Instagram
            //                 </td>
            //                 <td class="font-size-paragraphs-h4 text-color-secondary-blue-600 border-0 pl-0">
            //                     ` + ((instagram != '-') ? '<a href="https://www.instagram.com/' + instagram + '" target="_blank">' + instagram + '</a>' : instagram) + `
            //                 </td>
            //             </tr>
            //             <tr>
            //                 <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">
            //                     <img src="` + url_media_lokal + `/media/svg/social-icons/Linkedin.svg" class="img-fluid mr-3">
            //                     LinkedIn
            //                 </td>
            //                 <td class="font-size-paragraphs-h4 text-color-secondary-blue-600 border-0 pl-0">
            //                     ` + ((linkedin != '-') ? '<a href="https://www.linkedin.com/in/' + linkedin + '" target="_blank">' + linkedin + '</a>' : linkedin) + `
            //                 </td>
            //             </tr>
            //             <tr>
            //                 <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">
            //                     <img src="` + url_media_lokal + `/media/svg/social-icons/facebook-filled.svg" class="img-fluid mr-3">
            //                     Facebook
            //                 </td>
            //                 <td class="font-size-paragraphs-h4 text-color-secondary-blue-600 border-0 pl-0">
            //                     ` + ((facebook != '-') ? '<a href="https://www.facebook.com/' + facebook + '" target="_blank">' + facebook + '</a>' : facebook) + `
            //                 </td>
            //             </tr>
            //             <tr>
            //                 <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">
            //                     <img src="` + url_media_lokal + `/media/svg/social-icons/twitter-fill.svg" class="img-fluid mr-3">
            //                     Twitter
            //                 </td>
            //                 <td class="font-size-paragraphs-h4 text-color-secondary-blue-600 border-0 pl-0">
            //                     ` + ((twitter != '-') ? '<a href="https://www.twitter.com/' + twitter + '" target="_blank">' + twitter + '</a>' : twitter) + `
            //                 </td>
            //             </tr>
            //             <tr>
            //                 <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">
            //                     <img src="` + url_media_lokal + `/media/svg/social-icons/google-fill.svg" class="img-fluid mr-3">
            //                     Google
            //                 </td>
            //                 <td class="font-size-paragraphs-h4 text-color-secondary-blue-600 border-0 pl-0">
            //                     ` + ((google != '-') ? '<a href="https://www.google.com/' + google + '" target="_blank">' + google + '</a>' : google) + `
            //                 </td>
            //             </tr>
            //             <tr>
            //                 <td class="font-size-paragraphs-h4 text-color-miscellanous border-0 pl-0 w-50">
            //                     <img src="` + url_media_lokal + `/media/svg/social-icons/tiktok-fill.svg" class="img-fluid mr-3">
            //                     Tiktok
            //                 </td>
            //                 <td class="font-size-paragraphs-h4 text-color-secondary-blue-600 border-0 pl-0">
            //                     ` + ((tiktok != '-') ? '<a href="https://www.tiktok.com/' + tiktok + '" target="_blank">' + tiktok + '</a>' : tiktok) + `
            //                 </td>
            //             </tr>
            //         </table>`);
            // } else {
            //     $('#candidate_socmed').append(`<p class="font-size-paragraphs-h4 text-color-main-text text-center my-10">No Data Available</p>`)
            // }

            // portofolio
            $('#candidate_portofolio').empty();
            // if (response.data.portfolio.length > 0) {
            //     let re = /(?:\.([^.]+))?$/;

            //     $(response.data.portfolio).each(function (key, val) {
            //         let file_type = re.exec(val.file)[1];

            //         $('#candidate_portofolio').append(`
            //             <div class="overflow-hidden col-sm-4 col-md-3 position-relative h-100 w-100 m-0 mx-2 p-0 cursor-pointer" onclick="showModalPortfolio('` + file_type + `', '` + val.file + `', '` + val.description + `')">
            //                 <img class="h-100 w-100 border-radius-8" src="` + url_photo + `/` + val.thumbnail + `" onerror="this.src='` + url_media_lokal + `/media/error/bg2.jpg'" style="object-fit: cover;">
            //                 <div class="position-absolute h-100 w-100 border-radius-8" style="top: 0; background: linear-gradient( to bottom, rgba(0, 0, 0, 0), rgb(0, 0, 0, 1));"></div>
            //                 <p class="portofolio-desc text-white position-absolute bottom-0 ml-3 mb-1" style="text-transform:capitalize">` + (val.description || '').toLowerCase() + `</p>
            //             </div>
            //         `);
            //     });
            // } else {
            //     $('#candidate_portofolio').append(`<p class="col-12 font-size-paragraphs-h4 text-color-main-text text-center my-10">No Data Available</p>`)
            // }

            $('#loading-tab-candidate').hide();
            $('#tab-candidate').fadeIn(250);
            $('#btnRequestCompleteProfile').on('click', function (e) {
                e.preventDefault();
                requestCompleteProfile(id, response.data.full_name, response.data.email);
            });

            sendEmailCAF(id, full_name, email);
            // printBiodata(id);
        }
    });


}

// Send email request complete profile
function requestCompleteProfile(candidate_id, full_name, email) {
    $("#btnRequestCompleteProfile").addClass('spinner spinner-white spinner-right').attr('disabled', true);
    $.ajax({
        type: 'POST',
        url: url_media_lokal + '/candidate/request-complete-profile',
        data: {
            candidate_id: candidate_id,
            full_name: full_name,
            email: email
        },
        success: function (response) {
            if (response.code == "200")
                getToast("send-blue", "Request has been Sent!", "Candidate will complete their resume!", "success");
            else
                errorSwal(response);
        }
    }).always(function () {
        $("#btnRequestCompleteProfile").removeClass('spinner spinner-white spinner-right').attr('disabled', false);
    });
}

// Modal Portfolio
function showModalPortfolio(file_type, file = '', desc = '') {
    $('#pf-file').hide();
    $('#loading-portfolio').show();
    $('#modalPortfolio').modal('toggle');

    if (file_type == 'pdf') {
        file = url_document + '/' + file;
        document.getElementById('pf-file').innerHTML = `<iframe src="` + file + `" class="w-100" style="height: 80vh"></iframe>`;
    } else {
        file = url_photo + '/' + file;
        document.getElementById('pf-file').innerHTML = `<img src="` + file + `" onerror="this.src='` + url_media_lokal + `/media/error/bg2.jpg'" style="object-fit: cover;" class="w-100 h-auto">`;
    }

    $('#pf-description').html(desc);
    $('#loading-portfolio').hide();
    $('#pf-file').show('slow');
}


// Read Application
async function readApplication(id, vid) {
    $.ajax({
        url: url_api + "/candidate/read-application",
        type: "POST",
        dataType: "json",
        data: {
            candidate_id: id,
            vacancy_id: vid,
        },
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
    })
}

function sendEmailCAF(id, full_name, email) {
    $("#btn-send-caf").click(function () {
        $.ajax({
            url: "/candidate/application/send-email-caf",
            method: "POST",
            data: {
                candidate_id: id,
                full_name: full_name,
                email: email
            },
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + token)
            },
            success: function (response) {
                // console.log(response.code);
                if (response.code == 200) getToast("letter-blue", "Candidate Application Form has been Sent!", "Candidate will receive email!", "success");

            }
        })
    })
}

function btnCollapse(element, id) {
    if ($('#' + id).hasClass('show')) {
        $(element).text('View More')
    } else {
        $(element).text('Hide')
    }
}
