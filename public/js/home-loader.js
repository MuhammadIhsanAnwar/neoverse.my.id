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

    const setMeter = (speed, label, detail) => {
        value.textContent = label;
        note.textContent = detail;
        fill.style.width = `${Math.max(4, Math.min(100, speed / 25 * 100))}%`;
        fill.setAttribute('aria-valuenow', String(Math.round(speed * 10) / 10));
        fill.setAttribute('aria-valuetext', label);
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
            setMeter(0.1, 'Offline', 'Browser melaporkan tidak ada koneksi internet.');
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
            setMeter(1, connection.effectiveType.toUpperCase(), 'Perkiraan jenis koneksi dari browser.');
            return;
        }

        setMeter(1, 'Online', 'Browser tidak menyediakan data kecepatan jaringan.');
    };

    const finishLoading = () => {
        if (finished) {
            return;
        }

        finished = true;
        updateMeter();
        window.setTimeout(() => {
            document.documentElement.classList.remove('has-home-loader');
            document.documentElement.classList.add('home-loaded');
            loader.setAttribute('aria-hidden', 'true');
        }, Math.max(0, minimumVisibleMs - (performance.now() - startedAt)));
    };

    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) {
            return;
        }

        finished = false;
        startedAt = performance.now();
        document.documentElement.classList.remove('home-loaded');
        document.documentElement.classList.add('has-home-loader');
        loader.removeAttribute('aria-hidden');
        finishLoading();
    });

    updateMeter();
    if (connection && typeof connection.addEventListener === 'function') {
        connection.addEventListener('change', updateMeter);
    }
    window.addEventListener('load', finishLoading, { once: true });
    window.setTimeout(finishLoading, 12000);
})();
