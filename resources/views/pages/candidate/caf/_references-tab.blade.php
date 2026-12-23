{{-- Content Tab References --}}
<div class="tab-pane fade m-0 p-0 show" id="references" role="tabpanel" aria-labelledby="references-tab">
    <form id="form-references" autocomplete="off">
        <div class="row m-0 p-0">
            <div class="col-12 d-flex flex-column m-0 pt-0 pb-8 px-0">
                <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-5 px-0">References</h5>
                <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
            </div>

            <div class="col-12 m-0 px-0" id="references_repeater">
                <div data-repeater-list="references_repeater">
                    <div data-repeater-item>
                        {{-- remove --}}
                        <div class="separator separator-danger text-color-primary-red font-size-heading-2 cursor-pointer mt-10 mb-14" data-repeater-delete="references_repeater" type="button" value="Delete">Remove References</div>

                        <div class="row m-0 px-0 w-100">
                            {{-- Name --}}
                            <div class="col-12 col-lg-6 form-group pl-0 mb-8">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Name</label>
                                <input type="text" class="form-control name" name="name" placeholder="Name">
                                <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                            </div>
            
                            {{-- Address --}}
                            <div class="col-12 col-lg-6 form-group pr-0 mb-8">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Address</label>
                                <input type="text" class="form-control address" name="address" placeholder="Address">
                                <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                            </div>
                        </div>
                        <div class="row m-0 px-0 w-100">
                            <div class="col-12 col-lg-6 form-group row m-0 pl-0 mb-8">
                                {{-- Company --}}
                                <div class="col-6 m-0 pl-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Company</label>
                                    <input type="text" class="form-control company" name="company" placeholder="Company">
                                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                                </div>

                                {{-- Position --}}
                                <div class="col-6 form-group m-0 pr-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Position</label>
                                    <input type="text" class="form-control position" name="position" placeholder="Position">
                                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                                </div>
                            </div>

                            <div class="col-12 col-lg-6 row m-0 pr-0 mb-8">
                                {{-- Relationship --}}
                                <div class="col-6 form-group m-0 pl-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Relationship</label>
                                    <input type="text" class="form-control relationship" name="relationship" placeholder="Relationship">
                                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                                </div>

                                {{-- Phone --}}
                                <div class="col-6 form-group m-0 pr-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Phone</label>
                                    <input type="text" class="form-control phone" name="phone" placeholder="Phone">
                                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- add --}}
                <div class="separator separator-primary text-color-primary-blue-500 font-size-heading-2 cursor-pointer my-10" data-repeater-create="references_repeater" type="button">Add more References</div>
            </div>

            <div class="col-12 form-group d-flex gap-24 justify-content-end m-0 pt-10 pb-0 px-0">
                <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium back" data-tab="social-other-activities-tab">Prev</button>
                <button type="submit" form="form-references" class="btn btn-primary btn-300 font-size-content-label-medium">Submit</button>
            </div>
        </div>
    </form>
</div>