<div class="row">
    <div class="col-12 mb-5">
        <div class="card card-custom card-border gutter-b border-radius-8">
            <div class="card-header border-0 align-self-center py-8">
                <h1 class="card-title text-color-main-text font-weight-boldest font-size-1-8-rem" id="form-title"></h1>
            </div>

            <div class="card-body py-0">
                <div id="loading-vacancy-detail" class="text-center w-100 py-20">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <div class="mb-4 w-100" id="vacancy-detail" style="display: none">
                    <div class="d-flex flex-column w-100">
                        <div class="row m-0 p-0">
                            <div class="col-12 row m-0 mb-4 p-0">
                                <table class="table mb-4 w-100">
                                    <tr>
                                        <td class="border-0 py-0 pl-0 w-50">
                                            <table class="table">
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td colspan="3"><span class="text-color-main-text font-size-heading-3 font-weight-bold m-0 mb-4 p-0">Job Summary</span></td>
                                                </tr>
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Position</td>
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                    <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_vacancy_name">-</td>
                                                </tr>
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Department</td>
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                    <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_department_desc">-</td>
                                                </tr>
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Level</td>
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                    <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_job_level_desc">-</td>
                                                </tr>
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Status</td>
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                    <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_job_type_desc">-</td>
                                                </tr>
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">City</td>
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                    <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_city_name">-</td>
                                                </tr>
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Location</td>
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                    <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_location">-</td>
                                                </tr>
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Number of Requests</td>
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                    <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_total_vacan">-</td>
                                                </tr>
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Number of Subordinates</td>
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                    <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_total_subordinate">-</td>
                                                </tr>
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Placement Date</td>
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                    <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_placement_date">-</td>
                                                </tr>
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Reason Request</td>
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                    <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_reason">-</td>
                                                </tr>
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Replacement Name</td>
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                    <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_replacement_name">-</td>
                                                </tr>
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Range Salary</td>
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                    <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_range_salary">-</td>
                                                </tr>

                                            </table>
                                        </td>
                                        <td class="border-0 py-0 pr-0 w-50">
                                            <table class="table">
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td colspan="3"><span class="text-color-main-text font-size-heading-3 font-weight-bold m-0 mb-4 p-0">Requirements</span></td>
                                                </tr>
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Gender</td>
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                    <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_gender">-</td>
                                                </tr>
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Age</td>
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                    <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_age">-</td>
                                                </tr>
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Education</td>
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                    <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_educ_desc">-</td>
                                                </tr>
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Major</td>
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                    <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_major_name">-</td>
                                                </tr>
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Experience</td>
                                                    <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                                    <td class="text-color-main-text font-size-heading-5 w-60 vacancy-details" id="vd_min_exp">-</td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="row m-0 p-0">
                            <div class="col-12 row m-0 mb-4 p-0">
                                <table class="table mb-4 w-100">
                                    <tr>
                                        <td class="border-0 py-0 pl-0 w-50">
                                            <table class="table">
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td><span class="text-color-main-text font-size-heading-3 font-weight-bold m-0 mb-4 p-0">Responsibility</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-color-main-text font-size-heading-5 border-top-0 w-75 vacancy-details" id="vd_responsibility">-</td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td class="border-0 py-0 pl-0 w-50">
                                            <table class="table">
                                                <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                                    <td><span class="text-color-main-text font-size-heading-3 font-weight-bold m-0 mb-4 p-0">Qualification</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-color-main-text font-size-heading-5 border-top-0 w-75 vacancy-details" id="vd_other">-</td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>

                                {{-- <span class="text-danger font-size-content-label m-0 p-0 pl-5">* Candidate must meet the criteria</span> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 mb-5 d-none" id="proposal">
        <div class="card card-custom card-border gutter-b border-radius-8">
            <div class="card-header border-0 align-self-center py-8">
                <h1 class="card-title text-color-main-text font-weight-boldest font-size-1-8-rem">Candidate's Proposal</h1>
            </div>

            <div class="card-body py-0">
                <span id="candidate_proposal"></span>
            </div>
        </div>
    </div>

    <div class="col-12 mb-5" id="approval-action" style="display: none">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header d-flex flex-column border-0 bg-white p-8 m-0">
                <h5 class="card-title text-color-secondary-blue-600 font-size-heading-1 font-weight-bolder">Approval Form</h5>
                <span class="text-color-secondary-blue-600 font-size-heading-4">Approval Form</span>
            </div>
            <div class="card-body pt-0">
                <form id="form-approve" class="row m-0 p-0" style="display: block;">
                    <div class="col-12 m-0 p-0">
                        <div class="form-group notes">
                            <label class="text-color-main-text font-size-paragraphs-caption mt-5">Notes</label>
                            <textarea id="approval_reason" name="approval_reason" class="form-control error" rows="2" placeholder="Add description here"></textarea>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-8 m-0 p-0">
                        <button type="submit" id="deny" class="btn btn-danger btn-300 text-white font-size-content-label-medium">Reject</button>
                        <button type="submit" id="approve" form="form-approve" class="btn btn-success btn-300 font-size-content-label-medium">Approve</button>
                    </div>
                </form>

                <label class="text-center text-color-main-text font-size-heading-1 my-8 w-100" id="status-approve" style="display: none;">You've responded this Job Requisition</label>
                <div class="text-center text-color-main-text font-size-heading-1 my-8 gap-8 w-100" id="status-submitted" style="display: none;">
                    <h2>Success!</h2>
                    <h5>Your response has been submitted!</h5>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 mb-5" id="user-approvals" style="display: block;">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header d-flex flex-column border-0 bg-white p-8 m-0">
                <h5 class="card-title text-color-secondary-blue-600 font-size-heading-1 font-weight-bolder">Approval History</h5>
                <span class="text-color-secondary-blue-600 font-size-heading-4">User Approval History</span>
            </div>
            <div class="card-body pt-0">
                <div id="loading-approval-history" class="text-center w-100 py-20">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <div class="row m-0 p-0 w-100" id="approval-history" style="display: block;">
                    <div class="col-12 overflow-y-auto" id="timeline">
                        <div class="timeline timeline-2" id="approval-history-timeline">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
