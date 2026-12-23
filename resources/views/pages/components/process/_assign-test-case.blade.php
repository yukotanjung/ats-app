{{-- modal assign test case --}}
<div class="modal fade" id="modalAssignTestCase" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24">
            <div class="modal-header bg-primary-blue-100 text-center border-bottom-0 border-radius-top-24 p-4">
                <h5 class="modal-title font-weight-bold w-100 px-0 py-4">Assign Test Case</h5>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20.875 20.875L12.125 12.125M20.875 12.125L12.125 20.875" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                        <path d="M16.5013 31.0834C24.5555 31.0834 31.0846 24.5542 31.0846 16.5001C31.0846 8.44593 24.5555 1.91675 16.5013 1.91675C8.44715 1.91675 1.91797 8.44593 1.91797 16.5001C1.91797 24.5542 8.44715 31.0834 16.5013 31.0834Z" stroke="#ABABAB" stroke-width="2"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body row pt-5 pb-7 px-12">
                <div class="col-12 d-flex flex-column align-items-center m-0 pt-5 pb-8 px-0">
                    <img id="photo-can" class="rounded-circle mb-3 fit-image" src="#" onerror="this.src=window.location.origin+'/media/candidate.png'" width="100" height="100" alt="">
                    <span id="fullname-can" class="text-color-high-contrast font-size-heading-3 pb-2">Pambudi Gunawan</span>
                    <span id="vacan-name" class="text-color-text-2 font-size-heading-4">Graphic Designer</span>
                </div>

                <div class="col-12 d-flex flex-column align-items-center w-100 m-0 pt-5 pb-1 px-0">
                    <form class="w-100 m-0 p-0" id="formAssignTestCase">
                        @csrf
                        <input type="hidden" name="vacancy_id_case" value="">
                        <input type="hidden" name="candidate_id_case" value="">
                        <input type="hidden" name="apply_date_case" value="">
                        <input type="hidden" name="seq_id_case" value="">
                        <input type="hidden" name="table_id" value="">
                        
                        <div class="form-group d-flex flex-column mb-3">
                            <label class="text-color-main-text font-size-content-text pb-2">Select Test Case</label>
                            <select class="form-control form-control-solid select2 w-100" id="select2_search_test_case" name="attachment" data-placeholder="Choose File">
                                <option value="">Choose Test Case</option>

                            </select>
                        </div>

                        <div class="form-group d-flex flex-column mb-8">
                            <label class="text-color-main-text font-size-content-text pb-2">Note</label>
                            <textarea class="form-control text-color-main-text font-size-content-text" rows="6" name="other" placeholder="Type something in here..."></textarea>
                        </div>

                        <div class="form-group d-flex flex-row mb-0">
                            <button type="reset" class="btn btn-outline-primary border-radius-8 font-size-content-label-medium flex-root mr-3" data-dismiss="modal">Cancel</button>
                            <button type="submit" id="send-assessment" class="btn btn-primary border-radius-8 font-size-content-label-medium flex-root">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
