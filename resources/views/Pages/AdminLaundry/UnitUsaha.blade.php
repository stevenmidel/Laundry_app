@extends('layouts.AdminLaundry.app')

@section('title', 'Unit Usaha Saya')

{{-- ===================== LEAFLET CSS ===================== --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

@section('content')

    @include('partials.AdminLaundry.Navbar')
    @include('partials.AdminLaundry.Sidebar')

    <main class="pt-[72px] pl-64 min-h-screen bg-[#F9FAFB]">
        <div class="p-10 space-y-10">

            {{-- ===================== ALERT SUCCESS ===================== --}}
            @if (session('success'))
                <div id="successAlert"
                    class="bg-green-100 border border-green-300 text-green-800 px-6 py-4 rounded-xl shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold">
                            {{ session('success') }}
                        </span>

                        <button onclick="document.getElementById('successAlert').remove()"
                            class="text-green-700 hover:text-green-900 font-bold text-lg">
                            ✕
                        </button>
                    </div>
                </div>
            @endif

            {{-- ===================== HEADER ===================== --}}
            <div class="flex items-center justify-between">
                <h1 class="text-4xl font-extrabold text-[#14B8A6] font-manrope">
                    Unit Usaha Saya
                </h1>

                <a href="{{ route('admin.laundry.unit.tambah') }}"
                    class="px-6 py-3 rounded-lg bg-[#0EA5E9] text-white font-semibold
                    hover:bg-[#0284C7] transition shadow-md">
                    + Tambah Unit
                </a>
            </div>

            {{-- ===================== UNIT CARD ===================== --}}
            @foreach ($units as $unit)
                <section class="bg-white rounded-2xl shadow-md p-8">

                    <h2 class="text-2xl font-bold text-[#111827] mb-6">
                        {{ $unit->nama_laundry }}
                    </h2>

                    {{-- RATING --}}
                    <div>
                        <p class="font-semibold">Rating Oleh Administrator Berdasarkan Google Maps</p>
                        <div class="flex items-center gap-2 mt-1">
                            @if ($unit->rating)
                                <span class="text-yellow-400 text-lg">
                                    {!! str_repeat('★', floor($unit->rating)) !!}
                                    {!! str_repeat('☆', 5 - floor($unit->rating)) !!}
                                </span>
                                <span class="text-gray-600 text-sm">
                                    {{ number_format($unit->rating, 1) }} / 5
                                </span>
                            @else
                                <span class="italic text-gray-500 text-sm">
                                    Menunggu Rating dari Administrator
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-8">

                        {{-- KIRI: DETAIL --}}
                        <div class="space-y-4 text-sm">

                            <div>
                                <p class="font-semibold">Alamat</p>
                                <p>{{ $unit->nama_jalan }}</p>
                            </div>

                            <div>
                                <p class="font-semibold">Harga</p>
                                <p>Rp {{ number_format($unit->harga, 0, ',', '.') }} / Kg</p>
                            </div>

                            <div>
                                <p class="font-semibold">Jenis Layanan</p>
                                <p>{{ $unit->jenis_layanan }}</p>
                            </div>

                            {{-- JAM OPERASIONAL --}}
                            <div>
                                <p class="font-semibold">Jam Operasional</p>
                                <div class="mt-1 space-y-1">
                                    <p>
                                        <span class="font-medium">Senin – Jumat:</span>
                                        {{ $unit->weekday_open }} – {{ $unit->weekday_close }}
                                    </p>
                                    <p>
                                        <span class="font-medium">Sabtu – Minggu:</span>
                                        {{ $unit->weekend_open }} – {{ $unit->weekend_close }}
                                    </p>
                                </div>
                            </div>

                            <div>
                                <p class="font-semibold">Keterangan</p>
                                <p>{{ $unit->keterangan ?? '-' }}</p>
                            </div>

                            {{-- TOMBOL --}}
                            <div class="pt-4 flex gap-4">
                                <form action="{{ route('admin.laundry.unit.destroy', $unit->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus unit ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-5 py-2 rounded-lg bg-red-500 text-white font-semibold hover:bg-red-600">
                                        Hapus
                                    </button>
                                </form>

                                <a href="{{ route('admin.laundry.unit.edit', $unit->id) }}"
                                    class="px-5 py-2 rounded-lg bg-[#14B8A6] text-white font-semibold hover:bg-[#0F766E]">
                                    Edit
                                </a>
                            </div>

                        </div>

                        {{-- KANAN: MAP --}}
                        <div class="w-full h-[350px] rounded-xl overflow-hidden shadow-md">
                            <div id="unitMap{{ $unit->id }}" class="w-full h-full"></div>
                        </div>

                    </div>
                </section>
            @endforeach

        </div>
    </main>

@endsection


{{-- ===================== LEAFLET JS ===================== --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        // AUTO HIDE ALERT 5 DETIK
        const alertBox = document.getElementById('successAlert');
        if (alertBox) {
            setTimeout(() => {
                alertBox.classList.add('opacity-0');
                setTimeout(() => alertBox.remove(), 500);
            }, 5000);
        }

        @foreach ($units as $unit)
            const map{{ $unit->id }} = L.map('unitMap{{ $unit->id }}', {
                scrollWheelZoom: false,
                touchZoom: false,
                doubleClickZoom: false,
                boxZoom: false,
                keyboard: false,
                tap: false
            }).setView([{{ $unit->latitude }}, {{ $unit->longitude }}], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map{{ $unit->id }});

            L.marker([{{ $unit->latitude }}, {{ $unit->longitude }}])
                .addTo(map{{ $unit->id }})
                .bindPopup(`
                    <b>{{ $unit->nama_laundry }}</b><br>
                    {{ $unit->nama_jalan }}
                `);
        @endforeach
    });
</script>
