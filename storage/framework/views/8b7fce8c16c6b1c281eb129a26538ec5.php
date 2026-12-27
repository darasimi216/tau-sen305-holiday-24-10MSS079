<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Campus Folio'); ?> | Campus Folio</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-[#FAF7F2] text-[#201E1B] antialiased">
    <?php echo $__env->yieldContent('progress_bar'); ?>

    <header class="border-b border-[#DDD4C6] bg-[#FAF7F2]/95 sticky top-0 z-40 backdrop-blur-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            
            <div class="flex items-center justify-between h-16 sm:h-20 gap-4">
                <div class="hidden md:flex items-center gap-2 font-mono text-xs text-[#5F584D] tabular-nums">
                    <span><?php echo e(now()->format('D, d M Y')); ?></span>
                    <span class="text-[#C4572F]">/</span>
                    <span>TAU SEN 305</span>
                </div>

                <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2 shrink-0 group">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7 text-[#18362B] shrink-0" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                        <rect x="2" y="4" width="11" height="20" rx="2" stroke="currentColor" stroke-width="1.8"/>
                        <rect x="15" y="4" width="11" height="20" rx="2" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M5.5 9.5H9.5M5.5 13.5H9.5M18.5 9.5H22.5M18.5 13.5H22.5" stroke="#C4572F" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    <span class="font-editorial text-xl sm:text-[1.7rem] font-bold text-[#18362B] tracking-tight whitespace-nowrap">
                        Campus Folio
                    </span>
                </a>

                <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
                    <button
                        type="button"
                        data-open-search
                        class="folio-btn inline-flex items-center gap-2 px-2.5 sm:px-3 py-1.5 sm:py-2 text-sm font-medium text-[#201E1B] bg-[#F1EAE0] hover:bg-[#E7DDD0] rounded-lg border border-[#DDD4C6]"
                        aria-label="Open search and topics"
                    >
                        <svg class="w-4 h-4 text-[#5F584D]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="9" cy="9" r="5.5"/>
                            <path d="M13.2 13.2L17 17" stroke-linecap="round"/>
                        </svg>
                        <span class="hidden sm:inline">Search</span>
                        <kbd class="hidden lg:inline font-mono text-[11px] px-1.5 py-0.5 rounded bg-[#FAF7F2] text-[#5F584D] border border-[#DDD4C6]">/</kbd>
                    </button>

                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('posts.create')); ?>" class="folio-btn hidden sm:inline-flex items-center px-3.5 py-2 text-sm font-semibold rounded-lg bg-[#18362B] text-[#FAF7F2] hover:bg-[#11271F] whitespace-nowrap">
                            Write
                        </a>
                        <a href="<?php echo e(route('dashboard')); ?>" class="folio-btn inline-flex items-center px-2.5 sm:px-3 py-1.5 sm:py-2 text-sm font-medium text-[#18362B] hover:bg-[#F1EAE0] rounded-lg whitespace-nowrap">
                            Desk
                        </a>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="folio-btn px-2 py-1.5 sm:py-2 text-sm text-[#5F584D] hover:text-[#201E1B] rounded-lg whitespace-nowrap">
                                Sign out
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="folio-btn px-2.5 sm:px-3 py-1.5 sm:py-2 text-sm font-medium text-[#18362B] hover:bg-[#F1EAE0] rounded-lg whitespace-nowrap">
                            Sign in
                        </a>
                        <a href="<?php echo e(route('register')); ?>" class="folio-btn inline-flex items-center px-3 sm:px-3.5 py-1.5 sm:py-2 text-sm font-semibold rounded-lg bg-[#18362B] text-[#FAF7F2] hover:bg-[#11271F] whitespace-nowrap">
                            Join
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            
            <nav aria-label="Categories" class="flex items-center gap-1 overflow-x-auto border-t border-[#DDD4C6]/80 py-2 -mx-1 px-1">
                <?php
                    $currentCat = request('category');
                ?>
                <a
                    href="<?php echo e(route('home')); ?>"
                    class="shrink-0 px-3 py-1.5 text-sm font-medium rounded-md transition-colors <?php echo e(!$currentCat && request()->routeIs('home') ? 'bg-[#18362B] text-[#FAF7F2]' : 'text-[#5F584D] hover:text-[#201E1B] hover:bg-[#F1EAE0]'); ?>"
                >
                    All Issues
                </a>
                <?php $__currentLoopData = $navCategories ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a
                        href="<?php echo e(route('home', ['category' => $cat->slug])); ?>"
                        class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium rounded-md transition-colors <?php echo e($currentCat === $cat->slug ? 'bg-[#18362B] text-[#FAF7F2]' : 'text-[#5F584D] hover:text-[#201E1B] hover:bg-[#F1EAE0]'); ?>"
                    >
                        <span><?php echo e($cat->name); ?></span>
                        <span class="font-mono text-[11px] tabular-nums opacity-75"><?php echo e($cat->posts_count); ?></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
        </div>
    </header>

    
    <?php if(session('status')): ?>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-5" data-flash-box>
            <div class="flex items-center justify-between gap-4 px-4 py-3 rounded-lg bg-[#18362B] text-[#FAF7F2] text-sm">
                <span><?php echo e(session('status')); ?></span>
                <button type="button" data-flash-dismiss class="text-[#FAF7F2]/80 hover:text-white font-mono text-xs px-2 py-0.5 rounded">
                    Close
                </button>
            </div>
        </div>
    <?php endif; ?>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12 min-h-[70vh]">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="border-t border-[#DDD4C6] mt-16 bg-[#F4EFE6]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div>
                <p class="font-editorial text-lg font-bold text-[#18362B]">Campus Folio</p>
                <p class="text-sm text-[#5F584D] mt-1">
                    Built by Ojo Oluwadarasimi Solomon (<span class="font-mono">24/10MSS079</span>), 300 Level Software Engineering.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-4 text-xs font-mono text-[#5F584D]">
                <a href="<?php echo e(url('/api/v1/posts')); ?>" class="hover:text-[#18362B] underline underline-offset-4">GET /api/v1/posts</a>
                <a href="<?php echo e(url('/api/v1/categories')); ?>" class="hover:text-[#18362B] underline underline-offset-4">GET /api/v1/categories</a>
                <span>JWT Auth: /api/v1/auth/login</span>
            </div>
        </div>
    </footer>

    
    <div id="search-drawer" class="drawer-backdrop fixed inset-0 z-50 bg-[#18362B]/40 backdrop-blur-[2px] flex justify-end" aria-hidden="true">
        <div class="drawer-panel w-full max-w-md bg-[#FAF7F2] h-full border-l border-[#DDD4C6] p-6 sm:p-8 flex flex-col justify-between overflow-y-auto">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-[#DDD4C6]">
                    <h2 class="font-editorial text-xl font-bold text-[#18362B]">Search Campus Folio</h2>
                    <button type="button" data-close-search class="folio-btn px-2.5 py-1.5 text-xs font-mono text-[#5F584D] hover:text-[#201E1B] rounded-md border border-[#DDD4C6]">
                        ESC
                    </button>
                </div>

                <form method="GET" action="<?php echo e(route('home')); ?>" class="mt-6 space-y-4">
                    <div>
                        <label for="drawer-search-input" class="block text-sm font-medium text-[#201E1B] mb-2">
                            Find articles by title or keyword
                        </label>
                        <input
                            id="drawer-search-input"
                            type="search"
                            name="search"
                            value="<?php echo e(request('search')); ?>"
                            placeholder="Try Eloquent, JWT, Typography..."
                            class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#CFC5B4] text-[#201E1B] placeholder:text-[#7D7569] text-sm"
                        >
                    </div>

                    <?php if(request('category')): ?>
                        <input type="hidden" name="category" value="<?php echo e(request('category')); ?>">
                    <?php endif; ?>

                    <div class="flex items-center gap-2">
                        <button type="submit" class="folio-btn flex-1 px-4 py-2.5 rounded-lg bg-[#18362B] text-[#FAF7F2] text-sm font-semibold hover:bg-[#11271F]">
                            Search articles
                        </button>
                        <?php if(request('search') || request('category')): ?>
                            <a href="<?php echo e(route('home')); ?>" class="folio-btn px-3.5 py-2.5 rounded-lg border border-[#DDD4C6] text-sm text-[#5F584D] hover:text-[#201E1B]">
                                Reset
                            </a>
                        <?php endif; ?>
                    </div>
                </form>

                <div class="mt-8 pt-6 border-t border-[#DDD4C6]">
                    <h3 class="text-sm font-semibold text-[#18362B] mb-3">Browse by section</h3>
                    <div class="space-y-1.5">
                        <?php $__currentLoopData = $navCategories ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a
                                href="<?php echo e(route('home', ['category' => $cat->slug])); ?>"
                                class="flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-[#F1EAE0] transition-colors"
                            >
                                <div>
                                    <p class="text-sm font-medium text-[#201E1B]"><?php echo e($cat->name); ?></p>
                                    <?php if($cat->description): ?>
                                        <p class="text-xs text-[#5F584D] mt-0.5 line-clamp-1"><?php echo e($cat->description); ?></p>
                                    <?php endif; ?>
                                </div>
                                <span class="font-mono text-xs text-[#C4572F] tabular-nums ml-3"><?php echo e($cat->posts_count); ?></span>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>

            <p class="text-xs font-mono text-[#5F584D] pt-6 border-t border-[#DDD4C6]">
                Press / anytime to open search
            </p>
        </div>
    </div>

    
    <div id="folio-toast" role="status" aria-live="polite" class="folio-toast fixed bottom-6 right-6 z-50 px-4 py-3 rounded-lg bg-[#18362B] text-[#FAF7F2] text-sm font-medium shadow-lg"></div>
</body>
</html>
<?php /**PATH /home/ad/Documents/Flutter_Dev/Holiday assignment/Dara/tau-sen305-holiday-24-10mss079/resources/views/layouts/app.blade.php ENDPATH**/ ?>