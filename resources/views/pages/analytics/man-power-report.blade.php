<div class="row">
    <div class="col-6">
        @include('pages.components.title._title-analytics', [
        'title' => 'Report Man Power',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
        ])
    </div>
    <div class="col-6">
        <div class="row d-flex justify-content-end">
            <div class="col-3">
                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalManPower">
                    Filter
                </button>
            </div>

            <div class="col-3">
                <select class="form-control select2-multiple w-100" data-size="8" name="column_name" id="column_name" multiple="multiple" data-live-search="true" data-actions-box="true" title="Choose columns" data-selected-text-format="count > 3">
                    <option class="toggle-vis" data-month="0" data-column="4,5,6" value="4,5,6">Januari</option>
                    <option class="toggle-vis" data-month="1" data-column="7,8,9" value="7,8,9">Februari</option>
                    <option class="toggle-vis" data-month="2" data-column="10,11,12" value="10,11,12">Maret</option>
                    <option class="toggle-vis" data-month="3" data-column="13,14,15" value="13,14,15">April</option>
                    <option class="toggle-vis" data-month="4" data-column="16,17,18" value="16,17,18">Mei</option>
                    <option class="toggle-vis" data-month="5" data-column="19,20,21" value="19,20,21">Juni</option>
                    <option class="toggle-vis" data-month="6" data-column="22,23,24" value="22,23,24">Juli</option>
                    <option class="toggle-vis" data-month="7" data-column="25,26,27" value="25,26,27">Agustus</option>
                    <option class="toggle-vis" data-month="8" data-column="28,29,30" value="28,29,30">September</option>
                    <option class="toggle-vis" data-month="9" data-column="31,32,33" value="31,32,33">Oktober</option>
                    <option class="toggle-vis" data-month="10" data-column="34,35,36" value="34,35,36">November</option>
                    <option class="toggle-vis" data-month="11" data-column="37,38,39" value="37,38,39">Desember</option>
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
                    <a class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel_man">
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
            <div class="card-body p-8 m-0">
                <table class="table border-0" id="man-power">
                    <thead style="line-height: 0;" class="header-table bg-secondary">
                        <tr>
                            {{-- Fixed --}}
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="2">Agrinesia</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="2">Job Function</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="2">Department</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="2">Bagian</th>
                            {{-- End --}}
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="3">Januari 2023</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="3">Februari 2023</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="3">Maret 2023</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="3">April 2023</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="3">Mei 2023</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="3">Juni 2023</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="3">Juli 2023</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="3">Agustus 2023</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="3">September 2023</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="3">Oktober 2023</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="3">November 2023</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="3">Desember 2023</th>
                        </tr>
                        <tr>
                            {{-- Januari --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Std MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Aktual MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Deviasi</th>
                            {{-- Februari --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Std MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Aktual MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Deviasi</th>
                            {{-- Maret --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Std MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Aktual MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Deviasi</th>
                            {{-- April --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Std MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Aktual MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Deviasi</th>
                            {{-- Mei --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Std MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Aktual MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Deviasi</th>
                            {{-- Juni --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Std MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Aktual MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Deviasi</th>
                            {{-- Juli --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Std MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Aktual MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Deviasi</th>
                            {{-- Agustus --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Std MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Aktual MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Deviasi</th>
                            {{-- September --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Std MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Aktual MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Deviasi</th>
                            {{-- Oktober --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Std MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Aktual MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Deviasi</th>
                            {{-- November --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Std MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Aktual MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Deviasi</th>
                            {{-- Desember --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Std MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Aktual MPP</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Deviasi</th>
                        </tr>
                    </thead>

                    <tfoot style="line-height: 0;" class="header-table bg-secondary tfoot-man-power">
                        <tr>
                            {{-- Fixed --}}
                            <th class="text-color-text-hierarchy-2 border bg-secondary">Grand Total :</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            {{-- End --}}
                            {{-- </tr>
                        <tr> --}}
                            {{-- Januari --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="std_jan"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="aktual_jan"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="devi_jan"></th>
                            {{-- Februari --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="std_feb"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="aktual_feb"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="devi_feb"></th>
                            {{-- Maret --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="std_mar"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="aktual_mar"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="devi_mar"></th>
                            {{-- April --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="std_apr"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="aktual_apr"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="devi_apr"></th>
                            {{-- Mei --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="std_mei"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="aktual_mei"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="devi_mei"></th>
                            {{-- Juni --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="std_jun"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="aktual_jun"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="devi_jun"></th>
                            {{-- Juli --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="std_jul"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="aktual_jul"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="devi_jul"></th>
                            {{-- Agustus --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="std_ags"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="aktual_ags"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="devi_ags"></th>
                            {{-- September --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="std_sep"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="aktual_sep"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="devi_sep"></th>
                            {{-- Oktober --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="std_okt"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="aktual_okt"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="devi_okt"></th>
                            {{-- November --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="std_nov"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="aktual_nov"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="devi_nov"></th>
                            {{-- Desember --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="std_des"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="aktual_des"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="devi_des"></th>
                        </tr>
                    </tfoot>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Filter --}}
@include('pages.components.analytics._filter-man-power')
