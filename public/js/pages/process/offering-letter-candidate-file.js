"use strixt";

$(document).ready(function() {
    if (!checkParams(['cid'])) switchPage('Add New Menu', url_media_lokal);
    else {
        var cid = GetURLParameter('cid');

        pageTools(url_media_lokal + '/process/offering-letter', [
            [url_media_lokal, 'Dashboard'],
            ['#', 'Process'],
            [url_media_lokal + '/process/offering-letter', 'Offering Letter'],
            ['#', 'Candidate File'],
        ]);
        
        getCandidateDocument(cid);
    }
});

function newTab(url){
    window.open(url)
}


// Get candidate documents
function getCandidateDocument(cid) {
    $('#nav_tab_offering_letter, #myTabContent').empty();

    $("#loading-doc").show();
    
    $.ajax({
        url: url_api + "/offering/get-document",
        type: "POST",
        data: { candidate_id: decryptParameterURL(cid) },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            // var no = 0;
            // var navWidth = 100 / response.data.length;
            var ext;

            $("#loading-doc").hide();

            var no = 0;
            var navWidth = 100 / response.data.length;

            if (response.data.length > 0) {
                $(response.data).each(function(key, val) {
                    console.log(val, "value")
                    no++;
                    var classActive = no == 1 ? 'active' : '';
                    var view = '';

                    ext = val.file?.split('.').pop();
                    if(val.file != ""){
                        if(ext == 'pdf'){
                            view = `<iframe style="width: 100%;height: 400px !important;" src="` + url_document + `/` + val.file + `" class="iframe-cv"></iframe>
                                    <div class="d-flex justify-content-center py-6">
                                        <a href="#" id="`+no+`" onclick="uploadFile('` + cid + `', '` + `', '` + val.category + `')" class=" text-center btn btn-primary text-white border-radius-8 font-size-content-label-medium w-25">Edit</a>
                                    </div>`
                        }else{
                            view = `<div class="my-6">
                                        <div class="d-flex justify-content-center py-8"> <img src='`+ url_document + `/` + val.file +`' class="w-50 h-50 style="object-fit: contain; background: none;"/> </div>
                                        <div class="d-flex justify-content-center py-6">
                                            <a type="button" href="#" onclick="newTab('`+ url_document + `/` + val.file +`')" class=" text-center btn btn-primary text-white border-radius-8 font-size-content-label-medium mx-5 w-25">Download</a>
                                            <a type="button" href="#" onclick="uploadFile('` + cid + `', '` + `', '` + val.category + `')" class=" text-center btn btn-outline-primary border-radius-8 font-size-content-label-medium w-25">Edit</a>
                                        </div>
                                <div>`
                        }
                    }else{
                        view = `<div class="my-6">
                                    <div class="d-flex justify-content-center py-6">
                                        <a type="button" href="#" onclick="uploadFile('` + cid + `', '` + coid + `', '` + val.category + `')" class=" text-center btn btn-outline-primary border-radius-8 font-size-content-label-medium w-25">Upload Document</a>
                                    </div>
                                <div>`
                    }
                 

                    $('#nav_tab_offering_letter').append(`
                        <li class="nav-item" style="width:` + navWidth + `% !important">
                            <button class="nav-link text-muted font-weight-normal font-size-sm bg-transparent ` + classActive + `" data-toggle="tab" href="#tab_` + no + `">
                                <table style="width:100%;text-align:left;font-size:9px">
                                    <tr>
                                        <td style="width:10%">
                                            <div class="tab-box-number-wrapper">
                                                <div class="tab-box-number">` + no + `</div>
                                            </div>
                                        </td>
                                        <td style="width:80%;line-height: 1.1">
                                            <b class="tab-title">` + val.category.toUpperCase() + `</b>
                                            <p class="tab-desc">File Uploaded</p>
                                        </td>
                                        <td style="width:10%">
                                            <svg width="20" height="20" viewBox="0 0 31 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M30.1569 15C30.1569 18.9782 28.6122 22.7936 25.8628 25.6066C23.1133 28.4196 19.3842 30 15.4959 30C11.6076 30 7.87852 28.4196 5.12906 25.6066C2.37959 22.7936 0.834961 18.9782 0.834961 15C0.834961 11.0218 2.37959 7.20644 5.12906 4.3934C7.87852 1.58035 11.6076 0 15.4959 0C19.3842 0 23.1133 1.58035 25.8628 4.3934C28.6122 7.20644 30.1569 11.0218 30.1569 15ZM22.8814 9.31875C22.7505 9.18528 22.5946 9.0802 22.4231 9.00978C22.2516 8.93936 22.068 8.90505 21.8832 8.9089C21.6984 8.91275 21.5163 8.95468 21.3478 9.03219C21.1792 9.1097 21.0276 9.22119 20.9021 9.36L14.5375 17.6569L10.7018 13.7306C10.4412 13.4822 10.0966 13.347 9.74054 13.3534C9.38446 13.3598 9.04471 13.5074 8.79289 13.7651C8.54106 14.0227 8.39681 14.3703 8.39053 14.7346C8.38425 15.099 8.51642 15.4515 8.75921 15.7181L13.6083 20.6812C13.739 20.8147 13.8945 20.9198 14.0657 20.9904C14.2369 21.0609 14.4203 21.0955 14.6048 21.092C14.7893 21.0885 14.9713 21.047 15.1398 20.97C15.3084 20.893 15.46 20.782 15.5857 20.6438L22.9015 11.2875C23.1509 11.0222 23.2887 10.6674 23.2853 10.2993C23.2819 9.9312 23.1375 9.57916 22.8832 9.31875H22.8814Z" fill="#49A35B"/>
                                            </svg>
                                        </td>
                                    </tr>
                                </table>
                            </button>
                        </li>
                    `);

                    $('#myTabContent').append(`
                                <div class="tab-pane fade show ` + classActive + `" id="tab_` + no + `" role="tabpanel" aria-labelledby="tab_` + no + `">
                                    <div class="card card-custom card-fit card-border" style="border-top:none">
                                        <div class="card-body p-0">
                                           `+view+`
                                        </div>
                                    </div>
                                </div>
                            `);

                });
            }
            
        }
    });
}
