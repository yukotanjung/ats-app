<div class="col-12 mb-5">
    <div class="d-flex justify-content-between align-items-center m-0 p-0">
        @if ($breadcrumb && $back)
        <div class="row mb-0 ml-0">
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
        <div class="d-flex flex-column mb-0 ml-0">
            <h5 class="text-color-main-text font-size-heading-1 m-0">{{ $title }}</h5>
            @if ($title_sub)
            <span class="text-color-main-text font-size-heading-4 mt-2">{{ $title_sub }}</span>
            @endif
            <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm" id="breadcrumb"></ul>
        </div>
        @elseif($back)
        <div class="row mb-0 ml-0">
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
        <div class="mb-0">
            <h5 class="text-color-main-text font-size-heading-1 my-2 mr-5">{{ $title }}</h5>
            @if ($title_sub)
            <span class="text-color-main-text font-size-heading-4">{{ $title_sub }}</span>
            @endif
        </div>
        @endif

        {{-- <div class="col-3 mb-3 text-right">
            <a href="#" class="btn btn-outline-success font-weight-bold btn-md" style="font-size: 20px;padding: 6px 10px 0px;" id="btn_export_excel">
                <iconify-icon icon="fa6-solid:file-excel"></iconify-icon>
            </a>
            <a href="#" class="btn btn-outline-danger font-weight-bold btn-md" style="font-size: 20px;padding: 6px 8px 0px;margin-right: -22px" id="btn_export_pdf">
                <iconify-icon icon="bi:file-earmark-pdf-fill"></iconify-icon>
            </a>
        </div> --}}
    </div>
</div>
