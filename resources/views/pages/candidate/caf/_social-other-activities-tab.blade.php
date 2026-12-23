{{-- Content Tab Social & Other Activities --}}
<div class="tab-pane fade m-0 p-0 show" id="social-other-activities" role="tabpanel" aria-labelledby="social-other-activities-tab">
    <form id="form-social-other-activities" autocomplete="off">
        <div class="row m-0 p-0">
            <div class="col-12 d-flex flex-column m-0 pt-0 pb-8 px-0">
                <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-5 px-0">Social & Other Activities</h5>
                <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
            </div>

            <div class="col-12 row m-0 px-0">
                {{-- Activities in the spare time --}}
                <div class="col-12 col-lg-6 form-group pl-0 mb-8">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Activities in the spare time</label>
                    <textarea class="form-control tagify" name="activities_spare_time" id="activities_spare_time" placeholder="Activities in the spare time"></textarea>
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>

                {{-- Name of Online Media, Newspapers, Magazine Or Book you read --}}
                <div class="col-12 col-lg-6 form-group pr-0 mb-8">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Name of Online Media, Newspapers, Magazine Or Book you read</label>
                    <textarea class="form-control tagify" name="media_or_book" id="media_or_book" placeholder="Name of Online Media, Newspapers, Magazine Or Book you read"></textarea>
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
            </div>

            <div class="col-12 m-0 px-0" id="social_other_activities_repeater">
                <div data-repeater-list="social_other_activities_repeater">
                    <div data-repeater-item>
                        {{-- remove --}}
                        <div class="separator separator-danger text-color-primary-red font-size-heading-2 cursor-pointer my-8" data-repeater-delete="employment_history_repeater" type="button" value="Delete">Remove Employment History</div>

                        <div class="d-flex gap-24">
                            {{-- Organization --}}
                            <div class="form-group flex-root w-40 mb-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0 social_other_activities_label" style="display: none;">Organization</label>
                                <input type="text" class="form-control" name="organization" placeholder="Organization">
                                <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                            </div>

                            {{-- Position --}}
                            <div class="form-group flex-root w-30 mb-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0 social_other_activities_label" style="display: none;">Position</label>
                                <input type="text" class="form-control" name="position" placeholder="Position">
                                <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                            </div>

                            {{-- Period --}}
                            <div class="form-group flex-root w-0 mb-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0 social_other_activities_label" style="display: none;">Period</label>
                                <div class="d-flex gap-24">
                                    <input type="text" class="form-control month-picker start_year cursor-pointer" name="start_year" placeholder="From" readonly>
                                    <input type="text" class="form-control month-picker end_year cursor-pointer" name="end_year" placeholder="To" readonly>
                                </div>
                                <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                            </div>
                        </div>

                    </div>
                </div>
                
                {{-- add --}}
                <div class="separator separator-primary text-color-primary-blue-500 font-size-heading-2 cursor-pointer my-10" data-repeater-create="social_other_activities_repeater" type="button">Add more Social & Other Activities</div>
            </div>

            <div class="col-12 form-group d-flex gap-24 justify-content-end m-0 pt-10 pb-0 px-0">
                <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium back" data-tab="vacancy-details-tab">Prev</button>
                <button type="submit" form="form-social-other-activities" class="btn btn-primary btn-300 font-size-content-label-medium next">Save & Next</button>
            </div>
        </div>
    </form>
</div>