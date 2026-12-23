<div class="modal fade" id="modalCandidateManagementFilter" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Filters</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2"
                            stroke-linecap="round" />
                        <path
                            d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z"
                            stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 p-0">
                <form id="formCandidateManagementFilter" class="row m-0 my-4 p-0" autocomplete="off">
                    <div class="row m-0 p-0">
                        {{-- <div class="col-6 form-group d-flex flex-column">
                            <label class="text-color-text-2 font-size-heading-4">Mika Type</label>
                            <select name="cmf_type" class="form-control select2" data-placeholder="Choose Mika Type">
                                <option></option>
                                <option value="hospital" data-id="2">Hospital</option>
                                <option value="corporate" data-id="1">Corporate</option>
                            </select>
                        </div>
                        <div class="col-6 form-group d-flex flex-column">
                            <label class="text-color-text-2 font-size-heading-4">Branch</label>
                            <select name="cmf_branch_id" class="form-control select2" data-placeholder="Choose Branch">
                                <option></option>
                            </select>
                        </div> --}}
                        <div class="col-6 form-group d-flex flex-column">
                            <label class="text-color-text-2 font-size-heading-4">Department</label>
                            <select name="cmf_department_id" id="cmf_department_id" class="form-control select2" data-placeholder="Choose Department">
                                <option></option>
                            </select>
                        </div>
                        {{-- <div class="col-6 form-group d-flex flex-column">
                            <label class="text-color-text-2 font-size-heading-4">Division</label>
                            <select name="cmf_division_id" id="cmf_division_id" class="form-control select2" data-placeholder="Choose Division">
                                <option></option>
                            </select>
                        </div> --}}
                        <div class="col-6 form-group d-flex flex-column">
                            <label class="text-color-text-2 font-size-heading-4">Vacancy</label>
                            <select name="cmf_vacancy_id" id="cmf_vacancy_id" class="form-control select2" data-placeholder="Choose Vacancy">
                                <option></option>
                            </select>
                        </div>
                        {{-- <div class="col-6 form-group d-flex flex-column">
                            <label class="text-color-text-2 font-size-heading-4">Match Status</label>
                            <select name="cmf_filter" class="form-control select2" data-placeholder="Choose Match Status">
                                <option></option>
                                <option value="qualified">Qualified</option>
                                <option value="unqualified">Unqualified</option>
                            </select>
                        </div> --}}
                        <div class="col-6 form-group d-flex flex-column">
                            <label class="text-color-text-2 font-size-heading-4">Candidate Status</label>
                            <select name="cmf_status" class="form-control select2" data-placeholder="Choose Candidate Status">
                                <option></option>
                                <option value="open">Open</option>
                                <option value="lock">Lock</option>
                                <option value="process">Process</option>
                                <option value="failed">Failed</option>
                                <option value="hired">Hired</option>
                            </select>
                        </div>
                        <div class="col-6 form-group d-flex flex-column">
                            <label class="text-color-text-2 font-size-heading-4">Gender</label>
                            <select name="cmf_gender" class="form-control select2" data-placeholder="Choose Gender">
                                <option></option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="col-6 form-group d-flex flex-column">
                            <label class="text-color-text-2 font-size-heading-4">Education</label>
                            <select name="cmf_educ" id="cmf_educ" class="form-control select2" data-placeholder="Choose Education">
                                <option></option>
                            </select>
                        </div>
                        <div class="col-6 form-group d-flex flex-column">
                            <label class="text-color-text-2 font-size-heading-4">Major</label>
                            <select name="cmf_major" id="cmf_major" class="form-control select2" data-placeholder="Choose Major">
                                <option></option>
                            </select>
                        </div>
                        {{-- <div class="col-6 form-group d-flex flex-column">
                            <label class="text-color-text-2 font-size-heading-4">Religion</label>
                            <select name="cmf_religion_id" id="cmf_religion_id" class="form-control select2" data-placeholder="Choose Religion">
                                <option></option>
                            </select>
                        </div> --}}
                        <div class="col-6 form-group d-flex flex-column">
                            <label class="text-color-text-2 font-size-heading-4">City</label>
                            <select name="cmf_city_id" id="cmf_city_id" class="form-control select2" data-placeholder="Choose City">
                                <option></option>
                            </select>
                        </div>
                        <div class="col-6 form-group d-flex flex-column">
                            <label class="text-color-text-2 font-size-heading-4">Apply Date</label>
                            <div class="row">
                                <div class="col-6">
                                    <input type="text" class="form-control text" name="min_date" placeholder="DD/MM/YYYY"/>
                                </div>
                                <div class="col-6">
                                    <input type="text" class="form-control text" name="max_date" placeholder="DD/MM/YYYY"/>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="col-6 form-group d-flex flex-column">
                            <label class="text-color-text-2 font-size-heading-4">End Apply Date</label>
                        </div> --}}

                        <div class="col-12 d-flex gap-8 mt-8">
                            <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                            <button type="button" onclick="$('#formCandidateManagementFilter .select2, #formCandidateManagementFilter .text').val('').change();" class="btn btn-outline-warning flex-root border-radius-8 font-size-content-label-medium">Reset</button>
                            <button type="submit" form="formCandidateManagementFilter" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
