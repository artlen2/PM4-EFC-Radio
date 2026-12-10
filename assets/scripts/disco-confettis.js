
// anim confettis sur boule disco ref> https://confetti.js.org/#stars


let animationSecousseDisco;
const discoConfettiTriggers = document.querySelectorAll('.disco-confettis-trigger');
const maxDiscoBursts = 5;
const discoCooldownDuration = 8000;
let discoBurstsRemaining = maxDiscoBursts;
let discoCoolingDown = false;

const startDiscoCooldown = () => {
  discoCoolingDown = true;
  discoConfettiTriggers.forEach((trigger) => {
    trigger.setAttribute('aria-disabled', 'true');
    trigger.classList.add('is-cooling-down');
  });

  window.setTimeout(() => {
    discoBurstsRemaining = maxDiscoBursts;
    discoCoolingDown = false;
    discoConfettiTriggers.forEach((trigger) => {
      trigger.removeAttribute('aria-disabled');
      trigger.classList.remove('is-cooling-down');
    });
  }, discoCooldownDuration);
};

discoConfettiTriggers.forEach((button) => {
  button.addEventListener('click', () => {
    if (discoCoolingDown) {
      return;
    }

    {
      animationSecousseDisco?.cancel();
      animationSecousseDisco = button.animate(
        [
          { transform: 'translate3d(0, 0, 0)' },
          { transform: 'translate3d(-1px, 0.5px, 0)' },
          { transform: 'translate3d(1px, -0.5px, 0)' },
          { transform: 'translate3d(-0.5px, -0.5px, 0)' },
          { transform: 'translate3d(0.5px, 0.5px, 0)' },
          { transform: 'translate3d(0, 0, 0)' },
        ],
        { duration: 340, easing: 'ease-out' }
      );
    }

    const layer = document.createElement('div');
    layer.setAttribute('aria-hidden', 'true');
    Object.assign(layer.style, {
      position: 'fixed',
      inset: '0',
      zIndex: '9999',
      overflow: 'hidden',
      pointerEvents: 'none',
    });

    const colors = ['#ff8600', '#fdbe00', '#a768f4', '#540d6e', '#63b3ed', '#ff5d8f', '#4ade80'];
    const reducedMotion = false;
    const ballImage = button.querySelector('img');
    const ballRect = (ballImage || button).getBoundingClientRect();
    const burstOriginX = ballRect.left + ballRect.width / 2;
    const burstOriginY = ballRect.top + ballRect.height * (ballImage ? 0.9 : 0.5);
    let remainingParticles = (reducedMotion ? 36 : 120) + (reducedMotion ? 16 : 54);

    const createParticle = (left, top, width, height, duration, delay, keyframes, isRound) => {
      const particle = document.createElement('span');
      Object.assign(particle.style, {
        position: 'absolute',
        top,
        left,
        width,
        height,
        borderRadius: isRound ? '50%' : '1px',
        backgroundColor: colors[Math.floor(Math.random() * colors.length)],
      });

      layer.appendChild(particle);
      const animation = particle.animate(
        keyframes,
        { duration, delay, easing: 'linear', fill: 'forwards' }
      );
      animation.addEventListener('finish', () => {
        particle.remove();
        remainingParticles -= 1;
        if (remainingParticles === 0) {
          layer.remove();
        }
      }, { once: true });
    };

    document.body.appendChild(layer);

    const rainCount = reducedMotion ? 36 : 120;
    for (let index = 0; index < rainCount; index += 1) {
      const drift = Math.random() * 180 - 90;
      const rotation = Math.random() * 1440 - 720;
      createParticle(
        `${Math.random() * 100}%`,
        '-24px',
        `${5 + Math.random() * 8}px`,
        `${8 + Math.random() * 12}px`,
        reducedMotion ? 900 : 2800 + Math.random() * 2200,
        reducedMotion ? 0 : Math.random() * 900,
        [
          { opacity: 1, transform: 'translate3d(0, -24px, 0) rotate(0deg)' },
          { opacity: 0, transform: `translate3d(${drift}px, ${window.innerHeight + 48}px, 0) rotate(${rotation}deg)` },
        ],
        Math.random() > 0.72
      );
    }

    const burstCount = reducedMotion ? 16 : 54;
    for (let index = 0; index < burstCount; index += 1) {
      const angle = (Math.PI * 2 * index) / burstCount + (Math.random() - 0.5) * 0.16;
      const distance = 90 + Math.random() * 150;
      const burstX = Math.cos(angle) * distance;
      const burstY = Math.sin(angle) * distance;
      const rotation = Math.random() * 1080 - 540;
      createParticle(
        `${burstOriginX}px`,
        `${burstOriginY}px`,
        `${7 + Math.random() * 8}px`,
        `${9 + Math.random() * 12}px`,
        reducedMotion ? 700 : 1050 + Math.random() * 500,
        reducedMotion ? 0 : Math.random() * 100,
        [
          { opacity: 1, transform: 'translate3d(-50%, -50%, 0) scale(0.35) rotate(0deg)' },
          { opacity: 1, transform: `translate3d(calc(-50% + ${burstX}px), calc(-50% + ${burstY}px), 0) scale(1) rotate(${rotation * 0.45}deg)`, offset: 0.55 },
          { opacity: 0, transform: `translate3d(calc(-50% + ${burstX * 1.15}px), calc(-50% + ${burstY + 120 + Math.random() * 100}px), 0) scale(0.75) rotate(${rotation}deg)` },
        ],
        Math.random() > 0.75
      );
    }

    discoBurstsRemaining -= 1;
    if (discoBurstsRemaining === 0) {
      startDiscoCooldown();
    }
  });
});
