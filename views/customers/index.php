<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header & Search -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-slate-800 dark:text-white">Customers</h1>
            <p class="text-xs text-slate-500 mt-0.5">Manage your customer directory and orders.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="relative w-full sm:w-72">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" id="searchInput" placeholder="Search by name, phone, city..." class="w-full pl-9 pr-3 py-2.5 border border-slate-300 dark:border-slate-700 rounded-xl text-sm bg-white dark:bg-slate-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm transition-colors">
            </div>
            <a href="<?= url('customers', ['action' => 'create']) ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl px-5 py-2.5 text-sm font-medium shadow-sm transition-colors whitespace-nowrap">+ New</a>
        </div>
    </div>

    <!-- Main Container -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
        
        <!-- Desktop Table (Hidden on Mobile) -->
        <div class="hidden md:block">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-700 text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400 font-semibold">
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Contact Info</th>
                        <th class="px-6 py-4">Location</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="customerTableBody" class="divide-y divide-slate-100 dark:divide-slate-800">
                    <?php foreach ($customers as $c): ?>
                        <tr class="customer-row hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors group" 
                            data-search="<?= strtolower(e($c['full_name'] . ' ' . $c['phone'] . ' ' . ($c['whatsapp'] ?? '') . ' ' . ($c['address'] ?? '') . ' ' . ($c['province_name'] ?? ''))) ?>">
                            
                            <!-- Customer Name & Avatar -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm shadow-sm flex-shrink-0">
                                        <?= strtoupper(substr($c['full_name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-sm text-slate-900 dark:text-white"><?= e($c['full_name']) ?></div>
                                        <div class="text-xs text-slate-500 mt-0.5">Joined <?= date('M Y', strtotime($c['created_at'])) ?></div>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Contact -->
                            <td class="px-6 py-4">
                                <div class="text-sm text-slate-700 dark:text-slate-300 font-medium"><?= e($c['phone']) ?></div>
                                <?php if (!empty($c['whatsapp'])): ?>
                                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $c['whatsapp']) ?>" target="_blank" class="inline-flex items-center gap-1.5 text-[11px] font-medium text-emerald-600 hover:text-emerald-700 bg-emerald-50 dark:bg-emerald-900/20 px-2 py-0.5 rounded-md mt-1.5 transition-colors">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                        WhatsApp
                                    </a>
                                <?php endif; ?>
                            </td>
                            
                            <!-- Location -->
                            <td class="px-6 py-4">
                                <?php if (!empty($c['province_name'])): ?>
                                    <div class="text-sm text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <?= e($c['district_name'] ?? '') ?>, <?= e($c['province_name']) ?>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($c['address'])): ?>
                                    <div class="text-xs text-slate-500 mt-1 truncate max-w-[200px]"><?= e($c['address']) ?></div>
                                <?php endif; ?>
                            </td>
                            
                            <!-- Actions -->
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="<?= url('customers', ['action' => 'show', 'id' => $c['id']]) ?>" class="inline-flex items-center text-xs font-medium text-indigo-600 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-900/30 dark:hover:bg-indigo-900/50 px-3 py-1.5 rounded-lg transition-colors">View</a>
                                <a href="<?= url('customers', ['action' => 'edit', 'id' => $c['id']]) ?>" class="inline-flex items-center text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 px-3 py-1.5 rounded-lg transition-colors">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile List (Hidden on Desktop) -->
        <div class="md:hidden divide-y divide-slate-100 dark:divide-slate-800">
            <?php foreach ($customers as $c): ?>
                <div class="customer-row p-4 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors"
                     data-search="<?= strtolower(e($c['full_name'] . ' ' . $c['phone'] . ' ' . ($c['whatsapp'] ?? '') . ' ' . ($c['address'] ?? '') . ' ' . ($c['province_name'] ?? ''))) ?>">
                    <div class="flex justify-between items-start">
                        <div class="flex gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                <?= strtoupper(substr($c['full_name'], 0, 1)) ?>
                            </div>
                            <div>
                                <div class="font-semibold text-slate-900 dark:text-white text-sm"><?= e($c['full_name']) ?></div>
                                <div class="text-xs text-slate-600 dark:text-slate-400 mt-0.5"><?= e($c['phone']) ?></div>
                                <?php if (!empty($c['province_name'])): ?>
                                    <div class="text-xs text-slate-500 mt-1 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <?= e($c['district_name'] ?? '') ?>, <?= e($c['province_name']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2 items-end">
                            <a href="<?= url('customers', ['action' => 'show', 'id' => $c['id']]) ?>" class="text-[10px] font-medium text-indigo-600 bg-indigo-50 dark:bg-indigo-900/30 px-2.5 py-1 rounded-md">View</a>
                            <a href="<?= url('customers', ['action' => 'edit', 'id' => $c['id']]) ?>" class="text-[10px] font-medium text-slate-600 bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-md">Edit</a>
                        </div>
                    </div>
                    <?php if (!empty($c['whatsapp'])): ?>
                        <div class="mt-3">
                            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $c['whatsapp']) ?>" target="_blank" class="inline-flex items-center gap-1.5 text-xs text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20 px-3 py-1.5 rounded-lg font-medium">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                Message on WhatsApp
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- No Results State -->
        <div id="noResults" class="hidden p-12 text-center">
            <div class="w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
            <h3 class="text-base font-medium text-slate-900 dark:text-white">No customers found</h3>
            <p class="text-sm text-slate-500 mt-1">Try adjusting your search terms.</p>
        </div>
    </div>

    <!-- Pagination Controls -->
    <div id="pagination" class="flex flex-col sm:flex-row justify-between items-center gap-4 py-2">
        <div class="text-sm text-slate-500 order-2 sm:order-1" id="paginationInfo"></div>
        <div class="flex gap-1 order-1 sm:order-2" id="paginationButtons">
            <!-- Buttons injected by JS -->
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchInput');
    const rows = document.querySelectorAll('.customer-row');
    const noResults = document.getElementById('noResults');
    const paginationInfo = document.getElementById('paginationInfo');
    const paginationButtons = document.getElementById('paginationButtons');
    
    const itemsPerPage = 20; // Increased to 20 as requested
    let currentPage = 1;
    let filteredRows = Array.from(rows);

    function updateView() {
        // 1. Hide all rows and no results
        rows.forEach(r => r.style.display = 'none');
        noResults.classList.add('hidden');

        // 2. Get only the rows for the current page
        const totalPages = Math.ceil(filteredRows.length / itemsPerPage);
        const start = (currentPage - 1) * itemsPerPage;
        const end = start + itemsPerPage;
        
        const rowsToShow = filteredRows.slice(start, end);

        // 3. Show the correct rows
        if (rowsToShow.length === 0) {
            noResults.classList.remove('hidden');
            paginationInfo.textContent = 'No entries found';
        } else {
            rowsToShow.forEach(r => {
                // Preserve display type based on element (table-row vs block)
                if (r.tagName === 'TR') {
                    r.style.display = 'table-row';
                } else {
                    r.style.display = 'block';
                }
            });
            paginationInfo.textContent = `Showing ${start + 1} to ${Math.min(end, filteredRows.length)} of ${filteredRows.length} entries`;
        }

        // 4. Render pagination buttons
        renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
        paginationButtons.innerHTML = '';
        if (totalPages <= 1) return;

        // Prev Button
        const prevBtn = document.createElement('button');
        prevBtn.innerHTML = '<span class="hidden sm:inline">&laquo; Prev</span><span class="sm:hidden">&lsaquo;</span>';
        prevBtn.className = `px-3 py-1.5 text-sm rounded-lg border border-slate-200 dark:border-slate-700 transition-colors ${currentPage === 1 ? 'text-slate-300 dark:text-slate-600 cursor-not-allowed bg-slate-50 dark:bg-slate-800/50' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700'}`;
        if (currentPage > 1) prevBtn.onclick = () => { currentPage--; updateView(); };
        paginationButtons.appendChild(prevBtn);

        // Page Numbers
        for (let i = 1; i <= totalPages; i++) {
            // Only show current, first, last, and neighbors
            if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
                const btn = document.createElement('button');
                btn.textContent = i;
                btn.className = `px-3.5 py-1.5 text-sm rounded-lg border transition-colors ${currentPage === i ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm' : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700'}`;
                btn.onclick = () => { currentPage = i; updateView(); };
                paginationButtons.appendChild(btn);
            } else if (i === currentPage - 2 || i === currentPage + 2) {
                const dots = document.createElement('span');
                dots.textContent = '...';
                dots.className = 'px-2 py-1.5 text-slate-400';
                paginationButtons.appendChild(dots);
            }
        }

        // Next Button
        const nextBtn = document.createElement('button');
        nextBtn.innerHTML = '<span class="hidden sm:inline">Next &raquo;</span><span class="sm:hidden">&rsaquo;</span>';
        nextBtn.className = `px-3 py-1.5 text-sm rounded-lg border border-slate-200 dark:border-slate-700 transition-colors ${currentPage === totalPages ? 'text-slate-300 dark:text-slate-600 cursor-not-allowed bg-slate-50 dark:bg-slate-800/50' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700'}`;
        if (currentPage < totalPages) nextBtn.onclick = () => { currentPage++; updateView(); };
        paginationButtons.appendChild(nextBtn);
    }

    // Search functionality
    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        
        filteredRows = Array.from(rows).filter(row => {
            const searchData = row.getAttribute('data-search');
            return searchData.includes(query);
        });

        currentPage = 1; // Reset to page 1 on new search
        updateView();
    });

    // Initialize on load
    updateView();
});
</script>
