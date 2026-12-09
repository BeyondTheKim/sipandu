document.addEventListener('alpine:init', () => {
  Alpine.data('photoPreview', () => ({
    src: '', msg: '',
    pick(ev) {
      const file = ev.target.files[0];
      if (this.src) URL.revokeObjectURL(this.src);
      this.src = ''; this.msg = '';
      if (!file) return;
      if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) this.msg = 'Gunakan gambar JPG, PNG, atau WEBP.';
      else if (file.size > Number(this.$root.dataset.max)) this.msg = 'Ukuran foto terlalu besar.';
      if (this.msg) { ev.target.value = ''; return; }
      this.src = URL.createObjectURL(file);
    },
  }));
});

// Status tombol saat formulir dikirim.
document.addEventListener('submit', (ev) => {
  if (!ev.target.matches('form[data-loading]') || ev.defaultPrevented) return;
  const btn = ev.submitter;
  if (btn) { btn.setAttribute('aria-busy', 'true'); btn.textContent = 'Memproses…'; }
});
window.addEventListener('pageshow', (ev) => { if (ev.persisted) location.reload(); });

document.querySelectorAll('[data-print]').forEach((b) => b.addEventListener('click', () => window.print()));

// Daftar ruangan mengikuti jenis lokasi yang dipilih.
document.querySelectorAll('[data-depends]').forEach((child) => {
  const parent = document.getElementById(child.dataset.depends);
  const all = [...child.options];
  const sync = () => {
    const chosen = child.value;
    const list = all.filter((o) => !o.value || o.dataset.parent === parent.value);
    child.replaceChildren(...list);
    child.value = list.some((o) => o.value === chosen) ? chosen : '';
    child.disabled = !parent.value;
  };
  parent.addEventListener('change', sync);
  sync();
});

document.querySelectorAll('.skeleton img').forEach((img) => {
  const done = () => img.parentElement.classList.add('loaded');
  img.complete ? done() : img.addEventListener('load', done);
});

const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!calm) {
  document.querySelectorAll('[data-count]').forEach((el) => {
    const end = Number(el.dataset.count);
    if (!end) return;
    const t0 = performance.now();
    const step = (t) => {
      const p = Math.min(1, Math.max(0, (t - t0) / 600));
      el.textContent = Math.round(end * p);
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  });
}

// Smooth scroll & reveal hanya di halaman beranda. Skrip vendor ber-atribut defer, jadi tunggu "load".
window.addEventListener('load', () => {
  if (calm || !document.body.hasAttribute('data-landing') || !window.gsap) return;
  gsap.registerPlugin(ScrollTrigger);
  if (window.Lenis) {
    const lenis = new Lenis({ duration: 0.9, anchors: { offset: -70 } });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
  }
  gsap.utils.toArray('.reveal').forEach((el) => {
    gsap.from(el, { y: 24, autoAlpha: 0, duration: 0.5, ease: 'power2.out', scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
  });
});
