<!doctype html>
<html class="no-js" lang="en">
    <head>
        @include('landing.layouts.head')
    </head>
    <body>

        <!-- preloader -->
        <div id="preloader">
            <div id="loading-center">
                <div id="loading-center-absolute">
                    <img src="{{ asset('landing/img/preloader.svg') }}" alt="">
                </div>
            </div>
        </div>
        <!-- preloader-end -->

		<!-- Scroll-top -->
        <button class="scroll-top scroll-to-target" data-target="html">
            <i class="fas fa-angle-up"></i>
        </button>
        <!-- Scroll-top-end-->

        <!-- header-area -->
        @include('landing.layouts.header')
        <!-- header-area-end -->


        <!-- main-area -->
        @yield('content')
        <!-- main-area-end -->

        <!-- footer-area -->
        @include('landing.layouts.footer')
        <!-- footer-area-end -->

		<!-- JS here -->
        @include('landing.layouts.script')
    </body>
</html>
