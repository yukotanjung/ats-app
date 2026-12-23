"use strict";

var getLifeAt = async function() {
    $.ajax({
        url: url_api + "/content/detail-content",
        type: "POST",
        data: {
            type_id: 1
        },
        beforeSend: function (xhr) {
            xhr.setRequestHeader("Authorization", "Bearer " + token);
        },
        success: function(response) {
            if(response.data.length > 0) {
                const { 
                    title_eng,
                    title_indo,
                    desc_eng,
                    desc_indo,
                    content_id,
                    type_id
                } = response.data[0]
                $("#submit_lifeAt").data("id", content_id)
                $(".lifeAt_title_eng").text(title_eng)
                $(".lifeAt_title_id").text(title_indo)
                $(".lifeAt_desc_eng").text(desc_eng)
                $(".lifeAt_desc_id").text(desc_indo)
                $("#lifeAt_title_english").val(title_eng)
                $("#lifeAt_title_indo").val(title_indo)
                $("#lifeAt_desc_english").summernote("code", desc_eng)
                $("#lifeAt_desc_indo").summernote("code", desc_indo)
            }
        }
    })
};
var getJobList = async function() {
    $.ajax({
        url: url_api + "/content/detail-content",
        type: "POST",
        data: {
            type_id: 2
        },
        beforeSend: function (xhr) {
            xhr.setRequestHeader("Authorization", "Bearer " + token);
        },
        success: function(response) {
            if(response.data.length > 0) {
                const { 
                    title_eng,
                    title_indo,
                    desc_eng,
                    desc_indo,
                    content_id,
                    type_id
                } = response.data[0]
                $("#submit_jobList").data("id", content_id)
                $(".jobList_title_eng").text(title_eng)
                $(".jobList_title_id").text(title_indo)
                $(".jobList_desc_eng").text(desc_eng)
                $(".jobList_desc_id").text(desc_indo)
                $("#jobList_title_english").val(title_eng)
                $("#jobList_title_indo").val(title_indo)
                $("#jobList_desc_english").summernote("code", desc_eng)
                $("#jobList_desc_indo").summernote("code", desc_indo)
            }
        }
    })
};
var getCarousel = async function() {
    $.ajax({
        url: url_api + "/content/detail-content",
        type: "POST",
        data: {
            type_id: 3
        },
        beforeSend: function (xhr) {
            xhr.setRequestHeader("Authorization", "Bearer " + token);
        },
        success: async function(response) {
            $("#carousel-item").html("")
            if(response.data.length > 0) {
                await response.data.forEach((carousel, index) => {
                    const { file, title_eng, desc_eng, content_id, title_indo, desc_indo, type_id } = carousel;
                    $("#carousel-item").append(
                        `<div class="col-4 p-5">
                            <div class="card card-custom overlay border">
                                <div class="card-body p-0 w-100">
                                    <div class="overlay-wrapper rounded overflow-hidden">
                                        <div class="d-flex justify-content-center align-items-center" style="height: 330px !important; width: 100%;">
                                            <img src="${file ? url_content + file : ""}" alt="img-carousel" class="${file ? 'w-100 h-100' : 'w-auto h-auto' }"/>
                                        </div>
                                        <div class="p-3">
                                            <h5>${title_eng}</h5>
                                            <p>${desc_eng}</p>
                                        </div>
                                    </div>
                                    <div class="overlay-layer rounded align-items-start justify-content-end pt-5 pr-5">
                                        <button class="btn btn-primary mr-3 btn-shadow" style="height: fit-content;" data-toggle='modal' data-target='#modal-carousel' 
                                        onclick="editCarousel(
                                            '${type_id}',
                                            '${content_id}',
                                            '${title_indo}',
                                            '${title_eng}',
                                            '${desc_indo}',
                                            '${desc_eng}',
                                            '${file}'
                                        )"  >
                                            <i class="la la-edit text-white"></i>
                                            Edit
                                        </button>
                                        <button data-id="${content_id}" class="bd_carousel btn btn-light-danger btn-shadow" style="height: fit-content;">
                                            <i class="la la-trash"></i>
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>`
                    );
                });
            }
            $("#carousel-item").append(
                    `<div class="p-5 col-4">
                        <div class="card card-custom overlay border">
                            <div class="card-body p-0 w-100">
                                <div class="overlay-wrapper rounded">
                                    <div class="d-flex justify-content-center align-items-center" style="height: 330px; width: 100%; margin: auto; background: #e6e5e5;">
                                        <i class="la la-image icon-10x h-auto"></i>
                                    </div>
                                    <div class="p-3">
                                        <h5>Title</h5>
                                        <p>Description</p>
                                    </div>
                                </div>
                                <div class="overlay-layer rounded">
                                    <button class="btn btn-primary btn-shadow" style="height: fit-content;" data-toggle="modal" data-target="#modal-carousel">
                                        <i class="la la-plus text-white"></i>
                                        Add New
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>`
                );
        }
    })
};
var getVideoProfile = async function() {
    $.ajax({
        url: url_api + "/content/detail-content",
        type: "POST",
        data: {
            type_id: 4
        },
        beforeSend: function (xhr) {
            xhr.setRequestHeader("Authorization", "Bearer " + token);
        },
        success: async function(response) {
            $("#video_profile").html("")
            $(".edit_video").html("")
            if(response.data.length > 0) {
                const { url, content_id, type_id } = response.data[0]
                function getId(url) {
                    const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/;
                    const match = url.match(regExp);
                
                    return (match && match[2].length === 11)
                      ? match[2]
                      : null;
                }
                const videoId = await getId(url);
                $("#video_profile").append('<iframe style="width: 100%;" height="350" src="//www.youtube.com/embed/' + videoId + '" frameborder="0" allowfullscreen></iframe>')
                $(".edit_video").append(`<button class="btn btn-primary px-15" data-toggle="modal" data-target="#modal-video-profile" onClick="editVideoProfile('${content_id}','${type_id}','${url}')"><i class="la la-edit"></i>Edit</button>`)
            }
        }
    })
};
var getCareersideContent = function() {
    getLifeAt();
    getJobList();
    getCarousel();
    getVideoProfile();
};

$(document).ready(function () {
    // funcCareer();
    getCareersideContent();
});

// Tab Careerside Content
function funcCareer() {
    // action lifeAt
    let hideEditLifeAt = () => {
        $(".title_lifeAt").show();
        $(".desc_lifeAt").show();
        $(".title_lifeAt_edit").hide();
        $(".desc_lifeAt_edit").hide();
    }
    let showEditLifeAt = () => {
        $(".title_lifeAt").hide();
        $(".desc_lifeAt").hide();
        $(".title_lifeAt_edit").show();
        $(".desc_lifeAt_edit").show();
    }
    $("#button_edit_lifeAt").click(() => {
        showEditLifeAt();
    })
    $("#button_cancel_lifeAt").click(() => {
        hideEditLifeAt();
    })
    $("#submit_lifeAt").click(() => {
        $.ajax({
            url: url_media_lokal + "/about/update-careerside-content",
            type: "post",
            data: {
                type_id: 1,
                content_id: $("#submit_lifeAt").data("id"),
                title_eng: $("#lifeAt_title_english").val(),
                title_indo:  $("#lifeAt_title_indo").val(),
                desc_eng: $("#lifeAt_desc_english").summernote("code"),
                desc_indo: $("#lifeAt_desc_indo").summernote("code"),
            },
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + token);
                $("#submit_lifeAt")
                    .addClass("spinner spinner-white spinner-right")
                    .attr("disabled", true);
            },
            success: function(response) {
                $("#submit_lifeAt")
                    .removeClass("spinner spinner-white spinner-right")
                    .attr("disabled", false);
                getLifeAt();
                hideEditLifeAt();
            }
        })
    })
    // end action lifeAt

    // action jobList
    let showEditJobList = () => {
        $(".title_jobList").hide();
        $(".desc_jobList").hide();
        $(".title_jobList_edit").show();
        $(".desc_jobList_edit").show();
    }
    let hideEditJobList = () => {
        $(".title_jobList").show();
        $(".desc_jobList").show();
        $(".title_jobList_edit").hide();
        $(".desc_jobList_edit").hide();
    }
    $("#button_edit_jobList").click(() => {
        showEditJobList();
    })
    $("#button_cancel_jobList").click(() => {
        hideEditJobList();
    })
    $("#submit_jobList").click(() => {
        $.ajax({
            url: url_media_lokal + "/about/update-careerside-content",
            type: "post",
            data: {
                type_id: 2,
                content_id: $("#submit_jobList").data("id"),
                title_eng: $("#jobList_title_english").val(),
                title_indo:  $("#jobList_title_indo").val(),
                desc_eng: $("#jobList_desc_english").summernote("code"),
                desc_indo: $("#jobList_desc_indo").summernote("code"),
            },
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + token);
                $("#submit_jobList")
                    .addClass("spinner spinner-white spinner-right")
                    .attr("disabled", true);
            },
            success: function(response) {
                $("#submit_jobList")
                    .removeClass("spinner spinner-white spinner-right")
                    .attr("disabled", false);
                getJobList();
                hideEditJobList();
            }
        })
    })
    // end action jobList

    // action carousel
    let deletePhotoCarousel = () => {
        $.ajax({
            url: url_media_lokal + "/upload-file/carousel/remove",
            type: "POST",
            data: { filename: $("#carousel_photo_name").val() },
            success: function (response) {
                $("#carousel_photo_name").val("");
            },
        });
    }
    $("#carousel_image").on("change", function () {
        var data = new FormData();
        var files = $("#carousel_photo").get(0).files;
        if (files.length > 0) {
            $("#img-placeholder-carousel").hide();
            data.append("file", files[0]);

            if($("#carousel_photo_name").val()) {
                deletePhotoCarousel();
            }
            $.ajax({
                ignore: [],
                url: url_media_lokal + "/upload-file/carousel",
                type: "POST",
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                success: function (response) {
                    $("#carousel_photo_name").val(response);
                },
            });
        } else {
            $("#img-placeholder-carousel").show();
        }
    });
    $("#carousel_image_remove").on("click", function () {
        var img = $("#carousel_photo_name").val();
        $("#img-placeholder-carousel").show();

        if (img) {
            $.ajax({
                url: url_media_lokal + "/upload-file/carousel/remove",
                type: "POST",
                data: { filename: img },
                success: function (response) {
                    $("#carousel_photo_name").val("");
                },
            });
        }
    });
    $("#form-carousel").validate({
        ignore: [],
        rules: {
            title_indo: { required: true },
            title_eng: { required: true },
            desc_indo: { required: true },
            desc_eng: { required: true },
        },
        messages: {
            title_indo: { required: "Title is required" },
            title_eng: { required: "Title (in english) is required" },
            desc_indo: { required: "Description is required" },
            desc_eng: { required: "Description (in english) is required" },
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
                url: url_media_lokal + url_carousel,
                type: "POST",
                data: serializedData,
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                    $("#btn-submit-carousel")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function () {
                    var type = $("#btn-submit-carousel").html();

                    closeModal();
                    if (type == "Create") {
                        getToast(
                            "company",
                            "Carousel Content has been Added!",
                            "Success add carousel content",
                            "success"
                        );
                    } else {
                        getToast(
                            "company",
                            "Carousel Content has been Edited",
                            "Success edit carousel content",
                            "success"
                        );
                    }
                    getCarousel();
                    $("#btn-submit-carousel")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                },
                error: function (xhr) {
                    $("#btn-submit-carousel")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                    Swal.fire({
                        title: "Oops! Something wrong just happened!",
                        text: xhr.responseText,
                        icon: "error",
                        confirmButtonText: "Dismiss",
                    });
                },
            });
        },
    });
    $("#modal-carousel").on("hidden.bs.modal", function () {
        url_carousel = "/about/add-carousel"
        $("#carousel_image_remove").trigger("click");
        $("#form-carousel").find("input,textarea").val("").trigger("change");
        $("#modal-comment .modal-title").html("Add Carusel");
        $("#btn-submit-carousel").html("Create");
        hideLoadingCarousel();
    });
    $("#carousel-item").on("click", ".bd_carousel", function (e) {
        var content_id = $(this).data("id");

        Swal.fire({
            heightAuto: false,
            title: "Are you sure want to delete this carousel?",
            text: "You cannot undo when you deleted the carousel",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes",
        }).then(function (result) {
            if (result.isConfirmed) {
                var showLoadingSwal = function () {
                    Swal.fire({
                        heightAuto: false,
                        title: "Please Wait !",
                        html: "<div class='spinner-border my-8' role='status'><span class='sr-only'>Processing Data...</span></div>",
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        onBeforeOpen: () => {
                            Swal.showLoadingSwal();
                        },
                    });
                };
                showLoadingSwal();
            }
            if (result.value) {
                $.ajaxSetup({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                            "content"
                        ),
                    },
                });
                $.ajax({
                    type: "POST",
                    url: url_media_lokal + "/about/delete-carousel",
                    data: { content_id: content_id },
                    beforeSend: function (xhr) {
                        xhr.setRequestHeader(
                            "Authorization",
                            "Bearer " + token
                        );
                    },
                    success: function (data) {
                        swal.close();
                        getToast(
                            "company",
                            "Carousel Content has been Deleted!",
                            "Success delete carousel content",
                            "success"
                        );
                        getCarousel();
                    },
                    error: function (xhr) {
                        errorSwal();
                    },
                });
            }
        });
    });
    // end action carousel

    // action video profile
    $("#form-video-profile").validate({
        ignore: [],
        rules: {
            url: { required: true },
        },
        messages: {
            url: { required: "URL is required" },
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
                url: url_media_lokal + "/about/update-careerside-content",
                type: "POST",
                data: serializedData,
                beforeSend: function (xhr) {
                    xhr.setRequestHeader("Authorization", "Bearer " + token);
                    $("#btn-submit-video-profile")
                        .addClass("spinner spinner-white spinner-right")
                        .attr("disabled", true);
                },
                success: function () {
                    closeModal();
                    getToast(
                        "company",
                        "Success Update Data!",
                        "Success Update URL Video!",
                        "success"
                    );
                    getVideoProfile();
                    $("#btn-submit-video-profile")
                        .removeClass("spinner spinner-white spinner-right")
                        .attr("disabled", false);
                },
                error: function (xhr) {
                    $("#btn-submit-video-profile")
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
    // end action video profile
}

function editCarousel(
    type_id,
    content_id,
    title_indo,
    title_eng,
    desc_indo,
    desc_eng,
    file
) {
    showLoadingTemplateWhatsapp();
    url_carousel = "/about/update-careerside-content"
    $("#modal-carousel .modal-title").html("Edit Carousel");
    $("#btn-submit-carousel").html("Update");

    $("#form-carousel [name=type_id]").val(type_id);
    $("#form-carousel [name=content_id]").val(content_id);
    $("#form-carousel [name=title_indo]").val(title_indo);
    $("#form-carousel [name=title_eng]").val(title_eng);
    $("#form-carousel [name=desc_indo]").val(desc_indo);
    $("#form-carousel [name=desc_eng]").val(desc_eng);
    if (file != 'null' && file != '') {
        $("#img-placeholder-carousel").hide();
        $("#carousel_photo_preview").css(
            "background-image",
            `url('${url_content + file}')`
        );
    } else {
        $("#img-placeholder-carousel").show();
    }
    hideLoadingCarousel();
}

function editVideoProfile(
    content_id,
    type_id,
    url
) {
    $("#form-video-profile [name='content_id']").val(content_id)
    $("#form-video-profile [name='type_id']").val(type_id)
    $("#form-video-profile [name='url']").val(url)
}

function hideLoadingCarousel() {
    $("#loading-carousel").hide();
    $("#form-carousel").show("slow");
}
// end Careerside Content