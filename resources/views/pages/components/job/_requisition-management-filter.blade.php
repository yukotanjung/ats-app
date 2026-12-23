<div class="modal fade" id="modalRequisitionManagementFilter" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Filter</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2"
                            stroke-linecap="round" />
                        <path
                            d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z"
                            stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 p-0">
                <form id="formRequisitionManagementFilter" class="row m-0 my-4 p-0" autocomplete="off">
                    <div class="col-6">
                        <div class="col-12 form-group d-flex flex-column m-0 mb-4 p-0">
                            <label class="text-color-text-2 font-size-heading-5">Branch</label>
                            <select name="rmf_branch_id" class="form-control select2" data-placeholder="Choose Branch">
                                <option></option>
                            </select>
                        </div>
                        <div class="col-12 form-group d-flex flex-column m-0 mb-4 p-0">
                            <label class="text-color-text-2 font-size-heading-5">Mika Type</label>
                            <select name="rmf_type" class="form-control select2" data-placeholder="Choose Mika Type">
                                <option></option>
                                <option value="2">Hospital</option>
                                <option value="1">Corporate</option>
                            </select>
                        </div>
                        <div class="col-12 form-group d-flex flex-column m-0 mb-4 p-0">
                            <label class="text-color-text-2 font-size-heading-5">Department</label>
                            <select name="rmf_department_id" id="rmf_department_id" class="form-control select2" data-placeholder="Choose Department">
                                <option></option>
                            </select>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="col-12 form-group d-flex flex-column m-0 mb-4 p-0">
                            <label class="text-color-text-2 font-size-heading-5">Division</label>
                            <select name="rmf_division_id" id="rmf_division_id" class="form-control select2" data-placeholder="Choose Division">
                                <option></option>
                            </select>
                        </div>
                        <div class="col-12 form-group d-flex flex-column m-0 mb-4 p-0">
                            <label class="text-color-text-2 font-size-heading-5">Vacancy</label>
                            <select name="rmf_vacancy_id" id="rmf_vacancy_id" class="form-control select2" data-placeholder="Choose Vacancy">
                                <option></option>
                            </select>
                        </div>
                        <div class="col-12 form-group d-flex flex-column m-0 mb-4 p-0">
                            <label class="text-color-text-2 font-size-heading-5">Status</label>
                            <select class="form-control select2" name="rmf_status" data-placeholder="Choose Status">
                                <option value="">All Status</option>
                                <option value="progress">Progress</option>
                                <option value="cancel">Canceled</option>
                                <option value="reject">Rejected</option>
                                <option value="done">Approved</option>
                                <option value="publish">Published</option>
                                <option value="close">Closed</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12 d-flex gap-8 mt-8">
                        <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                        <button type="button" onclick="resetFilter()" class="btn btn-outline-warning flex-root border-radius-8 font-size-content-label-medium">Reset</button>
                        <button type="submit" form="formRequisitionManagementFilter" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
