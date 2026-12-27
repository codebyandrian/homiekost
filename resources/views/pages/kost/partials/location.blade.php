@php
    $lat = $kost->latitude ?? -6.9826;
    $lng = $kost->longitude ?? 110.4091;
    $fullAddress = trim($kost->address . ', ' . $kost->city, ', ');
    $mapsQuery = urlencode($kost->name . ' ' . $fullAddress);
@endphp

<!-- Leaflet CSS & JS (Gratis tanpa API Key) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

<div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-xs space-y-5">
    <div>
        <h3 class="text-lg font-bold text-gray-900">Lokasi</h3>
        <div class="mt-2.5 space-y-1.5 text-xs sm:text-sm text-gray-600">
            <p class="leading-relaxed">
                <strong class="text-gray-900 font-bold">Alamat:</strong> {{ $fullAddress }}
            </p>
            @if(!empty($kost->landmark) || !empty($kost->patokan))
                <p class="leading-relaxed">
                    <strong class="text-gray-900 font-bold">Patokan:</strong> {{ $kost->landmark ?? $kost->patokan }}
                </p>
            @else
                <p class="leading-relaxed">
                    <strong class="text-gray-900 font-bold">Patokan:</strong> Area strategis dekat kampus, minimarket, dan akses transportasi umum {{ $kost->city }}.
                </p>
            @endif
        </div>
    </div>

    <!-- Container Peta Interaktif Leaflet -->
    <div class="relative rounded-2xl overflow-hidden border border-gray-200 shadow-2xs z-0">
        <div id="kost-map-{{ $kost->id }}" class="w-full h-64 sm:h-80 z-0"></div>
    </div>

    <!-- Tombol Aksi Navigasi -->
    <div class="flex flex-wrap items-center gap-3 pt-1">
        <a href="https://www.google.com/maps/dir/?api=1&destination={{ $lat }},{{ $lng }}"
           target="_blank"
           rel="noopener noreferrer"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-white hover:bg-gray-50 text-gray-800 font-bold text-xs rounded-xl border border-gray-200 shadow-2xs transition">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-primary-500">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
            </svg>
            <span>Petunjuk Arah</span>
        </a>

        <a href="https://www.google.com/maps/search/?api=1&query={{ $mapsQuery }}"
           target="_blank"
           rel="noopener noreferrer"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-white hover:bg-gray-50 text-gray-800 font-bold text-xs rounded-xl border border-gray-200 shadow-2xs transition">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-gray-600">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
            </svg>
            <span>Buka di Google Maps</span>
        </a>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const lat = {{ $lat }};
        const lng = {{ $lng }};
        const mapId = 'kost-map-{{ $kost->id }}';

        if (document.getElementById(mapId) && typeof L !== 'undefined') {
            const map = L.map(mapId, {
                scrollWheelZoom: false
            }).setView([lat, lng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            const marker = L.marker([lat, lng]).addTo(map);
            marker.bindPopup(`
                <div style="text-align: center; padding: 2px 4px;">
                    <strong style="font-size: 12px; color: #111827;">{{ addslashes($kost->name) }}</strong><br>
                    <span style="font-size: 11px; color: #6b7280;">{{ addslashes($kost->city) }}</span>
                </div>
            `).openPopup();
        }
    });
</script>