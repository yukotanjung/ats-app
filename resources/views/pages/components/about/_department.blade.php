<div class="modal fade" id="modal-department" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-radius-24">
            <div class="modal-header border-bottom-0 m-0 px-8 pt-4 pb-0">
                <div class="d-flex flex-column pt-6 pb-0 m-0 w-100">
                    <h5 class="modal-title text-color-secondary-blue-600 font-size-heading-1 w-100 pt-0 pb-2">Add Department</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20.875 20.875L12.125 12.125M20.875 12.125L12.125 20.875" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" />
                        <path d="M16.5013 31.0834C24.5555 31.0834 31.0846 24.5542 31.0846 16.5001C31.0846 8.44593 24.5555 1.91675 16.5013 1.91675C8.44715 1.91675 1.91797 8.44593 1.91797 16.5001C1.91797 24.5542 8.44715 31.0834 16.5013 31.0834Z" stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="modal-body p-4">
                <div id="loading-department" action="#" class="text-center w-100 py-20" style="display: none;">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <form class="row m-0 p-0" id="form-department" autocomplete="off">
                    <input type="hidden" name="department_id" id="form_department_id">

                    {{-- <div class="col-12 form-group mb-3" style="display:none;">
                        <label class="d-block text-color-main-text font-size-content-text m-0 pb-2">Icon</label>
                        <input type="hidden" class="form-control m-0" id="icon" name="icon" placeholder="Select icon">
                        <button class="btn btn-outline-secondary text-primary pb-1" id="btn-show-icon" type="button" data-toggle="collapse" data-target="#collapseIcon" aria-expanded="false" aria-controls="collapseIcon">
                            <iconify-icon class="icon icon-xl" id="icon_preview" icon="bi:palette"></iconify-icon>
                        </button>
                        <div class="collapse mt-2" id="collapseIcon">
                            <div class="card card-body p-2 gap-8">
                                <label class="d-block text-color-main-text font-size-content-text m-0 p-2">Select Icon :</label>
                                <div class="d-flex flex-row gap-8">
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="cil:monitor" data-ikon="cil:monitor"></iconify-icon>
                                    </button>
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="akar-icons:laptop-device" data-ikon="akar-icons:laptop-device"></iconify-icon>
                                    </button>
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="bi:bank" data-ikon="bi:bank"></iconify-icon>
                                    </button>
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="ant-design:gold-filled" data-ikon="ant-design:gold-filled"></iconify-icon>
                                    </button>
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="bi:palette" data-ikon="bi:palette"></iconify-icon>
                                    </button>
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="heroicons-outline:speakerphone" data-ikon="heroicons-outline:speakerphone"></iconify-icon>
                                    </button>
                                </div>
                                <div class="d-flex flex-row gap-8">
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="carbon:delivery-truck" data-ikon="carbon:delivery-truck"></iconify-icon>
                                    </button>
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="fluent:scales-24-regular" data-ikon="fluent:scales-24-regular"></iconify-icon>
                                    </button>
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="teenyicons:headset-solid" data-ikon="teenyicons:headset-solid"></iconify-icon>
                                    </button>
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="fluent:people-16-regular" data-ikon="fluent:people-16-regular"></iconify-icon>
                                    </button>
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="jam:video-camera-vintage" data-ikon="jam:video-camera-vintage"></iconify-icon>
                                    </button>
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="fa6-solid:user-gear" data-ikon="fa6-solid:user-gear"></iconify-icon>
                                    </button>
                                </div>
                                <div class="d-flex flex-row gap-8">
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="clarity:building-line" data-ikon="clarity:building-line"></iconify-icon>
                                    </button>
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="fa-solid:users" data-ikon="fa-solid:users"></iconify-icon>
                                    </button>
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="fluent:notepad-24-regular" data-ikon="fluent:notepad-24-regular"></iconify-icon>
                                    </button>
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="clarity:gavel-solid" data-ikon="clarity:gavel-solid"></iconify-icon>
                                    </button>
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="fa-solid:store" data-ikon="fa-solid:store"></iconify-icon>
                                    </button>
                                    <button type="button" class="btn btn-hover-light-secondary flex-root text-color-text-2 d-icon-list p-1 w-0">
                                        <iconify-icon class="icon icon-xl" icon="healthicons:money-bag-outline" data-ikon="healthicons:money-bag-outline"></iconify-icon>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div> --}}
                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Department Name</label>
                        <input type="text" class="form-control m-0" id="department_desc" name="department_desc" placeholder="Enter department name">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    {{-- <div class="col-12 form-group mb-3" style="display:none;">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Head of Department</label>
                        <input type="text" class="form-control m-0" id="head_name" name="head_name" placeholder="Enter Head Name">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group mb-5" style="display:none;">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Head of Department Email</label>
                        <input type="text" class="form-control m-0" id="head_email" name="head_email" placeholder="Enter Head Email">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div> --}}
                    <div class="col-12 form-group d-flex flex-row mb-3">
                        <button type="button" class="btn btn-outline-primary border-radius-8 font-size-content-label-medium flex-root mr-2" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary border-radius-8 font-size-content-label-medium flex-root" id="btn-submit-department">Add Department</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
