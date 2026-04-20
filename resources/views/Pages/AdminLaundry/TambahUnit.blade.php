@extends('layouts.AdminLaundry.app')

@section('title', 'Tambah Unit Usaha')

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

    @include('partials.AdminLaundry.Navbar')
    @include('partials.AdminLaundry.Sidebar')

    <main class="pt-[72px] pl-64 min-h-screen bg-[#F9FAFB]">
        <div class="p-10 space-y-10 max-w-4xl">

            <h1 class="text-4xl font-extrabold text-[#14B8A6] font-manrope">
                Tambah Unit Usaha
            </h1>

            <section class="bg-white rounded-2xl shadow-md p-8">

                {{-- ================= ALERT BACKEND ================= --}}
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

                {{-- ================= ALERT FRONTEND ================= --}}
                <div id="clientError" class="hidden mb-6 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                    Mohon lengkapi semua field wajib sebelum menyimpan data.
                </div>

                <form id="unitForm" method="POST" action="{{ route('admin.laundry.unit.store') }}"
                    enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    {{-- NAMA --}}
                    <div>
                        <label class="block text-sm font-semibold mb-2">Nama Layanan Laundry</label>
                        <input type="text" name="nama_laundry" class="required w-full px-4 py-3 rounded-lg border"
                            placeholder="Contoh: Laundry Bersih Sejahtera">
                    </div>

                    {{-- FOTO --}}
                    <div>
                        <label class="block text-sm font-semibold mb-2">Foto Laundry</label>
                        <input type="file" name="foto_laundry" class="required block w-full border rounded-lg px-4 py-3">
                    </div>

                    {{-- ALAMAT --}}
                    <div>
                        <label class="block text-sm font-semibold mb-2">Nama Jalan</label>
                        <input type="text" name="nama_jalan" class="required w-full px-4 py-3 rounded-lg border"
                            placeholder="Contoh: Jl. Merdeka No. 21">
                    </div>

                    {{-- MAP --}}
                    <div>
                        <label class="block text-sm font-semibold mb-2">Pilih Lokasi Laundry</label>
                        <div class="w-full h-[350px] rounded-xl overflow-hidden shadow-md">
                            <div id="addMap" class="w-full h-full"></div>
                        </div>
                    </div>

                    <input type="hidden" name="latitude" id="latitude" class="required">
                    <input type="hidden" name="longitude" id="longitude" class="required">

                    {{-- HARGA --}}
                    <div>
                        <label class="block text-sm font-semibold mb-2">Harga (Rp)</label>
                        <input type="number" name="harga" class="required w-full px-4 py-3 rounded-lg border"
                            placeholder="8000">
                    </div>

                    {{-- JENIS --}}
                    <div>
                        <label class="block text-sm font-semibold mb-2">Jenis Layanan</label>
                        <select name="jenis_layanan" class="required w-full px-4 py-3 rounded-lg border">
                            <option value="">-- Pilih --</option>
                            <option value="Kiloan">Kiloan</option>
                            <option value="Satuan">Satuan</option>
                            <option value="Express Komplit">Express Komplit</option>
                            <option value="Express Hanya Cuci">Express Hanya Cuci</option>
                            <option value="Cuci Saja">Cuci Saja</option>
                            <option value="Cuci Setrika">Cuci Setrika</option>
                        </select>
                    </div>

                    {{-- JAM --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="time" name="weekday_open" class="required px-4 py-3 border rounded-lg">
                        <input type="time" name="weekday_close" class="required px-4 py-3 border rounded-lg">
                        <input type="time" name="weekend_open" class="required px-4 py-3 border rounded-lg">
                        <input type="time" name="weekend_close" class="required px-4 py-3 border rounded-lg">
                    </div>

                    {{-- KETERANGAN --}}
                    <textarea name="keterangan" class="w-full px-4 py-3 border rounded-lg" placeholder="Keterangan tambahan"></textarea>

                    {{-- ACTION --}}
                    <div class="pt-6 flex justify-between">
                        <a href="{{ route('admin.laundry.unit.index') }}" class="px-6 py-3 bg-gray-300 rounded-lg">
                            Batal
                        </a>

                        <button type="submit" class="px-6 py-3 bg-[#14B8A6] text-white rounded-lg hover:bg-[#0F766E]">
                            Simpan Unit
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

        // ================= MAP =================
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

        // ================= VALIDASI FRONTEND =================
        document.getElementById('unitForm').addEventListener('submit', function(e) {
            let valid = true;
            document.querySelectorAll('.required').forEach(field => {
                if (!field.value) {
                    field.classList.add('border-red-500');
                    valid = false;
                } else {
                    field.classList.remove('border-red-500');
                }
            });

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
