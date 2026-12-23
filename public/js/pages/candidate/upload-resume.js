"use strict";

var arrows     = {
    leftArrow: '<i class="la la-angle-left"></i>',
    rightArrow: '<i class="la la-angle-right"></i>'
};
var arr_educ   = [];
var arr_industry = [];
var active_tab = [];
var optYearPicker = {
    todayHighlight: true,
    orientation: "bottom left",
    templates: arrows,
    endDate: new Date(),
    format: 'yyyy',
    autoclose: true,
    viewMode: "years",
    minViewMode: "years"
}
var optMonthPicker = {
    todayHighlight: true,
    orientation: "bottom left",
    templates: arrows,
    endDate: new Date(),
    format: 'mm/yyyy',
    autoclose: true,
    viewMode: "months",
    minViewMode: "months"
}
var optDatePicker = {
    todayHighlight: true,
    orientation: "bottom left",
    templates: arrows,
    format: "dd/mm/yyyy",
    autoclose: true,
}
var KTRepeaterF = function() {
    var educations_repeater = function() {
        let educations_repeater = $('#educations_repeater');
        educations_repeater.repeater({
            initEmpty: false,
            isFirstItemUndeletable: true,
            show: function() {
                $(this).slideDown();
                initElement($(this))
            },
            hide: function(deleteElement) {
                $(this).slideUp(deleteElement);
            },
        });

        setTimeout(function() {
            educations_repeater.find('.educ-item').each(function(i, val) {
                initElement($(this));
            })
        }, 200);

        function initElement(el) {
            let c_educ_strata             = el.find('.c_educ_strata');
            let c_educ_strata_code        = el.find('.c_educ_strata_code');
            let c_educ_jurusan            = el.find('.c_educ_jurusan');
            let c_educ_jurusan_desc       = el.find('.c_educ_jurusan_desc');
            let c_educ_institution        = el.find('.c_educ_institution');
            let c_educ_institution_desc   = el.find('.c_educ_institution_desc');
            let c_educ_mulai              = el.find('.c_educ_mulai');
            let c_educ_lulus              = el.find('.c_educ_lulus');
            let c_ipk                     = el.find('.c_ipk');
            let input                     = "";

            // autocomplete(c_educ_jurusan[0], "major", c_educ_jurusan_code[0]);
            // autocomplete(c_educ_institution[0], "ins", c_educ_institution_code[0]);

            // ! GET DD/MM/YYYY
            // c_educ_mulai.datepicker(optDatePicker);
            // c_educ_lulus.datepicker(optDatePicker);

            // ! GET YEARS
            c_educ_mulai.datepicker(optYearPicker);
            c_educ_lulus.datepicker(optYearPicker);

            c_educ_mulai.mask('00/00/0000');
            c_educ_lulus.mask('00/00/0000');
            $.each(arr_educ, function(key, value) {
                $(c_educ_strata).append('<option value="' + value.educ_id + '" data-code="' + value.educ_code + '">' + value.educ_desc + '</option>');
            })
            c_educ_strata.select2({ width: '100%' });
            c_educ_institution.select2({
                width: '100%',
                minimumInputLength: 3,
                multiple: false,
                tags: true,
                createTag: function (tag) {
                    return {
                        id: 0,
                        text: tag.term,
                        tag: true
                    };
                },
                ajax: {
                    method: 'post',
                    url: url_api_mika + '/master/all-master',
                    dataType: 'json',
                    delay: 300,
                    data: function(params) {
                        return {
                            institution: '1',
                            keyword: params.term
                        }
                    },
                    beforeSend: function (xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                    processResults: function(data, page) {
                        let newData = []
                        $.each(data.data.institution, function(index, item) {
                          newData.push({
                            id: item.institution_code,
                            text: item.institution_desc
                          });
                        })

                        return {results: newData}
                    },
                },
            })
            c_educ_jurusan.select2({
                width: '100%',
                minimumInputLength: 3,
                ajax: {
                    method: 'post',
                    url: url_api_mika + '/master/all-master',
                    tags: true,
                    createTag: function (tag) {
                        return {
                            id: 0,
                            text: tag.term,
                            tag: true
                        };
                    },
                    dataType: 'json',
                    delay: 300,
                    data: function(params) {
                        input = params.term
                        return {
                            major: '1',
                            keyword: params.term,
                            educ_code: c_educ_strata_code.val()
                        }
                    },
                    beforeSend: function (xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                    processResults: function(data, page) {
                        let newData = []
                        $.each(data.data.major, function(index, item) {
                            newData.push({
                                id: item.major_code,
                                text: item.major_desc
                            });
                        })

                        //   const newData = data.data.major.filter(item =>
                        //     item.major_desc.toLowerCase().includes(input.toLowerCase())
                        //   ).map(item => ({
                        //     id: item.major_code,
                        //     text: item.major_desc
                        //   }));

                        return {results: newData}

                    },
                },
            })

            c_educ_strata.rules('add', {
                required: true,
                messages: {
                    required: "This field is required"
                }
            });
            c_educ_institution.rules('add', {
                required: true,
                messages: {
                    required: "This field is required"
                }
            });
            c_educ_jurusan.rules('add', {
                required: true,
                messages: {
                    required: "This field is required"
                }
            });
            c_educ_mulai.rules('add', {
                required: true,
                messages: {
                    required: "This field is required"
                }
            });
            c_educ_lulus.rules('add', {
                required: true,
                messages: {
                    required: "This field is required"
                }
            });
            c_ipk.rules('add', {
                required: true,
                number: true,
                messages: {
                    required: "This field is required",
                    number: "Please input a valid number"
                }
            });

            $("#form-education .form-control").on('change', function(e) {
                $(this).valid();
            });

            $(c_educ_strata).on('change', function (e) {
                c_educ_strata_code.val(c_educ_strata.find(':selected').data('educ'));
            })
            $(c_educ_institution).on('change', function (e) {
                c_educ_institution_desc.val(c_educ_institution.find(':selected').text());
            })
            $(c_educ_jurusan).on('change', function (e) {
                c_educ_jurusan_desc.val(c_educ_jurusan.find(':selected').text());
            })
        }
    }

    var certifications_repeater = function() {
        let certifications_repeater = $('#certifications_repeater');
        certifications_repeater.repeater({
            initEmpty: false,
            isFirstItemUndeletable: true,
            show: function() {
                $(this).slideDown();
                initElement($(this))
            },
            hide: function(deleteElement) {
                $(this).slideUp(deleteElement);
            },
        });

        setTimeout(function() {
            certifications_repeater.find('.cert-item').each(function(i, val) {
                initElement($(this));
            })
        }, 200);

        function initElement(el) {
            let c_sertifikasi = el.find('.c_sertifikasi');
            let c_penyelenggara = el.find('.c_penyelenggara');
            // let c_sertifikasi_tahun = el.find('.c_sertifikasi_tahun');
            // let c_sertifikasi_durasi = el.find('.c_sertifikasi_durasi');
            let c_sertifikasi_mulai = el.find('.c_sertifikasi_mulai');
            let c_sertifikasi_selesai = el.find('.c_sertifikasi_selesai');

            // c_sertifikasi_tahun.datepicker(optYearPicker);

            // c_sertifikasi_mulai.datepicker(optDatePicker);
            // c_sertifikasi_selesai.datepicker(optDatePicker);

            c_sertifikasi_mulai.datepicker(optYearPicker);
            c_sertifikasi_selesai.datepicker(optYearPicker);

            c_sertifikasi_mulai.mask('00/00/0000');
            c_sertifikasi_selesai.mask('00/00/0000');

            c_sertifikasi.rules('add', {
                // required: true,
                messages: {
                    required: "This field is required"
                }
            });
            c_penyelenggara.rules('add', {
                // required: true,
                messages: {
                    required: "This field is required"
                }
            });
            c_sertifikasi_mulai.rules('add', {
                // required: true,
                messages: {
                    required: "This field is required"
                }
            });
            c_sertifikasi_selesai.rules('add', {
                // required: true,
                messages: {
                    required: "This field is required"
                }
            });
            // c_sertifikasi_tahun.rules('add', {
            //     required: true,
            //     messages: {
            //         required: "This field is required"
            //     }
            // });
            // c_sertifikasi_durasi.rules('add', {
            //     required: true,
            //     number: true,
            //     messages: {
            //         required: "This field is required",
            //         number: "Please input a valid number"
            //     }
            // });

            $("#form-certification .form-control").on('change', function(e) {
                $(this).valid();
            });
        }
    }

    var experiences_repeater = function() {
        let experiences_repeater = $('#experiences_repeater');
        experiences_repeater.repeater({
            initEmpty: false,
            isFirstItemUndeletable: true,
            show: function() {
                $(this).slideDown();
                initElement($(this))
            },
            hide: function(deleteElement) {
                $(this).slideUp(deleteElement);
            },
        });

        setTimeout(function() {
            experiences_repeater.find('.exp-item').each(function(i, val) {
                initElement($(this));
            })
        }, 200);

        function initElement(el) {
            let c_nama_perusahaan = el.find('.c_nama_perusahaan');
            let c_lokasi_perusahaan = el.find('.c_lokasi_perusahaan');
            let c_industri_perusahaan = el.find('.c_industri_perusahaan');
            let c_status_kepegawaian = el.find('.c_status_kepegawaian');
            let c_posisi_kerja = el.find('.c_posisi_kerja');
            let c_exp_mulai = el.find('.c_exp_mulai');
            let c_exp_selesai = el.find('.c_exp_selesai');
            let c_gaji_terakhir = el.find('.c_gaji_terakhir');
            let c_alasan_keluar = el.find('.c_alasan_keluar');

            formatCurrency();
            c_exp_mulai.datepicker(optDatePicker);
            c_exp_selesai.datepicker(optDatePicker);
            c_status_kepegawaian.select2({ width: '100%' });

            $.each(arr_industry, function(key, value) {
                $(c_industri_perusahaan).append('<option value="' + value.industry_id + '">' + value.industry_desc + '</option>');
            })
            c_industri_perusahaan.select2({ width: '100%' });

            c_nama_perusahaan.rules('add', {
                messages: {
                    required: "This field is required"
                }
            });
            c_lokasi_perusahaan.rules('add', {
                messages: {
                    required: "This field is required"
                }
            });
            c_industri_perusahaan.rules('add', {
                messages: {
                    required: "This field is required"
                }
            });
            c_status_kepegawaian.rules('add', {
                messages: {
                    required: "This field is required"
                }
            });
            c_posisi_kerja.rules('add', {
                messages: {
                    required: "This field is required"
                }
            });
            c_exp_mulai.rules('add', {
                messages: {
                    required: "This field is required"
                }
            });
            c_exp_selesai.rules('add', {
                messages: {
                    required: "This field is required"
                }
            });
            c_gaji_terakhir.rules('add', {
                number: true,
                messages: {
                    required: "This field is required",
                    number: "Please input a valid number"
                }
            });
            c_alasan_keluar.rules('add', {
                messages: {
                    required: "This field is required"
                }
            });

            $("#form-experience-skills .form-control").not('*[id*=note-dialog], tags').on('change', function(e) {
                $(this).valid();
            });

            $(c_industri_perusahaan).on('change', function (e) {
                $(c_industri_perusahaan_code[0]).val(c_industri_perusahaan.find(':selected').data('code'));
            })
        }
    }

    return {
        init: function() {
            educations_repeater();
            certifications_repeater();
            experiences_repeater();
        }
    };
}();
var getMaster = function() {
    $.ajax({
        url: url_api_mika + "/master/all-master",
        type: "POST",
        beforeSend: function(xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        data: {
            source: '1',
            religion: '1',
            marital_status: '1',
            country_code: '1',
            country: '1',
            region: '1',
            educ: '1',
            industry: '1',
            contract: '1',
        },
        success: function(response) {
            $.each(response.data.religion, function(key, value) {
                $("#c_agama").append("<option value=" + value.religion_desc + " >" + value.religion_desc + "</option>");
            });

            $.each(response.data.marital_status, function(key, value) {
                $("#c_status_perkawinan").append("<option value=" + value.marital_status_id + " >" + value.marital_status_desc + "</option>");
            });

            $.each(response.data.country, function(key, value) {
                $("#c_negara_sk").append("<option value=" + value.country_name + " >" + value.country_name + "</option>");
                $("#c_negara_d").append("<option value=" + value.country_name + " >" + value.country_name + "</option>");
            });

            $.each(response.data.region, function(key, value) {
                $("#c_provinsi_sk").append("<option data-region='" + value.region_code + "' value=" + value.province_id + " >" + titleCase(value.region_name) + "</option>");
                $("#c_provinsi_d").append("<option data-region='" + value.region_code + "' value=" + value.province_id + " >" + titleCase(value.region_name) + "</option>");
            });

            $.each(response.data.source, function(key, value) {
                $("#source").append("<option value=" + value.source_id + " >" + value.source_name + "</option>");
            });

            $.each(response.data.educ, function(key, value) {
                $("#form-education [name=c_educ_strata]").append("<option data-educ='" + value.educ_code + "' value=" + value.educ_id + " >" + value.educ_desc + "</option>");
            });

            $.each(response.data.country_code, function(key, value) {
                let code = value.country_callingcodes.replace("+", "");
                $("#c_country_code").append("<option value=" + code + " "+ (code == '62' ? 'selected' : '') +">" + value.country_name +" ("+ value.country_callingcodes +")" + "</option>");
            });

            $.each(response.data.experience_contract, function(key, value) {
                $("#form-experience-skills [name=c_status_kepegawaian]").append("<option value=" + value.contract_id + " >" + value.contract_desc + "</option>");
            });

            arr_industry = response.data.industry;

            $.each(response.data.contract, function(key, value) {
                $("#form-experience-skills [name=c_status_kepegawaian]").append("<option value=" + value.contract_id + " >" + value.contract_desc + "</option>");
            });

            formPreparation();
        },
    });
}

var getDistrict = function() {
    $("#c_kabupaten_sk").on('change', function(e) {
        spinnerSelect2('add', 'c_kecamatan_sk')

        if($(this).val() != '') {
            $('#c_kecamatan_sk').html('<option disabled selected></option>')
            $.ajax({
                url: url_api_mika + "/master/district-by-city",
                type: "POST",
                dataType: "json",
                data: {
                    city_id: $("#c_kabupaten_sk").val()
                },
                beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                success: function(response) {
                    $.each(response.data, function(key, value) {
                        $("#c_kecamatan_sk").append("<option value=" + value.district_id + " >" + titleCase(value.district_name) + "</option>");
                    });

                    spinnerSelect2('remove', 'c_kecamatan_sk');
                }
            })
        }
    })

    $("#c_kabupaten_d").on('change', function(e) {
        spinnerSelect2('add', 'c_kecamatan_d')

        if($(this).val() != '') {
            $('#c_kecamatan_d').html('<option disabled selected></option>')
            $.ajax({
                url: url_api_mika + "/master/district-by-city",
                type: "POST",
                dataType: "json",
                data: {
                    city_id: $("#c_kabupaten_d").val()
                },
                beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                success: function(response) {
                    $.each(response.data, function(key, value) {
                        $("#c_kecamatan_d").append("<option value=" + value.district_id + " >" + titleCase(value.district_name) + "</option>");
                    });

                    spinnerSelect2('remove', 'c_kecamatan_d');
                }
            })
        }
    })
}

var getCity = function() {
    $("#c_provinsi_sk").on('change', function(e) {
        spinnerSelect2('add', 'c_kabupaten_sk')

        if($(this).val() != '') {
            $('#c_kabupaten_sk').html('<option disabled selected></option>')
            $('#c_kecamatan_sk').html('<option disabled selected></option>')
            $.ajax({
                url: url_api_mika + "/master/city-by-region",
                type: "POST",
                dataType: "json",
                data: {
                    province_id: $("#c_provinsi_sk").val(),
                },
                beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                success: function(response) {
                    $.each(response.data, function(key, value) {
                        $("#c_kabupaten_sk").append("<option data-city='"+ value.city_code +"' value=" + value.city_id + " >" + titleCase(value.city_name) + "</option>");
                    });

                    spinnerSelect2('remove', 'c_kabupaten_sk');
                }
            })
        }
    })

    $("#c_provinsi_d").on('change', function(e) {
        spinnerSelect2('add', 'c_kabupaten_d')

        if($(this).val() != '') {
            $('#c_kabupaten_d').html('<option disabled selected></option>')
            $('#c_kecamatan_d').html('<option disabled selected></option>')
            $.ajax({
                url: url_api_mika + "/master/city-by-region",
                type: "POST",
                dataType: "json",
                data: {
                    province_id: $("#c_provinsi_d").val(),
                },
                beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                success: function(response) {
                    $.each(response.data, function(key, value) {
                        $("#c_kabupaten_d").append("<option data-city='"+ value.city_code +"' value=" + value.city_id + " >" + titleCase(value.city_name) + "</option>");
                    });

                    spinnerSelect2('remove', 'c_kabupaten_d');
                }
            })
        }
    })
}

$(document).ready(function() {
    pageTools(url_media_lokal, [
        [url_media_lokal, 'Dashboard'],
        ['#', 'Candidate'],
        ['#', 'Update Candidate Resume'],
    ]);

    new KTImageInput('pre_c_image');
    validateForm();
    getMaster();
});

function formPreparation() {
    KTRepeaterF.init();
    tabSwitcher(['candidate-details-tab', 'education-tab', 'experience-skills-tab'], 'all true');
    formatCurrency();
    uploadFiles();
    getDistrict();
    getCity();
    $('#form-candidate-details .select2').select2({ width: '100%' });

    datePickerResume();
    onChangeResume();
}

function validateForm() {
    let loading_email = `<div class="d-flex gap-24 loading-email-verification">
            <div class="spinner spinner-sm spinner-track spinner-primary"></div>
            <span class="text-primary font-italic">Verifying email..</span>
        </div>`;

    let success_email = `<span class="text-success gap-24 success-email-verification">
            <i class="la la-check text-success"></i> Email is valid
        </span>`;

    let loading_phone = `<div class="d-flex gap-24 loading-phone-verification">
            <div class="spinner spinner-sm spinner-track spinner-primary"></div>
            <span class="text-primary font-italic">Verifying phone..</span>
        </div>`;

    let success_phone = `<span class="text-success gap-24 success-phone-verification">
            <i class="la la-check text-success"></i> Phone Number is valid
        </span>`;

    // Form 1 - candidate-details
    $('#form-candidate-details').validate({
        ignore: [],
        onkeyup: function(element) {
            this.element(element);
        },
        onchange: function(element) {
            this.element(element);
        },
        rules: {
            profile_avatar: {
                required: true,
                extension: "jpg|jpeg|png",
                maxsize: 2000000,
            },
            c_resume: {
                required: true,
                extension: "jpg|jpeg|png|pdf",
                maxsize: 2000000,
            },
            c_email: {
                required: true,
                email: true,
                remote:{
                    url: url_api + '/check-email',
                    type: "post",
                    beforeSend: function(xhr) {
                        xhr.setRequestHeader('Authorization', 'Bearer ' + token)
                        $('.success-email-verification').remove();
                        $('#c_email').closest('.form-group').find('.form-text').html(loading_email);
                    },
                    data: {
                        email: function() {
                            return $( "#c_email" ).val();
                        },
                        candidate_id:0
                    },
                    dataFilter: function( data ) {
                        $('.loading-email-verification').remove();

                        return JSON.parse( data ).data;
                    },

                }
            },
            c_phone: {
                required: true,
                number: true,
                minlength: 8,
                remote:{
                    url: url_api + "/check-phone",
                    type: "post",
                    beforeSend: function(xhr) {
                        xhr.setRequestHeader('Authorization', 'Bearer ' + token)
                        $('.success-phone-verification').remove();
                        $('#c_phone').closest('.form-group').find('.form-text').html(loading_phone);
                    },
                    data: {
                        phone: function() {
                            return $( "#c_phone" ).val();
                        },
                        candidate_id:0
                    },
                    dataFilter: function( data ) {
                        $('.loading-phone-verification').remove();

                        return JSON.parse( data ).data;
                    },
                }
            },
            c_nama_lengkap: { required: true },
            c_jenis_kelamin: { required: true },
            c_tempat_lahir: { required: true },
            c_tanggal_lahir: { required: true },
            c_agama: { required: true },
            c_status_perkawinan: { required: true },
            c_country_code: { required: true },
            c_ktp: {
                required: true,
                number: true,
                minlength: 16,
                maxlength: 16
            },
            c_ktp_location: { required: true },
            c_ktp_date: { required: true },
            c_str: { required: true },
            c_str_nomor: { number: true },
            c_alamat_lengkap_sk: { required: true },
            c_negara_sk: { required: true },
            c_provinsi_sk: { required: true },
            c_kabupaten_sk: { required: true },
            c_kecamatan_sk: { required: true },
            c_rt_rw_sk: { required: true },
            c_kode_pos_sk: {
                required: true,
                number: true
            },
            c_is_alamat_domisili_ktp: { required: true },
            c_kode_pos_d: {
                number: true
            },
            c_tinggi_badan: {
                required: true,
                number: true
            },
            c_berat_badan: {
                required: true,
                number: true
            },
            c_lembur: { required: true },
            c_kerja_hari_libur: { required: true },
            c_kerja_shift: { required: true },
            c_kerja_semua_cabang_mika: { required: true },
            c_gaji_diharapkan: {
                required: true,
                number: true,
            },
            c_tanggal_siap_bergabung: { required: true },
            c_mika_hub_karyawan: { required: true },
            blind: { required: true},
            brevet: { required: true},
            brevet_file: {
                extension: "jpg|jpeg|png|pdf",
                maxsize: 2000000
            },
            btcls: { required: true},
            btcls_file: {
                extension: "jpg|jpeg|png|pdf",
                maxsize: 2000000
            },
            ppgdon: { required: true},
            ppgdon_file: {
                extension: "jpg|jpeg|png|pdf",
                maxsize: 2000000
            },
            iso: { required: true},
            iso_file: {
                extension: "jpg|jpeg|png|pdf",
                maxsize: 2000000
            },
            cert: { required: true},
            cert_file: {
                extension: "jpg|jpeg|png|pdf",
                maxsize: 2000000
            },
        },
        messages: {
            profile_avatar: {
                required: "This field is required",
                extension: "Invalid File Extension. Please upload a file with the extension .jpg, .jpeg, or .png only",
                maxsize: "File size limit exceeded. Please choose a file smaller than 2MB",
            },
            c_resume: {
                required: "This field is required",
                extension: "Invalid File Extension. Please upload a file with the extension .jpg, .jpeg, .png, or .pdf only",
                maxsize: "File size limit exceeded. Please choose a file smaller than 2MB",
            },
            c_email:     {
                required: "This field is required",
                email: "Please enter a valid email address",
                remote: "Email is already registered"
            },
            c_phone:     {
                required: "This field is required",
                number: "Please enter a valid number",
                minlength: "Minimal 8 digits",
                remote: "Phone Number is already registered"
            },
            c_nama_lengkap: { required: "This field is required" },
            c_jenis_kelamin: { required: "This field is required" },
            c_tempat_lahir: { required: "This field is required" },
            c_tanggal_lahir: { required: "This field is required" },
            c_agama: { required: "This field is required" },
            c_status_perkawinan: { required: "This field is required" },
            c_country_code: { required: "This field is required" },
            c_ktp: {
                required: "This field is required",
                number: "Please input a valid number",
                minlength: 'Minimum 16 digits',
                maxlength: 'Maximum 16 digits'
            },
            c_str: { required: "This field is required" },
            c_str_nomor: {
                required: "This field is required",
                number: "Please input a valid number",
            },
            c_str_lokasi_terbit: { required: "This field is required" },
            c_str_tgl_terbit: { required: "This field is required" },
            c_str_expired: { required: "This field is required" },
            c_alamat_lengkap_sk: { required: "This field is required" },
            c_negara_sk: { required: "This field is required" },
            c_provinsi_sk: { required: "This field is required" },
            c_kabupaten_sk: { required: "This field is required" },
            c_kecamatan_sk: { required: "This field is required" },
            c_rt_rw_sk: { required: "This field is required" },
            c_kode_pos_sk: {
                required: "This field is required",
                number: "Please input a valid number",
            },
            c_is_alamat_domisili_ktp: { required: "This field is required" },
            c_alamat_lengkap_d: { required: "This field is required" },
            c_negara_d: { required: "This field is required" },
            c_provinsi_d: { required: "This field is required" },
            c_kabupaten_d: { required: "This field is required" },
            c_kecamatan_d: { required: "This field is required" },
            c_rt_rw_d: { required: "This field is required" },
            c_kode_pos_d: {
                required: "This field is required",
                number: "Please input a valid number",
            },
            c_tinggi_badan: {
                required: "This field is required",
                number: "Please input a valid number",
            },
            c_berat_badan: {
                required: "This field is required",
                number: "Please input a valid number",
            },
            c_lembur: { required: "This field is required" },
            c_kerja_hari_libur: { required: "This field is required" },
            c_kerja_shift: { required: "This field is required" },
            c_kerja_semua_cabang_mika: { required: "This field is required" },
            c_gaji_diharapkan: {
                required: "This field is required",
                number: "Please input a valid number",
            },
            c_tanggal_siap_bergabung: { required: "This field is required" },
            c_mika_hub_karyawan: { required: "This field is required" },
            c_mika_jenis_hub_karyawan: { required: "This field is required" },
            c_mika_hub_karyawan_nama: { required: "This field is required" },
            c_mika_hub_karyawan_bagian: { required: "This field is required" },
            c_mika_hub_karyawan_jabatan: { required: "This field is required" },
            c_mika_hub_karyawan_lokasi: { required: "This field is required" },
            blind: { required: "This field is required"},
            brevet: { required: "This field is required"},
            brevet_file: {
                required: "This field is required",
                extension: "Invalid File Extension. Please upload a file with the extension .jpg, .jpeg, .png, or .pdf only",
                maxsize: "File size limit exceeded. Please choose a file smaller than 2MB",
            },
            btcls: { required: "This field is required"},
            btcls_file: {
                required: "This field is required",
                extension: "Invalid File Extension. Please upload a file with the extension .jpg, .jpeg, .png, or .pdf only",
                maxsize: "File size limit exceeded. Please choose a file smaller than 2MB",
            },
            ppgdon: { required: "This field is required"},
            ppgdon_file: {
                required: "This field is required",
                extension: "Invalid File Extension. Please upload a file with the extension .jpg, .jpeg, .png, or .pdf only",
                maxsize: "File size limit exceeded. Please choose a file smaller than 2MB",
            },
            iso: { required: "This field is required"},
            iso_file: {
                required: "This field is required",
                extension: "Invalid File Extension. Please upload a file with the extension .jpg, .jpeg, .png, or .pdf only",
                maxsize: "File size limit exceeded. Please choose a file smaller than 2MB",
            },
            cert: { required: "This field is required"},
            cert_file: {
                required: "This field is required",
                extension: "Invalid File Extension. Please upload a file with the extension .jpg, .jpeg, .png, or .pdf only",
                maxsize: "File size limit exceeded. Please choose a file smaller than 2MB",
            },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).not("[name=c_email], [name=c_phone]").closest('.form-group').find('.form-text').html('');

            if ($(element).is('#c_email')) {
                $('#c_email').closest('.form-group').find('.form-text').html(success_email);
            }
            if ($(element).is('#c_phone')) {
                $('#c_phone').closest('.form-group').find('.form-text').html(success_phone);
            }
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            tabUnlockNext('education', 1);
        }
    });

    // Form 2 - education
    $('#form-education').validate({
        ignore: [],
        rules: {},
        messages: {},
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        unhighlight: function(element, errorClass, validClass) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            tabUnlockNext('experience-skills', 2);
        }
    });

    // Form 3 - experience-skills
    $('#form-experience-skills').validate({
        ignore: [],
        rules: {
            c_skill: { required: true },
        },
        messages: {
            c_skill: { required: "Skills is required" },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        unhighlight: function(element, errorClass, validClass) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            if (!$('#form-candidate-details').valid()) {
                tabFocusInvalid('candidate-details');
            } else if (!$('#form-education').valid()) {
                tabFocusInvalid('education');
            } else {
                let form = $("#form-candidate-details, #form-education, #form-experience-skills").serializeArray();

                $('#btn-experience-skills').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                $.ajax({
                    method: "post",
                    url: url_media_lokal + "/candidate/resume/create",
                    dataType: 'json',
                    data: form,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(meta) {
                        if (meta.code == 200) {
                            switchPage('Add New Menu', url_media_lokal + '/');
                            getToast("upload", "Candidate Resume has been Uploaded!", "You has uploaded candidate resume ", "info");
                        } else {
                            errorSwal(meta);

                            if (meta.code == 444)
                                tabFocusInvalid('candidate-details');
                        }
                    },
                    error: function() {
                        errorSwal();
                    }
                }).always(function() {
                    $('#btn-experience-skills').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
                });
            }
        }
    });

    // Validation trigger
    $("#form-candidate-details .form-control, #form-education .form-control, #form-experience-skills .form-control").on('change', function(e) {
        $(this).valid();
    });
}

// Autocomplete Suggestion
function autocomplete(inp, type, inp_code) {
    var currentFocus;

    inp.addEventListener("change", function(e) {
        var keyword = inp.value;
        if (type == "major") {
            $.ajax({
                url: url_api_mika + "/guest/suggest-major?keyword=" + keyword,
                type: "POST",
                dataType: "json",
                data: { keyword: keyword },
                success: function(data) {
                    var tmp_major = [];
                    $.each(data.data, function(key, value) {
                        tmp_major.push({
                            val: value.jurusan,
                            code: value.code
                        });
                    });

                    suggestInput(keyword, tmp_major, 'major')
                },
            });
        } else {
            $.ajax({
                url: url_api_mika + "/guest/suggest-institution?keyword=" + keyword,
                type: "POST",
                dataType: "json",
                data: { keyword: keyword },
                success: function(data) {
                    var tmp_inst = [];
                    $.each(data.data, function(key, value) {
                        tmp_inst.push({
                            val: value.institution,
                            code: value.code,
                        });
                    });

                    suggestInput(keyword, tmp_inst, 'institution')
                },
            });
        }

    });

    inp.addEventListener("keydown", function(e) {
        var x = document.getElementById(inp.id + "autocomplete-list");
        // console.log(x);
        if (x) x = x.getElementsByTagName("div");
        if (e.keyCode == 40) {
            currentFocus++;
            addActive(x);
        } else if (e.keyCode == 38) { //up
            currentFocus--;
            addActive(x);
        } else if (e.keyCode == 13) {
            e.preventDefault();
            if (currentFocus > -1) {
                if (x) x[currentFocus].click();
            }
        }
    });

    function suggestInput(keyword, arr, type) {
        var a, b, i, val = keyword;

        closeAllLists();
        if (!val) { return false; }
        currentFocus = -1;

        a = document.createElement("DIV");
        a.setAttribute("id", inp.id + "autocomplete-list");
        a.setAttribute("class", "autocomplete-items overflow-auto");
        a.setAttribute("style", "max-height: 200px; position:absolute; background-color:white; top:6rem; z-index:2; padding-bottom:2rem; padding-left:1rem;width:100% ");

        inp.parentNode.appendChild(a);

        if (arr.length < 1) closeAllLists();
        for (i = 0; i < arr.length; i++) {
            b = document.createElement("DIV");
            b.className += 'hoverable bg-hover-secondary border-radius-8 px-2 py-1';

            if (type == 'major') {
                b.innerHTML += arr[i].val;
                b.innerHTML += "<input type='hidden' data-code='"+ arr[i].code +"' value='" + arr[i].val + "'>";
                b.addEventListener("click", function(e) {
                    inp.value = this.getElementsByTagName("input")[0].value;
                    inp_code.value = this.getElementsByTagName("input")[0].dataset.code
                    closeAllLists();
                });
            } else {
                b.innerHTML += arr[i].val;
                b.innerHTML += "<input type='hidden' data-code='"+ arr[i].code +"' value='" + arr[i].val + "'>";
                b.addEventListener("click", function(e) {
                    inp.value = this.getElementsByTagName("input")[0].value;
                    inp_code.value = this.getElementsByTagName("input")[0].dataset.code
                    closeAllLists();
                });
            }
            a.appendChild(b);
        }
    }

    function addActive(x) {
        if (!x) return false;
        removeActive(x);
        if (currentFocus >= x.length) currentFocus = 0;
        if (currentFocus < 0) currentFocus = (x.length - 1);
        x[currentFocus].classList.add("autocomplete-active");
    }

    function removeActive(x) {
        for (var i = 0; i < x.length; i++) {
            x[i].classList.remove("autocomplete-active");
        }
    }

    function closeAllLists(elmnt) {
        var x = document.getElementsByClassName("autocomplete-items");
        for (var i = 0; i < x.length; i++) {
            if (elmnt != x[i] && elmnt != inp) {
                x[i].parentNode.removeChild(x[i]);
            }
        }
    }

    document.addEventListener("click", function(e) {
        closeAllLists(e.target);
    });
}

function uploadFiles() {
    // Profile Avatar
    $('#profile_avatar').click(function () {
        $('#photo').click()
    })
    $('#pre_c_image').on('change', function() {
        if ($('[name="profile_avatar"]').valid()) {
            var data = new FormData();
            var files = $('[name="profile_avatar"]').get(0).files;
            if (files.length > 0) data.append("file", files[0]);

            $.ajax({
                ignore: [],
                url: url_media_lokal + "/candidate-information/file", // Set the url for your upload script loc
                type: 'POST',
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    $('#name_photo').val(response);
                }
            });
        }
    })

    // CV
    $('#btn-resume').on('click', function() {
        let el = $('#form-candidate-details [name="c_resume"]');

        el.click();
        el.on('change', function() {
            $('#pre_c_resume').val(el.val().replace(/C:\\fakepath\\/i, ''));
        });
    });
    $('#c_resume').on('change', function() {
        if ($('[name="c_resume"]').valid()) {
            var data = new FormData();
            var files = $('[name="c_resume"]').get(0).files;
            if (files.length > 0) data.append("file", files[0]);

            $.ajax({
                ignore: [],
                url: url_media_lokal + "/candidate-information/file", // Set the url for your upload script loc
                type: 'POST',
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    $('#name_cv').val(response);
                }
            });
        }
    })

    // brevet
    $('#btn-brevet').on('click', function() {
        let el = $('#form-candidate-details [name="brevet_file"]');

        el.click();
        el.on('change', function() {
            $('#pre_brevet_file').val(el.val().replace(/C:\\fakepath\\/i, ''));
        });
    });
    $('#brevet_file').on('change', function() {
        if ($('[name="brevet_file"]').valid()) {
            var data = new FormData();
            var files = $('[name="brevet_file"]').get(0).files;
            if (files.length > 0) data.append("file", files[0]);

            $.ajax({
                ignore: [],
                url: url_media_lokal + "/candidate-information/file", // Set the url for your upload script loc
                type: 'POST',
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    $('#name_brevet_file').val(response);
                }
            });
        }
    })

    // btcls
    $('#btn-btcls').on('click', function() {
        let el = $('#form-candidate-details [name="btcls_file"]');

        el.click();
        el.on('change', function() {
            $('#pre_btcls_file').val(el.val().replace(/C:\\fakepath\\/i, ''));
        });
    });
    $('#btcls_file').on('change', function() {
        if ($('[name="btcls_file"]').valid()) {
            var data = new FormData();
            var files = $('[name="btcls_file"]').get(0).files;
            if (files.length > 0) data.append("file", files[0]);

            $.ajax({
                ignore: [],
                url: url_media_lokal + "/candidate-information/file", // Set the url for your upload script loc
                type: 'POST',
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    $('#name_btcls_file').val(response);
                }
            });
        }
    })

    // ppgdon
    $('#btn-ppgdon').on('click', function() {
        let el = $('#form-candidate-details [name="ppgdon_file"]');

        el.click();
        el.on('change', function() {
            $('#pre_ppgdon_file').val(el.val().replace(/C:\\fakepath\\/i, ''));
        });
    });
    $('#ppgdon_file').on('change', function() {
        if ($('[name="ppgdon_file"]').valid()) {
            var data = new FormData();
            var files = $('[name="ppgdon_file"]').get(0).files;
            if (files.length > 0) data.append("file", files[0]);

            $.ajax({
                ignore: [],
                url: url_media_lokal + "/candidate-information/file", // Set the url for your upload script loc
                type: 'POST',
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    $('#name_ppgdon_file').val(response);
                }
            });
        }
    })

    // iso
    $('#btn-iso').on('click', function() {
        let el = $('#form-candidate-details [name="iso_file"]');

        el.click();
        el.on('change', function() {
            $('#pre_iso_file').val(el.val().replace(/C:\\fakepath\\/i, ''));
        });
    });
    $('#iso_file').on('change', function() {
        if ($('[name="iso_file"]').valid()) {
            var data = new FormData();
            var files = $('[name="iso_file"]').get(0).files;
            if (files.length > 0) data.append("file", files[0]);

            $.ajax({
                ignore: [],
                url: url_media_lokal + "/candidate-information/file", // Set the url for your upload script loc
                type: 'POST',
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    $('#name_iso_file').val(response);
                }
            });
        }
    })

    // cert
    $('#btn-cert').on('click', function() {
        let el = $('#form-candidate-details [name="cert_file"]');

        el.click();
        el.on('change', function() {
            $('#pre_cert_file').val(el.val().replace(/C:\\fakepath\\/i, ''));
        });
    });
    $('#cert_file').on('change', function() {
        if ($('[name="cert_file"]').valid()) {
            var data = new FormData();
            var files = $('[name="cert_file"]').get(0).files;
            if (files.length > 0) data.append("file", files[0]);

            $.ajax({
                ignore: [],
                url: url_media_lokal + "/candidate-information/file", // Set the url for your upload script loc
                type: 'POST',
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    $('#name_cert_file').val(response);
                }
            });
        }
    })
}

function onChangeResume() {
    $('#form-education [name=has_certifications]').on('change', function() {
        let val = $('#form-education [name=has_certifications]:checked').val();

        if (val == '1') {
            $('#certifications_repeater').show();
            $('#certifications_repeater .form-control').each(function() {
                $(this).rules('add', { required: true });
            })
        } else {
            $('#certifications_repeater').hide();
            $('#certifications_repeater').find('[data-repeater-delete]').click();
            $('#certifications_repeater .form-control').val('').change()
            $('#certifications_repeater .form-control').each(function() {
                $(this).rules('remove', 'required');
            })
        }
    })

    $('#form-experience-skills [name=has_experiences]').on('change', function() {
        let val = $('#form-experience-skills [name=has_experiences]:checked').val();

        if (val == '1') {
            $('#experiences_repeater').show();
            $('#experiences_repeater .form-control').each(function() {
                $(this).rules('add', { required: true });
            })
        } else {
            $('#experiences_repeater').hide();
            $('#experiences_repeater').find('[data-repeater-delete]').click();
            $('#experiences_repeater .form-control').val('').change()
            $('#experiences_repeater .form-control').each(function() {
                $(this).rules('remove', 'required');
            })
        }
    })

    $('#c_is_alamat_domisili_ktp').on('change', function() {
        if (this.value == '0') {
            $('#alamat-domisili').find('.form-control').each(function(i, val) {
                $(this).rules('add', { required: true });
            });
            $('#alamat-domisili').show();

        } else {
            $('#alamat-domisili').find('.form-control').each(function(i, val) {
                $(this).rules('remove', 'required');
                $(this).val('').trigger('change');
            });
            $('#alamat-domisili').hide();
        }
    })

    $('#c_mika_hub_karyawan').on('change', function() {
        if (this.value == '1') {
            $('#hubungan-karyawan').find('.form-control').each(function(i, val) {
                $(this).rules('add', { required: true });
            });
            $('#hubungan-karyawan').show();

        } else {
            $('#hubungan-karyawan').find('.form-control').each(function(i, val) {
                $(this).rules('remove', 'required');
                $(this).val('').trigger('change');
            });
            $('#hubungan-karyawan').hide();
        }
    })

    $('#c_str').on('change', function() {
        if (this.value == '1') {
            $('#str-details').find('.form-control').each(function(i, val) {
                $(this).rules('add', { required: true });
            });
            $('#str-details').show();

        } else {
            $('#str-details').find('.form-control').each(function(i, val) {
                $(this).rules('remove', 'required');
                $(this).val('').trigger('change');
            });
            $('#str-details').hide();
        }
    })

    $('#brevet').on('change', function() {
        let val = this.value;
        if (val == 1) {
            $('#upload-brevet').show();
            $('#form-candidate-details [name=brevet_file]').rules('add', { required: true });
        } else {
            $('#upload-brevet').hide();
            $('#upload-brevet').rules('remove', 'required');
        }
    })

    $('#btcls').on('change', function() {
        let val = this.value;
        if (val == 1) {
            $('#upload-btcls').show();
            $('#form-candidate-details [name=btcls_file]').rules('add', { required: true });
        } else {
            $('#upload-btcls').hide();
            $('#upload-btcls').rules('remove', 'required');
        }
    })

    $('#ppgdon').on('change', function() {
        let val = this.value;
        if (val == 1) {
            $('#upload-ppgdon').show();
            $('#form-candidate-details [name=ppgdon_file]').rules('add', { required: true });
        } else {
            $('#upload-ppgdon').hide();
            $('#upload-ppgdon').rules('remove', 'required');
        }
    })

    $('#iso').on('change', function() {
        let val = this.value;
        if (val == 1) {
            $('#upload-iso').show();
            $('#form-candidate-details [name=iso_file]').rules('add', { required: true });
        } else {
            $('#upload-iso').hide();
            $('#upload-iso').rules('remove', 'required');
        }
    })

    $('#cert').on('change', function() {
        let val = this.value;
        if (val == 1) {
            $('#upload-cert').show();
            $('#form-candidate-details [name=cert_file]').rules('add', { required: true });
        } else {
            $('#upload-cert').hide();
            $('#upload-cert').rules('remove', 'required');
        }
    })
}

function datePickerResume() {
    $('#c_tanggal_lahir').datepicker({
        todayHighlight: true,
        orientation: "bottom left",
        templates: arrows,
        format: "dd/mm/yyyy",
        autoclose: true,
        endDate: new Date(),
    });
    $('#c_str_tgl_terbit').datepicker(optDatePicker);
    $('#c_str_expired').datepicker(optDatePicker);
    $('#c_ktp_date').datepicker(optDatePicker);
    $('#c_tanggal_siap_bergabung').datepicker({
        todayHighlight: true,
        orientation: "bottom left",
        templates: arrows,
        format: "dd/mm/yyyy",
        autoclose: true,
        startDate: new Date(),
    });
    $('input.dp-date').mask('00/00/0000');
}
