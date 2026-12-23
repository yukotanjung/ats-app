"use strict";

var fc          = $(".filter-container");
var fcw         = $(".filter-container-wrapper");
var vt          = 'list-view';
// var tmp_explore = [];

$(document).ready(function() {
    pageTools(url_media_lokal, [
        [url_media_lokal, 'Dashboard'],
        ['#', 'Candidate'],
        ['#', 'Candidate Explore'],
    ]);

    exploreAge();
    exploreTools();
    formatCurrency();
    moveParamToForm();
});

function getMaster(id_education, id_job_function, id_city) {
    $.ajax({
        url: url_api + "/master/all-master-dynamic",
        type: "POST",
        data: { 
            educ: '1',
            job_function: '1',
            city: '1',
        },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            id_education = id_education.split(',');
            $.each(response.data.educ, function(key, value) {
                $('#educ_id').append(`<option ` + ((id_education == value.educ_id) ? 'selected' : '') + ` value="` + value.educ_id + `">` + value.educ_desc_en + `</option>`);
            });

            id_job_function = id_job_function.split(',');
            $.each(response.data.job_function, function(key, value) {
                let selected = "";

                $.each(id_job_function, function(keys, values) {
                    if (values == value.job_func_id) 
                        selected = 'selected';
                });

                $('#job_func_id').append(`<option ` + selected + ` value="` + value.job_func_id + `">` + value.job_func_desc + `</option>`);
            });

            id_city = id_city.split(',');
            $.each(response.data.city, function(key, value) {
                if (value.city_id !== 0) {
                    var selected = "";

                    $.each(id_city, function(keys, values) {
                        if (values == value.city_id) 
                            selected = 'selected';
                    });

                    $('#city_id').append(`<option ` + selected + ` value="` + value.city_id + `">` + value.city_name + `</option>`);
                }
            });

            search(true);
        },
    });
};

// age slider
function exploreAge() {
    var slider = document.getElementById('explore_age');

    noUiSlider.create(slider, {
        start: [17, 80],
        step: 1,
        connect: true,
        direction: 'ltr',
        range: {
            'min': 17,
            'max': 80
        },
        format: {
            to: (v) => v | 0,
            from: (v) => v | 0
        }
    });

    // init slider input
    var sliderInput0 = document.getElementById('min_age');
    var sliderInput1 = document.getElementById('max_age');
    var sliderInputs = [sliderInput0, sliderInput1];

    var sliderLabel0 = document.getElementById('min_age_text');
    var sliderLabel1 = document.getElementById('max_age_text');
    var sliderLabels = [sliderLabel0, sliderLabel1];

    slider.noUiSlider.on('update', function(values, handle) {
        sliderInputs[handle].value = values[handle];
        sliderLabels[handle].innerHTML = values[handle];
    });
};

// tools
function exploreTools() {
    // select2
    var Utils = $.fn.select2.amd.require('select2/utils');
    var Dropdown = $.fn.select2.amd.require('select2/dropdown');
    var DropdownSearch = $.fn.select2.amd.require('select2/dropdown/search');
    var CloseOnSelect = $.fn.select2.amd.require('select2/dropdown/closeOnSelect');
    var AttachBody = $.fn.select2.amd.require('select2/dropdown/attachBody');

    var dropdownAdapter = Utils.Decorate(Utils.Decorate(Utils.Decorate(Dropdown, DropdownSearch), CloseOnSelect), AttachBody);

    $('#show_by').select2({ width: '100%' });
    $('#explore-search .select2').select2({
        width: '100%',
        allowClear: true,
    });
    $('#explore-search .select2-multiple').select2({
        width: '100%',
        multiple: true,
        dropdownAdapter: dropdownAdapter,
        minimumResultsForSearch: 0,
        placeholder: function(){
            $(this).data('placeholder');
        }
    }).on('#explore-search .select2-multiple select2:opening select2:closing', function (event) {
        var searchfield = $(this).parent().find('.select2-search__field');
        searchfield.prop('disabled', true);
    });

    // hide filter
    $('body').off('click').on('click', function(e) {
        if (fcw.is(e.target) && fc.css('right') == '0px')
            hideFilter();
    });

    // button reset filter
    $('#explore-search').on('reset', function() {
        resetFilter();
    });

    // button apply filter
    $('#explore-search').on('submit', function(e) {
        e.preventDefault();
        search();
    });

    // dropdown filter
    $("#show_by").change(function(e) {
        e.preventDefault();
        resetFilterAuto();
        search();
    })

    // gender on change
    $("#explore-search [name=tmp_gender]").on('click, change', function() {
        let gender = '';

        if ( $('#gender_male').is(':checked') && !$('#gender_female').is(':checked'))
            gender = 'Male';
        else if ( !$('#gender_male').is(':checked') && $('#gender_female').is(':checked') )
            gender = 'Female';

        $('#explore-search input[name=gender]').val(gender);
    })
}

// move parameters from URL to Filter Form
function moveParamToForm() {
    // from param to form - set Education
    var educ = decryptParameterURL(GetURLParameter('educ'));
    if (educ == undefined || educ == '') educ = ''

    // from param to form - set Experience
    var exp = GetURLParameter('exp');
    if (exp != undefined && exp != '') $("input[name='min_exp']").val(exp).trigger('change');

    // from param to form - set Gender
    var gender = GetURLParameter('gender');
    if (gender != undefined && gender == 'Male') $("#gender_male").prop("checked", true).trigger('change');
    else if (gender != undefined && gender == 'Female') $("#gender_female").prop("checked", true).trigger('change');

    // from param to form - set Age Range (min)
    var age_min = GetURLParameter('age_min');
    if (age_min != undefined && age_min != '') {
        $("#min_age").val(age_min);
        $("#min_age_text").html(age_min);
        document.getElementById('explore_age').noUiSlider.set([$("#min_age").val(), $("#max_age").val()]);
    }

    // from param to form - set Education (max)
    var age_max = GetURLParameter('age_max');
    if (age_max != undefined && age_max != '') {
        $("#max_age").val(age_max);
        $("#max_age_text").html(age_max);
        document.getElementById('explore_age').noUiSlider.set([$("#min_age").val(), $("#max_age").val()]);
    }

    // from param to form - set Work Location
    var loc = decryptParameterURL(GetURLParameter('loc'));
    if (loc == undefined || loc == '') loc = ''

    // from param to form - set Job Function
    var job_func = decryptParameterURL(GetURLParameter('job_func'));
    if (job_func == undefined || job_func == '') job_func = ''

    // from param to form - set Religion
    var religion_id = decryptParameterURL(GetURLParameter('religion_id'));
    if (religion_id != undefined && religion_id != '') $('#explore-search [name=religion_id]').val(religion_id).trigger('change');

    // from param to form - set Marital Status
    var marital_status_id = decryptParameterURL(GetURLParameter('marital_status_id'));
    if (marital_status_id != undefined && marital_status_id != '') $('#explore-search [name=marital_status_id]').val(marital_status_id).trigger('change');

    // from param to form - set Range Salary (min)
    var min_salary = GetURLParameter('min_salary');
    if (min_salary != undefined && min_salary != '') $('#explore-search [name=min_salary]').val(min_salary).trigger('change');

    // from param to form - set Marital Status (max)
    var max_salary = GetURLParameter('max_salary');
    if (max_salary != undefined && max_salary != '') $('#explore-search [name=max_salary]').val(max_salary).trigger('change');

    // from param to form - set Keyword
    var keyword = decryptParameterURL(GetURLParameter('keyword'));
    if (keyword != undefined && keyword != '') $("input[name='keyword']").val(keyword).trigger('change');

    getMaster(educ, loc, job_func)
}

// push state url on search
function changeurl(url) {
    var new_url = '/' + url;
    window.history.pushState('data', new_url);
}

// search candidate
function search(is_from_another_page = false) {
    showLoadingExplore();

    if (!is_from_another_page){
        var keyword             = $('#explore-search [name=keyword]').val();
        var educ                = encryptParameterURL($('#explore-search [name=educ_id]').val());
        var exp                 = $('#explore-search [name=min_exp]').val();
        var age_min             = $('#explore-search [name=min_age]').val();
        var age_max             = $('#explore-search [name=max_age]').val();
        var loc                 = encryptParameterURL(($('#explore-search [name="city_id[]"]').val()).join(','));
        var job_func            = encryptParameterURL(($('#explore-search [name="job_func_id[]"]').val()).join(','));
        var gender              = $('#explore-search [name=gender]').val();
        var religion_id         = encryptParameterURL($('#explore-search [name=religion_id]').val());
        var marital_status_id   = encryptParameterURL($('#explore-search [name=marital_status_id]').val());
        var min_salary          = $('#explore-search [name=min_salary]').val().replace(/[^0-9.]/g, '');
        var max_salary          = $('#explore-search [name=max_salary]').val().replace(/[^0-9.]/g, '');
        var page                = $('#page').val();

        changeurl(`candidate/explore?keyword=` + keyword
            + `&loc=` +  loc
            + `&job_func=` +  job_func
            + `&educ=` +  educ
            + `&exp=` + exp
            + `&gender=` + gender
            + `&age_min=` + age_min
            + `&age_max=` + age_max
            + `&religion_id=` + religion_id
            + `&marital_status_id=` + marital_status_id
            + `&min_salary=` + min_salary
            + `&max_salary=` + max_salary);
    } else {
        var page = '1';
    }

    var formData = $("#explore-search").serializeArray();
    formData.push({
        name: 'show_by',
        value: $('#show_by').val()
    });
    formData.forEach(element => {
        if (element.name == 'min_salary' && element.value != '' && min_salary != undefined) {
            element.value = min_salary.replaceAll(',','');
        } else if (element.name == 'max_salary' && element.value != '' && max_salary != undefined) {
            element.value = max_salary.replaceAll(',','');
        }
    });

    $.ajax({
        type: 'POST',
        url: url_api + '/candidate/search?page=' + page,
        data: formData,
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            if (response.data.data.length == 0) {
                noDataExplore();
            } else {
                getDataExplore(response);
                hideLoadingExplore();
            }

            hideFilter();
        }
    });
}

// search more candidate
function searchMore() {
    var page   = parseInt($('#page').val()) + 1;
    var gender = '';

    $('#btn-explore-more').addClass('spinner spinner-track spinner-primary spinner-right').attr('disabled', true);

    if ($('#gender_male').is(':checked') && $('#gender_female').is(':checked')) gender = '';
    else if ($('#gender_male').is(':checked')) gender = 'Male';
    else if ($('#gender_female').is(':checked')) gender = 'Female';

    var formData = $("#explore-search").serializeArray();
    formData.push({ name: 'gender', value: gender });
    formData.push({ name: 'show_by', value: $('#show_by').val() });
    formData.forEach(element => {
        if (element.name == 'min_salary' && element.value != '' && min_salary != undefined) {
            element.value = min_salary.replaceAll(',','');
        } else if (element.name == 'max_salary' && element.value != '' && max_salary != undefined) {
            element.value = max_salary.replaceAll(',','');
        }
    });

    $.ajax({
        type: 'POST',
        url: url_api + '/candidate/search?page=' + page,
        data: formData,
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            if (response.data.data.length > 0) {
                $('#page').val(page);
                $('#btn-explore-more').removeClass('spinner spinner-track spinner-primary spinner-right').attr('disabled', false);

                getDataExplore(response);
            } else {
                $('#btn-explore-more').html('All data is already loaded').removeClass('spinner spinner-track spinner-primary spinner-right').attr('disabled', true);
            }

            hideFilter();
        }
    });
}

// generate list/card
function getDataExplore(response) {
    var html = [];
    $.each(response.data.data, function(key, val) {
        let data         = btoa(unescape(encodeURIComponent(JSON.stringify(val))));
        let icon_wrapper = `<a class="btn btn-icon btn-circle bg-primary-blue-100 mr-2 mb-2" style="background:none !important;cursor: revert;">`;
        let website      = icon_wrapper + `<img loading="lazy" src="` + url_media_lokal + `/media/svg/social-icons/website-grey.svg"></a>`;
        let instagram    = icon_wrapper + `<img loading="lazy" src="` + url_media_lokal + `/media/svg/social-icons/instagram-grey.svg"></a>`;
        let facebook     = icon_wrapper + `<img loading="lazy" src="` + url_media_lokal + `/media/svg/social-icons/facebook-grey.svg"></a>`;
        let linkedin     = icon_wrapper + `<img loading="lazy" src="` + url_media_lokal + `/media/svg/social-icons/linkedin-grey.svg"></a>`;
        let twitter      = icon_wrapper + `<img loading="lazy" src="` + url_media_lokal + `/media/svg/social-icons/twitter-grey.svg"></a>`;

        if (val.pool == 1 && val.sosmed.length > 0) {
            $.each(val.sosmed, function(keys, value) {
                switch (value.provider_name.toLowerCase()) {
                    case 'website'  : website = `<a href="` + value.username + `" target="_blank" class="btn btn-icon btn-circle bg-primary-blue-100 mr-2 mb-2" style="background:none !important"><img loading="lazy" src="` + url_media_lokal + `/media/svg/social-icons/website.svg"></a>`; break;
                    case 'instagram': instagram = `<a href="https://www.instagram.com/` + value.username + `" target="_blank" class="btn btn-icon btn-circle btn-instagram mr-2 mb-2"> <i class="socicon-instagram icon-lg"></i> </a>`; break;
                    case 'facebook' : facebook = `<a href="https://www.facebook.com/` + value.username + `" target="_blank" class="btn btn-icon btn-circle btn-facebook mr-2 mb-2"> <i class="socicon-facebook icon-lg"></i> </a>`; break;
                    case 'linkedin' : linkedin = `<a href="https://www.linkedin.com/in/` + value.username + `" target="_blank" class="btn btn-icon btn-circle btn-linkedin mr-2 mb-2"> <i class="socicon-linkedin icon-lg"></i> </a>`; break;
                    case 'twitter'  : twitter = `<a href="https://www.twitter.com/` + value.username + `" target="_blank" class="btn btn-icon btn-circle btn-twitter mb-2"> <i class="socicon-twitter icon-lg"></i> </a>`; break;
                    default         :
                }
            });
        }

        let socmeds =  website + instagram + facebook + linkedin + twitter;
        let candidate_name = (val.pool == 1) 
            ? val.full_name
            : val.full_name + " *******";
        // let btnShortlist = (val.shortlist == 0)
        //     ? `<a onclick="modalShortlistCandidate('` + data + `')">
        //             <img loading="lazy" src="` + url_media_lokal + `/media/svg/shortlist-black.svg">
        //         </a>`
        //     : `<a onclick="modalShortlistCandidate('` + data + `')">
        //             <img loading="lazy" src="` + url_media_lokal + `/media/svg/shortlist-blue.svg">
        //         </a>`;

        let btnShortlist = `<a onclick="modalShortlistCandidate('` + data + `')">
                <img loading="lazy" src="` + url_media_lokal + `/media/svg/shortlist-black.svg">
            </a>`;

        let btnLike = (val.liked == 0)
            ? `<a onclick="likeCandidate(` + val.candidate_id + `)">
                    <img loading="lazy" src="` + url_media_lokal + `/media/svg/like-black.svg">
                </a>`
            : `<a onclick="unlikeCandidate(` + val.candidate_id + `)">
                    <img loading="lazy" src="` + url_media_lokal + `/media/svg/like-blue.svg">
                </a>`;

        let icon_gender = (val.gender == 'Male')
            ? `<svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M8.22209 1.0699C8.10643 1.0699 7.99552 1.02395 7.91374 0.942174C7.83196 0.860395 7.78601 0.749479 7.78601 0.633825C7.78601 0.518172 7.83196 0.407255 7.91374 0.325476C7.99552 0.243697 8.10643 0.197754 8.22209 0.197754H12.5828C12.6985 0.197754 12.8094 0.243697 12.8911 0.325476C12.9729 0.407255 13.0189 0.518172 13.0189 0.633825V4.99454C13.0189 5.11019 12.9729 5.22111 12.8911 5.30289C12.8094 5.38467 12.6985 5.43061 12.5828 5.43061C12.4671 5.43061 12.3562 5.38467 12.2744 5.30289C12.1927 5.22111 12.1467 5.11019 12.1467 4.99454V1.6865L8.54565 5.28758C9.25366 6.15378 9.60168 7.25897 9.51773 8.37456C9.43377 9.49015 8.92427 10.5308 8.09459 11.2813C7.26491 12.0318 6.17853 12.4347 5.06014 12.4067C3.94174 12.3787 2.87689 11.9219 2.08582 11.1308C1.29475 10.3397 0.83797 9.27488 0.809962 8.15649C0.781954 7.03809 1.18486 5.95171 1.93534 5.12204C2.68582 4.29236 3.72648 3.78285 4.84207 3.6989C5.95766 3.61494 7.06284 3.96296 7.92904 4.67097L11.5301 1.0699H8.22209ZM5.16959 4.55847C4.24436 4.55847 3.35703 4.92601 2.70279 5.58025C2.04856 6.23448 1.68101 7.12181 1.68101 8.04704C1.68101 8.97227 2.04856 9.8596 2.70279 10.5138C3.35703 11.1681 4.24436 11.5356 5.16959 11.5356C6.09481 11.5356 6.98214 11.1681 7.63638 10.5138C8.29061 9.8596 8.65816 8.97227 8.65816 8.04704C8.65816 7.12181 8.29061 6.23448 7.63638 5.58025C6.98214 4.92601 6.09481 4.55847 5.16959 4.55847V4.55847Z" fill="#64D1FE"/></svg>`
            : `<svg width="11" height="17" viewBox="0 0 11 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M5.36133 1.07318C4.30046 1.07318 3.28305 1.49461 2.5329 2.24476C1.78276 2.9949 1.36133 4.01232 1.36133 5.07318C1.36133 6.13405 1.78276 7.15146 2.5329 7.90161C3.28305 8.65176 4.30046 9.07318 5.36133 9.07318C6.42219 9.07318 7.43961 8.65176 8.18976 7.90161C8.9399 7.15146 9.36133 6.13405 9.36133 5.07318C9.36133 4.01232 8.9399 2.9949 8.18976 2.24476C7.43961 1.49461 6.42219 1.07318 5.36133 1.07318V1.07318ZM0.361328 5.07318C0.36134 4.1056 0.642099 3.1588 1.16956 2.34762C1.69701 1.53644 2.4485 0.895725 3.33289 0.503187C4.21727 0.110649 5.19656 -0.0168506 6.15197 0.136152C7.10738 0.289155 7.99788 0.716086 8.71545 1.36517C9.43303 2.01425 9.94686 2.85759 10.1946 3.79292C10.4424 4.72825 10.4134 5.71537 10.1113 6.63457C9.80916 7.55377 9.2468 8.36556 8.49242 8.97148C7.73804 9.5774 6.82406 9.95143 5.86133 10.0482V12.0732H7.86133C7.99394 12.0732 8.12111 12.1259 8.21488 12.2196C8.30865 12.3134 8.36133 12.4406 8.36133 12.5732C8.36133 12.7058 8.30865 12.833 8.21488 12.9267C8.12111 13.0205 7.99394 13.0732 7.86133 13.0732H5.86133V15.5732C5.86133 15.7058 5.80865 15.833 5.71488 15.9267C5.62111 16.0205 5.49394 16.0732 5.36133 16.0732C5.22872 16.0732 5.10154 16.0205 5.00777 15.9267C4.91401 15.833 4.86133 15.7058 4.86133 15.5732V13.0732H2.86133C2.72872 13.0732 2.60154 13.0205 2.50777 12.9267C2.41401 12.833 2.36133 12.7058 2.36133 12.5732C2.36133 12.4406 2.41401 12.3134 2.50777 12.2196C2.60154 12.1259 2.72872 12.0732 2.86133 12.0732H4.86133V10.0482C3.62801 9.92423 2.4847 9.34659 1.65321 8.42732C0.821712 7.50806 0.361313 6.31271 0.361328 5.07318V5.07318Z" fill="#E1747A"/></svg>`;

        let value_edc = (val.educ_desc != null && val.institution_name != null)
            ? val.educ_desc + `&#x2019;s <br> ` + val.institution_name
            : '-';

        if (vt == 'list-view') {
            html.push(`
                <div class="col-12 m-0 pt-0 pb-4 px-0">
                    <div class="row border border-radius-8 m-0 p-8">
                        <div class="col-3 m-0 p-0">
                            <div class="d-flex flex-row m-0 p-0 w-100">
                                <div class="align-self-center m-0 p-0">
                                    <img loading="lazy" class="img-explore-list rounded-circle m-auto img-candidate" src="` + url_photo + `/` + val.photo + `" alt="" onerror="this.src='` + url_media_lokal + `/media/candidate.png'">
                                </div>
                                <div class="d-flex flex-column align-self-center m-0 py-0 pl-4 pr-0">
                                    <a href="`+ url_media_lokal +`/candidate/profile?id=` + encryptParameterURL(val.candidate_id) + `">
                                        <span class="text-color-high-contrast font-size-heading-2 font-weight-bold">` + candidate_name + `</span>
                                    </a>
                                    <span class="text-color-high-contrast font-size-content-caption font-weight-normal pt-1">` + val.last_position + `</span>
                                    <span class="text-color-miscellanous font-size-content-caption">` + icon_gender + ` ` + val.gender + `</span>
                                    <span class="text-color-miscellanous font-size-content-caption">
                                        <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.52484 4.24812C8.67618 3.39921 7.52981 2.9149 6.32957 2.89819H6.28412C5.08378 2.91465 3.93723 3.39881 3.08839 4.24765C2.23954 5.0965 1.75539 6.24305 1.73892 7.44339C1.72415 8.29561 1.96391 9.13306 2.42752 9.84893L6.00459 17.1019H6.61024L10.1862 9.84893C10.6509 9.13306 10.8907 8.29561 10.8748 7.44339C10.8581 6.24314 10.3737 5.09677 9.52484 4.24812ZM6.22162 4.03449L6.3148 4.04586L6.39889 4.03449C7.29152 4.07337 8.13535 4.45272 8.75692 5.09458C9.37848 5.73643 9.73054 6.59201 9.74074 7.48543C9.74943 8.11952 9.56429 8.74114 9.21009 9.26715L9.18736 9.30578L9.16804 9.34555L6.30685 15.1464L3.44678 9.35123L3.42746 9.30692L3.40474 9.26828C3.05053 8.74228 2.86539 8.12066 2.87409 7.48657C2.88378 6.59211 3.23625 5.73545 3.85886 5.09318C4.48147 4.45091 5.32676 4.07198 6.22049 4.03449H6.22162ZM6.91704 6.49912C6.79296 6.41616 6.65376 6.35844 6.50737 6.32927C6.36099 6.3001 6.2103 6.30005 6.0639 6.32912C5.91749 6.35819 5.77825 6.41581 5.65412 6.49869C5.52998 6.58158 5.42339 6.6881 5.34042 6.81217C5.25746 6.93625 5.19974 7.07545 5.17057 7.22184C5.1414 7.36822 5.14135 7.51891 5.17042 7.66532C5.19949 7.81172 5.25711 7.95096 5.33999 8.0751C5.42288 8.19923 5.5294 8.30582 5.65347 8.38879C5.90406 8.55635 6.21094 8.6175 6.50662 8.55879C6.80229 8.50008 7.06253 8.32632 7.23009 8.07574C7.39765 7.82515 7.4588 7.51827 7.40009 7.2226C7.34138 6.92692 7.16762 6.66668 6.91704 6.49912ZM5.02283 5.55372C5.27076 5.37944 5.55105 5.25651 5.84719 5.19216C6.14334 5.12781 6.44937 5.12334 6.74727 5.17902C7.04517 5.23469 7.32893 5.34939 7.58184 5.51636C7.83475 5.68334 8.05172 5.89921 8.21996 6.15127C8.38821 6.40334 8.50434 6.68651 8.56152 6.98413C8.61871 7.28174 8.61579 7.58779 8.55293 7.88426C8.49008 8.18073 8.36857 8.46163 8.19554 8.71044C8.02251 8.95925 7.80147 9.17094 7.54541 9.33305C7.04419 9.65038 6.43875 9.75915 5.85842 9.63612C5.27809 9.51308 4.76887 9.168 4.43953 8.67459C4.1102 8.18118 3.98685 7.57854 4.09583 6.99541C4.20482 6.41228 4.53751 5.89488 5.02283 5.55372Z" fill="#9EA3B1"/>
                                        </svg>
                                        ` + (val.city_name ? val.city_name : '-') + `
                                    </span>
                                    <div class="d-flex flex-row gap-8 mt-2">
                                        <span class="cursor-pointer divShortlist` + val.candidate_id + `">` + btnShortlist + `</span>
                                        <span class="cursor-pointer divLike` + val.candidate_id + `">` + btnLike + `</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-1 align-items-center m-0 p-0">
                            <div class="vl m-auto h-100"></div>
                        </div>
                        <div class="col-3 align-self-center m-0 p-0">
                            <div class="m-auto p-0">
                                <div class="d-flex flex-column m-0 p-0">
                                    <span class="text-color-high-contrast font-size-content-caption">` + value_edc + `</span>
                                    <span class="text-color-miscellanous font-size-content-caption">Expected Salary: ` + formatCurrencyTextDisplay(val.expected_salary) + `</span>
                                    <span class="text-color-high-contrast font-size-content-caption">Age ` + val.age + `</span>
                                    <span class="text-color-high-contrast font-size-content-caption">Exp ` + val.total_exp + ` Years</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-1 align-items-center m-0 p-0">
                            <div class="vl m-auto h-100"></div>
                        </div>
                        <div class="col-4 m-0 p-0 align-self-center">
                            <div class="d-flex flex-column m-0 p-0 w-100">
                                <div class="d-flex flex-row align-self-center mt-0 mb-4 mx-0 p-0">
                                   `+ socmeds +`
                                </div>
                                <div class="d-block align-self-center m-0 p-0" style="width:100%">
                                    <button onclick="modalOfferCandidate('` + data + `')" style="width:100%" class="btn btn-primary border-radius-8 font-size-content-label-medium px-5">Offer Job</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `);
        } else {
            html.push(`
                <div class="col-4 m-0 pt-0 pb-5 pl-5 pr-0">
                    <div class="c-block d-flex flex-column">
                        <div class="c-wrap">
                            <div class="c-img-vignette"></div>
                            <img loading="lazy" class="img-explore-box c-img img-candidate" src="` + url_photo + `/` + val.photo + `" onerror="this.src='` + url_media_lokal + `/media/candidate.png'" alt="">
                            <div class="c-title d-flex flex-row justify-content-between pt-5 pl-7 pr-6">
                                <div class="d-flex flex-column">
                                    <a href="`+ url_media_lokal +`/candidate/profile?id=` + encryptParameterURL(val.candidate_id) + `"><span class="text-white font-size-heading-2">` + candidate_name + `</span></a>
                                    <span class="text-white font-size-content-caption">19 Hours Ago</span>
                                </div>
                                <div class="ml-auto">
                                    <span class="btn btn-icon btn-circle btn-tool-2 divShortlist` + val.candidate_id + `">` + btnShortlist + `</span>
                                </div>
                            </div>
                            <div class="c-socmed d-flex flex-column pb-7 pr-4">
                                   `+ socmeds +`
                            </div>
                            <div class="c-footer d-flex flex-column pb-5 pl-7">
                                <span class="text-white font-size-content-caption">
                                    ` + icon_gender + `
                                    ` + val.gender + `
                                </span>
                                <span class="text-white font-size-content-caption">
                                    <i class="fas fa-map-marker-alt" style="color:#71CB86;font-size: 13px;"></i>
                                    ` + val.city_name + `
                                </span>
                            </div>
                        </div>
                        <div class="c-detail border mt-n16">
                            <div class="d-flex flex-column m-0 pt-20 pb-6 px-6">
                                <div class="d-flex flex-row justify-content-between m-0 p-0">
                                    <span class="text-color-high-contrast font-size-heading-2 align-self-center">` + val.last_position + `</span>
                                    <span class="w-auto">
                                        <span class="btn btn-icon btn-circle btn-tool-2 divLike` + val.candidate_id + `">` + btnLike + `</span>
                                    </span>
                                </div>

                                <span class="text-color-high-contrast font-size-content-caption">`+ value_edc + `</span>
                                <span class="text-color-miscellanous font-size-content-caption">Expected Salary: ` + formatCurrencyTextDisplay(val.expected_salary) + `</span>
                                <span class="text-color-high-contrast font-size-content-caption">Age ` + val.age + `</span>
                                <span class="text-color-high-contrast font-size-content-caption pb-3">Exp ` + val.total_exp + ` Years</span>
                                <button onclick="modalOfferCandidate('` + data + `')" class="btn btn-primary btn-card-offer border-radius-8 font-size-content-label-medium d-block">Offer Job</button>
                            </div>
                        </div>
                    </div>
                </div>
            `);
        }
    });

    if (vt == 'list-view')
        document.getElementById('candidate_list').innerHTML += html.join('');
    else
        document.getElementById('candidate_box').innerHTML += html.join('');
}

// show list/card
function showList(el, type) {
    if (vt != type) {
        $('.btn-tool').removeClass(' active');
        $(el).addClass(' active');
        vt = type;
        resetFilterAuto();
        search();

        if (type == 'list-view') {
            $('.card-view').hide();
            $('.list-view').show().css('display', 'flex');
        } else {
            $('.list-view').hide();
            $('.card-view').show().css('display', 'flex');
        }
    }
}

// show Filter Form
function showFilter() {
    if (fc.css('right') != '0px') {
        fcw.addClass(' open');
        setTimeout(function() {
            fc.addClass(' open');
            scrollOff();
        }, 200);
    }
}

// hide Filter Form
function hideFilter() {
    fc.removeClass(' open');

    setTimeout(function() {
        fcw.removeClass(' open');
        scrollOn();
    }, 150);

    $('#btn-explore-filter').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
}

// show loading, hide content
function showLoadingExplore() {
    $('#explore').hide();
    $('#no-data-explore').hide();
    $('#page').val('1');

    if (vt == 'list-view')
        $('#loading-list').fadeIn('350');
    else
        $('#loading-box').fadeIn('350');

    $('#btn-explore-filter').addClass('spinner spinner-white spinner-right').attr('disabled', true);
    $('#candidate_list, #candidate_box').empty();
}

// hide loading, show content
function hideLoadingExplore() {
    $('#loading-list').hide();
    $('#loading-box').hide();
    $('#no-data-explore').hide();
    $('#explore').fadeIn(250);
    $('#btn-explore-more').html('Load More').removeClass('spinner spinner-track spinner-primary spinner-right').attr('disabled', false);
}

// hide loading, show no data
function noDataExplore() {
    $('#loading-list').hide();
    $('#loading-box').hide();
    $('#no-data-explore').fadeIn(250);
}

// reset Filter Form by button
function resetFilter() {
    document.getElementById('explore_age').noUiSlider.set([17, 80]);
    $('#explore-search .select2').val('').trigger('change');
    $('#explore-search .select2-multiple').val([]).trigger('change');
    $('#page').val('1');
}

// reset Filter Form by js
function resetFilterAuto() {
    changeurl('candidate/explore?age_min=17&age_max=80');
    $("#explore-search").trigger('reset');
    resetFilter();
}

// Like Candidate
function likeCandidate(cid) {
    $('.divLike' + cid).html(`<a onclick="unlikeCandidate(` + cid + `)" class="btn btn-icon btn-circle p-0 btn-sm btn-save"><img src="` + url_media_lokal + `/media/svg/like-blue.svg"></a>`);
    $.ajax({
        type: "POST",
        url: '/candidate/like-candidate',
        data: { candidate_id: cid },
    });
}

// Unlike Candidate
function unlikeCandidate(cid) {
    $('.divLike' + cid).html(`<a onclick="likeCandidate(` + cid + `)" class="btn btn-icon btn-circle p-0 btn-sm btn-save"><img src="` + url_media_lokal + `/media/svg/like-black.svg"></a>`);
    $.ajax({
        type: "POST",
        url: '/candidate/unlike-candidate',
        data: { candidate_id: cid },
    });
}
