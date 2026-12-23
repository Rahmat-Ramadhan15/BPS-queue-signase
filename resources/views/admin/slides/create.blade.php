<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tambah Slide Baru') }}
            </h2>
            <a href="{{ route('admin.slides.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                ← Kembali ke Daftar Slide
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form action="{{ route('admin.slides.store') }}" method="POST" enctype="multipart/form-data"
                    class="p-6 space-y-5">
                    @csrf

                    {{-- Judul --}}
                    <div>
                        <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul Slide</label>
                        <input type="text" name="judul" id="judul" value="{{ old('judul') }}" required
                            placeholder="Contoh: Infografis IPM Tolitoli 2026"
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
                            <option value="image" @selected(old('tipe', 'image') === 'image')>Gambar (JPG / PNG)</option>
                            <option value="video" @selected(old('tipe') === 'video')>Video (MP4)</option>
                        </select>
                        @error('tipe')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Upload File --}}
                    <div>
                        <label for="file" class="block text-sm font-medium text-gray-700 mb-1">File Media</label>
                        <input type="file" name="file" id="file" required accept=".jpg,.jpeg,.png"
                            class="w-full text-sm text-gray-700 border border-gray-300 rounded-md p-2 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                        <p id="file-hint" class="mt-1 text-xs text-gray-500">
                            Format yang didukung: JPG/PNG, maksimal 5 MB.
                        </p>
                        @error('file')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Durasi Detik --}}
                    <div id="durasi-group">
                        <label for="durasi_detik" class="block text-sm font-medium text-gray-700 mb-1">Durasi Tampil
                            (detik)</label>
                        <input type="number" name="durasi_detik" id="durasi_detik"
                            value="{{ old('durasi_detik', 10) }}" min="3" max="300" required
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">
                        <p class="mt-1 text-xs text-gray-500">Berlaku untuk gambar (3–300 detik). Untuk video, sistem
                            akan memutar sampai selesai.</p>
                        @error('durasi_detik')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status Aktif --}}
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                            @checked(old('is_active', true))
                            class="rounded border-gray-300 text-orange-600 shadow-sm focus:ring-orange-500">
                        <label for="is_active" class="ml-2 block text-sm text-gray-700">
                            Langsung aktifkan dan tampilkan di layar TV
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('admin.slides.index') }}"
                            class="px-4 py-2 bg-gray-100 border border-gray-300 rounded-md text-xs font-semibold text-gray-700 uppercase hover:bg-gray-200">
                            Batal
                        </a>
                        <button type="submit"
                            class="px-4 py-2 bg-orange-500 border border-transparent rounded-md text-xs font-semibold text-white uppercase hover:bg-orange-600">
                            Simpan Slide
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
                hintEl.textContent = 'Format yang didukung: MP4 (disarankan H.264 1080p), maksimal 100 MB.';
            } else {
                fileEl.setAttribute('accept', '.jpg,.jpeg,.png');
                hintEl.textContent = 'Format yang didukung: JPG/PNG, maksimal 5 MB.';
            }
        }
        tipeEl.addEventListener('change', updateFileConstraint);
        updateFileConstraint();
    </script>
</x-app-layout>
