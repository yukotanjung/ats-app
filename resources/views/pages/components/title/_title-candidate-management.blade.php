<div class="col-12 mb-5">
    <div class="d-flex justify-content-between align-items-center m-0 p-0">
        @if ($breadcrumb && $back)
            <div class="row m-0">
                <div>
                    <a href="#" id="back_page" class="btn d-flex m-0 ml-n3 mt-n3 p-2 rounded-circle">
                        <iconify-icon icon="mdi:arrow-left" width="24" height="24" class=""></iconify-icon>
                    </a>
                </div>
                <div class="col d-flex flex-column flex-root">
                    <h5 class="text-color-main-text font-size-heading-1 m-0">{{ $title }}</h5>
                    @if ($title_sub)
                        <span class="text-color-main-text font-size-heading-4 mt-2">{{ $title_sub }}</span> 
                    @endif
                    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm" id="breadcrumb"></ul>
                </div>
            </div>
        @elseif($breadcrumb)
            <div class="d-flex flex-column m-0">
                <h5 class="text-color-main-text font-size-heading-1 m-0">{{ $title }}</h5>
                @if ($title_sub)
                    <span class="text-color-main-text font-size-heading-4 mt-2">{{ $title_sub }}</span> 
                @endif
                <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm" id="breadcrumb"></ul>
            </div>
        @elseif ($back)
            <div class="row m-0">
                <div>
                    <a href="#" id="back_page" class="btn d-flex m-0 ml-n3 mt-n3 p-2 rounded-circle">
                        <iconify-icon icon="mdi:arrow-left" width="24" height="24" class=""></iconify-icon>
                    </a>
                </div>
                <div class="col d-flex flex-column flex-root">
                    <h5 class="text-color-main-text font-size-heading-1 m-0">{{ $title }}</h5>
                    @if ($title_sub)
                        <span class="text-color-main-text font-size-heading-4 mt-2">{{ $title_sub }}</span> 
                    @endif
                </div>
            </div>
        @else 
            <div class="col-8 mb-3">
                <h5 class="text-color-main-text font-size-heading-1 my-2 mr-5">{{ $title }}</h5>
                @if ($title_sub)
                    <span class="text-color-main-text font-size-heading-4">{{ $title_sub }}</span> 
                @endif
            </div>
        @endif

        <div class="mb-3 text-right">
            <select class="form-control kt-select2 select2 border-radius-select2-8 w-100" id="selectDepartment" name="param">
                <option value="all">All Department</option>
            </select>
        </div>
    </div>
</div>
