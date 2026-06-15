<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white">Admin - Edit Game</h1>
            <p class="text-gray-400 text-sm mt-1">Edit game {{ $game->title }}</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="game-card !p-8">
                <form action="{{ route('admin.games.update', $game) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="mb-5">
                        <x-input-label for="title" value="Judul Game" />
                        <input type="text" id="title" name="title" value="{{ old('title', $game->title) }}" required
                               class="mt-1 block w-full bg-white/5 border border-white/10 text-white placeholder-gray-500 rounded-xl focus:outline-none focus:border-accent/50 focus:ring-1 focus:ring-accent/30 transition-all">
                    </div>

                    <div class="mb-5">
                        <x-input-label for="description" value="Deskripsi" />
                        <textarea id="description" name="description" rows="3"
                                  class="mt-1 block w-full bg-white/5 border border-white/10 text-white placeholder-gray-500 rounded-xl focus:outline-none focus:border-accent/50 focus:ring-1 focus:ring-accent/30 transition-all">{{ old('description', $game->description) }}</textarea>
                    </div>

                    <div class="mb-5">
                        <x-input-label for="instructions" value="Cara Bermain" />
                        <textarea id="instructions" name="instructions" rows="3"
                                  class="mt-1 block w-full bg-white/5 border border-white/10 text-white placeholder-gray-500 rounded-xl focus:outline-none focus:border-accent/50 focus:ring-1 focus:ring-accent/30 transition-all">{{ old('instructions', $game->instructions) }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-5">
                        <div class="mb-5">
                            <x-input-label for="category_id" value="Kategori" />
                            <select id="category_id" name="category_id"
                                    class="mt-1 block w-full bg-white/5 border border-white/10 text-white rounded-xl focus:outline-none focus:border-accent/50 focus:ring-1 focus:ring-accent/30 transition-all">
                                <option value="" class="bg-surface">Pilih Kategori</option>
                                @foreach($categories as $id => $name)
                                    <option value="{{ $id }}" {{ (old('category_id', $game->category_id) == $id) ? 'selected' : '' }} class="bg-surface">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-5">
                            <x-input-label for="folder" value="Folder Game" />
                            <input type="text" id="folder" name="folder" value="{{ old('folder', $game->folder) }}" required
                                   class="mt-1 block w-full bg-white/5 border border-white/10 text-white placeholder-gray-500 rounded-xl focus:outline-none focus:border-accent/50 focus:ring-1 focus:ring-accent/30 transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-5">
                        <div class="mb-5">
                            <x-input-label for="thumbnail" value="Thumbnail" />
                            <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                                   class="mt-1 block w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-accent/10 file:text-accent-light hover:file:bg-accent/20 transition-all">
                            @if($game->thumbnail)
                                <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah thumbnail.</p>
                            @endif
                            @error('thumbnail') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-5">
                            <x-input-label for="audio" value="Audio BGM (opsional)" />
                            <input type="file" id="audio" name="audio" accept="audio/*"
                                   class="mt-1 block w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-accent-pink/10 file:text-accent-pink hover:file:bg-accent-pink/20 transition-all">
                            @if($game->audio_url)
                                <p class="text-xs text-gray-500 mt-1">Audio saat ini terpasang. Upload file baru untuk mengganti.</p>
                            @else
                                <p class="text-xs text-gray-500 mt-1">Format: MP3, WAV, OGG. Maks 5MB.</p>
                            @endif
                            @error('audio') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ $game->is_active ? 'checked' : '' }}
                                   class="rounded bg-white/5 border-white/10 text-accent focus:ring-accent/30 focus:ring-offset-0">
                            <span class="text-sm text-gray-300">Aktif</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.games.index') }}" class="btn-ghost !px-5 !py-2.5 text-sm">Batal</a>
                        <button type="submit" class="btn-primary !px-5 !py-2.5 text-sm">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>