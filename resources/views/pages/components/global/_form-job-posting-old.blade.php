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
</ul>

<div class="tab-content m-0 p-8 w-100" id="myTabContent">
    {{-- Content Tab Vacancy Information --}}
    <div class="tab-pane active fade show" id="vacancy-information" role="tabpanel" aria-labelledby="vacancy-information-tab">
        <form id="form-vacancy-information" autocomplete="off">
            <div class="row m-0 p-0">
                <div class="col-12 d-flex flex-column m-0 pt-0 pb-8">
                    <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-3 px-0">Vacancy Information</h5>
                    <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
                </div>

                <h3 class="col-12 text-dark font-weight-bolder font-size-h5 mb-6">Job Directory</h3>

                <div class="col-12 row m-0 mb-4 p-0 h-100">
                    @if ($page == 'posting')
                        <div class="col-6 row m-0 h-100">
                            <input type="hidden" name="mika_type_id" value="">
                            <input type="hidden" name="directorate_id" value="">
                            <input type="hidden" name="department_id" value="">
                            <input type="hidden" name="division_id" value="">
                            <input type="hidden" name="section_id" value="">
                            {{-- Branch --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Branch<span class="text-color-primary-red">*</span></label>
                                <select class="form-control select2-multiple cursor-pointer" name="branch_id[]" data-placeholder="Choose Branch" multiple="multiple">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Direktorat --}}
                            {{-- <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Direktorat<span class="text-color-primary-red">*</span></label>
                                <select class="form-control select2" name="directorate_id" id="directorate_id" data-placeholder="Choose Direktorat">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div> --}}

                            {{-- Bagian --}}
                            {{-- <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Bagian<span class="text-color-primary-red">*</span></label>
                                <select class="form-control select2" name="division_id" id="division_id" data-placeholder="Choose Bagian">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div> --}}
                        </div>

                        <div class="col-6 row m-0 h-100">
                            {{-- Position --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Position<span class="text-color-primary-red">*</span></label>
                                <select class="form-control select2" name="product_id" id="product_id" data-placeholder="Choose Position">
                                    <option></option>
                                </select>
                                <input type="hidden" class="form-control" name="position" value="-"/>
                                <input type="hidden" class="form-control" name="vacancy_name"/>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Type --}}
                            {{-- <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Type<span class="text-color-primary-red">*</span></label>
                                <select class="form-control select2" name="mika_type_id" id="mikaType" data-placeholder="Choose Type">
                                    <option></option>
                                    <option value="2">Hospital</option>
                                    <option value="1">Corporate</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div> --}}

                            {{-- Department --}}
                            {{-- <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Department<span class="text-color-primary-red">*</span></label>
                                <select class="form-control select2" name="department_id" id="department_id" data-placeholder="Choose Department">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div> --}}

                            {{-- Seksi --}}
                            {{-- <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Seksi<span class="text-color-primary-red">*</span></label>
                                <select class="form-control select2" name="section_id" id="section_id" data-placeholder="Choose Seksi">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div> --}}
                        </div>
                    @elseif ($page == 'activation' || $page == 'vacancy-edit')
                        <div class="col-6 row m-0 h-100">
                            {{-- Branch --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Branch<span class="text-color-primary-red">*</span></label>
                                <input type="text" class="form-control cursor-not-allowed" name="personnel_area_desc" placeholder="Branch" disabled/>
                                <input type="hidden" name="branch_id">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Direktorat --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Direktorat<span class="text-color-primary-red">*</span></label>
                                <input type="text" class="form-control cursor-not-allowed" name="directorate_desc" placeholder="Direktorat" disabled/>
                                <input type="hidden" name="directorate_id">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Bagian --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Bagian<span class="text-color-primary-red">*</span></label>
                                <input type="text" class="form-control cursor-not-allowed" name="division_desc" placeholder="Bagian" disabled/>
                                <input type="hidden" name="division_id">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Position --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Position<span class="text-color-primary-red">*</span></label>
                                <input type="text" name='position_desc' class="form-control cursor-not-allowed" placeholder="Position" disabled/>
                                <input type="hidden" class="form-control" name='product_id'/>
                                <input type="hidden" class="form-control" name="position"/>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                        </div>

                        <div class="col-6 row m-0 h-100">
                            {{-- Type --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Type<span class="text-color-primary-red">*</span></label>
                                <input type="text" class="form-control cursor-not-allowed" name="mika_type_desc" placeholder="Department" disabled/>
                                <input type="hidden" name="mika_type_id" id="mikaType">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Department --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Department<span class="text-color-primary-red">*</span></label>
                                <input type="text" class="form-control cursor-not-allowed" name="department_desc" placeholder="Department" disabled/>
                                <input type="hidden" name="department_id">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Seksi --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Seksi<span class="text-color-primary-red">*</span></label>
                                <input type="text" class="form-control cursor-not-allowed" name="section_desc" placeholder="Seksi" disabled/>
                                <input type="hidden" name="section_id">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Position (RMS) --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Position (RMS)<span class="text-color-primary-red">*</span></label>
                                <input type="text" name='vacancy_name_desc' class="form-control cursor-not-allowed" placeholder="Position (RMS)" disabled/>
                                <input type="hidden" class="form-control" name="vacancy_name"/>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                        </div>
                    @elseif($page == 'requisition')
                        @if (session()->get('user_type') == 'A' || session()->get('user_type') == 'HR')
                            <div class="col-12 row m-0 h-100 p-0">
                                <div class="col-12 form-group">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">User<span class="text-color-primary-red">*</span></label>
                                    <select class="form-control select2 cursor-pointer" id="id_user" name="id_user" data-placeholder="Choose User">
                                        <option></option>
                                    </select>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                            </div>
                        @else
                            <input type="hidden" class="form-control" name="id_user" value="{{ session()->get('id_user') }}">
                        @endif
                        <div class="col-12 row m-0 h-100 p-0">
                            {{-- @if (session()->get('user_type') == 'A' || session()->get('user_type') == 'HR') --}}
                                <div class="col-6 form-group">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Branch<span class="text-color-primary-red">*</span></label>
                                    <select class="form-control select2 cursor-pointer" id="branch_id" name="branch_id" data-placeholder="Choose Branch">
                                        <option></option>
                                    </select>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                                <div class="col-6 form-group">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Type<span class="text-color-primary-red">*</span></label>
                                    <select class="form-control select2 cursor-pointer" id="mika_type_id" name="mika_type_id" data-placeholder="Choose Type">
                                    </select>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                            {{-- @else
                                <input type="hidden" class="form-control" id="mikaType" name="mika_type_id">
                                <input type="hidden" class="form-control" name="branch_id" value="{{ session()->get('branch_id') }}">
                            @endif --}}
                        </div>
                        <div class="col-6 row m-0 h-100">
                            {{-- Direktorat --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Direktorat<span class="text-color-primary-red">*</span></label>
                                <select class="form-control select2" name="directorate_id" id="directorate_id" data-placeholder="Choose Direktorat" data-id="{{ session()->get('directorate_id') }}">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Bagian --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Bagian<span class="text-color-primary-red">*</span></label>
                                <select class="form-control select2" name="division_id" id="division_id" data-placeholder="Choose Bagian" data-id="{{ session()->get('division_id') }}">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Position --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Position<span class="text-color-primary-red">*</span></label>
                                <select class="form-control select2" name="product_id" id="product_id" data-placeholder="Choose Position">
                                    <option></option>
                                </select>
                                {{-- <input type="hidden" class="form-control" name="vacancy_name"/> --}}
                                <input type="hidden" class="form-control" name="position"/>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                        </div>
                        <div class="col-6 row m-0 h-100">
                            {{-- Department --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Department<span class="text-color-primary-red">*</span></label>
                                <select class="form-control select2" name="department_id" id="department_id" data-placeholder="Choose Department" data-id="{{ session()->get('department_id') }}">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Seksi --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Seksi<span class="text-color-primary-red">*</span></label>
                                <select class="form-control select2" name="section_id" id="section_id" data-placeholder="Choose Seksi" data-id="{{ session()->get('section_id') }}">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- Position (RMS) --}}
                            <div class="col-12 form-group m-0 mb-6 px-0">
                                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Position (RMS)<span class="text-color-primary-red">*</span></label>
                                <input type="text" class="form-control" name="vacancy_name" placeholder="Position (RMS)" readonly/>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                        </div>
                    @endif
                </div>

                <h3 class="col-12 text-dark font-weight-bolder font-size-h5 mb-6">Recruitment Process</h3>

                {{-- Recruitment Process --}}
                <div class="col-12 row m-0 mb-6 p-0 h-100">
                    <div class="col-6 row m-0 h-100">
                        <div class="col-12 form-group m-0 px-0">
                            {{-- <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Recruitment Process<span class="text-color-primary-red">*</span></label> --}}
                            <div class="w-auto" id="sortable" style="display: none">
                                <div class="mt-1 w-fit-content d-flex gap-8 cb-drag">
                                    <span type="button" class="btn btn-icon justify-content-start w-fit-content drag-button p-0 mr-2">
                                        <i class="fas fa-grip-vertical text-color-miscellanous icon-lg"></i>
                                    </span>
                                    <label class="checkbox text-color-main-text font-size-paragraphs-caption gap-8">
                                        <input type="checkbox" name="recruitment_process[]" value="flow_id" id="recruitment_process_flow_id"/>
                                        <span></span>
                                        flow_desc
                                    </label>
                                </div>
                            </div>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                    </div>
                </div>

                <h3 class="col-12 text-dark font-weight-bolder font-size-h5 mb-6">Job Summary</h3>

                <div class="col-12 row m-0 mb-4 p-0 h-100">
                    <div class="col-6 row m-0 h-100">
                        {{-- Job Function --}}
                        <div class="col-12 form-group m-0 mb-6 px-0">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Job Function<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control cursor-not-allowed" name="job_func_desc" placeholder="Job Function" disabled/>
                            <input type="hidden" class="form-control" name="job_func_id"/>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>

                        {{-- Job Type --}}
                        <div class="col-12 form-group m-0 mb-6 px-0">
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Job Type<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="job_type_id" data-placeholder="Choose Job Type">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>

                        {{-- Employment Contract --}}
                        <div class="col-12 form-group m-0 mb-6 px-0" @if ($page == 'requisition')style="display: none;"@endif>
                            <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Employment Contract<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="job_kind_id" data-placeholder="Choose Employment Contract">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>

                        {{-- SLA (Target Pemenuhan Hari) --}}
                        <div class="col-12 form-group m-0 mb-6 px-0">
                            <label class="text-color-main-text font-size-paragraphs-caption">SLA (Target Pemenuhan Hari)<span class="text-color-primary-red">*</span></label>
                            <select class="form-control select2" name="duration" data-placeholder="Choose SLA (Target Pemenuhan Hari)">
                                <option></option>
                                <option value="30">30 Hari</option>
                                <option value="45">45 Hari</option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>

                        {{-- Range Salary --}}
                        <div class="col-12 form-group m-0 mb-6 px-0" @if ($page == 'requisition')style="display: none;"@endif>
                            <label class="text-color-main-text font-size-paragraphs-caption">Range Salary</label>
                            <div class="d-flex flex-row">
                                <div class="flex-root form-group mb-0">
                                    <input value="" type="text" data-type="currency" class="form-control" placeholder="Minimum" name="min_salary" id="min_salary"/>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                                <div class="text-center mx-3 mt-3">
                                    <span class="text-color-main-text font-size-paragraphs-caption"> - </span>
                                </div>
                                <div class="flex-root form-group mb-0">
                                    <input value="" type="text" data-type="currency" class="form-control" placeholder="Maximum" name="max_salary" id="max_salary"/>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                            </div>

                            {{-- Range Salary Tools --}}
                            <div class="checkbox-list mt-1 w-fit-content">
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="hide_range_salary" id="hide_range_salary"/>
                                    <span></span>
                                    Hide Range of Salary
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 row m-0 h-100">
                        {{-- Placement Date --}}
                        <div class="col-12 form-group m-0 mb-6 px-0">
                            <label class="text-color-main-text font-size-paragraphs-caption">Placement Date<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control" name="placement_date" placeholder="DD/MM/YYYY"/>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>

                        {{-- Number of Employee Needed --}}
                        <div class="col-12 form-group m-0 mb-6 px-0">
                            <label class="text-color-main-text font-size-paragraphs-caption">Number of Employee Needed<span class="text-color-primary-red">*</span></label>
                            <input type="text" class="form-control" name="total_vacan" min="1" placeholder="1"/>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>

                        {{-- Reason Request --}}
                        <div class="col-12 form-group m-0 mb-6 px-0">
                            <label class="text-color-main-text font-size-paragraphs-caption">
                                Reason Request
                                @if ($page == 'requisition')
                                    <span class="text-color-primary-red">*</span>
                                @endif
                            </label>
                            <select class="form-control select2" name="reason_request" data-placeholder="Choose Reason Request">
                                <option></option>
                                <option value="Perencanaan Tenaga Kerja">Perencanaan Tenaga Kerja</option>
                                <option value="Penggantian karyawan keluar">Penggantian karyawan keluar</option>
                                <option value="Perubahan Struktur Organisasi">Perubahan Struktur Organisasi</option>
                                <option value="Penambahan Kapasitas">Penambahan Kapasitas</option>
                                <option value="Project MIKA baru">Project MIKA baru</option>
                                <option value="Persyaratan legal Akreditasi / perundangan">Persyaratan legal Akreditasi / perundangan</option>
                            </select>
                            <textarea type="text" class="form-control mt-3" name="replacement_reason" placeholder="Notes" maxlength="100"></textarea>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                    </div>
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
                    <div class="col-6 row m-0 h-100">
                        {{-- Gender --}}
                        <div class="col-12 form-group m-0 mb-6 px-0">
                        {{-- <div class="col-12 form-group m-0 mb-6 px-0 hospital"> --}}
                            <label class="text-color-main-text font-size-paragraphs-caption">Gender</label>
                            <select class="form-control select2 selectgender" name="gender" data-placeholder="Choose Gender" placeholder="Choose Gender">
                                <option></option>
                                <option value="All">All Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0" ></span>

                            <div class="checkbox-list mt-1 w-fit-content">
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="vacancy_filter[]" class="form-control-checkbox" value="gender" id="f_gender"/>
                                    <span></span>
                                    Candidate must meet the criteria
                                </label>
                            </div>
                        </div>

                        {{-- Age --}}
                        <div class="col-12 form-group m-0 mb-6 px-0">
                        {{-- <div class="col-12 form-group m-0 mb-6 px-0 hospital corporate"> --}}
                            <label class="text-color-main-text font-size-paragraphs-caption">Age</label>
                            <div class="d-flex flex-row">
                                <div class="flex-root form-group mb-0">
                                    <input type="text"  class="form-control" placeholder="Minimum" name="min_age" id="min_age"/>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                                </div>
                                <div class="text-center mx-3 mt-3">
                                    <span class="text-color-main-text font-size-paragraphs-caption"> - </span>
                                </div>
                                <div class="flex-root form-group mb-0">
                                    <input type="text" class="form-control" placeholder="Maximum" name="max_age" id="max_age"/>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0" ></span>
                                </div>
                            </div>

                            <div class="checkbox-list mt-1 w-fit-content">
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="vacancy_filter[]" class="form-control-checkbox" value="age" id="f_age"/>
                                    <span></span>
                                    Candidate must meet the criteria
                                </label>
                            </div>
                        </div>

                        {{-- Pendidikan --}}
                        <div class="col-12 form-group m-0 mb-6 px-0">
                        {{-- <div class="col-12 form-group m-0 mb-6 px-0 hospital corporate"> --}}
                            <label class="text-color-main-text font-size-paragraphs-caption">Pendidikan</label>
                            <select class="form-control select2-multiple cursor-pointer w-100" name="major_code[]" data-placeholder="Choose Pendidikan" multiple="multiple">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0" ></span>

                            <div class="checkbox-list mt-1 w-fit-content">
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="vacancy_filter[]" value="major" id="f_major_code" class="form-control-checkbox"/>
                                    <span></span>
                                    Candidate must meet the criteria
                                </label>
                            </div>
                        </div>

                        {{-- Strata --}}
                        <div class="col-12 form-group m-0 mb-6 px-0">
                        {{-- <div class="col-12 form-group m-0 mb-6 px-0 hospital corporate"> --}}
                            <label class="text-color-main-text font-size-paragraphs-caption">Strata</label>
                            <select class="form-control select2" name="educ_code" data-placeholder="Choose Strata">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0" ></span>

                            <div class="checkbox-list mt-1 w-fit-content">
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="vacancy_filter[]" value="education" id="f_educ_code" class="form-control-checkbox"/>
                                    <span></span>
                                    Candidate must meet the criteria
                                </label>
                            </div>
                        </div>

                        {{-- IPK --}}
                        <div class="col-12 form-group m-0 mb-6 px-0">
                        {{-- <div class="col-12 form-group m-0 mb-6 px-0 hospital"> --}}
                            <label class="text-color-main-text font-size-paragraphs-caption">IPK</label>
                            <input type="text" class="form-control" placeholder="Example: 3.25" name="gpa">
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>

                            <div class="checkbox-list mt-1 w-fit-content">
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="vacancy_filter[]" class="form-control-checkbox" value="gpa" id="f_gpa"/>
                                    <span></span>
                                    Candidate must meet the criteria
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 row m-0 h-100">
                        {{-- Pengalaman --}}
                        <div class="col-12 form-group m-0 mb-6 px-0">
                        {{-- <div class="col-12 form-group m-0 mb-6 px-0 hospital corporate"> --}}
                            <label class="text-color-main-text font-size-paragraphs-caption">Pengalaman</label>
                            <input type="text" class="form-control" placeholder="Example: 1" name="min_exp"/>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0" ></span>

                            <div class="checkbox-list mt-1 w-fit-content">
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="vacancy_filter[]" value="experience" id="f_min_exp" class="form-control-checkbox"/>
                                    <span></span>
                                    Candidate must meet the criteria
                                </label>
                            </div>
                        </div>

                        <div class="col-12 form-group m-0 mb-6 px-0">
                        {{-- <div class="col-12 form-group m-0 mb-6 px-0 hospital corporate"> --}}
                            <label class="text-color-main-text font-size-paragraphs-caption">Check the box if the candidate must meet that criteria</label>

                            <div class="checkbox-list mt-1 w-fit-content">
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="is_blind" value="1" id="is_blind" class="form-control-checkbox"/>
                                    <span></span>
                                    Tidak Buta Warna
                                </label>
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="is_str_active" value="1" id="is_str_active" class="form-control-checkbox"/>
                                    <span></span>
                                    Memiliki STR yang Masih Berlaku
                                </label>
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="is_brevet" value="1" id="is_brevet" class="form-control-checkbox"/>
                                    <span></span>
                                    Memiliki Sertifikat Brevet yang Masih Berlaku
                                </label>
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="is_btcls" value="1" id="is_btcls" class="form-control-checkbox"/>
                                    <span></span>
                                    Memiliki Sertifikat Pelatihan BTCLS yang Masih Berlaku
                                </label>
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="is_ppgdon" value="1" id="is_ppgdon" class="form-control-checkbox"/>
                                    <span></span>
                                    Memiliki Sertifikat PPGDON yang Masih Berlaku
                                </label>
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="is_iso" value="1" id="is_iso" class="form-control-checkbox"/>
                                    <span></span>
                                    Memiliki Sertifikat ISO yang Masih Berlaku
                                </label>
                                <label class="checkbox text-color-main-text font-size-paragraphs-caption">
                                    <input type="checkbox" name="is_cert" value="1" id="is_cert" class="form-control-checkbox"/>
                                    <span></span>
                                    Memiliki Sertifikat Ruang Khusus yang Masih Berlaku
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pengetahuan & Keterampilan --}}
                <div class="col-6 form-group m-0 mb-6 py-0 h-100">
                    <label class="text-color-main-text font-size-paragraphs-caption">Pengetahuan & Keterampilan<span class="text-color-primary-red">*</span></label>
                    <textarea name="responsibility" class="summernote form-control" placeholder="Add Pengetahuan & Keterampilan here"></textarea>
                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                </div>

                {{-- Persyaratan Fisik & Psikologis --}}
                <div class="col-6 form-group m-0 mb-6 py-0 h-100">
                    <label class="text-color-main-text font-size-paragraphs-caption">Persyaratan Fisik & Psikologis<span class="text-color-primary-red">*</span></label>
                    <textarea name="other" class="summernote form-control" placeholder="Add Persyaratan Fisik & Psikologis here"></textarea>
                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                </div>

                @if ($page == 'activation' || $page == 'vacancy-edit')
                    <input type="hidden" name="flag" id="flag">
                @endif

                <div class="col-12 m-0 mt-10 mb-8">
                    @if ($page == 'activation')
                        <div class="d-flex justify-content-between gap-24 ml-auto w-fit-between">
                            <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium align-self-end back" data-tab="vacancy-information-tab">Back</button>
                            <button type="submit" id="activateSubmit" form="form-requirements" class="btn btn-primary btn-300 font-size-content-label-medium align-self-end">Activate Job</button>
                        </div>
                    @elseif ($page == 'posting')
                        <div class="d-flex justify-content-between gap-24">
                            <button type="submit" id="draft" class="btn btn-secondary btn-300 text-color-main-text font-size-content-label-medium align-self-start mr-2">Save as Draft</button>
                            <div class="d-flex gap-24">
                                <button  type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium align-self-end back" data-tab="vacancy-information-tab">Back</button>
                                <button  type="submit" id="postingSubmit" form="form-requirements" class="btn btn-primary btn-300 font-size-content-label-medium align-self-end">Publish</button>
                            </div>
                        </div>
                    @elseif ($page == 'vacancy-edit')
                        <div class="d-flex justify-content-between gap-24">
                            <button type="submit" id="deactivate" class="btn btn-danger btn-300 text-white font-size-content-label-medium align-self-start mr-2" style="display: none">Deactivate</button>
                            <button type="submit" id="draft" class="btn btn-secondary btn-300 text-color-main-text font-size-content-label-medium align-self-start mr-2" style="display: none">Update Draft</button>
                            <div class="d-flex gap-24">
                                <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium align-self-end back" data-tab="vacancy-information-tab">Back</button>
                                <button type="submit" id="postingUpdate" form="form-requirements" class="btn btn-primary btn-300 font-size-content-label-medium align-self-end">Update</button>
                            </div>
                        </div>
                    @elseif ($page == 'requisition')
                        <div class="d-flex justify-content-between gap-24 ml-auto">
                            <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium align-self-end back" data-tab="vacancy-information-tab">Back</button>
                            <button type="submit" id="sendRequest" form="form-requirements" class="btn btn-primary btn-300 font-size-content-label-medium align-self-end">Send Request</button>
                        </div>
                    @elseif ($page == 'approve')
                        <button  type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium float-right back" data-tab="vacancy-information-tab">Back</button>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

@include('pages.components.global._modal-job-master')
