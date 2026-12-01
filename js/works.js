/* Галерея работ: кольцевое переключение, клавиатура, свайпы и возврат фокуса. */
(() => {
  const grid = document.getElementById('works-grid');
  const dialog = document.getElementById('works-lightbox');
  if (!grid || !dialog || typeof dialog.showModal !== 'function') return;
  const items = Array.from(grid.querySelectorAll('a.works-tile'));
  if (!items.length) return;
  const photo = dialog.querySelector('.works-full');
  const counter = dialog.querySelector('.works-count');
  const prev = dialog.querySelector('.works-prev');
  const next = dialog.querySelector('.works-next');
  let index = 0, opener = null, start = null, oldOverflow = '', lastSwipe = 0;
  function show(n) {
    index = (n + items.length) % items.length;
    photo.src = items[index].href;
    photo.alt = items[index].querySelector('img').alt;
    counter.textContent = (index + 1) + ' / ' + items.length;
  }
  prev.hidden = next.hidden = items.length < 2;
  items.forEach((item, i) => item.addEventListener('click', e => {
    if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
    e.preventDefault();
    opener = item;
    show(i);
    oldOverflow = document.body.style.overflow;
    dialog.showModal();
    document.body.style.overflow = 'hidden';
    dialog.querySelector('.works-close').focus();
  }));
  prev.addEventListener('click', () => show(index - 1));
  next.addEventListener('click', () => show(index + 1));
  dialog.querySelector('.works-close').addEventListener('click', () => dialog.close());
  dialog.addEventListener('click', e => { if (e.target === dialog) dialog.close(); });
  dialog.addEventListener('keydown', e => {
    if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
      e.preventDefault(); show(index + (e.key === 'ArrowLeft' ? -1 : 1));
    }
  });
  // Левая и правая половины изображения переключают кадры; фон закрывает окно.
  photo.addEventListener('click', e => {
    if (Date.now() - lastSwipe < 500) return;
    const rect = photo.getBoundingClientRect();
    show(index + (e.clientX < rect.left + rect.width / 2 ? -1 : 1));
  });
  photo.addEventListener('touchstart', e => { start = e.touches.length === 1 ? [e.touches[0].clientX,e.touches[0].clientY] : null; }, {passive:true});
  photo.addEventListener('touchend', e => {
    if (!start) return;
    const dx = e.changedTouches[0].clientX - start[0], dy = e.changedTouches[0].clientY - start[1];
    if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) { lastSwipe = Date.now(); show(index + (dx < 0 ? 1 : -1)); }
    start = null;
  }, {passive:true});
  photo.addEventListener('touchcancel', () => { start = null; });
  dialog.addEventListener('close', () => { document.body.style.overflow = oldOverflow; if (opener) opener.focus(); });
})();
