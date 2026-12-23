 <!DOCTYPE html>
 <html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {{ Metronic::printAttrs('html') }} {{ Metronic::printClasses('html') }}>
     <head>
         <meta charset="utf-8"/>
         <meta name="csrf-token" content="{{ csrf_token() }}" />
         <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">

         {{-- Title Section --}}
         <title>{{ config('app.name') }}</title>

         {{-- Meta Data --}}
         <meta id="meta-description" name="description" content="@yield('page_description', $page_description ?? '')"/>
         <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>

         {{-- Favicon --}}
         <link rel="shortcut icon" href="{{ asset('media/favicon.png') }}" />
         <link rel="icon" type="image/png" sizes="192x192"  href="{{ asset('media/android-icon-192x192.png') }}">
         <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('media/favicon-32x32.png') }}">
         <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('media/favicon-96x96.png') }}">
         <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('media/favicon-16x16.png') }}">

         {{-- Fonts --}}
         {{ Metronic::getGoogleFontsInclude() }}

        <link href="{{ asset('css/style.bundle.css') }}" rel="stylesheet" type="text/css"/>

         {{-- Includable CSS --}}
         <link rel="stylesheet" href="{{ asset('/css/pages/auth/auth.css' . '?time=' . date("Ymdhisu")) }}">
         <link rel="stylesheet" href="{{ asset('/css/base-style.css' . '?time=' . date("Ymdhisu")) }}">
         <link rel="stylesheet" href="{{ asset('/css/typhography.css' . '?time=' . date("Ymdhisu")) }}">
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

     </head>

     <body>

         <div class="row m-0 p-0">
            <div class="col-12 bg-section-1 d-flex">
                <div class="overlay overlay-block h-75 section-1" id="onLoading">
                    <div class="overlay-wrapper">
                    </div>
                    <div class="overlay-layer bg-dark-o-30">
                        <div class="spinner spinner-primary"></div>
                    </div>
                </div>

                <div class="section-1" id="content">
                </div>
            </div>
        </div>


        {{-- Includable JS --}}
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js" integrity="sha512-aVKKRRi/Q/YV+4mjoKBsE4x3H+BkegoM/em46NNlCqNTmUYADjBbeNefNxYV7giUp0VxICtqdrbqU7iVaeZNXA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
        <script src="{{ asset('/js/layout/auth-page.js' . '?time=' . date("Ymdhisu")) }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>


     </body>
 </html>

