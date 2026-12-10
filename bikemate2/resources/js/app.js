// Mobile navigation
document.querySelector('[data-nav-toggle]')?.addEventListener('click', () => {
  document.querySelector('[data-nav-menu]')?.classList.toggle('hidden');
});

// Rental cost estimate (UI prototype; server-side pricing arrives with the booking module)
const est = document.querySelector('[data-estimate]');
if (est) {
  const rate = parseFloat(est.dataset.rate);
  const [from, to] = [document.getElementById('start_date'), document.getElementById('end_date')];
  const out = document.getElementById('estimate_out');
  const update = () => {
    if (!from.value || !to.value) return (out.textContent = 'Select dates to see the estimate');
    const days = Math.round((new Date(to.value) - new Date(from.value)) / 86400000);
    out.textContent = days < 1
      ? 'Return date must be after pickup date'
      : `${days} day${days > 1 ? 's' : ''} × ৳ ${rate.toLocaleString()} = ৳ ${(days * rate).toLocaleString()}`;
  };
  const today = new Date().toISOString().split('T')[0];
  from.min = today;
  from.addEventListener('change', () => { to.min = from.value; update(); });
  to.addEventListener('change', update);
}

// Horizontal carousels (brands)
document.querySelectorAll('[data-carousel]').forEach((c) => {
  const track = c.querySelector('[data-track]');
  if (!track || track.scrollWidth <= track.clientWidth) return;

  let timer;
  const step = track.clientWidth * 0.8;
  const next = () => {
    const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 1;
    track.scrollTo({ left: atEnd ? 0 : track.scrollLeft + step, behavior: 'smooth' });
  };
  const previous = () => {
    const atStart = track.scrollLeft <= 1;
    track.scrollTo({ left: atStart ? track.scrollWidth : track.scrollLeft - step, behavior: 'smooth' });
  };
  const start = () => { timer = setInterval(next, 1000); };
  const stop = () => clearInterval(timer);
  const restart = (callback) => {
    stop();
    callback();
    start();
  };

  c.querySelector('[data-prev]')?.addEventListener('click', () => restart(previous));
  c.querySelector('[data-next]')?.addEventListener('click', () => restart(next));
  c.addEventListener('mouseenter', stop);
  c.addEventListener('mouseleave', start);
  c.addEventListener('focusin', stop);
  c.addEventListener('focusout', start);
  start();
});

// Promo slider with autoplay (pauses on hover)
document.querySelectorAll('[data-slider]').forEach((s) => {
  const slides = [...s.querySelectorAll('[data-slide]')];
  let i = 0, timer;
  const changeBackground = (url) => {
    if (!url) return;
    const current = s.querySelector('[data-promo-card-bg]');
    if (!current) return;

    const next = document.createElement('div');
    next.dataset.promoCardBg = '';
    next.className = 'pointer-events-none absolute inset-0 -z-10 bg-cover bg-center transition-opacity duration-700';
    next.style.backgroundImage = `linear-gradient(to right, rgba(255,255,255,.92) 0%, rgba(255,255,255,.82) 48%, rgba(255,255,255,.20) 100%), url('${url}')`;
    next.style.opacity = '0';
    s.prepend(next);

    requestAnimationFrame(() => {
      next.style.opacity = '1';
      current.style.opacity = '0';
    });

    window.setTimeout(() => current.remove(), 700);
  };
  const show = (n, direction = 1) => {
    const nextIndex = (n + slides.length) % slides.length;
    if (nextIndex === i) return;

    const outgoing = slides[i];
    const incoming = slides[nextIndex];
    i = nextIndex;

    outgoing.classList.remove('promo-slide-active');
    outgoing.classList.add(direction > 0 ? 'promo-slide-leave-next' : 'promo-slide-leave-prev');
    outgoing.style.pointerEvents = 'none';

    incoming.classList.remove('hidden', 'promo-slide-leave-next', 'promo-slide-leave-prev');
    incoming.classList.add(direction > 0 ? 'promo-slide-enter-next' : 'promo-slide-enter-prev');
    incoming.style.pointerEvents = 'none';
    changeBackground(incoming.dataset.bg);

    requestAnimationFrame(() => {
      incoming.classList.remove('promo-slide-enter-next', 'promo-slide-enter-prev');
      incoming.classList.add('promo-slide-active');
      incoming.style.pointerEvents = 'auto';
    });

    window.setTimeout(() => {
      outgoing.classList.remove('promo-slide-leave-next', 'promo-slide-leave-prev');
      outgoing.classList.add('hidden');
    }, 700);
  };
  const stop = () => clearInterval(timer);
  const play = () => {
    stop();
    timer = setInterval(() => show(i + 1, 1), 6000);
  };
  s.querySelector('[data-prev]')?.addEventListener('click', () => { show(i - 1, -1); play(); });
  s.querySelector('[data-next]')?.addEventListener('click', () => { show(i + 1, 1); play(); });
  s.addEventListener('mouseenter', stop);
  s.addEventListener('mouseleave', play);
  play();
});

// Back-to-top button
const top = document.querySelector('[data-to-top]');
if (top) {
  const toggle = () => {
    const on = window.scrollY > 400;
    top.classList.toggle('opacity-0', !on);
    top.classList.toggle('pointer-events-none', !on);
  };
  window.addEventListener('scroll', toggle, { passive: true });
  top.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  toggle();
}

// Listing form: the price label follows the chosen listing type
document.querySelectorAll('[data-type-select]').forEach((sel) => {
  const label = document.querySelector('[data-price-label]');
  if (!label) return;
  const sync = () => { label.textContent = sel.value === 'rent' ? 'Daily rental rate (৳ per day)' : 'Asking price (৳)'; };
  sel.addEventListener('change', sync);
  sync();
});
