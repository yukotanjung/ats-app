<div class="row">
    @include('pages.components.title._title', [
        'title' => 'Candidate File', 
        'title_sub' => null, 
        'back' => true,
        'breadcrumb' => true
    ])

    <div class="col-12 mb-3">
        @include('pages.components.process._candidate-file', ['page' => 'file'])
    </div>
</div>
