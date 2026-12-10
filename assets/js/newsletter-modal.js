(() => {
  const openButtons = document.querySelectorAll('[data-newsletter-open]');
  const drawer = document.querySelector('[data-newsletter-drawer]');
  if (!openButtons.length || !drawer) return;

  const form = drawer.querySelector('[data-newsletter-form]');
  const input = drawer.querySelector('[data-newsletter-input]');
  const closeBtn = drawer.querySelector('[data-newsletter-close]');
  const submitBtn = drawer.querySelector('.newsletter-bar-submit');

  function setOpen(isOpen) {
    document.body.classList.toggle('is-newsletter-open', isOpen);
    drawer.setAttribute('aria-hidden', String(!isOpen));
    openButtons.forEach((btn) => btn.setAttribute('aria-expanded', String(isOpen)));

    if (isOpen && input) {
      window.setTimeout(() => input.focus(), 180);
    }
  }

  openButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const currentlyOpen = document.body.classList.contains('is-newsletter-open');
      setOpen(!currentlyOpen);
    });
  });

  if (closeBtn) {
    closeBtn.addEventListener('click', () => setOpen(false));
  }

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && document.body.classList.contains('is-newsletter-open')) {
      setOpen(false);
    }
  });

  if (form && input && submitBtn) {
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const email = input.value.trim();

      if (!email || !input.checkValidity()) {
        input.focus();
        return;
      }

      input.value = '';
      input.placeholder = 'grazie! iscrizione registrata';
      submitBtn.textContent = 'ok';
      window.setTimeout(() => {
        submitBtn.textContent = 'invia';
        input.placeholder = 'inserisci la tua email';
      }, 3000);
    });
  }
})();
