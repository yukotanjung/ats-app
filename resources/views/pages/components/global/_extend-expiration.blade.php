<div class="modal fade" id="modalExtendExpiration" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24">
            <div class="pt-7 px-7">
                <div class="d-flex justify-content-end mb-1">
                    <button type="button" class="btn" data-dismiss="modal" aria-label="Close">
                        <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                            <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2"/>
                        </svg>
                    </button>
                </div>
                <div class="d-flex flex-column align-items-center">
                    <h2 class="modal-title color-main-text font-size-heading-1 font-weight-bold mb-3 p-0 text-center">Extend Expiration Date</h2>
                    {{-- <p class="text-color-main-text font-size-heading-4 text-center m-0 p-0"></p> --}}
                </div>
            </div>
            <div class="modal-body pb-7 px-12">
                <form id="formExtendExpiration" class="form m-0 p-0">
                    <input type="hidden" name="vid">
                    <div class="d-flex flex-column form-group m-0 mb-8 p-0">
                        <label for="">Expired Date</label>
                        <input type="text" id="date" name="tmp_date" class="form-control cursor-pointer w-100" readonly placeholder="Date"/>
                        <input type="hidden" name="date">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    <div class="d-flex flex-row gap-8 m-0 p-0">
                        <button type="button" class="btn btn-outline-primary border-radius-8 font-size-content-label-medium flex-root" data-dismiss="modal" aria-label="Close">Cancel</button>
                        <button type="submit" id="btnExtendExpiration" class="btn btn-primary text-white border-radius-8 font-size-content-label-medium flex-root">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
