<div class="row">
    <div class="col-6">
        @include('pages.components.title._title-analytics', [
        'title' => 'Report Hasil Background Check',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
        ])
    </div>
    <div class="col-6">
        <div class="row justify-content-end">
            <div class="col-4">
                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalBackgroundCheck">
                    Filter
                </button>
            </div>
            <div class="col-6 d-flex gap-8">
                <div class="input-icon">
                    <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                    <span>
                        <i class="flaticon2-search-1 icon-md"></i>
                    </span>
                </div>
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

    <div class="col-12 mb-3">
        <div class="card card-custom card-border overflow-x-hidden">
            <div class="card-body p-8 m-0">
                <table class="table border-0" id="background-check">
                    <thead style="line-height: 0;" class="bg-secondary">
                        <tr>
                            <th class="text-color-text-hierarchy-2 border bg-secondary">Agrinesia</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary">Job Vacancy</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary">Department</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary">Bagian</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary">Jumlah Dipanggil</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary">Jumlah Mengikuti</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary">Jumlah Lulus</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary">Persentase Kelulusan</th>
                        </tr>
                    </thead>

                    <tfoot style="line-height: 0;" class="bg-secondary tfoot-background-check">
                        <tr>
                            <th class="text-color-text-hierarchy-2 border bg-secondary">Grand Total :</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" id="dipanggil"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" id="hadir"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" id="lulus"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" id="pros"></th>
                        </tr>
                    </tfoot>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Filter --}}
@include('pages.components.analytics._filter-background-check')
