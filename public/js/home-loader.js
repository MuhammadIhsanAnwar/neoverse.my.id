(() => {
    const loader = document.getElementById('homeLoader');
    const value = document.getElementById('connectionValue');
    const fill = document.getElementById('connectionFill');

    if (!loader || !value || !fill) {
        return;
    }

    const connection = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
    const minimumVisibleMs = 2500;
    let startedAt = performance.now();
    let finished = false;
    let progress = 0;
    let networkSpeed = null;
    let lastProgressAt = performance.now();
    let progressAnimationActive = false;

    const setMeter = (speed, latency) => {
        value.textContent = Number.isFinite(latency) && latency >= 0
            ? `~${Math.round(latency)} ms`
            : 'Tidak tersedia';
        networkSpeed = Number.isFinite(speed) && speed > 0 ? speed : null;
        const sweepDuration = networkSpeed === null
            ? 1.2
            : Math.max(0.7, Math.min(2.5, 3 / Math.sqrt(networkSpeed)));
        fill.style.setProperty('--connection-sweep-duration', `${sweepDuration.toFixed(2)}s`);
    };

    const renderProgress = () => {
        const roundedProgress = Math.round(progress);
        fill.style.width = `${progress}%`;
        fill.setAttribute('aria-valuenow', String(roundedProgress));
        fill.setAttribute('aria-valuetext', `${roundedProgress}%`);
    };

    const estimatedLoadDuration = () => networkSpeed === null
        ? 9000
        : Math.max(2800, Math.min(22000, 9000 / Math.sqrt(networkSpeed)));

    const animateProgress = (now) => {
        if (!progressAnimationActive) {
            return;
        }

        const elapsed = Math.min(now - lastProgressAt, 250);
        lastProgressAt = now;
        progress = Math.min(92, progress + elapsed / estimatedLoadDuration() * 92);
        renderProgress();
        window.requestAnimationFrame(animateProgress);
    };

    const startProgressAnimation = () => {
        progressAnimationActive = true;
        lastProgressAt = performance.now();
        window.requestAnimationFrame(animateProgress);
    };

    const estimateFromResources = () => {
        const resources = performance.getEntriesByType('resource')
            .filter((entry) => {
                try {
                    return new URL(entry.name).origin === location.origin
                        && entry.transferSize > 0
                        && entry.responseStart > entry.requestStart
                        && entry.responseEnd > entry.requestStart;
                } catch {
                    return false;
                }
            });

        if (resources.length === 0) {
            return null;
        }

        const bytes = resources.reduce((total, entry) => total + (entry.transferSize || 0), 0);
        const firstRequest = Math.min(...resources.map((entry) => entry.requestStart));
        const lastResponse = Math.max(...resources.map((entry) => entry.responseEnd));
        const elapsedMs = lastResponse - firstRequest;

        if (elapsedMs <= 0 || bytes <= 0) {
            return null;
        }

        const responseTimes = resources
            .map((entry) => entry.responseStart - entry.requestStart)
            .filter((duration) => duration > 0)
            .sort((left, right) => left - right);
        const middle = Math.floor(responseTimes.length / 2);
        const responseMs = responseTimes.length === 0
            ? null
            : responseTimes.length % 2 === 0
                ? (responseTimes[middle - 1] + responseTimes[middle]) / 2
                : responseTimes[middle];

        return {
            speed: bytes * 8 / (elapsedMs * 1000),
            responseMs,
        };
    };

    const connectionLatency = () => (
        connection && Number.isFinite(connection.rtt) && connection.rtt >= 0
            ? connection.rtt
            : null
    );

    const setMeasuredMeter = (speed, measuredLatency) => {
        setMeter(speed, measuredLatency ?? connectionLatency());
    };

    const updateMeter = () => {
        if (!navigator.onLine) {
            setMeter(null, null);
            return;
        }

        const measuredTransfer = estimateFromResources();
        if (measuredTransfer !== null) {
            setMeasuredMeter(measuredTransfer.speed, measuredTransfer.responseMs);
            return;
        }

        if (connection && Number.isFinite(connection.downlink) && connection.downlink > 0) {
            setMeasuredMeter(connection.downlink, connectionLatency());
            return;
        }

        if (connection && connection.effectiveType) {
            const estimatedSpeeds = { 'slow-2g': 0.05, '2g': 0.15, '3g': 0.7, '4g': 5 };
            const estimatedSpeed = estimatedSpeeds[connection.effectiveType.toLowerCase()] ?? null;
            setMeasuredMeter(estimatedSpeed, connectionLatency());
            return;
        }

        setMeasuredMeter(null, null);
    };

    const hideLoader = () => {
        progressAnimationActive = false;
        progress = 100;
        renderProgress();
        fill.setAttribute('aria-valuetext', 'Halaman siap');
        window.setTimeout(() => {
            document.documentElement.classList.remove('has-home-loader');
            document.documentElement.classList.add('home-loaded');
            loader.setAttribute('aria-hidden', 'true');
        }, 450);
    };

    const finishLoading = () => {
        if (finished) {
            return;
        }

        finished = true;
        updateMeter();
        window.setTimeout(hideLoader, Math.max(0, minimumVisibleMs - (performance.now() - startedAt)));
    };

    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) {
            return;
        }

        finished = false;
        progress = 0;
        renderProgress();
        startedAt = performance.now();
        document.documentElement.classList.remove('home-loaded');
        document.documentElement.classList.add('has-home-loader');
        loader.removeAttribute('aria-hidden');
        startProgressAnimation();
        finishLoading();
    });

    updateMeter();
    startProgressAnimation();
    if (connection && typeof connection.addEventListener === 'function') {
        connection.addEventListener('change', updateMeter);
    }
    window.addEventListener('online', updateMeter);
    window.addEventListener('offline', updateMeter);
    window.addEventListener('load', finishLoading, { once: true });
    const fallbackDuration = networkSpeed === null
        ? (navigator.onLine ? 30000 : 12000)
        : Math.max(12000, Math.min(45000, 30000 / Math.sqrt(networkSpeed)));
    window.setTimeout(finishLoading, fallbackDuration);
})();
