// kOA navigation. The public template also works without JavaScript.
(() => {
    function connectMark() {
        const brand = document.querySelector('nav.navbar a.navbar-brand, .navbar.fixed-top a.navbar-brand');
        const fallback = document.querySelector('.local-uckk-public-shell > a.local-uckk-wormhole');
        const french = document.documentElement.lang.toLowerCase().startsWith('fr');
        const label = french ? 'Ouvrir Wormhole' : 'Open Wormhole';
        if (fallback) {
            fallback.title = label;
            fallback.setAttribute('aria-label', label);
        }
        if (!brand || brand.classList.contains('local-uckk-home-link')) return;
        const mark = fallback || document.createElement('a');
        mark.className = 'local-uckk-wormhole d-inline-flex align-items-center me-2';
        mark.href = 'http://127.0.0.1:47653/';
        mark.target = '_blank';
        mark.rel = 'noopener noreferrer';
        mark.title = label;
        mark.setAttribute('aria-label', label);
        const logo = brand.querySelector('.uckk-navigation__brand-mark, picture, img');
        const painted = getComputedStyle(brand, '::before').backgroundImage;
        if (logo && (!painted || painted === 'none')) {
            const img = logo.matches('img') ? logo : logo.querySelector('img');
            if (img) {
                img.style.maxHeight = '2rem';
                img.style.maxWidth = '6rem';
            }
            mark.replaceChildren(logo);
        } else {
            const text = document.createElement('strong');
            text.textContent = 'kOA';
            mark.replaceChildren(text);
        }
        if (!brand.textContent.trim()) {
            const home = french ? 'Accueil' : 'Home';
            brand.append(document.createTextNode(home));
            if (!brand.hasAttribute('aria-label')) brand.setAttribute('aria-label', home);
        }
        brand.before(mark);
        brand.classList.add('local-uckk-home-link');
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', connectMark, {once: true});
    } else {
        connectMark();
    }
})();
