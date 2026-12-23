{{-- modal reschedule --}}
<div class="modal fade" id="modalReschedule" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24 p-0">
            <div class="modal-body m-0 p-0">
                <div id="loading-reschedule" class="text-center w-100 py-20">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <div class="row w-100 m-0 p-0" autocomplete="off" id="reschedule" style="display: none;">
                    <div class="col-8 border-right row m-0 py-8 px-6">
                        <div class="col-12 m-0 mb-9 p-0">
                            <span class="text-color-high-contrast font-size-heading-2 font-weight-bold" id="rescheduleProcess"></span>
                        </div>

                        {{-- Request Reschedule by Candidate --}}
                        <form id="form-req-reschedule" class="col-12 row m-0 p-0" style="display: block">
                            <input type="hidden" name="iid">
                            <input type="hidden" name="vid">
                            <input type="hidden" name="cid">

                            <div class="col-12 d-flex flex-column m-0 mb-5 p-0">
                                <span class="text-color-high-contrast font-size-paragraphs-h5 font-weight-bold">Vacancy Name</span>
                                <span id="reschedule-vac-name" class="text-color-high-contrast font-size-paragraphs-text">-</span>
                            </div>
                            <div class="col-12 d-flex flex-column m-0 mb-5 p-0">
                                <span class="text-color-high-contrast font-size-paragraphs-h5 font-weight-bold">Work Location</span>
                                <span id="reschedule-work-location" class="text-color-high-contrast font-size-paragraphs-text">-</span>
                            </div>
                            <div class="col-12 d-flex flex-column m-0 mb-5 p-0">
                                <span class="text-color-high-contrast font-size-paragraphs-h5 font-weight-bold">Date</span>
                                <span id="reschedule-date" class="text-color-high-contrast font-size-paragraphs-text">-</span>
                            </div>
                            <div class="col-12 d-flex flex-column m-0 mb-5 p-0">
                                <span class="text-color-high-contrast font-size-paragraphs-h5 font-weight-bold">Time</span>
                                <span id="reschedule-time" class="text-color-high-contrast font-size-paragraphs-text">-</span>
                                <span id="reschedule-tz" class="text-color-high-contrast font-size-paragraphs-text">-</span>
                            </div>
                            <div class="col-12 d-flex flex-column m-0 mb-5 p-0">
                                <span class="text-color-high-contrast font-size-paragraphs-h5 font-weight-bold">Guests</span>
                                <ul id="reschedule-interviewer" class="d-flex flex-column m-0 pl-6"></ul>
                            </div>
                            <div class="col-12 d-flex flex-column m-0 mb-8 p-0">
                                <span class="text-color-high-contrast font-size-paragraphs-h5 font-weight-bold">Location</span>
                                <span id="reschedule-location" class="text-color-high-contrast font-size-paragraphs-text">-</span>
                            </div>
                            <div class="col-12 d-flex flex-column m-0 mb-5 p-0">
                                <span class="text-color-high-contrast font-size-paragraphs-h5 font-weight-bold">Notes</span>
                                <span id="reschedule-notes" class="text-color-high-contrast font-size-paragraphs-text">-</span>
                            </div>

                            <div class="col-12 d-flex gap-8 m-0 mb-5 p-0">
                                <button type="submit" form="form-req-reschedule" class="btn btn-danger flex-root border-radius-8 font-size-content-label-medium" id="btn-reject-reschedule" style="display: none">Reject</button>
                                <button type="submit" form="form-req-reschedule" class="btn btn-primary flex-root border-radius-8 font-size-content-label-medium" id="btn-accept-reschedule" style="display: none">Proceed Schedule</button>
                                <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" id="btn-cancel-reschedule" data-dismiss="modal" aria-label="Close">Back</button>
                                <button type="button" class="btn btn-primary flex-root border-radius-8 font-size-content-label-medium" id="btn-show-reschedule" onclick="showRescheduleForm()">Reschedule</button>
                            </div>

                            <span class="form-text font-size-content-caption text-color-primary-red mb-0" id="req-reschedule-err-msg"></span>
                        </form>

                        {{-- Reschedule Candidate Interview --}}
                        <form id="formReschedule" data-type="reschedule" action="/process/interview/update" class="col-12 row m-0 p-0" style="display: none">
                            <input type="hidden" name="iid">
                            <input type="hidden" name="vid">
                            <input type="hidden" name="cid">
                            <input type="hidden" name="apply_date">
                            <input type="hidden" name="seq_id">
                            <input type="hidden" name="table_id">

                            {{-- title --}}
                            <div class="col-12 form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-main-text font-size-content-caption-medium m-0 pb-2">Title</label>
                                <input type="text" name="title" class="form-control font-size-content-caption-medium" placeholder="Add Title">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- date --}}
                            <div class="col-6 form-group m-0 mb-4 py-0 pl-0">
                                <label class="text-color-main-text font-size-content-caption-medium m-0 pb-2">Date</label>
                                <input type="text" name="tmp_date" class="form-control font-size-content-caption-medium w-100" readonly placeholder="Date"/>
                                <input type="hidden" name="date">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- time --}}
                            <div class="col-6 form-group m-0 mb-4 py-0 pl-0">
                                <label class="text-color-main-text font-size-content-caption-medium m-0 pb-2">Time</label>
                                <div class="row m-0 p-0">
                                    <div class="col-12 d-flex flex-row align-items-center m-0 p-0">
                                        <div class="flex-root m-0 p-0">
                                            <input type="text" name="time_start" class="form-control font-size-content-caption-medium w-100" readonly placeholder="Start"/>
                                        </div>
                                        <span class="px-2">-</span>
                                        <div class="flex-root m-0 p-0">
                                            <input type="text" name="time_end" class="form-control font-size-content-caption-medium w-100" readonly placeholder="End"/>
                                        </div>
                                    </div>
                                </div>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- timezone --}}
                            <div class="col-12 form-group m-0 mb-4 p-0">
                                <label class="text-color-main-text font-size-content-caption-medium m-0 pb-2">Time Zone</label>
                                <select class="form-control text-color-main-text font-size-content-caption-medium select2 w-100" name="tz" data-size="3" data-placeholder="Time Zone">
                                    <option></option>
                                    <option value="wib" selected>(GMT+07:00) Western Indonesian Time</option>
                                    <option value="wita">(GMT+08:00) Center Indonesian Time</option>
                                    <option value="wit">(GMT+09:00) Eastern Indonesian Time</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- guest/interviewer --}}
                            <div class="col-12 form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-main-text font-size-content-caption-medium m-0 pb-2">Guest</label>
                                <input type="text" id="re-addGuest" name="guest" class="form-control text-color-main-text font-size-content-caption-medium" placeholder="Add Guest">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>
                            <div class="col-12 d-flex flex-column m-0 mb-5 p-0 guests"></div>

                            {{-- gmeet --}}
                            <div class="col-11 form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="flex-root text-color-main-text font-size-content-caption-medium" for="re_cb_meet">Add Google Meet Video Conferencing</label>
                                <span class="flex-root text-color-text-hierarchy font-size-content-caption">For Online Interview</span>
                            </div>
                            <div class="col-1 m-0 mb-4 p-0">
                                <label class="checkbox" style="width: fit-content; margin-left: auto;">
                                    <input type="checkbox" id="re_cb_meet" name="cb_gmeet"/>
                                    <span class="custom-checkbox"></span>
                                </label>
                            </div>

                            {{-- location --}}
                            <div class="col-12 form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-main-text font-size-content-caption-medium m-0 pb-2">Location</label>
                                <input type="text" id="re-addLocation" name="location" class="form-control font-size-content-caption-medium" placeholder="Add Location">
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            {{-- description --}}
                            <div class="col-12 form-group d-flex flex-column m-0 mb-8 p-0">
                                <label class="text-color-main-text font-size-content-caption-medium m-0 pb-2">Description</label>
                                <textarea name="description" class="form-control font-size-content-caption-medium" placeholder="Add Description"></textarea>
                                {{-- <input type="hidden" name="description"> --}}
                                <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                            </div>

                            <div class="col-12 d-flex gap-8 m-0 mb-5 p-0">
                                <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" id="btn-back-reschedule" onclick="hideRescheduleForm()">Cancel</button>
                                <button type="submit" form="formReschedule" class="btn btn-primary flex-root border-radius-8 font-size-content-label-medium" id="btn-reschedule">Submit</button>
                            </div>
                        </form>

                    </div>
                    <div class="col-4 row m-0 mb-auto py-8 px-4">
                        {{-- <div class="col-12 align-items-end m-0 mb-4 p-0">
                            <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                                <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M20.875 20.875L12.125 12.125M20.875 12.125L12.125 20.875" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                                    <path d="M16.5013 31.0834C24.5555 31.0834 31.0846 24.5542 31.0846 16.5001C31.0846 8.44593 24.5555 1.91675 16.5013 1.91675C8.44715 1.91675 1.91797 8.44593 1.91797 16.5001C1.91797 24.5542 8.44715 31.0834 16.5013 31.0834Z" stroke="#ABABAB" stroke-width="2"/>
                                </svg>
                            </button>
                        </div> --}}
                        <div class="col-12 d-flex flex-column align-items-center m-0 mb-8 p-0">
                            <img id="reschedule-can-photo" class="rounded-circle mb-3 fit-image" src="#" onerror="this.src=window.location.origin+'/media/candidate.png'" width="100" height="100" alt="">
                            <a href="#" id="reschedule-can-name" class="text-color-high-contrast font-size-heading-3">-</a>
                        </div>
                        <div class="col-12 d-flex flex-column m-0 mb-5 p-0">
                            <span class="text-color-high-contrast font-size-paragraphs-h5 font-weight-bold">Reschedule Request(s):</span>
                            <span id="reschedule-req" class="text-color-high-contrast font-size-paragraphs-h5">0 times</span>
                        </div>
                        <div class="col-12 d-flex flex-column m-0 mb-5 p-0">
                            <span class="text-color-high-contrast font-size-paragraphs-h5 font-weight-bold">PREFERRED SCHEDULE</span>
                            <span class="text-color-high-contrast font-size-paragraphs-h5">The candidate is suggesting to conduct the interview on:</span>
                        </div>
                        <div class="col-12 d-flex flex-column m-0 mb-5 p-0">
                            <span class="text-color-high-contrast font-size-paragraphs-h5 font-weight-bold">Date:</span>
                            <span id="reschedule-req-date" class="text-color-high-contrast font-size-paragraphs-h5">-</span>
                        </div>
                        <div class="col-12 d-flex flex-column m-0 mb-5 p-0">
                            <span class="text-color-high-contrast font-size-paragraphs-h5 font-weight-bold">Time:</span>
                            <span id="reschedule-req-time" class="text-color-high-contrast font-size-paragraphs-h5">-</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
