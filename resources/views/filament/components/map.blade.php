<div
    id="map"
    class="w-full h-[400px] border-4 border-[var(--primary-200)] rounded-[10px]"
></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const map = L.map('map').setView(
        [{{ $lat }}, {{ $lng }}],
        18
    );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const customIcon = L.icon({
        iconUrl: '/marker.png',
        iconSize: [40, 40],
        iconAnchor: [20, 40],
    });

    L.marker([{{ $lat }}, {{ $lng }}], { icon: customIcon })
        .addTo(map);
});
</script>