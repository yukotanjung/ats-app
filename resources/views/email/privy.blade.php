@extends('email.template')

@section('body')
<h3 style="line-height:20px;margin:0px !important">Hi, {{ $data['r']['name'] }}!</h3><br>

<p style="font-size:14px;line-height:20px;margin:0px !important">On behalf of {{ $data['s']['employer_name'] }}, I thank you for responding to our invitation regarding an employment opportunity.</p><br>
<p style="font-size:14px;line-height:20px;margin:0px !important">We certainly appreciate your interest in our company and I am delighted to welcome you to our company.</p><br>
<p style="font-size:14px;line-height:20px;margin:0px !important">As part of your journey with {{ $data['s']['employer_name'] }}, we already invite your Privy Id account to sign your working contract to initiate your Onboarding to the company.</p><br><br>
<p style="font-size:14px;line-height:20px;margin:0px !important">Make sure to sign it as quickly as possible</p><br><br><br>
<p style="font-size:14px;line-height:20px;margin:0px !important">Human Capital Department</p><br>



@endsection
