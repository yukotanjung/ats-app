<div class="row">
    <div class="col-6">
        @include('pages.components.title._title-analytics', [
        'title' => 'Report Hasil Seleksi Keseluruhan',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
        ])
    </div>
    <div class="col-6">
        <div class="row justify-content-end">
            <div class="col-3">
                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalSeleksiKeseluruhan">
                    Filter
                </button>
            </div>
            <div class="col-3">
                <select class="form-control select2-multiple w-100" data-size="8" name="column_name" id="column_name" multiple="multiple" data-live-search="true" data-actions-box="true" title="Choose columns" data-selected-text-format="count > 3">
                    <option class="toggle-vis" data-column="3" value="3" selected>Department</option>
                    <option class="toggle-vis" data-column="4" value="4" selected>Bagian</option>
                    <option class="toggle-vis" data-column="5" value="5" selected>Kode Job Vacancy</option>
                    <option class="toggle-vis" data-column="6" value="6" selected>Total Jumlah Lamaran</option>
                    <option class="toggle-vis" data-column="7,8,9,10,11" value="7,8,9,10,11" selected>Test Bidang Kerja</option>
                    <option class="toggle-vis" data-column="12,13,14,15,16" value="12,13,14,15,16" selected>Psikotes</option>
                    <option class="toggle-vis" data-column="17,18,19,20,21" value="17,18,19,20,21" selected>Interview & Assesment</option>
                    <option class="toggle-vis" data-column="22,23,24,25" value="22,23,24,25" selected>Background Check</option>
                    <option class="toggle-vis" data-column="26,27,28,29,30" value="26,27,28,29,30" selected>Negosiasi Gaji</option>
                    <option class="toggle-vis" data-column="31,32,33,34,35" value="31,32,33,34,35" selected>Medical Check-Up</option>
                    <option class="toggle-vis" data-column="36,37,38,39" value="36,37,38,39" selected>Hired</option>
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
                <table class="table border-0" id="seleksi-keseluruhan">
                    <thead style="line-height: 0;" class="bg-secondary">
                        <tr>
                            {{-- Fixed --}}
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="2">No.</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="2">Agrinesia</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="2">Job Vacancy</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="2">Department</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="2">Bagian</th>
                            {{-- End --}}
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Kode Job Vacancy</th>
                            <th class="text-color-text-hierarchy-2 border" rowspan="2">Total Jumlah Lamaran</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="5">Test Bidang Kerja</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="5">Psikotes</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="5">Interview</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="4">Background Check</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="5">Negosiasi Gaji</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="5">MCU</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="4">Hired</th>
                        </tr>
                        <tr>
                            {{-- Test Bidang Kerja --}}
                            <th class="text-color-text-hierarchy-2 border">Dipanggil</th>
                            <th class="text-color-text-hierarchy-2 border">Hadir</th>
                            <th class="text-color-text-hierarchy-2 border">Lulus</th>
                            <th class="text-color-text-hierarchy-2 border">% Lulus</th>
                            <th class="text-color-text-hierarchy-2 border">Proporsi</th>
                            {{-- Psikotes --}}
                            <th class="text-color-text-hierarchy-2 border">Dipanggil</th>
                            <th class="text-color-text-hierarchy-2 border">Hadir</th>
                            <th class="text-color-text-hierarchy-2 border">Lulus</th>
                            <th class="text-color-text-hierarchy-2 border">% Lulus</th>
                            <th class="text-color-text-hierarchy-2 border">Proporsi</th>
                            {{-- Interview --}}
                            <th class="text-color-text-hierarchy-2 border">Dipanggil</th>
                            <th class="text-color-text-hierarchy-2 border">Hadir</th>
                            <th class="text-color-text-hierarchy-2 border">Lulus</th>
                            <th class="text-color-text-hierarchy-2 border">% Lulus</th>
                            <th class="text-color-text-hierarchy-2 border">Proporsi</th>
                            {{-- Background Check --}}
                            <th class="text-color-text-hierarchy-2 border">Jml Dicek</th>
                            <th class="text-color-text-hierarchy-2 border">Lulus</th>
                            <th class="text-color-text-hierarchy-2 border">% Lulus</th>
                            <th class="text-color-text-hierarchy-2 border">Proporsi</th>
                            {{-- Negosiasi Gaji --}}
                            <th class="text-color-text-hierarchy-2 border">Dipanggil</th>
                            <th class="text-color-text-hierarchy-2 border">Hadir</th>
                            <th class="text-color-text-hierarchy-2 border">Lulus</th>
                            <th class="text-color-text-hierarchy-2 border">% Lulus</th>
                            <th class="text-color-text-hierarchy-2 border">Proporsi</th>
                            {{-- MCU --}}
                            <th class="text-color-text-hierarchy-2 border">Dipanggil</th>
                            <th class="text-color-text-hierarchy-2 border">Hadir</th>
                            <th class="text-color-text-hierarchy-2 border">Lulus</th>
                            <th class="text-color-text-hierarchy-2 border">% Lulus</th>
                            <th class="text-color-text-hierarchy-2 border">Proporsi</th>
                            {{-- Hired --}}
                            <th class="text-color-text-hierarchy-2 border">Dipanggil</th>
                            <th class="text-color-text-hierarchy-2 border">Hired</th>
                            <th class="text-color-text-hierarchy-2 border">% Lulus</th>
                            <th class="text-color-text-hierarchy-2 border">Proporsi</th>
                        </tr>
                    </thead>

                    <tfoot style="line-height: 0;" class="bg-secondary tfoot-seleksi-keseluruhan">
                        <tr>
                            {{-- Fixed --}}
                            <th class="text-color-text-hierarchy-2 border bg-secondary">Grand Total</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            {{-- End --}}
                            <th class="text-color-text-hierarchy-2 border"></th>
                            <th class="text-color-text-hierarchy-2 border" id="jml_lamar"></th>
                        {{-- </tr>
                        <tr> --}}
                            {{-- Test Bidang Kerja --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="test_panggil"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="test_hadir"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="test_lulus"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="test_persen"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="test_pro"></th>
                            {{-- Psikotes --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="psi_panggil"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="psi_hadir"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="psi_lulus"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="psi_persen"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="psi_pro"></th>
                            {{-- Interview --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="int_panggil"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="int_hadir"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="int_lulus"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="int_persen"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="int_pro"></th>
                            {{-- Background Check --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="back_check"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="back_lulus"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="back_persen"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="back_pro"></th>
                            {{-- Negosiasi Gaji --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="nego_panggil"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="nego_hadir"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="nego_lulus"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="nego_persen"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="nego_pro"></th>
                            {{-- MCU --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="mcu_panggil"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="mcu_hadir"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="mcu_lulus"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="mcu_persen"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="mcu_pro"></th>
                            {{-- Hired --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="hire_panggil"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="hire_hired"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="hire_persen"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="hire_pro"></th>
                        </tr>
                    </tfoot>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Filter --}}
@include('pages.components.analytics._filter-seleksi-keseluruhan')
