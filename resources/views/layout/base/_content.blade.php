{{-- Content --}}
@if (config('layout.content.extended'))
    @yield('content')
@else
    <div class="d-flex flex-column-fluid">
        <div class="{{ Metronic::printClasses('content-container', false) }}">
            {{-- @yield('content') --}}
            <div class="overlay overlay-block w-100" id="onLoading" style="height: 80vh">
                <div class="overlay-wrapper">
                </div>
                <div class="overlay-layer bg-transparent">
                    <div class="spinner spinner-primary"></div>
                </div>
            </div>

            <div id="main-content" class="h-100"></div>
        </div>
    </div>
@endif
