<div class="row">
    @include('pages.components.title._title', [
    'title' => 'Candidate Terminated',
    'title_sub' => null,
    'back' => false,
    'breadcrumb' => true
    ])

    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white p-8 m-0">
                <div class="d-flex flex-column p-0 m-0">
                    <h3 class="text-color-main-text font-size-heading-1 pb-1">Candidate List</h3>
                    <span class="text-color-text-hierarchy-2 font-size-heading-2">You have <span class="text-color-secondary-blue-600" id="total-shortlist">0 Terminated Candidates</span></span>
                </div>

                <div class="card-toolbar gap-8">
                    {{-- <div>
                        <select class="form-control kt-select2 select2 border-radius-select2-8 w-100" id="vacancy_terminated" name="vacancy">
                            <option value="">All Vacancy</option>
                        </select>
                    </div> --}}

                    <div class="input-icon">
                        <input id="search" value="" type="text" class="form-control border-radius-8" placeholder="Search...">
                        <span>
                            <i class="flaticon2-search-1 icon-md"></i>
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-body px-8 pb-8 pt-0 m-0">
                <table class="table border-0" id="candidate-terminated">
                    <thead>
                        <tr>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-25">Candidate Data</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-15">Reason</th>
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
