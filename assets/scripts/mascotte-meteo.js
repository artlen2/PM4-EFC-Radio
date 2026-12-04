document.querySelectorAll('.mascotte-meteo, .mascotte-concours-accueil').forEach((mascot) => {
  let clearHop;

  mascot.addEventListener('click', () => {
    mascot.classList.remove('saute', 'est-animee');
    window.clearTimeout(clearHop);
    void mascot.offsetWidth;
    mascot.classList.add('saute', 'est-animee');
    clearHop = window.setTimeout(() => {
      mascot.classList.remove('saute', 'est-animee');
    }, 750);
  });
});
