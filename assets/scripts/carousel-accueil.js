document.querySelectorAll('.titre-section-accueil').forEach((title) => {
  const accessibleText = title.textContent.replace(/\s+/g, ' ').trim();
  title.setAttribute('aria-label', accessibleText);

  const walker = document.createTreeWalker(title, NodeFilter.SHOW_TEXT);
  const textNodes = [];

  while (walker.nextNode()) {
    textNodes.push(walker.currentNode);
  }

  textNodes.forEach((textNode) => {
    const fragment = document.createDocumentFragment();

    textNode.textContent.split(/(\s+)/).forEach((part) => {
      if (/^\s+$/.test(part)) {
        fragment.append(part);
        return;
      }

      if (!part) {
        return;
      }

      const word = document.createElement('span');
      word.className = 'titre-section-accueil__mot';

      [...part].forEach((character) => {
        const letter = document.createElement('span');
        letter.className = 'titre-section-accueil__lettre programme-titre-lettre';
        letter.setAttribute('aria-hidden', 'true');
        letter.textContent = character;

        const bounce = () => {
          letter.classList.remove('is-bouncing');
          void letter.offsetWidth;
          letter.classList.add('is-bouncing');
        };

        letter.addEventListener('mouseenter', bounce);
        letter.addEventListener('click', bounce);
        letter.addEventListener('animationend', () => {
          letter.classList.remove('is-bouncing');
        });

        word.append(letter);
      });

      fragment.append(word);
    });

    textNode.replaceWith(fragment);
  });
});

document.querySelectorAll('.carrousel-emissions-accueil').forEach((carousel) => {
  const cards = carousel.querySelectorAll('.carte-emission-accueil');

  const selectCard = (card) => {
    cards.forEach((item) => item.classList.toggle('est-survolee', item === card));
  };

  const keepCardVisible = (card) => {
    const carouselBounds = carousel.getBoundingClientRect();
    const cardBounds = card.getBoundingClientRect();

    if (cardBounds.right > carouselBounds.right) {
      carousel.scrollBy({
        left: cardBounds.right - carouselBounds.right + 24,
        behavior: 'smooth',
      });
    } else if (cardBounds.left < carouselBounds.left) {
      carousel.scrollBy({
        left: cardBounds.left - carouselBounds.left - 24,
        behavior: 'smooth',
      });
    }
  };

  cards.forEach((card) => {
    // souris : on affiche juste les infos, sans faire défiler le carrousel
    card.addEventListener('mouseenter', () => selectCard(card));
    // clavier : on garde la carte visible
    card.addEventListener('focusin', () => {
      selectCard(card);
      keepCardVisible(card);
    });
  });

  // tablette (carrousel qui défile) : on l'ouvre sur l'émission en cours, pas sur celle d'avant
  // (sur mobile les cartes sont en colonne, donc rien à faire)
  const enCours = carousel.querySelector('.est-en-cours');
  if (enCours && carousel.scrollWidth > carousel.clientWidth) {
    carousel.scrollLeft += enCours.getBoundingClientRect().left - carousel.getBoundingClientRect().left - 16;
  }

  carousel.addEventListener('mouseleave', () => selectCard(null));
  carousel.addEventListener('focusout', (event) => {
    if (!carousel.contains(event.relatedTarget)) {
      selectCard(null);
    }
  });

  carousel.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
      event.preventDefault();
      carousel.scrollBy({
        left: event.key === 'ArrowRight' ? 320 : -320,
        behavior: 'smooth',
      });
    }
  });
});
