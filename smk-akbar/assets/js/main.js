document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.getElementById('navbar');
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');
    const backToTop = document.getElementById('backToTop');

    // Sticky navbar shadow & back-to-top visibility
    window.addEventListener('scroll', () => {
        if (navbar) {
            navbar.classList.toggle('scrolled', window.scrollY > 20);
        }
        if (backToTop) {
            backToTop.classList.toggle('visible', window.scrollY > 320);
        }
    });

    if (backToTop) {
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Mobile drawer toggle
    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            const isOpen = navLinks.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', String(isOpen));
            navToggle.innerHTML = isOpen
                ? '<i class="fa-solid fa-xmark"></i>'
                : '<i class="fa-solid fa-bars"></i>';
        });
    }

    // Animated statistics counters
    const counters = document.querySelectorAll('[data-count]');
    if (counters.length > 0 && 'IntersectionObserver' in window) {
        const countObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.dataset.count || '0', 10);
                const suffix = el.dataset.suffix || '';
                const duration = 1200;
                const startTime = performance.now();

                const tick = (now) => {
                    const progress = Math.min((now - startTime) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = Math.floor(eased * target).toLocaleString('id-ID') + suffix;
                    if (progress < 1) {
                        requestAnimationFrame(tick);
                    } else {
                        el.textContent = target.toLocaleString('id-ID') + suffix;
                    }
                };
                requestAnimationFrame(tick);
                observer.unobserve(el);
            });
        }, { threshold: 0.3 });

        counters.forEach(c => countObserver.observe(c));
    }

    // Scroll reveal animation
    const reveals = document.querySelectorAll('[data-reveal]');
    if (reveals.length > 0 && 'IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        reveals.forEach(el => revealObserver.observe(el));
    } else {
        reveals.forEach(el => el.classList.add('revealed'));
    }

    // Category filterable items (Galeri & Berita)
    const filterButtons = document.querySelectorAll('[data-filter-btn]');
    const filterItems = document.querySelectorAll('[data-filter-item]');
    const searchInput = document.getElementById('liveSearch');

    function applyFilter() {
        const activeBtn = document.querySelector('[data-filter-btn].active');
        const activeCat = activeBtn ? activeBtn.dataset.filterBtn : 'all';
        const query = searchInput ? searchInput.value.trim().toLowerCase() : '';

        filterItems.forEach(item => {
            const itemCat = item.dataset.category || '';
            const itemText = (item.dataset.search || item.textContent || '').toLowerCase();
            const matchCat = activeCat === 'all' || itemCat === activeCat;
            const matchQuery = !query || itemText.includes(query);
            item.style.display = (matchCat && matchQuery) ? '' : 'none';
        });
    }

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            applyFilter();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyFilter);
    }

    // Interactive Jurusan Tabs
    const tabBtns = document.querySelectorAll('[data-tab-target]');
    const tabPanels = document.querySelectorAll('[data-tab-panel]');
    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.tabTarget;
            tabBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            tabPanels.forEach(panel => {
                panel.style.display = panel.dataset.tabPanel === target ? 'block' : 'none';
            });
        });
    });

    // Galeri Lightbox Modal
    const modal = document.getElementById('galleryModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalCat = document.getElementById('modalCat');
    const modalDesc = document.getElementById('modalDesc');
    const modalBanner = document.getElementById('modalBanner');
    const modalIcon = document.getElementById('modalIcon');
    const modalClose = document.getElementById('modalClose');

    document.querySelectorAll('[data-gallery-item]').forEach(card => {
        card.addEventListener('click', () => {
            if (!modal) return;
            modalTitle.textContent = card.dataset.title || '';
            modalCat.textContent = card.dataset.category || '';
            modalDesc.textContent = card.dataset.desc || '';
            modalBanner.style.background = card.dataset.color || '#1d4ed8';
            modalIcon.className = 'fa-solid ' + (card.dataset.icon || 'fa-image');
            modal.classList.add('open');
        });
    });

    if (modal && modalClose) {
        modalClose.addEventListener('click', () => modal.classList.remove('open'));
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.classList.remove('open');
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') modal.classList.remove('open');
        });
    }
});
