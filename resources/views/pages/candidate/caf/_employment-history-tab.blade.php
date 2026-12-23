{{-- Content Tab Employment History --}}
<div class="tab-pane fade m-0 p-0 show" id="employment-history" role="tabpanel" aria-labelledby="employment-history-tab">
    <form id="form-employment-history" autocomplete="off">
        <div class="row m-0 p-0">
            <div class="col-12 d-flex flex-column m-0 pt-0 pb-8 px-0">
                <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-5 px-0">Employment History</h5>
                <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
            </div>

            <div class="col-12 m-0 px-0" id="employment_history_repeater">
                <div data-repeater-list="employment_history_repeater">
                    <div data-repeater-item>
                        {{-- remove --}}
                        <div class="separator separator-danger text-color-primary-red font-size-heading-2 cursor-pointer mt-10 mb-14" data-repeater-delete="employment_history_repeater" type="button" value="Delete">Remove Employment History</div>

                        <div class="row m-0 w-100">
                            <div class="col-6 row m-0 pl-0 h-100">
                                {{-- Company Name --}}
                                <div class="col-6 form-group pl-0 mb-8 h-100">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Company Name</label>
                                    <input type="text" class="form-control company_name" name="company_name" placeholder="Company Name">
                                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                                </div>
    
                                {{-- Line of Business --}}
                                <div class="col-6 form-group pr-0 mb-8 h-100">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Line of Business</label>
                                    <input type="text" class="form-control line_of_business" name="line_of_business" placeholder="Line of Business">
                                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                                </div>
    
                                {{-- Position --}}
                                <div class="col-6 form-group pl-0 mb-8 h-100">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Position</label>
                                    <input type="text" class="form-control position" name="position" placeholder="Position">
                                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                                </div>

                                {{--  Monthly Remuneration ( Rupiah ) --}}
                                <div class="col-6 form-group pr-0 mb-8 h-100">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Monthly Remuneration ( Rupiah )</label>
                                    <input type="text" class="form-control monthly_remuneration" data-type="currency" name="monthly_remuneration" placeholder="Monthly Remuneration ( Rupiah )">
                                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                                </div>
    
                                {{--  Period --}}
                                <div class="col-12 form-group px-0 mb-8 h-100">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Period</label>
                                    <div class="d-flex gap-24">
                                        <input type="text" class="form-control start_year" name="start_year" placeholder="From" readonly>
                                        <input type="text" class="form-control end_year" name="end_year" placeholder="To" readonly>
                                    </div>
                                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                                </div>
    
                                {{-- Address --}}
                                <div class="col-6 form-group pl-0 mb-8 h-100">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Address</label>
                                    <input type="text" class="form-control address" name="address" placeholder="Address">
                                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                                </div>

                                {{-- Telephone --}}
                                <div class="col-6 form-group pr-0 mb-8 h-100">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Telephone</label>
                                    <input type="text" class="form-control telephone" name="telephone" placeholder="Telephone">
                                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                                </div>
                            </div>
                            <div class="col-6 row m-0 pr-0 h-100">
                                {{-- Job Description & Responsibility --}}
                                <div class="col-12 form-group pl-0 mb-8 h-100">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Job Description & Responsibility</label>
                                    <textarea class="form-control job_description" placeholder="Job Description & Responsibility" style="height: 134px;" name="job_description"></textarea>
                                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                                </div>
    
                                {{-- Job Responsibility --}}
                                {{-- <div class="col-12 form-group pl-0 mb-8">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Job Responsibility</label>
                                    <textarea class="form-control" name="job_responsibility" placeholder="Job Responsibility" style="height: 134px;"></textarea>
                                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                                </div> --}}
    
                                {{-- Resignation Reason --}}
                                <div class="col-12 form-group pl-0 mb-8 h-100">
                                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Resignation Reason</label>
                                    <textarea class="form-control resignation_reason" placeholder="Resignation Reason" style="height: 134px;" name="resignation_reason" ></textarea>
                                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- add --}}
                <div class="separator separator-primary text-color-primary-blue-500 font-size-heading-2 cursor-pointer my-10" data-repeater-create="employment_history_repeater" type="button">Add more Employment History</div>
            </div>

            {{-- Draw your position in the organization structure of the last company where you worked at : --}}
            {{-- <div class="col-12 form-group pl-0 mt-4 mb-8">
                <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Draw your position in the organization structure of the last company where you worked at :</label>
                <div class="dropzone dropzone-default dropzone-success py-15" id="organization_structure">
                    <div class="dropzone-msg dz-message needsclick">
                        <svg width="92" height="84" viewBox="0 0 92 84" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M80.1948 29.1112V28.2223C80.0054 20.6973 76.8467 13.5527 71.4082 8.34844C65.9697 3.14414 58.6931 0.302735 51.1671 0.444515C45.562 0.398779 40.0631 1.97374 35.3322 4.97987C30.6012 7.986 26.8397 12.2952 24.5004 17.389C17.9137 18.1237 11.8259 21.2505 7.39171 26.1762C2.95757 31.1019 0.485623 37.4838 0.444824 44.1112C0.452108 47.6227 1.15144 51.0984 2.50283 54.3395C3.85422 57.5807 5.83117 60.5236 8.32067 63.0002C10.8102 65.4768 13.7634 67.4385 17.0115 68.773C20.2596 70.1075 23.7388 70.7888 27.2504 70.7778H37.6671V65.2223H27.2504C21.8813 64.9317 16.822 62.6166 13.0923 58.7436C9.36256 54.8706 7.2397 49.7276 7.15162 44.3514C7.06355 38.9752 9.0168 33.7655 12.6177 29.7724C16.2185 25.7793 21.1993 23.2997 26.5559 22.8334H28.417L29.0559 21.0834C30.7787 16.6088 33.8337 12.7709 37.8078 10.0883C41.782 7.40571 46.4839 6.00778 51.2782 6.0834C57.3311 5.94119 63.1949 8.19719 67.5916 12.3598C71.9883 16.5223 74.5615 22.254 74.7504 28.3056C74.7886 29.0459 74.7886 29.7876 74.7504 30.5278L74.5282 32.5278L76.3337 33.3612C79.8259 34.9344 82.6696 37.6625 84.3864 41.0863C86.1032 44.5102 86.5884 48.4209 85.7603 52.1604C84.9321 55.9 82.8413 59.2402 79.8395 61.6192C76.8376 63.9981 73.108 65.2705 69.2782 65.2223H54.3337V70.7778H69.2782C74.2184 70.8133 79.0295 69.2015 82.9514 66.1972C86.8732 63.1929 89.6821 58.9673 90.9342 54.1883C92.1863 49.4093 91.8103 44.3493 89.8654 39.8079C87.9205 35.2665 84.5177 31.5027 80.1948 29.1112V29.1112Z" fill="#0A84FF"/>
                            <path d="M57.7792 54.3055C58.3333 54.3143 58.8774 54.1572 59.3415 53.8544C59.8056 53.5515 60.1685 53.1168 60.3835 52.606C60.5986 52.0953 60.656 51.5319 60.5483 50.9883C60.4406 50.4447 60.1727 49.9457 59.7792 49.5555L45.8903 35.6666L32.0014 49.5555C31.5464 50.0869 31.3086 50.7705 31.3356 51.4696C31.3626 52.1687 31.6524 52.8318 32.1471 53.3265C32.6418 53.8212 33.305 54.111 34.0041 54.138C34.7032 54.165 35.3867 53.9273 35.9181 53.4722L43.1125 46.3888V80.4166C43.1125 81.1533 43.4052 81.8599 43.9261 82.3808C44.4471 82.9018 45.1536 83.1944 45.8903 83.1944C46.627 83.1944 47.3336 82.9018 47.8545 82.3808C48.3754 81.8599 48.6681 81.1533 48.6681 80.4166V46.3888L55.807 53.5277C56.3357 54.0375 57.0448 54.3172 57.7792 54.3055Z" fill="#0A84FF"/>
                        </svg>
                        <h3 class="dropzone-msg-title text-color-main-text font-size-heading-5 mt-4 mb-7 pb-0">Drag & drop files here or click to upload.</h3>
                        <span class="dropzone-msg-desc text-color-main-text font-size-heading-5">Supported formates : JPG. JPEG. PNG. PDF.</span>
                    </div>
                </div>
                <input type="hidden" name="filename">
                <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
            </div> --}}

            <div class="col-12 form-group d-flex gap-24 justify-content-end m-0 pt-10 pb-0 px-0">
                <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium back" data-tab="skills-tab">Prev</button>
                <button type="submit" form="form-employment-history" class="btn btn-primary btn-300 font-size-content-label-medium next">Save & Next</button>
            </div>
        </div>
    </form>
</div>