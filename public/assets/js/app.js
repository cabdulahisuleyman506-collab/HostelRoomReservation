(() => {
  const button = document.querySelector('.menu-toggle');
  const nav = document.querySelector('#main-nav');
  button?.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    button.setAttribute('aria-expanded', String(open));
  });
  document.querySelectorAll('.demo-form').forEach(form => form.addEventListener('submit', event => {
    event.preventDefault();
    form.querySelector('.demo-feedback').hidden = false;
  }));
  document.querySelectorAll('[data-gallery]').forEach(gallery => {
    const track = gallery.querySelector('.gallery-track');
    const slides = [...gallery.querySelectorAll('.gallery-slide')];
    const previous = gallery.querySelector('[data-gallery-previous]');
    const next = gallery.querySelector('[data-gallery-next]');
    const position = gallery.querySelector('[data-gallery-position]');
    const thumbnailGroup = gallery.querySelector('[data-gallery-thumbnails]');
    if (slides.length < 2 || !track || !previous || !next || !position || !thumbnailGroup) return;

    const thumbnails = [...thumbnailGroup.querySelectorAll('[data-gallery-index]')];
    let current = 0;
    const show = index => {
      current = (index + slides.length) % slides.length;
      track.style.transform = `translateX(-${current * 100}%)`;
      slides.forEach((slide, i) => slide.setAttribute('aria-hidden', String(i !== current)));
      thumbnails.forEach((thumbnail, i) => thumbnail.setAttribute('aria-pressed', String(i === current)));
      position.textContent = `${current + 1} of ${slides.length}`;
    };

    previous.addEventListener('click', () => show(current - 1));
    next.addEventListener('click', () => show(current + 1));
    thumbnails.forEach((thumbnail, index) => thumbnail.addEventListener('click', () => show(index)));
    gallery.addEventListener('keydown', event => {
      if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
        event.preventDefault();
        show(current + (event.key === 'ArrowLeft' ? -1 : 1));
      }
    });
    let touchStart = null;
    track.addEventListener('touchstart', event => {
      if (event.touches.length === 1) touchStart = {x: event.touches[0].clientX, y: event.touches[0].clientY};
      else touchStart = null;
    }, {passive: true});
    track.addEventListener('touchend', event => {
      if (!touchStart || event.changedTouches.length !== 1) return;
      const dx = event.changedTouches[0].clientX - touchStart.x;
      const dy = event.changedTouches[0].clientY - touchStart.y;
      touchStart = null;
      if (Math.abs(dx) >= 45 && Math.abs(dx) > Math.abs(dy)) show(current + (dx < 0 ? 1 : -1));
    }, {passive: true});
    track.addEventListener('touchcancel', () => { touchStart = null; }, {passive: true});
    gallery.classList.add('is-enhanced');
    previous.hidden = next.hidden = position.hidden = thumbnailGroup.hidden = false;
    show(0);
  });
  const form = document.querySelector('#booking-form');
  if (form) {
    const select = form.elements.room;
    const summary = document.querySelector('#booking-summary');
    const updateTotal = () => {
      const a = form.elements.checkin.value;
      const b = form.elements.checkout.value;
      const days = (Date.parse(b + 'T00:00:00Z') - Date.parse(a + 'T00:00:00Z')) / 86400000;
      const price = Number(select.selectedOptions[0].dataset.price);
      summary.querySelector('#summary-total').textContent = Number.isInteger(days) && days > 0 && Number.isFinite(price)
        ? `${days} ${days === 1 ? 'night' : 'nights'}: €${(price * days).toFixed(2)} total (estimate)`
        : 'Select dates to see your total.';
    };
    const updateRoom = () => {
      const room = select.selectedOptions[0].dataset;
      form.elements.guests.max = room.capacity;
      summary.querySelector('img').src = room.image;
      summary.querySelector('img').alt = room.imageAlt;
      summary.querySelector('h2').textContent = room.name;
      summary.querySelector('#summary-price').textContent = 'From €' + room.price + ' / night';
      updateTotal();
    };
    select.addEventListener('change', updateRoom);
    form.elements.checkin.addEventListener('change', () => {
      const date = new Date(form.elements.checkin.value + 'T12:00:00');
      if (!Number.isNaN(date.getTime())) {
        date.setDate(date.getDate() + 1);
        form.elements.checkout.min = [date.getFullYear(), String(date.getMonth() + 1).padStart(2, '0'), String(date.getDate()).padStart(2, '0')].join('-');
      }
      updateTotal();
    });
    form.elements.checkout.addEventListener('change', updateTotal);
  }
})();
