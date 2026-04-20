@extends('layouts.AdminLaundry.app')

@section('title', 'Edit Unit Usaha')

{{-- ===================== LEAFLET CSS ===================== --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

{{-- ===================== FIX LEAFLET Z-INDEX ===================== --}}
<style>
    .leaflet-pane,
    .leaflet-top,
    .leaflet-bottom {
        z-index: 10 !important;
    }
</style>


@section('content')
    {{-- ================= FLASH MESSAGE ================= --}}
    @if (session('success'))
        <div class="mb-6 p-4 rounded-lg bg-green-100 text-green-700 font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 p-4 rounded-lg bg-red-100 text-red-700 font-medium">
            {{ session('error') }}
        </div>
    @endif


    @include('partials.AdminLaundry.Navbar')
    @include('partials.AdminLaundry.Sidebar')

    <main class="pt-[72px] pl-64 min-h-screen bg-[#F9FAFB]">
        <div class="p-10 space-y-10 max-w-4xl">

            {{-- HEADER --}}
            <div class="flex items-center justify-between">
                <h1 class="text-4xl font-extrabold text-[#14B8A6] font-manrope">
                    Edit Unit Usaha
                </h1>
            </div>

            {{-- FORM EDIT --}}
            <section class="bg-white rounded-2xl shadow-md p-8">
                {{-- Validasi Blok Error --}}
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-lg bg-red-100 text-red-700">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('admin.laundry.unit.update', $unit->id) }}"
                    enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- NAMA LAYANAN LAUNDRY --}}
                    <div>
                        <label class="block text-sm font-semibold mb-2">Nama Layanan Laundry</label>
                        <input type="text" name="nama_laundry" value="{{ old('nama_laundry', $unit->nama_laundry) }}"
                            placeholder="Contoh: Laundry Bersih Sejahtera" class="w-full px-4 py-3 rounded-lg border">
                    </div>

                    {{-- FOTO --}}
                    <div>
                        <label class="block text-sm font-semibold mb-2">Foto Laundry</label>
                        <input type="file" name="foto_laundry" class="block w-full text-sm border rounded-lg px-4 py-3">
                        @if ($unit->foto_laundry)
                            <img src="{{ asset('storage/' . $unit->foto_laundry) }}" alt="{{ $unit->nama_laundry }}"
                                class="w-full h-48 object-cover rounded-lg">
                        @endif
                    </div>

                    {{-- ALAMAT --}}
                    <div>
                        <label class="block text-sm font-semibold mb-2">Nama Jalan</label>
                        <input type="text" name="nama_jalan" value="{{ old('nama_jalan', $unit->nama_jalan) }}"
                            class="w-full px-4 py-3 rounded-lg border">
                    </div>

                    {{-- MAP PICKER --}}
                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Pilih Lokasi Laundry (Klik di Map)
                        </label>
                        <div class="w-full h-[350px] rounded-xl overflow-hidden shadow-md relative">
                            <div id="editMap" class="w-full h-full"></div>
                        </div>
                    </div>

                    {{-- HIDDEN LAT LNG --}}
                    <input type="hidden" id="latitude" name="latitude"
                        value="{{ old('latitude', $unit->latitude ?? 0) }}">

                    <input type="hidden" id="longitude" name="longitude"
                        value="{{ old('longitude', $unit->longitude ?? 0) }}">

                    {{-- HARGA --}}
                    <div>
                        <label class="block text-sm font-semibold mb-2">Harga (Rp)</label>
                        <input type="number" name="harga" value="{{ old('harga', $unit->harga) }}"
                            class="w-full px-4 py-3 rounded-lg border">
                    </div>

                    {{-- JENIS --}}
                    <div>
                        <label class="block text-sm font-semibold mb-2">Jenis Layanan</label>
                        <select name="jenis_layanan" class="w-full px-4 py-3 rounded-lg border">
                            <option value="Kiloan" {{ $unit->jenis_layanan === 'Kiloan' ? 'selected' : '' }}>Kiloan
                            </option>
                            <option value="Satuan" {{ $unit->jenis_layanan === 'Satuan' ? 'selected' : '' }}>Satuan
                            </option>
                        </select>
                    </div>

                    {{-- JAM OPERASIONAL --}}
                    <div>
                        <label class="block text-sm font-semibold mb-4">Jam Operasional</label>
                        <div class="space-y-5">
                            {{-- Senin - Jumat --}}
                            <div>
                                <p class="text-sm font-medium mb-2 text-gray-700">Senin – Jumat</p>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <input type="time" name="weekday_open"
                                        value="{{ old('weekday_open', $unit->weekday_open) }}"
                                        class="w-full px-4 py-3 rounded-lg border">
                                    <input type="time" name="weekday_close"
                                        value="{{ old('weekday_close', $unit->weekday_close) }}"
                                        class="w-full px-4 py-3 rounded-lg border">
                                </div>
                            </div>

                            {{-- Sabtu - Minggu --}}
                            <div>
                                <p class="text-sm font-medium mb-2 text-gray-700">Sabtu – Minggu</p>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <input type="time" name="weekend_open"
                                        value="{{ old('weekend_open', $unit->weekend_open) }}"
                                        class="w-full px-4 py-3 rounded-lg border">
                                    <input type="time" name="weekend_close"
                                        value="{{ old('weekend_close', $unit->weekend_close) }}"
                                        class="w-full px-4 py-3 rounded-lg border">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- KETERANGAN --}}
                    <div>
                        <label class="block text-sm font-semibold mb-2">Keterangan</label>
                        <textarea name="keterangan" rows="3" class="w-full px-4 py-3 rounded-lg border">{{ old('keterangan', $unit->keterangan) }}</textarea>
                    </div>

                    {{-- ACTION --}}
                    <div class="pt-6 flex justify-between">
                        <a href="{{ route('admin.laundry.unit.index') }}"
                            class="px-6 py-3 rounded-lg bg-gray-300 text-gray-800 font-semibold hover:bg-gray-400">
                            Batal
                        </a>
                        <button type="submit"
                            class="px-6 py-3 rounded-lg bg-[#14B8A6] text-white font-semibold hover:bg-[#0F766E]">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </section>
        </div>
    </main>

@endsection

{{-- ===================== LEAFLET JS ===================== --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        let lat = parseFloat(document.getElementById('latitude').value) || -5.147665;
        let lng = parseFloat(document.getElementById('longitude').value) || 119.432732;

        const map = L.map('editMap').setView([lat, lng], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        const marker = L.marker([lat, lng], {
            draggable: true
        }).addTo(map);

        marker.on('dragend', function(e) {
            const pos = e.target.getLatLng();
            updateLatLng(pos.lat, pos.lng);
        });

        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            updateLatLng(e.latlng.lat, e.latlng.lng);
        });

        function updateLatLng(lat, lng) {
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
        }
    });
</script>
