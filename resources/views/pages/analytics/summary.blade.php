<div class="row">
    @include('pages.components.title._title-analytics', [
    'title' => 'Analytics',
    'title_sub' => null,
    'back' => true,
    'breadcrumb' => true
    ])

    {{-- Application Trends --}}
    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white p-12 m-0">
                <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Application Trends</h3>

                <div class="card-toolbar gap-8">
                    <div>
                        <select class="form-control select2 border-radius-select2-8 font-size-content-caption" id="cat-year" data-placeholder="year">
                            <option></option>
                        </select>
                    </div>

                    <div class="mr-3">
                        <select class="form-control select2 border-radius-select2-8 font-size-content-caption" id="cat-month">
                            <option value="01" selected>Jan</option>
                            <option value="02">Feb</option>
                            <option value="03">Mar</option>
                            <option value="04">Apr</option>
                            <option value="05">May</option>
                            <option value="06">Jun</option>
                            <option value="07">Jul</option>
                            <option value="08">Aug</option>
                            <option value="09">Sep</option>
                            <option value="10">Oct</option>
                            <option value="11">Nov</option>
                            <option value="12">Dec</option>
                        </select>
                    </div>

                    <div class="mr-0">
                        <div class="form-control btn-group btn-group-toggle border-0 p-0 m-0" data-toggle="buttons" id="btn-cat-type">
                            <label class="btn border text-color-disabled-contrast font-size-content-caption cat-type">
                                <input type="radio" name="cat_type" value="month" /> Month
                            </label>
                            <label class="btn border text-color-disabled-contrast font-size-content-caption cat-type">
                                <input type="radio" name="cat_type" value="quarter" /> Quarter
                            </label>
                            <label class="btn border text-color-disabled-contrast font-size-content-caption cat-type active">
                                <input type="radio" name="cat_type" value="year" checked="checked" /> Year
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body px-12 pb-12 pt-0 m-0">
                <div class="row m-0 p-0">
                    <div class="col-12 d-flex flex-row justify-content-between mt-0 mb-9 mx-0 p-0">
                        <div class="d-flex flex-column m-0 p-0">
                            <span class="text-color-main-text font-size-paragraphs-text pb-3">Conversion Rate</span>
                            <span class="text-color-secondary-blue-600 font-size-heading-3"><span id="percentage">0</span> %</span>
                        </div>

                        <div class="m-0 p-0">
                            <select class="form-control select2 border-radius-select2-8 font-size-content-caption px-17" id="cat-item">
                                <option value="All">All</option>
                                <option value="Applicants">Applicants</option>
                                <option value="Qualified">Qualified</option>
                                <option value="Offered">Offered</option>
                                <option value="Hired">Hired</option>
                                <option value="Rejected">Rejected</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12 d-flex flex-row mt-0 mb-9 mx-0 p-0">
                        <div class="cat-total-item d-flex flex-root flex-column border border-radius-8 mr-8 py-4 px-3 w-0" data-id="Applicants">
                            <span class="font-size-heading-5 font-weight-boldest pb-2 text-elipsis" id="total_applicants">
                                <div class="ssc-line w-80"></div>
                            </span>
                            <span class="font-size-heading-6 text-elipsis">Applicants</span>
                        </div>
                        <div class="cat-total-item d-flex flex-root flex-column border border-radius-8 mr-8 py-4 px-3 w-0" data-id="Qualified">
                            <span class="font-size-heading-5 font-weight-boldest pb-2 text-elipsis" id="total_qualified">
                                <div class="ssc-line w-80"></div>
                            </span>
                            <span class="font-size-heading-6 text-elipsis">Qualified</span>
                        </div>
                        <div class="cat-total-item d-flex flex-root flex-column border border-radius-8 mr-8 py-4 px-3 w-0" data-id="Offered">
                            <span class="font-size-heading-5 font-weight-boldest pb-2 text-elipsis" id="total_offered">
                                <div class="ssc-line w-80"></div>
                            </span>
                            <span class="font-size-heading-6 text-elipsis">Offered</span>
                        </div>
                        <div class="cat-total-item d-flex flex-root flex-column border border-radius-8 mr-8 py-4 px-3 w-0" data-id="Hired">
                            <span class="font-size-heading-5 font-weight-boldest pb-2 text-elipsis" id="total_hired">
                                <div class="ssc-line w-80"></div>
                            </span>
                            <span class="font-size-heading-6 text-elipsis">Hired</span>
                        </div>
                        <div class="cat-total-item d-flex flex-root flex-column border border-radius-8 py-4 px-3 w-0" data-id="Rejected">
                            <span class="font-size-heading-5 font-weight-boldest pb-2 text-elipsis" id="total_rejected">
                                <div class="ssc-line w-80"></div>
                            </span>
                            <span class="font-size-heading-6 text-elipsis">Rejected</span>
                        </div>
                    </div>

                    <div class="col-12 m-0 p-0">
                        <div id="cat-loading" class="ssc-square border-radius-8 w-100" style="height: 400px;"></div>
                        <div id="chart-application-trends" style="display: none"></div>
                        {{-- <div id="chart-application-trends" style="text-align: -webkit-center;"></div> --}}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- User Activity --}}
    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white p-8 m-0">
                <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">User Activity</h3>
            </div>

            <div class="card-body px-8 pb-8 pt-0 m-0">
                <table class="table border-0" id="table-user-activity">
                    <thead>
                        <tr>
                            <th class="text-color-text-hierarchy-2 font-size-heading-5 text-center">Name</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-5 text-center">Post Job</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-5 text-center">Hired</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-5 text-center">Rejected</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-5 text-center">Interviewed</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-5 text-center">Locked</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-5 text-center">Blacklisted</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>

            </div>
        </div>
    </div>

    {{-- Number of Hired --}}
    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white p-12 m-0">
                <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Number of Hired</h3>

                <div class="card-toolbar gap-8">
                    <div>
                        <select class="form-control select2 border-radius-select2-8 font-size-content-caption" id="cnh-year" data-placeholder="year">
                            <option></option>
                        </select>
                    </div>

                    <div class="mr-3">
                        <select class="form-control select2 border-radius-select2-8 font-size-content-caption" id="cnh-month" style="display: none;">
                            <option value="01" selected>Jan</option>
                            <option value="02">Feb</option>
                            <option value="03">Mar</option>
                            <option value="04">Apr</option>
                            <option value="05">May</option>
                            <option value="06">Jun</option>
                            <option value="07">Jul</option>
                            <option value="08">Aug</option>
                            <option value="09">Sep</option>
                            <option value="10">Oct</option>
                            <option value="11">Nov</option>
                            <option value="12">Dec</option>
                        </select>
                    </div>

                    <div class="mr-0">
                        <div class="form-control btn-group btn-group-toggle border-0 p-0 m-0" data-toggle="buttons" id="btn-cnh-type">
                            <label class="btn border text-color-disabled-contrast font-size-content-caption cnh-type">
                                <input type="radio" name="cnh_type" value="month" /> Month
                            </label>
                            <label class="btn border text-color-disabled-contrast font-size-content-caption cnh-type">
                                <input type="radio" name="cnh_type" value="quarter" /> Quarter
                            </label>
                            <label class="btn border text-color-disabled-contrast font-size-content-caption cnh-type active">
                                <input type="radio" name="cnh_type" value="year" checked="checked" /> Year
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body px-12 pb-12 pt-0 m-0">
                <div class="row m-0 p-0">
                    <div class="col-12 d-flex flex-row justify-content-between mt-0 mb-9 mx-0 p-0">
                        <div class="d-flex flex-column m-0 p-0">
                            <span class="text-color-main-text font-size-paragraphs-text pb-3" id="cnh-vac">All Vacancy</span>
                        </div>

                        <div class="m-0 p-0">
                            <select class="form-control select2 border-radius-select2-8 font-size-content-caption px-17" id="cnh-item">
                                <option value="">All</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12 m-0 p-0">
                        <div id="chart-number-hired"></div>
                    </div>

                    <div class="col-12 overlay-x-auto m-0 p-0" id="table-cnh-wrapper"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Applicants Education --}}
    <div class="col-12 col-lg-4 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white pt-8 pb-2 px-8 m-0">
                <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Application Education</h3>

                <div class="card-toolbar my-4">
                    <div class="row w-100 mt-0 mb-3 mx-0 p-0">
                        <div class="col-4 py-0 pl-0 pr-3 m-0">
                            <select class="form-control select2 border-radius-select2-8 font-size-content-caption w-100" id="ce-year" data-placeholder="year">
                                <option></option>
                            </select>
                        </div>

                        <div class="col-8 m-0 p-0">
                            <div class="form-control btn-group btn-group-toggle border-0 p-0 m-0 w-100" data-toggle="buttons" id="btn-ce-type">
                                <label class="btn border text-color-disabled-contrast font-size-content-caption ce-type">
                                    <input type="radio" name="ce_type" value="month" /> Month
                                </label>
                                <label class="btn border text-color-disabled-contrast font-size-content-caption ce-type">
                                    <input type="radio" name="ce_type" value="quarter" /> Quarter
                                </label>
                                <label class="btn border text-color-disabled-contrast font-size-content-caption ce-type active">
                                    <input type="radio" name="ce_type" value="year" checked="checked" /> Year
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="row w-100 m-0 p-0">
                        <div class="col-4 py-0 pl-0 pr-3 m-0">
                            <select class="form-control select2 border-radius-select2-8 font-size-content-caption w-100" id="ce-month">
                                <option value="01" selected>Jan</option>
                                <option value="02">Feb</option>
                                <option value="03">Mar</option>
                                <option value="04">Apr</option>
                                <option value="05">May</option>
                                <option value="06">Jun</option>
                                <option value="07">Jul</option>
                                <option value="08">Aug</option>
                                <option value="09">Sep</option>
                                <option value="10">Oct</option>
                                <option value="11">Nov</option>
                                <option value="12">Dec</option>
                            </select>

                            <select class="form-control select2 border-radius-select2-8 font-size-content-caption w-100" id="ce-quarter">
                                <option value="1" selected>Q1</option>
                                <option value="2">Q2</option>
                                <option value="3">Q3</option>
                                <option value="4">Q4</option>
                            </select>
                        </div>

                        <div class="col-8 m-0 p-0">
                            <select class="form-control select2 border-radius-select2-8 font-size-content-caption w-100" id="ce-item">
                                <option value="All">All</option>
                                <option value="Kindergarten/Elementary/Junior">Kindergarten/Elementary/Junior</option>
                                <option value="Senior/Vocational High School">Senior/Vocational High School</option>
                                <option value="Diploma">Diploma</option>
                                <option value="Bachelor">Bachelor</option>
                                <option value="Master">Master</option>
                                <option value="Doctor">Doctor</option>
                                {{-- <option value="Other">Other</option>-}}
                            </select>
                        </div>
                    </div>

                </div>
            </div>

            <div class="card-body overflow-auto px-8 pb-8 pt-0 m-0">
                <div id="ce-loading" class="ssc-square border-radius-8 w-100" style="height: 300px;"></div>
                <div id="chart-app-edu" style="display: none"></div>
                {{-- <div id="chart-app-edu" style="text-align: -webkit-center;"></div> --}}
            </div>
        </div>
    </div>

    {{-- Applicants Age --}}
    <div class="col-12 col-lg-4 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white pt-8 pb-2 px-8 m-0">
                <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Application Age</h3>

                <div class="card-toolbar my-4">
                    <div class="row w-100 mt-0 mb-3 mx-0 p-0">
                        <div class="col-4 py-0 pl-0 pr-3 m-0">
                            <select class="form-control select2 border-radius-select2-8 font-size-content-caption w-100" id="ca-year" data-placeholder="year">
                                <option></option>
                            </select>
                        </div>

                        <div class="col-8 m-0 p-0">
                            <div class="form-control btn-group btn-group-toggle border-0 p-0 m-0 w-100" data-toggle="buttons" id="btn-ca-type">
                                <label class="btn border text-color-disabled-contrast font-size-content-caption ca-type">
                                    <input type="radio" name="ca_type" value="month" /> Month
                                </label>
                                <label class="btn border text-color-disabled-contrast font-size-content-caption ca-type">
                                    <input type="radio" name="ca_type" value="quarter" /> Quarter
                                </label>
                                <label class="btn border text-color-disabled-contrast font-size-content-caption ca-type active">
                                    <input type="radio" name="ca_type" value="year" checked="checked" /> Year
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="row w-100 m-0 p-0">
                        <div class="col-4 py-0 pl-0 pr-3 m-0">
                            <select class="form-control select2 border-radius-select2-8 font-size-content-caption w-100" id="ca-month">
                                <option value="01" selected>Jan</option>
                                <option value="02">Feb</option>
                                <option value="03">Mar</option>
                                <option value="04">Apr</option>
                                <option value="05">May</option>
                                <option value="06">Jun</option>
                                <option value="07">Jul</option>
                                <option value="08">Aug</option>
                                <option value="09">Sep</option>
                                <option value="10">Oct</option>
                                <option value="11">Nov</option>
                                <option value="12">Dec</option>
                            </select>

                            <select class="form-control select2 border-radius-select2-8 font-size-content-caption w-100" id="ca-quarter">
                                <option value="1" selected>Q1</option>
                                <option value="2">Q2</option>
                                <option value="3">Q3</option>
                                <option value="4">Q4</option>
                            </select>
                        </div>

                        <div class="col-8 m-0 p-0">
                            <select class="form-control select2 border-radius-select2-8 font-size-content-caption w-100" id="ca-item">
                                <option value="All">All</option>
                                <option value="&lt; 17">&lt; 17</option>
                                <option value="17 - 20">17 - 20</option>
                                <option value="21 - 25">21 - 25</option>
                                <option value="26 - 30">26 - 30</option>
                                <option value="31 - 35">31 - 35</option>
                                <option value="36 - 40">36 - 40</option>
                                <option value="41 - 45">41 - 45</option>
                                <option value="&gt; 45">&gt; 45</option>
                            </select>
                        </div>
                    </div>

                </div>
            </div>

            <div class="card-body overflow-auto px-8 pb-8 pt-0 m-0">
                <div id="ca-loading" class="ssc-square border-radius-8 w-100" style="height: 300px;"></div>
                <div id="chart-app-age" style="display: none"></div>
                {{-- <div id="chart-app-age" style="text-align: -webkit-center;"></div> --}}
            </div>
        </div>
    </div>

    {{-- Gender --}}
    <div class="col-12 col-lg-4 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white pt-8 pb-2 px-8 m-0">
                <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Gender</h3>

                <div class="card-toolbar my-4">
                    <div class="row w-100 mt-0 mb-3 mx-0 p-0">
                        <div class="col-4 py-0 pl-0 pr-3 m-0">
                            <select class="form-control select2 border-radius-select2-8 font-size-content-caption w-100" id="cg-year" data-placeholder="year">
                                <option></option>
                            </select>
                        </div>

                        <div class="col-8 m-0 p-0">
                            <div class="form-control btn-group btn-group-toggle border-0 p-0 m-0 w-100" data-toggle="buttons" id="btn-cg-type">
                                <label class="btn border text-color-disabled-contrast font-size-content-caption cg-type">
                                    <input type="radio" name="cg_type" value="month" /> Month
                                </label>
                                <label class="btn border text-color-disabled-contrast font-size-content-caption cg-type">
                                    <input type="radio" name="cg_type" value="quarter" /> Quarter
                                </label>
                                <label class="btn border text-color-disabled-contrast font-size-content-caption cg-type active">
                                    <input type="radio" name="cg_type" value="year" checked="checked" /> Year
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="row w-100 m-0 p-0">
                        <div class="col-4 py-0 pl-0 pr-3 m-0">
                            <select class="form-control select2 border-radius-select2-8 font-size-content-caption w-100" id="cg-month">
                                <option value="01" selected>Jan</option>
                                <option value="02">Feb</option>
                                <option value="03">Mar</option>
                                <option value="04">Apr</option>
                                <option value="05">May</option>
                                <option value="06">Jun</option>
                                <option value="07">Jul</option>
                                <option value="08">Aug</option>
                                <option value="09">Sep</option>
                                <option value="10">Oct</option>
                                <option value="11">Nov</option>
                                <option value="12">Dec</option>
                            </select>

                            <select class="form-control select2 border-radius-select2-8 font-size-content-caption w-100" id="cg-quarter">
                                <option value="1" selected>Q1</option>
                                <option value="2">Q2</option>
                                <option value="3">Q3</option>
                                <option value="4">Q4</option>
                            </select>
                        </div>

                        <div class="col-8 m-0 p-0">
                            <select class="form-control select2 border-radius-select2-8 font-size-content-caption w-100" id="cg-item">
                                <option value="All">All</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                    </div>

                </div>
            </div>

            <div class="card-body overflow-auto px-8 pb-8 pt-0 m-0">
                <div id="cg-loading" class="ssc-square border-radius-8 w-100" style="height: 300px;"></div>
                <div id="chart-gender" style="display: none"></div>
            </div>
        </div>
    </div>

</div>
