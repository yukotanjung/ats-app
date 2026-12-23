{{-- @extends('layout.pdf-stream'); --}}

{{-- @section('styles') --}}
   



{{-- <div class="row new-page">
    <div class="col-12 d-flex flex-column mb-15">
        <h1 class="text-blue  font-size-heading-1">Company Logo</h1>
        <span class="text-blue font-size-paragraphs-text">{{ $data->vacancy_name }}, {{ $data->job_type_desc }}, {{ $data->job_kind }}</span>
    </div>

    <div class="col-12 d-flex flex-column mb-4">
        <p class="text-color-main-text font-size-paragraphs-text pb-8">I accept the offer as outlined above</p>
        <p class="text-color-main-text font-size-paragraphs-text">Name :</p>
        <p class="text-color-main-text font-size-paragraphs-text">Date :</p>
    </div>

    <div class="col-12 d-flex flex-column mb-4">
        <span class="text-color-main-text font-size-heading-1 pb-8">ADDITIONAL NOTES</span>
        <p class="text-color-main-text font-size-paragraphs-text">
            These additional notes help you understand the current situaton at {{ $data->employer_name }}. Please read the situation and 
            feel free to ask any questions if necessary in the email thread.
        </p>
    </div>

    <div class="col-12 d-flex flex-column mb-4">
        <p class="text-color-main-text font-size-paragraphs-text">Person in Charge : {{ $data->pic }}</p>
        <p class="text-color-main-text font-size-paragraphs-text">Time of Arrival : {{ $data->time }}</p>
        <p class="text-color-main-text font-size-paragraphs-text">Location : {{ $data->employer_address }}</p>
    </div>

    <div class="col-12 d-flex flex-column mb-15">
        <span class="text-color-main-text font-size-paragraphs-text">COVID-19 Situation</span>
        <ul class="list-group">
            <li class="list-group-item text-color-main-text font-size-paragraphs-text">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Ex sequi dolor magnam placeat corrupti, dolorem consectetur accusamus omnis esse rem aut veritatis cum quidem numquam pariatur eum nemo sunt quo nisi soluta atque? Quisquam quibusdam blanditiis, eius necessitatibus nulla repellendus?
            </li>
            <li class="list-group-item text-color-main-text font-size-paragraphs-text">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi laudantium quasi omnis temporibus dolores consequatur voluptas at labore velit quidem doloribus ducimus quam expedita totam doloremque corrupti laboriosam, ratione maxime.
            </li>
            <li class="list-group-item text-color-main-text font-size-paragraphs-text">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Ex magnam adipisci expedita consectetur, sequi ab facilis enim, quaerat possimus doloremque placeat eum quas blanditiis dicta repudiandae quibusdam eveniet sint. Sit voluptatem eaque tempore amet, omnis voluptates eum eos veniam praesentium eius voluptatibus saepe repudiandae consequuntur in placeat maxime ut quibusdam?
            </li>
        </ul>
    </div>
</div> --}}
{{-- @endsection --}}

<!DOCTYPE html>
<html lang="en">
<head>
    {{-- <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tinos&display=swap" rel="stylesheet"> --}}
    <style>
        /* @page :first {margin-top: 0;header: html_MyCustomFooter;} */
        @page {
            margin-top: 250px;
            margin-bottom: 100px;
            header: html_myheader;}

        *{
            font-family: 'Tinos', serif !important;
            font-size: 11px; 
        }
        .new-page {
            display: block;
            clear: both;
            page-break-after: always;
        }
        .text-blue{
           color:  #6DA0FF !important;
        }

        h1{
            margin-bottom: 0.2rem !important;
        }

        .mb-15{
            margin-bottom: 2rem !important
        }
        .mb-18{
            margin-bottom: 5rem !important
        }

        .fw-bold{
            font-weight: 600;
        }

        table td{
            vertical-align: top !important;
        }

        table tr {
            width: 100%;
        }

    </style>
</head>
<body>
    <htmlpageheader name="myheader">
        <div style="width: 100%; height: 100px; display: flex; justify-content: center;">
            @if($data->job_type_id == 3 || $data->job_type_id == 4)
            <img style="width:100%;" src="{{public_path('/media/header_contract_binar.jpeg')}}" alt="">
            @else
            <img style="width:100%;" src="{{public_path('/media/binary_header.png')}}" alt="">
            @endif
        </div>
    </htmlpageheader>

    @if($data->job_type_id != 3 && $data->job_type_id != 3)
    <div style="width: 100%; padding-left:50px; padding-right: 55px;">
        <p>Dear,  {{$data->full_name}}</p>
        <p>We would like to make you a formal offer to work with us. We believe you will be a great asset to the BINAR team as a {{$data->vacancy_name}}. You will be closely involved with the Academy team with the main role and responsibilities as discussed. The Remuneration Package you would be receiving is as follow:</p>
        <table style="width:100%;">
        <tr>
            <td style="font-weight:bold;">Remuneration Package</td>
            <td style="margin-left:100px;"></td>
            <td></td>
        </tr>
        <tr>
            <td style="font-weight:bold;text-decoration:underline;padding-top:20px;padding-bottom:20px;">Allowance</td>
            <td style="margin-left:100px;"></td>
            <td></td>
        </tr>
        @foreach($data->detail_salary->main as $main)
            <tr>
                <td>{{$main->name}}</td>
                <td style="margin-left:100px;">:</td>
                @if($main->value == null)
                <td>-</td>
                @else 
                <td>Rp. @convert($main->value) ,- per month</td>
                @endif
            </tr>
        @endforeach
        <tr style="font-weight:bold;">
            <td>Total Gross Salary</td>
            <td style="margin-left:100px;">:</td>
            <td style="font-weight:bold;">Rp. @convert($data->gross_salary) ,- per month</td>
        </tr>
        <tr >
            <td style="font-weight:bold;text-decoration:underline;padding-top:20px;padding-bottom:20px;">Deduction</td>
            <td style="margin-left:100px;"></td>
            <td></td>
        </tr>
        <tr>
            <td>PPh 21</td>
            <td style="margin-left:100px;">:</td>
            <td>Based on Government Regulation</td>
        </tr>
        <tr>
            <td>BPJS Ketenagakerjaan JHT</td>
            <td style="margin-left:100px;">:</td>
            <td>2% * Base Salary (After 3 months working)</td>
        </tr>
        <tr>
            <td>BPJS Ketenagakerjaan JP</td>
            <td style="margin-left:100px;">:</td>
            <td>1% * Base Salary (After 3 months working)</td>
        </tr>
        <tr>
            <td>BPJS Kesehatan</td>
            <td style="margin-left:100px;">:</td>
            <td>1% * Base Salary (After 3 months working)</td>
        </tr>
        <tr>
            <td style="font-weight:bold;text-decoration:underline;padding-top:20px;padding-bottom:20px;">* Additional Benefit</td>
            <td style="margin-left:100px;"></td>
            <td></td>
        </tr>
        @if(isset($data->detail_salary->additional) && $data->detail_salary->additional != null)
            @foreach($data->detail_salary->additional as $additional)
            <tr>
                <td>{{ $additional->name }}</td>
                <td style="margin-left:100px;">:</td>
                <td>{{ $additional->value }}</td>
            </tr>
            @endforeach
        @endif
        <tr>
            <td style="padding-top: 20px;">Employment Status</td>
            <td style="padding-top: 20px;">:</td>
            <td style="padding-top: 20px;">{{$data->job_type_desc}}</td>
        </tr>
        <tr style="padding-top:10px;"> 
            <td></td>
            <td style="margin-left:100px;"></td>
            <td></td>
        </tr>
        <tr>
            <td>Employment Level</td>
            <td style="margin-left:100px;">:</td>
            <td>{{$data->job_level_desc}}</td>
        </tr>
        <tr>
            <td>Expected Onboard</td>
            <td style="margin-left:100px;">:</td>
            <td>{{\Carbon\Carbon::parse($data->start_date)->isoFormat('D MMMM Y')}}</td>
        </tr>
        </table>

        <p>Please sign the enclosed copy of this letter and return it to me to indicate your acceptance of the offer as well as your joint date, also check <span style="font-weight:bold;">additional notes</span> for your reference in the next page. We are very excited to have you on board. We expect great things, and hope that you will emerge as a strong leader in our organization. It will also be one of the fastest learning experiences you will have</p>

        <!-- TTD -->
        <div style="margin-top:20px;page-break-before: auto;">
        <p >Sincerely</p>
        <p style="margin-top:100px;">Seto Lareno</p>  
        <p style="margin-top:0px;">Chief People & Operations</p>
        </div>

        <p style="font-weight:bold;page-break-before: always;">I accept the offer as outlined above</p>

        <!-- name and date -->
        <div style="padding-top:40px;">
        <table>
            <tr>
            <td><p style="font-weight:bold;">Name </p></td>
            <td style="border-bottom:1px solid black;width:10rem;">:</td>
            </tr>
            <tr>
            <td><p style="font-weight:bold;">Date </p></td>
            <td style="border-bottom:1px solid black;width:10rem;">:</td>
            </tr>
        </table>
        </div>

        <h4 style="font-weight:bold;padding-top:10px;padding-bottom:10px;">ADDITIONAL NOTES</h4>
        <p>These additional notes help you understand the current situation at Binar Academy. Please read the situation and feel free to ask any questions if necessary in the email thread.</p>

        <p style="font-weight:bold;">COVID 19 Sitution</p>

        <ul style="padding-top:10px;padding-bottom:10px;">
        <li><span style="font-weight:bold">Flexible & Remote Working. </span>Due pandemic COVID 19, Our organization allows every team member to work from home and remotely.</li>
        <li><span style="font-weight:bold;">Working Remotely. </span>Working remotely allowed a whole team member based on your homebase contract. If you are working remotely outside homebase, please follow our guidelines</li>
        <li><span style="font-weight:bold;">Working From Office (WFO). </span>During pandemic COVID 19, if your team needs bonding and have offline remotely, please ensure you’re doing healthcare procedure and report to Human Capital if necessary. <span style="font-weight:bold;">Government regulations</span> become our primary reference to doing offline working sessions.</li>
        </ul>

        <p style="font-weight:bold;">Compensation and Benefit</p>

        <ul style="padding-top:10px;padding-bottom:10px;">
        <li><span style="font-weight:bold;">Salary Grading. </span>Every remuneration that we offer based on the Employment Level in every job function and your assessment result, also we look up your previous experience and recommendation if needed.</li>
        <li><span style="font-weight:bold;">BPJS Kesehatan & Ketenagakerjaan. </span>BPJS Kesehatan & Ketenagakerjaan will deduct after a 3 month working period due to administrative reasons.</li>
        <li><span style="font-weight:bold;">Insurance. </span>Health insurance will be given to PKWTT employees after the probation period</li>
        <li><span style="font-weight:bold;">Laptop. </span>Binar Academy does not provide personal laptops yet, we’re in process to create regulation, assessment, and this benefit will be provided by 2022. In this meantime, Binar Academy <span style="font-weight:bold;">will cover any services cost or upgrade</span> needs if necessary by regulation.</li>
        </ul>
    </div>
    @else
    <div style="width: 100%; padding-left:50px; padding-right: 55px;">
    <div style="border-bottom: 1px solid black;">
        <p style="text-align: center; font-weight: bold;">{{$data->job_type_id == 4 ? 'PERJANJIAN MAGANG' : 'PERJANJIAN KERJA LEPAS'}}</p>
    </div>
    <p>Perjanjian Magang ('Perjanjian') ini dibuat dan ditandatangani di Tanggerang {{\Carbon\Carbon::parse($data->due_date)->isoFormat('D MMMM Y')}} oleh dan antara:</p>
    <div style="margin-top:20px;margin-bottom:20px;">
        <table style="padding-left:5px;padding-right:5px;">
            <tr>
                <td>Nama</td>
                <td style="padding-left:50px;">:</td>
                <td>Ignatius Seto Lareno</td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td style="padding-left:50px;">:</td>
                <td>Chief People and Academic</td>
            </tr>
        </table>
    </div>
    <p>dalam hal ini sah secara hukum mewakili dan bertindak untuk dan atas nama PT. LENTERA BANGSA BENDERANG yang berkedudukan di Jl. TB Simatupang No 8, Cilandak Barat, Jakarta Selatan 12430, dan selanjutnya disebut sebagai "<span style="font-weight:bold;">Pihak Pertama</span>" dan</p>
    <div style="margin-top:20px;margin-bottom:20px;">
        <table style="padding-left:5px;padding-right:5px;">
            <tr>
                <td>Nama</td>
                <td style="padding-left:50px;">:</td>
                <td>{{isset($data->full_name) && $data->full_name != null ? $data->full_name : '-'}}</td>
            </tr>
            <tr>
                <td>No. Identitas</td>
                <td style="padding-left:50px;">:</td>
                <td>{{isset($data->id_number) && $data->id_number != null ? $data->id_number : '-'}}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td style="padding-left:50px;">:</td>
                <td>{{isset($data->home_address) && $data->home_address != null ? $data->home_address : '-'}}</td>
            </tr>
        </table>
    </div>
    <p>dalam hal ini sah secara huku bertindak untuk dan atas nama pribadi dan selanjutnya disebut sebagai "<span style="font-weight:bold;">Pihak Kedua</span>".</p>
    <p>Pihak Pertama dan Pihak Kedua untuk selanjutnya secara bersama-sama disebut "<span style="font-weight:bold;">Para Pihak</span>" dan secara sendiri-sendiri disebut "<span styl="font-weight:bold;">Pihak</span>"</p>
    <p style="margin-top:50px">Kedua belah pihak telah sepakat untk mengadakanikatan perjanjian kerja yang diatur dengan ketentuan-ketentuan sebagai berikut:</p>

    <!-- Pasal -->
    <div style="margin-top:20px;margin-bottom:20px;text-align:center;">
        <p>PASAL 1</p>
        <p style="font-weight:bold;">PERNYATAAN - PERNYATAAN</p>
    </div>
    <ol>
        <li>Pihak Pertama telah menyatakan persetujuan untuk memberikan kesempatan magang kepada pihak kedua dan menerima sumbangan ide/pemikiran untuk pengembangan proyek tidak terbatas dalam lingkup pekerjaan terlampir.</li>
        <li>Pihak Kedua menyatakan kesediaan untuk dialokasikan bekerja lepas dalam project {{isset($data->vacancy_name) && $data->vacancy_name != null ? $data->vacancy_name : '-'}}</li>
        <li>Pihak Kedua menyatakan kesediaanya kepada Pihak Pertama, perusahaan partner, dan perusahaan yang terafiliasi dengan Pihak Pertama.</li>
    </ol>
    <div style="margin-top:20px;margin-bottom:20px;text-align:center;">
        <p>PASAL 2</p>
        <p style="font-weight:bold;">RUANG LINGKUP PEKERJAAN</p>
    </div>
    <ol>
        <li>Linkup jasa yang harus diberikan oleh Pihak Kedua kepada Pihak Pertama dalam project {{isset($data->vacancy_name) && $data->vacancy_name != null ? $data->vacancy_name : '-'}}. Dengan cakupan untuk pekerjaan sesuai pada lampiran kontrak.</li>
        <li>Pihak Kedua setuju untuk memprioritaskan penyelesaian pekerjaan proyek yang diberikan kepada Pihak Pertama dan kewajibannya kepada Pihak Pertama dan tidak mengikatkan dirinya untuk memberikan idea/jasa pada pihak lain atau melakukan pekerjaan untuk pihak selain Pihak Pertama, kecuali atas persetujuan tertulis dari Pihak Kedua.</li>
    </ol>
    <div style="margin-top:20px;margin-bottom:20px;text-align:center;">
        <p>PASAL 3</p>
        <p style="font-weight:bold;">MASA BERLAKU PERJANJIAN</p>
    </div>
    <ol>
        <li>Perjanjian ini berlaku untuk jangka waktu terhitung sejak tanggal {{\Carbon\Carbon::parse($data->start_date)->isoFormat('D MMMM Y')}} dan akan berakhir pada tanggal {{\Carbon\Carbon::parse($data->end_date)->isoFormat('D MMMM Y')}}.</li>
        <li>Pihak Kedua setuju untuk memprioritaskan penyelesaian pekerjaan proyek yang diberikan kepada Pihak Pertama dan kewajibannya kepada Pihak Pertama dan tidak mengikatkan dirinya untuk memberikan idea/jasa pada pihak lain atau melakukan pekerjaan untuk pihak selain Pihak Pertama, kecuali atas persetujuan tertulis dari Pihak Kedua.</li>
    </ol>
    @if($data->job_type_id == 3)
    <div style="margin-top:20px;margin-bottom:20px;text-align:center;">
        <p>PASAL 4</p>
        <p style="font-weight:bold;">FEE PROYEK</p>
    </div>
    <ol>
        <li>Pihak Pertama memberikan Insentif kepada Pihak Kedua dengan rincian:
            <!-- <p style="padding:5px;padding-left:10px;width:100%;background-color:red;display:flex;"><span><p style="padding-left: 40px"></p></span></p> -->
            <table style="width:100%;padding:10px;">
                <tr>
                    <td style="width:50%;">Fee Proyek Sebesar </td>
                    <td style="width:50%;">: Rp. @convert($data->gross_salary)</td>
                </tr>
            </table>
            Yang akan diberikan dalam satu kali term pembayaran sesuai dengan ekspektasi yang dilampirkan di bawah dan bila telah mendapatkan persetujuan dari manajer proyek dan atau pemberi proyek.
        </li>
        <li>Pajak Penghasilan Pasal 21 atas pembayaran imbal jasa ditanggung oleh PIHAK KEDUA namun akan disetorkan oleh PIHAK PERTAMA ke negara, dengan memotong imbal jasa PIHAK KEDUA sesuai dengan peraturan perpajakan yang berlaku. Bukti atas pembayaran pajak sebagaimana dimaksud akan diberikan oleh PIHAK PERTAMA kepada PIHAK KEDUA.</li>
        <li>Pembayaran fee proyek akan dilakukan pada akhir proyek dan atau diberikan pada saat siklus penggajian perusahaan.</li>
        <li>Tidak ada kompensasi lain yang diberikan oleh Pihak Pertama kepada Pihak Kedua selain fee proyek yang disebutkan di atas, selama perjanjian kerja berlangsung maupun sesudah perjanjian kerja berakhir.</li>
    </ol>
    @endif
    <div style="margin-top:20px;margin-bottom:20px;text-align:center;">
        <p>PASAL {{$data->job_type_id == 3 ? '5' : '4'}}</p>
        <p style="font-weight:bold;">PENGAKHIRAN PERJANJIAN</p>
    </div>
    <p>Pihak Pertama dapat mengakhiri perjanjian ini apabila Pihak Kedua:</p>
    <ol type="a">
        <li>Mengundurkan diri selama perjanjian kerja yang diberikan oleh Pihak Pertama berlangsung;</li>
        <li>Pihak Kedua melanggar tata tertib, peraturan, dan sistem kerja yang berlaku pada Perusahaan Pihak Pertama, perusahaan partner Pihak Pertama dan/atau perusahaan yang teraﬁliasi dengan Pihak Pertama dimana PIhak Kedua melakukan aktivitas pemenuhan pekerjaan yang diperintahkan oleh Pihak Pertama. Termasuk namun tidak terbatas pada; melakukan hal-hal yang disengaja maupun tidak disengaja yang mengakibatkan Pihak Pertama & partner mengalami kerugian baik secara langsung maupun tidak langsung; melakukan tindak penipuan, pencurian, penggelapan atau tindak-tindak melawan hukum lainnya; menyalahgunakan wewenang
        dan jabatan untuk kepentingan pribadi dan orang lain.</li>
        <li>Pihak Pertama memberikan tawaran kontrak kepada Pihak Kedua untuk berkarya di perusahaan yang menjadi partner Pihak Pertama dalam masa kontrak, pengakhiran kontrak ditandai dengan pemberian surat penawaran kerja dari partner Pihak Pertama.</li>
    </ol>
    <div style="margin-top:20px;margin-bottom:20px;text-align:center;">
        <p>PASAL  {{$data->job_type_id == 3 ? '6' : '5'}}</p>
        <p style="font-weight:bold;">HUKUM YANG BERLAKU DAN PENYELESAIAN PERSELISIHAN</p>
    </div>
    <ol>
        <li>Pelaksanaan Perjanjian ini tunduk pada hukum yang berlaku di wilayah Republik Indonesia.</li>
        <li>Perselisihan yang timbul sebagai pelaksanaan dari Perjanjian ini akan diselesaikan terlebih dahulu secara musyawarah.</li>
        <li>Apabila dengan cara musyawarah tidak dicapai kata sepakat, kedua belah Pihak akan menyelesaikan perselisihan menurut hukum yang berlaku, iaitu menyerahkannya pada Pengadilan yang berenang di wilayah Republik Indonesia.</li>
    </ol>
    <div style="margin-top:20px;margin-bottom:20px;text-align:center;">
        <p>PASAL  {{$data->job_type_id == 3 ? '7' : '6'}}</p>
        <p style="font-weight:bold;">LAIN - LAIN</p>
    </div>
    <ol>
        <li>Seluruh informasi yang didapatkan oleh Pihak Kedua dalam masa kerja bersifat rahasia. Apabila Pihak Kedua mengungkapkan informasi apapun yang didapatkan pada proses kerja kepada pihak ketiga lainnya, Pihak Pertama akan mengambil langkah hukum yang diperlukan terhadap Pihak Kedua atas kerugian yang diakibatkannya baik yang dialami Pihak Pertama.</li>
        <li>Penggunaan alat/device menjadi tanggung jawab dari Pihak Kedua.</li>
        <li>Semua lampiran Perjanjian ini merupakan bagian yang mengikat dan tidak dapat dipisahkan dari Perjanjian ini;</li>
        <li>Hal-hal lain yang mungkin timbul dan belum diatur dalam Perjanjian ini dan/atau perubahannya akan diatur kemudian dengan persetujuan tertulis kedua pihak yang akan dituangkan dalam bentuk Amandemen yang merupakan bagian yang mengikat dan tidak terpisahkan dari Perjanjian ini;</li>
        <li>Apabila sebagian dari ketentuan-ketentuan dalam Perjanjian ini bertentangan dengan peraturan perundang-undangan yang berlaku atau tidak dapat dilaksanakan karena ketentuan hukum, maka hal ini tidak mempengaruhi keabsahan dan pelaksanaan dari ketentuan-ketentuan lain dalam Perjanjian ini.</li>
    </ol>

    <!-- TTD -->
    <p>Perjanjian ini ditandatangani dan dibuat rangkap 2 (dua) masing-masing mempunyai kekuatan hukum yang sama dan ditandatangani oleh Para Pihak pada hari, tanggal, bulan dan tahun sebagaimana tersebut pada pembukaan.</p>
    <table style="width: 100%;margin-top:80px;">
        <tr>
            <td style="width:65%;">
                <p style="font-weight:bold;">Pihak Pertama</p>
            </td>
            <td style="width:35%;">
                <p style="font-weight:bold;">Pihak Kedua</p>
            </td>
        </tr>
        <tr >
            <td style="width:65%;padding-top:100px;">
                <p>Ignasius Seto Lareno</p>
            </td>
            <td style="width:35%;padding-top:100px">
                <p style="padding-bottom:5px">{{isset($data->full_name) && $data->full_name != null ? $data->full_name : '-'}}</p>
                <!-- <p>Chief People and Academic</p> -->
            </td>
        </tr>
        <tr>
            <td>
                <p>Chief People and Academic</p>
            </td>
        </tr>
    </table>

    <div style="page-break-before: always;">
        <p>SCHEDULE 1</p>
        <h4 style="font-weight:bold;">JOB SCOPE & DELIVERABLES</h4>

        <!-- <ol style="margin-top:50px;">
            <li>Menerapkan Testing menggunakan Unit Testing JUnit</li>
            <li>Implementasi Black Box Testing</li>
        </ol> -->
        <div class="mt-3">
            {!! isset($data->deliverables) && $data->deliverables ? $data->deliverables : '-' !!}
        </div>
    </div>
    </div>
    @endif
</body>
</html>