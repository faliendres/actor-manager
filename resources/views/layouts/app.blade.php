<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Actor Submissions') - Laravel App</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom styles -->
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
<!-- Navigation -->
<nav class="bg-white shadow-sm border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <h2 class="text-xl font-semibold text-gray-900">
                    Actor Manager
                </h2>
            </div>
            <div class="flex items-center space-x-4">
                <a
                    href="{{ route('actors.create') }}"
                    class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium {{ request()->routeIs('actors.create') ? 'text-blue-600 border-b-2 border-blue-600' : '' }}"
                >
                    Submit Actor
                </a>
                <a
                    href="{{ route('actors.index') }}"
                    class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium {{ request()->routeIs('actors.index') ? 'text-blue-600 border-b-2 border-blue-600' : '' }}"
                >
                    View Submissions
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @yield('content')
    </div>
</main>

<!-- Footer -->
<footer class="bg-white border-t mt-auto">
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <p class="text-center text-gray-500 text-sm">
            Laravel Actor Manager &copy; {{ date('Y') }}
        </p>
    </div>
</footer>
</body>
</html>
