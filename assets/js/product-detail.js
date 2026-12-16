(() => {
  // Size circle selection
  const sizeButtons = document.querySelectorAll('[data-product-size]');
  sizeButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      sizeButtons.forEach((b) => {
        b.classList.remove('is-selected');
        b.setAttribute('aria-pressed', 'false');
      });
      btn.classList.add('is-selected');
      btn.setAttribute('aria-pressed', 'true');
    });
  });

  // Quantity stepper
  const qtyBlock = document.querySelector('[data-product-quantity]');
  if (qtyBlock) {
    const maxQty = parseInt(qtyBlock.getAttribute('data-max') || '1', 10);
    const valueEl = qtyBlock.querySelector('[data-qty-value]');
    const decBtn = qtyBlock.querySelector('[data-qty-dec]');
    const incBtn = qtyBlock.querySelector('[data-qty-inc]');
    let current = maxQty > 0 ? 1 : 0;

    const update = () => {
      if (valueEl) valueEl.textContent = String(current);
    };

    if (decBtn) {
      decBtn.addEventListener('click', () => {
        if (current > (maxQty > 0 ? 1 : 0)) {
          current -= 1;
          update();
        }
      });
    }

    if (incBtn) {
      incBtn.addEventListener('click', () => {
        if (maxQty === 0 || current < maxQty) {
          current += 1;
          update();
        }
      });
    }
  }

  // Thumbnail switcher
  const mainImg = document.querySelector('[data-product-main-image]');
  const thumbs = document.querySelectorAll('[data-product-thumb]');
  if (mainImg && thumbs.length > 0) {
    thumbs.forEach((thumb) => {
      thumb.addEventListener('click', () => {
        const src = thumb.getAttribute('data-src');
        if (src) {
          mainImg.src = src;
          thumbs.forEach((t) => t.classList.remove('is-active'));
          thumb.classList.add('is-active');
        }
      });
    });
  }
})();
