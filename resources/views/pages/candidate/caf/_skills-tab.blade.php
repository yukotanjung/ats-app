{{-- Content Tab Skills --}}
<div class="tab-pane fade m-0 p-0 show" id="skills" role="tabpanel" aria-labelledby="skills-tab">
    <form id="form-skills" autocomplete="off">
        <div class="row m-0 p-0">
            <div class="col-12 d-flex flex-column m-0 pt-0 pb-8 px-0">
                <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-5 px-0">Skills</h5>
                <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
            </div>

            <div class="row m-0 px-0 w-100">
                {{-- Foreign Languages --}}
                <div class="col-12 col-lg-6 form-group pl-0 mb-8">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Foreign Languages</label>
                    <select class="form-control select2-multiple w-100" name="foreign_languages[]" id="foreign_languages" data-placeholder="Bahasa Indonesia, English" multiple="multiple">
                        <option></option>
                    </select>
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>

                {{-- Other Skills --}}
                <div class="col-12 col-lg-6 form-group pr-0 mb-8">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Other Skills</label>
                    <textarea class="form-control tagify" name="other_skills" id="other_skills" placeholder="Microsoft Office, Autocad"></textarea>
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
            </div>

            <div class="col-12 form-group d-flex gap-24 justify-content-end m-0 pt-10 pb-0 px-0">
                <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium back" data-tab="training-courses-tab">Prev</button>
                <button type="submit" form="form-skills" class="btn btn-primary btn-300 font-size-content-label-medium next">Save & Next</button>
            </div>
        </div>
    </form>
</div>