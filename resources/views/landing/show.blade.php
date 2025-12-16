<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $berita->judul_berita }} - Portal Berita</title>
    <meta name="description" content="{{ Str::limit(strip_tags($berita->isi_berita), 160) }}">
    <meta name="keywords" content="{{ $berita->kategori }}, berita, {{ $berita->hashtags }}">
    <meta name="author" content="{{ $berita->user->name }}">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $berita->judul_berita }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($berita->isi_berita), 160) }}">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $berita->judul_berita }}">
    <meta name="twitter:description" content="{{ Str::limit(strip_tags($berita->isi_berita), 160) }}">
    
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
                    <a href="{{ route('landing.index', ['kategori' => 'Teknologi']) }}" class="text-gray-700 hover:text-blue-600">Teknologi</a>
                    <a href="{{ route('landing.index', ['kategori' => 'Olahraga']) }}" class="text-gray-700 hover:text-blue-600">Olahraga</a>
                    <a href="{{ route('landing.index', ['kategori' => 'Politik']) }}" class="text-gray-700 hover:text-blue-600">Politik</a>
                </div>

                @auth
                    <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Breadcrumb -->
    <div class="bg-white py-3 border-b">
        <div class="container mx-auto px-4">
            <div class="flex items-center text-sm text-gray-600">
                <a href="{{ route('landing.index') }}" class="hover:text-blue-600">Beranda</a>
                <span class="mx-2">/</span>
                <a href="{{ route('landing.index', ['kategori' => $berita->kategori]) }}" class="hover:text-blue-600">{{ $berita->kategori }}</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900">{{ Str::limit($berita->judul_berita, 50) }}</span>
            </div>
        </div>
    </div>

    <!-- Article Content -->
    <article class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Category Badge -->
            <div class="mb-4">
                <a href="{{ route('landing.index', ['kategori' => $berita->kategori]) }}" 
                    class="inline-block bg-blue-600 text-white px-4 py-1 rounded-full text-sm font-semibold hover:bg-blue-700">
                    {{ $berita->kategori }}
                </a>
            </div>

            <!-- Title -->
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4 leading-tight">
                {{ $berita->judul_berita }}
            </h1>

            <!-- Meta Info -->
            <div class="flex flex-wrap items-center gap-4 text-gray-600 mb-8 pb-8 border-b">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>{{ $berita->user->name }}</span>
                </div>
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>{{ $berita->tanggal_publikasi->format('d F Y, H:i') }} WIB</span>
                </div>
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span>{{ $berita->viewed }} views</span>
                </div>
            </div>

            <!-- Content -->
            <div class="prose prose-lg max-w-none mb-8">
                <div class="text-gray-800 leading-relaxed whitespace-pre-line text-justify">
                    {{ $berita->isi_berita }}
                </div>
            </div>

            <!-- Hashtags -->
            @if($berita->hashtags)
                <div class="mb-8 pb-8 border-b">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">Tags:</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(' ', $berita->hashtags) as $tag)
                            <a href="{{ route('landing.hashtag', trim($tag, '#')) }}" 
                                class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm hover:bg-blue-100 hover:text-blue-700 transition">
                                {{ $tag }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Share Buttons -->
            <div class="mb-8 pb-8 border-b">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Bagikan:</h3>
                <div class="flex gap-3">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" 
                        target="_blank"
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                        Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ url()->current() }}&text={{ $berita->judul_berita }}" 
                        target="_blank"
                        class="bg-sky-500 text-white px-4 py-2 rounded hover:bg-sky-600 transition">
                        Twitter
                    </a>
                    <a href="https://wa.me/?text={{ $berita->judul_berita }} {{ url()->current() }}" 
                        target="_blank"
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                        WhatsApp
                    </a>
                </div>
            </div>

            <!-- Author Info -->
            <div class="bg-gray-100 rounded-lg p-6 mb-8">
                <div class="flex items-start">
                    <div class="bg-blue-600 text-white w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold mr-4">
                        {{ strtoupper(substr($berita->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $berita->user->name }}</h3>
                        <p class="text-gray-600 text-sm">Penulis</p>
                    </div>
                </div>
            </div>
        </div>
    </article>

    <!-- Related News -->
    @if($relatedNews->count() > 0)
    <section class="bg-white py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold mb-8">Berita Terkait</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedNews as $related)
                        <article class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                            <div class="p-4">
                                <span class="text-xs text-blue-600 font-semibold">{{ $related->kategori }}</span>
                                <h3 class="text-lg font-bold mt-2 mb-2">
                                    <a href="{{ route('landing.show', $related->id) }}" class="hover:text-blue-600">
                                        {{ Str::limit($related->judul_berita, 60) }}
                                    </a>
                                </h3>
                                <p class="text-sm text-gray-600 mb-3">
                                    {{ Str::limit($related->isi_berita, 80) }}
                                </p>
                                <div class="flex items-center justify-between text-xs text-gray-500">
                                    <span>{{ $related->tanggal_publikasi->diffForHumans() }}</span>
                                    <span>👁️ {{ $related->viewed }}</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} Portal Berita. All rights reserved.</p>
            <div class="mt-4">
                <a href="{{ route('landing.index') }}" class="text-gray-400 hover:text-white mx-2">Beranda</a>
                <a href="#" class="text-gray-400 hover:text-white mx-2">Tentang Kami</a>
                <a href="#" class="text-gray-400 hover:text-white mx-2">Kontak</a>
            </div>
        </div>
    </footer>
</body>
</html>