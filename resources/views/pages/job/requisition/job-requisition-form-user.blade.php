<div class="row">
    {{-- Job Requisition --}}
    <div class="col-12 mb-5" id="form">
        <div class="card card-custom card-border gutter-b border-radius-8" id="form-req" hidden>
            <div class="card-header border-0 align-self-center py-8">
                <h1 class="card-title text-color-main-text font-weight-boldest font-size-1-8-rem">Job Requisition</h1>
            </div>

            <div class="card-body">
                @include('pages.components.global._form-job-posting', ['page' => 'requisition'])
            </div>
        </div>
    </div>

    <div class="col-12 mb-3" id="form-submitted" style="display: none">
        <div class="bg-white border border-radius-8 py-20">
            <div class="d-flex flex-column align-items-center gap-8 w-100 h-100">
                <h2>Success!</h2>
                <h5>Your requisition has been submitted!</h5>
            </div>
        </div>
    </div>

    <div class="col-12 mb-3" id="already-submitted" style="display: none">
        <div class="bg-white border border-radius-8 py-20">
            <div class="d-flex flex-column align-items-center gap-8 w-100 h-100">
                <h2>Your requisition has been submitted!</h2>
            </div>
        </div>
    </div>
</div>