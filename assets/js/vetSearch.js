//  <!-- Leaflet CSS/JS -->
    // <script src="../assets/js/gsap.min.js"></script> 
    // <script src="../assets/js/script.js"></script> 
    // <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script> 
  
        // =======================
        // DONNEES PASSEES DEPUIS PHP
        // =======================
        // const veterinaireData = <?= json_encode($veterinaires) ?>;

        // =======================
        // INITIALISATION DE LA MAP
        // =======================
        const map = L.map('map').setView([46.8, 2.3], 6);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // =======================
        // ICONES
        // =======================
        const defaultIcon = L.icon({
            iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png'
        });

        const selectedIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png'
        });

        // =======================
        // VARIABLES
        // =======================
        let currentSelectedMarker = null;
        const allMarkers = [];

        // =======================
        // RESET FUNCTION
        // =======================
        function resetSelection() {
            if (currentSelectedMarker) {
                currentSelectedMarker.setIcon(defaultIcon);
                currentSelectedMarker = null;
            }

            document.querySelectorAll('.card-vet').forEach(card => {
                card.style.display = 'block';
            });
        }

        // =======================
        // CREATION DES MARKERS
        // =======================
        veterinaireData.forEach(vet => {
            if (!vet.latitude || !vet.longitude) return;

            const lat = parseFloat(vet.latitude);
            const lng = parseFloat(vet.longitude);

            if (isNaN(lat) || isNaN(lng)) return;

            const marker = L.marker([lat, lng], { icon: defaultIcon }).addTo(map);
            allMarkers.push(marker);

            marker.on('click', (e) => {
                L.DomEvent.stopPropagation(e);

                if (currentSelectedMarker) {
                    currentSelectedMarker.setIcon(defaultIcon);
                }

                marker.setIcon(selectedIcon);
                currentSelectedMarker = marker;

                document.querySelectorAll('.card-vet').forEach(card => card.style.display = 'none');

                const selectedCard = document.getElementById(`vet-${vet.id}`);
                if (selectedCard) {
                    selectedCard.style.display = 'block';
                    selectedCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }

                map.flyTo([lat, lng], 14, { duration: 1.0 });
            });
        });

        // =======================
        // ZOOM AUTO AU CHARGEMENT
        // =======================
        if (allMarkers.length > 0) {
            const group = new L.featureGroup(allMarkers);
            map.fitBounds(group.getBounds().pad(0.2));
        }

        // =======================
        // RESET AU CLIC SUR LA MAP
        // =======================
        map.on('click', (e) => {
            if (e.originalEvent.target.closest('.leaflet-marker-icon')) return;
            resetSelection();
        });
  