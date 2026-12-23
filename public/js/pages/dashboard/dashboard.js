"use strict";

$(document).ready(function() {
    dashboard();
    interview();
    buttonDate();
})

async function dashboard() {
    $.ajax({
        url: url_api_mika + "/dashboard",
        type: "POST",
        beforeSend: function(xhr) { xhr.setRequestHeader("Authorization", "Bearer " + token) },
        success: function(response) {
            // talent
            let totalTalent = 0;
            let listTalent = [];

            $.each(response.data.talent, function(key, value) {
                let total = value.total || 0;
                totalTalent += parseInt(total);

                listTalent.push(`
                    <div class="col-12 col-sm-6 talent-pool-item cursor-pointer text-hover-primary `+ ((key > 1) ? 'mt-4' : '') +` py-6 px-5 overflow-hidden" onclick="switchPage('Add New Menu', '`+ url_media_lokal +`/candidate/management?dept=`+ encryptParameterURL(value.department_id) +`')">
                        <span class="font-size-paragraphs-h3 dept-desc w-100 text-elipsis">` + value.department_desc + `</span>
                        <iconify-icon class="icon-xxl text-color-main-text d-block mt-2 mb-10" icon="` + ((value.icon == "" || value.icon == null) ? 'bi:bank' : value.icon ) + `" ></iconify-icon>
                        <div class="d-flex flex-column">
                            <span class="flex-root text-color-main-text font-size-heading-2 m-0">` + total + `</span>
                            <span class="flex-root text-color-main-text font-size-heading-2 m-0">Talents</span>
                        </div>
                    </div>`
                );
            });

            // document.getElementById("talent").innerHTML = listTalent.join('');
            document.getElementById("totalTalent").innerHTML = totalTalent;
            $("#talentLoading").hide();

            // source
            let srcSource, nameSource;
            let totalJobseeker = 0;
            let listSource = [];

            $("#firstSource").show();
            $.each(response.data.source, function(key, value) {
                listSource.push(`
                    <div class="d-flex align-items-center mb-5">
                        <div class="d-flex flex-column flex-grow-1">
                            <span class="text-color-main-text font-weight-bold font-size-content-text-strong">` + value.apply_from + `</span>
                        </div>
                        <span class="text-color-primary-blue-500 font-size-content-text-strong">` + value.total + ` Candidates</span>
                    </div>
                    <hr class="mb-5">
                `);
            });
            // listSource.unshift(`
            //     <div class="d-flex align-items-center mb-5">
            //         <div class="mr-5 img-channels-wrapper">
            //             <img src="` + url_media_lokal + `/media/logo-jobseeker.png" class="align-self-start m-auto w-100" title="" />
            //         </div>
            //         <div class="d-flex flex-column flex-grow-1">
            //             <span class="text-color-main-text font-weight-bold font-size-content-text-strong">Jobseeker</span>
            //         </div>
            //         <span class="text-color-primary-blue-500 font-size-content-text-strong">` + totalJobseeker + ` Candidates</span>
            //     </div>
            //     <hr class="mb-5">
            // `);

            document.getElementById("source").innerHTML = listSource.join('');
            $("#sourceLoading").hide();

            // recent
            let listRecent = [];
            let listItemRecent = [];

            $.each(response.data.recent, function(key, value) {
                let active          = key == 0 ? 'active' : '';
                let activeItem      = key == 0 ? 'active show' : '';
                let ariaSelected    = key == 0 ? 'true' : 'false';

                listRecent.push(`
                    <li class="nav-item flex-root mr-2 w-0" role="presentation" style="min-width: 4rem !important;">
                        <button class="nav-link d-flex flex-column text-color-miscellanous text-hover-primary cursor-pointer w-100 overflow-hidden ` + active + ` " id="home-tab" data-toggle="tab" data-target="#vac-` + key + `" type="button" role="tab" aria-controls="` + value.department_desc + `" aria-selected="` + ariaSelected + `">
                            <div class="border-radius-8 text-center w-100">
                                <div class="d-flex flex-column align-items-center py-5 overflow-hidden">
                                    <iconify-icon class="align-self-center icon-xxl d-block" icon="` + ((value.icon == "" || value.icon == null) ? 'bi:bank' : value.icon ) + `"></iconify-icon>
                                    <br>
                                    <span class="dept-desc font-weight-bold font-size-0-94-rem text-elipsis" title="` + value.department_desc + `">` + value.department_desc + `</span>
                                </div>
                            </div>
                        </button>
                    </li>
                `);

                let listVac = [];

                if (value.vacancy.length > 0) {
                    $.each(value.vacancy, function(k, v) {
                        listVac.push(`
                            <div class="d-flex align-items-center m-0 pl-2 py-4 border-radius-8 talent-list">
                                <div class="d-flex flex-column flex-grow-1">
                                    <span class="text-color-main-text font-weight-bolder font-size-heading-4 mb-1">` + v.vacancy_name + `</span>
                                    <span class="text-primary font-weight-bold font-size-paragraphs-caption">` + v.total_apply + ` Applicants</span>
                                </div>
                                <button class="btn btn-primary btn-pill font-size-content-label-medium text-nowrap justify-content-between mr-3" onclick="switchPage('Add New Menu', '` + url_media_lokal + `/candidate/management/vacancy/detail?id=` + encryptParameterURL(v.vacancy_id) + `')">
                                    View
                                    <i class='fa fa-search ml-2 icon-md'></i>
                                </button>
                            </div>
                            <hr class="my-2">
                        `);
                    })
                } else listVac.push(`No vacancy`);
                listItemRecent.push(`<div class="tab-pane overflow-auto pr-1 h-300px fade ` + activeItem + `" id="vac-` + key + `" role="tabpanel" aria-labelledby="dept-` + key + `-tab">` + listVac.join('') + `</div>`);
            });

            $("#myTab").hide().html(listRecent.join('')).show();
            document.getElementById("myTabContent").innerHTML = listItemRecent.join('');
            $("#recentLoading").hide();
        },
    })
}

async function buttonDate() {
    $("#listDate").on('click', '.schedule-date-wrapper',function() {
        $("#listDate .active").removeClass("active")
        $(this).addClass(" active")
    })
}

async function interview() {
    var date = new Date().toJSON().slice(0, 10).replace(/-/g, '-')

    showLoadingCalendar();
    $.ajax({
        url: url_api + "/interview/schedule?page=1",
        type: "POST",
        dataType: "json",
        data: { interview_date: date, limit: 15 },
        beforeSend: function(xhr) { xhr.setRequestHeader("Authorization", "Bearer " + token) },
        success: function(response) {
            $("#interviewLoading").hide();

            if (response.data.data.length > 0)
                $.each(response.data.data, function (key, value) {
                    replaceSchedule(value)
                })
            else
                document.getElementById("interview").innerHTML = "<b class='d-block'><center>No Interview Schedule Today</center></b>";
        },
    })
}

function getDate(d) {
    var date = d.getAttribute('data-date')

    showLoadingCalendar();
    $.ajax({
        url: url_api + "/interview/schedule?page=1",
        type: "POST",
        dataType: "json",
        data: { interview_date: date, limit: 15 },
        beforeSend: function(xhr) { xhr.setRequestHeader("Authorization", "Bearer " + token) },
        success: function(response) {
            if (response.data.data.length > 0) {
                $.each(response.data.data, function (key, value) {
                    replaceSchedule(value);
                })
            } else {
                document.getElementById("interview").innerHTML = "<b class='d-block'><center>No Interview Schedule</center></b>";
            }

            $("#interviewLoading").hide();
        },
        error: function(xhr) {
            errorSwal();
        }
    })
}

function replaceSchedule(value) {
    let time                = value.start_time.slice(0, -3).replace(':', '.')+' - '+value.end_time.slice(0, -3).replace(':', '.');
    let iid                 = value.interview_id;
    let cid                 = value.candidate_id;
    let candidate           = value.full_name;
    let pic                 = value.pic;
    let flow_id             = value.flow_id;
    let flow_desc           = value.flow_desc;
    let guest               = $.grep(pic, function(value) { return value != candidate });

	//default color for calendar element - Default call function genRanHex(6)
	let elementColor = "6cb5ff";

    let listDataInterview   =
        `<div class="d-flex align-items-center border-radius-8 mb-3 p-2 interview-schedule-dashboard">
            <span class="bullet bullet-bar align-self-stretch schedule-bullet mr-4" style="background-color: #` + elementColor + `"></span>
            <div class="d-flex flex-column flex-grow-1 overflow-hidden">
                <span class="text-color-main-text font-weight-bold font-size-paragraphs-text mb-1"><b>` + time + `</b></span>
                <span class="text-color-main-text font-weight-bold font-size-paragraphs-text text-elipsis pb-0">`+ value.vacancy_name +` - ` + value.title + `</span>
                <span class="text-color-miscellanous font-size-content-caption pic text-elipsis">Lead by ` + guest + `</span>
            </div>
            <a href="#" class="btn btn-primary btn-pill font-size-content-label-medium d-flex align-items-center" onclick="getInterview('` + iid + `', '` + cid + `', '`+ flow_id +`', '`+ flow_desc +`')">Detail <i class='ml-4 fa fa-search'></i></a>
        </div>`;

    document.getElementById("interview").innerHTML += listDataInterview;
}

function showLoadingCalendar() {
    $("#interviewLoading").show();
    document.getElementById("interview").innerHTML = "";
}

function refreshData() {
    getDate($('.schedule-date-wrapper.active'));
}
