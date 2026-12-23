{{-- Form Job Posting, Requisition, Aprove, Activation, Vacancy Edit --}}
<ul class="nav nav-tabs" id="myTab" role="tablist">
    {{-- Tab Vacancy Information --}}
    <li class="nav-item flex-root bg-light m-0">
        <a class="nav-link active" id="vacancy-information-tab" href="#">
            <div>
                <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto active">1</span>
            </div>
            <div class="mt-auto">
                <span class="text-color-secondary-blue-600 font-size-content-caption-strong">Vacancy Information</span> <br>
                <span class="text-color-text-2 font-size-paragraphs-h6">Setup Your Vacancy</span>
            </div>
        </a>
    </li>

    {{-- Tab Requirements --}}
    <li class="nav-item flex-root bg-light m-0">
        <a class="nav-link" id="requirements-tab" href="#">
            <div>
                <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto">2</span>
            </div>
            <div class="mt-auto">
                <span class="text-color-secondary-blue-600 font-size-content-caption-strong">Requirements</span> <br>
                <span class="text-color-text-2 font-size-paragraphs-h6">Set Requirements</span>
            </div>
        </a>
    </li>

    {{-- Tab Approval --}}
    @if ($page == 'requisition')
    <li class="nav-item flex-root bg-light m-0">
        <a class="nav-link" id="approval-tab" href="#">
            <div>
                <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto">3</span>
            </div>
            <div class="mt-auto">
                <span class="text-color-secondary-blue-600 font-size-content-caption-strong">Approval</span> <br>
                <span class="text-color-text-2 font-size-paragraphs-h6">Set Approval</span>
            </div>
        </a>
    </li>
    @endif
</ul>

<div class="tab-content m-0 p-8 w-100" id="myTabContent">
    {{-- Content Tab Vacancy Information --}}
    <div class="tab-pane fade show active" id="vacancy-information" role="tabpanel" aria-labelledby="vacancy-information-tab">
        <form id="form-vacancy-information" autocomplete="off">
            <div class="row m-0 p-0">
                <div class="col-12 d-flex flex-column m-0 pt-0 pb-8">
                    <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-3 px-0">Vacancy Information</h5>
                    <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
                </div>

                <div class="col-12 row m-0 mb-4 p-0 h-100">
                    @if ($page == 'posting')
                    <div class="col-12 row m-0 h-100 p-0">
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Department<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="department_id" id="department_id" data-placeholder="Choose Department" data-id="{{ session()->get('department_id') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Division<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="sub_department_id" id="sub_department_id" data-placeholder="Choose Division" data-id="{{ session()->get('sub_department_id') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Position<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control" name="vacancy_name" id="vacancy_name" placeholder="Position" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Level<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="job_level_id" id="job_level_id" data-placeholder="Choose Division" data-id="{{ session()->get('job_level_id') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Status<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="job_type_id" id="job_type_id" data-placeholder="Choose Status" data-id="{{ session()->get('job_type_id') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Location<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control" name="location" id="location" placeholder="Location" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">City<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="city_id" id="city_id" data-placeholder="Choose City" data-id="{{ session()->get('city_id') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Number of Employee Needed<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control" name="total_vacan" min="1" placeholder="1" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Reason Request<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="reason_request" id="reason_request" data-placeholder="Choose Reason Request" data-id="{{ session()->get('reason_request') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Replacement Name<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control" name="replacement_name" id="replacement_name" placeholder="Replacement Name" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Replacement Date<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control" name="placement_date" placeholder="DD/MM/YYYY" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Number of Subordinates</label>
                            <input type="text" class="form-control" name="total_subordinate" min="1" placeholder="1" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Range Salary</label>
                            <div class="d-flex flex-row">
                                <div class="flex-root form-group mb-0">
                                    <input value="" type="text" data-type="currency" class="form-control" placeholder="Minimum" name="min_salary" id="min_salary" />
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                                <div class="text-center mx-3 mt-3">
                                    <span class="text-color-main-text font-size-paragraphs-caption"> - </span>
                                </div>
                                <div class="flex-root form-group mb-0">
                                    <input value="" type="text" data-type="currency" class="form-control" placeholder="Maximum" name="max_salary" id="max_salary" />
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                            </div>

                            {{-- Range Salary Tools --}}
                            <div class="checkbox-list mt-1 w-fit-content">
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="hide_range_salary" id="hide_range_salary" />
                                    <span></span>
                                    Hide Range of Salary
                                </label>
                            </div>
                        </div>
                    </div>
                    @elseif ($page == 'activation' || $page == 'vacancy-edit')
                    <div class="col-12 row m-0 h-100 p-0">
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Position<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control" name="vacancy_name" id="vacancy_name" placeholder="Position" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Department<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="department_id" id="department_id" data-placeholder="Choose Department" data-id="{{ session()->get('department_id') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Level<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="job_level_id" id="job_level_id" data-placeholder="Choose Division" data-id="{{ session()->get('job_level_id') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Status<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="job_type_id" id="job_type_id" data-placeholder="Choose Status" data-id="{{ session()->get('job_type_id') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">City<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="city_id" id="city_id" data-placeholder="Choose City" data-id="{{ session()->get('city_id') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Location<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control" name="location" id="location" placeholder="Location" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Number of Requests<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control" name="total_vacan" min="1" placeholder="1" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Number of Subordinates</label>
                            <input type="text" class="form-control" name="total_subordinate" min="0" placeholder="1" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Reason Request<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="reason_request" id="reason_request" data-placeholder="Choose Reason Request" data-id="{{ session()->get('reason_request') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Placement Date<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control" name="placement_date" placeholder="DD/MM/YYYY" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group d-none reason_request">
                            <label class="text-color-main-text font-size-paragraphs-caption">Replacement Name<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control" name="replacement_name" id="replacement_name" placeholder="Replacement Name" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Range Salary</label>
                            <div class="d-flex flex-row">
                                <div class="flex-root form-group mb-0">
                                    <input value="" type="text" data-type="currency" class="form-control" placeholder="Minimum" name="min_salary" id="min_salary" />
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                                <div class="text-center mx-3 mt-3">
                                    <span class="text-color-main-text font-size-paragraphs-caption"> - </span>
                                </div>
                                <div class="flex-root form-group mb-0">
                                    <input value="" type="text" data-type="currency" class="form-control" placeholder="Maximum" name="max_salary" id="max_salary" />
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                            </div>

                            {{-- Range Salary Tools --}}
                            <div class="checkbox-list mt-1 w-fit-content">
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="hide_range_salary" id="hide_range_salary" />
                                    <span></span>
                                    Hide Range of Salary
                                </label>
                            </div>
                        </div>
                    </div>
                    @elseif($page == 'requisition')
                    <div class="col-12 row m-0 h-100 p-0">
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Position<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="vacancy_name" id="vacancy_name" data-placeholder="Choose Position" data-id="{{ session()->get('vacancy_name') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Department<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="department_id" id="department_id" data-placeholder="Choose Department" data-id="{{ session()->get('sub_department_id') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Level<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="job_level_id" id="job_level_id" data-placeholder="Choose Division" data-id="{{ session()->get('job_level_id') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Status<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="job_type_id" id="job_type_id" data-placeholder="Choose Status" data-id="{{ session()->get('job_type_id') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">City<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="city_id" id="city_id" data-placeholder="Choose City" data-id="{{ session()->get('city_id') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Location<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control" name="location" id="location" placeholder="Location" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Number of Requests<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control" name="total_vacan" min="1" placeholder="1" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Number of Subordinates</label>
                            <input type="text" class="form-control" name="total_subordinate" min="0" placeholder="0" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Reason Request<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="reason_request" id="reason_request" data-placeholder="Choose Reason Request" data-id="{{ session()->get('reason_request') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Placement Date<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control" name="placement_date" placeholder="DD/MM/YYYY" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group d-none reason_request">
                            <label class="text-color-main-text font-size-paragraphs-caption">Replacement Name<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control" name="replacement_name" id="replacement_name" placeholder="Replacement Name" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group d-none">
                            <label class="text-color-main-text font-size-paragraphs-caption">Range Salary</label>
                            <div class="d-flex flex-row">
                                <div class="flex-root form-group mb-0">
                                    <input value="" type="text" data-type="currency" class="form-control" placeholder="Minimum" name="min_salary" id="min_salary" />
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                                <div class="text-center mx-3 mt-3">
                                    <span class="text-color-main-text font-size-paragraphs-caption"> - </span>
                                </div>
                                <div class="flex-root form-group mb-0">
                                    <input value="" type="text" data-type="currency" class="form-control" placeholder="Maximum" name="max_salary" id="max_salary" />
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                            </div>

                            {{-- Range Salary Tools --}}
                            <div class="checkbox-list mt-1 w-fit-content">
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="hide_range_salary" id="hide_range_salary" />
                                    <span></span>
                                    Hide Range of Salary
                                </label>
                            </div>
                        </div>
                        <div class="col-12 form-group">
                            <label class="text-color-text-hierarchy-2 font-size-content-label">Attachment</label>
                            <div class="dropzone dropzone-default dropzone-success py-3" style="height: 190px" id="i_attachment">
                                <div class="dropzone-msg dz-message needsclick">
                                    <svg width="92" height="54" viewBox="0 0 92 84" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M80.1948 29.1112V28.2223C80.0054 20.6973 76.8467 13.5527 71.4082 8.34844C65.9697 3.14414 58.6931 0.302735 51.1671 0.444515C45.562 0.398779 40.0631 1.97374 35.3322 4.97987C30.6012 7.986 26.8397 12.2952 24.5004 17.389C17.9137 18.1237 11.8259 21.2505 7.39171 26.1762C2.95757 31.1019 0.485623 37.4838 0.444824 44.1112C0.452108 47.6227 1.15144 51.0984 2.50283 54.3395C3.85422 57.5807 5.83117 60.5236 8.32067 63.0002C10.8102 65.4768 13.7634 67.4385 17.0115 68.773C20.2596 70.1075 23.7388 70.7888 27.2504 70.7778H37.6671V65.2223H27.2504C21.8813 64.9317 16.822 62.6166 13.0923 58.7436C9.36256 54.8706 7.2397 49.7276 7.15162 44.3514C7.06355 38.9752 9.0168 33.7655 12.6177 29.7724C16.2185 25.7793 21.1993 23.2997 26.5559 22.8334H28.417L29.0559 21.0834C30.7787 16.6088 33.8337 12.7709 37.8078 10.0883C41.782 7.40571 46.4839 6.00778 51.2782 6.0834C57.3311 5.94119 63.1949 8.19719 67.5916 12.3598C71.9883 16.5223 74.5615 22.254 74.7504 28.3056C74.7886 29.0459 74.7886 29.7876 74.7504 30.5278L74.5282 32.5278L76.3337 33.3612C79.8259 34.9344 82.6696 37.6625 84.3864 41.0863C86.1032 44.5102 86.5884 48.4209 85.7603 52.1604C84.9321 55.9 82.8413 59.2402 79.8395 61.6192C76.8376 63.9981 73.108 65.2705 69.2782 65.2223H54.3337V70.7778H69.2782C74.2184 70.8133 79.0295 69.2015 82.9514 66.1972C86.8732 63.1929 89.6821 58.9673 90.9342 54.1883C92.1863 49.4093 91.8103 44.3493 89.8654 39.8079C87.9205 35.2665 84.5177 31.5027 80.1948 29.1112V29.1112Z" fill="#0A84FF" />
                                        <path d="M57.7792 54.3055C58.3333 54.3143 58.8774 54.1572 59.3415 53.8544C59.8056 53.5515 60.1685 53.1168 60.3835 52.606C60.5986 52.0953 60.656 51.5319 60.5483 50.9883C60.4406 50.4447 60.1727 49.9457 59.7792 49.5555L45.8903 35.6666L32.0014 49.5555C31.5464 50.0869 31.3086 50.7705 31.3356 51.4696C31.3626 52.1687 31.6524 52.8318 32.1471 53.3265C32.6418 53.8212 33.305 54.111 34.0041 54.138C34.7032 54.165 35.3867 53.9273 35.9181 53.4722L43.1125 46.3888V80.4166C43.1125 81.1533 43.4052 81.8599 43.9261 82.3808C44.4471 82.9018 45.1536 83.1944 45.8903 83.1944C46.627 83.1944 47.3336 82.9018 47.8545 82.3808C48.3754 81.8599 48.6681 81.1533 48.6681 80.4166V46.3888L55.807 53.5277C56.3357 54.0375 57.0448 54.3172 57.7792 54.3055Z" fill="#0A84FF" />
                                    </svg>
                                    <h3 class="dropzone-msg-title text-color-main-text font-size-heading-5 mt-4 mb-3 pb-0">Drag & drop files here or click to upload.</h3>
                                    <span class="dropzone-msg-desc text-color-main-text font-size-heading-5">Supported formates : .JPG .JPEG .PNG .PDF</span>
                                </div>
                            </div>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                    </div>
                    @elseif($page == 'master')
                    <div class="col-12 row m-0 h-100 p-0">
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Position<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control" name="vacancy_name" id="vacancy_name" placeholder="Position" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Department<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="department_id" id="department_id" data-placeholder="Choose Department" data-id="{{ session()->get('department_id') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Level</label>
                            <select class="form-control select2" name="job_level_id" id="job_level_id" data-placeholder="Choose Division" data-id="{{ session()->get('job_level_id') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Status</label>
                            <select class="form-control select2" name="job_type_id" id="job_type_id" data-placeholder="Choose Status" data-id="{{ session()->get('job_type_id') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">City</label>
                            <select class="form-control select2" name="city_id" id="city_id" data-placeholder="Choose City" data-id="{{ session()->get('city_id') }}">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group">
                            <label class="text-color-main-text font-size-paragraphs-caption">Location</label>
                            <input type="text" class="form-control" name="location" id="location" placeholder="Location" />
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-6 form-group d-none">
                            <label class="text-color-main-text font-size-paragraphs-caption">Range Salary</label>
                            <div class="d-flex flex-row">
                                <div class="flex-root form-group mb-0">
                                    <input value="" type="text" data-type="currency" class="form-control" placeholder="Minimum" name="min_salary" id="min_salary" />
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                                <div class="text-center mx-3 mt-3">
                                    <span class="text-color-main-text font-size-paragraphs-caption"> - </span>
                                </div>
                                <div class="flex-root form-group mb-0">
                                    <input value="" type="text" data-type="currency" class="form-control" placeholder="Maximum" name="max_salary" id="max_salary" />
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                            </div>

                            {{-- Range Salary Tools --}}
                            <div class="checkbox-list mt-1 w-fit-content">
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="hide_range_salary" id="hide_range_salary" />
                                    <span></span>
                                    Hide Range of Salary
                                </label>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="col-12 form-group text-right mt-10">
                    @if ($page == 'approve')
                    <button type="button" class="btn btn-primary btn-300 font-size-content-label-medium next" data-tab="requirements-tab">Next</button>
                    @else
                    <button type="submit" form="form-vacancy-information" class="btn btn-primary btn-300 font-size-content-label-medium">Next</button>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Content Tab Requirements --}}
    <div class="tab-pane fade show" id="requirements" role="tabpanel" aria-labelledby="requirements-tab">
        <form id="form-requirements" autocomplete="off">
            <div class="row m-0 p-0">
                <div class="col-12 d-flex flex-column m-0 pt-0 pb-8">
                    <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-3 px-0">Requirements</h5>
                    <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
                </div>

                <div class="col-12 row m-0 mb-4 p-0 h-100">
                    <div class="col-6 form-group">
                        <label class="text-color-main-text font-size-paragraphs-caption">Gender</label>
                        <select class="form-control select2 selectgender" name="gender" data-placeholder="Choose Gender" placeholder="Choose Gender">
                            <option></option>
                            <option value="All">All Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>

                        <div class="checkbox-list mt-1 w-fit-content">
                            <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                <input type="checkbox" name="vacancy_filter[]" class="form-control-checkbox" value="gender" id="f_gender" />
                                <span></span>
                                Candidate must meet the criteria
                            </label>
                        </div>
                    </div>
                    <div class="col-6 form-group">
                        <label class="text-color-main-text font-size-paragraphs-caption">Age</label>
                        <div class="d-flex flex-row">
                            <div class="flex-root form-group mb-0">
                                <input type="text" class="form-control" placeholder="Minimum" name="min_age" id="min_age" />
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                            <div class="text-center mx-3 mt-3">
                                <span class="text-color-main-text font-size-paragraphs-caption"> - </span>
                            </div>
                            <div class="flex-root form-group mb-0">
                                <input type="text" class="form-control" placeholder="Maximum" name="max_age" id="max_age" />
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                        </div>

                        <div class="checkbox-list mt-1 w-fit-content">
                            <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                <input type="checkbox" name="vacancy_filter[]" class="form-control-checkbox" value="age" id="f_age" />
                                <span></span>
                                Candidate must meet the criteria
                            </label>
                        </div>
                    </div>
                    <div class="col-6 form-group">
                        <label class="text-color-main-text font-size-paragraphs-caption">Education</label>
                        <select class="form-control select2" name="educ_id" data-placeholder="Choose Education">
                            <option></option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>

                        <div class="checkbox-list mt-1 w-fit-content">
                            <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                <input type="checkbox" name="vacancy_filter[]" value="education" id="f_educ_id" class="form-control-checkbox" />
                                <span></span>
                                Candidate must meet the criteria
                            </label>
                        </div>
                    </div>
                    <div class="col-6 form-group">
                        <label class="text-color-main-text font-size-paragraphs-caption">Major</label>
                        <select class="form-control select2" name="major_id" data-placeholder="Choose Major">
                            <option></option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>

                        <div class="checkbox-list mt-1 w-fit-content">
                            <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                <input type="checkbox" name="vacancy_filter[]" value="major" id="f_major_id" class="form-control-checkbox" />
                                <span></span>
                                Candidate must meet the criteria
                            </label>
                        </div>
                    </div>
                    <div class="col-6 form-group">
                        <label class="text-color-main-text font-size-paragraphs-caption">Experience (Years)</label>
                        <input type="text" class="form-control" placeholder="Example: 1" name="min_exp" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>

                        <div class="checkbox-list mt-1 w-fit-content">
                            <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                <input type="checkbox" name="vacancy_filter[]" value="experience" id="f_min_exp" class="form-control-checkbox" />
                                <span></span>
                                Candidate must meet the criteria
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Responsibility --}}
                <div class="col-6 form-group m-0 mb-6 py-0 h-100">
                    <label class="text-color-main-text font-size-paragraphs-caption">Responsibility<span class="text-color-primary-red">*</span></label>
                    <textarea name="responsibility" class="summernote form-control" placeholder="Add Responsibility here"></textarea>
                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                </div>

                {{-- Qualification --}}
                <div class="col-6 form-group m-0 mb-6 py-0 h-100">
                    <label class="text-color-main-text font-size-paragraphs-caption">Qualification<span class="text-color-primary-red">*</span></label>
                    <textarea name="other" class="summernote form-control" placeholder="Add Qualification here"></textarea>
                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                </div>

                @if ($page == 'activation' || $page == 'vacancy-edit')
                {{-- <input type="hidden" name="flag" id="flag"> --}}
                @endif

                <div class="col-12 m-0 mt-10 mb-8">
                    @if ($page == 'activation')
                    <div class="d-flex justify-content-between gap-24 ml-auto w-fit-between">
                        <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium align-self-end back" data-tab="vacancy-information-tab">Back</button>
                        <button type="submit" id="revisedSubmit" form="form-requirements" class="btn btn-primary btn-300 font-size-content-label-medium align-self-end">Revised</button>
                        <button type="submit" id="activateSubmit" form="form-requirements" class="btn btn-primary btn-300 font-size-content-label-medium align-self-end">Activate Job</button>
                    </div>
                    @elseif ($page == 'posting')
                    <div class="d-flex justify-content-between gap-24">
                        <button type="submit" id="draft" class="btn btn-secondary btn-300 text-color-main-text font-size-content-label-medium align-self-start mr-2">Save as Draft</button>
                        <div class="d-flex gap-24">
                            <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium align-self-end back" data-tab="vacancy-information-tab">Back</button>
                            <button type="submit" id="postingSubmit" form="form-requirements" class="btn btn-primary btn-300 font-size-content-label-medium align-self-end">Publish</button>
                        </div>
                    </div>
                    @elseif ($page == 'vacancy-edit')
                    <div class="d-flex justify-content-between gap-24 ml-auto">
                        <button type="submit" id="deactivate" class="btn btn-danger btn-300 text-white font-size-content-label-medium align-self-start mr-2" style="display: none">Deactivate</button>
                        <button type="submit" id="draft" class="btn btn-secondary btn-300 text-color-main-text font-size-content-label-medium align-self-start mr-2" style="display: none">Update Draft</button>
                        <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium align-self-end back" data-tab="vacancy-information-tab">Back</button>
                        <button type="submit" id="postingUpdate" form="form-requirements" class="btn btn-primary btn-300 font-size-content-label-medium align-self-end">Update</button>
                    </div>
                    @elseif ($page == 'requisition')
                    <div class="d-flex justify-content-between gap-24 ml-auto">
                        <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium align-self-end back" data-tab="vacancy-information-tab">Back</button>
                        <button type="submit" form="form-requirements" class="btn btn-primary btn-300 font-size-content-label-medium">Next</button>
                        {{-- <button type="submit" id="sendRequest" form="form-requirements" class="btn btn-primary btn-300 font-size-content-label-medium align-self-end">Send Request</button> --}}
                    </div>
                    @elseif ($page == 'approve')
                    <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium float-right back" data-tab="vacancy-information-tab">Back</button>
                    @elseif ($page == 'master')
                    <div class="d-flex justify-content-between gap-24 ml-auto">
                        <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium align-self-end back" data-tab="vacancy-information-tab">Back</button>
                        <button type="submit" id="sendRequest" form="form-requirements" class="btn btn-primary btn-300 font-size-content-label-medium align-self-end">Save</button>
                    </div>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Content Tab Approval --}}
    @if ($page == 'requisition')
    <div class="tab-pane fade show" id="approval" role="tabpanel" aria-labelledby="approval-tab">
        <form id="form-approval" autocomplete="off">
            <div class="row m-0 p-0">
                <div class="col-12 d-flex flex-column m-0 pt-0 pb-8">
                    <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-3 px-0">Approval</h5>
                    <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
                </div>

                {{-- Assign To --}}
                <div class="col-12 form-group m-0 p-0 mt-5">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">User Assign<span class="text-color-primary-red">*</span></label>
                    <select class="form-control select2 assign-to" name="assign_to" id="assign_to" data-placeholder="Choose User Assign">
                        <option></option>
                    </select>
                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                </div>


                {{-- Approval --}}
                <div class="col-12 form-group m-0 p-0 mt-5" id="approval_repeater">
                    <label class="text-color-main-text font-size-paragraphs-caption">Approval User</label>
                    <div data-repeater-list="approval_repeater" id="list-approval">
                        <div data-repeater-item class="item-approval">
                            <div class="d-flex mb-4">
                                <div class="flex-root form-group pl-0 m-0 col-12">
                                    <select class="form-control select2 approval" name="approval_id" data-placeholder="Choose Approval" placeholder="Choose Approval">

                                        <option></option>
                                    </select>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                                <div class="d-flex form-group m-0 w-auto">
                                    <span class="cursor-pointer mt-1 ml-4" data-repeater-delete="approval_repeater">
                                        <iconify-icon icon="uit:times-circle" class="text-color-primary-red" width="30" height="30"></iconify-icon>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- add more Approval --}}
                    <div class="fr-separator fr-separator-primary text-color-primary-blue-500 font-size-paragraphs-caption cursor-pointer my-4" data-repeater-create="approval_repeater"><i class="fas fa-plus text-color-primary-blue-500 icon-nm pr-2"></i> Add more Approval</div>
                </div>

                <div class="col-12 m-0 mt-10 mb-8">
                    <div class="d-flex justify-content-between gap-24 ml-auto">
                        <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium align-self-end back" data-tab="requirements-tab">Back</button>
                        <button type="submit" id="sendRequest" form="form-approval" class="btn btn-primary btn-300 font-size-content-label-medium align-self-end">Send Request</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    @endif
</div>

@include('pages.components.global._modal-job-master')
