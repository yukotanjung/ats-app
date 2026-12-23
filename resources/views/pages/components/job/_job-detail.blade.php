{{-- modal vacancy detail --}}
<div class="modal fade" id="modalVacancyDetail" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-2">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Vacancy Detail</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2"/>
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 pt-7 pb-0">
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
</div>
