<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth</title>
    @vite(['resources/css/app.css', 'resources/js/LR.js'])
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center overflow-hidden bg-cover bg-center"
        style="background-image: url('{{ asset('pagebg.jpg') }}');">

<div id="auth-wrapper"
     class="relative w-[900px] h-[520px] bg-white rounded-xl shadow-xl overflow-hidden">
     
     

    <!-- FORMS -->
    <div id="forms"
         class="absolute inset-0 flex transition-transform duration-700 ease-in-out">

        <!-- LOGIN -->
        <div class="w-1/2 p-10 flex flex-col justify-center items-center">
            <img src="{{ asset('logo.png') }}" alt="Logo" class="w-40 h-auto mb-4">
            <h2 class="text-2xl font-semibold mb-6">Login</h2>
            <form method="POST" action="{{ route('log') }}" class="space-y-4">
                @csrf

                <div class="relative">
                    <i class="fas fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input
                        name="email"
                        type="email"
                        required
                        autocomplete="email"
                        placeholder="Email"
                        class="w-80 pl-10 py-2 rounded border border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-500 outline-none"
                    >
                </div>

                <div class="relative">
                    <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="Password"
                        class="w-80 pl-10 py-2 rounded border border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-500 outline-none"
                    >
                </div>

                <button
                    type="submit"
                    class="w-80 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded transition"
                >
                    Login
                </button>
            </form>


            <div class="mt-4 flex gap-4 p-4 w-full justify-center">
                <a href="{{ url('/auth/github') }}"
                class="w-12 h-12 flex items-center justify-center border rounded-full hover:bg-slate-100 transition">
                    <i class="fa-brands fa-github text-xl"></i>
                </a>

                <a href="{{ url('/auth/google') }}"
                class="w-12 h-12 flex items-center justify-center border rounded-full hover:bg-slate-100 transition">
                    <i class="fa-brands fa-google text-xl"></i>
                </a>

                <a href="{{ url('/auth/facebook') }}"
                class="w-12 h-12 flex items-center justify-center border rounded-full hover:bg-slate-100 transition">
                    <i class="fa-brands fa-facebook text-xl text-blue-600"></i>
                </a>
            </div>
        </div>

        <!-- REGISTER -->
        <div class="w-1/2 p-10 flex flex-col justify-center items-center">
            <img src="{{ asset('logo.png') }}" alt="Logo" class="w-40 h-auto mb-4">
            <h2 class="text-2xl font-semibold mb-6">Register</h2>
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div class="relative">
                    <i class="fa-solid fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input
                        name="name"
                        type="text"
                        required
                        autocomplete="name"
                        placeholder="Name"
                        class="w-80 pl-10 py-2 rounded border border-slate-300 focus:border-green-600 focus:ring-2 focus:ring-green-500 outline-none"
                    >
                </div>

                <div class="relative">
                    <i class="fa-solid fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input
                        name="email"
                        type="email"
                        required
                        autocomplete="email"
                        placeholder="Email"
                        class="w-full pl-10 py-2 rounded border border-slate-300 focus:border-green-600 focus:ring-2 focus:ring-green-500 outline-none"
                    >
                </div>

                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input
                        name="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Password"
                        class="w-full pl-10 py-2 rounded border border-slate-300 focus:border-green-600 focus:ring-2 focus:ring-green-500 outline-none"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded transition"
                >
                    Register
                </button>
            </form>



            <div class="mt-4 flex gap-4 p-4 w-full justify-center">
                <a href="{{ url('/auth/github') }}"
                class="w-12 h-12 flex items-center justify-center border rounded-full hover:bg-slate-100 transition">
                    <i class="fa-brands fa-github text-xl"></i>
                </a>

                <a href="{{ url('/auth/google') }}"
                class="w-12 h-12 flex items-center justify-center border rounded-full hover:bg-slate-100 transition">
                    <i class="fa-brands fa-google text-xl"></i>
                </a>

                <a href="{{ url('/auth/facebook') }}"
                class="w-12 h-12 flex items-center justify-center border rounded-full hover:bg-slate-100 transition">
                    <i class="fa-brands fa-facebook text-xl text-blue-600"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- OVERLAY -->
    <div id="overlay"
        class="absolute inset-y-0 right-0 w-1/2 text-white transition-transform duration-800 ease-in-out bg-cover bg-center"
        style="background-image: url('{{ asset('overlay.jpg') }}');">

        <div class="h-full flex flex-col items-center justify-center text-center p-10">
            <h2 id="overlay-title" class="text-2xl font-bold mb-4">
                No account?
            </h2>
            <p id="overlay-text" class="mb-6">
                Register and get started
            </p>
            <button id="toggle"
                    class="border border-white px-6 py-2 rounded">
                Register
            </button>
        </div>
    </div>
</div>

</body>
</html>
