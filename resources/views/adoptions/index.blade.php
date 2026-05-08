<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl text-gray-900 tracking-tight">My Adoption Requests</h2>
    </x-slot>

    <div class="py-12 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm border border-gray-100 rounded-[2.5rem]">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-8 py-4 text-xs font-black uppercase text-gray-400">Pet</th>
                            <th class="px-8 py-4 text-xs font-black uppercase text-gray-400">Species</th>
                            <th class="px-8 py-4 text-xs font-black uppercase text-gray-400">Date Requested</th>
                            <th class="px-8 py-4 text-xs font-black uppercase text-gray-400">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($myAdoptions as $adoption)
                            <tr>
                                <td class="px-8 py-6 font-bold text-gray-900">{{ $adoption->pet->name }}</td>
                                <td class="px-8 py-6 text-gray-500">{{ $adoption->pet->species }}</td>
                                <td class="px-8 py-6 text-gray-500">{{ $adoption->created_at->format('M d, Y') }}</td>
                                <td class="px-8 py-6">
                                    <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase
                                        {{ $adoption->status === 'approved' ? 'bg-green-100 text-green-600' :
                                           ($adoption->status === 'rejected' ? 'bg-red-100 text-red-600' : 'bg-yellow-100 text-yellow-600') }}">
                                        {{ $adoption->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-8 py-20 text-center text-gray-400 font-medium">
                                    You haven't applied to adopt any pets yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
