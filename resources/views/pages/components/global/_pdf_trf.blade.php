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
        /* @page :first {margin-top: 0;footer: html_MyCustomFooter;}
        @page {margin-top: 100px;footer: html_MyCustomFooter;} */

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

    </style>
</head>
<body>
    <div style="width: 100%;">
        <div>
            <div style="padding-left:25px;padding-bottom:5px;border-bottom: 1.5px solid #646464;">
                <h1>{{isset($data->name) && $data->name != null ? $data->name : "-"}}</h1>
                <h5>{{isset($data->created_date) && $data->created_date != null ? date('F Y', strtotime($data->created_date)) : "-"}}</h5>
            </div>
            <table style="margin-top:20px;">
                <tbody>
                    <tr>
                        <td style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Submission Date</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->created_date) && $data->created_date != null ? date('F d, Y H:i A', strtotime($data->created_date)) :'-'}}</td>
                    </tr>
                    @foreach($data->user_approval as $index => $value)
                        <tr>
                            <td style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                                <p style="color:#646464;">Name of Hiring Manager {{$index + 1}}</p>
                            </td>
                            <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{$value->approval_name}}</td>
                        </tr>
                        <tr>
                            <td style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                                <p style="color:#646464;">Position of Hiring Manager {{$index + 1}}</p>
                            </td>
                            <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{ $value->approval_position}}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Requestor Name</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->name) && $data->name != null ? $data->name :'-'}}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Requestor Position</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->user_position) && $data->user_position != null ? $data->user_position : '-'}}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Department</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->department_desc) && $data->department_desc != null ? $data->department_desc : '-'}}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Requestor Email</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->email) && $data->email != null ? $data->email : '-' }}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Request Date</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->created_date) && $data->created_date != null ? date('F d, Y', strtotime($data->created_date)) : '-' }}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Requested Position</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->department_desc) && $data->department_desc != null ? $data->department_desc : "-"}}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Product</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->product_name) && $data->product_name  != null ? $data->product_name : "-"}}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Headcount</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->total_vacan) && $data->total_vacan  != null ? $data->total_vacan : "-"}}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Reason</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->reason_request) && $data->reason_request  != null ? $data->reason_request : "-"}}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Employement Type</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->job_type_desc) && $data->job_type_desc  != null ? $data->job_type_desc : "-"}}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Gender Preference</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->gender) && $data->gender  != null ? $data->gender : "-"}}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Age Preference</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">
                            {{isset($data->min_age) && $data->min_age != null ? $data->min_age : ""}}
                            -
                            {{isset($data->max_age) && $data->max_age != null ? $data->max_age : ""}}
                        </td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Placement</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->address_name) && $data->address_name != null ? $data->address_name : "-"}}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Expected Join Date</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->placement_date) && $data->placement_date != null ? date('F Y', strtotime($data->placement_date)) : "-"}}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Please describe personal type of person you are
                            looking for</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->personal_type) && $data->personal_type != null ? $data->personal_type : "-"}}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Please describe model of your team communication</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->team_model) && $data->team_model != null ? $data->team_model : "-"}}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Additional Information</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->other) && $data->other != null ? $data->other : "-"}}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Job Responsibilities</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{!! isset($data->responsibility) && $data->responsibility != null ? str_replace("\r\n","<br>", $data->responsibility) : "-" !!}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Job Requirements</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{!!isset($data->requirement) && $data->requirement != null ? str_replace("\r\n","<br>", $data->requirement) : "-"!!}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">KPI/Metrics</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->kpi) && $data->kpi != null ? $data->kpi : "-"}}</td>
                    </tr>
                    <tr>
                        <td  style="padding-left:30px;padding-top:10px;padding-bottom:10px;width:40%;">
                            <p style="color:#646464;">Benefits</p>
                        </td>
                        <td style="padding-top:10px;padding-bottom:10px;padding-left:10px;width:60%;">{{isset($data->benefit) && $data->benefit != null ? $data->benefit : "-"}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>