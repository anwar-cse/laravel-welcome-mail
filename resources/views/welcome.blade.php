<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md text-center">

        <h1 class="text-3xl font-bold text-indigo-600 mb-4">
            {{ config('app.name', 'Laravel') }}
        </h1>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @auth
            <p class="text-lg mb-4">
                Welcome, <strong>{{ auth()->user()->name }}</strong> 👋
            </p>

            <p class="text-gray-600 mb-6">
                Your account is ready.
                A welcome email has been sent to your inbox.
            </p>

            <a href="{{ route('dashboard') }}"
               class="inline-block bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
                Go to Dashboard
            </a>

            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button class="text-red-600 hover:underline">
                    Logout
                </button>
            </form>

        @else
            <p class="text-gray-600 mb-6">
                Please login or register to continue.
            </p>

            <div class="flex justify-center gap-4">
                <a href="{{ route('login') }}"
                   class="bg-indigo-600 text-white px-5 py-2 rounded hover:bg-indigo-700">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700">
                    Register
                </a>
            </div>
        @endauth

    </div>

</body>
</html>
