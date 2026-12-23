<div class="row">
    @include('pages.components.title._title', [
    'title' => 'Candidate Management',
    'title_sub' => null,
    'back' => false,
    'breadcrumb' => true
    ])

    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white p-8 m-0">
                <div class="d-flex flex-column p-0 m-0">
                    <h3 class="text-color-main-text font-size-heading-1 pb-1">Candidate List</h3>
                    <span class="text-color-text-hierarchy-2 font-size-heading-2">You have <span class="text-color-secondary-blue-600" id="total-management">0 Applicant</span></span>
                </div>

                <div class="card-toolbar gap-8">
                    <div>
                        <button class="btn btn-outline-secondary border-radius-8" data-toggle="modal" data-target="#modalCandidateManagementFilter">
                            <i class="fas fa-filter"></i>
                            Filters
                        </button>
                    </div>

                    <div class="input-icon">
                        <input id="search" value="" type="text" class="form-control border-radius-8" placeholder="Search...">
                        <span>
                            <i class="flaticon2-search-1 icon-md"></i>
                        </span>
                    </div>
                    {{-- <div>
                        <a class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel_candidate">
                            <iconify-icon id="btn_icon" icon="fa6-solid:file-excel"></iconify-icon>
                            <span id="btn_spinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        </a>
                    </div>
                    <div>
                        <a href="#" class="btn btn-outline-danger font-weight-bold btn-md" style="font-size: 20px;padding: 6px 8px 0px;" id="btn_export_pdf">
                            <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                        </a>
                    </div> --}}
                </div>
            </div>
            <div class="card-body px-8 pb-8 pt-0 m-0">
                <table class="table border-0" id="candidate-management">
                    <thead>
                        <tr>
                            <th class="text-color-text-hierarchy-2 w-30">Candidate</th>
                            <th class="text-color-text-hierarchy-2 w-20">Position</th>
                            <th class="text-color-text-hierarchy-2 w-5">Resume</th>
                            <th class="text-color-text-hierarchy-2 w-10">Status</th>
                            <th class="text-color-text-hierarchy-2 w-15"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- modal schedule --}}
@include('pages.components.global._schedule')

{{-- modal reject --}}
@include('pages.components.global._reject')

{{-- modal lock --}}
@include('pages.components.global._lock')

{{-- modal blacklist --}}
@include('pages.components.global._blacklist')

{{-- modal view cv --}}
@include('pages.components.global._view-cv')

{{-- modal apply history --}}
@include('pages.components.candidate._candidate-apply-history')

{{-- modal candidate match --}}
@include('pages.components.candidate._candidate-match')

{{-- modal candidate management filter --}}
@include('pages.components.candidate._candidate-management-filter')

{{-- Modal Assign to FPTK --}}
@include('pages.components.global._assign_to_fptk')

{{-- modal stage history --}}
@include('pages.components.global._stage-history')

{{-- modal view attachment --}}
@include('pages.components.global._view-attachment')
