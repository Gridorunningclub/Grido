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

  // Event "PARTECIPA" inline drawer (same animation as newsletter)
  document.querySelectorAll('[data-partecipa-wrap]').forEach((wrap) => {
    const openBtn = wrap.querySelector('[data-partecipa-open]');
    const drawer = wrap.querySelector('[data-partecipa-drawer]');
    const form = wrap.querySelector('[data-partecipa-form]');
    const input = wrap.querySelector('[data-partecipa-input]');
    const closeBtn = wrap.querySelector('[data-partecipa-close]');
    const submitBtn = wrap.querySelector('.newsletter-bar-submit');
    if (!openBtn || !drawer) return;

    const setOpen = (isOpen) => {
      wrap.classList.toggle('is-partecipa-open', isOpen);
      drawer.setAttribute('aria-hidden', String(!isOpen));
      openBtn.setAttribute('aria-expanded', String(isOpen));
      if (isOpen && input) {
        window.setTimeout(() => input.focus(), 180);
      }
    };

    openBtn.addEventListener('click', () => {
      setOpen(!wrap.classList.contains('is-partecipa-open'));
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', () => setOpen(false));
    }

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && wrap.classList.contains('is-partecipa-open')) {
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
        input.placeholder = 'grazie! partecipazione registrata';
        submitBtn.textContent = 'ok';
        window.setTimeout(() => {
          submitBtn.textContent = 'invia';
          input.placeholder = 'inserisci la tua email';
        }, 3000);
      });
    }
  });
})();
