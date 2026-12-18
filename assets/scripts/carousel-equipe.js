(function () {
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function makeClone(card) {
        var clone = card.cloneNode(true);
        clone.setAttribute('aria-hidden', 'true');
        clone.querySelectorAll('button').forEach(function (b) {
            b.tabIndex = -1;
        });
        return clone;
    }

    function initTrack(track) {
        var originals = Array.prototype.slice.call(track.querySelectorAll('[data-card]'));
        var count = originals.length;
        if (!count) return;
        if (count < 2) {
            originals[0].dataset.active = 'true';
            return;
        }

        var gap = parseFloat(getComputedStyle(track).columnGap) || 0;
        var setWidth = count * (originals[0].offsetWidth + gap);

        function jump(left) {
            track.style.scrollSnapType = 'none';
            track.scrollLeft = left;
            track.style.scrollSnapType = '';
        }

        var perSide = Math.ceil(track.clientWidth / setWidth) + 1;
        var before = document.createDocumentFragment();
        var after = document.createDocumentFragment();
        for (var i = 0; i < perSide; i++) {
            originals.forEach(function (card) {
                before.appendChild(makeClone(card));
                after.appendChild(makeClone(card));
            });
        }
        track.insertBefore(before, originals[0]);
        track.appendChild(after);

        var cards = track.querySelectorAll('[data-card]');

        function updateActive() {
            var center = track.scrollLeft + track.clientWidth / 2;
            var best = null;
            var bestDist = Infinity;
            cards.forEach(function (card) {
                var dist = Math.abs(card.offsetLeft + card.offsetWidth / 2 - center);
                if (dist < bestDist) {
                    bestDist = dist;
                    best = card;
                }
            });
            cards.forEach(function (card) {
                card.dataset.active = card === best ? 'true' : 'false';
            });
        }

        var touching = false;
        var timer = null;
        var ticking = false;

        function wrap() {
            if (!touching) {
                var start = originals[0].offsetLeft;
                var center = track.scrollLeft + track.clientWidth / 2;
                var target = null;
                if (center < start) {
                    target = track.scrollLeft + setWidth;
                } else if (center >= start + setWidth) {
                    target = track.scrollLeft - setWidth;
                }
                if (target !== null) {
                    track.classList.add('is-jumping');
                    jump(target);
                    updateActive();
                    void track.offsetWidth;
                    requestAnimationFrame(function () {
                        track.classList.remove('is-jumping');
                    });
                    return;
                }
            }
            updateActive();
        }

        track.addEventListener('scroll', function () {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(function () {
                    updateActive();
                    ticking = false;
                });
            }
            clearTimeout(timer);
            timer = setTimeout(wrap, 120);
        }, { passive: true });

        track.addEventListener('touchstart', function () {
            touching = true;
        }, { passive: true });

        ['touchend', 'touchcancel'].forEach(function (type) {
            track.addEventListener(type, function () {
                touching = false;
                clearTimeout(timer);
                timer = setTimeout(wrap, 150);
            }, { passive: true });
        });

        jump(originals[0].offsetLeft - (track.clientWidth - originals[0].offsetWidth) / 2);
        updateActive();
    }

    document.querySelectorAll('[data-track]').forEach(initTrack);

    document.querySelectorAll('[data-scroll]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var track = document.getElementById(btn.dataset.target);
            if (!track) return;

            var cards = Array.prototype.slice.call(track.querySelectorAll('[data-card]'));
            if (!cards.length) return;

            var center = track.scrollLeft + track.clientWidth / 2;
            var currentIndex = 0;
            var closestDistance = Infinity;
            cards.forEach(function (card, index) {
                var distance = Math.abs(card.offsetLeft + card.offsetWidth / 2 - center);
                if (distance < closestDistance) {
                    closestDistance = distance;
                    currentIndex = index;
                }
            });

            var direction = Number(btn.dataset.scroll) < 0 ? -1 : 1;
            var target = cards[currentIndex + direction];
            if (!target) return;

            track.scrollTo({
                left: target.offsetLeft - (track.clientWidth - target.offsetWidth) / 2,
                behavior: reduceMotion ? 'auto' : 'smooth'
            });
        });
    });

    // ---- voir plus pop up ----

    document.addEventListener('click', function (e) {
        var openBtn = e.target instanceof Element ? e.target.closest('[data-open]') : null;
        if (!openBtn) return;
        var dlg = document.getElementById(openBtn.dataset.open);
        if (dlg instanceof HTMLDialogElement && !dlg.open) dlg.showModal();
    });

    document.querySelectorAll('dialog').forEach(function (dlg) {
        var closeBtn = dlg.querySelector('[data-close]');
        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                dlg.close();
            });
        }
        dlg.addEventListener('click', function (e) {
            if (e.target === dlg) dlg.close();
        });
    });
})();
