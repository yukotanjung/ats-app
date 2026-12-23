"use strict";

$(document).ready(function() {
    if (!checkParams(['id', 'iid'])) switchPage('Add New Menu', url_media_lokal);
    else {
        var id = GetURLParameter('id'),
            iid = GetURLParameter('iid');

        pageTools(url_media_lokal + '/process/interview', [
            [url_media_lokal, 'Dashboard'],
            ['#', 'Process'],
            [url_media_lokal + '/process/interview', 'Interview'],
            ['#', 'Candidate Scoring'],
        ]);
        getSection(iid, id);

        $('#selectSection').on('submit', function(e) {
            e.preventDefault();

            let sid = $(this).find('input[name="id_section"]:checked').val();
            let url = url_media_lokal + '/process/interview/scoring/form?sid=' + sid + '&iid=' + iid + '&id=' + id;

            $('#modalSelectForm').modal('toggle');
            switchPage('Add New Submenu', url);
        });

        $("#modalSelectForm").on("hidden.bs.modal", function() {
            $('#selectSection input[name="id_section"]').prop('checked', false);
            $('#selectSection').find(':submit').prop("disabled", true);
        });
    }
});

// Get all sections
function getSection(iid, id) {
    $.ajax({
        method: "post",
        url: url_api + '/score/all-section',
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function(response) {
            let sections = [];

            $.each(response.data, function(index, value) {
                let date = moment(new Date(value.updated_at)).format('D/MM/YYYY');

                sections.push(`
                    <div class="form-group row mt-0 mb-4 mx-0 py-0 pl-0 pr-2">
                        <div class="col-12 d-flex justify-content-between col-form-label m-0 p-0">
                            <label class="text-color-main-text font-size-heading-4" for="radio` + index + `">
                                <span>
                                    ` + value.section_name + `
                                    <a href="` + url_media_lokal + `/process/interview/scoring/form/edit?sid=` + encryptParameterURL(value.section_id) + `&iid=` + iid + `&id=` + id + `" class="btn ml-1 pt-0 pb-1 px-0" data-dismiss="modal">
                                        <svg width="13" height="13" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M14.2845 3.05555L11.9442 0.715273C11.8403 0.611128 11.7169 0.528498 11.5811 0.472119C11.4452 0.41574 11.2996 0.386719 11.1525 0.386719C11.0054 0.386719 10.8598 0.41574 10.7239 0.472119C10.5881 0.528498 10.4647 0.611128 10.3608 0.715273L0.840018 10.2917L0.0691846 13.6319C0.0363453 13.7939 0.0397975 13.961 0.0792935 14.1215C0.11879 14.2819 0.193347 14.4316 0.297604 14.5597C0.401861 14.6879 0.533226 14.7913 0.682249 14.8627C0.831273 14.934 0.994251 14.9714 1.15946 14.9722C1.24485 14.9816 1.33102 14.9816 1.41641 14.9722L4.78446 14.2292L14.2845 4.63888C14.3886 4.53502 14.4712 4.41163 14.5276 4.27579C14.584 4.13994 14.613 3.9943 14.613 3.84722C14.613 3.70013 14.584 3.5545 14.5276 3.41865C14.4712 3.2828 14.3886 3.15941 14.2845 3.05555ZM4.06224 12.9444L1.52057 13.5069L2.11085 10.9861L9.27752 3.77083L11.2359 5.72916L4.06224 12.9444ZM12.0206 4.94444L10.0622 2.98611L11.1386 1.88888L13.1109 3.86111L12.0206 4.94444Z" fill="#0A84FF"/>
                                        </svg>
                                    </a>
                                </span>
                                <span class="text-color-miscellanous font-size-heading-4 d-block">Last Updated ` + date + `</span>
                            </label>
                            <input class="radio radio-primary radio-scoring-form my-auto" type="radio" id="radio` + index + `" name="id_section" value="` + encryptParameterURL(value.section_id) + `"/>
                        </div>
                    </div>
                `);
            });

            document.getElementById('sections').innerHTML = sections.join('');
            $('#loading').hide();
            $('#sections').show();

            $('#selectSection input[name="id_section"]').on('change', function() {
                $(this).closest('#selectSection').find(':submit').prop("disabled", false);
            });
        },
    });
}