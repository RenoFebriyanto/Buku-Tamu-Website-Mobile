<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#F5F2FA">
    <title>Buku Tamu · Pameran Harjaba</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-canvas: #E9E5F2;
            --bg-page: #F5F2FA;
            --surface: #FFFFFF;
            --input-bg: #F8F6FC;
            --purple: #5B4089;
            --purple-dark: #452F6A;
            --lavender: #8E65C7;
            --lavender-soft: #EFE8FA;
            --lime: #C5DC33;
            --ink: #1C1726;
            --muted: #6B6478;
            --placeholder: #9991A8;
            --border: #E4DCF0;
            --error: #DC322F;
            --error-bg: #FEF2F2;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            min-height: 100%;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-page);
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
        }

        @media (min-width: 520px) {
            body {
                background-color: var(--bg-canvas);
                display: flex;
                justify-content: center;
                align-items: flex-start;
                padding: 24px 16px;
            }
        }

        .page-shell {
            width: 100%;
            max-width: 430px;
            min-height: 100dvh;
            background-color: var(--bg-page);
            padding: 22px 22px 28px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        @media (min-width: 520px) {
            .page-shell {
                min-height: 840px;
                border-radius: 36px;
                border: 1.5px solid var(--border);
                box-shadow: 0 16px 36px rgba(28, 23, 38, 0.08);
            }
        }

        .top-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .logo-icon {
            width: 28px;
            height: 28px;
            border-radius: 9px;
            background-color: var(--purple);
            color: var(--lime);
            font-weight: 700;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 15px;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--ink);
        }

        .event-pill {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 999px;
            background-color: var(--lavender-soft);
            border: 1px solid var(--border);
            color: var(--purple);
            font-size: 11.5px;
            font-weight: 500;
        }

        .hero {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 14px;
        }

        .hero-title {
            font-weight: 600;
            font-size: 28px;
            line-height: 1.18;
            letter-spacing: -0.03em;
            color: var(--ink);
        }

        .gallery-strip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .tag-pill {
            display: inline-flex;
            align-items: center;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 500;
        }

        .tag-pill--purple {
            background-color: var(--purple);
            color: #FFFFFF;
        }

        .tag-pill--lime {
            background-color: var(--lime);
            color: var(--purple);
            font-weight: 600;
        }

        .mini-cards {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .mini-card {
            width: 30px;
            height: 36px;
            border-radius: 8px;
            border: 2px solid #FFFFFF;
            box-shadow: 0 3px 8px rgba(28, 23, 38, 0.08);
        }

        .mini-card--lime {
            background-color: var(--lime);
            transform: rotate(-4deg);
        }

        .mini-card--purple {
            background-color: var(--purple);
            transform: translateY(-2px);
        }

        .mini-card--lavender {
            background-color: var(--lavender);
            transform: rotate(4deg);
        }

        .hero-subtitle {
            font-size: 13.5px;
            line-height: 1.5;
            color: var(--muted);
            max-width: 320px;
        }

        .card {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .field-label {
            font-size: 13px;
            font-weight: 500;
            color: var(--ink);
        }

        .field-required {
            color: var(--purple);
            margin-left: 2px;
        }

        .field-input {
            width: 100%;
            min-height: 48px;
            padding: 13px 15px;
            border-radius: 14px;
            border: 1px solid var(--border);
            background-color: var(--input-bg);
            color: var(--ink);
            font-family: inherit;
            font-size: 16px;
            font-weight: 500;
            line-height: 1.4;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .field-input::placeholder {
            color: var(--placeholder);
            font-weight: 400;
            font-size: 14px;
        }

        .field-input:focus {
            outline: none;
            border-color: var(--purple);
            border-width: 1.5px;
            background-color: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(91, 64, 137, 0.14);
        }

        .field-input--error {
            border-color: var(--error);
            border-width: 1.5px;
            background-color: var(--error-bg);
        }

        .field-input--error:focus {
            border-color: var(--error);
            box-shadow: 0 0 0 3px rgba(220, 50, 47, 0.12);
        }

        .field-textarea {
            min-height: 88px;
            resize: vertical;
        }

        .field-helper {
            font-size: 11.5px;
            line-height: 1.45;
            color: var(--muted);
        }

        .field-helper--error {
            color: var(--error);
            font-weight: 500;
        }

        .btn-primary {
            width: 100%;
            min-height: 52px;
            padding: 15px 24px;
            border: none;
            border-radius: 999px;
            background-color: var(--purple);
            color: #FFFFFF;
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(91, 64, 137, 0.24);
            transition: background-color 0.15s ease, transform 0.1s ease, opacity 0.15s ease;
        }

        .btn-primary:hover:not(:disabled) {
            background-color: var(--purple-dark);
        }

        .btn-primary:active:not(:disabled) {
            transform: scale(0.99);
        }

        .btn-primary:disabled {
            background-color: var(--purple-dark);
            opacity: 0.9;
            cursor: not-allowed;
        }

        .spinner {
            display: none;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.35);
            border-top-color: #FFFFFF;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        .btn-primary.is-loading .spinner {
            display: inline-block;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .footer-note {
            text-align: center;
            font-size: 11.5px;
            line-height: 1.5;
            color: var(--muted);
            padding: 0 6px;
        }
    </style>
</head>
<body>
    <main class="page-shell">
        <nav class="top-nav" aria-label="Navigasi atas">
            <div class="brand">
                <div class="logo-icon" aria-hidden="true">h</div>
                <span class="brand-name">Harjaba</span>
            </div>
            <span class="event-pill">Pameran 2026</span>
        </nav>

        <header class="hero">
            <h1 class="hero-title">Buku Tamu Pameran Harjaba.</h1>

            <div class="gallery-strip" aria-hidden="true">
                <span class="tag-pill tag-pill--purple">@harjaba.id</span>
                <div class="mini-cards">
                    <span class="mini-card mini-card--lime"></span>
                    <span class="mini-card mini-card--purple"></span>
                    <span class="mini-card mini-card--lavender"></span>
                </div>
                <span class="tag-pill tag-pill--lime">E-Katalog</span>
            </div>

            <p class="hero-subtitle">
                Isi data singkat di bawah ini untuk langsung mengakses E-Katalog kami.
            </p>
        </header>

        <form id="guestbook-form" class="card" action="{{ route('guests.store') }}" method="POST">
            @csrf

            <div class="field">
                <label class="field-label" for="nama">
                    Nama Lengkap <span class="field-required">*</span>
                </label>
                <input
                    id="nama"
                    name="nama"
                    type="text"
                    autocomplete="name"
                    maxlength="100"
                    placeholder="Contoh: Budi Santoso"
                    value="{{ old('nama') }}"
                    class="field-input @error('nama') field-input--error @enderror"
                    required
                >
                @error('nama')
                    <span class="field-helper field-helper--error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label class="field-label" for="telp">
                    No. HP / WhatsApp <span class="field-required">*</span>
                </label>
                <input
                    id="telp"
                    name="telp"
                    type="tel"
                    inputmode="tel"
                    autocomplete="tel"
                    maxlength="20"
                    placeholder="08xx xxxx xxxx"
                    value="{{ old('telp') }}"
                    class="field-input @error('telp') field-input--error @enderror"
                    required
                >
                @error('telp')
                    <span class="field-helper field-helper--error">{{ $message }}</span>
                @else
                    <span class="field-helper">Digunakan untuk konfirmasi &amp; info katalog</span>
                @enderror
            </div>

            <div class="field">
                <label class="field-label" for="alamat">
                    Alamat <span class="field-required">*</span>
                </label>
                <textarea
                    id="alamat"
                    name="alamat"
                    rows="3"
                    maxlength="255"
                    autocomplete="street-address"
                    placeholder="Contoh: Jl. Merdeka No. 12, Surabaya"
                    class="field-input field-textarea @error('alamat') field-input--error @enderror"
                    required
                >{{ old('alamat') }}</textarea>
                @error('alamat')
                    <span class="field-helper field-helper--error">{{ $message }}</span>
                @enderror
            </div>

            <button id="submit-btn" type="submit" class="btn-primary">
                <span class="spinner" aria-hidden="true"></span>
                <span id="submit-label">Simpan &amp; Buka E-Katalog →</span>
            </button>
        </form>

        <p class="footer-note">
            Data Anda aman dan hanya digunakan untuk keperluan pameran Harjaba.
        </p>
    </main>

    <script>
        const form = document.getElementById('guestbook-form');
        const submitBtn = document.getElementById('submit-btn');
        const submitLabel = document.getElementById('submit-label');

        form.addEventListener('submit', function () {
            submitBtn.disabled = true;
            submitBtn.classList.add('is-loading');
            submitLabel.textContent = 'Menyimpan data...';
        });
    </script>
</body>
</html>
