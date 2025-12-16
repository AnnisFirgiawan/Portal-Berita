<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen User') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <h3 class="text-gray-500 text-sm">Total Users</h3>
                    <p class="text-3xl font-bold text-blue-600">{{ $users->total() }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <h3 class="text-gray-500 text-sm">Admin</h3>
                    <p class="text-3xl font-bold text-purple-600">
                        {{ \App\Models\User::whereHas('roles', function($q) { $q->where('role_name', 'Admin'); })->count() }}
                    </p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <h3 class="text-gray-500 text-sm">Editor</h3>
                    <p class="text-3xl font-bold text-green-600">
                        {{ \App\Models\User::whereHas('roles', function($q) { $q->where('role_name', 'Editor'); })->count() }}
                    </p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Actions -->
                    <div class="flex justify-between items-center mb-6">
                        <div class="flex space-x-2">
                            <a href="{{ route('users.create') }}" 
                                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                Tambah User
                            </a>
                            <a href="{{ route('users.export') }}" 
                                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                                Export Excel
                            </a>
                        </div>
                    </div>

                    <!-- Filter -->
                    <form method="GET" action="{{ route('users.index') }}" class="mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <input type="text" name="search" placeholder="Cari nama atau email..." 
                                value="{{ request('search') }}" 
                                class="border rounded px-4 py-2">
                            
                            <select name="role" class="border rounded px-4 py-2">
                                <option value="">Semua Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->role_name }}" {{ request('role') == $role->role_name ? 'selected' : '' }}>
                                        {{ $role->role_name }}
                                    </option>
                                @endforeach
                            </select>
                            
                            <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                                Filter
                            </button>
                        </div>
                    </form>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Verified</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($users as $user)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    <div class="h-10 w-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">
                                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ $user->email }}</td>
                                        <td class="px-6 py-4">
                                            @foreach($user->roles as $role)
                                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs mr-1">
                                                    {{ $role->role_name }}
                                                </span>
                                            @endforeach
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($user->email_verified_at)
                                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">
                                                    Verified
                                                </span>
                                            @else
                                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">
                                                    Not Verified
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('users.edit', $user) }}" 
                                                    class="text-blue-600 hover:underline text-sm">Edit</a>
                                                
                                                @if($user->id != Auth::id())
                                                    <form method="POST" action="{{ route('users.destroy', $user) }}" 
                                                        onsubmit="return confirm('Yakin ingin menghapus user ini?')" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:underline text-sm">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-gray-400 text-sm">Current User</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                            Tidak ada data user
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>