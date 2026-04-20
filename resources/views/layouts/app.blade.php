<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My App')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <x-navbar />

    <!-- Content -->
    <main class="container mx-auto mt-6 p-4">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('components.footer')

</body>
</html>