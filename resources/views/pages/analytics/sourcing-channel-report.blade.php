<div class="row">
    <div class="col-6">
        @include('pages.components.title._title-analytics', [
        'title' => 'Report Sourcing Channel',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
        ])
    </div>
    <div class="col-6">
        <div class="row justify-content-end">
            <div class="col-3">
                <button type="button" class="btn btn-secondary w-100" data-toggle="modal" data-target="#modalSourcingChannel">
                    Filter
                </button>
            </div>
            <div class="col-3">
                <select class="form-control select2-multiple w-100" data-size="8" name="column_name" id="column_name" multiple="multiple" data-live-search="true" data-actions-box="true" title="Choose columns" data-selected-text-format="count > 3">
                    <option class="toggle-vis" data-column="3" value="3" selected>Kode Job Vacancy</option>
                    <option class="toggle-vis" data-column="4" value="4" selected>Total Pelamar</option>
                    <option class="toggle-vis" data-column="5,6" value="5,6" selected>Web Karir</option>
                    <option class="toggle-vis" data-column="7,8" value="7,8" selected>Jobstreet</option>
                    <option class="toggle-vis" data-column="9,10" value="9,10" selected>LinkedIn</option>
                    <option class="toggle-vis" data-column="11,12" value="11,12" selected>Jobs</option>
                    <option class="toggle-vis" data-column="13,14" value="13,14" selected>Jobseeker</option>
                    <option class="toggle-vis" data-column="15,16" value="15,16" selected>Campus</option>
                    <option class="toggle-vis" data-column="17,18" value="17,18" selected>Referensi</option>
                    <option class="toggle-vis" data-column="19,20" value="19,20" selected>Social Media</option>
                    <option class="toggle-vis" data-column="21,22" value="21,22" selected>Komunitas</option>
                    <option class="toggle-vis" data-column="23,24" value="23,24" selected>Messanger</option>
                    <option class="toggle-vis" data-column="25,26" value="25,26" selected>Brosur</option>
                    <option class="toggle-vis" data-column="27,28" value="27,28" selected>Job Fair</option>
                    <option class="toggle-vis" data-column="29" value="29" selected>Total Prosentase</option>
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
                    <a class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel_sourcing">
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
                <table class="table border-0" id="sourcing-channel">
                    <thead style="line-height: 0;" class="bg-secondary">
                        <tr>
                            {{-- Fixed --}}
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="3">No.</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="3">Agrinesia</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary" rowspan="3">Job Vacancy</th>
                            {{-- End --}}
                            <th class="text-color-text-hierarchy-2 border text-center" rowspan="3">Kode Job Vacancy</th>
                            <th class="text-color-text-hierarchy-2 border text-center" rowspan="3">Total Pelamar</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="24">Sumber Sourcing</th>
                            <th class="text-color-text-hierarchy-2 border text-center" rowspan="3" id="total">Total Prosentase</th>
                        </tr>
                        <tr>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Web Karir</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Portal Job Street</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Portal LinkedIn</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Portal Jobs DB</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Portal Jobseeker</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Campus Hiring</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Referensi</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Social Media</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Group Komunital</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Messanger Services</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Brosur / Flyer</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Job Fair</th>
                        </tr>
                        <tr>
                            {{-- Web Karir --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Jml</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Prosentase</th>
                            {{-- Portal Jobstreet --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Jml</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Prosentase</th>
                            {{-- Portal LinkedIn --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Jml</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Prosentase</th>
                            {{-- Portal Jobs DB --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Jml</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Prosentase</th>
                            {{-- Portal Jobseeker --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Jml</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Prosentase</th>
                            {{-- Campus Hiring --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Jml</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Prosentase</th>
                            {{-- Referensi --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Jml</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Prosentase</th>
                            {{-- Social Media --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Jml</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Prosentase</th>
                            {{-- Group Komunitas --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Jml</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Prosentase</th>
                            {{-- Messanger Services --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Jml</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Prosentase</th>
                            {{-- Brosur / Flyer --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Jml</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Prosentase</th>
                            {{-- Job Fair --}}
                            <th class="text-color-text-hierarchy-2 border text-center">Jml</th>
                            <th class="text-color-text-hierarchy-2 border text-center">Prosentase</th>
                        </tr>
                    </thead>

                    <tfoot style="line-height: 0;" class="bg-secondary tfoot-sourcing-channel">
                        <tr>
                            {{-- Fixed --}}
                            <th class="text-color-text-hierarchy-2 border bg-secondary">Grand Total :</th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            <th class="text-color-text-hierarchy-2 border bg-secondary"></th>
                            {{-- End --}}
                            <th class="text-color-text-hierarchy-2 border"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="pelamar"></th>
                        {{-- </tr>

                        <tr> --}}
                            {{-- Web Karir --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="web_jml"></th>
                            <th class="text-color-text-hierarchy-2 border text-center web_pro" id="web_pro"></th>
                            {{-- Portal Jobstreet --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="jobs_jml"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="jobs_pro"></th>
                            {{-- Portal LinkedIn --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="link_jml"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="link_pro"></th>
                            {{-- Portal Jobs DB --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="db_jml"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="db_pro"></th>
                            {{-- Portal Jobseeker --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="seek_jml"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="seek_pro"></th>
                            {{-- Campus Hiring --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="kam_jml"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="kam_pro"></th>
                            {{-- Referensi --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="ref_jml"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="ref_pro"></th>
                            {{-- Social Media --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="sos_jml"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="sos_pro"></th>
                            {{-- Group Komunitas --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="group_jml"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="group_pro"></th>
                            {{-- Messanger Services --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="serv_jml"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="serv_pro"></th>
                            {{-- Brosur / Flyer --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="bros_jml"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="bros_pro"></th>
                            {{-- Job Fair --}}
                            <th class="text-color-text-hierarchy-2 border text-center" id="job_jml"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="job_pro"></th>
                            <th class="text-color-text-hierarchy-2 border text-center" id="prosentase"></th>
                        </tr>
                        {{-- <tr>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Web Karir</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Portal Job Street</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Portal LinkedIn</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Portal Jobs DB</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Portal Jobseeker</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Campus Hiring</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Referensi</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Social Media</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Group Komunital</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Messanger Services</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Brosur / Flyer</th>
                            <th class="text-color-text-hierarchy-2 border text-center" colspan="2">Job Fair</th>
                        </tr> --}}
                    </tfoot>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Filter --}}
@include('pages.components.analytics._filter-sourcing-channel')
