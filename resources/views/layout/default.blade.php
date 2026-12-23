<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {{ Metronic::printAttrs('html') }} {{ Metronic::printClasses('html') }}>
    <head>
        <meta charset="utf-8"/>
        <meta name="description" content="@yield('page_description', $page_description ?? '')"/>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">

        <title>{{ config('app.name') }} @yield('title', $page_title ?? '')</title>

        <link rel="shortcut icon" href="{{ asset('media/favicon.png') }}" />
        <link rel="icon" type="image/png" sizes="192x192"  href="{{ asset('media/android-icon-192x192.png') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('media/favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('media/favicon-96x96.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('media/favicon-16x16.png') }}">

        {{-- Fonts --}}
        {{ Metronic::getGoogleFontsInclude() }}

        {{-- Global Theme Styles (used by all pages) --}}
        @foreach(config('layout.resources.css') as $style)
            <link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($style))  : asset($style) }}" rel="stylesheet" type="text/css"/>
        @endforeach

        {{-- Layout Themes (used by all pages) --}}
        @foreach (Metronic::initThemes() as $theme)
            <link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($theme)) : asset($theme) }}" rel="stylesheet" type="text/css"/>
        @endforeach

        <!-- include css cdn -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.18/css/bootstrap-select.min.css" integrity="sha512-ARJR74swou2y0Q2V9k0GbzQ/5vJ2RBSoCWokg4zkfM29Fb3vZEQyv0iWBMW/yvKgyHSR/7D64pFMmU8nYmbRkg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
        <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.polyfills.min.js"></script>
        <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" type="text/css" />

        <!-- include css local -->
        <link rel="stylesheet" href="{{ asset('/css/base-style.css' . '?time=' . date("YmdHisv")) }}">
        <link rel="stylesheet" href="{{ asset('/css/typhography.css' . '?time=' . date("YmdHisv")) }}">
        <link rel="stylesheet" href="{{ asset('/css/components/aside-menu.css' . '?time=' . date("YmdHisv")) }}">
        <link rel="stylesheet" href="{{ asset('/css/components/notification.css' . '?time=' . date("YmdHisv")) }}">
        <link rel="stylesheet" href="{{ asset('/css/components/topbar-menu.css' . '?time=' . date("YmdHisv")) }}">
        <link rel="stylesheet" href="{{ asset('/css/components/change-password.css' . '?time=' . date("YmdHisv")) }}">
        <link rel="stylesheet" href="{{ asset('/css/components/view-image.css' . '?time=' . date("YmdHisv")) }}">
        <link rel="stylesheet" href="{{ asset('/css/components/upload-resume-modal.css' . '?time=' . date("YmdHisv")) }}">
        <link rel="stylesheet" href="{{ asset('/css/components/search.css' . '?time=' . date("YmdHisv")) }}">
        <link rel="stylesheet" href="{{ asset('/css/components/apply_candidate.css' . '?time=' . date("YmdHisv")) }}">

        <!-- css cdn -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css"/>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/datatables.net-fixedcolumns-bs/4.2.2/fixedColumns.bootstrap.min.css" integrity="sha512-RPi0FP4h4Qwq4H5X5MBrhB+UtmNdEvXsRFI8M3LxpQUDD7qbpbABJBb4cvWL9axwi9GOCD8GSYzSVfwX9ETXRg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fullcalendar/core@4.4.2/main.min.css"/>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/emoji-picker/1.3.0/css/emoji.min.css" integrity="sha512-RB5S8EZDBVvQlNJIQNLCMBE/1QzTkmRf+QoYNdOpPu2hIfxvNC/emRQkhiPR0qmya7eYDX+C+hKnp70b0mq49w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/skeleton-screen-css@1.1.0/dist/index.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.css" integrity="sha512-pDpLmYKym2pnF0DNYDKxRnOk1wkM9fISpSOjt8kWFKQeDmBTjSnBZhTd41tXwh8+bRMoSaFsRnznZUiH9i3pxA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        {{-- js cdn --}}
        <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@4.4.2/main.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/bootstrap@4.4.2/main.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@4.4.2/main.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@4.4.2/main.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@4.4.2/main.min.js"></script>
        {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/socket.io/4.5.3/socket.io.min.js" integrity="sha512-GtM/5c/Ie0lStj6QwEG0HkpMQuGr9vrOAgFD4nNmImviyZvsJxN7TYU7b+R7Kthob0zFBUpuxfl3R3Mn1qekTw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> --}}
        {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/socket.io/2.5.0/socket.io.min.js" integrity="sha512-TFZqlmDYmi29UdRJTJblfxNrsSgtabj2vxvIqAvsAO2I8//OaBTMfxa8ghzuHQ58hViU5k125Cp00vh9GVgWIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> --}}
        @yield('styles')

    </head>

    <body {{ Metronic::printAttrs('body') }} {{ Metronic::printClasses('body') }}>

        @if (config('layout.page-loader.type') != '')
            @include('layout.partials._page-loader')
        @endif

        @include('layout.base._layout')

        {{-- modals --}}
        @include('pages.components.global._view-image')
        @include('pages.components.global._upload-resume-modal')
        @include('pages.components.global._change_password')
        @include('pages.components.global._apply_for_applicants')

        <script>var HOST_URL = "{{ route('quick-search') }}";</script>

        {{-- Global Config (global config for global JS scripts) --}}
        <script>
            var KTAppSettings = {!! json_encode(config('layout.js'), JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES) !!};
        </script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js" integrity="sha512-aVKKRRi/Q/YV+4mjoKBsE4x3H+BkegoM/em46NNlCqNTmUYADjBbeNefNxYV7giUp0VxICtqdrbqU7iVaeZNXA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js" integrity="sha512-T/tUfKSV1bihCnd+MxKD0Hm1uBBroVYBOYSk1knyvQ9VyZJpc/ALb4P0r6ubwVPSGB2GvjeoMAJJImBG12TiaQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/js/bootstrap-timepicker.min.js" integrity="sha512-2xXe2z/uA+2SyT/sTSt9Uq4jDKsT0lV4evd3eoE/oxKih8DSAsOF6LUb+ncafMJPAimWAXdu9W+yMXGrCVOzQA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.18/js/bootstrap-select.min.js" integrity="sha512-yDlE7vpGDP7o2eftkCiPZ+yuUyEcaBwoJoIhdXv71KZWugFqEphIS3PU60lEkFaz8RxaVsMpSvQxMBaKVwA5xg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/14.6.0/nouislider.min.js" integrity="sha512-Bqlq3MLgvOWTzDmCDFKjX+ajhLgi/D8/TQwlbJaNea1mUcX7T3e3OgrRkWtvgpbSDaHgUCC4BqRSLNvPJhOskw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.perfect-scrollbar/1.5.5/perfect-scrollbar.min.js" integrity="sha512-X41/A5OSxoi5uqtS6Krhqz8QyyD8E/ZbN7B4IaBSgqPLRbWVuXJXr9UwOujstj71SoVxh5vxgy7kmtd17xrJRw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.6.6/dist/sweetalert2.all.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js" integrity="sha512-U2WE1ktpMTuRBPoCFDzomoIorbOyUv0sP8B+INA3EzNAhehbzED1rOJg6bCqPf/Tuposxb5ja/MAUnC8THSbLQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js" integrity="sha512-pHVGpX7F/27yZ0ISY+VVjyULApbDlD0/X0rgGbTqCE7WFW5MezNTWG/dnhtbBuICzsd0WQPgpE4REBLv+UqChw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.19.3/apexcharts.min.js" integrity="sha512-4nrIcaraJ92kwOQYxGFSLwtrN4D3WrCBrreDplcW0W1LH/WY3YpjvRH4I8beZrL31eHlv/6jp+v5cKu1PQgMMw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.repeater/1.2.1/jquery.repeater.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote.min.js" integrity="sha512-kZv5Zq4Cj/9aTpjyYFrt7CmyTUlvBday8NGjD9MxJyOY/f2UfRYluKsFzek26XWQaiAp7SZ0ekE7ooL9IYMM2A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/emoji-picker/1.3.0/js/config.min.js" integrity="sha512-r8isdUY8nkGT61qxytdX+vHOwi6jS2WeHUm83GP0kuSnhTE5jAkaIf7mNGTGvjf+fHlxRRfheuLo/qCF6LRDBQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/emoji-picker/1.3.0/js/util.min.js" integrity="sha512-A0yozCADB3wk+jbrMLimMR6+7zPhbOMDNpKYMpapT7fqxuxSQ0b60PdZuZK4ryW4gTUaiouwhcV2PAKcNyOLoA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/emoji-picker/1.3.0/js/jquery.emojiarea.min.js" integrity="sha512-1wWWpAV8kc1/vC5QF7xPvwvQ2oCjVW8Z8iyH/IBH9ugmeY0kAkjaufsm+EZmFtFDrMy/VIKlJ1nn+K5i+2PCYg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/emoji-picker/1.3.0/js/emoji-picker.min.js" integrity="sha512-YfxG/O/w/NLRY0pZ8TfuIZVefdDVyN8MOzfyvieoCQ++vj8+W9RUE3oiCqPCdvSJ3UDliy4WPyWutdewPqHgYw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

        <script class="script-global-active" src="{{ asset('js/scripts.bundle.js') }}" type="text/javascript"></script>

        {{-- Global Theme JS Bundle (used by all pages)  --}}
        {{--@foreach(config('layout.resources.js') as $script)
            <script class="script-global-active" src="{{ asset($script) }}" type="text/javascript"></script>
        @endforeach--}}

        {{-- Includable JS --}}
        <script>
            const token                   = "{{ session()->get('token') }}";
            const eid                     = "{{ config('app.eid') }}";
            const employer_id             = "{{ config('app.employer_id') }}";
            const branch_id               = "{{ session()->get('branch_id') }}";
            var mika_type_id              = "{{ session()->get('type_id') }}";
            const directorate_id          = "{{ session()->get('directorate_id') }}";
            const department_id           = "{{ session()->get('department_id') }}";
            const division_id             = "{{ session()->get('division_id') }}";
            const section_id              = "{{ session()->get('section_id') }}";
            const id_user                 = "{{ session()->get('id_user') }}";
            const name                    = "{{ session()->get('name') }}";
            const position                = "{{ session()->get('position') }}";
            const user_type               = "{{ session()->get('user_type') }}";
            const email_user              = "{{ session()->get('email_user') }}";
            const employer_name           = "{{ session()->get('employer_name') }}";
            const employer_logo           = "{{ session()->get('employer_logo') }}";
            const employer_logo_thumbnail = "{{ session()->get('employer_logo_thumbnail') }}";
            const top_menu                = {!! json_encode(session()->get('top_menu')) !!};
            const menu_aside              = {!! json_encode(session()->get('menu_link')) !!};
            const base_url                = "{{ config('app.base_url') }}";
            const url_api                 = "{{ config('app.url_api') }}";
            const url_api_mika            = "{{ config('app.url_api_mika') }}";
            const url_cs                  = "{{ config('app.url_cs') }}";
            const url_api_cs              = "{{ config('app.url_api_cs') }}";
            const code                    = "{{ session()->get('code') }}";
        </script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>
        <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
        {{-- <script src="{{ asset('/plugins/custom/datatables/datatables.bundle.js' . '?time=' . date("YmdHisv")) }}" type="text/javascript"></script> --}}
        <script src="https://cdnjs.cloudflare.com/ajax/libs/datatables.net-fixedcolumns/4.2.2/dataTables.fixedColumns.min.js" integrity="sha512-q/1APyRvHUDlNMJEsT7/9j+J6inoZ5LIXTAWy+RvEdQA5/T+Nupdrf/NM7iJp6XHNOfN8JaH52fi3ss3THT5Ag==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js" integrity="sha512-oaT4uVdyleJGVHZqklOx2Bb8WhOTBW3iCXRtgk3+YutYmFx0jSs97UR3/+r1vh1Isyb3GOGjFonLbS6LFiiEVA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js" integrity="sha512-guWTt6syHB4T9gdPdw8W1iQUGqqricRt5VRjnjgMPpOhUhwOsxmXpk2SImqfcPgsiroK00z/loICebflVeJvqg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js" integrity="sha512-vv3EN6dNaQeEWDcxrKPFYSFba/kgm//IUnvLPMPadaUf5+ylZyx4cKxuc4HdBf0PPAlM7560DV63ZcolRJFPqA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/datatables-buttons/2.3.6/js/dataTables.buttons.min.js" integrity="sha512-hPELv/uqaT+ZbHiKMWXHNV15N6SPTB80TXb9/idOejUqAJZmeLjITlt3Fts8RtCshL/v2kfw7mIKpZnFilDEnA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/datatables-buttons/2.3.6/js/buttons.html5.min.js" integrity="sha512-7zlyt51h8vHkNaSfm7U8nMTrJpk4OKPsnUasrwAhsmHQy/3ButSwHEoXZ76XoZo+yz2IvANt70+suP6FvplRYQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdn.datatables.net/plug-ins/1.10.19/api/sum().js"></script>
        <script src="https://cdn.datatables.net/plug-ins/1.13.5/api/processing().js"></script>


        <script src="{{ asset('/js/components/search.js' . '?time=' . date("YmdHisv")) }}" type="text/javascript"></script>
        <script src="{{ asset('/js/global.js' . '?time=' . date("YmdHisv")) }}" type="text/javascript"></script>
        <script src="{{ asset('/js/layout/default-first-page.js' . '?time=' . date("YmdHisv")) }}" type="text/javascript"></script>
        <script src="{{ asset('/js/components/change-password.js' . '?time=' . date("YmdHisv")) }}" type="text/javascript"></script>
        <script src="{{ asset('/js/components/upload-resume-modal.js' . '?time=' . date("YmdHisv")) }}" type="text/javascript"></script>
        <script src="{{ asset('/js/components/notification.js' . '?time=' . date("YmdHisv")) }}" type="text/javascript"></script>
        <script src="{{ asset('/js/components/datatable.js') }}" type="text/javascript"></script>

        <!-- start load iconify -->
        <script src="https://code.iconify.design/iconify-icon/1.0.1/iconify-icon.min.js"></script>
        <!-- end load iconify -->

        <!-- start load js for applicants -->
        <script src="{{ asset('/js/components/apply-for-applicants.js' . '?time=' . date("YmdHisv")) }}" type="text/javascript"></script>
        <!-- end load js for applicants -->
    </body>
</html>
