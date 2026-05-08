<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Login</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,900&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div class="min-h-screen flex items-center justify-center bg-cover bg-center bg-no-repeat relative"
         style="background-image: url('https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&q=80&w=1920');">

        <!-- Dark Overlay to make the form pop -->
        <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-[2px]"></div>

        <!-- Card Container - Increased max-width from md to xl for a desktop-friendly feel -->
        <div class="relative w-full sm:max-w-xl mx-4 px-8 py-12 bg-white/95 shadow-2xl overflow-hidden sm:rounded-[2.5rem] border border-white/20 backdrop-blur-md">

            <!-- Close/Home Button -->
            <a href="/" class="absolute top-8 right-8 text-gray-400 hover:text-gray-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </a>

            <!-- Logo/Icon - Internal to the card only -->
            <div class="flex justify-center mb-6">
                <div class="bg-indigo-600 p-4 rounded-3xl text-white shadow-xl rotate-3 hover:rotate-0 transition-transform duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10 5.172a2 2 0 0 0-4 0v1.442a2 2 0 0 1-1.045 1.748l-1.39.795a2 2 0 0 0-1.065 1.763v6.164a2 2 0 0 0 1.065 1.763l1.39.795A2 2 0 0 1 6 21.386v1.442a2 2 0 0 0 4 0v-1.442a2 2 0 0 1 1.045-1.748l1.39-.795a2 2 0 0 0 1.065-1.763v-6.164a2 2 0 0 0-1.065-1.763l-1.39-.795A2 2 0 0 1 10 6.614V5.172Z"/><path d="M14 5.172a2 2 0 0 1 4 0v1.442a2 2 0 0 0 1.045 1.748l1.39.795a2 2 0 0 1 1.065 1.763v6.164a2 2 0 0 1-1.065 1.763l-1.39.795A2 2 0 0 0 18 21.386v1.442a2 2 0 0 1-4 0v-1.442a2 2 0 0 0-1.045-1.748l-1.39-.795a2 2 0 0 1-1.065-1.763v-6.164a2 2 0 0 1 1.065-1.763l1.39-.795A2 2 0 0 0 14 6.614V5.172Z"/></svg>
                </div>
            </div>

            <h2 class="text-center text-4xl font-black text-gray-900 mb-2 tracking-tight">Welcome Back</h2>
            <p class="text-center text-gray-500 mb-10 font-medium text-lg">Find your furry soulmate today.</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="space-y-3">
                    <label class="text-sm font-bold text-gray-700 ml-1">Email Address</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        </span>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus
                               class="w-full pl-12 pr-4 py-4 rounded-2xl border border-gray-200 focus:ring-4 focus:ring-indigo-600/10 focus:border-indigo-600 outline-none transition-all bg-gray-50/50 text-lg"
                               placeholder="name@example.com">
                    </div>
                    @if ($errors->get('email'))
                        <ul class="text-sm text-red-600 space-y-1 mt-2">
                            @foreach ((array) $errors->get('email') as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <!-- Password -->
                <div class="mt-8 space-y-3">
                    <div class="flex justify-between items-center ml-1">
                        <label class="text-sm font-bold text-gray-700">Password</label>
                        @if (Route::has('password.request'))
                            <a class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition uppercase tracking-wider" href="{{ route('password.request') }}">Forgot Password?</a>
                        @endif
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        </span>
                        <input id="password" type="password" name="password" required
                               class="w-full pl-12 pr-4 py-4 rounded-2xl border border-gray-200 focus:ring-4 focus:ring-indigo-600/10 focus:border-indigo-600 outline-none transition-all bg-gray-50/50 text-lg"
                               placeholder="••••••••">
                    </div>
                    @if ($errors->get('password'))
                        <ul class="text-sm text-red-600 space-y-1 mt-2">
                            @foreach ((array) $errors->get('password') as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <!-- Remember Me -->
                <div class="flex items-center mt-6 ml-1">
                    <input id="remember_me" type="checkbox" class="w-5 h-5 rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                    <label for="remember_me" class="ml-3 text-base text-gray-600 font-medium">Remember this device</label>
                </div>

                <div class="mt-10">
                    <button type="submit" class="w-full bg-gray-900 text-white font-black py-5 rounded-2xl hover:bg-indigo-600 shadow-xl shadow-gray-200 transition-all duration-300 active:scale-[0.97] text-lg uppercase tracking-widest">
                        Sign Into Account
                    </button>
                </div>
            </form>

            <div class="mt-10 pt-8 border-t border-gray-100">
                <p class="text-center text-gray-600 font-medium text-lg">
                    New here? <a href="{{ route('register') }}" class="text-indigo-600 font-black hover:underline underline-offset-8">Create an account</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
