{{-- Aside --}}

<div class="aside aside-left {{ Metronic::printClasses('aside', false) }} d-flex flex-column flex-row-auto" id="kt_aside">

    {{-- Brand --}}
    <div class="brand flex-column-auto {{ Metronic::printClasses('brand', false) }}" id="kt_brand">
        <div class="brand-logo w-100 h-100 pt-4" style="display:block !important;text-align:center">
            <a href="/">
               
            </a>
        </div>

        @if (config('layout.aside.self.minimize.toggle'))
        <button class="brand-toggle btn btn-sm px-0" id="kt_aside_toggle">
            {{ Metronic::getSVG('media/svg/icons/Navigation/Angle-double-left.svg', 'svg-icon-xl') }}
        </button>
        @endif

    </div>

    {{-- Aside menu --}}
    <div class="aside-menu-wrapper flex-column-fluid" id="kt_aside_menu_wrapper">

        @if (config('layout.aside.self.display') === false)
        <div class="header-logo">
            <a href="{{ url('/') }}">
                <img style="width: auto; height:100%;" alt="{{ session()->get('employer_name') }}" src="{{ asset('media/logo-agrinesia.png') }}" />
            </a>
        </div>
        @endif

        <div id="kt_aside_menu" class="aside-menu my-2 {{ Metronic::printClasses('aside_menu', false) }}" data-menu-vertical="1" {{ Metronic::printAttrs('aside_menu') }} style="height:90vh !important">

            <ul class="menu-nav {{ Metronic::printClasses('aside_menu_nav', false) }} aside-menu-nav-padding position-relative">
                <li class="menu-item" aria-haspopup="true" id="btn_shortcut" style="display: none;overflow-x: visible !important;"></li>

                {{ Menu::renderVerMenu(session()->get('side_menu')) }}
                {{-- {{ Menu::renderVerMenu(config('menu_aside.items')) }} --}}

            </ul>

            {{-- <footer class="logo-footer">
                <div class="footer-img text-center">
                    <img class="w-90 h-auto" src="{{ asset('/media/poweredby.png') }}" alt="" style="margin: 0 auto;">
        </div>
        </footer> --}}

        {{-- <div class="d-flex justify-content-center py-4" id="poweredby">
                <img class="w-70 mt-5 h-auto" src="{{ asset('/media/poweredby.png') }}" alt="">
    </div> --}}
</div>
</div>

</div>
