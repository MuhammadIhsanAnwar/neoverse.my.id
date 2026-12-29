(() => {
    const carousel = document.querySelector('[data-organization-carousel]');
    if (!carousel) return;

    const organizations = [...carousel.querySelectorAll('.journey-organization')];
    if (organizations.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    let pauseUntil = 0;
    const pauseOnInteraction = () => {
        pauseUntil = Date.now() + 7000;
    };

    carousel.addEventListener('pointerdown', pauseOnInteraction);
    carousel.addEventListener('touchstart', pauseOnInteraction, { passive: true });
    carousel.addEventListener('wheel', pauseOnInteraction, { passive: true });
    carousel.addEventListener('keydown', pauseOnInteraction);

    window.setInterval(() => {
        if (
            document.hidden
            || carousel.matches(':hover')
            || carousel.contains(document.activeElement)
            || Date.now() < pauseUntil
        ) {
            return;
        }

        const viewportLeft = carousel.getBoundingClientRect().left;
        const currentIndex = organizations.reduce((closestIndex, organization, index) => {
            const currentDistance = Math.abs(organizations[closestIndex].getBoundingClientRect().left - viewportLeft);
            const distance = Math.abs(organization.getBoundingClientRect().left - viewportLeft);
            return distance < currentDistance ? index : closestIndex;
        }, 0);
        const nextOrganization = organizations[(currentIndex + 1) % organizations.length];
        const nextLeft = carousel.scrollLeft
            + nextOrganization.getBoundingClientRect().left
            - viewportLeft;

        carousel.scrollTo({
            left: nextLeft,
            behavior: 'smooth',
        });
    }, 5000);
})();
