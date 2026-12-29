(() => {
    const root = document.documentElement;
    root.classList.add('page-transitions');

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const link = event.target.closest('a[data-page-transition]');
        if (!link || event.defaultPrevented || event.button !== 0
            || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey
            || link.target === '_blank' || link.hasAttribute('download')) {
            return;
        }

        const destination = new URL(link.href, location.href);
        if (destination.origin !== location.origin
            || (destination.pathname === location.pathname && destination.search === location.search)) {
            return;
        }

        event.preventDefault();
        root.classList.add('page-transition-active');
        document.body.classList.add('is-page-exiting');
        window.setTimeout(() => {
            location.assign(destination.href);
        }, 220);
    });
})();
