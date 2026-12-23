{{-- Modal Approval History --}}
<div class="modal fade" id="modalApprovalHistory" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 font-weight-bolder w-100 pt-0 pb-2">Approval History</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2"/>
                    </svg>
                </button>
            </div>
            
            <div class="modal-body m-0 p-0">
                <div id="loading-approval-history" class="text-center w-100 py-20">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <div class="row m-0 mb-4 p-0 w-100" id="approval-history" style="display: block;">
                    <div class="col-12 overflow-y-auto" id="timeline" style="max-height: 70vh">
                        <div class="timeline timeline-2" id="approval-history-timeline">
                        </div>
                    </div>

                    <div class="col-12 text-center mt-8" id="download-trf" style="display: none;">
                        <button type="button" id="btn-download-trf" class="btn btn-primary btn-pill font-size-content-label-medium font-weight-bold text-nowrap py-2 px-8 justify-content-between gap-8 d-flex mx-auto">
                            <i class="fa fa-download p-0 mt-1 float-right"></i>
                            Download TRF
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
