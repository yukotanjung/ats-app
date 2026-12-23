@extends('email.template')

@section('body')
<h3 style="line-height:20px;margin:0px !important">Hi, {{ ucwords($data['user']) }}!</h3><br>

<p style="font-size:14px;line-height:20px;margin:0px !important">{{ ucwords($data['vacancy_name']) }} vacancy has been successfully posted.</p><br>

<p style="font-size:14px;line-height:20px;margin:0px !important">Please kindly pay attention to this note: the system will take up to 4 hours to make the adjustment, if you want to make detailed changes to the vacancy.</a></p><br>

<p style="font-size:14px;line-height:20px;margin:0px !important">Click on the link below to view the details of the vacancy you have posted.</p><br>

<div style="text-align:center;margin-bottom: 20px;">
    <a href="{{ $data['url'] }}" target="_blank" class="v-button" style="box-sizing: border-box;display: inline-block;font-family:arial,helvetica,sans-serif;text-decoration: none;-webkit-text-size-adjust: none;text-align: center;color: #FFFFFF; background-color: #050774; border-radius: 4px;-webkit-border-radius: 4px; -moz-border-radius: 4px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;">
        <span style="display:block;padding:10px 40px;line-height:120%;">
            <span style="font-size: 14px; line-height: 16.8px;">
                View Details
            </span>
        </span>
    </a>
</div>



@endsection

