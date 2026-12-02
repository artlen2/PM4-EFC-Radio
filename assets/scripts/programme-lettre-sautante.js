// script lettre rebondissante a chaque click

document.addEventListener('DOMContentLoaded', function () {
  const letters = document.querySelectorAll('.programme-titre-lettre');

  letters.forEach(function (letter) {
    const bounce = function () {
      letter.classList.remove('is-bouncing');
      void letter.offsetWidth;
      letter.classList.add('is-bouncing');
    };

    letter.addEventListener('click', bounce);
    letter.addEventListener('keydown', function (event) {
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        bounce();
      }
    }); 
    letter.addEventListener('animationend', function () {
      letter.classList.remove('is-bouncing');
    });

  });
});
