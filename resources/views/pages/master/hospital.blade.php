<div class="row">
    <div class="col-6">
        @include('pages.components.title._title-master', [
        'title' => 'Hospital',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
        ])
    </div>
</div>

<div class="row">
    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-body p-8 m-0">
                <div class="float-right d-flex gap-8">
                    <button type="button" class="btn btn-primary btn-sm font-size-content-label-medium px-15" data-toggle="modal" data-target="#modal-hospital">
                        Add New Hospital
                    </button>
                    <div class="input-icon">
                        <input id="search" value="" type="text" class="form-control border-radius-8" placeholder="Search...">
                        <span>
                            <i class="flaticon2-search-1 icon-md"></i>
                        </span>
                    </div>
                </div>
                <table id="table-hospital" class="table border-0">
                    <thead>
                        <tr>
                            <th class="font-size-content-label-strong text-color-miscellanous">Hospital</th>
                            <th class="font-size-content-label-strong text-color-miscellanous">Branch</th>
                            <th class="font-size-content-label-strong text-color-miscellanous">Address</th>
                            <th class="font-size-content-label-strong text-color-miscellanous">Flag</th>
                            <th class="font-size-content-label-strong text-color-miscellanous" style="width:10%"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-hospital" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24">
            <div class="modal-header border-bottom-0 m-0 px-8 pt-4 pb-0">
                <div class="d-flex flex-column pt-6 pb-0 m-0 w-100">
                    <h5 class="modal-title text-color-secondary-blue-600 font-size-heading-1 w-100 pt-0 pb-2">Add Hospital</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20.875 20.875L12.125 12.125M20.875 12.125L12.125 20.875" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" />
                        <path d="M16.5013 31.0834C24.5555 31.0834 31.0846 24.5542 31.0846 16.5001C31.0846 8.44593 24.5555 1.91675 16.5013 1.91675C8.44715 1.91675 1.91797 8.44593 1.91797 16.5001C1.91797 24.5542 8.44715 31.0834 16.5013 31.0834Z" stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="modal-body p-4">
                <div id="loading-hospital" action="#" class="text-center w-100 py-20" style="display: none;">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <form class="row m-0 p-0" id="form-hospital" autocomplete="off">
                    <input type="hidden" name="hospital_id" id="hospital_id">
                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Hospital Name</label>
                        <input type="text" class="form-control m-0" id="name" name="name" placeholder="Enter hospital name">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Branch</label>
                        <select class="form-control text-color-main-text font-size-paragraphs-h4 select2" id="branch_id" name="branch_id" data-placeholder="Choose Branch">
                            <option>Choose Branch</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Address</label>
                        <input type="text" class="form-control m-0" id="address" name="address" placeholder="Enter address">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group d-flex flex-row mb-3">
                        <button type="button" class="btn btn-outline-primary border-radius-8 font-size-content-label-medium flex-root mr-2" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary border-radius-8 font-size-content-label-medium flex-root" id="btn-submit-hospital">Add Hospital</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
