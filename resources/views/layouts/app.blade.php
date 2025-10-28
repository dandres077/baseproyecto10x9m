<!DOCTYPE html>
<html class="h-full" data-kt-theme="true" data-kt-theme-mode="light" dir="ltr" lang="en">
   <head>
      <title>
         Metronic - Tailwind CSS Empty
      </title>
      <meta charset="utf-8"/>
      <meta content="follow, index" name="robots"/>
      <link href="https://127.0.0.1:8001/metronic-tailwind-html/demo1/public-profile/empty" rel="canonical"/>
      <meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport"/>
      <meta content="Empty state page, styled with Tailwind CSS" name="description"/>
      <meta content="@keenthemes" name="twitter:site"/>
      <meta content="@keenthemes" name="twitter:creator"/>
      <meta content="summary_large_image" name="twitter:card"/>
      <meta content="Metronic - Tailwind CSS Empty" name="twitter:title"/>
      <meta content="Empty state page, styled with Tailwind CSS" name="twitter:description"/>
      <meta content="assets/media/app/og-image.png')}}" name="twitter:image"/>
      <meta content="https://127.0.0.1:8001/metronic-tailwind-html/demo1/public-profile/empty" property="og:url"/>
      <meta content="en_US" property="og:locale"/>
      <meta content="website" property="og:type"/>
      <meta content="@keenthemes" property="og:site_name"/>
      <meta content="Metronic - Tailwind CSS Empty" property="og:title"/>
      <meta content="Empty state page, styled with Tailwind CSS" property="og:description"/>
      <meta content="assets/media/app/og-image.png')}}" property="og:image"/>
      <link href="{{ asset('assets/media/app/apple-touch-icon.png')}}" rel="apple-touch-icon" sizes="180x180"/>
      <link href="{{ asset('assets/media/app/favicon-32x32.png')}}" rel="icon" sizes="32x32" type="image/png')}}"/>
      <link href="{{ asset('assets/media/app/favicon-16x16.png')}}" rel="icon" sizes="16x16" type="image/png')}}"/>
      <link href="{{ asset('assets/media/app/favicon.ico')}}" rel="shortcut icon"/>
      <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
      <link href="{{ asset('assets/vendors/apexcharts/apexcharts.css')}}" rel="stylesheet"/>
      <link href="{{ asset('assets/vendors/keenicons/styles.bundle.css')}}" rel="stylesheet"/>
      <link href="{{ asset('assets/css/styles.css')}}" rel="stylesheet"/>
      @section('style')
      @show
   </head>
   <body class="antialiased flex h-full text-base text-foreground bg-background demo1 kt-sidebar-fixed kt-header-fixed">
      <!-- Theme Mode -->
      <script>
         const defaultThemeMode = 'light'; // light|dark|system
                  let themeMode;
         
                  if (document.documentElement) {
                      if (localStorage.getItem('kt-theme')) {
                          themeMode = localStorage.getItem('kt-theme');
                      } else if (
                          document.documentElement.hasAttribute('data-kt-theme-mode')
                      ) {
                          themeMode =
                              document.documentElement.getAttribute('data-kt-theme-mode');
                      } else {
                          themeMode = defaultThemeMode;
                      }
         
                      if (themeMode === 'system') {
                          themeMode = window.matchMedia('(prefers-color-scheme: dark)').matches
                              ? 'dark'
                              : 'light';
                      }
         
                      document.documentElement.classList.add(themeMode);
                  }
      </script>
      <!-- End of Theme Mode -->
      <!-- Page -->
      <!-- Main -->
      <div class="flex grow">
         <!-- Sidebar -->
         @include('include.menulateral')
         <!-- End of Sidebar -->
         <!-- Wrapper -->
         <div class="kt-wrapper flex grow flex-col">
            <!-- Header -->
            @include('include.header')
            <!-- End of Header -->
            <!-- Content -->
            @yield('content')
            <!-- End of Content -->
            <!-- Footer -->
            @include('include.footer')
            <!-- End of Footer -->
         </div>
         <!-- End of Wrapper -->
      </div>
      <!-- End of Main -->
      <!-- End of Page -->
      <!-- Scripts -->
      @section('scripts')
      @show
      <script src="{{ asset('assets/js/core.bundle.js')}}"></script>
      <script src="{{ asset('assets/vendors/ktui/ktui.min.js')}}"></script>
      <script src="{{ asset('assets/vendors/apexcharts/apexcharts.min.js')}}"></script>
      <script src="{{ asset('assets/js/layouts/demo1.js')}}"></script>
      <!-- End of Scripts -->      
   </body>
</html>