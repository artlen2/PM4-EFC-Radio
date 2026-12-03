document.addEventListener('DOMContentLoaded', function () {
  const filters = Array.from(document.querySelectorAll('[data-programme-day]'));
  const cards = Array.from(document.querySelectorAll('.programme-card'));
  const emptyState = document.querySelector('.programme-empty-state');

  if (!filters.length || !cards.length) {
    return;
  }

  const hideTimers = new WeakMap();

  const filterByDay = function (day) {
    let visibleCards = 0;

    cards.forEach(function (card) {
      const days = (card.dataset.programmeDays || '')
        .toLowerCase()
        .split(/\s+/)
        .filter(Boolean);
      const isVisible = days.includes(day.toLowerCase()) || days.includes('all');

      if (isVisible) {
        card.classList.toggle('programme-card--right', visibleCards % 2 === 1);
        card.classList.toggle('programme-card--left', visibleCards % 2 === 0);
        const pendingTimer = hideTimers.get(card);
        if (pendingTimer) {
          window.clearTimeout(pendingTimer);
          hideTimers.delete(card);
        }
        card.hidden = false;
        card.style.display = '';
        card.style.opacity = '0';
        card.style.translate = '0 6px';
        requestAnimationFrame(function () {
          card.style.opacity = '1';
          card.style.translate = '0 0';
        });
        visibleCards += 1;
      } else {
        card.style.opacity = '0';
        card.style.translate = '0 6px';
        const hideTimer = window.setTimeout(function () {
          card.hidden = true;
          card.style.display = 'none';
          hideTimers.delete(card);
        }, 180);
        hideTimers.set(card, hideTimer);
      }
    });

    filters.forEach(function (filter) {
      const isActive = filter.dataset.programmeDay === day;
      filter.classList.toggle('is-active', isActive);
      filter.setAttribute('aria-pressed', String(isActive));
    });
    if (emptyState) {
      emptyState.hidden = visibleCards > 0;
      emptyState.style.display = visibleCards > 0 ? 'none' : 'block';
    }
  };

  filters.forEach(function (filter) {
    filter.addEventListener('click', function () {
      filterByDay(filter.dataset.programmeDay);
    });
  });

  const activeFilter = filters.find(function (filter) {
    return filter.getAttribute('aria-pressed') === 'true';
  });
  filterByDay(activeFilter ? activeFilter.dataset.programmeDay : 'lundi');
});

// cache et ouvre les cartes en fonctions du jour sélectionné (le filtre)