// Province → District cascade — reusable across order/customer forms
// Usage:
//   <select id="province" data-district-target="district" ...>
//   <select id="district" ...>
//   Then include this script.

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-province-cascade]').forEach(setupCascade);

  function setupCascade(provinceEl) {
    const targetId = provinceEl.dataset.districtTarget || 'district';
    const districtEl = document.getElementById(targetId);
    if (!districtEl) return;

    const current = districtEl.dataset.current || '';

    async function loadDistricts(preselected = '') {
      districtEl.innerHTML = '<option value="">— District —</option>';
      districtEl.disabled = true;
      if (!provinceEl.value) return;
      const data = await Morad.fetchJson(
        'index.php?page=locations&action=districts&province=' +
        encodeURIComponent(provinceEl.value)
      );
      if (!Array.isArray(data)) return;
      data.forEach(d => {
        const o = document.createElement('option');
        o.value = d.id;
        o.textContent = d.name_en;
        if (d.id === preselected) o.selected = true;
        districtEl.appendChild(o);
      });
      districtEl.disabled = false;
    }

    provinceEl.addEventListener('change', () => loadDistricts());
    if (provinceEl.value) loadDistricts(current);
  }
});