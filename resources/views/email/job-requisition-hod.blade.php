@extends('email.template')

@section('body')
<h3 style="line-height:20px;margin:0px !important">Hi, {{ ucwords($data['r']['name']) }}!</h3><br>

<p style="font-size:14px;line-height:20px;margin:0px !important">The HR Team from {{ ucwords($data['s']['employer_name']) }} has received requests for candidates to fill {{ ucwords($data['vacancy_name']) }}</p><br>

{{-- <p style="font-size:14px;line-height:20px;margin:0px !important">The requirements and job descriptions for these positions can be seen in this following link <a href="{{ $data['url'] }}">requisition</a></p><br> --}}
<p style="font-size:14px;line-height:20px;margin:0px !important">The requirements and job descriptions for these positions can be seen in this following link requisition</p><br>

<p style="font-size:14px;line-height:20px;margin:0px !important">To approve the recruitment process, Please click the link below</p><br>

<div style="text-align:center;margin-bottom: 20px;">
    <a href="{{ $data['url'] }}" target="_blank" class="v-button" style="box-sizing: border-box;display: inline-block;font-family:arial,helvetica,sans-serif;text-decoration: none;-webkit-text-size-adjust: none;text-align: center;color: #FFFFFF; background-color: #050774; border-radius: 4px;-webkit-border-radius: 4px; -moz-border-radius: 4px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;">
        <span style="display:block;padding:10px 40px;line-height:120%;">
            <span style="font-size: 14px; line-height: 16.8px;">
                Approve
            </span>
        </span>
    </a>
</div>



@endsection
