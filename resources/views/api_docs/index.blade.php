@extends('layouts.app')

@section('title', 'REST API Docs & Tester — CargoTrace')

@section('breadcrumb')
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#A5A497]"></i>
    <span class="font-semibold text-[#283B2D]">REST API</span>
@endsection

@section('content')
@php
    $isId = app()->getLocale() === 'id';
    $shipId = $samples['shipment_id'];
    $shipNum = $samples['shipment_number'];
    $excId = $samples['exception_id'];
    $custId = $samples['customer_id'];
    $carrierId = $samples['carrier_id'];
    $origId = $samples['origin_id'];
    $destId = $samples['destination_id'];

    $endpointGroups = [
        [
            'title' => $isId ? '1. Autentikasi (Sanctum)' : '1. Authentication (Sanctum)',
            'items' => [
                [
                    'method' => 'POST',
                    'path' => '/api/register',
                    'role' => 'Public',
                    'desc' => $isId ? 'Registrasi akun Customer baru & dapatkan token Bearer (201)' : 'Register a new Customer account & receive Bearer token (201)',
                    'body' => [
                        'name' => 'Demo API Customer',
                        'email' => 'demo.api.' . now()->format('His') . '@cargotrace.test',
                        'password' => 'password123',
                        'password_confirmation' => 'password123',
                        'phone' => '+62 812 5555 0199',
                        'company_name' => 'PT Demo Logistik',
                    ],
                ],
                [
                    'method' => 'POST',
                    'path' => '/api/login',
                    'role' => 'Public',
                    'desc' => $isId ? 'Login kredensial & ambil Sanctum Bearer token (200 / 401)' : 'Authenticate credentials & get Sanctum Bearer token (200 / 401)',
                    'body' => [
                        'email' => 'admin@cargotrace.test',
                        'password' => 'password',
                    ],
                ],
                [
                    'method' => 'GET',
                    'path' => '/api/user',
                    'role' => 'Auth',
                    'desc' => $isId ? 'Lihat profil pengguna dari token aktif' : 'Get authenticated user profile from active token',
                    'body' => null,
                ],
                [
                    'method' => 'POST',
                    'path' => '/api/logout',
                    'role' => 'Auth',
                    'desc' => $isId ? 'Cabut (revoke) token akses aktif' : 'Revoke current active access token',
                    'body' => null,
                ],
            ],
        ],
        [
            'title' => $isId ? '2. Pengiriman (Shipments)' : '2. Shipments CRUD',
            'items' => [
                [
                    'method' => 'GET',
                    'path' => '/api/shipments?per_page=10&sort_by=created_at&sort_dir=desc',
                    'role' => 'RBAC Scoped',
                    'desc' => $isId ? 'Daftar pengiriman dengan filter, pencarian, sort & pagination' : 'Paginated shipments with server-side filter, search & sorting',
                    'body' => null,
                ],
                [
                    'method' => 'POST',
                    'path' => '/api/shipments',
                    'role' => 'Admin / Operator',
                    'desc' => $isId ? 'Buat pengiriman baru (status awal CREATED, HTTP 201)' : 'Create new shipment (initial status CREATED, HTTP 201)',
                    'body' => [
                        'customer_id' => $custId,
                        'carrier_id' => $carrierId,
                        'origin_id' => $origId,
                        'destination_id' => $destId,
                        'cargo_type' => 'CBU_EV',
                        'total_weight_kg' => 6400,
                        'total_volume_cbm' => 45.5,
                        'expected_departure' => now()->addDay()->format('Y-m-d H:i:s'),
                        'expected_arrival' => now()->addDays(14)->format('Y-m-d H:i:s'),
                        'notes' => 'Created via CargoTrace Interactive API Tester.',
                    ],
                ],
                [
                    'method' => 'GET',
                    'path' => "/api/shipments/{$shipId}",
                    'role' => 'Owner / Op / Adm',
                    'desc' => $isId ? 'Detail pengiriman, evaluasi ETA/delay & cuaca (404 jika tidak ada)' : 'Shipment details, ETA/delay evaluation & weather (404 if missing)',
                    'body' => null,
                ],
                [
                    'method' => 'PATCH',
                    'path' => "/api/shipments/{$shipId}",
                    'role' => 'Admin / Operator',
                    'desc' => $isId ? 'Perbarui metadata atau jadwal pengiriman' : 'Update shipment metadata or schedule',
                    'body' => [
                        'notes' => 'Updated notes via interactive REST API tester.',
                    ],
                ],
                [
                    'method' => 'DELETE',
                    'path' => "/api/shipments/{$shipId}",
                    'role' => 'Admin Only',
                    'desc' => $isId ? 'Hapus pengiriman (soft delete, khusus Admin)' : 'Soft-delete shipment (Admin only)',
                    'body' => null,
                ],
            ],
        ],
        [
            'title' => $isId ? '3. Pelacakan & Kendala (Tracking & Exceptions)' : '3. Tracking & Exceptions',
            'items' => [
                [
                    'method' => 'GET',
                    'path' => "/api/shipments/{$shipId}/tracking",
                    'role' => 'Owner / Op / Adm',
                    'desc' => $isId ? 'Riwayat tracking kronologis & koordinat peta' : 'Chronological tracking timeline & route coordinates',
                    'body' => null,
                ],
                [
                    'method' => 'POST',
                    'path' => "/api/shipments/{$shipId}/tracking",
                    'role' => 'Admin / Operator',
                    'desc' => $isId ? 'Tambah tracking event baru (validasi FSM & urutan waktu)' : 'Append tracking event (FSM transition & chronological validation)',
                    'body' => [
                        'event_type' => 'TRANSIT_UPDATE',
                        'status' => 'IN_TRANSIT',
                        'location_name' => 'Singapore PSA Automotive Transshipment Hub',
                        'latitude' => 1.264,
                        'longitude' => 103.822,
                        'event_time' => now()->addHour()->format('Y-m-d H:i:s'),
                        'description' => 'Checkpoint update logged via REST API tester.',
                    ],
                ],
                [
                    'method' => 'GET',
                    'path' => "/api/shipments/{$shipId}/exceptions",
                    'role' => 'Owner / Op / Adm',
                    'desc' => $isId ? 'Daftar kendala operasional pada pengiriman' : 'List operational exceptions for shipment',
                    'body' => null,
                ],
                [
                    'method' => 'POST',
                    'path' => "/api/shipments/{$shipId}/exceptions",
                    'role' => 'Admin / Operator',
                    'desc' => $isId ? 'Catat kendala baru (default OPEN + hitung ulang ETA)' : 'Log new exception (default OPEN + ETA recalculation)',
                    'body' => [
                        'exception_type' => 'CUSTOMS_HOLD',
                        'severity' => 'MEDIUM',
                        'description' => 'Verifikasi dokumen bea cukai di pelabuhan transit.',
                        'delay_impact_hours' => 12,
                    ],
                ],
                [
                    'method' => 'PATCH',
                    'path' => "/api/exceptions/{$excId}",
                    'role' => 'Admin / Operator',
                    'desc' => $isId ? 'Ubah status kendala (INVESTIGATING / RESOLVED + resolved_at)' : 'Update exception status (INVESTIGATING / RESOLVED + resolved_at)',
                    'body' => [
                        'status' => 'INVESTIGATING',
                        'resolution_notes' => 'Tim operasional sedang memverifikasi dokumen manifest.',
                    ],
                ],
            ],
        ],
        [
            'title' => $isId ? '4. Master Data & Endpoint Publik' : '4. Master Data & Public Endpoints',
            'items' => [
                [
                    'method' => 'GET',
                    'path' => '/api/carriers',
                    'role' => 'Auth',
                    'desc' => $isId ? 'Daftar seluruh mitra ekspedisi aktif' : 'List active logistics carriers',
                    'body' => null,
                ],
                [
                    'method' => 'POST',
                    'path' => '/api/carriers',
                    'role' => 'Admin Only',
                    'desc' => $isId ? 'Tambah mitra ekspedisi baru (khusus Admin)' : 'Create new carrier (Admin only)',
                    'body' => [
                        'code' => 'HGH' . now()->format('s'),
                        'name' => 'Hoegh Autoliners',
                        'service_type' => 'RORO_SEA',
                        'contact_email' => 'ops@hoegh.com',
                        'contact_phone' => '+47 21 03 90 00',
                    ],
                ],
                [
                    'method' => 'GET',
                    'path' => '/api/locations',
                    'role' => 'Auth',
                    'desc' => $isId ? 'Daftar seluruh pelabuhan & hub otomotif' : 'List ports & automotive hub locations',
                    'body' => null,
                ],
                [
                    'method' => 'POST',
                    'path' => '/api/locations',
                    'role' => 'Admin Only',
                    'desc' => $isId ? 'Tambah lokasi hub/pelabuhan baru (khusus Admin)' : 'Create new hub/port location (Admin only)',
                    'body' => [
                        'code' => 'BRV' . now()->format('s'),
                        'name' => 'Bremerhaven Auto Terminal',
                        'type' => 'PORT',
                        'city' => 'Bremerhaven',
                        'country' => 'Germany',
                        'country_code' => 'DE',
                        'latitude' => 53.5625,
                        'longitude' => 8.5567,
                    ],
                ],
                [
                    'method' => 'GET',
                    'path' => "/api/public/track/{$shipNum}",
                    'role' => 'Public',
                    'desc' => $isId ? 'Pelacakan publik nomor resi tanpa token' : 'Public shipment tracking lookup without token',
                    'body' => null,
                ],
                [
                    'method' => 'GET',
                    'path' => '/api/geocode?q=Rotterdam',
                    'role' => 'Admin / Operator',
                    'desc' => $isId ? 'Resolusi koordinat via OpenStreetMap Nominatim' : 'Resolve hub coordinates via OpenStreetMap Nominatim',
                    'body' => null,
                ],
            ],
        ],
    ];
@endphp

<div class="space-y-5">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#283B2D] tracking-tight">
                {{ $isId ? 'Dokumentasi & Penguji REST API' : 'REST API Documentation & Live Tester' }}
            </h1>
            <p class="text-xs sm:text-sm text-[#858477] mt-0.5">
                {{ $isId ? 'Uji seluruh endpoint JSON Laravel Sanctum, otorisasi RBAC (401/403), validasi (422), dan FSM langsung dari browser.' : 'Inspect and test all Laravel Sanctum JSON endpoints, RBAC (401/403), validation (422), and FSM rules directly in the browser.' }}
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-[#E8EFE5] border border-[#BAC8AF] text-[11px] font-semibold text-[#344B3A]">
                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                <span>Laravel Sanctum Bearer</span>
            </span>
            <a href="{{ route('api_docs.postman') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-[#A58B72] hover:bg-[#8E755D] text-white text-xs font-semibold rounded-xl shadow-xs transition duration-200">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Postman Collection (.json)</span>
            </a>
        </div>
    </div>

    <!-- Sanctum Token Quick Bar -->
    <div class="bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-4 space-y-3">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-full bg-[#E8EFE5] text-[#344B3A] flex items-center justify-center shrink-0">
                    <i data-lucide="key-round" class="w-4 h-4"></i>
                </div>
                <div>
                    <div class="text-xs font-bold text-[#283B2D]">Sanctum Bearer Token</div>
                    <div class="text-[11px] text-[#858477]">
                        {{ $isId ? 'Gunakan tombol cepat di samping untuk login via POST /api/login dan mengisi token otomatis (tanpa cookie sesi agar uji 401/403 akurat).' : 'Use quick-login buttons to call POST /api/login and populate a real Sanctum token (cookie-free for accurate 401/403 testing).' }}
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                <button type="button" onclick="quickApiLogin('admin@cargotrace.test', 'Admin')"
                        class="px-3 py-1.5 rounded-xl bg-[#344B3A] hover:bg-[#405747] text-white font-semibold transition cursor-pointer">
                    Token Admin
                </button>
                <button type="button" onclick="quickApiLogin('operator@cargotrace.test', 'Operator')"
                        class="px-3 py-1.5 rounded-xl bg-[#789477] hover:bg-[#627D61] text-white font-semibold transition cursor-pointer">
                    Token Operator
                </button>
                <button type="button" onclick="quickApiLogin('customer@cargotrace.test', 'Customer')"
                        class="px-3 py-1.5 rounded-xl bg-[#A58B72] hover:bg-[#8E755D] text-white font-semibold transition cursor-pointer">
                    Token Customer
                </button>
                <button type="button" onclick="clearApiToken()"
                        class="px-3 py-1.5 rounded-xl bg-[#F6E6E3] hover:bg-[#C77C70] text-[#A45549] hover:text-white font-semibold transition cursor-pointer">
                    {{ $isId ? 'Hapus Token (Uji 401)' : 'Clear Token (Test 401)' }}
                </button>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <span class="px-2.5 py-2 rounded-xl bg-[#F7F5EF] border border-[#E5E1D6] text-[11px] font-mono font-semibold text-[#858477] shrink-0">Bearer</span>
            <input type="text" id="apiTokenInput"
                   placeholder="{{ $isId ? 'Belum ada token — klik salah satu tombol Token di atas atau jalankan POST /api/login' : 'No token set — click a Token button above or run POST /api/login' }}"
                   class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] text-xs font-mono text-[#283B2D] focus:outline-none">
            <span id="apiTokenRoleBadge" class="hidden px-2.5 py-1.5 rounded-xl bg-[#E8EFE5] border border-[#BAC8AF] text-[11px] font-semibold text-[#344B3A] whitespace-nowrap"></span>
        </div>
    </div>

    <!-- Two-Column Workspace: Left Endpoint Catalog / Right Interactive Tester -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

        <!-- Left: Categorized Endpoint Catalog -->
        <div class="xl:col-span-6 space-y-4">
            @foreach($endpointGroups as $group)
                <div class="bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas overflow-hidden">
                    <div class="px-4 py-3 bg-[#F7F5EF] border-b border-[#E5E1D6] flex items-center justify-between">
                        <h2 class="text-xs font-bold text-[#283B2D] uppercase tracking-wider">{{ $group['title'] }}</h2>
                        <span class="text-[10.5px] font-semibold text-[#858477]">{{ count($group['items']) }} endpoints</span>
                    </div>
                    <div class="divide-y divide-[#E5E1D6]/80">
                        @foreach($group['items'] as $ep)
                            @php
                                $methodStyle = match($ep['method']) {
                                    'GET' => 'bg-[#E8EFE5] text-[#344B3A] border-[#BAC8AF]',
                                    'POST' => 'bg-[#EFE5D8] text-[#6E5945] border-[#D8C5AD]',
                                    'PATCH', 'PUT' => 'bg-[#6F91A7]/15 text-[#48687E] border-[#6F91A7]/40',
                                    'DELETE' => 'bg-[#F6E6E3] text-[#A45549] border-[#C77C70]/50',
                                    default => 'bg-[#F7F5EF] text-[#283B2D] border-[#E5E1D6]',
                                };
                            @endphp
                            <button type="button"
                                    onclick='selectEndpoint(this, @json($ep["method"]), @json($ep["path"]), @json($ep["body"]))'
                                    class="endpoint-row w-full text-left px-4 py-3 hover:bg-[#F7F5EF]/80 transition flex items-start justify-between gap-3 cursor-pointer">
                                <div class="min-w-0 space-y-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="inline-flex items-center justify-center min-w-[54px] px-2 py-0.5 rounded-lg text-[10px] font-mono font-bold border {{ $methodStyle }}">
                                            {{ $ep['method'] }}
                                        </span>
                                        <span class="font-mono text-xs font-bold text-[#283B2D] break-all">{{ $ep['path'] }}</span>
                                    </div>
                                    <p class="text-[11px] text-[#858477] leading-snug">{{ $ep['desc'] }}</p>
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-[#F7F5EF] border border-[#E5E1D6] text-[9.5px] font-semibold text-[#586A5C] whitespace-nowrap shrink-0 mt-0.5">
                                    {{ $ep['role'] }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Right: Sticky Live API Tester -->
        <div class="xl:col-span-6 xl:sticky xl:top-20 space-y-4">
            <div class="bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-5 space-y-4">
                <div class="flex items-center justify-between border-b border-[#E5E1D6] pb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-[#344B3A] text-white flex items-center justify-center">
                            <i data-lucide="terminal" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-[#283B2D]">{{ $isId ? 'Penguji Endpoint Langsung' : 'Live API Request Runner' }}</h2>
                            <p class="text-[11px] text-[#858477]">{{ $isId ? 'Klik endpoint di kiri atau ubah langsung URL & body JSON' : 'Click any endpoint on the left or edit URL & JSON payload directly' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Method + URL + Send -->
                <div class="flex flex-col sm:flex-row gap-2">
                    <select id="testerMethod" onchange="toggleBodyVisibility()"
                            class="px-3 py-2.5 rounded-xl bg-[#F7F5EF] border border-[#E5E1D6] text-xs font-mono font-bold text-[#283B2D] focus:outline-none focus:border-[#789477]">
                        <option value="GET">GET</option>
                        <option value="POST">POST</option>
                        <option value="PUT">PUT</option>
                        <option value="PATCH">PATCH</option>
                        <option value="DELETE">DELETE</option>
                    </select>
                    <input type="text" id="testerUrl" value="/api/public/track/{{ $shipNum }}"
                           class="flex-1 px-3 py-2.5 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] text-xs font-mono text-[#283B2D] focus:outline-none">
                    <button type="button" id="sendRequestBtn" onclick="sendApiRequest()"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#344B3A] hover:bg-[#405747] text-white text-xs font-semibold rounded-xl shadow-xs transition cursor-pointer whitespace-nowrap">
                        <i data-lucide="send" class="w-3.5 h-3.5"></i>
                        <span>{{ $isId ? 'Kirim' : 'Send' }}</span>
                    </button>
                </div>

                <!-- JSON Request Body -->
                <div id="testerBodyWrapper" class="hidden space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="testerBody" class="text-[11px] font-semibold text-[#283B2D]">Request Body (JSON)</label>
                        <button type="button" onclick="formatRequestBody()" class="text-[10.5px] font-semibold text-[#A58B72] hover:text-[#344B3A] cursor-pointer">
                            Format JSON
                        </button>
                    </div>
                    <textarea id="testerBody" rows="8" spellcheck="false"
                              class="w-full p-3 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] text-xs font-mono text-[#283B2D] focus:outline-none leading-relaxed"></textarea>
                </div>

                <!-- Live JSON Response -->
                <div class="space-y-2 pt-1">
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <div class="flex items-center gap-2">
                            <span class="text-[11px] font-semibold text-[#283B2D]">Response</span>
                            <span id="responseStatusBadge" class="hidden px-2.5 py-0.5 rounded-full text-[10.5px] font-mono font-bold"></span>
                            <span id="responseTimeBadge" class="hidden text-[10.5px] font-mono text-[#858477]"></span>
                        </div>
                        <button type="button" onclick="copyApiResponse()"
                                class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#858477] hover:text-[#283B2D] cursor-pointer">
                            <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                            <span id="copyRespLabel">{{ $isId ? 'Salin JSON' : 'Copy JSON' }}</span>
                        </button>
                    </div>

                    <pre id="testerResponse"
                         class="w-full min-h-[260px] max-h-[460px] overflow-auto p-4 rounded-xl bg-[#283B2D] text-[#E8EFE5] text-[11.5px] font-mono leading-relaxed whitespace-pre-wrap break-words">// {{ $isId ? 'Klik tombol "Kirim" atau pilih salah satu endpoint di sebelah kiri untuk melihat respons JSON.' : 'Click "Send" or pick any endpoint on the left to inspect the live JSON response.' }}</pre>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
const TOKEN_STORAGE_KEY = 'cargotrace_api_tester_token';
const ROLE_STORAGE_KEY = 'cargotrace_api_tester_role';

document.addEventListener('DOMContentLoaded', () => {
    const savedToken = sessionStorage.getItem(TOKEN_STORAGE_KEY);
    const savedRole = sessionStorage.getItem(ROLE_STORAGE_KEY);
    if (savedToken) {
        document.getElementById('apiTokenInput').value = savedToken;
        if (savedRole) {
            showRoleBadge(savedRole);
        }
    }
    toggleBodyVisibility();
});

function showRoleBadge(roleLabel) {
    const badge = document.getElementById('apiTokenRoleBadge');
    badge.textContent = 'Role: ' + roleLabel;
    badge.classList.remove('hidden');
}

function setApiToken(token, roleLabel = null) {
    document.getElementById('apiTokenInput').value = token;
    sessionStorage.setItem(TOKEN_STORAGE_KEY, token);
    if (roleLabel) {
        sessionStorage.setItem(ROLE_STORAGE_KEY, roleLabel);
        showRoleBadge(roleLabel);
    }
}

function clearApiToken() {
    document.getElementById('apiTokenInput').value = '';
    sessionStorage.removeItem(TOKEN_STORAGE_KEY);
    sessionStorage.removeItem(ROLE_STORAGE_KEY);
    document.getElementById('apiTokenRoleBadge').classList.add('hidden');
}

function toggleBodyVisibility() {
    const method = document.getElementById('testerMethod').value;
    const wrapper = document.getElementById('testerBodyWrapper');
    if (['POST', 'PUT', 'PATCH'].includes(method)) {
        wrapper.classList.remove('hidden');
    } else {
        wrapper.classList.add('hidden');
    }
}

function selectEndpoint(btn, method, path, body) {
    document.querySelectorAll('.endpoint-row').forEach(el => el.classList.remove('bg-[#E8EFE5]/60'));
    if (btn) {
        btn.classList.add('bg-[#E8EFE5]/60');
    }

    document.getElementById('testerMethod').value = method;
    document.getElementById('testerUrl').value = path;
    document.getElementById('testerBody').value = body ? JSON.stringify(body, null, 2) : '';
    toggleBodyVisibility();

    if (window.innerWidth < 1280) {
        document.getElementById('testerUrl').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

function formatRequestBody() {
    const el = document.getElementById('testerBody');
    try {
        if (el.value.trim()) {
            el.value = JSON.stringify(JSON.parse(el.value), null, 2);
        }
    } catch (e) {
        alert('JSON tidak valid: ' + e.message);
    }
}

async function quickApiLogin(email, roleLabel) {
    document.getElementById('testerMethod').value = 'POST';
    document.getElementById('testerUrl').value = '/api/login';
    document.getElementById('testerBody').value = JSON.stringify({ email, password: 'password' }, null, 2);
    toggleBodyVisibility();
    await sendApiRequest(roleLabel);
}

async function sendApiRequest(autoRoleLabel = null) {
    const method = document.getElementById('testerMethod').value;
    const url = document.getElementById('testerUrl').value.trim();
    const token = document.getElementById('apiTokenInput').value.trim();
    const bodyText = document.getElementById('testerBody').value.trim();

    const btn = document.getElementById('sendRequestBtn');
    const respPre = document.getElementById('testerResponse');
    const statusBadge = document.getElementById('responseStatusBadge');
    const timeBadge = document.getElementById('responseTimeBadge');

    btn.disabled = true;
    btn.classList.add('opacity-70');
    respPre.textContent = 'Sending ' + method + ' ' + url + ' ...';

    const headers = { 'Accept': 'application/json' };
    if (token !== '') {
        headers['Authorization'] = 'Bearer ' + token;
    }

    const fetchOptions = {
        method,
        headers,
        credentials: 'omit',
    };

    if (['POST', 'PUT', 'PATCH'].includes(method) && bodyText !== '') {
        headers['Content-Type'] = 'application/json';
        fetchOptions.body = bodyText;
    }

    const start = performance.now();
    try {
        const res = await fetch(url, fetchOptions);
        const elapsed = Math.round(performance.now() - start);
        const rawText = await res.text();

        let parsed = null;
        try {
            parsed = JSON.parse(rawText);
            respPre.textContent = JSON.stringify(parsed, null, 2);
        } catch {
            respPre.textContent = rawText || '(Empty response)';
        }

        statusBadge.classList.remove('hidden', 'bg-[#E8EFE5]', 'text-[#344B3A]', 'bg-[#EFE5D8]', 'text-[#8A6936]', 'bg-[#F6E6E3]', 'text-[#A45549]');
        if (res.status >= 200 && res.status < 300) {
            statusBadge.classList.add('bg-[#E8EFE5]', 'text-[#344B3A]');
        } else if (res.status >= 400 && res.status < 500) {
            statusBadge.classList.add('bg-[#EFE5D8]', 'text-[#8A6936]');
        } else {
            statusBadge.classList.add('bg-[#F6E6E3]', 'text-[#A45549]');
        }
        statusBadge.textContent = res.status + ' ' + res.statusText;
        timeBadge.textContent = elapsed + ' ms';
        timeBadge.classList.remove('hidden');

        // Auto-save Sanctum Bearer token on successful /api/login or /api/register
        if (res.ok && parsed && parsed.data && parsed.data.token) {
            const roleName = autoRoleLabel || (parsed.data.user ? parsed.data.user.role : 'user');
            setApiToken(parsed.data.token, roleName);
        }
        if (res.ok && url.includes('/api/logout')) {
            clearApiToken();
        }
    } catch (err) {
        respPre.textContent = 'Request failed: ' + err.message;
    } finally {
        btn.disabled = false;
        btn.classList.remove('opacity-70');
    }
}

function copyApiResponse() {
    const text = document.getElementById('testerResponse').textContent;
    navigator.clipboard.writeText(text).then(() => {
        const lbl = document.getElementById('copyRespLabel');
        const old = lbl.textContent;
        lbl.textContent = 'Copied!';
        setTimeout(() => { lbl.textContent = old; }, 1400);
    });
}
</script>
@endpush
