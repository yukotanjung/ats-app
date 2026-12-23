@if ($breadcrumb && $back)
    <div class="col-12 row mb-5 ml-0">
        <div>
            <a href="#" id="back_page" class="btn d-flex m-0 ml-n3 mt-n1 p-2 rounded-circle">
                <iconify-icon icon="mdi:arrow-left" width="24" height="24" class=""></iconify-icon>
            </a>
        </div>
        <div class="col d-flex flex-column flex-root">
            <h5 class="text-color-main-text font-size-heading-1 m-0">Job Requisition 
                <a href="/job/requisition/list" class="btn btn-primary btn-pill font-size-heading-5 ml-5 py-2 px-6">In Progress 
                    <span id="total_req">0</span>
                </a>
            </h5>
            @if ($title_sub)
                <span class="text-color-main-text font-size-heading-4 mt-2">{{ $title_sub }}</span> 
            @endif
            <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm" id="breadcrumb"></ul>
        </div>
    </div>
@elseif($breadcrumb)
    <div class="col-12 d-flex flex-column mb-5 ml-0">
        <h5 class="text-color-main-text font-size-heading-1 m-0">Job Requisition 
            <a href="/job/requisition/list" class="btn btn-primary btn-pill font-size-heading-5 ml-5 py-2 px-6">In Progress 
                <span id="total_req">0</span>
            </a>
        </h5>
        @if ($title_sub)
            <span class="text-color-main-text font-size-heading-4 mt-2">{{ $title_sub }}</span> 
        @endif
        <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm" id="breadcrumb"></ul>
    </div>
@elseif ($back)
    <div class="col-12 row mb-5 ml-0">
        <div>
            <a href="#" id="back_page" class="btn d-flex m-0 ml-n3 mt-n1 p-2 rounded-circle">
                <iconify-icon icon="mdi:arrow-left" width="24" height="24" class=""></iconify-icon>
            </a>
        </div>
        <div class="col d-flex flex-column flex-root">
            <h5 class="text-color-main-text font-size-heading-1 m-0">Job Requisition 
                <a href="/job/requisition/list" class="btn btn-primary btn-pill font-size-heading-5 ml-5 py-2 px-6">In Progress 
                    <span id="total_req">0</span>
                </a>
            </h5>
            @if ($title_sub)
                <span class="text-color-main-text font-size-heading-4 mt-2">{{ $title_sub }}</span> 
            @endif
        </div>
    </div>
@else 
    <div class="col-12 mb-5">
        <h5 class="text-color-main-text font-size-heading-1 my-2 mr-5">Job Requisition 
            <a href="/job/requisition/list" class="btn btn-primary btn-pill font-size-heading-5 ml-5 py-2 px-6">In Progress 
                <span id="total_req">0</span>
            </a>
        </h5>
        @if ($title_sub)
            <span class="text-color-main-text font-size-heading-4">{{ $title_sub }}</span> 
        @endif
    </div>
@endif
