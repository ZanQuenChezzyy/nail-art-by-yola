<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsultasi SI-Nail Art</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen flex flex-col font-sans antialiased text-gray-700 bg-pink-50/50 relative overflow-x-hidden">
    <!-- Decorative background elements -->
    <div class="fixed top-[-10%] left-[-10%] w-96 h-96 bg-pink-300/40 rounded-full mix-blend-multiply filter blur-3xl opacity-70 z-[-1] animate-blob"></div>
    <div class="fixed top-[20%] right-[-10%] w-80 h-80 bg-purple-300/40 rounded-full mix-blend-multiply filter blur-3xl opacity-70 z-[-1] animate-blob animation-delay-2000"></div>
    <div class="fixed bottom-[-10%] left-[20%] w-96 h-96 bg-pink-400/30 rounded-full mix-blend-multiply filter blur-3xl opacity-50 z-[-1] animate-blob animation-delay-4000"></div>

    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md border-b border-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <span class="text-3xl font-extrabold text-pink-600 tracking-tight drop-shadow-sm">Nail Art <span class="text-pink-400 font-light">By Yola</span></span>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="/admin" class="bg-white text-pink-600 border border-gray-200 font-semibold px-6 py-2.5 rounded-full shadow-sm hover:shadow hover:bg-gray-50 transition-all duration-200">Login Admin</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-12 flex-grow">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Include the Livewire Component -->
            <livewire:design-consultation />
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-auto py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-pink-500/80 font-medium">
            &copy; {{ date('Y') }} SI-Nail. Hak cipta dilindungi.
        </div>
    </footer>

    @livewireScripts
</body>
</html>
