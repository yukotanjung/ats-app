<div class="row">
    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white p-8 m-0">
                <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Job Management</h3>
                <div class="card-toolbar gap-8">
                    <a href="/job/posting" class="btn btn-primary font-weight-bold btn-md btn-pill">Create New Job Posting</a>
                </div>
            </div>

            <div class="card-body px-8 pb-0 pt-0 m-0">
                <div class="row m-0 p-0">
                    <div class="col-12 d-flex flex-row mt-0 mb-9 mx-0 p-0">
                        <div class="cat-total-item d-flex flex-root flex-column border border-secondary-blue border-radius-8 mr-8 py-4 px-3 w-0">
                            <span class="font-size-heading-5 font-weight-boldest text-secondary-blue pb-2 text-elipsis" id="jobPosted">
                                <div class="ssc-line w-80"></div>
                            </span>
                            <span class="font-size-heading-6 text-secondary-blue text-elipsis">Total Jobs</span>
                        </div>
                        <div class="cat-total-item d-flex flex-root flex-column border border-success border-radius-8 mr-8 py-4 px-3 w-0">
                            <span class="font-size-heading-5 font-weight-boldest text-success pb-2 text-elipsis" id="activeJob">
                                <div class="ssc-line w-80"></div>
                            </span>
                            <span class="font-size-heading-6 text-success text-elipsis">Active Jobs</span>
                        </div>
                        <div class="cat-total-item d-flex flex-root flex-column border border-danger border-radius-8 mr-8 py-4 px-3 w-0">
                            <span class="font-size-heading-5 font-weight-boldest text-danger pb-2 text-elipsis" id="expiredJob">
                                <div class="ssc-line w-80"></div>
                            </span>
                            <span class="font-size-heading-6 text-danger text-elipsis">Expired Jobs</span>
                        </div>
                        <div class="cat-total-item d-flex flex-root flex-column border border-blue-purple border-radius-8 mr-0 py-4 px-3 w-0">
                            <span class="font-size-heading-5 font-weight-boldest text-secondary-purple pb-2 text-elipsis" id="draftJob">
                                <div class="ssc-line w-80"></div>
                            </span>
                            <span class="font-size-heading-6 text-secondary-purple text-elipsis">Draft Jobs</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Candidate List --}}
    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            {{-- <div class="card-header border-0 bg-white p-8 m-0">
                <h3 class="text-color-main-text font-size-heading-1 pb-1">Vacancy List</h3> --}}
            {{-- <div class="d-flex flex-column p-0 m-0"> --}}
            {{-- <span class="text-color-text-hierarchy-2 font-size-heading-2">You have <span class="text-color-secondary-blue-600 font-weight-bold" id="totalJob"><b>0 Job Posted</b></span> in total</span> --}}
            {{-- </div> --}}
            {{-- </div> --}}

            <div class="card-body">
                <div class="float-right d-flex gap-8">
                    {{-- <div>
                        <select class="form-control select2" style="width: 18rem;" id="select_dept" name="param">
                            <option value="">All Department</option>
                        </select>
                    </div> --}}

                    {{-- <div>
                        <select class="form-control select2" style="width: 10rem;" id="select_flag" name="param">
                            <option value="">All Status</option>
                            <option value="1">Active</option>
                            <option value="4">Expired</option>
                            <option value="9">Draft</option>
                        </select>
                    </div> --}}

                    {{-- <div>
                        <button class="btn btn-outline-secondary border-radius-8" data-toggle="modal" data-target="#modalJobManagementFilter">
                            <i class="fas fa-filter icon-nm"></i>
                            Filter
                        </button>
                    </div> --}}

                    <div class="input-icon">
                        <input id="search" value="" type="text" class="form-control border-radius-8" placeholder="Search...">
                        <span>
                            <i class="flaticon2-search-1 icon-md"></i>
                        </span>
                    </div>
                    {{-- <div>
                        <a href="#" class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel">
                            <iconify-icon icon="fa6-solid:file-excel"></iconify-icon>
                        </a>
                    </div>
                    <div>
                        <a href="#" class="btn btn-outline-danger font-weight-bold btn-md" style="font-size: 20px;padding: 6px 8px 0px;" id="btn_export_pdf">
                            <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                        </a>
                    </div> --}}
                </div>

                <table id="job_list" class="table border-0">
                    <thead>
                        <tr>
                            <th class="table_th text-color-text-hierarchy-2 font-size-heading-2 w-30">Position</th>
                            <th class="table_th text-color-text-hierarchy-2 font-size-heading-2 w-25">Location</th>
                            <th class="table_th text-color-text-hierarchy-2 font-size-heading-2 w-15">Number of Request</th>
                            <th class="table_th text-color-text-hierarchy-2 font-size-heading-2 w-15">Status</th>
                            <th class="table_th text-color-text-hierarchy-2 font-size-heading-2 w-15"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

    </div>
</div>

{{-- Modal Extend Expiration --}}
@include('pages.components.global._extend-expiration')

{{-- Modal Job Details --}}
@include('pages.components.job._job-detail')

{{-- Modal Job Management Filter --}}
@include('pages.components.job._job-management-filter')
