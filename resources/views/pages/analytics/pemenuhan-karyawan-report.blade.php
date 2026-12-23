<div class="row">
    <div class="col-6">
        @include('pages.components.title._title-analytics', [
        'title' => 'Report SLA Pemenuhan Karyawan',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
        ])
    </div>
    <div class="col-6">
        <div class="row d-flex justify-content-end">
            <div class="col-3">
                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalPemenuhanKaryawan">
                    Filter
                </button>
            </div>
            <div class="col-3">
                <select class="form-control select2-multiple w-100" data-size="8" name="column_name" id="column_name" multiple="multiple" data-live-search="true" data-actions-box="true" title="Choose columns" data-selected-text-format="count > 3">
                    <option class="toggle-vis" data-column="3" value="3" selected>Tanggal User Request</option>
                    <option class="toggle-vis" data-column="4" value="4" selected>Tanggal Approve FPTK Atasant</option>
                    <option class="toggle-vis" data-column="5" value="5" selected>Tanggal Approve FPTK HRD</option>
                    <option class="toggle-vis" data-column="6" value="6" selected>Tanggal Approve FPTK Recruiter</option>
                    <option class="toggle-vis" data-column="7" value="7" selected>Nama Recruiter</option>
                    <option class="toggle-vis" data-column="8" value="8" selected>Department</option>
                    <option class="toggle-vis" data-column="9" value="9" selected>Bagian</option>
                    <option class="toggle-vis" data-column="10" value="10" selected>Job Vacancy</option>
                    <option class="toggle-vis" data-column="11" value="11" selected>Jumlah Karyawan</option>
                    <option class="toggle-vis" data-column="12" value="12" selected>SLA(Hari)</option>
                    <option class="toggle-vis" data-column="13" value="13" selected>Target Tanggal Pemenuhan</option>
                    <option class="toggle-vis" data-column="14" value="14" selected>Tanggal Rec Input Hiring</option>
                    <option class="toggle-vis" data-column="15" value="15" selected>Tanggal Act Input Hiring</option>
                    <option class="toggle-vis" data-column="16" value="16" selected>Aktual Jumlah Hari Pemenuhan</option>
                    {{-- Waktu Pemenuhan --}}
                    <option class="toggle-vis" data-column="17" value="17" selected>Waktu - Sesuai SLA</option>
                    <option class="toggle-vis" data-column="18" value="18" selected>Waktu - Melebihi SLA</option>
                    {{-- Prosentase --}}
                    <option class="toggle-vis" data-column="19" value="19" selected>Prosentase - Sesuai SLA</option>
                    <option class="toggle-vis" data-column="20" value="20" selected>Prosentase - Melebihi SLA</option>
                    <option class="toggle-vis" data-column="21" value="21" selected>Remarks</option>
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
            <div class="card-body p-8 m-0 table-responsive">
                <table class="table border-0" id="pemenuhan-karyawan">
                    <thead style="line-height: 0;" class="bg-secondary">
                        <tr>
                            {{-- Freeze --}}
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="2">No</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="2">Agrinesia</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="2">No FPTK</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="2">Job Vacancy</th>
                            {{-- End --}}
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Department</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Bagian</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Nama Recruiter</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Tanggal User Request</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Tanggal Approve FPTK Atasan</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Tanggal Approve FPTK HRD</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Tanggal Approve FPTK Recruiter</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Jumlah Karyawan</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">SLA (Hari)</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Target Tanggal Pemenuhan</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Tanggal Rec Input Hiring</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Tanggal Hiring (Join Date)</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Aktual Jumlah Hari Pemenuhan</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Sesuai SLA</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Melebihi SLA</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Remarks</th>
                        </tr>
                        <tr>
                            {{-- Waktu Pemenuhan --}}
                            <th class="text-color-text-hierarchy-2 border">Jml Karyawan</th>
                            <th class="text-color-text-hierarchy-2 border">% Sesuai SLA</th>
                            {{-- Prosentase Pemenuhan --}}
                            <th class="text-color-text-hierarchy-2 border">Jml Karyawan</th>
                            <th class="text-color-text-hierarchy-2 border">% Melebihi SLA</th>
                        </tr>
                    </thead>

                    <tfoot style="line-height: 0;" class="bg-secondary tfoot-pemenuhan-karyawan">
                        <tr>
                            <th class="text-color-text-hierarchy-2 border bg-secondary">Grand Total</th>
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
                            <th class="text-color-text-hierarchy-2 border bg-secondary" id="jumlah"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="waktu_sesuai"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="waktu_lebih"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="persen_sesuai"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="persen_lebih"></th>
                            <th class="text-color-text-hierarchy-2 border"></th>
                        </tr>
                    </tfoot>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Filter --}}
@include('pages.components.analytics._filter-pemenuhan-karyawan')
