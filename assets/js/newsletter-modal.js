(() => {
  const openButtons = document.querySelectorAll('[data-newsletter-open]');
  const modal = document.querySelector('[data-newsletter-modal]');
  if (!openButtons.length || !modal) return;

  const closeTriggers = modal.querySelectorAll('[data-newsletter-close]');

  function openModal() {
    modal.hidden = false;
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    modal.hidden = true;
    document.body.style.overflow = '';
  }

  openButtons.forEach((btn) => {
    btn.addEventListener('click', openModal);
  });

  closeTriggers.forEach((el) => {
    el.addEventListener('click', closeModal);
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !modal.hidden) {
      closeModal();
    }
  });
})();
