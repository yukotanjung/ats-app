<div class="row">
    <div class="col-6">
        @include('pages.components.title._title-analytics', [
        'title' => 'Report Data Kandidat',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
        ])
    </div>
    <div class="col-6">
        <div class="row d-flex justify-content-end">
            <div class="col-3">
                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalDataKandidat">
                    Filter
                </button>
            </div>
            <div class="col-3">
                <select class="form-control select2-multiple w-100" data-size="8" name="column_name" id="column_name" multiple="multiple" data-live-search="true" data-actions-box="true" title="Choose columns" data-selected-text-format="count > 3">
                    <option class="toggle-vis" data-column="3" value="3" selected>Status</option>
                    <option class="toggle-vis" data-column="4" value="4" selected>Jenis Kelamin</option>
                    <option class="toggle-vis" data-column="5" value="5" selected>Tanggal Lahir</option>
                    <option class="toggle-vis" data-column="6" value="6" selected>Email</option>
                    <option class="toggle-vis" data-column="7" value="7" selected>No Whatsapp</option>
                    <option class="toggle-vis" data-column="8" value="8" selected>Status Pernikahan</option>
                    <option class="toggle-vis" data-column="9" value="9" selected>Kota Domisili</option>
                    <option class="toggle-vis" data-column="10" value="10" selected>Provinsi</option>
                    <option class="toggle-vis" data-column="11" value="11" selected>Sumber Sourcing</option>
                    <option class="toggle-vis" data-column="12" value="12" selected>Agama</option>
                    <option class="toggle-vis" data-column="13" value="13" selected>Strata Pendidikan</option>
                    <option class="toggle-vis" data-column="14" value="14" selected>Program Studi</option>
                    <option class="toggle-vis" data-column="15" value="15" selected>Nama Institusi Pendidikan</option>
                    <option class="toggle-vis" data-column="16" value="16" selected>Job Vacancy</option>
                    <option class="toggle-vis" data-column="17" value="17" selected>Peminatan MIKA</option>
                    <option class="toggle-vis" data-column="18" value="18" selected>STR Aktif</option>
                    <option class="toggle-vis" data-column="19,20" value="19,20" selected>Tes Bidang Kerja</option>
                    <option class="toggle-vis" data-column="21,22" value="21,22" selected>Psikotes</option>
                    <option class="toggle-vis" data-column="23,24" value="23,24" selected>Interview & Assesment</option>
                    <option class="toggle-vis" data-column="25,26" value="25,26" selected>Background Check</option>
                    <option class="toggle-vis" data-column="27,28" value="27,28" selected>Negosiasi Gaji</option>
                    <option class="toggle-vis" data-column="29,30" value="29,30" selected>Medical Check-Up</option>
                    <option class="toggle-vis" data-column="31" value="31" selected>Hiring (Join Date)</option>
                    <option class="toggle-vis" data-column="32" value="32" selected>Remarks</option>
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
                <table class="table border-0 w-100" id="data-kandidat">
                    <thead style="line-height: 0;" class="header-table bg-secondary">
                        <tr>
                            {{-- Fixed --}}
                            <th class="text-color-text-hierarchy-2 border bg-secondary header-table" rowspan="2">No.</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary header-table" rowspan="2">ID</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary header-table" rowspan="2">Candidate</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary header-table" rowspan="2">Status</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary header-table" rowspan="2">Jenis Kelamin</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary header-table" rowspan="2">Tanggal Lahir</th>
                            {{-- end --}}
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Email</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">No Whatsapp</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Status Pernikahan</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Kota Domisili</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Provinsi</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Sumber Sourcing</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Agama</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Strata Pendidikan</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Program Studi</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Nama Institusi Pendidikan</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Job Vacancy</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Peminatan MIKA</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">STR Aktif</th>
                            <th class="align-middle text-color-text-hierarchy-2 text-center border" colspan="2">Test Bidang Kerja</th>
                            <th class="align-middle text-color-text-hierarchy-2 text-center border" colspan="2">Psikotes</th>
                            <th class="align-middle text-color-text-hierarchy-2 text-center border" colspan="2">Interview</th>
                            <th class="align-middle text-color-text-hierarchy-2 text-center border" colspan="2">Bakground Check</th>
                            <th class="align-middle text-color-text-hierarchy-2 text-center border" colspan="2">Negosiasi Gaji</th>
                            <th class="align-middle text-color-text-hierarchy-2 text-center border" colspan="2">MCU</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Hiring (Join Date)</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Remarks</th>
                        </tr>
                        <tr>
                            {{-- Test Bidang Kerja --}}
                            <th class="text-color-text-hierarchy-2 border">Tanggal</th>
                            <th class="text-color-text-hierarchy-2 border">Hasil</th>
                            {{-- Psikotes --}}
                            <th class="text-color-text-hierarchy-2 border">Tanggal</th>
                            <th class="text-color-text-hierarchy-2 border">Hasil</th>
                            {{-- Interview --}}
                            <th class="text-color-text-hierarchy-2 border">Tanggal</th>
                            <th class="text-color-text-hierarchy-2 border">Hasil</th>
                            {{-- Background Check --}}
                            <th class="text-color-text-hierarchy-2 border">Tanggal</th>
                            <th class="text-color-text-hierarchy-2 border">Hasil</th>
                            {{-- Negosiasi Gaji --}}
                            <th class="text-color-text-hierarchy-2 border">Tanggal</th>
                            <th class="text-color-text-hierarchy-2 border">Hasil</th>
                            {{-- MCU --}}
                            <th class="text-color-text-hierarchy-2 border">Tanggal</th>
                            <th class="text-color-text-hierarchy-2 border">Hasil</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Filter --}}
@include('pages.components.analytics._filter-data-kandidat')
