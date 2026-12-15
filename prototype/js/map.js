
/* Municipal Library - Interactive Map */

// Library coordinates
const libraryLocation = [38.245144, 21.732933];

// Create map
const map = L.map('library-map').setView(libraryLocation, 17);

// Add OpenStreetMap
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Add marker
const libraryMarker = L.marker(libraryLocation).addTo(map);

// Show information when marker is clicked
libraryMarker.bindPopup(`
    <strong>Δημοτική Βιβλιοθήκη Πατρών</strong><br>
    Μαιζώνος 110<br>
    Πάτρα, 26221
`);
