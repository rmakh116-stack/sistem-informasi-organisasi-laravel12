// resources/js/app.js
// paling atas file app.js
import Chart from 'chart.js/auto';
window.Chart = Chart; // <-- penting: biar bisa dipakai di <script> blade
import './bootstrap';

import Alpine from 'alpinejs';
import persist from '@alpinejs/persist';
// (opsional) aktifkan kalau pakai grafik di dashboard:
// import Chart from 'chart.js/auto';

Alpine.plugin(persist);

/* ===================== GLOBAL STORES ===================== */
Alpine.store('theme', {
  mode: Alpine.$persist('system').as('theme-mode'), // 'light' | 'dark' | 'system'
  init() {
    this.apply();
    // sync saat user ubah preferensi OS
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
      if (this.mode === 'system') this.apply();
    });
    // juga apply setelah DOM siap (fallback)
    document.addEventListener('DOMContentLoaded', () => this.apply());
  },
  set(mode) { this.mode = mode; this.apply(); },
  currentIsDark() {
    if (this.mode === 'dark') return true;
    if (this.mode === 'light') return false;
    return window.matchMedia('(prefers-color-scheme: dark)').matches;
  },
  apply() {
    document.documentElement.classList.toggle('dark', this.currentIsDark());
  },
});

Alpine.store('ui', {
  sidebarOpen: false,
  openSidebar() { this.sidebarOpen = true; },
  closeSidebar() { this.sidebarOpen = false; },
  toggleSidebar() { this.sidebarOpen = !this.sidebarOpen; },

  // loading overlay global
  loading: false,
  startLoading() { this.loading = true; },
  stopLoading() { this.loading = false; },

  // toast sederhana
  toasts: [],
  toast(msg, type = 'info', timeout = 2800) {
    const id = Date.now() + Math.random();
    this.toasts.push({ id, msg, type });
    setTimeout(() => { this.toasts = this.toasts.filter(t => t.id !== id); }, timeout);
  },
});

/* ===================== MAGIC HELPERS ===================== */
// $toast('pesan','success')
Alpine.magic('toast', () => (msg, type = 'info', timeout = 2800) => {
  Alpine.store('ui').toast(msg, type, timeout);
});

// $copy('teks') -> copy ke clipboard + toast
Alpine.magic('copy', () => async (text) => {
  try {
    await navigator.clipboard.writeText(String(text ?? ''));
    Alpine.store('ui').toast('Disalin ke clipboard', 'success');
  } catch {
    Alpine.store('ui').toast('Gagal menyalin', 'danger');
  }
});

// $format helpers
const nf = new Intl.NumberFormat('id-ID');
const cf = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
const df = new Intl.DateTimeFormat('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });

Alpine.magic('format', () => ({
  number: (v) => nf.format(Number(v ?? 0)),
  idr: (v) => cf.format(Number(v ?? 0)),
  date: (d) => {
    try { return df.format(new Date(d)); } catch { return d ?? '-'; }
  },
}));

// $confirm('Yakin?').then(bool => ...)
Alpine.magic('confirm', () => (message = 'Yakin?', title = '') => {
  // simple native confirm; mudah diganti ke modal custom
  return Promise.resolve(window.confirm(title ? `${title}\n\n${message}` : message));
});

/* ===================== HTTP HELPER (CSRF + JSON) ===================== */
// Pemakaian: await http.post('/route',{...})
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
const baseHeaders = {
  'X-Requested-With': 'XMLHttpRequest',
  'X-CSRF-TOKEN': csrfToken,
  'Accept': 'application/json',
  'Content-Type': 'application/json',
};
async function request(method, url, data) {
  const opt = { method, headers: baseHeaders, credentials: 'same-origin' };
  if (data !== undefined) opt.body = JSON.stringify(data);
  const res = await fetch(url, opt);
  let payload = null;
  try { payload = await res.json(); } catch { payload = null; }
  if (!res.ok) {
    const message = payload?.message || `${res.status} ${res.statusText}`;
    throw new Error(message);
  }
  return payload;
}
window.http = {
  get: (url) => request('GET', url),
  post: (url, data) => request('POST', url, data),
  put: (url, data) => request('PUT', url, data),
  patch: (url, data) => request('PATCH', url, data),
  delete: (url, data) => request('DELETE', url, data),
};

/* ===================== UTIL: debounce & throttle ===================== */
window.debounce = (fn, ms = 300) => {
  let t; return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), ms); };
};
window.throttle = (fn, ms = 300) => {
  let waiting = false;
  return (...args) => {
    if (waiting) return;
    waiting = true; fn(...args);
    setTimeout(() => { waiting = false; }, ms);
  };
};

/* ===================== COMPONENTS ===================== */
// Dropdown
Alpine.data('dropdown', () => ({
  open: false,
  align: 'left',
  toggle() { this.open = !this.open; },
  close() { this.open = false; },
  init() {
    this.$watch('open', (val) => {
      if (val) {
        this.$nextTick(() => {
          const onClick = (e) => { if (!this.$el.contains(e.target)) this.close(); };
          const onKey = (e) => { if (e.key === 'Escape') this.close(); };
          this._offClick = onClick; this._offKey = onKey;
          document.addEventListener('click', onClick);
          window.addEventListener('keydown', onKey);
        });
      } else {
        document.removeEventListener('click', this._offClick || (() => { }));
        window.removeEventListener('keydown', this._offKey || (() => { }));
      }
    });
  },
}));

// Modal
Alpine.data('modal', () => ({
  open: false,
  show() { this.open = true; document.documentElement.classList.add('overflow-y-hidden'); },
  hide() { this.open = false; document.documentElement.classList.remove('overflow-y-hidden'); },
}));

// Loading (overlay lokal per-komponen)
Alpine.data('loading', () => ({
  on: false,
  start() { this.on = true; },
  stop() { this.on = false; },
}));

/* ===================== CHART.JS x ALPINE (opsional) ===================== */
/**
 * Pakai: 
 * <canvas x-data="chart({
 *   type:'bar',
 *   data:{ labels:[...], datasets:[...] },
 *   options:{ responsive:true }
 * })"></canvas>
 * 
 * Atau render manual:
 * <canvas x-data="chart()" x-init="render(cfg)"></canvas>
 */
Alpine.data('chart', (initialCfg = null) => ({
  _chart: null,
  render(cfg) {
    if (!window.Chart) { console.warn('Chart.js belum di-import'); return; }
    if (this._chart) this._chart.destroy();
    const ctx = this.$el.getContext('2d');
    this._chart = new Chart(ctx, cfg);
  },
  update(data, options) {
    if (!this._chart) return;
    if (data) this._chart.data = data;
    if (options) this._chart.options = options;
    this._chart.update();
  },
  init() {
    if (initialCfg) this.render(initialCfg);
    this.$watch('$store.theme.mode', () => {
      if (!this._chart) return;
      const saved = this._chart.config._config;
      this.render(saved);
    });
  },
  destroy() { if (this._chart) { this._chart.destroy(); this._chart = null; } },
}));

/* ===================== BOOT ===================== */
window.Alpine = Alpine;
Alpine.start();

console.log('✓ JS OK from app.js');
