"use strict";

var KTnoUiSliderAge = function() {
    var nouislider_age = function() {
        var slider = document.getElementById('nouislider_age');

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

        var sliderInput0 = document.getElementById('nouislider_age_input_min');
        var sliderInput1 = document.getElementById('nouislider_age_input_max');
        var sliderInputs = [sliderInput0, sliderInput1];
        var sliderLabel0 = document.getElementById('nouislider_age_min');
        var sliderLabel1 = document.getElementById('nouislider_age_max');
        var sliderLabels = [sliderLabel0, sliderLabel1];

        slider.noUiSlider.on('update', function(values, handle) {
            sliderInputs[handle].value = values[handle];
            sliderLabels[handle].innerHTML = values[handle];
        });
    }

    return {
        init: function() {
            nouislider_age();
        }
    };
}();

$(document).ready(function() {
    // KTnoUiSliderAge.init();
    masterEducFilter();

    $('#search_form .select2').select2({
        width: "100%",
        allowClear: true,
    });

    var data                  = new Array();
    data['loc']               = '';
    data['job_func']          = '';
    data['educ']              = '';
    data['exp']               = '';
    data['gender']            = '';
    data['age_min']           = '';
    data['age_max']           = '';
    data['religion_id']       = '';
    data['marital_status_id'] = '';
    data['min_salary']        = '';
    data['max_salary']        = '';
    data['keyword']           = '';

    var getKeyword = localStorage.getItem("search_keyword");
    $('#search_keyword').keypress(function(e) {
        if (e.which == 13) {
            var keyword     = $('#search_keyword').val();
            data['keyword'] = keyword;

            search_global(data);
            if ($.inArray(keyword, arrKeyword) === -1) {
                if (getKeyword != undefined && getKeyword != '')
                    localStorage.setItem("search_keyword", keyword + ',' + getKeyword);
                else
                    localStorage.setItem("search_keyword", keyword);
            }

        }
    });

    $('#search_recently').on('click', '.search_keyword', function() {
        var keyword = $(this).data('id');
        data['keyword'] = keyword;

        search_global(data);
    });

    $('.search_location').click(function(e) {
        var location        = $(this).data('id');
        data['loc']         = location;
        data['keyword']     = $('#search_keyword').val();

        search_global(data);
    });

    $('.search_job_function').click(function(e) {
        var job_function     = $(this).data('id');
        data['job_func']     = job_function;
        data['keyword']      = $('#search_keyword').val();

        search_global(data);
    });

    $('#search_filter').click(function(e) {
        e.preventDefault();

        let gender = '';
        if ( $('#search_gender_male').is(':checked') && !$('#search_gender_female').is(':checked')) gender = 'Male';
        else if ( !$('#search_gender_male').is(':checked') && $('#search_gender_female').is(':checked') ) gender = 'Female';

        data['educ']              = $('#search_form [name=educ]').val(),
        data['exp']               = $('#search_form [name=exp]').val(),
        data['gender']            = gender,
        data['age_min']           = $('#search_form [name=age_min]').val(),
        data['age_max']           = $('#search_form [name=age_max]').val(),
        data['religion_id']       = $('#search_form [name=religion_id]').val(),
        data['marital_status_id'] = $('#search_form [name=marital_status_id]').val(),
        data['min_salary']        = $('#search_form [name=min_salary]').val().replace(/[^0-9.]/g, ''),
        data['max_salary']        = $('#search_form [name=max_salary]').val().replace(/[^0-9.]/g, ''),
        data['keyword']           = $('#search_keyword').val(),

        search_global(data);
    })

    $('#search_recently').empty();
    if (getKeyword != undefined && getKeyword != '') {
        var arrKeyword = getKeyword.split(',');

        $.each(arrKeyword, function(key, val) {
            if (key < 3) {
                $('#search_recently').append(`
                    <a class="dropdown-item text-color-main-text font-size-content-text px-7 py-1 m-0 search_keyword" href="#" data-id="` + val + `">
                        ` + val + `
                        <svg width="14" height="8" viewBox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.5 0.39502C15.6326 0.39502 15.7598 0.447698 15.8536 0.541466C15.9473 0.635234 16 0.762411 16 0.89502V7.89502C16 8.02763 15.9473 8.15481 15.8536 8.24857C15.7598 8.34234 15.6326 8.39502 15.5 8.39502C15.3674 8.39502 15.2402 8.34234 15.1464 8.24857C15.0527 8.15481 15 8.02763 15 7.89502V2.10202L7.854 9.24902C7.80755 9.29558 7.75238 9.33253 7.69163 9.35773C7.63089 9.38294 7.56577 9.39591 7.5 9.39591C7.43423 9.39591 7.36911 9.38294 7.30837 9.35773C7.24762 9.33253 7.19245 9.29558 7.146 9.24902L0.146 2.24902C0.0521135 2.15513 -0.000631332 2.0278 -0.000631332 1.89502C-0.000631332 1.76224 0.0521135 1.63491 0.146 1.54102C0.239886 1.44713 0.367225 1.39439 0.5 1.39439C0.632775 1.39439 0.760114 1.44713 0.854 1.54102L7.5 8.18802L14.293 1.39502H8.5C8.36739 1.39502 8.24021 1.34234 8.14645 1.24857C8.05268 1.1548 8 1.02763 8 0.89502C8 0.762411 8.05268 0.635234 8.14645 0.541466C8.24021 0.447698 8.36739 0.39502 8.5 0.39502H15.5Z" fill="#393938"/>
                        </svg>
                    </a>
                `);
            }
        });
    }
});

function search_global(data) {
    var url = `/candidate/explore?keyword=` + encryptParameterURL(data['keyword'])
        + `&loc=` + encryptParameterURL(data['loc'])
        + `&job_func=` + encryptParameterURL(data['job_func'])
        + `&educ=` + encryptParameterURL(data['educ'])
        + `&exp=` + data['exp']
        + `&gender=` + data['gender']
        + `&age_min=` + data['age_min']
        + `&age_max=` + data['age_max']
        + `&religion_id=` + encryptParameterURL(data['religion_id'])
        + `&marital_status_id=` + encryptParameterURL(data['marital_status_id'])
        + `&min_salary=` + data['min_salary'].replace(/[^0-9.]/g, '')
        + `&max_salary=` + data['max_salary'].replace(/[^0-9.]/g, '');

    switchPage('Add New Menu', url);
}

function masterEducFilter() {
    $.ajax({
        type: 'GET',
        url: url_api + '/master/all-educ',
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            $.each(response.data, function(key, value) {
                $('#search_form [name=educ]').append(`<option value="` + value.educ_id + `">` + value.educ_desc_en + `</option>`);
            });
        }
    });
}
