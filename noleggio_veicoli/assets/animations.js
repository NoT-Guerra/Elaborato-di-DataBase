// Motion helpers shared by the pages: FLIP table sorting, count-up counters and expanding cards.
// No dependencies; every effect is skipped when the user prefers reduced motion.
(function () {
    const reduced = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // FLIP: record positions, run the DOM change, then animate every element from where it was.
    function flip(elements, change) {
        const first = new Map(elements.map(el => [el, el.getBoundingClientRect().top]));
        change();
        if (reduced()) return;
        elements.forEach(el => {
            const dy = first.get(el) - el.getBoundingClientRect().top;
            if (!dy) return;
            el.classList.add('row-moving');
            el.getAnimations().forEach(a => a.cancel()); // interruptible: a new sort replaces the running one
            el.animate([{ transform: `translateY(${dy}px)` }, { transform: 'none' }],
                { duration: 420, easing: 'cubic-bezier(.22,1,.36,1)' })
                .finished.then(() => el.classList.remove('row-moving'), () => {});
        });
    }

    // parses "1.234,50 €", "12.50", "71.43 kW/ton" into a number, or null for text
    function parseNumber(text) {
        const t = text.trim().replace(/[€%]|kW\/ton/g, '').trim();
        if (!/^-?[\d.,]+$/.test(t)) return null;
        const normal = /,\d{1,2}$/.test(t) ? t.replace(/\./g, '').replace(',', '.') : t.replace(/,/g, '');
        const n = parseFloat(normal);
        return Number.isNaN(n) ? null : n;
    }

    // click a header to sort, click again to reverse
    function sortableTable(table) {
        const tbody = table.tBodies[0];
        if (!tbody || tbody.rows.length < 2) return;
        const headers = [...table.tHead.rows[0].cells];
        headers.forEach((th, col) => {
            if (th.dataset.nosort !== undefined) return;
            th.dataset.sortable = '';
            th.tabIndex = 0;
            th.insertAdjacentHTML('beforeend', '<span class="sort-arrow" aria-hidden="true">▲</span>');
            const sort = () => {
                const dir = th.getAttribute('aria-sort') === 'ascending' ? 'descending' : 'ascending';
                headers.forEach(h => h.removeAttribute('aria-sort'));
                th.setAttribute('aria-sort', dir);
                const rows = [...tbody.rows];
                const key = r => {
                    const cell = r.cells[col];
                    const text = cell ? (cell.dataset.value ?? cell.textContent) : '';
                    const n = parseNumber(text);
                    return n === null ? text.trim().toLowerCase() : n;
                };
                rows.sort((a, b) => {
                    const ka = key(a), kb = key(b);
                    const cmp = typeof ka === 'number' && typeof kb === 'number' ? ka - kb : String(ka).localeCompare(String(kb), 'it');
                    return dir === 'ascending' ? cmp : -cmp;
                });
                flip(rows, () => rows.forEach(r => tbody.appendChild(r)));
            };
            th.addEventListener('click', sort);
            th.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); sort(); } });
        });
    }

    // counts numeric cells up from 0 the first time they scroll into view
    function countUp(el) {
        const target = parseNumber(el.textContent);
        if (target === null || reduced()) return;
        const original = el.textContent;
        const decimals = (original.trim().split(/[.,]/)[1] || '').replace(/\D.*/, '').length;
        el.dataset.value = original;
        el.classList.add('count-up');
        const start = performance.now(), duration = 900;
        const step = now => {
            const t = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - t, 3);
            el.textContent = (target * eased).toFixed(decimals);
            if (t < 1) requestAnimationFrame(step); else el.textContent = original;
        };
        requestAnimationFrame(step);
    }

    function countUpOnView(selector) {
        const cells = document.querySelectorAll(selector);
        if (!('IntersectionObserver' in window)) return;
        const io = new IntersectionObserver(entries => entries.forEach(e => {
            if (!e.isIntersecting) return;
            io.unobserve(e.target);
            countUp(e.target);
        }), { threshold: .4 });
        cells.forEach(c => io.observe(c));
    }

    function expandingCards(selector) {
        document.querySelectorAll(selector).forEach((card, i) => {
            card.tabIndex = 0;
            card.style.animationDelay = `${i * 70}ms`;
            card.classList.add('anim-enter');
            card.addEventListener('click', e => {
                if (e.target.closest('a')) return;
                card.classList.toggle('is-open');
            });
        });
    }

    window.Anim = { reduced, flip, sortableTable, countUp, countUpOnView, expandingCards };
})();
