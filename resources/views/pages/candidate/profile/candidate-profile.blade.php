<div class="row">
    @include('pages.components.title._title', [
        'title' => 'Candidate Profile',
        'title_sub' => null,
        'back' => false,
        'breadcrumb' => true
    ])

    {{-- Company Profile --}}
    <div class="col-12 mb-3">
        @include('pages.components.candidate._candidate-profile', ['page' => 'profile'])
    </div>

    {{-- Tab Content Company Profile --}}
    <div class="col-12 mb-3">
        @include('pages.components.candidate._tabs-candidate-profile')
    </div>

</div>


{{-- modal portfolio --}}
<div class="modal fade" id="modalPortfolio" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Candidate Protfolio</h5>
                    <p class="text-color-main-text font-size-heading-4 m-0 p-0" id="pf-description"></p>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2"/>
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 p-0">
                <div id="loading-portfolio" class="text-center w-100 py-20">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <div class="w-100 h-auto" id="pf-file"></div>
            </div>
        </div>
    </div>
</div>
