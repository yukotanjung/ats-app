<div class="row">
    <div class="col-6">
        @include('pages.components.title._title-analytics', [
        'title' => 'Rekap Evaluasi Proses Rekrutmen',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
        ])
    </div>
    <div class="col-6">
        <div class="row justify-content-end">
            <div class="col-3">
                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalEvaluasiProsesRekrutmen">
                    Filter
                </button>
            </div>
            {{-- <div class="col-3">
                <select class="form-control select2-multiple w-100" data-size="4" name="column_name" id="column_name" title="choose..." multiple="multiple" data-live-search="true">
                    <option class="toggle-vis" data-column="3" value="3">Kategori</option> -
                    <option class="toggle-vis" data-column="4" value="4">Jumlah</option> -
                    <option class="toggle-vis" data-column="5" value="5">Prosentase</option> -
                    <option class="toggle-vis" data-column="6" value="6">Remarks</option>
                </select>
            </div> --}}
            <div class="col-6 d-flex gap-8">
                <div class="input-icon">
                    <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                    <span>
                        <i class="flaticon2-search-1 icon-md"></i>
                    </span>
                </div>
                <div>
                    <a class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel_eval">
                        <iconify-icon id="btn_icon" icon="fa6-solid:file-excel"></iconify-icon>
                        <span id="btn_spinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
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
            <div class="card-body table-responsive p-8 m-0">
                <table class="table border-0" id="evaluasi-proses">
                    <thead style="line-height: 0;" class="bg-secondary">
                        <tr>
                            <th class="text-color-text-hierarchy-2 border bg-secondary w-20 p-5">Agrinesia</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary w-10 p-5">Periode</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary w-15 p-5">Tahapan Proses</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary w-45 p-5">Kategori</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary w-5 p-5">Jumlah</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary w-5 p-5">Prosentase</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Filter --}}
@include('pages.components.analytics._filter-evaluasi-proses-rekrutmen')
