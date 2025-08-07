<!doctype html>
<html lang="en" class="theme-fs-sm" data-bs-theme-color="default" dir="ltr">


<!-- Mirrored from templates.iqonic.design/booksto-dist/html/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 26 Mar 2025 10:24:53 GMT -->

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title data-setting="app_name" data-rightJoin=" Book store management system">Booksto Book store management
        system</title>
    <meta name="description"
        content="Booksto is a revolutionary Bootstrap Admin Dashboard Template and UI Components Library. The Admin Dashboard Template and UI Component features 8 modules.">
    <meta name="keywords"
        content="premium, admin, dashboard, template, bootstrap 5, clean ui, Booksto, admin dashboard,responsive dashboard, optimized dashboard,">
    <meta name="author" content="Iqonic Design">
    <meta name="DC.title" content="Booksto Book store management system">

    <script>
        (function() {
            const savedTheme = sessionStorage.getItem('booksto');

            if (savedTheme) {
                const settings = JSON.parse(savedTheme);
                const themeScheme = settings.setting.theme_scheme.value;
                document.documentElement.setAttribute('data-bs-theme', themeScheme);
            }
        })();
    </script>

    <meta name="setting_options"
        content='{&quot;saveLocal&quot;:&quot;sessionStorage&quot;,&quot;storeKey&quot;:&quot;booksto&quot;,&quot;setting&quot;:{&quot;app_name&quot;:{&quot;value&quot;:&quot;Booksto&quot;},&quot;theme_scheme_direction&quot;:{&quot;value&quot;:&quot;ltr&quot;},&quot;theme_scheme&quot;:{&quot;value&quot;:&quot;light&quot;},&quot;theme_color&quot;:{&quot;colors&quot;:{},&quot;value&quot;:&quot;default&quot;},&quot;theme_font_size&quot;:{&quot;value&quot;:&quot;theme-fs-md&quot;},&quot;page_layout&quot;:{&quot;value&quot;:&quot;container-fluid&quot;},&quot;sidebar_color&quot;:{&quot;value&quot;:&quot;sidebar-white&quot;},&quot;sidebar_type&quot;:{&quot;value&quot;:[]},&quot;sidebar_menu_style&quot;:{&quot;value&quot;:&quot;text-hover&quot;},&quot;theme_style_appearance&quot;:{&quot;value&quot;:{&quot;0&quot;:&quot;theme-default&quot;}},&quot;theme_transition&quot;:{&quot;value&quot;:&quot;theme-with-animation&quot;},&quot;header_navbar&quot;:{&quot;value&quot;:&quot;default&quot;},&quot;header_banner&quot;:{&quot;value&quot;:&quot;default&quot;},&quot;card_color&quot;:{&quot;value&quot;:&quot;card-default&quot;},&quot;footer&quot;:{&quot;value&quot;:&quot;default&quot;},&quot;body_font_family&quot;:{&quot;value&quot;:null},&quot;heading_font_family&quot;:{&quot;value&quot;:null}}}'>
    <!-- Google Font Api KEY-->
    <meta name="google_font_api" content="AIzaSyBG58yNdAjc20_8jAvLNSVi9E4Xhwjau_k">
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('admin_assets/images/logo-mini.png') }}" />

    <!-- Library / Plugin Css Build -->
    <link rel="stylesheet" href="{{ asset('admin_assets/css/core/libs.min.css') }}" />

    <!-- flaticon css -->
    <link rel="stylesheet" href="{{ asset('admin_assets/vendor/flaticon/css/flaticon.css') }}" />

    <!-- font-awesome css -->
    <link rel="stylesheet" href="{{ asset('admin_assets/vendor/font-awesome/css/font-awesome.min.css') }}" />



    <!-- SwiperSlider css -->
    <link rel="stylesheet" href="{{ asset('admin_assets/vendor/swiperSlider/swiper.min.css') }}">




    <!-- Flatpickr css -->
    <link rel="stylesheet" href="{{ asset('admin_assets/vendor/flatpickr/dist/flatpickr.min.css') }}" />

    <!-- Sweetlaert2 css -->
    <link rel="stylesheet" href="{{ asset('admin_assets/vendor/sweetalert2/dist/sweetalert2.min.css') }}">


    <!-- booksto Design System Css -->
    <link rel="stylesheet" href="{{ asset('admin_assets/css/booksto.min5438.css?v=1.2.0') }}" />

    <!-- Custom Css -->
    <link rel="stylesheet" href="{{ asset('admin_assets/css/custom.min5438.css?v=1.2.0') }}" />

    <!-- RTL Css -->
    <link rel="stylesheet" href="{{ asset('admin_assets/css/rtl.min5438.css?v=1.2.0') }}" />

    <!-- Customizer Css -->
    <link rel="stylesheet" href="{{ asset('admin_assets/css/customizer.min5438.css?v=1.2.0') }}" />

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>


    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&amp;display=swap"
        rel="stylesheet">


    <link rel="stylesheet" href="{{ asset('admin_assets/vendor/remixicon/fonts/remixicon.css') }}" />

    <link rel="stylesheet" href="{{ asset('admin_assets/vendor/dripicons/webfont/webfont.css') }}" />

    <link rel="stylesheet" href="{{ asset('admin_assets/vendor/ionicons/css/ionicons.min.css') }}" />

    <link rel="stylesheet" href="{{ asset('admin_assets/vendor/line-awesome/css/line-awesome.min.css') }}" />

    <!-- Phosphor icons  -->
    <link rel="stylesheet" href="{{ asset('admin_assets/vendor/phosphor-icons/Fonts/regular/style.css') }}">
    </link>
    <link rel="stylesheet" href="{{ asset('admin_assets/vendor/phosphor-icons/Fonts/duotone/style.css') }}">
    </link>
    <link rel="stylesheet" href="{{ asset('admin_assets/vendor/phosphor-icons/Fonts/fill/style.css') }}">
    </link>

</head>

<!-- loader Start -->
<div id="loading">
    <div class="loader simple-loader">
        <div class="loader-body">
            <img src="admin_assets/images/loader.gif" alt="loader" class="light-loader img-fluid " width="200">
        </div>
    </div>
</div>




<!-- Header -->
@include('snippets.admin_header')
<!-- Header End -->

@include('snippets.admin_sidebar')

@yield('content')

<!-- Footer -->
@include('snippets.admin_footer')
<!-- Footer End -->




<body>



    <!-- Library Bundle Script -->
    <script src="{{ asset('admin_assets/js/core/libs.min.js') }}"></script>
    <!-- Plugin Scripts -->
    <!-- Flatpickr Script -->
    <script src="{{ asset('admin_assets/vendor/flatpickr/dist/flatpickr.min.js') }}"></script>



    <!-- Slider-tab Script -->
    <script src="{{ asset('admin_assets/js/plugins/slider-tabs.js') }}"></script>


    <!-- Sweet-alert Script -->
    <script src="{{ asset('admin_assets/vendor/sweetalert2/dist/sweetalert2.min.js') }}" async></script>
    <script src="{{ asset('admin_assets/js/plugins/sweet-alert.js') }}" defer></script>


    <!-- Select2 Script -->
    <script src="{{ asset('admin_assets/js/plugins/select2.js') }}" defer></script>



    <!-- SwiperSlider Script -->
    <script src="{{ asset('admin_assets/vendor/swiperSlider/swiper.min.js') }}"></script>


    <!-- Lodash Utility -->
    <script src="{{ asset('admin_assets/vendor/lodash/lodash.min.js') }}"></script>
    <!-- Utilities Functions -->
    <script src="{{ asset('admin_assets/js/iqonic-script/utility.min.js') }}"></script>
    <!-- Settings Script -->
    <script src="{{ asset('admin_assets/js/iqonic-script/setting.min.js') }}"></script>
    <!-- Settings Init Script -->
    <script src="{{ asset('admin_assets/js/setting-init.js') }}"></script>
    <!-- External Library Bundle Script -->
    <script src="{{ asset('admin_assets/js/core/external.min.js') }}"></script>
    <!-- Dashboard Script -->
    <script src="{{ asset('admin_assets/js/Charts/dashboard.js') }}" defer></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <!-- All Plugins Script -->




    <!-- Flatpickr Script -->
    <script src="{{ asset('admin_assets/vendor/flatpickr/dist/flatpickr.min.js') }}"></script>
    <script src="{{ asset('admin_assets/js/plugins/flatpickr.js') }}" defer></script>


    <!-- Select2 Script -->
    <script src="{{ asset('admin_assets/js/plugins/select2.js') }}" defer></script>

    <!-- Sweet-alert Script -->
    <script src="{{ asset('admin_assets/vendor/sweetalert2/dist/sweetalert2.min.js') }}" async></script>
    <script src="{{ asset('admin_assets/js/plugins/sweet-alert.js') }}" defer></script>


    <!-- All charts Script -->





    <script src="{{ asset('admin_assets/js/vertical_slider.js') }}" defer></script>

    <script src="{{ asset('admin_assets/js/slider5438.js?v=1.2.0') }}" defer></script>

    <!-- Hopeui Script -->
    <script src="{{ asset('admin_assets/js/booksto5438.js?v=1.2.0') }}" defer></script>
    <script src="{{ asset('admin_assets/js/booksto-advance5438.js?v=1.2.0') }}" defer></script>

    <script src="{{ asset('admin_assets/js/sidebar5438.js?v=1.2.0') }}" defer></script>


    <script src="{{ asset('admin_assets/js/plugins/select2.js') }}" defer></script>
    <script src="{{ asset('admin_assets/js/Setting/enchanter.js') }}" defer></script>


    <!--morris chart -->
    <script src="../../../cdnjs.cloudflare.com/ajax/libs/raphael/2.3.0/raphael.min.js"></script>
    <script src="../../../cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.min.js"></script>



    <!--highcharts chart -->
    <script src="../../../code.highcharts.com/highcharts.html"></script>
    <script src="../../../code.highcharts.com/highcharts-more.html"></script>
    <script src="../../../code.highcharts.com/modules/exporting.html"></script>



    <!--Am chart -->
    <script src="../../../cdn.amcharts.com/lib/4/core.js"></script>
    <script src="../../../cdn.amcharts.com/lib/4/charts.js"></script>
    <script src="../../../cdn.amcharts.com/lib/4/themes/animated.js"></script>

    <!--Widget Chart -->


    <!--Custom js -->









    @if (session('message'))
    <script>
        swal("Successful!", "{{ session('message') }}", "success");
    </script>
    @endif

    @if (session('info'))
    <script>
        swal("Info", "{{ session('info') }}", "info");
    </script>
    @endif

    @if (Session::has('success'))
    <script>
        swal("Successful!", "{{ Session::get('success') }}", "success");
    </script>
    @endif

    @if (Session::has('error'))
    <script>
        swal("Error!", "{{ Session::get('error') }}", "warning");
    </script>
    @endif
</body>

<!-- Mirrored from bookland.dexignzone.com/xhtml/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 10 Mar 2025 08:48:36 GMT -->

</html>