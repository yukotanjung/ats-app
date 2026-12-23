{{--Candidate Profile--}}
<div class="card card-custom card-fit card-border gutter-b border-radius-8 m-0">
    <div class="card-body pb-0">
        {{-- <div id="loading-candidate" class="text-center w-100 pt-10 pb-14"> --}}
        {{-- <span class="text-color-main-text font-size-content-caption">Loading...</span> --}}
        {{-- <div class="spinner spinner-track spinner-primary spinner-center"></div>
        </div> --}}

        <div id="loading-candidate" class="w-100 pb-10">

            <div class="row align-items-center m-0 p-0">
                <div class="col-2 m-0 p-0">
                    <div class="ssc-square border-radius-8 align-self-start w-100" style="height: 150px"></div>
                </div>

                <div class="col-10 mt-0 mb-auto mx-0 py-0 pr-0">
                    <div class="row m-0 p-0">
                        <div class="col-12 d-flex flex-column m-0 pt-0 pb-6 px-0">
                            <div class="ssc-head-line w-50 mb-4"></div>
                            <div class="ssc-head-line w-30"></div>
                        </div>

                        <div class="col-12 d-flex flex-row align-items-left m-0 pt-0 pb-4 px-0" style="gap: 1rem">
                            <div class="ssc-line flex-root"></div>
                            <div class="ssc-line flex-root"></div>
                            <div class="ssc-line flex-root"></div>
                            <div class="ssc-line flex-root"></div>
                            <div class="ssc-line flex-root"></div>
                        </div>

                        <div class="col-12 d-flex flex-row gap-8 m-0 p-0">
                            <div class="ssc-square border-radius-8 align-self-start btn-300" style="height: 35px"></div>
                            <div class="ssc-square border-radius-8 align-self-start btn-300" style="height: 35px"></div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- <div class="spinner spinner-track spinner-primary spinner-center"></div> --}}
        </div>

        <div id="candidate" style="display: none;">
            <div class="row align-items-center mt-0 mb-10 mx-0 p-0">
                {{-- Candidate Image Profile --}}
                <div class="col-2 m-0 p-0">
                    <img src="#" onerror="this.src='{{ config('app.base_url') }}/media/candidate.png'" style="height: 16rem;" class="img-pp img-fluid align-self-start" id="candidate_photo" />
                </div>

                {{-- Candidate Bio --}}
                <div class="col-10 mt-0 mb-auto mx-0 py-0 pr-0">
                    <div class="row m-0 p-0">
                        <div class="col-12 d-flex flex-column m-0 pt-0 pb-3 px-0">
                            <h3 class="text-color-main-text font-size-heading-1 m-0 pt-0 pb-2 px-0" id="candidate_name"></h3>
                            <span class="text-color-text-2 font-size-heading-4 m-0 p-0" id="candidate_last_exp"></span>
                            @if ($page == 'offering-letter-form')
                            <div class="d-flex">
                                <h6 id="position" class="text-color-miscellanous"></h6>
                                <span id="department_desc" class="text-color-miscellanous font-size-content-label-medium text-ellipsis w-auto ml-3"></span>
                            </div>
                            @endif
                        </div>


                        <div class="col-12 d-flex flex-row align-items-left m-0 pt-0 pb-3 px-0" style="gap: 1rem">
                            <span class="text-color-miscellanous font-size-content-label-medium text-ellipsis w-auto mb-2 mr-3" style="cursor: default;" title="-" id="title_candidate_gender">
                                <svg width="18" height="24" viewBox="0 0 18 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M11.2483 1.5C11.0494 1.5 10.8586 1.42098 10.718 1.28033C10.5773 1.13968 10.4983 0.948912 10.4983 0.75C10.4983 0.551088 10.5773 0.360322 10.718 0.21967C10.8586 0.0790176 11.0494 0 11.2483 0L17.2483 0C17.4472 0 17.638 0.0790176 17.7787 0.21967C17.9193 0.360322 17.9983 0.551088 17.9983 0.75V6.75C17.9983 6.94891 17.9193 7.13968 17.7787 7.28033C17.638 7.42098 17.4472 7.5 17.2483 7.5C17.0494 7.5 16.8586 7.42098 16.718 7.28033C16.5773 7.13968 16.4983 6.94891 16.4983 6.75V2.5605L11.3233 7.7355C11.7692 8.59365 12.0011 9.54686 11.9991 10.5139C11.9972 11.481 11.7616 12.4333 11.3122 13.2896C10.8629 14.146 10.2133 14.8811 9.4186 15.4322C8.62394 15.9834 7.70783 16.3342 6.74832 16.455V19.5H8.99833C9.19724 19.5 9.388 19.579 9.52866 19.7197C9.66931 19.8603 9.74833 20.0511 9.74833 20.25C9.74833 20.4489 9.66931 20.6397 9.52866 20.7803C9.388 20.921 9.19724 21 8.99833 21H6.74832V23.25C6.74832 23.4489 6.66931 23.6397 6.52866 23.7803C6.388 23.921 6.19724 24 5.99832 24C5.79941 24 5.60865 23.921 5.46799 23.7803C5.32734 23.6397 5.24832 23.4489 5.24832 23.25V21H2.99832C2.79941 21 2.60865 20.921 2.46799 20.7803C2.32734 20.6397 2.24832 20.4489 2.24832 20.25C2.24832 20.0511 2.32734 19.8603 2.46799 19.7197C2.60865 19.579 2.79941 19.5 2.99832 19.5H5.24832V16.455C4.28808 16.3337 3.37143 15.982 2.57657 15.4298C1.78172 14.8775 1.13225 14.1412 0.683592 13.2836C0.234933 12.426 0.000398851 11.4726 5.0827e-07 10.5047C-0.000397834 9.53688 0.233352 8.58328 0.681304 7.72532C1.12926 6.86735 1.77812 6.13049 2.57252 5.5776C3.36692 5.02471 4.28329 4.67221 5.24342 4.55016C6.20356 4.42812 7.17898 4.54016 8.08644 4.87672C8.9939 5.21329 9.80647 5.76439 10.4548 6.483L15.4378 1.5H11.2483ZM9.75282 8.019C9.09462 7.02324 8.06782 6.32974 6.8983 6.09106C5.72877 5.85237 4.51233 6.08805 3.51657 6.74625C2.52082 7.40445 1.82732 8.43126 1.58863 9.60078C1.34994 10.7703 1.58562 11.9867 2.24382 12.9825C2.90223 13.9783 3.92922 14.6717 5.09888 14.9102C6.26855 15.1488 7.48507 14.9129 8.48082 14.2545C9.47658 13.5961 10.17 12.5691 10.4086 11.3994C10.6471 10.2298 10.4112 9.01326 9.75282 8.0175V8.019Z" fill="#9EA3B1" />
                                </svg>
                                <span id="candidate_gender"></span>
                            </span>
                            <span class="text-color-miscellanous font-size-content-label-medium text-ellipsis w-auto mb-2 mr-3" style="cursor: default;" title="-" id="title_candidate_age">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10 0C4.579 0 0 4.579 0 10C0 15.421 4.579 20 10 20C15.421 20 20 15.421 20 10C20 4.579 15.421 0 10 0ZM10 5C11.727 5 13 6.272 13 8C13 9.728 11.727 11 10 11C8.274 11 7 9.728 7 8C7 6.272 8.274 5 10 5ZM4.894 14.772C5.791 13.452 7.287 12.572 9 12.572H11C12.714 12.572 14.209 13.452 15.106 14.772C13.828 16.14 12.015 17 10 17C7.985 17 6.172 16.14 4.894 14.772Z" fill="#9EA3B1" />
                                </svg>
                                <span id="candidate_age"></span> y.o
                            </span>
                            <span class="text-color-miscellanous font-size-content-label-medium text-ellipsis w-auto mb-2 mr-3" style="cursor: default;" title="-" id="title_candidate_phone">
                                <svg width="16" height="21" viewBox="0 0 16 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7.93098 7.98001L6.27698 9.46401C6.49411 10.2129 6.79959 10.9333 7.18698 11.61C7.59017 12.2821 8.07521 12.9015 8.63098 13.454L10.773 12.794C11.973 12.424 13.283 12.804 14.081 13.754L15.301 15.206C15.7949 15.7889 16.0426 16.5412 15.9914 17.3035C15.9403 18.0659 15.5944 18.7783 15.027 19.29C13.037 21.106 9.97298 21.72 7.67898 19.918C5.66284 18.3305 3.95694 16.3846 2.64698 14.178C1.33414 11.9818 0.455548 9.55378 0.0589809 7.02601C-0.381019 4.18201 1.70098 1.90601 4.29698 1.13001C5.84498 0.666015 7.49698 1.46201 8.06498 2.94601L8.73498 4.69601C9.17498 5.84801 8.85898 7.14601 7.93098 7.97801V7.98001Z" fill="#9EA3B1" />
                                </svg>
                                <span id="candidate_phone"></span>
                            </span>
                            <span class="text-color-miscellanous font-size-content-label-medium text-ellipsis w-auto mb-2 mr-3" style="cursor: default;" title="-" id="title_candidate_email">
                                <svg width="20" height="16" viewBox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 0H2C0.9 0 0.00999999 0.9 0.00999999 2L0 14C0 15.1 0.9 16 2 16H18C19.1 16 20 15.1 20 14V2C20 0.9 19.1 0 18 0ZM18 4L10 9L2 4V2L10 7L18 2V4Z" fill="#9EA3B1" />
                                </svg>
                                <span id="candidate_email"></span>
                            </span>
                            {{-- <span class="text-color-miscellanous font-size-content-label-medium text-ellipsis w-auto mb-2 mr-3" style="cursor: default;" title="-" id="title_candidate_location">
                                <svg width="12" height="20" viewBox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6 0.410645C2.6856 0.410645 0 3.08544 0 6.39864C0 12.1274 6 19.5986 6 19.5986C6 19.5986 12 12.1262 12 6.39864C12 3.08664 9.3144 0.410645 6 0.410645ZM6 9.71185C5.1407 9.71185 4.31659 9.37049 3.70897 8.76287C3.10136 8.15525 2.76 7.33115 2.76 6.47184C2.76 5.61254 3.10136 4.78844 3.70897 4.18082C4.31659 3.5732 5.1407 3.23184 6 3.23184C6.8593 3.23184 7.68341 3.5732 8.29103 4.18082C8.89864 4.78844 9.24 5.61254 9.24 6.47184C9.24 7.33115 8.89864 8.15525 8.29103 8.76287C7.68341 9.37049 6.8593 9.71185 6 9.71185Z" fill="#9EA3B1" />
                                </svg>
                                <span id="candidate_location"></span>
                            </span> --}}
                        </div>

                        <div class="col-12 d-flex flex-row m-0 p-0">
                            @if ($page == 'profile')
                            <div class="d-flex flex-row">
                                @if (session()->get('user_type') == 'HR' || session()->get('user_type') == 'A')
                                <a id="btnRequestCompleteProfile" class="btn btn-300 btn-primary border-radius-8 font-size-content-label-medium mr-3">Request To Complete Profile</a>
                                {{-- <a id="btn-chat" class="btn btn-outline-success border-radius-8 mr-3" style="font-size: 20px;padding: 7px 8px 0px"><iconify-icon icon="bxs:chat"></iconify-icon></a> --}}
                                @endif
                                <a id="btn-biodata-pdf" class="btn btn-outline-danger border-radius-8 mr-3" style="font-size: 20px;padding: 7px 8px 0px">
                                    <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                                </a>
                                <a href="{{config('app.base_url')}}/candidate/resume/upload" class="btn btn-outline-primary border-radius-8 mr-3" style="font-size: 20px;padding: 7px 8px 0px">
                                    <iconify-icon icon="typcn:edit"></iconify-icon>
                                </a>
                                {{-- <div class="dropdown">
                                    <button type="button" class="btn btn-300 btn-outline-primary border-radius-8 font-size-content-label-medium" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">More</button>
                                    <div class="dropdown-menu dropdown-menu-right shadow-5 py-3 px-2 w-100">
                                        <a href="#" id="btn-chat" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">Chat</a>
                                        <a href="#" id="btn-biodata-pdf" class="dropdown-item d-flex align-items-center text-color-text-hierarchy font-size-heading-6 gap-8 border-radius-8 bg-focus-secondary px-2">Export PDF</a>
                                    </div>
                                </div> --}}
                            </div>
                            @elseif ($page == 'profile-scoring')
                            <div class="d-flex flex-row">
                                <a href="#" id="btn-insert-scoring" class="btn btn-300 btn-primary border-radius-8 font-size-content-label-medium mr-3 d-none">Candidate Scoring</a>
                                <button id="total-scoring" class="btn btn-300 btn-primary border-radius-8 font-size-content-label-medium mr-3 d-none" disabled></button>
                                <a id="btn-biodata-pdf" class="btn btn-outline-danger border-radius-8 mr-3" style="font-size: 20px;padding: 7px 8px 0px">
                                    <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                                </a>
                            </div>
                            @elseif ($page == 'scoring')
                            <div class="d-flex flex-row">
                                <a href="#" class="btn btn-300 btn-primary border-radius-8 font-size-content-label-medium mr-3" data-toggle="modal" data-target="#modalSelectForm">Select Form</a>
                                {{-- <a href="#" id="btn-chat" class="btn btn-300 btn-outline-primary border-radius-8 font-size-content-label-medium mr-3">Chat</a> --}}
                                {{-- <a href="#" id="btn-chat" class="btn btn-300 btn-outline-primary border-radius-8 font-size-content-label-medium mr-3">Export</a> --}}
                            </div>
                            @elseif ($page == 'scoring-form')
                            <div class="d-flex flex-row">
                                <a href="#" id="btn-view-profile" class="btn btn-300 btn-primary border-radius-8 font-size-content-label-medium mr-3">View Profile</a>
                                {{-- <a href="#" id="btn-view-resume" class="btn btn-300 btn-outline-primary border-radius-8 font-size-content-label-medium mr-3">View Resume</a> --}}
                            </div>
                            @elseif ($page == 'scoring-result')
                            <div class="d-flex flex-row">
                                <a href="#" id="btn-view-profile" class="btn btn-300 btn-primary border-radius-8 font-size-content-label-medium mr-3">View Profile</a>
                                {{-- <a href="#" id="btn-view-resume" class="btn btn-300 btn-outline-primary border-radius-8 font-size-content-label-medium mr-3">View Resume</a> --}}
                            </div>
                            @elseif ($page == 'offering-letter-preview')
                            <div class="d-flex flex-row">
                                <a href="#" id="btn-offering-letter-form" class="btn btn-300 btn-primary border-radius-8 font-size-content-label-medium mr-3">Give Offering Letter</a>
                                <a href="/process/offering-letter" class="btn btn-300 btn-outline-primary border-radius-8 font-size-content-label-medium mr-3">Back to Process</a>
                            </div>
                            @elseif ($page == 'offering-letter-form')
                            <div class="d-flex flex-row">
                                <a href="#" id="btn-view-profile" class="btn btn-300 btn-primary border-radius-8 font-size-content-label-medium mr-3">View Profile</a>
                                <a href="/process/offering-letter" class="btn btn-300 btn-outline-primary border-radius-8 font-size-content-label-medium mr-3">Back to Process</a>
                            </div>
                            @elseif ($page == 'offering-letter-approval')
                            <div class="d-flex flex-row">
                                <a href="#" id="btn-view-profile" class="btn btn-300 btn-primary border-radius-8 font-size-content-label-medium mr-3">Interview History</a>
                            </div>
                            @else
                            <div class="d-flex flex-row" hidden></div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>

            @if ($page == 'profile' || $page == 'scoring' || $page == 'profile-scoring')
            {{-- <ul class="nav nav-tabs nav-tabs-line">
                <li class="nav-item">
                    <button class="nav-link text-color-miscellanous font-size-content-label-medium bg-transparent active" data-toggle="tab" href="#tab_about">Biodata 1</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link text-color-miscellanous font-size-content-label-medium bg-transparent" data-toggle="tab" href="#tab_educ">Biodata 2</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link text-color-miscellanous font-size-content-label-medium bg-transparent" data-toggle="tab" href="#tab_resume">Resume</button>
                </li>
            </ul> --}}
            @endif
        </div>

    </div>
</div>
