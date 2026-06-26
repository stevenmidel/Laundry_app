@extends('layouts.user.app')

@section('title', 'Temukan Layanan Laundry')

@section('content')

    {{-- ================= LEAFLET CSS ================= --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        .leaflet-pane,
        .leaflet-top,
        .leaflet-bottom,
        .leaflet-control {
            z-index: 10 !important;
        }

        #mainMap {
            height: 420px;
            width: 100%;
            background: #e5e7eb;
        }

        input[type=range] {
            accent-color: #14B8A6;
        }

        .leaflet-container {
            z-index: 1 !important;
        }

        .badge-jarak {
            position: absolute;
            bottom: 8px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.65);
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 12px;
            border-radius: 999px;
            white-space: nowrap;
            z-index: 999;
            pointer-events: none;
        }

        .map-wrapper.is-fullscreen {
            position: fixed !important;
            top: 0;
            left: 0;
            width: 100vw !important;
            height: 100vh !important;
            z-index: 9999;
            border-radius: 0 !important;
        }

        .map-wrapper.is-fullscreen>div[id^="rmap-"] {
            height: 100% !important;
        }

        .btn-fullscreen {
            position: absolute;
            top: 8px;
            right: 8px;
            z-index: 999;
            background: white;
            border: 2px solid rgba(0, 0, 0, 0.2);
            border-radius: 6px;
            width: 30px;
            height: 30px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
        }

        .btn-fullscreen:hover {
            background: #f4f4f4;
        }
    </style>

    <section class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-10 xl:px-14 py-16 pt-[72px]">

        {{-- HEADER --}}
        <div class="mb-10">
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#14B8A6]">
                Temukan Layanan Laundry Terdekat
            </h1>
            <p class="text-gray-500 mt-2 max-w-2xl">
                Sesuaikan filter pencarian dan temukan laundry terbaik di sekitar Anda
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            {{-- ================= FILTER ================= --}}
            <aside class="lg:col-span-3 bg-white rounded-2xl shadow-lg p-6 space-y-6 lg:sticky lg:top-28 h-fit">

                <h2 class="text-lg font-semibold">🔍 Filter Pencarian</h2>

                {{-- Radius --}}
                <div>
                    <label class="flex justify-between text-sm font-semibold mb-2">
                        <span>Radius</span>
                        <span class="text-[#14B8A6]"><span id="radiusValue">5</span> km</span>
                    </label>
                    <input id="radiusRange" type="range" min="1" max="15" value="5" class="w-full">
                </div>

                {{-- Rating --}}
                <div>
                    <label class="flex justify-between text-sm font-semibold mb-2">
                        <span>Rating</span>
                        <span class="text-[#F97316]">⭐ <span id="ratingValue">4.0</span></span>
                    </label>
                    <input id="ratingRange" type="range" min="1" max="5" step="0.5" value="4"
                        class="w-full">
                </div>

                {{-- Harga --}}
                <div>
                    <label class="text-sm font-semibold mb-2 block">Rentang Harga</label>
                    <div class="flex gap-2">
                        <input id="minHarga" type="number" max="30000" min="0"
                            class="w-full border rounded-lg px-3 py-2" placeholder="Min">
                        <input id="maxHarga" type="number" max="30000" min="0"
                            class="w-full border rounded-lg px-3 py-2" placeholder="Max">
                    </div>
                </div>

                {{-- Jenis --}}
                <div>
                    <label class="text-sm font-semibold mb-2 block">Jenis Layanan</label>
                    <div class="space-y-2">

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="jenis[]" value="Cuci Basah">
                            Cuci Basah
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="jenis[]" value="Cuci Kering">
                            Cuci Kering
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="jenis[]" value="Cuci Setrika">
                            Cuci Setrika
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="jenis[]" value="Setrika Saja">
                            Setrika Saja
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="jenis[]" value="Dry Cleaning">
                            Dry Cleaning
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="jenis[]" value="Laundry Express">
                            Laundry Express
                        </label>

                    </div>
                </div>

                <button id="btnFilter"
                    class="w-full bg-[#14B8A6] text-white py-3 rounded-xl font-semibold hover:bg-[#0D9488] transition">
                    Terapkan Filter
                </button>

            </aside>

            {{-- ================= KONTEN KANAN ================= --}}
            <div class="lg:col-span-9 space-y-10">

                {{-- MAP UTAMA --}}
                <div class="bg-white rounded-2xl shadow-lg p-5">
                    <h2 class="font-semibold mb-4">Peta Laundry</h2>
                    <div class="relative overflow-hidden rounded-xl">
                        <div id="mainMap"></div>
                    </div>
                </div>

                {{-- HASIL REKOMENDASI --}}
                <div id="recommendationResult" class="bg-white rounded-2xl shadow-lg p-10 text-center text-gray-400 italic">
                    Silakan gunakan filter untuk mendapatkan rekomendasi laundry
                </div>

            </div>
        </div>
    </section>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            /* ============================================================
             * 1. FILTER UI (Radius & Rating)
             * ============================================================ */
            const radiusRange = document.getElementById('radiusRange');
            const radiusValue = document.getElementById('radiusValue');
            const ratingRange = document.getElementById('ratingRange');
            const ratingValue = document.getElementById('ratingValue');

            if (radiusRange) {
                radiusValue.textContent = radiusRange.value;
                radiusRange.addEventListener('input', () => {
                    radiusValue.textContent = radiusRange.value;
                });
            }

            if (ratingRange) {
                ratingValue.textContent = parseFloat(ratingRange.value).toFixed(1);
                ratingRange.addEventListener('input', () => {
                    ratingValue.textContent = parseFloat(ratingRange.value).toFixed(1);
                });
            }

            /* ============================================================
             * 2. STATE LOKASI USER
             * ============================================================ */
            let userLat = null;
            let userLng = null;

            /* ============================================================
             * 3. MAIN MAP
             * ============================================================ */
            const mainMap = L.map('mainMap').setView([-5.147665, 119.432732], 12);
            const markersLayer = L.layerGroup().addTo(mainMap);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(mainMap);

            /* ============================================================
             * 4. GEOLOCATION USER
             * ============================================================ */
            navigator.geolocation.getCurrentPosition(
                pos => {
                    userLat = pos.coords.latitude;
                    userLng = pos.coords.longitude;

                    mainMap.setView([userLat, userLng], 13);

                    L.marker([userLat, userLng], {
                            icon: buatIcon('#14B8A6', '📍')
                        })
                        .addTo(mainMap)
                        .bindPopup('<b>Lokasi Anda</b>')
                        .openPopup();
                },
                () => alert('Izin lokasi diperlukan')
            );

            /* ============================================================
             * 5. LOAD SEMUA LAUNDRY (AWAL)
             * ============================================================ */
            fetch("{{ route('user.maps.laundry') }}")
                .then(r => r.json())
                .then(data => {
                    markersLayer.clearLayers();
                    data.forEach(u => {
                        L.marker([u.latitude, u.longitude], {
                                icon: buatIcon('#F97316', '👕')
                            })
                            .addTo(markersLayer)
                            .bindTooltip(u.nama_laundry);
                    });
                });

            /* ============================================================
             * 6. HELPER ICON
             * ============================================================ */
            function buatIcon(bg, emoji) {
                return L.divIcon({
                    html: `
                        <div style="
                            background:${bg};
                            color:#fff;
                            border-radius:50%;
                            width:32px;
                            height:32px;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            font-size:15px;
                            border:2px solid #fff;
                            box-shadow:0 2px 6px rgba(0,0,0,.4);
                        ">${emoji}</div>
                    `,
                    className: '',
                    iconSize: [32, 32],
                    iconAnchor: [16, 16]
                });
            }

            /* ============================================================
             * 7. HELPER FULLSCREEN
             * ============================================================ */
            function toggleFullscreen(id, map) {
                const wrapper = document.getElementById('mapwrap-' + id);
                const btn = document.getElementById('btnfs-' + id);

                const isFs = wrapper.classList.toggle('is-fullscreen');
                btn.textContent = isFs ? '✕' : '⛶';

                setTimeout(() => map.invalidateSize(), 50);
            }

            /* ============================================================
             * 8. MINI MAP (dengan rute OSRM)
             * ============================================================ */
            function initMiniMap(uid, laundryLat, laundryLng, nameLaundry) {
                const userPoint = L.latLng(userLat, userLng);
                const laundryPoint = L.latLng(laundryLat, laundryLng);

                const map = L.map('rmap-' + uid, {
                    zoomControl: true,
                    scrollWheelZoom: false
                }).setView(userPoint, 14);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap'
                }).addTo(map);

                L.marker(userPoint, {
                        icon: buatIcon('#14B8A6', '📍')
                    })
                    .addTo(map)
                    .bindPopup('Lokasi Anda');

                L.marker(laundryPoint, {
                        icon: buatIcon('#F97316', '👕')
                    })
                    .addTo(map)
                    .bindPopup(nameLaundry);

                // Rute OSRM (visual saja, tanpa jarak)
                fetch(
                        `https://router.project-osrm.org/route/v1/driving/${userLng},${userLat};${laundryLng},${laundryLat}?overview=full&geometries=geojson`
                    )
                    .then(r => r.json())
                    .then(d => {
                        const coords = d.routes[0].geometry.coordinates.map(c => [c[1], c[0]]);
                        const line = L.polyline(coords, {
                            color: '#14B8A6',
                            weight: 4
                        }).addTo(map);
                        map.fitBounds(line.getBounds(), {
                            padding: [30, 30]
                        });
                    })
                    .catch(() => {
                        // Fallback garis lurus
                        const line = L.polyline([userPoint, laundryPoint], {
                            color: '#F97316',
                            dashArray: '6,6'
                        }).addTo(map);
                        map.fitBounds(line.getBounds(), {
                            padding: [30, 30]
                        });
                    });

                document.getElementById('btnfs-' + uid)
                    .addEventListener('click', () => toggleFullscreen(uid, map));

                setTimeout(() => map.invalidateSize(), 400);
            }

            // Rentang Harga
            const minHarga = document.getElementById('minHarga');
            const maxHarga = document.getElementById('maxHarga');

            function batasiHarga(input) {
                if (input.value > 30000) {
                    input.value = 30000;
                }
            }

            minHarga.addEventListener('input', () => batasiHarga(minHarga));
            maxHarga.addEventListener('input', () => batasiHarga(maxHarga));

            /* ============================================================
             * 9. SUBMIT FILTER & RENDER REKOMENDASI
             * ============================================================ */
            document.getElementById('btnFilter').addEventListener('click', () => {

                if (!userLat || !userLng) {
                    return alert('Lokasi belum tersedia');
                }

                const jenis = [...document.querySelectorAll('input[name="jenis[]"]:checked')]
                    .map(el => el.value);

                if (jenis.length === 0) {
                    alert('Silakan pilih minimal 1 jenis layanan');
                    return;
                }

                const resultContainer = document.getElementById('recommendationResult');
                resultContainer.innerHTML = '🔄 Mencari rekomendasi...';

                fetch("{{ route('user.temukan.rekomendasi') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            latitude: userLat,
                            longitude: userLng,
                            radius: radiusRange.value,
                            rating: ratingRange.value,
                            harga_min: document.getElementById('minHarga').value || null,
                            harga_max: document.getElementById('maxHarga').value || null,
                            jenis: jenis
                        })
                    })
                    .then(r => r.json())
                    .then(data => {

                        if (!data.length) {
                            resultContainer.innerHTML =
                                '<p class="text-center text-gray-400 italic py-10">Tidak ada laundry yang sesuai dengan filter Anda.</p>';
                            return;
                        }

                        // ---- BUILD HTML ----
                        let html = '<div class="space-y-6">';

                        data.forEach((item, idx) => {
                            const uid = 'r' + idx;
                            const gmaps =
                                `https://www.google.com/maps/dir/?api=1&origin=${userLat},${userLng}&destination=${item.latitude},${item.longitude}`;

                            const bintangPenuh = '★'.repeat(Math.round(item.rating));
                            const bintangKosong = '☆'.repeat(5 - Math.round(item.rating));
                            const badgeJenis = item.jenis_layanan
                                .map(j =>
                                    `<span class="px-3 py-1 text-xs bg-[#14B8A6]/10 text-[#14B8A6] rounded-full">${j}</span>`
                                )
                                .join('');

                            html += `
                            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

                                <!-- HEADER CARD -->
                                <div class="px-6 pt-5 pb-4 border-b flex justify-between items-start">
                                    <div>
                                        <h3 class="text-lg font-bold text-[#14B8A6] leading-tight">
                                            ${idx + 1}. ${item.nama_laundry}
                                        </h3>
                                        <div class="flex items-center gap-1 mt-1">
                                            <span class="text-[#14B8A6] text-sm">${bintangPenuh}${bintangKosong}</span>
                                            <span class="text-gray-500 text-xs">(${parseFloat(item.rating).toFixed(1)})</span>
                                        </div>
                                    </div>
                                    <span class="text-xs font-semibold bg-[#14B8A6]/10 text-[#14B8A6] px-3 py-1 rounded-full whitespace-nowrap">
                                        📍 ${item.jarak.toFixed(1)} km
                                    </span>
                                </div>

                                <!-- BODY -->
                                <div class="grid md:grid-cols-2">

                                    <!-- MINI MAP -->
                                    <div id="mapwrap-${uid}" class="map-wrapper relative" style="height:240px">
                                        <div id="rmap-${uid}" style="height:100%;width:100%;"></div>
                                        <button id="btnfs-${uid}" class="btn-fullscreen">⛶</button>
                                    </div>

                                    <!-- INFO -->
                                    <div class="p-6 space-y-3 text-sm text-gray-500">
                                        <div>📍 ${item.alamat}</div>
                                        <div>💰 Rp ${Number(item.harga).toLocaleString('id-ID')}</div>
                                        <div class="flex flex-wrap gap-2">${badgeJenis}</div>
                                        <a href="${gmaps}" target="_blank"
                                            class="inline-block mt-3 bg-[#14B8A6] text-white px-5 py-2 rounded-xl font-semibold hover:bg-[#0D9488] transition">
                                            🗺 Buka di Google Maps
                                        </a>
                                    </div>

                                </div>
                            </div>
                        `;
                        });

                        html += '</div>';
                        resultContainer.innerHTML = html;

                        // ---- INIT MINI MAPS setelah DOM tersedia ----
                        // BUG FIX: requestAnimationFrame memastikan elemen sudah dirender
                        // sebelum Leaflet mencoba mengambil dimensi container-nya
                        requestAnimationFrame(() => {
                            data.forEach((item, idx) => {
                                initMiniMap('r' + idx, item.latitude, item.longitude,
                                    item.nama_laundry);
                            });
                        });
                    })
                    .catch(() => {
                        resultContainer.innerHTML =
                            '<p class="text-center text-red-400 italic py-10">Terjadi kesalahan saat mengambil data. Silakan coba lagi.</p>';
                    });
            });

        }); // end DOMContentLoaded
    </script>

@endsection
