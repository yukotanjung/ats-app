{{-- modal schedule --}}
<div class="modal fade" id="modalSchedule" data-backdrop="static" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content py-5 px-8 border-radius-24">
            <div class="modal-header border-bottom-0 m-0 p-0">
                <div class="d-flex flex-column pt-6 pb-0 m-0 w-100">
                    <h5 class="modal-title text-color-secondary-blue-600 font-size-heading-1 w-100 pt-0 pb-2" id="titleSchedule">Set Up Your Process</h5>
                    <p class="text-color-text-2 font-size-heading-4 m-0 p-0" id="subTitleFlow" style="display: none">Please choose the process you want to set up</p>
                    <p class="text-color-text-2 font-size-heading-4 m-0 p-0" id="subTitleSchedule" style="display: none">Add interview to your calendar</p>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20.875 20.875L12.125 12.125M20.875 12.125L12.125 20.875" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" />
                        <path d="M16.5013 31.0834C24.5555 31.0834 31.0846 24.5542 31.0846 16.5001C31.0846 8.44593 24.5555 1.91675 16.5013 1.91675C8.44715 1.91675 1.91797 8.44593 1.91797 16.5001C1.91797 24.5542 8.44715 31.0834 16.5013 31.0834Z" stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>
            <div class="modal-body m-0 p-0">
                <div id="loading-schedule" class="text-center w-100 py-20">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                {{-- Form Interview Flow --}}
                <form id="formFlow" class="row m-0 my-4 p-0" style="display: none;">
                    <div class="col-12 d-flex flex-column form-group mt-0 mb-8 p-0">
                        <label class="text-color-text-hierarchy-2 font-size-content-label mb-4">Stages</label>
                        <div class="input-icon mb-2">
                            <input name="search" value="" type="text" class="form-control border-radius-8" placeholder="Search...">
                            <span>
                                <i class="flaticon2-search-1 icon-md"></i>
                            </span>
                        </div>
                        <div class="overflow-y-auto" style="height: 255px">
                            <table id="listFlow" class="w-100"></table>
                        </div>
                    </div>

                    <div class="col-12 d-flex gap-8 m-0 p-0">
                        <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                        <button type="submit" form="formFlow" id="btn-flow-next" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium" disabled>Next</button>
                    </div>
                </form>

                {{-- Form Interview --}}
                <form action="/process/interview/add" data-type="schedule" class="row w-100 m-0 p-0" autocomplete="off" id="formSchedule" style="display: none;">
                    <input type="hidden" name="iid">
                    <input type="hidden" name="vid">
                    <input type="hidden" name="cid">
                    <input type="hidden" name="vname">

                    {{-- add title --}}
                    <div class="col-12 form-group w-100 m-0 pt-7 pb-8 pl-0 pr-3 m-0">
                        <input type="text" name="title" class="form-control schedule-form text-color-main-text font-size-paragraphs-h4" placeholder="Add Title">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    {{-- change time --}}
                    <div class="col-1 align-self-center w-100 m-0 pt-0 pb-8 px-0 m-0">
                        <svg width="30" height="31" viewBox="0 0 30 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15 28.0757C21.9036 28.0757 27.5 22.4792 27.5 15.5757C27.5 8.67212 21.9036 3.07568 15 3.07568C8.09644 3.07568 2.5 8.67212 2.5 15.5757C2.5 22.4792 8.09644 28.0757 15 28.0757Z" stroke="#9EA3B1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M18.75 20.5757L15.7325 17.5582C15.2636 17.0895 15.0001 16.4537 15 15.7907V8.07568" stroke="#9EA3B1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="col-11 w-100 m-0 pt-0 pb-8 pl-3 pr-0 m-0" id="time-text">
                        <span class="d-block text-color-main-text font-size-heading-4 pb-2" id="date_text"></span>
                        <span class="d-block text-color-main-text font-size-paragraphs-h4"><span id="tz">(GMT+07:00) Western Indonesian Time</span> - <a href="#" class="text-color-primary-blue-500" onclick="changeTime()">Change Time</a></span>
                    </div>
                    <div class="col-11 form-group row w-100 m-0 pt-0 pb-8 pl-3 pr-0 m-0" id="time-form" style="display: none;">
                        <div class="col-6 w-100 m-0 pt-0 pb-2 pl-0 pr-2">
                            <input type="text" name="tmp_date" class="form-control form-control-solid w-100" readonly placeholder="Date" />
                            <input type="hidden" name="date">
                        </div>
                        <div class="col-6 d-flex flex-row align-items-center w-100 m-0 pt-0 pb-2 px-0">
                            <div class="w-100 m-0 p-0">
                                <input type="text" name="time_start" class="form-control form-control-solid w-100" readonly placeholder="Start" />
                            </div>
                            <span class="px-2">-</span>
                            <div class="w-100 m-0 p-0">
                                <input type="text" name="time_end" class="form-control form-control-solid w-100" readonly placeholder="End" />
                            </div>
                        </div>
                        <div class="col-12 w-100 m-0 p-0">
                            <select class="form-control select2 border-radius-8 bg-light-secondary w-100" name="tz" data-placeholder="Time Zone">
                                <option></option>
                                <option value="wib" selected>(GMT+07:00) Western Indonesian Time</option>
                                <option value="wita">(GMT+08:00) Center Indonesian Time</option>
                                <option value="wit">(GMT+09:00) Eastern Indonesian Time</option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                    </div>

                    {{-- add guests --}}
                    <div class="col-1 align-self-center w-100 m-0 pt-0 pb-8 px-0 m-0">
                        <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M28.125 26.25C28.125 26.25 30 26.25 30 24.375C30 22.5 28.125 16.875 20.625 16.875C13.125 16.875 11.25 22.5 11.25 24.375C11.25 26.25 13.125 26.25 13.125 26.25H28.125ZM13.1662 24.375C13.1524 24.3731 13.1386 24.3706 13.125 24.3675C13.1269 23.8725 13.4381 22.4363 14.55 21.1425C15.585 19.9294 17.4037 18.75 20.625 18.75C23.8444 18.75 25.6631 19.9312 26.7 21.1425C27.8119 22.4363 28.1213 23.8744 28.125 24.3675L28.11 24.3713C28.1013 24.3727 28.0925 24.374 28.0837 24.375H13.1662ZM20.625 13.125C21.6196 13.125 22.5734 12.7299 23.2766 12.0267C23.9799 11.3234 24.375 10.3696 24.375 9.375C24.375 8.38044 23.9799 7.42661 23.2766 6.72335C22.5734 6.02009 21.6196 5.625 20.625 5.625C19.6304 5.625 18.6766 6.02009 17.9734 6.72335C17.2701 7.42661 16.875 8.38044 16.875 9.375C16.875 10.3696 17.2701 11.3234 17.9734 12.0267C18.6766 12.7299 19.6304 13.125 20.625 13.125ZM26.25 9.375C26.25 10.1137 26.1045 10.8451 25.8218 11.5276C25.5391 12.2101 25.1248 12.8301 24.6025 13.3525C24.0801 13.8748 23.4601 14.2891 22.7776 14.5718C22.0951 14.8545 21.3637 15 20.625 15C19.8863 15 19.1549 14.8545 18.4724 14.5718C17.7899 14.2891 17.1699 13.8748 16.6475 13.3525C16.1252 12.8301 15.7109 12.2101 15.4282 11.5276C15.1455 10.8451 15 10.1137 15 9.375C15 7.88316 15.5926 6.45242 16.6475 5.39752C17.7024 4.34263 19.1332 3.75 20.625 3.75C22.1168 3.75 23.5476 4.34263 24.6025 5.39752C25.6574 6.45242 26.25 7.88316 26.25 9.375ZM13.005 17.4C12.255 17.1638 11.4818 17.0086 10.6987 16.9369C10.2587 16.895 9.81699 16.8744 9.375 16.875C1.875 16.875 0 22.5 0 24.375C0 25.6256 0.624375 26.25 1.875 26.25H9.78C9.50204 25.6647 9.36342 25.0229 9.375 24.375C9.375 22.4813 10.0819 20.5462 11.4188 18.93C11.8744 18.3787 12.405 17.8631 13.005 17.4ZM9.225 18.75C8.11529 20.4174 7.51583 22.3722 7.5 24.375H1.875C1.875 23.8875 2.1825 22.4438 3.3 21.1425C4.32188 19.95 6.0975 18.7875 9.225 18.7519V18.75ZM2.8125 10.3125C2.8125 8.82066 3.40513 7.38992 4.46002 6.33502C5.51492 5.28013 6.94566 4.6875 8.4375 4.6875C9.92934 4.6875 11.3601 5.28013 12.415 6.33502C13.4699 7.38992 14.0625 8.82066 14.0625 10.3125C14.0625 11.8043 13.4699 13.2351 12.415 14.29C11.3601 15.3449 9.92934 15.9375 8.4375 15.9375C6.94566 15.9375 5.51492 15.3449 4.46002 14.29C3.40513 13.2351 2.8125 11.8043 2.8125 10.3125ZM8.4375 6.5625C7.44294 6.5625 6.48911 6.95759 5.78585 7.66085C5.08259 8.36411 4.6875 9.31794 4.6875 10.3125C4.6875 11.3071 5.08259 12.2609 5.78585 12.9642C6.48911 13.6674 7.44294 14.0625 8.4375 14.0625C9.43206 14.0625 10.3859 13.6674 11.0892 12.9642C11.7924 12.2609 12.1875 11.3071 12.1875 10.3125C12.1875 9.31794 11.7924 8.36411 11.0892 7.66085C10.3859 6.95759 9.43206 6.5625 8.4375 6.5625Z" fill="#ABABAB" />
                        </svg>
                    </div>
                    <div class="col-11 form-group autocomplete w-100 m-0 pt-0 pb-4 pl-3 pr-3 m-0">
                        <input type="text" id="addGuest" name="guest" class="form-control schedule-form text-color-main-text font-size-paragraphs-h4" placeholder="Add Guests">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    {{-- guests --}}
                    <div class="col-1 w-100 m-0 pt-0 pb-8 px-0 m-0"></div>
                    <div class="col-11 d-flex flex-column w-100 m-0 pt-0 pb-8 pl-3 pr-3 m-0 guests"></div>

                    {{-- add gmeet --}}
                    <div class="col-1 align-self-center w-100 m-0 pt-0 pb-8 px-0 m-0">
                        <svg width="30" height="31" viewBox="0 0 30 31" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <rect y="0.5" width="30" height="30" fill="url(#pattern0)" />
                            <defs>
                                <pattern id="pattern0" patternContentUnits="objectBoundingBox" width="1" height="1">
                                    <use xlink:href="#image0_445_9737" transform="scale(0.00520833)" />
                                </pattern>
                                <image id="image0_445_9737" width="192" height="192" xlink:href="data:image/png;base64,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" />
                            </defs>
                        </svg>
                    </div>
                    <div class="col-10 w-100 m-0 pt-0 pb-8 pl-3 pr-3 m-0">
                        <span class="d-block text-color-main-text font-size-heading-4 pb-2">Add Google Meet Video Conferencing</span>
                        <span class="d-block text-color-text-hierarchy font-size-paragraphs-h4">For Online Interview</span>
                    </div>
                    <div class="col-1 align-self-center w-100 m-0 pt-0 pb-8 px-0 m-0">
                        <label class="checkbox">
                            <input type="checkbox" name="cb_gmeet" />
                            <span class="custom-checkbox"></span>
                        </label>
                    </div>

                    {{-- add location --}}
                    <div class="col-1 align-self-center w-100 m-0 pt-0 pb-8 px-0 m-0">
                        <svg width="21" height="28" viewBox="0 0 21 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.1899 6.7373C9.44826 6.7373 8.72324 6.95724 8.10655 7.36929C7.48987 7.78135 7.00922 8.36702 6.72539 9.05224C6.44157 9.73746 6.3673 10.4915 6.512 11.2189C6.65669 11.9463 7.01385 12.6145 7.53829 13.139C8.06274 13.6634 8.73093 14.0206 9.45835 14.1652C10.1858 14.3099 10.9398 14.2357 11.625 13.9519C12.3102 13.668 12.8959 13.1874 13.308 12.5707C13.72 11.954 13.9399 11.229 13.9399 10.4873C13.9388 9.49309 13.5434 8.53992 12.8403 7.8369C12.1373 7.13389 11.1842 6.73844 10.1899 6.7373ZM10.1899 12.3623C9.8191 12.3623 9.45659 12.2523 9.14825 12.0463C8.83991 11.8403 8.59958 11.5474 8.45767 11.2048C8.31575 10.8622 8.27862 10.4852 8.35097 10.1215C8.42332 9.7578 8.60189 9.4237 8.86412 9.16148C9.12634 8.89926 9.46043 8.72068 9.82415 8.64833C10.1879 8.57598 10.5649 8.61312 10.9075 8.75503C11.2501 8.89695 11.5429 9.13727 11.7489 9.44561C11.955 9.75395 12.0649 10.1165 12.0649 10.4873C12.0644 10.9844 11.8666 11.461 11.5151 11.8125C11.1636 12.164 10.687 12.3617 10.1899 12.3623Z" fill="#ABABAB" />
                            <path d="M17.3958 3.27589C15.6141 1.49466 13.2358 0.436542 10.7198 0.305745C8.20389 0.174948 5.72866 0.980747 3.77189 2.56762C1.81511 4.1545 0.515508 6.40995 0.123896 8.89868C-0.267716 11.3874 0.276428 13.933 1.65131 16.0441L8.7357 26.9199C8.89335 27.1619 9.10891 27.3607 9.36284 27.4983C9.61676 27.636 9.90102 27.7081 10.1899 27.7081C10.4787 27.7081 10.7629 27.636 11.0169 27.4983C11.2708 27.3607 11.4864 27.1619 11.644 26.9199L18.7286 16.0441C20.0044 14.0857 20.5681 11.7484 20.3255 9.42374C20.0828 7.09913 19.0485 4.92857 17.3958 3.27589ZM17.1576 15.0207L10.1899 25.7169L3.22209 15.0207C1.08928 11.7465 1.54672 7.36485 4.30976 4.60169C5.08194 3.82949 5.99866 3.21694 7.00758 2.79903C8.01649 2.38111 9.09784 2.16602 10.1899 2.16602C11.2819 2.16602 12.3633 2.38111 13.3722 2.79903C14.3811 3.21694 15.2978 3.82949 16.07 4.60169C18.833 7.36485 19.2904 11.7465 17.1576 15.0207Z" fill="#ABABAB" />
                        </svg>
                    </div>
                    <div class="col-11 form-group w-100 m-0 pt-0 pb-8 pl-3 pr-3 m-0">
                        <input type="text" id="addLocation" name="location" class="form-control schedule-form text-color-main-text font-size-paragraphs-h4" placeholder="Add Location">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    {{-- add description --}}
                    <div class="col-1 align-self-start w-100 m-0 pt-0 pb-10 px-0 m-0">
                        <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_445_9802)">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 7.03125C0 6.65829 0.148158 6.3006 0.411881 6.03688C0.675604 5.77316 1.03329 5.625 1.40625 5.625H28.5938C28.9667 5.625 29.3244 5.77316 29.5881 6.03688C29.8518 6.3006 30 6.65829 30 7.03125C30 7.40421 29.8518 7.7619 29.5881 8.02562C29.3244 8.28934 28.9667 8.4375 28.5938 8.4375H1.40625C1.03329 8.4375 0.675604 8.28934 0.411881 8.02562C0.148158 7.7619 0 7.40421 0 7.03125H0ZM0 15C0 14.627 0.148158 14.2694 0.411881 14.0056C0.675604 13.7419 1.03329 13.5938 1.40625 13.5938H28.5938C28.9667 13.5938 29.3244 13.7419 29.5881 14.0056C29.8518 14.2694 30 14.627 30 15C30 15.373 29.8518 15.7306 29.5881 15.9944C29.3244 16.2581 28.9667 16.4062 28.5938 16.4062H1.40625C1.03329 16.4062 0.675604 16.2581 0.411881 15.9944C0.148158 15.7306 0 15.373 0 15H0ZM1.40625 21.5625C1.03329 21.5625 0.675604 21.7107 0.411881 21.9744C0.148158 22.2381 0 22.5958 0 22.9688C0 23.3417 0.148158 23.6994 0.411881 23.9631C0.675604 24.2268 1.03329 24.375 1.40625 24.375H19.2188C19.5917 24.375 19.9494 24.2268 20.2131 23.9631C20.4768 23.6994 20.625 23.3417 20.625 22.9688C20.625 22.5958 20.4768 22.2381 20.2131 21.9744C19.9494 21.7107 19.5917 21.5625 19.2188 21.5625H1.40625Z" fill="#ABABAB" />
                            </g>
                            <defs>
                                <clipPath id="clip0_445_9802">
                                    <rect width="30" height="30" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div class="col-11 form-group w-100 m-0 pt-0 pb-10 pl-3 pr-3 m-0">
                        <textarea name="description" class="form-control schedule-form text-color-main-text font-size-paragraphs-h4" placeholder="Add Description"></textarea>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    {{-- add attachment --}}
                    {{-- <div class="col-1 align-self-start w-100 m-0 pt-1 pb-8 px-0 m-0">
                        <i class="fa fa-paperclip icon-xxl"></i>
                    </div>
                    <div class="col-11 form-group w-100 m-0 pt-0 pb-8 pl-3 pr-3 m-0">
                        <div class="dropzone dropzone-default dropzone-success py-15" id="i_attachment">
                            <div class="dropzone-msg dz-message needsclick">
                                <svg width="92" height="84" viewBox="0 0 92 84" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M80.1948 29.1112V28.2223C80.0054 20.6973 76.8467 13.5527 71.4082 8.34844C65.9697 3.14414 58.6931 0.302735 51.1671 0.444515C45.562 0.398779 40.0631 1.97374 35.3322 4.97987C30.6012 7.986 26.8397 12.2952 24.5004 17.389C17.9137 18.1237 11.8259 21.2505 7.39171 26.1762C2.95757 31.1019 0.485623 37.4838 0.444824 44.1112C0.452108 47.6227 1.15144 51.0984 2.50283 54.3395C3.85422 57.5807 5.83117 60.5236 8.32067 63.0002C10.8102 65.4768 13.7634 67.4385 17.0115 68.773C20.2596 70.1075 23.7388 70.7888 27.2504 70.7778H37.6671V65.2223H27.2504C21.8813 64.9317 16.822 62.6166 13.0923 58.7436C9.36256 54.8706 7.2397 49.7276 7.15162 44.3514C7.06355 38.9752 9.0168 33.7655 12.6177 29.7724C16.2185 25.7793 21.1993 23.2997 26.5559 22.8334H28.417L29.0559 21.0834C30.7787 16.6088 33.8337 12.7709 37.8078 10.0883C41.782 7.40571 46.4839 6.00778 51.2782 6.0834C57.3311 5.94119 63.1949 8.19719 67.5916 12.3598C71.9883 16.5223 74.5615 22.254 74.7504 28.3056C74.7886 29.0459 74.7886 29.7876 74.7504 30.5278L74.5282 32.5278L76.3337 33.3612C79.8259 34.9344 82.6696 37.6625 84.3864 41.0863C86.1032 44.5102 86.5884 48.4209 85.7603 52.1604C84.9321 55.9 82.8413 59.2402 79.8395 61.6192C76.8376 63.9981 73.108 65.2705 69.2782 65.2223H54.3337V70.7778H69.2782C74.2184 70.8133 79.0295 69.2015 82.9514 66.1972C86.8732 63.1929 89.6821 58.9673 90.9342 54.1883C92.1863 49.4093 91.8103 44.3493 89.8654 39.8079C87.9205 35.2665 84.5177 31.5027 80.1948 29.1112V29.1112Z" fill="#0A84FF"/>
                                    <path d="M57.7792 54.3055C58.3333 54.3143 58.8774 54.1572 59.3415 53.8544C59.8056 53.5515 60.1685 53.1168 60.3835 52.606C60.5986 52.0953 60.656 51.5319 60.5483 50.9883C60.4406 50.4447 60.1727 49.9457 59.7792 49.5555L45.8903 35.6666L32.0014 49.5555C31.5464 50.0869 31.3086 50.7705 31.3356 51.4696C31.3626 52.1687 31.6524 52.8318 32.1471 53.3265C32.6418 53.8212 33.305 54.111 34.0041 54.138C34.7032 54.165 35.3867 53.9273 35.9181 53.4722L43.1125 46.3888V80.4166C43.1125 81.1533 43.4052 81.8599 43.9261 82.3808C44.4471 82.9018 45.1536 83.1944 45.8903 83.1944C46.627 83.1944 47.3336 82.9018 47.8545 82.3808C48.3754 81.8599 48.6681 81.1533 48.6681 80.4166V46.3888L55.807 53.5277C56.3357 54.0375 57.0448 54.3172 57.7792 54.3055Z" fill="#0A84FF"/>
                                </svg>
                                <h3 class="dropzone-msg-title text-color-main-text font-size-heading-5 mt-4 mb-7 pb-0">Drag & drop files here or click to upload.</h3>
                                <span class="dropzone-msg-desc text-color-main-text font-size-heading-5">Supported formates : JPG. JPEG. PNG. PDF.</span>
                            </div>
                        </div>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div> --}}

                    {{-- button --}}
                    <div class="col-12 d-flex gap-8 w-100 m-0 mb-4 p-0">
                        <button type="button" id="btn-schedule-prev" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium">Back</button>
                        <button type="submit" form="formSchedule" id="btn-interview-next" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Next</button>
                        {{-- <button type="submit" form="formSchedule" id="btn-interview-submit" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button> --}}
                    </div>
                </form>

                {{-- Form Email Template --}}
                <form id="formEmailTemplate" class="row m-0 my-4 p-0" style="display: none;">
                    <div class="col-12 d-flex flex-column form-group mt-0 p-0">
                        <label class="text-color-text-hierarchy-2 font-size-content-label">Send Email to Candidate?</label>
                        <div class="radio-inline gap-8">
                            <label class="radio radio-primary text-color-text-hierarchy-2">
                                <input type="radio" name="send_email" value="1" />
                                <span></span>
                                Send
                            </label>
                            <label class="radio radio-primary text-color-text-hierarchy-2">
                                <input type="radio" name="send_email" value="2" />
                                <span></span>
                                Don't Send
                            </label>
                        </div>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    <div class="col-12 row m-0 p-0" id="sendEmailDetails">
                        <div class="col-12 d-flex flex-column form-group m-0 mb-4 p-0">
                            <label class="text-color-text-hierarchy-2 font-size-content-label">Email Template</label>
                            <select class="form-control text-color-main-text font-size-paragraphs-h4 select2" id="template_id" name="template_id" data-placeholder="Choose Email Template">
                                <option></option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-12 d-flex flex-column form-group m-0 mb-4 p-0">
                            <label class="text-color-text-hierarchy-2 font-size-content-label">Subject</label>
                            <input type="text" name="subject" class="form-control text-color-main-text font-size-paragraphs-h4" placeholder="Add Subject">
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="divHospital col-12 flex-column form-group m-0 mb-4 p-0">
                            <label class="text-color-text-hierarchy-2 font-size-content-label">Hospital</label>
                            <select class="form-control text-color-main-text font-size-paragraphs-h4 select2" id="rs_name" name="rs_name" data-placeholder="Choose Hospital">
                                <option>Choose Hospital</option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="divHospitalCustom col-12 flex-column form-group m-0 mb-4 p-0">
                            <input type="text" id="rs_name_custom" name="rs_name_custom" class="form-control text-color-main-text font-size-paragraphs-h4" placeholder="Add Hospital Name">
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="divHospital col-12 flex-column form-group m-0 mb-4 p-0">
                            <label class="text-color-text-hierarchy-2 font-size-content-label">Branch</label>
                            <select class="form-control text-color-main-text font-size-paragraphs-h4 select2" id="rs_branch" name="rs_branch" data-placeholder="Choose Branch">
                                <option>Choose Branch</option>
                            </select>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="divHospital col-12 flex-column form-group m-0 mb-4 p-0">
                            <label class="text-color-text-hierarchy-2 font-size-content-label">Address</label>
                            <input type="text" id="rs_address" name="rs_address" class="form-control text-color-main-text font-size-paragraphs-h4" placeholder="Add Hospital Address">
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-12 d-flex flex-column form-group m-0 mb-4 p-0">
                            <label class="text-color-text-hierarchy-2 font-size-content-label">Content</label>
                            <textarea class="form-control text-color-main-text font-size-paragraphs-h4 summernote" name="content"></textarea>
                            <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                        </div>
                        <div class="col-12 d-flex flex-column form-group m-0 mb-4 p-0">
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

                    <div class="col-12 d-flex gap-8 m-0 mt-4 p-0">
                        <button type="button" id="btn-email-prev" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium">Back</button>
                        <button type="submit" form="formEmailTemplate" id="btn-email-submit" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
