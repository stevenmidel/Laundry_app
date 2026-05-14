@extends('layouts.AdminLaundry.app')

@section('title', 'Tambah Unit Usaha')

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
                Tambah Unit Usaha
            </h1>

            <section class="bg-white rounded-2xl shadow-md p-8">

                @if (session('success'))
                    <div class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif

                <div id="clientError" class="hidden mb-6 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                    Mohon lengkapi semua field wajib sebelum menyimpan data.
                </div>

                <form id="unitForm" method="POST" action="{{ route('admin.laundry.unit.store') }}"
                    enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    {{-- NAMA --}}
                    <input type="text" name="nama_laundry" value="{{ old('nama_laundry') }}"
                        class="required w-full px-4 py-3 rounded-lg border" placeholder="Nama Laundry">

                    {{-- FOTO --}}
                    <input type="file" name="foto_laundry" class="required block w-full border rounded-lg px-4 py-3">

                    {{-- ALAMAT --}}
                    <input type="text" name="nama_jalan" value="{{ old('nama_jalan') }}"
                        class="required w-full px-4 py-3 rounded-lg border" placeholder="Nama Jalan">

                    {{-- MAP --}}
                    <div class="w-full h-[350px] rounded-xl overflow-hidden shadow-md">
                        <div id="addMap" class="w-full h-full"></div>
                    </div>

                    <input type="hidden" name="latitude" id="latitude" class="required">
                    <input type="hidden" name="longitude" id="longitude" class="required">

                    {{-- HARGA --}}
                    <input type="number" name="harga" value="{{ old('harga') }}"
                        class="required w-full px-4 py-3 rounded-lg border" placeholder="Harga">

                    {{-- JENIS LAYANAN --}}
                    @php
                        $selectedLayanan = old('jenis_layanan', []);
                        if (!is_array($selectedLayanan)) {
                            $selectedLayanan = [];
                        }
                    @endphp

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Jenis Layanan (boleh lebih dari satu)
                        </label>

                        <div class="grid grid-cols-2 gap-3">
                            @foreach (['Cuci Basah', 'Cuci Kering', 'Cuci Setrika', 'Setrika Saja', 'Dry Cleaning', 'Laundry Express'] as $layanan)
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="jenis_layanan[]" value="{{ $layanan }}"
                                        class="jenis-layanan-checkbox"
                                        {{ in_array($layanan, $selectedLayanan ?? []) ? 'checked' : '' }}>
                                    <span>{{ $layanan }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- JAM --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="time" name="weekday_open" value="{{ old('weekday_open') }}"
                            class="required px-4 py-3 border rounded-lg">
                        <input type="time" name="weekday_close" value="{{ old('weekday_close') }}"
                            class="required px-4 py-3 border rounded-lg">
                        <input type="time" name="weekend_open" value="{{ old('weekend_open') }}"
                            class="required px-4 py-3 border rounded-lg">
                        <input type="time" name="weekend_close" value="{{ old('weekend_close') }}"
                            class="required px-4 py-3 border rounded-lg">
                    </div>

                    {{-- KETERANGAN --}}
                    <textarea name="keterangan" class="w-full px-4 py-3 border rounded-lg" placeholder="Keterangan tambahan">{{ old('keterangan') }}</textarea>

                    {{-- ACTION --}}
                    <div class="pt-6 flex justify-between">
                        <a href="{{ route('admin.laundry.unit.index') }}" class="px-6 py-3 bg-gray-300 rounded-lg">
                            Batal
                        </a>

                        <button type="submit" class="px-6 py-3 bg-[#14B8A6] text-white rounded-lg">
                            Simpan Unit
                        </button>
                    </div>
                </form>

            </section>
        </div>
    </main>
@endsection

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        let lat = -5.1195369;
        let lng = 119.5033523;

        const map = L.map('addMap').setView([lat, lng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        const marker = L.marker([lat, lng], {
            draggable: true
        }).addTo(map);
        updateLatLng(lat, lng);

        marker.on('dragend', e => updateLatLng(e.target.getLatLng().lat, e.target.getLatLng().lng));
        map.on('click', e => {
            marker.setLatLng(e.latlng);
            updateLatLng(e.latlng.lat, e.latlng.lng);
        });

        function updateLatLng(lat, lng) {
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
        }

        // VALIDASI
        document.getElementById('unitForm').addEventListener('submit', function(e) {
            let valid = true;

            document.querySelectorAll('.required').forEach(f => {
                if (!f.value) valid = false;
            });

            if (document.querySelectorAll('.jenis-layanan-checkbox:checked').length === 0) {
                valid = false;
            }

            if (!valid) {
                e.preventDefault();
                document.getElementById('clientError').classList.remove('hidden');
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
        });
    });
</script>
