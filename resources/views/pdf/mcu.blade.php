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
            font-size: 13px;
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
            font-size: 13px;
        }

        .footer {
            font-size: 13px;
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
            font-size: 13px;
        }

        .table2 {
            font-size: 13px;
        }

        .table3 {
            font-size: 13px;
        }

        p.footer {
            line-height: 1.6;
            font-weight: normal;
        }

        .judul {
            font-size: 13px;
        }

        .text-header {
            font-size: 13px;
        }

        .footerPage {
            text-align: right;
            font-size: 13px;
            padding-top: 15px;
        }

    </style>
</head>

<body class="A4 solid">
    <section class="sheet padding-10mm">
        <div class="container" id="container">
            <div class="text-header" style="line-height: 0.8;">
                <table style="border: no-border;width:100%">
                    <tr>
                        <td style="width:50%"><img src="https://demo-ats.wachid.dev/media/logo-agrinesia.png"></td>
                        <td style="width:50%;text-align:right">
                            <small style="color:grey">
                                Kawasan Industri Sentul (Olympic CBD)<br>
                                Jl. Cahaya Raya Blok L, Leuwinutug, Citeureup<br>
                                Kab. Bogor, Jawa Barat 16810<br>
                                +62 21 8420 0227<br>
                                corporate@agrinesia.co.id
                            </small>
                        </td>
                    </tr>
                </table>
            </div><br><br><br>

            <div class="kolom1" style="line-height: 1.6;">
                <table>
                    <tr>
                        <td style="width: 10%">No</td>
                        <td>: {{ $data->mcuNumber }}/AR/{{ $data->rs_code }}/T&R/SJ-MCU/{{ date('m') }}/{{ date('Y') }}</td>
                    </tr>
                    <tr>
                        <td style="width: 10%">Hal</td>
                        <td>: Surat Jaminan Medical Checkup Calon Karyawan</td>
                    </tr>
                </table>
            </div><br>

            <div>
                Kepada Yth.<br>
                {{ $data->rs_name }}<br>
                {{ $data->rs_address }}<br><br>

                Dengan Hormat,<br>
                Berdasarkan intruksi perusahaan mohon dibantu untuk dilakukan tes Medical Check Up Calon Karyawan<br>
                dengan mekanisme Paket sesuai Keterangan sbb:
            </div><br>

            <div class="kolom2" style="line-height: 1.6; padding-top: 5px;">
                <table class="table solid table2">
                    <tr>
                        <th style="text-align: center;background:#00b0f0">No</th>
                        <th style="text-align: center;background:#00b0f0">NIK e-KTP</th>
                        <th style="text-align: center;background:#00b0f0">Nama</th>
                        <th style="text-align: center;background:#00b0f0">Tempat Tanggal Lahir</th>
                        <th style="text-align: center;background:#00b0f0">Jenis Kelamin</th>
                        <th style="text-align: center;background:#00b0f0">Paket MCU</th>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>{{ $data->id_number }}</td>
                        <td>{{ $data->full_name }}</td>
                        <td>{{ $data->pob }}, {{ date('d-m-Y', strtotime($data->dob)) }}</td>
                        <td>{{ $data->gender == 'Male' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td>{{ $data->package }}</td>
                    </tr>
                </table>
            </div><br>

            <div>
                Adapun untuk biaya atas pelaksanaan Medical Checkup Calon Karyawan akan menjadi jaminan perusahaan.<br><br><br>
            </div>

            <div style="text-align: right">
                Bogor, 24 Januari 2024<br>
                PT AGRINESIA RAYA<br><br><br>

                <u>Anisa Kartika Bagas</u><br>
                Talent & Reward Manager
            </div>
        </div>
    </section>
</body>

</html>
