<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Pengaturan Signage & Display') }}
            </h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.slides.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200 transition">
                    ← Kembali ke Slide
                </a>
                <a href="{{ route('display') }}" target="_blank"
                    class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 transition">
                    Buka Display TV
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 px-4 py-3 rounded-md bg-green-100 border border-green-300 text-green-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form action="{{ route('admin.settings.update') }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Running Text --}}
                    <div>
                        <label for="running_text" class="block text-sm font-medium text-gray-700 mb-1">
                            Running Text (Teks Berjalan di Bawah TV)
                        </label>
                        <textarea name="running_text" id="running_text" rows="4" required
                            placeholder="Contoh: Selamat datang di Pelayanan Statistik Terpadu (PST) BPS Kabupaten Tolitoli."
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">{{ old('running_text', $settings['running_text'] ?? '') }}</textarea>
                        <p class="mt-1 text-xs text-gray-500">
                            Maksimal 1000 karakter. Perubahan akan otomatis muncul di layar <code>/display</code> dalam
                            beberapa detik.
                        </p>
                        @error('running_text')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <hr class="border-gray-100">

                    {{-- Sakelar Panel Antrian --}}
                    <div class="flex items-start gap-3">
                        <div class="flex items-center h-5">
                            <input type="checkbox" name="queue_panel_enabled" id="queue_panel_enabled" value="1"
                                @checked(($settings['queue_panel_enabled'] ?? '0') === '1')
                                class="rounded border-gray-300 text-orange-600 shadow-sm focus:ring-orange-500">
                        </div>
                        <div class="text-sm">
                            <label for="queue_panel_enabled" class="font-medium text-gray-700">
                                Aktifkan Panel Antrian di TV Display
                            </label>
                            <p class="text-gray-500 text-xs">
                                Biarkan mati (nonaktif) selama tahap Signage. Akan digunakan di Tahap 4 (Modul Antrian).
                            </p>
                        </div>
                    </div>

                    {{-- Sakelar Suara Panggilan --}}
                    <div class="flex items-start gap-3">
                        <div class="flex items-center h-5">
                            <input type="checkbox" name="voice_enabled" id="voice_enabled" value="1"
                                @checked(($settings['voice_enabled'] ?? '0') === '1')
                                class="rounded border-gray-300 text-orange-600 shadow-sm focus:ring-orange-500">
                        </div>
                        <div class="text-sm">
                            <label for="voice_enabled" class="font-medium text-gray-700">
                                Aktifkan Suara Panggilan Antrian
                            </label>
                            <p class="text-gray-500 text-xs">
                                Opsional (default mati). Menggunakan Web Speech API (<code>id-ID</code>) di browser TV.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="submit"
                            class="px-5 py-2 bg-orange-500 border border-transparent rounded-md text-xs font-semibold text-white uppercase tracking-widest hover:bg-orange-600 transition">
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
