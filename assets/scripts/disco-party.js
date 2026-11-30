

document.querySelectorAll('.disco-party-trigger').forEach((button) => {
  button.addEventListener('click', () => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      return;
    }

    const layer = document.createElement('div');
    layer.className = 'disco-confetti-layer';
    layer.setAttribute('aria-hidden', 'true');

    const colors = ['#ff8600', '#fdbe00', '#a768f4', '#540d6e', '#63b3ed', '#ff5d8f', '#4ade80'];
    const particleCount = 120;

    for (let index = 0; index < particleCount; index += 1) {
      const particle = document.createElement('span');
      const isRound = Math.random() > 0.72;
      particle.className = 'disco-confetti';
      particle.style.setProperty('--confetti-left', `${Math.random() * 100}%`);
      particle.style.setProperty('--confetti-width', `${5 + Math.random() * 8}px`);
      particle.style.setProperty('--confetti-height', `${8 + Math.random() * 12}px`);
      particle.style.setProperty('--confetti-radius', isRound ? '50%' : '1px');
      particle.style.setProperty('--confetti-color', colors[Math.floor(Math.random() * colors.length)]);
      particle.style.setProperty('--confetti-duration', `${2.8 + Math.random() * 2.2}s`);
      particle.style.setProperty('--confetti-delay', `${Math.random() * 0.9}s`);
      particle.style.setProperty('--confetti-drift', `${Math.random() * 180 - 90}px`);
      particle.style.setProperty('--confetti-rotation', `${Math.random() * 1440 - 720}deg`);
      particle.addEventListener('animationend', () => {
        particle.remove();
        if (!layer.childElementCount) {
          layer.remove();
        }
      }, { once: true });
      layer.appendChild(particle);
    }

    document.body.appendChild(layer);
  });
});
