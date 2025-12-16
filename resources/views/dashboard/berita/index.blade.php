<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Berita') }}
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
                    <h3 class="text-gray-500 text-sm">Total Berita</h3>
                    {{-- <p class="text-3xl font-bold text-blue-600">{{ $beritas->total() }}</p> --}}
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <h3 class="text-gray-500 text-sm">Menunggu Validasi</h3>
                    <p class="text-3xl font-bold text-yellow-600">
                        {{ \App\Models\Berita::pending()->count() }}
                    </p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <h3 class="text-gray-500 text-sm">Terpublikasi</h3>
                    <p class="text-3xl font-bold text-green-600">
                        {{ \App\Models\Berita::published()->count() }}
                    </p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Actions -->
                    <div class="flex justify-between items-center mb-6">
                        <div class="flex space-x-2">
                            <a href="{{ route('beritas.create') }}" 
                                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                Tambah Berita
                            </a>
                            <a href="{{ route('beritas.export') }}" 
                                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                                Export Excel
                            </a>
                        </div>
                    </div>

                    <!-- Filter -->
                    <form method="GET" action="{{ route('beritas.index') }}" class="mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <input type="text" name="judul" placeholder="Cari judul..." 
                                value="{{ request('judul') }}" 
                                class="border rounded px-4 py-2">
                            
                            <select name="kategori" class="border rounded px-4 py-2">
                                <option value="">Semua Kategori</option>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>
                                        {{ $kat }}
                                    </option>
                                @endforeach
                            </select>
                            
                            <input type="date" name="tanggal" value="{{ request('tanggal') }}" 
                                class="border rounded px-4 py-2">
                            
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
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Penulis</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Views</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($beritas as $berita)
                                    <tr>
                                        <td class="px-6 py-4">{{ Str::limit($berita->judul_berita, 50) }}</td>
                                        <td class="px-6 py-4">{{ $berita->kategori }}</td>
                                        <td class="px-6 py-4">{{ $berita->user->name }}</td>
                                        <td class="px-6 py-4">
                                            {{ $berita->tanggal_publikasi ? $berita->tanggal_publikasi->format('d/m/Y') : '-' }}
                                        </td>
                                        <td class="px-6 py-4">{{ $berita->viewed }}</td>
                                        <td class="px-6 py-4">
                                            @if($berita->status == 2)
                                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">
                                                    Dipublikasi
                                                </span>
                                            @else
                                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">
                                                    Menunggu Validasi
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('beritas.edit', $berita) }}" 
                                                    class="text-blue-600 hover:underline text-sm">Edit</a>
                                                
                                                @if($berita->status == 1)
                                                    <form method="POST" action="{{ route('beritas.validate', $berita) }}" class="inline">
                                                        @csrf
                                                        <input type="hidden" name="status" value="2">
                                                        <button type="submit" class="text-green-600 hover:underline text-sm">
                                                            Publikasi
                                                        </button>
                                                    </form>
                                                @endif
                                                
                                                <form method="POST" action="{{ route('beritas.destroy', $berita) }}" 
                                                    onsubmit="return confirm('Yakin ingin menghapus?')" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:underline text-sm">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $beritas->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>