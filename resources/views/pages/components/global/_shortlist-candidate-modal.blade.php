<div class="modal fade" id="modalShortlistCandidate" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24">
            <div class="modal-body pb-10 px-10">
                <div id="loading-sc" class="text-center w-100 py-20">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <div class="row m-0 p-0 w-100" id="shortlist-candidate" style="display: none;">
                    <div class="col-12 mb-10">
                        <div class="d-flex flex-column align-items-center" id="headerShortlistCandidate">
                        </div>
                    </div>
    
                    <form id="shortlistCandidateForm" class="form col-12 m-0 p-0">
                        <input type="hidden" id="shortlist-candidate_id" name="candidate_id">
                        <div class="form-group row mt-0 mb-5">
                            <div class="col-12 col-form-label m-0">
                                <b style="font-size:13px">Please choose the vacancy you want to shortlist</b>
                                <p class="text-color-miscellanous font-size-content-caption mt-5">Vacancy List</p>
                                <div style="height: 255px;overflow-y: auto;">
                                    <table id="listVacancyShortlistCandidate" style="width:100%"></table>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between gap-24 m-0 p-0">
                            <button type="button" class="btn btn-outline-primary border-radius-8 font-size-content-label-medium flex-root" data-dismiss="modal" aria-label="Close">Cancel</button>
                            <button type="submit" form="shortlistCandidateForm" class="btn btn-primary text-white border-radius-8 font-size-content-label-medium flex-root">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>