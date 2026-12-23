<div class="row px-4">
    @include('pages.components.title._title', [
        'title' => 'Candidate Explore', 
        'title_sub' => null, 
        'back' => true,
        'breadcrumb' => true
    ])

    <div class="col-12 text-right mt-0 mb-8 mx-0 p-0">
        <div class="d-block p-0 mt-0 mb-5 mx-0">
            <a href="/candidate/offered" class="btn btn-primary border-radius-8 font-size-content-label-medium px-20">Offered Candidates</a>
        </div>
        <div class="d-flex flex-row justify-content-end m-0 p-0">
            <input type="hidden" name="page" id="page" value="1">
            <div class="p-0 my-0 ml-0 mr-4 w-200px">
                <select class="form-control select2" name="show_by" id="show_by">
                    <option value="all" selected>Show All</option>
                    <option value="not_offer">Never been offer</option>
                    <option value="talent_pool">Your talent pool</option>
                    <option value="liked">Liked Candidate</option>
                </select>
            </div>
            <div class="d-flex flex-row">
                <a href="#" class="btn btn-icon btn-circle btn-light-primary btn-tool active mr-2" onclick="showList(this, 'list-view')" title="List View">
                    <span class="svg-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.75 18C3.75 17.8011 3.82902 17.6103 3.96967 17.4697C4.11032 17.329 4.30109 17.25 4.5 17.25H19.5C19.6989 17.25 19.8897 17.329 20.0303 17.4697C20.171 17.6103 20.25 17.8011 20.25 18C20.25 18.1989 20.171 18.3897 20.0303 18.5303C19.8897 18.671 19.6989 18.75 19.5 18.75H4.5C4.30109 18.75 4.11032 18.671 3.96967 18.5303C3.82902 18.3897 3.75 18.1989 3.75 18ZM3.75 12C3.75 11.8011 3.82902 11.6103 3.96967 11.4697C4.11032 11.329 4.30109 11.25 4.5 11.25H19.5C19.6989 11.25 19.8897 11.329 20.0303 11.4697C20.171 11.6103 20.25 11.8011 20.25 12C20.25 12.1989 20.171 12.3897 20.0303 12.5303C19.8897 12.671 19.6989 12.75 19.5 12.75H4.5C4.30109 12.75 4.11032 12.671 3.96967 12.5303C3.82902 12.3897 3.75 12.1989 3.75 12ZM3.75 6C3.75 5.80109 3.82902 5.61032 3.96967 5.46967C4.11032 5.32902 4.30109 5.25 4.5 5.25H19.5C19.6989 5.25 19.8897 5.32902 20.0303 5.46967C20.171 5.61032 20.25 5.80109 20.25 6C20.25 6.19891 20.171 6.38968 20.0303 6.53033C19.8897 6.67098 19.6989 6.75 19.5 6.75H4.5C4.30109 6.75 4.11032 6.67098 3.96967 6.53033C3.82902 6.38968 3.75 6.19891 3.75 6Z" fill="#0A84FF"/>
                        </svg>
                    </span>
                </a>
                <a href="#" class="btn btn-icon btn-circle btn-light-primary btn-tool mr-2" onclick="showList(this, 'card-view')" title="Grid View">
                    <span class="svg-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1.5 3C1.5 2.60218 1.65804 2.22064 1.93934 1.93934C2.22064 1.65804 2.60218 1.5 3 1.5H6C6.39782 1.5 6.77936 1.65804 7.06066 1.93934C7.34196 2.22064 7.5 2.60218 7.5 3V6C7.5 6.39782 7.34196 6.77936 7.06066 7.06066C6.77936 7.34196 6.39782 7.5 6 7.5H3C2.60218 7.5 2.22064 7.34196 1.93934 7.06066C1.65804 6.77936 1.5 6.39782 1.5 6V3ZM9 3C9 2.60218 9.15804 2.22064 9.43934 1.93934C9.72064 1.65804 10.1022 1.5 10.5 1.5H13.5C13.8978 1.5 14.2794 1.65804 14.5607 1.93934C14.842 2.22064 15 2.60218 15 3V6C15 6.39782 14.842 6.77936 14.5607 7.06066C14.2794 7.34196 13.8978 7.5 13.5 7.5H10.5C10.1022 7.5 9.72064 7.34196 9.43934 7.06066C9.15804 6.77936 9 6.39782 9 6V3ZM16.5 3C16.5 2.60218 16.658 2.22064 16.9393 1.93934C17.2206 1.65804 17.6022 1.5 18 1.5H21C21.3978 1.5 21.7794 1.65804 22.0607 1.93934C22.342 2.22064 22.5 2.60218 22.5 3V6C22.5 6.39782 22.342 6.77936 22.0607 7.06066C21.7794 7.34196 21.3978 7.5 21 7.5H18C17.6022 7.5 17.2206 7.34196 16.9393 7.06066C16.658 6.77936 16.5 6.39782 16.5 6V3ZM1.5 10.5C1.5 10.1022 1.65804 9.72064 1.93934 9.43934C2.22064 9.15804 2.60218 9 3 9H6C6.39782 9 6.77936 9.15804 7.06066 9.43934C7.34196 9.72064 7.5 10.1022 7.5 10.5V13.5C7.5 13.8978 7.34196 14.2794 7.06066 14.5607C6.77936 14.842 6.39782 15 6 15H3C2.60218 15 2.22064 14.842 1.93934 14.5607C1.65804 14.2794 1.5 13.8978 1.5 13.5V10.5ZM9 10.5C9 10.1022 9.15804 9.72064 9.43934 9.43934C9.72064 9.15804 10.1022 9 10.5 9H13.5C13.8978 9 14.2794 9.15804 14.5607 9.43934C14.842 9.72064 15 10.1022 15 10.5V13.5C15 13.8978 14.842 14.2794 14.5607 14.5607C14.2794 14.842 13.8978 15 13.5 15H10.5C10.1022 15 9.72064 14.842 9.43934 14.5607C9.15804 14.2794 9 13.8978 9 13.5V10.5ZM16.5 10.5C16.5 10.1022 16.658 9.72064 16.9393 9.43934C17.2206 9.15804 17.6022 9 18 9H21C21.3978 9 21.7794 9.15804 22.0607 9.43934C22.342 9.72064 22.5 10.1022 22.5 10.5V13.5C22.5 13.8978 22.342 14.2794 22.0607 14.5607C21.7794 14.842 21.3978 15 21 15H18C17.6022 15 17.2206 14.842 16.9393 14.5607C16.658 14.2794 16.5 13.8978 16.5 13.5V10.5ZM1.5 18C1.5 17.6022 1.65804 17.2206 1.93934 16.9393C2.22064 16.658 2.60218 16.5 3 16.5H6C6.39782 16.5 6.77936 16.658 7.06066 16.9393C7.34196 17.2206 7.5 17.6022 7.5 18V21C7.5 21.3978 7.34196 21.7794 7.06066 22.0607C6.77936 22.342 6.39782 22.5 6 22.5H3C2.60218 22.5 2.22064 22.342 1.93934 22.0607C1.65804 21.7794 1.5 21.3978 1.5 21V18ZM9 18C9 17.6022 9.15804 17.2206 9.43934 16.9393C9.72064 16.658 10.1022 16.5 10.5 16.5H13.5C13.8978 16.5 14.2794 16.658 14.5607 16.9393C14.842 17.2206 15 17.6022 15 18V21C15 21.3978 14.842 21.7794 14.5607 22.0607C14.2794 22.342 13.8978 22.5 13.5 22.5H10.5C10.1022 22.5 9.72064 22.342 9.43934 22.0607C9.15804 21.7794 9 21.3978 9 21V18ZM16.5 18C16.5 17.6022 16.658 17.2206 16.9393 16.9393C17.2206 16.658 17.6022 16.5 18 16.5H21C21.3978 16.5 21.7794 16.658 22.0607 16.9393C22.342 17.2206 22.5 17.6022 22.5 18V21C22.5 21.3978 22.342 21.7794 22.0607 22.0607C21.7794 22.342 21.3978 22.5 21 22.5H18C17.6022 22.5 17.2206 22.342 16.9393 22.0607C16.658 21.7794 16.5 21.3978 16.5 21V18Z" fill="#0A84FF"/>
                        </svg>
                    </span>
                </a>
                <a href="#" class="btn btn-icon btn-circle btn-light-primary btn-tool mr-2" id="filter" onclick="showFilter()" title="Show Filter">
                    <span class="svg-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8.18027 19.6406C8.18027 20.0555 8.51308 20.3906 8.92558 20.3906H15.0756C15.4881 20.3906 15.8209 20.0555 15.8209 19.6406V15.0469H8.18027V19.6406ZM20.6279 3.60938H3.37324C2.79902 3.60938 2.44043 4.23516 2.72871 4.73438L7.91543 13.5469H16.0904L21.2771 4.73438C21.5607 4.23516 21.2021 3.60938 20.6279 3.60938Z" fill="#0A84FF"/>
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </div>

    {{-- list view --}}
    {{-- <div class="spinner spinner-primary" id="explore_loader"></div> --}}
    <div id="loading-list" class="row mt-0 mb-3 mx-0 p-0 w-100">
        <div class="col-12 m-0 pt-0 pb-4 px-0">
            <div class="row border border-radius-8 m-0 p-8">
                <div class="col-3 m-0 p-0">
                    <div class="d-flex flex-row m-0 p-0 w-100">
                        <div class="align-self-center m-0 p-0">
                            <div class="ssc-circle" style="width:100px;height:100px;"></div>
                        </div>
                        <div class="d-flex flex-column align-self-start m-0 py-0 pl-4 pr-0 w-100">
                            <div class="ssc-head-line w-80 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                        </div>
                    </div>
                </div>
                <div class="col-1 align-items-center m-0 p-0">
                    <div class="vl m-auto h-100"></div>
                </div>
                <div class="col-3 align-self-center m-0 p-0">
                    <div class="m-auto p-0">
                        <div class="d-flex flex-column m-0 p-0">
                            <div class="ssc-line w-100 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                        </div>
                    </div>
                </div>
                <div class="col-1 align-items-center m-0 p-0">
                    <div class="vl m-auto h-100"></div>
                </div>
                <div class="col-4 m-0 p-0">
                    <div class="d-flex flex-column m-0 p-0 w-100">
                        <div class="d-flex flex-row align-self-center gap-8 mt-0 mb-4 mx-0 p-0">
                            <div class="ssc-circle" style="width:40px;height:40px;"></div>
                            <div class="ssc-circle" style="width:40px;height:40px;"></div>
                            <div class="ssc-circle" style="width:40px;height:40px;"></div>
                            <div class="ssc-circle" style="width:40px;height:40px;"></div>
                            <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        </div>
                        <div class="d-block align-self-center m-0 p-0" style="width:100%">
                            <div class="ssc-square border-radius-8 align-self-start w-100" style="height: 40px"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 m-0 pt-0 pb-4 px-0">
            <div class="row border border-radius-8 m-0 p-8">
                <div class="col-3 m-0 p-0">
                    <div class="d-flex flex-row m-0 p-0 w-100">
                        <div class="align-self-center m-0 p-0">
                            <div class="ssc-circle" style="width:100px;height:100px;"></div>
                        </div>
                        <div class="d-flex flex-column align-self-start m-0 py-0 pl-4 pr-0 w-100">
                            <div class="ssc-head-line w-80 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                        </div>
                    </div>
                </div>
                <div class="col-1 align-items-center m-0 p-0">
                    <div class="vl m-auto h-100"></div>
                </div>
                <div class="col-3 align-self-center m-0 p-0">
                    <div class="m-auto p-0">
                        <div class="d-flex flex-column m-0 p-0">
                            <div class="ssc-line w-100 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                        </div>
                    </div>
                </div>
                <div class="col-1 align-items-center m-0 p-0">
                    <div class="vl m-auto h-100"></div>
                </div>
                <div class="col-4 m-0 p-0">
                    <div class="d-flex flex-column m-0 p-0 w-100">
                        <div class="d-flex flex-row align-self-center gap-8 mt-0 mb-4 mx-0 p-0">
                            <div class="ssc-circle" style="width:40px;height:40px;"></div>
                            <div class="ssc-circle" style="width:40px;height:40px;"></div>
                            <div class="ssc-circle" style="width:40px;height:40px;"></div>
                            <div class="ssc-circle" style="width:40px;height:40px;"></div>
                            <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        </div>
                        <div class="d-block align-self-center m-0 p-0" style="width:100%">
                            <div class="ssc-square border-radius-8 align-self-start w-100" style="height: 40px"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 m-0 pt-0 pb-4 px-0">
            <div class="row border border-radius-8 m-0 p-8">
                <div class="col-3 m-0 p-0">
                    <div class="d-flex flex-row m-0 p-0 w-100">
                        <div class="align-self-center m-0 p-0">
                            <div class="ssc-circle" style="width:100px;height:100px;"></div>
                        </div>
                        <div class="d-flex flex-column align-self-start m-0 py-0 pl-4 pr-0 w-100">
                            <div class="ssc-head-line w-80 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                        </div>
                    </div>
                </div>
                <div class="col-1 align-items-center m-0 p-0">
                    <div class="vl m-auto h-100"></div>
                </div>
                <div class="col-3 align-self-center m-0 p-0">
                    <div class="m-auto p-0">
                        <div class="d-flex flex-column m-0 p-0">
                            <div class="ssc-line w-100 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                            <div class="ssc-line w-100 mb-2"></div>
                        </div>
                    </div>
                </div>
                <div class="col-1 align-items-center m-0 p-0">
                    <div class="vl m-auto h-100"></div>
                </div>
                <div class="col-4 m-0 p-0">
                    <div class="d-flex flex-column m-0 p-0 w-100">
                        <div class="d-flex flex-row align-self-center gap-8 mt-0 mb-4 mx-0 p-0">
                            <div class="ssc-circle" style="width:40px;height:40px;"></div>
                            <div class="ssc-circle" style="width:40px;height:40px;"></div>
                            <div class="ssc-circle" style="width:40px;height:40px;"></div>
                            <div class="ssc-circle" style="width:40px;height:40px;"></div>
                            <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        </div>
                        <div class="d-block align-self-center m-0 p-0" style="width:100%">
                            <div class="ssc-square border-radius-8 align-self-start w-100" style="height: 40px"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="loading-box" class="row mt-0 mb-3 mx-0 p-0 w-100" style="display: none;">
        <div class="col-4 m-0 pt-0 pb-5 pl-5 pr-0">
            <div class="c-block d-flex flex-column">
                <div class="c-wrap">
                    <div class="c-img-vignette"></div>
                    <div class="c-img ssc-square"></div>
                    <div class="c-title d-flex flex-row justify-content-between pt-5 pl-7 pr-6">
                        <div class="d-flex flex-column w-100">
                            <div class="ssc-head-line w-80 mb-2"></div>
                            <div class="ssc-line w-30"></div>
                        </div>
                    </div>
                    <div class="c-socmed d-flex flex-column gap-8 pb-7 pr-4">
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                    </div>
                    <div class="c-footer d-flex flex-column w-100 pb-5 pl-7">
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20"></div>
                    </div>
                </div>
                <div class="c-detail border mt-n16">
                    <div class="d-flex flex-column w-100 m-0 pt-20 pb-6 px-6">
                        <div class="ssc-head-line w-20 mb-4"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-square border-radius-8 align-self-start w-100" style="height: 40px"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-4 m-0 pt-0 pb-5 pl-5 pr-0">
            <div class="c-block d-flex flex-column">
                <div class="c-wrap">
                    <div class="c-img-vignette"></div>
                    <div class="c-img ssc-square"></div>
                    <div class="c-title d-flex flex-row justify-content-between pt-5 pl-7 pr-6">
                        <div class="d-flex flex-column w-100">
                            <div class="ssc-head-line w-80 mb-2"></div>
                            <div class="ssc-line w-30"></div>
                        </div>
                    </div>
                    <div class="c-socmed d-flex flex-column gap-8 pb-7 pr-4">
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                    </div>
                    <div class="c-footer d-flex flex-column w-100 pb-5 pl-7">
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20"></div>
                    </div>
                </div>
                <div class="c-detail border mt-n16">
                    <div class="d-flex flex-column w-100 m-0 pt-20 pb-6 px-6">
                        <div class="ssc-head-line w-20 mb-4"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-square border-radius-8 align-self-start w-100" style="height: 40px"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-4 m-0 pt-0 pb-5 pl-5 pr-0">
            <div class="c-block d-flex flex-column">
                <div class="c-wrap">
                    <div class="c-img-vignette"></div>
                    <div class="c-img ssc-square"></div>
                    <div class="c-title d-flex flex-row justify-content-between pt-5 pl-7 pr-6">
                        <div class="d-flex flex-column w-100">
                            <div class="ssc-head-line w-80 mb-2"></div>
                            <div class="ssc-line w-30"></div>
                        </div>
                    </div>
                    <div class="c-socmed d-flex flex-column gap-8 pb-7 pr-4">
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                    </div>
                    <div class="c-footer d-flex flex-column w-100 pb-5 pl-7">
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20"></div>
                    </div>
                </div>
                <div class="c-detail border mt-n16">
                    <div class="d-flex flex-column w-100 m-0 pt-20 pb-6 px-6">
                        <div class="ssc-head-line w-20 mb-4"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-square border-radius-8 align-self-start w-100" style="height: 40px"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-4 m-0 pt-0 pb-5 pl-5 pr-0">
            <div class="c-block d-flex flex-column">
                <div class="c-wrap">
                    <div class="c-img-vignette"></div>
                    <div class="c-img ssc-square"></div>
                    <div class="c-title d-flex flex-row justify-content-between pt-5 pl-7 pr-6">
                        <div class="d-flex flex-column w-100">
                            <div class="ssc-head-line w-80 mb-2"></div>
                            <div class="ssc-line w-30"></div>
                        </div>
                    </div>
                    <div class="c-socmed d-flex flex-column gap-8 pb-7 pr-4">
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                    </div>
                    <div class="c-footer d-flex flex-column w-100 pb-5 pl-7">
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20"></div>
                    </div>
                </div>
                <div class="c-detail border mt-n16">
                    <div class="d-flex flex-column w-100 m-0 pt-20 pb-6 px-6">
                        <div class="ssc-head-line w-20 mb-4"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-square border-radius-8 align-self-start w-100" style="height: 40px"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-4 m-0 pt-0 pb-5 pl-5 pr-0">
            <div class="c-block d-flex flex-column">
                <div class="c-wrap">
                    <div class="c-img-vignette"></div>
                    <div class="c-img ssc-square"></div>
                    <div class="c-title d-flex flex-row justify-content-between pt-5 pl-7 pr-6">
                        <div class="d-flex flex-column w-100">
                            <div class="ssc-head-line w-80 mb-2"></div>
                            <div class="ssc-line w-30"></div>
                        </div>
                    </div>
                    <div class="c-socmed d-flex flex-column gap-8 pb-7 pr-4">
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                    </div>
                    <div class="c-footer d-flex flex-column w-100 pb-5 pl-7">
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20"></div>
                    </div>
                </div>
                <div class="c-detail border mt-n16">
                    <div class="d-flex flex-column w-100 m-0 pt-20 pb-6 px-6">
                        <div class="ssc-head-line w-20 mb-4"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-square border-radius-8 align-self-start w-100" style="height: 40px"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-4 m-0 pt-0 pb-5 pl-5 pr-0">
            <div class="c-block d-flex flex-column">
                <div class="c-wrap">
                    <div class="c-img-vignette"></div>
                    <div class="c-img ssc-square"></div>
                    <div class="c-title d-flex flex-row justify-content-between pt-5 pl-7 pr-6">
                        <div class="d-flex flex-column w-100">
                            <div class="ssc-head-line w-80 mb-2"></div>
                            <div class="ssc-line w-30"></div>
                        </div>
                    </div>
                    <div class="c-socmed d-flex flex-column gap-8 pb-7 pr-4">
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                        <div class="ssc-circle" style="width:40px;height:40px;"></div>
                    </div>
                    <div class="c-footer d-flex flex-column w-100 pb-5 pl-7">
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20"></div>
                    </div>
                </div>
                <div class="c-detail border mt-n16">
                    <div class="d-flex flex-column w-100 m-0 pt-20 pb-6 px-6">
                        <div class="ssc-head-line w-20 mb-4"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-line w-20 mb-2"></div>
                        <div class="ssc-square border-radius-8 align-self-start w-100" style="height: 40px"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="no-data-explore" class="text-center w-100 py-10" style="display: none;">
        <span class="text-color-main-text font-size-content-caption">Candidate not found</span>
    </div>

    <div id="explore" class="w-100">
        <div class="col-12 list-view row mt-0 mb-3 mx-0 p-0" id="candidate_list">
        </div>
    
        <div class="col-12 card-view row mt-0 mb-3 mx-0 p-0" id="candidate_box">
        </div>

        <div class="col-12 text-center w-100" id="explore_more">
            <button onclick="searchMore()" class="btn btn-outline-primary border-radius-8 font-size-content-label-medium px-5 w-30" id="btn-explore-more">Load More</button>
        </div>
    </div>
</div>

<div class="filter-container-wrapper m-0 p-0">
    <div class="filter-container p-7 m-0" style="border-radius: 9px 0px 0px 9px;">
        <form class="row overflow-y-auto overflow-x-none m-0 py-0 pl-0 pr-2 h-100" id="explore-search" autocomplete="off">
            <div class="col-12 m-0 pt-0 pb-4 px-0">
                <span class="text-color-main-text font-size-content-medium">Candidate Filter</span>
            </div>
            <input class="d-none" name="limit" id="limit" value="30">

            {{-- search --}}
            <div class="col-12 form-group m-0 pt-0 pb-4 px-0">
                <div class="input-icon input-icon-right">
                    <input type="text" class="form-control" placeholder="Position, University" name="keyword" id="keyword"/>
                    <span><i class="flaticon2-search-1 icon-md"></i></span>
                </div>
            </div>

            {{-- gender --}}
            <div class="col-12 form-group m-0 pt-0 pb-4 px-0">
                <label class="d-block text-color-main-text font-size-content-text mb-4">Gender</label>
                <div class="checkbox-inline">
                    <label class="checkbox checkbox-outline checkbox-lg">
                        <input type="checkbox" name="tmp_gender" id="gender_male" value="Male"/>
                        <span></span>
                        Male
                    </label>
                    <label class="checkbox checkbox-outline checkbox-lg">
                        <input type="checkbox" name="tmp_gender" id="gender_female" value="Female"/>
                        <span></span>
                        Female
                    </label>
                </div>
                <input class="d-none" name="gender">
            </div>

            {{-- age --}}
            <div class="col-12 form-group d-flex flex-column m-0 pt-0 pb-4 px-0">
                <label class="text-color-main-text font-size-content-text">Age</label>
                <div class="d-flex d-flex-row">
                    <label class="flex-basis-50 text-color-disabled-contrast font-size-content-text text-left">Min. <span id="min_age_text">17</span></label>
                    <label class="flex-basis-50 text-color-disabled-contrast font-size-content-text text-right">Max. <span id="max_age_text">80</span></label>
                </div>
                <div id="explore_age" class="nouislider ml-2 mr-5"></div>

                <input class="form-control d-none" id="min_age" name="min_age" value="17"/>
                <input class="form-control d-none" id="max_age" name="max_age" value="80"/>
            </div>

            {{-- job function --}}
            <div class="col-12 form-group m-0 pt-0 pb-4 px-0">
                <label class="d-block text-color-main-text font-size-content-text">Job Function</label>
                <select class="form-control select2-multiple w-100" name="job_func_id[]" id="job_func_id" data-placeholder="Sales, Product" multiple="multiple">
                    <option></option>
                </select>
            </div>

            {{-- work location --}}
            <div class="col-12 form-group m-0 pt-0 pb-4 px-0">
                <label class="d-block text-color-main-text font-size-content-text">Work Location</label>
                <select class="form-control select2-multiple w-100" name="city_id[]" id="city_id" data-placeholder="Jakarta, Bali" multiple="multiple">
                    <option></option>
                </select>
            </div>

            {{-- minimal experience --}}
            <div class="col-12 form-group m-0 pt-0 pb-4 px-0">
                <label class="d-block text-color-main-text font-size-content-text">Minimal Experience</label>
                <div class="d-flex flex-row align-items-center">
                    <input class="form-control text-color-main-text font-size-content-text mr-4" type="number" min="0" name="min_exp" id="min_exp" placeholder="i.e 2">
                    <span class="text-color-main-text font-size-content-text">Years</span>
                </div>
            </div>

            {{-- education --}}
            <div class="col-12 form-group m-0 pt-0 pb-4 px-0">
                <label class="d-block text-color-main-text font-size-content-text">Education</label>
                <select class="form-control select2 w-100" name="educ_id" id="educ_id" data-placeholder="i.e Bachelor">
                    <option></option>
                    <option value="">All</option>
                </select>
            </div>

            {{-- marital status --}}
            <div class="col-12 form-group m-0 pt-0 pb-4 px-0">
                <label class="d-block text-color-main-text font-size-content-text">Marital Status</label>
                <select class="form-control select2 w-100" name="marital_status_id" data-placeholder="Marital Status">
                    <option></option>
                    <option value="">All</option>
                    <option value="1">Single</option>
                    <option value="2">Engaged</option>
                    <option value="3">Married</option>
                    <option value="4">Divorced</option>
                    <option value="5">Widow/(er)</option>
                </select>
            </div>

            {{-- religion --}}
            <div class="col-12 form-group m-0 pt-0 pb-4 px-0">
                <label class="d-block text-color-main-text font-size-content-text">Religion</label>
                <select class="form-control select2 w-100" name="religion_id" data-placeholder="Religion">
                    <option></option>
                    <option value="">All</option>
                    <option value="1">Christian</option>
                    <option value="2">Catholic</option>
                    <option value="3">Moslem</option>
                    <option value="4">Buddhist</option>
                    <option value="5">Hindu</option>
                    <option value="6">Confucian</option>
                    <option value="7">Others</option>
                </select>
            </div>

            {{-- range salary --}}
            <div class="col-12 form-group d-flex flex-column m-0 pt-0 pb-4 px-0">
                <label class="d-block text-color-main-text font-size-content-text">Range Salary :</label>
                <div class="d-flex flex-row align-items-center w-100">
                    <div class="flex-root m-0 p-0">
                        <input type="text" data-type="currency" name="min_salary" class="form-control w-100" placeholder="i.e 1.000.000"/>
                    </div>
                    <span class="px-2">-</span>
                    <div class="flex-root m-0 p-0">
                        <input type="text" data-type="currency" name="max_salary" class="form-control w-100" placeholder="i.e 5.000.000"/>
                    </div>
                </div>
                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
            </div>

            {{-- city --}}
            {{-- <div class="col-12 form-group m-0 pt-0 pb-4 px-0">
                <label class="d-block text-color-main-text font-size-content-text">City</label>
                <select class="form-control select2 w-100" name="explore_city" id="explore_city" data-placeholder="City">
                    <option></option>
                    <option value="">All</option>
                </select>
            </div> --}}

            <div class="col-12 d-flex flex-column gap-8 text-center mt-4 p-0">
                <button type="reset" class="btn btn-warning border-radius-8 font-size-content-text btn-block gap-8">
                    <i class="fa fa-sync"></i>
                    Reset
                </button>

                <button type="submit" class="btn btn-primary border-radius-8 font-size-content-text btn-block gap-8" id="btn-explore-filter">
                    <i class="fa fa-filter"></i>
                    Apply Filter
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Offer Job --}}
@include('pages.components.global._offer-candidate-modal')

{{-- Modal Shortlist Candidate --}}
@include('pages.components.global._shortlist-candidate-modal')
