{{-- Content Tab Vacancy Details --}}
<div class="tab-pane fade m-0 p-0 show" id="vacancy-details" role="tabpanel" aria-labelledby="vacancy-details-tab">
    <form id="form-vacancy-details" autocomplete="off">
        <div class="row m-0 p-0">
            <div class="col-12 d-flex flex-column m-0 pt-0 pb-8 px-0">
                <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-5 px-0">Vacancy Details</h5>
                <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
            </div>

            <div class="col-12 row m-0 px-0">
                <div class="col-12 col-lg-6 row m-0 pl-0 mb-8">
                    {{-- Job Applied --}}
                    <div class="col-6 form-group m-0 pl-0">
                        <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Job Applied</label>
                        <input type="text" class="form-control disabled" name="job_applied" id="job_applied" placeholder="Job Applied">
                        <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                    </div>
                    {{-- Available to Join --}}
                    <div class="col-6 form-group m-0 pr-0">
                        <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Available to Join</label>
                        <div class="input-icon input-icon-right">
                            <input type="text" class="form-control" name="available_to_join" id="available_to_join" placeholder="Available to Join">
                            <span class="w-auto pr-4">days from notice</span>
                        </div>
                        <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                    </div>
                </div>

                {{-- Willing to be stationed outside Jabodetabek --}}
                <div class="col-12 col-lg-6 form-group pr-0 mb-8">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Willing to be stationed outside Jabodetabek</label>
                    <div class="d-flex gap-24">
                        <div class="flex-root">
                            <select class="form-control select2 w-100" name="outside_jabodetabek" id="outside_jabodetabek" data-placeholder="Willing to be stationed outside Jabodetabek">
                                <option></option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        {{-- If yes --}}
                        <div class="flex-root" id="outside_jabodetabek_add" style="display: none;">
                            <input type="text" class="form-control" name="outside_jabodetabek_except" id="outside_jabodetabek_except" placeholder="Except">
                        </div>
                    </div>
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
            </div>
            <div class="col-12 row m-0 px-0">
                <div class="col-12 col-lg-6 row m-0 pl-0 mb-8">
                    {{-- RC's Name --}}
                    <div class="col-6 form-group m-0 pl-0">
                        <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">RC's Name</label>
                        <input type="text" class="form-control" name="rc_name" id="rc_name" placeholder="RC's Name">
                        <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                    </div>
                    {{-- Referred by (if any) --}}
                    <div class="col-6 form-group m-0 pr-0">
                        <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Referred by (if any)</label>
                        <input type="text" class="form-control" name="referred_by" id="referred_by" placeholder="Referred by (if any)">
                        <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                    </div>
                </div>

                {{-- Willing to be Placed in the position other than mentioned --}}
                <div class="col-12 col-lg-6 form-group pr-0 mb-8">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Willing to be Placed in the position other than mentioned</label>
                    <div class="d-flex gap-24">
                        <div class="flex-root">
                            <select class="form-control select2 w-100" name="placed_other_position" id="placed_other_position" data-placeholder="Willing to be Placed in the position other than mentioned">
                                <option></option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                    </div>
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
            </div>
            <div class="col-12 row m-0 px-0">
                {{-- Minimum expected salary / month ( Rupiah ) --}}
                <div class="col-12 col-lg-6 form-group pl-0 mb-8">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Minimum expected salary / month ( Rupiah )</label>
                    <input type="text" class="form-control disabled" data-type="currency" name="expected_salary" id="expected_salary" placeholder="Minimum expected salary / month ( Rupiah )">
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
                
                {{-- Willing to take contract / temporary job --}}
                <div class="col-12 col-lg-6 form-group pr-0 mb-8">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Willing to take contract / temporary job</label>
                    <div class="d-flex gap-24">
                        <div class="flex-root">
                            <select class="form-control select2 w-100" name="contract_temporary_job" id="contract_temporary_job" data-placeholder="Willing to take contract / temporary job">
                                <option></option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                    </div>
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
            </div>

            <div class="col-12 form-group d-flex gap-24 justify-content-end m-0 pt-10 pb-0 px-0">
                <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium back" data-tab="english-test-tab">Prev</button>
                <button type="submit" form="form-vacancy-details" class="btn btn-primary btn-300 font-size-content-label-medium next">Save & Next</button>
            </div>
        </div>
    </form>
</div>