<div class="row">
    @include('pages.components.title._title', [
    'title' => 'Job Position Master Data',
    'title_sub' => null,
    'back' => true,
    'breadcrumb' => true
    ])

    <div class="col-12 mb-5">
        <div class="card card-border border-radius-8">
            @include('pages.components.global._form-job-posting', ['page' => 'master'])
        </div>
    </div>
</div>
