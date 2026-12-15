(() => {
    const centreHavre = [49.4944, 0.1079];
    const zoomInitial = 13;
    const carte = L.map('carte', { zoomControl: false }).setView(centreHavre, zoomInitial);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(carte);

    const agrandir = document.querySelector('[data-carte="agrandir"]');
    const reduire = document.querySelector('[data-carte="reduire"]');
    const recentrer = document.querySelector('[data-carte="recentrer"]');

    agrandir.addEventListener('click', () => carte.zoomIn());
    reduire.addEventListener('click', () => carte.zoomOut());
    recentrer.addEventListener('click', () => carte.setView(centreHavre, zoomInitial));

    function actualiserCommandes() {
        agrandir.disabled = carte.getZoom() >= carte.getMaxZoom();
        reduire.disabled = carte.getZoom() <= carte.getMinZoom();
    }

    carte.on('zoomend', actualiserCommandes);
    actualiserCommandes();
})();
