import { useEffect, useState } from 'react';
import { supabase } from './lib/supabase';

const EKATALOG_URL = (import.meta.env.VITE_EKATALOG_URL || '').trim();

function validateForm({ nama, noHp, alamat }) {
  const errors = {};
  const cleanNama = nama.trim();
  const cleanDigits = noHp.replace(/\D/g, '');
  const cleanAlamat = alamat.trim();

  if (cleanNama.length < 2) {
    errors.nama = 'Nama lengkap minimal 2 karakter.';
  }

  if (cleanDigits.length < 10 || cleanDigits.length > 15) {
    errors.noHp = 'Nomor HP tidak valid (minimal 10 digit angka).';
  }

  if (cleanAlamat.length < 3) {
    errors.alamat = 'Alamat minimal 3 karakter.';
  }

  return errors;
}

function TopNav() {
  return (
    <nav className="top-nav" aria-label="Navigasi atas">
      <div className="brand">
        <div className="logo-icon" aria-hidden="true">
          A
        </div>
        <span className="brand-name">Arjaba</span>
      </div>
      <span className="event-pill">Pameran 2026</span>
    </nav>
  );
}

export default function App() {
  const [form, setForm] = useState({ nama: '', noHp: '', alamat: '' });
  const [errors, setErrors] = useState({});
  const [submitError, setSubmitError] = useState('');
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [submittedName, setSubmittedName] = useState('');
  const [countdown, setCountdown] = useState(2);

  const hasEkatalogUrl = /^https?:\/\//i.test(EKATALOG_URL);

  useEffect(() => {
    if (!submittedName || !hasEkatalogUrl) return;

    if (countdown <= 0) {
      window.location.assign(EKATALOG_URL);
      return;
    }

    const timer = setTimeout(() => setCountdown((prev) => prev - 1), 1000);
    return () => clearTimeout(timer);
  }, [submittedName, hasEkatalogUrl, countdown]);

  function handleChange(field) {
    return (e) => {
      const value = e.target.value;
      setForm((prev) => ({ ...prev, [field]: value }));
      if (errors[field]) {
        setErrors((prev) => ({ ...prev, [field]: undefined }));
      }
      if (submitError) setSubmitError('');
    };
  }

  async function handleSubmit(e) {
    e.preventDefault();
    const validationErrors = validateForm(form);
    if (Object.keys(validationErrors).length > 0) {
      setErrors(validationErrors);
      return;
    }

    if (!supabase) {
      setSubmitError('Konfigurasi Supabase belum tersedia. Periksa file .env Anda.');
      return;
    }

    setIsSubmitting(true);
    setSubmitError('');

    try {
      const { error } = await supabase.from('guestbook_entries').insert([
        {
          nama: form.nama.trim(),
          no_hp: form.noHp.trim(),
          alamat: form.alamat.trim(),
        },
      ]);

      if (error) {
        throw error;
      }

      const firstName = form.nama.trim().split(/\s+/)[0];
      setSubmittedName(firstName);
      setCountdown(2);
    } catch (err) {
      console.error('Gagal menyimpan buku tamu:', err);
      setSubmitError('Gagal menyimpan data. Periksa koneksi internet Anda lalu coba lagi.');
    } finally {
      setIsSubmitting(false);
    }
  }

  function handleReset() {
    setForm({ nama: '', noHp: '', alamat: '' });
    setErrors({});
    setSubmitError('');
    setSubmittedName('');
    setCountdown(2);
  }

  if (submittedName) {
    return (
      <main className="page-shell">
        <TopNav />

        <section className="card card--success" aria-live="polite">
          <div className="success-icon" aria-hidden="true">
            ✓
          </div>
          <h1 className="success-title">Terima Kasih, {submittedName}!</h1>
          <p className="success-desc">
            {hasEkatalogUrl
              ? 'Data kunjungan Anda sudah tersimpan. Anda akan diarahkan otomatis ke E-Katalog Arjaba.'
              : 'Data kunjungan Anda sudah tersimpan. Link E-Katalog sedang disiapkan oleh tim kami.'}
          </p>

          {hasEkatalogUrl && (
            <>
              <div className="countdown-pill">
                {countdown > 0
                  ? `Mengalihkan dalam ${countdown} detik...`
                  : 'Membuka E-Katalog...'}
              </div>
              <a
                className="btn-primary"
                href={EKATALOG_URL}
                rel="noopener noreferrer"
              >
                Buka E-Katalog Sekarang ↗
              </a>
            </>
          )}

          <button
            type="button"
            className="btn-secondary-pill"
            onClick={handleReset}
          >
            Isi untuk pengunjung lain
          </button>
        </section>

        <p className="footer-note">
          {hasEkatalogUrl
            ? 'Klik tombol di atas jika halaman tidak berpindah otomatis.'
            : 'Terima kasih telah mengunjungi booth Pameran Arjaba.'}
        </p>
      </main>
    );
  }

  return (
    <main className="page-shell">
      <TopNav />

      <header className="hero">
        <h1 className="hero-title">Buku Tamu Pameran Arjaba.</h1>

        <div className="gallery-strip" aria-hidden="true">
          <span className="tag-pill tag-pill--blue">@arjaba</span>
          <div className="mini-cards">
            <span className="mini-card mini-card--coral" />
            <span className="mini-card mini-card--amber" />
            <span className="mini-card mini-card--mint" />
          </div>
          <span className="tag-pill tag-pill--mint">E-Katalog</span>
        </div>

        <p className="hero-subtitle">
          Isi data singkat di bawah ini untuk langsung mengakses E-Katalog kami.
        </p>
      </header>

      <form className="card" onSubmit={handleSubmit} noValidate>
        {submitError && (
          <div className="alert-error" role="alert">
            {submitError}
          </div>
        )}

        <div className="field">
          <label className="field-label" htmlFor="nama">
            Nama Lengkap <span className="field-required">*</span>
          </label>
          <input
            id="nama"
            name="nama"
            type="text"
            autoComplete="name"
            placeholder="Contoh: Budi Santoso"
            className={`field-input ${errors.nama ? 'field-input--error' : ''}`}
            value={form.nama}
            onChange={handleChange('nama')}
            disabled={isSubmitting}
          />
          {errors.nama && (
            <span className="field-helper field-helper--error">{errors.nama}</span>
          )}
        </div>

        <div className="field">
          <label className="field-label" htmlFor="noHp">
            No. HP / WhatsApp <span className="field-required">*</span>
          </label>
          <input
            id="noHp"
            name="noHp"
            type="tel"
            inputMode="tel"
            autoComplete="tel"
            placeholder="08xx xxxx xxxx"
            className={`field-input ${errors.noHp ? 'field-input--error' : ''}`}
            value={form.noHp}
            onChange={handleChange('noHp')}
            disabled={isSubmitting}
          />
          <span
            className={`field-helper ${errors.noHp ? 'field-helper--error' : ''}`}
          >
            {errors.noHp || 'Digunakan untuk konfirmasi & info katalog'}
          </span>
        </div>

        <div className="field">
          <label className="field-label" htmlFor="alamat">
            Alamat <span className="field-required">*</span>
          </label>
          <textarea
            id="alamat"
            name="alamat"
            rows={3}
            autoComplete="street-address"
            placeholder="Contoh: Jl. Merdeka No. 12, Surabaya"
            className={`field-input field-textarea ${
              errors.alamat ? 'field-input--error' : ''
            }`}
            value={form.alamat}
            onChange={handleChange('alamat')}
            disabled={isSubmitting}
          />
          {errors.alamat && (
            <span className="field-helper field-helper--error">{errors.alamat}</span>
          )}
        </div>

        <button type="submit" className="btn-primary" disabled={isSubmitting}>
          {isSubmitting ? (
            <>
              <span className="spinner" aria-hidden="true" />
              <span>Menyimpan data...</span>
            </>
          ) : (
            <span>Simpan &amp; Buka E-Katalog →</span>
          )}
        </button>
      </form>

      <p className="footer-note">
        Data Anda aman dan hanya digunakan untuk keperluan pameran Arjaba.
      </p>
    </main>
  );
}
