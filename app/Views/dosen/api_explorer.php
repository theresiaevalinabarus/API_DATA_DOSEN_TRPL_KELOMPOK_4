<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .api-page {
        max-width: 1500px;
        animation: pageIn .45s ease;
    }

    @keyframes pageIn {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes pulseLive {
        0%, 100% { box-shadow: 0 0 0 0 rgba(22,163,74,.25); }
        50% { box-shadow: 0 0 0 6px rgba(22,163,74,.05); }
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }

    .api-intro {
        margin-bottom: 22px;
    }

    .api-intro h2 {
        color: #17365e;
        font-size: 25px;
        font-weight: 800;
    }

    .api-intro p {
        color: #8796aa;
        font-size: 13px;
    }

    .api-card {
        background: #fff;
        border: 1px solid #e9eef6;
        border-radius: 18px;
        padding: 23px;
        box-shadow: 0 5px 22px rgba(25,45,75,.05);
        margin-bottom: 20px;
        transition: box-shadow .25s, transform .25s;
    }

    .api-card:hover {
        box-shadow: 0 9px 30px rgba(25,45,75,.08);
    }

    .api-card-title {
        display: flex;
        align-items: center;
        gap: 11px;
        font-size: 17px;
        font-weight: 800;
        color: #17365e;
        margin-bottom: 20px;
    }

    .api-icon {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #eaf1ff;
        color: #2864e8;
        font-size: 18px;
    }

    .request-row {
        display: grid;
        grid-template-columns: 125px minmax(0, 1fr) 110px;
        gap: 10px;
    }

    .request-row .form-select,
    .request-row .form-control {
        min-height: 48px;
        border-radius: 11px;
        font-weight: 600;
    }

    .request-row .form-control:focus,
    .api-key-box input:focus,
    .request-body textarea:focus {
        border-color: #2864e8;
        box-shadow: 0 0 0 4px rgba(40,100,232,.10);
    }

    .method-select {
        font-weight: 800 !important;
        color: #16834c;
    }

    .btn-send {
        background: linear-gradient(135deg, #2864e8, #174fc9);
        border: none;
        color: #fff;
        font-weight: 700;
        border-radius: 11px;
        transition: transform .2s, box-shadow .2s;
    }

    .btn-send:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40,100,232,.25);
    }

    .btn-send:disabled {
        opacity: .75;
        cursor: not-allowed;
    }

    .quick-label {
        font-size: 12px;
        font-weight: 800;
        color: #8796aa;
        margin: 22px 0 10px;
        letter-spacing: .4px;
    }

    .quick-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .quick-btn {
        border: 1px solid #e0e9f8;
        background: #f5f8ff;
        color: #2458b8;
        border-radius: 10px;
        padding: 10px 13px;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
    }

    .quick-btn:hover {
        background: #e8efff;
        border-color: #b9cefa;
        transform: translateY(-2px);
    }

    .quick-btn.danger-light {
        color: #64748b;
        background: #fff;
    }

    .api-key-box {
        margin-top: 18px;
        padding: 17px;
        border: 1px solid #e0e9f8;
        border-radius: 13px;
        background: linear-gradient(135deg, #f8faff, #fff);
    }

    .api-key-box label {
        font-weight: 800;
        color: #17365e;
    }

    .api-key-box input {
        min-height: 45px;
        border-radius: 10px;
    }

    .request-body {
        display: none;
        margin-top: 18px;
    }

    .request-body.show {
        display: block;
        animation: pageIn .25s ease;
    }

    .request-body textarea {
        min-height: 160px;
        font-family: Consolas, monospace;
        font-size: 12px;
        border-radius: 10px;
    }

    .live-tools {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-top: 18px;
        padding: 15px;
        background: #f8faff;
        border: 1px solid #e5edfa;
        border-radius: 13px;
    }

    .live-tools label {
        font-weight: 700;
        color: #17365e;
        font-size: 12px;
    }

    .live-tools .form-select {
        width: auto;
        min-width: 100px;
        border-radius: 9px;
    }

    .live-indicator {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
    }

    .live-indicator.active {
        color: #16834c;
    }

    .live-dot {
        width: 9px;
        height: 9px;
        background: #94a3b8;
        border-radius: 50%;
    }

    .live-indicator.active .live-dot {
        background: #22c55e;
        animation: pulseLive 1.8s infinite;
    }

    .response-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 17px;
    }

    .response-meta {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .response-status {
        background: #e2f8ec;
        color: #16834c;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 800;
    }

    .response-status.error {
        background: #fff0f0;
        color: #d13b3b;
    }

    .response-status.loading {
        background: #eaf1ff;
        color: #2864e8;
    }

    .response-info {
        color: #71819a;
        font-size: 12px;
        font-weight: 600;
    }

    .response-tabs {
        display: flex;
        gap: 5px;
        border-bottom: 1px solid #e9eef6;
        margin-bottom: 15px;
    }

    .response-tab {
        border: 0;
        background: transparent;
        color: #70819a;
        padding: 11px 17px;
        font-weight: 700;
        font-size: 12px;
        border-radius: 9px 9px 0 0;
        transition: .2s;
    }

    .response-tab:hover {
        background: #f3f6fc;
    }

    .response-tab.active {
        background: #2864e8;
        color: #fff;
    }

    .response-code {
        background: #172337;
        color: #d8e5f5;
        border-radius: 13px;
        padding: 20px;
        min-height: 220px;
        max-height: 520px;
        overflow: auto;
        font-size: 12px;
        line-height: 1.8;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        font-family: Consolas, monospace;
        animation: pageIn .3s ease;
    }

    .response-table-wrap {
        overflow-x: auto;
        animation: pageIn .3s ease;
    }

    .response-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .response-table th,
    .response-table td {
        border: 1px solid #e9eef6;
        padding: 10px;
        text-align: left;
        vertical-align: top;
    }

    .response-table th {
        background: #f3f6fc;
        color: #52627a;
        position: sticky;
        top: 0;
    }

    .response-table tbody tr:hover {
        background: #f8faff;
    }

    .empty-response {
        text-align: center;
        color: #8796aa;
        padding: 60px 15px;
        animation: pageIn .3s ease;
    }

    .empty-response .empty-icon {
        font-size: 38px;
        margin-bottom: 12px;
    }

    .response-copy,
    .response-reset {
        border: 1px solid #dce4ef;
        background: #fff;
        color: #52627a;
        border-radius: 9px;
        padding: 8px 13px;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
    }

    .response-copy:hover,
    .response-reset:hover {
        background: #f5f8ff;
        transform: translateY(-1px);
    }

    .response-reset {
        color: #dc3545;
        border-color: #f2dada;
    }

    .response-reset:hover {
        background: #fff5f5;
    }

    .response-copy:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    .response-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .loading-spinner {
        display: inline-block;
        width: 15px;
        height: 15px;
        border: 2px solid rgba(40,100,232,.2);
        border-top-color: #2864e8;
        border-radius: 50%;
        animation: spin .7s linear infinite;
        vertical-align: middle;
        margin-right: 7px;
    }

    .response-loading {
        background: linear-gradient(
            90deg,
            #f3f6fc 25%,
            #e6edf8 50%,
            #f3f6fc 75%
        );
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
        border-radius: 12px;
        padding: 35px;
        text-align: center;
        color: #52627a;
    }

    @media(max-width: 700px) {
        .request-row {
            grid-template-columns: 1fr;
        }

        .api-card {
            padding: 16px;
        }

        .api-intro h2 {
            font-size: 21px;
        }

        .live-tools {
            align-items: flex-start;
        }
    }
</style>

<div class="api-page">

    <div class="api-intro">
        <h2>🔌 <?= esc($heading ?? 'API Explorer') ?></h2>
        <p><?= esc($pageDescription ?? 'Uji dan panggil endpoint API secara langsung.') ?></p>
    </div>

    <!-- REQUEST CARD -->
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

                <select name="method"
                        id="method"
                        class="form-select method-select">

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
                       value="<?= esc($defaultUrl ?? $group4Url) ?>"
                       required>

                <button type="submit"
                        class="btn btn-send"
                        id="sendButton">

                    <span id="sendText">➤ Send</span>

                </button>

            </div>

            <!-- API KEY -->
            <div class="api-key-box">

                <label for="api_key" class="form-label">
                    🔐 API Key Kelompok 4
                </label>

                <input type="password"
                       name="api_key"
                       id="api_key"
                       class="form-control"
                       placeholder="Masukkan API Key..."
                       autocomplete="off">

                <small class="text-muted d-block mt-2">
                    Kosongkan untuk akses publik terbatas.
                    API Key yang benar diperlukan untuk akses lengkap,
                    POST, PUT, PATCH dan DELETE.
                </small>

            </div>

            <!-- REQUEST BODY -->
            <div class="request-body" id="requestBody">

                <label class="form-label fw-bold mt-3">
                    Request Body (JSON)
                </label>

                <textarea name="body"
                          id="bodyInput"
                          class="form-control"
                          placeholder='{
    "kode_dosen": "D033",
    "nip": "123456789",
    "nama": "Nama Dosen"
}'></textarea>

                <small class="text-muted">
                    Gunakan format JSON yang sesuai dengan endpoint tujuan.
                </small>

            </div>

        </form>

        <!-- ENDPOINT CEPAT -->
        <div class="quick-label">ENDPOINT CEPAT</div>

        <div class="quick-buttons">

            <button type="button"
                    class="quick-btn"
                    data-url="<?= esc($group4Url) ?>"
                    data-key="keep">
                👨‍🏫 GET Dosen - Kelompok 4
            </button>

            <button type="button"
                    class="quick-btn"
                    data-url="<?= esc($group4Url) ?>"
                    data-key="clear">
                🔓 GET Dosen - Tanpa API Key
            </button>

            <button type="button"
                    class="quick-btn"
                    data-url="<?= esc($group4Url) ?>"
                    data-key="keep"
                    data-method="GET">
                🔐 GET Dosen - Dengan API Key
            </button>

            <?php if (!empty($group3Url)): ?>
                <button type="button"
                        class="quick-btn"
                        data-url="<?= esc($group3Url) ?>"
                        data-key="clear">
                    📚 GET Mata Kuliah - Kelompok 3
                </button>
            <?php endif; ?>

            <button type="button"
                    class="quick-btn"
                    data-url="https://api.jsdwaltrpl.my.id/api/v1/jadwal"
                    data-key="clear">
                📅 GET Jadwal - Kelompok 2
            </button>

            <button type="button"
                    class="quick-btn"
                    data-url="https://api.jsdwaltrpl.my.id/api/v1/dosen"
                    data-key="clear">
                👥 GET Dosen - Kelompok 2
            </button>

        </div>

        <!-- LIVE TOOLS -->
        <div class="live-tools">

            <div class="d-flex align-items-center gap-2">
                <input type="checkbox"
                       class="form-check-input"
                       id="autoRefresh">

                <label for="autoRefresh">
                    Auto Refresh Live
                </label>
            </div>

            <label for="refreshInterval">
                Interval:
            </label>

            <select id="refreshInterval"
                    class="form-select form-select-sm">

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

    </div>

    <!-- RESPONSE CARD -->
    <div class="api-card">

        <div class="response-top">

            <div class="api-card-title mb-0">
                <div class="api-icon">{ }</div>
                Response
            </div>

            <div class="response-meta">

                <span class="response-status"
                      id="responseStatus">
                    Belum ada request
                </span>

                <span class="response-info"
                      id="responseDuration">
                    Waktu: -
                </span>

                <span class="response-info"
                      id="responseSize">
                    Ukuran: -
                </span>

            </div>

        </div>

        <div class="response-tabs">

            <button type="button"
                    class="response-tab active"
                    data-tab="json">
                JSON
            </button>

            <button type="button"
                    class="response-tab"
                    data-tab="table">
                Tabel
            </button>

            <button type="button"
                    class="response-tab"
                    data-tab="raw">
                Raw
            </button>

        </div>

        <div id="responseContent">

            <div class="empty-response">
                <div class="empty-icon">📡</div>
                <strong>Belum ada response</strong>
                <p class="small mb-0">
                    Masukkan URL endpoint lalu klik Send.
                </p>
            </div>

        </div>

        <div class="d-flex justify-content-end mt-3">

            <div class="response-actions">

                <button type="button"
                        class="response-reset"
                        id="resetResponse">
                    🗑️ Reset Response
                </button>

                <button type="button"
                        class="response-copy"
                        id="copyResponse"
                        disabled>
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

    let currentResponse = '';
    let parsedResponse = null;
    let currentTab = 'json';
    let refreshTimer = null;
    let requestInProgress = false;

    // BODY VISIBILITY
    function updateBodyVisibility() {
        requestBody.classList.toggle(
            'show',
            ['POST', 'PUT', 'PATCH'].includes(method.value)
        );
    }

    method.addEventListener('change', updateBodyVisibility);
    updateBodyVisibility();

    // ENDPOINT QUICK BUTTON
    document.querySelectorAll('.quick-btn').forEach(button => {
        button.addEventListener('click', function () {

            urlInput.value = this.dataset.url;
            method.value = this.dataset.method || 'GET';
            bodyInput.value = '';

            if (this.dataset.key === 'clear') {
                apiKeyInput.value = '';
            }

            updateBodyVisibility();
            resetResponseView();

            urlInput.focus();
        });
    });

    // JSON RENDER
    function renderJson(data) {

        const pre = document.createElement('pre');
        pre.className = 'response-code';

        pre.textContent = typeof data === 'string'
            ? data
            : JSON.stringify(data, null, 4);

        responseContent.replaceChildren(pre);
    }

    // RAW RENDER
    function renderRaw() {

        const pre = document.createElement('pre');
        pre.className = 'response-code';
        pre.textContent = currentResponse;

        responseContent.replaceChildren(pre);
    }

    // TABLE RENDER
    function renderTable(data) {

        let rows = [];

        if (Array.isArray(data)) {
            rows = data;
        } else if (data && Array.isArray(data.data)) {
            rows = data.data;
        } else if (data && typeof data === 'object') {
            rows = [data];
        }

        if (!rows.length || typeof rows[0] !== 'object') {

            responseContent.innerHTML = `
                <div class="empty-response">
                    <div class="empty-icon">📊</div>
                    Data tidak tersedia dalam format tabel.
                </div>
            `;

            return;
        }

        const columns = [
            ...new Set(rows.flatMap(row => Object.keys(row)))
        ];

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

        rows.forEach(row => {

            const tr = document.createElement('tr');

            columns.forEach(column => {

                const td = document.createElement('td');
                const value = row[column];

                td.textContent =
                    value !== null && typeof value === 'object'
                        ? JSON.stringify(value)
                        : String(value ?? '');

                tr.appendChild(td);
            });

            tbody.appendChild(tr);
        });

        table.appendChild(tbody);
        wrapper.appendChild(table);

        responseContent.replaceChildren(wrapper);
    }

    // RENDER TAB
    function renderCurrentTab() {

        if (currentTab === 'raw') {
            renderRaw();
        } else if (currentTab === 'table') {
            renderTable(parsedResponse);
        } else {
            renderJson(parsedResponse);
        }
    }

    // TAB BUTTONS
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

    // RESET RESPONSE
    function resetResponseView() {

        currentResponse = '';
        parsedResponse = null;

        responseStatus.textContent = 'Belum ada request';
        responseStatus.className = 'response-status';

        responseDuration.textContent = 'Waktu: -';
        responseSize.textContent = 'Ukuran: -';

        responseContent.innerHTML = `
            <div class="empty-response">
                <div class="empty-icon">📡</div>
                <strong>Response dibersihkan</strong>
                <p class="small mb-0">
                    Silakan lakukan request API kembali.
                </p>
            </div>
        `;

        copyButton.disabled = true;
    }

    resetButton.addEventListener('click', resetResponseView);

    // SET RESPONSE
    function setResponse(text) {

        currentResponse = text;

        try {
            parsedResponse = JSON.parse(text);
        } catch (error) {
            parsedResponse = text;
        }

        renderCurrentTab();
        copyButton.disabled = text === '';
    }

    // REQUEST FUNCTION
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

        if (isAuto && !['GET', 'HEAD'].includes(selectedMethod)) {
            stopAutoRefresh();
            alert('Auto Refresh hanya dapat digunakan untuk GET dan HEAD.');
            return;
        }

        if (![
            'GET', 'POST', 'PUT', 'PATCH',
            'DELETE', 'HEAD', 'OPTIONS'
        ].includes(selectedMethod)) {
            alert('Metode HTTP tidak valid.');
            return;
        }

        if (['POST', 'PUT', 'PATCH'].includes(selectedMethod) && body) {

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

        try {

            const targetUrl = new URL(url, window.location.href);
            let response;
            let responseText;

            // API SAME ORIGIN
            if (targetUrl.origin === window.location.origin) {

                const headers = {
                    'Accept': 'application/json'
                };

                if (apiKey !== '') {
                    headers['X-API-KEY'] = apiKey;
                }

                const options = {
                    method: selectedMethod,
                    headers: headers,
                    credentials: 'same-origin'
                };

                if (['POST', 'PUT', 'PATCH'].includes(selectedMethod)) {

                    headers['Content-Type'] = 'application/json';

                    if (body !== '') {
                        options.body = body;
                    }
                }

                response = await fetch(targetUrl.href, options);
                responseText = await response.text();

            } else {

                // EXTERNAL API VIA SERVER PROXY
                const formData = new FormData(form);

                response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const proxyResult = await response.json();

                responseText = proxyResult.body ?? '';

                const duration = Math.round(performance.now() - start);

                responseStatus.textContent =
                    `${proxyResult.status} ${proxyResult.reason || ''}`;

                responseStatus.className =
                    proxyResult.status >= 200 && proxyResult.status < 300
                        ? 'response-status'
                        : 'response-status error';

                responseDuration.textContent =
                    `Waktu: ${proxyResult.duration ?? duration} ms`;

                responseSize.textContent =
                    `Ukuran: ${proxyResult.size ?? responseText.length} bytes`;

                setResponse(responseText);

                return;
            }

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

            setResponse(responseText);

        } catch (error) {

            currentResponse = error.message;
            parsedResponse = error.message;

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

        } finally {

            requestInProgress = false;
            sendButton.disabled = false;
            sendText.textContent = '➤ Send';
        }
    }

    // ESCAPE ERROR MESSAGE
    function escapeHtml(text) {

        const div = document.createElement('div');
        div.textContent = text;

        return div.innerHTML;
    }

    // FORM SUBMIT
    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        await sendRequest(false);
    });

    // COPY RESPONSE
    copyButton.addEventListener('click', async function () {

        if (!currentResponse) return;

        try {

            await navigator.clipboard.writeText(currentResponse);

            copyButton.textContent = '✓ Tersalin';

            setTimeout(() => {
                copyButton.textContent = '📋 Salin Response';
            }, 1500);

        } catch (error) {

            alert('Tidak dapat menyalin response.');
        }
    });

    // AUTO REFRESH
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

        if (!['GET', 'HEAD'].includes(method.value)) {

            autoRefresh.checked = false;

            alert('Auto Refresh hanya tersedia untuk GET dan HEAD.');

            return;
        }

        const seconds = parseInt(refreshInterval.value, 10);

        liveIndicator.classList.add('active');

        liveIndicator.innerHTML = `
            <span class="live-dot"></span>
            Live aktif · ${seconds} detik
        `;

        sendRequest(true);

        refreshTimer = setInterval(() => {
            sendRequest(true);
        }, seconds * 1000);
    }

    autoRefresh.addEventListener('change', function () {

        if (this.checked) {
            startAutoRefresh();
        } else {
            stopAutoRefresh();
        }
    });

    refreshInterval.addEventListener('change', function () {

        if (autoRefresh.checked) {
            startAutoRefresh();
        }
    });

    method.addEventListener('change', function () {

        if (autoRefresh.checked && !['GET', 'HEAD'].includes(method.value)) {
            autoRefresh.checked = false;
            stopAutoRefresh();
        }
    });

});
</script>

<?= $this->endSection() ?>