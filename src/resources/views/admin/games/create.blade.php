<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white">Admin - Tambah Game</h1>
            <p class="text-gray-400 text-sm mt-1">Tambahkan game baru ke platform</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="game-card !p-8">
                <form action="{{ route('admin.games.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-5">
                        <x-input-label for="title" value="Judul Game" />
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required
                               class="mt-1 block w-full bg-white/5 border border-white/10 text-white placeholder-gray-500 rounded-xl focus:outline-none focus:border-accent/50 focus:ring-1 focus:ring-accent/30 transition-all">
                        @error('title') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-5">
                        <x-input-label for="description" value="Deskripsi" />
                        <textarea id="description" name="description" rows="3"
                                  class="mt-1 block w-full bg-white/5 border border-white/10 text-white placeholder-gray-500 rounded-xl focus:outline-none focus:border-accent/50 focus:ring-1 focus:ring-accent/30 transition-all">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-5">
                        <x-input-label for="instructions" value="Cara Bermain" />
                        <textarea id="instructions" name="instructions" rows="3"
                                  class="mt-1 block w-full bg-white/5 border border-white/10 text-white placeholder-gray-500 rounded-xl focus:outline-none focus:border-accent/50 focus:ring-1 focus:ring-accent/30 transition-all">{{ old('instructions') }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-5">
                        <div class="mb-5">
                            <x-input-label for="category_id" value="Kategori" />
                            <select id="category_id" name="category_id"
                                    class="mt-1 block w-full bg-white/5 border border-white/10 text-white rounded-xl focus:outline-none focus:border-accent/50 focus:ring-1 focus:ring-accent/30 transition-all">
                                <option value="" class="bg-surface">Pilih Kategori</option>
                                @foreach($categories as $id => $name)
                                    <option value="{{ $id }}" {{ old('category_id') == $id ? 'selected' : '' }} class="bg-surface">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-5">
                            <x-input-label for="folder" value="Folder Game" />
                            <input type="text" id="folder" name="folder" value="{{ old('folder') }}" required
                                   placeholder="contoh: tebak-warna"
                                   class="mt-1 block w-full bg-white/5 border border-white/10 text-white placeholder-gray-500 rounded-xl focus:outline-none focus:border-accent/50 focus:ring-1 focus:ring-accent/30 transition-all">
                            <p class="text-xs text-gray-500 mt-1">Nama folder di public/game-files/</p>
                            @error('folder') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mb-5">
                        <x-input-label for="thumbnail" value="Thumbnail" />
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                               class="mt-1 block w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-accent/10 file:text-accent-light hover:file:bg-accent/20 transition-all">
                        @error('thumbnail') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-5">
                        <x-input-label for="audio" value="Audio BGM (opsional)" />
                        <input type="file" id="audio" name="audio" accept="audio/*"
                               class="mt-1 block w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-accent-pink/10 file:text-accent-pink hover:file:bg-accent-pink/20 transition-all">
                        <p class="text-xs text-gray-500 mt-1">Format: MP3, WAV, OGG. Maks 5MB. Audio akan diputar otomatis saat game dimainkan.</p>
                        @error('audio') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked
                                   class="rounded bg-white/5 border-white/10 text-accent focus:ring-accent/30 focus:ring-offset-0">
                            <span class="text-sm text-gray-300">Aktif</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.games.index') }}" class="btn-ghost !px-5 !py-2.5 text-sm">Batal</a>
                        <button type="submit" class="btn-primary !px-5 !py-2.5 text-sm">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>