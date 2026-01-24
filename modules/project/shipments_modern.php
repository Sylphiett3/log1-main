<div class="mb-6 flex justify-between items-center">
  <h2 class="text-2xl font-bold text-gray-900">Shipment Tracking</h2>
  <div class="flex space-x-4">
    <button onclick="loadShipments()" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
      <i class="fas fa-sync-alt mr-2"></i>Refresh
    </button>
    <button id="shipmentsMapToggleBtn" onclick="toggleShipmentsMap()" class="px-4 py-2 border border-gray-300 text-gray-800 rounded-lg font-medium hover:bg-gray-100 transition-colors">
      Show Map
    </button>
    <?php if ($canEdit): ?>
    <button onclick="openAddShipmentModal()" class="bg-green-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-600 transition-colors">
      <i class="fas fa-plus mr-2"></i>Add Shipment
    </button>
    <?php endif; ?>
  </div>
</div>

<!-- Shipment Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
  <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-blue-600">Total Shipments</p>
        <p id="shipTotal" class="text-2xl font-bold text-blue-900">—</p>
      </div>
      <i class="fas fa-shipping-fast text-blue-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-yellow-600">Processing</p>
        <p id="shipProcessing" class="text-2xl font-bold text-yellow-900">—</p>
      </div>
      <i class="fas fa-cogs text-yellow-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-green-50 border border-green-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-green-600">In Transit</p>
        <p id="shipTransit" class="text-2xl font-bold text-green-900">—</p>
      </div>
      <i class="fas fa-truck-moving text-green-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-red-50 border border-red-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-red-600">Delayed</p>
        <p id="shipDelayed" class="text-2xl font-bold text-red-900">—</p>
      </div>
      <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
    </div>
  </div>
</div>

<div id="shipmentsMapSection" class="bg-white rounded-lg border border-gray-200 overflow-hidden mb-6 hidden">
  <div class="p-3 border-b border-gray-100 flex items-center justify-between">
    <div class="text-sm text-gray-700 font-medium">Map Options</div>
    <label class="inline-flex items-center gap-2 text-sm text-gray-700">
      <input id="shipShowCurDestChk" type="checkbox" class="rounded border-gray-300" checked />
      <span>Current → Destination</span>
    </label>
  </div>
  <div id="shipmentsMap" style="height:420px"></div>
  </div>

<!-- Shipments Table -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
  <div class="overflow-x-auto">
    <table id="shipments-table" class="w-full">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tracking ID</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Route</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ETA</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Update</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
        </tr>
      </thead>
      <tbody id="shipments-tbody" class="bg-white divide-y divide-gray-200"></tbody>
    </table>
  </div>
</div>

<!-- Add/Edit Modal -->
<div id="shipmentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
  <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
    <div class="mt-3">
      <h3 id="shipmentModalTitle" class="text-lg font-medium text-gray-900 mb-4">Add Shipment</h3>
      <form id="shipmentForm">
        <input type="hidden" id="isShipmentEdit" value="0" />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Tracking ID (Auto-generated)</label>
            <input type="text" id="trackingIdDisplay" readonly class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 bg-gray-100 text-gray-700 focus:outline-none" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Route</label>
            <select id="shipmentRoute" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="">Select Route</option>
              <!-- Routes will be populated by JavaScript -->
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select id="shipmentStatus" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="processing">Processing</option>
              <option value="in_transit">In Transit</option>
              <option value="delivered">Delivered</option>
              <option value="delayed">Delayed</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">ETA</label>
            <input type="datetime-local" id="shipmentEta" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
        </div>
        <div class="flex justify-end space-x-3 mt-6">
          <button type="button" onclick="closeShipmentModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">Cancel</button>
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

let shipmentsMap = null;
let shipmentsMarkers = {};
let shipmentsPolylines = {};
let shipmentsInfoWindow = null;
let shipmentsMapReady = false;
let shipmentsLastData = [];
let shipmentsAutoRefreshId = null;
const SHIPMENTS_REFRESH_INTERVAL = 15000;
let shipmentsMapVisible = false;
let shipmentsCurToDestLines = {};
let shipmentsShowCurToDest = true;

function escapeHtml(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/\"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

async function shipGeocodeCached(address) {
  try {
    const key = String(address || '').trim().toLowerCase();
    if (!key) return null;
    if (!window.__shipGeoCache) window.__shipGeoCache = {};
    if (window.__shipGeoCache[key]) return window.__shipGeoCache[key];
    const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(address)}`, { headers: { 'Accept-Language': 'en' }});
    const arr = await res.json();
    if (Array.isArray(arr) && arr[0]) {
      const lt = parseFloat(arr[0].lat), lg = parseFloat(arr[0].lon);
      if (!isNaN(lt) && !isNaN(lg)) {
        window.__shipGeoCache[key] = [lt, lg];
        return window.__shipGeoCache[key];
      }
    }
  } catch (_) {}
  return null;
}

function renderShipmentsCurDestLines(list) {
  if (!shipmentsMapReady || !Array.isArray(list)) return;
  const seen = new Set();
  list.forEach(async s => {
    const id = s.id || s.shipment_number || s.tracking_id;
    if (!id) return;
    const key = String(id);
    if (!shipmentsShowCurToDest) return;
    // Destination coords via DB or geocoding
    let dLat = s.destination_latitude != null ? parseFloat(s.destination_latitude) : null;
    let dLng = s.destination_longitude != null ? parseFloat(s.destination_longitude) : null;
    if ((dLat == null || isNaN(dLat) || dLng == null || isNaN(dLng)) && s.destination) {
      const pairD = await shipGeocodeCached(s.destination);
      if (pairD) { dLat = pairD[0]; dLng = pairD[1]; }
    }
    // Current coords via GPS or geocoding
    let cLat = s.current_latitude != null ? parseFloat(s.current_latitude) : null;
    let cLng = s.current_longitude != null ? parseFloat(s.current_longitude) : null;
    if ((cLat == null || isNaN(cLat) || cLng == null || isNaN(cLng)) && s.current_location) {
      const pairC = await shipGeocodeCached(s.current_location);
      if (pairC) { cLat = pairC[0]; cLng = pairC[1]; }
    }
    if (cLat != null && !isNaN(cLat) && cLng != null && !isNaN(cLng) && dLat != null && !isNaN(dLat) && dLng != null && !isNaN(dLng)) {
      seen.add(key);
      const path = [[cLat, cLng], [dLat, dLng]];
      if (shipmentsCurToDestLines[key]) {
        shipmentsCurToDestLines[key].setLatLngs(path);
      } else {
        shipmentsCurToDestLines[key] = L.polyline(path, { color: '#10B981', weight: 2, opacity: 0.9 }).addTo(shipmentsMap);
      }
    }
  });
  // Cleanup stale lines
  Object.keys(shipmentsCurToDestLines).forEach(k => { if (!seen.has(k)) { try { shipmentsMap.removeLayer(shipmentsCurToDestLines[k]); } catch(_) {} delete shipmentsCurToDestLines[k]; } });
}

function shipmentsLeafletReady() { return typeof window.L !== 'undefined' && !!L.map; }

async function fetchJSONFromIncludes(pathWithQuery) {
  const candidates = [
    pathWithQuery,
    '../' + pathWithQuery,
    '../../' + pathWithQuery,
    '/' + pathWithQuery,
    '/log1-main/' + pathWithQuery.replace(/^\/?/, '')
  ];
  for (const u of candidates) {
    try {
      const res = await fetch(u, { credentials: 'same-origin' });
      if (!res.ok) continue;
      const j = await res.json();
      return j;
    } catch (_) {}
  }
  return null;
}

function initShipmentsMapIfNeeded() {
  if (shipmentsMap) return;
  if (!shipmentsLeafletReady()) { setTimeout(initShipmentsMapIfNeeded, 300); return; }
  const el = document.getElementById('shipmentsMap');
  if (!el) return;
  shipmentsMap = L.map(el).setView([12.8797, 121.7740], 6);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(shipmentsMap);
  shipmentsMapReady = true;
  refreshShipmentsMap();
}

function toggleShipmentsMap() {
  try {
    const section = document.getElementById('shipmentsMapSection');
    const btn = document.getElementById('shipmentsMapToggleBtn');
    if (!section || !btn) return;
    shipmentsMapVisible = !shipmentsMapVisible;
    if (shipmentsMapVisible) {
      section.classList.remove('hidden');
      btn.textContent = 'Hide Map';
      initShipmentsMapIfNeeded();
      setTimeout(() => { try { if (shipmentsMap && shipmentsMap.invalidateSize) shipmentsMap.invalidateSize(); } catch(_) {} }, 100);
    } else {
      section.classList.add('hidden');
      btn.textContent = 'Show Map';
    }
  } catch (e) {}
}

async function refreshShipmentsMap() {
  try {
    if (!shipmentsMapReady) return;
    const json = await fetchJSONFromIncludes('includes/get_gps_data.php?action=get_locations');
    if (!json || !json.success) return;
    const shipments = (json.data && json.data.shipments) || [];
    shipmentsLastData = shipments;
    updateShipmentMarkers(shipments);
    renderShipmentsCurDestLines(shipments);
  } catch (e) {}
}

function updateShipmentMarkers(list) {
  if (!Array.isArray(list)) return;
  const seen = new Set();
  list.forEach(s => {
    const id = s.id || s.shipment_number || s.tracking_id;
    if (!id) return;
    if (s.current_latitude == null || s.current_longitude == null) return;
    seen.add(String(id));
    const pos = [parseFloat(s.current_latitude), parseFloat(s.current_longitude)];
    let m = shipmentsMarkers[id];
    if (!m) {
      m = L.circleMarker(pos, { radius: 7, color: '#B91C1C', weight: 1, fillColor: '#EF4444', fillOpacity: 0.9 })
        .addTo(shipmentsMap)
        .bindPopup(`<div style="min-width:220px"><div class="font-semibold text-gray-900">${(s.shipment_number || id)}</div><div class="text-sm text-gray-600">${(s.origin || '')} → ${(s.destination || '')}</div><div class="text-xs text-gray-500">Speed: ${(s.current_speed || 0)} km/h</div><div class="text-xs text-gray-500">Driver: ${(s.driver_name || '—')}</div><div class="text-xs text-gray-500">Updated: ${(s.last_gps_update || '—')}</div><div class="mt-2"><button onclick=\"drawShipmentTrack('${id}')\" class=\"px-2 py-1 bg-red-500 text-white rounded text-xs\">Show Track</button></div></div>`);
      shipmentsMarkers[id] = m;
    } else {
      m.setLatLng(pos);
    }
  });
  Object.keys(shipmentsMarkers).forEach(id => { if (!seen.has(String(id))) { try { shipmentsMap.removeLayer(shipmentsMarkers[id]); } catch(_) {} delete shipmentsMarkers[id]; if (shipmentsPolylines[id]) { try { shipmentsMap.removeLayer(shipmentsPolylines[id]); } catch(_) {} delete shipmentsPolylines[id]; } } });
}

async function drawShipmentTrack(id) {
  try {
    const json = await fetchJSONFromIncludes(`includes/get_gps_data.php?action=get_shipment_track&id=${encodeURIComponent(id)}`);
    if (!json || !json.success || !json.data || !Array.isArray(json.data.tracking)) return;
    const pts = json.data.tracking.map(t => [parseFloat(t.latitude), parseFloat(t.longitude)]).reverse();
    if (!pts.length) return;
    if (shipmentsPolylines[id]) { try { shipmentsMap.removeLayer(shipmentsPolylines[id]); } catch(_) {} }
    const poly = L.polyline(pts, { color: '#2563EB', weight: 3, opacity: 0.9 }).addTo(shipmentsMap);
    shipmentsPolylines[id] = poly;
    const bounds = L.latLngBounds(pts);
    shipmentsMap.fitBounds(bounds, { padding: [20, 20] });
  } catch (e) {}
}

function findMarkerKeyForTracking(trackingId, routeStr = '') {
  if (!Array.isArray(shipmentsLastData)) return null;
  const t = String(trackingId || '').trim().toLowerCase();
  if (t) {
    const byNumber = shipmentsLastData.find(s => String(s.shipment_number || '').toLowerCase() === t);
    if (byNumber) return byNumber.id || byNumber.shipment_number;
    const asInt = parseInt(t, 10);
    if (!isNaN(asInt)) {
      const byId = shipmentsLastData.find(s => Number(s.id) === asInt);
      if (byId) return byId.id || byId.shipment_number;
    }
    if (shipmentsMarkers[trackingId]) return trackingId;
  }
  if (routeStr) {
    const str = String(routeStr).trim();
    const parts = str.split(/\s*(?:to|→|\-|>)\s*/i);
    const oQ = (parts[0] || '').toLowerCase();
    const dQ = (parts[1] || '').toLowerCase();
    const match = shipmentsLastData.find(s => {
      const so = String(s.origin || '').toLowerCase();
      const sd = String(s.destination || '').toLowerCase();
      const okO = oQ ? so.includes(oQ) : true;
      const okD = dQ ? sd.includes(dQ) : true;
      return okO && okD;
    });
    if (match) return match.id || match.shipment_number;
  }
  return null;
}

function focusMarker(key) {
  try {
    const m = shipmentsMarkers[key];
    if (!m) return;
    const pos = m.getLatLng();
    shipmentsMap.setView(pos, Math.max(12, shipmentsMap.getZoom()));
    if (m.openPopup) m.openPopup();
  } catch (e) {}
}

async function locateShipmentOnMap(trackingId, routeStr = '') {
  initShipmentsMapIfNeeded();
  if (!shipmentsLeafletReady()) {
    try {
      const json = await fetchJSONFromIncludes('includes/get_gps_data.php?action=get_locations');
      if (json && json.success) {
        shipmentsLastData = (json.data && json.data.shipments) || [];
      }
    } catch (_) {}
    const c = resolveShipmentCoords(trackingId, routeStr);
    if (c) { openExternalMap(c.lat, c.lng, trackingId); return; }
    if (typeof Swal !== 'undefined') Swal.fire({ icon: 'info', title: 'Map unavailable', text: 'Map is not loaded and no coordinates were found.' });
    return;
  }
  if (!shipmentsMapReady) { setTimeout(() => locateShipmentOnMap(trackingId, routeStr), 400); return; }
  let key = findMarkerKeyForTracking(trackingId, routeStr);
  if (!key) {
    await refreshShipmentsMap();
    key = findMarkerKeyForTracking(trackingId, routeStr);
  }
  if (!key && routeStr) {
    const routes = await fetchRoutes();
    const rc = routes.find(r => String(r.route_code || '').toLowerCase() === String(routeStr).toLowerCase());
    if (rc) {
      const oQ = String(rc.origin || '').toLowerCase();
      const dQ = String(rc.destination || '').toLowerCase();
      const match = (shipmentsLastData || []).find(s => String(s.origin || '').toLowerCase().includes(oQ) && String(s.destination || '').toLowerCase().includes(dQ));
      if (match) key = match.id || match.shipment_number;
    }
  }
  if (key && shipmentsMarkers[key]) {
    focusMarker(key);
    return;
  }
  if (typeof Swal !== 'undefined') {
    Swal.fire({ icon: 'info', title: 'Location not available', text: 'No live GPS found for this shipment yet.' });
  }
}

function resolveShipmentCoords(trackingId, routeStr = '') {
  if (!Array.isArray(shipmentsLastData)) return null;
  const k = findMarkerKeyForTracking(trackingId, routeStr);
  if (k) {
    const s = shipmentsLastData.find(x => (x.id === k || x.shipment_number === k || String(x.id) === String(k)));
    if (s && s.current_latitude != null && s.current_longitude != null) return { lat: parseFloat(s.current_latitude), lng: parseFloat(s.current_longitude) };
  }
  if (routeStr) {
    const parts = String(routeStr).split(/\s*(?:to|→|\-|>)\s*/i);
    const oQ = (parts[0] || '').toLowerCase();
    const dQ = (parts[1] || '').toLowerCase();
    const s2 = shipmentsLastData.find(s => String(s.origin || '').toLowerCase().includes(oQ) && String(s.destination || '').toLowerCase().includes(dQ));
    if (s2 && s2.current_latitude != null && s2.current_longitude != null) return { lat: parseFloat(s2.current_latitude), lng: parseFloat(s2.current_longitude) };
  }
  return null;
}

function openExternalMap(lat, lng, label = '') {
  try {
    const url = `https://www.google.com/maps?q=${encodeURIComponent(lat + ',' + lng)}${label?`(${encodeURIComponent(label)})`:''}`;
    window.open(url, '_blank');
  } catch (e) {}
}

function statusBadge(status) {
  const map = {
    processing: ['yellow', 'Processing'],
    in_transit: ['blue', 'In Transit'],
    delivered: ['green', 'Delivered'],
    delayed: ['red', 'Delayed']
  };
  return map[status] || ['gray', escapeHtml(status || 'Unknown')];
}

function updateShipmentSummary(rows) {
  const total = rows.length;
  const processing = rows.filter(r => r.status === 'processing').length;
  const transit = rows.filter(r => r.status === 'in_transit').length;
  const delivered = rows.filter(r => r.status === 'delivered').length;
  const delayed = rows.filter(r => r.status === 'delayed').length;
  document.getElementById('shipTotal').textContent = total.toLocaleString();
  document.getElementById('shipProcessing').textContent = processing.toLocaleString();
  document.getElementById('shipTransit').textContent = transit.toLocaleString();
  document.getElementById('shipDelayed').textContent = delayed.toLocaleString();
}

function renderShipmentsRows(rows) {
  const tbody = document.getElementById('shipments-tbody');
  tbody.innerHTML = '';
  rows.forEach(r => {
    const [color, label] = statusBadge(r.status);
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${escapeHtml(r.tracking_id)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(r.route || '')}</td>
      <td class="px-6 py-4 whitespace-nowrap">
        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-${color}-100 text-${color}-800">${label}</span>
      </td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.eta || '')}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.last_update || '')}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
        <button class="text-sky-600 hover:text-sky-800 mr-3" data-action="map" data-id="${escapeHtml(r.tracking_id)}"><i class="fas fa-location-dot"></i> Map</button>
        <button class="text-blue-600 hover:text-blue-900 mr-3" data-action="view" data-id="${escapeHtml(r.tracking_id)}"><i class="fas fa-eye"></i> View</button>
        ${canEdit ? '<button class="text-yellow-600 hover:text-yellow-900 mr-3" data-action="edit" data-id="'+escapeHtml(r.tracking_id)+'"><i class="fas fa-edit"></i> Edit</button>' : ''}
        ${canDelete ? '<button class="text-red-600 hover:text-red-900" data-action="delete" data-id="'+escapeHtml(r.tracking_id)+'" data-name="Shipment '+escapeHtml(r.tracking_id)+'"><i class="fas fa-trash"></i> Delete</button>' : ''}
      </td>`;
    tr.dataset.record = JSON.stringify(r);
    tbody.appendChild(tr);
  });
}

async function loadShipments() {
  try {
    const res = await fetch('../includes/get_shipments.php', { credentials: 'same-origin' });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to load shipments') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    const rows = data.data || [];
    renderShipmentsRows(rows);
    updateShipmentSummary(rows);
    if (typeof initializeDataTable === 'function') initializeDataTable('shipments-table');
  } catch (e) {
    showError && showError('Error', e.message || 'Failed to load shipments');
  }
}

function startShipmentsAutoRefresh() {
  try {
    stopShipmentsAutoRefresh();
    shipmentsAutoRefreshId = setInterval(() => {
      refreshShipmentsMap();
      loadShipments();
    }, SHIPMENTS_REFRESH_INTERVAL);
  } catch (e) {}
}

function stopShipmentsAutoRefresh() {
  if (shipmentsAutoRefreshId) {
    clearInterval(shipmentsAutoRefreshId);
    shipmentsAutoRefreshId = null;
  }
}

let routesCache = null;
async function fetchRoutes() {
  if (routesCache) return routesCache;
  try {
    const data = await fetchJSONFromIncludes('includes/get_routes.php');
    if (data && data.success) {
      routesCache = data.data || [];
      return routesCache;
    }
  } catch {}
  return [];
}

async function populateRouteOptions(selected = '') {
  const sel = document.getElementById('shipmentRoute');
  if (!sel) return;
  sel.innerHTML = '<option value="">Select Route</option>';
  const routes = await fetchRoutes();
  routes.forEach(r => {
    const opt = document.createElement('option');
    opt.value = r.route_code;
    opt.textContent = `${r.origin} → ${r.destination}`;
    sel.appendChild(opt);
  });
  sel.value = selected;
}

function openAddShipmentModal() {
  document.getElementById('shipmentModalTitle').textContent = 'Add Shipment';
  document.getElementById('isShipmentEdit').value = '0';
  const id = 'TRK-' + Date.now();
  document.getElementById('trackingIdDisplay').value = id;

  // Reset form fields but preserve the auto-generated tracking ID
  document.getElementById('shipmentRoute').value = '';
  document.getElementById('shipmentStatus').value = 'processing';
  document.getElementById('shipmentEta').value = '';

  populateRouteOptions('');
  document.getElementById('shipmentModal').classList.remove('hidden');
}

function openEditShipmentModal(rec) {
  document.getElementById('shipmentModalTitle').textContent = 'Edit Shipment';
  document.getElementById('isShipmentEdit').value = '1';
  document.getElementById('trackingIdDisplay').value = rec.tracking_id || '';

  // Set form fields
  document.getElementById('shipmentRoute').value = rec.route || '';
  document.getElementById('shipmentStatus').value = rec.status || 'processing';
  document.getElementById('shipmentEta').value = (rec.eta || '').replace(' ', 'T');

  populateRouteOptions(rec.route || '');
  document.getElementById('shipmentModal').classList.remove('hidden');
}

function closeShipmentModal() {
  document.getElementById('shipmentModal').classList.add('hidden');
}

// Delegate actions
const shipTbody = document.getElementById('shipments-tbody');
shipTbody.addEventListener('click', function(e) {
  const btn = e.target.closest('button[data-action]');
  if (!btn) return;
  const row = btn.closest('tr');
  const rec = row && row.dataset.record ? JSON.parse(row.dataset.record) : null;
  const action = btn.getAttribute('data-action');
  if (action === 'map' && rec) {
    locateShipmentOnMap(rec.tracking_id, rec.route || '');
  } else if (action === 'view' && rec) {
    Swal.fire({ title: 'Shipment Details', html: `<b>Tracking: ${escapeHtml(rec.tracking_id)}</b><br>Route: ${escapeHtml(rec.route || '')}<br>Status: ${statusBadge(rec.status)[1]}<br>ETA: ${escapeHtml(rec.eta || '')}`, icon: 'info', confirmButtonColor: '#E63946' });
  } else if (action === 'edit' && canEdit && rec) {
    openEditShipmentModal(rec);
  } else if (action === 'delete' && canDelete && rec) {
    deleteShipment(rec.tracking_id, rec.tracking_id);
  }
});

// Save handler
const shipmentForm = document.getElementById('shipmentForm');
shipmentForm.addEventListener('submit', async function(e) {
  e.preventDefault();
  if (!canEdit) return;
  const isEdit = document.getElementById('isShipmentEdit').value === '1';
  const payload = {
    tracking_id: document.getElementById('trackingIdDisplay').value.trim(),
    route: document.getElementById('shipmentRoute').value.trim(),
    status: document.getElementById('shipmentStatus').value,
    eta: document.getElementById('shipmentEta').value ? document.getElementById('shipmentEta').value.replace('T', ' ') : null
  };
  if (isEdit) payload.is_edit = 1;
  try {
    const res = await fetch('../includes/save_shipment.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to save shipment') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    showSuccess && showSuccess('Saved', data.message || 'Shipment saved');
    closeShipmentModal();
    loadShipments();
  } catch (err) {
    showError && showError('Error', err.message || 'Failed to save shipment');
  }
});

async function deleteShipment(trackingId, shipmentName) {
  const result = await Swal.fire({
    title: 'Are you sure?',
    text: `You are about to delete "${shipmentName}". This action cannot be undone.`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#E63946',
    cancelButtonColor: '#6B7280',
    confirmButtonText: 'Yes, delete it!'
  });
  if (!result.isConfirmed) return;
  try {
    const res = await fetch('../includes/delete_shipment.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ tracking_id: trackingId })
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to delete shipment') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    showSuccess && showSuccess('Deleted', data.message || 'Shipment deleted');
    loadShipments();
  } catch (e) {
    showError && showError('Error', e.message || 'Failed to delete shipment');
  }
}

// Close modal interactions
document.getElementById('shipmentModal').addEventListener('click', function(e) { if (e.target === this) closeShipmentModal(); });
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeShipmentModal(); });

// Initial load and auto-refresh
loadShipments();
if (typeof autoRefresh === 'function') {
  autoRefresh(loadShipments, 30000);
}

// Map starts hidden; initialize when toggled open
if (typeof autoRefresh === 'function') { autoRefresh(refreshShipmentsMap, 15000); }
startShipmentsAutoRefresh();

// Toggle checkbox wiring
(function(){
  const chk = document.getElementById('shipShowCurDestChk');
  if (!chk) return;
  chk.addEventListener('change', () => {
    shipmentsShowCurToDest = !!chk.checked;
    if (!shipmentsShowCurToDest) {
      // Remove all lines immediately
      Object.keys(shipmentsCurToDestLines).forEach(k => { try { if (shipmentsCurToDestLines[k]) shipmentsMap && shipmentsMap.removeLayer(shipmentsCurToDestLines[k]); } catch(_) {} delete shipmentsCurToDestLines[k]; });
    } else {
      // Re-render if we have data and map is ready
      if (shipmentsMapReady && Array.isArray(shipmentsLastData)) renderShipmentsCurDestLines(shipmentsLastData);
    }
  });
})();
</script>
