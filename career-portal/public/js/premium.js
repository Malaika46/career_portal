/* CareerGuide.pk — Premium JS v2.0 */

document.addEventListener('DOMContentLoaded', function () {

  // ============================================================
  // SCROLL REVEAL
  // ============================================================
  const revealEls = document.querySelectorAll('.reveal');
  if (revealEls.length) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(el => {
        if (el.isIntersecting) {
          el.target.classList.add('visible');
          observer.unobserve(el.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(el => observer.observe(el));
  }

  // ============================================================
  // NAV SCROLL BEHAVIOR
  // ============================================================
  const nav = document.getElementById('main-nav');
  if (nav) {
    window.addEventListener('scroll', () => {
      nav.classList.toggle('scrolled', window.scrollY > 20);
    }, { passive: true });
  }

  // ============================================================
  // MOBILE MENU
  // ============================================================
  const menuBtn = document.getElementById('mobile-menu-btn');
  const drawer = document.getElementById('mobile-drawer');
  if (menuBtn && drawer) {
    menuBtn.addEventListener('click', () => {
      drawer.classList.toggle('open');
      document.body.style.overflow = drawer.classList.contains('open') ? 'hidden' : '';
    });
    drawer.addEventListener('click', (e) => {
      if (e.target === drawer) {
        drawer.classList.remove('open');
        document.body.style.overflow = '';
      }
    });
  }

  // ============================================================
  // COUNTER ANIMATION (Hero Stats)
  // ============================================================
  const counters = document.querySelectorAll('[data-count]');
  if (counters.length) {
    const countObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const el = entry.target;
          const target = parseFloat(el.dataset.count);
          const suffix = el.dataset.suffix || '';
          const prefix = el.dataset.prefix || '';
          const duration = 1800;
          const step = target / (duration / 16);
          let current = 0;
          const timer = setInterval(() => {
            current += step;
            if (current >= target) {
              current = target;
              clearInterval(timer);
            }
            el.textContent = prefix + (Number.isInteger(target) ? Math.floor(current) : current.toFixed(1)) + suffix;
          }, 16);
          countObserver.unobserve(el);
        }
      });
    }, { threshold: 0.5 });
    counters.forEach(el => countObserver.observe(el));
  }

  // ============================================================
  // FILTER PILLS (Active state)
  // ============================================================
  document.querySelectorAll('.filter-pills[data-filter-group]').forEach(group => {
    const pills = group.querySelectorAll('.filter-pill[data-filter]');
    pills.forEach(pill => {
      pill.addEventListener('click', () => {
        pills.forEach(p => p.classList.remove('active'));
        pill.classList.add('active');
      });
    });
  });

  // ============================================================
  // CARD 3D TILT (Subtle effect)
  // ============================================================
  document.querySelectorAll('.tilt-card').forEach(card => {
    card.addEventListener('mousemove', e => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      const cx = rect.width / 2;
      const cy = rect.height / 2;
      const rotX = ((y - cy) / cy) * -5;
      const rotY = ((x - cx) / cx) * 5;
      card.style.transform = `perspective(600px) rotateX(${rotX}deg) rotateY(${rotY}deg) translateY(-6px)`;
    });
    card.addEventListener('mouseleave', () => {
      card.style.transform = '';
    });
  });

  // ============================================================
  // AUTO-DISMISS ALERTS
  // ============================================================
  document.querySelectorAll('.alert-close').forEach(btn => {
    btn.addEventListener('click', () => {
      btn.closest('.alert').style.transition = 'opacity 0.3s, max-height 0.4s';
      btn.closest('.alert').style.opacity = '0';
      btn.closest('.alert').style.maxHeight = '0';
      btn.closest('.alert').style.overflow = 'hidden';
    });
  });
  setTimeout(() => {
    document.querySelectorAll('[data-auto-dismiss]').forEach(el => {
      el.style.transition = 'opacity 0.5s';
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 500);
    });
  }, 5000);

  // ============================================================
  // SMOOTH PAGE TRANSITIONS
  // ============================================================
  document.querySelectorAll('a:not([target="_blank"]):not([href^="#"]):not([href^="mailto"]):not([href^="tel"])').forEach(link => {
    if (link.href && link.href.startsWith(window.location.origin)) {
      link.addEventListener('click', e => {
        // Only for same-origin, non-form-submit links
        if (!link.closest('form') && !e.ctrlKey && !e.metaKey) {
          document.body.style.opacity = '0.85';
          document.body.style.transition = 'opacity 0.2s';
        }
      });
    }
  });
  window.addEventListener('pageshow', () => {
    document.body.style.opacity = '1';
  });

  // ============================================================
  // QUIZ OPTION SELECTION
  // ============================================================
  document.querySelectorAll('.quiz-option').forEach(option => {
    option.addEventListener('click', function () {
      const group = this.closest('.quiz-options');
      if (group) {
        group.querySelectorAll('.quiz-option').forEach(o => o.classList.remove('selected'));
      }
      this.classList.toggle('selected');
    });
  });

  // ============================================================
  // FORM SUBMIT LOADING STATE
  // ============================================================
  document.querySelectorAll('form[data-loading]').forEach(form => {
    form.addEventListener('submit', () => {
      const btn = form.querySelector('button[type="submit"]');
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span style="display:inline-block;animation:spin 0.8s linear infinite;border:2px solid rgba(255,255,255,0.3);border-top-color:white;border-radius:50%;width:16px;height:16px;"></span> Loading...';
      }
    });
  });

  // ============================================================
  // ADMIN SIDEBAR TOGGLE (Mobile)
  // ============================================================
  const adminMenuBtn = document.getElementById('admin-menu-btn');
  const adminSidebar = document.getElementById('admin-sidebar');
  const adminOverlay = document.getElementById('admin-overlay');
  if (adminMenuBtn && adminSidebar) {
    adminMenuBtn.addEventListener('click', () => {
      adminSidebar.classList.toggle('open');
      if (adminOverlay) adminOverlay.classList.toggle('open');
    });
    if (adminOverlay) {
      adminOverlay.addEventListener('click', () => {
        adminSidebar.classList.remove('open');
        adminOverlay.classList.remove('open');
      });
    }
  }

  // ============================================================
  // ADMIN MINI BARS ANIMATION
  // ============================================================
  document.querySelectorAll('.admin-mini-bar').forEach((bar, i) => {
    bar.style.height = '0%';
    setTimeout(() => {
      bar.style.transition = 'height 0.6s cubic-bezier(0.34,1.56,0.64,1)';
      bar.style.height = bar.dataset.h || '50%';
    }, i * 60 + 200);
  });

  // ============================================================
  // TOOLTIP
  // ============================================================
  document.querySelectorAll('[data-tip]').forEach(el => {
    const tip = document.createElement('div');
    tip.className = 'tooltip-popup';
    tip.textContent = el.dataset.tip;
    tip.style.cssText = 'position:absolute;background:#1e2028;color:#e2e8f0;font-size:12px;padding:5px 10px;border-radius:6px;white-space:nowrap;pointer-events:none;z-index:9999;opacity:0;transition:opacity 0.2s;border:1px solid rgba(255,255,255,0.1);';
    document.body.appendChild(tip);
    el.style.position = 'relative';
    el.addEventListener('mouseenter', e => {
      const r = el.getBoundingClientRect();
      tip.style.left = (r.left + r.width / 2 - tip.offsetWidth / 2 + window.scrollX) + 'px';
      tip.style.top = (r.top - tip.offsetHeight - 8 + window.scrollY) + 'px';
      tip.style.opacity = '1';
    });
    el.addEventListener('mouseleave', () => { tip.style.opacity = '0'; });
  });

});

// Spin keyframe
const style = document.createElement('style');
style.textContent = '@keyframes spin { to { transform: rotate(360deg); } }';
document.head.appendChild(style);
