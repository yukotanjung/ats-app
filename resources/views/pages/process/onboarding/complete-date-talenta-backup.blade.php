<div class="row">
    @include('pages.components.title._title-sap-form', [
        'title' => 'Talenta Form',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true,
    ])

    <div id="preloader" class="col-12 text-center mb-5 d-none">
        <div class="spinner-border text-primary" id="status"></div>
    </div>

    <div class="col-12 mb-3">
        <div class="card card-border border-radius-8 p-5">
            <form id="form-employee" autocomplete="off">
                <div class="row">
                    <div class="col-12 mb-8">
                        <h5 class="text-color-secondary-blue-600 font-size-heading-1 my-2">Data Employee</h5>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">First Name <span class="text-color-primary-red">*</span></label>
                        <input type="text" name='first_name' class="form-control" autocomplete="off" required/>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Last Name</label>
                        <input type="text" name='last_name' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Email <span class="text-color-primary-red">*</span></label>
                        <input type="email" name='email' class="form-control" autocomplete="off" required/>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Date of Birth <span class="text-color-primary-red">*</span></label>
                        <input type="date" name='date_of_birth' class="form-control" autocomplete="off" required/>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Gender <span class="text-color-primary-red">*</span></label>
                        <select class="form-control select2" name="gender" data-placeholder="Choose Action" required>
                            <option value="1" data="Male">Pria</option>
                            <option value="2" data="Female" >Wanita</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Marital Status <span class="text-color-primary-red">*</span></label>
                        <select class="form-control select2" name="marital_status" data-placeholder="Choose Action" required>
                            <option value="1" data="1">Single</option>
                            <option value="2" data="3">Married</option>
                            <option value="3" data="5">Widow</option>
                            <option value="4" data="5">Widower</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Place of Birth</label>
                        <input type="text" name='place_of_birth' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Mobile Phone Number</label>
                        <input type="text" name='mobile_phone_number' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Home Phone Number</label>
                        <input type="text" name='home_phone_number' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Blood Type</label>
                        <select class="form-control select2" name="blood_type" data-placeholder="Choose Action">
                            <option value="1" data="A">A</option>
                            <option value="2" data="B">B</option>
                            <option value="3" data="AB">AB</option>
                            <option value="4" data="O">O</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Religion <span class="text-color-primary-red">*</span></label>
                        <select class="form-control select2" name="religion" data-placeholder="Choose Action" required>
                            <option value="1" data="2">Katolik</option>
                            <option value="2" data="3">Islam</option>
                            <option value="3" data="1">Kristen</option>
                            <option value="4" data="4">Buddha</option>
                            <option value="5" data="5">Hindu</option>
                            <option value="6" data="">Confucius</option>
                            <option value="7" data="">Others</option>
                            <option value="8" data="">Orthodox</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Branch <span class="text-color-primary-red">*</span></label>
                        <select class="form-control select2" id="branch" name="branch" data-placeholder="Choose branch" required>

                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Organization Name <span class="text-color-primary-red">*</span></label>
                        <input type="text" name='organization_name' class="form-control" autocomplete="off" required/>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Job Position <span class="text-color-primary-red">*</span></label>
                        <input type="text" name='job_position' class="form-control" autocomplete="off" required/>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Job Level <span class="text-color-primary-red">*</span></label>
                        <select class="form-control select2" id="job_level" name="job_level" data-placeholder="Choose Job Level" required>

                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Employment Status <span class="text-color-primary-red">*</span></label>
                        <select class="form-control select2" name="employment_status" data-placeholder="Choose Employment Status" required>
                            <option value="1" data="2">Fulltime</option>
                            <option value="2" data="1">Contract</option>
                            <option value="3" data="2">Probation</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Join Date <span class="text-color-primary-red">*</span></label>
                        <input type="date" name='join_date' class="form-control" autocomplete="off" required/>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">End Employment Status Date</label>
                        <input type="date" name='end_employment_status_date' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Citizen ID Type</label>
                        <select class="form-control select2" name="citizen_id_type" data-placeholder="Choose Action">
                            <option value="1" data="1">KTP</option>
                            <option value="2" data="2">Passport</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Citizen ID Expired Date</label>
                        <input type="date" name='citizen_id_expired_date' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Citizen ID</label>
                        <input type="text" name='citizen_id' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Citizen Address</label>
                        <input type="text" name='citizen_address' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Postal Code</label>
                        <input type="text" name='postal_code' class="form-control number" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>


                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Basic Salary <span class="text-color-primary-red">*</span></label>
                        <input type="text" name='basic_salary' class="form-control number" autocomplete="off" required/>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">PTKP Status <span class="text-color-primary-red">*</span></label>
                        <select class="form-control select2" name="ptkp_status" data-placeholder="Choose Action">
                            <option value="1">TK0</option>
                            <option value="2">TK1</option>
                            <option value="3">TK2</option>
                            <option value="4">TK3</option>
                            <option value="5">K0</option>
                            <option value="6">K1</option>
                            <option value="7">K2</option>
                            <option value="8">K3</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Tax Configuration <span class="text-color-primary-red">*</span></label>
                        <select class="form-control select2" name="tax_configuration" data-placeholder="Choose Action" required>
                            <option value="1">Gross</option>
                            <option value="2">Gross Up</option>
                            <option value="3">Netto</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Type Salary <span class="text-color-primary-red">*</span></label>
                        <select class="form-control select2" name="type_salary" data-placeholder="Choose Action" required>
                            <option value="1">Monthly</option>
                            <option value="2">Daily</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Salary Configuration <span class="text-color-primary-red">*</span></label>
                        <select class="form-control select2" name="salary_configuration" data-placeholder="Choose Action" required>
                            <option value="1">Taxable</option>
                            <option value="2">Non-Taxable</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">JHT Configuration <span class="text-color-primary-red">*</span></label>
                        <select class="form-control select2" name="jht_configuration" data-placeholder="Choose Action" required>
                            <option value="0">Not Paid</option>
                            <option value="1">Paid By Company</option>
                            <option value="2">Paid By Employee</option>
                            <option value="3">Default</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Employee Tax Status <span class="text-color-primary-red">*</span></label>
                        <select class="form-control select2" name="employee_tax_status" data-placeholder="Choose Action" required>
                            <option value="0">Pegawai Tetap</option>
                            <option value="1">Pegawai Tidak Tetap</option>
                            <option value="2">Bukan Pegawai yang Bersifat Berkesinambungan</option>
                            <option value="3">Bukan Pegawai yang tidak Bersifat Berkesinambungan</option>
                            <option value="4">Ekspatriat</option>
                            <option value="5">Ekspatriat Dalam Negeri</option>
                            <option value="6">Tenaga Ahli yang Bersifat Berkesinambungan</option>
                            <option value="7">Tenaga Ahli yang Tidak Bersifat Berkesinambungan</option>
                            <option value="8">Dewan Komisaris</option>
                            <option value="9">enaga Ahli yang Bersifat Berkesinambungan >1 PK</option>
                            <option value="10">Tenaga Kerja Lepas</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Jaminan Pensiun Configuration <span class="text-color-primary-red">*</span></label>
                        <select class="form-control select2" name="jp_configuration" data-placeholder="Choose Action" required>
                            <option value="0">Not Paid</option>
                            <option value="1">Paid By Company</option>
                            <option value="2">Paid By Employee</option>
                            <option value="3">Default</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">NPP BPJS Ketenagakerjaan</label>
                        <input type="text" name='npp_bpjs_ketenagakerjaan' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Overtime Status <span class="text-color-primary-red">*</span></label>
                        <select class="form-control select2" name="overtime_status" data-placeholder="Choose Action" required>
                            <option value="1">Eligible</option>
                            <option value="2">Non-Eligible</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">BPJS Kesehatan Config <span class="text-color-primary-red">*</span></label>
                        <select class="form-control select2" name="bpjs_kesehatan_config" data-placeholder="Choose Action" required>
                            <option value="1">By Company</option>
                            <option value="2">By Employee</option>
                            <option value="3">Default</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Payment Schedule</label>
                        <input type="text" name='payment_schedule' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">NPWP</label>
                        <input type="text" name='npwp' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Bank Name <span class="text-color-primary-red">*</span></label>
                        <select class="form-control select2" id="bank_name" name="bank_name" data-placeholder="Choose bank name" required>

                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Bank Account Number</label>
                        <input type="text" name='bank_account' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Bank Account Name</label>
                        <input type="text" name='bank_account_holder' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">BPJS Ketenagakerjaan</label>
                        <input type="text" name='bpjs_ketenagakerjaan' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">BPJS Kesehatan</label>
                        <input type="text" name='bpjs_kesehatan' class="form-control number" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Taxable Date</label>
                        <input type="date" name='taxable_date' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Overtime Working Day</label>
                        <input type="text" name='overtime_working_day_default' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Overtime Working Off</label>
                        <input type="text" name='overtime_day_off_default' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Overtime National Holiday</label>
                        <input type="text" name='overtime_national_holiday_default' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Amount of Beginning Netto</label>
                        <input type="text" name='beginning_netto' class="form-control number" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Amount of PPh21</label>
                        <input type="text" name='pph21_paid' class="form-control number" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">BPJS Ketenagakerjaan Date</label>
                        <input type="date" name='bpjs_ketenagakerjaan_date' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">BPJS Kesehatan Date</label>
                        <input type="date" name='bpjs_kesehatan_date' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Jaminan Pensiun Date</label>
                        <input type="date" name='jp_date' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Prorate Type</label>
                        <input type="text" name='prorate_type' class="form-control" autocomplete="off" />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group col-6 mb-8">
                        <label class="text-color-main-text font-size-paragraphs-caption">Invite ESS <span class="text-color-primary-red">*</span></label>
                        <select class="form-control select2" name="invite_ess" data-placeholder="Choose Action" required>
                            <option value="true">Invite inputted email to ESS</option>
                            <option value="false">Ignore</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group text-right mt-1">
                        <button type="submit" form="form-employee" class="btn btn-primary btn-300 font-size-content-label-medium">
                            Submit
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
