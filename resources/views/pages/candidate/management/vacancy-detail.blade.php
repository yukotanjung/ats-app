<div class="row">
    @include('pages.components.title._title', [
        'title' => 'Vacancy Detail', 
        'title_sub' => null, 
        'back' => true,
        'breadcrumb' => true
    ])

    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white p-8 m-0">
                <h3 class="card-title text-color-main-text font-size-heading-1 pb-1"><span id="vacancy_name"></span> <span class="badge badge-pill text-white font-size-heading-5 ml-5 px-6" id="vacancy_status"></span></h3>

                <div class="card-toolbar gap-8">
                    <a href="/candidate/management/vacancy/edit?id={{Request::get('id')}}" id="" class="btn btn-primary font-weight-bold btn-md btn-pill edit-vac">Edit Vacancy</a>
                    <a href="#" data-toggle="modal" data-target="#modalAddTestCase" class="btn btn-outline-primary font-weight-bold btn-md btn-pill d-none">Add Test Case</a>
                </div>
            </div>

            <div class="card-body px-8 pb-0 pt-0 m-0">
                <div class="row m-0 p-0">
                    <div class="col-12 d-flex flex-row overflow-auto mt-0 mb-9 mx-0 p-0">
                        <div class="cat-total-item w-0 d-flex flex-root flex-column border border-secondary-blue border-radius-8 mr-8 py-4 px-3">
                            <span class="font-size-heading-5 font-weight-boldest text-secondary-blue pb-2 " id="end_date"><div class="ssc-line w-80"></div></span>
                            <span class="font-size-heading-6 text-secondary-blue text-elipsis">Expiry Date</span>
                        </div>
                        <div class="cat-total-item w-0 d-flex flex-root flex-column border border-success border-radius-8 mr-8 py-4 px-3">
                            <span class="font-size-heading-5 font-weight-boldest text-success pb-2 text-elipsis" id="total_view"><div class="ssc-line w-80"></div></span>
                            <span class="font-size-heading-6 text-success text-elipsis">Views</span>
                        </div>
                        <div class="cat-total-item w-0 d-flex flex-root flex-column border border-danger border-radius-8 mr-8 py-4 px-3">
                            <span class="font-size-heading-5 font-weight-boldest text-danger pb-2 text-elipsis" id="total_apply"><div class="ssc-line w-80"></div></span>
                            <span class="font-size-heading-6 text-danger text-elipsis">Applicants</span>
                        </div>
                        <div class="cat-total-item w-0 d-flex flex-root flex-column border border-dark border-radius-8 mr-0 py-4 px-3">
                            <span class="font-size-heading-5 font-weight-boldest text-dark pb-2 text-elipsis" id="total_pass"><div class="ssc-line w-80"></div></span>
                            <span class="font-size-heading-6 text-dark text-elipsis">Qualified Candidates</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white p-8 m-0">
                <div class="d-flex flex-column p-0 m-0">
                    <h3 class="text-color-main-text font-size-heading-1 pb-1">Candidate List</h3>
                    <span class="text-color-text-hierarchy-2 font-size-heading-2">You have <span class="text-secondary-blue" id="total-applicant">0 Applicants</span> for this Job Position</span></span>
                </div>

                <div class="card-toolbar gap-8">
                    <div>
                        <select class="form-control kt-select2 select2 border-radius-select2-8" id="apply_status" name="apply_status">
                            <option value="">All Status</option>
                            <option value="hired">Hired</option>
                            {{-- <option value="interview">Interview</option> --}}
                            <option value="offered">Offered</option>
                            <option value="rejected">Rejected</option>
                            <option value="shortlist">Shortlist</option>
                            <option value="qualified">Qualified</option>
                            <option value="received">Received</option>
                        </select>
                    </div>

                    <div id="table_filter" class="input-icon">
                        <input type="search" class="form-control rounded" placeholder="Search..." name="keyword" aria-controls="table" id="search" >
                        <span>
                            <i class="flaticon2-search-1 icon-md"></i>
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <table id="candidate-vacancy-detail" class="table border-0">
                    <thead>
                        <tr>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-30">Candidate</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-15">Apply Date</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-15">Location</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 text-center w-10">Experience</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 text-center w-15">Status</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 text-center w-15"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- modal re-schedule --}}
@include('pages.components.global._schedule')

{{-- modal reject --}}
@include('pages.components.global._reject')

{{-- modal lock --}}
@include('pages.components.global._lock')

{{-- modal blacklist --}}
@include('pages.components.global._blacklist')