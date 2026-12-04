document.querySelectorAll('[data-news-contrast-toggle]').forEach((button) => {
  const card = button.closest('.news-story__body');
  if (!card) {
    return;
  }

  button.addEventListener('click', () => {
    const isDark = card.classList.toggle('is-contrast-dark');
    button.setAttribute('aria-pressed', String(isDark));
    button.textContent = isDark ? 'Mode clair' : 'Mode sombre';
  });
});
