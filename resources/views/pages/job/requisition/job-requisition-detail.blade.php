<div class="row">
    @include('pages.components.title._title', [
        'title' => 'FPK Detail',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
    ])

    <div class="col-12 mb-5" id="user-approvals">
        <div class="card card-custom card-fit card-border gutter-b border-radius-8">
            <div class="card-header d-flex flex-column border-0 py-5">
                <h5 class="card-title text-color-secondary-blue-600 font-size-heading-1 font-weight-bolder">Approval History</h5>
                <span class="text-color-secondary-blue-600 font-size-heading-4">User Approval History</span>
            </div>
            <div class="card-body d-flex flex-column border-0 pt-0 pb-5 px-5">
                <div id="loading-approval-history" class="text-center w-100 py-20">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <div class="row m-0 p-0 w-100" id="approval-history" style="display: block;">
                    <div class="col-12 overflow-y-auto" id="timeline">
                        <div class="timeline timeline-2" id="approval-history-timeline">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Job Posting --}}
    <div class="col-12 mb-5">
        <div class="border border-radius-8">
            @include('pages.components.global._form-job-posting', ['page' => 'activation'])
        </div>
    </div>
</div>
