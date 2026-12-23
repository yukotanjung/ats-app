<div class="row">
    @include('pages.components.title._title', [
    'title' => 'Candidate Pool',
    'title_sub' => null,
    'back' => false,
    'breadcrumb' => true
    ])

    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white p-8 m-0">
                <div class="d-flex flex-column p-0 m-0">
                    <h3 class="text-color-main-text font-size-heading-1 pb-1">Candidate List</h3>
                    <span class="text-color-text-hierarchy-2 font-size-heading-2">You have <span class="text-color-secondary-blue-600" id="total-pool">0 Pool Candidates</span></span>
                </div>

                <div class="card-toolbar gap-8">
                    <div>
                        <button class="btn btn-outline-secondary border-radius-8" data-toggle="modal" data-target="#modalCandidatePoolFilter">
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
                </div>
            </div>

            <div class="card-body px-8 pb-8 pt-0 m-0">
                <table class="table border-0" id="candidate-pool">
                    <thead>
                        <tr>
                            <th class="text-color-text-hierarchy-2">Candidate Name</th>
                            <th class="text-color-text-hierarchy-2">Last Position</th>
                            <th class="text-color-text-hierarchy-2">Education</th>
                            <th class="text-color-text-hierarchy-2">Religion</th>
                            <th class="text-color-text-hierarchy-2">City</th>
                            <th class="text-color-text-hierarchy-2">Resume</th>
                            <th class="text-color-text-hierarchy-2"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- modal view cv --}}
@include('pages.components.global._view-cv')

{{-- modal apply history --}}
@include('pages.components.candidate._candidate-apply-history')

{{-- Modal Offer Job --}}
{{-- @include('pages.components.global._offer-candidate-modal') --}}

{{-- Modal Shortlist Candidate --}}
@include('pages.components.global._shortlist-candidate-modal')

{{-- Modal Assign to FPTK --}}
@include('pages.components.global._assign_to_fptk')

{{-- modal candidate management filter --}}
@include('pages.components.candidate._candidate-pool-filter')
