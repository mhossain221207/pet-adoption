<x-app-layout>
    <!-- Custom Header -->
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-black text-3xl text-gray-900 tracking-tight leading-tight">
                        {{ Auth::user()->role === 'moderator' ? 'Control Center' : 'Pet Discovery' }}
                    </h2>
                    <span class="px-2 py-0.5 rounded-md bg-indigo-600 text-white text-[10px] font-bold uppercase tracking-tighter">
                        {{ Auth::user()->role }}
                    </span>
                </div>
                <p class="text-sm font-medium text-gray-500 mt-1 uppercase tracking-widest">
                    {{ Auth::user()->role === 'moderator' ? 'Administrative Access' : 'Find Your Perfect Companion' }}
                </p>
            </div>
            <div class="flex items-center gap-3">
                <div class="flex flex-col items-end mr-2">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-tighter">CURRENT SESSION</span>
                    <span class="text-sm font-black text-indigo-600 italic">Logged in as {{ Auth::user()->role }}</span>
                </div>
                <div class="h-12 w-12 rounded-2xl bg-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-200 border-2 border-white text-white font-black text-lg">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </div>
        </div>
    </x-slot>

    <div x-data="{ showAddModal: false }" class="py-12 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Welcome Banner -->
            <div class="relative mb-12 p-10 rounded-[2.5rem] bg-indigo-600 overflow-hidden shadow-2xl shadow-indigo-100">
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6 text-center md:text-left">
                    <div>
                        <h3 class="text-4xl font-black text-white leading-tight">Good day, {{ Auth::user()->name }}!</h3>
                        <p class="text-indigo-100 text-lg mt-2 font-medium opacity-90">
                            {{ Auth::user()->role === 'moderator' ? 'The system is ready for your management.' : 'There are new furry friends waiting for a home today.' }}
                        </p>
                    </div>
                    @if(Auth::user()->role === 'moderator')
                        <button @click="showAddModal = true" class="group bg-white text-indigo-600 px-8 py-4 rounded-2xl font-black text-lg hover:bg-gray-50 transition-all duration-300 shadow-xl flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                            Add New Listing
                        </button>
                    @endif
                </div>
            </div>

            <!-- Header for Listings -->
            <div class="flex items-center justify-between mb-8 px-2">
                <div class="flex items-center gap-3">
                    <div class="h-8 w-2 bg-indigo-600 rounded-full"></div>
                    <h4 class="text-2xl font-black text-gray-800 tracking-widest uppercase text-sm">Active Listings</h4>
                </div>
            </div>

            <!-- THE PET GRID -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse($pets as $pet)
                    <div class="group bg-white rounded-[2.5rem] overflow-hidden shadow-sm border border-gray-100 hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                        <div class="relative h-72 overflow-hidden bg-gray-100">
                            <!-- Image fix: Uses asset('storage/...') -->
                            <img src="{{ $pet->image_path ? asset('storage/' . $pet->image_path) : 'https://images.unsplash.com/photo-1543466835-00a7907e9de1?auto=format&fit=crop&q=80&w=800' }}"
                                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                 alt="{{ $pet->name }}">

                            <div class="absolute top-6 left-6 flex flex-col gap-2">
                                <span class="bg-white/95 px-4 py-1.5 rounded-2xl text-[11px] font-black uppercase text-indigo-600 shadow-sm">
                                    {{ $pet->species }}
                                </span>
                                @if($pet->health_condition)
                                <span class="bg-red-500 px-4 py-1.5 rounded-2xl text-[11px] font-black uppercase text-white shadow-sm">
                                    {{ $pet->health_condition }}
                                </span>
                                @endif
                            </div>

                            @if(Auth::user()->role === 'moderator')
                                <div class="absolute top-6 right-6">
                                    <form action="{{ route('pets.destroy', $pet) }}" method="POST" onsubmit="return confirm('Delete this listing?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-white/95 p-3 rounded-2xl text-red-600 shadow-sm hover:bg-red-600 hover:text-white transition-all duration-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>

                        <div class="p-8">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="text-2xl font-black text-gray-900 tracking-tight">{{ $pet->name }}</h4>
                                <div class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-xl text-xs font-black uppercase">
                                    {{ $pet->age }}
                                </div>
                            </div>

                            <p class="text-gray-500 font-medium leading-relaxed mb-8 h-12 overflow-hidden">
                                {{ Str::limit($pet->description, 75) }}
                            </p>

                            <div class="pt-6 border-t border-gray-50 flex items-center justify-between">
                                <div class="flex items-center gap-2 text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                    <span class="text-[10px] font-bold uppercase tracking-widest">Dhaka, BD</span>
                                </div>

                                @if(Auth::user()->role === 'adopter')
                                    <form action="{{ route('adopt.pet', $pet->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-gray-900 transition-all duration-300 shadow-lg shadow-indigo-100">
                                            Adopt
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-32 text-center bg-gray-50 rounded-[3rem] border-2 border-dashed border-gray-200">
                        <h4 class="text-3xl font-black text-gray-800 tracking-tight">Our sanctuary is quiet...</h4>
                        <p class="text-gray-400 text-lg mt-2 max-w-md mx-auto font-medium">All our friends are currently resting or have found their forever homes.</p>
                    </div>
                @endforelse
            </div>

            <!-- MODERATOR: ADD PET MODAL -->
            @if(Auth::user()->role === 'moderator')
                <div x-show="showAddModal"
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
                     x-cloak>

                    <div class="bg-white w-full max-w-2xl rounded-[3rem] shadow-2xl overflow-hidden" @click.away="showAddModal = false">
                        <div class="p-10">
                            <div class="flex justify-between items-center mb-8">
                                <h3 class="text-3xl font-black text-gray-900">Add New Pet</h3>
                                <button @click="showAddModal = false" class="text-gray-400 hover:text-gray-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                </button>
                            </div>

                            <form action="{{ route('pets.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Pet Name</label>
                                        <input type="text" name="name" required class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-indigo-600 font-bold text-gray-900">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Species</label>
                                        <input type="text" name="species" required placeholder="e.g. Dog, Cat" class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-indigo-600 font-bold text-gray-900">
                                    </div>
                                    <div>
                                        <!-- Changed to type="text" to support "1.5 years" or "2 months" -->
                                        <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Age (e.g. 1.5 Years)</label>
                                        <input type="text" name="age" required placeholder="1.5 Years" class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-indigo-600 font-bold text-gray-900">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Health Condition</label>
                                        <input type="text" name="health_condition" placeholder="e.g. Healthy, Vaccinated" class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-indigo-600 font-bold text-gray-900">
                                    </div>
                                    <div class="col-span-full">
                                        <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Pet Image</label>
                                        <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Description</label>
                                    <textarea name="description" rows="3" required class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-indigo-600 font-bold text-gray-900"></textarea>
                                </div>

                                <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-2xl font-black uppercase tracking-widest hover:bg-gray-900 transition-all shadow-xl shadow-indigo-100">
                                    Publish Listing
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            @if(Auth::user()->role === 'adopter')
                <div class="mt-20 p-10 bg-gray-50 rounded-[2.5rem] border border-gray-100 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="flex items-center gap-5 text-left">
                        <div class="p-4 bg-white rounded-2xl shadow-sm border border-gray-100 text-indigo-600">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-gray-900 text-2xl font-black tracking-tight">Save your favorites?</h4>
                            <p class="text-gray-500 font-medium">Keep track of the pets you want to visit later.</p>
                        </div>
                    </div>
                    <button class="w-full md:w-auto px-10 py-4 bg-white text-gray-900 border border-gray-200 rounded-2xl font-black uppercase tracking-widest text-xs hover:bg-indigo-600 hover:text-white transition shadow-sm">
                        View Shortlist
                    </button>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
