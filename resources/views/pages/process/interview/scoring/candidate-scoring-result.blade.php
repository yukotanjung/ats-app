<div class="row">
    @include('pages.components.title._title', [
        'title' => 'Candidate Scoring Result', 
        'title_sub' => null, 
        'back' => true,
        'breadcrumb' => true
    ])

    {{-- Candidate Profile --}}
    <div class="col-12 mb-3">
        @include('pages.components.candidate._candidate-profile', ['page' => 'scoring-result'])
    </div>

    {{-- Candidate Scoring Form --}}
    <div class="col-12 mb-3">
        @include('pages.components.process._candidate-scoring-result')
    </div>
    
</div>