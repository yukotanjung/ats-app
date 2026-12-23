<!DOCTYPE html>
<html lang="en">

<head>
    <title>Export PDF</title>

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

        .footerPage {
            text-align: right;
            font-size: 10px;
            padding-top: 15px;
        }

    </style>
</head>

<body class="A4 solid">
    <section class="sheet padding-10mm" style="border: 3px solid black">
        <div class="container" id="container">
            <h1>FORMULIR PERMINTAAN TENAGA KERJA</h1>
            <br>
            <div class="text-header" style="line-height: 0.8;">
                <table style="border: no-border">
                    <tr>
                        <td style="font-size: 10px; width: 20%; font-weight: bold;">Nama Agrinesia</td>
                        <td style="font-weight: normal; font-size: 10px;">: {{ $data->fptk->personnel_area_desc }}</td>
                    </tr>
                    <tr>
                        <td style="font-size: 10px; width: 20%; font-weight: bold;">Tanggal Permintaan</td>
                        <td style="font-weight: normal; font-size: 10px;">: {{ $data->fptk->created_date }}</td>
                    </tr>
                </table>
            </div><br>

            <div class="kolom1" style="line-height: 1.6;">
                <h4 class="judul" style="padding-bottom: -10px;">Kolom Data Pemohon Tenaga Kerja : </h4>
                <table class="table table1">
                    <tr>
                        <td style="width: 33%">Nama</td>
                        <td>{{ $data->fptk->requestor_name }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Posisi Kerja (Jobs)</td>
                        <td>{{ $data->fptk->position }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Bagian / Departemen</td>
                        <td>{{ $data->fptk->division_desc }} / {{ $data->fptk->department_desc }}</td>
                    </tr>
                </table>
            </div>

            <div class="kolom2" style="line-height: 1.6; padding-top: 5px;">
                <h4 class="judul" style="padding-bottom: -10px;">Kolom Data Pemohon Tenaga Kerja : </h4>

                <table class="table solid table2">
                    <tr>
                        <td style="width: 33%">Posisi Kerja (Jobs)</td>
                        <td>{{ $data->fptk->position }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Bagian</td>
                        <td>{{ $data->fptk->division_desc }}</td>
                    <tr>
                        <td style="width: 33%">Departemen</td>
                        <td>{{ $data->fptk->department_desc }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Jumlah Kebutuhan</td>
                        <td>{{ $data->fptk->total_vacan }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Jumlah Karyawan Saat Ini</td>
                        <td>{{ $data->fptk->actual_mpp }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Standart Tenaga Kerja (MPS)</td>
                        <td>{{ $data->fptk->standard_mpp }}</td>
                    </tr>
                    <tr>
                        <td style="width: 33%">Tanggal Mulai Bekerja</td>
                        <td>{{ $data->fptk->placement_date }}</td>
                    </tr>
                </table>
            </div>

            <div class="kolom3" style="line-height: 1.6;padding-top: 5px;">
                <h4 class="judul" style="padding-bottom: -10px;">Kolom Data Pemohon Tenaga Kerja : </h4>
                <table class="table solid table3">
                    <tr>
                        <td style="width: 33%;">
                            <input type="checkbox" class="check check1" id="1" @if($data->fptk->reason_request == 'Perencanaan Tenaga Kerja') checked="checked" @endif>
                            <label for="1">Perencanaan Tenaga Kerja</label>
                        </td>
                        <td>
                            <input type="checkbox" class="check check2" id="2" @if($data->fptk->reason_request == 'Penambahan Kapasitas') checked="checked" @endif>
                            <label for="2">Penambahan Kapasitas</label>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 33%">
                            <input type="checkbox" class="check check3" id="3" @if($data->fptk->reason_request == 'Penggantian karyawan keluar') checked="checked" @endif>
                            <label for="3">Penggantian karyawan keluar</label>
                        </td>
                        <td>
                            <input type="checkbox" class="check check4" id="4" @if($data->fptk->reason_request == 'Project MIKA baru') checked="checked" @endif>
                            <label for="4">Project MIKA baru</label>
                        </td>
                    <tr>
                        <td style="width: 33%">
                            <input type="checkbox" class="check check5" id="5" @if($data->fptk->reason_request == 'Perubahan Struktur Organisasi') checked="checked" @endif>
                            <label for="5">Perubahan Struktur Organisasi</label>
                        </td>
                        <td>
                            <input type="checkbox" class="check check6" id="6" @if($data->fptk->reason_request == 'Persyaratan legal Akreditasi / perundangan') checked="checked" @endif>
                            <label for="6">Persyaratan legal Akreditasi / perundangan</label>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="signature">
                <table class="table" style="text-align: center;border-style: solid; padding-top: 20px;">
                    <tr>
                        <td style="width: 34%;height: 40px;padding-bottom: 15px; padding-top: 10px;">
                            <div class="content-box">
                                <h6 style="font-size: 10px; font-weight: normal">
                                    {{ $data->fptk->requestor_city }}, {{ date('d F Y ', strtotime($data->fptk->created_date)) }} <br>
                                    <p style="text-align: left;">Pemohon,</p>
                                </h6>
                                <br><br><br>
                                <p style="font-size: 10px;">{{ date('d F Y ', strtotime($data->fptk->created_date)) }}</p>
                                <p class="footer">
                                    <br><br><br><br><br>
                                    {{ $data->fptk->requestor_name }} <br>
                                    <p style="font-weight: bold;">Pemohon</p>
                                </p>
                            </div>
                        </td>
                        <td style="width: 34%;height: 40px;padding-bottom: 15px; padding-top: 15px;">
                            <div class="content-box">
                                @if(count($data->approval) == 4)
                                <h6 style="font-size: 10px; font-weight: normal;">Approval 1,</h6>
                                <br><br><br>
                                <p style="font-size: 10px;">{{ date('d F Y ', strtotime($data->approval[0]->approval_date)) }}</p>
                                <p class="footer">
                                    <br><br><br><br><br>
                                    {{ $data->approval[0]->approval_name }} <br>
                                    <p style="font-weight: bold;">Atasan Langsung</p>
                                </p>
                                @endif
                            </div>
                        </td>
                        <td style="width: 34%;height: 40px;padding-bottom: 15px; padding-top: 15px;">
                            <div class="content-box">
                                @if(count($data->approval) >= 3)
                                <h6 style="font-size: 10px; font-weight: normal;">Mengetahui,</h6>
                                <br><br><br>
                                <p style="font-size: 10px;">{{ date('d F Y ', strtotime($data->approval[1]->approval_date)) }}</p>
                                <p class="footer">
                                    <br><br><br><br><br>
                                    {{ $data->approval[1]->approval_name }} <br>
                                    <p style="font-weight: bold;">Regional HRD</p>
                                </p>
                                @endif
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="signature2" style="padding-top: 10px;">
                <table class="table" style="text-align:center; border-style: solid;">
                    <tr>
                        <td style="width: 34%; border: no-border"></td>
                        <td style="width: 34%;height: 40px;padding-bottom: 15px; padding-top: 15px;">
                            <div class="content-box">
                                <h6 style="font-size: 10px; font-weight: normal;padding-bottom: 15px; padding-top: 15px;">Menyetujui,</h6>
                                <br><br><br>
                                <p style="font-size: 10px;">{{ date('d F Y ', strtotime($data->approval[2]->approval_date)) }}</p>
                                <p class="footer">
                                    <br><br><br><br><br>
                                    {{ $data->approval[2]->approval_name }}<br>
                                    <p style="font-weight: bold;">Kadept HR Operational</p>
                                </p>
                            </div>
                        </td>
                        <td style="width: 34%;height: 40px;padding-bottom: 15px; padding-top: 15px;">
                            <div class="content-box">
                                <h6 style="font-size: 10px; font-weight: normal;padding-bottom: 15px; padding-top: 15px;">
                                    Diterima Oleh,
                                    {{-- <p>{{ $data->fptk->activator_city }}, {{ date('d F Y ', strtotime($data->approval[3]->approval_date)) }}</p> --}}
                                </h6>
                                <br><br><br>
                                <p style="font-size: 10px;">{{ date('d F Y ', strtotime($data->approval[3]->approval_date)) }}</p>
                                <p class="footer">
                                    <br><br><br><br><br>
                                    {{ $data->approval[3]->approval_name }} <br>
                                    <p style="font-weight: bold;">Rekrutment</p>
                                </p>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </section>
    <footer class="footerPage">
        <p style="text-align:right">
            Hal. 1-{nb}<br>
            MIKA/F/CHCD-HRD/002<br>
            01.08.22/00
        </p>
    </footer>
</body>

</html>
