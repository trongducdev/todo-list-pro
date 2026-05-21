<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List Pro</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
</head>

<body class="min-h-screen bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-200 shadow-sm">

        <div class="px-4 mx-auto max-w-screen-2xl sm:px-6 lg:px-8">

            <div class="flex items-center justify-between h-16">

                <!-- Logo -->
                <a href="{{ route('tasks.index') }}" class="text-2xl font-bold text-blue-600">
                    📝 Hệ thống quản lý Task
                </a>

                <!-- Menu -->
                <div class="flex items-center gap-3">

                    <div class="flex items-center gap-2 ml-4">

                        <span class="text-sm text-gray-600">
                            Xin chào, {{ Auth::user()->name }}
                        </span>

                        <a href="{{ route('profile.edit') }}"
                            class="px-3 py-2 text-sm text-gray-700 transition border rounded-lg hover:bg-gray-100">
                            Profile
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                class="px-3 py-2 text-sm text-white transition bg-red-500 rounded-lg hover:bg-red-600">
                                Logout
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        </div>

    </nav>

    <!-- Content -->
    <main class="px-4 py-10 mx-auto max-w-screen-2xl sm:px-6 lg:px-8">

        @yield('content')

    </main>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-bottom-right",
            "timeOut": "2500"
        }
    </script>
    @stack('scripts')

</body>

</html>
