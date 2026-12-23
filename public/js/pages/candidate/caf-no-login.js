"use strict";

var param_ep, param_ci;
var arrows = {
    leftArrow: '<i class="la la-angle-left"></i>',
    rightArrow: '<i class="la la-angle-right"></i>'
}
var active_tab = [];
var master_data = [];
var personalDetails, 
    familyDetails, 
    educationBackground, 
    trainingCourses,
    skills, 
    employmentHistory, 
    englishTest, 
    vacancyDetails, 
    socialOtherActivities, 
    references,
    sign = false;
var personalDetailsReady, 
    familyDetailsReady, 
    educationBackgroundReady, 
    trainingCoursesReady,
    skillsReady, 
    employmentHistoryReady, 
    englishTestReady, 
    vacancyDetailsReady, 
    socialOtherActivitiesReady, 
    referencesReady = false;
var getMaster = function(param_ep, param_ci) {
    $.ajax({
        url: url_api + "/caf/all-master",
        type: "POST",
        data: { employer_id: param_ep },
        success: function(response) {
            master_data = response.data;

            var intervalDetails = setInterval(() => {
                // check JS file ready
                if (personalDetails 
                    && familyDetails 
                    && educationBackground 
                    && trainingCourses 
                    && skills 
                    && employmentHistory 
                    && englishTest 
                    && vacancyDetails 
                    && socialOtherActivities 
                    && references
                    && sign) {
                        clearInterval(intervalDetails);
                        afterMasterLoaded(param_ep, param_ci);
                    }
            }, 250);
        }
    });
};
var getCandidateDetails = function(param_ep, param_ci) {
    $.ajax({
        url: url_api + "/caf/detail",
        type: "POST",
        data: { 
            employer_id: param_ep,
            candidate_id: param_ci,
        },
        success: function(response) {
            let data = response.data;
            let family = data.family || [];
            let education = data.education || [];
            let course = data.course || [];
            let language = data.language || [];
            let skill = data.skill || [];
            let experience = data.experience || [];
            let english_test = data.english_test;
            let activity_spare_time = data.activity_spare_time || '';
            let media_or_book = data.media_or_book || '';
            let organization = data.organization || [];
            let reference = data.reference || [];

            // Personal Details
            let interval_pd = setInterval(() => {
                if (personalDetailsReady) {
                    clearInterval(interval_pd);
                    
                    getPersonalDetails(data);
                }
            }, 100);
            
            // Family Details
            let interval_fd = setInterval(() => {
                if (familyDetailsReady) {
                    clearInterval(interval_fd);
                    
                    getFamilyDetails(family);
                }
            }, 100);
            
            // Education Background
            let interval_eb = setInterval(() => {
                if (educationBackgroundReady) {
                    clearInterval(interval_eb);
                    
                    getEducationBackground(education);
                }
            }, 100);
            
            // Training & Courses
            let interval_tc = setInterval(() => {
                if (trainingCoursesReady) {
                    clearInterval(interval_tc);
                    
                    getTrainingCourses(course);
                }
            }, 100);
            
            // Skills
            let interval_s = setInterval(() => {
                if (skillsReady) {
                    clearInterval(interval_s);
                    
                    getSkills(language, skill);
                }
            }, 100);
            
            // Employment History
            let interval_eh = setInterval(() => {
                if (employmentHistoryReady) {
                    clearInterval(interval_eh);
                    
                    getEmploymentHistory(experience);
                }
            }, 100);
            
            // English Test
            let interval_et = setInterval(() => {
                if (englishTestReady) {
                    clearInterval(interval_et);
                    
                    getEnglishTest(english_test);
                }
            }, 100);
            
            // Vacancy Details
            let interval_vd = setInterval(() => {
                if (vacancyDetailsReady) {
                    clearInterval(interval_vd);
                    
                    getVacancyDetails(data);
                }
            }, 100);
            
            // Social & Other Activities
            let interval_soa = setInterval(() => {
                if (socialOtherActivitiesReady) {
                    clearInterval(interval_soa);
                    
                    getSocialOtherActivities(activity_spare_time, media_or_book, organization);
                }
            }, 100);
            
            // References
            let interval_r = setInterval(() => {
                if (referencesReady) {
                    clearInterval(interval_r);
                    
                    getReferences(reference);
                }
            }, 100);
        }
    });
}

$(document).ready(function() {
    if (!checkParams(['ep','ci'])) window.location.href = "/";
    else {
        param_ep = GetURLParameter('ep');
        param_ci = GetURLParameter('ci');

        tabSwitcher(
            [
                "personal-details-tab", 
                "family-details-tab", 
                "education-background-tab", 
                "training-courses-tab", 
                "skills-tab", 
                "employment-history-tab", 
                "english-test-tab", 
                "vacancy-details-tab", 
                "social-other-activities-tab", 
                "references-tab"
            ], 
            "all true"
        );

        getMaster(param_ep, param_ci);
    }
})

// Funcs after Master Successfully Loaded
function afterMasterLoaded(param_ep, param_ci) {
    // form
    formPersonalDetails();
    formFamilyDetails();
    formEducationBackground();
    formTrainingCourses();
    formSkills();
    formEmploymentHistory();
    formEnglishTest();
    formVacancyDetails();
    formSocialOtherActivities();
    formReferences();
    formSign();
    
    getCandidateDetails(param_ep, param_ci);

    formatCurrency();

    // Disable Autocomplete
    $(document).find('input[type=text]').attr('autocomplete', 'nope');

    $('#loading-caf').hide();
    $('#caf').fadeIn(250);
}

// replace value select2
function getSelectbyDataText(el, text = null) {
    if (text == null) text = $(el).data('text');

    let val = $(el).find("option").filter(function() {
        return $(this).text() == text;
    }).val();

    return val;
}
function getSelectbyDataValue(el) {
    let value = $(el).data('value');

    return value;
}
function getSelectbyDataId(el) {
    let id = $(el).data('id');

    return id;
}