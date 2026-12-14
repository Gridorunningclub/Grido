(() => {
  const selectors = document.querySelectorAll('[data-difficulty-selector]');
  if (!selectors.length) return;

  selectors.forEach((group) => {
    const buttons = Array.from(group.querySelectorAll('.corri-difficulty-btn'));
    const container = group.closest('.block-corri-details');

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const value = btn.dataset.difficulty || '';
        buttons.forEach((other) => {
          const active = other === btn;
          other.classList.toggle('is-selected', active);
          other.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
        if (container) {
          container.dataset.selectedDifficulty = value;
        }
      });
    });
  });
})();
