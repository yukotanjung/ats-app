<div class="row">
    @include('pages.components.title._title', [
        'title' => 'Offering Letter', 
        'title_sub' => null, 
        'back' => false,
        'breadcrumb' => true
    ])

    {{-- Candidate List Offering Letter --}}
    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white p-8 m-0">
                <div class="d-flex flex-column p-0 m-0">
                    <h3 class="text-color-main-text font-size-heading-1 pb-1">Candidate List</h3>
                    <span class="text-color-text-hierarchy-2 font-size-heading-2">You have <span class="text-color-secondary-blue-600 candidate-offering">0 Candidates</span> in this offering section</span>
                </div>

                <div class="card-toolbar gap-8">
                    <div>
                        <select class="form-control kt-select2 select2 border-radius-select2-8 w-100" id="status_offer">
                            <option value="">All Status</option>
                            <option value="0">Ready to Offer</option>
                            <option value="1">Offer in Process</option>
                            <option value="3">Offer Canceled</option>
                            <option value="4">Offer Returned</option>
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
                <table class="table border-0" id="table-offering">
                    <thead>
                        <tr>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-35">Candidate</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-20">Vacancy</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-20">Status</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-10">Files</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-15"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- modal reject --}}
@include('pages.components.global._reject')

{{-- modal hire candidate --}}
@include('pages.components.global._hire-candidate')

{{-- modal approval list --}}
@include('pages.components.global._approval-details')