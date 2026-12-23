<div class="row">
    @include('pages.components.title._title-job-requisition', [
        'title' => null,
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
    ])

    {{-- Job Requisition Invite --}}
    <div class="col-12 mb-5">
        <div class="card card-custom card-border gutter-b border-radius-8">
            <div class="card-header border-0 bg-white py-5">
                <div>
                    <h3 class="text-color-secondary-blue-600 font-size-heading-1 mb-4">Job Requisition Invite</h3>
                    <span class="text-color-main-text font-size-paragraphs-h4">Please fill out this form below</span>
                </div>
            </div>

            <div class="card-body py-0">
                <form id="form_requisition" class="form">

                    {{-- Department --}}
                    <div class="form-group">
                        <div class="w-100">
                            <label class="text-color-main-text font-size-content-caption">Department</label>
                            <select onchange="get_user()" class="form-control kt-select2 select2 department" id="department_id" name="department_id" data-placeholder="Choose Department">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                    </div>

                    {{-- User's Name --}}
                    <div class="form-group">
                        <div class="w-100">
                            <label class="text-color-main-text font-size-content-caption">User's Name</label>
                            <select class="form-control kt-select2 select2 department" id="email_user" name="email_user" data-placeholder="Choose user's name">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <div class="form-group text-right mt-10">
                            <button type="submit" id="btn-submit" class="btn btn-primary font-size-label-medium border-radius-8 mr-2 px-15">Send Requisition Form</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
