(function () {
    'use strict';

    var toggle = document.querySelector('.nav-toggle');
    var nav = document.getElementById('primary-nav');

    function setMenu(open) {
        if (!toggle || !nav) { return; }
        nav.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    if (toggle) {
        toggle.addEventListener('click', function () {
            setMenu(toggle.getAttribute('aria-expanded') !== 'true');
        });
    }

    // Smooth scroll for in-page links and close the mobile menu afterwards.
    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            var id = link.getAttribute('href');
            var target = id.length > 1 ? document.querySelector(id) : null;
            if (!target) { return; }
            event.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            setMenu(false);
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') { setMenu(false); }
    });
})();
