<div class="modal fade" id="modalGenerateLink" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24 w-100">
            <div class="modal-header border-bottom-0 m-0 px-8 pt-4 pb-0">
                <div class="d-flex flex-column pt-6 pb-0 m-0 w-100">
                    <h5 class="modal-title text-center text-color-secondary-blue-600 font-size-heading-1 w-100 pt-0 pb-2">Event URL</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20.875 20.875L12.125 12.125M20.875 12.125L12.125 20.875" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                        <path d="M16.5013 31.0834C24.5555 31.0834 31.0846 24.5542 31.0846 16.5001C31.0846 8.44593 24.5555 1.91675 16.5013 1.91675C8.44715 1.91675 1.91797 8.44593 1.91797 16.5001C1.91797 24.5542 8.44715 31.0834 16.5013 31.0834Z" stroke="#ABABAB" stroke-width="2"/>
                    </svg>
                </button>
            </div>

            <div class="modal-body pb-7 px-12 d-flex flex-column justify-content-center">
                <form action="" id="form-generate-link">
                    <div class="w-auto" style="position: relative;">
                        <input class="form-control" type="text" name="judul" placeholder="Title" aria-label="default input example">
                        <button type="submit" class="btn btn-primary" id="btn-generate-link" style="position: absolute; right: 0;top: 0;">
                            <i class="la la-clone text-white"></i>
                            Copy URL
                        </button>
                    </div>
                </form>
                <div class="mt-5" style="max-height: 15rem; overflow: auto;">
                    <table class="table table-borderless" id="table-link">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>