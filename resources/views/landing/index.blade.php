<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Berita - Halaman Utama</title>
    <meta name="description" content="Portal berita terkini dan terpercaya">
    <meta name="keywords" content="berita, news, portal berita, {{ implode(', ', $kategoris->toArray() ?? []) }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="{{ route('landing.index') }}" class="text-2xl font-bold text-blue-600">Portal Berita</a>
                
                <div class="hidden md:flex space-x-6">
                    <a href="{{ route('landing.index') }}" class="text-gray-700 hover:text-blue-600">Beranda</a>
                    @foreach($kategoris->take(5) as $kat)
                        <a href="{{ route('landing.index', ['kategori' => $kat]) }}" class="text-gray-700 hover:text-blue-600">{{ $kat }}</a>
                    @endforeach
                </div>

                @auth
                    <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Selamat Datang di Portal Berita</h1>
            <p class="text-xl mb-8">Berita Terkini dan Terpercaya</p>
            <div class="text-3xl font-bold">{{ $totalBerita }} Berita Terpublikasi</div>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="bg-white py-6 shadow">
        <div class="container mx-auto px-4">
            <form method="GET" action="{{ route('landing.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="judul" placeholder="Cari judul berita..." value="{{ request('judul') }}" 
                    class="border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                
                <input type="date" name="tanggal" value="{{ request('tanggal') }}" 
                    class="border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                
                <select name="kategori" class="border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
                
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    Cari
                </button>
            </form>
        </div>
    </section>

    <!-- Latest News Grid -->
    <section class="container mx-auto px-4 py-12">
        <h2 class="text-3xl font-bold mb-8">Berita Terbaru</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($beritas as $berita)
                <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                    <div class="p-6">
                        <span class="text-sm text-blue-600 font-semibold">{{ $berita->kategori }}</span>
                        <h3 class="text-xl font-bold mt-2 mb-3">
                            <a href="{{ route('landing.show', $berita->id) }}" class="hover:text-blue-600">
                                {{ $berita->judul_berita }}
                            </a>
                        </h3>
                        <p class="text-gray-600 mb-4">{{ Str::limit($berita->isi_berita, 150) }}</p>
                        
                        <div class="flex items-center justify-between text-sm text-gray-500">
                            <span>{{ $berita->tanggal_publikasi->format('d M Y') }}</span>
                            <span>👁️ {{ $berita->viewed }} views</span>
                        </div>
                        
                        @if($berita->hashtags)
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach(explode(' ', $berita->hashtags) as $tag)
                                    <a href="{{ route('landing.hashtag', trim($tag, '#')) }}" 
                                        class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-blue-100">
                                        {{ $tag }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <div class="col-span-3 text-center py-12">
                    <p class="text-gray-500 text-lg">Tidak ada berita yang ditemukan</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $beritas->links() }}
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} Portal Berita. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>