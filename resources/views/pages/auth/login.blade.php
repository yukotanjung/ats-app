<div class="row align-items-center pb-15 h-100">
    <div class="col-12 col-md-6 col-lg-6">
        <div class="d-flex flex-column align-items-center">
            <div class="w-auto mt-15 mb-5 text-center">
                {{-- <img id="company-logo" src="{{ asset('media/logo-jobseeker-software.png') }}" class="align-self-center" style="width: 60%;"/> --}}

                {{-- <h1 class="text-color-main-text font-size-paragraphs-h2 text-left">LOGO</h1> --}}
                {{-- <img class="w-auto h-auto" src="{{ config('app.url_logo') . '/2022-06/binar-academy-logo-1654325217.png' }}" alt=""> --}}
                {{-- <img class="w-50 h-auto" src="https://jobseeker.company/assets/image/logo/dot-software-color.png" title="ATS Dashboard Jobseeker Software" alt="ATS Dashboard Jobseeker Software"> --}}
                {{-- <p class="text-color-main-text font-size-paragraphs-h2 text-left">We Help You Build Your Own Job Portal</p> --}}
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-6">
        <div class="card card-custom form-login border-radius-8 my-15">
            <div class="card-body p-0">
                <form id="form-login">
                    <div class="form-group text-center mb-8">
                        <img class="w-50 h-auto"
                            src=""
                            title="ATS Dashboard Jobseeker Software" alt="ATS Dashboard Jobseeker Software">

                        <h1 class="text-color-main-text font-size-paragraphs-h2 w-100 mt-5">Login</h1>
                    </div>
                    <div class="form-group mb-6" id="inputEmailWrapper">
                        <input type="text"
                            class="form-control form-control font-size-content-caption border-radius-8"
                            placeholder="Email" name="email" required />
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group mb-6" id="inputPasswordWrapper">
                        <div class="input-group">
                            <input type="password" class="form-control font-size-content-caption" placeholder="Password" name="password" />
                            <div class="input-group-append">
                                <span class="input-group-text togglePassword">
                                    {{-- <span class="iconify" data-icon="mdi:eye" data-width="20" data-height="20"></span> --}}
                                    <i class="fa fa-eye" style="cursor:pointer;width: 15px;"></i>
                                </span>
                            </div>
                        </div>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="form-group">
                        <button type="submit" form="form-login" id="btn-login"
                            class="btn btn-primary btn-base-h-auto btn-apply font-size-label-strong border-radius-8">Login</button>
                    </div>
                    <div class="text-center mb-4">
                        <a id="forgot-password" href="/forgot-password"
                            class="text-color-primary-blue-500 font-size-label-strong cursor-pointer w-100">Forgot your
                            password?
						</a>
                    </div>
                    {{-- <div class="text-center mb-4">
						<a id="forgot-password" href="https://jobseeker.software/contact-us"
						class="text-color-primary-blue-500 font-size-label-strong cursor-pointer w-100">Sign up for an account
						</a>
                    </div> --}}
                </form>
            </div>
        </div>
    </div>
</div>
