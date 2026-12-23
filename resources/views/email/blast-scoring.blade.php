@extends('email.template')

@section('body')
<h3 style="line-height:20px;margin:0px !important">Hi, {{ ucwords($data['user']) }}!</h3><br>

<p style="font-size:14px;line-height:20px;margin:0px !important">You have been invited to interview <b>{{ ucwords($data['full_name']) }}</b> for <b>{{ ucwords($data['vacancy_name']) }}</b> position.</p><br>

<p style="font-size:14px;line-height:20px;margin:0px !important">You can find the candidate profile below to fill this candidate's score card.</p><br>

<div style="text-align:center;margin-bottom: 20px;">
    <a href="{{ $data['url'] }}" target="_blank" class="v-button" style="box-sizing: border-box;display: inline-block;font-family:arial,helvetica,sans-serif;text-decoration: none;-webkit-text-size-adjust: none;text-align: center;color: #FFFFFF; background-color: #050774; border-radius: 4px;-webkit-border-radius: 4px; -moz-border-radius: 4px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;">
        <span style="display:block;padding:10px 40px;line-height:120%;">
            <span style="font-size: 14px; line-height: 16.8px;">
                Candidate Profile
            </span>
        </span>
    </a>
</div>

@endsection

