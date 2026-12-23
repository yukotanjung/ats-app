<div class="modal fade" id="modalOfferCandidate" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24">
            <div class="modal-body pb-10 px-10">
                <div id="loading-oc" class="text-center w-100 py-20">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <div class="row m-0 p-0 w-100" id="offer-candidate" style="display: none;">
                    <div class="col-12 mb-10">
                        <div class="d-flex flex-column align-items-center" id="headerOfferCandidate">
                        </div>
                    </div>
    
                    <form id="offerCandidateForm" class="form col-12 m-0 p-0">
                        <input type="hidden" id="offer_job-candidate_id" name="candidate_id">
                        <div class="form-group row mt-0 mb-5">
                            <div class="col-12 col-form-label m-0">
                                <b style="font-size:13px">Please choose the vacancy you want to offer</b>
                                <p class="text-color-miscellanous font-size-content-caption mt-5">Vacancy List</p>
                                <div style="height: 255px;overflow-y: auto;">
                                    <table id="listVacancyOfferCandidate" style="width:100%"></table>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between gap-24 m-0 p-0">
                            <button type="button" class="btn btn-outline-primary border-radius-8 font-size-content-label-medium flex-root" data-dismiss="modal" aria-label="Close">Cancel</button>
                            <button type="submit" form="offerCandidateForm" class="btn btn-primary text-white border-radius-8 font-size-content-label-medium flex-root">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- modal Offer Candidate --}}
{{-- <div class="modal fade" id="modalOfferCandidate" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-body m-0 p-0">
                <div id="loading-oc" class="text-center w-100 py-20">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <div class="row m-0 mb-4 p-0 w-100" id="offer-candidate" style="display: none;">
                    <div class="col-12 d-flex flex-column align-items-center mb-8" id="headerOfferCandidate"></div>

                    <div class="col-12">
                        <form id="formOfferCandidate" class="row m-0 p-0">
                            <input type="hidden" name="cid">
        
                            <div class="col-12 d-flex flex-column form-group mt-0 mb-8 p-0">
                                <span class="font-size-content-text-strong font-weight-bold mb-4">Please choose the vacancy you want to offer</span>
                                <label class="text-color-text-hierarchy-2 font-size-content-label mb-4">Vacancy List</label>
                                <div class="input-icon mb-2">
                                    <input name="search" value="" type="text" class="form-control border-radius-8" placeholder="Search...">
                                    <span>
                                        <i class="flaticon2-search-1 icon-md"></i>
                                    </span>
                                </div>
                                <div class="overflow-y-auto" style="height: 255px">
                                    <table id="listOfferCrf" class="w-100"></table>
                                </div>
                            </div>

                            <div class="col-12 d-flex m-0 p-0 gap-8">
                                <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                                <button type="submit" id="btn-offer" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}
