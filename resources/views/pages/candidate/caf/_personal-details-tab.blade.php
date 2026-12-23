{{-- Content Tab Personal Details --}}
<div class="tab-pane fade m-0 p-0 active show" id="personal-details" role="tabpanel" aria-labelledby="personal-details-tab">
    <form id="form-personal-details" autocomplete="off">
        <div class="row m-0 p-0">
            <div class="col-12 d-flex flex-column m-0 pt-0 pb-8 px-0">
                <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-5 px-0">Personal Details</h5>
                <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
            </div>

            <div class="col-12 row m-0 px-0">
                {{-- Full Name --}}
                <div class="col-12 col-lg-6 form-group pl-0 mb-8 h-100">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Full Name</label>
                    <input type="text" class="form-control" name="full_name" id="full_name" placeholder="Full Name">
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
                {{-- Marital Status --}}
                <div class="col-12 col-lg-6 form-group pr-0 mb-8 h-100">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Marital Status</label>
                    <select class="form-control select2 w-100" name="marital" id="marital" data-placeholder="Single, Married">
                        <option></option>
                        <option value="">All</option>
                        <option value="1">Single</option>
                        <option value="2">Engaged</option>
                        <option value="3">Married</option>
                        <option value="4">Divorced</option>
                        <option value="5">Widow/(er)</option>
                    </select>  
                    {{-- if married --}}
                    <div class="mt-6 w-100" id="marital_add" style="display: none;">
                        <div class="d-flex gap-24">
                            <div class="flex-root w-0">
                                <input type="text" class="form-control" name="marital_place" id="marital_place" placeholder="Place">
                            </div>
                            <div class="flex-root w-0">
                                <input type="text" class="form-control" name="marital_year" id="marital_year" placeholder="Year">
                            </div>
                            <div class="flex-root w-0">
                                <input type="text" class="form-control" name="marital_children" id="marital_children" placeholder="No. of Children">
                            </div>
                        </div>
                    </div>
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
            </div>
            <div class="col-12 row m-0 px-0">
                {{-- Gender --}}
                <div class="col-12 col-lg-6 form-group pl-0 mb-8 h-100">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Gender</label>
                    <select class="form-control select2 w-100" name="gender" id="gender" data-placeholder="Gender">
                        <option></option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
                {{-- Driving License --}}
                <div class="col-12 col-lg-6 form-group pr-0 mb-8 h-100">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Driving License</label>
                    <div class="checkbox-inline">
                        <label class="checkbox checkbox-outline font-size-paragraphs-caption checkbox-primary checkbox-lg">
                            <input type="checkbox" name="driving_license[]" value="A"/>
                            <span></span>
                            A
                        </label>
                        <label class="checkbox checkbox-outline font-size-paragraphs-caption checkbox-primary checkbox-lg">
                            <input type="checkbox" name="driving_license[]" value="B"/>
                            <span></span>
                            B
                        </label>
                        <label class="checkbox checkbox-outline font-size-paragraphs-caption checkbox-primary checkbox-lg">
                            <input type="checkbox" name="driving_license[]" value="B1"/>
                            <span></span>
                            B1
                        </label>
                        <label class="checkbox checkbox-outline font-size-paragraphs-caption checkbox-primary checkbox-lg">
                            <input type="checkbox" name="driving_license[]" value="C"/>
                            <span></span>
                            C
                        </label>
                    </div>
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
            </div>
            <div class="col-12 row m-0 px-0">
                {{-- Place & Date of Birth --}}
                <div class="col-12 col-lg-6 form-group pl-0 mb-8 h-100">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Place & Date of Birth</label>
                    <div class="d-flex gap-24">
                        <input type="text" class="form-control" name="birth_place" id="birth_place" placeholder="Place">
                        <input type="text" class="form-control" name="tmp_birth_date" id="tmp_birth_date" placeholder="Date" readonly>
                    </div>
                    <input type="hidden" class="form-control" name="birth_date" id="birth_date">
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
                {{-- Owned Vehicle --}}
                <div class="col-12 col-lg-6 form-group pr-0 mb-8 h-100">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Owned Vehicle</label>
                    <div class="d-flex gap-24">
                        <div class="flex-root">
                            <select class="form-control select2 w-100" name="owned_vehicle" id="owned_vehicle" data-placeholder="Owned Vehicle">
                                <option></option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        {{-- If yes --}}
                        <div class="flex-root" id="owned_vehicle_add" style="display: none;">
                            <div class="checkbox-inline">
                                <label class="checkbox checkbox-outline font-size-paragraphs-caption checkbox-primary checkbox-lg">
                                    <input type="checkbox" name="owned_vehicle_type[]" value="motor"/>
                                    <span></span>
                                    Motor
                                </label>
                                <label class="checkbox checkbox-outline font-size-paragraphs-caption checkbox-primary checkbox-lg">
                                    <input type="checkbox" name="owned_vehicle_type[]" value="car"/>
                                    <span></span>
                                    Car
                                </label>
                            </div>                  
                        </div>
                    </div>
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
            </div>
            <div class="col-12 row m-0 px-0">
                {{-- Current Address --}}
                <div class="col-12 col-lg-6 form-group pl-0 mb-8 h-100">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Current Address</label>
                    <input type="text" class="form-control" name="current_address" id="current_address" placeholder="Current Address">
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
                {{-- Residential Status --}}
                <div class="col-12 col-lg-6 form-group pr-0 mb-8 h-100">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Residential Status</label>
                    <select class="form-control select2 w-100" name="residential_status" id="residential_status" data-placeholder="Residential Status">
                        <option></option>
                        <option value="0">Rent</option>
                        <option value="1">Owner</option>
                        <option value="2">Living with Family</option>
                    </select>
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
            </div>
            <div class="col-12 row m-0 px-0">
                {{-- Mobile Phone Number --}}
                <div class="col-12 col-lg-6 form-group pl-0 mb-8 h-100">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Mobile Phone Number</label>
                    <input type="text" class="form-control" name="mobile_phone_number" id="mobile_phone_number" placeholder="Mobile Phone Number">
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>

                {{-- Heavy Illness --}}
                <div class="col-12 col-lg-6 form-group pr-0 mb-8 h-100">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Heavy Illness</label>
                    <div class="d-flex gap-24">
                        <div class="flex-root">
                            <select class="form-control select2 w-100" name="heavy_illness" id="heavy_illness" data-placeholder="Heavy Illness">
                                <option></option>
                                <option value="0">Yes</option>
                                <option value="1">No</option>
                            </select>
                        </div>
                        {{-- If yes --}}
                        <div class="flex-root" id="heavy_illness_add" style="display: none;">
                            <input type="text" class="form-control" name="heavy_illness_desc" id="heavy_illness_desc" placeholder="Specify">
                        </div>
                    </div>
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
            </div>
            <div class="col-12 row m-0 px-0">
                {{-- Email Address --}}
                <div class="col-12 col-lg-6 form-group pl-0 mb-8 h-100">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Email Address</label>
                    <input type="text" class="form-control" name="email_address" id="email_address" placeholder="Email Address">
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>

                {{-- Heavy Accident Record --}}
                <div class="col-12 col-lg-6 form-group pr-0 mb-8 h-100">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Heavy Accident Record</label>
                    <div class="d-flex gap-24">
                        <div class="flex-root">
                            <select class="form-control select2 w-100" name="heavy_accident_record" id="heavy_accident_record" data-placeholder="Heavy Accident Record">
                                <option></option>
                                <option value="0">Yes</option>
                                <option value="1">No</option>
                            </select>
                        </div>
                        {{-- If yes --}}
                        <div class="flex-root" id="heavy_accident_record_add" style="display: none;">
                            <input type="text" class="form-control cursor-pointer" name="heavy_accident_record_my" id="heavy_accident_record_my" placeholder="mm/yyyy" readonly>
                        </div>
                    </div>
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
            </div>
            <div class="col-12 row m-0 px-0">
                <div class="col-12 col-lg-6 row m-0 pl-0 mb-8 h-100">
                    {{-- Ethnic / Race --}}
                    <div class="col-6 m-0 pl-0 h-100">
                        <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Ethnic / Race</label>
                        <select class="form-control select2 w-100" name="ethnic" id="ethnic" data-placeholder="Ethnic / Race">
                            <option></option>
                        </select>
                        <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                    </div>
                    {{-- Religion --}}
                    <div class="col-6 m-0 pr-0 h-100">
                        <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Religion</label>
                        <select class="form-control select2 w-100" name="religion" id="religion" data-placeholder="Religion">
                            <option></option>
                            <option value="">All</option>
                            <option value="1">Christian</option>
                            <option value="2">Catholic</option>
                            <option value="3">Moslem</option>
                            <option value="4">Buddhist</option>
                            <option value="5">Hindu</option>
                            <option value="6">Confucian</option>
                            <option value="7">Others</option>
                        </select>
                        <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                    </div>
                </div>
                {{-- Smoking --}}
                <div class="col-12 col-lg-6 form-group pr-0 mb-8 h-100">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Smoking</label>
                    <select class="form-control select2 w-100" name="smoking" id="smoking" data-placeholder="Smoking">
                        <option></option>
                        <option value="1">Yes</option>
                        <option value="0">No</option>
                    </select>  
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
            </div>

            <div class="col-12 form-group text-right m-0 pt-10 pb-0 px-0">
                {{-- <button type="button" class="btn btn-primary btn-300 font-size-content-label-medium back">Prev</button> --}}
                <button type="submit" form="form-personal-details" class="btn btn-primary btn-300 font-size-content-label-medium next">Save & Next</button>
            </div>
        </div>
    </form>
</div>