/**
 * Portofolio Muhammad Akbar Rosidi
 * Micro-interactions, scroll reveal, spotlight cards, filtering, and modal logic.
 */

document.addEventListener('DOMContentLoaded', () => {
  const yearEl = document.getElementById('year');
  if (yearEl) {
    yearEl.textContent = new Date().getFullYear();
  }

  initScrollProgress();
  initNavbar();
  initMobileMenu();
  initCursorGlow();
  initSpotlightCards();
  initMagneticButtons();
  initScrollReveal();
  initProjectFilter();
  initProjectModal();
  initCopyButtons();
  initContactForm();
});

/* --------------------------------------------------------------------------
   1. Scroll Progress Bar
   -------------------------------------------------------------------------- */
function initScrollProgress() {
  const bar = document.getElementById('scrollProgress');
  if (!bar) return;

  const update = () => {
    const scrollTop = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    const progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
    bar.style.width = `${Math.min(100, Math.max(0, progress))}%`;
  };

  window.addEventListener('scroll', update, { passive: true });
  update();
}

/* --------------------------------------------------------------------------
   2. Navbar Scroll State & Active Section Highlight
   -------------------------------------------------------------------------- */
function initNavbar() {
  const navbar = document.getElementById('navbar');
  const navLinks = document.querySelectorAll('.nav-link[href^="#"]');
  const sections = document.querySelectorAll('main section[id]');

  const onScroll = () => {
    if (window.scrollY > 24) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }

    let currentId = '';
    const scrollPos = window.scrollY + 140;

    sections.forEach((section) => {
      const top = section.offsetTop;
      const height = section.offsetHeight;
      if (scrollPos >= top && scrollPos < top + height) {
        currentId = section.getAttribute('id');
      }
    });

    navLinks.forEach((link) => {
      link.classList.toggle('active', link.getAttribute('href') === `#${currentId}`);
    });
  };

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

/* --------------------------------------------------------------------------
   3. Mobile Navigation Drawer
   -------------------------------------------------------------------------- */
function initMobileMenu() {
  const toggle = document.getElementById('navToggle');
  const menu = document.getElementById('mobileMenu');
  const links = document.querySelectorAll('.mobile-link');
  if (!toggle || !menu) return;

  const setOpen = (isOpen) => {
    toggle.classList.toggle('open', isOpen);
    menu.classList.toggle('open', isOpen);
    document.body.classList.toggle('no-scroll', isOpen);
    toggle.setAttribute('aria-expanded', String(isOpen));
    menu.setAttribute('aria-hidden', String(!isOpen));
  };

  toggle.addEventListener('click', () => {
    const isOpen = !menu.classList.contains('open');
    setOpen(isOpen);
  });

  links.forEach((link) => {
    link.addEventListener('click', () => setOpen(false));
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && menu.classList.contains('open')) {
      setOpen(false);
    }
  });
}

/* --------------------------------------------------------------------------
   4. Ambient Cursor Glow (Desktop)
   -------------------------------------------------------------------------- */
function initCursorGlow() {
  const glow = document.getElementById('cursorGlow');
  if (!glow || window.matchMedia('(pointer: coarse)').matches) return;

  let visible = false;
  window.addEventListener(
    'mousemove',
    (e) => {
      if (!visible) {
        glow.style.opacity = '1';
        visible = true;
      }
      glow.style.left = `${e.clientX}px`;
      glow.style.top = `${e.clientY}px`;
    },
    { passive: true }
  );

  document.addEventListener('mouseleave', () => {
    glow.style.opacity = '0';
    visible = false;
  });
}

/* --------------------------------------------------------------------------
   5. Spotlight Card Tracking
   -------------------------------------------------------------------------- */
function initSpotlightCards() {
  const cards = document.querySelectorAll('.spotlight-card');
  if (window.matchMedia('(pointer: coarse)').matches) return;

  cards.forEach((card) => {
    card.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      card.style.setProperty('--mouse-x', `${x}px`);
      card.style.setProperty('--mouse-y', `${y}px`);
    });
  });
}

/* --------------------------------------------------------------------------
   6. Subtle Magnetic Button Micro-interaction
   -------------------------------------------------------------------------- */
function initMagneticButtons() {
  if (
    window.matchMedia('(pointer: coarse)').matches ||
    window.matchMedia('(prefers-reduced-motion: reduce)').matches
  ) {
    return;
  }

  const buttons = document.querySelectorAll('.magnetic');
  buttons.forEach((btn) => {
    btn.addEventListener('mousemove', (e) => {
      const rect = btn.getBoundingClientRect();
      const offsetX = (e.clientX - rect.left - rect.width / 2) * 0.16;
      const offsetY = (e.clientY - rect.top - rect.height / 2) * 0.2;
      btn.style.transform = `translate(${offsetX}px, ${offsetY}px)`;
    });

    btn.addEventListener('mouseleave', () => {
      btn.style.transform = '';
    });
  });
}

/* --------------------------------------------------------------------------
   7. IntersectionObserver Scroll Reveal
   -------------------------------------------------------------------------- */
function initScrollReveal() {
  const items = document.querySelectorAll('[data-reveal]');
  if (!items.length) return;

  if (!('IntersectionObserver' in window)) {
    items.forEach((el) => el.classList.add('revealed'));
    return;
  }

  const observer = new IntersectionObserver(
    (entries, obs) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed');
          obs.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
  );

  items.forEach((el) => observer.observe(el));
}

/* --------------------------------------------------------------------------
   8. Project Category Filtering
   -------------------------------------------------------------------------- */
function initProjectFilter() {
  const filterBtns = document.querySelectorAll('.filter-btn');
  const cards = document.querySelectorAll('.project-card');
  if (!filterBtns.length || !cards.length) return;

  filterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = btn.dataset.filter;

      filterBtns.forEach((b) => {
        const isActive = b === btn;
        b.classList.toggle('active', isActive);
        b.setAttribute('aria-selected', String(isActive));
      });

      cards.forEach((card) => {
        const match = target === 'all' || card.dataset.category === target;
        if (match) {
          card.classList.remove('hidden-item');
          card.classList.add('revealed');
        } else {
          card.classList.add('hidden-item');
        }
      });
    });
  });
}

/* --------------------------------------------------------------------------
   9. Project Detail Modal
   -------------------------------------------------------------------------- */
function initProjectModal() {
  const modal = document.getElementById('projectModal');
  const closeBtn = document.getElementById('modalClose');
  const detailBtns = document.querySelectorAll('.project-detail-btn');
  if (!modal || !closeBtn) return;

  const projectData = {
    vlan: {
      tag: 'Jaringan • 2026',
      title: 'Implementasi VLAN & Hotspot MikroTik',
      desc: 'Merancang dan mengonfigurasi segmentasi jaringan lokal untuk memisahkan lalu lintas antar ruangan menggunakan Virtual LAN dan autentikasi Hotspot.',
      points: [
        'Pembagian subnet IP terpisah untuk Lab TKJ dan Ruang Guru.',
        'Konfigurasi Trunking dan Access Port pada switch & router MikroTik.',
        'Pengaturan limitasi bandwidth menggunakan Simple Queue & User Profile.',
        'Kustomisasi halaman login Hotspot yang ringan dan responsif.'
      ]
    },
    debian: {
      tag: 'Server • 2026',
      title: 'Konfigurasi DNS & Web Server Debian',
      desc: 'Membangun layanan server internal berbasis Debian Linux untuk kebutuhan simulasi hosting lokal dan manajemen nama domain.',
      points: [
        'Instalasi dan konfigurasi Bind9 untuk forward & reverse DNS zone.',
        'Setup Virtual Host pada Nginx untuk melayani beberapa situs lokal.',
        'Pengamanan akses jarak jauh menggunakan SSH dan aturan firewall dasar.',
        'Pengujian resolusi domain dan respons HTTP dari sisi klien.'
      ]
    },
    ospf: {
      tag: 'Jaringan • 2025',
      title: 'Simulasi Routing Dinamis OSPF',
      desc: 'Simulasi topologi jaringan multi-router dengan protokol Open Shortest Path First untuk menjaga konektivitas tetap stabil saat terjadi putus jalur.',
      points: [
        'Perhitungan subnetting VLSM agar alokasi alamat IP lebih efisien.',
        'Konfigurasi OSPF Area 0 dan multi-router peering di Cisco Packet Tracer.',
        'Pengujian jalur cadangan (failover) saat salah satu link dinonaktifkan.',
        'Dokumentasi tabel routing dan hasil uji ping antar segmen.'
      ]
    },
    web: {
      tag: 'Web • 2026',
      title: 'Website Portofolio Minimalis',
      desc: 'Pengembangan website portofolio pribadi dengan tema hitam elegan, tata letak responsif, dan micro-interaction halus tanpa framework berat.',
      points: [
        'Struktur semantik HTML5 yang ramah aksesibilitas dan SEO dasar.',
        'Desain responsif menggunakan CSS Grid, Flexbox, dan tipografi fluida.',
        'Efek spotlight card, scroll progress, dan reveal animation via JavaScript.',
        'Dukungan pengurangan animasi otomatis (prefers-reduced-motion).'
      ]
    }
  };

  const tagEl = document.getElementById('modalTag');
  const titleEl = document.getElementById('modalTitle');
  const descEl = document.getElementById('modalDesc');
  const listEl = document.getElementById('modalList');

  const openModal = (key) => {
    const data = projectData[key];
    if (!data) return;

    tagEl.textContent = data.tag;
    titleEl.textContent = data.title;
    descEl.textContent = data.desc;
    listEl.innerHTML = data.points.map((pt) => `<li>${pt}</li>`).join('');

    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('no-scroll');
  };

  const closeModal = () => {
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('no-scroll');
  };

  detailBtns.forEach((btn) => {
    btn.addEventListener('click', () => openModal(btn.dataset.project));
  });

  closeBtn.addEventListener('click', closeModal);

  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('open')) {
      closeModal();
    }
  });
}

/* --------------------------------------------------------------------------
   10. Copy to Clipboard & Toast
   -------------------------------------------------------------------------- */
let toastTimer;

function showToast(message) {
  const toast = document.getElementById('toast');
  if (!toast) return;

  toast.textContent = message;
  toast.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => {
    toast.classList.remove('show');
  }, 3000);
}

function initCopyButtons() {
  const copyCards = document.querySelectorAll('.copy-card[data-copy]');
  copyCards.forEach((card) => {
    card.addEventListener('click', async () => {
      const value = card.dataset.copy;
      try {
        await navigator.clipboard.writeText(value);
        showToast(`Disalin ke clipboard: ${value}`);
      } catch {
        showToast(`Email: ${value}`);
      }
    });
  });
}

/* --------------------------------------------------------------------------
   11. Contact Form Feedback
   -------------------------------------------------------------------------- */
function initContactForm() {
  const form = document.getElementById('contactForm');
  if (!form) return;

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const name = form.name.value.trim();
    const email = form.email.value.trim();
    const message = form.message.value.trim();

    if (!name || !email || !message) {
      showToast('Mohon lengkapi nama, email, dan pesan Anda.');
      return;
    }

    showToast(`Terima kasih, ${name}. Pesan Anda telah dicatat.`);
    form.reset();
  });
}
