{{-- Header --}}
<div class="d-flex flex-column mt-5 mb-8 mx-8 p-0">
    <span class="text-color-main-text font-size-content-text-strong mb-5">Notification</span>

    <div class="notif-wrapper d-flex flex-row border border-primary-blue-500 m-0 p-0 w-auto">
        <div class="notif notif-active notif-shadow-right cursor-pointer font-size-content-label-medium m-0 py-2 px-5 w-auto" data-type="applicants" onclick="notifActive('applicants')">Applicants</div>
        <div class="notif notif-shadow-center cursor-pointer font-size-content-label-medium m-0 py-2 px-5 w-auto" data-type="vacancies" onclick="notifActive('vacancies')">Vacancies</div>
        <div class="notif notif-shadow-left cursor-pointer font-size-content-label-medium m-0 py-2 px-5 w-auto" data-type="fptk" onclick="notifActive('fptk')">Job Req</div>
    </div>
</div>

{{-- <div id="loading-notif" class="text-center w-100 mt-0 mb-5 mx-auto py-10"> --}}
<div id="loading-notif" class="w-100 my-0 mx-auto pb-4">

    <div class="row border-radius-8 mt-0 mb-4 mx-0 py-2 px-4">
        <div class="col-2 d-flex align-self-center m-0 p-0">
            <div class="ssc-square border-radius-8" style="width:40px;height:40px;"></div>
        </div>

        <div class="col-10 d-flex flex-column m-0 p-0">
            <div class="ssc-line w-50 mb-2"></div>
            <div class="ssc-line w-100 mb-2"></div>
            <div class="ssc-line w-100 mb-2"></div>
        </div>
    </div>
    <div class="row border-radius-8 mt-0 mb-4 mx-0 py-2 px-4">
        <div class="col-2 d-flex align-self-center m-0 p-0">
            <div class="ssc-square border-radius-8" style="width:40px;height:40px;"></div>
        </div>

        <div class="col-10 d-flex flex-column m-0 p-0">
            <div class="ssc-line w-50 mb-2"></div>
            <div class="ssc-line w-100 mb-2"></div>
            <div class="ssc-line w-100 mb-2"></div>
        </div>
    </div>
    <div class="row border-radius-8 mt-0 mb-4 mx-0 py-2 px-4">
        <div class="col-2 d-flex align-self-center m-0 p-0">
            <div class="ssc-square border-radius-8" style="width:40px;height:40px;"></div>
        </div>

        <div class="col-10 d-flex flex-column m-0 p-0">
            <div class="ssc-line w-50 mb-2"></div>
            <div class="ssc-line w-100 mb-2"></div>
            <div class="ssc-line w-100 mb-2"></div>
        </div>
    </div>
    <div class="row border-radius-8 my-0 mx-0 py-2 px-4">
        <div class="col-2 d-flex align-self-center m-0 p-0">
            <div class="ssc-square border-radius-8" style="width:40px;height:40px;"></div>
        </div>

        <div class="col-10 d-flex flex-column m-0 p-0">
            <div class="ssc-line w-50 mb-2"></div>
            <div class="ssc-line w-100 mb-2"></div>
            <div class="ssc-line w-100 mb-2"></div>
        </div>
    </div>

    {{-- <div class="spinner spinner-track spinner-primary spinner-center"></div> --}}
</div>

<div id="no-data-notif" class="text-center w-100 mt-0 mb-5 mx-auto py-10">
    <span class="text-color-main-text font-size-content-caption">You currently have no <span id="no-data-notif-type"></span> notifications</span>
</div>

<div class="notif-content-wrapper overflow-y-auto mt-0 mb-5 ml-4 mr-2 p-0">
    <div class="notif-content pr-2"></div>

    <div class="d-flex flex-column align-items-center w-100">
        <div id="loading-notif-more" class="spinner spinner-primary my-4 mr-4" style="display: none;"></div>
        <button type="button" class="btn btn-link text-color-primary-blue-500 font-size-content-caption m-0 p-0" id="btn-notif" data-type="applicants" data-page="1" style="display: none">View more</button>
    </div>
</div>

