<div class="row">
    @include('pages.components.title._title', [
        'title' => 'Process & Analysis', 
        'title_sub' => null, 
        'back' => true,
        'breadcrumb' => true
    ])

    <div class="col-12 mb-3">
        <div class="card card-custom card-border overflow-x-hidden">
            <div class="card-header border-0 bg-white p-8 m-0">
                <div class="d-flex flex-column p-0 m-0">
                    <h3 class="text-color-main-text font-size-heading-1 pb-1">Process & Analysis</h3>
                    <span class="text-color-text-hierarchy-2 font-size-heading-2">You have <span class="text-color-secondary-blue-600" id="total-jobs">0 Processes</span> in total</span>
                </div>

                <div class="card-toolbar d-flex gap-8">
                    <div>
                        <select class="form-control kt-select2 select2 border-radius-select2-8 w-100" id="department_report">
                            <option value="">All Department</option>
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
                <table class="table border-0" id="report">
                    <thead>
                        <tr>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-30">Vacancy</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-15">Publish Date</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-15">First Apply</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-15">Interview</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-15">Hiring</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-10">Total Days</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

</div>