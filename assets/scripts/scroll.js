const revealTargets = document.querySelectorAll([
  '.programme-page .programme-card',
  '.programme-single article header > p',
  '.programme-single article header h1',
  '.programme-single .programme-description',
  '.programme-single article > .grid > figure',
  '.programme-single .programme-details section',
  '#home-upcoming h2',
  '#home-upcoming .carte-emission-accueil',
  '#home-news h2',
  '#home-news .home-news-card',
  '#home-contests h2',
  '#home-contests .home-contest-card',
].join(', '));

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (reduceMotion || !('IntersectionObserver' in window)) {
  revealTargets.forEach((target) => target.classList.add('est-visible'));
} else {
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      entry.target.classList.toggle('est-visible', entry.isIntersecting);
    });
  }, {
    rootMargin: '-8% 0px -8% 0px',
    threshold: 0.05,
  });

  revealTargets.forEach((target, index) => {
    target.classList.add('apparition-defilement');
    target.style.setProperty('--delai-defilement', `${Math.min(index % 5 * 90, 360)}ms`);
    revealObserver.observe(target);
  });
}
