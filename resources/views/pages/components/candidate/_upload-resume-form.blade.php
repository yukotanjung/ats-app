<div class="bg-white border border-radius-8">
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item flex-root bg-light m-0">
            <a class="nav-link active" id="candidate-details-tab" href="#">
                <div>
                    <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto active">1</span>
                </div>
                <div class="mt-auto">
                    <span class="text-color-secondary-blue-600 font-size-content-caption-strong">Candidate Details</span> <br>
                    <span class="text-color-text-2 font-size-paragraphs-h6">Set Candidate Details</span>
                </div>
            </a>
        </li>

        <li class="nav-item flex-root bg-light m-0">
            <a class="nav-link" id="education-tab" href="#">
                <div>
                    <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto">2</span>
                </div>
                <div class="mt-auto">
                    <span class="text-color-secondary-blue-600 font-size-content-caption-strong">Education</span> <br>
                    <span class="text-color-text-2 font-size-paragraphs-h6">Set Education Background</span>
                </div>
            </a>
        </li>

        <li class="nav-item flex-root bg-light m-0">
            <a class="nav-link" id="experience-skills-tab" href="#">
                <div>
                    <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto">3</span>
                </div>
                <div class="mt-auto">
                    <span class="text-color-secondary-blue-600 font-size-content-caption-strong">Experience & Skills</span> <br>
                    <span class="text-color-text-2 font-size-paragraphs-h6">Set Experience & Skills</span>
                </div>
            </a>
        </li>
    </ul>

    <div class="tab-content m-0 p-8 w-100" id="myTabContent">
        <div class="tab-pane fade m-0 p-0 active show" id="candidate-details" role="tabpanel" aria-labelledby="candidate-details-tab">
            <form id="form-candidate-details" autocomplete="off">
                <div class="row m-0 p-0">
                    <div class="col-12 d-flex flex-column m-0 pt-0 pb-8">
                        <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-3 px-0">Candidate Details</h5>
                        <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
                    </div>

                    <h3 class="col-12 text-dark font-weight-bolder font-size-h5 mb-6">Personal Data</h3>

                    {{-- Candidate Image --}}
                    <div class="col-12 form-group text-center m-0 mb-8 p-0">
                        <div class="image-input image-input-outline  image-input-circle" id="pre_c_image"  style="width:7.8rem; height:7.8rem; ">
                            <div class="image-input-wrapper btn" id="profile_avatar" style="background-image: url({{ asset('/media/cc.png') }}); z-index:2; width:7.8rem; height:7.8rem; "></div>

                            {{-- Condition photo klo ada baru tampilan input --}}
                            <label class="btn btn-xs btn-icon  btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Change Image">
                                {{-- <i class="fa fa-pen icon-sm text-muted btn-circle btn-white" ></i> --}}
                                <input type="file" class="form-control" name="profile_avatar" id="photo"  accept="image/png, image/jpg, image/jpeg"/>
                                <input type="hidden" name="profile_avatar_remove"/>
                                <input type="hidden" class="form-control" id="name_photo" name="name_photo">
                            </label>

                            {{-- <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="Cancel Image">
                                <i class="ki ki-bold-close icon-xs text-muted"></i>
                            </span> --}}
                        </div>

                        <label class="d-block text-color-main-text font-size-paragraphs-caption m-0 pt-0 mt-2 px-0">Upload Profile Picture</label>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    <div class="col-12 row m-0 mb-4 p-0 h-100">
                        <div class="col-6 row m-0 h-100">
                            {{-- Resume / CV --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Resume / CV</label>
                                <div class="input-group m-0">
                                    <input type="text" class="form-control" id="pre_c_resume" placeholder="Upload Resume / CV" readonly/>
                                    <input type="file" class="form-control" id="c_resume" name="c_resume" hidden/>
                                    <input type="hidden" id="name_cv" name="name_cv">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary text-color-main-text d-flex align-items-center gap-8 font-size-paragraphs-caption py-0 px-8" type="button" id="btn-resume">
                                            Attach
                                            <i class="la la-paperclip text-color-main-text"></i>
                                        </button>
                                    </div>
                                </div>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            @if ($page == 'login')
                                {{-- Candidate Source --}}
                                <div class="col-12 form-group m-0 mb-6 px-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Candidate Source</label>
                                    <select class="form-control select2 w-100" name="c_source" id="source" data-placeholder="Careersite, Linkedin, Indeed">
                                        <option></option>
                                    </select>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                            @endif

                            {{-- Nama Lengkap --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Nama Lengkap</label>
                                <input type="text" class="form-control" name="c_nama_lengkap" id="c_nama_lengkap" placeholder="Nama Lengkap">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Jenis Kelamin --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Jenis Kelamin</label>
                                <select class="form-control select2 w-100" name="c_jenis_kelamin" id="c_jenis_kelamin" data-placeholder="Pilih salah satu">
                                    <option></option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                        </div>

                        <div class="col-6 row m-0 h-100">
                            {{-- Tempat Lahir --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Tempat Lahir</label>
                                <input type="text" id="c_tempat_lahir" name="c_tempat_lahir" class="form-control" placeholder="Tempat Lahir"/>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Tanggal Lahir --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Tanggal Lahir</label>
                                <input type="text" id="c_tanggal_lahir" name="c_tanggal_lahir" class="form-control dp-date" placeholder="DD/MM/YYYY"/>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Agama --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Agama</label>
                                <select class="form-control select2 w-100" name="c_agama" id="c_agama" data-placeholder="Pilih salah satu">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Status Perkawinan --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Status Perkawinan</label>
                                <select class="form-control select2 w-100" name="c_status_perkawinan" id="c_status_perkawinan" data-placeholder="Pilih salah satu">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="col-12 d-flex flex-column m-0 pt-0 pb-8">
                        <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-3 px-0">Communication</h5>
                        <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
                    </div> --}}

                    <h3 class="col-12 text-dark font-weight-bolder font-size-h5 mb-6">Communication</h3>

                    <div class="col-12 row m-0 mb-4 p-0 h-100">
                        <div class="col-6 row m-0 h-100">
                            {{-- Email --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Email</label>
                                <input type="text" class="form-control" name="c_email" id="c_email" placeholder="Email (contoh: user@gmail.com)">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Nomor HP --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Nomor HP</label>
                                <div class="d-flex gap-8">
                                    <select class="form-control select2 w-100" name="c_country_code" id="c_country_code" data-placeholder="Country Code">
                                        <option></option>
                                    </select>
                                    <input type="text" class="form-control w-100" name="c_phone" id="c_phone" placeholder="Nomor HP (contoh: 89123xxxxx)">
                                </div>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                        </div>

                        <div class="col-6 row m-0 h-100">
                            {{-- Instagram --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Instagram</label>
                                <input type="text" class="form-control" name="c_instagram" id="c_instagram" placeholder="johndoe">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="col-12 d-flex flex-column m-0 pt-0 pb-8">
                        <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-3 px-0">Personal ID</h5>
                        <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
                    </div> --}}
                    <h3 class="col-12 text-dark font-weight-bolder font-size-h5 mb-6">Personal ID</h3>

                    <div class="col-12 row m-0 mb-4 p-0 h-100">
                        <div class="col-6 row m-0 h-100">
                            {{-- KTP --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">KTP</label>
                                <input type="text" class="form-control" name="c_ktp" id="c_ktp" placeholder="KTP" maxlength="16">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                            {{-- KTP --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">NPWP</label>
                                <input type="text" class="form-control" name="c_ktp" id="c_ktp" placeholder="NPWP" maxlength="16">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                        </div>
                        <div class="col-6 row m-0 h-100">
                            {{-- KTP --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">BPJS Kesehatan</label>
                                <input type="text" class="form-control" name="c_ktp" id="c_ktp" placeholder="BPJS Kesehatan" maxlength="16">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                            {{-- KTP --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">BPJS Ketenagakerjaan</label>
                                <input type="text" class="form-control" name="c_ktp" id="c_ktp" placeholder="BPJS Ketenagakerjaan" maxlength="16">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                            {{-- Apakah Memiliki STR yang Aktif Berlaku --}}
                            <div class="col-12 form-group m-0 mb-6 px-0 d-none">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Apakah Memiliki STR yang Aktif Berlaku</label>
                                <select class="form-control select2 w-100" name="c_str" id="c_str" data-placeholder="Pilih salah satu">
                                    <option></option>
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            <div id="str-details" class="col-12 row m-0 p-0" style="display: none">
                                {{-- Nomor STR --}}
                                <div class="col-12 form-group m-0 mb-6 px-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Nomor STR</label>
                                    <input type="text" class="form-control" name="c_str_nomor" id="c_str_nomor" placeholder="Nomor STR">
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>

                                {{-- Lokasi STR Terbit --}}
                                <div class="col-12 form-group m-0 mb-6 px-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Lokasi STR Terbit</label>
                                    <input type="text" class="form-control" name="c_str_lokasi_terbit" id="c_str_lokasi_terbit" placeholder="Lokasi STR Terbit">
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>

                                <div class="col-12 row m-0 mb-6 px-0">
                                    {{-- Tanggal STR terbit --}}
                                    <div class="col-6 form-group m-0 pl-0">
                                        <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Tanggal STR Terbit</label>
                                        <input type="text" class="form-control dp-date" id="c_str_tgl_terbit" name="c_str_tgl_terbit" placeholder="DD/MM/YYYY"/>
                                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                    </div>

                                    {{-- Tanggal STR habis berlaku --}}
                                    <div class="col-6 form-group m-0 pr-0">
                                        <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Tanggal STR Habis Berlaku</label>
                                        <input type="text" class="form-control dp-date" id="c_str_expired" name="c_str_expired" placeholder="DD/MM/YYYY"/>
                                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- <div class="col-12 d-flex flex-column m-0 pt-0 pb-8">
                        <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-3 px-0">Alamat Sesuai KTP</h5>
                        <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
                    </div> --}}
                    <h3 class="col-12 text-dark font-weight-bolder font-size-h5 mb-6">Alamat</h3>

                    <div class="col-12 row m-0 mb-4 p-0 h-100">
                        <div class="col-6 row m-0 h-100">
                            {{-- Alamat Lengkap (No. Rumah, Nama Jalan, Kelurahan) --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Alamat Lengkap (No. Rumah, Nama Jalan, Kelurahan)</label>
                                <input type="text" class="form-control" name="c_alamat_lengkap_sk" id="c_alamat_lengkap_sk" placeholder="Alamat Lengkap (No. Rumah, Nama Jalan, Kelurahan)">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Provinsi --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Provinsi</label>
                                <select class="form-control select2 w-100" name="c_provinsi_sk" id="c_provinsi_sk" data-placeholder="Pilih salah satu">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Kecamatan --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Kecamatan</label>
                                <select class="form-control select2 w-100" name="c_kecamatan_sk" id="c_kecamatan_sk" data-placeholder="Pilih salah satu">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                        </div>
                        <div class="col-6 row m-0 h-100">
                            {{-- Negara --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Negara</label>
                                <select class="form-control select2 w-100" name="c_negara_sk" id="c_negara_sk" data-placeholder="Pilih salah satu">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Kota / Kabupaten --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Kota / Kabupaten</label>
                                <select class="form-control select2 w-100" name="c_kabupaten_sk" id="c_kabupaten_sk" data-placeholder="Pilih salah satu">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            <div class="col-12 row m-0 mb-6 px-0">
                                {{-- RT / RW --}}
                                <div class="col-6 form-group m-0 pl-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">RT / RW</label>
                                    <input type="text" class="form-control" name="c_rt_rw_sk" id="c_rt_rw_sk" placeholder="RT / RW">
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>

                                {{-- Kode Pos --}}
                                <div class="col-6 form-group m-0 pr-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Kode Pos</label>
                                    <input type="text" class="form-control" name="c_kode_pos_sk" id="c_kode_pos_sk" placeholder="Kode Pos">
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                            </div>

                            {{-- Alamat Domisili sama dengan KTP --}}
                            <div class="col-12 form-group m-0 mb-6 px-0 d-none">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Alamat Domisili sama dengan KTP</label>
                                <select class="form-control select2 w-100" name="c_is_alamat_domisili_ktp" id="c_is_alamat_domisili_ktp" data-placeholder="Pilih salah satu">
                                    <option></option>
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 row p-0 m-0 h-100" id="alamat-domisili" style="display: none">
                        {{-- <div class="col-12 d-flex flex-column m-0 pt-0 pb-8">
                            <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-3 px-0">Alamat Domisili</h5>
                            <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
                        </div> --}}
                        <h3 class="col-12 text-dark font-weight-bolder font-size-h5 mb-6">Alamat Domisili</h3>

                        <div class="col-12 row m-0 mb-4 p-0 h-100">
                            <div class="col-6 row m-0 h-100">
                                {{-- Alamat Lengkap (No. Rumah, Nama Jalan, Kelurahan) --}}
                                <div class="col-12 form-group m-0 mb-6 px-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Alamat Lengkap (No. Rumah, Nama Jalan, Kelurahan)</label>
                                    <input type="text" class="form-control" name="c_alamat_lengkap_d" id="c_alamat_lengkap_d" placeholder="Alamat Lengkap (No. Rumah, Nama Jalan, Kelurahan)">
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>

                                {{-- Provinsi --}}
                                <div class="col-12 form-group m-0 mb-6 px-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Provinsi</label>
                                    <select class="form-control select2 w-100" name="c_provinsi_d" id="c_provinsi_d" data-placeholder="Pilih salah satu">
                                        <option></option>
                                    </select>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>

                                {{-- Kecamatan --}}
                                <div class="col-12 form-group m-0 mb-6 px-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Kecamatan</label>
                                    <select class="form-control select2 w-100" name="c_kecamatan_d" id="c_kecamatan_d" data-placeholder="Pilih salah satu">
                                        <option></option>
                                    </select>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                            </div>
                            <div class="col-6 row m-0 h-100">
                                {{-- Negara --}}
                                <div class="col-12 form-group m-0 mb-6 px-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Negara</label>
                                    <select class="form-control select2 w-100" name="c_negara_d" id="c_negara_d" data-placeholder="Pilih salah satu">
                                        <option></option>
                                    </select>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>

                                {{-- Kota / Kabupaten --}}
                                <div class="col-12 form-group m-0 mb-6 px-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Kota / Kabupaten</label>
                                    <select class="form-control select2 w-100" name="c_kabupaten_d" id="c_kabupaten_d" data-placeholder="Pilih salah satu">
                                        <option></option>
                                    </select>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>

                                <div class="col-12 row m-0 mb-6 px-0">
                                    {{-- RT / RW --}}
                                    <div class="col-6 form-group m-0 pl-0">
                                        <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">RT / RW</label>
                                        <input type="text" class="form-control" name="c_rt_rw_d" id="c_rt_rw_d" placeholder="RT / RW">
                                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                    </div>

                                    {{-- Kode Pos --}}
                                    <div class="col-6 form-group m-0 pr-0">
                                        <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Kode Pos</label>
                                        <input type="text" class="form-control" name="c_kode_pos_d" id="c_kode_pos_d" placeholder="Kode Pos">
                                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="col-12 d-flex flex-column m-0 pt-0 pb-8">
                        <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-3 px-0">Informasi Kesehatan</h5>
                        <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
                    </div> --}}
                    <h3 class="d-none col-12 text-dark font-weight-bolder font-size-h5 mb-6">Informasi Kesehatan</h3>

                    <div class="d-none col-12 row m-0 mb-4 p-0 h-100">
                        <div class="col-6 row m-0 h-100">
                            {{-- Tinggi Badan --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Tinggi Badan</label>
                                <input type="text" class="form-control" name="c_tinggi_badan" id="c_tinggi_badan" placeholder="Tinggi badan dalam cm">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                        </div>

                        <div class="col-6 row m-0 h-100">
                            {{-- Berat Badan --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Berat Badan</label>
                                <input type="text" class="form-control" name="c_berat_badan" id="c_berat_badan" placeholder="Berat badan dalam kg">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="col-12 d-flex flex-column m-0 pt-0 pb-8">
                        <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-3 px-0">Lainnya</h5>
                        <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
                    </div> --}}
                    <h3 class="d-none col-12 text-dark font-weight-bolder font-size-h5 mb-6">Lainnya</h3>

                    <div class="d-none col-12 row m-0 mb-4 p-0 h-100">
                        <div class="col-6 row m-0 h-100">
                            {{-- Bersedia Kerja Lembur --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Bersedia Kerja Lembur</label>
                                <select class="form-control select2 w-100" name="c_lembur" id="c_lembur" data-placeholder="Pilih salah satu">
                                    <option></option>
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Bersedia Bekerja di Hari Minggu / Libur Nasional / Hari Besar --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Bersedia Bekerja di Hari Minggu / Libur Nasional / Hari Besar</label>
                                <select class="form-control select2 w-100" name="c_kerja_hari_libur" id="c_kerja_hari_libur" data-placeholder="Pilih salah satu">
                                    <option></option>
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Bersedia Bekerja Shift --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Bersedia Bekerja Shift</label>
                                <select class="form-control select2 w-100" name="c_kerja_shift" id="c_kerja_shift" data-placeholder="Pilih salah satu">
                                    <option></option>
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Bersedia Ditempatkan di Seluruh Cabang Agrinesia --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Bersedia Ditempatkan di Seluruh Cabang Agrinesia</label>
                                <select class="form-control select2 w-100" name="c_kerja_semua_cabang_mika" id="c_kerja_semua_cabang_mika" data-placeholder="Pilih salah satu">
                                    <option></option>
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Gaji yang Diharapkan (GROSS) --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Gaji yang Diharapkan (GROSS)</label>
                                <input type="text" data-type="currency" class="form-control" name="c_gaji_diharapkan" id="c_gaji_diharapkan" placeholder="Gaji yang Diharapkan (GROSS)"/>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Kapan Anda Siap Bergabung --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Kapan Anda Siap Bergabung</label>
                                <input type="text" id="c_tanggal_siap_bergabung" name="c_tanggal_siap_bergabung" class="form-control dp-date" placeholder="DD/MM/YYYY"/>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Memiliki hubungan dengan karyawan Agrinesia --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Memiliki hubungan dengan karyawan Agrinesia</label>
                                <select class="form-control select2 w-100" name="c_mika_hub_karyawan" id="c_mika_hub_karyawan" data-placeholder="Pilih salah satu">
                                    <option></option>
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            <div class="col-12 row m-0 p-0" id="hubungan-karyawan" style="display: none">
                                {{-- Apakah Hubungan Anda dengan Karyawan Tersebut --}}
                                <div class="col-12 mika-hub-keluarga form-group m-0 mb-6 px-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Apakah Hubungan Anda dengan Karyawan Tersebut</label>
                                    <select class="form-control select2 w-100" name="c_mika_jenis_hub_karyawan" id="c_mika_jenis_hub_karyawan" data-placeholder="Pilih salah satu">
                                        <option></option>
                                        <option value="1">Teman</option>
                                        <option value="2">Saudara Kandung</option>
                                        <option value="3">Saudara dari Ayah</option>
                                        <option value="4">Saudara dari Ibu</option>
                                        <option></option>
                                    </select>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>

                                {{-- Nama --}}
                                <div class="col-12 form-group m-0 mb-6 px-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Nama</label>
                                    <input type="text" class="form-control" name="c_mika_hub_karyawan_nama" id="c_mika_hub_karyawan_nama" placeholder="Nama">
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>

                                {{-- Bagian --}}
                                <div class="col-12 form-group m-0 mb-6 px-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Bagian</label>
                                    <input type="text" class="form-control" name="c_mika_hub_karyawan_bagian" id="c_mika_hub_karyawan_bagian" placeholder="Bagian">
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>

                                {{-- Jabatan --}}
                                <div class="col-12 form-group m-0 mb-6 px-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Jabatan</label>
                                    <input type="text" class="form-control" name="c_mika_hub_karyawan_jabatan" id="c_mika_hub_karyawan_jabatan" placeholder="Jabatan">
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>

                                {{-- Lokasi Agrinesia --}}
                                <div class="col-12 form-group m-0 mb-6 px-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Lokasi Agrinesia</label>
                                    <input type="text" class="form-control" name="c_mika_hub_karyawan_lokasi" id="c_mika_hub_karyawan_lokasi" placeholder="Lokasi Agrinesia">
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 row m-0 h-100">
                            {{-- Buta Warna --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Buta Warna</label>
                                <select class="form-control select2 w-100" name="blind" id="blind" data-placeholder="Pilih salah satu">
                                    <option></option>
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Apakah Memiliki Sertifikat Brevet yang Masih Berlaku --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Apakah Memiliki Sertifikat Brevet yang Masih Berlaku</label>
                                <select class="form-control select2 w-100" name="brevet" id="brevet" data-placeholder="Pilih salah satu">
                                    <option></option>
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                            <div class="col-12 form-group m-0 mb-6 px-0" id="upload-brevet" style="display: none;">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Upload Sertifikat Brevet</label>
                                <div class="input-group m-0">
                                    <input type="text" class="form-control" id="pre_brevet_file" placeholder="Upload Sertifikat Brevet" readonly/>
                                    <input type="file" class="form-control" id="brevet_file" name="brevet_file" hidden/>
                                    <input type="hidden" id="name_brevet_file" name="name_brevet_file">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary text-color-main-text d-flex align-items-center gap-8 font-size-paragraphs-caption py-0 px-8" type="button" id="btn-brevet">
                                            Attach
                                            <i class="la la-paperclip text-color-main-text"></i>
                                        </button>
                                    </div>
                                </div>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Apakah Memiliki Sertifikat Pelatihan BTCLS yang Masih Berlaku --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Apakah Memiliki Sertifikat Pelatihan BTCLS yang Masih Berlaku</label>
                                <select class="form-control select2 w-100" name="btcls" id="btcls" data-placeholder="Pilih salah satu">
                                    <option></option>
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                            <div class="col-12 form-group m-0 mb-6 px-0" id="upload-btcls" style="display: none;">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Upload Sertifikat Pelatihan BTCLS</label>
                                <div class="input-group m-0">
                                    <input type="text" class="form-control" id="pre_btcls_file" placeholder="Upload Sertifikat Pelatihan BTCLS" readonly/>
                                    <input type="file" class="form-control" id="btcls_file" name="btcls_file" hidden/>
                                    <input type="hidden" id="name_btcls_file" name="name_btcls_file">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary text-color-main-text d-flex align-items-center gap-8 font-size-paragraphs-caption py-0 px-8" type="button" id="btn-btcls">
                                            Attach
                                            <i class="la la-paperclip text-color-main-text"></i>
                                        </button>
                                    </div>
                                </div>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Apakah Memiliki Sertifikat PPGDON yang Masih Berlaku --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Apakah Memiliki Sertifikat PPGDON yang Masih Berlaku</label>
                                <select class="form-control select2 w-100" name="ppgdon" id="ppgdon" data-placeholder="Pilih salah satu">
                                    <option></option>
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                            <div class="col-12 form-group m-0 mb-6 px-0" id="upload-ppgdon" style="display: none;">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Upload Sertifikat PPGDON</label>
                                <div class="input-group m-0">
                                    <input type="text" class="form-control" id="pre_ppgdon_file" placeholder="Upload Sertifikat PPGDON" readonly/>
                                    <input type="file" class="form-control" id="ppgdon_file" name="ppgdon_file" hidden/>
                                    <input type="hidden" id="name_ppgdon_file" name="name_ppgdon_file">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary text-color-main-text d-flex align-items-center gap-8 font-size-paragraphs-caption py-0 px-8" type="button" id="btn-ppgdon">
                                            Attach
                                            <i class="la la-paperclip text-color-main-text"></i>
                                        </button>
                                    </div>
                                </div>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Apakah Memiliki Sertifikat ISO yang Masih Berlaku --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Apakah Memiliki Sertifikat ISO yang Masih Berlaku</label>
                                <select class="form-control select2 w-100" name="iso" id="iso" data-placeholder="Pilih salah satu">
                                    <option></option>
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                            <div class="col-12 form-group m-0 mb-6 px-0" id="upload-iso" style="display: none;">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Upload Sertifikat ISO</label>
                                <div class="input-group m-0">
                                    <input type="text" class="form-control" id="pre_iso_file" placeholder="Upload Sertifikat ISO" readonly/>
                                    <input type="file" class="form-control" id="iso_file" name="iso_file" hidden/>
                                    <input type="hidden" id="name_iso_file" name="name_iso_file">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary text-color-main-text d-flex align-items-center gap-8 font-size-paragraphs-caption py-0 px-8" type="button" id="btn-iso">
                                            Attach
                                            <i class="la la-paperclip text-color-main-text"></i>
                                        </button>
                                    </div>
                                </div>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Apakah Memiliki Sertifikat Ruang Khusus yang Masih Berlaku --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Apakah Memiliki Sertifikat Ruang Khusus yang Masih Berlaku</label>
                                <select class="form-control select2 w-100" name="cert" id="cert" data-placeholder="Pilih salah satu">
                                    <option></option>
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                            <div class="col-12 form-group m-0 mb-6 px-0" id="upload-cert" style="display: none;">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Upload Sertifikat Ruang Khusus</label>
                                <div class="input-group m-0">
                                    <input type="text" class="form-control" id="pre_cert_file" placeholder="Upload Sertifikat Ruang Khusus" readonly/>
                                    <input type="file" class="form-control" id="cert_file" name="cert_file" hidden/>
                                    <input type="hidden" id="name_cert_file" name="name_cert_file">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary text-color-main-text d-flex align-items-center gap-8 font-size-paragraphs-caption py-0 px-8" type="button" id="btn-cert">
                                            Attach
                                            <i class="la la-paperclip text-color-main-text"></i>
                                        </button>
                                    </div>
                                </div>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-24 m-0 pt-10 pb-0 px-0">
                        <button type="submit" form="form-candidate-details" class="btn btn-primary btn-300 font-size-content-label-medium">Next</button>
                    </div>

                </div>
            </form>
        </div>

        <div class="tab-pane fade show" id="education" role="tabpanel" aria-labelledby="education-tab">
            <form id="form-education" autocomplete="off">
                <div class="row m-0 p-0">
                    <div class="col-12 d-flex flex-column m-0 pt-0 pb-8 px-0">
                        <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-3 px-0">Data Pendidikan (Education)</h5>
                        <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
                    </div>

                    {{-- education --}}
                    <div class="col-12 mb-8 px-0" id="educations_repeater">
                        <div data-repeater-list="educations_repeater">
                            <div data-repeater-item>
                                <div class="separator separator-danger text-color-primary-red font-size-heading-2 cursor-pointer my-10" data-repeater-delete="" type="button">Remove Education</div>

                                <div class="row p-0 educ-item">
                                    <div class="col-6 row m-0 h-100">
                                        {{-- Strata Pendidikan --}}
                                        <div class="col-12 form-group m-0 mb-6 px-0">
                                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Strata Pendidikan</label>
                                            <select class="form-control select2 w-100 c_educ_strata" name="c_educ_strata" data-placeholder="Strata Pendidikan">
                                                <option></option>
                                            </select>
                                            <input type="hidden" class="c_educ_strata_code" name="c_educ_strata_code">
                                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                        </div>

                                        {{-- Nama Institusi Pendidikan --}}
                                        <div class="col-12 form-group m-0 mb-6 px-0">
                                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Nama Institusi Pendidikan</label>
                                            {{-- <input type="text" clas?s="form-control c_educ_institution" name="c_educ_institution" placeholder="Nama Institusi Pendidikan"> --}}
                                            <select class="form-control select2 w-100 c_educ_institution" name="c_educ_institution" data-placeholder="Nama Institusi Pendidikan">
                                                <option></option>
                                            </select>
                                            <input type="hidden" class="c_educ_institution_desc" name="c_educ_institution_desc">
                                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                        </div>

                                        {{-- Jurusan Pendidikan --}}
                                        <div class="col-12 form-group m-0 mb-6 px-0">
                                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Jurusan Pendidikan</label>
                                            {{-- <input type="text" class="form-control c_educ_jurusan" name="c_educ_jurusan" placeholder="Jurusan Pendidikan" value=""> --}}
                                            <select class="form-control select2 w-100 c_educ_jurusan" name="c_educ_jurusan" data-placeholder="Jurusan Pendidikan">
                                                <option></option>
                                            </select>
                                            <input type="hidden" class="c_educ_jurusan_desc" name="c_educ_jurusan_desc">
                                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                        </div>
                                    </div>
                                    <div class="col-6 row m-0 h-100">
                                        {{-- IPK --}}
                                        <div class="col-12 form-group m-0 mb-6 px-0">
                                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">IPK</label>
                                            <input type="text" class="form-control c_ipk" name="c_ipk" placeholder="IPK">
                                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                        </div>

                                        <div class="col-12 row m-0 mb-6 px-0">
                                            {{-- Tahun Mulai --}}
                                            <div class="col-6 form-group m-0 pl-0">
                                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Tahun Mulai</label>
                                                <input type="text" class="form-control c_educ_mulai" name="c_educ_mulai" placeholder="DD/MM/YYYY">
                                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                            </div>

                                            {{-- Tahun Lulus --}}
                                            <div class="col-6 form-group m-0 pr-0">
                                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Tahun Lulus</label>
                                                <input type="text" class="form-control c_educ_lulus" name="c_educ_lulus" placeholder="DD/MM/YYYY">
                                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="separator separator-primary text-color-primary-blue-500 font-size-heading-2 cursor-pointer my-10" data-repeater-create="" type="button" id="educations-tab" >Add more Education</div>
                    </div>

                    <div class="col-12 d-flex flex-column m-0 pt-0 pb-8 px-0">
                        <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-3 px-0">Data Pelatihan & Sertifikasi</h5>
                        <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
                    </div>

                    {{-- certification --}}
                    <div class="col-12 form-group m-0 mb-6 px-0">
                        <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Apakah memiliki data pelatihan & sertifikasi?</label>
                        <div class="radio-inline gap-8">
                            <label class="radio radio-primary font-size-paragraphs-caption">
                                <input type="radio" name="has_certifications" value="1"/>
                                <span></span>
                                Ya
                            </label>
                            <label class="radio radio-primary font-size-paragraphs-caption">
                                <input type="radio" name="has_certifications" value="0" checked/>
                                <span></span>
                                Tidak
                            </label>
                        </div>
                    </div>
                    <div class="col-12 px-0" id="certifications_repeater" style="display: none">
                        <div data-repeater-list="certifications_repeater">
                            <div data-repeater-item>
                                <div class="separator separator-danger text-color-primary-red font-size-heading-2 cursor-pointer my-10" data-repeater-delete="" type="button">Remove Certification</div>

                                <div class="row p-0 cert-item">
                                    <div class="col-6 row m-0 h-100">
                                        {{-- Nama Pelatihan / Sertifikasi --}}
                                        <div class="col-12 form-group m-0 mb-6 px-0">
                                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Nama Pelatihan / Sertifikasi</label>
                                            <input type="text" class="form-control c_sertifikasi" name="c_sertifikasi" placeholder="Nama Pelatihan / Sertifikasi">
                                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                        </div>

                                        {{-- Penyelenggara --}}
                                        <div class="col-12 form-group m-0 mb-6 px-0">
                                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Penyelenggara</label>
                                            <input type="text" class="form-control c_penyelenggara" name="c_penyelenggara" placeholder="Penyelenggara">
                                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                        </div>
                                    </div>
                                    <div class="col-6 row m-0 h-100">
                                        {{-- Tahun --}}
                                        {{-- <div class="col-12 form-group m-0 mb-6 px-0">
                                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Tahun</label>
                                            <input type="text" class="form-control c_sertifikasi_tahun" name="c_sertifikasi_tahun" placeholder="Tahun">
                                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                        </div> --}}

                                        <div class="col-12 row m-0 mb-6 px-0">
                                            {{-- Tahun Mulai --}}
                                            <div class="col-6 form-group m-0 pl-0">
                                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Tahun Mulai</label>
                                                <input type="text" class="form-control c_sertifikasi_mulai" name="c_sertifikasi_mulai" placeholder="DD/MM/YYYY">
                                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                            </div>

                                            {{-- Tahun Lulus --}}
                                            <div class="col-6 form-group m-0 pr-0">
                                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Tahun Selesai</label>
                                                <input type="text" class="form-control c_sertifikasi_selesai" name="c_sertifikasi_selesai" placeholder="DD/MM/YYYY">
                                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                            </div>
                                        </div>

                                        {{-- Durasi --}}
                                        {{-- <div class="col-12 form-group m-0 mb-6 px-0">
                                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Durasi</label>
                                            <input type="text" class="form-control c_sertifikasi_durasi" name="c_sertifikasi_durasi" placeholder="Durasi">
                                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                        </div> --}}
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="separator separator-primary text-color-primary-blue-500 font-size-heading-2 cursor-pointer my-10" data-repeater-create="" type="button" id="certifications-tab" >Add more Certification</div>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-24 m-0 pt-10 pb-0 px-0">
                        <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium back" data-tab="candidate-details-tab">Prev</button>
                        <button type="submit" form="form-education" class="btn btn-primary btn-300 font-size-content-label-medium">Next</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="tab-pane fade show" id="experience-skills" role="tabpanel" aria-labelledby="experience-skills-tab">
            <form id="form-experience-skills" autocomplete="off">
                <div class="row m-0 p-0">
                    <div class="col-12 d-flex flex-column m-0 pt-0 pb-8 px-0">
                        <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-3 px-0">Experience</h5>
                        <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
                    </div>

                    {{-- Experience --}}
                    <div class="col-12 form-group m-0 mb-6 px-0">
                        <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Apakah memiliki experience?</label>
                        <div class="radio-inline gap-8">
                            <label class="radio radio-primary font-size-paragraphs-caption">
                                <input type="radio" name="has_experiences" value="1"/>
                                <span></span>
                                Ya
                            </label>
                            <label class="radio radio-primary font-size-paragraphs-caption">
                                <input type="radio" name="has_experiences" value="0" checked/>
                                <span></span>
                                Tidak
                            </label>
                        </div>
                    </div>
                    <div class="col-12 px-0" id="experiences_repeater" style="display: none">
                        <div data-repeater-list="experiences_repeater">
                            <div data-repeater-item>
                                <div class="separator separator-danger text-color-primary-red font-size-heading-2 cursor-pointer my-10" data-repeater-delete="experiences_repeater">Remove Experience</div>

                                <div class="row p-0 exp-item">
                                    <div class="col-6 row m-0 py-0 h-100">
                                        {{-- Nama Perusahaan --}}
                                        <div class="col-12 form-group m-0 mb-6 px-0">
                                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Nama Perusahaan</label>
                                            <input type="text" class="form-control c_nama_perusahaan" name="c_nama_perusahaan" placeholder="Nama Perusahaan">
                                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                        </div>

                                        {{-- Lokasi Perusahaan --}}
                                        <div class="col-12 form-group m-0 mb-6 px-0">
                                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Lokasi Perusahaan</label>
                                            <input type="text" class="form-control c_lokasi_perusahaan" name="c_lokasi_perusahaan" placeholder="Lokasi Perusahaan">
                                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                        </div>

                                        {{-- Industri Perusahaan --}}
                                        <div class="col-12 form-group m-0 mb-6 px-0">
                                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Industri Perusahaan</label>
                                            {{-- <input type="text" class="form-control c_industri_perusahaan" name="c_industri_perusahaan" placeholder="Industri Perusahaan"> --}}
                                            <select class="form-control select2 w-100 c_industri_perusahaan" name="c_industri_perusahaan" data-placeholder="Industri Perusahaan">
                                                <option></option>
                                            </select>

                                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                        </div>

                                        {{-- Status Kepegawaian --}}
                                        <div class="col-12 form-group m-0 mb-6 px-0">
                                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Status Kepegawaian</label>
                                            {{-- <input type="text" class="form-control c_status_kepegawaian" name="c_status_kepegawaian" placeholder="Status Kepegawaian"> --}}
                                            <select class="form-control select2 w-100 c_status_kepegawaian" name="c_status_kepegawaian" data-placeholder="Status Kepegawaian">
                                                <option></option>
                                            </select>
                                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                        </div>
                                    </div>
                                    <div class="col-6 row m-0 py-0 h-100">
                                        {{-- Posisi Kerja --}}
                                        <div class="col-12 form-group m-0 mb-6 px-0">
                                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Posisi Kerja</label>
                                            <input type="text" class="form-control c_posisi_kerja" name="c_posisi_kerja" placeholder="Posisi Kerja">
                                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                        </div>

                                        <div class="col-12 row m-0 mb-6 px-0">
                                            {{-- Mulai Bekerja dari --}}
                                            <div class="col-6 form-group m-0 pl-0">
                                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Mulai Bekerja dari</label>
                                                <input type="text" class="form-control cursor-pointer c_exp_mulai" name="c_exp_mulai" placeholder="Mulai Bekerja dari"/>
                                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                            </div>

                                            {{-- Sampai dengan --}}
                                            <div class="col-6 form-group m-0 pr-0">
                                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Sampai dengan</label>
                                                <input type="text" class="form-control cursor-pointer c_exp_selesai" name="c_exp_selesai" placeholder="Sampai dengan"/>
                                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                            </div>
                                        </div>

                                        {{-- Gaji Terakhir --}}
                                        <div class="col-12 form-group m-0 mb-6 px-0">
                                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Gaji Terakhir</label>
                                            <input type="text" data-type="currency" class="form-control c_gaji_terakhir" name="c_gaji_terakhir" placeholder="Gaji Terakhir">
                                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                        </div>

                                        {{-- Alasan Keluar --}}
                                        <div class="col-12 form-group m-0 mb-6 px-0">
                                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Alasan Keluar</label>
                                            <input type="text" class="form-control c_alasan_keluar" name="c_alasan_keluar" placeholder="Alasan Keluar">
                                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="separator separator-primary text-color-primary-blue-500 font-size-heading-2 cursor-pointer my-10 separator-experience" data-repeater-create="experiences_repeater">Add more Experiences</div>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-24 m-0 pt-10 pb-0 px-0">
                        <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium back" data-tab="education-tab">Prev</button>
                        <button type="submit" form="form-experience-skills" id="btn-experience-skills" class="btn btn-primary btn-300 font-size-content-label-medium">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
