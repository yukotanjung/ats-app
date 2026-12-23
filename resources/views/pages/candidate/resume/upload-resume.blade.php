<div class="row">
    @include('pages.components.title._title', [
        'title' => 'Update Resume',
        'title_sub' => 'Update Candidate Resume',
        'back' => true,
        'breadcrumb' => true
    ])

    <div class="col-12 mb-3">
        @include('pages.components.candidate._upload-resume-form', ['page' => 'login'])
    </div>
</div>
