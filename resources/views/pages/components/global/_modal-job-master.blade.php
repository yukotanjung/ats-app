<div class="modal fade" id="modalJobMaster" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content border-radius-24">
            <div class="pt-7 px-7">
                <div class="d-flex justify-content-end mb-1">
                    <button type="button" class="btn" data-dismiss="modal" aria-label="Close">
                        <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                            <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2"/>
                        </svg>
                    </button>
                </div>
                <div class="d-flex flex-column align-items-center">
                    <h2 class="modal-title color-main-text font-size-heading-1 font-weight-bold mb-3 p-0 text-center">Job Master</h2>
                </div>
            </div>
            <div class="modal-body pb-7 px-12 gap-8">
                <div class="input-icon w-35 float-right">
                    <input id="search" value="" type="text" class="form-control border-radius-8" placeholder="Search...">
                    <span>
                        <i class="flaticon2-search-1 icon-md"></i>
                    </span>
                </div>

                <table id="table-job-master" class="table w-100">
                    <thead>
                        <tr>
                            {{-- <th class="w-15">Position RMS</th> --}}
                            <th class="w-20">Position</th>
                            <th class="w-15">Directorate</th>
                            <th class="w-15">Department</th>
                            <th class="w-15">Division</th>
                            <th class="w-15">Section</th>
                            <th class="w-20"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
