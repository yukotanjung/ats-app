{{-- modal Offer Candidate --}}
<div class="modal fade" id="modalAssignToFPTK" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-body m-0 p-0">
                <div id="loading-oc" class="text-center w-100 py-20">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <div class="row m-0 mb-4 p-0 w-100" id="offer-candidate" style="display: none;">
                    <div class="col-12 d-flex flex-column align-items-center mb-8" id="oc_candidate"></div>

                    <div class="col-12">
                        <form id="formAssignToFPTK" class="row m-0 p-0" autocomplete="off">
                            <input type="hidden" name="vacid">
                            <input type="hidden" name="cid">

                            <div class="col-12 form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Source</label>
                                <select name="c_source" id="c_source" class="form-control select2" data-placeholder="Choose Source">
                                    <option></option>
                                </select>
                            </div>
                            <div class="col-12 d-flex flex-column form-group mt-0 mb-8 p-0">
                                <div class="input-icon mb-2">
                                    <input name="search" value="" type="text" class="form-control border-radius-8" placeholder="Search...">
                                    <span>
                                        <i class="flaticon2-search-1 icon-md"></i>
                                    </span>
                                </div>
                                <div class="overflow-y-auto" style="height: 255px">
                                    <table id="listFPTKCandidate" class="w-100"></table>
                                </div>
                            </div>

                            <div class="col-12 d-flex m-0 p-0 gap-8">
                                <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                                <button type="submit" id="btn-assign-to-fptk" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
