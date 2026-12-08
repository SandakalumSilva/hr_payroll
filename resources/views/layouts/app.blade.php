<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>HR & Payroll Management</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#2563EB",
                        sidebar: "#00008B",
                    },
                },
            },
        };
    </script>

    @vite('resources/css/dashboard.css')
    @yield('style')

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet">

    <style>

    </style>
</head>

<body class="bg-slate-50">
    <div class="min-h-screen flex">
        @include('layouts.sidebar')

        <!-- MOBILE OVERLAY -->
        <div id="overlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"></div>

        <!-- MAIN CONTENT -->
        <div class="flex-1 min-w-0 flex flex-col min-h-screen">
            @include('layouts.header')

            <main class="flex-1 p-5 lg:p-8">
                @yield('content')
            </main>

            @include('layouts.footer')
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <!-- Notyf -->
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <!-- NProgress -->
    <script src="https://unpkg.com/nprogress@0.2.0/nprogress.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
    <script>
        var notyf = new Notyf({
            duration: 5000
        });
    </script>
    @vite('resources/js/dashboard.js')
    @yield('script')

    <script></script>
</body>

</html>
