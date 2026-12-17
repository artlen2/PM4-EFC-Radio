const revealTargets = document.querySelectorAll(
  [
    ".programme-page .programme-card",
    ".programme-single article header > p",
    ".programme-single article header h1",
    ".programme-single .programme-description",
    ".programme-single article > .grid > figure",
    ".programme-single .programme-details section",
    "#home-upcoming h2",
    "#home-upcoming .carte-emission-accueil",
    "#home-news h2",
    "#home-news .home-news-card",
    "#home-contests h2",
    "#home-contests .home-contest-card",
    ".identite-page h2",
    ".identite-page .grid > p",
    ".identite-page .news-card",
    ".annonceurs-page #plan-visibilite h2",
    ".annonceurs-page #plan-visibilite p",
    ".annonceurs-page .annonceurs-plan-table",
    ".annonceurs-page .annonceurs-contact",
    ".soutenir-page .soutenir-reveal",
    "#home-vie-locale h2",
    "#home-vie-locale .carte-vie-locale-reveal",
    "#home-soutenir h2",
    "#home-soutenir .soutenir-accueil-reveal",
    ".communaute-page .communaute-reveal",
    ".about-page .about-reveal",
    ".about-page .about-partner-card",
  ].join(", "),
);

if (!("IntersectionObserver" in window)) {
  revealTargets.forEach((target) => target.classList.add("est-visible"));
} else {
  const revealObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("est-visible");
          revealObserver.unobserve(entry.target);
        }
      });
    },
    {
      rootMargin: "-8% 0px -8% 0px",
      threshold: 0.05,
    },
  );

  // le délai repart à 0 dans chaque section, pour que les cartes apparaissent une après l'autre
  const indexParSection = new Map();

  revealTargets.forEach((target) => {
    const section = target.closest("section") || document.body;
    const index = indexParSection.get(section) || 0;
    indexParSection.set(section, index + 1);

    target.classList.add("apparition-defilement");
    target.style.setProperty(
      "--delai-defilement",
      `${Math.min((index % 5) * 90, 360)}ms`,
    );
    revealObserver.observe(target);
  });
}
