@extends('email.template')

@section('body')
<p style="font-size:14px;line-height:20px;">Dear {!! $data['full_name'] !!},</p><br>

<p style="font-size:14px;line-height:20px;">Selamat pagi/siang/sore/malam.</p>

<p style="font-size:14px;line-height:20px;">Melalui email ini kami mengucapkan terima kasih atas atensi, waktu, dan partisipasi Anda dalam proses rekrutmen di Agrinesia Group.</p>
<p style="font-size:14px;line-height:20px;">Mohon maaf untuk saat ini kami belum dapat melanjutkan proses rekrutmen Anda ke tahap selanjutnya.</p>
<p style="font-size:14px;line-height:20px;">Kami akan menyimpan dokumen yang telah dikirimkan dan apabila terdapat kesempatan baik lainnya, kami akan menghubungi Anda lebih lanjut.</p>
<p style="font-size:14px;line-height:20px;">Sehat dan sukses selalu untuk Anda dan keluarga.</p><br>

<p style="font-size:14px;line-height:20px;">Terima Kasih.</p>
<p style="font-size:14px;line-height:20px;">Salam,</p>
<p style="font-size:14px;line-height:20px;">Agrinesia</p>

@if ($data['attachment'])
    <br><br>
    <p style="font-size:14px;line-height:20px;margin:0px !important">Please find the attachment below</p>

    @foreach ($data['attachment'] as $key => $value)
        <a href="{{ $value }}" target="_blank" class="v-button" style="box-sizing: border-box;display: inline-block;font-family:arial,helvetica,sans-serif;text-decoration: none;-webkit-text-size-adjust: none;text-align: center;color: #FFFFFF; background-color: #050774; border-radius: 4px;-webkit-border-radius: 4px; -moz-border-radius: 4px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none; margin-bottom: 8px;">
            <span style="display:block;padding:10px 40px;line-height:120%;">
                <span style="font-size: 14px; line-height: 16.8px;">
                    Attachment
                </span>
            </span>
        </a>
    @endforeach

@endif

@endsection
