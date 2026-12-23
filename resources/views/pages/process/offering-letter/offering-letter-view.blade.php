<div class="row">
    @include('pages.components.title._title', [
        'title' => 'View Offering Letter', 
        'title_sub' => 'Review Candidate Offering Letter', 
        'back' => true,
        'breadcrumb' => true
    ])

    {{-- Offering Letter --}}
    <div class="col-12 mb-3"> 
        <iframe style="height: 70vh !important;" src="" class="iframe-cv w-100 border-radius-8" id="offering-letter-pdf"></iframe>
    </div>

    <!-- <div class="col-12 d-flex flex-row justify-content-center mb-3">
        <button type="button" class="btn btn-danger border-radius-8 font-size-content-label-medium px-15 mr-5" id="btn-cancel-offering">Cancel Offering Letter</button>
        <a href="#" class="btn btn-primary border-radius-8 font-size-content-label-medium px-15" id="btn-edit-offering">Edit Offering Letter</a>
    </div> -->
</div>
