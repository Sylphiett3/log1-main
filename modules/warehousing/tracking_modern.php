<?php
// Expects $canEdit and $canDelete from parent controller (smart_warehousing.php)
?>
<div class="mb-6 flex justify-between items-center">
  <h2 class="text-2xl font-bold text-gray-900">Shipment Tracking</h2>
  <div class="flex space-x-3">
    <button onclick="loadTracking()" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
      <i class="fas fa-sync-alt mr-2"></i>Refresh
    </button>
    <button id="whMapToggleBtn" onclick="toggleWhMap()" class="px-4 py-2 border border-gray-300 text-gray-800 rounded-lg font-medium hover:bg-gray-100 transition-colors">
      Show Map
    </button>
    <?php if ($canEdit): ?>
    <button onclick="openAddTrackingModal()" class="bg-green-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-600 transition-colors">
      <i class="fas fa-plus mr-2"></i>Add Shipment
    </button>
    <?php endif; ?>
  </div>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
  <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-blue-600">Total Shipments</p>
        <p id="trkTotal" class="text-2xl font-bold text-blue-900">—</p>
      </div>
      <i class="fas fa-shipping-fast text-blue-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-yellow-600">Processing</p>
        <p id="trkProcessing" class="text-2xl font-bold text-yellow-900">—</p>
      </div>
      <i class="fas fa-cogs text-yellow-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-green-50 border border-green-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-green-600">In Transit</p>
        <p id="trkTransit" class="text-2xl font-bold text-green-900">—</p>
      </div>
      <i class="fas fa-truck-moving text-green-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-purple-600">Delivered</p>
        <p id="trkDelivered" class="text-2xl font-bold text-purple-900">—</p>
      </div>
      <i class="fas fa-check-circle text-purple-500 text-xl"></i>
    </div>
  </div>
</div>

<div id="whMapSection" class="bg-white rounded-lg border border-gray-200 overflow-hidden mb-6 hidden">
  <div id="whTrackingMap" style="height:420px"></div>
  </div>

<!-- Tracking Table -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
  <div class="overflow-x-auto">
    <table id="tracking-table" class="w-full">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tracking #</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Origin</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Destination</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Location</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ETA</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actual</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
        </tr>
      </thead>
      <tbody id="tracking-tbody" class="bg-white divide-y divide-gray-200"></tbody>
    </table>
  </div>
</div>

<!-- Add/Edit Modal -->
<div id="trackingModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
  <div class="relative top-16 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
    <div class="mt-1">
      <h3 id="trackingModalTitle" class="text-lg font-medium text-gray-900 mb-4">Add Shipment</h3>
      <form id="trackingForm">
        <input type="hidden" id="isEdit" value="0" />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">Tracking ID</label>
            <input type="text" id="trackingId" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="processing">Processing</option>
              <option value="in_transit">In Transit</option>
              <option value="delivered">Delivered</option>
              <option value="delayed">Delayed</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Origin</label>
            <input type="text" id="origin" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Destination</label>
            <input type="text" id="destination" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Current Location</label>
            <input type="text" id="currentLocation" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Latitude</label>
            <input type="number" step="0.000001" id="currentLatitude" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" placeholder="14.6760" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Longitude</label>
            <input type="number" step="0.000001" id="currentLongitude" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" placeholder="121.0437" />
          </div>
          <div class="md:col-span-2 flex items-center justify-between text-xs text-gray-500">
            <span>Leave coordinates blank to auto-detect from the location name.</span>
            <button type="button" onclick="detectCoordinates()" class="inline-flex items-center gap-2 text-sky-600 hover:text-sky-800">
              <i class="fas fa-location-crosshairs"></i>
              Detect Coordinates
            </button>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Estimated Arrival</label>
            <input type="datetime-local" id="estimatedArrival" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Actual Arrival</label>
            <input type="datetime-local" id="actualArrival" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
        </div>
        <div class="flex justify-end space-x-3 mt-6">
          <button type="button" onclick="closeTrackingModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">Cancel</button>
          <?php if ($canEdit): ?>
          <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition-colors">Save</button>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
const canEdit = <?php echo $canEdit ? 'true' : 'false'; ?>;
const canDelete = <?php echo $canDelete ? 'true' : 'false'; ?>;

let whMap = null;
let whMarkersShipments = {};
let whMarkersAssets = {};
let whPolylines = {};
let whInfoWindow = null;
let whMapReady = false;
let whTrackDrawnAt = {};
let trackingAutoRefreshId = null;
const TRACKING_REFRESH_INTERVAL = 15000;
let whRouteLines = {}; // planned route (origin->destination)
let whDestMarkers = {}; // destination markers
const whGeoCache = {}; // address -> [lat,lng]
let whLastShipments = [];
let whMapVisible = false;
let whCurToDestLines = {};

function escapeHtml(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/\"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

function toggleWhMap() {
  try {
    const section = document.getElementById('whMapSection');
    const btn = document.getElementById('whMapToggleBtn');
    if (!section || !btn) return;
    whMapVisible = !whMapVisible;
    if (whMapVisible) {
      section.classList.remove('hidden');
      btn.textContent = 'Hide Map';
      initWhMapIfNeeded();
      setTimeout(() => { try { if (whMap && whMap.invalidateSize) whMap.invalidateSize(); } catch (_) {} }, 100);
    } else {
      section.classList.add('hidden');
      btn.textContent = 'Show Map';
    }
  } catch (e) {}
}

function gpsAccuracyBadge(record) {
  const lat = record?.current_latitude;
  const lng = record?.current_longitude;
  if (lat != null && lng != null && lat !== '' && lng !== '') {
    return '<span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-green-100 text-green-700">GPS Fix</span>';
  }
  return '<span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-gray-100 text-gray-600">Geocoded</span>';
}

function gpsTimestampBadge(ts) {
  if (!ts) {
    return '<span class="text-[10px] text-gray-400">No GPS timestamp</span>';
  }
  const parsed = new Date((ts || '').replace(' ', 'T'));
  if (isNaN(parsed)) {
    return '<span class="text-[10px] text-gray-400">No GPS timestamp</span>';
  }
  const diffMinutes = Math.floor((Date.now() - parsed.getTime()) / 60000);
  let statusClass = 'text-green-600';
  if (diffMinutes > 60) statusClass = 'text-orange-500';
  if (diffMinutes > 180) statusClass = 'text-red-500';
  const label = diffMinutes <= 1 ? 'Just now' : `${diffMinutes}m ago`;
  return `<span class="text-[10px] font-medium ${statusClass}">Updated ${label}</span>`;
}

function autoDrawShipmentTracks(list) {
  if (!Array.isArray(list)) return;
  const now = Date.now();
  list.forEach(s => {
    const id = s.id || s.shipment_number || s.tracking_id;
    if (!id) return;
    if (!whTrackDrawnAt[id] || (now - whTrackDrawnAt[id] > 120000)) {
      drawWhShipmentTrack(id);
      whTrackDrawnAt[id] = now;
    }
  });
}

function focusShipmentLocation(record) {
  if (!record || !whMapReady) return;
  const lat = parseFloat(record.current_latitude);
  const lng = parseFloat(record.current_longitude);

  if (!isNaN(lat) && !isNaN(lng)) {
    const position = [lat, lng];
    whMap.setView(position, Math.max(13, whMap.getZoom()));
    const temp = L.circleMarker(position, { radius: 6, color: '#0C4A6E', weight: 1, fillColor: '#0284C7', fillOpacity: 0.9 }).addTo(whMap);
    setTimeout(() => { whMap.removeLayer(temp); }, 10000);
    return;
  }

  const address = record.current_location || '';
  if (!address) return;

  // Geocode via Nominatim (OSM)
  try {
    fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(address)}`, { headers: { 'Accept-Language': 'en' }})
      .then(res => res.json())
      .then(arr => {
        if (Array.isArray(arr) && arr[0]) {
          const lt = parseFloat(arr[0].lat), lg = parseFloat(arr[0].lon);
          if (!isNaN(lt) && !isNaN(lg)) {
            const pos = [lt, lg];
            whMap.setView(pos, Math.max(12, whMap.getZoom()));
            const temp = L.circleMarker(pos, { radius: 5, color: '#0369A1', weight: 1, fillColor: '#0EA5E9', fillOpacity: 0.9 }).addTo(whMap);
            setTimeout(() => { whMap.removeLayer(temp); }, 15000);
            return;
          }
        }
        if (window.Swal) Swal.fire({ icon: 'info', title: 'Location not found', text: 'Unable to locate this address on the map.' });
      })
      .catch(() => {});
  } catch (e) {}
}

function detectCoordinates() {
  try {
    const addrInput = document.getElementById('currentLocation');
    const latInput = document.getElementById('currentLatitude');
    const lngInput = document.getElementById('currentLongitude');
    const address = (addrInput && addrInput.value || '').trim();
    if (!address) { if (typeof showError === 'function') showError('Detect Coordinates', 'Please enter a Current Location first.'); return; }
    fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(address)}`, { headers: { 'Accept-Language': 'en' }})
      .then(res => res.json())
      .then(arr => {
        if (Array.isArray(arr) && arr[0]) {
          const lt = parseFloat(arr[0].lat), lg = parseFloat(arr[0].lon);
          if (!isNaN(lt) && !isNaN(lg)) {
            if (latInput) latInput.value = lt.toFixed(6);
            if (lngInput) lngInput.value = lg.toFixed(6);
            if (typeof showSuccess === 'function') showSuccess('Coordinates detected', `Lat: ${lt.toFixed(6)}, Lng: ${lg.toFixed(6)}`);
            return;
          }
        }
        if (typeof showError === 'function') showError('Location not found', 'Unable to geocode this address.');
      })
      .catch(() => { if (typeof showError === 'function') showError('Error', 'Geocoding request failed.'); });
  } catch (e) {}
}

function whLeafletReady() { return typeof window.L !== 'undefined' && !!L.map; }

function initWhMapIfNeeded() {
  if (whMap) return;
  if (!whLeafletReady()) { setTimeout(initWhMapIfNeeded, 300); return; }
  const el = document.getElementById('whTrackingMap');
  if (!el) return;
  whMap = L.map(el).setView([12.8797, 121.7740], 6);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(whMap);
  whMapReady = true;
  refreshWhMap();
}

async function refreshWhMap() {
  try {
    if (!whMapReady) return;
    // Fetch live GPS and tracking metadata, then merge
    const [gpsRes, trkRes] = await Promise.all([
      fetch('../includes/get_gps_data.php?action=get_locations', { credentials: 'same-origin' }),
      fetch('../includes/get_tracking.php', { credentials: 'same-origin' })
    ]);
    const gpsJson = await gpsRes.json();
    const trkJson = await trkRes.json().catch(() => ({ success: false }));
    if (!gpsJson || !gpsJson.success) return;
    const gpsShip = (gpsJson.data && gpsJson.data.shipments) || [];
    const assets = (gpsJson.data && gpsJson.data.assets) || [];
    const trkRows = (trkJson && trkJson.success && trkJson.data) ? trkJson.data : [];
    const byNumber = new Map(trkRows.map(r => [String(r.tracking_id || '').toLowerCase(), r]));
    const merged = gpsShip.map(s => {
      const key = String(s.shipment_number || '').toLowerCase();
      const t = byNumber.get(key) || {};
      return {
        ...s,
        origin: t.origin ?? s.origin ?? '',
        destination: t.destination ?? s.destination ?? '',
        status: t.status ?? s.status,
        estimated_arrival: t.estimated_arrival ?? s.estimated_arrival,
        actual_arrival: t.actual_arrival ?? s.actual_arrival
      };
    });
    // If GPS endpoint returned no shipments, fallback to tracking rows (still render static markers)
    const effective = merged.length ? merged : (trkRows || []).map(r => ({
      id: r.id || r.tracking_id,
      shipment_number: r.tracking_id,
      origin: r.origin || '',
      destination: r.destination || '',
      status: r.status,
      current_location: r.current_location || '',
      current_latitude: r.current_latitude ?? null,
      current_longitude: r.current_longitude ?? null,
      last_gps_update: r.last_gps_update ?? null
    }));

    whLastShipments = effective;
    updateWhShipmentMarkers(effective);
    updateWhAssetMarkers(assets);
    autoDrawShipmentTracks(effective);
    renderDestinationsAndRoutes(effective);
  } catch (e) {}
}

function startTrackingAutoRefresh() {
  try {
    stopTrackingAutoRefresh();
    trackingAutoRefreshId = setInterval(() => {
      refreshWhMap();
      loadTracking();
    }, TRACKING_REFRESH_INTERVAL);
  } catch (e) {}
}

function stopTrackingAutoRefresh() {
  if (trackingAutoRefreshId) {
    clearInterval(trackingAutoRefreshId);
    trackingAutoRefreshId = null;
  }
}

function updateWhShipmentMarkers(list) {
  if (!Array.isArray(list)) return;
  const seen = new Set();
  const bounds = L.latLngBounds([]);
  list.forEach(s => {
    const id = s.id || s.shipment_number || s.tracking_id;
    if (!id) return;
    seen.add(String(id));
    let pos = null;
    if (s.current_latitude != null && s.current_longitude != null) {
      pos = [parseFloat(s.current_latitude), parseFloat(s.current_longitude)];
    }
    const applyMarker = (latlng) => {
      if (!latlng) return;
      bounds.extend(latlng);
      let m = whMarkersShipments[id];
      if (!m) {
        m = L.circleMarker(latlng, { radius: 7, color: '#B91C1C', weight: 1, fillColor: '#EF4444', fillOpacity: 0.9 })
          .addTo(whMap)
          .bindPopup(`<div style="min-width:220px"><div class="font-semibold text-gray-900">${(s.shipment_number || id)}</div><div class="text-sm text-gray-600">${(s.origin || '')} → ${(s.destination || '')}</div><div class="text-xs text-gray-500">Speed: ${(s.current_speed || 0)} km/h</div><div class="text-xs text-gray-500">Driver: ${(s.driver_name || '—')}</div><div class="text-xs text-gray-500">Updated: ${(s.last_gps_update || '—')}</div><div class="mt-2"><button onclick="drawWhShipmentTrack('${id}')" class="px-2 py-1 bg-red-500 text-white rounded text-xs">Show Track</button></div></div>`);
        whMarkersShipments[id] = m;
      } else {
        m.setLatLng(latlng);
      }
    };

    if (pos) {
      applyMarker(pos);
    } else if (s.current_location) {
      // Geocode fallback for current location name
      geocodeCached(s.current_location).then(pair => { if (pair) applyMarker(pair); });
    }
  });
  Object.keys(whMarkersShipments).forEach(id => {
    if (!seen.has(String(id))) {
      try { whMap.removeLayer(whMarkersShipments[id]); } catch (_) {}
      delete whMarkersShipments[id];
      if (whPolylines[id]) { try { whMap.removeLayer(whPolylines[id]); } catch (_) {} delete whPolylines[id]; }
    }
  });
  if (bounds.isValid()) {
    whMap.fitBounds(bounds, { padding: [20, 20] });
  }
}

function renderDestinationsAndRoutes(list) {
  if (!Array.isArray(list)) return;
  const seenDest = new Set();
  const seenRoute = new Set();
  const seenCurDest = new Set();
  list.forEach(async s => {
    const id = s.id || s.shipment_number || s.tracking_id;
    if (!id) return;
    const destKey = String(id);
    const routeKey = String(id);

    // Compute destination coords
    let dLat = s.destination_latitude != null ? parseFloat(s.destination_latitude) : null;
    let dLng = s.destination_longitude != null ? parseFloat(s.destination_longitude) : null;
    if ((dLat == null || isNaN(dLat)) && s.destination) {
      const pair = await geocodeCached(s.destination);
      if (pair) { dLat = pair[0]; dLng = pair[1]; }
    }

    // Compute origin coords for planned line
    let oLat = s.origin_latitude != null ? parseFloat(s.origin_latitude) : null;
    let oLng = s.origin_longitude != null ? parseFloat(s.origin_longitude) : null;
    if ((oLat == null || isNaN(oLat)) && s.origin) {
      const pairO = await geocodeCached(s.origin);
      if (pairO) { oLat = pairO[0]; oLng = pairO[1]; }
    }

    // Destination marker
    if (dLat != null && !isNaN(dLat) && dLng != null && !isNaN(dLng)) {
      seenDest.add(destKey);
      const posD = [dLat, dLng];
      if (!whDestMarkers[destKey]) {
        whDestMarkers[destKey] = L.circleMarker(posD, { radius: 6, color: '#6D28D9', weight: 1, fillColor: '#A78BFA', fillOpacity: 0.9 })
          .addTo(whMap)
          .bindPopup(`<div class=\"text-sm\"><div class=\"font-semibold\">Destination</div><div>${escapeHtml(s.destination || '')}</div></div>`);
      } else {
        whDestMarkers[destKey].setLatLng(posD);
      }
    }

    // Planned route (origin -> destination)
    if (oLat != null && !isNaN(oLat) && oLng != null && !isNaN(oLng) && dLat != null && !isNaN(dLat) && dLng != null && !isNaN(dLng)) {
      seenRoute.add(routeKey);
      const path = [[oLat, oLng], [dLat, dLng]];
      if (whRouteLines[routeKey]) {
        whRouteLines[routeKey].setLatLngs(path);
      } else {
        whRouteLines[routeKey] = L.polyline(path, { color: '#9CA3AF', weight: 2, opacity: 0.9, dashArray: '6,6' }).addTo(whMap);
      }
    }

    // Current -> Destination example line
    let cLat = s.current_latitude != null ? parseFloat(s.current_latitude) : null;
    let cLng = s.current_longitude != null ? parseFloat(s.current_longitude) : null;
    if ((cLat == null || isNaN(cLat) || cLng == null || isNaN(cLng)) && s.current_location) {
      const pairC = await geocodeCached(s.current_location);
      if (pairC) { cLat = pairC[0]; cLng = pairC[1]; }
    }
    if (cLat != null && !isNaN(cLat) && cLng != null && !isNaN(cLng) && dLat != null && !isNaN(dLat) && dLng != null && !isNaN(dLng)) {
      seenCurDest.add(routeKey);
      const pathCD = [[cLat, cLng], [dLat, dLng]];
      if (whCurToDestLines[routeKey]) {
        whCurToDestLines[routeKey].setLatLngs(pathCD);
      } else {
        whCurToDestLines[routeKey] = L.polyline(pathCD, { color: '#10B981', weight: 2, opacity: 0.9 }).addTo(whMap);
      }
    }
  });

  // Cleanup any stale markers/routes
  Object.keys(whDestMarkers).forEach(k => { if (!seenDest.has(k)) { try { whMap.removeLayer(whDestMarkers[k]); } catch(_) {} delete whDestMarkers[k]; } });
  Object.keys(whRouteLines).forEach(k => { if (!seenRoute.has(k)) { try { whMap.removeLayer(whRouteLines[k]); } catch(_) {} delete whRouteLines[k]; } });
  Object.keys(whCurToDestLines).forEach(k => { if (!seenCurDest.has(k)) { try { whMap.removeLayer(whCurToDestLines[k]); } catch(_) {} delete whCurToDestLines[k]; } });
}

async function geocodeCached(address) {
  const key = String(address || '').trim().toLowerCase();
  if (!key) return null;
  if (whGeoCache[key]) return whGeoCache[key];
  try {
    const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(address)}`, { headers: { 'Accept-Language': 'en' }});
    const arr = await res.json();
    if (Array.isArray(arr) && arr[0]) {
      const lt = parseFloat(arr[0].lat), lg = parseFloat(arr[0].lon);
      if (!isNaN(lt) && !isNaN(lg)) {
        whGeoCache[key] = [lt, lg];
        return whGeoCache[key];
      }
    }
  } catch (e) {}
  return null;
}

function updateWhAssetMarkers(list) {
  if (!Array.isArray(list)) return;
  const seen = new Set();
  list.forEach(a => {
    const id = a.id || a.asset_code;
    if (!id) return;
    if (a.current_latitude == null || a.current_longitude == null) return;
    seen.add(String(id));
    const pos = [parseFloat(a.current_latitude), parseFloat(a.current_longitude)];
    let m = whMarkersAssets[id];
    if (!m) {
      m = L.circleMarker(pos, { radius: 6, color: '#065F46', weight: 1, fillColor: '#10B981', fillOpacity: 0.9 })
        .addTo(whMap)
        .bindPopup(`<div style=\"min-width:220px\"><div class=\"font-semibold text-gray-900\">${(a.asset_name || id)}</div><div class=\"text-sm text-gray-600\">${(a.category || '')} • ${(a.location || '')}</div><div class=\"text-xs text-gray-500\">Updated: ${(a.last_gps_update || '—')}</div></div>`);
      whMarkersAssets[id] = m;
    } else {
      m.setLatLng(pos);
    }
  });
  Object.keys(whMarkersAssets).forEach(id => { if (!seen.has(String(id))) { try { whMap.removeLayer(whMarkersAssets[id]); } catch(_) {} delete whMarkersAssets[id]; } });
}

async function drawWhShipmentTrack(id) {
  try {
    const res = await fetch(`../includes/get_gps_data.php?action=get_shipment_track&id=${encodeURIComponent(id)}`, { credentials: 'same-origin' });
    const json = await res.json();
    let drew = false;
    if (json && json.success && json.data && Array.isArray(json.data.tracking)) {
      const pts = json.data.tracking.map(t => [parseFloat(t.latitude), parseFloat(t.longitude)]).reverse();
      if (pts.length) {
        if (whPolylines[id]) { try { whMap.removeLayer(whPolylines[id]); } catch(_) {} }
        const poly = L.polyline(pts, { color: '#2563EB', weight: 3, opacity: 0.9 }).addTo(whMap);
        whPolylines[id] = poly;
        const bounds = L.latLngBounds(pts);
        whMap.fitBounds(bounds, { padding: [20, 20] });
        drew = true;
      }
    }
    if (!drew) {
      // Fallback: draw planned route origin->destination if available
      const rec = (whLastShipments || []).find(s => String(s.id) === String(id) || String(s.shipment_number) === String(id) || String(s.tracking_id) === String(id));
      if (rec) {
        let o = null, d = null;
        if (rec.origin_latitude != null && rec.origin_longitude != null) o = [parseFloat(rec.origin_latitude), parseFloat(rec.origin_longitude)];
        if (rec.destination_latitude != null && rec.destination_longitude != null) d = [parseFloat(rec.destination_latitude), parseFloat(rec.destination_longitude)];
        if (!o && rec.origin) o = await geocodeCached(rec.origin);
        if (!d && rec.destination) d = await geocodeCached(rec.destination);
        if (o && d) {
          if (whPolylines[id]) { try { whMap.removeLayer(whPolylines[id]); } catch(_) {} }
          const poly = L.polyline([o, d], { color: '#9CA3AF', weight: 2, opacity: 0.9, dashArray: '6,6' }).addTo(whMap);
          whPolylines[id] = poly;
          const bounds = L.latLngBounds([o, d]);
          whMap.fitBounds(bounds, { padding: [20, 20] });
          if (typeof Swal !== 'undefined') Swal.fire({ icon: 'info', title: 'No live track', text: 'Showing planned route (origin to destination).' });
        } else if (typeof Swal !== 'undefined') {
          Swal.fire({ icon: 'info', title: 'No track available', text: 'No live GPS or planned route to display.' });
        }
      }
    }
  } catch (e) {}
}

function statusBadge(status) {
  const map = {
    processing: ['yellow', 'Processing'],
    in_transit: ['green', 'In Transit'],
    delivered: ['purple', 'Delivered'],
    delayed: ['red', 'Delayed']
  };
  return map[status] || ['gray', escapeHtml(status || 'Unknown')];
}

function updateSummaryRows(rows) {
  const total = rows.length;
  const processing = rows.filter(r => r.status === 'processing').length;
  const transit = rows.filter(r => r.status === 'in_transit').length;
  const delivered = rows.filter(r => r.status === 'delivered').length;
  document.getElementById('trkTotal').textContent = total.toLocaleString();
  document.getElementById('trkProcessing').textContent = processing.toLocaleString();
  document.getElementById('trkTransit').textContent = transit.toLocaleString();
  document.getElementById('trkDelivered').textContent = delivered.toLocaleString();
}

function renderTrackingRows(rows) {
  const tbody = document.getElementById('tracking-tbody');
  tbody.innerHTML = '';
  rows.forEach(r => {
    const [color, label] = statusBadge(r.status);
    const gpsBadge = gpsAccuracyBadge(r);
    const timestampBadge = gpsTimestampBadge(r.last_gps_update);
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${escapeHtml(r.tracking_id)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${escapeHtml(r.origin)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${escapeHtml(r.destination)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
        <div class="space-y-1">
          <div class="flex items-center gap-2">
            <button class="text-sky-600 hover:text-sky-800 underline" data-action="map-location" data-id="${escapeHtml(r.tracking_id)}">${escapeHtml(r.current_location || 'Locate')}</button>
            ${gpsBadge}
          </div>
          ${timestampBadge}
        </div>
      </td>
      <td class="px-6 py-4 whitespace-nowrap">
        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-${color}-100 text-${color}-800">${label}</span>
      </td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${escapeHtml(r.estimated_arrival || '')}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${escapeHtml(r.actual_arrival || '')}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
        ${canEdit ? '<button class="text-yellow-600 hover:text-yellow-800 mr-3" data-action="edit" data-id="'+escapeHtml(r.tracking_id)+'">\n          <i class="fas fa-edit"></i> Edit\n        </button>' : ''}
        ${canDelete ? '<button class="text-red-600 hover:text-red-800" data-action="delete" data-id="'+escapeHtml(r.tracking_id)+'">\n          <i class="fas fa-trash"></i> Delete\n        </button>' : ''}
      </td>`;
    tr.dataset.record = JSON.stringify(r);
    tbody.appendChild(tr);
  });
}

async function loadTracking() {
  try {
    const res = await fetch('../includes/get_tracking.php', { credentials: 'same-origin' });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to load') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    const rows = data.data || [];
    renderTrackingRows(rows);
    updateSummaryRows(rows);
    if (typeof initializeDataTable === 'function') initializeDataTable('tracking-table');
  } catch (e) {
    showError('Error', e.message || 'Failed to load tracking data');
  }
}

function openAddTrackingModal() {
  document.getElementById('trackingModalTitle').textContent = 'Add Shipment';
  document.getElementById('isEdit').value = '0';
  document.getElementById('trackingId').disabled = false;
  document.getElementById('trackingId').value = 'TRK-' + Date.now();
  document.getElementById('origin').value = '';
  document.getElementById('destination').value = '';
  document.getElementById('currentLocation').value = '';
  document.getElementById('currentLatitude').value = '';
  document.getElementById('currentLongitude').value = '';
  document.getElementById('status').value = 'processing';
  document.getElementById('estimatedArrival').value = '';
  document.getElementById('actualArrival').value = '';
  document.getElementById('trackingModal').classList.remove('hidden');
}

function openEditTrackingModal(rec) {
  document.getElementById('trackingModalTitle').textContent = 'Edit Shipment';
  document.getElementById('isEdit').value = '1';
  document.getElementById('trackingId').disabled = true;
  document.getElementById('trackingId').value = rec.tracking_id || '';
  document.getElementById('origin').value = rec.origin || '';
  document.getElementById('destination').value = rec.destination || '';
  document.getElementById('currentLocation').value = rec.current_location || '';
  document.getElementById('currentLatitude').value = rec.current_latitude ?? '';
  document.getElementById('currentLongitude').value = rec.current_longitude ?? '';
  document.getElementById('status').value = rec.status || 'processing';
  document.getElementById('estimatedArrival').value = (rec.estimated_arrival || '').replace(' ', 'T');
  document.getElementById('actualArrival').value = (rec.actual_arrival || '').replace(' ', 'T');
  document.getElementById('trackingModal').classList.remove('hidden');
}

function closeTrackingModal() {
  document.getElementById('trackingModal').classList.add('hidden');
}

// Delegate edit/delete
const trackingTbody = document.getElementById('tracking-tbody');
trackingTbody.addEventListener('click', function(e) {
  const btn = e.target.closest('button[data-action]');
  if (!btn) return;
  const row = btn.closest('tr');
  const rec = row && row.dataset.record ? JSON.parse(row.dataset.record) : null;
  const action = btn.getAttribute('data-action');
  if (action === 'map-location' && rec) {
    focusShipmentLocation(rec);
  } else if (action === 'edit' && rec && canEdit) {
    openEditTrackingModal(rec);
  } else if (action === 'delete' && canDelete) {
    const id = btn.getAttribute('data-id');
    deleteTracking(id);
  }
});

// Save handler
const trackingForm = document.getElementById('trackingForm');
trackingForm.addEventListener('submit', async function(e) {
  e.preventDefault();
  if (!canEdit) return;
  const isEdit = document.getElementById('isEdit').value === '1';
  const payload = {
    tracking_id: document.getElementById('trackingId').value.trim(),
    origin: document.getElementById('origin').value.trim(),
    destination: document.getElementById('destination').value.trim(),
    current_location: document.getElementById('currentLocation').value.trim(),
    status: document.getElementById('status').value,
    estimated_arrival: document.getElementById('estimatedArrival').value ? document.getElementById('estimatedArrival').value.replace('T', ' ') : null,
    actual_arrival: document.getElementById('actualArrival').value ? document.getElementById('actualArrival').value.replace('T', ' ') : null
  };
  const latVal = document.getElementById('currentLatitude').value.trim();
  const lngVal = document.getElementById('currentLongitude').value.trim();
  if (latVal) payload.current_latitude = parseFloat(latVal);
  if (lngVal) payload.current_longitude = parseFloat(lngVal);
  if (isEdit) payload.is_edit = 1; // presence indicates edit
  try {
    const res = await fetch('../includes/save_tracking.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to save') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    showSuccess('Saved', data.message || 'Shipment saved');
    closeTrackingModal();
    loadTracking();
    refreshWhMap();
  } catch (e) {
    showError('Error', e.message || 'Failed to save shipment');
  }
});

async function deleteTracking(trackingId) {
  const result = await showConfirmation('Delete Shipment', `Delete "${trackingId}"? This cannot be undone.`, 'Delete', 'Cancel');
  if (!result.isConfirmed) return;
  try {
    const res = await fetch('../includes/delete_tracking.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ tracking_id: trackingId })
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to delete') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    showSuccess('Deleted', data.message || 'Shipment deleted');
    loadTracking();
    refreshWhMap();
  } catch (e) {
    showError('Error', e.message || 'Failed to delete shipment');
  }
}

// Close modal with ESC and outside click
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeTrackingModal(); });
const trackingModalEl = document.getElementById('trackingModal');
if (trackingModalEl) trackingModalEl.addEventListener('click', function(e) { if (e.target === this) closeTrackingModal(); });

// Initial load
loadTracking();
// Map starts hidden; initialize on demand when toggled
startTrackingAutoRefresh();
if (typeof autoRefresh === 'function') { autoRefresh(refreshWhMap, 120000); }
</script>
