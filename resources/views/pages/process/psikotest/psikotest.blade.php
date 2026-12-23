<div class="row">
    @include('pages.components.title._title', [
        'title' => 'Psikotest',
        'title_sub' => null,
        'back' => false,
        'breadcrumb' => true
    ])

    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white p-8 m-0">
                <div class="d-flex flex-column p-0 m-0">
                    <h3 class="text-color-main-text font-size-heading-1 pb-1">Candidate List</h3>
                    <span class="text-color-text-hierarchy-2 font-size-heading-2">You have <span class="text-color-secondary-blue-600 candidate-psikotest">0 Applicants</span> in this section</span>
                </div>

                <div class="card-toolbar gap-8">
                    <div>
                        <select class="form-control kt-select2 select2 border-radius-select2-8" id="status">
                            <option value="">All Status</option>
                            <option value="0">Process</option>
                            <option value="1">Passed</option>
                            <option value="2">Failed</option>
                        </select>
                    </div>

                    <div class="input-icon">
                        <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                        <span>
                            <i class="flaticon2-search-1 icon-md"></i>
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-body px-8 pb-8 pt-0 m-0">
                <table id="table-psikotest" class="table border-0" >
                    <thead>
                        <tr>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-35">Candidate</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-20">Vacancy</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-15">Date</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-15">Status</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-15"></th>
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

{{-- modal detail interview --}}
@include('pages.components.global._reschedule')

{{-- modal reject --}}
@include('pages.components.global._reject')

{{-- modal stage history --}}
@include('pages.components.global._stage-history')

{{-- modal update result --}}
{{-- @include('pages.components.process._update-result-psikotest') --}}

{{-- modal update result --}}
@include('pages.components.global._update-result')

{{-- modal view attachment --}}
@include('pages.components.global._view-attachment')

{{-- modal hire candidate --}}
@include('pages.components.global._hire-candidate')

{{-- modal blacklist --}}
@include('pages.components.global._blacklist')
