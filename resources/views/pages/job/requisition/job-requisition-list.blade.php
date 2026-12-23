<div class="row">
    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white p-8 m-0">
                <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">FPK Management</h3>
                <div class="card-toolbar gap-8">
                    <a href="/job/requisition/form" id="btn-create-fptk" class="btn btn-outline-primary font-weight-bold btn-md btn-pill">Create New</a>
                </div>
            </div>

            <div class="card-body px-8 pb-0 pt-0 m-0">
                <div class="row m-0 p-0">
                    <div class="col-12 d-flex flex-row mt-0 mb-9 mx-0 p-0">
                        <div class="cat-total-item d-flex flex-root flex-column border border-radius-8 mr-8 py-4 px-3 w-0" style="border-color:black !important">
                            <span class="font-size-heading-5 font-weight-boldest pb-2 text-elipsis" id="fptkTotal" style="color:black">
                                <div class="ssc-line w-80"></div>
                            </span>
                            <span class="font-size-heading-6 text-elipsis" style="color:black">Total</span>
                        </div>
                        <div class="cat-total-item d-flex flex-root flex-column border border-radius-8 mr-8 py-4 px-3 w-0" style="border-color:#ffcf32 !important">
                            <span class="font-size-heading-5 font-weight-boldest pb-2 text-elipsis" id="fptkInProgress" style="color:#ffcf32">
                                <div class="ssc-line w-80"></div>
                            </span>
                            <span class="font-size-heading-6 text-elipsis" style="color:#ffcf32">Progress</span>
                        </div>
                        <div class="cat-total-item d-flex flex-root flex-column border border-radius-8 mr-8 py-4 px-3 w-0" style="border-color:#ff0000 !important">
                            <span class="font-size-heading-5 font-weight-boldestr pb-2 text-elipsis" id="fptkRejected" style="color:#ff0000">
                                <div class="ssc-line w-80"></div>
                            </span>
                            <span class="font-size-heading-6 text-elipsis" style="color:#ff0000">Rejected</span>
                        </div>
                        <div class="cat-total-item d-flex flex-root flex-column border border-radius-8 mr-8 py-4 px-3 w-0" style="border-color:#71cb86 !important">
                            <span class="font-size-heading-5 font-weight-boldest pb-2 text-elipsis" id="fptkApproved" style="color:#71cb86">
                                <div class="ssc-line w-80"></div>
                            </span>
                            <span class="font-size-heading-6 text-elipsis" style="color:#71cb86">Approved</span>
                        </div>
                        <div class="cat-total-item d-flex flex-root flex-column border border-radius-8 mr-8 py-4 px-3 w-0" style="border-color:#ff7f00 !important">
                            <span class="font-size-heading-5 font-weight-boldest pb-2 text-elipsis" id="fptkRevised" style="color:#ff7f00">
                                <div class="ssc-line w-80"></div>
                            </span>
                            <span class="font-size-heading-6 text-elipsis" style="color:#ff7f00">Revised</span>
                        </div>
                        <div class="cat-total-item d-flex flex-root flex-column border border-radius-8 mr-8 py-4 px-3 w-0" style="border-color:#0a84ff !important">
                            <span class="font-size-heading-5 font-weight-boldest pb-2 text-elipsis" id="fptkPublished" style="color:#0a84ff">
                                <div class="ssc-line w-80"></div>
                            </span>
                            <span class="font-size-heading-6 text-elipsis" style="color:#0a84ff">Published</span>
                        </div>
                        <div class="cat-total-item d-flex flex-root flex-column border border-radius-8 mr-8 py-4 px-3 w-0" style="border-color:#2fdfef !important">
                            <span class="font-size-heading-5 font-weight-boldest pb-2 text-elipsis" id="fptkClosed" style="color:#2fdfef">
                                <div class="ssc-line w-80"></div>
                            </span>
                            <span class="font-size-heading-6 text-elipsis" style="color:#2fdfef">Canceled</span>
                        </div>
                        <div class="cat-total-item d-flex flex-root flex-column border border-radius-8 mr-0 py-4 px-3 w-0" style="border-color:#9400d3 !important">
                            <span class="font-size-heading-5 font-weight-boldest pb-2 text-elipsis" id="fptkFullfillment" style="color:#9400d3">
                                <div class="ssc-line w-80"></div>
                            </span>
                            <span class="font-size-heading-6 text-elipsis" style="color:#9400d3">Fullfillment</span>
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
                <div class="d-flex flex-column p-0 m-0">
                    <h3 class="text-color-main-text font-size-heading-1 pb-1">List</h3>
                    <span class="text-color-text-hierarchy-2 font-size-heading-2">You Currently Have <span class="text-color-secondary-blue-600 total-requisition">0 Requisitions</span> in Total</span>
                </div>
            </div> --}}

            <div class="card-body">
                <div class="float-right d-flex gap-8">
                    {{-- <div>
                        <select class="form-control select2" id="f_department_id">
                            <option value="">All Department</option>
                        </select>
                    </div> --}}

                    {{-- <div>
                        <select class="form-control select2" id="f_division_id">
                            <option value="">All Division</option>
                        </select>
                    </div> --}}

                    {{-- <div>
                        <select class="form-control select2" id="requisition_flag">
                            <option value="">All Status</option>
                            <option value="progress">In Progress</option>
                            <option value="done">Approved</option>
                            <option value="publish">Published</option>
                            <option value="reject">Reject</option>
                        </select>
                    </div> --}}

                    {{-- <div>
                        <button class="btn btn-outline-secondary border-radius-8" data-toggle="modal" data-target="#modalRequisitionManagementFilter">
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
                <table id="requisition_list" class="table border-0">
                    <thead>
                        <tr>
                            <th class="table_th text-color-text-hierarchy-2 font-size-heading-2 w-25">Position</th>
                            <th class="table_th text-color-text-hierarchy-2 font-size-heading-2 w-15">Department</th>
                            <th class="table_th text-color-text-hierarchy-2 font-size-heading-2 w-20">Location</th>
                            <th class="table_th text-color-text-hierarchy-2 font-size-heading-2 w-15">Requestor</th>
                            <th class="table_th text-color-text-hierarchy-2 font-size-heading-2 w-10">Status</th>
                            <th class="table_th text-color-text-hierarchy-2 font-size-heading-2 w-15"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

    </div>
</div>


{{-- Modal Approval History --}}
@include('pages.components.global._approval-history')

{{-- Modal View TRF --}}
@include('pages.components.global._view-trf')

{{-- Modal View FPTK Evaluation Details --}}
@include('pages.components.job._view-fptk-evaluation')

{{-- Modal Requisition Management Filter --}}
@include('pages.components.job._requisition-management-filter')

{{-- Modal Job Details --}}
@include('pages.components.job._job-detail')
