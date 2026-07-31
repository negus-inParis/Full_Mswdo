@push('styles')
<link rel="stylesheet" href="{{ asset('css/maplibre-gl.css') }}" />
<link rel="stylesheet" href="{{ asset('css/pages/map/map-base.css') }}?v={{ time() }}" />
<link rel="stylesheet" href="{{ asset('css/pages/map/map-controls.css') }}?v={{ time() }}" />
<link rel="stylesheet" href="{{ asset('css/pages/map/map-panels.css') }}?v={{ time() }}" />
<link rel="stylesheet" href="{{ asset('css/pages/map/map-immersive.css') }}?v={{ time() }}" />
<link rel="stylesheet" href="{{ asset('css/pages/map/map-density.css') }}?v={{ time() }}" />
<link rel="stylesheet" href="{{ asset('css/pages/map/map-evacuation.css') }}?v={{ time() }}" />
<link rel="stylesheet" href="{{ asset('css/pages/map/map-popups.css') }}?v={{ time() }}" />
@endpush

{{-- Stats Bar --}}
<div class="map-stats">
    <div class="map-stat-card">
        <div class="map-stat-icon" style="background:linear-gradient(135deg,#4f46e5,#6366f1);">
            <i class="fas fa-users"></i>
        </div>
        <div>
            <div class="map-stat-value">{{ number_format($totalFamilies) }}</div>
            <div class="map-stat-label">Registered Families</div>
        </div>
    </div>
    <div class="map-stat-card">
        <div class="map-stat-icon" style="background:linear-gradient(135deg,#0284c7,#38bdf8);">
            <i class="fas fa-map"></i>
        </div>
        <div>
            <div class="map-stat-value">{{ $totalBarangays }}</div>
            <div class="map-stat-label">Barangays with Records</div>
        </div>
    </div>
    <div class="map-stat-card">
        <div class="map-stat-icon" style="background:linear-gradient(135deg,#059669,#10b981);">
            <i class="fas fa-hospital"></i>
        </div>
        <div>
            <div class="map-stat-value">{{ $totalEvacSites }}</div>
            <div class="map-stat-label">Evacuation Sites</div>
        </div>
    </div>
    <div class="map-stat-card">
        <div class="map-stat-icon" style="background:linear-gradient(135deg,#d97706,#f59e0b);">
            <i class="fas fa-check-circle"></i>
        </div>
        <div>
            <div class="map-stat-value">{{ $activeEvacSites }}</div>
            <div class="map-stat-label">Active Sites</div>
        </div>
    </div>
</div>

{{-- Map Container --}}
<div id="mapContainer">
    <div id="map" style="width:100%;height:100%;"></div>

    {{-- Google Maps Style Left Detail Panel --}}
    <div class="map-detail-panel" id="mapDetailPanel">
        {{-- Collapse Pull-Tab Button --}}
        <button class="panel-toggle-tab" id="btnToggleAppSidebar" onclick="toggleMapPanels()" title="Collapse Panel">
            <i class="fas fa-chevron-left"></i>
        </button>

        <div class="panel-head" id="panelHead">
            <button class="panel-close-btn" onclick="closeDetailPanel()" title="Close details">
                <i class="fas fa-times"></i>
            </button>
            <div class="panel-header-icon" id="panelHeaderIcon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="panel-header-text">
                <h3 class="panel-title" id="panelTitle">—</h3>
                <p class="panel-subtitle" id="panelSubtitle">Balilihan, Bohol</p>
            </div>
        </div>
        <div class="panel-body" id="panelBody">
            <div class="brgy-loading" id="panelLoading" style="display:none; padding:40px 20px;">
                <div class="spinner"></div>
                <div id="panelLoadingText">Loading details…</div>
            </div>
            <div id="panelContent"></div>
        </div>
        <div class="panel-foot" id="panelFoot" style="display:none;">
            {{-- Dynamic actions --}}
        </div>
    </div>

    {{-- Google Maps Style Search Bar --}}
    <div class="map-search-container" id="mapSearchContainer">
        <div class="map-search-box">
            <i class="fas fa-search search-icon"></i>
            <input type="text" id="mapSearchInput" placeholder="Search families, members, barangays..." autocomplete="off">
            <button id="mapSearchClearBtn" class="clear-btn" style="display:none;" title="Clear search">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="map-search-results" id="mapSearchResults" style="display:none;"></div>
    </div>

    {{-- Pick mode toolbar --}}
    <div class="map-pick-toolbar" id="pickToolbar">
        <div class="pick-toolbar-icon">
            <i class="fas fa-crosshairs"></i>
        </div>
        <div class="pick-toolbar-text">
            <div class="pick-title">Click anywhere to drop a pin</div>
            <div class="pick-sub">Landmarks are ON — tap a spot or search for a place</div>
        </div>
        <div class="pick-toolbar-search">
            <i class="fas fa-search search-icon-mini"></i>
            <input type="text" id="pickSearchInput" placeholder="Search schools, churches, buildings..." autocomplete="off">
            <div class="pick-search-results" id="pickSearchResults"></div>
        </div>
        <button class="pick-cancel-btn" onclick="cancelPickMode()"><i class="fas fa-times" style="margin-right:4px;"></i> Cancel</button>
    </div>

    {{-- Google Maps Style Left Sidebar (icon bar) --}}
    <div class="map-left-sidebar" id="mapLeftSidebar">
        {{-- Group 1: View Controls --}}
        <div class="sidebar-group">
            <div style="position:relative;">
                <button class="map-sidebar-btn" id="btnMapType" onclick="toggleMapTypeFlyout()">
                    <i class="fas fa-layer-group"></i>
                    <span class="btn-tooltip">Map Type</span>
                </button>
                <div class="map-type-flyout" id="mapTypeFlyout">
                    <div class="map-type-opt active" onclick="switchLayer('street', this)" data-layer="street">
                        <div class="opt-icon" style="background:linear-gradient(135deg,#3b82f6,#93c5fd);"><i class="fas fa-road"></i></div>
                        <div class="opt-label">Street</div>
                    </div>
                    <div class="map-type-opt" onclick="switchLayer('topo', this)" data-layer="topo">
                        <div class="opt-icon" style="background:linear-gradient(135deg,#059669,#6ee7b7);"><i class="fas fa-mountain"></i></div>
                        <div class="opt-label">Terrain</div>
                    </div>
                    <div class="map-type-opt" onclick="switchLayer('satellite', this)" data-layer="satellite">
                        <div class="opt-icon" style="background:linear-gradient(135deg,#1e293b,#64748b);"><i class="fas fa-satellite"></i></div>
                        <div class="opt-label">Satellite</div>
                    </div>
                </div>
            </div>

            {{-- Density Index Toggle --}}
            <div style="position:relative;">
                <button class="map-sidebar-btn" id="btnDensityIndex" onclick="toggleDensityPanel()">
                    <i class="fas fa-chart-bar"></i>
                    <span class="btn-tooltip">Density Index</span>
                </button>
            </div>
        </div>

        <div class="sidebar-divider"></div>

        {{-- Group 2: Data Layers --}}
        <div class="sidebar-group">
            {{-- Landmarks Toggle --}}
            <button class="map-sidebar-btn" id="btnLandmarks" onclick="toggleLandmarksBtn()">
                <i class="fas fa-map-marker-alt"></i>
                <span class="btn-tooltip">Landmarks</span>
            </button>

            {{-- Evacuation Sites Toggle --}}
            <button class="map-sidebar-btn" id="btnEvacuationSites" onclick="toggleEvacuationSitesList()">
                <i class="fas fa-hospital"></i>
                <span class="evac-count-badge" id="evacCount">{{ $totalEvacSites }}</span>
                <span class="btn-tooltip">Evacuation Sites</span>
            </button>
        </div>

        <div style="margin-top:auto;"></div>

        {{-- Group 3: Bottom Actions --}}
        <div class="sidebar-group">
            <button class="map-sidebar-btn" id="btnImmersive" onclick="toggleImmersive()">
                <i class="fas fa-expand"></i>
                <span class="btn-tooltip">Immersive Mode</span>
            </button>
        </div>
    </div>

    {{-- Density Index — Compact Dashboard Card --}}
    <div class="density-card" id="densityFlyout">
        {{-- Header --}}
        <div class="density-card-header">
            <div class="density-card-title">
                <div class="density-pulse-dot"></div>
                <span>Population Density</span>
            </div>
            <button class="density-card-close" onclick="toggleDensityPanel()" title="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>

        {{-- Summary Stats --}}
        <div class="density-stats-row" id="densityStatsRow"></div>

        {{-- Chart + Top List --}}
        <div class="density-chart-area">
            <div class="density-donut-wrap">
                <canvas id="densityDonutChart"></canvas>
                <div class="density-donut-center" id="densityDonutCenter">
                    <span class="donut-big">31</span>
                    <span class="donut-label">Barangays</span>
                </div>
            </div>
            <div class="density-top-list" id="densityTopList"></div>
        </div>

        {{-- Compact Legend --}}
        <div class="density-inline-legend" id="densityLegendGrid"></div>
    </div>
</div>

{{-- Evacuation Site Modal --}}
<div class="evac-modal-overlay" id="evacModalOverlay">
    <div class="evac-modal">
        {{-- Header --}}
        <div class="evac-modal-head">
            <h3 id="evacModalTitle"><i class="fas fa-plus-circle" style="color:#10b981;" id="evacModalIcon"></i> Add Evacuation Site</h3>
            <p class="subtitle" id="evacModalSubtitle">Fill in the details and set a location on the map.</p>
        </div>
        <input type="hidden" id="evacId" value="">

        {{-- Scrollable body --}}
        <div class="evac-modal-body">
            {{-- Section: Site Details --}}
            <div class="evac-section">
                <div class="evac-section-title"><i class="fas fa-info-circle"></i> Site Details</div>
                <div class="evac-form-grid">
                    <div class="evac-form-group full-width">
                        <label>Site Name <span class="req">*</span></label>
                        <input type="text" id="evacName" placeholder="e.g., Balilihan Central School">
                    </div>
                    <div class="evac-form-group">
                        <label>Type <span class="req">*</span></label>
                        <select id="evacType">
                            <option value="School">School</option>
                            <option value="Barangay Hall">Barangay Hall</option>
                            <option value="Church">Church</option>
                            <option value="Gymnasium">Gymnasium</option>
                            <option value="Covered Court">Covered Court</option>
                            <option value="Community Center">Community Center</option>
                            <option value="Government Building">Government Building</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="evac-form-group">
                        <label>Barangay <span class="req">*</span></label>
                        <select id="evacBarangay">
                            <option value="">-- Select --</option>
                            @foreach(['Baucan Norte','Baucan Sur','Boctol','Boyog Norte','Boyog Proper','Boyog Sur','Cabad','Candasig','Cantalid','Cantomimbo','Cogon','Datag Norte','Datag Sur','Del Carmen Este (DCE)','Del Carmen Norte (DCN)','Del Carmen Sur (DCS)','Del Carmen Weste (DCW)','Del Rosario','Dorol','Haguilanan Grande','Hanopol Este','Hanopol Norte','Hanopol Weste','Magsija','Maslog','Sagasa','Sal-ing','San Isidro','San Roque','Santo Niño','Tagustusan'] as $brgy)
                                <option value="{{ $brgy }}">{{ $brgy }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="evac-form-group">
                        <label>Capacity (persons)</label>
                        <input type="number" id="evacCapacity" placeholder="e.g., 200">
                    </div>
                    <div class="evac-form-group">
                        <label>Status <span class="req">*</span></label>
                        <select id="evacStatus">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                            <option value="Under Repair">Under Repair</option>
                            <option value="Full Capacity">Full Capacity</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Section: Location --}}
            <div class="evac-section">
                <div class="evac-section-title"><i class="fas fa-map-marker-alt"></i> Location</div>
                <div class="evac-location-strip">
                    <button type="button" class="evac-loc-btn pin-btn" onclick="startPickingLocation()">
                        <i class="fas fa-map-pin"></i> Drop Pin on Map
                    </button>
                    <button type="button" class="evac-loc-btn search-btn" onclick="startPickSearchMode()">
                        <i class="fas fa-search-location"></i> Search Place
                    </button>
                </div>
                <div class="evac-coords-row">
                    <div class="evac-coord-chip" id="chipLat">
                        <span class="coord-label">Lat</span>
                        <span class="coord-value" id="evacLatDisplay">—</span>
                        <input type="hidden" id="evacLat" value="">
                    </div>
                    <div class="evac-coord-chip" id="chipLng">
                        <span class="coord-label">Lng</span>
                        <span class="coord-value" id="evacLngDisplay">—</span>
                        <input type="hidden" id="evacLng" value="">
                    </div>
                </div>
            </div>

            {{-- Section: Contact --}}
            <div class="evac-section">
                <div class="evac-section-title"><i class="fas fa-address-book"></i> Contact & Address</div>
                <div class="evac-form-grid">
                    <div class="evac-form-group">
                        <label>Contact Person</label>
                        <input type="text" id="evacContactPerson" placeholder="e.g., Juan Dela Cruz">
                    </div>
                    <div class="evac-form-group">
                        <label>Contact Number</label>
                        <input type="text" id="evacContactNumber" placeholder="e.g., 09171234567">
                    </div>
                    <div class="evac-form-group full-width">
                        <label>Address</label>
                        <input type="text" id="evacAddress" placeholder="Specific address or landmark">
                    </div>
                </div>
            </div>

            {{-- Section: Notes --}}
            <div class="evac-section">
                <div class="evac-section-title"><i class="fas fa-sticky-note"></i> Additional Notes</div>
                <div class="evac-form-group">
                    <textarea id="evacNotes" placeholder="Available facilities, accessibility info, etc."></textarea>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="evac-modal-foot">
            <button class="evac-btn-cancel" onclick="closeEvacModal()">Cancel</button>
            <button class="evac-btn-save" onclick="saveEvacSite()">
                <i class="fas fa-save" style="margin-right:6px;"></i> Save Site
            </button>
        </div>
    </div>
</div>

{{-- Toast --}}
<div class="map-toast" id="mapToast">
    <span class="toast-icon"><i class="fas fa-check-circle"></i></span>
    <span id="mapToastMsg"></span>
</div>

<script>
    window.MAP_DATA = {
        balilihanGeoJSON: {!! file_exists(base_path('scratch/balilihan_precise.geojson')) ? file_get_contents(base_path('scratch/balilihan_precise.geojson')) : '{"type":"FeatureCollection","features":[]}' !!},
        balilihanBorder: {!! file_exists(base_path('scratch/balilihan_border.json')) ? file_get_contents(base_path('scratch/balilihan_border.json')) : '[]' !!},
        barangayCounts: @json($barangayCounts ?? []),
        evacuationSitesData: @json($evacuationSites ?? []),
        csrfToken: '{{ csrf_token() }}'
    };
</script>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/maplibre-gl.js') }}"></script>
<script src="{{ asset('js/map/config.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/map/init.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/map/mask.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/map/layers.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/map/utils.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/map/toast.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/map/immersive.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/map/density.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/map/sidebar.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/map/panel.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/map/search.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/map/picker.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/map/barangays.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/map/evacuation.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/map/app.js') }}?v={{ time() }}"></script>
@endpush
