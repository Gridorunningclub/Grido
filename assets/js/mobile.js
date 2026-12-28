(() => {
  // 1. Mobile navigation menu toggle
  const menu = document.querySelector('[data-site-menu]');
  const toggleBtn = document.querySelector('[data-mobile-menu-toggle]');
  const toggleLabel = document.querySelector('[data-mobile-menu-label]');

  if (menu && toggleBtn) {
    const setMenuOpen = (isOpen) => {
      menu.classList.toggle('is-open', isOpen);
      document.body.classList.toggle('is-mobile-menu-open', isOpen);
      toggleBtn.setAttribute('aria-expanded', String(isOpen));
      if (toggleLabel) {
        toggleLabel.textContent = isOpen ? 'CHIUDI' : 'MENU';
      }
    };

    toggleBtn.addEventListener('click', (event) => {
      event.stopPropagation();
      setMenuOpen(!menu.classList.contains('is-open'));
    });

    document.addEventListener('click', (event) => {
      if (menu.classList.contains('is-open') && !menu.contains(event.target)) {
        setMenuOpen(false);
      }
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && menu.classList.contains('is-open')) {
        setMenuOpen(false);
      }
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth > 768 && menu.classList.contains('is-open')) {
        setMenuOpen(false);
      }
    }, { passive: true });
  }

  // 2. Touch support for S/N/T circle-letter blocks on mobile/touch devices
  const circleBlocks = document.querySelectorAll('.block-circle-letter');
  if (circleBlocks.length > 0) {
    const getTextColumn = (row) => {
      if (!row) return null;
      return Array.from(row.children).find(
        (col) => col.classList.contains('layout-column') && !col.querySelector('.block-circle-letter')
      ) || null;
    };

    const syncActiveCircleHeight = () => {
      document.querySelectorAll('.page-layout.has-touch-circle').forEach((row) => {
        const textCol = getTextColumn(row);
        if (!textCol) return;
        if (window.innerWidth > 768) {
          textCol.style.height = '';
          return;
        }
        const activePanel = row.querySelector('.block-circle-letter.is-touch-active .circle-letter-panel');
        textCol.style.height = activePanel ? `${activePanel.offsetHeight}px` : '';
      });
    };

    const closeAllCircles = () => {
      circleBlocks.forEach((b) => b.classList.remove('is-touch-active'));
      document.querySelectorAll('.page-layout.has-touch-circle').forEach((row) => {
        const textCol = getTextColumn(row);
        if (textCol) textCol.style.height = '';
        row.classList.remove('has-touch-circle');
      });
    };

    circleBlocks.forEach((block) => {
      const circle = block.querySelector('.circle-letter');
      if (!circle) return;

      circle.addEventListener('click', (event) => {
        if (window.innerWidth > 1024 && window.matchMedia('(hover: hover)').matches) {
          return;
        }
        event.stopPropagation();
        const wasActive = block.classList.contains('is-touch-active');
        closeAllCircles();
        if (!wasActive) {
          block.classList.add('is-touch-active');
          const row = block.closest('.page-layout');
          if (row) {
            row.classList.add('has-touch-circle');
            syncActiveCircleHeight();
          }
        }
      });
    });

    window.addEventListener('resize', syncActiveCircleHeight, { passive: true });

    document.addEventListener('click', (event) => {
      if (!event.target.closest('.block-circle-letter')) {
        closeAllCircles();
      }
    });
  }

  // 3. Touch support for Collective Members (Chi siamo)
  const members = document.querySelectorAll('.collective-member');
  if (members.length > 0) {
    const closeAllMembers = () => {
      members.forEach((m) => m.classList.remove('is-touch-active'));
    };

    members.forEach((member) => {
      member.addEventListener('click', (event) => {
        if (window.innerWidth > 1024 && window.matchMedia('(hover: hover)').matches) {
          return;
        }
        event.stopPropagation();
        const wasActive = member.classList.contains('is-touch-active');
        closeAllMembers();
        if (!wasActive) {
          member.classList.add('is-touch-active');
        }
      });
    });

    document.addEventListener('click', (event) => {
      if (!event.target.closest('.collective-member')) {
        closeAllMembers();
      }
    });
  }

  // 4. Touch tap support for product gallery thumbnails on mobile
  const mainImg = document.querySelector('[data-product-main-image]');
  const thumbs = document.querySelectorAll('[data-product-thumb]');
  if (mainImg && thumbs.length > 0) {
    const defaultSrc = mainImg.getAttribute('src') || '';
    thumbs.forEach((thumb) => {
      thumb.addEventListener('click', () => {
        if (window.innerWidth > 1024 && window.matchMedia('(hover: hover)').matches) {
          return;
        }
        const src = thumb.getAttribute('data-src');
        if (!src) return;
        const wasActive = thumb.classList.contains('is-active');
        thumbs.forEach((t) => t.classList.remove('is-active'));
        if (wasActive) {
          mainImg.src = defaultSrc;
        } else {
          mainImg.src = src;
          thumb.classList.add('is-active');
        }
      });
    });
  }
})();
