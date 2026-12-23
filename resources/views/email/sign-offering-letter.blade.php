@extends('email.template')

@section('body')
<h3 style="line-height:20px;margin:0px !important">Hi, {{ ucwords($data['r']['candidate_name']) }}!</h3><br>

{{-- <p style="font-size:14px;line-height:20px;margin:0px !important">Congratulations! After going through all the stages in our recruitment process, finally we want to offer you the job as {{ ucwords($data['vacancy_name']) }} in {{ ucwords($data['employer_name']) }}.</p><br> --}}

<p style="font-size:14px;line-height:20px;margin:0px !important">Congratulations! After going through all the stages in our recruitment process, finally we want to offer you in {{ ucwords($data['s']['employer_name']) }}.</p><br>

<p style="font-size:14px;line-height:20px;margin:0px !important">Please complete this following <a href="{{$data['url_attachment']}}">Attachment</a></p><br>

<p style="font-size:14px;line-height:20px;margin:0px !important">You can check the offering letter by clicking the link below or contact {{ ucwords($data['s']['pic']) }} if you have any questions.</p><br>

<div style="text-align:center;margin-bottom: 20px;">
    <a href="{{ $data['url'] }}" target="_blank" class="v-button" style="box-sizing: border-box;display: inline-block;font-family:arial,helvetica,sans-serif;text-decoration: none;-webkit-text-size-adjust: none;text-align: center;color: #FFFFFF; background-color: #050774; border-radius: 4px;-webkit-border-radius: 4px; -moz-border-radius: 4px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;">
        <span style="display:block;padding:10px 40px;line-height:120%;">
            <span style="font-size: 14px; line-height: 16.8px;">
                Check Offering Letter
            </span>
        </span>
    </a>
</div>



@endsection

