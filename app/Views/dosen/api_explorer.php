<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
.api-page{max-width:1500px;animation:apiIn .35s ease}
@keyframes apiIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
@keyframes apiSpin{to{transform:rotate(360deg)}}
@keyframes apiPulse{50%{box-shadow:0 0 0 5px rgba(34,197,94,.1)}}

.api-card{
    background:#fff;border:1px solid #e7edf7;border-radius:18px;
    padding:23px;margin-bottom:20px;
    box-shadow:0 5px 22px rgba(25,45,75,.045)
}
.api-card-title{display:flex;align-items:center;gap:11px;
    font-size:17px;font-weight:800;color:#17365e;margin-bottom:20px}
.api-icon{width:38px;height:38px;display:grid;place-items:center;
    border-radius:12px;background:#eaf1ff;color:#2864e8;font-size:18px}
.api-intro{margin-bottom:22px}
.api-intro h2{color:#17365e;font-size:25px;font-weight:800}
.api-intro p{color:#8796aa;font-size:13px}

.request-row{display:grid;grid-template-columns:125px minmax(0,1fr) 110px;gap:10px}
.request-row .form-select,.request-row .form-control{min-height:48px;border-radius:11px;font-weight:600}
.method-select{font-weight:800!important;color:#16834c}
.btn-send{background:linear-gradient(135deg,#2864e8,#174fc9);border:none;color:#fff;font-weight:700;border-radius:11px;transition:.2s}
.btn-send:hover{color:#fff;transform:translateY(-2px);box-shadow:0 5px 15px rgba(40,100,232,.25)}
.btn-send:disabled{opacity:.7;cursor:not-allowed}

.api-key-box{margin-top:18px;padding:17px;border:1px solid #e0e9f8;border-radius:13px;background:linear-gradient(135deg,#f8faff,#fff)}
.api-key-box label{font-weight:800;color:#17365e}
.api-key-box .form-control{min-height:45px;border-radius:10px}
.key-input-wrap{display:flex;position:relative}
.key-input-wrap input{padding-right:48px}
.toggle-key{position:absolute;right:8px;top:50%;transform:translateY(-50%);
    background:none;border:0;color:#64748b;padding:7px;cursor:pointer}
.toggle-key:hover{color:#2864e8}

.request-body{display:none;margin-top:18px}
.request-body.show{display:block;animation:apiIn .25s}
.request-body textarea{min-height:170px;font-family:Consolas,monospace;font-size:13px;border-radius:10px}
.body-tools{display:flex;flex-wrap:wrap;gap:7px;margin:9px 0}

.quick-label{font-size:12px;font-weight:800;color:#8796aa;margin:22px 0 10px;letter-spacing:.4px}
.quick-buttons{display:flex;flex-wrap:wrap;gap:8px}
.quick-btn,.tool-btn{border:1px solid #e0e9f8;background:#f5f8ff;color:#2458b8;
    border-radius:10px;padding:10px 13px;font-size:12px;font-weight:700;transition:.2s}
.quick-btn:hover,.tool-btn:hover{background:#e8efff;border-color:#b9cefa;transform:translateY(-1px)}
.tool-btn{padding:8px 11px}
.tool-btn.neutral{background:#fff;color:#64748b}
.tool-btn.danger{color:#dc3545;background:#fff;border-color:#f2dada}
.tool-btn.active-favorite{color:#d97706;background:#fffbeb;border-color:#fde68a}

.live-tools{display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin-top:18px;padding:15px;background:#f8faff;border:1px solid #e5edfa;border-radius:13px}
.live-tools label{font-weight:700;color:#17365e;font-size:12px}
.live-tools .form-select{width:auto;min-width:100px;border-radius:9px}
.live-indicator{display:inline-flex;align-items:center;gap:7px;color:#64748b;font-size:12px;font-weight:700}
.live-indicator.active{color:#16834c}
.live-dot{width:9px;height:9px;background:#94a3b8;border-radius:50%}
.live-indicator.active .live-dot{background:#22c55e;animation:apiPulse 1.8s infinite}

.response-top{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:17px}
.response-meta{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.response-status{background:#e2f8ec;color:#16834c;padding:7px 13px;border-radius:20px;font-size:12px;font-weight:800}
.response-status.error{background:#fff0f0;color:#d13b3b}
.response-status.loading{background:#eaf1ff;color:#2864e8}
.response-info{color:#71819a;font-size:12px;font-weight:600}

.response-tabs{display:flex;gap:5px;border-bottom:1px solid #e9eef6;margin-bottom:15px;flex-wrap:wrap}
.response-tab{border:0;background:transparent;color:#70819a;padding:11px 17px;font-weight:700;font-size:12px;border-radius:9px 9px 0 0;transition:.2s}
.response-tab:hover{background:#f3f6fc}
.response-tab.active{background:#2864e8;color:#fff}

.response-code{background:#172337;color:#d8e5f5;border-radius:13px;padding:20px;
    min-height:220px;max-height:520px;overflow:auto;font-size:12px;line-height:1.8;
    white-space:pre-wrap;overflow-wrap:anywhere;font-family:Consolas,monospace}
.response-table-wrap{overflow:auto;max-height:520px;border:1px solid #e9eef6;border-radius:12px}
.response-table{width:100%;border-collapse:collapse;font-size:12px}
.response-table th,.response-table td{border:1px solid #e9eef6;padding:10px;text-align:left;vertical-align:top;color:#111827}
.response-table th{background:#eaf2ff;color:#172337;position:sticky;top:0;z-index:1;font-weight:800}
.response-table tbody tr:nth-child(even){background:#f8faff}
.response-table tbody tr:hover{background:#edf4ff}
.response-table td{max-width:350px;overflow-wrap:anywhere}

.pagination-tools{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:12px}
.pagination-tools select{width:auto}
.pagination-tools button{border:1px solid #dce4ef;background:#fff;border-radius:8px;padding:7px 12px;font-size:12px;font-weight:700;color:#52627a}
.pagination-tools button:disabled{opacity:.4;cursor:not-allowed}
.pagination-info{font-size:12px;color:#71819a;font-weight:600}

.empty-response{text-align:center;color:#8796aa;padding:60px 15px}
.empty-response .empty-icon{font-size:38px;margin-bottom:12px}
.response-copy,.response-reset{border:1px solid #dce4ef;background:#fff;color:#52627a;border-radius:9px;padding:8px 13px;font-size:12px;font-weight:700;transition:.2s}
.response-copy:hover,.response-reset:hover{background:#f5f8ff;transform:translateY(-1px)}
.response-reset{color:#dc3545;border-color:#f2dada}
.response-copy:disabled{opacity:.5;cursor:not-allowed}
.response-actions{display:flex;gap:8px;flex-wrap:wrap}
.loading-spinner{display:inline-block;width:15px;height:15px;border:2px solid rgba(40,100,232,.2);border-top-color:#2864e8;border-radius:50%;animation:apiSpin .7s linear infinite;vertical-align:middle;margin-right:7px}
.response-loading{border-radius:12px;padding:35px;text-align:center;color:#52627a;background:#f3f6fc}
.small-panel{border:1px solid #e5edf8;border-radius:12px;padding:15px;margin-top:15px;background:#f9fbff}
.panel-heading{font-weight:800;color:#17365e;font-size:13px;margin-bottom:10px}
.history-list,.favorite-list{display:flex;flex-direction:column;gap:8px}
.history-item,.favorite-item{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;padding:10px;border:1px solid #e5edf8;background:#fff;border-radius:10px}
.history-main{display:flex;align-items:center;gap:9px;flex-wrap:wrap}
.history-method{font-weight:800;color:#2864e8;font-size:11px}
.history-url{font-size:12px;color:#52627a;overflow-wrap:anywhere}
.history-status{font-size:11px;font-weight:800;color:#16834c}
.history-status.error{color:#dc3545}
.history-item button,.favorite-item button{border:1px solid #dce4ef;background:#fff;border-radius:8px;padding:6px 9px;font-size:11px;color:#52627a}
.header-table td:first-child{font-weight:800;color:#17365e;min-width:180px}

@media(max-width:700px){
    .request-row{grid-template-columns:1fr}
    .api-card{padding:16px}
    .api-intro h2{font-size:21px}
    .live-tools{align-items:flex-start}
}
</style>

<div class="api-page">

    <div class="api-intro">
        <h2>🔌 <?= esc($heading ?? 'API Explorer') ?></h2>
        <p><?= esc($pageDescription ?? 'Uji dan panggil endpoint API secara langsung.') ?></p>
    </div>

    <div class="api-card">

        <div class="api-card-title">
            <div class="api-icon">➤</div>
            API Request
        </div>

        <form id="apiRequestForm"
              action="<?= site_url('api-explorer/send') ?>"
              method="post">

            <?= csrf_field() ?>

            <div class="request-row">

                <select name="method" id="method" class="form-select method-select">
                    <option value="GET">GET</option>
                    <option value="POST">POST</option>
                    <option value="PUT">PUT</option>
                    <option value="PATCH">PATCH</option>
                    <option value="DELETE">DELETE</option>
                    <option value="HEAD">HEAD</option>
                    <option value="OPTIONS">OPTIONS</option>
                </select>

                <input type="url"
                       name="url"
                       id="endpointUrl"
                       class="form-control"
                       placeholder="Masukkan URL endpoint API..."
                       value="<?= esc($defaultUrl ?? $group4Url ?? '') ?>"
                       required>

                <button type="submit" class="btn btn-send" id="sendButton">
                    <span id="sendText">➤ Send</span>
                </button>

            </div>

            <div class="d-flex flex-wrap gap-2 mt-2">
                <button type="button" class="tool-btn neutral" id="copyUrlButton">📋 Copy URL</button>
                <button type="button" class="tool-btn neutral" id="resetRequestButton">↺ Reset Request</button>
                <button type="button" class="tool-btn" id="favoriteButton">☆ Tambah Favorit</button>
            </div>

            <!-- API KEY -->
            <div class="api-key-box">

                <label for="api_key" class="form-label">
                    🔐 API Key Kelompok 4
                </label>

                <div class="key-input-wrap">
                    <input type="password"
                           name="api_key"
                           id="api_key"
                           class="form-control"
                           placeholder="Masukkan API Key..."
                           autocomplete="off">

                    <button type="button"
                            class="toggle-key"
                            id="toggleKey"
                            aria-label="Tampilkan API Key"
                            title="Tampilkan atau sembunyikan API Key">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg"
                             width="21" height="21" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>

                <small class="text-muted d-block mt-2">
                    Kosongkan untuk akses publik terbatas.
                    API Key yang benar diperlukan sesuai aturan autentikasi endpoint.
                </small>

            </div>

            <!-- BODY -->
            <div class="request-body" id="requestBody">

                <label class="form-label fw-bold mt-3">Request Body (JSON)</label>

                <textarea name="body"
                          id="bodyInput"
                          class="form-control"
                          placeholder='{
    "kode_dosen": "DOO1",
    "nama_dosen": "Nama Dosen"
}'></textarea>

                <div class="body-tools">
                    <button type="button" class="tool-btn" id="formatJsonButton">✨ Format JSON</button>
                    <button type="button" class="tool-btn neutral" id="exampleJsonButton">📝 Contoh JSON</button>
                    <button type="button" class="tool-btn neutral" id="clearBodyButton">🗑️ Bersihkan Body</button>
                </div>

                <small class="text-muted">Gunakan JSON sesuai endpoint tujuan.</small>

            </div>

        </form>

        <!-- QUICK ENDPOINT -->
        <div class="quick-label">ENDPOINT CEPAT</div>

        <div class="quick-buttons">

            <button type="button"
                    class="quick-btn"
                    data-url="<?= esc($group4Url ?? '') ?>"
                    data-key="keep"
                    data-method="GET">
                👨‍🏫 GET Dosen - Kelompok 4
            </button>

            <button type="button"
                    class="quick-btn"
                    data-url="<?= esc($group4Url ?? '') ?>"
                    data-key="clear"
                    data-method="GET">
                🔓 GET Dosen - Tanpa API Key
            </button>

            <button type="button"
                    class="quick-btn"
                    data-url="<?= esc($group4Url ?? '') ?>"
                    data-key="keep"
                    data-method="GET">
                🔐 GET Dosen - Dengan API Key
            </button>

            <?php if (!empty($group3Url)): ?>
                <button type="button"
                        class="quick-btn"
                        data-url="<?= esc($group3Url) ?>"
                        data-key="clear"
                        data-method="GET">
                    📚 GET Mata Kuliah - Kelompok 3
                </button>
            <?php endif; ?>

            <button type="button"
                    class="quick-btn"
                    data-url="https://api.jsdwaltrpl.my.id/api/v1/jadwal"
                    data-key="clear"
                    data-method="GET">
                📅 GET Jadwal - Kelompok 2
            </button>

            <button type="button"
                    class="quick-btn"
                    data-url="https://api.jsdwaltrpl.my.id/api/v1/dosen"
                    data-key="clear"
                    data-method="GET">
                👥 GET Dosen - Kelompok 2
            </button>

        </div>

        <!-- LIVE -->
        <div class="live-tools">

            <div class="d-flex align-items-center gap-2">
                <input type="checkbox" class="form-check-input" id="autoRefresh">
                <label for="autoRefresh">Auto Refresh Live</label>
            </div>

            <label for="refreshInterval">Interval:</label>

            <select id="refreshInterval" class="form-select form-select-sm">
                <option value="5">5 detik</option>
                <option value="10" selected>10 detik</option>
                <option value="30">30 detik</option>
                <option value="60">60 detik</option>
            </select>

            <span class="live-indicator" id="liveIndicator">
                <span class="live-dot"></span>
                Live tidak aktif
            </span>

        </div>

        <!-- FAVORITES -->
        <div class="small-panel">
            <div class="panel-heading">⭐ Endpoint Favorit</div>
            <div class="favorite-list" id="favoriteList">
                <div class="text-muted small">Belum ada favorit.</div>
            </div>
        </div>

        <!-- HISTORY -->
        <div class="small-panel">
            <div class="panel-heading">🕘 Request History</div>
            <div class="d-flex justify-content-end mb-2">
                <button type="button" class="tool-btn danger" id="clearHistoryButton">Hapus History</button>
            </div>
            <div class="history-list" id="historyList">
                <div class="text-muted small">Belum ada riwayat request.</div>
            </div>
        </div>

    </div>

    <!-- RESPONSE -->
    <div class="api-card">

        <div class="response-top">

            <div class="api-card-title mb-0">
                <div class="api-icon">{ }</div>
                Response
            </div>

            <div class="response-meta">
                <span class="response-status" id="responseStatus">Belum ada request</span>
                <span class="response-info" id="responseDuration">Waktu: -</span>
                <span class="response-info" id="responseSize">Ukuran: -</span>
            </div>

        </div>

        <div class="response-tabs">

            <button type="button" class="response-tab active" data-tab="json">JSON</button>
            <button type="button" class="response-tab" data-tab="table">Tabel</button>
            <button type="button" class="response-tab" data-tab="raw">Raw</button>
            <button type="button" class="response-tab" data-tab="headers">Headers</button>

        </div>

        <div id="responseContent">

            <div class="empty-response">
                <div class="empty-icon">📡</div>
                <strong>Belum ada response</strong>
                <p class="small mb-0">Masukkan URL endpoint lalu klik Send.</p>
            </div>

        </div>

        <div class="d-flex justify-content-end mt-3">

            <div class="response-actions">

                <button type="button" class="response-reset" id="resetResponse">
                    🗑️ Reset Response
                </button>

                <button type="button" class="response-copy" id="copyResponse" disabled>
                    📋 Salin Response
                </button>

            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('apiRequestForm');
    const method = document.getElementById('method');
    const urlInput = document.getElementById('endpointUrl');
    const bodyInput = document.getElementById('bodyInput');
    const apiKeyInput = document.getElementById('api_key');

    const requestBody = document.getElementById('requestBody');
    const sendButton = document.getElementById('sendButton');
    const sendText = document.getElementById('sendText');

    const responseStatus = document.getElementById('responseStatus');
    const responseDuration = document.getElementById('responseDuration');
    const responseSize = document.getElementById('responseSize');
    const responseContent = document.getElementById('responseContent');
    const copyButton = document.getElementById('copyResponse');
    const resetButton = document.getElementById('resetResponse');

    const autoRefresh = document.getElementById('autoRefresh');
    const refreshInterval = document.getElementById('refreshInterval');
    const liveIndicator = document.getElementById('liveIndicator');

    const historyList = document.getElementById('historyList');
    const favoriteList = document.getElementById('favoriteList');

    let currentResponse = '';
    let parsedResponse = null;
    let currentTab = 'json';
    let currentHeaders = {};
    let refreshTimer = null;
    let requestInProgress = false;
    let currentPage = 1;
    let pageSize = 10;
    let currentTableRows = [];

    const HISTORY_KEY = 'apiExplorerHistory_v1';
    const FAVORITES_KEY = 'apiExplorerFavorites_v1';

    // --------------------------------------------------
    // BODY VISIBILITY
    // --------------------------------------------------

    function updateBodyVisibility() {
        requestBody.classList.toggle(
            'show',
            ['POST', 'PUT', 'PATCH'].includes(method.value)
        );
    }

    method.addEventListener('change', updateBodyVisibility);
    updateBodyVisibility();

    // --------------------------------------------------
    // SHOW / HIDE API KEY
    // --------------------------------------------------

    document.getElementById('toggleKey').addEventListener('click', function () {

        const show = apiKeyInput.type === 'password';

        apiKeyInput.type = show ? 'text' : 'password';

        this.innerHTML = show
            ? `<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21"
                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 3l18 18"/>
                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                <path d="M9.9 5.2A10.5 10.5 0 0 1 12 5
                c6.5 0 10 7 10 7a13 13 0 0 1-3.1 3.8"/>
                <path d="M6.2 6.2A13 13 0 0 0 2 12s3.5 7 10 7
                a10 10 0 0 0 5.1-1.4"/>
                </svg>`
            : `<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21"
                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                <circle cx="12" cy="12" r="3"/>
                </svg>`;

        this.setAttribute('aria-label', show ? 'Sembunyikan API Key' : 'Tampilkan API Key');
    });

    // --------------------------------------------------
    // QUICK ENDPOINTS
    // --------------------------------------------------

    document.querySelectorAll('.quick-btn').forEach(button => {

        button.addEventListener('click', async function () {

            urlInput.value = this.dataset.url;
            method.value = this.dataset.method || 'GET';
            bodyInput.value = '';

            if (this.dataset.key === 'clear') {
                apiKeyInput.value = '';
            }

            updateBodyVisibility();
            resetResponseView();

            await sendRequest(false);
        });

    });

    // --------------------------------------------------
    // JSON BODY TOOLS
    // --------------------------------------------------

    document.getElementById('formatJsonButton').addEventListener('click', function () {

        if (!bodyInput.value.trim()) {
            alert('Body masih kosong.');
            return;
        }

        try {
            bodyInput.value = JSON.stringify(JSON.parse(bodyInput.value), null, 4);
        } catch (error) {
            alert('JSON tidak valid. Periksa kembali body.');
        }

    });

    document.getElementById('exampleJsonButton').addEventListener('click', function () {

        bodyInput.value = JSON.stringify({
            kode_dosen: 'DOO1',
            nip: '123456789',
            nama_dosen: 'Nama Dosen'
        }, null, 4);

    });

    document.getElementById('clearBodyButton').addEventListener('click', function () {
        bodyInput.value = '';
    });

    // --------------------------------------------------
    // COPY URL
    // --------------------------------------------------

    document.getElementById('copyUrlButton').addEventListener('click', async function () {

        try {
            await navigator.clipboard.writeText(urlInput.value);

            this.textContent = '✓ URL Tersalin';

            setTimeout(() => {
                this.textContent = '📋 Copy URL';
            }, 1500);

        } catch (error) {
            alert('URL tidak dapat disalin.');
        }

    });

    // --------------------------------------------------
    // RESET REQUEST
    // --------------------------------------------------

    document.getElementById('resetRequestButton').addEventListener('click', function () {

        stopAutoRefresh();

        method.value = 'GET';
        urlInput.value = <?= json_encode($defaultUrl ?? $group4Url ?? '') ?>;
        bodyInput.value = '';
        apiKeyInput.value = '';

        updateBodyVisibility();
        resetResponseView();

    });

    // --------------------------------------------------
    // JSON RENDER
    // --------------------------------------------------

    function renderJson(data) {

        const pre = document.createElement('pre');
        pre.className = 'response-code';

        pre.textContent = typeof data === 'string'
            ? data
            : JSON.stringify(data, null, 4);

        responseContent.replaceChildren(pre);
    }

    // --------------------------------------------------
    // RAW RENDER
    // --------------------------------------------------

    function renderRaw() {

        const pre = document.createElement('pre');
        pre.className = 'response-code';
        pre.textContent = currentResponse;

        responseContent.replaceChildren(pre);
    }

    // --------------------------------------------------
    // TABLE DATA PREPARATION
    // --------------------------------------------------

    function extractRows(data) {

        if (Array.isArray(data)) {
            return data;
        }

        if (data && typeof data === 'object') {

            if (Array.isArray(data.data)) {
                return data.data;
            }

            if (Array.isArray(data.results)) {
                return data.results;
            }

            if (Array.isArray(data.items)) {
                return data.items;
            }

            return [data];
        }

        return [];
    }

    // --------------------------------------------------
    // TABLE RENDER WITH PAGINATION
    // --------------------------------------------------

    function renderTable(data) {

        currentTableRows = extractRows(data);

        if (!currentTableRows.length) {

            responseContent.innerHTML = `
                <div class="empty-response">
                    <div class="empty-icon">📊</div>
                    Data tidak tersedia dalam format tabel.
                </div>
            `;

            return;
        }

        const columns = [...new Set(
            currentTableRows.flatMap(row =>
                row && typeof row === 'object'
                    ? Object.keys(row)
                    : ['value']
            )
        ];

        const totalRows = currentTableRows.length;
        const totalPages = Math.max(1, Math.ceil(totalRows / pageSize));

        currentPage = Math.min(currentPage, totalPages);

        const startIndex = (currentPage - 1) * pageSize;
        const pageRows = currentTableRows.slice(startIndex, startIndex + pageSize);

        const wrapper = document.createElement('div');
        wrapper.className = 'response-table-wrap';

        const table = document.createElement('table');
        table.className = 'response-table';

        const thead = document.createElement('thead');
        const headerRow = document.createElement('tr');

        columns.forEach(column => {

            const th = document.createElement('th');
            th.textContent = column;

            headerRow.appendChild(th);
        });

        thead.appendChild(headerRow);
        table.appendChild(thead);

        const tbody = document.createElement('tbody');

        pageRows.forEach(row => {

            const tr = document.createElement('tr');

            columns.forEach(column => {

                const td = document.createElement('td');

                const value = row && typeof row === 'object'
                    ? row[column]
                    : row;

                td.textContent = value !== null && typeof value === 'object'
                    ? JSON.stringify(value)
                    : String(value ?? '');

                tr.appendChild(td);
            });

            tbody.appendChild(tr);
        });

        table.appendChild(tbody);
        wrapper.appendChild(table);

        const pagination = document.createElement('div');
        pagination.className = 'pagination-tools';

        const left = document.createElement('div');
        left.className = 'pagination-info';
        left.textContent = `Menampilkan ${startIndex + 1}–${Math.min(startIndex + pageSize,totalRows)} dari ${totalRows} data`;

        const controls = document.createElement('div');
        controls.className = 'd-flex align-items-center gap-2 flex-wrap';

        const sizeSelect = document.createElement('select');
        sizeSelect.className = 'form-select form-select-sm';

        [10,25,50,100].forEach(size => {

            const option = document.createElement('option');
            option.value = size;
            option.textContent = `${size} data`;
            option.selected = size === pageSize;

            sizeSelect.appendChild(option);
        });

        sizeSelect.addEventListener('change', function () {

            pageSize = Number(this.value);
            currentPage = 1;
            renderTable(parsedResponse);
        });

        const prev = document.createElement('button');
        prev.type = 'button';
        prev.textContent = '← Sebelumnya';
        prev.disabled = currentPage <= 1;

        prev.addEventListener('click', function () {
            currentPage--;
            renderTable(parsedResponse);
        });

        const next = document.createElement('button');
        next.type = 'button';
        next.textContent = 'Berikutnya →';
        next.disabled = currentPage >= totalPages;

        next.addEventListener('click', function () {
            currentPage++;
            renderTable(parsedResponse);
        });

        const pageLabel = document.createElement('span');
        pageLabel.className = 'pagination-info';
        pageLabel.textContent = `Halaman ${currentPage} / ${totalPages}`;

        controls.append(sizeSelect, prev, pageLabel, next);
        pagination.append(left, controls);

        responseContent.replaceChildren(wrapper, pagination);
    }

    // --------------------------------------------------
    // HEADERS RENDER
    // --------------------------------------------------

    function renderHeaders() {

        const wrapper = document.createElement('div');
        wrapper.className = 'response-table-wrap';

        const table = document.createElement('table');
        table.className = 'response-table header-table';

        const tbody = document.createElement('tbody');

        const entries = Object.entries(currentHeaders || {});

        if (!entries.length) {

            responseContent.innerHTML = `
                <div class="empty-response">
                    <div class="empty-icon">📋</div>
                    Header response tidak tersedia.
                </div>
            `;

            return;
        }

        entries.forEach(([key,value]) => {

            const tr = document.createElement('tr');
            const td1 = document.createElement('td');
            const td2 = document.createElement('td');

            td1.textContent = key;
            td2.textContent = value;

            tr.append(td1,td2);
            tbody.appendChild(tr);
        });

        table.appendChild(tbody);
        wrapper.appendChild(table);

        responseContent.replaceChildren(wrapper);
    }

    // --------------------------------------------------
    // RESPONSE TABS
    // --------------------------------------------------

    function renderCurrentTab() {

        if (currentTab === 'raw') {
            renderRaw();
        } else if (currentTab === 'table') {
            renderTable(parsedResponse);
        } else if (currentTab === 'headers') {
            renderHeaders();
        } else {
            renderJson(parsedResponse);
        }
    }

    document.querySelectorAll('.response-tab').forEach(tab => {

        tab.addEventListener('click', function () {

            document.querySelectorAll('.response-tab').forEach(item => {
                item.classList.remove('active');
            });

            this.classList.add('active');
            currentTab = this.dataset.tab;

            if (currentResponse !== '') {
                renderCurrentTab();
            }
        });

    });

    // --------------------------------------------------
    // RESET RESPONSE
    // --------------------------------------------------

    function resetResponseView() {

        currentResponse = '';
        parsedResponse = null;
        currentHeaders = {};

        responseStatus.textContent = 'Belum ada request';
        responseStatus.className = 'response-status';

        responseDuration.textContent = 'Waktu: -';
        responseSize.textContent = 'Ukuran: -';

        responseContent.innerHTML = `
            <div class="empty-response">
                <div class="empty-icon">📡</div>
                <strong>Response dibersihkan</strong>
                <p class="small mb-0">Silakan lakukan request API kembali.</p>
            </div>
        `;

        copyButton.disabled = true;
    }

    resetButton.addEventListener('click', resetResponseView);

    // --------------------------------------------------
    // SET RESPONSE
    // --------------------------------------------------

    function setResponse(text) {

        currentResponse = text;

        try {
            parsedResponse = JSON.parse(text);
        } catch (error) {
            parsedResponse = text;
        }

        currentPage = 1;

        renderCurrentTab();
        copyButton.disabled = text === '';
    }

    // --------------------------------------------------
    // REQUEST HISTORY
    // --------------------------------------------------

    function getHistory() {

        try {
            return JSON.parse(localStorage.getItem(HISTORY_KEY) || '[]');
        } catch (error) {
            return [];
        }
    }

    function saveHistory(item) {

        const history = getHistory();

        history.unshift(item);

        localStorage.setItem(
            HISTORY_KEY,
            JSON.stringify(history.slice(0,30))
        );

        renderHistory();
    }

    function renderHistory() {

        const history = getHistory();

        historyList.replaceChildren();

        if (!history.length) {

            historyList.innerHTML =
                '<div class="text-muted small">Belum ada riwayat request.</div>';

            return;
        }

        history.forEach(item => {

            const wrapper = document.createElement('div');
            wrapper.className = 'history-item';

            const main = document.createElement('div');
            main.className = 'history-main';

            const methodSpan = document.createElement('span');
            methodSpan.className = 'history-method';
            methodSpan.textContent = item.method;

            const urlSpan = document.createElement('span');
            urlSpan.className = 'history-url';
            urlSpan.textContent = item.url;

            const statusSpan = document.createElement('span');
            statusSpan.className = 'history-status' + (item.status >= 400 || item.status === 0 ? ' error' : '');
            statusSpan.textContent = item.status || 'Error';

            main.append(methodSpan,urlSpan,statusSpan);

            const replay = document.createElement('button');
            replay.type = 'button';
            replay.textContent = 'Gunakan';

            replay.addEventListener('click', function () {

                method.value = item.method;
                urlInput.value = item.url;

                updateBodyVisibility();

                resetResponseView();
            });

            wrapper.append(main,replay);
            historyList.appendChild(wrapper);
        });

    }

    document.getElementById('clearHistoryButton').addEventListener('click', function () {

        if (!confirm('Hapus seluruh riwayat request?')) return;

        localStorage.removeItem(HISTORY_KEY);
        renderHistory();
    });

    // --------------------------------------------------
    // FAVORITES
    // --------------------------------------------------

    function getFavorites() {

        try {
            return JSON.parse(localStorage.getItem(FAVORITES_KEY) || '[]');
        } catch (error) {
            return [];
        }
    }

    function saveFavorites(items) {
        localStorage.setItem(FAVORITES_KEY,JSON.stringify(items));
    }

    function renderFavorites() {

        const favorites = getFavorites();

        favoriteList.replaceChildren();

        if (!favorites.length) {

            favoriteList.innerHTML =
                '<div class="text-muted small">Belum ada favorit.</div>';

            return;
        }

        favorites.forEach(item => {

            const wrapper = document.createElement('div');
            wrapper.className = 'favorite-item';

            const main = document.createElement('div');
            main.className = 'history-main';

            const methodSpan = document.createElement('span');
            methodSpan.className = 'history-method';
            methodSpan.textContent = item.method;

            const urlSpan = document.createElement('span');
            urlSpan.className = 'history-url';
            urlSpan.textContent = item.url;

            main.append(methodSpan,urlSpan);

            const actions = document.createElement('div');
            actions.className = 'd-flex gap-2';

            const useButton = document.createElement('button');
            useButton.textContent = 'Gunakan';

            useButton.addEventListener('click', async function () {

                method.value = item.method;
                urlInput.value = item.url;

                updateBodyVisibility();

                await sendRequest(false);
            });

            const deleteButton = document.createElement('button');
            deleteButton.textContent = 'Hapus';

            deleteButton.addEventListener('click', function () {

                const updated = getFavorites().filter(f =>
                    !(f.url === item.url && f.method === item.method)
                );

                saveFavorites(updated);
                renderFavorites();
            });

            actions.append(useButton,deleteButton);
            wrapper.append(main,actions);

            favoriteList.appendChild(wrapper);
        });

    }

    document.getElementById('favoriteButton').addEventListener('click', function () {

        const url = urlInput.value.trim();
        const selectedMethod = method.value;

        if (!url) {
            alert('Masukkan URL terlebih dahulu.');
            return;
        }

        const favorites = getFavorites();

        const exists = favorites.some(item =>
            item.url === url && item.method === selectedMethod
        );

        if (exists) {
            alert('Endpoint ini sudah tersimpan sebagai favorit.');
            return;
        }

        favorites.unshift({
            url:url,
            method:selectedMethod
        });

        saveFavorites(favorites);

        renderFavorites();

        this.textContent = '★ Favorit Tersimpan';
        this.classList.add('active-favorite');

        setTimeout(() => {
            this.textContent = '☆ Tambah Favorit';
            this.classList.remove('active-favorite');
        },1500);

    });

    // --------------------------------------------------
    // REQUEST FUNCTION
    // --------------------------------------------------

    async function sendRequest(isAuto = false) {

        if (requestInProgress) return;

        const url = urlInput.value.trim();
        const selectedMethod = method.value;
        const body = bodyInput.value.trim();
        const apiKey = apiKeyInput.value.trim();

        if (!url) {
            if (!isAuto) alert('Masukkan URL endpoint terlebih dahulu.');
            return;
        }

        if (isAuto && !['GET','HEAD'].includes(selectedMethod)) {
            stopAutoRefresh();
            return;
        }

        if (![
            'GET','POST','PUT','PATCH','DELETE','HEAD','OPTIONS'
        ].includes(selectedMethod)) {
            alert('Metode HTTP tidak valid.');
            return;
        }

        if (['POST','PUT','PATCH'].includes(selectedMethod) && body) {

            try {
                JSON.parse(body);
            } catch (error) {
                alert('Format JSON tidak valid.');
                return;
            }
        }

        requestInProgress = true;
        sendButton.disabled = true;

        sendText.innerHTML = '<span class="loading-spinner"></span>Loading';

        responseStatus.textContent = 'Request berlangsung';
        responseStatus.className = 'response-status loading';

        responseContent.innerHTML = `
            <div class="response-loading">
                <span class="loading-spinner"></span>
                Sedang mengambil data API...
            </div>
        `;

        copyButton.disabled = true;

        const start = performance.now();

        let statusCode = 0;

        try {

            const targetUrl = new URL(url,window.location.href);

            let response;
            let responseText = '';
            let responseHeaders = {};

            // SAME ORIGIN REQUEST
            if (targetUrl.origin === window.location.origin) {

                const headers = {
                    'Accept':'application/json'
                };

                if (apiKey) {
                    // Bearer Token untuk endpoint yang dilindungi ApiTokenFilter
                    headers['Authorization'] = `Bearer ${apiKey}`;

                    // Pertahankan header API Key lama agar integrasi yang
                    // menggunakan ApiKeyFilter tidak terganggu.
                    headers['X-API-KEY'] = apiKey;
                }

                const options = {
                    method:selectedMethod,
                    headers:headers,
                    credentials:'same-origin'
                };

                if (['POST','PUT','PATCH'].includes(selectedMethod)) {

                    headers['Content-Type'] = 'application/json';

                    if (body) {
                        options.body = body;
                    }
                }

                response = await fetch(targetUrl.href,options);

                responseText = selectedMethod === 'HEAD'
                    ? ''
                    : await response.text();

                responseHeaders = {};

                response.headers.forEach((value,key) => {
                    responseHeaders[key] = value;
                });

                statusCode = response.status;

                const duration = Math.round(performance.now() - start);

                responseStatus.textContent =
                    `${response.status} ${response.statusText}`;

                responseStatus.className =
                    response.ok
                        ? 'response-status'
                        : 'response-status error';

                responseDuration.textContent = `Waktu: ${duration} ms`;

                responseSize.textContent =
                    `Ukuran: ${new Blob([responseText]).size} bytes`;

                currentHeaders = responseHeaders;

                setResponse(responseText);

            } else {

                // EXTERNAL API VIA EXISTING SERVER PROXY
                const formData = new FormData(form);

                response = await fetch(form.action,{
                    method:'POST',
                    body:formData,
                    headers:{
                        'X-Requested-With':'XMLHttpRequest',
                        'Accept':'application/json'
                    }
                });

                const proxyResult = await response.json();

                responseText = proxyResult.body ?? '';
                statusCode = Number(proxyResult.status || response.status || 0);

                currentHeaders = proxyResult.headers || {};

                const duration = Math.round(performance.now() - start);

                responseStatus.textContent =
                    `${proxyResult.status ?? response.status} ${proxyResult.reason ?? ''}`;

                responseStatus.className =
                    statusCode >= 200 && statusCode < 300
                        ? 'response-status'
                        : 'response-status error';

                responseDuration.textContent =
                    `Waktu: ${proxyResult.duration ?? duration} ms`;

                responseSize.textContent =
                    `Ukuran: ${proxyResult.size ?? new Blob([responseText]).size} bytes`;

                setResponse(responseText);
            }

            saveHistory({
                method:selectedMethod,
                url:url,
                status:statusCode,
                timestamp:new Date().toISOString()
            });

        } catch (error) {

            currentResponse = error.message;
            parsedResponse = error.message;
            currentHeaders = {};

            responseStatus.textContent = 'Connection Error';
            responseStatus.className = 'response-status error';

            responseDuration.textContent = 'Waktu: -';
            responseSize.textContent = 'Ukuran: -';

            responseContent.innerHTML = `
                <div class="empty-response">
                    <div class="empty-icon">⚠️</div>
                    <strong>Request gagal</strong>
                    <p>${escapeHtml(error.message)}</p>
                </div>
            `;

            saveHistory({
                method:selectedMethod,
                url:url,
                status:0,
                timestamp:new Date().toISOString()
            });

        } finally {

            requestInProgress = false;
            sendButton.disabled = false;
            sendText.textContent = '➤ Send';
        }

    }

    // --------------------------------------------------
    // ESCAPE
    // --------------------------------------------------

    function escapeHtml(text) {

        const div = document.createElement('div');
        div.textContent = text;

        return div.innerHTML;
    }

    // --------------------------------------------------
    // FORM SUBMIT
    // --------------------------------------------------

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        await sendRequest(false);
    });

    // --------------------------------------------------
    // COPY RESPONSE
    // --------------------------------------------------

    copyButton.addEventListener('click', async function () {

        if (!currentResponse) return;

        try {

            await navigator.clipboard.writeText(currentResponse);

            copyButton.textContent = '✓ Tersalin';

            setTimeout(() => {
                copyButton.textContent = '📋 Salin Response';
            },1500);

        } catch (error) {
            alert('Tidak dapat menyalin response.');
        }

    });

    // --------------------------------------------------
    // AUTO REFRESH
    // --------------------------------------------------

    function stopAutoRefresh() {

        if (refreshTimer) {
            clearInterval(refreshTimer);
            refreshTimer = null;
        }

        liveIndicator.classList.remove('active');

        liveIndicator.innerHTML = `
            <span class="live-dot"></span>
            Live tidak aktif
        `;
    }

    function startAutoRefresh() {

        stopAutoRefresh();

        if (!['GET','HEAD'].includes(method.value)) {

            autoRefresh.checked = false;

            alert('Auto Refresh hanya tersedia untuk GET dan HEAD.');

            return;
        }

        const seconds = parseInt(refreshInterval.value,10);

        liveIndicator.classList.add('active');

        liveIndicator.innerHTML = `
            <span class="live-dot"></span>
            Live aktif · ${seconds} detik
        `;

        sendRequest(true);

        refreshTimer = setInterval(() => {

            if (!requestInProgress) {
                sendRequest(true);
            }

        },seconds * 1000);

    }

    autoRefresh.addEventListener('change',function () {

        if (this.checked) {
            startAutoRefresh();
        } else {
            stopAutoRefresh();
        }

    });

    refreshInterval.addEventListener('change',function () {

        if (autoRefresh.checked) {
            startAutoRefresh();
        }

    });

    method.addEventListener('change',function () {

        if (autoRefresh.checked && !['GET','HEAD'].includes(method.value)) {

            autoRefresh.checked = false;
            stopAutoRefresh();
        }

    });

    // --------------------------------------------------
    // INIT
    // --------------------------------------------------

    renderHistory();
    renderFavorites();

});
</script>

<?= $this->endSection() ?>