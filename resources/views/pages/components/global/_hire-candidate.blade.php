{{-- modal hire candidate --}}
<div class="modal fade" id="modalHire" data-backdrop="static" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content py-5 px-8 border-radius-24">
            <div class="modal-header border-bottom-0 m-0 p-0">
                <div class="d-flex flex-column pt-6 pb-0 m-0 w-100">
                    <h5 class="modal-title text-color-secondary-blue-600 font-size-heading-1 w-100 pt-0 pb-2">Hire Candidate</h5>
                    <p class="text-color-text-2 font-size-heading-4 m-0 p-0">Choose date when the candidate will join your company</p>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20.875 20.875L12.125 12.125M20.875 12.125L12.125 20.875" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                        <path d="M16.5013 31.0834C24.5555 31.0834 31.0846 24.5542 31.0846 16.5001C31.0846 8.44593 24.5555 1.91675 16.5013 1.91675C8.44715 1.91675 1.91797 8.44593 1.91797 16.5001C1.91797 24.5542 8.44715 31.0834 16.5013 31.0834Z" stroke="#ABABAB" stroke-width="2"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body m-0 p-0">
                <div id="loading-hire" class="text-center w-100 py-20">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <form id="formHire" class="row m-0 my-4 p-0" style="display: none;">
                    <div class="col-6 m-0 py-0 pl-0">
                        {{-- PIC Name --}}
                        <div class="col-12 d-flex flex-column form-group p-0">
                            <label class="text-color-text-hierarchy-2">PIC Name:</label>
                            <input type="text" name="pic_name" class="form-control" placeholder="PIC Name"/>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>

                        {{-- PIC Email --}}
                        <div class="col-12 d-flex flex-column form-group p-0">
                            <label class="text-color-text-hierarchy-2">PIC Email:</label>
                            <input type="text" name="pic_email" class="form-control" placeholder="PIC Email"/>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                    </div>
                    <div class="col-6 m-0 py-0 pr-0">
                        {{-- Salary --}}
                        <div class="col-12 d-flex flex-column form-group p-0">
                            <label class="text-color-text-hierarchy-2">Salary:</label>
                            <input type="text" name="salary" data-type='currency' class="form-control" placeholder="Salary"/>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        {{-- Join Date --}}
                        <div class="col-12 d-flex flex-column form-group p-0">
                            <label class="text-color-text-hierarchy-2">Join Date:</label>
                            <input type="text" name="join_date" class="form-control w-100" readonly placeholder="Join Date"/>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                    </div>

                    {{-- Notes --}}
                    <div class="col-12 d-flex flex-column form-group p-0">
                        <label class="text-color-text-hierarchy-2">Notes:</label>
                        <textarea name="note" class="form-control" placeholder="Notes"></textarea>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    <div class="col-12 d-flex flex-column form-group p-0 mb-4">
                        <span class="text-color-main-text font-size-heading-4">Set up email content</span>
                    </div>

                    {{-- Subject --}}
                    <div class="col-12 d-flex flex-column form-group p-0">
                        <label class="text-color-text-hierarchy-2">Subject:</label>
                        <input type="text" name="subject" class="form-control" placeholder="Add Subject">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    {{-- Content --}}
                    <div class="col-12 d-flex flex-column form-group p-0">
                        <label class="text-color-text-hierarchy-2">Content:</label>
                        <textarea class="form-control summernote" name="content"></textarea>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    <div class="col-12 d-flex gap-8 m-0 p-0">
                        <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                        <button type="submit" form="formHire" id="btn-hire" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button>
                    </div>

                    <div class="col-12 form-group m-0 p-0">
                        <input type="hidden" name="iid">
                        <input type="hidden" name="vid">
                        <input type="hidden" name="cid">
                        <input type="hidden" name="cemail">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
