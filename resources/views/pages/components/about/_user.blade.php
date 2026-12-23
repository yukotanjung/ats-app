<div class="modal fade" id="modal-user" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24">
            <div class="modal-header border-bottom-0 m-0 px-8 pt-4 pb-0">
                <div class="d-flex flex-column pt-6 pb-0 m-0 w-100">
                    <h5 class="modal-title text-color-secondary-blue-600 font-size-heading-1 w-100 pt-0 pb-2">Add User</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20.875 20.875L12.125 12.125M20.875 12.125L12.125 20.875" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                        <path d="M16.5013 31.0834C24.5555 31.0834 31.0846 24.5542 31.0846 16.5001C31.0846 8.44593 24.5555 1.91675 16.5013 1.91675C8.44715 1.91675 1.91797 8.44593 1.91797 16.5001C1.91797 24.5542 8.44715 31.0834 16.5013 31.0834Z" stroke="#ABABAB" stroke-width="2"/>
                    </svg>
                </button>
            </div>

            <div class="modal-body p-4">
                <div id="loading-user" action="#" class="text-center w-100 py-20" style="display: none;">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <form class="row m-0 p-0" id="form-user" autocomplete="off">
                    <input type="hidden" name="id_user" id="id_user">
                    {{-- <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Department</label>
                        <select class="form-control select2 w-100" id="department_id" name="department_id" data-placeholder="Choose Department">
                            <option></option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div> --}}
                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Name</label>
                        <input type="text" class="form-control m-0" id="name" name="name" placeholder="Enter name">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Email address</label>
                        <input type="text" class="form-control m-0" id="email_user" name="email_user" placeholder="Enter email">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Phone Number</label>
                        <input type="text" class="form-control m-0" id="mobile_phone" name="mobile_phone" placeholder="Enter phone number">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    {{-- <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Position</label>
                        <input type="text" class="form-control m-0" id="user_position" name="user_position" placeholder="Enter position">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Password</label>
                        <input type="password" class="form-control m-0" id="password" name="password" placeholder="Enter Password">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group mb-5">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Confirm Password</label>
                        <input type="password" class="form-control m-0" id="password_confirmation" name="password_confirmation" placeholder="Re-enter password">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div> --}}
                    <div class="col-12 form-group d-flex flex-row mb-3">
                        <button type="button" class="btn btn-outline-primary border-radius-8 font-size-content-label-medium flex-root mr-2" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary border-radius-8 font-size-content-label-medium flex-root" id="btn-submit-user">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
