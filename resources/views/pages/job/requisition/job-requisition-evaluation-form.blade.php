<div class="row">
    @include('pages.components.title._title', [
        'title' => 'FPTK Evaluation Form',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
    ])

    <div class="col-12 mb-5">
        <div class="card card-border border-radius-8">
            <form id="form-fptk-evaluation">
                <div class="row m-0 p-8">
                    <div class="col-12 d-flex flex-column m-0 pt-0 pb-8">
                        {{-- <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-3 px-0">Vacancy Information</h5> --}}
                        <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Please fill out this form below</span>
                    </div>

                    <div class="col-6 h-100">
                        <div class="row">
                            {{-- FPTK --}}
                            <div class="col-12 form-group d-flex flex-column mb-6">
                                <label class="text-color-main-text font-size-heading-4 m-0 pt-0 pb-2 px-0">FPTK</label>
                                <select class="form-control mb-2 select2" name="fptk" data-placeholder="Choose One*">
                                    <option></option>
                                    <option value="1">OK, FPTK sesuai</option>
                                    <option value="2">Pengiriman FPTK terlalu mendesak waktunya</option>
                                    <option value="3">FPTK tidak diisi dengan lengkap dan benar</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-2"></span>
                                <textarea name="fptk_summary" class="form-control" rows="5" placeholder="Summary"></textarea>
                            </div>

                            {{-- Sourcing --}}
                            <div class="col-12 form-group d-flex flex-column mb-6">
                                <label class="text-color-main-text font-size-heading-4 m-0 pt-0 pb-2 px-0">Sourcing</label>
                                <select class="form-control mb-2 select2" name="sourcing" data-placeholder="Choose One*">
                                    <option></option>
                                    <option value="1">OK, sesuai time line</option>
                                    <option value="2">Sumber kandidat spesifik dan sulit</option>
                                    <option value="3">Menunggu periode kelulusan kampus</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-2"></span>
                                <textarea name="sourcing_summary" class="form-control" rows="5" placeholder="Summary"></textarea>
                            </div>

                            {{-- Test Bidang Kerja --}}
                            <div class="col-12 form-group d-flex flex-column mb-6">
                                <label class="text-color-main-text font-size-heading-4 m-0 pt-0 pb-2 px-0">Test Bidang Kerja</label>
                                <select class="form-control mb-2 select2" name="test_bidang" data-placeholder="Choose One*">
                                    <option></option>
                                    <option value="1">OK, sesuai time line</option>
                                    <option value="2">Hasil Test Bidang Kerja banyak yang failed</option>
                                    <option value="3">Kesulitan kandidat mencari waktu untuk Test Bidang Kerja</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-2"></span>
                                <textarea name="test_bidang_summary" class="form-control" rows="5" placeholder="Summary"></textarea>
                            </div>

                            {{-- Psikotest --}}
                            <div class="col-12 form-group d-flex flex-column mb-6">
                                <label class="text-color-main-text font-size-heading-4 m-0 pt-0 pb-2 px-0">Psikotest</label>
                                <select class="form-control mb-2 select2" name="psikotest" data-placeholder="Choose One*">
                                    <option></option>
                                    <option value="1">OK, sesuai time line</option>
                                    <option value="2">Hasil Psikotest banyak yang failed</option>
                                    <option value="3">Kesulitan kandidat mencari waktu untuk Psikotest</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-2"></span>
                                <textarea name="psikotest_summary" class="form-control" rows="5" placeholder="Summary"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 h-100">
                        <div class="row">
                            {{-- Interview --}}
                            <div class="col-12 form-group d-flex flex-column mb-6">
                                <label class="text-color-main-text font-size-heading-4 m-0 pt-0 pb-2 px-0">Interview</label>
                                <select class="form-control mb-2 select2" name="interview" data-placeholder="Choose One*">
                                    <option></option>
                                    <option value="1">OK, sesuai time line</option>
                                    <option value="2">Kesibukan User mengatur jadwal interview</option>
                                    <option value="3">Banyak kandidat interview failed</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-2"></span>
                                <textarea name="interview_summary" class="form-control" rows="5" placeholder="Summary"></textarea>
                            </div>

                            {{-- Negosiasi Gaji --}}
                            <div class="col-12 form-group d-flex flex-column mb-6">
                                <label class="text-color-main-text font-size-heading-4 m-0 pt-0 pb-2 px-0">Negosiasi Gaji</label>
                                <select class="form-control mb-2 select2" name="nego_gaji" data-placeholder="Choose One*">
                                    <option></option>
                                    <option value="1">OK, sesuai time line</option>
                                    <option value="2">Banyak kandidat tidak deal gaji</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-2"></span>
                                <textarea name="nego_gaji_summary" class="form-control" rows="5" placeholder="Summary"></textarea>
                            </div>

                            {{-- Medical Check Up (MCU) --}}
                            <div class="col-12 form-group d-flex flex-column mb-6">
                                <label class="text-color-main-text font-size-heading-4 m-0 pt-0 pb-2 px-0">Medical Check Up (MCU)</label>
                                <select class="form-control mb-2 select2" name="mcu" data-placeholder="Choose One*">
                                    <option></option>
                                    <option value="1">OK, sesuai time line</option>
                                    <option value="2">Hasil MCU banyak yang unfit</option>
                                </select>
                                <span class="form-text font-size-content-caption text-color-primary-red mb-2"></span>
                                <textarea name="mcu_summary" class="form-control" rows="5" placeholder="Summary"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 text-right">
                        <button type="submit" form="form-fptk-evaluation" class="btn btn-primary btn-300 font-size-content-label-medium">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
