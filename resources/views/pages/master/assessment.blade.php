<div class="row">
    <div class="col-6">
        @include('pages.components.title._title-master', [
        'title' => 'Assessment',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
        ])
    </div>
</div>

<div class="row">
    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-body p-8 m-0">
                <div class="float-right d-flex gap-8">
                    <button type="button" class="btn btn-primary btn-sm font-size-content-label-medium px-15" data-toggle="modal" data-target="#modal-city">
                        Add New Question
                    </button>
                    <div class="input-icon">
                        <input id="search" value="" type="text" class="form-control border-radius-8" placeholder="Search...">
                        <span>
                            <i class="flaticon2-search-1 icon-md"></i>
                        </span>
                    </div>
                </div>
                <table id="table-city" class="table border-0">
                    <thead>
                        <tr>
                            <th class="font-size-content-label-strong text-color-miscellanous">Question</th>
                            <th class="font-size-content-label-strong text-color-miscellanous">Province</th>
                            <th class="font-size-content-label-strong text-color-miscellanous">Flag</th>
                            <th class="font-size-content-label-strong text-color-miscellanous" style="width:10%"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-city" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="width:80%;max-width:none">
        <div class="modal-content border-radius-24">
            <div class="modal-header border-bottom-0 m-0 px-8 pt-4 pb-0">
                <div class="d-flex flex-column pt-6 pb-0 m-0 w-100">
                    <h5 class="modal-title text-color-secondary-blue-600 font-size-heading-1 w-100 pt-0 pb-2">Add Assessment</h5>
                </div>
                <button type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20.875 20.875L12.125 12.125M20.875 12.125L12.125 20.875" stroke="#ABABAB" stroke-width="2" stroke-linecap="round" />
                        <path d="M16.5013 31.0834C24.5555 31.0834 31.0846 24.5542 31.0846 16.5001C31.0846 8.44593 24.5555 1.91675 16.5013 1.91675C8.44715 1.91675 1.91797 8.44593 1.91797 16.5001C1.91797 24.5542 8.44715 31.0834 16.5013 31.0834Z" stroke="#ABABAB" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="modal-body p-4">
                <div id="loading-city" action="#" class="text-center w-100 py-20" style="display: none;">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <form class="row m-0 p-0" id="form-city" autocomplete="off">
                    <input type="hidden" name="city_id" id="city_id">
                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Assessment Type</label>
                        <select class="form-control text-color-main-text font-size-paragraphs-h4 select2" id="type_assessment" name="type_assessment" data-placeholder="Choose Type">
                            <option value="0">Choose Type</option>
                            <option value="1">Assessment Staff</option>
                            <option value="2">Assessment Non Staff</option>
                            <option value="3">Assessment Non Staff</option>
                        </select>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group mb-3">
                        <label class="text-color-main-text font-size-content-text m-0 pb-2">Question</label>
                        <textarea name="question" class="form-control w-100" id="question" placeholder="" rows="3"></textarea>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                    <div class="col-12 form-group mb-3">
                        <div class="form-group row mb-0">
                            <div class="col-md-1">
                                <label class="text-color-main-text font-size-content-text m-0 pb-2">Answer</label>
                            </div>
                            <div class="col-md-2">
                                <label class="text-color-main-text font-size-content-text m-0 pb-2">Number</label>
                            </div>
                            <div class="col-md-8">
                                <label class="text-color-main-text font-size-content-text m-0 pb-2">Content</label>
                            </div>
                            <div class="col-md-1">
                            </div>
                        </div>
                        <div id="kt_repeater_1">
                            <div class="form-group row mb-0" id="kt_repeater_1">
                                <div data-repeater-list="" class="col-lg-12">
                                    <div data-repeater-item class="form-group row align-items-center">
                                        <div class="col-md-1">
                                            <div class="radio-inline ml-3">
                                                <label class="checkbox checkbox-lg">
                                                    <input type="checkbox" name="correct_answer"/>
                                                    <span></span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <input type="email" class="form-control" placeholder=""/>
                                            <div class="d-md-none mb-2"></div>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="email" class="form-control" placeholder=""/>
                                            <div class="d-md-none mb-2"></div>
                                        </div>
                                        <div class="col-md-1">
                                            <a data-repeater-delete="" class="btn btn-sm font-weight-bolder btn-light-danger">
                                                <i class="la la-trash-o"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-12 text-center">
                                    <a data-repeater-create="" class="btn btn-sm font-weight-bolder btn-light-primary">
                                        <i class="la la-plus"></i>Add
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 form-group text-right mb-3">
                        <button type="button" class="btn btn-outline-primary border-radius-8 font-size-content-label-medium flex-root mr-2" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary border-radius-8 font-size-content-label-medium flex-root" id="btn-submit-city">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
