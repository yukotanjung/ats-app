<div class="row">
    @include('pages.components.title._title', [
        'title' => 'FPK Edit',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
    ])

    <div class="col-12 mb-5">
        <div class="border border-radius-8">
            @include('pages.components.global._form-job-posting', ['page' => 'vacancy-edit'])
        </div>
    </div>
</div>
