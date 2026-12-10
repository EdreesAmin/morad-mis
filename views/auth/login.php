<div class="glass rounded-3xl shadow-2xl shadow-slate-900/10 dark:shadow-black/40 w-full max-w-sm p-6 sm:p-8 animate-[fadeIn_0.3s_ease-out]">

    <!-- Brand header -->
    <div class="flex flex-col items-center text-center mb-7">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 via-indigo-600 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/40 mb-3">
            <span class="text-white font-bold text-2xl">M</span>
        </div>
        <h1 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">
            <?= e(APP_NAME) ?>
        </h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Sign in to continue</p>
    </div>

    <!-- Error message -->
    <?php if (!empty($error)): ?>
        <div class="mb-4 flex items-start gap-2 rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-900 p-3 text-sm text-red-800 dark:text-red-200">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <span><?= e($error) ?></span>
        </div>
    <?php endif; ?>

    <!-- Form -->
    <form method="post" action="<?= url('login', ['action' => 'authenticate']) ?>" class="space-y-4">
        <?= csrf_field() ?>

        <!-- Username -->
        <div>
            <label for="login-username" class="block text-sm font-medium mb-1.5 text-slate-700 dark:text-slate-300">
                Username
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <input id="login-username" name="username" required autofocus autocomplete="username"
                       class="w-full pl-10 pr-3 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-400 dark:focus:border-indigo-500 transition-colors text-sm"
                       placeholder="Enter your username">
            </div>
        </div>

        <!-- Password -->
        <div>
            <label for="login-password" class="block text-sm font-medium mb-1.5 text-slate-700 dark:text-slate-300">
                Password
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <input id="login-password" name="password" type="password" required autocomplete="current-password"
                       class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-400 dark:focus:border-indigo-500 transition-colors text-sm"
                       placeholder="Enter your password">
                <button type="button" id="togglePassword"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 dark:text-slate-500 dark:hover:text-slate-300"
                        aria-label="Toggle password visibility">
                    <svg id="eyeOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg id="eyeClosed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Remember me -->
        <label class="flex items-center gap-2 cursor-pointer select-none">
            <input type="checkbox" name="remember_me" value="1"
                   class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-indigo-600 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-indigo-500/50 focus:ring-offset-0">
            <span class="text-sm text-slate-600 dark:text-slate-400">Remember me for 30 days</span>
        </label>

        <!-- Submit -->
        <button type="submit"
                class="w-full bg-slate-900 hover:bg-slate-800 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white rounded-xl py-2.5 font-medium text-sm shadow-lg shadow-slate-900/10 dark:shadow-indigo-500/30 active:scale-[0.98] transition-all">
            Sign in
        </button>
    </form>

    <!-- Footer link -->
    <div class="text-xs text-slate-500 dark:text-slate-400 text-center mt-5">
        <a href="<?= url('forgot') ?>" class="hover:text-slate-700 dark:hover:text-slate-200 hover:underline transition-colors">
            Forgot your password?
        </a>
    </div>
</div>

<script>
// Show/hide password
document.getElementById('togglePassword')?.addEventListener('click', () => {
    const input = document.getElementById('login-password');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');
    if (input.type === 'password') {
        input.type = 'text';
        eyeOpen.classList.add('hidden');
        eyeClosed.classList.remove('hidden');
    } else {
        input.type = 'password';
        eyeOpen.classList.remove('hidden');
        eyeClosed.classList.add('hidden');
    }
});
</script>
