<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Slide Signage') }}
            </h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.settings.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200 transition">
                    Pengaturan
                </a>
                <a href="{{ route('display') }}" target="_blank"
                    class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 transition">
                    Buka Display TV
                </a>
                <a href="{{ route('admin.slides.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-orange-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-orange-600 transition">
                    + Tambah Slide
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 px-4 py-3 rounded-md bg-green-100 border border-green-300 text-green-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    @if ($slides->isEmpty())
                        <div class="text-center py-12 text-gray-500">
                            <p class="text-lg font-medium mb-2">Belum ada slide yang ditambahkan.</p>
                            <p class="text-sm mb-4">Klik tombol <strong>+ Tambah Slide</strong> untuk mengunggah gambar
                                (JPG/PNG) atau video (MP4).</p>
                        </div>
                    @else
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Urutan</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Preview</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Judul</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Tipe</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Durasi</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Status</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach ($slides as $index => $slide)
                                    <tr class="hover:bg-gray-50">
                                        {{-- Tombol Urutan Naik / Turun --}}
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="flex items-center gap-1">
                                                <form action="{{ route('admin.slides.up', $slide) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" @disabled($index === 0)
                                                        class="px-2 py-1 rounded border text-xs {{ $index === 0 ? 'text-gray-300 border-gray-200 cursor-not-allowed' : 'text-gray-700 border-gray-300 hover:bg-gray-100' }}"
                                                        title="Naikkan urutan">
                                                        ▲
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.slides.down', $slide) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" @disabled($index === $slides->count() - 1)
                                                        class="px-2 py-1 rounded border text-xs {{ $index === $slides->count() - 1 ? 'text-gray-300 border-gray-200 cursor-not-allowed' : 'text-gray-700 border-gray-300 hover:bg-gray-100' }}"
                                                        title="Turunkan urutan">
                                                        ▼
                                                    </button>
                                                </form>
                                                <span class="ml-1 text-xs text-gray-500">#{{ $slide->urutan }}</span>
                                            </div>
                                        </td>

                                        {{-- Preview Media --}}
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            @if ($slide->tipe === 'image')
                                                <img src="{{ asset('storage/' . $slide->file_path) }}"
                                                    alt="{{ $slide->judul }}"
                                                    class="h-14 w-24 object-cover rounded border border-gray-200">
                                            @else
                                                <video src="{{ asset('storage/' . $slide->file_path) }}"
                                                    class="h-14 w-24 object-cover rounded border border-gray-200 bg-black"
                                                    muted></video>
                                            @endif
                                        </td>

                                        {{-- Judul --}}
                                        <td class="px-4 py-3 font-medium text-gray-900">
                                            {{ $slide->judul }}
                                        </td>

                                        {{-- Tipe --}}
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span
                                                class="px-2 py-1 rounded-full text-xs font-semibold {{ $slide->tipe === 'video' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                                {{ strtoupper($slide->tipe) }}
                                            </span>
                                        </td>

                                        {{-- Durasi --}}
                                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">
                                            {{ $slide->tipe === 'video' ? 'Sesuai video' : $slide->durasi_detik . ' detik' }}
                                        </td>

                                        {{-- Toggle Aktif/Nonaktif --}}
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <form action="{{ route('admin.slides.toggle', $slide) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="px-3 py-1 rounded-full text-xs font-semibold transition {{ $slide->is_active ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-gray-200 text-gray-600 hover:bg-gray-300' }}">
                                                    {{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}
                                                </button>
                                            </form>
                                        </td>

                                        {{-- Aksi Edit & Hapus --}}
                                        <td class="px-4 py-3 whitespace-nowrap text-right space-x-2">
                                            <a href="{{ route('admin.slides.edit', $slide) }}"
                                                class="inline-block px-3 py-1 bg-amber-100 text-amber-800 rounded text-xs font-semibold hover:bg-amber-200">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.slides.destroy', $slide) }}" method="POST"
                                                class="inline-block"
                                                onsubmit="return confirm('Yakin ingin menghapus slide ini beserta file fisiknya?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-3 py-1 bg-red-100 text-red-700 rounded text-xs font-semibold hover:bg-red-200">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
