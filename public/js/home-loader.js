(() => {
    const loader = document.getElementById('homeLoader');
    const value = document.getElementById('connectionValue');
    const fill = document.getElementById('connectionFill');
    const note = document.getElementById('connectionNote');

    if (!loader || !value || !fill || !note) {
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

    const setMeter = (speed, label, detail) => {
        value.textContent = label;
        note.textContent = detail;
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

        return bytes * 8 / (elapsedMs * 1000);
    };

    const updateMeter = () => {
        if (!navigator.onLine) {
            setMeter(null, 'Offline', 'Browser melaporkan tidak ada koneksi internet.');
            return;
        }

        if (connection && Number.isFinite(connection.downlink) && connection.downlink > 0) {
            const speed = connection.downlink;
            const type = connection.effectiveType ? ` · ${connection.effectiveType.toUpperCase()}` : '';
            const latency = Number.isFinite(connection.rtt) && connection.rtt > 0
                ? `Latensi ${Math.round(connection.rtt)} ms${type}.`
                : `Kecepatan jaringan${type}.`;

            setMeter(speed, `${speed.toFixed(1)} Mbps`, latency);
            return;
        }

        const measuredSpeed = estimateFromResources();
        if (measuredSpeed !== null) {
            setMeter(measuredSpeed, `${measuredSpeed.toFixed(1)} Mbps`, 'Perkiraan dari transfer aset situs ini.');
            return;
        }

        if (connection && connection.effectiveType) {
            const estimatedSpeeds = { 'slow-2g': 0.05, '2g': 0.15, '3g': 0.7, '4g': 5 };
            const estimatedSpeed = estimatedSpeeds[connection.effectiveType.toLowerCase()] ?? null;
            setMeter(estimatedSpeed, connection.effectiveType.toUpperCase(), 'Perkiraan jenis koneksi dari browser.');
            return;
        }

        setMeter(null, 'Online', 'Data kecepatan tidak tersedia; progres mengikuti waktu muat halaman.');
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
    window.addEventListener('load', finishLoading, { once: true });
    const fallbackDuration = networkSpeed === null
        ? (navigator.onLine ? 30000 : 12000)
        : Math.max(12000, Math.min(45000, 30000 / Math.sqrt(networkSpeed)));
    window.setTimeout(finishLoading, fallbackDuration);
})();
