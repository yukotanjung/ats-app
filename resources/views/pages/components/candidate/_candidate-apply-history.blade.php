{{-- modal CV --}}
<div class="modal fade" id="modalHistoryApply" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Candidate Apply
                        History</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2"
                            stroke-linecap="round" />
                        <path
                            d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z"
                            stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 p-0">
                <div id="history-loading" class="text-center w-100 py-20">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <div class="w-100 h-auto" id="history">
                    <table class="table border-0" id="table-apply-history">
                        <thead>
                            <td>Vacancy</td>
                            <td class="text-center">Status</td>
                            {{-- <td class="text-center">Action</td> --}}
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <div class="w-100 h-auto" id="history-empty">
                    <div class="w-fit-content mx-auto pr-10 mb-4">
                        <div class="alert alert-custom alert-light-primary fade border-radius-24 show" role="alert">
                            <div class="alert-icon"><i class="flaticon-exclamation-2"></i></div>
                            <div class="alert-text font-size-paragraphs-h2"> Empty Apply History! </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
