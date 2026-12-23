<div class="row">
    <div class="col-12 text-center mb-5">
        <h1 class="text-color-main-text font-size-heading-1 pb-2">Candidate Application Form</h1>
        <span class="text-color-main-text font-size-heading-4 d-inline-block w-40">Our company requires you to fill out your information inorder to complete the hiring process</span>
    </div>
    
    {{-- Loading --}}
    <div class="col-12 mb-3" id="loading-caf" style="height: 55vh;">
        <div class="d-flex align-item-center justify-content-center w-100 h-100">
            <div class="spinner spinner-track spinner-primary spinner-center"></div>
        </div>
    </div>
   
    {{-- Candidate Application Form --}}
    <div class="col-12 mb-3" id="caf" style="display: none">
        <div class="bg-white border border-radius-8">
            <div class="nav flex-column" id="myTab">
                <ul class="nav nav-tabs" id="tab-2" onclick="$('#tab-1').prependTo('#myTab')" role="tablist">
                    {{-- Tab Employment History --}}
                    <li class="nav-item d-flex flex-root w-20 bg-light m-0">
                        <a class="nav-link flex-root" id="employment-history-tab" href="#">
                            <div>
                                <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto">6</span>
                            </div>
                            <div>
                                <span class="text-color-secondary-blue-600 font-size-content-caption-strong">Employment History</span>
                            </div>
                        </a>
                    </li>
    
                    {{-- Tab English Test --}}
                    <li class="nav-item d-flex flex-root w-20 bg-light m-0">
                        <a class="nav-link flex-root" id="english-test-tab" href="#">
                            <div>
                                <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto">7</span>
                            </div>
                            <div>
                                <span class="text-color-secondary-blue-600 font-size-content-caption-strong">English Test</span>
                            </div>
                        </a>
                    </li>
    
                    {{-- Tab Vacancy Details --}}
                    <li class="nav-item d-flex flex-root w-20 bg-light m-0">
                        <a class="nav-link flex-root" id="vacancy-details-tab" href="#">
                            <div>
                                <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto">8</span>
                            </div>
                            <div>
                                <span class="text-color-secondary-blue-600 font-size-content-caption-strong">Vacancy Details</span>
                            </div>
                        </a>
                    </li>
    
                    {{-- Tab Social & Other Activities --}}
                    <li class="nav-item d-flex flex-root w-20 bg-light m-0">
                        <a class="nav-link flex-root" id="social-other-activities-tab" href="#">
                            <div>
                                <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto">9</span>
                            </div>
                            <div>
                                <span class="text-color-secondary-blue-600 font-size-content-caption-strong">Social & Other Activities</span>
                            </div>
                        </a>
                    </li>
    
                    {{-- Tab References --}}
                    <li class="nav-item d-flex flex-root w-20 bg-light m-0">
                        <a class="nav-link flex-root" id="references-tab" href="#">
                            <div>
                                <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto">10</span>
                            </div>
                            <div>
                                <span class="text-color-secondary-blue-600 font-size-content-caption-strong">References</span>
                            </div>
                        </a>
                    </li>
                </ul>
                <ul class="nav nav-tabs" id="tab-1" onclick="$('#tab-2').prependTo('#myTab')" role="tablist">
                    {{-- Tab Personal Details --}}
                    <li class="nav-item d-flex flex-root w-20 bg-light m-0">
                        <a class="nav-link flex-root active" id="personal-details-tab" href="#">
                            <div>
                                <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto active">1</span>
                            </div>
                            <div>
                                <span class="text-color-secondary-blue-600 font-size-content-caption-strong">Personal Details</span>
                            </div>
                        </a>
                    </li>
    
                    {{-- Tab Family Details --}}
                    <li class="nav-item d-flex flex-root w-20 bg-light m-0">
                        <a class="nav-link flex-root" id="family-details-tab" href="#">
                            <div>
                                <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto">2</span>
                            </div>
                            <div>
                                <span class="text-color-secondary-blue-600 font-size-content-caption-strong">Family Details</span>
                            </div>
                        </a>
                    </li>
    
                    {{-- Tab Education Background --}}
                    <li class="nav-item d-flex flex-root w-20 bg-light m-0">
                        <a class="nav-link flex-root" id="education-background-tab" href="#">
                            <div>
                                <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto">3</span>
                            </div>
                            <div>
                                <span class="text-color-secondary-blue-600 font-size-content-caption-strong">Education Background</span>
                            </div>
                        </a>
                    </li>
    
                    {{-- Tab Training / Courses --}}
                    <li class="nav-item d-flex flex-root w-20 bg-light m-0">
                        <a class="nav-link flex-root" id="training-courses-tab" href="#">
                            <div>
                                <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto">4</span>
                            </div>
                            <div>
                                <span class="text-color-secondary-blue-600 font-size-content-caption-strong">Training / Courses</span>
                            </div>
                        </a>
                    </li>
    
                    {{-- Tab Skills --}}
                    <li class="nav-item d-flex flex-root w-20 bg-light m-0">
                        <a class="nav-link flex-root" id="skills-tab" href="#">
                            <div>
                                <span class="label label-tab font-size-content-text-strong border-radius-8 py-5 px-8 mr-3 mt-auto">5</span>
                            </div>
                            <div>
                                <span class="text-color-secondary-blue-600 font-size-content-caption-strong">Skills</span>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        
            <div class="tab-content m-0 p-8 w-100" id="myTabContent">
                {{-- Content Tab Personal Details --}}
                @include('pages.candidate.caf._personal-details-tab')
                
                {{-- Content Tab Family Details --}}
                @include('pages.candidate.caf._family-details-tab')

                {{-- Content Tab Education Background --}}
                @include('pages.candidate.caf._education-background-tab')

                {{-- Content Tab Training / Courses --}}
                @include('pages.candidate.caf._training-courses-tab')

                {{-- Content Tab Skills --}}
                @include('pages.candidate.caf._skills-tab')

                {{-- Content Tab Employment History --}}
                @include('pages.candidate.caf._employment-history-tab')

                {{-- Content Tab English Test --}}
                @include('pages.candidate.caf._english-test-tab')

                {{-- Content Tab Vacancy-Details --}}
                @include('pages.candidate.caf._vacancy-details-tab')

                {{-- Content Tab Social and Other Activities --}}
                @include('pages.candidate.caf._social-other-activities-tab')

                {{-- Content Tab References --}}
                @include('pages.candidate.caf._references-tab')
            </div>
        </div>
    </div>

    {{-- Thank You --}}
    <div class="col-12 mb-3" id="caf-submitted" style="display: none">
        <div class="bg-white border border-radius-8 py-20">
            <div class="d-flex flex-column align-items-center gap-8 w-100 h-100">
                <h2>Thank You!</h2>
                <h5>Candidate Application Form is successfully submitted</h5>
            </div>
        </div>
    </div>
    
</div>

{{-- Modal Sign --}}
@include('pages.candidate.caf._sign')