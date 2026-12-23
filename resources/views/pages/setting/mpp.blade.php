<div class="row">
    <div class="col-6">
        @include('pages.components.title._title-user', [
        'title' => 'MPP',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
        ])
    </div>

    <div class="col-12 mb-3">
        {{-- <div id="content-table-mpp-loading" class="text-center w-100 py-20">
            <div class="spinner spinner-track spinner-primary spinner-center"></div>
        </div> --}}
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-body p-8 m-0">
                <div class="float-right d-flex gap-8">
                    <div>
                        <button class="btn btn-outline-secondary border-radius-8" data-toggle="modal" data-target="#modalMPPFilter">
                            <i class="fas fa-filter icon-nm"></i>
                            Filter
                        </button>
                    </div>

                    <div class="input-icon">
                        <input id="search" value="" type="text" class="form-control border-radius-8" placeholder="Search...">
                        <span>
                            <i class="flaticon2-search-1 icon-md"></i>
                        </span>
                    </div>
                    <div class="row d-flex mb-3">
                        <div class="col-12 d-flex gap-8 justify-content-end">
                            <div>
                                <a href="#" class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel">
                                    <iconify-icon icon="fa6-solid:file-excel"></iconify-icon>
                                </a>
                            </div>
                            <div>
                                <a href="#" class="btn btn-outline-danger font-weight-bold btn-md" style="font-size: 20px;padding: 6px 8px 0px;" id="btn_export_pdf">
                                    <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <table id="table-mpp" class="table border-0 w-100">
                    <thead id="table-mpp-thead"></thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- modal mpp filter --}}
@include('pages.components.setting._mpp-filter')
