<div class="row">
    <div class="col-6">
        @include('pages.components.title._title-master', [
        'title' => 'Table Master',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
        ])
    </div>
    <div class="col-6">
        <div class="row d-flex justify-content-end">
            <div class="col-6">
                <select class="form-control select2 w-100" id="table-name" data-placeholder="Choose Table Name">
                    <option></option>
                </select>
            </div>
            <div class="col-6">
                <div class="input-icon">
                    <input type="text" id="search" class="form-control border-radius-8" placeholder="Search...">
                    <span>
                        <i class="flaticon2-search-1 icon-md"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 mb-3">
        <div class="card card-custom card-border overflow-x-hidden">
            <div class="card-body p-8 m-0">
                <div id="content-table-master-loading" class="text-center w-100 py-20">
                    <div class="spinner spinner-track spinner-primary spinner-center"></div>
                </div>

                <div class="w-100 h-auto" id="content-table-master" style="display: none">
                    <table class="table border-0" id="table-master">
                        <thead>
                            {{-- <tr>
                                <th>Header</th>
                            </tr> --}}
                        </thead>
                        <tbody>
                            {{-- <tr>
                                <td>Body</td>
                            </tr> --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
