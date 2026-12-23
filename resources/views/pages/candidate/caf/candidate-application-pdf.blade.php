<!DOCTYPE html>
<html lang="en">
<head>
    {{-- <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tinos&display=swap" rel="stylesheet"> --}}
    <style>
        @page :first {margin-top: 0;footer: html_MyCustomFooter;}
        @page {margin-top: 100px;footer: html_MyCustomFooter;font-family:'Segoeui-Regular',Arial,sans-serif !important;}

        *, body{
            font-family:'Segoeui-Regular',Arial,sans-serif !important;
            width: 100%;
            /* background: white; */
        }
        .new-page {
            display: block;
            clear: both;
            page-break-after: always;
        }

        .column {
            float: left;
            width: 50%;
        }

        /* Clear floats after the columns */
        .row:after {
            content: "";
            display: table;
            clear: both;
        }

        .fw-normal{
            font-weight: normal !important;
        }
        .text-center{
            text-align: center;
        }
        .m-1{
            margin: 1px 0 !important;
        }

        .font-12{
            font-size: 12px !important;
        }
        
        .page-one{
            border: 0.8px solid black;
            /* border-left: 1px solid black;
            border-right: 1px solid black;
            border-top: 1px solid black; */
            /* border-bottom:1px solid black; */
            margin-top: 30px;
            height: auto;
        }

        .page-two{
            border-left: 1px solid black;
            border-right: 1px solid black;
            border-top: 1px solid black;
            /* margin-top: 30px; */
        }

        .px-4{
            padding: 0 6px;
        }

        .p-7-4{
            padding:7px 4px;
        }

        .p-fam-details{
            padding:7px  4px 0 4px;
        }

        .p-4{
            padding: 6px
        }

        .bg-gray{
            background: rgb(189, 187, 187);
            width: 100%;
        }

        .bg-gray-second{
            background: rgb(235, 235, 235);
            width: 100%;
        }

        .title{
            border-top: 0.5px solid black;
            /* border-bottom:1px solid black; */
        }

        .table th, .table td {
            border: 0.5px solid black; 
            /* border-left: 0.5px solid black; 
            border-right: 0.5px solid black;  */
            border-collapse: collapse;
        }

        .table th{
            padding: 5px 2px;
            font-weight: normal
        }

        .table{
        width: 100% !important;
        border-collapse: collapse;
        /* border-bottom: 1px solid black; 
        border-left: 1px solid black;  */
        }

        .family-details, .educ-bg, .training-bg, .skill-bg, .employment-bg, .social-content, .ref-content{
            margin-top:25px;
        }

        .job-desc{
            padding: 5px 0;   
        }

       .w-100{
            width: 100% !important;
        }

        .draw-position{
            border-top: 0.5px solid black; 
            border-bottom: 0.5px solid black; 
            width: 100%;
        }

        .translate-content{
            width: 100%;
            border-bottom: 0.5px solid black; 
        }

        .sign{
            text-align: end;
            position: relative;
            float: right;
            /* padding-left: 300px;  */
        }

    </style>
</head>
<body>
    <htmlpagefooter name="MyCustomFooter">
        <div style="width:100%;height:100px;border-top: 5px solid  #0000;" class="text-center font-12">
            <p class="m-1" style="padding-top:25px">PT Aplikasi Pekerja Indonesia</p>
            <p class="m-1">AD Premier Office Park, 9th Floor Jl. TB Simatupang No.5, Ragunan, Pasar Minggu</p>
            <p class="m-1" style="padding-bottom:25px">South Jakarta City, Jakarta 12550</p>
        </div>
    </htmlpagefooter>
    
    <div>
        <div  style="padding-top:15px;border-bottom: 4px solid #686868;" class="row">
            <div  class="column">
                <img style="width:180px;height:auto; padding-top:10px; "src="{{public_path('/media/jobseeker-company.png')}}" />
            </div>
            
            <div class="column" style="padding-top:25px;margin-left:120px;">
                <h3 class="fw-normal title-doc">CANDIDATE APPLICATION FORM</h3>
            </div>
            
        </div>
        <div style="border-bottom: 1px solid  #686868;width:100%;padding-top:2px;"></div>
    
        <div class="page-one font-12">
            <div class="content">
                <p class=" px-4">( Please read the terms & conditions applied to the application carefully before filling this form ) </p>
                <p class="m-1  px-4">Job Applied <span class="px-4">&nbsp;&nbsp;{{isset($data->job_applied) ? $data->job_applied : '-'}}</span></p>
                <div class=" px-4" style="float:left;width:50%;">RC’s Names <span>&nbsp;&nbsp;{{isset($data->rc_name) ? $data->rc_name : '-'}}</span></div>
                <div style="width:40%;">Referred by ( if any ) <span>&nbsp;&nbsp;{{isset($data->referred_by) ? $data->referred_by : '-'}}</span></div>
                {{-- <p style="margin-top:0 !important">
                    <span>RC’s Names...............................</span>
                    <span>Referred by ( if any ).......................</span>
                </p> --}}
            </div>
           
            <div class="content-personal-details">
                <h4 class="fw-normal bg-gray p-7-4 title">PERSONAL DETAILS</h4>
                <table class="font-12">
                    <tbody>
                        <tr>
                           
                            <td>Full Name</td>
                            <td>:</td>
                            <td colspan="4">{{isset($data->full_name) ? $data->full_name : "-"}}</td>
    
                    
                            <td>Gender &nbsp;: &nbsp;&nbsp;{{isset($data->gender) ? $data->gender : "-"}}</td>
                       <tr>
    
                        <tr>
                            <td>Place & Date of Birth</td>
                            <td>:</td>
                            <td>{{isset($data->pob) && $data->pob != null ? $data->pob : " "}} {{ isset ($data->dob) && $data->dob != '0000-00-00' ?  Carbon\Carbon::parse($data->dob)->format('d M Y') : "-"}}</td> 
    
                            <td colspan="5"></td>
    
                        </tr>
    
                        <tr>
                            <td>Current Address</td>
                            <td>:</td>
                            <td>{{isset($data->home_address) ? $data->home_address : "-"}}</td> 
    
                            <td colspan="5"></td>
                        </tr>
                       
                        <tr>
                           
                            <td>Home / Phone Number</td>
                            <td>:</td>
                            <td colspan="2">{{isset($data->phone) ? $data->phone : "-"}}</td>
    
                        
                            <td >Email Adress</td>
                            <td>:</td>
                            <td colspan="2">{{isset($data->email) ? $data->email : "-"}}</td>
                       <tr>

                        <tr>
                           
                            <td>Ethnic / Race</td>
                            <td>:</td>
                            <td colspan="2">{{isset($data->ethnic_desc) ? $data->ethnic_desc : "-"}}</td>
    
                        
                            <td>Religion</td>
                            <td>:</td>
                            <td colspan="2">{{isset($data->religion_desc_en) ? $data->religion_desc_en : "-"}}</td>
                       <tr>
    
                        <tr>
                            <td>Marital Status</td>
                            <td>:</td>  
                            @if (isset($data->marital_status_eng) && $data->marital_status_eng == 'Married')
                                <td colspan="5">{{$data->marital_status_eng}}, Place / Year : &nbsp;{{$data->married_place}} / {{$data->married_year}} &nbsp;&nbsp;&nbsp;&nbsp; No. of Children: &nbsp;{{$data->num_children}} </td>
                            @else
                                <td colspan="5">{{isset($data->marital_status_eng) ? $data->marital_status_eng : "-"}}</td>
                            @endif
                           
                        <tr>

                        <tr>
                            <td>Driving License</td>
                            <td>:</td>  
                            <td colspan="5">{{isset($data->driving_license) ? $data->driving_license : "-"}}</td>
                        <tr>
    
                        <tr>
                            <td>Owned Vehicle</td>
                            <td>:</td>
                            <td colspan="2">{{isset($data->owned_vehicle) == 0 ? 'No' : 'Yes'}}</td>
    
                        
                            <td>Type Vehicle</td>
                            <td>:</td>
                            <td colspan="2">{{isset($data->type_vehicle) ? $data->type_vehicle : "-"}}</td>
                        <tr>
    
                        <tr>

                            @php
                            if (isset($data->residential_status)) {
                                if ($data->residential_status == 0) {
                                    $residen_status = 'Rent';
                                }elseif ($data->residential_status == 1) {
                                    $residen_status = 'Owner';
                                }else{
                                    $residen_status = 'Living with family';
                                }
                            }else{
                                $residen_status = '-';
                            }
                            @endphp

                            <td>Residential Status</td>
                            <td>:</td>  
                            <td colspan="5">{{$residen_status}}</td>
                        <tr>
    
                        <tr>
                            <td>Heavy Illness</td>
                            <td>:</td>
                            <td colspan="2">{{isset($data->illness) == 0 ? 'Ever' : 'Never'}}</td>
    
                        
                            <td>If ever, please specify </td>
                            <td>:</td>
                            <td colspan="2">{{isset($data->illness_specify)? $data->illness_specify : "-"}}</td>
                        <tr>
    
                        
                        <tr>
                            <td>Heavy Accident Record</td>
                            <td>:</td>
                            <td colspan="2">{{isset($data->accident) == 0 ? 'Ever' : 'Never'}}</td>
    
                        
                            <td>If ever, Month & Year </td>
                            <td>:</td>
                            <td colspan="2">{{isset($data->accident) == 0 && isset(($data->accident_month_year)) ? ($data->accident_month_year) : '-'}}</td>
                        <tr>
    
                        <tr>
                            <td>Smooking</td>
                            <td>:</td>  
                            <td colspan="5">{{isset($data->smoking) == 0 ? 'No' : 'Yes'}}</td>
                        <tr>
    
                    </tbody>
                </table>
            </div>
    
            <div class="family-details">
                <h4 class="fw-normal bg-gray p-7-4 title" style="margin:0 !important;">FAMILY DETAILS ( Please list your family member )</h4>     
                <table class="font-12 table">
                    <thead>
                        <tr class="bg-gray-second">
                            <th width="25%">Name</th>
                            <th width="5%">M/F</th>
                            <th width="15%">Place & date of birth </th>
                            <th width="15%">Education</th>
                            <th width="28%">Occupation / Company</th>
                            <th width="12%">Relationship</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($data->family) && !empty($data->family))
                            @foreach ($data->family as $value)

                            @if ($value->gender == 'Male')
                                {{$gender = 'M'}}
                            @elseif($value->gender == 'Female')
                                {{$gender = 'F'}}
                            @else
                            {{$gender = '-'}}
                            @endif

                                <tr>
                                    <td class="p-4">{{isset($value->name) ? $value->name : '-'}}</td>
                                    <td class="text-center">{{isset($value->gender) ? $gender : '-'}}</td>
                                    <td class="p-4">{{isset($value->pob) ? $value->pob : "-"}}, {{$value->dob ? Carbon\Carbon::parse($value->dob)->format('d M Y') : '-'}}</td>
                                    <td class="p-4">{{isset($value->educ_desc_en) ? $value->educ_desc_en : '-'}}</td>
                                    <td class="p-4">{{isset($value->occupation) ? $value->occupation : "-"}} / {{$value->company ? $value->company : "-"}}</td>
                                    <td class="p-4">{{isset($value->relationship_desc) ? $value->relationship_desc : "-"}}</td>
                                </tr>
                            @endforeach
                        @elseif(isset($data->family) && empty($data->family))
                            <tr>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                            </tr>
                        @endif
                       
                    </tbody>
                </table>
            </div>

           
            <div class="educ-bg">
                <h4 class="fw-normal bg-gray p-7-4 title" style="margin:0 !important;">EDUCATION BACKGROUND </h4>     
                <table class="font-12 table">
                    <thead>
                        <tr class="bg-gray-second">
                            <th width="20%">Level of Qualification</th>
                            <th width="15%">School Name</th>
                            <th width="15%">Major </th>
                            <th width="15%">Place</th>
                            <th width="15%">Period </th>
                            <th width="10%">Graduated Level</th>
                            <th width="10%">GPA / Grade</th>
                        </tr>
                    </thead>
                    <tbody>

                        @if (isset($data->education) && !empty($data->education) )
                    
                            @foreach ($data->education as $value)

                            @if ($value->start_year != '0000-00-00')
                                {{$period = Carbon\Carbon::parse($value->start_year)->format('M Y').' - '.Carbon\Carbon::parse($value->end_year)->format('M Y')}}
                            @elseif($value->start_year == '0000-00-00' && $value->end_year == '0000-00-00')
                                {{$period = '-'}}
                            @elseif($value->end_year == '0000-00-00')
                                {{$period = Carbon\Carbon::parse($value->start_year)->format('M Y').' - now'}} 
                            @else
                                {{$period = '-'}}
                            @endif
                                
                                <tr>
                                    <td class="p-4">{{$value->educ_desc_en ? $value->educ_desc_en : '-'}}</td>
                                    <td class="p-4">{{$value->institution_name ? $value->institution_name : '-'}}</td>
                                    <td class="p-4">{{$value->major ? $value->major : '-'}}</td>
                                    <td class="p-4">{{$value->address ? $value->address : '-'}}</td>
                                    <td class="p-4">{{$period}}</td> 
                                    <td class="p-4">{{$value->graduated_level ? $value->graduated_level : '-'}}</td>
                                    <td class="p-4">{{$value->gpa ? $value->gpa : '-'}}</td>
                                </tr>
                            @endforeach
                        @elseif(isset($data->education) && empty($data->education))
                            <tr>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                            </tr>
                        @endif
                        
                    </tbody>
                </table>
            </div>

            <div class="training-bg">
                <h4 class="fw-normal bg-gray p-7-4 title" style="margin:0 !important;">TRAINING / COURSES</h4>     
                <table class="font-12 table">
                    <thead>
                        <tr class="bg-gray-second">
                            <th width="10%">No</th>
                            <th width="30%">Name of Courses / Training</th>
                            <th>Held by</th>
                            <th>Place</th>
                            <th>Period </th>
                            <th width="20%">Certificate Any/ None</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($data->course) && !empty($data->course))

                            @foreach ($data->course as $key => $value)
                            @if ($value->start_year != '0000-00-00')
                                {{$period = Carbon\Carbon::parse($value->start_year)->format('M Y').' - '.Carbon\Carbon::parse($value->end_year)->format('M Y')}}
                            @elseif($value->start_year == '0000-00-00' && $value->end_year == '0000-00-00')
                                {{$period = '-'}}
                            @elseif($value->end_year == '0000-00-00')
                                {{$period = Carbon\Carbon::parse($value->start_year)->format('M Y').' - now'}} 
                            @else
                                {{$period = '-'}}
                            @endif

                                <tr>
                                    <td class="p-4">{{++$key}}</td>
                                    <td class="p-4">{{$value->topic ? $value->topic : '-'}}</td>
                                    <td class="p-4">{{$value->organized_by ? $value->organized_by : '-'}}</td>
                                    <td class="p-4">{{$value->location ? $value->location : '-'}}</td>
                                    <td class="p-4">{{$period}}</td>
                                    <td class="p-4">{{$value->certificate ? $value->certificate : '-'}}</td>
                                </tr>
                            @endforeach
                        @elseif(isset($data->course) && empty($data->course))
                        <tr>
                            <td class="p-4">-</td>
                            <td class="p-4">-</td>
                            <td class="p-4">-</td>
                            <td class="p-4">-</td>
                            <td class="p-4">-</td>
                            <td class="p-4">-</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="skill-bg">
                <h4 class="fw-normal bg-gray p-7-4 title" style="margin:0 !important;">SKILLS</h4>     
                <table class="font-12 table">
                    <thead>
                        <tr class="bg-gray-second">
                            <th rowspan="2" width="10%">No</th>
                            <th colspan="2">Category Of Skill</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="p-4 text-center">Foreign Language</td>
                            {{-- <td class="p-4 text-center">Computer / Application Software</td> --}}
                            <td class="p-4 text-center">(Other Skills ( If any )</td>
                        </tr>
                        @if (isset($data->language) && !empty($data->languag))
                            @foreach ($data->language as $key => $value)
                                @if (count($data->language) > 0)
                                    {{$loop = $key}}
                                @else
                                    {{$loop = '-'}}
                                @endif

                                <tr>
                                    <td class="p-4">{{++$loop}}</td>
                                    {{-- <td class="p-4"></td> --}}
                                    <td class="p-4">{{$value->language_desc ? $value->language_desc : '-'}}</td>
                                    <td class="p-4">{{isset($data->skill[$key]) ? $data->skill[$key]->skill : '' }}</td>
                                </tr>
                            @endforeach
                        @elseif(isset($data->language) && empty($data->languag))
                        <tr>
                            <td class="p-4">-</td>
                            <td class="p-4">-</td>
                            <td class="p-4">-</td>
                        </tr>
                        @endif
                       
                    </tbody>
                </table>
            </div>

            @if (isset($data->experience) && !empty($data->experience))
                @foreach ($data->experience as $key => $value)
                    <div class="employment-bg">
                        <h4 class="fw-normal bg-gray p-7-4 title" style="margin:0 !important;">EMPLOYMENT HISTORY ( Last Three Companies )</h4>     
                        <table class="font-12 table">
                            <thead>
                                <tr class="bg-gray-second">
                                    <th width="15%">Company Name</th>
                                    <th width="12%">Line of Business</th>
                                    <th width="12%">Position</th>
                                    <th width="18%">Period</th>
                                    <th width="15%">Monthly Remuneration</th>
                                    <th width="28%">Adress & Telephone :</th>

                                </tr>
                            </thead>
                            <tbody>
                                {{-- <tr>
                                    <td class="p-4 text-center">Nett</td>
                                    <td class="p-4 text-center">Gross</td>
                                </tr> --}}
                            
                                @if ($value->start_year != '0000-00-00')
                                    {{$period = Carbon\Carbon::parse($value->start_year)->format('M Y').' - '.Carbon\Carbon::parse($value->end_year)->format('M Y')}}
                                @elseif($value->start_year == '0000-00-00' && $value->end_year == '0000-00-00')
                                    {{$period = '-'}}
                                @elseif($value->end_year == '0000-00-00')
                                    {{$period = Carbon\Carbon::parse($value->start_year)->format('M Y').' - now'}} 
                                @else
                                    {{$period = '-'}}
                                @endif

                                <tr>
                                    <td class="p-4">{{$value->company_name ? $value->company_name : '-'}}</td>
                                    <td class="p-4">{{$value->business_line ? $value->business_line : '-'}} </td>
                                    <td class="p-4">{{$value->position ? $value->position : "-"}}</td>
                                    <td class="p-4">{{$period}}</td>
                                    <td class="p-4">Rp.{{$value->last_drawn_salary ? number_format($value->last_drawn_salary, 0, ",", ".") : '-'}}</td>
                                    <td class="p-4">{{$value->company_address ? $value->company_address : "-"}} & {{$value->phone ? $value->phone :"-"}}</td>
                                </tr>
                            </tbody>
                        </table>


                        <div class="job-desc font-12 w-100" style="background-color:white;">
                            <p class="px-4" style="text-align: justify;" >Job Description & Responsibility :</p>
                            <p style="margin: 1px 0!important;" class="px-4" style="text-align: justify;" >{{$value->job_desc ? $value->job_desc : "-" }}</p>
                        </div>  
            
                        <div class="resign-reason font-12 w-100" style="background-color:white;">
                            <p class="px-4" style="text-align: justify;">Resignation Reason :</p>
                            <p style="margin: 1px 0!important;" class="px-4" style="text-align: justify;">{{$value->reason_for_leaving ? $value->reason_for_leaving : "-"}}</p>
                        </div>
                    </div>
                @endforeach
            @elseif (isset($data->experience) && empty($data->experience))
                <div class="employment-bg">
                    <h4 class="fw-normal bg-gray p-7-4 title" style="margin:0 !important;">EMPLOYMENT HISTORY ( Last Three Companies )</h4>     
                    <table class="font-12 table">
                        <thead>
                            <tr class="bg-gray-second">
                                <th width="15%">Company Name</th>
                                <th width="12%">Line of Business</th>
                                <th width="12%">Position</th>
                                <th width="18%">Period</th>
                                <th width="15%">Monthly Remuneration</th>
                                <th width="28%">Adress & Telephone :</th>

                            </tr>
                        </thead>
                        <tbody>
    
                            <tr>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                            </tr>
                        </tbody>
                    </table>


                    <div class="job-desc font-12 w-100" style="background-color:white;">
                        <p class="px-4" style="text-align: justify;" >Job Description & Responsibility :</p>
                        <p style="margin: 1px 0!important;" class="px-4" style="text-align: justify;" >-</p>
                    </div>  
        
                    <div class="resign-reason font-12 w-100" style="background-color:white;">
                        <p class="px-4" style="text-align: justify;">Resignation Reason :</p>
                        <p style="margin: 1px 0!important;" class="px-4" style="text-align: justify;">-</p>
                    </div>
                </div>
            @endif


            {{-- <div class="draw-position w-100">
                <p class="p-4" style="text-align: justify;">Draw your position in the organization structure of the last company where you worked at : </p>
                <p class="px-4" style="text-align: justify;">dsfsfsfsd</p>
            </div> --}}

            <div class="translate-content w-100">
                <p style="margin-bottom:10px" class="px-4">Translate to the next paragraph into English !</p>

                <p class="px-4" style="text-align: justify;">
                    Salah satu perbedaan keputusan yang dibuat oleh orang gagal dengan keputusan yang dibuat orang sukses adalah asal
                    dari keputusan itu sendiri. Orang gagal membuat keputusan hanya dari mulut saja. Mereka hanya mengatakan akan begini
                    dan begitu. Mereka tidak pernah serius dengan apa yang menjadi keputusan mereka. Keputusan seperti itu hanyalah
                    angin yang numpang lewat. Sedangkan orang sukses membuat keputusan dari hati. Mereka membuat keputusan dari
                    sikap dan komitmen. Mereka bukan hanya memutuskan dari mulut saja. Keputusan yang mereka buat diubah menjadi
                    tindakan untuk mewujudkannya. Keputusan seperti itulah yang benar – benar memiliki kekuatan yang dahsyat untuk
                    mengubah hidup mereka.
                </p>

                <div>
                    <p class="px-4" style="text-align: justify">{{isset($data->english_test) ? $data->english_test : "-"}}</p>
                </div>
            </div>

            <div class="content-benefit">
                <table class="font-12" style="width:100%;padding:5px;">
                    <tbody>
                        <tr>
                            <td>Minimum expected salary / month ( Rupiah )</td>
                            <td>:</td>
                            <td colspan="2">Rp.{{isset($data->expected_salary) && $data->expected_salary ? number_format($data->expected_salary, 0, ",", ".") : "-"}}</td>
                        </tr>
                        <tr>
                            <td>Willing to be stationed outside Jabodetabek </td>
                            <td>:</td>
                            <td width="10%">{{isset($data->outside_jabodetabek) == 0 ? 'No' : 'Yes'}}</td>
                            <td>Except : &nbsp;&nbsp;&nbsp; {{isset($data->outside_jabodetabek_except) ? $data->outside_jabodetabek_except : "-"}} </td>
                        </tr>
                        <tr>
                            <td>Willing to be Placed in the position other than above mentioned</td>
                            <td>:</td>
                            <td>{{isset($data->placed_position) == 0 ? 'No' : 'Yes'}}</td>
                        </tr>

                        <tr>
                            <td>Willing to take contract / temporary job </td>
                            <td>:</td>
                            <td>{{isset($data->contract_job) == 0 ? 'No' : 'Yes'}}</td>
                            <td>Available to Join&nbsp; {{isset($data->available_join) ? $data->available_join : "-"}} days from notice</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="social-content w-100">
                <h4 class="fw-normal bg-gray p-7-4 title" style="margin:0 !important;">SOCIAL AND OTHER ACTIVITIES</h4>     
                <table class="font-12 table">
                    <thead>
                        <tr class="bg-gray-second">
                            <th width="10%">No</th>
                            <th>Organization</th>
                            <th>Position</th>
                            <th>Period</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($data->organization) && !empty($data->organization))
 
                            @foreach ($data->organization as $key => $value)
                            
                            @if ($value->start_year != '0000-00-00')
                                {{$period = Carbon\Carbon::parse($value->start_year)->format('M Y').' - '.Carbon\Carbon::parse($value->end_year)->format('M Y')}}
                            @elseif($value->start_year == '0000-00-00' && $value->end_year == '0000-00-00')
                                {{$period = '-'}}
                            @elseif($value->end_year == '0000-00-00')
                                {{$period = Carbon\Carbon::parse($value->start_year)->format('M Y').' - now'}} 
                            @else
                                {{$period = '-'}}
                            @endif
                                <tr>
                                    <td class="p-4">{{count($data->organization) > 0 ? ++$key : ' '}}</td>
                                    <td class="p-4">{{$value->org_name ? $value->org_name : '-'}}</td>
                                    <td class="p-4">{{$value->org_member ? $value->org_member : '-'}}</td>
                                    <td class="p-4">{{$period}}</td>
                                </tr>
                            @endforeach 
                        @elseif(isset($data->organization) && empty($data->organization))
                            <tr>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                            </tr>
                        @endif 

                    </tbody>
                </table>

                <table class="font-12" style="margin-top:15px;width:35%;">
                    <tbody>
                        <tr>
                            <td>Activities in the spare time</td>
                            <td>:</td>
                            <td>{{isset($data->activity_spare_time) ? $data->activity_spare_time : '-'}}</td>
                        </tr>

                        <tr>
                            <td>Name of Online Media,
                                Newspapers, Magazine
                                Or Book you read </td>
                            <td>:</td>
                            <td>{{isset($data->media_or_book )? $data->media_or_book : '-'}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="ref-content w-100">
                <h4 class="fw-normal bg-gray p-7-4 title" style="margin:0 !important;">REFERENCES</h4>     
                <table class="font-12 table">
                    <thead>
                        <tr class="bg-gray-second">
                            <th width="20%">Name</th>
                            <th width="20%">Company</th>
                            <th width="20%">Position</th>
                            <th width="20%">Address & Phone</th>
                            <th width="20%">Relationship</th>
                        </tr>
                    </thead>
                    <tbody>

                        @if (isset($data->reference ) && !empty($data->reference ))
                            @foreach ($data->reference as $value)
                                <tr>
                                    <td class="p-4">{{$value->ref_name ? $value->ref_name : '-'}}</td>
                                    <td class="p-4">{{$value->company ? $value->company : '-'}}</td>
                                    <td class="p-4">{{$value->position ? $value->position : '-'}}</td>
                                    <td class="p-4">{{$value->address ? $value->address : '-'}} & {{$value->phone ? $value->phone : '-'}}</td>
                                    <td class="p-4">{{$value->relation ? $value->relation : '-'}}</td>
                                </tr>
                            @endforeach
                        @elseif (isset($data->reference ) && empty($data->reference ))
                            <tr>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                                <td class="p-4">-</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="end-caf font-12 w-100">   
                <p class="px-4" style="text-align: justify">I declare that all information given here is true and correct. I understand that any misrepresentation or mission of fact will
                    be sufficient cause for cancellation of consideration for employment or dismissal from the Company’s service if I have
                    been employed.</p>   
                
                    <div class="text-center">
                        <p style="float: left;width:65%;"></p>
                        <div style="float: left;">
                            <div> I declare that all information given is true</div>
                            <div style="margin-bottom: 80px">Jakarta, {{isset($data->modified) ? Carbon\Carbon::parse($data->modified)->format('d F') : '-'}},  20{{isset($data->modified) ? date('y', strtotime($data->modified)) : '-'}}</div>
                            
                            <div class="text-center">
                                <p> Signed, </p>
                            </div>
                        </div>
                    </div>
                    
            </div>
        </div>
    </div>
</body>
</html>