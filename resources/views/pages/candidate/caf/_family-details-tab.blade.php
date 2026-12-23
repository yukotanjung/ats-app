{{-- Content Tab Family Details --}}
<div class="tab-pane fade m-0 p-0 show" id="family-details" role="tabpanel" aria-labelledby="family-details-tab">
    <form id="form-family-details" autocomplete="off">
        <div class="row m-0 p-0">
            <div class="col-12 d-flex flex-column m-0 pt-0 pb-8 px-0">
                <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-5 px-0">Family Details</h5>
                <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
            </div>

            <div class="col-12 m-0 px-0" id="family_details_repeater">
                <div data-repeater-list="family_details_repeater">
                    <div data-repeater-item>
                        {{-- remove --}}
                        <div class="separator separator-danger text-color-primary-red font-size-heading-2 cursor-pointer mt-10 mb-14" data-repeater-delete="family_details_repeater" type="button" value="Delete">Remove Family</div>

                        <div class="row m-0 px-0 w-100">
                            {{-- Name --}}
                            <div class="col-12 col-lg-6 form-group pl-0 mb-8 h-100">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Name</label>
                                <input type="text" class="form-control name" name="name" placeholder="Name">
                                <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                            </div>
            
                            {{-- Education --}}
                            <div class="col-12 col-lg-6 form-group pr-0 mb-8 h-100">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Education</label>
                                <select class="form-control select2 w-100 education" name="education" data-placeholder="Education">
                                    <option></option>
                                </select>
                                <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                            </div>
                        </div>
                        <div class="row m-0 px-0 w-100">
                            {{-- Gender --}}
                            <div class="col-12 col-lg-6 form-group pl-0 mb-8 h-100">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Gender</label>
                                <select class="form-control select2 w-100 gender" name="gender" data-placeholder="Gender">
                                    <option></option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                                <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                            </div>
            
                            <div class="col-12 col-lg-6 row m-0 pr-0 mb-8 h-100">
                                {{-- Occupation --}}
                                <div class="col-6 form-group m-0 pl-0 h-100">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Occupation</label>
                                    <input type="text" class="form-control occupation" name="occupation" placeholder="Occupation">
                                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                                </div>
                                {{-- Company --}}
                                <div class="col-6 form-group m-0 pr-0 h-100">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Company</label>
                                    <input type="text" class="form-control company" name="company" placeholder="Company">
                                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                                </div>
                            </div>
                        </div>
                        <div class="row m-0 px-0 w-100">
                            {{-- Place & Date of Birth --}}
                            <div class="col-12 col-lg-6 form-group pl-0 mb-8 h-100">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Place & Date of Birth</label>
                                <div class="d-flex gap-24">
                                    <input type="text" class="form-control" name="birth_place" placeholder="Place">
                                    <input type="text" class="form-control tmp_birth_date" name="tmp_birth_date" placeholder="Date" readonly>
                                </div>
                                <input type="hidden" class="form-control birth_date" name="birth_date" readonly>
                                <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                            </div>
            
                            {{-- Relationship --}}
                            <div class="col-12 col-lg-6 form-group pr-0 mb-8 h-100">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Relationship</label>
                                <select class="form-control select2 w-100 relationship" name="relationship" data-placeholder="Relationship">
                                    <option></option>
                                    <option value="1">Mother</option>
                                    <option value="2">Father</option>
                                    <option value="3">Husband</option>
                                    <option value="4">Wife</option>
                                    <option value="5">Child</option>
                                    <option value="6">Brother</option>
                                    <option value="7">Sister</option>
                                    <option value="8">Grand Father</option>
                                    <option value="9">Grand Mother</option>
                                </select>
                                <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- add --}}
                <div class="separator separator-primary text-color-primary-blue-500 font-size-heading-2 cursor-pointer my-10" data-repeater-create="family_details_repeater" type="button">Add more Family</div>
            </div>

            <div class="col-12 form-group d-flex gap-24 align-items-right m-0 pt-10 pb-0 px-0">
                <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium back" data-tab="personal-details-tab">Prev</button>
                <button type="submit" form="form-family-details" class="btn btn-primary btn-300 font-size-content-label-medium next">Save & Next</button>
            </div>
        </div>
    </form>
</div>