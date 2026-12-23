<div class="modal fade" id="modal-master-remunerations" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24">
            <div class="modal-header border-bottom-0 m-0 px-8 pt-4 pb-0">
                <div class="d-flex flex-column pt-6 pb-0 m-0 w-100">
                    <h5 class="modal-title text-color-secondary-blue-600 font-size-heading-1 w-100 pt-0 pb-2">Add Master Remunerations</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20.875 20.875L12.125 12.125M20.875 12.125L12.125 20.875" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                        <path d="M16.5013 31.0834C24.5555 31.0834 31.0846 24.5542 31.0846 16.5001C31.0846 8.44593 24.5555 1.91675 16.5013 1.91675C8.44715 1.91675 1.91797 8.44593 1.91797 16.5001C1.91797 24.5542 8.44715 31.0834 16.5013 31.0834Z" stroke="#ABABAB" stroke-width="2"/>
                    </svg>
                </button>
            </div>

            <div class="modal-body p-4">
                <div id="loading-master-remunerations" action="#" class="text-center w-100 py-20" style="display: none;">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>
                
                <div class="mb-5 px-4">
                    <label class="text-color-main-text font-size-content-text m-0 pb-2">Tag</label>
                    <select class="form-control select2" id="select_tag_form">
                        <option value="m">Main</option>
                        <option value="a">Additional</option>
                    </select>
                </div>

                <form class="row m-0 p-0" id="form-master-remunerations-main">
                    <input type="hidden" name="id_child_remuneration" >

                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Item Name</label>
                        <select class="form-control select2 select-item" style="width: 18rem;" id="select_item" name="id_parent_remuneration">
                                <option value="">Choose Item</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Value</label>
                        <input type="text" class="form-control m-0" id="value" name="value" placeholder="Enter value">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Department</label>
                        <select class="form-control select2 select-dept" style="width: 18rem;" id="select_department2" name="department_id">
                                <option value="">Choose Department</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Level</label>
                        <select class="form-control select2 select-level" style="width: 18rem;" id="select_level32" name="job_level_id">
                                <option value="">Choose Level</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group d-flex flex-row mb-3">
                        <button type="button" class="btn btn-outline-primary border-radius-8 font-size-content-label-medium flex-root mr-2" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary border-radius-8 font-size-content-label-medium flex-root" id="btn-submit-master-remunerations-main">Create</button>
                    </div>
                </form>

                <form class="row m-0 p-0" id="form-master-remunerations-additional" style="display: none;">
                    <input type="hidden" name="id_child_remuneration" >

                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Item Name</label>
                        <input type="text" class="form-control m-0" id="other_name" name="other_name" placeholder="Enter item name">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Value</label>
                        <input type="text" class="form-control m-0" name="value" placeholder="Enter value">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Department</label>
                        <select class="form-control select2 select-dept" style="width: 18rem;" id="select_department" name="department_id">
                                <option value="">Choose Department</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Level</label>
                        <select class="form-control select2 select-level" style="width: 18rem;" id="select_level3" name="job_level_id">
                                <option value="">Choose Level</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group d-flex flex-row mb-3">
                        <button type="button" class="btn btn-outline-primary border-radius-8 font-size-content-label-medium flex-root mr-2" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary border-radius-8 font-size-content-label-medium flex-root" id="btn-submit-master-remunerations-additional">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>