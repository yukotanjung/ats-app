{{-- Content Tab Training / Courses --}}
<div class="tab-pane fade m-0 p-0 show" id="training-courses" role="tabpanel" aria-labelledby="training-courses-tab">
    <form id="form-training-courses" autocomplete="off">
        <div class="row m-0 p-0">
            <div class="col-12 d-flex flex-column m-0 pt-0 pb-8 px-0">
                <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-5 px-0">Training / Courses</h5>
                <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
            </div>

            <div class="col-12 m-0 px-0" id="training_courses_repeater">
                <div data-repeater-list="training_courses_repeater">
                    <div data-repeater-item>
                        {{-- remove --}}
                        <div class="separator separator-danger text-color-primary-red font-size-heading-2 cursor-pointer mt-10 mb-14" data-repeater-delete="training_courses_repeater" type="button" value="Delete educations">Remove Training / Courses</div>

                        <div class="row m-0 px-0 w-100">
                            {{-- Name of Training / Courses --}}
                            <div class="col-12 col-lg-6 row m-0 pl-0 mb-8">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Name of Training / Courses</label>
                                <input type="text" class="form-control name" name="name" placeholder="Name of Training / Courses">
                                <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                            </div>
                            
                            {{--  Year --}}
                            <div class="col-12 col-lg-6 form-group pr-0 mb-8">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Period</label>
                                <div class="d-flex gap-24">
                                    <input type="text" class="form-control month-picker start_year" name="start_year" placeholder="From" readonly>
                                    <input type="text" class="form-control month-picker end_year" name="end_year" placeholder="To" readonly>
                                </div>
                                <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                            </div>
                        </div>
                        <div class="row m-0 px-0 w-100">
                            {{--  Held by --}}
                            <div class="col-12 col-lg-6 form-group pl-0 mb-8">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Held by</label>
                                <input type="text" class="form-control held_by" name="held_by" placeholder="Held by">
                                <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                            </div>
            
                            {{--  Certificate --}}
                            <div class="col-12 col-lg-6 form-group pr-0 mb-8">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Certificate</label>
                                <select class="form-control select2 w-100 certificate" name="certificate" data-placeholder="Certificate">
                                    <option></option>
                                    <option value="Y">Any</option>
                                    <option value="N">None</option>
                                </select>
                                <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                            </div>
                        </div>
                        <div class="row m-0 px-0 w-100">
                            {{-- Place --}}
                            <div class="col-12 col-lg-6 row m-0 pl-0 mb-8">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Place</label>
                                <input type="text" class="form-control place" name="place" placeholder="Place">
                                <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- add --}}
                <div class="separator separator-primary text-color-primary-blue-500 font-size-heading-2 cursor-pointer my-10" data-repeater-create="training_courses_repeater" type="button">Add more Training / Courses</div>
            </div>

            <div class="col-12 form-group d-flex gap-24 justify-content-end m-0 pt-10 pb-0 px-0">
                <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium back" data-tab="education-background-tab">Prev</button>
                <button type="submit" form="form-training-courses" class="btn btn-primary btn-300 font-size-content-label-medium next">Save & Next</button>
            </div>
        </div>
    </form>
</div>