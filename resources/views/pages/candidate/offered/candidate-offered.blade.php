<div class="row">
    @include('pages.components.title._title', [
        'title' => 'Candidate Offered', 
        'title_sub' => 'Track your offered candidate process', 
        'back' => true,
        'breadcrumb' => true
    ])

    <div class="col-12 mb-3">
        <div class="card card-custom card-border overflow-hidden">
            <div class="card-header border-0 bg-white p-8 m-0">
                <div class="d-flex flex-column p-0 m-0">
                    <h3 class="text-color-main-text font-size-heading-1 pb-1">Candidate List</h3>
                    <span class="text-color-text-hierarchy-2 font-size-heading-2">You have <span class="text-color-secondary-blue-600" id="recordsTotalOffered">0 Candidates</span> in this Offered section</span>
                </div>

                <div class="card-toolbar gap-8">
                    <div>
                        <select class="form-control kt-select2 select2 border-radius-select2-8 w-100" id="status" name="status">
                            <option value="">All Status</option>
                            <option value="0">Waiting</option>
                            <option value="1">Offered</option>
                            <option value="2">Rejected</option>
                            <option value="2">Expired</option>
                        </select>
                    </div>

                    <div class="input-icon">
                        <input type="text" class="form-control border-radius-8" id="search" placeholder="Search...">
                        <span>
                            <i class="flaticon2-search-1 icon-md"></i>
                        </span>
                    </div>
                </div>
            </div>

            {{-- Card Body --}}
            <div class="card-body px-8 pb-8 pt-0 m-0">
                <table class="table border-0" id="candidate-offered">
                    <thead>
                        <tr>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-35">Candidate</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 text-center w-20">Vacancy</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 text-center w-15">Status</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 text-center w-15">Offer Date</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 text-center w-15">Action</th>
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
