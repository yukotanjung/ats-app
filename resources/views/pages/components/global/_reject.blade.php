<div class="modal fade" id="modalRejectForm" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24">
            <div class="pt-7 px-7">
                <div class="d-flex justify-content-end mb-1">
                    <button type="button" class="btn" data-dismiss="modal" aria-label="Close">
                        <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                            <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2"/>
                        </svg>
                    </button>
                </div>
                <div class="d-flex flex-column align-items-center">
                    <h2 class="modal-title color-main-text font-size-heading-1 font-weight-bold mb-3 p-0 text-center">Reject Candidate</h2>
                    <p class="text-color-main-text font-size-heading-4 text-center m-0 p-0">Please select the reason of why this candidate is rejected</p>
                </div>
            </div>
            <div class="modal-body pb-7 px-12">
                <form id="rejectForm" class="form m-0 p-0">
                    <div class="form-group mt-0 mb-8 mx-0 p-0">
                        <label class="font-size-paragraphs-caption">Select Reason</label>
                        <input type="hidden" id="full_name" name="full_name" value="">
                        <input type="hidden" id="email" name="email" value="">
                        <select name="reason_desc" id="reason_desc" class="form-control select2 w-100" data-placeholder="Underqualified, Salary Expectation Too High">
                            <option></option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    <div class="d-flex justify-content-between gap-24 m-0 p-0">
                        <button type="button" class="btn btn-outline-primary border-radius-8 font-size-content-label-medium flex-root" data-dismiss="modal" aria-label="Close">Cancel</button>
                        <button type="submit" form="rejectForm" class="btn btn-primary text-white border-radius-8 font-size-content-label-medium flex-root">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
