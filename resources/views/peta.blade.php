@extends('layouts.public')

@section('title', 'Peta Persebaran UMKM')

@section('content')
<div class="bg-slate-50 py-10">
    <div class="container mx-auto px-4">
        <div class="mb-8">
            <h2 class="text-3xl font-extrabold text-slate-800">Sistem Informasi Geografis (GIS)</h2>
            <p class="text-slate-500 mt-2">Peta interaktif persebaran lokasi operasional Usaha Mikro, Kecil, dan Menengah (UMKM) binaan aktif di wilayah Kabupaten Sumba Barat Daya.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div id="map" class="w-full h-[600px] z-10 relative"></div>
        </div>
        
        <div class="mt-6 flex flex-wrap gap-4 text-sm text-slate-600">
            <div class="flex items-center space-x-2">
                <span class="w-4 h-4 bg-blue-500 rounded-full inline-block"></span>
                <span>Titik UMKM Terdaftar</span>
            </div>
            <div class="flex items-center space-x-2 text-xs">
                <span>*Data koordinat diakses melalui API integrasi <em>Satu Data Daerah</em>.</span>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Inisialisasi Peta, Set Center ke Tambolaka Sumba Barat Daya
        var map = L.map('map').setView([-9.4124, 119.2312], 12);

        // Tambahkan Tile Layer dari OpenStreetMap (Gratis & Open Source)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors | Pemerintah Kab. SBD'
        }).addTo(map);

        // Ambil data dari API GeoJSON kita
        fetch('/api/gis/smes')
            .then(response => response.json())
            .then(data => {
                // Konversi data GeoJSON ke layer Peta
                L.geoJSON(data, {
                    onEachFeature: function (feature, layer) {
                        // Konten Popup saat pin diklik
                        let popupContent = `
                            <div class="p-2">
                                <h4 class="font-bold text-gov-blue mb-1">${feature.properties.name}</h4>
                                <p class="text-xs text-slate-600 mb-2 border-b pb-2">${feature.properties.sector}</p>
                                <p class="text-xs"><strong>Pemilik:</strong> ${feature.properties.owner}</p>
                                <p class="text-xs"><strong>Alamat:</strong> ${feature.properties.address}</p>
                            </div>
                        `;
                        layer.bindPopup(popupContent);
                    }
                }).addTo(map);
            })
            .catch(error => console.error('Error fetching GIS data:', error));
    });
</script>
@endsection