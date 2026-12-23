<div class="modal fade" id="modalMatch" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-2">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Candidate Match</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2"/>
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 py-7">
                <div id="loading-candidate-match" class="text-center w-100 py-20">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <div class="mb-4 w-100" id="candidate-match" style="display: none">
                    <div class="d-flex flex-column w-100">
                        <span class="text-color-main-text font-size-heading-3 font-weight-bold m-0 mb-4 p-0 pl-3">Mandatory Requirements</span>
                        <div class="row m-0 p-0">
                            <div class="col-12 row m-0 mb-4 p-0">
                                <table class="table mb-4 w-100">
                                    <thead>
                                        <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                            <th class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Requirement Type</th>
                                            <th class="text-color-main-text font-size-heading-5 font-weight-bold w-20">Vacancy Requirement</th>
                                            <th class="text-color-main-text font-size-heading-5 font-weight-bold w-20">Candidate</th>
                                            <th class="text-color-main-text font-size-heading-5 font-weight-bold w-10">Match</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody-mandatory-requirements"></tbody>
                                </table>
                            </div>
                        </div>
    
                        <span class="text-color-main-text font-size-heading-3 font-weight-bold m-0 mb-4 p-0 pl-3">Requirements</span>
                        <div class="row m-0 p-0">
                            <div class="col-12 row m-0 mb-4 p-0">
                                <table class="table mb-4 w-100">
                                    <thead>
                                        <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                            <th class="text-color-main-text font-size-heading-5 font-weight-bold w-50">Requirement Type</th>
                                            <th class="text-color-main-text font-size-heading-5 font-weight-bold w-20">Vacancy Requirement</th>
                                            <th class="text-color-main-text font-size-heading-5 font-weight-bold w-20">Candidate</th>
                                            <th class="text-color-main-text font-size-heading-5 font-weight-bold w-10">Match</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody-requirements"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
