<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Slide') }}
            </h2>
            <a href="{{ route('admin.slides.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                ← Kembali ke Daftar Slide
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form action="{{ route('admin.slides.update', $slide) }}" method="POST" enctype="multipart/form-data"
                    class="p-6 space-y-5">
                    @csrf
                    @method('PUT')

                    {{-- Judul --}}
                    <div>
                        <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul Slide</label>
                        <input type="text" name="judul" id="judul" value="{{ old('judul', $slide->judul) }}"
                            required
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">
                        @error('judul')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tipe Media --}}
                    <div>
                        <label for="tipe" class="block text-sm font-medium text-gray-700 mb-1">Tipe Media</label>
                        <select name="tipe" id="tipe" required
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">
                            <option value="image" @selected(old('tipe', $slide->tipe) === 'image')>Gambar (JPG / PNG)</option>
                            <option value="video" @selected(old('tipe', $slide->tipe) === 'video')>Video (MP4)</option>
                        </select>
                        @error('tipe')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Preview Saat Ini --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Media Saat Ini</label>
                        <div class="p-3 bg-gray-50 rounded-md border border-gray-200 inline-block">
                            @if ($slide->tipe === 'image')
                                <img src="{{ asset('storage/' . $slide->file_path) }}" alt="{{ $slide->judul }}"
                                    class="max-h-48 rounded">
                            @else
                                <video src="{{ asset('storage/' . $slide->file_path) }}" controls
                                    class="max-h-48 rounded bg-black"></video>
                            @endif
                        </div>
                    </div>

                    {{-- Ganti File (Opsional) --}}
                    <div>
                        <label for="file" class="block text-sm font-medium text-gray-700 mb-1">Ganti File Media
                            (Opsional)</label>
                        <input type="file" name="file" id="file"
                            accept="{{ $slide->tipe === 'video' ? '.mp4' : '.jpg,.jpeg,.png' }}"
                            class="w-full text-sm text-gray-700 border border-gray-300 rounded-md p-2 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                        <p id="file-hint" class="mt-1 text-xs text-gray-500">
                            Biarkan kosong jika tidak ingin mengganti file.
                        </p>
                        @error('file')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Durasi Detik --}}
                    <div>
                        <label for="durasi_detik" class="block text-sm font-medium text-gray-700 mb-1">Durasi Tampil
                            (detik)</label>
                        <input type="number" name="durasi_detik" id="durasi_detik"
                            value="{{ old('durasi_detik', $slide->durasi_detik) }}" min="3" max="300"
                            required
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">
                        @error('durasi_detik')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status Aktif --}}
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                            @checked(old('is_active', $slide->is_active))
                            class="rounded border-gray-300 text-orange-600 shadow-sm focus:ring-orange-500">
                        <label for="is_active" class="ml-2 block text-sm text-gray-700">
                            Aktifkan dan tampilkan di layar TV
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('admin.slides.index') }}"
                            class="px-4 py-2 bg-gray-100 border border-gray-300 rounded-md text-xs font-semibold text-gray-700 uppercase hover:bg-gray-200">
                            Batal
                        </a>
                        <button type="submit"
                            class="px-4 py-2 bg-orange-500 border border-transparent rounded-md text-xs font-semibold text-white uppercase hover:bg-orange-600">
                            Perbarui Slide
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const tipeEl = document.getElementById('tipe');
        const fileEl = document.getElementById('file');
        const hintEl = document.getElementById('file-hint');

        function updateFileConstraint() {
            if (tipeEl.value === 'video') {
                fileEl.setAttribute('accept', '.mp4');
                hintEl.textContent = 'Biarkan kosong jika tidak ingin mengganti. Jika mengganti: MP4 maks 100 MB.';
            } else {
                fileEl.setAttribute('accept', '.jpg,.jpeg,.png');
                hintEl.textContent = 'Biarkan kosong jika tidak ingin mengganti. Jika mengganti: JPG/PNG maks 5 MB.';
            }
        }
        tipeEl.addEventListener('change', updateFileConstraint);
    </script>
</x-app-layout>
