// animation bonhome disque

// ajout aussi de nouvelles animations pour tt les vecteurs (drag drop)
document.querySelectorAll(
  '.soutenir-attraper, .programme-floating-art > img, .programme-project-art > img:not([data-programme-megaphone])',
).forEach((element) => {
  element.classList.add('soutenir-draggable');

  const section = element.closest('.news-single, .vecteurs-routes, section');
  if (!section) {
    return;
  }

  const noMotion = element.hasAttribute('data-soutenir-no-motion');
  const dragLayer = element.closest('.programme-floating-art, .programme-project-art');
  if (noMotion) {
    element.classList.remove('donation-float', 'soutenir-star-float');
  }

  element.setAttribute('draggable', 'false');
  element.addEventListener('dragstart', (event) => event.preventDefault());

  let dragState = null;
  let suppressNextClick = false;
  let settleFrame = 0;

  element.addEventListener('pointerdown', (event) => {
    if (event.button !== 0 || dragState) {
      return;
    }

    if (settleFrame) {
      cancelAnimationFrame(settleFrame);
      settleFrame = 0;
    }

    element.classList.add('is-dragging');
    const rect = element.getBoundingClientRect();
    const sectionRect = section.getBoundingClientRect();
    const computedTranslate = getComputedStyle(element).translate;
    const [baseX = '0px', baseY = '0px'] = computedTranslate === 'none'
      ? []
      : computedTranslate.split(/\s+/);

    const inlineAnimation = element.style.animation;
    element.style.animation = 'none';
    element.style.translate = `${baseX}px ${baseY}px`;

    dragState = {
      pointerId: event.pointerId,
      startX: event.clientX,
      startY: event.clientY,
      startRect: rect,
      sectionRect,
      baseX: Number.parseFloat(baseX) || 0,
      baseY: Number.parseFloat(baseY) || 0,
      moved: false,
      floats: {
        donation: element.classList.contains('donation-float'),
        star: element.classList.contains('soutenir-star-float'),
        animation: inlineAnimation,
      },
    };

    dragLayer?.classList.add('is-dragging-art');
    element.setPointerCapture(event.pointerId);
  });

  element.addEventListener('pointermove', (event) => {
    if (!dragState || dragState.pointerId !== event.pointerId) {
      return;
    }

    const deltaX = event.clientX - dragState.startX;
    const deltaY = event.clientY - dragState.startY;
    if (Math.abs(deltaX) + Math.abs(deltaY) > 5) {
      dragState.moved = true;
    }

    const inset = 18;
    const minX = Math.min(0, dragState.sectionRect.left + inset - dragState.startRect.left);
    const maxX = Math.max(0, dragState.sectionRect.right - inset - dragState.startRect.right);
    const minY = Math.min(0, dragState.sectionRect.top + inset - dragState.startRect.top);
    const maxY = Math.max(0, dragState.sectionRect.bottom - inset - dragState.startRect.bottom);
    const boundedX = Math.min(maxX, Math.max(minX, deltaX));
    const boundedY = Math.min(maxY, Math.max(minY, deltaY));

    element.style.translate = `${dragState.baseX + boundedX}px ${dragState.baseY + boundedY}px`;
  });

  const finishDrag = (event) => {
    if (!dragState || dragState.pointerId !== event.pointerId) {
      return;
    }


    // float
    const { moved, floats } = dragState;
    dragState = null;
    suppressNextClick = event.type === 'pointerup' && moved;
    if (moved && !noMotion) {
      element.classList.add('is-falling');
    }
    element.classList.remove('is-dragging');
    dragLayer?.classList.remove('is-dragging-art');

    if (element.hasPointerCapture(event.pointerId)) {
      element.releasePointerCapture(event.pointerId);
    }

    if (suppressNextClick) {
      window.setTimeout(() => {
        suppressNextClick = false;
      }, 500);
    }

    if (noMotion) {
      restoreFloat(floats);
      return;
    }

    // si il bouge

    if (!moved) {
      restoreFloat(floats);
      return;
    }

    const rect = element.getBoundingClientRect();
    const sectionRect = section.getBoundingClientRect();
    const inset = 18;
    const minTop = inset;
    const maxTop = Math.max(minTop, section.clientHeight - rect.height - inset);
    let top = Math.min(maxTop, Math.max(minTop, rect.top - sectionRect.top));
    let velocity = 180;
    let previousTime = 0;
    let bounceCount = 0;
    const translate = getComputedStyle(element).translate;
    const [currentX = '0px', currentY = '0px'] = translate === 'none' ? [] : translate.split(/\s+/);
    const translateX = Number.parseFloat(currentX) || 0;
    const translateY = Number.parseFloat(currentY) || 0;

    const fallAndBounce = (time) => {
      if (!previousTime) {
        previousTime = time;
      }

      const elapsed = Math.min((time - previousTime) / 1000, 0.032);
      previousTime = time;
      velocity += 1900 * elapsed;
      top += velocity * elapsed;

      if (top >= maxTop) {
        top = maxTop;
        velocity *= -0.46;
        bounceCount += 1;
        if (bounceCount >= 5 || Math.abs(velocity) < 70) {
          velocity = 0;
        }
      } else if (top <= minTop && velocity < 0) {
        top = minTop;
        velocity *= -0.38;
      }

      const fallOffset = top - (rect.top - sectionRect.top);
      element.style.translate = `${translateX}px ${translateY + fallOffset}px`;

      if (velocity === 0) {
        settleFrame = 0;
        restoreFloat(floats, !section.matches('.news-single'), section.matches('.news-single'));
        return;
      }

      settleFrame = requestAnimationFrame(fallAndBounce);
    };

    settleFrame = requestAnimationFrame(fallAndBounce);
  };

  const restoreFloat = (floats, startFloating = false, keepDroppedPosition = false) => {
    element.classList.remove('is-falling');
    element.style.animation = keepDroppedPosition ? 'none' : floats.animation;
    if (floats.donation) {
      element.classList.add('donation-float');
    }
    if (floats.star) {
      element.classList.add('soutenir-star-float');
    } else if (startFloating && !floats.donation) {
      element.classList.add('donation-float');
    }
  };

  element.addEventListener('pointerup', finishDrag);
  element.addEventListener('pointercancel', finishDrag);
  element.addEventListener('click', (event) => {
    if (!suppressNextClick) {
      return;
    }

    suppressNextClick = false;
    event.preventDefault();
    event.stopImmediatePropagation();
  });
});

document.querySelectorAll('[data-soutenir-mascotte]').forEach((button) => {
  button.addEventListener('click', () => {
    const mascotte = button.querySelector('img');
    if (!mascotte) {
      return;
    }

    mascotte.classList.remove('soutenir-mascotte-saut');
    void mascotte.offsetWidth;
    mascotte.classList.add('soutenir-mascotte-saut');
  });
});

// animation étoile dans page soutenir

document.querySelectorAll('[data-soutenir-star]').forEach((button) => {
  const section = button.closest('section');
  if (!section) {
    return;
  }

  button.addEventListener('click', () => {
    const burstLayer = section?.querySelector('[data-soutenir-star-burst]');
    if (!section || !burstLayer) {
      return;
    }

    const starRect = button.getBoundingClientRect();
    const sectionRect = section.getBoundingClientRect();
    const centerX = starRect.left + starRect.width / 2 - sectionRect.left;
    const centerY = starRect.top + starRect.height / 2 - sectionRect.top;
    const particleCount = 12;

    for (let index = 0; index < particleCount; index += 1) {
      const angle = (Math.PI * 2 * index) / particleCount;
      const distance = 42 + (index % 3) * 12;
      const particle = document.createElement('span');

      particle.className = 'soutenir-star-particle';
      particle.style.left = `${centerX}px`;
      particle.style.top = `${centerY}px`;
      particle.style.setProperty('--star-x', `${Math.cos(angle) * distance}px`);
      particle.style.setProperty('--star-y', `${Math.sin(angle) * distance}px`);
      burstLayer.appendChild(particle);
      particle.addEventListener('animationend', () => particle.remove(), { once: true });
    }
  });
});
