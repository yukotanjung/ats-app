<div class="row">
    @include('pages.components.title._title', [
        'title' => 'Candidate Application Form Preview', 
        'title_sub' => null, 
        'back' => true,
        'breadcrumb' => true
    ])

    {{-- Candidate Profile --}}
    <div class="col-12 mb-5">
        @include('pages.components.candidate._candidate-profile', ['page' => 'caf'])
    </div>

    {{-- CAF View PDF --}}
    <div class="col-12 mb-3"> 
        <iframe style="height: 70vh !important;" src="" class="iframe-cv w-100 border-radius-8" id="caf-pdf"></iframe>
        <h6 class="text-center" hidden id="no-data">Data Not Found</h6>
    </div>
</div>