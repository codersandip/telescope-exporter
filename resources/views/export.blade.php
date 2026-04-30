<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Telescope Export</title>
    <script>
        (function () {
            var storedTheme = null;
            var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;

            try {
                storedTheme = localStorage.getItem('telescope-exporter-theme');
            } catch (exception) {
                storedTheme = null;
            }

            var theme = storedTheme || (prefersDark ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
    <style>
        :root {
            color-scheme: light;
            --bg: #eef3f8;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --ink: #101828;
            --muted: #667085;
            --line: #d7dee8;
            --line-strong: #b9c4d2;
            --accent: #0f766e;
            --accent-dark: #134e4a;
            --accent-soft: #ccfbf1;
            --danger: #b42318;
            --code: #0b1220;
            --code-bar: #111c2f;
            --shadow: 0 24px 70px rgba(16, 24, 40, .12);
        }

        :root[data-theme="dark"] {
            color-scheme: dark;
            --bg: #08111f;
            --surface: #101b2d;
            --surface-soft: #142238;
            --ink: #e6edf7;
            --muted: #9ba8ba;
            --line: #27364c;
            --line-strong: #3a4a63;
            --accent: #2dd4bf;
            --accent-dark: #5eead4;
            --accent-soft: #123f3b;
            --danger: #f97066;
            --code: #050914;
            --code-bar: #0d1727;
            --shadow: 0 24px 70px rgba(0, 0, 0, .34);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                linear-gradient(135deg, rgba(15, 118, 110, .16), rgba(14, 165, 233, .08) 38%, rgba(238, 243, 248, 0) 72%),
                var(--bg);
            color: var(--ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        :root[data-theme="dark"] body {
            background:
                radial-gradient(circle at top left, rgba(45, 212, 191, .16), transparent 36%),
                radial-gradient(circle at 80% 10%, rgba(59, 130, 246, .14), transparent 30%),
                var(--bg);
        }

        main {
            width: min(1440px, calc(100% - 32px));
            margin: 0 auto;
            padding: 28px 0;
        }

        .app-shell {
            display: grid;
            grid-template-columns: minmax(310px, 380px) minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        .command-panel,
        .workspace {
            border: 1px solid rgba(215, 222, 232, .9);
            border-radius: 8px;
            background: rgba(255, 255, 255, .86);
            box-shadow: var(--shadow);
            backdrop-filter: blur(18px);
            animation: enter .45s ease both;
        }

        :root[data-theme="dark"] .command-panel,
        :root[data-theme="dark"] .workspace {
            background: rgba(16, 27, 45, .86);
        }

        .command-panel {
            position: sticky;
            top: 18px;
            overflow: hidden;
        }

        .workspace {
            min-width: 0;
            padding: 16px;
            animation-delay: .06s;
        }

        .brand {
            padding: 20px;
            border-bottom: 1px solid var(--line);
            background: linear-gradient(180deg, rgba(204, 251, 241, .62), rgba(255, 255, 255, 0));
        }

        :root[data-theme="dark"] .brand {
            background: linear-gradient(180deg, rgba(18, 63, 59, .86), rgba(16, 27, 45, 0));
        }

        .eyebrow {
            margin: 0 0 10px;
            color: var(--accent-dark);
            font-size: 11px;
            font-weight: 850;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: 30px;
            line-height: 1.05;
            letter-spacing: 0;
        }

        .subtitle {
            margin: 12px 0 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.55;
        }

        form {
            padding: 18px 20px 14px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 760;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap::before {
            content: "";
            position: absolute;
            left: 12px;
            top: 50%;
            width: 9px;
            height: 9px;
            border: 2px solid var(--accent);
            border-radius: 999px;
            transform: translateY(-50%);
        }

        input {
            width: 100%;
            min-height: 46px;
            border: 1px solid var(--line);
            border-radius: 6px;
            padding: 10px 12px 10px 32px;
            color: var(--ink);
            background: #fff;
            font-size: 14px;
            outline: none;
            transition: border-color .16s ease, box-shadow .16s ease, transform .16s ease;
        }

        :root[data-theme="dark"] input {
            background: #0b1524;
        }

        input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(15, 118, 110, .13);
            transform: translateY(-1px);
        }

        .submit-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
            margin-top: 12px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 9px 14px;
            border: 1px solid var(--accent);
            border-radius: 6px;
            background: var(--accent);
            color: #fff;
            font-size: 14px;
            font-weight: 780;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: transform .16s ease, background .16s ease, border-color .16s ease, box-shadow .16s ease;
        }

        .button:hover {
            background: var(--accent-dark);
            border-color: var(--accent-dark);
            box-shadow: 0 10px 22px rgba(15, 118, 110, .18);
            transform: translateY(-1px);
        }

        .button.secondary {
            background: #fff;
            color: var(--accent-dark);
        }

        :root[data-theme="dark"] .button.secondary,
        :root[data-theme="dark"] .button.ghost {
            background: #0b1524;
        }

        .button.secondary:hover {
            background: #ecfdf5;
        }

        .button.ghost {
            border-color: var(--line);
            background: #fff;
            color: var(--ink);
        }

        .button.ghost:hover {
            border-color: var(--accent);
            background: #f0fdfa;
            color: var(--accent-dark);
        }

        :root[data-theme="dark"] .button.secondary:hover,
        :root[data-theme="dark"] .button.ghost:hover {
            background: #123f3b;
        }

        .theme-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            width: 100%;
            min-height: 42px;
            padding: 8px 10px;
            border: 1px solid var(--line);
            border-radius: 6px;
            background: var(--surface);
            color: var(--ink);
            font-size: 13px;
            font-weight: 760;
            cursor: pointer;
            transition: border-color .16s ease, transform .16s ease, background .16s ease;
        }

        .theme-toggle:hover {
            border-color: var(--accent);
            transform: translateY(-1px);
        }

        .theme-icon {
            display: inline-grid;
            place-items: center;
            width: 24px;
            height: 24px;
            border-radius: 999px;
            background: var(--accent-soft);
            color: var(--accent-dark);
        }

        .button[disabled] {
            opacity: .72;
            cursor: progress;
            transform: none;
        }

        .loader {
            display: none;
            align-items: center;
            gap: 10px;
            margin: 0 20px 16px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 650;
        }

        .loader.is-active {
            display: flex;
        }

        .spinner {
            width: 18px;
            height: 18px;
            border: 2px solid #c7d2e1;
            border-top-color: var(--accent);
            border-radius: 999px;
            animation: spin .75s linear infinite;
        }

        .error {
            margin: 0 20px 16px;
            color: var(--danger);
            font-size: 13px;
            font-weight: 680;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
            padding: 0 20px 20px;
        }

        .workspace-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 14px;
        }

        .workspace-title {
            margin: 0;
            font-size: 20px;
            line-height: 1.2;
        }

        .workspace-copy {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: flex-end;
        }

        .meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 14px;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            min-height: 30px;
            max-width: 100%;
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 5px 10px;
            background: #fff;
            color: var(--muted);
            font-size: 12px;
            font-weight: 650;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        :root[data-theme="dark"] .pill {
            background: #0b1524;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .output-panel {
            min-width: 0;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--surface);
            overflow: hidden;
            animation: rise .34s ease both;
        }

        .output-panel:nth-child(2) {
            animation-delay: .06s;
        }

        .grid.is-updating .output-panel {
            animation: rise .34s ease both;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 14px;
            border-bottom: 1px solid var(--line);
            background: var(--surface-soft);
        }

        h2 {
            margin: 0;
            font-size: 15px;
            line-height: 1.25;
        }

        .section-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: flex-end;
        }

        pre {
            min-height: 560px;
            max-height: 72vh;
            margin: 0;
            padding: 16px;
            overflow: auto;
            border-top: 5px solid var(--code-bar);
            background: var(--code);
            color: #eef2f6;
            font: 13px/1.6 ui-monospace, SFMono-Regular, Consolas, "Liberation Mono", monospace;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .empty {
            display: grid;
            place-items: center;
            min-height: 520px;
            border: 1px dashed var(--line-strong);
            border-radius: 8px;
            padding: 28px;
            background: rgba(255, 255, 255, .58);
            color: var(--muted);
            line-height: 1.6;
            text-align: center;
            animation: pulse-border 2.4s ease-in-out infinite;
        }

        :root[data-theme="dark"] .empty {
            background: rgba(16, 27, 45, .58);
        }

        .is-hidden {
            display: none !important;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes enter {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes rise {
            from {
                opacity: 0;
                transform: translateY(10px) scale(.99);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes pulse-border {
            0%, 100% {
                border-color: var(--line-strong);
            }
            50% {
                border-color: var(--accent);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }

        @media (max-width: 1060px) {
            .app-shell {
                grid-template-columns: 1fr;
            }

            .command-panel {
                position: static;
            }
        }

        @media (max-width: 820px) {
            main {
                width: min(100% - 20px, 1440px);
                padding: 18px 0;
            }

            .workspace-head {
                display: block;
            }

            .actions {
                justify-content: flex-start;
                margin-top: 14px;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            pre,
            .empty {
                min-height: 340px;
            }
        }
    </style>
</head>
<body>
@php
    $hasExport = ! empty($uuid);
    $downloadParams = $hasExport ? ['uuid' => $uuid] : [];

    if (! empty($sourceUrl)) {
        $downloadParams['source_url'] = $sourceUrl;
    }
@endphp

<main
    id="exporter"
    data-json-template="{{ route('telescope.export.json', ['uuid' => '__UUID__']) }}"
    data-show-template="{{ route('telescope.export', ['uuid' => '__UUID__']) }}"
    data-curl-template="{{ route('telescope.export.download.curl', ['uuid' => '__UUID__']) }}"
    data-postman-template="{{ route('telescope.export.download.postman', ['uuid' => '__UUID__']) }}"
>
    <div class="app-shell">
        <aside class="command-panel">
            <div class="brand">
                <p class="eyebrow">Codersandip Telescope Exporter</p>
                <h1>Export Telescope requests</h1>
                <p class="subtitle">Paste a Telescope request URL and generate clean cURL plus Postman Collection output without leaving this screen.</p>
            </div>

            <form id="export-form" method="get" action="{{ route('telescope.export.resolve') }}">
                <div>
                    <label for="telescope_url">Telescope request URL</label>
                    <div class="input-wrap">
                        <input
                            id="telescope_url"
                            name="telescope_url"
                            type="url"
                            value="{{ old('telescope_url', $sourceUrl) }}"
                            placeholder="https://your-app.test/telescope/requests/00000000-0000-0000-0000-000000000000"
                            required
                        >
                    </div>
                </div>
                <div class="submit-row">
                    <button id="generate-button" class="button" type="submit">Generate Export</button>
                </div>
            </form>

            <div id="loader" class="loader" aria-live="polite">
                <span class="spinner" aria-hidden="true"></span>
                <span>Loading Telescope request export...</span>
            </div>

            <p id="form-error" class="error {{ $errors->has('telescope_url') ? '' : 'is-hidden' }}">
                @error('telescope_url')
                    {{ $message }}
                @enderror
            </p>

            <div id="top-actions" class="quick-actions {{ $hasExport ? '' : 'is-hidden' }}">
                <a id="top-curl-download" class="button" href="{{ $hasExport ? route('telescope.export.download.curl', $downloadParams) : '#' }}">Download cURL</a>
                <a id="top-postman-download" class="button secondary" href="{{ $hasExport ? route('telescope.export.download.postman', $downloadParams) : '#' }}">Download Collection</a>
            </div>

            <div class="quick-actions">
                <button id="theme-toggle" class="theme-toggle" type="button" aria-label="Toggle color theme" aria-pressed="false">
                    <span id="theme-label">Light mode</span>
                    <span id="theme-icon" class="theme-icon" aria-hidden="true">L</span>
                </button>
            </div>
        </aside>

        <div class="workspace">
            <div class="workspace-head">
                <div>
                    <h2 class="workspace-title">Generated exports</h2>
                    <p class="workspace-copy">Outputs update in place, and download links keep the source domain from the pasted Telescope URL.</p>
                </div>

                <div class="actions {{ $hasExport ? '' : 'is-hidden' }}" id="workspace-actions">
                    <a id="workspace-curl-download" class="button" href="{{ $hasExport ? route('telescope.export.download.curl', $downloadParams) : '#' }}">Download cURL</a>
                    <a id="workspace-postman-download" class="button secondary" href="{{ $hasExport ? route('telescope.export.download.postman', $downloadParams) : '#' }}">Download Collection</a>
                </div>
            </div>

            <div id="meta" class="meta {{ $hasExport ? '' : 'is-hidden' }}">
                <span id="uuid-pill" class="pill">UUID: {{ $uuid }}</span>
                <span id="type-pill" class="pill {{ ! empty($type) ? '' : 'is-hidden' }}">Type: {{ $type }}</span>
                <span id="source-pill" class="pill {{ ! empty($sourceUrl) ? '' : 'is-hidden' }}">Source: {{ $sourceUrl }}</span>
            </div>

            <div id="results" class="grid {{ $hasExport ? '' : 'is-hidden' }}">
                <section class="output-panel">
                    <div class="section-header">
                        <h2>cURL</h2>
                        <div class="section-actions">
                            <button class="button ghost" type="button" data-copy-target="curl-code">Copy</button>
                            <a id="curl-download" class="button" href="{{ $hasExport ? route('telescope.export.download.curl', $downloadParams) : '#' }}">Download</a>
                        </div>
                    </div>
                    <pre><code id="curl-code">{{ $curl }}</code></pre>
                </section>

                <section class="output-panel">
                    <div class="section-header">
                        <h2>Postman Collection v2.1</h2>
                        <div class="section-actions">
                            <button class="button ghost" type="button" data-copy-target="postman-code">Copy</button>
                            <a id="postman-download" class="button secondary" href="{{ $hasExport ? route('telescope.export.download.postman', $downloadParams) : '#' }}">Download</a>
                        </div>
                    </div>
                    <pre><code id="postman-code">{{ $postmanJson }}</code></pre>
                </section>
            </div>

            <div id="empty-state" class="empty {{ $hasExport ? 'is-hidden' : '' }}">
                <div>
                    <strong>Ready for a Telescope request URL.</strong><br>
                    Paste a request detail URL in the left panel to generate previews and download files.
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    (function () {
        var root = document.getElementById('exporter');
        var form = document.getElementById('export-form');
        var input = document.getElementById('telescope_url');
        var button = document.getElementById('generate-button');
        var loader = document.getElementById('loader');
        var error = document.getElementById('form-error');
        var results = document.getElementById('results');
        var emptyState = document.getElementById('empty-state');
        var meta = document.getElementById('meta');
        var topActions = document.getElementById('top-actions');
        var workspaceActions = document.getElementById('workspace-actions');
        var uuidPill = document.getElementById('uuid-pill');
        var typePill = document.getElementById('type-pill');
        var sourcePill = document.getElementById('source-pill');
        var curlCode = document.getElementById('curl-code');
        var postmanCode = document.getElementById('postman-code');
        var curlDownload = document.getElementById('curl-download');
        var postmanDownload = document.getElementById('postman-download');
        var topCurlDownload = document.getElementById('top-curl-download');
        var topPostmanDownload = document.getElementById('top-postman-download');
        var workspaceCurlDownload = document.getElementById('workspace-curl-download');
        var workspacePostmanDownload = document.getElementById('workspace-postman-download');
        var themeToggle = document.getElementById('theme-toggle');
        var themeLabel = document.getElementById('theme-label');
        var themeIcon = document.getElementById('theme-icon');
        var uuidPattern = /[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[1-5][0-9a-fA-F]{3}-[89abAB][0-9a-fA-F]{3}-[0-9a-fA-F]{12}/;

        if (! root || ! form || ! window.fetch) {
            return;
        }

        syncThemeToggle();

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            loadExport(input.value);
        });

        themeToggle.addEventListener('click', function () {
            var current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            var next = current === 'dark' ? 'light' : 'dark';

            document.documentElement.setAttribute('data-theme', next);

            try {
                localStorage.setItem('telescope-exporter-theme', next);
            } catch (exception) {
                //
            }

            syncThemeToggle();
        });

        document.addEventListener('click', function (event) {
            var trigger = event.target.closest('[data-copy-target]');

            if (! trigger) {
                return;
            }

            var target = document.getElementById(trigger.getAttribute('data-copy-target'));

            if (! target) {
                return;
            }

            copyText(target.textContent, trigger);
        });

        function loadExport(sourceUrl) {
            var uuid = extractUuid(sourceUrl);

            if (! uuid) {
                showError('Enter a valid Telescope request URL that contains a request UUID.');
                return;
            }

            setLoading(true);
            showError('');

            fetch(withSourceUrl(routeFromTemplate('jsonTemplate', uuid), sourceUrl), {
                headers: {
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            })
                .then(function (response) {
                    if (! response.ok) {
                        throw new Error('Unable to load this Telescope request. Check the UUID and your Telescope access.');
                    }

                    return response.json();
                })
                .then(function (payload) {
                    renderExport(payload, sourceUrl);
                    window.history.replaceState({}, '', withSourceUrl(routeFromTemplate('showTemplate', payload.uuid), sourceUrl));
                })
                .catch(function (exception) {
                    showError(exception.message || 'Unable to generate export.');
                })
                .finally(function () {
                    setLoading(false);
                });
        }

        function renderExport(payload, sourceUrl) {
            var postmanJson = JSON.stringify(payload.postman || {}, null, 2);
            var curlUrl = withSourceUrl(routeFromTemplate('curlTemplate', payload.uuid), sourceUrl);
            var postmanUrl = withSourceUrl(routeFromTemplate('postmanTemplate', payload.uuid), sourceUrl);

            curlCode.textContent = payload.curl || '';
            postmanCode.textContent = postmanJson;
            curlDownload.setAttribute('href', curlUrl);
            postmanDownload.setAttribute('href', postmanUrl);
            topCurlDownload.setAttribute('href', curlUrl);
            topPostmanDownload.setAttribute('href', postmanUrl);
            workspaceCurlDownload.setAttribute('href', curlUrl);
            workspacePostmanDownload.setAttribute('href', postmanUrl);

            uuidPill.textContent = 'UUID: ' + payload.uuid;
            typePill.textContent = 'Type: ' + (payload.type || 'request');
            sourcePill.textContent = 'Source: ' + sourceUrl;

            typePill.classList.remove('is-hidden');
            sourcePill.classList.remove('is-hidden');
            meta.classList.remove('is-hidden');
            results.classList.remove('is-hidden');
            results.classList.remove('is-updating');
            void results.offsetWidth;
            results.classList.add('is-updating');
            topActions.classList.remove('is-hidden');
            workspaceActions.classList.remove('is-hidden');
            emptyState.classList.add('is-hidden');
        }

        function routeFromTemplate(name, uuid) {
            return root.getAttribute('data-' + name.replace(/[A-Z]/g, function (letter) {
                return '-' + letter.toLowerCase();
            })).replace('__UUID__', encodeURIComponent(uuid));
        }

        function withSourceUrl(url, sourceUrl) {
            var separator = url.indexOf('?') === -1 ? '?' : '&';

            return url + separator + 'source_url=' + encodeURIComponent(sourceUrl);
        }

        function extractUuid(value) {
            var match = String(value || '').match(uuidPattern);

            return match ? match[0] : null;
        }

        function setLoading(isLoading) {
            button.disabled = isLoading;
            button.textContent = isLoading ? 'Generating...' : 'Generate Export';
            loader.classList.toggle('is-active', isLoading);
        }

        function showError(message) {
            error.textContent = message;
            error.classList.toggle('is-hidden', ! message);
        }

        function copyText(text, trigger) {
            var original = trigger.textContent;

            writeClipboard(text).then(function () {
                trigger.textContent = 'Copied';
                window.setTimeout(function () {
                    trigger.textContent = original;
                }, 1200);
            }).catch(function () {
                trigger.textContent = 'Copy failed';
                window.setTimeout(function () {
                    trigger.textContent = original;
                }, 1400);
            });
        }

        function writeClipboard(text) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                return navigator.clipboard.writeText(text);
            }

            return new Promise(function (resolve, reject) {
                var textarea = document.createElement('textarea');
                textarea.value = text;
                textarea.setAttribute('readonly', 'readonly');
                textarea.style.position = 'fixed';
                textarea.style.left = '-9999px';
                document.body.appendChild(textarea);
                textarea.select();

                try {
                    document.execCommand('copy') ? resolve() : reject();
                } catch (exception) {
                    reject(exception);
                } finally {
                    document.body.removeChild(textarea);
                }
            });
        }

        function syncThemeToggle() {
            var isDark = document.documentElement.getAttribute('data-theme') === 'dark';

            themeToggle.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            themeLabel.textContent = isDark ? 'Dark mode' : 'Light mode';
            themeIcon.textContent = isDark ? 'D' : 'L';
        }
    })();
</script>
</body>
</html>
