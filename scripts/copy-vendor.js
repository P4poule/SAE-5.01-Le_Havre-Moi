// Copie les dépendances front-end dans public/assets/vendor,
// seul dossier accessible par le navigateur dans CodeIgniter.
const fs = require('fs');
const path = require('path');

const root = path.join(__dirname, '..');
const dest = path.join(root, 'public', 'assets', 'vendor');

const copies = [
  ['node_modules/leaflet/dist', 'leaflet'],
  ['node_modules/leaflet/LICENSE', 'leaflet/LICENSE'],
  ['node_modules/leaflet.markercluster/dist', 'leaflet.markercluster'],
  ['node_modules/leaflet.markercluster/MIT-LICENCE.txt', 'leaflet.markercluster/MIT-LICENCE.txt'],
  ['node_modules/bootstrap/dist/css/bootstrap.min.css', 'bootstrap/css/bootstrap.min.css'],
  ['node_modules/bootstrap/dist/css/bootstrap.min.css.map', 'bootstrap/css/bootstrap.min.css.map'],
  ['node_modules/bootstrap/dist/js/bootstrap.bundle.min.js', 'bootstrap/js/bootstrap.bundle.min.js'],
  ['node_modules/bootstrap/dist/js/bootstrap.bundle.min.js.map', 'bootstrap/js/bootstrap.bundle.min.js.map'],
  ['node_modules/bootstrap-icons/font', 'bootstrap-icons'],
];

for (const [from, to] of copies) {
  const src = path.join(root, from);
  const target = path.join(dest, to);
  fs.mkdirSync(path.dirname(target), { recursive: true });
  fs.cpSync(src, target, { recursive: true });
  console.log(`copié : ${from} -> public/assets/vendor/${to}`);
}
