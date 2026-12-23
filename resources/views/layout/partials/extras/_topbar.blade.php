{{-- Topbar --}}
<div class="topbar">
    {{-- Chats --}}
    {{-- @if (array_search('Chat', session()->get('top_menu')) !== false)
        <div class="dropdown">
            <div class="topbar-item" data-offset="10px,0px">
                <a href="/chat" class="btn btn-icon btn-clean btn-lg mr-1">
                    {{ Metronic::getSVG('media/svg/topbar/chat.svg', 'menu-icon svg-icon-lg'); }}
                    <span class="bg-danger rounded-circle text-white font-size-0-5-rem position-absolute bubble-count" id="total-chat">0</span>
                </a>
            </div>
        </div>
    @endif --}}

    {{-- Notifications --}}
    {{-- <div class="dropdown">
        <div class="topbar-item" data-toggle="dropdown" data-offset="0px,0px">
            <div class="btn btn-icon btn-clean btn-dropdown btn-lg mr-1" onclick="getNotification('applicants')">
                {{ Metronic::getSVG('media/svg/topbar/notification.svg', 'menu-icon svg-icon-lg'); }}
                <span class="bg-danger rounded-circle text-white font-size-0-5-rem position-absolute bubble-count" id="total-notif">0</span>
            </div>
        </div>

        <div class="dropdown-menu dropdown-notif dropdown-menu-right dropdown-menu-anim-up dropdown-menu-lg p-0 m-0">
            <form>
                @include('layout.partials.extras.dropdown._notifications')
            </form>
        </div>
    </div> --}}

    {{-- Schedule --}}
    {{-- @if (array_search('Calendar', session()->get('top_menu')) !== false)
        <div class="dropdown">
            <div class="topbar-item" data-offset="10px,0px">
                <a href="/calendar" class="btn btn-icon btn-clean btn-lg mr-1">
                    {{ Metronic::getSVG('media/svg/topbar/calendar.svg', 'menu-icon svg-icon-lg'); }}
                    <span class="bg-danger rounded-circle text-white font-size-0-5-rem position-absolute bubble-count" id="total-calendar">0</span>
                </a>
            </div>
        </div>
    @endif --}}

    {{-- User --}}
    <div class="dropdown">
        {{-- Toggle --}}
        <div class="topbar-item" data-toggle="dropdown" data-offset="0px,0px">
            <span class="user-pp symbol symbol-lg-25 symbol-25 px-2">
                <span class="symbol-label font-size-heading-5 font-weight-bold cursor-pointer bg-primary-blue-500 text-white">{{ substr(Session::get('name'), 0, 1) }}</span>
            </span>
        </div>

        {{-- Dropdown --}}
        <div class="dropdown-menu p-0 m-0 dropdown-menu-right dropdown-menu-anim-up w-max-content">
            @include('layout.partials.extras.dropdown._user')
        </div>
    </div>
</div>
