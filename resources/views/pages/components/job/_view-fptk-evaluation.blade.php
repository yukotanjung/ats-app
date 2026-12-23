<div class="modal fade" id="modalEvaluationFPTK" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 font-weight-bolder w-100 pt-0 pb-2">FPTK Evaluation Details</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2"/>
                    </svg>
                </button>
            </div>
            
            <div class="modal-body m-0 p-0">
                <div id="loading-evaluation-details" class="text-center w-100 py-20">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <div class="row m-0 mb-4 p-0 w-100" id="evaluation-details" style="display: none;">
                    <div class="d-flex flex-column w-100">
                        {{-- <span class="text-color-main-text font-size-heading-3 font-weight-bold pl-3">Job Directory</span> --}}
                        <table class="table">
                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">FPTK</td>
                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                <td class="text-color-main-text font-size-heading-5 w-60">
                                    <p class="mb-1" id="ef_fptk"></p>
                                    <p class="text-color-miscellanous mb-0">Summary:</p>
                                    <p class="mb-0" id="ef_fptk_summary"></p>
                                </td>
                            </tr>
                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Sourcing</td>
                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                <td class="text-color-main-text font-size-heading-5 w-60">
                                    <p class="mb-1" id="ef_sourcing"></p>
                                    <p class="text-color-miscellanous mb-0">Summary:</p>
                                    <p class="mb-0" id="ef_sourcing_summary"></p>
                                </td>
                            </tr>
                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Test Bidang Kerja</td>
                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                <td class="text-color-main-text font-size-heading-5 w-60">
                                    <p class="mb-1" id="ef_test_bidang"></p>
                                    <p class="text-color-miscellanous mb-0">Summary:</p>
                                    <p class="mb-0" id="ef_test_bidang_summary"></p>
                                </td>
                            </tr>
                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Psikotest</td>
                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                <td class="text-color-main-text font-size-heading-5 w-60">
                                    <p class="mb-1" id="ef_psikotest"></p>
                                    <p class="text-color-miscellanous mb-0">Summary:</p>
                                    <p class="mb-0" id="ef_psikotest_summary"></p>
                                </td>
                            </tr>
                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Interview</td>
                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                <td class="text-color-main-text font-size-heading-5 w-60">
                                    <p class="mb-1" id="ef_interview"></p>
                                    <p class="text-color-miscellanous mb-0">Summary:</p>
                                    <p class="mb-0" id="ef_interview_summary"></p>
                                </td>
                            </tr>
                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Negosiasi Gaji</td>
                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                <td class="text-color-main-text font-size-heading-5 w-60">
                                    <p class="mb-1" id="ef_nego_gaji"></p>
                                    <p class="text-color-miscellanous mb-0">Summary:</p>
                                    <p class="mb-0" id="ef_nego_gaji_summary"></p>
                                </td>
                            </tr>
                            <tr class="bg-hover-light-secondary cursor-revert border-bottom">
                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-35">Medical Check Up (MCU)</td>
                                <td class="text-color-main-text font-size-heading-5 font-weight-bold w-5">:</td>
                                <td class="text-color-main-text font-size-heading-5 w-60">
                                    <p class="mb-1" id="ef_mcu"></p>
                                    <p class="text-color-miscellanous mb-0">Summary:</p>
                                    <p class="mb-0" id="ef_mcu_summary"></p>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('pages.components.global._modal-scoring-result')