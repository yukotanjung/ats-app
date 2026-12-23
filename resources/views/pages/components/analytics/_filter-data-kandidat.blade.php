<div class="modal fade" id="modalDataKandidat" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Filter Data Kandidat</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" />
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>
            <div class="modal-body m-0 py-7">
                <div id="loading-data-kandidat" class="text-center w-100" style="display: none">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <form class="row m-0 mb-4 p-0 w-100" id="filter-data-kandidat">
                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label">Mika Type</label>
                            <select class="form-control selectpicker" id="filter_mika_type" title="Pilih Mika Type" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                <option value="1">Corporate</option>
                                <option value="2">Hospital</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Agrinesia</label>
                            <select class="form-control selectpicker" id="filter_mitra_keluarga" title="Pilih Agrinesia" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Department</label>
                            <select class="form-control selectpicker" id="filter_department" title="Pilih Department" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Bagian</label>
                            <select class="form-control selectpicker" id="filter_bagian" title="Pilih Bagian" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Job Vacancy</label>
                            <select class="form-control selectpicker" id="filter_vacancy" title="Pilih Job Vacancy" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Status Kandidat</label>
                            <select class="form-control selectpicker" id="filter_status_kandidat" title="Pilih Status Kandidat" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                <option value="'hired'">Hired</option>
                                <option value="'failed'">Failed</option>
                                <option value="'lock'">Lock</option>
                                <option value="'open'">Open</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Gender</label>
                            <select class="form-control selectpicker" id="filter_gender" title="Pilih Gender" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                <option value="'Male'">Male</option>
                                <option value="'Female'">Female</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Provinsi</label>
                            <select class="form-control selectpicker" id="filter_provinsi" title="Pilih Provinsi" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Kota / Kab</label>
                            <select class="form-control selectpicker" id="filter_kota" title="Pilih Kota / Kab" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Status Nikah</label>
                            <select class="form-control selectpicker" id="filter_status_nikah" title="Pilih Status Nikah" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Religion</label>
                            <select class="form-control selectpicker" id="filter_religion" title="Pilih Religion" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Strata Pendidikan</label>
                            <select class="form-control selectpicker" id="filter_s1" title="Pilih Pendidikan" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Program Studi</label>
                            <select class="form-control selectpicker" id="filter_program_studi" title="Pilih Program Studi" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">STR Aktif</label>
                            <select class="form-control selectpicker" id="filter_str" title="Pilih STR" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                <option value="1">Aktif</option>
                                <option value="0">Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Sumber Sourcing</label>
                            <select class="form-control selectpicker" id="filter_sumber_sourcing" title="Pilih Sumber Sourcing" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Pilih Periode</label>
                            <div class="d-flex gap-8 m-0 p-0">
                                <input type="text" class="form-control cursor-pointer border-radius-8 flex-root" placeholder="Tanggal Awal" id="period_start" name="period_start">
                                <span class="align-self-center"> - </span>
                                <input type="text" class="form-control cursor-pointer border-radius-8 flex-root" placeholder="Tanggal Akhir" id="period_end" name="period_end">
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Pilih Usia</label>
                            <div class="d-flex gap-8 m-0 p-0">
                                <input type="number" class="form-control cursor-pointer border-radius-8 flex-root" placeholder="Minimal" id="min_age" name="min_age">
                                <span class="align-self-center"> - </span>
                                <input type="number" class="form-control cursor-pointer border-radius-8 flex-root" placeholder="Maksimal" id="max_age" name="max_age">
                            </div>
                        </div>
                    </div>

                    {{-- <div class="row m-0 p-0 w-100" id="form-period">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">Start Period</label>
                                <input type="text" class="form-control cursor-pointer border-radius-8 flex-root" placeholder="Start Period" id="period_start" name="period_start" readonly>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">End Period</label>
                                <input type="text" class="form-control cursor-pointer border-radius-8 flex-root" placeholder="End Period" id="period_end" name="period_end" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row m-0 p-0 w-100" id="age_report">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">Age Max</label>
                                <input type="number" class="form-control cursor-pointer border-radius-8 flex-root" placeholder="Min Age" id="min_age" name="min_age">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">Age Min</label>
                                <input type="number" class="form-control cursor-pointer border-radius-8 flex-root" placeholder="Max Age" id="max_age" name="max_age">
                            </div>
                        </div>
                    </div> --}}

                    <div class="col-12 d-flex gap-8 w-100">
                        <button type="button" class="btn btn-outline-danger flex-root" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-warning flex-root" id="btn-reset">Clear</button>
                        <button type="submit" class="btn btn-primary flex-root" form="formFilterDataKandidat" onclick="refreshData();" data-dismiss="modal">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
