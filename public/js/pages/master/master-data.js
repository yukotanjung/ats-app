"use strict";

var url_whatsapp_template = "/about/add-whatsapp-template";
var url_master_remunerations_main = "/about/add-master-remunerations-main";
var url_master_remunerations_additional = "/about/add-master-remunerations-additional";
var url_carousel = "/about/add-carousel";
var url_candidate_scoring = "/about/add-candidate-scoring"

var getMaster = async function () {
    $.ajax({
        url: url_api + "/master/all-master-dynamic",
        type: "POST",
        data: {
            city: '1',
            department: '1',
        },
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + token)
        },
        success: function (response) {
            // City
            $.each(response.data.city, function (key, value) {
                if (value.city_id != 0) {
                    $("[name=city_id]").append(`<option value="` + value.city_id + `">` + value.city_name + `</option>`);
                }
            });

            // Department
            $.each(response.data.department, function (key, value) {
                $("[name=department_id]").append("<option value=" + value.department_id + ">" + value.department_desc + "</option>");
            })

            // getDataCompany();
        },
    });
};
var getDataCompany = function () {
    $.ajax({
        url: url_api + "/tools/account/get-company-profile",
        type: "POST",
        dataType: "json",
        beforeSend: function (xhr) {
            xhr.setRequestHeader("Authorization", "Bearer " + token);
        },
        success: function (response) {
            if (response.data.website != "" || response.data.website != null) {
                let website = response.data.website;
                website = !website.includes("https://") &&
                    !website.includes("http://") ?
                    "https://" + website :
                    website;
                $("#url-site").attr("href", website);
            }

            let phone = response.data.phone;
            let phone_country_code = response.data.phone_country_code;
            let phone_display = "+" + response.data.phone_country_code + response.data.phone;
            let phone_wa = response.data.phone_country_code + response.data.phone;

            // Company Details
            $("#company-logo").attr("src", url_logo_employer + "/" + response.data.employer_logo);
            $("#company-name").text(response.data.employer_name);
            $("#company-industry").text(" " + response.data.company_industry_desc);
            $("#company-address").text(" " + response.data.employer_address);
            $("#company-city").text(" " + response.data.city_name);
            $("#company-website").html(" <a style='color:inherit' href='" + response.data.website + "' target='_blank'>" + response.data.website + "</a>");
            $("#company-email").html(" <a style='color:inherit' href='mailto:" + response.data.employee_email + "' target='_blank'>" + response.data.employee_email + "</a>");
            $("#company-phone").html(" <a style='color:inherit' href='https://wa.me/" + phone_wa + "' target='_blank'>" + phone_display + "</a>");
            $("#title-company-name").attr("title", response.data.employer_name);
            $("#title-company-industry").attr("title", " " + response.data.company_industry_desc);
            $("#title-company-address").attr("title", " " + response.data.employer_address);
            $("#title-company-city").attr("title", " " + response.data.city_name);
            $("#title-company-website").attr("title", " " + response.data.website);
            $("#title-company-email").attr("title", " " + response.data.employee_email);
            $("#title-company-phone").attr("title", " " + phone_display);
            $("#employer_profile").summernote("code", response.data.employer_profile);
            // document.getElementById("com-profile-p").innerHTML = " " + response.data.employer_profile;

            // form edit company
            let employer_logo = response.data.employer_logo;

            $("#employer_name").val(response.data.employer_name);
            $("#em_city_id").val(response.data.city_id).trigger("change");
            $("#employee_email").val(response.data.employee_email);
            $("#website").val(response.data.website);
            $("#phone").val(phone);
            $("#employer_profile").val(response.data.employer_profile);
            $("#employer_address").val(response.data.employer_address);

            if (employer_logo != null && employer_logo != '') {
                $('#img-placeholder-logo').hide();
                $("#employer_logo_preview").css("background-image", "url('" + url_logo_employer + "/" + employer_logo + "')");
            }


            //BOD card
            let banner_bod = [];
            $.each(response.data.employer_banner_bod, function (key, value) {
                banner_bod.push(
                    `<div class='col-12 col-lg-4 m-0 mb-5'>
                        <div class='card border-radius-8 d-flex flex-column m-0 pt-4 pb-8 px-4'>
                            <a role='button' onclick='deleteBod(` + value.banner_id + `, "` + value.name + `")' class='bd_bod text-right mb-2'>
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14 14L8 8M14 8L8 14" stroke="#FF665E" stroke-width="2" stroke-linecap="round"/>
                                    <path d="M11 21C16.5228 21 21 16.5228 21 11C21 5.47715 16.5228 1 11 1C5.47715 1 1 5.47715 1 11C1 16.5228 5.47715 21 11 21Z" stroke="#FF665E" stroke-width="2"/>
                                </svg>
                            </a>
                            <div class='d-flex flex-column align-items-center w-100'>
                                <img class="rounded-circle fit-image bod-img mb-5" src="` +
                    url_photo_director +
                    "/" +
                    value.photo +
                    `" onError="this.onerror=null;this.src='` +
                    url_media_lokal +
                    `/media/candidate.png';" alt="Generic placeholder image" width="140" height="140">
                                <div class="d-flex flex-row justify-content-center mb-3 w-100">
                                    <span class="text-ellipsis text-color-main-text font-size-content-text-strong mr-2">` +
                    value.name +
                    `</span>
                                    <a role='button' data-toggle='modal' data-target='#modal-bod' onclick="editBod('` +
                    value.banner_id +
                    `', '` +
                    value.photo +
                    `', '` +
                    value.name +
                    `', '` +
                    value.email +
                    `', '` +
                    value.position +
                    `')">
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16.6719 1.28608C16.2617 0.875926 15.7053 0.645508 15.1252 0.645508C14.5451 0.645508 13.9888 0.875926 13.5785 1.28608L12.6144 2.25025L15.7077 5.34358L16.6719 4.37942C17.082 3.96919 17.3125 3.41285 17.3125 2.83275C17.3125 2.25265 17.082 1.69631 16.6719 1.28608ZM14.8235 6.22775L11.7302 3.13442L4.73021 10.1344C4.21592 10.6484 3.83786 11.2826 3.63021 11.9794L2.96355 14.2169C2.93136 14.3249 2.92896 14.4396 2.9566 14.5488C2.98424 14.658 3.04089 14.7577 3.12056 14.8374C3.20023 14.9171 3.29995 14.9737 3.40918 15.0014C3.5184 15.029 3.63307 15.0266 3.74105 14.9944L5.97855 14.3278C6.6754 14.1201 7.30951 13.742 7.82355 13.2277L14.8235 6.22775Z" fill="#0A84FF"/>
                                            <path d="M2.9375 3.77026C2.27446 3.77026 1.63857 4.03366 1.16973 4.5025C0.700892 4.97134 0.4375 5.60722 0.4375 6.27026V15.0203C0.4375 15.6833 0.700892 16.3192 1.16973 16.788C1.63857 17.2569 2.27446 17.5203 2.9375 17.5203H11.6875C12.3505 17.5203 12.9864 17.2569 13.4553 16.788C13.9241 16.3192 14.1875 15.6833 14.1875 15.0203V10.6453C14.1875 10.4795 14.1217 10.3205 14.0044 10.2033C13.8872 10.0861 13.7283 10.0203 13.5625 10.0203C13.3967 10.0203 13.2378 10.0861 13.1206 10.2033C13.0033 10.3205 12.9375 10.4795 12.9375 10.6453V15.0203C12.9375 15.3518 12.8058 15.6697 12.5714 15.9041C12.337 16.1386 12.019 16.2703 11.6875 16.2703H2.9375C2.60598 16.2703 2.28804 16.1386 2.05362 15.9041C1.8192 15.6697 1.6875 15.3518 1.6875 15.0203V6.27026C1.6875 5.93874 1.8192 5.6208 2.05362 5.38638C2.28804 5.15196 2.60598 5.02026 2.9375 5.02026H7.3125C7.47826 5.02026 7.63723 4.95442 7.75444 4.83721C7.87165 4.72 7.9375 4.56102 7.9375 4.39526C7.9375 4.2295 7.87165 4.07053 7.75444 3.95332C7.63723 3.83611 7.47826 3.77026 7.3125 3.77026H2.9375Z" fill="#0A84FF"/>
                                        </svg>
                                    </a>
                                </div>
                                <span class="text-ellipsis text-color-miscellanous font-size-content-label-medium">` +
                    value.position +
                    `</span>
                            </div>
                        </div>
                    </div>
                `
                );
            });
            // document.getElementById("banner-bod").innerHTML =
            //     banner_bod.join("");

            //BOD Comment Card
            let bod_comment = [];
            if (
                !response.data.employer_banner_comment ||
                response.data.employer_banner_comment === undefined ||
                response.data.employer_banner_comment.length == 0
            ) {
                bod_comment.push(`<div class='col-lg-12 text-center my-15'><span class="text-color-main-text sorting_disabled font-size-content-label-medium">Data is not Avaliable</span></div`);
            } else {
                $.each(
                    response.data.employer_banner_comment,
                    function (key, value) {
                        bod_comment.push(
                            `
                        <div class='col-12 col-lg-4 m-0 mb-5'>
                            <div class='card border-radius-8 d-flex flex-column m-0 pt-4 pb-8 px-4'>
                                <a role='button' onclick='deleteTestimony(` +
                            value.banner_id +
                            `)' class='bd_bod text-right mb-2'>
                                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M14 14L8 8M14 8L8 14" stroke="#FF665E" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M11 21C16.5228 21 21 16.5228 21 11C21 5.47715 16.5228 1 11 1C5.47715 1 1 5.47715 1 11C1 16.5228 5.47715 21 11 21Z" stroke="#FF665E" stroke-width="2"/>
                                    </svg>
                                </a>
                                <div class='d-flex flex-column align-items-center w-100'>
                                    <img class="rounded-circle fit-image bod-img mb-5" src="` +
                            url_photo_comment +
                            "/" +
                            value.photo +
                            `" onError="this.onerror=null;this.src='` +
                            url_media_lokal +
                            `/media/candidate.png';" alt="Generic placeholder image" width="140" height="140">
                                    <p class="text-color-main-text font-size-content-text text-center text-ellipsis-comment">` +
                            value.comment +
                            `</p>
                                    <div class="d-flex flex-row justify-content-center mb-3 w-100">
                                        <span class="text-ellipsis text-color-miscellanous font-size-content-text-medium mr-2">` +
                            value.name +
                            `</span>
                                        <a role='button' data-toggle='modal' data-target='#modal-comment' onclick="editTestimony('` +
                            value.banner_id +
                            `', '` +
                            value.photo +
                            `', '` +
                            value.name +
                            `', '` +
                            value.email +
                            `', '` +
                            value.position +
                            `', '` +
                            encodeURI(value.comment) +
                            `')">
                                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M16.6719 1.28608C16.2617 0.875926 15.7053 0.645508 15.1252 0.645508C14.5451 0.645508 13.9888 0.875926 13.5785 1.28608L12.6144 2.25025L15.7077 5.34358L16.6719 4.37942C17.082 3.96919 17.3125 3.41285 17.3125 2.83275C17.3125 2.25265 17.082 1.69631 16.6719 1.28608ZM14.8235 6.22775L11.7302 3.13442L4.73021 10.1344C4.21592 10.6484 3.83786 11.2826 3.63021 11.9794L2.96355 14.2169C2.93136 14.3249 2.92896 14.4396 2.9566 14.5488C2.98424 14.658 3.04089 14.7577 3.12056 14.8374C3.20023 14.9171 3.29995 14.9737 3.40918 15.0014C3.5184 15.029 3.63307 15.0266 3.74105 14.9944L5.97855 14.3278C6.6754 14.1201 7.30951 13.742 7.82355 13.2277L14.8235 6.22775Z" fill="#0A84FF"/>
                                                <path d="M2.9375 3.77026C2.27446 3.77026 1.63857 4.03366 1.16973 4.5025C0.700892 4.97134 0.4375 5.60722 0.4375 6.27026V15.0203C0.4375 15.6833 0.700892 16.3192 1.16973 16.788C1.63857 17.2569 2.27446 17.5203 2.9375 17.5203H11.6875C12.3505 17.5203 12.9864 17.2569 13.4553 16.788C13.9241 16.3192 14.1875 15.6833 14.1875 15.0203V10.6453C14.1875 10.4795 14.1217 10.3205 14.0044 10.2033C13.8872 10.0861 13.7283 10.0203 13.5625 10.0203C13.3967 10.0203 13.2378 10.0861 13.1206 10.2033C13.0033 10.3205 12.9375 10.4795 12.9375 10.6453V15.0203C12.9375 15.3518 12.8058 15.6697 12.5714 15.9041C12.337 16.1386 12.019 16.2703 11.6875 16.2703H2.9375C2.60598 16.2703 2.28804 16.1386 2.05362 15.9041C1.8192 15.6697 1.6875 15.3518 1.6875 15.0203V6.27026C1.6875 5.93874 1.8192 5.6208 2.05362 5.38638C2.28804 5.15196 2.60598 5.02026 2.9375 5.02026H7.3125C7.47826 5.02026 7.63723 4.95442 7.75444 4.83721C7.87165 4.72 7.9375 4.56102 7.9375 4.39526C7.9375 4.2295 7.87165 4.07053 7.75444 3.95332C7.63723 3.83611 7.47826 3.77026 7.3125 3.77026H2.9375Z" fill="#0A84FF"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `
                        );
                    }
                );
            }
            // document.getElementById("bod-comment").innerHTML = bod_comment.join("");

            companyPrep();
            hideLoadingAbout();
        },
    });
};

// var getDataTableCompany = (function () {
//     var departmentlist = async function () {
//         let ajax = {
//             type: "POST",
//             url: url_api_mika + "/tools/department-list",
//             beforeSend: function (xhr) {
//                 xhr.setRequestHeader("Authorization", "Bearer " + token);
//             },
//             data: function (data) {
//                 //
//             },
//             dataSrc: function (json) {
//                 let data = json.data;
//                 data.shift();

//                 return data;
//             }
//         };
//         let callback = null;
//         let columns = [{
//                 data: "",
//                 render: function (data, type, row, meta) {
//                     return meta.row + 1;
//                 },
//             },
//             {
//                 data: "department_desc",
//                 name: "department_desc",
//             },
//             {
//                 data: "department_desc",
//                 name: "department_desc",
//             },
//             {
//                 data: "flag",
//                 name: "flag",
//                 render: function (data, type, row) {
//                     let flag = "";

//                     switch (data) {
//                         case '0':
//                             flag = `<span class="text-color-primary-red text-nowrap font-weight-bold font-size-content-label-medium py-3 px-5 m-auto">
//                                     <i class="fas fa-circle icon-sm text-color-primary-red"></i>
//                                     Inactive
//                                 </span>`;
//                             break;
//                         case '1':
//                             flag = `<span class="text-color-primary-green-500 text-nowrap font-weight-bold font-size-content-label-medium py-3 px-5 m-auto">
//                                     <i class="fas fa-circle icon-sm text-color-primary-green-500"></i>
//                                     Active</
//                                 span>`;
//                             break;
//                         default:
//                             flag =
//                                 '<span class="font-size-content-label-medium py-3 px-5 m-auto">N/A</span>';
//                             break;
//                     }

//                     return flag;
//                 },
//             },
//             {
//                 data: "updated_at",
//                 name: "updated_at",
//                 render: function (data, type, row, meta) {
//                     if (data) {
//                         return moment(new Date(data)).format(
//                             "MMM D, YYYY HH:mm"
//                         );
//                     } else {
//                         return "-";
//                     }
//                 },
//             },
//         ];
//         let columnDefs = [{
//                 targets: [1],
//                 defaultContent: "-",
//                 orderable: false,
//                 searchable: false,
//                 className: "align-middle text-color-main-text font-size-content-label-medium",
//             },
//             {
//                 targets: [0, 2, 3],
//                 defaultContent: "-",
//                 orderable: false,
//                 searchable: false,
//                 className: "align-middle text-color-main-text font-size-content-label-medium text-center",
//             },
//         ];
//         let initComplete = null;

//         getDataTable(
//             "#table-department",
//             ajax,
//             callback,
//             columns,
//             columnDefs,
//             initComplete
//         );
//     };

//     return {
//         init: function () {
//             departmentlist();
//         },
//     };
// })();

// generate link
function clipboard(url) {
    navigator.clipboard.writeText(url);
    $("#modalGenerateLink").modal("toggle");
    $("#modalClipboardSuccess").modal("toggle");
    getLinkList()
}

function closeClipboard() {
    $("#modalClipboardSuccess").modal("toggle");
}

function generateLink() {
    $("#form-generate-link").validate({
        ignore: [],
        rules: {
            judul: {
                required: true
            },
        },
        messages: {
            judul: {
                required: "Title is required"
            },
        },
        errorPlacement: function (error, element) {
            $(element)
                .closest(".form-group")
                .find(".form-text")
                .html(error.html());
        },
        success: function (element) {
            $(element).closest(".form-group").find(".form-text").html("");
        },
        submitHandler: function (form, event) {
            event.preventDefault();
            var serializedData = $(form).serialize();

            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
            });

            $.ajax({
                url: url_media_lokal + "/about/generate-link",
                type: "post",
                data: serializedData,
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                    $("#btn-generate-link")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function (response) {
                    getLinkList()
                    $("#btn-generate-link")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                    navigator.clipboard.writeText(response.data);
                    $("#modalGenerateLink").modal("toggle");
                    $("#modalClipboardSuccess").modal("toggle");
                },
                error: function (xhr) {
                    $("#btn-generate-link")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                    Swal.fire({
                        heightAuto: false,
                        title: "Oops! Something wrong just happened!",
                        text: xhr.responseText,
                        icon: "error",
                        confirmButtonText: "Dismiss",
                    });
                },
            });
        },
    });
}
// end generate link

function companyPrep() {
    getDataTableCompany.init();

    // new KTImageInput('edit_logo_company');
    new KTImageInput("bod_image");
    new KTImageInput("comment_image");
    new KTImageInput("carousel_image");

    // funcAbout();
    // funcLocation();
    // funcUser();
    // funcBod();
    // funcTestimony();
    funcDepartment();
    // funcCareer();
    // funcWhatsappTemplate();
    // funcMasterRemunerations();
    // funCandidateScoring();
    generateLink();

    $('[data-toggle="tooltip"]').tooltip();
}

function hideLoadingAbout() {
    $("#loading-about").hide();
    $("#loading-tab-about").hide();
    $("#about").fadeIn(250);
    $("#tab-about").fadeIn(250);
}
