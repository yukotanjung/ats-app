<div id="loading-tab-candidate">
    <div class="card card-custom card-border m-0 p-8">
        <div class="card-header border-0 m-0 p-0">
            <div class="card-title ssc-head-line w-30"></div>
        </div>

        <div class="card-body m-0 p-0">
            <div class="d-flex flex-row w-50">
                <div class="d-flex flex-column flex-root mr-2">
                    <div class="ssc-line w-80 mb-4"></div>
                    <div class="ssc-line w-80 mb-4"></div>
                    <div class="ssc-line w-80 mb-4"></div>
                    <div class="ssc-line w-80 mb-4"></div>
                    <div class="ssc-line w-80 mb-4"></div>
                    <div class="ssc-line w-80 mb-4"></div>
                    <div class="ssc-line w-80 mb-4"></div>
                </div>
                <div class="d-flex flex-column flex-root">
                    <div class="ssc-line w-80 mb-4"></div>
                    <div class="ssc-line w-80 mb-4"></div>
                    <div class="ssc-line w-80 mb-4"></div>
                    <div class="ssc-line w-80 mb-4"></div>
                    <div class="ssc-line w-80 mb-4"></div>
                    <div class="ssc-line w-80 mb-4"></div>
                    <div class="ssc-line w-80 mb-4"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="tab-content mt-5" id="tab-candidate" style="display: none;">
    {{-- Tab Content Biodata 1 --}}
    <div class="tab-pane fade show active" id="tab_about" role="tabpanel" aria-labelledby="tab_about">
        <div class="card card-custom card-fit card-border m-0 py-10 px-5">
            <div class="card-body m-0 p-0">
                <div class="d-flex flex-column w-100">
                    {{-- <span class="text-color-main-text font-size-heading-3 font-weight-bold m-0 mb-4 p-0">Vacancy Information</span> --}}
                    <div class="row m-0 p-0">
                        <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-3 font-weight-bold pl-3">Personal Data</span>
                                        <table class="table mt-5 w-100">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Nama Lengkap</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_name">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Jenis Kelamin</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_gender">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Tempat Lahir</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_place">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Tanggal Lahir</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_birth">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Usia</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_age">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Status Perkawinan</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_merried">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Agama</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_religion">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">No KTP</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_ktp">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-3 font-weight-bold pl-3">Alamat Domisili</span>
                                        <table class="table mt-5 w-100">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Alamat Lengkap</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_alamat_domi">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">RT / RW</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_rt_domi">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Kota / Kabupaten</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_kota_domi">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Kecamatan</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_kec_domi">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Provinsi</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_prov_domi">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Negara</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_negara_domi">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Kode Pos</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_kode_pos_domi">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        {{-- <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-3 font-weight-bold pl-3">Personal ID</span>
                                        <table class="table mt-5 w-100">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Lokasi KTP Terbit</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_location_ktp">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Tanggal KTP Terbit</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_tgl_terbit_ktp">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Apakah memiliki STR ?</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_memiliki_str">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Nomor STR</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_no_str">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Lokasi Terbit STR</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_lokasi_terbit_str">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Tanggal STR Terbit</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_tgl_terbit_str">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Tanggal STR Habis</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_tgl_str_habis">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div> --}}
                    </div>

                    {{-- Alamat --}}
                    {{-- <div class="row m-0 p-0">
                        <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-3 font-weight-bold pl-3">Alamat Seusai KTP</span>
                                        <table class="table mt-5 w-100">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Alamat Lengkap</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_alamat">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">RT / RW</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_rt">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Kota / Kabupaten</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_kota">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Kecamatan</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_kec">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Provinsi</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_provinsi">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Negara</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_negara">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Kode Pos</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_kode_pos">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-3 font-weight-bold pl-3">Alamat Domisili</span>
                                        <table class="table mt-5 w-100">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Alamat Lengkap</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_alamat_domi">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">RT / RW</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_rt_domi">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Kota / Kabupaten</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_kota_domi">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Kecamatan</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_kec_domi">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Provinsi</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_prov_domi">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Negara</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_negara_domi">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Kode Pos</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_kode_pos_domi">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div> --}}

                    {{-- Pendidikan --}}
                    <div class="row m-0 p-0">
                        <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-3 font-weight-bold pl-3">Pendidikan</span>
                                        <div class="mt-5 w-100" id="pendidikan_arrayFrst"></div>
                                        <div class="mt-5 w-100 collapse" id="pendidikan_array"></div>
                                        <div class="accordion text-center" id="accordionExample">
                                            <h2 class="py-4">
                                                <button class="btn btn-secondary" onclick="btnCollapse(this,'pendidikan_array');" type="button" data-toggle="collapse" data-target="#pendidikan_array" aria-expanded="true" aria-controls="pendidikan_array">
                                                    View More
                                                </button>
                                            </h2>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-3 font-weight-bold pl-3">Data Pelatihan & Sertifikasi</span>
                                        <div class="mt-5 w-100" id="pelatihan_arrayFrst"></div>
                                        <div class="mt-5 w-100 collapse" id="pelatihan_array"></div>
                                        <div class="accordion text-center" id="accordionSertif">
                                            <h2 class="py-4">
                                                <button class="btn btn-secondary" onclick="btnCollapse(this,'pelatihan_array');" type="button" data-toggle="collapse" data-target="#pelatihan_array" aria-expanded="true" aria-controls="pelatihan_array">
                                                    View More
                                                </button>
                                            </h2>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    {{-- Pengalaman Kerja --}}
                    <div class="row m-0 p-0">
                        <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-3 font-weight-bold pl-3">Pengalaman Kerja</span>
                                        <div class="mt-5 w-100" id="pengalamanfrst"></div>
                                        <div class="mt-5 w-100 collapse" id="pengalaman"></div>
                                        <div class="accordion text-center" id="accordionExp">
                                            <h2 class="py-4">
                                                <button class="btn btn-secondary" onclick="btnCollapse(this,'pengalaman');" type="button" data-toggle="collapse" data-target="#pengalaman" aria-expanded="true" aria-controls="pengalaman">
                                                    View More
                                                </button>
                                            </h2>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        {{-- <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-3 font-weight-bold pl-3">Informasi</span>
                                        <table class="table mt-5 w-100">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">No Handphone</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_no_hp">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Email (Aktif)</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_email">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Tinggi Badan</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_tinggi">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Berat Badan</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_berat">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Bersedia Kerja Lembur ?</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_lembur_mitra">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Bersedia Kerja dihari Minggu / Libur ?</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_weekend_mitra">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Bersedia Kerja Shift ?</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_shift_mitra">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Bersedia Ditempatkan diseluruh Cabang Agrinesia ?</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_cabang_mitra">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Gaji Yang Diharapkan (Gross) ?</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_gaji_gross">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Kapan Anda Siap Bergabung ?</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_tgl_gabung">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div> --}}
                    </div>

                    {{-- <div class="row m-0 p-0">
                        <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-4 font-weight-bold pl-3">Lainnya</span>
                                        <table class="table mt-5 w-100">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Memiliki Hubungan Dengan Karyawan Mitra ?</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_hubungan_karyawan_mitra">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Jika Ya, apakah hubungan anda dengan Karyawan Tersebut ?</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_ya">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Nama</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_nama_mitra">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Bagian</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_bagian_mitra">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Jabatan</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_jabatan_mitra">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Lokasi Agrinesia</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_lokasi_mitra">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-4 font-weight-bold pl-3">Sertifikat Lain</span>
                                        <table class="table mt-5 w-100">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Brevet</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_cert1">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">BTCLS</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_cert2">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">PPGDON</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_cert3">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">ISO</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_cert4">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Sertifikat Ruang Khusus</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd1_cert5">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div> --}}

                    {{-- <span class="text-color-main-text font-size-heading-3 font-weight-bold m-0 mb-4 p-0 pl-3">Job Summary</span>
                    <div class="row m-0 p-0">
                        <div class="col-12 row m-0 mb-4 p-0">
                            <table class="table mb-4 w-100">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <table class="table">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Type</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_mika_type">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Job Function</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_job_func_desc">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Job Type</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_job_type_desc">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Employment Contract</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_contract_desc">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">SLA (Target Pemenuhan Hari)</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_duration">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="border-0 py-0 pr-0 w-50">
                                        <table class="table">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Placement Date</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_placement_date">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Number of Employee Needed</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_total_vacan">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Range Salary</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_range_salary">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Reason Request</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_reason_request">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <span class="text-color-main-text font-size-heading-3 font-weight-bold m-0 mb-4 p-0 pl-3">Requirements</span>
                    <div class="row m-0 p-0">
                        <div class="col-12 row m-0 mb-4 p-0">
                            <table class="table mb-4 w-100">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <table class="table">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Gender</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_gender">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Age</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_age">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Pendidikan</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_major_desc">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Strata</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_educ_desc">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">IPK</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_gpa">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Pengalaman</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_min_exp">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Tidak Buta Warna</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_is_blind">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="border-0 py-0 pr-0 w-50">
                                        <table class="table">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Memiliki STR yang Masih Berlaku</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_is_str_active">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Memiliki Sertifikat Brevet yang Masih Berlaku</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_is_brevet">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Memiliki Sertifikat Pelatihan BTCLS yang Masih Berlaku</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_is_btcls">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Memiliki Sertifikat PPGDON yang Masih Berlaku</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_is_ppgdon">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Memiliki Sertifikat ISO yang Masih Berlaku</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_is_iso">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Memiliki Sertifikat Ruang Khusus yang Masih Berlaku</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_is_cert">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="border-0 py-0 px-0 w-100" colspan="2">
                                        <table class="table">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 border-top-0 font-weight-bold w-20">Pengetahuan & Keterampilan</td>
                                                <td class="text-color-main-text font-size-heading-5 border-top-0 font-weight-bold w-5 text-center">:</td>
                                                <td class="text-color-main-text font-size-heading-5 border-top-0 w-75 vacancy-details" id="vd_responsibility">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 border-top-0 font-weight-bold w-20">Persyaratan Fisik & Psikologis</td>
                                                <td class="text-color-main-text font-size-heading-5 border-top-0 font-weight-bold w-5 text-center">:</td>
                                                <td class="text-color-main-text font-size-heading-5 border-top-0 w-75 vacancy-details" id="vd_other">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <span class="text-danger font-size-content-label m-0 p-0 pl-5">* Candidate must meet the criteria</span>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>

    {{-- Tab Content Biodata 2 --}}
    <div class="tab-pane fade show" id="tab_educ" role="tabpanel" aria-labelledby="tab_educ">
        <div class="card card-custom card-fit card-border m-0 py-10 px-5">
            <div class="card-body m-0 p-0">
                <div class="d-flex flex-column w-100">
                    {{-- <span class="text-color-main-text font-size-heading-3 font-weight-bold m-0 mb-4 p-0">Vacancy Information</span> --}}
                    <div class="row m-0 p-0">
                        <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-3 font-weight-bold pl-3">Kontak Darurat</span>
                                        <table class="table mt-5 w-100">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Nama Lengkap</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_nama">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Jenis Kelamin</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_gender">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">No Handphone</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_no_hp">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Alamat Domisili</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_alamat_dom">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Hubungan</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_hub">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        {{-- <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-3 font-weight-bold pl-3">Bank Details</span>
                                        <table class="table mt-5 w-100">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Bank Details Type</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_bank_detail_type">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Payee</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_paye">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Bank Country</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_bank_country">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Bank Key</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_bank_key">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Bank Account</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_bank_acc">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Payment Method</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_payment">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Payment Currency</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_payment_curr">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div> --}}
                        <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-3 font-weight-bold pl-3">Personal ID</span>
                                        <table class="table mt-5 w-100">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Nomor KK</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_no_kk">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Lokasi KK Terbit</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_lokasi_kk">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Tanggal KK Terbit</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_tgl_terbit_kk">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Suku Bangsa</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_suku">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    {{-- Alamat --}}
                    <div class="row m-0 p-0">
                        <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-3 font-weight-bold pl-3">Tax Data Indonesia</span>
                                        <table class="table mt-5 w-100">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Nomor NPWP</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_no_npwp">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Tanggal Registrasi NPWP</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_tgl_reg_npwp">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-3 font-weight-bold pl-3">BPJS</span>
                                        <table class="table mt-5 w-100">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">BPJS Ketenagakerjaan</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_bpjs_kerja">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">BPJS Kesehatan</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_bpjs_sehat">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Benefit Class</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_bpjs_sehat_class">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    {{-- Family and BPJS --}}
                    <div class="row m-0 p-0">
                        <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-3 font-weight-bold pl-3">Family Members</span>
                                        <div class="mt-5 w-100" id="jenis_familyFrst"></div>
                                        <div class="mt-5 w-100 collapse" id="jenis_family"></div>
                                        <div class="accordion text-center" id="accordionFam">
                                            <h2 class="py-4">
                                                <button class="btn btn-secondary" onclick="btnCollapse(this,'jenis_family');" type="button" data-toggle="collapse" data-target="#jenis_family" aria-expanded="true" aria-controls="jenis_family">
                                                    View More
                                                </button>
                                            </h2>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-6 row m-0 mb-4 p-0">
                            <table class="table">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <span class="text-color-main-text font-size-heading-4 font-weight-bold pl-3">Informasi Lainnya</span>
                                        <table class="table mt-5 w-100">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Ukuran Baju</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_uk_baju">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Ukuran Celana</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_uk_celana">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Ukuran Sepatu</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_uk_sepatu">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Golongan Darah</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_gol_darah">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Menggunakan Kacamata ?</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_kacamata">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Minus Left</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_minus_left">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Minus Right</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_minus_right">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Plus Left</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_plus_left">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Plus Right</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_plus_right">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Silinder Left</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_silinder_left">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Silinder Right</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_silinder_right">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Apakah Merokok ?</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="bd2_merokok">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    {{-- <span class="text-color-main-text font-size-heading-3 font-weight-bold m-0 mb-4 p-0 pl-3">Job Summary</span>
                    <div class="row m-0 p-0">
                        <div class="col-12 row m-0 mb-4 p-0">
                            <table class="table mb-4 w-100">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <table class="table">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Type</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_mika_type">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Job Function</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_job_func_desc">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Job Type</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_job_type_desc">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Employment Contract</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_contract_desc">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">SLA (Target Pemenuhan Hari)</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_duration">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="border-0 py-0 pr-0 w-50">
                                        <table class="table">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Placement Date</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_placement_date">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Number of Employee Needed</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_total_vacan">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Range Salary</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_range_salary">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Reason Request</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_reason_request">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <span class="text-color-main-text font-size-heading-3 font-weight-bold m-0 mb-4 p-0 pl-3">Requirements</span>
                    <div class="row m-0 p-0">
                        <div class="col-12 row m-0 mb-4 p-0">
                            <table class="table mb-4 w-100">
                                <tr>
                                    <td class="border-0 py-0 pl-0 w-50">
                                        <table class="table">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Gender</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_gender">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Age</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_age">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Pendidikan</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_major_desc">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Strata</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_educ_desc">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">IPK</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_gpa">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Pengalaman</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_min_exp">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Tidak Buta Warna</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_is_blind">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="border-0 py-0 pr-0 w-50">
                                        <table class="table">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Memiliki STR yang Masih Berlaku</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_is_str_active">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Memiliki Sertifikat Brevet yang Masih Berlaku</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_is_brevet">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Memiliki Sertifikat Pelatihan BTCLS yang Masih Berlaku</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_is_btcls">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Memiliki Sertifikat PPGDON yang Masih Berlaku</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_is_ppgdon">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Memiliki Sertifikat ISO yang Masih Berlaku</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_is_iso">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Memiliki Sertifikat Ruang Khusus yang Masih Berlaku</td>
                                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_is_cert">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="border-0 py-0 px-0 w-100" colspan="2">
                                        <table class="table">
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 border-top-0 font-weight-bold w-20">Pengetahuan & Keterampilan</td>
                                                <td class="text-color-main-text font-size-heading-5 border-top-0 font-weight-bold w-5 text-center">:</td>
                                                <td class="text-color-main-text font-size-heading-5 border-top-0 w-75 vacancy-details" id="vd_responsibility">-</td>
                                            </tr>
                                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                <td class="text-color-main-text font-size-heading-5 border-top-0 font-weight-bold w-20">Persyaratan Fisik & Psikologis</td>
                                                <td class="text-color-main-text font-size-heading-5 border-top-0 font-weight-bold w-5 text-center">:</td>
                                                <td class="text-color-main-text font-size-heading-5 border-top-0 w-75 vacancy-details" id="vd_other">-</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <span class="text-danger font-size-content-label m-0 p-0 pl-5">* Candidate must meet the criteria</span>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>

    {{-- Tab Content Resume --}}
    <div class="tab-pane fade show" id="tab_resume" role="tabpanel" aria-labelledby="tab_resume">
        <div class="card card-custom card-fit card-border m-0 py-10 px-5">
            <div class="card-body row m-0 p-0 px-4">
                <div class="col-12" id="c_resume">
                    <h3 class="font-size-heading-1 font-weight-boldest text-color-main-text mb-6">Resume/CV</h3>
                    <iframe style="height: 500px !important;" src="" class="iframe-cv w-100" id="candidate_cv"></iframe>
                </div>
            </div>
        </div>

    </div>
</div>
