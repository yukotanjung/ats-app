<div class="row">
    @include('pages.components.title._title', [
    'title' => 'Find Your Candidates',
    'title_sub' => false,
    'back' => true,
    'breadcrumb' => true
    ])

    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-header border-0 bg-white p-8 m-0">
                <div class="d-flex flex-column p-0 m-0">
                    <h3 class="text-color-main-text font-size-heading-1 pb-1">Candidate List</h3>
                    <span class="text-color-text-hierarchy-2 font-size-heading-2">Select Candidates for <span class="vname"></span></span>
                </div>

                <div class="card-toolbar gap-8">
                    <div class="form-group m-auto">
                        {{-- <input type="text" class="form-control" placeholder="Enter city" id="city"> --}}
                        <select class="form-control select2 select-city" name="city_id" id="select-city" style="width: 18rem;">
                            <option value="">All Location</option>
                        </select>
                        {{-- <input type="hidden" class="form-control select-city" id="ct"> {{-- sample --}}
                    </div>

                    <div class="input-icon ml-3">
                        <input id="search_candidate_apply" value="" type="text" class="form-control border-radius-8" placeholder="Search...">
                        <span>
                            <i class="flaticon2-search-1 icon-md"></i>
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-body px-8 pb-8 pt-0 m-0">
                <table class="table border-0" id="candidate-applicants">
                    <thead>
                        <tr>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 align-self-center text-center"><input class="form-control selectbox" id="check-all" type="checkbox"></th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 w-50">Candidate</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 text-center w-10">Gender</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 text-center w-10">Age</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 text-center w-20">Location</th>
                            <th class="text-color-text-hierarchy-2 font-size-heading-2 text-center w-10">Resume/CV</th>
                        </tr>
                    </thead>
                    <tbody class="list-candidate"></tbody>
                </table>
            </div>


        </div>
        <div class="mt-5 d-flex justify-content-end">
            <button class="btn btn-secondary w-200px text-white" id="button" disabled>Add Candidates</button>
        </div>
    </div>

</div>

<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

{{-- modal apply for applicants --}}
<div class="modal fade" id="checkCandidate" role="dialog" aria-hidden="true" data-backdrop="static" aria-labelledby="staticBackdrop" aria-modal="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Explore Candidate</h5>
                    <p class="color-main-text font-size-heading-4 text-center m-0 p-0" id="apply-suc"></p>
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
            <div class="modal-body row m-0 p-0">
                <input type="hidden" id="candidateList" name="candidateList">
                <div class="col-12 d-flex flex-column w-100 mb-8" id="listSelected" style="overflow-y: scroll; overflow-x: hidden;">
                </div>
                <div class="col-12 d-flex flex-column align-items-center gap-24">
                    <select name="source_id" id="source_id" class="form-control select2" data-placeholder="Choose Source*" required>
                        <option></option>
                    </select>
                    <button class="btn btn-primary w-100" id="candidateSubmit"> Add Candidate </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static" aria-labelledby="staticBackdrop" aria-modal="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24">
            <div class="modal-header text-center border-bottom-0 border-radius-top-24 p-4">
                <h5 class="modal-title font-weight-bold w-100 px-0 py-4">Apply for Candidates Success!</h5>
                <button type="button" class="position-absolute close mb-auto ml-auto" style="right:20px; top: 20px;" data-dismiss="modal" aria-label="Close">
                    <svg width="25  " height="25" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20.875 20.875L12.125 12.125M20.875 12.125L12.125 20.875" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" />
                        <path d="M16.5013 31.0834C24.5555 31.0834 31.0846 24.5542 31.0846 16.5001C31.0846 8.44593 24.5555 1.91675 16.5013 1.91675C8.44715 1.91675 1.91797 8.44593 1.91797 16.5001C1.91797 24.5542 8.44715 31.0834 16.5013 31.0834Z" stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>
            <div class="modal-body row pt-5 pb-7 px-12">
                <div class="col-12 d-flex flex-column align-items-center m-0 pt-5 pb-8 px-0 pl-5 pr-5">
                    <p style="margin-top: -50px;" id="apply-suc"></p>
                    <div class="col-12 d-flex flex-column align-items-center w-100 pb-1 px-0" style="margin-top: -30px;">
                        <lottie-player src="{{ asset('lottie/33518-paper-file-and-document-animations.json') }}" background="transparent" speed="1" style="width: 300px; height: 300px;" loop autoplay></lottie-player>
                        <button class="btn btn-primary w-100" style="margin-top: -30px; z-index: 99;" onclick="window.location = '/'"> Back to Dashboard </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
