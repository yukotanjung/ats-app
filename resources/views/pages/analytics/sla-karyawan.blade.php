<div class="row">
    <div class="col-6">
        @include('pages.components.title._title-analytics', [
        'title' => 'Report SLA Karyawan',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
        ])
    </div>
    <div class="col-6">
        <div class="row d-flex justify-content-end">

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
                <table class="table border-0" id="sla-karyawan">
                    <thead style="line-height: 0;" class="bg-secondary">
                        <tr>
                            {{-- Freeze --}}
                            <th class="text-color-text-hierarchy-2 border bg-secondary">No</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary">Position</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary">Placement Date</th>
                            {{-- End --}}
                            <th class="text-color-text-hierarchy-2 border">Last Status</th>
                            <th class="text-color-text-hierarchy-2 border">New Status</th>
                            <th class="text-color-text-hierarchy-2 border">SLA FPK</th>
                            <th class="text-color-text-hierarchy-2 border">SLA Recruitment</th>
                            <th class="text-color-text-hierarchy-2 border">Candidate Required</th>
                            <th class="text-color-text-hierarchy-2 border">Apply</th>
                            <th class="text-color-text-hierarchy-2 border">Interview</th>
                            <th class="text-color-text-hierarchy-2 border">Assesment</th>
                            <th class="text-color-text-hierarchy-2 border">MCU</th>
                            <th class="text-color-text-hierarchy-2 border">Onboarding</th>
                        </tr>
                    </thead>


                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Filter --}}
@include('pages.components.analytics._filter-pemenuhan-karyawan')
