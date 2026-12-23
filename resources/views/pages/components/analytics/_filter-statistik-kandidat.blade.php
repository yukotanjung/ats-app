<div class="modal fade" id="modalFilterApplicant" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Filter Jumlah Kandidat Per Job Vacancy</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" />
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 py-7">
                <form id="formFilterApplicant" class="mb-4 w-100" autocomplete="off">
                    <div class="row d-flex w-100">
                        <div class="col-6">
                            {{-- Branch --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Branch</label>
                                <select name="branch_id" id="fa_branch_id" data-size="6" class="form-control selectpicker" title="Choose Branch" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Bidang --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Bagian</label>
                                <select name="division_id" id="fa_division_id" data-size="6" class="form-control selectpicker" title="Choose Bagian" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Status Kandidat --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Status Kandidat</label>
                                <select name="apply_status" id="fa_apply_status" class="form-control selectpicker" title="Choose Status Kandidat" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="'hired'">Hired</option>
                                    <option value="'failed'">Failed</option>
                                    <option value="'lock'">Lock</option>
                                    <option value="'open'">Open</option>
                                </select>
                            </div>

                            {{-- Gender --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Gender</label>
                                <select name="gender" id="fa_gender" class="form-control selectpicker" title="Choose Gender" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                            {{-- Status Nikah --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Status Nikah</label>
                                <select name="marital_status" id="fa_marital_status" class="form-control selectpicker" title="Choose Status Nikah" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Strata Pendidikan --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Strata Pendidikan</label>
                                <select name="educ_code" id="fa_educ_code" data-size="6" class="form-control selectpicker" title="Choose Strata Pendidikan" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- STR Aktif --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">STR Aktif</label>
                                <select name="str" id="fa_str" class="form-control selectpicker" title="Choose STR Aktif" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="1">Aktif</option>
                                    <option value="0">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-6">
                            {{-- Departemen --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Departemen</label>
                                <select name="department_id" id="fa_department_id" data-size="6" class="form-control selectpicker" title="Choose Departemen" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Job Vacancy --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Job Vacancy</label>
                                <select name="vacancy_id" id="fa_vacancy_id" data-size="6" class="form-control selectpicker" title="Choose Job Vacancy" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Range Usia --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Range Usia</label>
                                <div class="d-flex gap-8 w-100">
                                    <input type="number" name="min_age" id="fa_min_age" class="form-control" placeholder="Mininum Usia">
                                    <span class="align-self-center"> - </span>
                                    <input type="number" name="max_age" id="fa_max_age" class="form-control" placeholder="Maximum Usia">
                                </div>
                            </div>

                            {{-- Domisili (Kota/Kab) --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Domisili (Kota/Kab)</label>
                                <select name="city_code" id="fa_city_code" data-size="6" class="form-control selectpicker" title="Choose Domisili (Kota/Kab)" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Religion --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Religion</label>
                                <select name="religion" id="fa_religion" class="form-control selectpicker" title="Choose Religion" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Program Studi --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Program Studi</label>
                                <select name="major_code" id="fa_major_code" data-size="6" class="form-control selectpicker" title="Choose Program Studi" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Sumber Sourcing --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Sumber Sourcing</label>
                                <select name="source_code" id="fa_source_code" data-size="6" class="form-control selectpicker" title="Choose Sumber Sourcing" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-8 mt-8">
                            <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                            <button type="button" id="btn-reset" onclick="resetFormFilter('Applicant')" class="btn btn-outline-warning flex-root border-radius-8 font-size-content-label-medium">Reset</button>
                            <button type="submit" form="formFilterApplicant" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalFilterStatusApplicant" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Filter Status Kandidat</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" />
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 py-7">
                <form id="formFilterStatusApplicant" class="c m-0 my-4 p-0" autocomplete="off">
                    <div class="row m-0 p-0 d-flex w-100">
                        <div class="col-6">
                            {{-- Gender --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Gender</label>
                                <select name="gender" id="fsa_gender" class="form-control selectpicker" title="Choose Gender" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                            {{-- Status Nikah --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Status Nikah</label>
                                <select name="marital_status" id="fsa_marital_status" class="form-control selectpicker" title="Choose Status Nikah" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Strata Pendidikan --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Strata Pendidikan</label>
                                <select name="educ_code" id="fsa_educ_code" class="form-control selectpicker" title="Choose Strata Pendidikan" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- STR Aktif --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">STR Aktif</label>
                                <select name="str" id="fsa_str" class="form-control selectpicker" title="Choose STR Aktif" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="1">Aktif</option>
                                    <option value="0">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-6">
                            {{-- Range Usia --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Range Usia</label>
                                <div class="d-flex gap-8 w-100">
                                    <input type="number" name="min_age" id="fsa_min_age" class="form-control" placeholder="Mininum Usia">
                                    <span class="align-self-center"> - </span>
                                    <input type="number" name="max_age" id="fsa_max_age" class="form-control" placeholder="Maximum Usia">
                                </div>
                            </div>

                            {{-- Domisili (Kota/Kab) --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Domisili (Kota/Kab)</label>
                                <select name="city_code" id="fsa_city_code" class="form-control selectpicker" title="Choose Domisili (Kota/Kab)" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Religion --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Religion</label>
                                <select name="religion" id="fsa_religion" class="form-control selectpicker" title="Choose Religion" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Program Studi --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Program Studi</label>
                                <select name="major_code" id="fsa_major_code" class="form-control selectpicker" title="Choose Program Studi" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-8 mt-8">
                            <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                            <button type="button" id="btn-reset" onclick="resetFormFilter('StatusApplicant')" class="btn btn-outline-warning flex-root border-radius-8 font-size-content-label-medium">Reset</button>
                            <button type="submit" form="formFilterStatusApplicant" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalFilterStatusProcess" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Filter Status Proses</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" />
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 py-7">
                <form id="formFilterStatusProcess" class="mb-4 m-0 my-4 p-0" autocomplete="off">
                    <div class="row m-0 p-0 d-flex">
                        <div class="col-6">
                            {{-- Gender --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Gender</label>
                                <select name="gender" id="fsp_gender" class="form-control selectpicker" title="Choose Gender" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                            {{-- Status Nikah --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Status Nikah</label>
                                <select name="marital_status" id="fsp_marital_status" class="form-control selectpicker" title="Choose Status Nikah" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Strata Pendidikan --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Strata Pendidikan</label>
                                <select name="educ_code" id="fsp_educ_code" class="form-control selectpicker" title="Choose Strata Pendidikan" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- STR Aktif --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">STR Aktif</label>
                                <select name="str" id="fsp_str" class="form-control selectpicker" title="Choose STR Aktif" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="1">Aktif</option>
                                    <option value="0">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-6">
                            {{-- Range Usia --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Range Usia</label>
                                <div class="d-flex gap-8 w-100">
                                    <input type="number" name="min_age" id="fsp_min_age" class="form-control" placeholder="Mininum Usia">
                                    <span class="align-self-center"> - </span>
                                    <input type="number" name="max_age" id="fsp_max_age" class="form-control" placeholder="Maximum Usia">
                                </div>
                            </div>

                            {{-- Domisili (Kota/Kab) --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Domisili (Kota/Kab)</label>
                                <select name="city_code" id="fsp_city_code" class="form-control selectpicker" title="Choose Domisili (Kota/Kab)" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Religion --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Religion</label>
                                <select name="religion" id="fsp_religion" class="form-control selectpicker" title="Choose Religion" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Program Studi --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Program Studi</label>
                                <select name="major_code" id="fsp_major_code" class="form-control selectpicker" title="Choose Program Studi" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-8 mt-8">
                            <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                            <button type="button" onclick="resetFormFilter('StatusProcess')" class="btn btn-outline-warning flex-root border-radius-8 font-size-content-label-medium">Reset</button>
                            <button type="submit" form="formFilterStatusProcess" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalFilterStatusFPTK" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Filter Status FPTK</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" />
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 py-7">
                <form id="formFilterStatusFPTK" class="mb-4 m-0 my-4 p-0" autocomplete="off">
                    <div class="row m-0 p-0 d-flex">
                        <div class="col-6">
                            {{-- Branch --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Branch</label>
                                <select name="branch_id" id="ff_branch_id" class="form-control selectpicker" title="Choose Branch" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Bidang --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Bagian</label>
                                <select name="division_id" id="ff_division_id" class="form-control selectpicker" title="Choose Bagian" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>
                        </div>

                        <div class="col-6">
                            {{-- Departemen --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Departemen</label>
                                <select name="department_id" id="ff_department_id" class="form-control selectpicker" title="Choose Departemen" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Job Vacancy --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Job Vacancy</label>
                                <select name="vacancy_id" id="ff_vacancy_id" class="form-control selectpicker" title="Choose Job Vacancy" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-8 mt-8">
                            <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                            <button type="button" onclick="resetFormFilter('StatusFPTK')" class="btn btn-outline-warning flex-root border-radius-8 font-size-content-label-medium">Reset</button>
                            <button type="submit" form="formFilterStatusFPTK" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalFilterProvince" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Filter Provinsi</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" />
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 py-7">
                <form id="formFilterProvince" class="mb-4 m-0 my-4 p-0" autocomplete="off">
                    <div class="row m-0 p-0 d-flex">
                        <div class="col-6">
                            {{-- Gender --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Gender</label>
                                <select name="gender" id="fp_gender" class="form-control selectpicker" title="Choose Gender" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                            {{-- Status Nikah --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Status Nikah</label>
                                <select name="marital_status" id="fp_marital_status" class="form-control selectpicker" title="Choose Status Nikah" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Strata Pendidikan --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Strata Pendidikan</label>
                                <select name="educ_code" id="fp_educ_code" class="form-control selectpicker" title="Choose Strata Pendidikan" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- STR Aktif --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">STR Aktif</label>
                                <select name="str" id="fp_str" class="form-control selectpicker" title="Choose STR Aktif" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="1">Aktif</option>
                                    <option value="0">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-6">
                            {{-- Range Usia --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Range Usia</label>
                                <div class="d-flex gap-8 w-100">
                                    <input type="number" name="min_age" id="fp_min_age" class="form-control" placeholder="Mininum Usia">
                                    <span class="align-self-center"> - </span>
                                    <input type="number" name="max_age" id="fp_max_age" class="form-control" placeholder="Maximum Usia">
                                </div>
                            </div>

                            {{-- Domisili (Kota/Kab) --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Domisili (Kota/Kab)</label>
                                <select name="city_code" id="fp_city_code" class="form-control selectpicker" title="Choose Domisili (Kota/Kab)" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Religion --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Religion</label>
                                <select name="religion" id="fp_religion" class="form-control selectpicker" title="Choose Religion" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Program Studi --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Program Studi</label>
                                <select name="major_code" id="fp_major_code" class="form-control selectpicker" title="Choose Program Studi" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-8 mt-8">
                            <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                            <button type="button" onclick="resetFormFilter('Province')" class="btn btn-outline-warning flex-root border-radius-8 font-size-content-label-medium">Reset</button>
                            <button type="submit" form="formFilterProvince" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalFilterCity" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Filter Kota/Kabupaten</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" />
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 py-7">
                <form id="formFilterCity" class="mb-4 m-0 my-4 p-0" autocomplete="off">
                    <div class="row m-0 p-0 d-flex">
                        <div class="col-6">
                            {{-- Gender --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Gender</label>
                                <select name="gender" id="fc_gender" class="form-control selectpicker" title="Choose Gender" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                            {{-- Status Nikah --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Status Nikah</label>
                                <select name="marital_status" id="fc_marital_status" class="form-control selectpicker" title="Choose Status Nikah" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Strata Pendidikan --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Strata Pendidikan</label>
                                <select name="educ_code" id="fc_educ_code" class="form-control selectpicker" title="Choose Strata Pendidikan" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- STR Aktif --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">STR Aktif</label>
                                <select name="str" id="fc_str" class="form-control selectpicker" title="Choose STR Aktif" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="1">Aktif</option>
                                    <option value="0">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-6">
                            {{-- Range Usia --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Range Usia</label>
                                <div class="d-flex gap-8 w-100">
                                    <input type="number" name="min_age" id="fc_min_age" class="form-control" placeholder="Mininum Usia">
                                    <span class="align-self-center"> - </span>
                                    <input type="number" name="max_age" id="fc_max_age" class="form-control" placeholder="Maximum Usia">
                                </div>
                            </div>

                            {{-- Domisili (Kota/Kab) --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Domisili (Kota/Kab)</label>
                                <select name="city_code" id="fc_city_code" class="form-control selectpicker" title="Choose Domisili (Kota/Kab)" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Religion --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Religion</label>
                                <select name="religion" id="fc_religion" class="form-control selectpicker" title="Choose Religion" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Program Studi --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Program Studi</label>
                                <select name="major_code" id="fc_major_code" class="form-control selectpicker" title="Choose Program Studi" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-8 mt-8">
                            <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                            <button type="button" onclick="resetFormFilter('City')" class="btn btn-outline-warning flex-root border-radius-8 font-size-content-label-medium">Reset</button>
                            <button type="submit" form="formFilterCity" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalFilterGender" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Filter Jenis Kelamin</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" />
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 py-7">
                <form id="formFilterGender" class="mb-4 m-0 my-4 p-0" autocomplete="off">
                    <div class="row m-0 p-0 d-flex">
                        <div class="col-6">
                            {{-- Gender --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Gender</label>
                                <select name="gender" id="fg_gender" class="form-control selectpicker" title="Choose Gender" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                            {{-- Status Nikah --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Status Nikah</label>
                                <select name="marital_status" id="fg_marital_status" class="form-control selectpicker" title="Choose Status Nikah" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Strata Pendidikan --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Strata Pendidikan</label>
                                <select name="educ_code" id="fg_educ_code" class="form-control selectpicker" title="Choose Strata Pendidikan" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- STR Aktif --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">STR Aktif</label>
                                <select name="str" id="fg_str" class="form-control selectpicker" title="Choose STR Aktif" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="1">Aktif</option>
                                    <option value="0">Tidak Aktif</option>
                                </select>
                            </div>

                            {{-- Program Studi --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Program Studi</label>
                                <select name="major_code" id="fg_major_code" class="form-control selectpicker" title="Choose Program Studi" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>
                        </div>

                        <div class="col-6">
                            {{-- Departemen --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Departemen</label>
                                <select name="department_id" id="fg_department_id" class="form-control selectpicker" title="Choose Departemen" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Job Vacancy --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Job Vacancy</label>
                                <select name="vacancy_id" id="fg_vacancy_id" class="form-control selectpicker" title="Choose Job Vacancy" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Range Usia --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Range Usia</label>
                                <div class="d-flex gap-8 w-100">
                                    <input type="number" name="min_age" id="fg_min_age" class="form-control" placeholder="Mininum Usia">
                                    <span class="align-self-center"> - </span>
                                    <input type="number" name="max_age" id="fg_max_age" class="form-control" placeholder="Maximum Usia">
                                </div>
                            </div>

                            {{-- Domisili (Kota/Kab) --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Domisili (Kota/Kab)</label>
                                <select name="city_code" id="fg_city_code" class="form-control selectpicker" title="Choose Domisili (Kota/Kab)" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Religion --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Religion</label>
                                <select name="religion" id="fg_religion" class="form-control selectpicker" title="Choose Religion" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-8 mt-8">
                            <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                            <button type="button" onclick="resetFormFilter('Gender')" class="btn btn-outline-warning flex-root border-radius-8 font-size-content-label-medium">Reset</button>
                            <button type="submit" form="formFilterGender" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalFilterMarital" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Filter Status Nikah</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" />
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 py-7">
                <form id="formFilterMarital" class="mb-4 m-0 my-4 p-0" autocomplete="off">
                    <div class="row m-0 p-0 d-flex">
                        <div class="col-6">
                            {{-- Gender --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Gender</label>
                                <select name="gender" id="fm_gender" class="form-control selectpicker" title="Choose Gender" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                            {{-- Status Nikah --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Status Nikah</label>
                                <select name="marital_status" id="fm_marital_status" class="form-control selectpicker" title="Choose Status Nikah" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Strata Pendidikan --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Strata Pendidikan</label>
                                <select name="educ_code" id="fm_educ_code" class="form-control selectpicker" title="Choose Strata Pendidikan" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- STR Aktif --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">STR Aktif</label>
                                <select name="str" id="fm_str" class="form-control selectpicker" title="Choose STR Aktif" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="1">Aktif</option>
                                    <option value="0">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-6">
                            {{-- Range Usia --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Range Usia</label>
                                <div class="d-flex gap-8 w-100">
                                    <input type="number" name="min_age" id="fm_min_age" class="form-control" placeholder="Mininum Usia">
                                    <span class="align-self-center"> - </span>
                                    <input type="number" name="max_age" id="fm_max_age" class="form-control" placeholder="Maximum Usia">
                                </div>
                            </div>

                            {{-- Domisili (Kota/Kab) --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Domisili (Kota/Kab)</label>
                                <select name="city_code" id="fm_city_code" class="form-control selectpicker" title="Choose Domisili (Kota/Kab)" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Religion --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Religion</label>
                                <select name="religion" id="fm_religion" class="form-control selectpicker" title="Choose Religion" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Program Studi --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Program Studi</label>
                                <select name="major_code" id="fm_major_code" class="form-control selectpicker" title="Choose Program Studi" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-8 mt-8">
                            <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                            <button type="button" onclick="resetFormFilter('Marital')" class="btn btn-outline-warning flex-root border-radius-8 font-size-content-label-medium">Reset</button>
                            <button type="submit" form="formFilterMarital" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalFilterEduc" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Filter Strata Pendidikan</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" />
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 py-7">
                <form id="formFilterEduc" class="mb-4 m-0 my-4 p-0" autocomplete="off">
                    <div class="row m-0 p-0 d-flex">
                        <div class="col-6">
                            {{-- Gender --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Gender</label>
                                <select name="gender" id="fe_gender" class="form-control selectpicker" title="Choose Gender" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                            {{-- Status Nikah --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Status Nikah</label>
                                <select name="marital_status" id="fe_marital_status" class="form-control selectpicker" title="Choose Status Nikah" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                </select>
                            </div>

                            {{-- Strata Pendidikan --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Strata Pendidikan</label>
                                <select name="educ_code" id="fe_educ_code" class="form-control selectpicker" title="Choose Strata Pendidikan" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- STR Aktif --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">STR Aktif</label>
                                <select name="str" id="fe_str" class="form-control selectpicker" title="Choose STR Aktif" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="1">Aktif</option>
                                    <option value="0">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-6">
                            {{-- Range Usia --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Range Usia</label>
                                <div class="d-flex gap-8 w-100">
                                    <input type="number" name="min_age" id="fe_min_age" class="form-control" placeholder="Mininum Usia">
                                    <span class="align-self-center"> - </span>
                                    <input type="number" name="max_age" id="fe_max_age" class="form-control" placeholder="Maximum Usia">
                                </div>
                            </div>

                            {{-- Domisili (Kota/Kab) --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Domisili (Kota/Kab)</label>
                                <select name="city_code" id="fe_city_code" class="form-control selectpicker" title="Choose Domisili (Kota/Kab)" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Religion --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Religion</label>
                                <select name="religion" id="fe_religion" class="form-control selectpicker" title="Choose Religion" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Program Studi --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Program Studi</label>
                                <select name="major_code" id="fe_major_code" class="form-control selectpicker" title="Choose Program Studi" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-8 mt-8">
                            <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                            <button type="button" onclick="resetFormFilter('Educ')" class="btn btn-outline-warning flex-root border-radius-8 font-size-content-label-medium">Reset</button>
                            <button type="submit" form="formFilterEduc" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalFilterReligion" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Filter Religion</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" />
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 py-7">
                <form id="formFilterReligion" class="mb-4 m-0 my-4 p-0" autocomplete="off">
                    <div class="row m-0 p-0 d-flex">
                        <div class="col-6">
                            {{-- Gender --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Gender</label>
                                <select name="gender" id="fr_gender" class="form-control selectpicker" title="Choose Gender" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                            {{-- Status Nikah --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Status Nikah</label>
                                <select name="marital_status" id="fr_marital_status" class="form-control selectpicker" title="Choose Status Nikah" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Strata Pendidikan --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Strata Pendidikan</label>
                                <select name="educ_code" id="fr_educ_code" class="form-control selectpicker" title="Choose Strata Pendidikan" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- STR Aktif --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">STR Aktif</label>
                                <select name="str" id="fr_str" class="form-control selectpicker" title="Choose STR Aktif" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="1">Aktif</option>
                                    <option value="0">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-6">
                            {{-- Range Usia --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Range Usia</label>
                                <div class="d-flex gap-8 w-100">
                                    <input type="number" name="min_age" id="fr_min_age" class="form-control" placeholder="Mininum Usia">
                                    <span class="align-self-center"> - </span>
                                    <input type="number" name="max_age" id="fr_max_age" class="form-control" placeholder="Maximum Usia">
                                </div>
                            </div>

                            {{-- Domisili (Kota/Kab) --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Domisili (Kota/Kab)</label>
                                <select name="city_code" id="fr_city_code" class="form-control selectpicker" title="Choose Domisili (Kota/Kab)" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Religion --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Religion</label>
                                <select name="religion" id="fr_religion" class="form-control selectpicker" title="Choose Religion" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Program Studi --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Program Studi</label>
                                <select name="major_code" id="fr_major_code" class="form-control selectpicker" title="Choose Program Studi" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-8 mt-8">
                            <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                            <button type="button" onclick="resetFormFilter('Religion')" class="btn btn-outline-warning flex-root border-radius-8 font-size-content-label-medium">Reset</button>
                            <button type="submit" form="formFilterReligion" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalFilterInstitution" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-radius-24 p-8">
            <div class="modal-header border-bottom-0 m-0 p-0 pb-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Filter Institusi Pendidikan</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" />
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 py-7">
                <form id="formFilterInstitution" class="mb-4 m-0 my-4 p-0" autocomplete="off">
                    <div class="row m-0 p-0 d-flex">
                        <div class="col-6">
                            {{-- Gender --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Gender</label>
                                <select name="gender" id="fi_gender" class="form-control selectpicker" title="Choose Gender" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                            {{-- Status Nikah --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Status Nikah</label>
                                <select name="marital_status" id="fi_marital_status" class="form-control selectpicker" title="Choose Status Nikah" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Strata Pendidikan --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Strata Pendidikan</label>
                                <select name="educ_code" id="fi_educ_code" class="form-control selectpicker" title="Choose Strata Pendidikan" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- STR Aktif --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">STR Aktif</label>
                                <select name="str" id="fi_str" class="form-control selectpicker" title="Choose STR Aktif" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3">
                                    <option value="1">Aktif</option>
                                    <option value="0">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-6">
                            {{-- Range Usia --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Range Usia</label>
                                <div class="d-flex gap-8 w-100">
                                    <input type="number" name="min_age" id="fi_min_age" class="form-control" placeholder="Mininum Usia">
                                    <span class="align-self-center"> - </span>
                                    <input type="number" name="max_age" id="fi_max_age" class="form-control" placeholder="Maximum Usia">
                                </div>
                            </div>

                            {{-- Domisili (Kota/Kab) --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Domisili (Kota/Kab)</label>
                                <select name="city_code" id="fi_city_code" class="form-control selectpicker" title="Choose Domisili (Kota/Kab)" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Religion --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Religion</label>
                                <select name="religion" id="fi_religion" class="form-control selectpicker" title="Choose Religion" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>

                            {{-- Program Studi --}}
                            <div class="form-group d-flex flex-column m-0 mb-4 p-0">
                                <label class="text-color-text-2 font-size-heading-5">Program Studi</label>
                                <select name="major_code" id="fi_major_code" class="form-control selectpicker" title="Choose Program Studi" multiple="multiple" data-live-search="true" data-actions-box="true" data-selected-text-format="count > 3"></select>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-8 mt-8">
                            <button type="button" class="btn btn-outline-primary flex-root border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Cancel</button>
                            <button type="button" onclick="resetFormFilter('Institution')" class="btn btn-outline-warning flex-root border-radius-8 font-size-content-label-medium">Reset</button>
                            <button type="submit" form="formFilterInstitution" class="btn btn-primary text-white flex-root border-radius-8 font-size-content-label-medium">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
