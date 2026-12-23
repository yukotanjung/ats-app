"use strict";

var active_tab = [];
var arr_all_flow = [];
var arr_approval = []
var arrows = {
    leftArrow: '<i class="la la-angle-left"></i>',
    rightArrow: '<i class="la la-angle-right"></i>',
};

var getMaster = function () {
    $.ajax({
        url: url_api + "/guest/all-master-dynamic",
        type: "POST",
        data: {
            employer_id: GetURLParameter("ep"),
            educ: "1",
            department: "1",
            job_level: "1",
            binar_job_type: "1",
            job_function: "1",
            address: "1",
            flow_employer: "1",
            product: "1",
            sub_department: "1",
            approval: "1" 
        },
        beforeSend: function (xhr) {
            xhr.setRequestHeader("Authorization", "Bearer " + token);
        },
        success: function (response) {
            // Education
            $.each(response.data.educ, function (key, value) {
                $("#form-requirements [name=educ_id]").append(
                    "<option value=" +
                        value.educ_id +
                        ">" +
                        value.educ_desc +
                        "</option>"
                );
            });

            // Department
            $.each(response.data.department, function (key, value) {
                $("#form-vacancy-information [name=department_id]").append(
                    "<option value=" +
                        value.department_id +
                        ">" +
                        value.department_desc +
                        "</option>"
                );
            });

            // Sub Department
            $.each(response.data.sub_department, function (key, value) {
                $("#form-vacancy-information [name=sub_department_id]").append(
                    "<option value=" +
                        value.sub_department_id +
                        ">" +
                        value.sub_department +
                        "</option>"
                );
            });

            // Job Level
            $.each(response.data.job_level, function (key, value) {
                $("#form-vacancy-information [name=job_level_id]").append(
                    "<option value=" +
                        value.job_level_id +
                        ">" +
                        value.job_level_desc +
                        "</option>"
                );
            });

            // Job Type
            $.each(response.data.binar_job_type, function (key, value) {
                $("#form-vacancy-information [name=job_type_id]").append(
                    "<option value=" +
                        value.job_type_id +
                        ">" +
                        value.job_type_desc +
                        "</option>"
                );
            });

            // Job Func
            $.each(response.data.job_function, function (key, value) {
                $("#form-vacancy-information [name=job_func_id]").append(
                    "<option value=" +
                        value.job_func_id +
                        ">" +
                        value.job_func_desc +
                        "</option>"
                );
            });

            // All Address
            $.each(response.data.address, function (key, value) {
                $("#form-requirements [name=address_id]").append(
                    "<option value=" +
                        value.address_id +
                        ">" +
                        value.address_name +
                        "</option>"
                );
            });

            // Product
            $.each(response.data.product, function (key, value) {
                $("#form-vacancy-information [name=product_id]").append(
                    "<option value=" +
                        value.product_id +
                        ">" +
                        value.product_name +
                        "</option>"
                );
            });

            // approval
            arr_approval = response.data.approval

            recruitmentProcessRepeater()
            vacancyForm();
        },
    });
};

var isFormValid = function (rid, employer_id) {
    $.ajax({
        method: "POST",
        url: url_api + "/detail-user-req",
        dataType: "json",
        data: {
            employer_id: employer_id,
            req_id: rid,
        },
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
            if(response.meta.code === 200) {
                getMaster()
                $("#form-req").prop("hidden", false);
                
                vacancyForm(
                    response.data.req_id,
                    response.data.employer_id,
                    response.data.position,
                    response.data.name,
                    response.data.email,
                );
            } else {
                $("#already-submitted").show()
            }
        },
        error: function (error) {
            if(error.status === 402){
                $("#already-submitted").show()
            }
            $("#submit-resp").prop("hidden", false);
            $("#form-req").prop("hidden", true);
        },
    });
};

var sendRequesition = function (body) {
    $.ajax({
        method: "POST",
        url: url_media_lokal + "/job/requisition/user/request",
        dataType: "json",
        data: body,
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
            $("#sendRequest")
                .removeClass("spinner spinner-white spinner-right")
                .attr("disabled", false);
            
            $("#form-req").hide()
            if (response.meta.code === 200) {
                $("#form-submitted").show()
            }
        },
    })
}

$(document).ready(function () {
    if (!checkParams(["rid"])) switchPage("Add New Menu", url_media_lokal);
    else {
        var req_id = GetURLParameter("rid");
        var req_employerId = GetURLParameter("ep");

        tabSwitcher(
            ["vacancy-information-tab", "requirements-tab"],
            "first true"
        );
        formatCurrency();
        $(
            "#form-vacancy-information .select2, #form-requirements .select2"
        ).not(".approval").select2({
            width: "100%",
            allowClear: true,
        });
        $(".summernote").summernote(snOptions);
        $("#placement_date").datepicker({
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows,
            format: "mm/dd/yyyy",
            autoclose: true,
        });
        isFormValid(req_id, req_employerId);
    }
});

// Vacancy Form Preparer
function vacancyForm(
    req_id,
    employer_id,
    s_position,
    s_name,
    s_email
) {
    // Tab 1
    $("#form-vacancy-information").validate({
        ignore: [],
        rules: {
            vacancy_name: { required: true },
            job_func_id: { required: true },
            department_id: { required: true },
            job_level_id: { required: true },
            job_type_id: { required: true },
            job_kind_id: { required: true },
            city_id: { required: true },
            district_id: { required: true },
            reason_request: { required: true },
            product_id: { required: true },
            responsibility: { required: true },
            sub_department_id: { required: true },
            placement_date: {
                required: true,
            },
            duration: {
                required: true,
                number: true,
            },
            total_vacan: {
                required: true,
                number: true,
            },
            min_salary: {
                required: true,
                number: true,
                salaryLessThan: "#max_salary",
            },
            max_salary: {
                required: true,
                number: true,
                salaryGreaterThan: "#min_salary",
            },
        },
        messages: {
            vacancy_name: { required: "Position is required" },
            job_func_id: { required: "Job Function is required" },
            department_id: { required: "Department is required" },
            job_level_id: { required: "Job Level is required" },
            job_type_id: { required: "Job Type is required" },
            job_kind_id: { required: "Workplacement Type is required" },
            city_id: { required: "City is required" },
            district_id: { required: "District is required" },
            placement_date: { required: "Expected to Join Date is required" },
            duration: { required: "Length of Employment is required" },
            reason_request: { required: "Reason is required" },
            product_id: { required: "Product is required" },
            responsibility: { required: "Job Responsibilities is required" },
            sub_department_id: { required: "Field is required" },
            total_vacan: {
                required: "Number of Employee Needed is required",
                number: "Please enter a valid number",
            },
            min_salary: {
                required: "Minimum salary is required",
                number: "Please enter a valid number",
                salaryLessThan: "Min Salary must be less than Max Salary",
            },
            max_salary: {
                required: "Maximum salary is required",
                number: "Please enter a valid number",
                salaryGreaterThan: "Max Salary must be greater than Min Salary",
            },
        },
        errorPlacement: function (error, element) {
            $(element)
                .closest(".form-group")
                .find(".form-text")
                .html(error.html());
        },
        success: function (label, element) {
            $(element).closest(".form-group").find(".form-text").html("");
        },
        submitHandler: function (form, event) {
            event.preventDefault();

            tabUnlockNext("requirements", 1);
        },
    });

    // Tab 2
    $("#form-requirements").validate({
        ignore: [],
        rules: {
            gpa: {
                number: true,
                min: 0,
            },
            min_age: {
                number: true,
                min: 17,
                max: 80,
            },
            max_age: {
                number: true,
                min: 17,
                max: 80,
            },
            min_exp: {
                number: true,
                min: 0,
            },
            job_responsibilities: { required: true },
            department_type: { required: true },
            address_id: { required: true }
        },
        messages: {
            gpa_data: {
                number: "Please enter a valid number",
                min: "Minimum GPA is 0",
            },
            min_age: {
                number: "Please enter a valid number",
                min: "Minimum Age is 17 years",
                max: "Maximum Age is 80 years",
                lessThan: "Min age must be less than max age",
                required: 'Minimum Age is required'
            },
            max_age: {
                number: "Please enter a valid number",
                min: "Minimum Age is 17 years",
                max: "Maximum Age is 80 years",
                greaterThan: "Max age must be greater than min age",
                required: 'Maximum Age is required'
            },
            min_exp: {
                number: "Please enter a valid number",
                min: "Minimum Experience is 0 year",
                required: "Experience is required"
            },
            job_responsibilities: { required: "Responsibility is required" },
            department_type: { required: "Department is required" },
            address_id: { required: "Location is required" },
            gender: { required: "Gender is required" },
            educ_id: { required: "Education is required" },
            gpa: { required: "GPA is required" }
        },
        errorPlacement: function (error, element) {
            $(element)
                .closest(".form-group")
                .find(".form-text")
                .html(error.html());
        },
        success: function (label, element) {
            $(element).closest(".form-group").find(".form-text").html("");
        },
        submitHandler: function (form, event) {
            event.preventDefault();

            if (!$("#form-vacancy-information").valid()) {
                tabFocusInvalid("vacancy-information");
            } else {
                let vacancy = $(
                    "#form-vacancy-information, #form-requirements"
                ).serializeArray();

                vacancy.push(
                    {
                        name: "employer_id",
                        value: employer_id,
                    },
                    {
                        name: "req_id",
                        value: req_id,
                    },
                    {
                        name: "s_position",
                        value: s_position,
                    }, 
                    {
                        name: "s_name",
                        value: s_name,
                    }, 
                    {
                        name: "s_email",
                        value: s_email,
                    },
                )

                $("#sendRequest")
                    .addClass("spinner spinner-white spinner-right")
                    .attr("disabled", true);

                sendRequesition(vacancy)
            }
        },
    });

    // Validation trigger
    $(document).on("change keyup", "#form-vacancy-information .form-control, #form-requirements .form-control, #form-requirements .form-control-checkbox"
    , function (e) {
        $(this).valid();

        if ($(e.target).is("#min_age")) {
            if($(this).val() && $("#max_age").val()) {
                $(this).rules("add", {
                    lessThan: "#max_age"
                })
            } else {
                $(this).rules("remove", "lessThan")
            }
        }
        else if ($(e.target).is("#max_age")) {
            if($(this).val() && $("#min_age").val()) {
                $(this).rules("add", {
                    greaterThan: "#min_age",
                })
            } else {
                $(this).rules("remove", "greaterThan")
            }
        }
        else if ($(e.target).is("#min_salary")) $("#max_salary").valid();
        else if ($(e.target).is("#max_salary")) $("#min_salary").valid();
        else if ($(e.target).is("#f_gender")) {
            if(this.checked) {
                $("[name=gender]").rules("add", {
                    required: true,
                })
            } else {
                $("#form-requirements [name=gender]").rules("remove", "required")
                $("#form-requirements [name=gender]").closest(".form-group").find(".form-text").html("");
            }
        } else if ($(e.target).is("#f_age")) {
            if(this.checked) {
                $("[name=min_age]").rules("add", {
                    required: true,
                })
                $("[name=max_age]").rules("add", {
                    required: true,
                })
            } else {
                $("#form-requirements [name=min_age]").rules("remove", "required");
                $("#form-requirements [name=min_age]").closest(".form-group").find(".form-text").html("");
                $("#form-requirements [name=max_age]").rules("remove", "required");
                $("#form-requirements [name=max_age]").closest(".form-group").find(".form-text").html("");
            }
        } else if ($(e.target).is("#f_educ_id")) {
            if(this.checked) {
                $("[name=educ_id]").rules("add", {
                    required: true,
                })
            } else {
                $("#form-requirements [name=educ_id]").rules("remove", "required")
                $("#form-requirements [name=educ_id]").closest(".form-group").find(".form-text").html("");
            }
        } else if ($(e.target).is("#f_gpa")) {
            if(this.checked) {
                $("[name=gpa]").rules("add", {
                    required: true,
                })
            } else {
                $("#form-requirements [name=gpa]").rules("remove", "required")
                $("#form-requirements [name=gpa]").closest(".form-group").find(".form-text").html("");
            }
        } else if ($(e.target).is("#f_min_exp")) {
            if(this.checked) {
                $("[name=min_exp]").rules("add", {
                    required: true,
                })
            } else {
                $("#form-requirements [name=min_exp]").rules("remove", "required")
                $("#form-requirements [name=min_exp]").closest(".form-group").find(".form-text").html("");
            }
        }
    });

    // Form Preparation
    let min_salary = $("#min_salary");
    let max_salary = $("#max_salary");

    $("#check_nego").on("change", function (e) {
        if ($("#check_nego").is(":checked")) {
            min_salary.val("").attr("readonly", true);
            max_salary.val("").attr("readonly", true);

            min_salary.rules("remove", "required");
            max_salary.rules("remove", "required");
        } else {
            min_salary.attr("readonly", false);
            max_salary.attr("readonly", false);

            min_salary.rules("add", { required: true });
            max_salary.rules("add", { required: true });
        }

        min_salary.trigger("change");
        max_salary.trigger("change");
    });
    

    $("#form-vacancy-information [name=job_kind_id]").on(
        "change",
        function (e) {
            let el = $("#form-vacancy-information [name=address_id]");

            if ($(this).val() == 1 || $(this).val() == 3) {
                el.closest(".form-group").show();
                el.select2("enable");
                el.rules("add", { required: true });
                $("#f_address_id").prop("disabled", false);
            } else if ($(this).val() == 2) {
                el.closest(".form-group").hide();
                el.val("").trigger("change");
                el.select2("enable", false);
                $("#f_address_id").prop("disabled", true);
            }
        }
    );
}

// repeater approval
var recruitmentProcessRepeater = function () {
    let element = $("#approval_repeater");
    element.repeater({
        initEmpty: false,
        isFirstItemUndeletable: true,

        show: function () {
            $(this).slideDown();
            // $(".select2-container").remove()
            let approval = $(this).find(".form-control");
            initElement(approval);
        },

        hide: function (deleteElement) {
            $(this).slideUp(deleteElement);
        },
    });

    setTimeout(function () {
        element.find(".form-control").each(function () {
            let approval = this;
            initElement(approval);
        });
    }, 200);

    function initElement(el) {
        $(el).html("<option disabled selected></option>");
        $.each(arr_approval, function (key, value) {
            $(el).append(
                '<option value="' + value.id_user + "," + value.department_id + '">' +
                    value.name +
                "</option>"
            );
        });

        $(el).select2({ width: "100%" });
        $(el).rules("add", {
            required: true,
            notSameValue: ".form-control.approval",
            messages: {
                required: "Approval is required",
                notSameValue: "This approval is already selected",
            },
        });
    }
};