@extends('layouts.AdminLaundry.app')

@section('title', 'Edit Unit Usaha')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
    .leaflet-pane,
    .leaflet-top,
    .leaflet-bottom {
        z-index: 10 !important;
    }
</style>

@section('content')

    @include('partials.AdminLaundry.Navbar')
    @include('partials.AdminLaundry.Sidebar')

    <main class="pt-[72px] pl-64 min-h-screen bg-[#F9FAFB]">
        <div class="p-10 space-y-10 max-w-4xl">

            <h1 class="text-4xl font-extrabold text-[#14B8A6]">
                Edit Unit Usaha
            </h1>

            <section class="bg-white rounded-2xl shadow-md p-8">

                {{-- ERROR VALIDATION --}}
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg">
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

                    {{-- NAMA --}}
                    <input type="text" name="nama_laundry" value="{{ old('nama_laundry', $unit->nama_laundry) }}"
                        class="w-full px-4 py-3 border rounded-lg" placeholder="Nama Laundry">

                    {{-- FOTO --}}
                    <div>
                        <input type="file" name="foto_laundry" class="w-full px-4 py-3 border rounded-lg">
                        @if ($unit->foto_laundry)
                            <img src="{{ asset('storage/' . $unit->foto_laundry) }}"
                                class="mt-3 w-full h-48 object-cover rounded-lg">
                        @endif
                    </div>

                    {{-- ALAMAT --}}
                    <input type="text" name="nama_jalan" value="{{ old('nama_jalan', $unit->nama_jalan) }}"
                        class="w-full px-4 py-3 border rounded-lg" placeholder="Nama Jalan">

                    {{-- MAP --}}
                    <div class="w-full h-[350px] rounded-xl overflow-hidden shadow-md">
                        <div id="editMap" class="w-full h-full"></div>
                    </div>

                    <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude', $unit->latitude) }}">
                    <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude', $unit->longitude) }}">

                    {{-- HARGA --}}
                    <input type="number" name="harga" value="{{ old('harga', $unit->harga) }}"
                        class="w-full px-4 py-3 border rounded-lg" placeholder="Harga">

                    {{-- JENIS LAYANAN --}}
                    <div>
                        <label class="block text-sm font-semibold mb-3">Jenis Layanan</label>

                        @php
                            if (is_array(old('jenis_layanan'))) {
                                $selectedLayanan = old('jenis_layanan');
                            } else {
                                $selectedLayanan = is_array($unit->jenis_layanan)
                                    ? $unit->jenis_layanan
                                    : explode(', ', $unit->jenis_layanan);
                            }
                        @endphp

                        <div class="grid grid-cols-2 gap-4">
                            @foreach (['Cuci Basah', 'Cuci Kering', 'Cuci Setrika', 'Setrika Saja', 'Dry Cleaning', 'Laundry Express'] as $layanan)
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="jenis_layanan[]" value="{{ $layanan }}"
                                        class="rounded border-gray-300 text-[#14B8A6] focus:ring-[#14B8A6]"
                                        {{ in_array($layanan, $selectedLayanan ?? []) ? 'checked' : '' }}>
                                    <span>{{ $layanan }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- JAM --}}
                    <div class="grid grid-cols-2 gap-4">
                        <input type="time" name="weekday_open" value="{{ old('weekday_open', $unit->weekday_open) }}"
                            class="px-4 py-3 border rounded-lg">
                        <input type="time" name="weekday_close" value="{{ old('weekday_close', $unit->weekday_close) }}"
                            class="px-4 py-3 border rounded-lg">
                        <input type="time" name="weekend_open" value="{{ old('weekend_open', $unit->weekend_open) }}"
                            class="px-4 py-3 border rounded-lg">
                        <input type="time" name="weekend_close" value="{{ old('weekend_close', $unit->weekend_close) }}"
                            class="px-4 py-3 border rounded-lg">
                    </div>

                    {{-- KETERANGAN --}}
                    <textarea name="keterangan" class="w-full px-4 py-3 border rounded-lg" rows="3">{{ old('keterangan', $unit->keterangan) }}</textarea>

                    {{-- ACTION --}}
                    <div class="flex justify-between pt-4">
                        <a href="{{ route('admin.laundry.unit.index') }}" class="px-6 py-3 bg-gray-300 rounded-lg">
                            Batal
                        </a>
                        <button class="px-6 py-3 bg-[#14B8A6] text-white rounded-lg">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </section>
        </div>
    </main>
@endsection

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', () => {

        let lat = parseFloat(latitude.value) || -5.147665;
        let lng = parseFloat(longitude.value) || 119.432732;

        const map = L.map('editMap').setView([lat, lng], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png')
            .addTo(map);

        const marker = L.marker([lat, lng], {
            draggable: true
        }).addTo(map);

        function update(lat, lng) {
            latitude.value = lat;
            longitude.value = lng;
        }

        marker.on('dragend', e => {
            const p = e.target.getLatLng();
            update(p.lat, p.lng);
        });

        map.on('click', e => {
            marker.setLatLng(e.latlng);
            update(e.latlng.lat, e.latlng.lng);
        });

    });
</script>
