<div class="row">

    {{-- Candidate Profile --}}
    <div class="col-12 p-0 mb-7">
        @include('pages.components.candidate._candidate-profile', ['page' => 'scoring-form'])
    </div>

    {{-- Candidate Scoring Form --}}
    <div class="col-12 p-0">
        <form id="score" style="display: none">
            {{-- Candidate Scoring Form Header --}}
            <div class="card card-custom card-fit card-border gutter-b border-radius-8">
                <div class="card-header border-0 py-8">
                    <div class="d-flex flex-column">
                        <h3 class="card-title text-color-high-contrast font-size-heading-1 mb-4 mt-0 mx-0 p-0" id="title"></h3>
                        <span class="text-color-main-text font-size-heading-2" id="desc">Candidate's interview result</span>
                    </div>
                </div>

            </div>

            {{-- Candidate Scoring Form --}}
            <div id="items" class="form-group row"></div>

            {{-- Interviewer's Remarks --}}
            {{-- <div class="card card-custom card-fit card-border gutter-b border-radius-8">
                <div class="card-header d-flex flex-column border-0 py-8">
                    <h3 class="card-title text-color-high-contrast font-size-heading-1 mb-2 mt-0 mx-0 p-0">Interviewer's Remarks<span class="text-color-primary-red">*</span></h3>
                    <span class="text-color-main-text font-size-heading-2 mb-8 mt-0 mx-0 p-0">Please give your remarks about this candidate</span></span>

                    <div class="form-group w-100 m-0 p-0">
                        <textarea class="form-control text-color-main-text font-size-content-label-medium" id="remarks" rows="6" placeholder="Add description here" name="remarks"></textarea>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                </div>
            </div> --}}

            {{-- Conclusion --}}
            {{-- <div class="card card-custom card-fit card-border gutter-b border-radius-8">
                <div class="card-header d-flex flex-column border-0 py-8">
                    <h3 class="card-title text-color-high-contrast font-size-heading-1 mb-2 mt-0 mx-0 p-0">Conclusion<span class="text-color-primary-red">*</span></h3>
                    <span class="text-color-main-text font-size-heading-2 mb-8 mt-0 mx-0 p-0">Please give conclusion about this candidate</span></span>

                    <div class="form-group w-100 m-0 p-0">
                        <textarea class="form-control text-color-main-text font-size-content-label-medium" id="summary" rows="6" placeholder="Add description here" name="summary"></textarea>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                </div>
            </div> --}}

            {{-- Result --}}
            {{-- <div class="card card-custom card-fit card-border gutter-b border-radius-8">
                <div class="card-header d-flex flex-column border-0 py-8">
                    <h3 class="card-title text-color-high-contrast font-size-heading-1 mb-2 mt-0 mx-0 p-0">Result<span class="text-color-primary-red">*</span></h3>
                    <span class="text-color-main-text font-size-heading-2 mb-8 mt-0 mx-0 p-0">Please give final result for this candidate</span></span>

                    <div class="form-group w-100 m-0 p-0">
                        <div class="radio-inline gap-8">
                            <label class="radio radio-success font-size-heading-1 font-weight-boldest text-color-primary-green-500">
                                <input type="radio" name="pass_status" value="1"/>
                                <span></span>
                                PASS
                            </label>
                            <label class="radio radio-danger font-size-heading-1 font-weight-boldest text-color-primary-red">
                                <input type="radio" name="pass_status" value="2" />
                                <span></span>
                                FAIL
                            </label>
                        </div>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                </div>
            </div> --}}

            {{-- Attachment --}}
            {{-- <div class="card card-custom card-fit card-border gutter-b border-radius-8">
                <div class="card-header d-flex flex-column border-0 py-8">
                    <h3 class="card-title text-color-high-contrast font-size-heading-1 mb-2 mt-0 mx-0 p-0">Attachment</h3>
                    <span class="text-color-main-text font-size-heading-2 mb-8 mt-0 mx-0 p-0">Add attachment for interview result</span></span>

                    <div class="form-group w-100 m-0 p-0">
                        <div class="dropzone dropzone-default dropzone-success py-15" id="r_attachment">
                            <div class="dropzone-msg dz-message needsclick">
                                <svg width="92" height="84" viewBox="0 0 92 84" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M80.1948 29.1112V28.2223C80.0054 20.6973 76.8467 13.5527 71.4082 8.34844C65.9697 3.14414 58.6931 0.302735 51.1671 0.444515C45.562 0.398779 40.0631 1.97374 35.3322 4.97987C30.6012 7.986 26.8397 12.2952 24.5004 17.389C17.9137 18.1237 11.8259 21.2505 7.39171 26.1762C2.95757 31.1019 0.485623 37.4838 0.444824 44.1112C0.452108 47.6227 1.15144 51.0984 2.50283 54.3395C3.85422 57.5807 5.83117 60.5236 8.32067 63.0002C10.8102 65.4768 13.7634 67.4385 17.0115 68.773C20.2596 70.1075 23.7388 70.7888 27.2504 70.7778H37.6671V65.2223H27.2504C21.8813 64.9317 16.822 62.6166 13.0923 58.7436C9.36256 54.8706 7.2397 49.7276 7.15162 44.3514C7.06355 38.9752 9.0168 33.7655 12.6177 29.7724C16.2185 25.7793 21.1993 23.2997 26.5559 22.8334H28.417L29.0559 21.0834C30.7787 16.6088 33.8337 12.7709 37.8078 10.0883C41.782 7.40571 46.4839 6.00778 51.2782 6.0834C57.3311 5.94119 63.1949 8.19719 67.5916 12.3598C71.9883 16.5223 74.5615 22.254 74.7504 28.3056C74.7886 29.0459 74.7886 29.7876 74.7504 30.5278L74.5282 32.5278L76.3337 33.3612C79.8259 34.9344 82.6696 37.6625 84.3864 41.0863C86.1032 44.5102 86.5884 48.4209 85.7603 52.1604C84.9321 55.9 82.8413 59.2402 79.8395 61.6192C76.8376 63.9981 73.108 65.2705 69.2782 65.2223H54.3337V70.7778H69.2782C74.2184 70.8133 79.0295 69.2015 82.9514 66.1972C86.8732 63.1929 89.6821 58.9673 90.9342 54.1883C92.1863 49.4093 91.8103 44.3493 89.8654 39.8079C87.9205 35.2665 84.5177 31.5027 80.1948 29.1112V29.1112Z" fill="#0A84FF"/>
                                    <path d="M57.7792 54.3055C58.3333 54.3143 58.8774 54.1572 59.3415 53.8544C59.8056 53.5515 60.1685 53.1168 60.3835 52.606C60.5986 52.0953 60.656 51.5319 60.5483 50.9883C60.4406 50.4447 60.1727 49.9457 59.7792 49.5555L45.8903 35.6666L32.0014 49.5555C31.5464 50.0869 31.3086 50.7705 31.3356 51.4696C31.3626 52.1687 31.6524 52.8318 32.1471 53.3265C32.6418 53.8212 33.305 54.111 34.0041 54.138C34.7032 54.165 35.3867 53.9273 35.9181 53.4722L43.1125 46.3888V80.4166C43.1125 81.1533 43.4052 81.8599 43.9261 82.3808C44.4471 82.9018 45.1536 83.1944 45.8903 83.1944C46.627 83.1944 47.3336 82.9018 47.8545 82.3808C48.3754 81.8599 48.6681 81.1533 48.6681 80.4166V46.3888L55.807 53.5277C56.3357 54.0375 57.0448 54.3172 57.7792 54.3055Z" fill="#0A84FF"/>
                                </svg>
                                <h3 class="dropzone-msg-title text-color-main-text font-size-heading-5 mt-4 mb-7 pb-0">Drag & drop files here or click to upload.</h3>
                                <span class="dropzone-msg-desc text-color-main-text font-size-heading-5">Supported formates : JPG. JPEG. PNG. PDF.</span>
                            </div>
                        </div>
                        <input type="hidden" name="filename">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                </div>
            </div> --}}

            <input type="hidden" name="result['section_id']">
            <input type="hidden" name="result['section_name']">
            <input type="hidden" name="result['description']">
            <input type="hidden" name="result['total_score']">
            <input type="hidden" name="result['status_score']">
            <input type="hidden" name="status">
            <input type="hidden" name="eid">
            <input type="hidden" name="uid">
            <input type="hidden" name="cid">
            <input type="hidden" name="iid">
            <input type="hidden" name="sid">
            <input type="hidden" name="full_name" value="">
            <input type="hidden" name="email" value="">
            <button type="submit" id="btn-score" form="score" class="btn btn-primary border-radius-8 font-size-content-label-medium float-right px-25">Submit</button>
        </form>
    </div>

</div>

{{-- modal submit scoring confirmation --}}
<div class="modal fade" id="modalScoringConfirm" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24 pt-5 pb-10 px-0">
            <div class="modal-header border-bottom-0 m-0 pt-0 pb-10 px-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Submit Result</h5>
                    <p class="text-color-main-text font-size-heading-4 m-0 p-0">This candidate score is <span class="text-color-secondary-red">below <span id="score-confirm"></span>%</span> and will be disqualified, once you submit you can no longer edit the result</p>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2"/>
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 py-0 px-12">
                <div class="d-flex flex-column justify-content-center m-0 p-0">
                    <span class="align-self-center mb-14">
                        <img class="w-100" src="{{ asset('/media/scoring-confirmation.png') }}" alt="">
                    </span>
                    <div class="d-flex flex-row justify-content-center m-0 p-0">
                        <button class="btn btn-outline-primary border-radius-8 font-size-content-label-medium flex-root mr-4" data-dismiss="modal" aria-label="Close">Back to Scoring</button>
                        <button id="btn-scoring-confirm" class="btn btn-primary border-radius-8 font-size-content-label-medium flex-root">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
