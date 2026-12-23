@extends('email.template')

@section('body')
<p style="font-size:14px;line-height:20px;margin:0px !important">{!! json_decode($data['content']) !!}</p>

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


@if (isset($data['url']))
    @if ($data['url'])
        <div style="text-align:center;margin-bottom: 20px;">
            <a href="{{ $data['url'] }}" target="_blank" class="v-button" style="box-sizing: border-box;display: inline-block;font-family:arial,helvetica,sans-serif;text-decoration: none;-webkit-text-size-adjust: none;text-align: center;color: #FFFFFF; background-color: #050774; border-radius: 4px;-webkit-border-radius: 4px; -moz-border-radius: 4px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;">
                <span style="display:block;padding:10px 40px;line-height:120%;">
                    <span style="font-size: 14px; line-height: 16.8px;">
                        {{ $data['btn_url'] }}
                    </span>
                </span>
            </a>
        </div>
    @endif
@endif

@endsection
