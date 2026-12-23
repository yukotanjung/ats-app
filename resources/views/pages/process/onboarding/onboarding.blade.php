<div class="row">
    @include('pages.components.title._title', [
        'title' => 'Onboarding',
        'title_sub' => null,
        'back' => false,
        'breadcrumb' => true
    ])

    {{-- Candidate List Onboarding --}}
    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white p-8 m-0">
                <div class="d-flex flex-column p-0 m-0">
                    <h3 class="text-color-main-text font-size-heading-1 pb-1">Candidate List</h3>
                    <span class="text-color-text-hierarchy-2 font-size-heading-2">You have <span class="text-color-secondary-blue-600 onboard_data">0 Candidates</span> in this Onboarding section</span>
                </div>

                <div class="card-toolbar gap-8">
                    <div class="input-icon">
                        <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                        <span>
                            <i class="flaticon2-search-1 icon-md"></i>
                        </span>
                    </div>
                </div>
            </div>

            {{-- Card Body --}}
            <div class="card-body px-8 pb-8 pt-0 m-0">
                <table class="table border-0" id="table-onboarding">
                    <thead>
                        <tr>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-40">Candidate</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-20">Vacancy</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-25">Join Date</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-15"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- modal reject --}}
@include('pages.components.global._reject')

{{-- modal onboarding details --}}
<div class="modal fade" id="modal-details" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24">
            <div class="modal-header bg-primary-blue-100 text-center border-bottom-0 border-radius-top-24 p-4">
                <h5 class="modal-title font-weight-bold w-100 px-0 py-4">Onboarding Detail</h5>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20.875 20.875L12.125 12.125M20.875 12.125L12.125 20.875" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                        <path d="M16.5013 31.0834C24.5555 31.0834 31.0846 24.5542 31.0846 16.5001C31.0846 8.44593 24.5555 1.91675 16.5013 1.91675C8.44715 1.91675 1.91797 8.44593 1.91797 16.5001C1.91797 24.5542 8.44715 31.0834 16.5013 31.0834Z" stroke="#ABABAB" stroke-width="2"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body pt-5 pb-7 px-12">
                <div id="loading-onboarding" class="text-center w-100 py-10">
                    {{-- <span class="text-color-main-text font-size-content-caption">Loading...</span> --}}
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <div id="onboarding" class="row m-0 p-0" style="display: none">
                    <div class="col-12 d-flex flex-column align-items-center m-0 pt-5 pb-8 px-0">
                        <img id="photo-can" class="rounded-circle mb-3 fit-image" onerror="this.src=window.location.origin+'/media/candidate.png'" src="#" width="100" height="100" loading="lazy" alt="">
                        <span id="fullname-can" class="text-color-high-contrast font-size-heading-4 font-weight-bold">-</span>
                        <span id="vacan-name" class="text-color-text-2 font-size-heading-4">-</span>
                    </div>

                    <div class="col-12 d-flex flex-column w-100 m-0 pt-5 pb-1 px-0" style="display:none !important">
                        <span class="text-color-main-text font-size-heading-4 font-weight-bolder pb-2">Workplacement Type :</span>
                        <span id="wt-can" class="text-color-text-2 font-size-heading-4">-</span>
                    </div>

                    <div class="col-12 d-flex flex-column w-100 m-0 pt-5 pb-1 px-0">
                        <span class="text-color-main-text font-size-heading-4 font-weight-bolder pb-2">Person In Charge :</span>
                        <span id="pic" class="text-color-text-2 font-size-heading-4 ">-</span>
                    </div>

                    <div class="col-12 d-flex flex-column w-100 m-0 pt-5 pb-1 px-0">
                        <span class="text-color-main-text font-size-heading-4 font-weight-bolder pb-2">Time to Come :</span>
                        <span id="tot" class="text-color-text-2 font-size-heading-4 ">-</span>
                    </div>

                    <div class="col-12 d-flex flex-column w-100 m-0 pt-5 pb-1 px-0">
                        <span class="text-color-main-text font-size-heading-4 font-weight-bolder pb-2">Location :</span>
                        <span id="loc" class="text-color-text-2 font-size-heading-4 ">-</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- modal blacklist --}}
@include('pages.components.global._blacklist')
