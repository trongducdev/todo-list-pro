<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">

    <!-- Header -->
    {{-- <header class="absolute top-0 left-0 w-full">
        <div class="flex items-center justify-between px-6 py-5 mx-auto max-w-7xl">

            <h1 class="text-2xl font-bold text-blue-600">
                📝 Todo List Pro
            </h1>

            @if (Route::has('login'))
                <div class="flex items-center gap-3">

                    @auth
                        <a href="{{ route('tasks.index') }}"
                            class="px-5 py-2 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-5 py-2 font-medium text-blue-600 transition border border-blue-600 rounded-lg hover:bg-blue-50">
                            Đăng nhập
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="px-5 py-2 font-medium text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                                Đăng ký
                            </a>
                        @endif
                    @endauth

                </div>
            @endif

        </div>
    </header> --}}

    <!-- Hero -->
    <main class="flex items-center justify-center min-h-screen px-6">

        <div class="max-w-4xl text-center">

            <div class="inline-flex items-center justify-center w-24 h-24 mb-8 text-5xl bg-white shadow-lg rounded-3xl">
                📋
            </div>

            <h2 class="mb-6 text-5xl font-extrabold leading-tight text-gray-800">
                <span class="text-blue-600">
                    Hệ thống quản lý Task
                </span>
            </h2>

            <p class="mb-10 text-lg leading-relaxed text-gray-600">
                Ứng dụng quản lý công việc giúp bạn theo dõi, sắp xếp
                và hoàn thành task một cách hiệu quả hơn.
                <br>
                Đăng ký tài khoản hoặc đăng nhập để bắt đầu sử dụng ngay hôm nay.
                <br><br>

                <span
                    class="inline-block px-4 py-3 text-sm text-yellow-800 bg-yellow-100 border border-yellow-300 rounded-xl">
                    Hoặc sử dụng tài khoản mặc định:
                    <br>
                    <strong>Email:</strong> admin@example.com
                    <br>
                    <strong>Password:</strong> admin123
                </span>
            </p>


            <div class="max-w-xl p-8 mx-auto mt-14 rounded-3xl">

                <h3 class="mb-6 text-2xl font-bold text-center text-gray-800">
                    Đăng nhập hệ thống
                </h3>

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label class="block mb-2 text-sm font-semibold text-left text-gray-700">
                            Email
                        </label>

                        <input type="email" name="email" required autofocus
                            class="w-full px-4 py-3 transition border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Nhập email">
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block mb-2 text-sm font-semibold text-left text-gray-700">
                            Mật khẩu
                        </label>

                        <input type="password" name="password" required
                            class="w-full px-4 py-3 transition border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Nhập mật khẩu">
                    </div>

                    <!-- Remember -->
                    <label class="flex items-center gap-2 text-sm text-gray-600">
                        <input type="checkbox" name="remember"
                            class="text-blue-600 border-gray-300 rounded shadow-sm focus:ring-blue-500">

                        Ghi nhớ đăng nhập
                    </label>

                    <!-- Button -->
                    <button type="submit"
                        class="w-full py-3 font-semibold text-white transition bg-blue-600 rounded-xl hover:bg-blue-700">
                        🔐 Đăng nhập
                    </button>

                </form>

                <div class="mt-6 text-sm text-center text-gray-500">
                    Chưa có tài khoản?

                    <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:underline">
                        Đăng ký ngay
                    </a>
                </div>

            </div>

        </div>

    </main>

</body>

</html>
