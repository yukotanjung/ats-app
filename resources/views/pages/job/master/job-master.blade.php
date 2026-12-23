<div class="row">
    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white p-8 m-0">
                <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Job Position Master Data </h3>

                <div class="card-toolbar gap-8">
                    <a href="/job/master/form" class="btn btn-primary font-weight-bold btn-md btn-pill">Create New</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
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
                            <th class="table_th text-color-text-hierarchy-2 font-size-heading-2 w-15">Department</th>
                            <th class="table_th text-color-text-hierarchy-2 font-size-heading-2 w-15">Flag</th>
                            <th class="table_th text-color-text-hierarchy-2 font-size-heading-2 w-15"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

    </div>
</div>

{{-- Modal Job Details --}}
@include('pages.components.job._job-master-detail')

{{-- Modal Job Management Filter --}}
@include('pages.components.job._job-management-filter')
