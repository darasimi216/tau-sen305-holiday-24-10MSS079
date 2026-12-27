// Campus Folio interactive behaviors (plain JS, no heavy frameworks)

document.addEventListener('DOMContentLoaded', () => {
    // 1. Toast helper
    const toast = document.getElementById('folio-toast');
    let toastTimer = null;

    function showToast(message) {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toast.classList.remove('is-visible');
        }, 2800);
    }

    // Auto-dismiss flash status banner
    const flashBanner = document.querySelector('[data-flash-dismiss]');
    if (flashBanner) {
        flashBanner.addEventListener('click', () => {
            const box = flashBanner.closest('[data-flash-box]');
            if (box) box.remove();
        });
    }

    // 2. Slide-over search & category drawer
    const drawer = document.getElementById('search-drawer');
    const openTriggers = document.querySelectorAll('[data-open-search]');
    const closeTriggers = document.querySelectorAll('[data-close-search]');
    const searchInput = document.getElementById('drawer-search-input');

    function openDrawer() {
        if (!drawer) return;
        drawer.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        if (searchInput) {
            setTimeout(() => searchInput.focus(), 60);
        }
    }

    function closeDrawer() {
        if (!drawer) return;
        drawer.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    openTriggers.forEach((btn) => btn.addEventListener('click', openDrawer));
    closeTriggers.forEach((btn) => btn.addEventListener('click', closeDrawer));

    if (drawer) {
        drawer.addEventListener('click', (event) => {
            if (event.target === drawer) closeDrawer();
        });
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && drawer?.classList.contains('is-open')) {
            closeDrawer();
        }
        if (event.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) {
            event.preventDefault();
            openDrawer();
        }
    });

    // 3. Reading progress bar on article pages
    const progressBar = document.getElementById('reading-progress');
    const articleBody = document.getElementById('article-body');

    if (progressBar && articleBody) {
        const updateProgress = () => {
            const rect = articleBody.getBoundingClientRect();
            const total = Math.max(1, articleBody.offsetHeight - window.innerHeight * 0.55);
            const passed = Math.min(total, Math.max(0, -rect.top + 120));
            progressBar.style.transform = `scaleX(${passed / total})`;
        };
        window.addEventListener('scroll', updateProgress, { passive: true });
        updateProgress();
    }

    // 4. Reader text size controls (A- / A / A+)
    const sizeButtons = document.querySelectorAll('[data-prose-size]');
    const proseEl = document.getElementById('article-prose');
    if (proseEl && sizeButtons.length > 0) {
        const saved = localStorage.getItem('folio_prose_size') || 'md';
        proseEl.dataset.size = saved;

        const syncButtons = (active) => {
            sizeButtons.forEach((btn) => {
                const match = btn.dataset.proseSize === active;
                btn.setAttribute('aria-pressed', match ? 'true' : 'false');
                btn.classList.toggle('bg-[#18362B]', match);
                btn.classList.toggle('text-[#FAF7F2]', match);
            });
        };
        syncButtons(saved);

        sizeButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const next = btn.dataset.proseSize;
                proseEl.dataset.size = next;
                localStorage.setItem('folio_prose_size', next);
                syncButtons(next);
            });
        });
    }

    // 5. Copy article link button
    document.querySelectorAll('[data-copy-url]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const url = btn.dataset.copyUrl || window.location.href;
            try {
                await navigator.clipboard.writeText(url);
                showToast('Article link copied to clipboard.');
            } catch {
                showToast('Copy failed. Use the browser address bar.');
            }
        });
    });

    // 6. Inline two-step delete confirmation (replaces jarring browser confirm)
    document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
        const btn = form.querySelector('button[type="submit"]');
        if (!btn) return;
        let armed = false;
        let resetTimer = null;
        const originalLabel = btn.textContent.trim();

        form.addEventListener('submit', (event) => {
            if (!armed) {
                event.preventDefault();
                armed = true;
                btn.textContent = 'Confirm delete?';
                btn.classList.add('bg-[#B42318]', 'text-white', 'border-[#B42318]');
                resetTimer = setTimeout(() => {
                    armed = false;
                    btn.textContent = originalLabel;
                    btn.classList.remove('bg-[#B42318]', 'text-white', 'border-[#B42318]');
                }, 3500);
            } else {
                clearTimeout(resetTimer);
            }
        });
    });

    // 7. Editor live word count, reading time & image preview
    const bodyField = document.getElementById('post-body-input');
    const wordCounter = document.getElementById('editor-word-count');
    if (bodyField && wordCounter) {
        const updateCounts = () => {
            const text = bodyField.value.trim();
            const words = text === '' ? 0 : text.split(/\s+/).length;
            const mins = Math.max(1, Math.ceil(words / 200));
            wordCounter.textContent = `${words} words · ${mins} min read`;
        };
        bodyField.addEventListener('input', updateCounts);
        updateCounts();
    }

    const imageInput = document.getElementById('featured-image-input');
    const imagePreviewWrap = document.getElementById('image-preview-wrap');
    const imagePreviewImg = document.getElementById('image-preview-img');
    if (imageInput && imagePreviewWrap && imagePreviewImg) {
        imageInput.addEventListener('change', () => {
            const file = imageInput.files?.[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                imagePreviewImg.src = e.target.result;
                imagePreviewWrap.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    }
});
