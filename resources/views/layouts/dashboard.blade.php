<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - Customer Management')</title>
    @vite(['resources/css/app.css', 'resources/css/dashboard.css', 'resources/js/app.js', 'resources/js/customers.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gray-900 text-gray-100 antialiased">
    <!-- Main Container -->
    <div class="min-h-screen bg-gray-900">
        <main class="overflow-y-auto p-4 md:p-8 bg-gray-900">
            @yield('content')
        </main>
    </div>

    <!-- Modal Components -->
    <x-customer-form-modal />
    <x-delete-confirm-modal />

</body>

</html>
