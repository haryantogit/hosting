<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    @php $gs = \App\Models\GeneralSetting::first(); @endphp
    <title>{{ $gs->app_name ?? 'Admin Panel' }}</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ $gs && $gs->favicon ? asset('storage/' . $gs->favicon) : asset('assets/img/logo/digitalinity-icon.png') }}" />
    <link rel="stylesheet" type="text/css" href="/admin-assets/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="/admin-assets/vendors/css/vendors.min.css" />
    <link rel="stylesheet" type="text/css" href="/admin-assets/vendors/css/daterangepicker.min.css" />
    <link rel="stylesheet" type="text/css" href="/admin-assets/css/theme.min.css" />
    @routes
    @vite(['resources/js/app.js'])
    @inertiaHead
    <script>
        (function () {
            const theme = localStorage.getItem('app-skin-dark') || 'app-skin-light';
            if (theme === 'app-skin-dark') {
                document.documentElement.classList.add('app-skin-dark');
            }
        })();
    </script>
</head>

<body>
    @inertia

    <!--! Vendors JS (includes jQuery + Bootstrap + other libs) -->
    <script src="/admin-assets/vendors/js/vendors.min.js"></script>
    <script src="/admin-assets/vendors/js/moment.min.js"></script>
    <script src="/admin-assets/vendors/js/daterangepicker.min.js"></script>
    <!--! Common Init -->
    <script src="/admin-assets/js/common-init.min.js"></script>
    <script>
        // Patch: common-init.min.js doesn't null-check nextElementSibling before calling classList
        document.addEventListener("DOMContentLoaded", function () {
            if (992 < window.innerWidth) {
                document.querySelectorAll(".nxl-header .header-wrapper .dropdown").forEach(function (el) {
                    el.addEventListener("mouseover", function () {
                        var t = this.querySelector("a[data-bs-toggle]");
                        if (t) { t.classList.add("show"); if (t.nextElementSibling) t.nextElementSibling.classList.add("show"); }
                    });
                    el.addEventListener("mouseleave", function () {
                        var t = this.querySelector("a[data-bs-toggle]");
                        if (t) { t.classList.remove("show"); if (t.nextElementSibling) t.nextElementSibling.classList.remove("show"); }
                    });
                });
            }
        });
    </script>
    <!--! ApexCharts (required for dashboard charts) -->
    <script src="/admin-assets/vendors/js/apexcharts.min.js"></script>
    <!--! Circle Progress (required for team progress) -->
    <script src="/admin-assets/vendors/js/circle-progress.min.js"></script>
    <style>
        /* Hide the floating theme customizer gear button */
        .customizer-handle {
            display: none !important;
        }

        /* Remove extra white space below footer */
        html,
        body {
            height: 100%;
        }
    </style>
</body>

</html>