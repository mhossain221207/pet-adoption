<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetAdopt | Find Your Forever Friend</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-poppins { font-family: 'Poppins', sans-serif; }
        .hero-gradient { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .filter-btn.active {
            background-color: #e0e7ff; /* indigo-100 */
            color: #4f46e5; /* indigo-600 */
            border-color: transparent;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">

    <!-- Navigation -->
    <nav class="bg-white sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-2">
                    <div class="bg-indigo-600 p-2 rounded-lg text-white">
                        <i data-lucide="paw-print"></i>
                    </div>
                    <span class="text-2xl font-bold tracking-tight text-indigo-600">PetAdopt</span>
                </div>
                <div class="hidden md:flex space-x-8 font-medium">
                    <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Dashboard</a>
                    <a href="#pets" class="hover:text-indigo-600 transition">Browse Pets</a>
                    <a href="#" class="hover:text-indigo-600 transition">How it Works</a>
                    <a href="#" class="hover:text-indigo-600 transition">About</a>
                </div>
                <div class="flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="bg-indigo-600 text-white px-6 py-2.5 rounded-full font-semibold hover:bg-indigo-700 transition shadow-md">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-600 font-medium hover:text-indigo-600 transition">Login</a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-6 py-2.5 rounded-full font-semibold hover:bg-indigo-700 transition shadow-md">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-gradient text-white py-20 lg:py-32 overflow-hidden relative">
        <div class="absolute inset-0 opacity-10">
            <svg class="h-full w-full" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M0 100 C 20 0 50 0 100 100 Z"></path>
            </svg>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-5xl lg:text-7xl font-bold leading-tight mb-6">
                        Find your new <br> <span class="text-indigo-200">best friend</span>
                    </h1>
                    <p class="text-xl text-indigo-100 mb-10 max-w-lg leading-relaxed">
                        Connecting compassionate people with wonderful pets waiting for their forever homes. Every adoption saves a life.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#pets" class="bg-white text-indigo-600 px-8 py-4 rounded-xl font-bold text-lg hover:bg-indigo-50 transition shadow-xl text-center">
                            Adopt a Pet
                        </a>
                        <a href="#" class="border-2 border-white/30 backdrop-blur-sm px-8 py-4 rounded-xl font-bold text-lg hover:bg-white/10 transition text-center text-white">
                            Learn More
                        </a>
                    </div>
                    <div class="mt-12 flex items-center gap-4 text-indigo-100">
                        <div class="flex -space-x-2">
                            <img class="w-10 h-10 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?img=1" alt="User">
                            <img class="w-10 h-10 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?img=2" alt="User">
                            <img class="w-10 h-10 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?img=3" alt="User">
                        </div>
                        <p class="text-sm">Join 2,000+ happy pet parents</p>
                    </div>
                </div>
                <div class="hidden lg:block relative">
                    <img src="https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&q=80&w=800" alt="Happy Pet" class="rounded-3xl shadow-2xl transform rotate-3 hover:rotate-0 transition duration-500">
                    <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-2xl shadow-xl flex items-center gap-3 text-gray-800">
                        <div class="bg-green-100 p-2 rounded-full text-green-600">
                            <i data-lucide="check-circle-2"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm">Life Saver</p>
                            <p class="text-xs text-gray-500">Certified Agency</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Stats Section -->
    <section class="py-12 bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <p class="text-4xl font-bold text-indigo-600">500+</p>
                    <p class="text-gray-500 font-medium">Pets Adopted</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-indigo-600">120</p>
                    <p class="text-gray-500 font-medium">Active Volunteers</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-indigo-600">45</p>
                    <p class="text-gray-500 font-medium">Shelter Partners</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-indigo-600">99%</p>
                    <p class="text-gray-500 font-medium">Success Rate</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Pets -->
    <section id="pets" class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
                <div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-4">Meet Our Residents</h2>
                    <p class="text-gray-600 text-lg max-w-xl">Take a look at some of our furry friends who are currently looking for a loving home and a family to call their own.</p>
                </div>
                <div class="flex gap-2" id="filter-container">
                    <button class="filter-btn px-6 py-2 rounded-full active bg-white border text-gray-600 hover:bg-gray-50 transition" onclick="filterPets('All', this)">All</button>
                    <button class="filter-btn px-6 py-2 rounded-full bg-white border text-gray-600 hover:bg-gray-50 transition" onclick="filterPets('Dog', this)">Dogs</button>
                    <button class="filter-btn px-6 py-2 rounded-full bg-white border text-gray-600 hover:bg-gray-50 transition" onclick="filterPets('Cat', this)">Cats</button>
                </div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8" id="pets-grid">
                @forelse($featuredPets as $pet)
                <div class="pet-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group" data-species="{{ $pet->species }}">
                    <div class="relative h-72 overflow-hidden">
                        <img src="{{ $pet->image_path ? asset('storage/' . $pet->image_path) : 'https://images.unsplash.com/photo-1543466835-00a7907e9de1?auto=format&fit=crop&q=80&w=800' }}"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                             alt="{{ $pet->name }}">
                        <div class="absolute top-4 right-4">
                            <span class="species-badge bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider text-indigo-600 shadow-sm">
                                {{ $pet->species }}
                            </span>
                        </div>
                    </div>
                    <div class="p-8">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">{{ $pet->name }}</h3>
                                <p class="text-gray-500">{{ $pet->breed }}</p>
                            </div>
                            <div class="text-right">
                                <span class="block text-indigo-600 font-bold">{{ $pet->age }} Years</span>
                                <span class="text-xs text-gray-400 font-medium uppercase tracking-tighter">Age</span>
                            </div>
                        </div>
                        <p class="text-gray-600 line-clamp-2 mb-6">
                            {{ $pet->description }}
                        </p>
                        <div class="pt-6 border-t border-gray-100 flex items-center justify-between">
                            <div class="flex items-center gap-2 text-gray-500 text-sm">
                                <i data-lucide="map-pin" class="w-4 h-4"></i>
                                <span>Dhaka, Bangladesh</span>
                            </div>

                            @auth
                                <!-- If logged in, go to the profile (Update the route as needed) -->
                                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-indigo-600 font-bold hover:gap-3 transition-all">
                                    View Profile <i data-lucide="arrow-right" class="w-5 h-5"></i>
                                </a>
                            @else
                                <!-- If not logged in, redirect to login -->
                                <a href="{{ route('login') }}" class="flex items-center gap-2 text-indigo-600 font-bold hover:gap-3 transition-all">
                                    View Profile <i data-lucide="arrow-right" class="w-5 h-5"></i>
                                </a>
                            @endauth

                        </div>
                    </div>
                </div>
                @empty
                <!-- Placeholder if no pets exist yet -->
                <div class="col-span-full py-20 text-center bg-gray-100 rounded-3xl border-2 border-dashed border-gray-200">
                    <i data-lucide="info" class="w-12 h-12 text-gray-400 mx-auto mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-600">No pets available right now</h3>
                    <p class="text-gray-500">Check back later or register to get notified.</p>
                </div>
                @endforelse
            </div>

            <div class="mt-16 text-center">
                <button onclick="filterPets('All', document.querySelector('.filter-btn'))" class="inline-flex items-center gap-2 bg-gray-900 text-white px-10 py-4 rounded-2xl font-bold hover:bg-gray-800 transition shadow-lg">
                    See All Animals <i data-lucide="plus-circle" class="w-5 h-5"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- How it Works -->
    <section class="py-24 bg-indigo-900 text-white overflow-hidden relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4">Simple 3-Step Adoption</h2>
                <p class="text-indigo-200 text-lg">Bringing home a new family member has never been easier.</p>
            </div>
            <div class="grid md:grid-cols-3 gap-12">
                <div class="relative text-center">
                    <div class="w-20 h-20 bg-indigo-500/30 rounded-3xl flex items-center justify-center mx-auto mb-6 backdrop-blur-xl border border-indigo-400/30">
                        <i data-lucide="search" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">1. Find Your Match</h3>
                    <p class="text-indigo-200">Browse our gallery of pets and use filters to find the one that fits your lifestyle perfectly.</p>
                </div>
                <div class="relative text-center">
                    <div class="w-20 h-20 bg-indigo-500/30 rounded-3xl flex items-center justify-center mx-auto mb-6 backdrop-blur-xl border border-indigo-400/30">
                        <i data-lucide="message-circle" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">2. Get to Know Them</h3>
                    <p class="text-indigo-200">Contact the moderator, ask questions, and arrange a meeting to see if the chemistry is right.</p>
                </div>
                <div class="relative text-center">
                    <div class="w-20 h-20 bg-indigo-500/30 rounded-3xl flex items-center justify-center mx-auto mb-6 backdrop-blur-xl border border-indigo-400/30">
                        <i data-lucide="home" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">3. Take Them Home</h3>
                    <p class="text-indigo-200">Complete the simple paperwork and welcome your new best friend to their forever home.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white pt-20 pb-10 border-t">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                <div class="col-span-1 lg:col-span-1">
                    <div class="flex items-center gap-2 mb-6">
                        <div class="bg-indigo-600 p-2 rounded-lg text-white">
                            <i data-lucide="paw-print"></i>
                        </div>
                        <span class="text-2xl font-bold tracking-tight text-indigo-600">PetAdopt</span>
                    </div>
                    <p class="text-gray-500 leading-relaxed">
                        A modern platform dedicated to animal welfare and helping pets find the love they deserve.
                    </p>
                    <div class="flex gap-4 mt-8">
                        <a href="#" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:bg-indigo-600 hover:text-white transition"><i data-lucide="facebook" class="w-5 h-5"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:bg-indigo-600 hover:text-white transition"><i data-lucide="twitter" class="w-5 h-5"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:bg-indigo-600 hover:text-white transition"><i data-lucide="instagram" class="w-5 h-5"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-6">Quick Links</h4>
                    <ul class="space-y-4 text-gray-500">
                        <li><a href="#" class="hover:text-indigo-600 transition">Search Pets</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Adoption Process</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Volunteer</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Success Stories</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-6">Support</h4>
                    <ul class="space-y-4 text-gray-500">
                        <li><a href="#" class="hover:text-indigo-600 transition">Contact Us</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">FAQs</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-6">Newsletter</h4>
                    <p class="text-gray-500 mb-6 text-sm">Stay updated with our newest arrivals and adoption events.</p>
                    <div class="flex flex-col gap-3">
                        <input type="email" placeholder="Enter your email" class="bg-gray-50 border border-gray-200 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-600/20 focus:border-indigo-600 transition">
                        <button class="bg-indigo-600 text-white px-4 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-md">Subscribe</button>
                    </div>
                </div>
            </div>
            <div class="pt-8 border-t border-gray-100 text-center text-gray-400 text-sm font-medium">
                <p>&copy; 2026 PetAdopt Platform. Built with Love for Animals.</p>
            </div>
        </div>
    </footer>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        /**
         * Filter Pets Logic
         * @param {string} species - The species to filter by (e.g., 'Dog', 'Cat', 'All')
         * @param {HTMLElement} btn - The button element that was clicked
         */
        function filterPets(species, btn) {
            const cards = document.querySelectorAll('.pet-card');
            const buttons = document.querySelectorAll('.filter-btn');

            // 1. Update active button styling
            buttons.forEach(b => {
                b.classList.remove('active', 'bg-indigo-100', 'text-indigo-600');
                b.classList.add('bg-white', 'text-gray-600', 'border');
            });

            if(btn) {
                btn.classList.add('active', 'bg-indigo-100', 'text-indigo-600');
                btn.classList.remove('bg-white', 'text-gray-600', 'border');
            }

            // 2. Filter logic
            cards.forEach(card => {
                const cardSpecies = card.getAttribute('data-species').toLowerCase();
                const targetSpecies = species.toLowerCase();

                if (targetSpecies === 'all' || cardSpecies === targetSpecies) {
                    card.style.display = 'block';
                    card.classList.add('animate-fade-in');
                } else {
                    card.style.display = 'none';
                }
            });

            // 3. Scroll to grid if called from "See All" button
            if (species === 'All' && !btn.parentElement.id) {
                document.getElementById('pets').scrollIntoView({ behavior: 'smooth' });
            }
        }
    </script>
</body>
</html>
