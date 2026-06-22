// اسکرول هدر
window.addEventListener('scroll', () => {
  document.getElementById('header').classList.toggle('scrolled', window.scrollY > 20);
});

// همبرگر
const hamburger = document.getElementById('hamburger');
const navMenu   = document.getElementById('navMenu');
hamburger.addEventListener('click', () => {
  hamburger.classList.toggle('active');
  navMenu.classList.toggle('open');
});
// بستن منو با کلیک روی لینک
navMenu.querySelectorAll('a').forEach(a => {
  a.addEventListener('click', () => {
    hamburger.classList.remove('active');
    navMenu.classList.remove('open');
  });
});

// Intersection Observer برای انیمیشن کارت‌ها
const observer = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
}, { threshold: 0.15 });
document.querySelectorAll('.animate-fade').forEach(el => observer.observe(el));
// تب‌های treatments
document.querySelectorAll('.tab').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');

    const cat = tab.dataset.tab;
    document.querySelectorAll('.t-card').forEach(card => {
      card.classList.toggle('hidden', card.dataset.cat !== cat);
    });
  });
});
// شمارنده about-badge
const badgeNum = document.querySelector('.badge-num');
if (badgeNum) {
  const target = +badgeNum.dataset.target;
  const obs = new IntersectionObserver(([e]) => {
    if (!e.isIntersecting) return;
    obs.disconnect();
    let count = 0;
    const step = Math.ceil(target / 80);
    const t = setInterval(() => {
      count = Math.min(count + step, target);
      badgeNum.textContent = count.toLocaleString('fa-IR');
      if (count >= target) clearInterval(t);
    }, 20);
  }, { threshold: .5 });
  obs.observe(badgeNum);
}
// ===== REVIEWS SLIDER =====
(function () {
  const track = document.getElementById('reviewsTrack');
  if (!track) return;

  const cards      = track.querySelectorAll('.rev-card');
  const total      = cards.length;
  let current      = 0;
  let autoTimer;

  function visibleCount() {
    const w = track.parentElement.offsetWidth;
    if (w < 560) return 1;
    if (w < 900) return 2;
    return 3;
  }

  function maxIndex() { return total - visibleCount(); }

  function slideTo(idx) {
    current = Math.max(0, Math.min(idx, maxIndex()));
    const cardW = cards[0].offsetWidth + 24; // gap = 1.5rem ≈ 24px
    track.style.transform = `translateX(${current * cardW}px)`;}

  function next() { slideTo(current >= maxIndex() ? 0 : current + 1); }
  function prev() { slideTo(current <= 0 ? maxIndex() : current - 1); }

  function startAuto() { autoTimer = setInterval(next, 3500); }
  function stopAuto()  { clearInterval(autoTimer); }

  document.getElementById('revNext').addEventListener('click', () => { stopAuto(); next(); startAuto(); });
  document.getElementById('revPrev').addEventListener('click', () => { stopAuto(); prev(); startAuto(); });

  // touch support
  let touchX = 0;
  track.addEventListener('touchstart', e => { touchX = e.touches[0].clientX; stopAuto(); });
  track.addEventListener('touchend',   e => {
    const diff = touchX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 40) diff > 0 ? next() : prev();
    startAuto();
  });

  startAuto();window.addEventListener('resize', () => slideTo(current));
})();
// ===== CONTACT FORM =====
document.getElementById('contactForm')?.addEventListener('submit', function (e) {
  e.preventDefault();
  let valid = true;

  this.querySelectorAll('[required]').forEach(el => {
    el.classList.remove('error');
    if (!el.value.trim()) { el.classList.add('error'); valid = false; }
  });

  const email = this.querySelector('[type="email"]');
  if (email && email.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
    email.classList.add('error'); valid = false;
  }

  if (!valid) return;

  const success = document.getElementById('cfSuccess');
  success.style.display = 'block';
  this.reset();
  setTimeout(() => success.style.display = 'none', 4000);
});
