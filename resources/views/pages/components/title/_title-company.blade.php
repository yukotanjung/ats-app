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
            <a href="#" target="_blank" class="text-color-primary-blue-500 font-size-content-label-medium text-nowrap" id="url-site">
                See live page
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M17.5 3.125C17.5 2.95924 17.4342 2.80026 17.3169 2.68305C17.1997 2.56584 17.0408 2.5 16.875 2.5L9.375 2.5C9.20924 2.5 9.05027 2.56584 8.93306 2.68305C8.81585 2.80026 8.75 2.95924 8.75 3.125C8.75 3.29076 8.81585 3.44973 8.93306 3.56694C9.05027 3.68415 9.20924 3.75 9.375 3.75L15.3663 3.75L2.6825 16.4325C2.56514 16.5499 2.49921 16.709 2.49921 16.875C2.49921 17.041 2.56514 17.2001 2.6825 17.3175C2.79986 17.4349 2.95903 17.5008 3.125 17.5008C3.29097 17.5008 3.45014 17.4349 3.5675 17.3175L16.25 4.63375L16.25 10.625C16.25 10.7908 16.3158 10.9497 16.4331 11.0669C16.5503 11.1841 16.7092 11.25 16.875 11.25C17.0408 11.25 17.1997 11.1841 17.3169 11.0669C17.4342 10.9497 17.5 10.7908 17.5 10.625L17.5 3.125Z" fill="#0A84FF"/>
                </svg>
            </a>
        </div>
    </div>
</div>
