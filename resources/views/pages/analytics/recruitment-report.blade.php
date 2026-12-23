<div class="row">
    @include('pages.components.title._title', [
        'title' => 'Recruitment Report', 
        'title_sub' => null, 
        'back' => true,
        'breadcrumb' => true
    ])

    <div class="col-12 mb-3">
        <div class="card card-custom card-border overflow-x-hidden">
            <div class="card-header border-0 bg-white p-8 m-0">
                <div class="d-flex flex-column p-0 m-0">
                    <h3 class="text-color-main-text font-size-heading-1 pb-1">Recruitment Report</h3>
                    <span class="text-color-text-hierarchy-2 font-size-heading-2">You have <span class="text-color-secondary-blue-600" id="total-recruitments">0 Recruitment</span> in total</span>
                </div>

                <div class="card-toolbar">
                    <div class="d-flex flex-column gap-8">
                        <div class="d-flex gap-8">
                            <div>
                                <select class="form-control kt-select2 select2 border-radius-select2-8 w-100" id="period_report">
                                    <option value="all">All Period</option>
                                    <option value="specific">Choose Period</option>
                                </select>
                            </div>

                            <div class="input-icon">
                                <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                                <span>
                                    <i class="flaticon2-search-1 icon-md"></i>
                                </span>
                            </div>
                        </div>

                        <form id="form-period" style="display: none">
                            <div class="d-flex gap-8">
                                <input type="text" class="form-control cursor-pointer border-radius-8 flex-root" placeholder="Start Period" id="period_start" name="period_start" readonly>
                                <input type="text" class="form-control cursor-pointer border-radius-8 flex-root" placeholder="End Period" id="period_end" name="period_end" readonly>
                                <button type="submit" class="btn btn-primary font-size-content-label-medium py-0 flex-root" form="form-period" id="submit-period">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card-body px-8 pb-8 pt-0 m-0">
                <table class="table border-0" id="report">
                    <thead>
                        <tr>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-10" rowspan="2">Publish Date</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-30" rowspan="2">Vacancy</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 p-1 w-5" rowspan="2">Needs</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 p-1 w-5" rowspan="2">Viewed</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 text-center border-left border-secondary w-auto" colspan="4">Application</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 text-center border-left border-secondary w-auto" colspan="6">Process</th>
                        </tr>
                        <tr>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 border-left border-left-secondary p-1 w-5">Total Apply</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 p-1 w-5">Filtered</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 p-1 w-5">Not Filtered</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 p-1 w-5">From Candidate Search</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 border-left border-left-secondary p-1 w-5">Unread Resume</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 p-1 w-5">Read Resume</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 p-1 w-5">Rejected</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 p-1 w-5">Shortlisted</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 p-1 w-5">Interviewed</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 p-1 w-5">Hired</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

</div>