document.addEventListener('DOMContentLoaded', function () {
  const filters = Array.from(document.querySelectorAll('[data-programme-day]'));
  const cards = Array.from(document.querySelectorAll('.programme-card'));
  const emptyState = document.querySelector('.programme-empty-state');

  if (!filters.length || !cards.length) {
    return;
  }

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
        card.hidden = false;
        card.style.display = '';
        visibleCards += 1;
      } else {
        card.classList.remove('est-visible');
        card.hidden = true;
        card.style.display = 'none';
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