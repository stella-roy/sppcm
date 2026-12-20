document.addEventListener('DOMContentLoaded', () => {

  console.log('main.js');

  /* ==========================================================
     Carrousel du footer (inchangé)
     ========================================================== */
  document.querySelectorAll('[data-carousel]').forEach((root) => {
    const carousel = root.querySelector('.carousel');
    const group = carousel.querySelector('.group');
    const prev = root.querySelector('.carousel-btn--prev');
    const next = root.querySelector('.carousel-btn--next');

    // Clone the group for the seamless loop
    const clone = group.cloneNode(true);
    clone.setAttribute('aria-hidden', 'true');
    clone.querySelectorAll('a').forEach((a) => a.setAttribute('tabindex', '-1'));
    carousel.appendChild(clone);

    const SPEED = 0.2; // px per frame
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let pos = 0;
    let paused = reducedMotion;
    let rafId = null;

    // Distance after which the content repeats itself
    const loopWidth = () => clone.offsetLeft - group.offsetLeft;

    const wrap = () => {
      const w = loopWidth();
      if (w > 0 && pos >= w) pos -= w;
    };

    const tick = () => {
      if (!paused) {
        pos += SPEED;
        wrap();
        carousel.scrollLeft = pos;
      }
      rafId = requestAnimationFrame(tick);
    };

    // Keep autoplay in sync after manual scrolling (buttons, touch, trackpad)
    carousel.addEventListener('scroll', () => {
      if (paused) {
        pos = carousel.scrollLeft;
        const w = loopWidth();
        if (w > 0 && carousel.scrollLeft >= w) {
          carousel.scrollLeft -= w;
          pos = carousel.scrollLeft;
        }
      }
    }, { passive: true });

    // Buttons
    const step = () => carousel.clientWidth * 0.8;
    prev.addEventListener('click', () => carousel.scrollBy({ left: -step(), behavior: 'smooth' }));
    next.addEventListener('click', () => carousel.scrollBy({ left: step(), behavior: 'smooth' }));

    // Pause on hover / focus / touch (like your .carousel:hover rule)
    if (!reducedMotion) {
      const pause = () => (paused = true);
      const resume = () => { pos = carousel.scrollLeft; paused = false; };

      root.addEventListener('mouseenter', pause);
      root.addEventListener('mouseleave', resume);
      root.addEventListener('focusin', pause);
      root.addEventListener('focusout', resume);
      root.addEventListener('touchstart', pause, { passive: true });
      root.addEventListener('touchend', () => setTimeout(resume, 2000), { passive: true });

      rafId = requestAnimationFrame(tick);
    }
  });

  /* ==========================================================
     Carrousel du comité exécutif
     ========================================================== */
  // généré avec claude
  document.querySelectorAll('[data-vcarousel]').forEach((root) => {
  const scope = root.closest('.comite-contenu');
  const list = root.querySelector('.comite-liste');
  const items = [...list.querySelectorAll('li')];
  const up = root.querySelector('.comite-fleche--haut');
  const down = root.querySelector('.comite-fleche--bas');

 const photo = scope.querySelector('.comite-photo img');
const labels = scope.querySelector('.comite-labels');
const nom = scope.querySelector('.comite-labels .comite-nom');
const role = scope.querySelector('.comite-labels .comite-role');
const poste = scope.querySelector('.comite-labels .comite-poste');
const texte = scope.querySelector('.comite-texte');
  const fade = [photo, labels, texte];

  let index = 0;
  let timer;

  // Scroll so the selected item is centered in the list
  const center = (item, behavior = 'smooth') => {
    const top =
      item.getBoundingClientRect().top - list.getBoundingClientRect().top +
      list.scrollTop - (list.clientHeight - item.offsetHeight) / 2;
    list.scrollTo({ top, behavior });
  };

  // Fill the photo and infos from the item's data attributes
  const render = (item) => {
    const d = item.dataset;
    const fullName = `${d.prenom} ${d.nom}`.trim();

    photo.src = d.image;
    photo.alt = `Photo de ${fullName}`;
    nom.textContent = fullName;
    role.textContent = d.role;
    poste.textContent = d.poste;

    texte.replaceChildren(
      ...(d.description || '')
        .split(/\n+/)
        .filter(Boolean)
        .map((line) => {
          const p = document.createElement('p');
          p.textContent = line;
          return p;
        })
    );
  };

  const select = (i, animate = true) => {
    index = Math.min(Math.max(i, 0), items.length - 1);
    const item = items[index];

    items.forEach((li, n) => {
      const active = n === index;
      const link = li.querySelector('a');
      li.classList.toggle('actif', active);
      if (active) link.setAttribute('aria-current', 'true');
      else link.removeAttribute('aria-current');
    });

    up.disabled = index === 0;
    down.disabled = index === items.length - 1;

    center(item, animate ? 'smooth' : 'auto');

    // The active item changes height, so re-center once it has finished growing
    item.querySelector('a').addEventListener('transitionend', () => center(item), { once: true });

    if (!animate) return; // first person is already rendered by PHP

    clearTimeout(timer);
    fade.forEach((el) => el.classList.add('is-changing'));
    timer = setTimeout(() => {
      render(item);
      const done = () => fade.forEach((el) => el.classList.remove('is-changing'));
      if (photo.complete) done();
      else photo.onload = photo.onerror = done;
    }, 200);
  };

  up.addEventListener('click', () => select(index - 1));
  down.addEventListener('click', () => select(index + 1));

  items.forEach((li, n) => {
    li.querySelector('a').addEventListener('click', (e) => {
      e.preventDefault();
      select(n);
    });
  });

  select(0, false);
});

});

// Code généré par Gemini
document.addEventListener('DOMContentLoaded', () => {
  const parents = document.querySelectorAll('#primary-menu .menu-item-has-children');

  parents.forEach((item) => {
    const link = item.querySelector(':scope > a');
    const subMenu = item.querySelector(':scope > .sub-menu');
    if (!link || !subMenu) return;

    // Créer le bouton flèche
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'submenu-toggle';
    btn.setAttribute('aria-expanded', 'false');
    btn.setAttribute('aria-label', 'Ouvrir le sous-menu');
    btn.innerHTML = '▾'; // Ou une icône SVG / Material Symbols

    // Insérer le bouton juste après le lien <a>
    link.after(btn);

    // Ouvrir / fermer au clic sur la flèche
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = item.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', String(isOpen));
    });
  });
  document.addEventListener('click', (e) => {
    if (!e.target.closest('#primary-menu')) {
      parents.forEach((item) => {
        item.classList.remove('is-open');
        const btn = item.querySelector(':scope > .submenu-toggle');
        if (btn) btn.setAttribute('aria-expanded', 'false');
      });
    }
  });
});