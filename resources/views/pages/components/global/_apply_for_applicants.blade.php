<div class="modal fade" id="modalApplyForApplicants" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-0 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Explore Candidate</h5>
                    <p class="color-main-text font-size-heading-4 text-center m-0 p-0">Find multiple applicants for your vacancy</p>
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
                <form id="formApplyForApplicant" class="row m-0 my-0 p-0" autocomplete="off">
                    {{-- <div class="row m-0 p-0">
                        <div class="col-12 form-group d-flex flex-column m-0 mb-4 p-0">
                            <label class="text-color-text-2 font-size-heading-4">Branch</label>
                            <select name="afa_branch_id" class="form-control select2" data-placeholder="Choose Branch">
                                <option></option>
                            </select>
                        </div>
                        <div class="col-12 form-group d-flex flex-column m-0 mb-4 p-0">
                            <label class="text-color-text-2 font-size-heading-4">Department</label>
                            <select name="afa_department_id" class="form-control select2" data-placeholder="Choose Department">
                                <option></option>
                            </select>
                        </div>
                        <div class="col-12 form-group d-flex flex-column m-0 mb-4 p-0">
                            <label class="text-color-text-2 font-size-heading-4">Division</label>
                            <select name="afa_division_id" id="afa_division_id" class="form-control select2" data-placeholder="Choose Division">
                                <option></option>
                            </select>
                        </div>
                        <div class="col-12 form-group d-flex flex-column m-0 mb-4 p-0">
                            <label class="text-color-text-2 font-size-heading-4">Vacancy</label>
                            <select name="afa_vacancy_id" id="afa_vacancy_id" class="form-control select2" data-placeholder="Choose Vacancy">
                                <option></option>
                            </select>
                        </div>

                        <div class="col-12 d-flex gap-8 mt-8 p-0">
                            <button type="button" onclick="$('#formApplyForApplicant .select2').val('').change();" class="btn btn-outline-warning flex-root border-radius-8 font-size-content-label-medium">Reset</button>
                            <button type="submit" form="formApplyForApplicant" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Select Vacancy</button>
                        </div>
                    </div> --}}

                    <div class="col-12 d-flex flex-column form-group mt-0 mb-5 p-0">
                        <div class="input-icon mb-5">
                            <input name="search" value="" type="text" class="form-control border-radius-8" placeholder="Search...">
                            <span>
                                <i class="flaticon2-search-1 icon-md"></i>
                            </span>
                        </div>
                        <div class="overflow-y-auto" style="height: 320px">
                            <table id="listFPTKActive" class="w-100"></table>
                        </div>
                    </div>

                    <div class="col-12 d-flex m-0 p-0 gap-8">
                        <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                        <button type="button" onclick="$('#formApplyForApplicant input[name=vid]').prop('checked',false);" class="btn btn-outline-warning flex-root border-radius-8 font-size-content-label-medium">Reset</button>
                        <button type="submit" form="formApplyForApplicant" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Select Vacancy</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
