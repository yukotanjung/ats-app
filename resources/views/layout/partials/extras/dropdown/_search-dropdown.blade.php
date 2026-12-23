{{-- Search --}}
<div class="dropdown w-100">
    <div class="topbar-item d-flex">
        <div class="topbar-item-1">
            {{-- Search Input --}}
            <div data-toggle="dropdown" data-target="search-history">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text rounded-right-0 border-right-0 bg-transparent label-input-search-1"><i class="flaticon2-search-1 icon-md"></i></span>
                    </div>
                    <input id="search_keyword" type="text" class="form-control form-control-input-search font-size-content-text-medium rounded-0 border-x-0 bg-transparent px-0" placeholder="Try to type Jakarta, Product Manager, Shortlist">
                </div>
            </div>

            {{-- Dropdown Search History --}}
            <div class="dropdown-menu dropdown-menu-left dropdown-menu-anim-up dropdown-menu-lg border-radius-8 p-0 m-0 w-100" id="search-history">
                <div class="card border-radius-8 pt-2 pb-8 px-0 w-100">
                    <div class="card-body max-h-70 scroll scroll-pull p-0 m-0" data-scroll="true" data-wheel-propagation="true">
                        <span id="search_recently">
                            {{-- <a class="dropdown-item text-color-main-text font-size-content-text px-7 py-1 m-0" href="#">Jakarta {{ Metronic::getSVG('media/svg/topbar/recent.svg', 'menu-icon svg-icon-sm') }}</a>
                            <a class="dropdown-item text-color-main-text font-size-content-text px-7 py-1 m-0" href="#">Candidates in Jakarta {{ Metronic::getSVG('media/svg/topbar/recent.svg', 'menu-icon svg-icon-sm') }}</a>
                            <a class="dropdown-item text-color-main-text font-size-content-text px-7 py-1 m-0" href="#">Jobs Barat {{ Metronic::getSVG('media/svg/topbar/recent.svg', 'menu-icon svg-icon-sm') }}</a> --}}
                        </span>

                        <span class="dropdown-item-divider text-color-secondary-blue-600 font-size-content-text-medium px-7 py-1 mx-0 mt-4 mb-0">Location</span>
                        <a class="dropdown-item text-color-main-text font-size-content-text px-7 py-1 m-0 search_location" href="#" data-id="18">Bali</a>
                        <a class="dropdown-item text-color-main-text font-size-content-text px-7 py-1 m-0 search_location" href="#" data-id="15">Bandung</a>
                        <a class="dropdown-item text-color-main-text font-size-content-text px-7 py-1 m-0 search_location" href="#" data-id="517">Jakarta</a>
                        <a class="dropdown-item text-color-main-text font-size-content-text px-7 py-1 m-0 search_location" href="#" data-id="166">Malang</a>
                        <a class="dropdown-item text-color-main-text font-size-content-text px-7 py-1 m-0 search_location" href="#" data-id="341">Surabaya</a>

                        <span class="dropdown-item-divider text-color-secondary-blue-600 font-size-content-text-medium px-7 py-1 mx-0 mt-4 mb-0">Job Function</span>
                        <a class="dropdown-item text-color-main-text font-size-content-text px-7 py-1 m-0 search_job_function" href="#" data-id="43">Administration</a>
                        <a class="dropdown-item text-color-main-text font-size-content-text px-7 py-1 m-0 search_job_function" href="#" data-id="76">Customer Service</a>
                        <a class="dropdown-item text-color-main-text font-size-content-text px-7 py-1 m-0 search_job_function" href="#" data-id="118">Marketing Digital</a>

                    </div>
                </div>
            </div>
        </div>

        <div class="topbar-item-2">
            {{-- Search Filter --}}
            <div class="h-100" data-toggle="dropdown" data-target="search-filter">
                <div class="input-group h-100">
                    <div class="input-group-append cursor-pointer">
                        <span class="input-group-text rounded-left-0 border-left-0 bg-transparent label-input-search-2"><i class="flaticon-interface-7 icon-md"></i></span>
                    </div>
                </div>
            </div>

            {{-- Dropdown Search Filter --}}
            <div class="dropdown-menu dropdown-menu-right dropdown-menu-anim-up dropdown-menu-lg border-radius-8 p-0 m-0 w-100 w-sm-75" id="search-filter">
                <div class="card border-radius-8 pt-4 pb-8 px-4 w-100 h-auto">
                    <div class="card-body scroll scroll-pull p-0 m-0 h-auto" data-scroll="true" data-wheel-propagation="true">
                        <form class="row m-0 p-0" id="search_form">
                            <div class="col-12 form-group d-flex flex-column m-0 mb-3 p-0">
                                <label class="text-color-main-text font-size-content-text">Minimal Education :</label>
                                <select class="form-control select2" name="educ" data-placeholder="i.e Bachelor">
                                    <option></option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mt-2 mb-0"></span>
                            </div>
                            <div class="col-12 form-group d-flex flex-column m-0 mb-3 p-0">
                                <label class="text-color-main-text font-size-content-text">Minimal Experience :</label>
                                <div class="d-flex flex-row h-100">
                                    <input class="form-control text-color-main-text font-size-content-text" type="text" name="exp" oninput="this.value = this.value.replace(/[^0-9.]/g, '')" placeholder="i.e 2">
                                    <div class="input-group-append">
                                        <span class="input-group-text bg-transparent text-color-main-text font-size-content-text pr-0 border-0">Years</span>
                                    </div>
                                </div>
                                <span class="form-text font-size-content-caption text-color-primary-red mt-2 mb-0"></span>
                            </div>
                            <div class="col-12 form-group d-flex flex-column m-0 mb-3 p-0">
                                <label class="text-color-main-text font-size-content-text">Religion :</label>
                                <select class="form-control select2" name="religion_id" data-placeholder="i.e Moslem">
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
                                <span class="form-text font-size-content-caption text-color-primary-red mt-2 mb-0"></span>
                            </div>
                            <div class="col-12 form-group d-flex flex-column m-0 mb-3 p-0">
                                <label class="text-color-main-text font-size-content-text">Marital Status :</label>
                                <select class="form-control select2" name="marital_status_id" data-placeholder="i.e Single">
                                    <option></option>
                                    <option value="">All</option>
                                    <option value="1">Single</option>
                                    <option value="2">Engaged</option>
                                    <option value="3">Married</option>
                                    <option value="4">Divorced</option>
                                    <option value="5">Widow/(er)</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mt-2 mb-0"></span>
                            </div>
                            <div class="col-12 form-group d-flex flex-column m-0 mb-3 p-0">
                                <label class="text-color-main-text font-size-content-text">Range Salary :</label>
                                <div class="d-flex flex-row align-items-center w-100">
                                    <div class="flex-root m-0 p-0">
                                        <input type="text" data-type="currency" name="min_salary" class="form-control w-100" placeholder="i.e 1.000.000"/>
                                    </div>
                                    <span class="px-2">-</span>
                                    <div class="flex-root m-0 p-0">
                                        <input type="text" data-type="currency" name="max_salary" class="form-control w-100" placeholder="i.e 5.000.000"/>
                                    </div>
                                </div>
                                <span class="form-text font-size-content-caption text-color-primary-red mt-2 mb-0"></span>
                            </div>
                            <div class="col-12 form-group d-flex flex-column m-0 mb-3 p-0">
                                <label class="text-color-main-text font-size-content-text">Gender :</label>
                                <div class="checkbox-inline">
                                    <label class="checkbox checkbox-outline checkbox-lg">
                                        <input type="checkbox" name="gender" id="search_gender_male" value="Male"/>
                                        <span></span>
                                        Male
                                    </label>
                                    <label class="checkbox checkbox-outline checkbox-lg">
                                        <input type="checkbox" name="gender" id="search_gender_female" value="Female"/>
                                        <span></span>
                                        Female
                                    </label>
                                </div>
                            </div>
                            <div class="col-12 form-group d-flex flex-column m-0 mb-8 p-0">
                                <label class="text-color-main-text font-size-content-text">Age :</label>
                                <div class="d-flex d-flex-row">
                                    <label class="flex-basis-50 text-color-disabled-contrast font-size-content-text text-left">Min. <span id="nouislider_age_min">17</span></label>
                                    <label class="flex-basis-50 text-color-disabled-contrast font-size-content-text text-right">Max. <span id="nouislider_age_max">80</span></label>
                                </div>
                                <div id="nouislider_age" class="nouislider ml-2 mr-5"></div>
                                <span class="form-text font-size-content-caption text-color-primary-red mt-2 mb-0"></span>

                                <input type="hidden" class="form-control" id="nouislider_age_input_min" name="age_min"/>
                                <input type="hidden" class="form-control" id="nouislider_age_input_max" name="age_max"/>
                            </div>

                            <button class="btn btn-primary btn-base-default btn-base-pill font-size-content-text mb-3 btn-apply-filter" id="search_filter">Apply Filter</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
