<div class="row">
    <div class="col-12 mb-12">
        <h5 class="text-color-main-text font-size-heading-1 my-2 mr-5">Dashboard</h5>
        <span class="text-color-main-text font-size-heading-2">Good Day to You <span class="text-color-secondary-blue-600"><strong>{{ session()->get('employer_name') }}!</strong></span> <br>
            <span class="text-color-main-text font-size-heading-2">Today is <span class="text-color-secondary-blue-600"><strong>{{ date('l, j F Y') }}</strong></span></span>
    </div>

    {{-- Talent Pool --}}
    <div class="col-12 col-md-5 col-lg-4 mb-5">
        <div class="card card-custom gutter-b shadow-none card-talent-pool h-100">
            <div class="card-header border-0 bg-secondary-blue-600 card-header-talent-pool py-8 px-7">
                <div>
                    <h3 class="card-title text-white font-weight-bolder font-size-heading-2 m-0 mb-2">Talent Pool</h3>
                    <span class="card-title text-white font-weight-bold font-size-content-text-strong m-0">You Have <u class="px-1"><b id="totalTalent">0</b></u> Talents</span>
                </div>
            </div>

            <div class="card-body position-relative overflow-hidden p-0 rounded-bottom bg-secondary-blue-600">

                <div class="bg-secondary-blue-600 shape-card-body"></div>

                <div class="card-spacer-talent-pool mt-n25">
                    <div class="row m-0" id="talent">

                        {{-- <div class="overlay overlay-block h-100 w-100 mt-30 mb-10 pt-30" id="talentLoading"> --}}
                        <div class="row m-0 p-0 col-12" id="talentLoading">
                            <div class="col-12 col-sm-6 talent-pool-item cursor-pointer text-hover-primary mt-4 py-6 px-5 overflow-hidden">
                                <div class="ssc-head-line w-100 mb-4"></div>
                                <div class="ssc-square border-radius-8 mb-10" style="width:40px;height:40px"></div>
                                <div class="d-flex flex-column">
                                    <div class="ssc-line w-50 mb-2"></div>
                                    <div class="ssc-line w-100"></div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 talent-pool-item cursor-pointer text-hover-primary mt-4 py-6 px-5 overflow-hidden">
                                <div class="ssc-head-line w-100 mb-4"></div>
                                <div class="ssc-square border-radius-8 mb-10" style="width:40px;height:40px"></div>
                                <div class="d-flex flex-column">
                                    <div class="ssc-line w-50 mb-2"></div>
                                    <div class="ssc-line w-100"></div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 talent-pool-item cursor-pointer text-hover-primary mt-4 py-6 px-5 overflow-hidden">
                                <div class="ssc-head-line w-100 mb-4"></div>
                                <div class="ssc-square border-radius-8 mb-10" style="width:40px;height:40px"></div>
                                <div class="d-flex flex-column">
                                    <div class="ssc-line w-50 mb-2"></div>
                                    <div class="ssc-line w-100"></div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 talent-pool-item cursor-pointer text-hover-primary mt-4 py-6 px-5 overflow-hidden">
                                <div class="ssc-head-line w-100 mb-4"></div>
                                <div class="ssc-square border-radius-8 mb-10" style="width:40px;height:40px"></div>
                                <div class="d-flex flex-column">
                                    <div class="ssc-line w-50 mb-2"></div>
                                    <div class="ssc-line w-100"></div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Schedule --}}
    <div class="col-12 col-md-7 col-lg-8 mb-5 h-auto">
        <div class="card card-custom gutter-b card-schedule h-100">
            <div class="card-header border-0 pt-8 pb-6 px-9">
                <div>
                    <h3 class="card-title text-color-secondary-blue-600 font-weight-bolder font-size-heading-2 m-0 mb-2">Schedule</h3>
                    <span class="card-title text-color-main-text font-weight-bold font-size-content-text-strong m-0">Here's your agenda for the day!</span>
                </div>
            </div>

            <div class="card-body pt-2 px-0 pb-9" style="min-height: 260px;">
                {{-- Date --}}
                <div class="align-items-center w-100 mb-8 px-9" style="overflow-x: auto;" id="interviewList">
                    <table class="table border-0" style="width: 100%;">
                        <tr class="border-0" id="listDate">
                            <!-- interview -->
                            @for ($i = 0; $i < 14; $i++) <td class="border-0 p-1">
                                <button href="#" class="p-0 m-0 border-0 border-radius-8">
                                    <div class="border-radius-8 bg-white {{ $i == 0 ? 'active' : '' }} bg-hover-secondary text-center schedule-date-wrapper" data-date="{{ date('Y-m-d',strtotime('+'.$i.' days')); }}" onclick="getDate(this)">
                                        <span class="font-size-content-caption d-block">{{ date('D',strtotime("+".$i." days")); }}</span>
                                        <span class="font-size-content-caption-strong">{{ date('d',strtotime("+".$i." days")); }}</span>
                                    </div>
                                </button>
                                </td>
                                @endfor
                        </tr>
                    </table>
                </div>

                <div class="h-100 w-100 px-9" id="interviewLoading">
                    <div class="d-flex align-items-center">
                        <div class="d-flex flex-column flex-grow-1 overflow-hidden">
                            <div class="ssc-head-line w-50 mb-4"></div>
                            <div class="ssc-line w-80 mb-2"></div>
                            <div class="ssc-line w-80 mb-2"></div>
                        </div>
                        <div class="ssc-head-line w-10"></div>
                    </div>
                </div>

                <div class="position-relative w-100 h-70 px-7 overflow-y-auto overflow-x-hidden">
                    <div class="position-absolute w-100 h-100 pr-14" id="interview"></div>
                    {{-- <div class="w-100 h-100" id="interview"></div> --}}
                </div>

            </div>
        </div>
    </div>

    {{-- Channels --}}
    <div class="col-12 col-md-6 col-lg-6 mb-5 h-auto">
        <div class="position-relative w-100 h-100">
            <div class="card card-custom position-absolute border border-radius-8 shadow-none h-100 w-100">
                <div class="card-header border-0 mb-6 p-8">
                    <div>
                        <h3 class="card-title text-color-secondary-blue-600 font-weight-bolder font-size-heading-2 m-0 mb-2">Channels</h3>
                        <span class="card-title text-color-main-text font-weight-bold font-size-paragraphs-text m-0">Track Your Job Openings</span>
                    </div>
                </div>
                <div class="card-body overflow-y-auto py-0 px-8" id="source">
                    <div class="h-100 w-100" id="sourceLoading">
                        <div class="d-flex align-items-center mb-5">
                            <div class="ssc-circle mr-4" style="width:30px;height:30px"></div>
                            <div class="ssc-head-line w-50"></div>
                            <div class="ssc-head-line ml-auto w-20"></div>
                        </div>
                        <div class="ssc-hr mb-4"></div>
                        <div class="d-flex mb-4">
                            <div class="ssc-circle mr-4" style="width:30px;height:30px"></div>
                            <div class="ssc-head-line w-50"></div>
                            <div class="ssc-head-line ml-auto w-20"></div>
                        </div>
                        <div class="ssc-hr mb-4"></div>
                        <div class="d-flex mb-4">
                            <div class="ssc-circle mr-4" style="width:30px;height:30px"></div>
                            <div class="ssc-head-line w-50"></div>
                            <div class="ssc-head-line ml-auto w-20"></div>
                        </div>
                        <div class="ssc-hr mb-4"></div>
                        <div class="d-flex mb-4">
                            <div class="ssc-circle mr-4" style="width:30px;height:30px"></div>
                            <div class="ssc-head-line w-50"></div>
                            <div class="ssc-head-line ml-auto w-20"></div>
                        </div>
                        <div class="ssc-hr mb-4"></div>
                        <div class="d-flex mb-4">
                            <div class="ssc-circle mr-4" style="width:30px;height:30px"></div>
                            <div class="ssc-head-line w-50"></div>
                            <div class="ssc-head-line ml-auto w-20"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Job --}}
    <div class="col-12 col-md-6 col-lg-6 mb-5">
        <div class="card card-custom gutter-b card-recent-jobs h-100">
            <div class="card-header border-0 bg-white pb-8 px-0">
                <div>
                    <h3 class="card-title text-color-secondary-blue-600 font-weight-bolder font-size-heading-2 m-0 mb-2">Recent Job</h3>
                    <span class="card-title text-color-main-text font-weight-bold font-size-paragraphs-text m-0">Recently Posted Jobs</span>
                </div>
            </div>

            <div class="card-body pt-2 px-0 pb-0">
                <div class="align-items-center tabbable w-100 mb-8 overflow-auto">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item flex-root mr-2 mb-2 w-0" role="presentation" style="min-width: 4rem !important;">
                            <button class="nav-link d-flex flex-column w-100">
                                <div class="border-radius-8 text-center w-100">
                                    <div class="d-flex flex-column align-items-center py-5 overflow-hidden">
                                        <div class="ssc-circle mb-4" style="width:30px;height:30px"></div>
                                        <div class="ssc-line w-100"></div>
                                    </div>
                                </div>
                            </button>
                        </li>
                        <li class="nav-item flex-root mr-2 mb-2 w-0" role="presentation" style="min-width: 4rem !important;">
                            <button class="nav-link d-flex flex-column w-100">
                                <div class="border-radius-8 text-center w-100">
                                    <div class="d-flex flex-column align-items-center py-5 overflow-hidden">
                                        <div class="ssc-circle mb-4" style="width:30px;height:30px"></div>
                                        <div class="ssc-line w-100"></div>
                                    </div>
                                </div>
                            </button>
                        </li>
                        <li class="nav-item flex-root mr-2 mb-2 w-0" role="presentation" style="min-width: 4rem !important;">
                            <button class="nav-link d-flex flex-column w-100">
                                <div class="border-radius-8 text-center w-100">
                                    <div class="d-flex flex-column align-items-center py-5 overflow-hidden">
                                        <div class="ssc-circle mb-4" style="width:30px;height:30px"></div>
                                        <div class="ssc-line w-810"></div>
                                    </div>
                                </div>
                            </button>
                        </li>
                        <li class="nav-item flex-root mr-2 mb-2 w-0" role="presentation" style="min-width: 4rem !important;">
                            <button class="nav-link d-flex flex-column w-100">
                                <div class="border-radius-8 text-center w-100">
                                    <div class="d-flex flex-column align-items-center py-5 overflow-hidden">
                                        <div class="ssc-circle mb-4" style="width:30px;height:30px"></div>
                                        <div class="ssc-line w-100"></div>
                                    </div>
                                </div>
                            </button>
                        </li>
                        <li class="nav-item flex-root mr-2 mb-2 w-0" role="presentation" style="min-width: 4rem !important;">
                            <button class="nav-link d-flex flex-column w-100">
                                <div class="border-radius-8 text-center w-100">
                                    <div class="d-flex flex-column align-items-center py-5 overflow-hidden">
                                        <div class="ssc-circle mb-4" style="width:30px;height:30px"></div>
                                        <div class="ssc-line w-100"></div>
                                    </div>
                                </div>
                            </button>
                        </li>
                    </ul>
                </div>

                {{-- <div class="d-flex align-items-center mb-0 pb-0">
                    <div class="w-100">
                        <span class="text-muted font-weight-bold font-size-content-text-strong">
                            Vacancy
                        </span>

                        <span class="text-muted font-weight-bold font-size-content-text-strong mr-7 float-right">
                            Action
                        </span>
                    </div>
                </div> --}}

                {{-- <hr> --}}

                <div class="tab-content" id="myTabContent">
                    {{-- <div class="overlay overlay-block h-100 w-100 mt-20" id="recentLoading"> --}}
                    <div class="" id="recentLoading">

                        <div class="d-flex mb-4">
                            <div class="d-flex flex-column flex-root">
                                <div class="ssc-head-line w-50 mb-2"></div>
                                <div class="ssc-line w-30"></div>
                            </div>
                            <div class="ssc-head-line ml-auto w-20"></div>
                        </div>
                        <div class="ssc-hr mb-4"></div>
                        <div class="d-flex mb-4">
                            <div class="d-flex flex-column flex-root">
                                <div class="ssc-head-line w-50 mb-2"></div>
                                <div class="ssc-line w-30"></div>
                            </div>
                            <div class="ssc-head-line ml-auto w-20"></div>
                        </div>
                        <div class="ssc-hr mb-4"></div>
                        <div class="d-flex mb-4">
                            <div class="d-flex flex-column flex-root">
                                <div class="ssc-head-line w-50 mb-2"></div>
                                <div class="ssc-line w-30"></div>
                            </div>
                            <div class="ssc-head-line ml-auto w-20"></div>
                        </div>
                        <div class="ssc-hr mb-4"></div>
                        <div class="d-flex mb-4">
                            <div class="d-flex flex-column flex-root">
                                <div class="ssc-head-line w-50 mb-2"></div>
                                <div class="ssc-line w-30"></div>
                            </div>
                            <div class="ssc-head-line ml-auto w-20"></div>
                        </div>
                        <div class="ssc-hr mb-4"></div>

                        {{-- <div class="overlay-wrapper">
                        </div>
                        <div class="overlay-layer bg-transparent">
                            <div class="spinner spinner-track spinner-primary spinner-center"></div>
                        </div> --}}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- modal detail interview --}}
@include('pages.components.global._reschedule')
