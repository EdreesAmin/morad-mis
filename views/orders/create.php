<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <div>
            <h1 class="text-xl md:text-2xl font-bold">Create Order</h1>
            <p class="text-xs text-slate-500 mt-0.5">Add a new customer order.</p>
        </div>
        <a href="<?= url('orders') ?>" class="text-sm text-slate-600 hover:text-slate-900 dark:text-slate-400">← Back to Orders</a>
    </div>

    <form method="POST" action="<?= url('orders', ['action' => 'store']) ?>" id="orderForm" class="space-y-5">
        <?= csrf_field() ?>
        
        <!-- Force New Customer Mode -->
        <input type="hidden" name="customer_mode" value="new">

        <!-- CUSTOMER SECTION -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6">
            <h2 class="font-semibold text-lg mb-4">Customer Information</h2>

            <div class="space-y-3">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="new_customer[full_name]" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Phone <span class="text-red-500">*</span></label>
                        <input type="text" name="new_customer[phone]" id="newPhone" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700" placeholder="07XXXXXXXX" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">WhatsApp</label>
                        <input type="text" name="new_customer[whatsapp]" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
                    </div>
                    
                    <!-- CUSTOM PROVINCE DROPDOWN -->
                    <div class="relative" id="provinceWrapper">
                        <label class="block text-sm font-medium mb-1">Province</label>
                        <input type="text" id="provinceSearch" placeholder="Search or select province..." autocomplete="off" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700 focus:ring-2 focus:ring-indigo-500">
                        <input type="hidden" name="new_customer[province_id]" id="provinceId">
                        <div id="provinceDropdown" class="hidden absolute z-10 w-full mt-1 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-lg max-h-60 overflow-y-auto"></div>
                    </div>

                    <!-- CUSTOM DISTRICT DROPDOWN -->
                    <div class="relative" id="districtWrapper">
                        <label class="block text-sm font-medium mb-1">District</label>
                        <input type="text" id="districtSearch" placeholder="Search or select district..." autocomplete="off" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700 focus:ring-2 focus:ring-indigo-500" disabled>
                        <input type="hidden" name="new_customer[district_id]" id="districtId">
                        <div id="districtDropdown" class="hidden absolute z-10 w-full mt-1 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-lg max-h-60 overflow-y-auto"></div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-1">Detailed Address</label>
                        <textarea name="new_customer[address]" rows="2" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700" placeholder="Street, building, landmark..."></textarea>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium mb-1">Order Notes</label>
                <input type="text" name="notes" placeholder="Optional" class="w-full border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
            </div>
        </section>

        <!-- PRODUCTS -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-lg">Order Items</h2>
                <button type="button" id="openProductModal" class="text-sm bg-indigo-50 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 rounded-lg px-3 py-1.5 font-medium hover:bg-indigo-100">+ Add Product</button>
            </div>

            <div id="itemsContainer" class="space-y-3"></div>
            
            <p id="emptyItemsMsg" class="text-sm text-slate-500 text-center py-6">No products added yet. Tap <strong>+ Add Product</strong>.</p>
        </section>

        <!-- ANALYTICS + SUMMARY -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-4 md:p-6">
            <h2 class="font-semibold text-lg mb-4">Summary</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-slate-50 dark:bg-slate-800/50 rounded-xl p-4 space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-slate-500">Items count</span><span id="sumItems" class="font-medium">0</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Subtotal</span><span id="sumSubtotal" class="font-medium">0.00 AFN</span></div>
                </div>
                <div class="bg-slate-50 dark:bg-slate-800/50 rounded-xl p-4 space-y-2 text-sm">
                    <div class="flex justify-between items-center gap-2">
                        <span class="text-slate-500">Order Discount</span>
                        <input type="number" step="0.01" name="discount_amount" id="orderDiscount" value="0" class="w-24 border rounded-lg p-1.5 text-sm text-right bg-white dark:bg-slate-800 dark:border-slate-700">
                    </div>
                    <div class="flex justify-between text-base font-bold border-t border-slate-200 dark:border-slate-700 pt-3 mt-1">
                        <span>Total</span><span id="sumTotal" class="text-indigo-600 dark:text-indigo-400">0.00 AFN</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- SUBMIT -->
        <div class="flex flex-col-reverse sm:flex-row gap-2 pt-2">
            <a href="<?= url('orders') ?>" class="w-full sm:w-auto border rounded-xl px-5 py-3 sm:py-2.5 text-sm text-center font-medium hover:bg-slate-50 dark:hover:bg-slate-800">Cancel</a>
            <button type="submit" id="submitBtn" class="w-full sm:w-auto bg-slate-800 hover:bg-slate-900 text-white rounded-xl px-6 py-3 sm:py-2.5 text-sm font-medium sm:ml-auto">Create Order</button>
        </div>
    </form>
</div>

<!-- PRODUCT MODAL -->
<div id="productModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" data-close-modal></div>
    <div class="absolute inset-x-2 top-4 bottom-4 sm:inset-x-auto sm:right-4 sm:left-auto sm:w-[500px] bg-white dark:bg-slate-900 rounded-2xl shadow-2xl flex flex-col overflow-hidden">
        <div class="p-4 border-b border-slate-200 dark:border-slate-800 flex items-center gap-2">
            <input type="text" id="productSearch" placeholder="Search by name or SKU..." class="flex-1 border rounded-xl p-2.5 text-sm bg-white dark:bg-slate-800 dark:border-slate-700">
            <button type="button" data-close-modal class="text-slate-500 hover:text-slate-800 text-xl leading-none px-2">✕</button>
        </div>
        <div id="productList" class="flex-1 overflow-y-auto p-3 space-y-2"></div>
    </div>
</div>

<script>
(function () {
    const PRODUCTS = <?= json_encode(array_map(fn($p) => [
        'id' => (int) $p['id'],
        'name' => $p['name'],
        'sku' => $p['sku'],
        'price' => (float) $p['sale_price'],
        'cost' => (float) $p['real_price'],
        'stock' => (float) $p['quantity'],
        'image' => $p['image_path'] ? '/public/uploads/' . $p['image_path'] : null,
    ], $products)) ?>;

    const itemsContainer = document.getElementById('itemsContainer');
    const emptyMsg       = document.getElementById('emptyItemsMsg');
    const sumSubtotal    = document.getElementById('sumSubtotal');
    const sumTotal       = document.getElementById('sumTotal');
    const sumItems       = document.getElementById('sumItems');
    const discInput      = document.getElementById('orderDiscount');

    const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const fmt = n => Number(n).toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2}) + ' AFN';

    // ==========================================
    // CUSTOM SEARCHABLE DROPDOWN COMPONENT
    // ==========================================
    function setupSearchableSelect(wrapperId, inputId, hiddenId, dropdownId, apiUrl) {
        const wrapper = document.getElementById(wrapperId);
        const input = document.getElementById(inputId);
        const hidden = document.getElementById(hiddenId);
        const dropdown = document.getElementById(dropdownId);
        let allItems = [];
        let filteredItems = [];
        let selectedIndex = -1;

        fetch(apiUrl)
            .then(r => r.json())
            .then(list => {
                allItems = list.sort((a,b) => a.name.localeCompare(b.name));
                input.disabled = false;
            })
            .catch(e => console.warn('Failed to load data for ' + inputId, e));

        function renderList(query) {
            const q = (query || '').toLowerCase().trim();
            filteredItems = allItems.filter(item => 
                item.name.toLowerCase().includes(q) || 
                (item.name_fa && item.name_fa.includes(q))
            );
            
            dropdown.innerHTML = '';
            if (filteredItems.length === 0) {
                dropdown.innerHTML = `<div class="px-3 py-2 text-sm text-slate-500">No results found</div>`;
            } else {
                filteredItems.forEach((item, index) => {
                    const div = document.createElement('div');
                    div.className = `px-3 py-2 text-sm cursor-pointer hover:bg-indigo-50 dark:hover:bg-slate-700 ${index === selectedIndex ? 'bg-indigo-50 dark:bg-slate-700' : ''}`;
                    div.innerHTML = `<span class="font-medium text-slate-800 dark:text-slate-200">${esc(item.name)}</span> ${item.name_fa ? `<span class="text-xs text-slate-500 ml-1">(${esc(item.name_fa)})</span>` : ''}`;
                    
                    div.addEventListener('mousedown', (e) => {
                        e.preventDefault();
                        input.value = item.name;
                        hidden.value = item.id;
                        dropdown.classList.add('hidden');
                        const event = new Event('change');
                        input.dispatchEvent(event);
                    });
                    dropdown.appendChild(div);
                });
            }
        }

        input.addEventListener('focus', () => {
            dropdown.classList.remove('hidden');
            selectedIndex = -1;
            renderList(input.value);
        });

        input.addEventListener('input', (e) => {
            dropdown.classList.remove('hidden');
            selectedIndex = -1;
            hidden.value = '';
            renderList(e.target.value);
        });

        input.addEventListener('keydown', (e) => {
            if (dropdown.classList.contains('hidden')) return;
            const items = dropdown.querySelectorAll('div[class*="cursor-pointer"]');
            if (!items.length) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                selectedIndex = Math.min(selectedIndex + 1, items.length - 1);
                updateHighlight(items);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                selectedIndex = Math.max(selectedIndex - 1, 0);
                updateHighlight(items);
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (selectedIndex >= 0 && items[selectedIndex]) {
                    items[selectedIndex].dispatchEvent(new Event('mousedown'));
                }
            } else if (e.key === 'Escape') {
                dropdown.classList.add('hidden');
            }
        });

        function updateHighlight(items) {
            items.forEach((item, i) => {
                if (i === selectedIndex) {
                    item.classList.add('bg-indigo-50', 'dark:bg-slate-700');
                    item.scrollIntoView({ block: 'nearest' });
                } else {
                    item.classList.remove('bg-indigo-50', 'dark:bg-slate-700');
                }
            });
        }

        document.addEventListener('click', (e) => {
            if (!wrapper.contains(e.target)) dropdown.classList.add('hidden');
        });

        return input;
    }

    const provInput = setupSearchableSelect('provinceWrapper', 'provinceSearch', 'provinceId', 'provinceDropdown', '<?= url('locations', ['action' => 'provinces']) ?>');
    const distInput = setupSearchableSelect('districtWrapper', 'districtSearch', 'districtId', 'districtDropdown', 'data:text/javascript,[]');

    provInput.addEventListener('change', () => {
        const pid = document.getElementById('provinceId').value;
        document.getElementById('districtSearch').value = '';
        document.getElementById('districtId').value = '';
        document.getElementById('districtDropdown').innerHTML = '';
        
        if (pid) {
            fetch('<?= url('locations', ['action' => 'districts']) ?>&province_id=' + pid)
                .then(r => r.json())
                .then(list => {
                    const distSearch = document.getElementById('districtSearch');
                    const distDropdown = document.getElementById('districtDropdown');
                    distSearch.disabled = false;
                    distSearch.focus();
                    const sorted = list.sort((a,b) => a.name.localeCompare(b.name));
                    
                    function renderDist(q) {
                        const query = (q || '').toLowerCase().trim();
                        const filtered = sorted.filter(i => i.name.toLowerCase().includes(query) || (i.name_fa && i.name_fa.includes(query)));
                        distDropdown.innerHTML = '';
                        if (filtered.length === 0) {
                            distDropdown.innerHTML = `<div class="px-3 py-2 text-sm text-slate-500">No results</div>`;
                        } else {
                            filtered.forEach(item => {
                                const div = document.createElement('div');
                                div.className = 'px-3 py-2 text-sm cursor-pointer hover:bg-indigo-50 dark:hover:bg-slate-700';
                                div.innerHTML = `<span class="font-medium text-slate-800 dark:text-slate-200">${esc(item.name)}</span> ${item.name_fa ? `<span class="text-xs text-slate-500 ml-1">(${esc(item.name_fa)})</span>` : ''}`;
                                div.addEventListener('mousedown', (ev) => {
                                    ev.preventDefault();
                                    distSearch.value = item.name;
                                    document.getElementById('districtId').value = item.id;
                                    distDropdown.classList.add('hidden');
                                });
                                distDropdown.appendChild(div);
                            });
                        }
                    }
                    distSearch.onfocus = () => { distDropdown.classList.remove('hidden'); renderDist(distSearch.value); };
                    distSearch.oninput = (e) => { distDropdown.classList.remove('hidden'); renderDist(e.target.value); };
                });
        } else {
            document.getElementById('districtSearch').disabled = true;
        }
    });

    // ---- Product modal ----
    const modal = document.getElementById('productModal');
    const productList = document.getElementById('productList');
    const searchInput = document.getElementById('productSearch');

    function renderProductList(filter) {
        const q = (filter || '').toLowerCase();
        const list = PRODUCTS.filter(p => !q || p.name.toLowerCase().includes(q) || p.sku.toLowerCase().includes(q));
        productList.innerHTML = list.length ? list.map(p => `
            <button type="button" class="w-full text-left flex items-center gap-3 p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 border border-transparent hover:border-slate-200 dark:hover:border-slate-700" data-pick="${p.id}">
                <div class="w-14 h-14 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center overflow-hidden flex-shrink-0">
                    ${p.image ? `<img src="${p.image}" class="w-full h-full object-cover">` : `<span class="text-slate-400 text-xs">No img</span>`}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-medium text-sm truncate">${esc(p.name)}</div>
                    <div class="text-xs text-slate-500">${esc(p.sku)} · Stock: ${p.stock}</div>
                </div>
                <div class="text-right flex-shrink-0">
                    <div class="font-semibold text-sm">${fmt(p.price)}</div>
                </div>
            </button>
        `).join('') : '<p class="text-sm text-slate-500 text-center py-6">No products found.</p>';
    }

    document.getElementById('openProductModal').addEventListener('click', () => {
        modal.classList.remove('hidden');
        searchInput.value = '';
        renderProductList('');
        searchInput.focus();
    });
    modal.querySelectorAll('[data-close-modal]').forEach(el => el.addEventListener('click', () => modal.classList.add('hidden')));
    searchInput.addEventListener('input', () => renderProductList(searchInput.value));

    productList.addEventListener('click', e => {
        const btn = e.target.closest('[data-pick]');
        if (!btn) return;
        const prod = PRODUCTS.find(p => p.id == btn.dataset.pick);
        if (prod) { addRow(prod); modal.classList.add('hidden'); }
    });

    // ---- Rows ----
    function rowCount() { return document.querySelectorAll('.item-row').length; }
    function updateEmpty() { emptyMsg.style.display = rowCount() ? 'none' : 'block'; }

    function recalc() {
        let subtotal = 0, count = 0;
        
        document.querySelectorAll('.item-row').forEach(row => {
            const qty = Math.max(0, parseFloat(row.querySelector('.qty-input').value) || 0);
            const pr  = Math.max(0, parseFloat(row.querySelector('.price-input').value) || 0);
            const dc  = Math.max(0, parseFloat(row.querySelector('.disc-input').value) || 0);
            const lt  = (qty * pr) - dc;
            
            const lineTotalDisplays = row.querySelectorAll('.line-total-display'); 
            lineTotalDisplays.forEach(display => {
                display.textContent = fmt(lt);
            });
            
            if (qty > 0) {
                subtotal += lt; 
                count++;
            }
        });
        
        const disc = Math.max(0, parseFloat(discInput.value) || 0);
        sumSubtotal.textContent = fmt(subtotal);
        sumTotal.textContent = fmt(subtotal - disc);
        sumItems.textContent = count;
    }

    let seq = 0;
    function addRow(prod) {
        const rowId = 'row-' + (++seq);
        const pid = prod.id, pname = prod.name, psku = prod.sku, pprice = prod.price;

        const row = document.createElement('div');
        row.className = 'item-row relative border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 rounded-xl p-3 shadow-sm';
        row.id = rowId;
        
        row.innerHTML = `
            <div class="flex justify-between items-start mb-3 md:mb-0">
                <div class="md:w-1/3 md:pr-2">
                    <div class="text-sm font-medium">${esc(pname)}</div>
                    <div class="text-xs text-slate-500">${esc(psku)}</div>
                    <input type="hidden" name="product_id[]" value="${pid}">
                </div>
                <button type="button" class="text-red-500 hover:text-red-700 remove-row md:hidden text-xs font-medium">✕ Remove</button>
            </div>

            <div class="grid grid-cols-3 gap-2 md:flex md:items-center md:w-2/3 md:gap-2">
                <div class="md:flex-1">
                    <label class="block md:hidden text-[10px] font-medium text-slate-500 mb-1 uppercase">Qty</label>
                    <input type="number" name="quantity[]" min="1" step="1" value="1" required class="w-full border rounded-lg p-2 text-sm text-center qty-input bg-slate-50 dark:bg-slate-900 border-slate-200 dark:border-slate-700 focus:ring-indigo-500 focus:bg-white">
                </div>
                <div class="md:flex-1">
                    <label class="block md:hidden text-[10px] font-medium text-slate-500 mb-1 uppercase">Price</label>
                    <input type="number" name="unit_price[]" step="0.01" value="${pprice}" class="w-full border rounded-lg p-2 text-sm text-right price-input bg-slate-50 dark:bg-slate-900 border-slate-200 dark:border-slate-700 focus:ring-indigo-500 focus:bg-white">
                </div>
                <div class="md:flex-1">
                    <label class="block md:hidden text-[10px] font-medium text-slate-500 mb-1 uppercase">Disc.</label>
                    <input type="number" name="discount_amount[]" step="0.01" value="0" class="w-full border rounded-lg p-2 text-sm text-right disc-input bg-slate-50 dark:bg-slate-900 border-slate-200 dark:border-slate-700 focus:ring-indigo-500 focus:bg-white">
                </div>
                
                <!-- Desktop Line Total -->
                <div class="md:w-24 text-right hidden md:block pt-2 text-sm font-medium line-total-display text-indigo-600 dark:text-indigo-400">0.00 AFN</div>
                
                <button type="button" class="text-red-500 hover:text-red-700 remove-row hidden md:block px-2">✕</button>
            </div>

            <!-- Mobile Line Total -->
            <div class="flex justify-between text-sm pt-2 mt-2 border-t border-slate-100 dark:border-slate-700 md:hidden">
                <span class="text-slate-500">Line total</span>
                <span class="font-semibold line-total-display text-indigo-600 dark:text-indigo-400">0.00 AFN</span>
            </div>
        `;

        itemsContainer.appendChild(row);

        row.querySelectorAll('.qty-input, .price-input, .disc-input').forEach(i => {
            i.addEventListener('input', recalc);
            i.addEventListener('blur', function() {
                let val = parseFloat(this.value) || 0;
                if (val < 0) val = 0;
                this.value = val; 
                recalc();
            });
        });

        row.querySelectorAll('.remove-row').forEach(btn => {
            btn.addEventListener('click', () => {
                row.remove();
                recalc(); updateEmpty();
            });
        });

        recalc(); updateEmpty();
    }

    discInput.addEventListener('input', recalc);
    updateEmpty();
})();
</script>
