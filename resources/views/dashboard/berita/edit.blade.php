<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Berita') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('beritas.update', $berita) }}">
                        @csrf
                        @method('PUT')

                        <!-- Judul Berita -->
                        <div class="mb-6">
                            <label for="judul_berita" class="block text-sm font-medium text-gray-700 mb-2">
                                Judul Berita <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                name="judul_berita" 
                                id="judul_berita" 
                                value="{{ old('judul_berita', $berita->judul_berita) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('judul_berita') border-red-500 @enderror"
                                required>
                            @error('judul_berita')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kategori -->
                        <div class="mb-6">
                            <label for="kategori" class="block text-sm font-medium text-gray-700 mb-2">
                                Kategori <span class="text-red-500">*</span>
                            </label>
                            <select name="kategori" 
                                id="kategori" 
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('kategori') border-red-500 @enderror"
                                required>
                                <option value="">Pilih Kategori</option>
                                <option value="Teknologi" {{ old('kategori', $berita->kategori) == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                                <option value="Olahraga" {{ old('kategori', $berita->kategori) == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                                <option value="Politik" {{ old('kategori', $berita->kategori) == 'Politik' ? 'selected' : '' }}>Politik</option>
                                <option value="Ekonomi" {{ old('kategori', $berita->kategori) == 'Ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                                <option value="Hiburan" {{ old('kategori', $berita->kategori) == 'Hiburan' ? 'selected' : '' }}>Hiburan</option>
                                <option value="Kesehatan" {{ old('kategori', $berita->kategori) == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                                <option value="Pendidikan" {{ old('kategori', $berita->kategori) == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                                <option value="Lainnya" {{ old('kategori', $berita->kategori) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('kategori')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Isi Berita -->
                        <div class="mb-6">
                            <label for="isi_berita" class="block text-sm font-medium text-gray-700 mb-2">
                                Isi Berita <span class="text-red-500">*</span>
                            </label>
                            <textarea name="isi_berita" 
                                id="isi_berita" 
                                rows="10"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('isi_berita') border-red-500 @enderror"
                                required>{{ old('isi_berita', $berita->isi_berita) }}</textarea>
                            @error('isi_berita')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Hashtags -->
                        <div class="mb-6">
                            <label for="hashtags" class="block text-sm font-medium text-gray-700 mb-2">
                                Hashtags
                            </label>
                            <input type="text" 
                                name="hashtags" 
                                id="hashtags" 
                                value="{{ old('hashtags', $berita->hashtags) }}"
                                placeholder="contoh: #teknologi #berita #viral"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <p class="mt-1 text-xs text-gray-500">Pisahkan dengan spasi. Contoh: #teknologi #berita #viral</p>
                            @error('hashtags')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Info Status -->
                        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Status Saat Ini:</p>
                                    <p class="text-lg font-bold {{ $berita->status == 2 ? 'text-green-600' : 'text-yellow-600' }}">
                                        {{ $berita->status_label }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-600">Views: {{ $berita->viewed }}</p>
                                    @if($berita->tanggal_publikasi)
                                        <p class="text-sm text-gray-600">
                                            Dipublikasi: {{ $berita->tanggal_publikasi->format('d/m/Y H:i') }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="flex items-center justify-end space-x-3">
                            <a href="{{ route('beritas.index') }}" 
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                                Batal
                            </a>
                            <button type="submit" 
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                Update Berita
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>