/* =============================================================================
   EYCA — Shared Front-end JS (extracted from original inline <script>)
   ============================================================================= */

/* Nav scroll */
const navbar = document.getElementById('navbar');
if (navbar) {
  window.addEventListener('scroll', () => navbar.classList.toggle('nav-scrolled', window.scrollY > 60));
}

/* Mobile nav */
let mobileOpen = false;
const hamburgerBtn = document.getElementById('hamburger');
if (hamburgerBtn) {
  hamburgerBtn.addEventListener('click', () => {
    mobileOpen = !mobileOpen;
    const mn = document.getElementById('mobile-nav');
    mn.style.maxHeight = mobileOpen ? '600px' : '0';
    mn.style.opacity   = mobileOpen ? '1' : '0';
  });
}
function closeMobileNav() {
  mobileOpen = false;
  const mn = document.getElementById('mobile-nav');
  if (mn) { mn.style.maxHeight = '0'; mn.style.opacity = '0'; }
}

/* Scroll reveal */
const revealEls = document.querySelectorAll('.reveal');
const revObs = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); revObs.unobserve(e.target); } });
}, { threshold: 0.12 });
revealEls.forEach(el => revObs.observe(el));

/* Counter animation */
const counters = document.querySelectorAll('.counter');
let counted = false;
if (counters.length) {
  const cObs = new IntersectionObserver(entries => {
    if (entries[0].isIntersecting && !counted) {
      counted = true;
      counters.forEach(c => {
        const target = parseInt(c.dataset.target);
        const suffix = c.dataset.suffix || '';
        const step = Math.max(1, Math.ceil(target / 60));
        let cur = 0;
        const tick = setInterval(() => {
          cur = Math.min(cur + step, target);
          c.textContent = cur + suffix;
          if (cur >= target) clearInterval(tick);
        }, 24);
      });
    }
  }, { threshold: 0.5 });
  cObs.observe(counters[0].closest('section'));
}
