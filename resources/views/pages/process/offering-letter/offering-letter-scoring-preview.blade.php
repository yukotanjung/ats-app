<div class="row">
    @include('pages.components.title._title', [
        'title' => 'Candidate Scoring Preview', 
        'title_sub' => null, 
        'back' => true,
        'breadcrumb' => true
    ])

    {{-- Candidate Profile --}}
    <div class="col-12 mb-3">
        @include('pages.components.candidate._candidate-profile', ['page' => 'offering-letter-preview'])
    </div>

    {{-- Candidate Scoring Form --}}
    <div class="col-12 mb-3">
        @include('pages.components.process._candidate-scoring-result', ['page' => 'offering-letter-preview'])

        <div id="no-score" class="text-center my-10 w-100" style="display: none">
            <span class="text-color-main-text font-size-content-label-medium w-100">This candidate has no score results</span>
        </div>
    </div>
    
</div>