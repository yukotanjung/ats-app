<div class="row">
    @include('pages.components.title._title-company', [
    'title' => 'Company',
    'title_sub' => null,
    'back' => false,
    'breadcrumb' => true
    ])

    {{-- Company Profile --}}
    <div class="col-12 mb-3">
        <div class="card card-custom card-fit card-border gutter-b m-0">
            <div class="card-body pb-0">
                <div id="loading-about" class="w-100 pb-10">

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

                                <div class="col-12 d-flex flex-row m-0 p-0">
                                    <div class="ssc-square border-radius-8 align-self-start btn-300" style="height: 40px"></div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- <div class="spinner spinner-track spinner-primary spinner-center"></div> --}}
                </div>

                <div id="about" style="display: none;">
                    <div class="row align-items-center mt-0 mb-10 mx-0 p-0">
                        {{-- Company Image Profile --}}
                        <!--<div class="col-2 m-0 p-0">-->
                        <!--    <img id="company-logo" src="#" onerror="this.src='{{ config('app.base_url') }}/media/candidate.png'" class="img-pp img-fluid align-self-start" />-->
                        <!--</div>-->

                        {{-- Company Bio --}}
                        <div class="col-10 mt-0 mb-auto mx-0 py-0 pr-0">
                            <div class="row m-0 p-0">
                                <div class="col-12 d-flex flex-column m-0 pt-0 pb-3 px-0">
                                    <h3 class="text-color-main-text font-size-heading-1 m-0 pt-0 pb-2 px-0" id="company-name"></h3>
                                    <span class="text-color-text-2 font-size-heading-4 m-0 p-0" id="company-industry"></span>
                                </div>

                                <div class="col-12 m-0 pt-0 pb-3 px-0" style="gap: 1rem">
                                    <span class="text-color-miscellanous font-size-content-label-medium w-auto mb-2 mr-3" style="cursor: default;" title="-" id="title-company-address">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12 2.41064C8.6856 2.41064 6 5.08544 6 8.39864C6 14.1274 12 21.5986 12 21.5986C12 21.5986 18 14.1262 18 8.39864C18 5.08664 15.3144 2.41064 12 2.41064ZM12 11.7118C11.1407 11.7118 10.3166 11.3705 9.70897 10.7629C9.10136 10.1553 8.76 9.33115 8.76 8.47184C8.76 7.61254 9.10136 6.78844 9.70897 6.18082C10.3166 5.5732 11.1407 5.23184 12 5.23184C12.8593 5.23184 13.6834 5.5732 14.291 6.18082C14.8986 6.78844 15.24 7.61254 15.24 8.47184C15.24 9.33115 14.8986 10.1553 14.291 10.7629C13.6834 11.3705 12.8593 11.7118 12 11.7118Z" fill="#9EA3B1" />
                                        </svg>
                                        <span id="company-address">-</span>
                                    </span>
                                    <span class="text-color-miscellanous font-size-content-label-medium text-ellipsis w-auto my-2 mr-3" style="cursor: default;" title="-" id="title-company-city">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M21 6H17V3C17 2.73478 16.8946 2.48043 16.7071 2.29289C16.5196 2.10536 16.2652 2 16 2H8C7.73478 2 7.48043 2.10536 7.29289 2.29289C7.10536 2.48043 7 2.73478 7 3V10H3C2.73478 10 2.48043 10.1054 2.29289 10.2929C2.10536 10.4804 2 10.7348 2 11V19C2 19.2652 2.10536 19.5196 2.29289 19.7071C2.48043 19.8946 2.73478 20 3 20H21C21.2652 20 21.5196 19.8946 21.7071 19.7071C21.8946 19.5196 22 19.2652 22 19V7C22 6.73478 21.8946 6.48043 21.7071 6.29289C21.5196 6.10536 21.2652 6 21 6ZM6 18H4V16H6V18ZM6 14H4V12H6V14ZM11 18H9V16H11V18ZM11 14H9V12H11V14ZM11 10H9V8H11V10ZM11 6H9V4H11V6ZM15 18H13V16H15V18ZM15 14H13V12H15V14ZM15 10H13V8H15V10ZM15 6H13V4H15V6ZM20 18H18V16H20V18ZM20 14H18V12H20V14ZM20 10H18V8H20V10Z" fill="#9EA3B1" />
                                        </svg>
                                        <span id="company-city">-</span>
                                    </span>
                                    <span class="text-color-miscellanous font-size-content-label-medium text-ellipsis w-auto mb-2 mr-3" style="cursor: default;" title="-" id="title-company-website">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M14.36 12C14.44 11.34 14.5 10.68 14.5 10C14.5 9.32 14.44 8.66 14.36 8H17.74C17.9 8.64 18 9.31 18 10C18 10.69 17.9 11.36 17.74 12M12.59 17.56C13.19 16.45 13.65 15.25 13.97 14H16.92C15.9512 15.6683 14.4141 16.932 12.59 17.56ZM12.34 12H7.66C7.56 11.34 7.5 10.68 7.5 10C7.5 9.32 7.56 8.65 7.66 8H12.34C12.43 8.65 12.5 9.32 12.5 10C12.5 10.68 12.43 11.34 12.34 12ZM10 17.96C9.17 16.76 8.5 15.43 8.09 14H11.91C11.5 15.43 10.83 16.76 10 17.96ZM6 6H3.08C4.03886 4.32721 5.5748 3.06149 7.4 2.44C6.8 3.55 6.35 4.75 6 6ZM3.08 14H6C6.35 15.25 6.8 16.45 7.4 17.56C5.57862 16.9317 4.04485 15.6677 3.08 14ZM2.26 12C2.1 11.36 2 10.69 2 10C2 9.31 2.1 8.64 2.26 8H5.64C5.56 8.66 5.5 9.32 5.5 10C5.5 10.68 5.56 11.34 5.64 12M10 2.03C10.83 3.23 11.5 4.57 11.91 6H8.09C8.5 4.57 9.17 3.23 10 2.03ZM16.92 6H13.97C13.657 4.76146 13.1936 3.5659 12.59 2.44C14.43 3.07 15.96 4.34 16.92 6ZM10 0C4.47 0 0 4.5 0 10C0 12.6522 1.05357 15.1957 2.92893 17.0711C3.85752 17.9997 4.95991 18.7362 6.17317 19.2388C7.38642 19.7413 8.68678 20 10 20C12.6522 20 15.1957 18.9464 17.0711 17.0711C18.9464 15.1957 20 12.6522 20 10C20 8.68678 19.7413 7.38642 19.2388 6.17317C18.7362 4.95991 17.9997 3.85752 17.0711 2.92893C16.1425 2.00035 15.0401 1.26375 13.8268 0.761205C12.6136 0.258658 11.3132 0 10 0Z" fill="#9EA3B1" />
                                        </svg>
                                        <span id="company-website">-</span>
                                    </span>
                                    <span class="text-color-miscellanous font-size-content-label-medium text-ellipsis w-auto mb-2 mr-3" style="cursor: default;" title="-" id="title-company-email">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M20 4H4C2.9 4 2.01 4.9 2.01 6L2 18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6C22 4.9 21.1 4 20 4ZM20 8L12 13L4 8V6L12 11L20 6V8Z" fill="#9EA3B1" />
                                        </svg>
                                        <span id="company-email">-</span>
                                    </span>
                                    <span class="text-color-miscellanous font-size-content-label-medium text-ellipsis w-auto mb-2 mr-3" style="cursor: default;" title="-" id="title-company-phone">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M11.932 8.98001L10.278 10.464C10.4951 11.2129 10.8006 11.9333 11.188 12.61C11.5912 13.2821 12.0762 13.9015 12.632 14.454L14.774 13.794C15.974 13.424 17.284 13.804 18.082 14.754L19.302 16.206C19.7959 16.7889 20.0435 17.5412 19.9924 18.3035C19.9412 19.0659 19.5953 19.7783 19.028 20.29C17.038 22.106 13.974 22.72 11.68 20.918C9.66381 19.3305 7.95792 17.3846 6.64796 15.178C5.33512 12.9818 4.45652 10.5538 4.05996 8.02601C3.61996 5.18201 5.70196 2.90601 8.29796 2.13001C9.84596 1.66601 11.498 2.46201 12.066 3.94601L12.736 5.69601C13.176 6.84801 12.86 8.14601 11.932 8.97801V8.98001Z" fill="#9EA3B1" />
                                        </svg>
                                        <span id="company-phone">-</span>
                                    </span>
                                </div>

                                <div class="col-12 d-flex flex-row gap-4 m-0 p-0">
                                    <button type="button" class="btn btn-300 btn-primary border-radius-8 font-size-content-label-medium" data-toggle="modal" data-target="#modal-about">Edit Company</button>

                                    {{-- <button type="button" class="btn btn-300 btn-outline-primary border-radius-8 font-size-content-label-medium" data-toggle="modal" data-target="#modalGenerateLink" >Generate Event Link</button> --}}

                                    {{-- <button type="button" class="btn btn-outline-primary btn-md flex-root mb-3" style="max-width: 300px;">Change Password</button> --}}
                                </div>

                            </div>
                        </div>
                    </div>

                    <ul class="nav nav-tabs nav-tabs-line">
                        <li class="nav-item">
                            <button class="nav-link text-color-miscellanous font-size-content-label-medium bg-transparent active" data-toggle="tab" href="#tab_about">About</button>
                        </li>
                        {{-- <li class="nav-item">
                            <button class="nav-link text-color-miscellanous font-size-content-label-medium bg-transparent" data-toggle="tab" href="#tab_location">Location</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link text-color-miscellanous font-size-content-label-medium bg-transparent" data-toggle="tab" href="#tab_users">Users</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link text-color-miscellanous font-size-content-label-medium bg-transparent" data-toggle="tab" href="#tab_directors">Directors</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link text-color-miscellanous font-size-content-label-medium bg-transparent" data-toggle="tab" href="#tab_testimonial">Testimonial</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link text-color-miscellanous font-size-content-label-medium bg-transparent" data-toggle="tab" href="#tab_department">Department</button>
                        </li> --}}
                        {{-- <li class="nav-item">
                            <button class="nav-link text-color-miscellanous font-size-content-label-medium bg-transparent" data-toggle="tab" href="#tab_whatsapp_template">Whatsapp Template</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link text-color-miscellanous font-size-content-label-medium bg-transparent" data-toggle="tab" href="#tab_master_remunerations">Master Remunerations</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link text-color-miscellanous font-size-content-label-medium bg-transparent" data-toggle="tab" href="#tab_candidate_scoring">Candidate Scoring</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link text-color-miscellanous font-size-content-label-medium bg-transparent" data-toggle="tab" href="#tab_careerside">Careerside Content</button>
                        </li> --}}
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Tab Content Company Profile --}}
    <div class="col-12 mb-3">
        <div id="loading-tab-about">
            <div class="card card-custom card-border m-0 p-8">
                <div class="card-header border-0 m-0 p-0">
                    <div class="card-title ssc-head-line w-30"></div>

                    <div class="card-toolbar m-0" style="height: fit-content;">
                        <div class="ssc-square border-radius-8 align-self-start btn-300" style="height: 30px"></div>
                    </div>
                </div>

                <div class="card-body m-0 p-0">
                    <div class="ssc-line w-100 mb-2"></div>
                    <div class="ssc-line w-100 mb-2"></div>
                    <div class="ssc-line w-100 mb-2"></div>
                    <div class="ssc-line w-100 mb-2"></div>
                    <div class="ssc-line w-50 mb-5"></div>
                    <div class="ssc-line w-100 mb-2"></div>
                    <div class="ssc-line w-100 mb-2"></div>
                    <div class="ssc-line w-100 mb-2"></div>
                    <div class="ssc-line w-100 mb-2"></div>
                    <div class="ssc-line w-50 mb-4"></div>
                </div>
            </div>
        </div>

        <div id="tab-about" style="display: none;">
            <div class="tab-content mt-5" id="myTabContent">
                {{-- Tab Content About --}}
                <div class="tab-pane fade show active" id="tab_about" role="tabpanel" aria-labelledby="tab_about">
                    <div class="card card-custom card-border m-0 p-8">
                        <div class="card-header border-0 m-0 p-0">
                            <div class="d-flex">
                                <span class="col-12 font-size-heading-1 font-weight-boldest text-color-main-text m-0 p-0">About</span>
                            </div>

                            <div class="card-toolbar m-0" style="height: fit-content;">
                                <button type="button" class="btn btn-primary btn-sm font-size-content-label-medium px-15" id="btn-com-profile">
                                    <svg width="21" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4.91999 20.5792C4.78125 20.5789 4.64408 20.5498 4.5172 20.4937C4.39031 20.4376 4.2765 20.3556 4.18299 20.2532C4.08779 20.1515 4.01514 20.0309 3.96982 19.8993C3.92449 19.7676 3.90751 19.6278 3.91999 19.4892L4.16499 16.7951L15.483 5.48115L19.02 9.01715L7.70499 20.3302L5.01099 20.5752C4.98074 20.5779 4.95037 20.5793 4.91999 20.5792ZM19.726 8.31015L16.19 4.77415L18.311 2.65315C18.4039 2.56017 18.5142 2.48641 18.6355 2.43609C18.7569 2.38577 18.8871 2.35986 19.0185 2.35986C19.1499 2.35986 19.28 2.38577 19.4014 2.43609C19.5228 2.48641 19.6331 2.56017 19.726 2.65315L21.847 4.77415C21.94 4.86702 22.0137 4.97731 22.0641 5.09871C22.1144 5.22011 22.1403 5.35023 22.1403 5.48165C22.1403 5.61307 22.1144 5.74319 22.0641 5.86459C22.0137 5.98599 21.94 6.09628 21.847 6.18915L19.727 8.30915L19.726 8.31015Z" fill="white" />
                                    </svg>
                                    Edit About Company
                                </button>
                            </div>
                        </div>

                        <div class="card-body m-0 p-0">
                            <div class="w-100" id="company-profile" style="display: none;">
                                <form id="form-edit-profile" class="d-flex flex-column w-100">
                                    <textarea class="summernote com-profile-textarea" id="employer_profile" name="employer_profile"></textarea>
                                    <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>

                                    <div class="d-flex flex-row justify-content-center mt-8 ml-auto w-30">
                                        <button type="button" class="btn btn-danger btn-sm font-size-content-label-medium flex-root mr-2" id="cancel-com-profile"> Cancel</button>
                                        <button type="submit" class="btn btn-primary btn-sm font-size-content-label-medium flex-root" id="btn-save-profile">Save</button>
                                    </div>
                                </form>
                            </div>

                            <div id="com-profile-p"></div>
                        </div>
                    </div>
                </div>

                {{-- Tab Content Location --}}
                <div class="tab-pane fade" id="tab_location" role="tabpanel" aria-labelledby="tab_location">
                    <div class="card card-custom card-border m-0 p-8">
                        <div class="card-header border-0 m-0 p-0">
                            <div class="d-flex">
                                <span class="col-12 font-size-heading-1 font-weight-boldest text-color-main-text m-0 p-0">Location</span>
                            </div>

                            <div class="card-toolbar m-0" style="height: fit-content;">
                                <button type="button" class="btn btn-primary btn-sm font-size-content-label-medium px-15" data-toggle="modal" data-target="#modal-location">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 2C8.14 2 5 5.14 5 9C5 14.25 12 22 12 22C12 22 19 14.25 19 9C19 5.14 15.86 2 12 2ZM16 10H13V13H11V10H8V8H11V5H13V8H16V10Z" fill="white" />
                                    </svg>
                                    Add New Location
                                </button>
                            </div>
                        </div>

                        <div class="card-body m-0 p-0">
                            <table class="table border-0" id="table-location">
                                <thead>
                                    <tr>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-5">No</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-20">Branch office</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-25">Address Detail</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-15">Total Vacancy</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-15">Last Edited</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-15"></th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Tab Content Users --}}
                <div class="tab-pane fade" id="tab_users" role="tabpanel" aria-labelledby="tab_users">
                    <div class="card card-custom card-border m-0 p-8">
                        <div class="card-header border-0 m-0 p-0">
                            <div class="d-flex">
                                <span class="col-12 font-size-heading-1 font-weight-boldest text-color-main-text m-0 p-0">User List</span>
                            </div>

                            <div class="card-toolbar m-0" style="height: fit-content;">
                                <button type="button" class="btn btn-primary btn-sm font-size-content-label-medium px-15" data-toggle="modal" data-target="#modal-user">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9.60039 10.8006C10.5552 10.8006 11.4708 10.4213 12.146 9.74617C12.8211 9.07104 13.2004 8.15537 13.2004 7.20059C13.2004 6.24581 12.8211 5.33013 12.146 4.655C11.4708 3.97987 10.5552 3.60059 9.60039 3.60059C8.64561 3.60059 7.72994 3.97987 7.05481 4.655C6.37968 5.33013 6.00039 6.24581 6.00039 7.20059C6.00039 8.15537 6.37968 9.07104 7.05481 9.74617C7.72994 10.4213 8.64561 10.8006 9.60039 10.8006ZM9.60039 13.2006C11.5099 13.2006 13.3413 13.9592 14.6916 15.3094C16.0418 16.6597 16.8004 18.491 16.8004 20.4006H2.40039C2.40039 18.491 3.15896 16.6597 4.50922 15.3094C5.85948 13.9592 7.69083 13.2006 9.60039 13.2006ZM19.2004 8.40059C19.2004 8.08233 19.074 7.7771 18.8489 7.55206C18.6239 7.32701 18.3187 7.20059 18.0004 7.20059C17.6821 7.20059 17.3769 7.32701 17.1519 7.55206C16.9268 7.7771 16.8004 8.08233 16.8004 8.40059V9.60059H15.6004C15.2821 9.60059 14.9769 9.72701 14.7519 9.95206C14.5268 10.1771 14.4004 10.4823 14.4004 10.8006C14.4004 11.1188 14.5268 11.4241 14.7519 11.6491C14.9769 11.8742 15.2821 12.0006 15.6004 12.0006H16.8004V13.2006C16.8004 13.5188 16.9268 13.8241 17.1519 14.0491C17.3769 14.2742 17.6821 14.4006 18.0004 14.4006C18.3187 14.4006 18.6239 14.2742 18.8489 14.0491C19.074 13.8241 19.2004 13.5188 19.2004 13.2006V12.0006H20.4004C20.7187 12.0006 21.0239 11.8742 21.2489 11.6491C21.474 11.4241 21.6004 11.1188 21.6004 10.8006C21.6004 10.4823 21.474 10.1771 21.2489 9.95206C21.0239 9.72701 20.7187 9.60059 20.4004 9.60059H19.2004V8.40059Z" fill="white" />
                                    </svg>
                                    Add New User
                                </button>
                            </div>
                        </div>

                        <div class="card-body m-0 p-0">
                            <table id="table-users" class="table border-0">
                                <thead>
                                    <tr>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-5">No</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-15">Full Name</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-20">Email</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-15">Mobile Phone</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-10">Position</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-10">Status</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-10">Last Login</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-15"></th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Tab Content Directors --}}
                <div class="tab-pane fade" id="tab_directors" role="tabpanel" aria-labelledby="tab_directors">
                    <div class="card card-custom card-border m-0 mb-5 p-8">
                        <div class="card-header border-0 m-0 p-0">
                            <div class="d-flex">
                                <span class="col-12 font-size-heading-1 font-weight-boldest text-color-main-text m-0 p-0">Directors</span>
                            </div>

                            <div class="card-toolbar m-0" style="height: fit-content;">
                                <button type="button" class="btn btn-primary btn-sm font-size-content-label-medium px-15" data-toggle="modal" data-target="#modal-bod">
                                    <svg width="21" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12.5 6.00098C11.7583 6.00098 11.0333 6.22091 10.4166 6.63297C9.79993 7.04502 9.31928 7.63069 9.03545 8.31591C8.75162 9.00114 8.67736 9.75514 8.82206 10.4826C8.96675 11.21 9.3239 11.8782 9.84835 12.4026C10.3728 12.9271 11.041 13.2842 11.7684 13.4289C12.4958 13.5736 13.2498 13.4994 13.9351 13.2155C14.6203 12.9317 15.206 12.451 15.618 11.8344C16.0301 11.2177 16.25 10.4927 16.25 9.75098C16.25 8.75641 15.8549 7.80259 15.1517 7.09933C14.4484 6.39606 13.4946 6.00098 12.5 6.00098Z" fill="white" />
                                        <path d="M12.5 1.50098C10.4233 1.50098 8.39323 2.11679 6.66652 3.27055C4.9398 4.4243 3.59399 6.06418 2.79927 7.9828C2.00455 9.90142 1.79661 12.0126 2.20176 14.0494C2.6069 16.0862 3.60693 17.9571 5.07538 19.4256C6.54383 20.894 8.41476 21.8941 10.4516 22.2992C12.4884 22.7044 14.5996 22.4964 16.5182 21.7017C18.4368 20.907 20.0767 19.5612 21.2304 17.8345C22.3842 16.1077 23 14.0777 23 12.001C22.9968 9.21718 21.8896 6.54831 19.9211 4.57986C17.9527 2.61142 15.2838 1.50415 12.5 1.50098ZM18.494 18.6955C18.4791 17.7117 18.0782 16.7732 17.3779 16.0822C16.6776 15.3911 15.7339 15.0028 14.75 15.001H10.25C9.26614 15.0028 8.32238 15.3911 7.62207 16.0822C6.92176 16.7732 6.52095 17.7117 6.506 18.6955C5.14593 17.481 4.1868 15.8821 3.75563 14.1105C3.32446 12.3388 3.44158 10.478 4.09148 8.77437C4.74139 7.07076 5.89342 5.60473 7.39503 4.5704C8.89665 3.53608 10.677 2.98225 12.5004 2.98225C14.3237 2.98225 16.1041 3.53608 17.6057 4.5704C19.1073 5.60473 20.2594 7.07076 20.9093 8.77437C21.5592 10.478 21.6763 12.3388 21.2451 14.1105C20.814 15.8821 19.8548 17.481 18.4948 18.6955H18.494Z" fill="white" />
                                    </svg>
                                    Add New Directors
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="row" id="banner-bod"></div>
                </div>

                {{-- Tab Content Testimonial --}}
                <div class="tab-pane fade" id="tab_testimonial" role="tabpanel" aria-labelledby="tab_testimonial">
                    <div class="card card-custom card-border m-0 mb-5 p-8">
                        <div class="card-header border-0 m-0 p-0">
                            <div class="d-flex">
                                <span class="col-12 font-size-heading-1 font-weight-boldest text-color-main-text m-0 p-0">Testimonial</span>
                            </div>

                            <div class="card-toolbar m-0" style="height: fit-content;">
                                <button type="button" class="btn btn-primary btn-sm font-size-content-label-medium px-15" data-toggle="modal" data-target="#modal-comment">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4 4.00098V20.001C4 20.5314 4.21071 21.0401 4.58579 21.4152C4.96086 21.7903 5.46957 22.001 6 22.001H18C18.5304 22.001 19.0391 21.7903 19.4142 21.4152C19.7893 21.0401 20 20.5314 20 20.001V8.34298C20 8.07654 19.9467 7.81279 19.8433 7.56722C19.7399 7.32165 19.5885 7.09922 19.398 6.91298L14.958 2.57098C14.5844 2.20563 14.0826 2.00104 13.56 2.00098H6C5.46957 2.00098 4.96086 2.21169 4.58579 2.58676C4.21071 2.96184 4 3.47054 4 4.00098V4.00098Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M14 2.00098V6.00098C14 6.53141 14.2107 7.04012 14.5858 7.41519C14.9609 7.79026 15.4696 8.00098 16 8.00098H20" stroke="white" stroke-width="2" stroke-linejoin="round" />
                                    </svg>
                                    Add New Testimonial
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="row" id="bod-comment"></div>
                </div>

                {{-- Tab Content Department --}}
                <div class="tab-pane fade" id="tab_department" role="tabpanel" aria-labelledby="tab_department">
                    <div class="card card-custom card-border m-0 mb-5 p-8">
                        <div class="card-header border-0 m-0 p-0">
                            <div class="d-flex">
                                <span class="col-12 font-size-heading-1 font-weight-boldest text-color-main-text m-0 p-0">Department</span>
                            </div>

                            <div class="card-toolbar m-0" style="height: fit-content;">
                                <button type="button" class="btn btn-primary btn-sm font-size-content-label-medium px-15" data-toggle="modal" data-target="#modal-department">
                                    <svg width="21" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M18.5 2.00098H6.5C5.397 2.00098 4.5 2.89798 4.5 4.00098V21.001C4.5 21.2662 4.60536 21.5205 4.79289 21.7081C4.98043 21.8956 5.23478 22.001 5.5 22.001H19.5C19.7652 22.001 20.0196 21.8956 20.2071 21.7081C20.3946 21.5205 20.5 21.2662 20.5 21.001V4.00098C20.5 2.89798 19.603 2.00098 18.5 2.00098ZM18.5 20.001H6.5V4.00098H18.5V20.001Z" fill="white" />
                                        <path d="M8.5 6.00098H11.5V8.00098H8.5V6.00098ZM13.5 6.00098H16.5V8.00098H13.5V6.00098ZM8.5 10.001H11.5V12.001H8.5V10.001ZM13.5 10.032H16.5V12.001H13.5V10.032ZM8.5 14.001H11.5V16.001H8.5V14.001ZM13.5 14.001H16.5V16.001H13.5V14.001Z" fill="white" />
                                    </svg>
                                    Add New Department
                                </button>
                            </div>
                        </div>

                        <div class="card-body m-0 p-0 w-100">
                            <table id="table-department" class="table border-0 w-100">
                                <thead>
                                    <tr>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-5">No</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-25">Department</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-35">Head of Department</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-20">Status</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-15"></th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Tab Content Whatsapp Template --}}
                {{-- <div class="tab-pane fade" id="tab_whatsapp_template" role="tabpanel" aria-labelledby="tab_whatsapp_template"
                >
                    <div class="card card-custom card-border m-0 mb-5 p-8">
                        <div class="card-header border-0 m-0 p-0">
                            <div class="d-flex">
                                <span class="col-12 font-size-heading-1 font-weight-boldest text-color-main-text m-0 p-0">Whatsapp Template</span>
                            </div>

                            <div class="card-toolbar m-0" style="height: fit-content;">
                                <button type="button" class="btn btn-primary btn-sm font-size-content-label-medium px-15" 
                                data-toggle="modal" data-target="#modal-whatsapp"
                                >
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-plus" viewBox="0 0 16 16">
                                    <path d="M8 6.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V11a.5.5 0 0 1-1 0V9.5H6a.5.5 0 0 1 0-1h1.5V7a.5.5 0 0 1 .5-.5z"/>
                                    <path d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z"/>
                                </svg>
                                    Add New Template
                                </button>
                            </div>
                        </div>

                        <div class="card-body m-0 p-0">
                            <table id="table-whatsapp" class="table border-0">
                                <thead>
                                    <tr>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-5">No</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-20">Title</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-60">Message</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-15"></th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>

                    </div>
                </div> --}}

                {{-- Tab Content Master Remunerations --}}
                {{-- <div class="tab-pane fade" id="tab_master_remunerations" role="tabpanel" aria-labelledby="tab_master_remunerations"
                >
                    <div class="card card-custom card-border m-0 mb-5 p-8">
                        <div class="card-header border-0 m-0 p-0">
                            <div class="d-flex">
                                <span class="col-12 font-size-heading-1 font-weight-boldest text-color-main-text m-0 p-0">Master Remunerations</span>
                            </div>

                            <div class="card-toolbar m-0" style="height: fit-content;">
                                <div class="mr-3">
                                    <select class="form-control select2 select-dept" style="width: 18rem;" id="select_dept" name="param">
                                        <option value="">All Department</option>
                                    </select>
                                </div>

                                <div class="mr-3">
                                    <select class="form-control select2 mr-3 select-level" style="width: 10rem;" id="select_lvl" name="param">
                                        <option value="">All Level</option>
                                    </select>
                                </div>

                                <div class="mr-3">
                                    <select class="form-control select2 mr-3" style="width: 10rem;" id="select_tag" name="param">
                                        <option value="m">Main</option>
                                        <option value="a">Additional</option>
                                    </select>
                                </div>

                                <button type="button" class="btn btn-primary btn-sm font-size-content-label-medium px-15" 
                                data-toggle="modal" data-target="#modal-master-remunerations"
                                >
                                <i class="la la-plus"></i>
                                    Add New
                                </button>
                            </div>
                        </div>

                        <div class="card-body m-0 p-0">
                            <table id="table-remunerations" class="table border-0">
                                <thead>
                                    <tr>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-5">No</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-15">Item Name</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-20">Item Value</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-15">Department</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-15">Level</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-15"></th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>  
                </div> --}}

                {{-- Tab Content Candidate Scoring --}}
                {{-- <div class="tab-pane fade" id="tab_candidate_scoring" role="tabpanel" aria-labelledby="tab_candidate_scoring"
                >
                    <div class="card card-custom card-border m-0 mb-5 p-8">
                        <div class="card-header border-0 m-0 p-0">
                            <div class="d-flex">
                                <span class="col-12 font-size-heading-1 font-weight-boldest text-color-main-text m-0 p-0">Candidate Scoring</span>
                            </div>

                            <div class="card-toolbar m-0" style="height: fit-content;">
                                <button type="button" class="btn btn-primary btn-sm font-size-content-label-medium px-15" 
                                data-toggle="modal" data-target="#modal-candidate-scoring"
                                >
                                <i class="la la-user-plus"></i>
                                    Add New Item
                                </button>
                            </div>
                        </div>

                        <div class="card-body m-0 p-0">
                            <table id="table-candidate-scoring" class="table border-0">
                                <thead>
                                    <tr>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-5">No</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-15">Item</th>
                                        <th class="font-size-content-label-strong text-color-miscellanous w-15"></th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>  
                    </div>
                </div> --}}

                {{-- Tab Careerside Content --}}
                {{-- <div class="tab-pane fade" id="tab_careerside" role="tabpanel" aria-labelledby=""
                >
                    <div class="card card-custom card-border m-0 mb-5 p-8">
                        <div class="card-header border-0 m-0 p-0">
                            <div class="d-flex">
                                <span class="col-12 font-size-heading-1 font-weight-boldest text-color-main-text m-0 p-0">Careerside Content</span>
                            </div>
                        </div>
                        
                        <div id="header_career">
                            <table class="table table-borderless">
                                <tr>
                                    <td></td>
                                    <td class="text-center">English</td>
                                    <td class="text-center">Indonesia</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold" style="width: 15%;">Life At Binar</td>
                                </tr>
                                <tr class="title_lifeAt">
                                    <td>Title</td>
                                    <td class="lifeAt_title_eng col-4">
                                    </td>
                                    <td class="lifeAt_title_id col-4">
                                    </td>
                                    <td class="col-3">
                                        <button type="button" class="btn btn-primary btn-sm font-size-content-label-medium px-15" 
                                        id="button_edit_lifeAt">
                                            <i class="la la-edit"></i>
                                            Edit
                                        </button>
                                    </td>
                                </tr>
                                <tr class="desc_lifeAt">
                                    <td>Description</td>
                                    <td class="lifeAt_desc_eng col-4">
                                    </td>
                                    <td class="lifeAt_desc_id col-4">
                                    </td>
                                    <td></td>
                                </tr>
                                <tr class="title_lifeAt_edit" style="display: none;">
                                    <td>Title</td>
                                    <td class="col-4">
                                        <input class="form-control" id="lifeAt_title_english" placeholder="title" name="title_eng"></input>
                                    </td>
                                    <td class="col-4">
                                        <input class="form-control" id="lifeAt_title_indo" placeholder="title" name="title_indo"></input>
                                    </td>
                                    <td class="col-3">
                                        <button class="btn btn-outline-primary px-15" id="button_cancel_lifeAt">cancel</button>
                                    </td>
                                </tr>
                                <tr class="desc_lifeAt_edit" style="display: none;">
                                    <td>Description</td>
                                    <td class="col-4">
                                        <textarea class="summernote form-control" id="lifeAt_desc_english" placeholder="Description" name="desc_eng"></textarea>
                                    </td>
                                    <td class="col-4">
                                        <textarea class="summernote form-control" id="lifeAt_desc_indo" placeholder="Description" name="desc_indo"></textarea>
                                    </td>
                                    <td class="col-3">
                                        <button class="btn btn-primary px-15" id="submit_lifeAt" data-id="">submit</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold pt-10">Job Listing Header</td>
                                </tr>
                                <tr class="title_jobList">
                                    <td>Title</td>
                                    <td class="jobList_title_eng col-4">
                                    </td>
                                    <td class="jobList_title_id col-4">
                                    </td>
                                    <td class="col-3">
                                        <button type="button" class="btn btn-primary btn-sm font-size-content-label-medium px-15" 
                                        id="button_edit_jobList">
                                            <i class="la la-edit"></i>
                                            Edit
                                        </button>
                                    </td>
                                </tr>
                                <tr class="desc_jobList">
                                    <td>Description</td>
                                    <td class="jobList_desc_eng col-4">
                                    </td>
                                    <td class="jobList_desc_id col-4">
                                    </td>
                                    <td></td>
                                </tr>
                                <tr class="title_jobList_edit" style="display: none;">
                                    <td>Title</td>
                                    <td class="col-4">
                                        <input class="form-control" placeholder="title" id="jobList_title_english" name="title_eng"></input>
                                    </td>
                                    <td class="col-4">
                                        <input class="form-control" placeholder="title" id="jobList_title_indo" name="title_indo"></input>
                                    </td>
                                    <td class="col-3">
                                        <button class="btn btn-outline-primary px-15" id="button_cancel_jobList">cancel</button>
                                    </td>
                                </tr>
                                <tr class="desc_jobList_edit" style="display: none;">
                                    <td>Description</td>
                                    <td class="col-4">
                                        <textarea class="summernote form-control" placeholder="Description" id="jobList_desc_english" name="desc_eng">
                                        </textarea>
                                    </td>
                                    <td class="col-4">
                                        <textarea class="summernote form-control" placeholder="Description" id="jobList_desc_indo" name="desc_indo">
                                        </textarea>
                                    </td>
                                    <td class="col-3">
                                        <button class="btn btn-primary px-15" id="submit_jobList" data-id="">submit</button>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="mt-10">
                            <p class="font-weight-bold">Carousel Content</p>
                            <div class="container">
                                <div class="row" id="carousel-item">
                                </div>
                            </div>
                        </div>

                        <div class="mt-10">
                            <p class="font-weight-bold">Video Profile</p>
                            <div id="video_profile"></div>
                            <div class="edit_video d-flex justify-content-center mt-5">
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
</div>

{{-- Model Edit About --}}
@include('pages.components.about._about')

{{-- Model Add/Edit Location --}}
@include('pages.components.about._location')

{{-- Model Add/Edit User --}}
@include('pages.components.about._user')

{{-- Model Add/Edit BOD --}}
@include('pages.components.about._bod')

{{-- Model Add/Edit Comment --}}
@include('pages.components.about._comment')

{{-- Model Add/Edit Department --}}
@include('pages.components.about._department')

{{-- Model Add/Edit Whatsapp Template --}}
{{-- @include('pages.components.about._whatsapp') --}}

{{-- Model Add/Edit Master Remunerations --}}
{{-- @include('pages.components.about._remuneration') --}}

{{-- Model Add/Edit Candidate Scoring --}}
{{-- @include('pages.components.about._candidate-scoring') --}}

{{-- Model Add/Edit Carousel --}}
{{-- @include('pages.components.about._edit-carousel') --}}

{{-- Model Edit URL Video Profile --}}
{{-- @include('pages.components.about._video-profile') --}}

{{-- modal generate link --}}
{{-- @include('pages.components.about._generate_event_link') --}}

{{-- modal success clipboard --}}
{{-- @include('pages.components.about._clipboard_success') --}}

{{-- modal user access --}}
@include('pages.components.about._user-access')
