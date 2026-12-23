{{-- Model User Access --}}
<div class="modal fade" id="modal-user-access" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24">
            <div class="modal-header border-bottom-0 m-0 px-8 pt-4 pb-0">
                <div class="d-flex flex-column pt-6 pb-0 m-0 w-100">
                    <h5 class="modal-title text-color-secondary-blue-600 font-size-heading-1 w-100 pt-0 pb-2">Setting User Access</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20.875 20.875L12.125 12.125M20.875 12.125L12.125 20.875" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                        <path d="M16.5013 31.0834C24.5555 31.0834 31.0846 24.5542 31.0846 16.5001C31.0846 8.44593 24.5555 1.91675 16.5013 1.91675C8.44715 1.91675 1.91797 8.44593 1.91797 16.5001C1.91797 24.5542 8.44715 31.0834 16.5013 31.0834Z" stroke="#ABABAB" stroke-width="2"/>
                    </svg>
                </button>
            </div>

            <div class="modal-body p-8">
                <div id="loading-user-access" action="#" class="text-center w-100 py-20" style="display: none;">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <form class="row p-0 m-0" id="form-user-access">
                    <input type="hidden" name="id_user">
                    <div class="col-12 form-group m-0 mb-4 p-0">
                        <label class="text-color-text-hierarchy-2 font-size-content-label-medium">User Type</label>
                        <select name="user_type" class="form-control select2 w-100" data-placeholder="Choose User Type">
                            <option></option>
                            <option value="A">Super Admin</option>
                            <option value="HR">HR Admin</option>
                            <option value="PAR">HR Regional</option>
                            <option value="S">Superior</option>
                            <option value="BR">User</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    <div class="col-12 form-group m-0 mb-4 p-0">
                        <label class="text-color-text-hierarchy-2 font-size-content-label-medium">Custom User Access</label>
                        <select name="custom_user_access" class="form-control select2 w-100" data-placeholder="Choose Custom User Access">
                            <option></option>
                            <option value="0">Default</option>
                            <option value="1">Custom</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    <div class="col-12 m-0 p-0" id="user_access_details" style="display: none;">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th class="align-middle text-color-text-hierarchy-2 font-size-content-label-medium text-center w-5">No</th>
                                    <th class="align-middle text-color-text-hierarchy-2 font-size-content-label-medium w-30" colspan="2">Menu/Submenu</th>
                                    <th class="align-middle text-color-text-hierarchy-2 font-size-content-label-medium text-center w-10">Access</th>
                                </tr>
                            </thead>
                            <tbody id="content-user-access"></tbody>
                        </table>
                    </div>

                    <div class="col-12 d-flex justify-content-between gap-24 m-0 mt-4 p-0">
                        <button type="button" class="btn btn-outline-primary border-radius-8 font-size-content-label-medium flex-root" data-dismiss="modal" aria-label="Close">Cancel</button>
                        <button type="submit" form="form-user-access" class="btn btn-primary text-white border-radius-8 font-size-content-label-medium flex-root">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
