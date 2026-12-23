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
// var getLinkList = function() {
//     $.ajax({
//         url: url_api_mika + "/tools/all-event",
//         type: "GET",
//         dataType: "json",
//         beforeSend: function (xhr) {
//             xhr.setRequestHeader("Authorization", "Bearer " + token);
//         },
//         success: function (response) {
//             let tmp = [];
//             $.each(response.data, function (index, value) {
//             tmp.push(`
//                 <tr>
//                     <td class="w-5">${index + 1}</td>
//                     <td class="w-15">${value.judul}</td>
//                     <td class="w-60">${value.url}</td>
//                     <td class="w-20">
//                         <button class="btn btn-outline-primary" onClick="clipboard('${value.url}')">
//                         <i class="la la-clone text-primary"></i>
//                         Copy URL
//                         </button>
//                     </td>
//                 </tr>
//             `);
//             });
//             $("#table-link").html(tmp.join(""));
//         },
//     });
// };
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
            document.getElementById("com-profile-p").innerHTML = " " + response.data.employer_profile;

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
            document.getElementById("banner-bod").innerHTML =
                banner_bod.join("");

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
            document.getElementById("bod-comment").innerHTML = bod_comment.join("");

            companyPrep();
            hideLoadingAbout();
        },
    });
};

var getDataTableCompany = (function () {
    var locationlist = async function () {
        let ajax = {
            type: "GET",
            url: url_api + "/tools/location/employer-address",
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + token);
            },
        };
        let callback = null;
        let columns = [{
                data: "",
                render: function (data, type, row, meta) {
                    return meta.row + 1;
                },
            },
            {
                data: "address_name",
                name: "address_name",
            },
            {
                data: "address",
                name: "address",
                render: function (data, type, row, meta) {
                    let city = row['city_name'];
                    let address =
                        `<div class="d-flex flex-column">
                            <span class="text-color-main-text font-size-content-label-medium"> ` + data + `</span>
                            <span class="text-color-miscellanous font-size-content-label-medium"> ` + city + `</span>
                        </div>`;

                    return address;
                }
            },
            {
                data: "total_vacancy",
                name: "total_vacancy",
            },
            {
                data: "modified_date",
                name: "modified_date",
                render: function (data, type, row, meta) {
                    return moment(new Date(data)).format("MMM D, YYYY HH:mm");
                },
            },
            {
                data: "",
                render: function (data, type, row, meta) {
                    let address_id = row["address_id"];
                    let address_name = row["address_name"];
                    let address = row["address"];
                    let city_id = row["city_id"];

                    return (
                        `<div class="d-flex flex-row justify-content-center">
                            <button data-toggle='modal' data-target='#modal-location' data-id='` +
                        address_id +
                        `' data-name='` +
                        address_name +
                        `' data-address='` +
                        address +
                        `' data-city-id='` +
                        city_id +
                        `' class='be_address btn btn-primary btn-pill font-size-content-label-medium py-2 px-4 mr-2'>
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4.41999 20.5789C4.28125 20.5787 4.14408 20.5496 4.0172 20.4934C3.89031 20.4373 3.7765 20.3554 3.68299 20.2529C3.58779 20.1513 3.51514 20.0307 3.46982 19.899C3.42449 19.7674 3.40751 19.6276 3.41999 19.4889L3.66499 16.7949L14.983 5.48091L18.52 9.01691L7.20499 20.3299L4.51099 20.5749C4.48074 20.5777 4.45037 20.579 4.41999 20.5789V20.5789ZM19.226 8.30991L15.69 4.77391L17.811 2.65291C17.9039 2.55993 18.0142 2.48617 18.1355 2.43585C18.2569 2.38552 18.3871 2.35962 18.5185 2.35962C18.6499 2.35962 18.78 2.38552 18.9014 2.43585C19.0228 2.48617 19.1331 2.55993 19.226 2.65291L21.347 4.77391C21.44 4.86678 21.5137 4.97707 21.5641 5.09847C21.6144 5.21986 21.6403 5.34999 21.6403 5.48141C21.6403 5.61282 21.6144 5.74295 21.5641 5.86435C21.5137 5.98574 21.44 6.09603 21.347 6.18891L19.227 8.30891L19.226 8.30991V8.30991Z" fill="white"/>
                                </svg>
                            </button>

                            <button data-id='` +
                        address_id +
                        `' class='bd_address btn btn-danger btn-pill font-size-content-label-medium py-2 px-4'>
                                <svg width="18" height="18" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8 4H12C12 3.46957 11.7893 2.96086 11.4142 2.58579C11.0391 2.21071 10.5304 2 10 2C9.46957 2 8.96086 2.21071 8.58579 2.58579C8.21071 2.96086 8 3.46957 8 4ZM6 4C6 2.93913 6.42143 1.92172 7.17157 1.17157C7.92172 0.421427 8.93913 0 10 0C11.0609 0 12.0783 0.421427 12.8284 1.17157C13.5786 1.92172 14 2.93913 14 4H19C19.2652 4 19.5196 4.10536 19.7071 4.29289C19.8946 4.48043 20 4.73478 20 5C20 5.26522 19.8946 5.51957 19.7071 5.70711C19.5196 5.89464 19.2652 6 19 6H18.118L17.232 16.34C17.1468 17.3385 16.69 18.2686 15.9519 18.9463C15.2137 19.6241 14.2481 20.0001 13.246 20H6.754C5.75191 20.0001 4.78628 19.6241 4.04815 18.9463C3.31002 18.2686 2.85318 17.3385 2.768 16.34L1.882 6H1C0.734784 6 0.48043 5.89464 0.292893 5.70711C0.105357 5.51957 0 5.26522 0 5C0 4.73478 0.105357 4.48043 0.292893 4.29289C0.48043 4.10536 0.734784 4 1 4H6ZM13 10C13 9.73478 12.8946 9.48043 12.7071 9.29289C12.5196 9.10536 12.2652 9 12 9C11.7348 9 11.4804 9.10536 11.2929 9.29289C11.1054 9.48043 11 9.73478 11 10V14C11 14.2652 11.1054 14.5196 11.2929 14.7071C11.4804 14.8946 11.7348 15 12 15C12.2652 15 12.5196 14.8946 12.7071 14.7071C12.8946 14.5196 13 14.2652 13 14V10ZM8 9C7.73478 9 7.48043 9.10536 7.29289 9.29289C7.10536 9.48043 7 9.73478 7 10V14C7 14.2652 7.10536 14.5196 7.29289 14.7071C7.48043 14.8946 7.73478 15 8 15C8.26522 15 8.51957 14.8946 8.70711 14.7071C8.89464 14.5196 9 14.2652 9 14V10C9 9.73478 8.89464 9.48043 8.70711 9.29289C8.51957 9.10536 8.26522 9 8 9Z" fill="white"/>
                                </svg>
                            </button>
                        </div>
                    `
                    );
                },
            },
        ];
        let columnDefs = [{
                targets: [0, 3, 4, 5],
                defaultContent: "-",
                orderable: false,
                searchable: false,
                className: "align-middle text-color-main-text font-size-content-label-medium text-center",
            },
            {
                targets: [1, 2],
                defaultContent: "-",
                orderable: false,
                searchable: false,
                className: "align-middle text-color-main-text font-size-content-label-medium",
            },
        ];
        let initComplete = null;

        getDataTable(
            "#table-location",
            ajax,
            callback,
            columns,
            columnDefs,
            initComplete
        );
    };

    var userlist = async function () {
        let ajax = {
            type: "POST",
            url: url_api + "/tools/user-list/all-user-list",
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + token);
            },
        };
        let callback = null;
        let columns = [{
                data: "",
                render: function (data, type, row, meta) {
                    return meta.row + 1;
                },
            },
            {
                data: "name",
                name: "name",
            },
            {
                data: "email_user",
                name: "email_user",
            },
            {
                data: "mobile_phone",
                name: "mobile_phone",
            },
            {
                data: "user_position",
                name: "user_position",
            },
            {
                data: "flag",
                name: "flag",
                render: function (data, type, row) {
                    let flag = "";

                    switch (data) {
                        case 0:
                            flag = `<span class="text-color-primary-red text-nowrap font-weight-bold font-size-content-label-medium py-3 px-5 m-auto">
                                    <i class="fas fa-circle icon-sm text-color-primary-red"></i>
                                    Inactive
                                </span>`;
                            break;
                        case 1:
                            flag = `<span class="text-color-primary-green-500 text-nowrap font-weight-bold font-size-content-label-medium py-3 px-5 m-auto">
                                    <i class="fas fa-circle icon-sm text-color-primary-green-500"></i>
                                    Active
                                </span>`;
                            break;
                        default:
                            flag =
                                '<span class="font-size-content-label-medium py-3 px-5 m-auto">N/A</span>';
                            break;
                    }

                    return flag;
                },
            },
            {
                data: "login_date",
                name: "login_date",
                render: function (data, type, row, meta) {
                    if (data) {
                        return moment(new Date(data)).format(
                            "MMM D, YYYY HH:mm"
                        );
                    } else {
                        return "-";
                    }
                },
            },
            {
                data: "flag",
                render: function (data, type, row, meta) {
                    let uid = row["id_user"];
                    let name = row["name"];
                    let approval_user = row["approval_user"];
                    let btn_delete = "";

                    switch (data) {
                        case 0:
                            btn_delete =
                                `<button onclick='changeStatusUser(` + uid + `,1, "` + name + `")' class='btn btn-success btn-pill font-size-content-label-medium py-2 px-4'>
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4 12.001L10 18.001L20 6.00098" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>`;
                            break;
                        case 1:
                            btn_delete =
                                `<button onclick='changeStatusUser(` + uid + `,0, "` + name + `")' class='btn btn-danger btn-pill font-size-content-label-medium py-2 px-4'>
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3.21897 4.28146C3.14924 4.21173 3.09392 4.12894 3.05619 4.03783C3.01845 3.94673 2.99902 3.84907 2.99902 3.75046C2.99902 3.65184 3.01845 3.55419 3.05619 3.46308C3.09392 3.37197 3.14924 3.28919 3.21897 3.21946C3.2887 3.14973 3.37149 3.09441 3.4626 3.05667C3.5537 3.01894 3.65135 2.99951 3.74997 2.99951C3.84859 2.99951 3.94624 3.01894 4.03735 3.05667C4.12846 3.09441 4.21124 3.14973 4.28097 3.21946L12 10.94L19.719 3.21946C19.7887 3.14973 19.8715 3.09441 19.9626 3.05667C20.0537 3.01894 20.1514 2.99951 20.25 2.99951C20.3486 2.99951 20.4462 3.01894 20.5373 3.05667C20.6285 3.09441 20.7112 3.14973 20.781 3.21946C20.8507 3.28919 20.906 3.37197 20.9438 3.46308C20.9815 3.55419 21.0009 3.65184 21.0009 3.75046C21.0009 3.84907 20.9815 3.94673 20.9438 4.03783C20.906 4.12894 20.8507 4.21173 20.781 4.28146L13.0605 12.0005L20.781 19.7195C20.8507 19.7892 20.906 19.872 20.9438 19.9631C20.9815 20.0542 21.0009 20.1518 21.0009 20.2505C21.0009 20.3491 20.9815 20.4467 20.9438 20.5378C20.906 20.6289 20.8507 20.7117 20.781 20.7815C20.7112 20.8512 20.6285 20.9065 20.5373 20.9442C20.4462 20.982 20.3486 21.0014 20.25 21.0014C20.1514 21.0014 20.0537 20.982 19.9626 20.9442C19.8715 20.9065 19.7887 20.8512 19.719 20.7815L12 13.061L4.28097 20.7815C4.21124 20.8512 4.12846 20.9065 4.03735 20.9442C3.94624 20.982 3.84859 21.0014 3.74997 21.0014C3.65135 21.0014 3.5537 20.982 3.4626 20.9442C3.37149 20.9065 3.2887 20.8512 3.21897 20.7815C3.14924 20.7117 3.09392 20.6289 3.05619 20.5378C3.01845 20.4467 2.99902 20.3491 2.99902 20.2505C2.99902 20.1518 3.01845 20.0542 3.05619 19.9631C3.09392 19.872 3.14924 19.7892 3.21897 19.7195L10.9395 12.0005L3.21897 4.28146Z" fill="white"/>
                                    </svg>
                                </button>`;
                            break;
                        default:
                            break;
                    }

                    return (
                        `<div class="d-flex flex-row justify-content-center">
                        <div class="dropdown dropdown-inline">
                            <button type="button" class="btn btn-primary btn-pill font-size-content-label-medium py-2 px-4 mr-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4.41999 20.5789C4.28125 20.5787 4.14408 20.5496 4.0172 20.4934C3.89031 20.4373 3.7765 20.3554 3.68299 20.2529C3.58779 20.1513 3.51514 20.0307 3.46982 19.899C3.42449 19.7674 3.40751 19.6276 3.41999 19.4889L3.66499 16.7949L14.983 5.48091L18.52 9.01691L7.20499 20.3299L4.51099 20.5749C4.48074 20.5777 4.45037 20.579 4.41999 20.5789V20.5789ZM19.226 8.30991L15.69 4.77391L17.811 2.65291C17.9039 2.55993 18.0142 2.48617 18.1355 2.43585C18.2569 2.38552 18.3871 2.35962 18.5185 2.35962C18.6499 2.35962 18.78 2.38552 18.9014 2.43585C19.0228 2.48617 19.1331 2.55993 19.226 2.65291L21.347 4.77391C21.44 4.86678 21.5137 4.97707 21.5641 5.09847C21.6144 5.21986 21.6403 5.34999 21.6403 5.48141C21.6403 5.61282 21.6144 5.74295 21.5641 5.86435C21.5137 5.98574 21.44 6.09603 21.347 6.18891L19.227 8.30891L19.226 8.30991V8.30991Z" fill="white"/>
                                </svg>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right shadow-5 py-3 px-2">
                                <a href="#" class="dropdown-item text-color-text-hierarchy font-size-content-label-medium gap-8 border-radius-8 px-2" data-toggle="modal" data-target='#modal-user' onclick="editUser(` +
                        uid +
                        `)">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M2.333 14.048L14.57 1.81004C15.0534 1.34741 15.6988 1.09245 16.3679 1.09976C17.037 1.10707 17.6767 1.37608 18.1499 1.84917C18.6231 2.32226 18.8923 2.96183 18.8998 3.63093C18.9073 4.30003 18.6525 4.94547 18.19 5.42904L5.951 17.667C5.6718 17.9463 5.31619 18.1366 4.929 18.214L1 19L1.786 15.07C1.86345 14.6828 2.05378 14.3272 2.333 14.048V14.048Z" stroke="#777675" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M12.5 4.5L15.5 7.5" stroke="#777675" stroke-width="2"/>
                                    </svg>
                                    Edit
                                </a>
                                <button onclick="userAccess(` + uid + `)" class="dropdown-item text-color-text-hierarchy font-size-content-label-medium gap-8 border-radius-8 px-2">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21.6748 14.6649L20.1397 13.3524C20.2123 12.9071 20.2498 12.4524 20.2498 11.9978C20.2498 11.5431 20.2123 11.0884 20.1397 10.6431L21.6748 9.33057C21.7906 9.23144 21.8735 9.09942 21.9124 8.95205C21.9513 8.80468 21.9445 8.64895 21.8928 8.50557L21.8717 8.44463C21.4491 7.26344 20.8162 6.16846 20.0037 5.2126L19.9615 5.16338C19.863 5.04749 19.7316 4.96418 19.5847 4.92443C19.4379 4.88468 19.2824 4.89036 19.1389 4.94072L17.2334 5.61807C16.5303 5.0415 15.7451 4.58682 14.8967 4.26807L14.5287 2.27588C14.501 2.12598 14.4282 1.98807 14.3202 1.88048C14.2122 1.77289 14.074 1.70071 13.924 1.67354L13.8607 1.66182C12.6397 1.4415 11.3553 1.4415 10.1342 1.66182L10.0709 1.67354C9.9209 1.70071 9.78271 1.77289 9.6747 1.88048C9.56669 1.98807 9.49398 2.12598 9.46622 2.27588L9.0959 4.27744C8.25424 4.59626 7.47043 5.0507 6.77559 5.62275L4.85606 4.94072C4.71254 4.88996 4.55698 4.88408 4.41003 4.92385C4.26309 4.96362 4.13173 5.04716 4.0334 5.16338L3.99122 5.2126C3.17968 6.16914 2.54694 7.26393 2.12325 8.44463L2.10215 8.50557C1.99668 8.79853 2.0834 9.12666 2.32012 9.33057L3.87403 10.6571C3.80137 11.0978 3.76622 11.5478 3.76622 11.9954C3.76622 12.4454 3.80137 12.8954 3.87403 13.3337L2.32012 14.6603C2.20433 14.7594 2.12146 14.8914 2.08252 15.0388C2.04359 15.1861 2.05043 15.3419 2.10215 15.4853L2.12325 15.5462C2.54747 16.7274 3.17559 17.8173 3.99122 18.7782L4.0334 18.8274C4.13197 18.9433 4.26333 19.0266 4.41019 19.0664C4.55704 19.1061 4.7125 19.1005 4.85606 19.0501L6.77559 18.3681C7.47403 18.9423 8.2545 19.397 9.0959 19.7134L9.46622 21.7149C9.49398 21.8648 9.56669 22.0027 9.6747 22.1103C9.78271 22.2179 9.9209 22.2901 10.0709 22.3173L10.1342 22.329C11.3665 22.5505 12.6284 22.5505 13.8607 22.329L13.924 22.3173C14.074 22.2901 14.2122 22.2179 14.3202 22.1103C14.4282 22.0027 14.501 21.8648 14.5287 21.7149L14.8967 19.7228C15.7448 19.4048 16.5344 18.9487 17.2334 18.3728L19.1389 19.0501C19.2824 19.1009 19.438 19.1067 19.5849 19.067C19.7318 19.0272 19.8632 18.9437 19.9615 18.8274L20.0037 18.7782C20.8193 17.8149 21.4475 16.7274 21.8717 15.5462L21.8928 15.4853C21.9982 15.197 21.9115 14.8688 21.6748 14.6649ZM18.4756 10.9196C18.5342 11.2735 18.5647 11.6368 18.5647 12.0001C18.5647 12.3634 18.5342 12.7267 18.4756 13.0806L18.3209 14.0204L20.0717 15.5181C19.8063 16.1295 19.4712 16.7083 19.0732 17.2431L16.8982 16.472L16.1623 17.0767C15.6022 17.536 14.9787 17.897 14.3037 18.1501L13.4107 18.4853L12.9912 20.7587C12.3293 20.8337 11.661 20.8337 10.999 20.7587L10.5795 18.4806L9.69356 18.1407C9.02559 17.8876 8.4045 17.5267 7.84903 17.0696L7.11309 16.4626L4.92403 17.2407C4.52559 16.704 4.19278 16.1251 3.92559 15.5157L5.69512 14.004L5.54278 13.0665C5.48653 12.7173 5.45606 12.3563 5.45606 12.0001C5.45606 11.6415 5.48418 11.2829 5.54278 10.9337L5.69512 9.99619L3.92559 8.48447C4.19043 7.87275 4.52559 7.29619 4.92403 6.75947L7.11309 7.5376L7.84903 6.93057C8.4045 6.47354 9.02559 6.1126 9.69356 5.85947L10.5818 5.52432L11.0014 3.24619C11.66 3.17119 12.3326 3.17119 12.9936 3.24619L13.4131 5.51963L14.3061 5.85478C14.9787 6.10791 15.6045 6.46885 16.1647 6.92822L16.9006 7.53291L19.0756 6.76182C19.474 7.29853 19.8068 7.87744 20.074 8.48682L18.3232 9.98447L18.4756 10.9196ZM11.9998 7.64072C9.72168 7.64072 7.87481 9.4876 7.87481 11.7657C7.87481 14.0438 9.72168 15.8907 11.9998 15.8907C14.2779 15.8907 16.1248 14.0438 16.1248 11.7657C16.1248 9.4876 14.2779 7.64072 11.9998 7.64072ZM13.8561 13.622C13.6126 13.8661 13.3233 14.0598 13.0047 14.1917C12.6861 14.3236 12.3446 14.3913 11.9998 14.3907C11.299 14.3907 10.6404 14.1165 10.1436 13.622C9.8994 13.3785 9.70578 13.0892 9.57385 12.7706C9.44192 12.452 9.37427 12.1105 9.37481 11.7657C9.37481 11.0649 9.64903 10.4063 10.1436 9.90947C10.6404 9.4126 11.299 9.14072 11.9998 9.14072C12.7006 9.14072 13.3592 9.4126 13.8561 9.90947C14.1002 10.1529 14.2938 10.4423 14.4258 10.7608C14.5577 11.0794 14.6253 11.4209 14.6248 11.7657C14.6248 12.4665 14.3506 13.1251 13.8561 13.622Z" fill="#777675"/>
                                    </svg>
                                    Setting Access
                                </button>
                                <a href="#" class="bsaa_users dropdown-item text-color-text-hierarchy font-size-content-label-medium gap-8 border-radius-8 px-2" onclick='approveUser(` +
                        uid +
                        `,` +
                        (approval_user == 0 ? "1" : "0") +
                        `,
                        "` + name + `")'>
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9 3C9.74168 3 10.4667 3.21993 11.0834 3.63199C11.7001 4.04404 12.1807 4.62971 12.4645 5.31494C12.7484 6.00016 12.8226 6.75416 12.6779 7.48159C12.5333 8.20902 12.1761 8.8772 11.6517 9.40165C11.1272 9.9261 10.459 10.2833 9.73159 10.4279C9.00416 10.5726 8.25016 10.4984 7.56494 10.2145C6.87971 9.93072 6.29404 9.45007 5.88199 8.83339C5.46993 8.2167 5.25 7.49168 5.25 6.75C5.25 5.75544 5.64509 4.80161 6.34835 4.09835C7.05161 3.39509 8.00544 3 9 3ZM9 1.5C7.96165 1.5 6.94661 1.80791 6.08326 2.38478C5.2199 2.96166 4.54699 3.7816 4.14963 4.74091C3.75227 5.70022 3.6483 6.75582 3.85088 7.77422C4.05345 8.79262 4.55346 9.72808 5.28769 10.4623C6.02191 11.1965 6.95738 11.6966 7.97578 11.8991C8.99418 12.1017 10.0498 11.9977 11.0091 11.6004C11.9684 11.203 12.7883 10.5301 13.3652 9.66674C13.9421 8.80339 14.25 7.78835 14.25 6.75C14.25 5.35761 13.6969 4.02226 12.7123 3.03769C11.7277 2.05312 10.3924 1.5 9 1.5ZM16.5 22.5H15V18.75C15 17.7554 14.6049 16.8016 13.9017 16.0983C13.1984 15.3951 12.2446 15 11.25 15H6.75C5.75544 15 4.80161 15.3951 4.09835 16.0983C3.39509 16.8016 3 17.7554 3 18.75V22.5H1.5V18.75C1.5 17.3576 2.05312 16.0223 3.03769 15.0377C4.02226 14.0531 5.35761 13.5 6.75 13.5H11.25C12.6424 13.5 13.9777 14.0531 14.9623 15.0377C15.9469 16.0223 16.5 17.3576 16.5 18.75V22.5ZM18.75 12.135L16.8075 10.1925L15.75 11.25L18.75 14.25L24 9L22.9425 7.9425L18.75 12.135Z" fill="#777675"/>
                                    </svg>
                                    ${approval_user == 0 ? "Set as Approval" : "Unset Approval"}
                                </a>
                                <a href="#" class="dropdown-item text-color-text-hierarchy font-size-content-label-medium gap-8 border-radius-8 px-2" onclick="deleteUser(` +
                        uid +
                        `)">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8.4375 4.3125H8.25C8.35313 4.3125 8.4375 4.22812 8.4375 4.125V4.3125H15.5625V4.125C15.5625 4.22812 15.6469 4.3125 15.75 4.3125H15.5625V6H17.25V4.125C17.25 3.29766 16.5773 2.625 15.75 2.625H8.25C7.42266 2.625 6.75 3.29766 6.75 4.125V6H8.4375V4.3125ZM20.25 6H3.75C3.33516 6 3 6.33516 3 6.75V7.5C3 7.60313 3.08437 7.6875 3.1875 7.6875H4.60312L5.18203 19.9453C5.21953 20.7445 5.88047 21.375 6.67969 21.375H17.3203C18.1219 21.375 18.7805 20.7469 18.818 19.9453L19.3969 7.6875H20.8125C20.9156 7.6875 21 7.60313 21 7.5V6.75C21 6.33516 20.6648 6 20.25 6ZM17.1398 19.6875H6.86016L6.29297 7.6875H17.707L17.1398 19.6875Z" fill="#777675"/>
                                    </svg>
                                    Delete User
                                </a>
                            </div>
                        </div>
                        ` +
                        btn_delete +
                        `
                    </div>`
                    );
                },
            },
        ];
        let columnDefs = [{
                targets: [1, 2, 3, 4],
                defaultContent: "-",
                orderable: false,
                searchable: false,
                className: "align-middle text-color-main-text font-size-content-label-medium",
            },
            {
                targets: [0, 5, 6, 7],
                defaultContent: "-",
                orderable: false,
                searchable: false,
                className: "align-middle text-color-main-text font-size-content-label-medium text-center",
            },
        ];
        let initComplete = null;

        getDataTable(
            "#table-users",
            ajax,
            callback,
            columns,
            columnDefs,
            initComplete
        );
    };

    var departmentlist = async function () {
        let ajax = {
            type: "GET",
            url: url_api + "/tools/department/list-department",
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + token);
            },
        };
        let callback = null;
        let columns = [{
                data: "",
                render: function (data, type, row, meta) {
                    return meta.row + 1;
                },
            },
            {
                data: "icon",
                name: "icon",
                render: function (data, type, row, meta) {
                    let department_desc = row["department_desc"];

                    return (
                        `<div class="d-flex align-content-center w-auto">
                            <iconify-icon class="icon-list icon-lg text-color-primary-blue-500" icon="` + (data == "" || data == null ? "simple-line-icons:doc" : data) + `"></iconify-icon>
                            <span class="text-color-main-text font-size-content-label-medium ml-3">` + department_desc + `</span>
                        </div>`);
                },
            },
            {
                data: "head_name",
                name: "head_name",
                render: function (data, type, row, meta) {
                    let head_email = row["head_email"];

                    return (
                        `<span class="font-weight-bold">` +
                        data +
                        `</span><br><span>` +
                        head_email +
                        `</span>`
                    );
                },
            },
            {
                data: "flag",
                name: "flag",
                render: function (data, type, row) {
                    let flag = "";

                    switch (data) {
                        case 0:
                            flag = `<span class="text-color-primary-red text-nowrap font-weight-bold font-size-content-label-medium py-3 px-5 m-auto">
                                    <i class="fas fa-circle icon-sm text-color-primary-red"></i>
                                    Inactive
                                </span>`;
                            break;
                        case 1:
                            flag = `<span class="text-color-primary-green-500 text-nowrap font-weight-bold font-size-content-label-medium py-3 px-5 m-auto">
                                    <i class="fas fa-circle icon-sm text-color-primary-green-500"></i>
                                    Active</
                                span>`;
                            break;
                        default:
                            flag =
                                '<span class="font-size-content-label-medium py-3 px-5 m-auto">N/A</span>';
                            break;
                    }

                    return flag;
                },
            },
            {
                data: "flag",
                name: "flag",
                render: function (data, type, row) {
                    let department_id = row["department_id"];
                    let department_desc = row["department_desc"];
                    let head_name = row["head_name"];
                    let head_email = row["head_email"];
                    let icon = row["icon"];
                    let btn_2 = "";

                    switch (data) {
                        case 0:
                            btn_2 =
                                `<button onclick='changeFlag(` + department_id + `, 1, "` + encodeURI(department_desc) + `")' class='bd_department btn btn-success btn-pill font-size-content-label-medium py-2 px-4'>
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 12.001L10 18.001L20 6.00098" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>`;
                            break;
                        case 1:
                            btn_2 =
                                `<button onclick='changeFlag(` + department_id + `, 0, "` + encodeURI(department_desc) + `")' class='bd_department btn btn-danger btn-pill font-size-content-label-medium py-2 px-4'>
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3.21897 4.28198C3.14924 4.21225 3.09392 4.12946 3.05619 4.03835C3.01845 3.94724 2.99902 3.84959 2.99902 3.75098C2.99902 3.65236 3.01845 3.55471 3.05619 3.4636C3.09392 3.37249 3.14924 3.28971 3.21897 3.21998C3.2887 3.15025 3.37149 3.09493 3.4626 3.05719C3.5537 3.01945 3.65135 3.00003 3.74997 3.00003C3.84859 3.00003 3.94624 3.01945 4.03735 3.05719C4.12846 3.09493 4.21124 3.15025 4.28097 3.21998L12 10.9405L19.719 3.21998C19.7887 3.15025 19.8715 3.09493 19.9626 3.05719C20.0537 3.01945 20.1514 3.00003 20.25 3.00003C20.3486 3.00003 20.4462 3.01945 20.5373 3.05719C20.6285 3.09493 20.7112 3.15025 20.781 3.21998C20.8507 3.28971 20.906 3.37249 20.9438 3.4636C20.9815 3.55471 21.0009 3.65236 21.0009 3.75098C21.0009 3.84959 20.9815 3.94724 20.9438 4.03835C20.906 4.12946 20.8507 4.21225 20.781 4.28198L13.0605 12.001L20.781 19.72C20.8507 19.7897 20.906 19.8725 20.9438 19.9636C20.9815 20.0547 21.0009 20.1524 21.0009 20.251C21.0009 20.3496 20.9815 20.4472 20.9438 20.5384C20.906 20.6295 20.8507 20.7122 20.781 20.782C20.7112 20.8517 20.6285 20.907 20.5373 20.9448C20.4462 20.9825 20.3486 21.0019 20.25 21.0019C20.1514 21.0019 20.0537 20.9825 19.9626 20.9448C19.8715 20.907 19.7887 20.8517 19.719 20.782L12 13.0615L4.28097 20.782C4.21124 20.8517 4.12846 20.907 4.03735 20.9448C3.94624 20.9825 3.84859 21.0019 3.74997 21.0019C3.65135 21.0019 3.5537 20.9825 3.4626 20.9448C3.37149 20.907 3.2887 20.8517 3.21897 20.782C3.14924 20.7122 3.09392 20.6295 3.05619 20.5384C3.01845 20.4472 2.99902 20.3496 2.99902 20.251C2.99902 20.1524 3.01845 20.0547 3.05619 19.9636C3.09392 19.8725 3.14924 19.7897 3.21897 19.72L10.9395 12.001L3.21897 4.28198Z" fill="white"/>
                                </svg>
                            </button>`;
                            break;
                        default:
                            break;
                    }

                    return (
                        `<div class="d-flex flex-row justify-content-center">
                            <button type="button" class="be_department btn btn-primary btn-pill font-size-content-label-medium py-2 px-4 mr-2" data-toggle='modal' data-target='#modal-department' onclick="editDepartment('` + department_id + `', '` + department_desc + `', '` + head_name + `', '` + head_email + `', '` + icon + `')">
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4.41999 20.5789C4.28125 20.5787 4.14408 20.5496 4.0172 20.4934C3.89031 20.4373 3.7765 20.3554 3.68299 20.2529C3.58779 20.1513 3.51514 20.0307 3.46982 19.899C3.42449 19.7674 3.40751 19.6276 3.41999 19.4889L3.66499 16.7949L14.983 5.48091L18.52 9.01691L7.20499 20.3299L4.51099 20.5749C4.48074 20.5777 4.45037 20.579 4.41999 20.5789V20.5789ZM19.226 8.30991L15.69 4.77391L17.811 2.65291C17.9039 2.55993 18.0142 2.48617 18.1355 2.43585C18.2569 2.38552 18.3871 2.35962 18.5185 2.35962C18.6499 2.35962 18.78 2.38552 18.9014 2.43585C19.0228 2.48617 19.1331 2.55993 19.226 2.65291L21.347 4.77391C21.44 4.86678 21.5137 4.97707 21.5641 5.09847C21.6144 5.21986 21.6403 5.34999 21.6403 5.48141C21.6403 5.61282 21.6144 5.74295 21.5641 5.86435C21.5137 5.98574 21.44 6.09603 21.347 6.18891L19.227 8.30891L19.226 8.30991V8.30991Z" fill="white"/>
                                </svg>
                            </button>
                            ` + btn_2 + `
                        </div>`);
                },
            },
        ];
        let columnDefs = [{
                targets: [1, 2],
                defaultContent: "-",
                orderable: false,
                searchable: false,
                className: "align-middle text-color-main-text font-size-content-label-medium",
            },
            {
                targets: [0, 3, 4],
                defaultContent: "-",
                orderable: false,
                searchable: false,
                className: "align-middle text-color-main-text font-size-content-label-medium text-center",
            },
        ];
        let initComplete = null;

        getDataTable(
            "#table-department",
            ajax,
            callback,
            columns,
            columnDefs,
            initComplete
        );
    };

    // var whatsapplist = async function () {
    //     let ajax = {
    //         type: "POST",
    //         url: url_api  + "/tools/whatsapp-template/list-whatsapp-template",
    //         data: {
    //             flag: "1"
    //         },
    //         beforeSend: function (xhr) {
    //             xhr.setRequestHeader("Authorization", "Bearer " + token);
    //         },
    //     }

    //     let callback = null;
    //     let columns = [
    //         {
    //             data: "",
    //             render: function (data, type, row, meta) {
    //                 return meta.row + 1;
    //             },
    //         },
    //         {
    //             data: "title",
    //             name: "title",
    //         },
    //         {
    //             data: "message",
    //             name: "message",
    //         },
    //         {
    //             data: "flag",
    //             name: "flag",
    //             render: function (data, type, row) {
    //                 let whatsapp_id = row["whatsapp_id"]
    //                 let title = row["title"];
    //                 let message = row["message"];

    //                 return (
    //                     `
    //                     <div class="d-flex flex-row justify-content-center">
    //                         <button type="button" class="be_department btn btn-primary btn-pill font-size-content-label-medium py-2 px-4 mr-2" data-toggle='modal' data-target='#modal-whatsapp'
    //                         onclick="editTemplateWhatsapp('${whatsapp_id}','${title}','${encodeURI(message)}')"
    //                         >
    //                             <svg width="19" height="19" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    //                                 <path d="M4.41999 20.5789C4.28125 20.5787 4.14408 20.5496 4.0172 20.4934C3.89031 20.4373 3.7765 20.3554 3.68299 20.2529C3.58779 20.1513 3.51514 20.0307 3.46982 19.899C3.42449 19.7674 3.40751 19.6276 3.41999 19.4889L3.66499 16.7949L14.983 5.48091L18.52 9.01691L7.20499 20.3299L4.51099 20.5749C4.48074 20.5777 4.45037 20.579 4.41999 20.5789V20.5789ZM19.226 8.30991L15.69 4.77391L17.811 2.65291C17.9039 2.55993 18.0142 2.48617 18.1355 2.43585C18.2569 2.38552 18.3871 2.35962 18.5185 2.35962C18.6499 2.35962 18.78 2.38552 18.9014 2.43585C19.0228 2.48617 19.1331 2.55993 19.226 2.65291L21.347 4.77391C21.44 4.86678 21.5137 4.97707 21.5641 5.09847C21.6144 5.21986 21.6403 5.34999 21.6403 5.48141C21.6403 5.61282 21.6144 5.74295 21.5641 5.86435C21.5137 5.98574 21.44 6.09603 21.347 6.18891L19.227 8.30891L19.226 8.30991V8.30991Z" fill="white"/>
    //                             </svg>
    //                         </button>
    //                         <button data-id='${whatsapp_id}' class='bd_whatsapp btn btn-danger btn-pill font-size-content-label-medium py-2 px-4'>
    //                             <svg width="18" height="18" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
    //                                 <path d="M8 4H12C12 3.46957 11.7893 2.96086 11.4142 2.58579C11.0391 2.21071 10.5304 2 10 2C9.46957 2 8.96086 2.21071 8.58579 2.58579C8.21071 2.96086 8 3.46957 8 4ZM6 4C6 2.93913 6.42143 1.92172 7.17157 1.17157C7.92172 0.421427 8.93913 0 10 0C11.0609 0 12.0783 0.421427 12.8284 1.17157C13.5786 1.92172 14 2.93913 14 4H19C19.2652 4 19.5196 4.10536 19.7071 4.29289C19.8946 4.48043 20 4.73478 20 5C20 5.26522 19.8946 5.51957 19.7071 5.70711C19.5196 5.89464 19.2652 6 19 6H18.118L17.232 16.34C17.1468 17.3385 16.69 18.2686 15.9519 18.9463C15.2137 19.6241 14.2481 20.0001 13.246 20H6.754C5.75191 20.0001 4.78628 19.6241 4.04815 18.9463C3.31002 18.2686 2.85318 17.3385 2.768 16.34L1.882 6H1C0.734784 6 0.48043 5.89464 0.292893 5.70711C0.105357 5.51957 0 5.26522 0 5C0 4.73478 0.105357 4.48043 0.292893 4.29289C0.48043 4.10536 0.734784 4 1 4H6ZM13 10C13 9.73478 12.8946 9.48043 12.7071 9.29289C12.5196 9.10536 12.2652 9 12 9C11.7348 9 11.4804 9.10536 11.2929 9.29289C11.1054 9.48043 11 9.73478 11 10V14C11 14.2652 11.1054 14.5196 11.2929 14.7071C11.4804 14.8946 11.7348 15 12 15C12.2652 15 12.5196 14.8946 12.7071 14.7071C12.8946 14.5196 13 14.2652 13 14V10ZM8 9C7.73478 9 7.48043 9.10536 7.29289 9.29289C7.10536 9.48043 7 9.73478 7 10V14C7 14.2652 7.10536 14.5196 7.29289 14.7071C7.48043 14.8946 7.73478 15 8 15C8.26522 15 8.51957 14.8946 8.70711 14.7071C8.89464 14.5196 9 14.2652 9 14V10C9 9.73478 8.89464 9.48043 8.70711 9.29289C8.51957 9.10536 8.26522 9 8 9Z" fill="white"/>
    //                             </svg>
    //                         </button>
    //                     </div>`
    //                 );
    //             }
    //         }

    //     ]
    //     let columnDefs = [
    //         {
    //             targets: [1, 2],
    //             defaultContent: "-",
    //             orderable: false,
    //             searchable: false,
    //             className:
    //                 "align-middle text-color-main-text font-size-content-label-medium",
    //         },
    //         {
    //             targets: [0],
    //             defaultContent: "-",
    //             orderable: false,
    //             searchable: false,
    //             className:
    //                 "align-middle text-color-main-text font-size-content-label-medium text-center",
    //         },
    //     ];
    //     let initComplete = null;

    //     getDataTable(
    //         "#table-whatsapp",
    //         ajax,
    //         callback,
    //         columns,
    //         columnDefs,
    //         initComplete
    //     );
    // };

    // var remunerationlist = async function () {
    //     let $select_dept = $("#select_dept");
    //     let $select_level = $("#select_lvl");
    //     let $select_tag = $("#select_tag");

    //     let ajax = {
    //         type: "POST",
    //         url: url_api + "/offering/list-child-remuneration",
    //         data: function (data) {
    //             data.department = $select_dept.val();
    //             data.level = $select_level.val();
    //             data.type = $select_tag.val();
    //         },
    //         beforeSend: function (xhr) {
    //             xhr.setRequestHeader("Authorization", "Bearer " + token);
    //         },
    //     };
    //     let callback = null;
    //     let columns = [
    //         {
    //             data: "",
    //             render: function (data, type, row, meta) {
    //                 return meta.row + 1;
    //             },
    //         },
    //         {
    //             data: "type",
    //             name: "type",
    //             render: function (data, type, row) {
    //                 let other_name = row["other_name"]
    //                 let name = row["name"]

    //                 return (
    //                     `<span>
    //                         ${data == "a" ?
    //                             other_name ? other_name : "-"
    //                             :
    //                             name ? name : "-"}
    //                     </span>`
    //                 )
    //             }
    //         },
    //         {
    //             data: "value",
    //             name: "value",
    //             render: function (data, type, row) {

    //                 return (
    //                     $("<span/>").html(data).text()
    //                 )
    //             }
    //         },
    //         {
    //             data: "department_id",
    //             name: "department_id",
    //             render: function(data, type, row) {
    //                 let department_desc = row["department_desc"]
    //                 return (
    //                     `<span>
    //                         ${data ? department_desc : "All Department (Except Already Defined)"}
    //                     </span>`
    //                 )
    //             }
    //         },
    //         {
    //             data: "job_level_id",
    //             name: "job_level_id",
    //             render: function (data, type, row) {
    //                 let job_level_desc = row["job_level_desc"]
    //                 let grade = row["grade"]
    //                 let tmp = ""

    //                 data == 0 ? tmp = "0 - All Level" : tmp = `${grade} - ${job_level_desc}`

    //                 return (
    //                     `<span>
    //                         ${tmp}
    //                     </span>`
    //                 )
    //             }
    //         },
    //         {
    //             data: "",
    //             render: function (data, type, row) {
    //                 let id_child_remuneration = row["id_child_remuneration"]
    //                 let id_parent_remuneration = row["id_parent_remuneration"]
    //                 let value = row["value"]
    //                 let department_id = row["department_id"]
    //                 let job_level_id = row["job_level_id"]
    //                 let tag = row["type"]
    //                 let other_name = row["other_name"]

    //                 return (
    //                     `
    //                     <div class="d-flex flex-row justify-content-center">
    //                         <button type="button" class="be_department btn btn-primary btn-pill font-size-content-label-medium py-2 px-4 mr-2" data-toggle='modal' data-target='#modal-master-remunerations'
    //                         onclick="editMasterRemuneration('${id_child_remuneration}',
    //                             '${id_parent_remuneration}',
    //                             '${value}',
    //                             '${department_id}',
    //                             '${job_level_id}',
    //                             '${other_name}',
    //                             '${tag}')"
    //                         >
    //                             <svg width="19" height="19" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    //                                 <path d="M4.41999 20.5789C4.28125 20.5787 4.14408 20.5496 4.0172 20.4934C3.89031 20.4373 3.7765 20.3554 3.68299 20.2529C3.58779 20.1513 3.51514 20.0307 3.46982 19.899C3.42449 19.7674 3.40751 19.6276 3.41999 19.4889L3.66499 16.7949L14.983 5.48091L18.52 9.01691L7.20499 20.3299L4.51099 20.5749C4.48074 20.5777 4.45037 20.579 4.41999 20.5789V20.5789ZM19.226 8.30991L15.69 4.77391L17.811 2.65291C17.9039 2.55993 18.0142 2.48617 18.1355 2.43585C18.2569 2.38552 18.3871 2.35962 18.5185 2.35962C18.6499 2.35962 18.78 2.38552 18.9014 2.43585C19.0228 2.48617 19.1331 2.55993 19.226 2.65291L21.347 4.77391C21.44 4.86678 21.5137 4.97707 21.5641 5.09847C21.6144 5.21986 21.6403 5.34999 21.6403 5.48141C21.6403 5.61282 21.6144 5.74295 21.5641 5.86435C21.5137 5.98574 21.44 6.09603 21.347 6.18891L19.227 8.30891L19.226 8.30991V8.30991Z" fill="white"/>
    //                             </svg>
    //                         </button>
    //                         <button data-id='${id_child_remuneration}' data-value='${value}' class='bd_master_remuneration btn btn-danger btn-pill font-size-content-label-medium py-2 px-4'>
    //                             <svg width="18" height="18" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
    //                                 <path d="M8 4H12C12 3.46957 11.7893 2.96086 11.4142 2.58579C11.0391 2.21071 10.5304 2 10 2C9.46957 2 8.96086 2.21071 8.58579 2.58579C8.21071 2.96086 8 3.46957 8 4ZM6 4C6 2.93913 6.42143 1.92172 7.17157 1.17157C7.92172 0.421427 8.93913 0 10 0C11.0609 0 12.0783 0.421427 12.8284 1.17157C13.5786 1.92172 14 2.93913 14 4H19C19.2652 4 19.5196 4.10536 19.7071 4.29289C19.8946 4.48043 20 4.73478 20 5C20 5.26522 19.8946 5.51957 19.7071 5.70711C19.5196 5.89464 19.2652 6 19 6H18.118L17.232 16.34C17.1468 17.3385 16.69 18.2686 15.9519 18.9463C15.2137 19.6241 14.2481 20.0001 13.246 20H6.754C5.75191 20.0001 4.78628 19.6241 4.04815 18.9463C3.31002 18.2686 2.85318 17.3385 2.768 16.34L1.882 6H1C0.734784 6 0.48043 5.89464 0.292893 5.70711C0.105357 5.51957 0 5.26522 0 5C0 4.73478 0.105357 4.48043 0.292893 4.29289C0.48043 4.10536 0.734784 4 1 4H6ZM13 10C13 9.73478 12.8946 9.48043 12.7071 9.29289C12.5196 9.10536 12.2652 9 12 9C11.7348 9 11.4804 9.10536 11.2929 9.29289C11.1054 9.48043 11 9.73478 11 10V14C11 14.2652 11.1054 14.5196 11.2929 14.7071C11.4804 14.8946 11.7348 15 12 15C12.2652 15 12.5196 14.8946 12.7071 14.7071C12.8946 14.5196 13 14.2652 13 14V10ZM8 9C7.73478 9 7.48043 9.10536 7.29289 9.29289C7.10536 9.48043 7 9.73478 7 10V14C7 14.2652 7.10536 14.5196 7.29289 14.7071C7.48043 14.8946 7.73478 15 8 15C8.26522 15 8.51957 14.8946 8.70711 14.7071C8.89464 14.5196 9 14.2652 9 14V10C9 9.73478 8.89464 9.48043 8.70711 9.29289C8.51957 9.10536 8.26522 9 8 9Z" fill="white"/>
    //                             </svg>
    //                         </button>
    //                     </div>`
    //                 );
    //             }
    //         }
    //     ];

    //     let columnDefs = [
    //         {
    //             targets: [1, 2, 3, 4],
    //             defaultContent: "-",
    //             orderable: false,
    //             searchable: false,
    //             className:
    //                 "align-middle text-color-main-text font-size-content-label-medium",
    //         },
    //         {
    //             targets: [0],
    //             defaultContent: "-",
    //             orderable: false,
    //             searchable: false,
    //             className:
    //                 "align-middle text-color-main-text font-size-content-label-medium text-center",
    //         },
    //     ];
    //     let initComplete = null;

    //     getDataTable(
    //         "#table-remunerations",
    //         ajax,
    //         callback,
    //         columns,
    //         columnDefs,
    //         initComplete
    //     );

    //     $("#select_dept, #select_lvl, #select_tag").change(function() {
    //         refreshDataRemuneration();
    //     });
    // };

    // var candidatescoringlist = async function () {
    //     let ajax = {
    //         type: "POST",
    //         url: url_api + "/score/all-item",
    //         data: function (data) {
    //             data.section_id = 26
    //         },
    //         beforeSend: function (xhr) {
    //             xhr.setRequestHeader("Authorization", "Bearer " + token);
    //         },
    //     };
    //     let callback = null;
    //     let columns = [
    //         {
    //             data: "",
    //             render: function (data, type, row, meta) {
    //                 return meta.row + 1;
    //             },
    //         },
    //         {
    //             data: "item_name",
    //             name: "item_name",
    //         },
    //         {
    //             data: "",
    //             render: function (data, type, row) {
    //                 let item_id = row["item_id"]
    //                 let item_name = row["item_name"]
    //                 return (
    //                     `
    //                     <div class="d-flex flex-row justify-content-center">
    //                         <button type="button" class="be_department btn btn-primary btn-pill font-size-content-label-medium py-2 px-4 mr-2" data-toggle='modal' data-target='#modal-candidate-scoring' onClick="editCandidateScoring('${item_id}','${item_name}')">
    //                             <svg width="19" height="19" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    //                                 <path d="M4.41999 20.5789C4.28125 20.5787 4.14408 20.5496 4.0172 20.4934C3.89031 20.4373 3.7765 20.3554 3.68299 20.2529C3.58779 20.1513 3.51514 20.0307 3.46982 19.899C3.42449 19.7674 3.40751 19.6276 3.41999 19.4889L3.66499 16.7949L14.983 5.48091L18.52 9.01691L7.20499 20.3299L4.51099 20.5749C4.48074 20.5777 4.45037 20.579 4.41999 20.5789V20.5789ZM19.226 8.30991L15.69 4.77391L17.811 2.65291C17.9039 2.55993 18.0142 2.48617 18.1355 2.43585C18.2569 2.38552 18.3871 2.35962 18.5185 2.35962C18.6499 2.35962 18.78 2.38552 18.9014 2.43585C19.0228 2.48617 19.1331 2.55993 19.226 2.65291L21.347 4.77391C21.44 4.86678 21.5137 4.97707 21.5641 5.09847C21.6144 5.21986 21.6403 5.34999 21.6403 5.48141C21.6403 5.61282 21.6144 5.74295 21.5641 5.86435C21.5137 5.98574 21.44 6.09603 21.347 6.18891L19.227 8.30891L19.226 8.30991V8.30991Z" fill="white"/>
    //                             </svg>
    //                         </button>
    //                     </div>`
    //                 );
    //             }
    //         }
    //     ];

    //     let columnDefs = [
    //         {
    //             targets: [1, 2],
    //             defaultContent: "-",
    //             orderable: false,
    //             searchable: false,
    //             className:
    //                 "align-middle text-color-main-text font-size-content-label-medium",
    //         },
    //         {
    //             targets: [0],
    //             defaultContent: "-",
    //             orderable: false,
    //             searchable: false,
    //             className:
    //                 "align-middle text-color-main-text font-size-content-label-medium text-center",
    //         },
    //     ];
    //     let initComplete = null;

    //     getDataTable(
    //         "#table-candidate-scoring",
    //         ajax,
    //         callback,
    //         columns,
    //         columnDefs,
    //         initComplete
    //     );

    //     $("#select_dept, #select_lvl, #select_tag").change(function() {
    //         refreshDataRemuneration();
    //     });
    // };

    // var selectdepartmentlist = async function () {
    //     $.ajax({
    //         url: url_api + "/tools/department/list-department",
    //         type: "GET",
    //         dataType: "json",
    //         beforeSend: function(xhr) {
    //             xhr.setRequestHeader('Authorization', 'Bearer ' + token);
    //         },
    //         success: function(data) {
    //             $.each(data.data, function(key, value) {
    //                 $(".select-dept").append("<option value=" + value.department_id + ">" + value.department_desc + "</option>");
    //             });
    //             $(".select-dept").attr("disabled", false);
    //         },
    //         error: function(jqXHR, textStatus, errorThrown) {
    //             console.error('Error selecting department list:', textStatus, errorThrown);
    //         }
    //     });
    // };

    // var selectlevellist = async function () {
    //     $.ajax({
    //         url: url_api + "/master/all-job-level",
    //         type: "GET",
    //         dataType: "json",
    //         beforeSend: function(xhr) {
    //             xhr.setRequestHeader('Authorization', 'Bearer ' + token);
    //         },
    //         success: function(data) {
    //             $.each(data.data, function(key, value) {
    //                 $(".select-level").append("<option value=" + value.job_level_id + ">" + value.grade + " - " + value.job_level_desc + "</option>");
    //             });
    //             $(".select-level").attr("disabled", false);
    //         },
    //     });
    // };

    // var selectitemlist = async function () {
    //     $.ajax({
    //         url: url_api + "/offering/list-parent-remuneration",
    //         type: "GET",
    //         dataType: "json",
    //         beforeSend: function(xhr) {
    //             xhr.setRequestHeader('Authorization', 'Bearer ' + token);
    //         },
    //         success: function(data) {
    //             $.each(data.data, function(key, value) {
    //                 $(".select-item").append("<option value=" + value.id_parent_remuneration + ">" + value.name + "</option>");
    //             });
    //             $(".select-item").attr("disabled", false);
    //         },
    //     });
    // };

    return {
        init: function () {
            locationlist();
            userlist();
            departmentlist();
            // whatsapplist();
            // selectdepartmentlist();
            // remunerationlist();
            // selectlevellist();
            // selectitemlist();
            // candidatescoringlist();
        },
    };
})();

$(document).ready(function () {
    pageTools(null, [
        [url_media_lokal, "Dashboard"],
        ["#", "Company"],
    ]);

    $(".select2").select2({
        width: "100%"
    });
    $('.summernote').summernote(snOptions);

    getMaster();
});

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
    // getLinkList();
    getDataTableCompany.init();

    // new KTImageInput('edit_logo_company');
    new KTImageInput("bod_image");
    new KTImageInput("comment_image");
    new KTImageInput("carousel_image");

    funcAbout();
    funcLocation();
    funcUser();
    funcBod();
    funcTestimony();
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
