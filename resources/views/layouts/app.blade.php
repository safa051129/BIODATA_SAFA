<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portfolio') - Safa Novitasari</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #808181 0%, #764ba2 100%);
        }
        .gradient-text {
            background: linear-gradient(135deg, #595a5e 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hover-scale:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg fixed w-full z-50 top-0">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <a href="/" class="text-2xl font-bold gradient-text">Portfolio</a>
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-purple-600 transition">Home</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-purple-600 transition">About</a>
                    <a href="{{ route('skills') }}" class="text-gray-700 hover:text-purple-600 transition">Skills</a>
                    <a href="{{ route('experiences') }}" class="text-gray-700 hover:text-purple-600 transition">Experience</a>
                    <a href="{{ route('projects') }}" class="text-gray-700 hover:text-purple-600 transition">Projects</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-purple-600 transition">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="pt-20">
        @yield('content')
    </main>

    <footer class="bg-gray-900 text-white py-8 mt-16 text-center">
        <p>&copy; 2024 Safa Novitasari. All rights reserved.</p>
    </footer>
</body>
</html>