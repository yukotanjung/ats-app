<div class="border border-radius-8">
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        {{-- Tab Employment Details --}}
        <li class="nav-item flex-root bg-light m-0">
            <a class="nav-link active" id="employment-details-tab" href="#">
                {{-- <div>
                    <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto active">1</span>
                </div> --}}
                <div class="mt-auto">
                    <span class="text-color-secondary-blue-600 font-size-content-caption-strong">Employment Details</span> <br>
                    <span class="text-color-text-2 font-size-paragraphs-h6">Set Employment Details</span>
                </div>
            </a>
        </li>

        {{-- Tab Remuneration & Benefits --}}
        {{-- <li class="nav-item flex-root bg-light m-0">
            <a class="nav-link" id="remuneration-benefits-tab" href="#">
                <div>
                    <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto">2</span>
                </div>
                <div class="mt-auto">
                    <span class="text-color-secondary-blue-600 font-size-content-caption-strong">Remuneration & Benefits</span> <br>
                    <span class="text-color-text-2 font-size-paragraphs-h6">Set Information</span>
                </div>
            </a>
        </li> --}}

        {{-- Tab Onboarding Details --}}
        {{-- <li class="nav-item flex-root bg-light m-0">
            <a class="nav-link" id="onboarding-details-tab" href="#">
                <div>
                    <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto">2</span>
                </div>
                <div class="mt-auto">
                    <span class="text-color-secondary-blue-600 font-size-content-caption-strong">Onboarding Details</span> <br>
                    <span class="text-color-text-2 font-size-paragraphs-h6">Set Onboarding Detail's</span>
                </div>
            </a>
        </li> --}}
    </ul>

    <div class="overlay overlay-block w-auto h-auto" id="parent">
        <div class="overlay-wrapper">
            <div class="tab-content m-0 p-8" id="myTabContent">
                {{-- Content Tab Employment Details --}}
                <div class="tab-pane fade m-0 p-0 active show" id="employment-details" role="tabpanel" aria-labelledby="employment-details-tab">
                    <div class="row m-0 p-0">
                        <div class="col-12 d-flex flex-column m-0 pt-0 pb-8 px-0">
                            <h5 class="text-color-secondary-blue-600 font-size-heading-1 my-2">Employment Details</h5>
                            <span class="text-color-secondary-blue-600 font-size-heading-4">Please fill out this form below</span>
                        </div>
                        
                        <form id="form-employment-details" autocomplete="off" class="col-12 row m-0 pt-0 pb-0 px-0">
                            <input type="hidden" name="vacancy_id" id="vacancy_id">
                            <input type="hidden" name="candidate_id" id="candidate_id">
                            <input type="hidden" name="full_name" id="full_name">
                            <input type="hidden" name="candidate_offering_id" id="candidate_offering_id">
                            <input type="hidden" name="department_id" id="department_id">
                            <input type="hidden" name="employer_id" id="employer_id">
        
                            {{-- Employment Type --}}
                            <div class="col-12 col-lg-6 form-group pl-0 mb-3">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Employment Type</label>
                                <select class="form-control select2" name="emp_type" id="emp_type" data-placeholder="Choose Employment Type">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
        
                            {{-- Job Level --}}
                            <div class="col-12 col-lg-6 form-group pl-0 mb-3">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Job Level</label>
                                <select class="form-control select2 select-level" name="job_level" id="job_level" data-placeholder="Choose Job Level">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
        
                            {{-- Start Date --}}
                            <div class="col-12 col-lg-6 form-group pl-0 mb-3">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Start Date</label>
                                <input type="text" id="start_date" name="start_date" class="form-control" readonly placeholder="YYYY-MM-DD"/>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
        
                            {{-- End Date --}}
                            <div class="col-12 col-lg-6 form-group pl-0 mb-3">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">End Date</label>
                                <input type="text" id="end_date" name="end_date" class="form-control" readonly placeholder="YYYY-MM-DD"/>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
        
                            {{-- Due Date --}}
                            <div class="col-12 col-lg-6 form-group pl-0 mb-3">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Due Date</label>
                                <input type="text" id="due_date" name="due_date" class="form-control" readonly placeholder="YYYY-MM-DD"/>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
        
                            {{-- CC User --}}
                            <div class="col-12 col-lg-6 form-group pl-0 mb-3">
                                <label class="text-color-main-text font-size-paragraphs-caption">Email</label>
                                <input type="text" name='email' class="form-control" placeholder="Email"/>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                            
                            {{-- Remuneration --}}
                            <div class="col-12 row m-0 p-0 mt-5">
                                <div class="col-12 row m-0 p-0">
                                    <h5 class="font-weight-bold">Remunerations</h5>
                                </div>
        
                                {{-- Base Salary --}}
                                <div class="col-12 col-lg-6 form-group pl-0 mb-3">
                                    <label class="text-color-main-text font-size-paragraphs-caption">Base Salary</label>
                                    <input type="text" name='base_salary' data-type="currency" class="form-control" placeholder="Base Salary"/>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
        
                                {{-- Position Allowance--}}
                                <div class="col-12 col-lg-6 form-group pl-0 mb-3" id="position_allowance">
                                    <label class="text-color-main-text font-size-paragraphs-caption">Position Allowance</label>
                                    <input type="text" name='position_allowance' data-type="currency" class="form-control" placeholder="Position allowance"/>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
        
                                {{-- Phone Allowance --}}
                                <div class="col-12 col-lg-6 form-group pl-0 mb-3" id="phone_allowance">
                                    <label class="text-color-main-text font-size-paragraphs-caption">Phone Allowance</label>
                                    <input type="text" name='phone_allowance' data-type="currency" class="form-control" placeholder="Phone allowance"/>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
        
                                {{-- Transport Allowance --}}
                                <div class="col-12 col-lg-6 form-group pl-0 mb-3" id="transport_allowance">
                                    <label class="text-color-main-text font-size-paragraphs-caption">Transport Allowance</label>
                                    <input type="text" name='transport_allowance' data-type="currency" class="form-control" placeholder="Transport allowance"/>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                            </div>
        
                            {{-- Additional Remuneration --}}
                            <div class="col-12 form-group m-0 p-0 mt-5" id="additional_remuneration_repeater">
                                <label class="text-color-main-text font-size-paragraphs-caption">Additional Remuneration</label>
                                <div data-repeater-list="additional_remuneration_repeater" id="list-additional-remuneration">
                                    <div data-repeater-item class="item-additional-remuneration">
                                        <div class="d-flex mb-4">
                                            <div class="flex-root form-group pl-0 m-0 col-6">
                                                <select class="form-control select2 additional-remuneration" name="item_name"  data-placeholder="Chosee Item Name" placeholder="Chosee Item Name">
                                                    <option></option>
                                                </select>
                                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                            </div>
                                            <div class="flex-root form-group pl-0 m-0 col-6">
                                                <input type="text" name='item_value' class="form-control input" placeholder="Item Value" readonly/>
                                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                            </div>
                                            <div class="d-flex form-group m-0 w-auto">
                                                <span class="cursor-pointer mt-1 ml-4" data-repeater-delete="additional_remuneration_repeater">
                                                    <iconify-icon icon="uit:times-circle" class="text-color-primary-red" width="30" height="30"></iconify-icon>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
        
                                {{-- add more Approval --}}
                                <div class="fr-separator fr-separator-primary text-color-primary-blue-500 font-size-paragraphs-caption cursor-pointer my-4" data-repeater-create="additional_remuneration_repeater"><i class="fas fa-plus text-color-primary-blue-500 icon-nm pr-2"></i> Add more Additional Remuneration</div>
                            </div>
        
                            {{-- Job Scope & Deliverables --}}
                            <div class="col-12 form-group m-0 p-0 mt-5 mb-6">
                                <label class="text-color-main-text font-size-paragraphs-caption">Job Scope & Deliverables</label>
                                <textarea class="summernote form-control" id="deliverables" placeholder="Description" name="deliverables"></textarea>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- <div class="col-12 row m-0 p-0">
                                Workplacement Type
                                <div class="col-12 col-lg-6 form-group pl-0 mb-8">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Workplacement Type</label>
                                    <select class="form-control select2" name="wp_type" id="wp_type" data-placeholder="Choose Workplacement Type">
                                        <option></option>
                                        <option value="1">Work From Office</option>
                                        <option value="2">Work From Home</option>
                                        <option value="3">Hybrid</option>
                                    </select>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
        
                                Working Hours
                                <div class="col-12 col-lg-6 form-group pr-0 mb-8">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Working Hours</label>
                                    <div class="input-group m-0">
                                        <input type="text" class="form-control" id="wh" name="wh" placeholder="40 Hours"/>
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-toggle="dropdown" aria-expanded="false" id="wh_type">Monthly</button>
                                            <div class="dropdown-menu">
                                                <button type="button" class="dropdown-item" onclick="whType('Daily')">Daily</button>
                                                <button type="button" class="dropdown-item" onclick="whType('Weekly')">Weekly</button>
                                                <button type="button" class="dropdown-item" onclick="whType('Monthly')">Monthly</button>
                                                <button type="button" class="dropdown-item" onclick="whType('Yearly')">Yearly</button>
                                            </div>
                                            <input type="hidden" name="wh_type" value="Monthly">
                                        </div>
                                    </div>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                            </div> --}}
                            {{-- <div class="col-12 row m-0 p-0">
                                City
                                <div class="col-12 col-lg-6 form-group pl-0 mb-8">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">City</label>
                                    <select class="form-control select2" name="city" id="city" data-placeholder="Choose City">
                                        <option></option>
                                    </select>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
            
                                Expiry Date
                                <div class="col-12 col-lg-6 form-group pr-0 mb-8">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Expiry Date</label>
                                    <input type="text" id="expiry_date" name="expiry_date" class="form-control" readonly placeholder="YYYY-MM-DD"/>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                            </div> --}}
        
                            <div class="col-12 d-flex justify-content-end gap-8 p-0">
                                @if ($page == 'create')
                                    <button type="submit" form="form-employment-details" id="btn-submit" class="btn btn-primary btn-300 font-size-content-label-medium">Send</button>
                                @elseif($page == 'approval')
                                    <div class="d-flex">
                                        <button type="button" id="btn-reject" class="btn btn-danger btn-300 font-size-content-label-medium">Reject</button>
                                        <button type="button" id="btn-approve" class="btn btn-primary btn-300 font-size-content-label-medium ml-3">Approve</button>
                                    </div>
                                @else
                                    <button type="submit" form="form-employment-details" id="btn-submit" class="btn btn-primary btn-300 font-size-content-label-medium">Update</button>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Content Tab Remuneration & Benefits --}}
                {{-- <div class="tab-pane fade" id="remuneration-benefits" role="tabpanel" aria-labelledby="remuneration-benefits-tab">
                    <div class="col-12 d-flex flex-column m-0 pt-0 pb-8 px-0">
                        <h5 class="text-color-secondary-blue-600 font-size-heading-1 my-2">Remuneration & Benefits</h5>
                        <span class="text-color-secondary-blue-600 font-size-heading-4">Please fill out this form below</span>
                    </div>

                    <form id="form-remuneration-benefits" autocomplete="off" class="col-12 row m-0 pt-0 pb-0 px-0">
                        <div class="col-6 row m-0 p-0">
                            Base Salary
                            <div class="col-12 form-group mb-8 pl-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Base Salary</label>
                                <input type="text" data-type="currency" class="form-control" id="base_salary" name="base_salary" placeholder="0"/>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
            
                            Position Allowance
                            <div class="col-12 form-group mb-8 pl-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Position Allowance</label>
                                <input type="text" data-type="currency" class="form-control" id="position_allowance" name="position_allowance" placeholder="0"/>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
            
                            Transport Allowance
                            <div class="col-12 form-group mb-8 pl-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Transport Allowance</label>
                                <input type="text" data-type="currency" class="form-control" id="transport_allowance" name="transport_allowance" placeholder="0"/>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                        </div>

                        <div class="col-6 row m-0 p-0">
                            Benefits
                            <div class="col-12 form-group mb-8 pr-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Benefits</label>
                                <div class="checkbox-list">
                                    <label class="checkbox checkbox-outline checkbox-lg font-size-paragraphs-caption">
                                        <input type="checkbox" name="health_insurance" id="health_insurance"/>
                                        <span></span>
                                        Health Insurance
                                    </label>
                                    <label class="checkbox checkbox-outline checkbox-lg font-size-paragraphs-caption">
                                        <input type="checkbox" name="bpjs_ketenagakerjaan"  id="bpjs_ketenagakerjaan"/>
                                        <span></span>
                                        BPJS Ketenagakerjaan
                                    </label>
                                    <label class="checkbox checkbox-outline checkbox-lg font-size-paragraphs-caption">
                                        <input type="checkbox" name="work_equipment" id="work_equipment"/>
                                        <span></span>
                                        Work Equipment
                                    </label>
                                    <label class="checkbox checkbox-outline checkbox-lg font-size-paragraphs-caption">
                                        <input type="checkbox" name="religious_holiday_allowance"  id="religious_holiday_allowance"/>
                                        <span></span>
                                        Religious Holiday Allowance
                                    </label>
                                    <label class="checkbox checkbox-outline checkbox-lg font-size-paragraphs-caption">
                                        <input type="checkbox" name="stock_options" id="stock_options"/>
                                        <span></span>
                                        Stock Options
                                    </label>
                                    <label class="checkbox checkbox-outline checkbox-lg font-size-paragraphs-caption">
                                        <input type="checkbox" name="other_benefit" id="other_benefit"/>
                                        <span></span>
                                        Other Benefit
                                    </label>
                                </div>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                        </div>

                        <div class="col-12 row m-0 p-0">
                            Bonus / Commission Potential
                            <div class="col-12 col-lg-6 form-group mb-8 pl-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Bonus / Commission Potential</label>
                                <input type="text" data-type="currency" class="form-control" id="bc_potential" name="bc_potential" placeholder="0"/>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            Other Benefit
                            <div class="col-12 col-lg-6 other-benefit mb-8 pr-0">
                                <div class="form-group d-flex flex-column m-0 p-0">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Other Benefit</label>
                                    <input type="text" class="form-control" id="other_benefit_detail" name="other_benefit_detail" placeholder=""/>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 d-flex justify-content-end gap-8 p-0">
                            <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium back" data-tab="employment-details-tab">Back</button>
                            <button type="submit" form="form-remuneration-benefits" class="btn btn-primary btn-300 font-size-content-label-medium">Next</button>
                        </div>
                    </form>
                </div> --}}

                {{-- Content Tab Onboarding Details --}}
                {{-- <div class="tab-pane fade" id="onboarding-details" role="tabpanel" aria-labelledby="onboarding-details-tab">
                    <div class="col-12 d-flex flex-column m-0 pt-0 pb-8 px-0">
                        <h5 class="text-color-secondary-blue-600 font-size-heading-1 my-2">Onboarding Details</h5>
                        <span class="text-color-secondary-blue-600 font-size-heading-4">Please fill out this form below</span>
                    </div>

                    <form id="form-onboarding-details" autocomplete="off" class="col-12 row m-0 pt-0 pb-0 px-0">
                        Person In Charge (PIC)
                        <div class="col-12 form-group mb-8 p-0">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Person In Charge (PIC)</label>
                            <select class="form-control select2" name="pic" id="pic" data-placeholder="Person In Charge (PIC)">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>

                        Time of Arrival
                        <div class="col-12 form-group mb-8 p-0">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Time of Arrival</label>
                            <input type="text" id="toa" name="toa" class="form-control" placeholder="09:00"/>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>

                        Location
                        <div class="col-12 form-group mb-8 p-0">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Location</label>
                            <textarea class="form-control" rows="4" name="location" id="location" placeholder="Address"></textarea>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>

                        <div class="col-12 d-flex justify-content-end gap-8 p-0">
                            <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium back" data-tab="remuneration-benefits-tab">Back</button>
                            <button type="submit" form="form-onboarding-details" id="btn-form-onboarding-details" class="btn btn-primary btn-300 font-size-content-label-medium">Send</button>
                        </div>
                    </form>
                </div> --}}
            </div>
            </div>
        <div class="overlay-layer bg-transparent" id="spinner">
            <div class="spinner spinner-primary"></div>
        </div>
    </div>
</div>