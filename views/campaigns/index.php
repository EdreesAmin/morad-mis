<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-slate-800 dark:text-white">Campaigns</h1>
            <p class="text-xs text-slate-500 mt-0.5">Manage your sponsorship and marketing campaigns.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="relative w-full sm:w-64">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" id="searchInput" placeholder="Search campaigns..." class="w-full pl-9 pr-3 py-2.5 border border-slate-300 dark:border-slate-700 rounded-xl text-sm bg-white dark:bg-slate-900 focus:ring-2 focus:ring-indigo-500">
            </div>
            <a href="<?= url('campaigns', ['action' => 'create']) ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl px-5 py-2.5 text-sm font-medium shadow-sm whitespace-nowrap">+ New Campaign</a>
        </div>
    </div>

    <!-- Cards Grid -->
    <div id="campaignsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($campaigns as $c): ?>
            <?php 
            $statusColors = [
                'planned'   => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300',
                'active'    => 'bg-emerald-100 text-emerald-800 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-400',
                'paused'    => 'bg-amber-100 text-amber-800 border-amber-200 dark:bg-amber-900/30 dark:text-amber-400',
                'completed' => 'bg-blue-100 text-blue-800 border-blue-200 dark:bg-blue-900/30 dark:text-blue-400',
                'cancelled' => 'bg-red-100 text-red-800 border-red-200 dark:bg-red-900/30 dark:text-red-400',
            ];
            $badgeClass = $statusColors[$c['status']] ?? $statusColors['planned'];
            
            $fbUrl = $c['fb_page_url'] ?? $c['page_url'] ?? null;
            $fbName = $c['fb_page_name'] ?? $c['page_name'] ?? null;
            ?>
            
            <div class="campaign-card bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 flex flex-col hover:shadow-md transition-shadow" 
                 data-search="<?= strtolower(e($c['campaign_name'] . ' ' . ($c['employee_name'] ?? '') . ' ' . $c['status'])) ?>">
                
                <!-- Header -->
                <div class="p-4 border-b border-slate-100 dark:border-slate-800 flex justify-between items-start">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <!-- Facebook Icon -->
                            <?php if ($fbUrl): ?>
                                <a href="<?= e($fbUrl) ?>" target="_blank" class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-600 hover:bg-blue-700 text-white flex items-center justify-center transition-colors" title="Open Facebook page">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                </a>
                            <?php else: ?>
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-slate-200 dark:bg-slate-700 text-slate-400 flex items-center justify-center" title="No Facebook page linked">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                </div>
                            <?php endif; ?>
                            <div class="min-w-0">
                                <h3 class="font-bold text-sm text-slate-900 dark:text-white truncate"><?= e($c['campaign_name']) ?></h3>
                                <?php if ($fbName): ?>
                                    <p class="text-xs text-slate-500 truncate"><?= e($fbName) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border ml-2 flex-shrink-0 <?= $badgeClass ?>">
                        <?= e($c['status']) ?>
                    </span>
                </div>

                <!-- Body -->
                <div class="p-4 space-y-3 flex-1">
                    <?php if (!empty($c['employee_name'])): ?>
                        <div class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400">
                            <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span class="truncate"><?= e($c['employee_name']) ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($c['wa_account_name'])): ?>
                        <div class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400">
                            <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            <span class="truncate"><?= e($c['wa_account_name']) ?> <?= !empty($c['wa_number']) ? '(' . e($c['wa_number']) . ')' : '' ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400">
                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="truncate">
                            <?= e(date('M d, Y', strtotime($c['campaign_start'] ?? 'now'))) ?>
                            <?php if (!empty($c['campaign_end'])): ?>
                                — <?= e(date('M d, Y', strtotime($c['campaign_end']))) ?>
                            <?php endif; ?>
                        </span>
                    </div>
                </div>

                <!-- Footer -->
                <div class="p-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50 rounded-b-2xl flex justify-between items-center">
                    <div>
                        <div class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold">Budget</div>
                        <div class="text-sm font-bold text-indigo-600 dark:text-indigo-400"><?= money($c['budget']) ?> <?= e($c['currency_code']) ?></div>
                    </div>
                    <div class="flex gap-2">
                        <a href="<?= url('campaigns', ['action' => 'edit', 'id' => $c['id']]) ?>" class="text-xs font-medium text-slate-600 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 px-3 py-1.5 rounded-lg hover:bg-slate-50">Edit</a>
                        <a href="<?= url('campaigns', ['action' => 'show', 'id' => $c['id']]) ?>" class="text-xs font-medium text-white bg-slate-800 hover:bg-slate-900 px-3 py-1.5 rounded-lg">View</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- No Results -->
    <div id="noResults" class="hidden bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-12 text-center">
        <h3 class="text-base font-medium text-slate-900 dark:text-white">No campaigns found</h3>
        <p class="text-sm text-slate-500 mt-1">Try adjusting your search.</p>
    </div>

    <!-- Pagination -->
    <div id="pagination" class="flex flex-col sm:flex-row justify-between items-center gap-4 py-2">
        <div class="text-sm text-slate-500" id="paginationInfo"></div>
        <div class="flex gap-1" id="paginationButtons"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchInput');
    const cards = document.querySelectorAll('.campaign-card');
    const noResults = document.getElementById('noResults');
    const paginationInfo = document.getElementById('paginationInfo');
    const paginationButtons = document.getElementById('paginationButtons');
    
    const itemsPerPage = 12;
    let currentPage = 1;
    let filteredCards = Array.from(cards);

    function updateView() {
        cards.forEach(c => c.style.display = 'none');
        noResults.classList.add('hidden');

        const totalPages = Math.ceil(filteredCards.length / itemsPerPage);
        const start = (currentPage - 1) * itemsPerPage;
        const end = start + itemsPerPage;
        const visibleCards = filteredCards.slice(start, end);

        if (visibleCards.length === 0) {
            noResults.classList.remove('hidden');
            paginationInfo.textContent = 'No campaigns found';
            paginationButtons.innerHTML = '';
            return;
        }

        visibleCards.forEach(c => c.style.display = 'flex');
        paginationInfo.textContent = `Showing ${start + 1} to ${Math.min(end, filteredCards.length)} of ${filteredCards.length} campaigns`;
        renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
        paginationButtons.innerHTML = '';
        if (totalPages <= 1) return;

        const prevBtn = document.createElement('button');
        prevBtn.innerHTML = '&laquo;';
        prevBtn.className = `px-3 py-1.5 text-sm rounded-lg border border-slate-200 dark:border-slate-700 ${currentPage === 1 ? 'text-slate-300 cursor-not-allowed' : 'bg-white dark:bg-slate-800 hover:bg-slate-50'}`;
        if (currentPage > 1) prevBtn.onclick = () => { currentPage--; updateView(); };
        paginationButtons.appendChild(prevBtn);

        for (let i = 1; i <= totalPages; i++) {
            const btn = document.createElement('button');
            btn.textContent = i;
            btn.className = `px-3 py-1.5 text-sm rounded-lg border ${currentPage === i ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 hover:bg-slate-50'}`;
            btn.onclick = () => { currentPage = i; updateView(); };
            paginationButtons.appendChild(btn);
        }

        const nextBtn = document.createElement('button');
        nextBtn.innerHTML = '&raquo;';
        nextBtn.className = `px-3 py-1.5 text-sm rounded-lg border border-slate-200 dark:border-slate-700 ${currentPage === totalPages ? 'text-slate-300 cursor-not-allowed' : 'bg-white dark:bg-slate-800 hover:bg-slate-50'}`;
        if (currentPage < totalPages) nextBtn.onclick = () => { currentPage++; updateView(); };
        paginationButtons.appendChild(nextBtn);
    }

    searchInput.addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        filteredCards = Array.from(cards).filter(card => 
            card.getAttribute('data-search').includes(q)
        );
        currentPage = 1;
        updateView();
    });

    updateView();
});
</script>
