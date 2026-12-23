{{-- modal upload resume --}}
<div class="modal fade" id="modalUploadResume" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 pt-5 pb-10 px-0">
            <div class="modal-header border-bottom-0 m-0 pt-0 pb-10 px-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Upload Resume</h5>
                    <p class="text-color-main-text font-size-heading-4 m-0 p-0">Add Candidate Data into Your Talent Pool</p>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2"/>
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 py-0 px-12">
                <div class="row m-0 p-0">
                    <div class="col-12 m-0 py-0 px-4">
                        <a href="#" class="ur-option d-flex flex-column text-center border border-radius-8 py-9 px-7" data-dismiss="modal" data-toggle="modal" data-target="#modalSendLink">
                            <span class="mb-8">
                                <iconify-icon icon="mdi:link-variant" style="color: #0a84ff;" width="100" height="100"></iconify-icon>
                            </span>

                            <span class="text-color-main-text font-size-heading-1 pb-3">Send Referral Link</span>
                            <span class="text-color-main-text font-size-heading-4">Get candidate information by sending form to your candidates</span>
                        </a>
                    </div>
                    {{-- <div class="col-6 m-0 py-0 px-4">
                        <a href="/candidate/resume/upload" class="ur-option d-flex flex-column text-center border border-radius-8 py-9 px-7" data-dismiss="modal">
                            <span class="mb-8">
                                <iconify-icon icon="et:document" style="color: #0a84ff;" width="100" height="100"></iconify-icon>
                            </span>

                            <span class="text-color-main-text font-size-heading-1 pb-3">Fill Candidate Form</span>
                            <span class="text-color-main-text font-size-heading-4">Input candidate information by filling out candidate form</span>
                        </a>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- modal send link --}}
<div class="modal fade" id="modalSendLink" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 pt-5 pb-10 px-0">
            <div class="modal-header border-bottom-0 m-0 pt-0 pb-10 px-8">
                <div class="d-flex flex-column text-left m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Send Referral Link</h5>
                    <p class="text-color-main-text font-size-heading-4 m-0 p-0">Get candidate information by sending form to your candidates</p>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2"/>
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 py-0 px-12">
                <form id="form-send-link" autocomplete="off">
                    {{-- <div class="form-group d-flex flex-column mb-3">
                        <label class="text-color-main-text font-size-content-text pb-2">Candidate Source</label>
                        <select class="form-control select2 w-100" name="c_source_modal" id="c_source_modal" data-placeholder="Careersite, Linkedin, Indeed">
                            <option></option>
                            <option value="Careersite">Careersite</option>
                            <option value="Linkedin">Linkedin</option>
                            <option value="Indeed">Indeed</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div> --}}

                    <div class="form-group d-flex flex-column mb-3">
                        <label class="text-color-main-text font-size-content-text pb-2">Employee</label>
                        <select class="form-control text-color-main-text font-size-paragraphs-h4 select2" id="employee" name="employee" data-placeholder="Choose Employee">
                            <option></option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    <div class="form-group d-flex flex-column mb-3">
                        <label class="text-color-main-text font-size-content-text pb-2">Candidate Email</label>
                        <div class="input-group">
                            <input type="text" class="form-control border-radius-8" id="c_email_modal" name="c_email_modal" placeholder="i.e user@gmail.com"/>
                            <div class="input-group-append" style="display: none;">
                                <button class="btn btn-outline-secondary" type="button"><i class="fas fa-plus icon-nm"></i> Add Email</button>
                            </div>
                        </div>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    <div class="overflow-auto mb-8 pb-2">
                        <table class="w-auto">
                            <tr id="candidate-email-list"></tr>
                        </table>
                    </div>

                    <div class="text-right mb-0">
                        <button type="submit" formnovalidate="formnovalidate" id="btn-form-send-link" form="form-send-link" class="btn btn-primary border-radius-8 font-size-content-label-medium px-15">Send Link</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- modal send link confirmation --}}
<div class="modal fade" id="modalSendLinkConfirmation" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24 pt-5 pb-10 px-0">
            <div class="modal-header border-bottom-0 m-0 pt-0 pb-10 px-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Send Link Confirmation</h5>
                    <p class="text-color-main-text font-size-heading-4 m-0 p-0">Candidates will receive a link to fill out candidate information form</p>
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
                        <svg width="150" height="150" viewBox="0 0 150 150" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M52.9059 70.5809C59.9871 63.4997 72.3371 63.4997 79.4184 70.5809L83.8371 74.9997L92.6746 66.1622L88.2559 61.7434C82.3621 55.8434 74.5121 52.5872 66.1621 52.5872C57.8121 52.5872 49.9621 55.8434 44.0684 61.7434L30.8059 74.9997C24.9577 80.8666 21.6738 88.8127 21.6738 97.0965C21.6738 105.38 24.9577 113.326 30.8059 119.193C33.7051 122.097 37.1494 124.399 40.941 125.967C44.7325 127.535 48.7966 128.338 52.8996 128.331C57.0037 128.339 61.0691 127.537 64.8618 125.968C68.6546 124.4 72.0999 122.098 74.9996 119.193L79.4184 114.775L70.5809 105.937L66.1621 110.356C62.6401 113.862 57.8726 115.831 52.9028 115.831C47.9329 115.831 43.1654 113.862 39.6434 110.356C36.134 106.835 34.1634 102.067 34.1634 97.0965C34.1634 92.1257 36.134 87.3576 39.6434 83.8372L52.9059 70.5809Z" fill="#0A84FF"/>
                            <path d="M75 30.8063L70.5812 35.225L79.4187 44.0625L83.8374 39.6438C87.3595 36.1375 92.127 34.169 97.0968 34.169C102.067 34.169 106.834 36.1375 110.356 39.6438C113.866 43.1642 115.836 47.9323 115.836 52.9031C115.836 57.874 113.866 62.6421 110.356 66.1625L97.0937 79.4188C90.0124 86.5 77.6625 86.5 70.5812 79.4188L66.1625 75L57.325 83.8375L61.7437 88.2563C67.6374 94.1563 75.4874 97.4125 83.8374 97.4125C92.1874 97.4125 100.037 94.1563 105.931 88.2563L119.194 75C125.042 69.133 128.326 61.187 128.326 52.9031C128.326 44.6193 125.042 36.6732 119.194 30.8063C113.328 24.9551 105.382 21.6691 97.0968 21.6691C88.812 21.6691 80.8653 24.9551 75 30.8063Z" fill="#0A84FF"/>
                        </svg>
                    </span>
                    <div class="d-flex flex-row justify-content-center m-0 p-0">
                        <button class="btn btn-outline-primary border-radius-8 font-size-content-label-medium px-25 mr-4" data-dismiss="modal" aria-label="Close">Cancel</button>
                        <button id="btn-confirm" class="btn btn-primary border-radius-8 font-size-content-label-medium px-25">Send</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
