// Generic helpers used across Morad MIS

window.Morad = {
  /** Fetch JSON without throwing on HTTP errors but logs them. */
  async fetchJson(url, opts = {}) {
    const res = await fetch(url, opts);
    const ct = res.headers.get('content-type') || '';
    if (!ct.includes('application/json')) {
      console.error('Expected JSON from', url, 'got:', await res.text());
      return null;
    }
    return res.json();
  },
  /** Confirm helper before destructive action. */
  confirm(message = 'Are you sure?') { return window.confirm(message); },
  /** Simple debounce. */
  debounce(fn, ms = 250) { let t; return (...a) => { clearTimeout(t); t = setTimeout(() => fn(...a), ms); }; }
};

// Auto-confirm on forms with data-confirm
document.addEventListener('submit', (e) => {
  const form = e.target;
  if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
    e.preventDefault();
  }
});