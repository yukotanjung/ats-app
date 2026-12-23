<div class="row">
    <div class="col-6">
        @include('pages.components.title._title-analytics', [
        'title' => 'Rekap SLA Pemenuhan Karyawan',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
        ])
    </div>
    <div class="col-6">
        <div class="row d-flex justify-content-end">
            <div class="col-3">
                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalSlaPemenuhanKaryawan">
                    Filter
                </button>
            </div>
            <div class="col-3">
                <select class="form-control select2-multiple w-100" data-size="6" name="column_name" id="column_name" multiple="multiple" data-live-search="true" data-actions-box="true" title="Choose columns" data-selected-text-format="count > 3">
                    <option class="toggle-vis" data-column="3" value="3" selected>Januari</option>
                    <option class="toggle-vis" data-column="4" value="4" selected>Februari</option>
                    <option class="toggle-vis" data-column="5" value="5" selected>Maret</option>
                    <option class="toggle-vis" data-column="6" value="6" selected>April</option>
                    <option class="toggle-vis" data-column="7" value="7" selected>Mei</option>
                    <option class="toggle-vis" data-column="8" value="8" selected>Juni</option>
                    <option class="toggle-vis" data-column="9" value="9" selected>Juli</option>
                    <option class="toggle-vis" data-column="10" value="10" selected>Agustus</option>
                    <option class="toggle-vis" data-column="11" value="11" selected>September</option>
                    <option class="toggle-vis" data-column="12" value="12" selected>Oktober</option>
                    <option class="toggle-vis" data-column="13" value="13" selected>November</option>
                    <option class="toggle-vis" data-column="14" value="14" selected>Desember</option>
                    <option class="toggle-vis" data-column="15" value="15" selected>Total</option>
                    <option class="toggle-vis" data-column="16" value="16" selected>Remarks</option>
                </select>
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
                <table class="table border-0 w-100" id="sla-pemenuhan-karyawan">
                    <thead style="line-height: 0;" class="bg-secondary">
                        <tr>
                            {{-- Fixed --}}
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="2">Agrinesia</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="2">Recruiter</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="2">Indikator Kinerja</th>
                            {{-- End --}}
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="12">Bulan</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Total</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Remarks</th>
                        </tr>
                        <tr>
                            <th class="text-color-text-hierarchy-2 border">Januari</th>
                            <th class="text-color-text-hierarchy-2 border">Februari</th>
                            <th class="text-color-text-hierarchy-2 border">Maret</th>
                            <th class="text-color-text-hierarchy-2 border">April</th>
                            <th class="text-color-text-hierarchy-2 border">Mei</th>
                            <th class="text-color-text-hierarchy-2 border">Juni</th>
                            <th class="text-color-text-hierarchy-2 border">Juli</th>
                            <th class="text-color-text-hierarchy-2 border">Agustus</th>
                            <th class="text-color-text-hierarchy-2 border">September</th>
                            <th class="text-color-text-hierarchy-2 border">Oktober</th>
                            <th class="text-color-text-hierarchy-2 border">November</th>
                            <th class="text-color-text-hierarchy-2 border">Desember</th>
                        </tr>
                    </thead>
                    {{-- <tfoot style="line-height: 0;" class="bg-secondary tfoot-sla-pemenuhan-karyawan">
                        <tr>
                            <th class="text-color-text-hierarchy-2 border bg-secondary">Grand Total :</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                        </tr>
                    </tfoot> --}}
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Filter --}}
@include('pages.components.analytics._filter-sla-pemenuhan-karyawan')
