p
<!DOCTYPE html>
<html lang="en">

<head>
    <title>{{$data->full_name}}</title>

    <style>
        body {
            height: 100%;
            border: 10px solid black;
        }

        h1 {
            font-weight: bold;
            font-size: 16px;
            text-align: center;
            text-decoration: underline;
        }

        .photoCandidate {
            font-weight: bold;
            font-size: 16px;
            text-align: center;
            text-decoration: underline;

        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        .table th {
            padding: 8px 8px;
            border: 1px solid #000000;
            text-align: left;
        }

        .table td {
            padding: 3px 3px;
            border: 1px solid #000000;
        }

        tr th {
            font-size: 10px;
        }

        table.solid {
            border-style: solid;
        }

        .check {
            margin-top: 10px;
        }

        div.solid {
            border-style: solid;
            width: 100%;
        }

        .check2 {
            margin-left: 50px;
        }

        .check4 {
            margin-left: 30px;
        }

        .check6 {
            margin-left: 23px;
        }

        .solid .check5 {
            margin-bottom: 15px;
        }

        .container {
            display: grid;
            gap: 10px;
            padding: 50px;
        }

        div .content-box {
            width: 150px;
            height: 100px;
            padding: 20px;
            border: 3px solid;
        }

        .signature {
            display: flex;
            padding-top: 15px;
        }

        .signature>div {
            background-color: #f1f1f1;
            font-size: 10px;
        }

        .footer {
            font-size: 10px;
        }

        .hasil {
            margin-right: 50px;
        }

        .posisi {
            padding-right: 5px;
            font-weight: lighter;
        }

        .posisi2 {
            padding-right: 8px;
            ;
        }

        .table1 {
            margin-top: -20px;
            font-size: 10px;
        }

        .table2 {
            font-size: 10px;
        }

        .table3 {
            font-size: 10px;
        }

        p.footer {
            line-height: 1.6;
            font-weight: normal;
        }

        .judul {
            font-size: 10px;
        }

        .text-header {
            font-size: 10px;
        }

        .img-profile {
            display: block;
            margin-left: auto;
            margin-right: auto;
            width: 50%;
        }

        .logo-header {
            text-align: left;
            font-size: 10px;
        }

        .footerPage {
            text-align: right;
            font-size: 10px;
            padding-top: 15px;
        }

    </style>
</head>

<body class="A4 solid">
    <section class="logo-header">
        {{-- <img alt="RS Agrinesia" src="https://assets.jobseeker.software/uploads/employer/logo/2023-05/1683866504-05-2023_05b59cd0369c52d6ae784d3f47acd5a9.png" /> --}}
        <p>
            RS Agrinesia
        </p>
    </section>
    <section class=" sheet padding-10mm" style="border: 3px solid black">
        <div class="container" id="container">
            <h1>Biodata</h1>

            <!-- Profile -->
            <div class="kolom2" style="line-height: 1.6; padding-top: 5px;">
                <div style="width:125px;height:125px;margin:auto;background-image:url(https://assets.jobseeker.company/uploads/candidate/photo/{{$data->photo}});background-size:{{$data->photo_style}};background-position:center center;"></div>
                {{-- <p class="img-profile"><img src="https://assets.jobseeker.software/uploads/candidate/photo/{{ $data->photo }}" ></p> --}}
            </div>
            <!-- Personal Data -->
            <div class="kolom2" style="line-height: 1.6; padding-top: 5px;">
                <h4 class="judul" style="padding-bottom: -10px;">Personal Data : </h4>

                <table class="table solid table2">
                    <tr>
                        <td style="width: 36%">Nama Lengkap</td>
                        <td>{{ !empty($data->full_name) ? $data->full_name : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Jenis Kelamin</td>
                        <td>{{ !empty($data->gender) ? $data->gender : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Tempat Lahir</td>
                        <td>{{ !empty($data->pob) ? $data->pob : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Tanggal Lahir</td>
                        <td>{{ !empty($data->dob) && $data->dob != '0000-00-00' && $data->dob != '1970-01-01' ? $data->dob : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Usia</td>
                        <td>{{ !empty($data->age) ? $data->age : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Status Perkawinan</td>
                        <td>{{ !empty($data->marital_status_desc) ? $data->marital_status_desc : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Agama</td>
                        <td>{{ !empty($data->religion_desc) ? $data->religion_desc : '-' }}</td>
                    </tr>
                </table>
            </div>
            <!-- Personal ID -->
            <div class="kolom2" style="line-height: 1.6; padding-top: 5px;">
                <h4 class="judul" style="padding-bottom: -10px;">Personal ID : </h4>

                <table class="table solid table2">
                    <tr>
                        <td style="width: 36%">No KTP</td>
                        <td>{{ !empty($data->id_number) ? $data->id_number : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Lokasi KTP</td>
                        <td>{{ !empty($data->ktp_address) ? $data->ktp_address : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Tanggal KTP Terbit</td>
                        <td>{{ !empty($data->ktp_publish_date) ? $data->ktp_publish_date : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Apakah Memiliki STR ?</td>
                        <td>{{ $data->str == 1 ? 'Ya' : 'Tidak' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Nomor STR</td>
                        <td>{{ !empty($data->str_number) ? $data->str_number : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Lokasi Terbit STR</td>
                        <td>{{ !empty($data->str_publish_location) ? $data->str_publish_location : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Tanggal STR Terbit</td>
                        <td>{{ !empty($data->str_publish_date) && $data->str_publish_date != '0000-00-00' && $data->str_publish_date != '1970-01-01' ? $data->str_publish_date : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Tanggal STR Habis</td>
                        <td>{{ !empty($data->str_end_date) && $data->str_end_date != '0000-00-00' && $data->str_end_date != '1970-01-01' ? $data->str_end_date : '-' }}</td>
                    </tr>
                </table>
            </div>
            <!-- Alamat KTP -->
            <div class="kolom2" style="line-height: 1.6; padding-top: 5px;">
                <h4 class="judul" style="padding-bottom: -10px;">Alamat Sesuai KTP : </h4>

                <table class="table solid table2">
                    <tr>
                        <td style="width: 36%">Alamat Lengkap</td>
                        <td>{{ !empty($data->ktp_address) ? $data->ktp_address : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">RT / RW</td>
                        <td>{{ !empty($data->ktp_rtrw) ? $data->ktp_rtrw : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Kota / Kabupaten</td>
                        <td>{{ !empty($data->ktp_city_name) ? $data->ktp_city_name : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Kecamatan</td>
                        <td>{{ !empty($data->ktp_district_name) ? $data->ktp_district_name : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Provinsi</td>
                        <td>{{ !empty($data->ktp_district_name) ? $data->ktp_district_name : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Negara</td>
                        <td>{{ !empty($data->ktp_country) ? $data->ktp_country : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Kode Pos</td>
                        <td>{{ !empty($data->ktp_postal_code) ? $data->ktp_postal_code : '-' }}</td>
                    </tr>
                </table>
            </div>
            <!-- Alamat Domisili -->
            <div class="kolom2" style="line-height: 1.6; padding-top: 5px;">
                <h4 class="judul" style="padding-bottom: -10px;">Alamat Domisili : </h4>

                <table class="table solid table2">
                    <tr>
                        <td style="width: 36%">Alamat Lengkap</td>
                        <td>{{ !empty($data->home_address) ? $data->home_address : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">RT / RW</td>
                        <td>{{ !empty($data->rtrw) ? $data->rtrw : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Kota / Kabupaten</td>
                        <td>{{ !empty($data->dom_city_name) ? $data->dom_city_name : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Kecamatan</td>
                        <td>{{ !empty($data->dom_district_name) ? $data->dom_district_name : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Provinsi</td>
                        <td>{{ !empty($data->dom_region_name) ? $data->dom_region_name : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Negara</td>
                        <td>{{ !empty($data->country) ? $data->country : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Kode Pos</td>
                        <td>{{ !empty($data->postal_code) ? $data->postal_code : '-' }}</td>
                    </tr>
                </table>
            </div>
            <!-- Pendidikan -->
            <div class="kolom2" style="line-height: 1.6; padding-top: 5px;">
                <h4 class="judul" style="padding-bottom: -10px;">Pendidikan : </h4>

                <table class="table solid table2">
                    @php $no = 1; @endphp
                    @foreach($data->education as $educ)
                    <tr>
                        <td style="width: 3%; text-align: center;vertical-align: top;" rowspan="6">{{ $no++ }}</td>
                        <td style="width: 33%">Nama Institusi Pendidikan</td>
                        <td>{{ !empty($educ->institution_name) ? $educ->institution_name : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Strata Pendidikan</td>
                        <td>{{ !empty($educ->educ_desc) ? $educ->educ_desc : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Jurusan Pendidikan</td>
                        <td>{{ !empty($educ->major_desc) ? $educ->major_desc : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Tahun Mulai</td>
                        <td>{{ !empty($educ->start_year) && $educ->start_year != '0000-00-00' && $educ->start_year != '1970-01-01' ? $educ->start_year : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Tahun Lulus</td>
                        <td>{{ !empty($educ->end_year) && $educ->end_year != '0000-00-00' && $educ->end_year != '1970-01-01' ? $educ->end_year : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">IPK</td>
                        <td>{{ !empty($educ->gpa) ? $educ->gpa : '-' }}</td>
                    </tr>
                    @endforeach
                </table>
            </div>
            <!-- Pelatihan -->
            <div class="kolom2" style="line-height: 1.6; padding-top: 3px;">
                <h4 class="judul" style="padding-bottom: -10px;">Data Pelatihan & Sertifikasi : </h4>

                <table class="table solid table2">
                    @php $no = 1; @endphp
                    @foreach($data->course as $pelatihan)
                    <tr>
                        <td style="width: 3%; text-align: center;vertical-align: top;" rowspan="4">{{ $no++ }}</td>
                        <td style="width: 33%">Nama Pelatihan</td>
                        <td>{{ !empty($pelatihan->topic) ? $pelatihan->topic : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Penyelenggara</td>
                        <td>{{ !empty($pelatihan->organized_by) ? $pelatihan->organized_by : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Tahun Mulai</td>
                        <td>{{ !empty($pelatihan->start_year) && $pelatihan->start_year != '0000-00-00' && $pelatihan->start_year != '1970-01-01' ? $pelatihan->start_year : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Tahun Selesai</td>
                        <td>{{ !empty($pelatihan->end_year) && $pelatihan->end_year != '0000-00-00' && $pelatihan->end_year != '1970-01-01' ? $pelatihan->end_year : '-' }}</td>
                    </tr>
                    @endforeach
                </table>
            </div>
            <!-- Pengalaman -->
            <div class="kolom2" style="line-height: 1.6; padding-top: 5px;">
                <h4 class="judul" style="padding-bottom: -10px;">Pengalaman Kerja : </h4>

                <table class="table solid table2">
                    @php $no = 1; @endphp
                    @foreach($data->experience as $exp)
                    <tr>
                        <td style="width: 3%; text-align: center;vertical-align: top;" rowspan="9">{{ $no++ }}</td>
                        <td style="width: 33%">Nama Perusahaan</td>
                        <td>{{ !empty($exp->company_name) ? $exp->company_name : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Lokasi Perusahaan</td>
                        <td>{{ !empty($exp->company_address) ? $exp->company_address : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Industri Perusahaan</td>
                        <td>{{ !empty($exp->industry_desc) ? $exp->industry_desc : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Status Kepegawaian</td>
                        <td>{{ !empty($exp->contract_desc) ? $exp->contract_desc : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Posisi Kerja</td>
                        <td>{{ !empty($exp->position) ? $exp->position : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Mulai Bekerja Dari</td>
                        <td>{{ !empty($exp->start_year) && $exp->start_year != '0000-00-00' && $exp->start_year != '1970-01-01' ? $exp->start_year : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Sampai Dengan</td>
                        <td>{{ !empty($exp->end_year) && $exp->end_year != '0000-00-00' && $exp->end_year != '1970-01-01' ? $exp->end_year : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Gaji Terakhir</td>
                        <td>{{ !empty($exp->last_drawn_salary) ? $exp->last_drawn_salary : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Alasan Keluar</td>
                        <td>{{ !empty($exp->reason_for_leaving) ? $exp->reason_for_leaving : '-' }}</td>
                    </tr>
                    @endforeach
                </table>
            </div>
            <!-- Informasi -->
            <div class="kolom2" style="line-height: 1.6; padding-top: 5px;">
                <h4 class="judul" style="padding-bottom: -10px;">Informasi : </h4>

                <table class="table solid table2">
                    <tr>
                        <td style="width: 36%">No Handphone</td>
                        <td>{{ !empty($data->phone) ? $data->phone : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Email (Aktif)</td>
                        <td>{{ !empty($data->email) ? $data->email : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Tinggi Badan</td>
                        <td>{{ !empty($data->height) ? $data->height : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Berat Badan</td>
                        <td>{{ !empty($data->weight) ? $data->weight : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Bersedia Bekerja Lembur ?</td>
                        <td>{{ $data->working_overtime == 1 ? 'Ya' : 'Tidak' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Bersedia Kerja Dihari Minggu / Libur ?</td>
                        <td>{{ $data->working_holiday == 1 ? 'Ya' : 'Tidak' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Bersedia Kerja Shift ?</td>
                        <td>{{ $data->working_shift == 1 ? 'Ya' : 'Tidak' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Bersedia Ditempatkan Diseluruh Cabang Mitra ?</td>
                        <td>{{ $data->all_branch == 1 ? 'Ya' : 'Tidak' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Gaji Yang Diharapkan (Gross) ?</td>
                        <td>{{ !empty($data->expected_salary) ? $data->expected_salary : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Kapan Anda Siap Bergabung ?</td>
                        <td>{{ !empty($data->join_date) && $data->join_date != '0000-00-00' && $data->join_date != '1970-01-01' ? $data->join_date : '-' }}</td>
                    </tr>
                </table>
            </div>
            <!-- Lainnya -->
            <div class="kolom2" style="line-height: 1.6; padding-top: 5px;">
                <h4 class="judul" style="padding-bottom: -10px;">Lainnya : </h4>

                <table class="table solid table2">
                    <tr>
                        <td style="width: 36%">Memiliki Hubungan Dengan Karyawan Mitra ?</td>
                        <td>{{ $data->referral_relation == 1 ? 'Tidak' : 'Ya'  }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Jika Ya, Apakah Hubungan Anda Dengan Karyawan Tersebut ?</td>
                        @if($data->referral_relation == 1)
                        <td>Teman</td>
                        @elseif($data->referral_relation == 2)
                        <td>Saudara Kandung</td>
                        @elseif($data->referral_relation == 3)
                        <td>Saudara Dari Ayah</td>
                        @elseif($data->referral_relation == 4)
                        <td>Saudara Dari Ibu</td>
                        @else
                        <td>-</td>
                        @endif
                        {{-- <td>{{ !empty($data->referral_relation) ? $data->referral_relation : '-' }}</td> --}}
                    </tr>
                    <tr>
                        <td style="width: 36%">Nama</td>
                        <td>{{ !empty($data->referral_name) ? $data->referral_name : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Bagian</td>
                        <td>{{ !empty($data->referral_division) ? $data->referral_division : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Jabatan</td>
                        <td>{{ !empty($data->referral_position) ? $data->referral_position : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Lokasi Agrinesia</td>
                        <td>{{ !empty($data->referral_location) ? $data->referral_location : '-' }}</td>
                    </tr>
                </table>
            </div>
            <!-- Kontak Darurat -->
            <div class="kolom2" style="line-height: 1.6; padding-top: 5px;">
                <h4 class="judul" style="padding-bottom: -10px;">Kontak Darurat : </h4>

                <table class="table solid table2">
                    @php $no = 1; @endphp
                    @foreach($data->emergency as $emer)
                    <tr>
                        <td style="width: 3%; text-align: center;vertical-align: top;" rowspan="5">{{ $no++ }}</td>
                        <td style="width: 33%">Nama Lengkap</td>
                        <td>{{ !empty($emer->contact_name) ? $emer->contact_name : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Jenis Kelamin</td>
                        <td>{{ !empty($emer->gender) ? $emer->gender : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">No Handphone</td>
                        <td>{{ !empty($emer->phone) ? $emer->phone : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Alamat Domisili</td>
                        <td>{{ !empty($emer->address) ? $emer->address : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Hubungan</td>
                        <td>{{ !empty($emer->relation) ? $emer->relation : '-' }}</td>
                    </tr>
                    @endforeach
                </table>
            </div>
            <!-- Personal ID -->
            <div class="kolom2" style="line-height: 1.6; padding-top: 5px;">
                <h4 class="judul" style="padding-bottom: -10px;">Personal ID : </h4>

                <table class="table solid table2">
                    <tr>
                        <td style="width: 36%">Nomor KK</td>
                        <td>{{ !empty($data->no_kk) ? $data->no_kk : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Lokasi KK Terbit</td>
                        <td>{{ !empty($data->kk_publish_location) ? $data->kk_publish_location : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Tanggal KK Terbit</td>
                        <td>{{ !empty($data->kk_publish_date) && $data->kk_publish_date != '0000-00-00' && $data->kk_publish_date != '1970-01-01' ? $data->kk_publish_date : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Suku Bangsa</td>
                        <td>{{ !empty($data->ethnic) ? $data->ethnic : '-' }}</td>
                    </tr>
                </table>
            </div>
            <!-- Tax Data -->
            <div class="kolom2" style="line-height: 1.6; padding-top: 5px;">
                <h4 class="judul" style="padding-bottom: -10px;">Tax Data Indonesia : </h4>

                <table class="table solid table2">
                    <tr>
                        <td style="width: 36%">Nomor NPWP</td>
                        <td>{{ !empty($data->npwp_number) ? $data->npwp_number : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Tanggal Registrasi NPWP</td>
                        <td>{{ !empty($data->npwp_register_date) ? $data->npwp_register_date : '-' }}</td>
                    </tr>
                </table>
            </div>
            <!-- BPJS -->
            <div class="kolom2" style="line-height: 1.6; padding-top: 5px;">
                <h4 class="judul" style="padding-bottom: -10px;">BPJS : </h4>

                <table class="table solid table2">
                    <tr>
                        <td style="width: 36%">BPJS Ketenagakerjaan</td>
                        <td>{{ !empty($data->bpjs_tk) ? $data->bpjs_tk : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">BPJS Kesehatan</td>
                        <td>{{ !empty($data->bpjs_kes) ? $data->bpjs_kes : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Benefit Class</td>
                        <td>{{ !empty($data->bpjs_kes_class) ? $data->bpjs_kes_class : '-' }}</td>
                    </tr>
                </table>
            </div>
            <!-- Family Members -->
            <div class="kolom2" style="line-height: 1.6; padding-top: 5px;">
                <h4 class="judul" style="padding-bottom: -10px;">Family Members : </h4>

                <table class="table solid table2">
                    @php $no = 1; @endphp
                    @foreach($data->family as $fams)
                    <tr>
                        <td style="width: 3%; text-align: center;vertical-align: top;" rowspan="6">{{ $no++ }}</td>
                        <td style="width: 33%">Hubungan Keluarga</td>
                        @if($fams->relationship_id == 1)
                        <td>Pasangan</td>
                        @elseif($fams->relationship_id == 2)
                        <td>Anak</td>
                        @elseif($fams->relationship_id == 3)
                        <td>Ayah</td>
                        @elseif($fams->relationship_id == 4)
                        <td>Ibu</td>
                        @else
                        <td>-</td>
                        @endif
                        {{-- <td>{{ !empty($fams->relationship_id) ? $fams->relationship_id : '-' }}</td> --}}
                    </tr>
                    <tr>
                        <td style="width: 33%">Nama Lengkap</td>
                        <td>{{ !empty($fams->name) ? $fams->name : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Jenis Kelamin</td>
                        <td>{{ !empty($fams->gender) ? $fams->gender : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Tempat Lahir</td>
                        <td>{{ !empty($fams->pob) ? $fams->pob : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Tanggal Lahir</td>
                        <td>{{ !empty($fams->dob) && $fams->dob != '0000-00-00' && $fams->dob != '1970-01-01' ? $fams->dob : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Pekerjaan</td>
                        <td>{{ !empty($fams->occupation) ? $fams->occupation : '-' }}</td>
                    </tr>
                    @endforeach
                </table>
            </div>
            <!-- Informasi Lainnya -->
            <div class="kolom2" style="line-height: 1.6; padding-top: 5px;">
                <h4 class="judul" style="padding-bottom: -10px;">Informasi Lainnya : </h4>

                <table class="table solid table2">
                    <tr>
                        <td style="width: 36%">Ukuran Baju</td>
                        <td>{{ !empty($data->clothes_size) ? $data->clothes_size : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Ukuran Celana</td>
                        <td>{{ !empty($data->pants_size) ? $data->pants_size : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Ukuran Sepatu</td>
                        <td>{{ !empty($data->shoes_size) ? $data->shoes_size : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Golongan Darah</td>
                        <td>{{ !empty($data->blood_type) ? $data->blood_type : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Menggunakan Kacamata</td>
                        <td>{{ $data->wear_glasses == 1 ? 'Ya' : 'Tidak' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Minus Left</td>
                        <td>{{ !empty($data->minus_glasses_left) ? $data->minus_glasses_left : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Minus Right</td>
                        <td>{{ !empty($data->minus_glasses_right) ? $data->minus_glasses_right : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Plus Left</td>
                        <td>{{ !empty($data->plus_glasses_left) ? $data->plus_glasses_left : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Plus Right</td>
                        <td>{{ !empty($data->plus_glasses_right) ? $data->plus_glasses_right : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Silinder Left</td>
                        <td>{{ !empty($data->cylinder_glasses_left) ? $data->cylinder_glasses_left : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Silinder Right</td>
                        <td>{{ !empty($data->cylinder_glasses_right) ? $data->cylinder_glasses_right : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 36%">Apakah Merokok ?</td>
                        <td>{{ $data->smoker == 1 ? 'Ya' : 'Tidak' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </section>
    <footer class="footerPage">
        <p>
            Hal. 1-{nb}<br>
            MIKA/F/CHCD-HRD/006 <br>
            01.08.22/00
        </p>
    </footer>
</body>

</html>
