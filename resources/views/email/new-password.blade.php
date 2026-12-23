@extends('email.template')

@section('body')
<h3 style="line-height:20px;margin:0px !important">Hi, {{ $data['r']['name'] }}!</h3><br>

<p style="font-size:14px;line-height:20px;margin:0px !important">We have received your request to reset your Jobseeker’s account password.</p>
<p style="font-size:14px;line-height:20px;margin:0px !important">Please click the link below to change your password:</p><br>

<div style="text-align:center;margin-bottom: 20px;">
    <a href="{{ $data['url'] }}" target="_blank" class="v-button" style="box-sizing: border-box;display: inline-block;font-family:arial,helvetica,sans-serif;text-decoration: none;-webkit-text-size-adjust: none;text-align: center;color: #FFFFFF; background-color: #050774; border-radius: 4px;-webkit-border-radius: 4px; -moz-border-radius: 4px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;">
        <span style="display:block;padding:10px 40px;line-height:120%;">
            <span style="font-size: 14px; line-height: 16.8px;">
                Reset Password
            </span>
        </span>
    </a>
</div>

<p style="font-size:12px;line-height:20px;margin:0px !important">If you feel that you did not request a password reset, please contact our support at info@jobseeker.company</p><br>



@endsection

