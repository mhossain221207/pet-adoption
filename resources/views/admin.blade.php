<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Control Panel | PetAdopt</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3 { font-family: 'Poppins', sans-serif; }
        .sidebar-link.active { background: #4f46e5; color: white; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-slate-200 hidden lg:flex flex-col sticky top-0 h-screen">
            <div class="p-6 flex items-center gap-2 border-b border-slate-100">
                <div class="bg-indigo-600 p-1.5 rounded-lg text-white">
                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                </div>
                <span class="text-xl font-bold text-slate-800 tracking-tight">AdminPanel</span>
            </div>

            <nav class="flex-1 p-4 space-y-2 mt-4">
                <a href="#" class="sidebar-link active flex items-center gap-3 px-4 py-3 rounded-xl transition font-medium">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard
                </a>
                <a href="#users" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 hover:bg-slate-50 transition font-medium">
                    <i data-lucide="users" class="w-5 h-5"></i> Manage Adopters
                </a>
                <a href="#pets" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 hover:bg-slate-50 transition font-medium">
                    <i data-lucide="dog" class="w-5 h-5"></i> Pet Posts
                </a>
            </nav>

            <div class="p-4 border-t border-slate-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="flex items-center gap-3 px-4 py-3 w-full text-red-500 hover:bg-red-50 rounded-xl transition font-bold">
                        <i data-lucide="log-out" class="w-5 h-5"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8 lg:p-12 overflow-y-auto">
            <header class="flex justify-between items-center mb-10">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">System Overview</h1>
                    <p class="text-slate-500">Welcome back, {{ Auth::user()->name }}.</p>
                </div>
                <button onclick="document.getElementById('addModModal').classList.remove('hidden')" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-indigo-700 transition flex items-center gap-2 shadow-lg shadow-indigo-200">
                    <i data-lucide="user-plus" class="w-5 h-5"></i> Add Moderator
                </button>
            </header>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                    <div class="bg-blue-50 text-blue-600 w-12 h-12 rounded-2xl flex items-center justify-center mb-4">
                        <i data-lucide="users"></i>
                    </div>
                    <p class="text-slate-500 text-sm font-medium">Total Adopters</p>
                    <h3 class="text-3xl font-bold text-slate-900">{{ $totalUsers }}</h3>
                </div>
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                    <div class="bg-purple-50 text-purple-600 w-12 h-12 rounded-2xl flex items-center justify-center mb-4">
                        <i data-lucide="shield-check"></i>
                    </div>
                    <p class="text-slate-500 text-sm font-medium">Moderators</p>
                    <h3 class="text-3xl font-bold text-slate-900">{{ $totalModerators }}</h3>
                </div>
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                    <div class="bg-orange-50 text-orange-600 w-12 h-12 rounded-2xl flex items-center justify-center mb-4">
                        <i data-lucide="heart"></i>
                    </div>
                    <p class="text-slate-500 text-sm font-medium">Pets Listed</p>
                    <h3 class="text-3xl font-bold text-slate-900">{{ $totalPets }}</h3>
                </div>
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                    <div class="bg-green-50 text-green-600 w-12 h-12 rounded-2xl flex items-center justify-center mb-4">
                        <i data-lucide="check-circle"></i>
                    </div>
                    <p class="text-slate-500 text-sm font-medium">Adoptions</p>
                    <h3 class="text-3xl font-bold text-slate-900">{{ $totalAdoptions }}</h3>
                </div>
            </div>

            <!-- Adopter Management Table -->
            <section id="users" class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden mb-12">
                <div class="p-8 border-b border-slate-50 flex justify-between items-center">
                    <h2 class="text-xl font-bold">Adopter Management</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50/50 text-slate-500 text-sm uppercase font-semibold">
                            <tr>
                                <th class="px-8 py-4">User</th>
                                <th class="px-8 py-4">Role</th>
                                <th class="px-8 py-4">Status</th>
                                <th class="px-8 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($users as $user)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="font-bold">{{ $user->name }}</p>
                                            <p class="text-xs text-slate-400">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <span class="px-3 py-1 rounded-lg text-xs font-bold capitalize {{ $user->role == 'moderator' ? 'bg-indigo-50 text-indigo-600' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $user->role == 'moderator' ? 'Moderator' : 'Adopter' }}
                                    </span>
                                </td>
                                <td class="px-8 py-5">
                                    <span class="flex items-center gap-1.5 text-green-600 text-sm font-medium">
                                        <span class="w-2 h-2 bg-green-500 rounded-full"></span> Active
                                    </span>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    @if($user->role == 'moderator')
                                    <form action="{{ route('admin.removeModerator', $user->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-sm">Remove Role</button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Pet Posts Management -->
            <section id="pets" class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-slate-50 flex justify-between items-center">
                    <h2 class="text-xl font-bold">Pet Post Feed</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50/50 text-slate-500 text-sm uppercase font-semibold">
                            <tr>
                                <th class="px-8 py-4">Pet Details</th>
                                <th class="px-8 py-4">Posted By</th>
                                <th class="px-8 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($allPets as $pet)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ $pet->image_path ? asset('storage/' . $pet->image_path) : 'https://via.placeholder.com/100' }}" class="w-12 h-12 rounded-xl object-cover">
                                        <div>
                                            <p class="font-bold text-slate-800">{{ $pet->name }}</p>
                                            <p class="text-xs text-indigo-600 font-medium">{{ $pet->species }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-sm text-slate-600">{{ $pet->user->name ?? 'System' }}</td>
                                <td class="px-8 py-5 text-right">
                                    <form action="{{ route('pets.destroy', $pet->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-50 text-red-500 p-2 rounded-lg hover:bg-red-500 hover:text-white transition">
                                            <i data-lucide="trash-2" class="w-5 h-5"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <!-- Add Moderator Modal -->
    <div id="addModModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden">
            <div class="p-8 border-b border-slate-50 flex justify-between items-center">
                <h3 class="text-2xl font-bold text-slate-900">Assign Moderator</h3>
                <button onclick="document.getElementById('addModModal').classList.add('hidden')" class="text-slate-400"><i data-lucide="x"></i></button>
            </div>
            <form action="{{ route('admin.addModerator') }}" method="POST" class="p-8 space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Search Adopter by Email</label>
                    <input type="email" name="email" required placeholder="user@gmail.com" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-600/20 outline-none">
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-xl font-bold hover:bg-indigo-700 transition">Confirm Assignment</button>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();
        window.onclick = function(event) {
            let modal = document.getElementById('addModModal');
            if (event.target == modal) modal.classList.add('hidden');
        }
    </script>
</body>
</html>
