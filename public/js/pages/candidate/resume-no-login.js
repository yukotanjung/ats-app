"use strict";

var m_educ = [];
var today = new Date();
var active_tab = [];
var formTools = function() {
    var arrows = {
        leftArrow: '<i class="la la-angle-left"></i>',
        rightArrow: '<i class="la la-angle-right"></i>'
    };

    // DateTime - experience
    var dtWork = function(el_start, el_tmp_start, el_end, el_tmp_end) {
        el_tmp_start.datepicker({
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows,
            format: "m/d/yyyy",
            autoclose: true,
        }).on("changeDate", function(e) {
            var pre_start_date = moment(new Date(e.date)).format('YYYY-MM-DD');

            el_start.val(pre_start_date);
            el_tmp_end.datepicker('setStartDate', addDay($(this).val()));
        });

        el_tmp_end.datepicker({
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows,
            format: "m/d/yyyy",
            autoclose: true,
        }).on("changeDate", function(e) {
            var pre_end_date = moment(new Date(e.date)).format('YYYY-MM-DD');

            el_end.val(pre_end_date);
            el_tmp_start.datepicker('setEndDate', subDay($(this).val()));
        });
    }

    // DateTime - Birthdate
    var dtBirth = function() {
        $('[name="tmp_c_birthdate"]').datepicker({
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows,
            format: "m/d/yyyy",
            autoclose: true,
            endDate: today,
        }).on("changeDate", function(e) {
            var date = moment(new Date(e.date)).format('YYYY-MM-DD');

            $('[name="c_birthdate"]').val(date);
        });
    }

    // Add 1 day
    function addDay(date) {
        var tmp_date = new Date(date);
        tmp_date = tmp_date.setDate(tmp_date.getDate() + 1);

        return new Date(tmp_date);
    }

    // Sub 1 day
    function subDay(date) {
        var tmp_date = new Date(date);
        tmp_date = tmp_date.setDate(tmp_date.getDate() - 1);

        return new Date(tmp_date);
    }

    // Form Repeater - Education
    var educations_lg = function() {
        var element = $('#educations_lg');
        element.repeater({
            initEmpty: false,
            isFirstItemUndeletable: true,

            show: function() {
                $(this).slideDown();

                let c_degree      = $(this).find('[data-name=c_degree]');
                let c_major       = $(this).find('[data-name=c_major]');
                let c_institution = $(this).find('[data-name=c_institution]');
                let c_gpa         = $(this).find('[data-name=c_gpa]');

                educPreparer(c_degree, c_major, c_institution, c_gpa);
            },

            hide: function(deleteElement) {
                $(this).slideUp(deleteElement);
            },
        });

        // First Element
        firstElement();

        function firstElement() {
            let c_degree      = element.find('[data-name=c_degree]');
            let c_major       = element.find('[data-name=c_major]');
            let c_institution = element.find('[data-name=c_institution]');
            let c_gpa         = element.find('[data-name=c_gpa]');

            educPreparer(c_degree, c_major, c_institution, c_gpa)
        }

        function educPreparer(c_degree, c_major, c_institution, c_gpa) {
            c_degree.select2({ width: '100%' });
            getMEduc(c_degree);
            autocomplete(c_major[0], "major");
            autocomplete(c_institution[0], "ins_name");

            // c_degree.rules('add', { required: true, messages: { required: "Degree is required" } });
            // c_major.rules('add', { required: true, messages: { required: "Major is required" } });
            // c_institution.rules('add', { required: true, messages: { required: "Institution is required" } });
            // c_gpa.rules('add', { 
            //     required: true, 
            //     number: true, 
            //     messages: { 
            //         required: "GPA is required", 
            //         number: "Please enter a valid number", 
            //     } 
            // });
        }

        function getMEduc(el) {
            $.each(m_educ, function(key, value) {
                el.append("<option value=" +value.educ_id +">" +value.educ_desc +"</option>");
            });
        }
    }

    // Form Repeater - Experience
    var experiences_lg = function() {
        var element = $('#experiences_lg');
        element.repeater({
            initEmpty: false,
            isFirstItemUndeletable: true,

            show: function() {
                $(this).slideDown();

                let c_company      = $(this).find('[data-name=c_company]');
                let c_position     = $(this).find('[data-name=c_position]');
                let tmp_start_date = $(this).find('[data-name=tmp_start_date]');
                let tmp_end_date   = $(this).find('[data-name=tmp_end_date]');
                let start_date     = $(this).find('[data-name=start_date]');
                let end_date       = $(this).find('[data-name=end_date]');
                let c_work_here    = $(this).find('[data-name=c_work_here]');
                
                expPreparer(c_company, c_position, tmp_start_date, tmp_end_date, start_date, end_date, c_work_here);
            },

            hide: function(deleteElement) {
                $(this).slideUp(deleteElement);
            },
        });

        // First Element
        firstElement();

        function firstElement() {
            let c_company      = element.find('[data-name=c_company]');
            let c_position     = element.find('[data-name=c_position]');
            let tmp_start_date = element.find('[data-name=tmp_start_date]');
            let tmp_end_date   = element.find('[data-name=tmp_end_date]');
            let start_date     = element.find('[data-name=start_date]');
            let end_date       = element.find('[data-name=end_date]');
            let c_work_here    = element.find('[data-name=c_work_here]');

            expPreparer(c_company, c_position, tmp_start_date, tmp_end_date, start_date, end_date, c_work_here);
        }

        function expPreparer(c_company, c_position, tmp_start_date, tmp_end_date, start_date, end_date, c_work_here) {
            // c_company.rules('add', { required: true, messages: { required: "Company Name is required" } });
            // c_position.rules('add', { required: true, messages: { required: "Position is required" } });
            // tmp_start_date.rules('add', { required: true, messages: { required: "Start Date is required" } });
            // tmp_end_date.rules('add', { required: true, messages: { required: "End Date is required" } });

            c_work_here.on('change', function() {
                if (this.checked) {
                    tmp_end_date.rules('remove');
                    tmp_end_date.closest('.form-group').removeClass('d-flex').hide();
                } else {
                    tmp_end_date.closest('.form-group').show().addClass('d-flex');
                    tmp_end_date.rules('add', { required: true, messages: { required: "End Date is required" } });
                }
            })
            
            dtWork(start_date, tmp_start_date, end_date, tmp_end_date);
        }
    }

    // Form Repeater - Skill
    var skills_lg = function() {
        var element = $('#skills_lg');
        element.repeater({
            initEmpty: false,
            isFirstItemUndeletable: true,

            show: function() {
                $(this).slideDown();
            },

            hide: function(deleteElement) {
                $(this).slideUp(deleteElement);
            },
        });
    }

    return {
        init: function() {
            dtBirth();

            educations_lg();
            experiences_lg();
            skills_lg();
        }
    };
}();
var getMaster = function(param_ep, param_s) {
    $.ajax({
        url: url_api + "/all-master-source",
        type: "POST",
        data: { employer_id: param_ep },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(data) {
            // Education
            m_educ = data.data.educ;

            // Job Func
            $.each(data.data.job_function, function(key, value) {
                $("#c_jobfunc").append("<option value=" +value.job_func_id +">" +value.job_func_desc +"</option>");
            });

            // City
            $.each(data.data.city, function(key, value) {
                if (value.new_city_id != 0) 
                    $("#c_city").append("<option value=" +value.city_id +" data-city=" + value.new_city_id + " >" +value.city_name +"</option>");
            });

            // Source
            $.each(data.data.source, function(key, value) {
                $("#source").append("<option value=" +value.source_id + " >" +value.source_name +"</option>");
            });

            uploadResumeForm(param_s)
        },
    });

};

$(document).ready(function() {    
    if (!checkParams(['e','ep','s'])) switchPage('Add New Menu', url_media_lokal);
    else {
        var param_e = decryptParameterURL(GetURLParameter('e'));
        var param_ep = GetURLParameter('ep');
        var param_s = decryptParameterURL(GetURLParameter('s'));

        tabSwitcher(["candidate-details-tab", "education-tab", "experience-skills-tab"], "first true");
        getMaster(param_ep, param_s);
        openCV();
        uploadPhoto();
        uploadCV();
        getDistrict();
    }
});

// Upload Resume Form Preparation
function uploadResumeForm(param_s) {
    // Tab 1
    $('#form-candidate-details').validate({
        ignore: [],
        rules: {
            name_photo: {required: true},
            name_cv: { required: true },
            // c_source: { required: true },
            c_name: { required: true },
            c_birthdate: { required: true },
            c_gender: { required: true },
            // c_religion: { required: true },
            // c_marital: { required: true },
            c_email: {
                required: true,
                email: true
            },
            c_phone: {
                required: true,
                number: true,
            },
            // c_jobfunc: { required: true },
            // c_city: { required: true },
            // c_district: { required: true },
        },
        messages: {
            name_photo: { required: "Profile Picture is required" },
            name_cv: { required: "Resume / CV is required" },
            // c_source: { required: "Candidate Source is required" },
            c_name: { required: "Name is required" },
            c_birthdate: { required: "Birth Date is required" },
            c_gender: { required: "Gender is required" },
            // c_religion: { required: "Religion is required" },
            // c_marital: { required: "Marital Status is required" },
            c_email: {
                required: "Email is required",
                email: "Please enter a valid email address"
            },
            c_phone: { 
                required: "Phone Number is required", 
                number: "Please enter a valid number"
            },
            // c_jobfunc: { required: "Job Function is required" },
            // c_city: { required: "City is required" },
            // c_district: { required: "District is required" },
        },
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            tabUnlockNext('education', 1);
        }
    });

    // Tab 2
    $('#form-education').validate({
        ignore: [],
        rules: {},
        messages: {},
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            tabUnlockNext('experience-skills', 2);
        }
    });

    // Tab 3
    $('#form-experience-skills').validate({
        ignore: [],
        rules: {},
        messages: {},
        errorPlacement: function(error, element) {
            $(element).closest('.form-group').find('.form-text').html(error.html());
        },
        success: function(label, element) {
            $(element).closest('.form-group').find('.form-text').html('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            if ($('#form-candidate-details').valid()) {
            //     tabFocusInvalid('candidate-details');
            // } else if (!$('#form-education')) {
            //     tabFocusInvalid('education');
            // } else {
                var form_resume = $("#form-candidate-details, #form-education, #form-experience-skills").serializeArray();
                form_resume.push({ name: 'c_source', value: param_s })

                $('#btn-submit').addClass('spinner spinner-white spinner-right').attr('disabled', true);
                $.ajax({
                    ignore: [],
                    method: "post",
                    url: url_media_lokal + "/candidate-information/upload",
                    data: form_resume,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token);},
                    success: function(response) {
                        if (response.code == '200') {
                            getToast("", "Your Resume has been Uploaded!", "Your resume has been uploaded", "success");
                            // location.href = '/';
                        } else 
                            errorSwal(response);
                    },
                }).always(function() {
                    $('#btn-submit').removeClass('spinner spinner-white spinner-right').attr('disabled', false);
                });
            }
        }
    });

    // Validation trigger
    $("#form-candidate-details .form-control, #form-education .form-control, #form-experience-skills .form-control").on('change keyup', function(e) {
        $(this).valid();

        if ($(e.target).is('[name=c_resume]')) {
            $('[name=name_cv]').valid(); $(this).closest('.form-group').find('.form-text').html('')
        }else if ($(e.target).is('[name=tmp_c_birthdate]')) $('[name=c_birthdate]').valid();
    })

    $('#form-candidate-details .select2').select2({ width: '100%' });
    new KTImageInput('pre_c_image');
    formTools.init();
}

// Suggestions
function autocomplete(inp, type) {
    var currentFocus;
    let toTyping;

    inp.addEventListener("keyup", function(e) {
        var keyword = inp.value;

        if (keyword.length >= 3) {
            clearTimeout(toTyping);
            toTyping = setTimeout(() => {
    
                if (type == "major") {
                    $.ajax({
                        url: url_api + "/guest/suggest-major?keyword=" + keyword,
                        type: "POST",
                        dataType: "json",
                        data: { keyword: keyword },
                        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                        success: function(data) {
                            var tmp_major = [];
                            $.each(data.data, function(key, value) {
                                tmp_major.push(value.jurusan);
                            });
        
                            suggestInput(keyword, tmp_major, 'major')
                        },
                    });
                } else if (type == "ins_name") {
                    $.ajax({
                        url: url_api + "/guest/suggest-institution?keyword=" + keyword,
                        type: "POST",
                        dataType: "json",
                        data: { keyword: keyword },
                        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                        success: function(data) {
                            var tmp_inst = [];
                            $.each(data.data, function(key, value) {
                                tmp_inst.push(value.institution);
                            });
        
                            suggestInput(keyword, tmp_inst, 'institution')
                        },
                    });
                }
            }, 250);
        }
    });

    inp.addEventListener("keydown", function(e) {
        var x = document.getElementById(inp.id + "autocomplete-list");
        // console.log(x);
        if (x) x = x.getElementsByTagName("div");
        if (e.keyCode == 40) {
            currentFocus++;
            addActive(x);
        } else if (e.keyCode == 38) { //up
            currentFocus--;
            addActive(x);
        } else if (e.keyCode == 13) {
            e.preventDefault();
            if (currentFocus > -1) {
                if (x) x[currentFocus].click();
            }
        }
    });

    function suggestInput(keyword, arr, type) {
        var a, b, i, val = keyword;

        closeAllLists();
        if (!val) { return false; }
        currentFocus = -1;

        a = document.createElement("DIV");
        a.setAttribute("id", inp.id + "autocomplete-list");
        a.setAttribute("class", "autocomplete-items overflow-auto");
        a.setAttribute("style", "max-height: 200px;");

        inp.parentNode.appendChild(a);

        if (arr.length < 1) closeAllLists();
        for (i = 0; i < arr.length; i++) {
            b = document.createElement("DIV");
            b.className += 'hoverable bg-hover-secondary border-radius-8 px-2 py-1';

            if (type == 'major') {
                b.innerHTML += arr[i];
                b.innerHTML += "<input type='hidden' value='" + arr[i] + "'>";
                b.addEventListener("click", function(e) {
                    inp.value = this.getElementsByTagName("input")[0].value;
                    closeAllLists();
                });
            } else {
                b.innerHTML += arr[i];
                b.innerHTML += "<input type='hidden' value='" + arr[i] + "'>";
                b.addEventListener("click", function(e) {
                    inp.value = this.getElementsByTagName("input")[0].value;
                    closeAllLists();
                });
            }
            a.appendChild(b);
        }
    }

    function addActive(x) {
        if (!x) return false;
        removeActive(x);
        if (currentFocus >= x.length) currentFocus = 0;
        if (currentFocus < 0) currentFocus = (x.length - 1);
        x[currentFocus].classList.add("autocomplete-active");
    }

    function removeActive(x) {
        for (var i = 0; i < x.length; i++) {
            x[i].classList.remove("autocomplete-active");
        }
    }

    function closeAllLists(elmnt) {
        var x = document.getElementsByClassName("autocomplete-items");
        for (var i = 0; i < x.length; i++) {
            if (elmnt != x[i] && elmnt != inp) {
                x[i].parentNode.removeChild(x[i]);
            }
        }
    }

    document.addEventListener("click", function(e) {
        closeAllLists(e.target);
    });
}

// Upload Photo
function uploadPhoto() {
    $('#pre_c_image').on('change', function() {
        var data = new FormData();
        var files = $('[name="profile_avatar"]').get(0).files;

        if (files.length > 0) 
            data.append("file", files[0]);

        $.ajax({
            ignore: [],
            url: url_media_lokal + "/candidate-information/file", // Set the url for your upload script loc
            type: 'POST',
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                $('#name_photo').val(response);
            }
        });
    })
}

// Upload CV
function uploadCV() {
    $('#c_resume').on('change', function() {
        var data = new FormData();
        var files = $('[name="c_resume"]').get(0).files;

        if (files.length > 0) 
            data.append("file", files[0]);

        $.ajax({
            ignore: [],
            url: url_media_lokal + "/candidate-information/file", // Set the url for your upload script loc
            type: 'POST',
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                $('#name_cv').val(response);
            }
        });

    })
}

// Open file CV
function openCV() {
    $('#btn-resume').on('click', function() {
        var el = $('[name="c_resume"');
        el.click();
        el.on('change', function() {
            $('#pre_c_resume').val(el.val().replace(/C:\\fakepath\\/i, ''));
        });
    })
}

// Get district by city
function getDistrict() {
    $("#c_city").on('change', function(e) {
        spinnerSelect2('add', 'c_district')
        
        $('#c_district').prop('selectedIndex', 0);
        $.ajax({
            url: url_api + "/district-by-city",
            type: "POST",
            data: {
                new_city_id: $("#c_city").find(':selected').data("city")
            },
            beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
            success: function(response) {
                var setdata = [];
                
                $.each(response.data, function(key, value) {
                    var dataSet = {};
                    dataSet.id = value.district_id;
                    dataSet.text = titleCase(value.district_name);
                    
                    setdata.push(dataSet);
                });

                $("#c_district").select2({ data: setdata });
                spinnerSelect2('remove', 'c_district')
            }
        })
    })
}
