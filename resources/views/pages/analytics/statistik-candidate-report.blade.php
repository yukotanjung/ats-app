<div class="row">
    <div class="col-6">
        @include('pages.components.title._title-analytics', [
        'title' => 'Statistik Kandidat',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
        ])
    </div>
</div>

<div class="row">
    {{-- Jumlah Kandidat Per Job Vacancy --}}
    <div class="col-12 mb-8">
        <div class="row">
            <div class="col-6">
                <div class="card card-custom card-border overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <div class="d-flex flex-column p-0 m-0">
                            <h3 class="text-color-main-text font-size-heading-1 pb-1">Tabel Jumlah Kandidat Per Job Vacancy</h3>
                        </div>
                    </div>

                    <div class="card-body px-8 pb-8 pt-0 m-0">
                        <div class="float-right d-flex gap-8">
                            <div>
                                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalFilterApplicant">
                                    Filter
                                </button>
                            </div>

                            <div>
                                <div class="input-icon">
                                    <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                                    <span>
                                        <i class="flaticon2-search-1 icon-md"></i>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel_applicant">
                                    <iconify-icon icon="fa6-solid:file-excel"></iconify-icon>
                                </a>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-danger font-weight-bold btn-md" style="font-size: 20px;padding: 6px 8px 0px;" id="btn_export_pdf_applicant">
                                    <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                                </a>
                            </div>
                        </div>

                        <table class="table border-0 w-100" id="tableApplicant">
                            <thead style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Job Vacancy</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Jumlah</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Prosentase</th>
                                </tr>
                            </thead>
                            <tfoot style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">All Job</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="total-tableApplicant"></th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="prosentase-tableApplicant"></th>
                                </tr>
                            </tfoot>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card card-custom card-border border-radius-8 overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Grafik Jumlah Kandidat Per Job Vacancy</h3>
                    </div>

                    <div class="card-body overflow-auto px-8 pb-8 pt-0 m-0">
                        <div id="pc-Applicant-loading" class="ssc-square border-radius-8 w-100" style="height: 300px;"></div>
                        <div id="chartApplicant" style="display: none;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Status Kandidat --}}
    <div class="col-12 mb-8">
        <div class="row">
            <div class="col-6">
                <div class="card card-custom card-border overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <div class="d-flex flex-column p-0 m-0">
                            <h3 class="text-color-main-text font-size-heading-1 pb-1">Tabel Status Kandidat</h3>
                        </div>
                    </div>

                    <div class="card-body px-8 pb-8 pt-0 m-0">
                        <div class="float-right d-flex gap-8">
                            <div>
                                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalFilterStatusApplicant">
                                    Filter
                                </button>
                            </div>

                            <div>
                                <div class="input-icon">
                                    <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                                    <span>
                                        <i class="flaticon2-search-1 icon-md"></i>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel_status_applicant">
                                    <iconify-icon icon="fa6-solid:file-excel"></iconify-icon>
                                </a>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-danger font-weight-bold btn-md" style="font-size: 20px;padding: 6px 8px 0px;" id="btn_export_pdf_status_applicant">
                                    <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                                </a>
                            </div>
                        </div>

                        <table class="table border-0 w-100" id="tableStatusApplicant">
                            <thead style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Status Kandidat</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Jumlah</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Prosentase</th>
                                </tr>
                            </thead>
                            <tfoot style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">All Status</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="total-tableStatusApplicant"></th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="prosentase-tableStatusApplicant"></th>
                                </tr>
                            </tfoot>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card card-custom card-border border-radius-8 overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Grafik Status Kandidat</h3>
                    </div>

                    <div class="card-body overflow-auto px-8 pb-8 pt-0 m-0">
                        <div id="pc-StatusApplicant-loading" class="ssc-square border-radius-8 w-100" style="height: 300px;"></div>
                        <div id="chartStatusApplicant" style="display: none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Status Proses --}}
    <div class="col-12 mb-8">
        <div class="row">
            <div class="col-6">
                <div class="card card-custom card-border overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <div class="d-flex flex-column p-0 m-0">
                            <h3 class="text-color-main-text font-size-heading-1 pb-1">Tabel Status Proses</h3>
                        </div>
                    </div>

                    <div class="card-body px-8 pb-8 pt-0 m-0">
                        <div class="float-right d-flex gap-8">
                            <div>
                                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalFilterStatusProcess">
                                    Filter
                                </button>
                            </div>

                            <div>
                                <div class="input-icon">
                                    <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                                    <span>
                                        <i class="flaticon2-search-1 icon-md"></i>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel_status_process">
                                    <iconify-icon icon="fa6-solid:file-excel"></iconify-icon>
                                </a>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-danger font-weight-bold btn-md" style="font-size: 20px;padding: 6px 8px 0px;" id="btn_export_pdf_status_process">
                                    <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                                </a>
                            </div>
                        </div>

                        <table class="table border-0 w-100" id="tableStatusProcess">
                            <thead style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Status Proses</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Jumlah</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Prosentase</th>
                                </tr>
                            </thead>
                            <tfoot style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">All Proses</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="total-tableStatusProcess"></th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="prosentase-tableStatusProcess"></th>
                                </tr>
                            </tfoot>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card card-custom card-border border-radius-8 overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Grafik Status Proses</h3>
                    </div>

                    <div class="card-body overflow-auto px-8 pb-8 pt-0 m-0">
                        <div id="pc-StatusProcess-loading" class="ssc-square border-radius-8 w-100" style="height: 300px;"></div>
                        <div id="chartStatusProcess" style="display: none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Status FPTK --}}
    <div class="col-12 mb-8">
        <div class="row">
            <div class="col-6">
                <div class="card card-custom card-border overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <div class="d-flex flex-column p-0 m-0">
                            <h3 class="text-color-main-text font-size-heading-1 pb-1">Tabel Status Requisition</h3>
                        </div>
                    </div>

                    <div class="card-body px-8 pb-8 pt-0 m-0">
                        <div class="float-right d-flex gap-8">
                            <div>
                                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalFilterStatusFPTK">
                                    Filter
                                </button>
                            </div>

                            <div>
                                <div class="input-icon">
                                    <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                                    <span>
                                        <i class="flaticon2-search-1 icon-md"></i>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel_status_fptk">
                                    <iconify-icon icon="fa6-solid:file-excel"></iconify-icon>
                                </a>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-danger font-weight-bold btn-md" style="font-size: 20px;padding: 6px 8px 0px;" id="btn_export_pdf_status_fptk">
                                    <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                                </a>
                            </div>
                        </div>

                        <table class="table border-0 w-100" id="tableStatusFPTK">
                            <thead style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Status Requisition</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Jumlah</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Prosentase</th>
                                </tr>
                            </thead>
                            <tfoot style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">All Requisition</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="total-tableStatusFPTK"></th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="prosentase-tableStatusFPTK"></th>
                                </tr>
                            </tfoot>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card card-custom card-border border-radius-8 overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Grafik Status Requisition</h3>
                    </div>

                    <div class="card-body overflow-auto px-8 pb-8 pt-0 m-0">
                        <div id="pc-StatusFPTK-loading" class="ssc-square border-radius-8 w-100" style="height: 300px;"></div>
                        <div id="chartStatusFPTK" style="display: none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Status Masa Probation (HOLD) --}}
    {{-- <div class="col-12 mb-8">
        <div class="row">
            <div class="col-6">
                <div class="card card-custom card-border overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <div class="d-flex flex-column p-0 m-0">
                            <h3 class="text-color-main-text font-size-heading-1 pb-1">Status Masa Probation</h3>
                        </div>
                    </div>

                    <div class="card-body px-8 pb-8 pt-0 m-0">
                        <div class="float-right d-flex gap-8">
                            <div>
                                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalFilterStatusMasaProbation">
                                    Filter
                                </button>
                            </div>

                            <div>
                                <div class="input-icon">
                                    <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                                    <span>
                                        <i class="flaticon2-search-1 icon-md"></i>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel_status_masa_probation">
                                    <iconify-icon icon="fa6-solid:file-excel"></iconify-icon>
                                </a>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-danger font-weight-bold btn-md" style="font-size: 20px;padding: 6px 8px 0px;" id="btn_export_pdf_status_masa_probation">
                                    <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                                </a>
                            </div>
                        </div>

                        <table class="table border-0 w-100" id="statistik-kandidat">
                            <thead style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Status Probation</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Jumlah</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Prosentase</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card card-custom card-border border-radius-8 overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Pie Chart Status Masa Probation</h3>
                    </div>

                    <div class="card-body overflow-auto px-8 pb-8 pt-0 m-0">
                        <div id="pc-status-masa-probation-loading" class="ssc-square border-radius-8 w-100" style="height: 300px;"></div>
                        <div id="chart-status-masa-probation" style="display: none;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    {{-- Provinsi --}}
    <div class="col-12 mb-8">
        <div class="row">
            <div class="col-6">
                <div class="card card-custom card-border overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <div class="d-flex flex-column p-0 m-0">
                            <h3 class="text-color-main-text font-size-heading-1 pb-1">Tabel Provinsi</h3>
                        </div>
                    </div>

                    <div class="card-body px-8 pb-8 pt-0 m-0">
                        <div class="float-right d-flex gap-8">
                            <div>
                                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalFilterProvince">
                                    Filter
                                </button>
                            </div>

                            <div>
                                <div class="input-icon">
                                    <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                                    <span>
                                        <i class="flaticon2-search-1 icon-md"></i>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel_province">
                                    <iconify-icon icon="fa6-solid:file-excel"></iconify-icon>
                                </a>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-danger font-weight-bold btn-md" style="font-size: 20px;padding: 6px 8px 0px;" id="btn_export_pdf_province">
                                    <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                                </a>
                            </div>
                        </div>

                        <table class="table border-0 w-100" id="tableProvince">
                            <thead style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Provinsi</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Jumlah</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Prosentase</th>
                                </tr>
                            </thead>
                            <tfoot style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">All Provinsi</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="total-tableProvince"></th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="prosentase-tableProvince"></th>
                                </tr>
                            </tfoot>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card card-custom card-border border-radius-8 overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Grafik Provinsi</h3>
                    </div>

                    <div class="card-body overflow-auto px-8 pb-8 pt-0 m-0">
                        <div id="pc-Province-loading" class="ssc-square border-radius-8 w-100" style="height: 300px;"></div>
                        <div id="chartProvince" style="display: none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kota/Kabupaten --}}
    <div class="col-12 mb-8">
        <div class="row">
            <div class="col-6">
                <div class="card card-custom card-border overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <div class="d-flex flex-column p-0 m-0">
                            <h3 class="text-color-main-text font-size-heading-1 pb-1">Tabel Kota/Kabupaten</h3>
                        </div>
                    </div>

                    <div class="card-body px-8 pb-8 pt-0 m-0">
                        <div class="float-right d-flex gap-8">
                            <div>
                                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalFilterCity">
                                    Filter
                                </button>
                            </div>

                            <div>
                                <div class="input-icon">
                                    <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                                    <span>
                                        <i class="flaticon2-search-1 icon-md"></i>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel_city">
                                    <iconify-icon icon="fa6-solid:file-excel"></iconify-icon>
                                </a>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-danger font-weight-bold btn-md" style="font-size: 20px;padding: 6px 8px 0px;" id="btn_export_pdf_city">
                                    <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                                </a>
                            </div>
                        </div>

                        <table class="table border-0 w-100" id="tableCity">
                            <thead style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Kota/Kabupaten</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Jumlah</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Prosentase</th>
                                </tr>
                            </thead>
                            <tfoot style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">All Kota/Kab</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="total-tableCity"></th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="prosentase-tableCity"></th>
                                </tr>
                            </tfoot>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card card-custom card-border border-radius-8 overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Grafik Kota/Kabupaten</h3>
                    </div>

                    <div class="card-body overflow-auto px-8 pb-8 pt-0 m-0">
                        <div id="pc-City-loading" class="ssc-square border-radius-8 w-100" style="height: 300px;"></div>
                        <div id="chartCity" style="display: none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Jenis Kelamin --}}
    <div class="col-12 mb-8">
        <div class="row">
            <div class="col-6">
                <div class="card card-custom card-border overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <div class="d-flex flex-column p-0 m-0">
                            <h3 class="text-color-main-text font-size-heading-1 pb-1">Tabel Jenis Kelamin</h3>
                        </div>
                    </div>

                    <div class="card-body px-8 pb-8 pt-0 m-0">
                        <div class="float-right d-flex gap-8">
                            <div>
                                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalFilterGender">
                                    Filter
                                </button>
                            </div>

                            <div>
                                <div class="input-icon">
                                    <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                                    <span>
                                        <i class="flaticon2-search-1 icon-md"></i>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel_gender">
                                    <iconify-icon icon="fa6-solid:file-excel"></iconify-icon>
                                </a>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-danger font-weight-bold btn-md" style="font-size: 20px;padding: 6px 8px 0px;" id="btn_export_pdf_gender">
                                    <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                                </a>
                            </div>
                        </div>

                        <table class="table border-0 w-100" id="tableGender">
                            <thead style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Gender</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Jumlah</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Prosentase</th>
                                </tr>
                            </thead>
                            <tfoot style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">All Gender</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="total-tableGender"></th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="prosentase-tableGender"></th>
                                </tr>
                            </tfoot>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card card-custom card-border border-radius-8 overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Grafik Jenis Kelamin</h3>
                    </div>

                    <div class="card-body overflow-auto px-8 pb-8 pt-0 m-0">
                        <div id="pc-Gender-loading" class="ssc-square border-radius-8 w-100" style="height: 300px;"></div>
                        <div id="chartGender" style="display: none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Status Nikah --}}
    <div class="col-12 mb-8">
        <div class="row">
            <div class="col-6">
                <div class="card card-custom card-border overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <div class="d-flex flex-column p-0 m-0">
                            <h3 class="text-color-main-text font-size-heading-1 pb-1">Tabel Status Nikah</h3>
                        </div>
                    </div>

                    <div class="card-body px-8 pb-8 pt-0 m-0">
                        <div class="float-right d-flex gap-8">
                            <div>
                                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalFilterMarital">
                                    Filter
                                </button>
                            </div>

                            <div>
                                <div class="input-icon">
                                    <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                                    <span>
                                        <i class="flaticon2-search-1 icon-md"></i>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel_marital">
                                    <iconify-icon icon="fa6-solid:file-excel"></iconify-icon>
                                </a>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-danger font-weight-bold btn-md" style="font-size: 20px;padding: 6px 8px 0px;" id="btn_export_pdf_marital">
                                    <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                                </a>
                            </div>
                        </div>

                        <table class="table border-0 w-100" id="tableMarital">
                            <thead style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Gender</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Jumlah</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Prosentase</th>
                                </tr>
                            </thead>
                            <tfoot style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">All Status Nikah</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="total-tableMarital"></th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="prosentase-tableMarital"></th>
                                </tr>
                            </tfoot>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card card-custom card-border border-radius-8 overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Grafik Status Nikah</h3>
                    </div>

                    <div class="card-body overflow-auto px-8 pb-8 pt-0 m-0">
                        <div id="pc-Marital-loading" class="ssc-square border-radius-8 w-100" style="height: 300px;"></div>
                        <div id="chartMarital" style="display: none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Strata Pendidikan --}}
    <div class="col-12 mb-8">
        <div class="row">
            <div class="col-6">
                <div class="card card-custom card-border overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <div class="d-flex flex-column p-0 m-0">
                            <h3 class="text-color-main-text font-size-heading-1 pb-1">Tabel Strata Pendidikan</h3>
                        </div>
                    </div>

                    <div class="card-body px-8 pb-8 pt-0 m-0">
                        <div class="float-right d-flex gap-8">
                            <div>
                                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalFilterEduc">
                                    Filter
                                </button>
                            </div>

                            <div>
                                <div class="input-icon">
                                    <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                                    <span>
                                        <i class="flaticon2-search-1 icon-md"></i>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel_educ">
                                    <iconify-icon icon="fa6-solid:file-excel"></iconify-icon>
                                </a>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-danger font-weight-bold btn-md" style="font-size: 20px;padding: 6px 8px 0px;" id="btn_export_pdf_educ">
                                    <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                                </a>
                            </div>
                        </div>

                        <table class="table border-0 w-100" id="tableEduc">
                            <thead style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Strata Pendidikan</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Jumlah</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Prosentase</th>
                                </tr>
                            </thead>
                            <tfoot style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">All Pendidikan</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="total-tableEduc"></th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="prosentase-tableEduc"></th>
                                </tr>
                            </tfoot>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card card-custom card-border border-radius-8 overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Grafik Strata Pendidikan</h3>
                    </div>

                    <div class="card-body overflow-auto px-8 pb-8 pt-0 m-0">
                        <div id="pc-Educ-loading" class="ssc-square border-radius-8 w-100" style="height: 300px;"></div>
                        <div id="chartEduc" style="display: none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Religion --}}
    <div class="col-12 mb-8">
        <div class="row">
            <div class="col-6">
                <div class="card card-custom card-border overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <div class="d-flex flex-column p-0 m-0">
                            <h3 class="text-color-main-text font-size-heading-1 pb-1">Tabel Religion</h3>
                        </div>
                    </div>

                    <div class="card-body px-8 pb-8 pt-0 m-0">
                        <div class="float-right d-flex gap-8">
                            <div>
                                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalFilterReligion">
                                    Filter
                                </button>
                            </div>

                            <div>
                                <div class="input-icon">
                                    <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                                    <span>
                                        <i class="flaticon2-search-1 icon-md"></i>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel_religion">
                                    <iconify-icon icon="fa6-solid:file-excel"></iconify-icon>
                                </a>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-danger font-weight-bold btn-md" style="font-size: 20px;padding: 6px 8px 0px;" id="btn_export_pdf_religion">
                                    <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                                </a>
                            </div>
                        </div>

                        <table class="table border-0 w-100" id="tableReligion">
                            <thead style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Religion</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Jumlah</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Prosentase</th>
                                </tr>
                            </thead>
                            <tfoot style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">All Religion</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="total-tableReligion"></th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="prosentase-tableReligion"></th>
                                </tr>
                            </tfoot>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card card-custom card-border border-radius-8 overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Grafik Religion</h3>
                    </div>

                    <div class="card-body overflow-auto px-8 pb-8 pt-0 m-0">
                        <div id="pc-Religion-loading" class="ssc-square border-radius-8 w-100" style="height: 300px;"></div>
                        <div id="chartReligion" style="display: none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Institusi Pendidikan --}}
    <div class="col-12 mb-8">
        <div class="row">
            <div class="col-6">
                <div class="card card-custom card-border overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <div class="d-flex flex-column p-0 m-0">
                            <h3 class="text-color-main-text font-size-heading-1 pb-1">Tabel Institusi Pendidikan</h3>
                        </div>
                    </div>

                    <div class="card-body px-8 pb-8 pt-0 m-0">
                        <div class="float-right d-flex gap-8">
                            <div>
                                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalFilterInstitution">
                                    Filter
                                </button>
                            </div>

                            <div>
                                <div class="input-icon">
                                    <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                                    <span>
                                        <i class="flaticon2-search-1 icon-md"></i>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel_institution">
                                    <iconify-icon icon="fa6-solid:file-excel"></iconify-icon>
                                </a>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-danger font-weight-bold btn-md" style="font-size: 20px;padding: 6px 8px 0px;" id="btn_export_pdf_institution">
                                    <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                                </a>
                            </div>
                        </div>

                        <table class="table border-0 w-100" id="tableInstitution">
                            <thead style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Institusi Pendidikan</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Jumlah</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Prosentase</th>
                                </tr>
                            </thead>
                            <tfoot style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">All Institusi</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="total-tableInstitution"></th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table" id="prosentase-tableInstitution"></th>
                                </tr>
                            </tfoot>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card card-custom card-border border-radius-8 overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Grafik Institusi Pendidikan</h3>
                    </div>

                    <div class="card-body overflow-auto px-8 pb-8 pt-0 m-0">
                        <div id="pc-Institution-loading" class="ssc-square border-radius-8 w-100" style="height: 300px;"></div>
                        <div id="chartInstitution" style="display: none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Institusi Pendidikan vs Hasil Seleksi --}}
    {{-- <div class="col-12 mb-8">
        <div class="row">
            <div class="col-6">
                <div class="card card-custom card-border overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <div class="d-flex flex-column p-0 m-0">
                            <h3 class="text-color-main-text font-size-heading-1 pb-1">Institusi Pendidikan vs Hasil Seleksi</h3>
                        </div>
                    </div>

                    <div class="card-body px-8 pb-8 pt-0 m-0">
                        <div class="float-right d-flex gap-8">
                            <div>
                                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalFilterIntitutionVSelection">
                                    Filter
                                </button>
                            </div>

                            <div>
                                <div class="input-icon">
                                    <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                                    <span>
                                        <i class="flaticon2-search-1 icon-md"></i>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel_institution_v_selection">
                                    <iconify-icon icon="fa6-solid:file-excel"></iconify-icon>
                                </a>
                            </div>

                            <div>
                                <a href="#" class="btn btn-outline-danger font-weight-bold btn-md" style="font-size: 20px;padding: 6px 8px 0px;" id="btn_export_pdf_institution_v_selection">
                                    <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
                                </a>
                            </div>
                        </div>
                        <table class="table border-0 w-100" id="statistik-institution-v-selection">
                            <thead style="line-height: 0;" class="bg-secondary">
                                <tr>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Institusi Pendidikan</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Jumlah Pelamar</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Hired</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Failed</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">Lulus Probation</th>
                                    <th class="text-color-text-hierarchy-2 border bg-secondary header-table">% Lulus Probation</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card card-custom card-border border-radius-8 overflow-x-hidden h-100">
                    <div class="card-header border-0 bg-white p-8 m-0">
                        <h3 class="align-self-center text-color-main-text font-size-heading-1 pb-1">Pie Chart Institusi Pendidikan vs Hasil Seleksi</h3>
                    </div>

                    <div class="card-body overflow-auto px-8 pb-8 pt-0 m-0">
                        <div id="pc-institution-v-selection-loading" class="ssc-square border-radius-8 w-100" style="height: 300px;"></div>
                        <div id="chart-institution-v-selection" style="display: none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
</div>

{{-- modal filter --}}
@include('pages.components.analytics._filter-statistik-kandidat')
