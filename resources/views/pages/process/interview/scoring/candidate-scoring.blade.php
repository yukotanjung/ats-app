<div class="row">
    @include('pages.components.title._title', [
        'title' => 'Candidate Scoring', 
        'title_sub' => null, 
        'back' => true,
        'breadcrumb' => true
    ])

    {{-- Candidate Profile --}}
    <div class="col-12 mb-3">
        @include('pages.components.candidate._candidate-profile', ['page' => 'scoring'])
    </div>

    {{-- Tab Content Candidate Profile --}}
    <div class="col-12 mb-3">
        @include('pages.components.candidate._tabs-candidate-profile')
    </div>
    
</div>

<div class="modal fade" id="modalSelectForm" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24">
            <div class="modal-header pt-7 pb-5 px-7">
                <div class="d-flex flex-column">
                    <h5 class="modal-title text-color-high-contrast font-size-heading-1 mb-2 p-0">Candidate Scoring Form</h5>
                    <p class="text-color-main-text font-size-heading-4 m-0 p-0">Please select the form accordingly</p>
                </div>
                <div class="w-auto">
                    <a class="ml-auto btn btn-primary btn-block border-radius-8 font-size-content-label-medium px-2 py-1" href="/process/interview/scoring/form/create?iid={{ Request::get('iid') }}&id={{ Request::get('id') }}" data-dismiss="modal">Add New Form</a>
                </div>
            </div>
            <div class="modal-body pt-5 pb-7 px-7">
                <form id="selectSection" class="m-0 p-0">
                    <div id="loading" class="text-center w-100 py-10">
                        {{-- <span class="text-color-main-text font-size-content-caption">Loading...</span> --}}
                        <div class="spinner spinner-track spinner-primary spinner-center"></div>
                    </div>
                    <div id="sections" class="sections" style="display: none"></div>
                    
                    <button type="submit" form="selectSection" class="btn btn-primary btn-block border-radius-8 font-size-content-label-medium mt-5" disabled>Confirm</button>
                </form>
            </div>
        </div>
    </div>
</div>