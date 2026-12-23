<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            height: 100%;
        }

        img {
            width: 150px;
            height: 50px;
        }

        h1 {
            font-weight: bold;
            font-size: 16px;
            text-align: center;
            text-decoration: underline;
        }

        h2 {
            font-weight: bold;
            font-size: 14px;
            text-align: center;
        }

        h3 {
            font-weight: bold;
            font-size: 12px;
            text-decoration: underline;
        }

        h5 {
            font-weight: normal;
            font-size: 12px;
        }

        .content {
            width: 100%;
            /* margin-top: -15px;
            margin-left: 15px; */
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

        .mt-3 {
            margin-top: 3px;
        }

        tr th {
            font-weight: normal;
            font-size: 12px;
            text-align: -webkit-left;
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
            padding: 20px;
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

        .py-5{
            padding-top: 5px;
            padding-bottom: 5px;
        }

        .f8{
            font-size: 8px !important;
        }
    </style>
</head>
<body class="A4 solid">
    <section class="logo-header" style="margin-top: 15px; margin-bottom: -15px;">
        <div>
        <h1 style="margin-top: -10px;">FORMULIR BIODATA KARYAWAN</h1>
        <h2 style="margin-top: -9px; font-style: italic;">(APPLICATION FORM)</h2>
        </div>
    </section>
    <div class="container" id="container">
        <h3>I&nbsp;&nbsp;ORGANIZATIONAL ASSIGMENT (diisi oleh HRD)</h3>
        <table class="content">
            <tr>
                <th style="width:25%">Assigment</th>
                <th style="width:10%">: Posisi</th>
                <th style="width:30%">: </th>
                <th style="width:35%">Jabatan : </th>
            </tr>
            <tr>
                <th></th>
                <th>: Bagian</th>
                <th>: </th>
                <th>Dep : </th>
            </tr>
            <tr>
                <th>Cabang Agrinesia</th>
                <th colspan="3">: </th>
            </tr>
            <tr><th colspan="4">&nbsp;</th></tr>
        </table>

        <h3>II&nbsp;&nbsp;PERSONAL DATA</h3>
        <table class="content">
            <tr>
                <th style="width:25%">Nama (sesuai KTP)</th>
                <th style="width:75%" colspan="2">: {{ !empty($data->full_name) ? $data->full_name : '' }}</th>
            </tr>
            <tr>
                <th style="width:25%">Nama Paggilan</th>
                <th style="width:40%">: {{ !empty($data->nick_name) ? $data->nick_name : '' }}</th>
                <th style="width:35%">Jenis Kelamin* : {!! strtolower($data->gender) == 'male' ? 'Laki-laki' : '<s>Laki-laki</s>' !!} / {!! strtolower($data->gender) == 'female' ? 'Perempuan' : '<s>Perempuan</s>' !!}</th>
            </tr>
            <tr>
                <th>Gelar Akademik 1</th>
                <th>: {{ !empty($data->title) ? $data->title : '' }}</th>
                <th>Gelar Akademik 2 : {{ !empty($data->title2) ? $data->title2 : '' }}</th>
            </tr>
            <tr>
                <th>Contoh Gelar Akademik</th>
                <th colspan="2">: (Drs; Ir; A.M.K; A.M.Rad; S.E; S.Si; S.P; S.Kep; S.T; M.M; M.B.A; M.S; Mars)</th>
            </tr>
            <tr>
                <th>Kewargenegaraan</th>
                <th>: Indonesia</th>
                <th>Bahasa : Indonesia</th>
            </tr>
            <tr>
                <th>Suku Bangsa</th>
                <th>: {{ !empty($data->ethnic) ? $data->ethnic : '' }}</th>
                <th>Agama : {{ !empty($data->religion_desc) ? $data->religion_desc : '' }}</th>
            </tr>
            <tr>
                <th>Tempat & Tanggal Lahir</th>
                <th colspan="2">: {{ !empty($data->pob) ? $data->pob : '' }}, {{ !empty($data->dob) && $data->dob != '0000-00-00' && $data->dob != '1970-01-01' ? date('d/m/Y', strtotime($data->dob)) : '' }}</th>
            </tr>
            <tr>
                <th>Negara Tempat Lahir</th>
                <th colspan="2">: {{ !empty($data->cob_desc) ? $data->cob_desc : '' }}</th>
            </tr>
            <tr>
                <th>Status Perkawinan*</th>
                <th colspan="2">: {!! $data->marital_status_id == 1 ? 'Single' : '<s>Single</s>' !!} / {!! $data->marital_status_id == 3 ? 'Menikah' : '<s>Menikah</s>' !!} / {!! $data->marital_status_id == 4 ? 'Cerai Hidup' : '<s>Cerai Hidup</s>' !!} / {!! $data->marital_status_id == 5 ? 'Cerai Meninggal' : '<s>Cerai Meninggal</s>' !!}</th>
            </tr>
            <tr>
                <th>Tanggal Akta Perkawinan</th>
                <th colspan="2">: {{ !empty($data->marital_since) && $data->marital_since != '0000-00-00' && $data->marital_since != '1970-01-01' ? date('d/m/Y', strtotime($data->marital_since)) : '' }} (sesuai catatan sipil / negara)</th>
            </tr>
            <tr><th colspan="3">&nbsp;</th></tr>
        </table>

        <h3>III &nbsp;COMMUNICATION DATA</h3>
        <table class="content">
            <tr>
                <th style="width:25%">No. HP 1</th>
                <th style="width:40%" colspan="2">: {{ !empty($data->phone) ? $data->phone_country_code.$data->phone : '' }}</th>
                <th style="width:35%">No. HP 2 : </th>
            </tr>
            <tr>
                <th>Email Pribadi</th>
                <th colspan="3">: {{ !empty($data->email) ? $data->email : '' }}</th>
            </tr>
            <tr>
                <th>Akun Sosial Media (Instagram)</th>
                <th colspan="3">: {{ !empty($data->social_instagram) ? $data->social_instagram : '' }}</th>
            </tr>
            <tr>
                <th>Kontak Darurat</th>
                <th style="width:10%">Nama</th>
                <th colspan="2">: {{ !empty($data->emergency[0]) ? $data->emergency[0]->contact_name : '' }}</th>
            </tr>
            <tr>
                <th></th>
                <th style="width:10%">No. Hp</th>
                <th colspan="2">: {{ !empty($data->emergency[0]) ? $data->emergency[0]->phone : '' }}</th>
            </tr>
            <tr>
                <th></th>
                <th style="width:10%">Hubungan</th>
                <th colspan="2">: {{ !empty($data->emergency[0]) ? $data->emergency[0]->relation : '' }}</th>
            </tr>
            <tr><th colspan="3">&nbsp;</th></tr>
        </table>

        <h3>IV &nbsp;PERSONAL ID'S</h3>
        <table class="content">
            <tr>
                <th style="width: 25%">No.KTP</th>
                <th style="width: 40%">: {{ !empty($data->id_number) ? $data->id_number : '' }}</th>
                <th style="width: 35%">Lokasi Diterbitkan : {{ !empty($data->ktp_publish_location) ? $data->ktp_publish_location : '' }}</th>
            </tr>
            <tr>
                <th></th>
                <th>: Berlaku mulai : {{ !empty($data->ktp_publish_date) && $data->ktp_publish_date != '0000-00-00' && $data->ktp_publish_date != '1970-01-01' ? date('d/m/Y', strtotime($data->ktp_publish_date)) : '' }} s/d</th>
                <th>{{ !empty($data->ktp_end_date) && $data->ktp_end_date != '0000-00-00' && $data->ktp_end_date != '1970-01-01' && $data->ktp_end_date != '9999-12-31' ? date('d/m/Y', strtotime($data->ktp_end_date)) : 'Seumur Hidup' }}</th>
            </tr>
            <tr>
                <th>No.Kartu Keluarga (KK)</th>
                <th>: {{ !empty($data->no_kk) ? $data->no_kk : '' }}</th>
                <th>Lokasi Diterbitkan : {{ !empty($data->kk_publish_location) ? $data->kk_publish_location : '' }}</th>
            </tr>
            <tr>
                <th></th>
                <th>: Berlaku mulai : {{ !empty($data->kk_publish_date) && $data->kk_publish_date != '0000-00-00' && $data->kk_publish_date != '1970-01-01' ? date('d/m/Y', strtotime($data->kk_publish_date)) : '' }} s/d</th>
                <th>Seumur Hidup</th>
            </tr>
            <tr>
                <th>No. SIM A</th>
                <th>: </th>
                <th>Lokasi Diterbitkan : </th>
            </tr>
            <tr>
                <th></th>
                <th>: Berlaku mulai : </th>
                <th>s/d</th>
            </tr>
            <tr>
                <th>No.SIM B</th>
                <th>: </th>
                <th>Lokasi Diterbitkan : </th>
            </tr>
            <tr>
                <th></th>
                <th>: Berlaku mulai : </th>
                <th>s/d</th>
            </tr>
            <tr>
                <th>No.SIM C</th>
                <th>: </th>
                <th>Lokasi Diterbitkan : </th>
            </tr>
            <tr>
                <th></th>
                <th>: Berlaku mulai : </th>
                <th>s/d</th>
            </tr>
            <tr>
                <th>No. STR*</th>
                <th>: {{ $data->str == 1 ? $data->str_number : '' }}</th>
                <th>Lokasi Diterbitkan : {{ $data->str == 1 ? $data->str_publish_location : '' }}</th>
            </tr>
            <tr>
                <th>(diisi sesuai profesi)</th>
                <th>: Berlaku mulai : {{ !empty($data->str_publish_date) && $data->str_publish_date != '0000-00-00' && $data->str_publish_date != '1970-01-01' ? date('d/m/Y', strtotime($data->str_publish_date)) : '' }} s/d</th>
                <th>{{ !empty($data->str_end_date) && $data->str_end_date != '0000-00-00' && $data->str_end_date != '1970-01-01' ? date('d/m/Y', strtotime($data->str_end_date)) : '' }}</th>
            </tr>
            <tr><th colspan="3">&nbsp;</th></tr>
        </table>

        <h3>V &nbsp;BANK DETAILS</h3>
        <table class="content">
            <tr>
                <th style="width: 25%">No Rekening Bank Mandiri</th>
                <th style="width: 40%">: </th>
                <th style="width: 35%">Cabang : </th>
            </tr>
            <tr>
                <th>Nama Pemilik Rekening</th>
                <th colspan="2">: </th>
            </tr>
            <tr><th colspan="3">&nbsp;</th></tr>
        </table>

        <h3>VI &nbsp;TAX DATA INDONESIA</h3>
        <table class="content">
            <tr>
                <th style="width: 25%">Nomor NPWP</th>
                <th style="width: 40%">: {{ !empty($data->npwp_number) ? $data->npwp_number : '' }}</th>
                <th style="width: 35%">Tanggal Registrasi : {{ !empty($data->npwp_register_date) && $data->npwp_register_date != '0000-00-00' && $data->npwp_register_date != '1970-01-01' ? date('d/m/Y', strtotime($data->npwp_register_date)) : '' }}</th>
            </tr>
            <tr>
                <th style="font-style: italic;">Unemployement ref no</th>
                <th>:</th>
                <th><small>(Nomor Surat Keterangan suami tidak bekerja)</small></th>
            </tr>
            <tr><th colspan="3">&nbsp;</th></tr>
        </table>

        <h3>VII &nbsp;ADDRESS</h3>
        <table class="content">
            <tr>
                <th class="py-5" style="width:20%">Alamat Sesuai KTP</th>
                <th class="py-5" colspan="4" rowspan="2" style="vertical-align:top">: {{ !empty($data->ktp_address) ? $data->ktp_address : '' }}</th>
            </tr>
            <tr>
                <th class="py-5"></th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5">RT / RW</th>
                <th class="py-5">: {{ !empty($data->ktp_rtrw) ? $data->ktp_rtrw : '' }}</th>
                <th class="py-5">Kelurahan</th>
                <th class="py-5">: {{ !empty($data->village_id) ? $data->village_id : '' }}</th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5">Kecamatan</th>
                <th class="py-5">: {{ !empty($data->ktp_district_name) ? $data->ktp_district_name : '' }}</th>
                <th class="py-5">Kota/Kab</th>
                <th class="py-5">: {{ !empty($data->ktp_city_name) ? $data->ktp_city_name : '' }}</th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5">Provinsi</th>
                <th class="py-5">: {{ !empty($data->ktp_region_name) ? ucwords(strtolower($data->ktp_region_name)) : '' }}</th>
                <th class="py-5">Kode Pos</th>
                <th class="py-5">: {{ !empty($data->ktp_postal_code) ? $data->ktp_postal_code : '' }}</th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5">Negara</th>
                <th class="py-5">: {{ !empty($data->ktp_country) ? $data->ktp_country : '' }}</th>
                <th class="py-5">No. Tlp</th>
                <th class="py-5">: {{ !empty($data->phone) ? $data->phone_country_code.$data->phone : '' }}</th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5" colspan="4">Status Kepemilikan Rumah* (checklist) :</th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5" colspan="4">[ ] Sendiri [ ] Orang Tua [ ] Sewa [ ] Kost [ ] Saudara [ ] Teman</th>
            </tr>
            <tr>
                <th class="py-5" colspan="5">&nbsp;</th>
            </tr>
            <tr>
                <th class="py-5" style="width:20%">Alamat Saat Ini</th>
                <th class="py-5" colspan="4" rowspan="2" style="vertical-align:top">: {{ !empty($data->home_address) ? $data->home_address : '' }}</th>
            </tr>
            <tr>
                <th class="py-5" style="font-size: 10px; font-style: italic;">(tidak usah diisi jika sama)</th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5">RT / RW</th>
                <th class="py-5">: {{ !empty($data->rtrw) ? $data->rtrw : '' }}</th>
                <th class="py-5">Kelurahan</th>
                <th class="py-5">: {{ !empty($data->village_id) ? $data->village_id : '' }}</th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5">Kecamatan</th>
                <th class="py-5">: {{ !empty($data->dom_district_name) ? $data->dom_district_name : '' }}</th>
                <th class="py-5">Kota/Kab</th>
                <th class="py-5">:  {{ !empty($data->dom_city_name) ? $data->dom_city_name : '' }}</th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5">Provinsi</th>
                <th class="py-5">:  {{ !empty($data->dom_region_name) ? ucwords(strtolower($data->dom_region_name)) : '' }}</th>
                <th class="py-5">Kode Pos</th>
                <th class="py-5">:  {{ !empty($data->postal_code) ? $data->postal_code : '' }}</th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5">Negara</th>
                <th class="py-5">:  {{ !empty($data->country) ? $data->country : '' }}</th>
                <th class="py-5">No. Tlp</th>
                <th class="py-5">:  {{ !empty($data->phone) ? $data->phone_country_code.$data->phone : '' }}</th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5" colspan="4">Status Kepemilikan Rumah* (checklist) :</th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5" colspan="4">[ ] Sendiri [ ] Orang Tua [ ] Sewa [ ] Kost [ ] Saudara [ ] Teman</th>
            </tr>
            <tr>
                <th class="py-5" colspan="5">&nbsp;</th>
            </tr>
            <tr>
                <th class="py-5">Alamat Orangtua </th>
                <th class="py-5" colspan="4">: </th>
            </tr>
            <tr>
                <th class="py-5" style="font-size: 10px; font-style: italic;">(tidak usah diisi jika sama)</th>
                <th class="py-5" colspan="4">&nbsp; </th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5">RT / RW</th>
                <th class="py-5">: </th>
                <th class="py-5">Kelurahan</th>
                <th class="py-5">: </th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5">Kecamatan</th>
                <th class="py-5">: </th>
                <th class="py-5">Kota/Kab</th>
                <th class="py-5">: </th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5">Provinsi</th>
                <th class="py-5">: </th>
                <th class="py-5">Kode Pos</th>
                <th class="py-5">: </th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5">Negara</th>
                <th class="py-5">: </th>
                <th class="py-5">No. Tlp</th>
                <th class="py-5">: </th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5" colspan="4">Status Kepemilikan Rumah* (checklist) :</th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5" colspan="4">[ ] Sendiri [ ] Orang Tua [ ] Sewa [ ] Kost [ ] Saudara [ ] Teman</th>
            </tr>
            <tr>
                <th class="py-5" colspan="5">&nbsp;</th>
            </tr>
            <tr>
                <th class="py-5">Alamat Darurat</th>
                <th class="py-5" colspan="4">: </th>
            </tr>
            <tr>
                <th class="py-5" style="font-size: 10px; font-style: italic;">(Wajib diisi alamat berbeda)</th>
                <th class="py-5" colspan="4">&nbsp; </th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5">RT / RW</th>
                <th class="py-5">: </th>
                <th class="py-5">Kelurahan</th>
                <th class="py-5">: </th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5">Kecamatan</th>
                <th class="py-5">: </th>
                <th class="py-5">Kota/Kab</th>
                <th class="py-5">: </th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5">Provinsi</th>
                <th class="py-5">: </th>
                <th class="py-5">Kode Pos</th>
                <th class="py-5">: </th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5">Negara</th>
                <th class="py-5">: </th>
                <th class="py-5">No. Tlp</th>
                <th class="py-5">: </th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5" colspan="4">Status Kepemilikan Rumah* (checklist) :</th>
            </tr>
            <tr>
                <th class="py-5"></th>
                <th class="py-5" colspan="4">[ ] Sendiri [ ] Orang Tua [ ] Sewa [ ] Kost [ ] Saudara [ ] Teman</th>
            </tr>
            <tr>
                <th class="py-5" colspan="5">&nbsp;</th>
            </tr>
            <tr>
                <th class="py-5" colspan="5">&nbsp;</th>
            </tr>
            <tr>
                <th class="py-5" colspan="5">&nbsp;</th>
            </tr>
        </table>

        <h3>VIII &nbsp;EDUCATION</h3>
        <table class="content table">
            <tr>
                <th rowspan="2" style="padding:2px;text-align:center;width:15%"><b>Jenjang</b></th>
                <th rowspan="2" style="padding:2px;text-align:center"><b>Nama Institusi Pendidikan</b></th>
                <th rowspan="2" style="padding:2px;text-align:center"><b>Negara</b></th>
                <th colspan="2" style="padding:2px;text-align:center"><b>Tahun</b></th>
                <th rowspan="2" style="padding:2px;text-align:center"><b>Sertifikat</b></th>
                <th rowspan="2" style="padding:2px;text-align:center"><b>Strata</b></th>
                <th rowspan="2" style="padding:2px;text-align:center"><b>Jurusan</b></th>
                <th rowspan="2" style="padding:2px;text-align:center"><b>IPK</b></th>
            </tr>
            <tr>
                <th style="padding:2px;text-align:center"><b>Mulai</b></th>
                <th style="padding:2px;text-align:center"><b>Lulus</b></th>
            </tr>
            <tr>
                <th style="padding:2px">SD</th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
            </tr>
            <tr>
                <th style="padding:2px">SMP</th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
            </tr>
            <tr>
                @if($data->education)
                    @php $noEduc = 0; @endphp
                    @foreach($data->education as $educ)
                        {{ $noEduc++ }}
                        @if($educ->educ_code == 12 && $noEduc <= 1)
                            <th style="padding:2px">SMU / SMK</th>
                            <th style="padding:2px">{{ ($educ->educ_code == 12 && $noEduc <= 1) ? $educ->institution_name : '' }}</th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px">{{ !empty($educ->start_year) && $educ->start_year != '0000-00-00' && $educ->start_year != '1970-01-01' ? date('d/m/Y', strtotime($educ->start_year)) : '' }}</th>
                            <th style="padding:2px">{{ !empty($educ->end_year) && $educ->end_year != '0000-00-00' && $educ->end_year != '1970-01-01' ? date('d/m/Y', strtotime($educ->end_year)) : '' }}</th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px">{{ !empty($educ->educ_desc) ? $educ->educ_desc : '' }}</th>
                            <th style="padding:2px">{{ !empty($educ->major) ? $educ->major : '' }}</th>
                            <th style="padding:2px">{{ !empty($educ->gpa) ? $educ->gpa : '' }}</th>
                        @elseif($noEduc <= 1)
                            <th style="padding:2px">SMU / SMK</th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                        @endif
                    @endforeach
                @else
                    <th style="padding:2px">SMU / SMK</th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                @endif
            </tr>
            <tr>
                @if($data->education)
                    @php $noEduc = 0; @endphp
                    @foreach($data->education as $educ)
                        {{ $noEduc++ }}
                        @if(($educ->educ_code == 21 || $educ->educ_code == 22 || $educ->educ_code == 23 || $educ->educ_code == 24) && $noEduc <= 1)
                            <th style="padding:2px">Diploma</th>
                            <th style="padding:2px">{{ !empty($educ->institution_name) ? $educ->institution_name : '' }}</th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px">{{ !empty($educ->start_year) && $educ->start_year != '0000-00-00' && $educ->start_year != '1970-01-01' ? date('d/m/Y', strtotime($educ->start_year)) : '' }}</th>
                            <th style="padding:2px">{{ !empty($educ->end_year) && $educ->end_year != '0000-00-00' && $educ->end_year != '1970-01-01' ? date('d/m/Y', strtotime($educ->end_year)) : '' }}</th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px">{{ !empty($educ->educ_desc) ? $educ->educ_desc : '' }}</th>
                            <th style="padding:2px">{{ !empty($educ->major) ? $educ->major : '' }}</th>
                            <th style="padding:2px">{{ !empty($educ->gpa) ? $educ->gpa : '' }}</th>
                        @elseif($noEduc <= 1)
                            <th style="padding:2px">Diploma</th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                        @endif
                    @endforeach
                @else
                    <th style="padding:2px">Diploma</th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                @endif
            </tr>
            <tr>
                @if($data->education)
                    @php $noEduc = 0; @endphp
                    @foreach($data->education as $educ)
                        {{ $noEduc++ }}
                        @if(($educ->educ_code == 31 || $educ->educ_code == 42 || $educ->educ_code == 43) && $noEduc <= 1)
                            <th style="padding:2px">Bachelor</th>
                            <th style="padding:2px">{{ !empty($educ->institution_name) ? $educ->institution_name : '' }}</th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px">{{ !empty($educ->start_year) && $educ->start_year != '0000-00-00' && $educ->start_year != '1970-01-01' ? date('d/m/Y', strtotime($educ->start_year)) : '' }}</th>
                            <th style="padding:2px">{{ !empty($educ->end_year) && $educ->end_year != '0000-00-00' && $educ->end_year != '1970-01-01' ? date('d/m/Y', strtotime($educ->end_year)) : '' }}</th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px">{{ !empty($educ->educ_desc) ? $educ->educ_desc : '' }}</th>
                            <th style="padding:2px">{{ !empty($educ->major) ? $educ->major : '' }}</th>
                            <th style="padding:2px">{{ !empty($educ->gpa) ? $educ->gpa : '' }}</th>
                        @elseif($noEduc <= 1)
                            <th style="padding:2px">Bachelor</th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                        @endif
                    @endforeach
                @else
                    <th style="padding:2px">Bachelor</th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                @endif
            </tr>
            <tr>
                @if($data->education)
                    @php $noEduc = 0; @endphp
                    @foreach($data->education as $educ)
                        {{ $noEduc++ }}
                        @if(($educ->educ_code == 41 || $educ->educ_code == 44) && $noEduc <= 1)
                            <th style="padding:2px">Profesi / Spesialis</th>
                            <th style="padding:2px">{{ !empty($educ->institution_name) ? $educ->institution_name : '' }}</th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px">{{ !empty($educ->start_year) && $educ->start_year != '0000-00-00' && $educ->start_year != '1970-01-01' ? date('d/m/Y', strtotime($educ->start_year)) : '' }}</th>
                            <th style="padding:2px">{{ !empty($educ->end_year) && $educ->end_year != '0000-00-00' && $educ->end_year != '1970-01-01' ? date('d/m/Y', strtotime($educ->end_year)) : '' }}</th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px">{{ !empty($educ->educ_desc) ? $educ->educ_desc : '' }}</th>
                            <th style="padding:2px">{{ !empty($educ->major) ? $educ->major : '' }}</th>
                            <th style="padding:2px">{{ !empty($educ->gpa) ? $educ->gpa : '' }}</th>
                        @elseif($noEduc <= 1)
                            <th style="padding:2px">Profesi / Spesialis</th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                            <th style="padding:2px"></th>
                        @endif
                    @endforeach
                @else
                    <th style="padding:2px">Profesi / Spesialis</th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                    <th style="padding:2px"></th>
                @endif
            </tr>
            <tr>
                <th style="padding:2px">Megister</th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
            </tr>
            <tr>
                <th style="padding:2px">Doktor</th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
            </tr>
        </table>

        <h3>IX &nbsp;QUALIFICATION</h3>
        <table class="content table">
            <tr>
                <th style="padding:2px;text-align:center"><b>No</b></th>
                <th style="padding:2px;text-align:center"><b>Jenis Keahlian <br />(bahasa, Komputer, Olahraga, Seni)</b></th>
                <th style="padding:2px;text-align:center"><b>Mulai</b></th>
                <th style="padding:2px;text-align:center"><b>Lulus</b></th>
                <th style="padding:2px;text-align:center"><b>Tingkat Profisiensi* <br />(Beginer/Intermediate/Advance)</b></th>
                <th style="padding:2px;text-align:center"><b>Keterangan</b></th>
            </tr>
            <tr>
                <th style="padding:2px;text-align:center">1</th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
            </tr>
            <tr>
                <th style="padding:2px;text-align:center">2</th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
            </tr>
            <tr>
                <th style="padding:2px;text-align:center">3</th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
            </tr>
            <tr>
                <th style="padding:2px;text-align:center">4</th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
            </tr>
            <tr>
                <th style="padding:2px;text-align:center">5</th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
            </tr>
        </table>

        <h3>X &nbsp;INTERNAL MEDICAL SERVICE</h3>
        <table class="content table">
            <tr>
                <th style="padding:2px;text-align:center"><b>No</b></th>
                <th style="padding:2px;text-align:center"><b>Penyakit yang Pernah Diderita</b></th>
                <th style="padding:2px;text-align:center"><b>Pernah dirawat pada tanggal (tgl/bln/thn)</b></th>
                <th style="padding:2px;text-align:center"><b>Pernah dioprasi pada tanggal (tgl/bln/thn)</b></th>
            </tr>
            <tr>
                <th style="padding:2px;text-align:center">1</th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
            </tr>
            <tr>
                <th style="padding:2px;text-align:center">2</th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
            </tr>
            <tr>
                <th style="padding:2px;text-align:center">3</th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
            </tr>
            <tr>
                <th style="padding:2px;text-align:center">4</th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
            </tr>
            <tr>
                <th style="padding:2px;text-align:center">5</th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
                <th style="padding:2px"></th>
            </tr>
        </table>

        <table class="content" style="margin-top: 2px;">
            <tr>
                <th style="width:3%">1</th>
                <th style="width:50%">Golongan Darah*: {!! strtolower($data->blood_type) == 'a' ? 'A' : '<s>A</s>' !!} / {!! strtolower($data->blood_type) == 'b' ? 'B' : '<s>B</s>' !!} / {!! strtolower($data->blood_type) == 'ab' ? 'AB' : '<s>AB</s>' !!} / {!! strtolower($data->blood_type) == 'o' ? 'O' : '<s>O</s>' !!}</th>
                <th style="width:47%">Rhesus* : {{ !empty($data->rhesus)? $data->rhesus : '' }}</th>
            </tr>
            <tr>
                <th>2</th>
                <th>Apakah anda menggunakan kacamata* : {!! $data->wear_glasses == 1 ? 'Ya / <s>Tidak</s>' : '<s>Ya</s> / Tidak' !!}</th>
                <th>Jika Ya, Minus / Plus / Slinder: {{ !empty($data->minus_glasses_right)? $data->minus_glasses_right : '' }}|{{ !empty($data->minus_glasses_left)? $data->minus_glasses_left : '' }} / {{ !empty($data->plus_glasses_right)? $data->plus_glasses_right : '' }}|{{ !empty($data->plus_glasses_left)? $data->plus_glasses_left : '' }} / {{ !empty($data->cylinder_glasses_right)? $data->cylinder_glasses_right : '' }}|{{ !empty($data->cylinder_glasses_left)? $data->cylinder_glasses_left : '' }}</th>
            </tr>
            <tr>
                <th>3</th>
                <th colspan="2">Tinggi Badan (cm) : {{ !empty($data->height)? $data->height : '' }} &nbsp;Berat Badan (kg) : {{ !empty($data->weight)? $data->weight : '' }}</th>
            </tr>
            <tr>
                <th>4</th>
                <th colspan="2">Ukuran Baju : {{ !empty($data->clothes_size)? $data->clothes_size : '' }} <span>(diisi huruf atau angka, S/M/L/XL atau 14/15/15,5/16 )</span></th>
            </tr>
            <tr>
                <th>5</th>
                <th colspan="2">Ukuran Celana : {{ !empty($data->pants_size)? $data->pants_size : '' }} <span>(diisi angka, misal: 27/28/29/30/dst)</span></th>
            </tr>
            <tr>
                <th>6</th>
                <th colspan="2">Ukuran Sepatu : {{ !empty($data->shoes_size)? $data->shoes_size : '' }} <span>(diisi angka, misal: 27/28/29/30/dst)</span></th>
            </tr>
        </table>

        <h3>XI &nbsp;PREVIOUS EMPLOYER (3 pengalaman kerja terakhir)</h3>
        <table class="content table">
            <tr>
                <th style="padding:2px;width:50%">Dari : {{ !empty($data->experience[0]->start_year) && $data->experience[0]->start_year != '0000-00-00' && $data->experience[0]->start_year != '1970-01-01' ? date('d/m/Y', strtotime($data->experience[0]->start_year)) : '' }} s/d {{ !empty($data->experience[0]->end_year) && $data->experience[0]->end_year != '0000-00-00' && $data->experience[0]->end_year != '1970-01-01' ? date('d/m/Y', strtotime($data->experience[0]->end_year)) : '' }}</th>
                <th style="padding:2px;width:50%">Status Kepegawaian : {{ isset($data->experience[0]) && !empty($data->experience[0]->contract_desc) ? $data->experience[0]->contract_desc : '' }}</th>
            </tr>
            <tr>
                <th style="padding:2px">Nama Perusahaan :  {{ isset($data->experience[0]) && !empty($data->experience[0]->company_name) ? $data->experience[0]->company_name : '' }}</th>
                <th style="padding:2px">Kota / Negara : {{ isset($data->experience[0]) && !empty($data->experience[0]->company_address) ? $data->experience[0]->company_address : '' }}</th>
            </tr>
            <tr>
                <th style="padding:2px">Bidang Indusri : {{ isset($data->experience[0]) && !empty($data->experience[0]->industry_desc) ? $data->experience[0]->industry_desc : '' }}</th>
                <th style="padding:2px">Jabatan : {{ isset($data->experience[0]) && !empty($data->experience[0]->position) ? $data->experience[0]->position : '' }}</th>
            </tr>
            <tr>
                <th style="padding:2px">Gaji: Rp. {{ isset($data->experience[0]) && !empty($data->experience[0]->last_drawn_salary) ? number_format($data->experience[0]->last_drawn_salary) : '' }}</th>
                <th style="padding:2px">Alasan Keluar : {{ isset($data->experience[0]) && !empty($data->experience[0]->reason_for_leaving) ? $data->experience[0]->reason_for_leaving : '' }}</th>
            </tr>
        </table>

        <table class="content table" style="margin-top: 5px;">
            <tr>
                <th style="padding:2px;width:50%">Dari : {{ !empty($data->experience[1]->start_year) && $data->experience[1]->start_year != '0000-00-00' && $data->experience[1]->start_year != '1970-01-01' ? date('d/m/Y', strtotime($data->experience[1]->start_year)) : '' }} s/d {{ !empty($data->experience[1]->end_year) && $data->experience[1]->end_year != '0000-00-00' && $data->experience[1]->end_year != '1970-01-01' ? date('d/m/Y', strtotime($data->experience[1]->end_year)) : '' }}</th>
                <th style="padding:2px;width:50%">Status Kepegawaian : {{ isset($data->experience[1]) && !empty($data->experience[1]->contract_desc) ? $data->experience[1]->contract_desc : '' }}</th>
            </tr>
            <tr>
                <th style="padding:2px">Nama Perusahaan :  {{ isset($data->experience[1]) && !empty($data->experience[1]->company_name) ? $data->experience[1]->company_name : '' }}</th>
                <th style="padding:2px">Kota / Negara : {{ isset($data->experience[1]) && !empty($data->experience[1]->company_address) ? $data->experience[1]->company_address : '' }}</th>
            </tr>
            <tr>
                <th style="padding:2px">Bidang Indusri : {{ isset($data->experience[1]) && !empty($data->experience[1]->industry_desc) ? $data->experience[1]->industry_desc : '' }}</th>
                <th style="padding:2px">Jabatan : {{ isset($data->experience[1]) && !empty($data->experience[1]->position) ? $data->experience[1]->position : '' }}</th>
            </tr>
            <tr>
                <th style="padding:2px">Gaji: Rp. {{ isset($data->experience[1]) && !empty($data->experience[1]->last_drawn_salary) ? number_format($data->experience[1]->last_drawn_salary) : '' }}</th>
                <th style="padding:2px">Alasan Keluar : {{ isset($data->experience[1]) && !empty($data->experience[1]->reason_for_leaving) ? $data->experience[1]->reason_for_leaving : '' }}</th>
            </tr>
        </table>

        <table class="content table" style="margin-top: 5px;">
            <tr>
                <th style="padding:2px;width:50%">Dari : {{ !empty($data->experience[2]->start_year) && $data->experience[2]->start_year != '0000-00-00' && $data->experience[2]->start_year != '1970-01-01' ? date('d/m/Y', strtotime($data->experience[2]->start_year)) : '' }} s/d {{ !empty($data->experience[2]->end_year) && $data->experience[2]->end_year != '0000-00-00' && $data->experience[2]->end_year != '1970-01-01' ? date('d/m/Y', strtotime($data->experience[2]->end_year)) : '' }}</th>
                <th style="padding:2px;width:50%">Status Kepegawaian : {{ isset($data->experience[2]) && !empty($data->experience[2]->contract_desc) ? $data->experience[2]->contract_desc : '' }}</th>
            </tr>
            <tr>
                <th style="padding:2px">Nama Perusahaan :  {{ isset($data->experience[2]) && !empty($data->experience[2]->company_name) ? $data->experience[2]->company_name : '' }}</th>
                <th style="padding:2px">Kota / Negara : {{ isset($data->experience[2]) && !empty($data->experience[2]->company_address) ? $data->experience[2]->company_address : '' }}</th>
            </tr>
            <tr>
                <th style="padding:2px">Bidang Indusri : {{ isset($data->experience[2]) && !empty($data->experience[2]->industry_desc) ? $data->experience[2]->industry_desc : '' }}</th>
                <th style="padding:2px">Jabatan : {{ isset($data->experience[2]) && !empty($data->experience[2]->position) ? $data->experience[2]->position : '' }}</th>
            </tr>
            <tr>
                <th style="padding:2px">Gaji: Rp. {{ isset($data->experience[2]) && !empty($data->experience[2]->last_drawn_salary) ? number_format($data->experience[2]->last_drawn_salary) : '' }}</th>
                <th style="padding:2px">Alasan Keluar : {{ isset($data->experience[2]) && !empty($data->experience[2]->reason_for_leaving) ? $data->experience[2]->reason_for_leaving : '' }}</th>
            </tr>
        </table>

        <h3>XII &nbsp;FAMILY MEMBER</h3>
        <table class="content table">
            <tr>
                <th style="padding:5px 2px;width:20%" rowspan="2">
                    <div style="text-align:right;"><b>Tipe Keluarga</b></div>
                    <div><b>Biodata</b></div>
                </th>
                <th style="padding:5px 2px;text-align:center;" colspan="4"><b>Keluarga Inti - Jika anak lebih dari 3 orang, hubungi HRD</b></th>
            </tr>
            <tr>
                <th style="padding:5px 2px;text-align:center;width:20%"><b>Pasangan (Suami Istri)</b></th>
                <th style="padding:5px 2px;text-align:center;width:20%"><b>Anak Ke-1</b></th>
                <th style="padding:5px 2px;text-align:center;width:20%"><b>Anak Ke-2</b></th>
                <th style="padding:5px 2px;text-align:center;width:20%"><b>Anak Ke-3</b></th>
            </tr>
            <tr>
                <th style="padding:5px 2px">Nama Lengkap</th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 1) {{ !empty($fams->name) ? $fams->name : '' }} @endif @endforeach @endif </th>
                @php $noInti = 0; @endphp
                @if($data->family)
                    @foreach($data->family as $fams)
                        @if($fams->relationship_code == 2 && $noInti <= 3)
                            {{ $noInti++ }}
                            <th style="padding:5px 2px">{{ !empty($fams->name) ? $fams->name : '' }}</th>
                        @endif
                    @endforeach

                    @php $totalInti = 3 - $noInti; @endphp
                    @for ($i=1;$i<=$totalInti;$i++)
                        <th style="padding:5px 2px"></th>
                    @endfor
                @else
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                @endif
            </tr>
            <tr>
                <th style="padding:5px 2px">Jenis Kelamin</th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 1) {{ $fams->gender == 'Male' ? 'Laki-laki' : 'Perempuan' }} @endif @endforeach @endif </th>
                @php $noInti = 0; @endphp
                @if($data->family)
                    @foreach($data->family as $fams)
                        @if($fams->relationship_code == 2 && $noInti <= 3)
                            {{ $noInti++ }}
                            <th style="padding:5px 2px">{{ $fams->gender == 'Male' ? 'Laki-laki' : 'Perempuan' }}</th>
                        @endif
                    @endforeach

                    @php $totalInti = 3 - $noInti; @endphp
                    @for ($i=1;$i<=$totalInti;$i++)
                        <th style="padding:5px 2px"></th>
                    @endfor
                @else
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                @endif
            </tr>
            <tr>
                <th style="padding:5px 2px">Tempat Tanggal Lahir</th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 1) {{ !empty($fams->pob) ? $fams->pob : '' }}, {{ !empty($fams->dob) && $fams->dob != '0000-00-00' && $fams->dob != '1970-01-01' ? date('d/m/Y', strtotime($fams->pob)) : '' }} @endif @endforeach @endif </th>
                @php $noInti = 0; @endphp
                @if($data->family)
                    @foreach($data->family as $fams)
                        @if($fams->relationship_code == 2 && $noInti <= 3)
                            {{ $noInti++ }}
                            <th style="padding:5px 2px">{{ !empty($fams->pob) ? $fams->pob : '' }}, {{ !empty($fams->dob) && $fams->dob != '0000-00-00' && $fams->dob != '1970-01-01' ? date('d/m/Y', strtotime($fams->pob)) : '' }}</th>
                        @endif
                    @endforeach

                    @php $totalInti = 3 - $noInti; @endphp
                    @for ($i=1;$i<=$totalInti;$i++)
                        <th style="padding:5px 2px"></th>
                    @endfor
                @else
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                @endif
            </tr>
            <tr>
                <th style="padding:5px 2px">Negara Tempat Lahir</th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 1) {{ !empty($fams->cob_desc) ? $fams->cob_desc : '' }} @endif @endforeach @endif </th>
                @php $noInti = 0; @endphp
                @if($data->family)
                    @foreach($data->family as $fams)
                        @if($fams->relationship_code == 2 && $noInti <= 3)
                            {{ $noInti++ }}
                            <th style="padding:5px 2px">{{ !empty($fams->cob_desc) ? $fams->cob_desc : '' }}</th>
                        @endif
                    @endforeach

                    @php $totalInti = 3 - $noInti; @endphp
                    @for ($i=1;$i<=$totalInti;$i++)
                        <th style="padding:5px 2px"></th>
                    @endfor
                @else
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                @endif
            </tr>
            <tr>
                <th style="padding:5px 2px">Kewargenegaraan</th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 1) {{ !empty($fams->nationality_desc) ? $fams->nationality_desc : '' }} @endif @endforeach @endif </th>
                @php $noInti = 0; @endphp
                @if($data->family)
                    @foreach($data->family as $fams)
                        @if($fams->relationship_code == 2 && $noInti <= 3)
                            {{ $noInti++ }}
                            <th style="padding:5px 2px">{{ !empty($fams->nationality_desc) ? $fams->nationality_desc : '' }}</th>
                        @endif
                    @endforeach

                    @php $totalInti = 3 - $noInti; @endphp
                    @for ($i=1;$i<=$totalInti;$i++)
                        <th style="padding:5px 2px"></th>
                    @endfor
                @else
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                @endif
            </tr>
            <tr>
                <th style="padding:5px 2px">Pekerjaan</th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 1) {{ !empty($fams->occupation) ? $fams->occupation : '' }} @endif @endforeach @endif </th>
                @php $noInti = 0; @endphp
                @if($data->family)
                    @foreach($data->family as $fams)
                        @if($fams->relationship_code == 2 && $noInti <= 3)
                            {{ $noInti++ }}
                            <th style="padding:5px 2px">{{ !empty($fams->occupation) ? $fams->occupation : '' }}</th>
                        @endif
                    @endforeach

                    @php $totalInti = 3 - $noInti; @endphp
                    @for ($i=1;$i<=$totalInti;$i++)
                        <th style="padding:5px 2px"></th>
                    @endfor
                @else
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                @endif
            </tr>
            <tr>
                <th style="padding:5px 2px">Tempat Bekerja</th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
            </tr>
            <tr>
                <th style="padding:5px 2px">No BPJS Kesehatan</th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
            </tr>
            <tr>
                <th style="padding:5px 2px">Kelas BPJS Kesehaatan</th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
            </tr>
        </table>

        <table class="content table" style="margin-top: 20px;">
            <tr>
                <th style="padding:5px 2px;width:20%" rowspan="2">
                    <div style="text-align:right;"><b>Tipe Keluarga</b></div>
                    <div><b>Biodata</b></div>
                </th>
                <th style="padding:5px 2px;text-align:center;" colspan="4"><b>Orang Tuan dan Mertua</b></th>
            </tr>
            <tr>
                <th style="padding:5px 2px;text-align:center;width:20%"><b>Ayah</b></th>
                <th style="padding:5px 2px;text-align:center;width:20%"><b>Ibu</b></th>
                <th style="padding:5px 2px;text-align:center;width:20%"><b>Mertua Pria</b></th>
                <th style="padding:5px 2px;text-align:center;width:20%"><b>Mertua Wanita</b></th>
            </tr>
            <tr>
                <th style="padding:5px 2px;">Nama Lengkap</th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 11) {{ !empty($fams->name) ? $fams->name : '' }} @endif @endforeach @endif </th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 12) {{ !empty($fams->name) ? $fams->name : '' }} @endif @endforeach @endif </th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_id == 10) {{ !empty($fams->name) ? $fams->name : '' }} @endif @endforeach @endif </th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_id == 11) {{ !empty($fams->name) ? $fams->name : '' }} @endif @endforeach @endif </th>
            </tr>
            <tr>
                <th style="padding:5px 2px;">Jenis Kelamin</th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 11) {{ $fams->gender == 'Male' ? 'Laki-laki' : 'Perempuan' }} @endif @endforeach @endif </th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 12) {{ $fams->gender == 'Male' ? 'Laki-laki' : 'Perempuan' }} @endif @endforeach @endif </th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_id == 10) {{ $fams->gender == 'Male' ? 'Laki-laki' : 'Perempuan' }} @endif @endforeach @endif </th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_id == 11) {{ $fams->gender == 'Male' ? 'Laki-laki' : 'Perempuan' }} @endif @endforeach @endif </th>
            </tr>
            <tr>
                <th style="padding:5px 2px;">Tempat Tanggal Lahir</th>
                <th style="padding:2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 11) {{ !empty($fams->pob) ? $fams->pob : '' }}, {{ !empty($fams->dob) && $fams->dob != '0000-00-00' && $fams->dob != '1970-01-01' ? date('d/m/Y', strtotime($fams->pob)) : '' }} @endif @endforeach @endif </th>
                <th style="padding:2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 12) {{ !empty($fams->pob) ? $fams->pob : '' }}, {{ !empty($fams->dob) && $fams->dob != '0000-00-00' && $fams->dob != '1970-01-01' ? date('d/m/Y', strtotime($fams->pob)) : '' }} @endif @endforeach @endif </th>
                <th style="padding:2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_id == 10) {{ !empty($fams->pob) ? $fams->pob : '' }}, {{ !empty($fams->dob) && $fams->dob != '0000-00-00' && $fams->dob != '1970-01-01' ? date('d/m/Y', strtotime($fams->pob)) : '' }} @endif @endforeach @endif </th>
                <th style="padding:2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_id == 11) {{ !empty($fams->pob) ? $fams->pob : '' }}, {{ !empty($fams->dob) && $fams->dob != '0000-00-00' && $fams->dob != '1970-01-01' ? date('d/m/Y', strtotime($fams->pob)) : '' }} @endif @endforeach @endif </th>
            </tr>
            <tr>
                <th style="padding:5px 2px;">Negara Tempat Lahir</th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 11) {{ !empty($fams->cob_desc) ? $fams->cob_desc : '' }} @endif @endforeach @endif </th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 12) {{ !empty($fams->cob_desc) ? $fams->cob_desc : '' }} @endif @endforeach @endif </th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_id == 10) {{ !empty($fams->cob_desc) ? $fams->cob_desc : '' }} @endif @endforeach @endif </th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_id == 11) {{ !empty($fams->cob_desc) ? $fams->cob_desc : '' }} @endif @endforeach @endif </th>
            </tr>
            <tr>
                <th style="padding:5px 2px;">Kewargenegaraan</th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 11) {{ !empty($fams->nationality_desc) ? $fams->nationality_desc : '' }} @endif @endforeach @endif </th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 12) {{ !empty($fams->nationality_desc) ? $fams->nationality_desc : '' }} @endif @endforeach @endif </th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_id == 10) {{ !empty($fams->nationality_desc) ? $fams->nationality_desc : '' }} @endif @endforeach @endif </th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_id == 11) {{ !empty($fams->nationality_desc) ? $fams->nationality_desc : '' }} @endif @endforeach @endif </th>
            </tr>
            <tr>
                <th style="padding:5px 2px;">Pekerjaan</th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 11) {{ !empty($fams->occupation) ? $fams->occupation : '' }} @endif @endforeach @endif </th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_code == 12) {{ !empty($fams->occupation) ? $fams->occupation : '' }} @endif @endforeach @endif </th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_id == 10) {{ !empty($fams->occupation) ? $fams->occupation : '' }} @endif @endforeach @endif </th>
                <th style="padding:5px 2px"> @if($data->family) @foreach($data->family as $fams) @if($fams->relationship_id == 11) {{ !empty($fams->occupation) ? $fams->occupation : '' }} @endif @endforeach @endif </th>
            </tr>
            <tr>
                <th style="padding:5px 2px;">Tempat Bekerja</th>
                <th style="padding:5px 2px;"></th>
                <th style="padding:5px 2px;"></th>
                <th style="padding:5px 2px;"></th>
                <th style="padding:5px 2px;"></th>
            </tr>
            <tr>
                <th style="padding:5px 2px;">No BPJS Kesehatan</th>
                <th style="padding:5px 2px;"></th>
                <th style="padding:5px 2px;"></th>
                <th style="padding:5px 2px;"></th>
                <th style="padding:5px 2px;"></th>
            </tr>
            <tr>
                <th style="padding:5px 2px;">Kelas BPJS Kesehaatan</th>
                <th style="padding:5px 2px;"></th>
                <th style="padding:5px 2px;"></th>
                <th style="padding:5px 2px;"></th>
                <th style="padding:5px 2px;"></th>
            </tr>
        </table>

        <table class="content table" style="margin-top: 20px;">
            <tr>
                <th style="padding:5px 2px;width:20%" rowspan="2">
                    <div style="text-align:right;"><b>Tipe Keluarga</b></div>
                    <div><b>Biodata</b></div>
                </th>
                <th style="padding:5px 2px;text-align:center;" colspan="4"><b>Saudara Kandung</b></th>
            </tr>
            <tr>
                <th style="padding:5px 2px;text-align:center;width:20%"><b>Kakak/Adik 1</b></th>
                <th style="padding:5px 2px;text-align:center;width:20%"><b>Kakak/Adik 2</b></th>
                <th style="padding:5px 2px;text-align:center;width:20%"><b>Kakak/Adik 3</b></th>
                <th style="padding:5px 2px;text-align:center;width:20%"><b>Kakak/Adik 4</b></th>
            </tr>
            <tr>
                <th style="padding:5px 2px">Nama Lengkap</th>
                @php $noSaudara = 0; @endphp
                @if($data->family)
                    @foreach($data->family as $fams)
                        @if(($fams->relationship_code == 93 || $fams->relationship_code == 94) && $noSaudara <= 4)
                            {{ $noSaudara++ }}
                            <th style="padding:5px 2px">{{ !empty($fams->name) ? $fams->name : '' }}</th>
                        @endif
                    @endforeach

                    @php $totalSaudara = 4 - $noSaudara; @endphp
                    @for ($i=1;$i<=$totalSaudara;$i++)
                        <th style="padding:5px 2px"></th>
                    @endfor
                @else
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                @endif
            </tr>
            <tr>
                <th style="padding:5px 2px">Jenis Kelamin</th>
                @php $noSaudara = 0; @endphp
                @if($data->family)
                    @foreach($data->family as $fams)
                        @if(($fams->relationship_code == 93 || $fams->relationship_code == 94) && $noSaudara <= 4)
                            {{ $noSaudara++ }}
                            <th style="padding:5px 2px">{{ $fams->gender == 'Male' ? 'Laki-laki' : 'Perempuan' }}</th>
                        @endif
                    @endforeach

                    @php $totalSaudara = 4 - $noSaudara; @endphp
                    @for ($i=1;$i<=$totalSaudara;$i++)
                        <th style="padding:5px 2px"></th>
                    @endfor
                @else
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                @endif
            </tr>
            <tr>
                <th style="padding:5px 2px">Tempat Tanggal Lahir</th>
                @php $noSaudara = 0; @endphp
                @if($data->family)
                    @foreach($data->family as $fams)
                        @if(($fams->relationship_code == 93 || $fams->relationship_code == 94) && $noSaudara <= 4)
                            {{ $noSaudara++ }}
                            <th style="padding:5px 2px">{{ !empty($fams->pob) ? $fams->pob : '' }}, {{ !empty($fams->dob) && $fams->dob != '0000-00-00' && $fams->dob != '1970-01-01' ? date('d/m/Y', strtotime($fams->pob)) : '' }}</th>
                        @endif
                    @endforeach

                    @php $totalSaudara = 4 - $noSaudara; @endphp
                    @for ($i=1;$i<=$totalSaudara;$i++)
                        <th style="padding:5px 2px"></th>
                    @endfor
                @else
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                @endif
            </tr>
            <tr>
                <th style="padding:5px 2px">Negara Tempat Lahir</th>
                @php $noSaudara = 0; @endphp
                @if($data->family)
                    @foreach($data->family as $fams)
                        @if(($fams->relationship_code == 93 || $fams->relationship_code == 94) && $noSaudara <= 4)
                            {{ $noSaudara++ }}
                            <th style="padding:5px 2px">{{ !empty($fams->cob_desc) ? $fams->cob_desc : '' }}</th>
                        @endif
                    @endforeach

                    @php $totalSaudara = 4 - $noSaudara; @endphp
                    @for ($i=1;$i<=$totalSaudara;$i++)
                        <th style="padding:5px 2px"></th>
                    @endfor
                @else
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                @endif
            </tr>
            <tr>
                <th style="padding:5px 2px">Kewargenegaraan</th>
                @php $noSaudara = 0; @endphp
                @if($data->family)
                    @foreach($data->family as $fams)
                        @if(($fams->relationship_code == 93 || $fams->relationship_code == 94) && $noSaudara <= 4)
                            {{ $noSaudara++ }}
                            <th style="padding:5px 2px">{{ !empty($fams->nationality_desc) ? $fams->nationality_desc : '' }}</th>
                        @endif
                    @endforeach

                    @php $totalSaudara = 4 - $noSaudara; @endphp
                    @for ($i=1;$i<=$totalSaudara;$i++)
                        <th style="padding:5px 2px"></th>
                    @endfor
                @else
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                @endif
            </tr>
            <tr>
                <th style="padding:5px 2px">Pekerjaan</th>
                @php $noSaudara = 0; @endphp
                @if($data->family)
                    @foreach($data->family as $fams)
                        @if(($fams->relationship_code == 93 || $fams->relationship_code == 94) && $noSaudara <= 4)
                            {{ $noSaudara++ }}
                            <th style="padding:5px 2px">{{ !empty($fams->occupation) ? $fams->occupation : '' }}</th>
                        @endif
                    @endforeach

                    @php $totalSaudara = 4 - $noSaudara; @endphp
                    @for ($i=1;$i<=$totalSaudara;$i++)
                        <th style="padding:5px 2px"></th>
                    @endfor
                @else
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                    <th style="padding:5px 2px"></th>
                @endif
            </tr>
            <tr>
                <th style="padding:5px 2px">Tempat Bekerja</th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
            </tr>
            <tr>
                <th style="padding:5px 2px">No BPJS Kesehatan</th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
            </tr>
            <tr>
                <th style="padding:5px 2px">Kelas BPJS Kesehaatan</th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
                <th style="padding:5px 2px"></th>
            </tr>
        </table>

        <h3>XIII &nbsp;BPJS KETENAGAKERJAAN</h3>
        <table class="content">
            <tr>
                <th style="width:25%">Nomor BPJS Ketenagakerjaan</th>
                <th style="width:40%">: {{ !empty($data->bpjs_tk) ? $data->bpjs_tk : '' }}</th>
                <th>Ikut Program Jaminan Pensiun* : Ya / Tidak</th>
            </tr>
        </table>

        <h3>XIV &nbsp;BPJS KESEHATAN</h3>
        <table class="content">
            <tr>
                <th style="width:25%">Nomor BPJS Kesehatan</th>
                <th style="width:40%">: {{ !empty($data->bpjs_kes) ? $data->bpjs_kes : '' }}</th>
                <th style="text-align: left;">Kelas Perawatan* : {!! $data->bpjs_kes_class == 1 ? 1 : '<s>1</s>' !!} / {!! $data->bpjs_kes_class == 2 ? 2 : '<s>2</s>' !!} / {!! $data->bpjs_kes_class == 3 ? 3 : '<s>3</s>' !!}</th>
            </tr>
        </table>

        <h3>XV &nbsp;HUBUNGAN DENGAN KARYAWAN Agrinesia</h3>
        <table class="content table">
            <tr>
                <th style="padding:2px;text-align:center;width:20%"><b>Hubungan</b></th>
                <th style="padding:2px;text-align:center;width:30%;"><b>Nama</b></th>
                <th style="padding:2px;text-align:center;width:25%;"><b>Bagian / Jabatan</b></th>
                <th style="padding:2px;text-align:center;width:25%;"><b>Lokasi MK</b></th>
            </tr>
            <tr>
                <th style="padding:2px;">Teman</th>
                <th style="padding:2px;">{{ $data->referral_relation == 1 ? $data->referral_name : '' }}</th>
                <th style="padding:2px;">{{ $data->referral_relation == 1 ? $data->referral_division .' / '. $data->referral_position  : '' }}</th>
                <th style="padding:2px;">{{ $data->referral_relation == 1 ? $data->referral_location : '' }}</th>
            </tr>
            <tr>
                <th style="padding:2px;">Saudara Kandung</th>
                <th style="padding:2px;">{{ $data->referral_relation == 2 ? $data->referral_name : '' }}</th>
                <th style="padding:2px;">{{ $data->referral_relation == 2 ? $data->referral_division .' / '. $data->referral_position  : '' }}</th>
                <th style="padding:2px;">{{ $data->referral_relation == 2 ? $data->referral_location : '' }}</th>
            </tr>
            <tr>
                <th style="padding:2px;">Saudara dari Ayah</th>
                <th style="padding:2px;">{{ $data->referral_relation == 3 ? $data->referral_name : '' }}</th>
                <th style="padding:2px;">{{ $data->referral_relation == 3 ? $data->referral_division .' / '. $data->referral_position  : '' }}</th>
                <th style="padding:2px;">{{ $data->referral_relation == 3 ? $data->referral_location : '' }}</th>
            </tr>
            <tr>
                <th style="padding:2px;">Sauhdara dari Ibu</th>
                <th style="padding:2px;">{{ $data->referral_relation == 4 ? $data->referral_name : '' }}</th>
                <th style="padding:2px;">{{ $data->referral_relation == 4 ? $data->referral_division .' / '. $data->referral_position  : '' }}</th>
                <th style="padding:2px;">{{ $data->referral_relation == 4 ? $data->referral_location : '' }}</th>
            </tr>
        </table>

        <h3>XVI &nbsp;KETERANGAN LAIN</h3>
        <table class="content">
            <tr>
                <th style="font-weight: bold;">Beri tanda (√) pada kolom Ya / Tidak</th>
            </tr>
        </table>

        <table class="content table" style="margin-top: 1px;">
            <tr>
                <th style="padding:2px;text-align:center;width:5%"><b>No</b></th>
                <th style="padding:2px;text-align:center;"><b>Keterangan</b></th>
                <th style="padding:2px;text-align:center;width:10%"><b>Ya</b></th>
                <th style="padding:2px;text-align:center;width:10%"><b>Tidak</b></th>
            </tr>
            <tr>
                <th style="padding:2px;text-align:center;">1.</th>
                <th style="padding:2px;">Apakah Anda bersedia kerja lembur ?</th>
                <th style="padding:2px;text-align:center;">{{ $data->working_overtime == 1 ? '√' : '' }}</th>
                <th style="padding:2px;text-align:center;">{{ $data->working_overtime != 1 ? '√' : '' }}</th>
            </tr>
            <tr>
                <th style="padding:2px;text-align:center;">2.</th>
                <th style="padding:2px;">Apakah Anda bersedia bekerja pada hari Minggu, Libur nasional atau hari besar ?</th>
                <th style="padding:2px;text-align:center;">{{ $data->working_holiday == 1 ? '√' : '' }}</th>
                <th style="padding:2px;text-align:center;">{{ $data->working_holiday != 1 ? '√' : '' }}</th>
            </tr>
            <tr>
                <th style="padding:2px;text-align:center;">3.</th>
                <th style="padding:2px;">Apakah Anda bersedia kerja shift (Pagi, Siang, Malam) ?</th>
                <th style="padding:2px;text-align:center;">{{ $data->working_shift == 1 ? '√' : '' }}</th>
                <th style="padding:2px;text-align:center;">{{ $data->working_shift != 1 ? '√' : '' }}</th>
            </tr>
            <tr>
                <th style="padding:2px;text-align:center;">4.</th>
                <th style="padding:2px;">Apakah Anda dapat bekerja dalam tim ?</th>
                <th style="padding:2px;text-align:center;"></th>
                <th style="padding:2px;text-align:center;"></th>
            </tr>
            <tr>
                <th style="padding:2px;text-align:center;">5.</th>
                <th style="padding:2px;">Apakah Anda bersedia ditempatkan di seluruh cabang RS Agrinesia ?</th>
                <th style="padding:2px;text-align:center;">{{ $data->all_branch == 1 ? '√' : '' }}</th>
                <th style="padding:2px;text-align:center;">{{ $data->all_branch != 1 ? '√' : '' }}</th>
            </tr>
            <tr>
                <th style="padding:2px;text-align:center;">6.</th>
                <th style="padding:2px;">Apakah Anda bersedia melakukan perjalanan dinas ?</th>
                <th style="padding:2px;text-align:center;"></th>
                <th style="padding:2px;text-align:center;"></th>
            </tr>
        </table>

        <table class="content" style="margin: 20px 0;">
            <tr>
                <th style="font-weight: bold;">* = Pilih salah satu</th>
            </tr>
        </table>

        <table class="content">
            <tr>
                <th>1. </th>
                {{-- <th>Gaji minimum (gross) perbulannya yang diinginkan Rp. {{ !empty($data->expected_salary) ? number_format($data->expected_salary) : '' }}</th> --}}
            </tr>
            <tr>
                <th>2. </th>
                <th>Kapan anda dapat bergabung dengan Agrinesia Group ?</th>
            </tr>
            <tr>
                <th></th>
                <th style="font-weight: bold;">Tanggal {{ !empty($data->join_date) && $data->join_date != '0000-00-00' && $data->join_date != '1970-01-01' ? date('d', strtotime($data->join_date)) : '' }} Bulan {{ !empty($data->join_date) && $data->join_date != '0000-00-00' && $data->join_date != '1970-01-01' ? date('m', strtotime($data->join_date)) : '' }} Tahun {{ !empty($data->join_date) && $data->join_date != '0000-00-00' && $data->join_date != '1970-01-01' ? date('Y', strtotime($data->join_date)) : '' }}</th>
            </tr>
        </table>

        <table class="content" style="margin: 20px 0;">
            <tr>
                <th>Demikian, data yang tercantum dalam formulir ini adalah benar dan dapat dipertanggung jawabkan. Apabila dikemudian hari ditemukan adanya ketidak benaran, maka Manajemen Agrinesia Group berhak mengambil tindakan yang diperlukan.</th>
            </tr>
            <tr><th>&nbsp;</th></tr>
            <tr>
                <th>________________, _____/_____/_____</th>
            </tr>
            <tr><th>&nbsp;</th></tr>
            <tr>
                <th>Tanda Tangan dan Nama Jelas</th>
            </tr>
            <tr><th>&nbsp;</th></tr>
            <tr><th>&nbsp;</th></tr>
            <tr><th>&nbsp;</th></tr>
            <tr><th>&nbsp;</th></tr>
            <tr><th>&nbsp;</th></tr>
            <tr>
                <th>(____________________________)</th>
            </tr>
        </table>
    </div>
</body>
</html>
